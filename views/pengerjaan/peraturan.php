<?php


use yii\helpers\Url;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

?>


<h3>Peraturan Selama Praktikum Berlangsung</h3>
<ol>
    <li>Sebelum Memasuki ruangan harap mengumpulkan laporan terlebih dahulu</li>
    <li>Kerjakan Soal dengan teliti</li>
    <li>Peserta ujian diharapkan memasuki ruangan 10 menit sebelum waktu pelaksanaan dimulai</li>
    <li>Dilarang menggunakan ChatGPT atau sejenisnya</li>
    <li>Dilarang membuka Handphone, kecuali ada panggilan darurat</li>
    <li>Segala kecurangan akan berakibat pada nilai akhir praktikum</li>
    <li>Dilarang membuka Modul kecuali dipersilahkan oleh asisten laboratorium</li>
</ol>



<?php if ($soal): ?>

    <?= Html::a('Mulai', [
        'pengerjaan/mulai',
        'soal_id' => $soal->id ?? $soal->soal_id,
        'kode_soal' => $soal->kode_soal
    ], ['class' => 'btn btn-primary']) ?>
<?php else: ?>
    <p style="color:red;">Soal tidak ditemukan.</p>
<?php endif; ?>