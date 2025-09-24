<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "matakuliah".
 *
 * @property int $id
 * @property string $nama
 * @property int $semester
 * @property string|null $created_at
 * @property int|null $flag
 */
class Matakuliah extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'matakuliah';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at', 'flag'], 'default', 'value' => null],
            [['nama', 'semester'], 'required'],
            [['semester', 'flag'], 'integer'],
            [['created_at'], 'safe'],
            [['nama'], 'string', 'max' => 255],
            [['nama'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama' => 'Nama',
            'semester' => 'Semester',
            'created_at' => 'Created At',
            'flag' => 'Flag',
        ];
    }

}
