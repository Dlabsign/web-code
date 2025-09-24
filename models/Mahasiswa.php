<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mahasiswa".
 *
 * @property int $id
 * @property int $nim
 * @property int $semester
 * @property int $sesi_id
 * @property int $nilai
 * @property int $nilai_akhir
 * @property int $absensi
 * @property int $flag
 */
class Mahasiswa extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mahasiswa';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nim', 'semester', 'sesi_id', 'nilai', 'nilai_akhir', 'absensi', 'flag'], 'required'],
            [['nim', 'semester', 'sesi_id', 'nilai', 'nilai_akhir', 'absensi', 'flag'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nim' => 'Nim',
            'semester' => 'Semester',
            'sesi_id' => 'Sesi ID',
            'nilai' => 'Nilai',
            'nilai_akhir' => 'Nilai Akhir',
            'absensi' => 'Absensi',
            'flag' => 'Flag',
        ];
    }

}
