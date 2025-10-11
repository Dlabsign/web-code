<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Sistem Ujian Praktikum Berbasis Website';
?>

<div class="min-h-screen flex flex-row bg-red-600" >
    <!-- KIRI: Logo dan Deskripsi -->
    <div class="flex flex-col justify-center items-center text-white w-full lg:w-1/2 px-10 py-12">
        <img class="h-32 w-auto mb-6 drop-shadow-md" src="<?= Yii::getAlias('@web') ?>/images/logo.png" alt="Logo">
        <h1 class="text-4xl font-extrabold tracking-tight text-white text-center">
            <?= Html::encode($this->title) ?>
        </h1>
        <p class="mt-4 text-lg text-indigo-100 text-center leading-relaxed max-w-md">
            Silakan login menggunakan NIM dan kode soal untuk memulai ujian.
        </p>
    </div>

    <!-- KANAN: Form Login -->
    <div class="flex flex-col justify-center items-center  w-full lg:w-1/2 px-6 py-12">
        <div class="sm:mx-auto sm:w-full sm:max-w-md w-full">
            <div class="bg-white px-8 py-8 shadow-md rounded-2xl border border-gray-200 hover:shadow-xl transition duration-300">
                <!-- <h2 class="text-center text-2xl font-semibold text-gray-800 mb-6">Gunakan NIM & Kode Soal Anda</h2> -->

                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                    'options' => ['class' => 'space-y-6'],
                    'fieldConfig' => [
                        'template' => "<div class='mt-2'>{label}\n{input}\n<div class='text-red-500 text-sm mt-1'>{error}</div></div>",
                        'labelOptions' => ['class' => 'block text-sm font-semibold text-gray-700 mb-1'],
                    ],
                ]); ?>

                <?= $form->field($model, 'nim')->textInput([
                    'autofocus' => true,
                    'class' => 'block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:bg-white text-base transition duration-200',
                    'placeholder' => 'Masukkan NIM Anda',
                ]) ?>

                <?= $form->field($model, 'kode_soal')->input('number', [
                    'class' => 'block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:bg-white text-base transition duration-200',
                    'placeholder' => 'Masukkan Kode Soal',
                ]) ?>

                <div class="pt-4">
                    <?= Html::submitButton('Masuk Ke Sistem', [
                        'class' => 'flex w-full justify-center rounded-lg bg-amber-500 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-amber-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-600 transition duration-200',
                        'name' => 'login-button'
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>

            <p class="mt-6 text-center text-sm text-gray-50">
                &copy; <?= date('Y') ?> Fakultas Teknologi Elektro dan Informatika Cerdas
            </p>
        </div>
    </div>
</div>