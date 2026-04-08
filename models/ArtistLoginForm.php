<?php

namespace app\models;

use Yii;
use yii\base\Model;

class ArtistLoginForm extends Model
{
    public $username;
    public $password;

    private $_artist = false;

    public function rules()
    {
        return [
            [['username','password'], 'required'],
            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword($attribute)
    {
        $artist = $this->getArtist();

        if (!$artist || !$artist->validatePassword($this->password)) {
            $this->addError($attribute, 'Username atau password salah');
        }
    }

    public function login()
    {
        return $this->validate();
    }

    public function getArtist()
    {
        if ($this->_artist === false) {
            $this->_artist = Artist::findOne(['username'=>$this->username]);
        }
        return $this->_artist;
    }
}