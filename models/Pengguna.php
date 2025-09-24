<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pengguna".
 *
 * @property int $id
 * @property string $password
 * @property int $type
 * @property string $username
 * @property int|null $semester
 * @property string|null $lab_id
 * @property string $created_at
 * @property string $update_at
 * @property int|null $flag
 * @property int|null $nim
 */
class Pengguna extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pengguna';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['semester', 'lab_id', 'flag', 'nim'], 'default', 'value' => null],
            [['password', 'type', 'username'], 'required'],
            [['type', 'semester', 'flag', 'nim'], 'integer'],
            [['created_at', 'update_at'], 'safe'],
            [['password', 'username'], 'string', 'max' => 255],
            [['lab_id'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'password' => 'Password',
            'type' => 'Type',
            'username' => 'Username',
            'semester' => 'Semester',
            'lab_id' => 'Lab ID',
            'created_at' => 'Created At',
            'update_at' => 'Update At',
            'flag' => 'Flag',
            'nim' => 'Nim',
        ];
    }

}
