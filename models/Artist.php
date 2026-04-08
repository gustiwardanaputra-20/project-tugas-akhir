<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Artist extends ActiveRecord
{
    public static function tableName()
    {
        return 'artists';
    }

    public function rules()
    {
    return [
        [['name','username','password','usia','pengalaman','keterampilan','wilayah_id','kecamatan_id','gaji'], 'required'],

        ['username', 'unique'],

        [['usia','pengalaman','wilayah_id','kecamatan_id'], 'integer'],

        ['gaji', 'number'],

        // 🔥 validasi usia
        ['usia', 'integer', 'min' => 18, 'max' => 60],

        // 🔥 validasi pengalaman
        ['pengalaman', 'integer', 'min' => 0, 'max' => 40],

        // 🔥 validasi logika pengalaman
        ['pengalaman', 'validatePengalaman'],
    ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'username' => 'Username',
            'password' => 'Password',
            'price_per_day' => 'Price Per Day',
            'experience_years' => 'Experience Years',
            'rating' => 'Rating',
            'gaji' => 'Gaji',
            'pengalaman' => 'Pengalaman',
            'usia' => 'Usia',
            'keterampilan' => 'Keterampilan',
            'wilayah' => 'Wilayah',
            'kecamatan' => 'Kecamatan',
            'alamat lengkap' => 'Alamat Lengkap',
            'kontak' => 'Kontak',
        ];
    }
    public function getWilayah()
    {
    return $this->hasOne(\app\models\Wilayah::class, ['id' => 'wilayah_id']);
    }

    public function getKecamatan()
    {
    return $this->hasOne(\app\models\Kecamatan::class, ['id' => 'kecamatan_id']);
    }

    public function setPassword($password)
    {
    $this->password = Yii::$app->security->generatePasswordHash($password);
    }
    public function validatePengalaman($attribute, $params)
    {
    if ($this->pengalaman > ($this->usia - 15)) {
        $this->addError($attribute, 'Pengalaman tidak masuk akal');
    }
    }
    public function validatePassword($password)
    {
    return Yii::$app->security->validatePassword($password, $this->password);
    }

}
