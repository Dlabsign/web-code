<?php

namespace app\models;
use yii\behaviors\SluggableBehavior;
use Yii;

/**
 * This is the model class for table "detail_soal".
 *
 * @property int $id
 * @property int $matakuliah_id
 * @property int $sesi_id
 * @property int|null $bobot_soal
 * @property string|null $kode_soal
 * @property string $teks_soal
 * @property float $skor_maks
 * @property int|null $flag
 * @property string|null $nama_file
 * @property string|null $data
 */
class DetailSoal extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'detail_soal';
    }

    public function rules()
    {
        return [
            [['bobot_soal', 'kode_soal', 'flag', 'nama_file', 'data'], 'default', 'value' => null],
            [['matakuliah_id', 'sesi_id', 'teks_soal', 'skor_maks'], 'required'],
            [['matakuliah_id', 'sesi_id', 'bobot_soal', 'flag'], 'integer'],
            [['teks_soal', 'data'], 'string'],
            [['skor_maks'], 'number'],
            [['kode_soal'], 'string', 'max' => 50],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'matakuliah_id' => 'Matakuliah ID',
            'sesi_id' => 'Sesi ID',
            'bobot_soal' => 'Bobot Soal',
            'kode_soal' => 'Kode Soal',
            'teks_soal' => 'Teks Soal',
            'skor_maks' => 'Skor Maks',
            'flag' => 'Flag',
            'type' => 'Type',
            'nama_file' => 'Nama File',
            'data' => 'Data',
        ];
    }

    public function getMatakuliah()
    {
        return $this->hasOne(MataKuliah::class, ['id' => 'matakuliah_id']);
    }

    public function getJadwal()
    {
        return $this->hasOne(Jadwal::class, ['id' => 'sesi_id']);
    }
}
