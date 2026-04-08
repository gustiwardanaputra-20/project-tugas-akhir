<?php

namespace app\models;

use yii\db\ActiveRecord;

class Kecamatan extends ActiveRecord
{
    public static function tableName()
    {
        return 'kecamatan';
    }

    public function rules()
    {
        return [
            [['wilayah_id', 'nama_kecamatan'], 'required'],
            [['wilayah_id'], 'integer'],
            [['nama_kecamatan'], 'string', 'max' => 100],
        ];
    }

    public function getWilayah()
    {
        return $this->hasOne(Wilayah::class, ['id' => 'wilayah_id']);
    }
}