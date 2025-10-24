<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Mahasiswa;

class MahasiswaSearch extends Mahasiswa
{
    public function rules()
    {
        return [
            [['id', 'nim', 'semester', 'sesi_id', 'nilai', 'nilai_akhir',  'flag'], 'integer'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params, $formName = null)
    {
        $query = Mahasiswa::find()->where(['flag' => 1]);
        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'nim' => $this->nim,
            'semester' => $this->semester,
            'sesi_id' => $this->sesi_id,
            'nilai' => $this->nilai,
            'nilai_akhir' => $this->nilai_akhir,
            'flag' => $this->flag,
        ]);

        return $dataProvider;
    }
}
