<?php

namespace app\models;

use yii\db\ActiveRecord;

class Wilayah extends ActiveRecord
{
    public static function tableName()
    {
        return 'wilayah';
    }

    public function rules()
    {
        return [
            [['nama_wilayah'], 'required'],
            [['nama_wilayah'], 'string', 'max' => 100],
        ];
    }

    public function getKecamatan()
    {
        return $this->hasMany(Kecamatan::class, ['wilayah_id' => 'id']);
    }
}