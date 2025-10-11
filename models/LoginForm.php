<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm untuk autentikasi mahasiswa
 */
class LoginForm extends Model
{
    public $nim;
    public $kode_soal;

    private $_user = false;

    /**
     * Rules validasi form
     */
    public function rules()
    {
        return [
            [['nim', 'kode_soal'], 'required'],
            ['nim', 'string', 'max' => 50],
            ['kode_soal', 'integer'],
            ['kode_soal', 'validateKodeSoal'],
        ];
    }

    /**
     * Label atribut
     */
    public function attributeLabels()
    {
        return [
            'nim' => 'NIM',
            'kode_soal' => 'Kode Soal',
        ];
    }

    /**
     * Ambil user berdasarkan NIM
     */
    // protected function getUser()
    // {
    //     if ($this->_user === false) {
    //         $this->_user = Mahasiswa::findOne(['nim' => $this->nim]);
    //     }
    //     return $this->_user;
    // }

    protected function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByNim($this->nim);
        }
        return $this->_user;
    }


    /**
     * Validasi kode soal dengan data mahasiswa
     */
    public function validateKodeSoal($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            // if (!$mahasiswa) {
            //     $this->addError('nim', 'NIM tidak terdaftar.');
            //     return;
            // }

            // // cek apakah kode_soal di tabel mahasiswa sesuai
            // if (empty($mahasiswa->kode_soal) || $mahasiswa->kode_soal != $this->kode_soal) {
            //     $this->addError($attribute, 'Kode Soal tidak sesuai dengan data mahasiswa.');
            // }

            if (!$user) {
                $this->addError('nim', 'NIM tidak terdaftar.');
                return;
            }

            if (empty($user->kode_soal) || $user->kode_soal != $this->kode_soal) {
                $this->addError($attribute, 'Kode Soal tidak sesuai dengan data mahasiswa.');
            }
        }
    }

    /**
     * Proses login
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), 0);
        }
        return false;
    }
}
