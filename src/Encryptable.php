<?php

namespace Larapack\AttributeEncryption;

use Illuminate\Support\Facades\Crypt;
use Larapack\AttributeManipulation\Manipulateable;
use LogicException;

trait Encryptable
{
    /*
     * List the attributes to encrypt on your model:
     *
     * protected $encrypt = ['secret'];
     */

    /**
     * Boot the Encryptable trait for a model.
     *
     * @return void
     */
    public static function bootEncryptable()
    {
        if (! in_array(Manipulateable::class, class_uses_recursive(static::class), true)) {
            throw new LogicException(sprintf(
                'You must use the %s trait in %s to use the Encryptable trait.',
                Manipulateable::class,
                static::class
            ));
        }

        static::addSetterManipulator(function ($model, $key, $value) {
            if (is_null($value) || ! in_array($key, $model->getEncryptAttributes(), true)) {
                return $value;
            }

            return Crypt::encrypt($value);
        });

        static::addGetterManipulator(function ($model, $key, $value) {
            if (is_null($value) || ! in_array($key, $model->getEncryptAttributes(), true)) {
                return $value;
            }

            return Crypt::decrypt($value);
        });
    }

    /**
     * Get the attributes that are encrypted.
     *
     * @return array
     */
    public function getEncryptAttributes()
    {
        return property_exists($this, 'encrypt') ? $this->encrypt : [];
    }
}
