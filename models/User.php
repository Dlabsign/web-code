<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Model User untuk autentikasi.
 * Menggunakan tabel mahasiswa, login via NIM + Semester.
 */
class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'mahasiswa';
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByNim($nim)
    {
        // kalau tetap mau filter flag, pakai: ['nim' => $nim, 'flag' => 1]
        return static::findOne(['nim' => $nim]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return true;
    }

    public function validateNim($nim)
    {
        return $this->nim === $nim;
    }

    public function validateKodeSoal($kode_soal)
    {
        return (string)$this->kode_soal === (string)$kode_soal;
    }
}
