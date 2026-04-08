<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Orders extends ActiveRecord
{
    // =========================
    // STATUS (WAJIB KONSISTEN)
    // =========================
    const STATUS_PENDING   = 'pending';
    const STATUS_DITERIMA  = 'diterima';
    const STATUS_DITOLAK   = 'ditolak';
    const STATUS_SELESAI   = 'selesai';

    public static function tableName()
    {
        return 'orders';
    }

    public function rules()
    {
        return [

            // Default status
            ['status', 'default', 'value' => self::STATUS_PENDING],

            // Required
            [['artist_id', 'nama_pelanggan', 'alamat', 'nomor_telepon', 'tanggal_pesan', 'durasi_hari', 'user_id'], 'required'],

            // Tipe data
            [['artist_id', 'durasi_hari', 'user_id'], 'integer'],
            [['tanggal_pesan', 'created_at'], 'safe'],

            // String
            [['status'], 'string'],
            [['nama_pelanggan'], 'string', 'max' => 100],
            [['alamat'], 'string', 'max' => 255],
            [['nomor_telepon'], 'string', 'max' => 50],

            // 🔥 VALIDASI STATUS (FIX ERROR KAMU)
            ['status', 'in', 'range' => array_keys(self::getStatusList())],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'artist_id' => 'ID ART',
            'nama_pelanggan' => 'Nama Pemesan',
            'alamat' => 'Alamat',
            'nomor_telepon' => 'Nomor Telepon',
            'tanggal_pesan' => 'Tanggal Pesan',
            'durasi_hari' => 'Durasi Hari',
            'status' => 'Status',
            'created_at' => 'Dibuat Pada',
            'user_id' => 'ID User',
        ];
    }

    // =========================
    // LIST STATUS
    // =========================
    public static function getStatusList()
    {
        return [
            self::STATUS_PENDING   => 'Menunggu',
            self::STATUS_DITERIMA  => 'Diterima',
            self::STATUS_DITOLAK   => 'Ditolak',
            self::STATUS_SELESAI   => 'Selesai',
        ];
    }

    public function displayStatus()
    {
        return self::getStatusList()[$this->status] ?? '-';
    }

    // =========================
    // RELASI
    // =========================
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getArtist()
    {
        return $this->hasOne(Artist::class, ['id' => 'artist_id']);
    }
    public static function getBadgeClass($status)
    {
    $status = strtolower($status);

    return match ($status) {
        'pending'   => 'bg-warning text-dark',
        'diterima'  => 'bg-success',           
        'ditolak'   => 'bg-danger',            
        default     => 'bg-secondary',
    };
    }
}