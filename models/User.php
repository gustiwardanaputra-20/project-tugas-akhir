<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public function setPassword($password)
    {
    $this->password = Yii::$app->security->generatePasswordHash($password);
}

    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            [['nama','email','password'], 'required'],
            ['email', 'email'],
            ['email', 'unique'],
            [['nohp','wilayah'], 'safe'],
        ];
    }

    // 🔐 VALIDASI LOGIN
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    // ===== IdentityInterface =====
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return '';
    }

    public function validateAuthKey($authKey)
    {
        return true;
    }
}