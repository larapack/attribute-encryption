<?php

namespace Larapack\AttributeEncryption\Tests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Larapack\AttributeEncryption\Encryptable;
use Larapack\AttributeManipulation\Manipulateable;
use LogicException;

class EncryptableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('accounts', function (Blueprint $table) {
            $table->increments('id');
            $table->text('secret')->nullable();
            $table->string('name')->nullable();
        });
    }

    public function testListedAttributesAreStoredEncrypted()
    {
        $account = new Account(['secret' => 'hunter2']);

        $stored = $account->getOriginalAttribute('secret');

        $this->assertNotSame('hunter2', $stored);
        $this->assertSame('hunter2', Crypt::decrypt($stored));
    }

    public function testListedAttributesAreReadDecrypted()
    {
        $account = new Account(['secret' => 'hunter2']);

        $this->assertSame('hunter2', $account->secret);
    }

    public function testValuesSurviveARoundTripThroughTheDatabase()
    {
        Account::create(['secret' => 'hunter2']);

        $this->assertSame('hunter2', Account::first()->secret);
    }

    public function testOtherAttributesAreUntouched()
    {
        $account = new Account(['name' => 'Taylor']);

        $this->assertSame('Taylor', $account->getOriginalAttribute('name'));
    }

    public function testNullIsNotEncrypted()
    {
        Account::create(['name' => 'no secret']);

        $account = Account::first();

        $this->assertNull($account->getOriginalAttribute('secret'));
        $this->assertNull($account->secret);
    }

    public function testItExplainsWhenManipulateableIsMissing()
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('You must use the '.Manipulateable::class);

        new AccountWithoutManipulateable();
    }
}

class Account extends Model
{
    use Manipulateable;
    use Encryptable;

    protected $table = 'accounts';
    protected $guarded = [];
    protected $encrypt = ['secret'];
    public $timestamps = false;
}

class AccountWithoutManipulateable extends Model
{
    use Encryptable;

    protected $table = 'accounts';
}
