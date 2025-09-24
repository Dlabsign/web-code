<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "jadwal".
 *
 * @property int $id
 * @property int $matakuliah_id
 * @property int $laboratorium_id
 * @property string $tanggal_jadwal
 * @property string $waktu_mulai
 * @property string $waktu_selesai
 * @property int $dibuat_oleh_staff_id
 * @property int $sesi
 * @property int|null $flag
 */
class Jadwal extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jadwal';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['flag'], 'default', 'value' => null],
            [['matakuliah_id', 'laboratorium_id', 'tanggal_jadwal', 'waktu_mulai', 'waktu_selesai', 'dibuat_oleh_staff_id', 'sesi'], 'required'],
            [['matakuliah_id', 'laboratorium_id', 'dibuat_oleh_staff_id', 'sesi', 'flag'], 'integer'],
            [['tanggal_jadwal', 'waktu_mulai', 'waktu_selesai'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'matakuliah_id' => 'Matakuliah ID',
            'laboratorium_id' => 'Laboratorium ID',
            'tanggal_jadwal' => 'Tanggal Jadwal',
            'waktu_mulai' => 'Waktu Mulai',
            'waktu_selesai' => 'Waktu Selesai',
            'dibuat_oleh_staff_id' => 'Dibuat Oleh Staff ID',
            'sesi' => 'Sesi',
            'flag' => 'Flag',
        ];
    }

}
