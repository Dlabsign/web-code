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
            ['kode_soal', 'integer'],
            ['nim', 'string', 'max' => 50],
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
    protected function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByNim($this->nim);
        }
        return $this->_user;
    }
    /**
     * Validasi semester dengan data di DB
     */
    public function validateKodeSoal($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            $kodeSoal = DetailSoal::find()->where(['kode_soal' => $this->kode_soal])->one();

            if (!$user || !$kodeSoal) {
                $this->addError($attribute, 'NIM atau Kode Soal salah.');
            }
        }
    }


    /**
     * Proses login
     */
    public function login()
    {
        if ($this->validate()) {
            // login user (tanpa rememberMe, session sampai browser ditutup)
            return Yii::$app->user->login($this->getUser(), 0);
        }
        return false;
    }

    /**
     * Ambil user berdasarkan NIM
     */
}
