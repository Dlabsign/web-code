<?php

use app\models\Pengerjaan;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PengerjaanSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Pengerjaans';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pengerjaan-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Pengerjaan', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'soal_id',
            'mahasiswa_id',
            'waktu_pengumpulan',
            'jawaban_teks:ntext',
            //'jawaban_file',
            //'skor',
            //'umpan_balik:ntext',
            //'staff_check',
            //'flag',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Pengerjaan $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
