<?php

use yii\helpers\Html;

$this->title = 'Peraturan Praktikum';
?>

<div class="min-h-screen d-flex justify-content-center align-items-center bg-gray-800 py-5">
    <div class="card shadow-lg border-0 rounded-4 w-75">
        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                <!-- Kolom kiri: Informasi Peserta -->
                <div class="col-md-4">
                    <div class="border rounded-4 bg-white p-4 shadow-sm h-100">
                        <h5 class="text-secondary mb-3">
                            <i class="bi bi-person-badge me-2"></i>Informasi Peserta
                        </h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>NIM:</strong> <?= Html::encode(Yii::$app->user->identity->nim ?? '-') ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Sesi:</strong> <?= Html::encode($Detail->jadwal->sesi ?? '-') ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Kode Soal:</strong> <?= Html::encode($Detail->kode_soal ?? '-') ?>
                            </li>
                        </ul>
                    </div>
                    <h3 class="text-center mt-4 text-primary fw-bold">
                        <i class="bi bi-journal-check me-2"></i>
                        Pastikan Data Anda Sudah Benar
                    </h3>
                </div>
                <div class="col-md-8">
                    <div class="bg-white border rounded-4 p-4 shadow-sm">
                        <ol class="text-lg">
                            <li>1. Sebelum memasuki ruangan, harap mengumpulkan laporan terlebih dahulu.</li>
                            <li>2. Kerjakan soal dengan teliti.</li>
                            <li>3. Peserta ujian diharapkan memasuki ruangan 10 menit sebelum waktu pelaksanaan dimulai.</li>
                            <li>4. Dilarang menggunakan <b>ChatGPT</b> atau sejenisnya.</li>
                            <li>5. Dilarang membuka handphone, kecuali ada panggilan darurat.</li>
                            <li>6. Segala bentuk kecurangan akan berakibat pada nilai akhir praktikum.</li>
                            <li>7. Dilarang membuka modul kecuali dipersilakan oleh asisten laboratorium.</li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <?php if ($soal): ?>
                    <!-- <?= Html::a(
                                '<i class="bi bi-play-circle me-2"></i>Mulai Praktikum',
                                ['pengerjaan/mulai', 'soal_id' => $soal->id ?? $soal->soal_id, 'kode_soal' => $soal->kode_soal],
                                ['class' => 'flex w-full justify-center rounded-lg bg-amber-500 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-amber-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-600 transition duration-200']
                            ) ?> -->
                    <?php

                    // 1. Siapkan data
                    $id_soal_asli = $soal->id ?? $soal->soal_id ?? null;
                    $dataToEncrypt = [
                        'kode' => $soal->kode_soal,
                        'id'   => $id_soal_asli
                    ];

                    // 2. Ubah array jadi string JSON
                    $jsonString = json_encode($dataToEncrypt);

                    // 3. Enkripsi string JSON
                    $encrypted = Yii::$app->security->encryptByKey($jsonString, 'sistemlab');

                    // 4. BARU: Buat string aman untuk URL
                    //    (Ganti '+', '/', '=' dengan karakter yang diizinkan oleh regex baru kita)
                    $urlSafeData = strtr($encrypted, '+/=', '-_~');

                    // 5. Buat link dengan data yang sudah aman
                    echo Html::a(
                        '<i class="bi bi-play-circle me-2"></i>Mulai Praktikum',
                        [
                            'pengerjaan/mulai',
                            'data' => $urlSafeData // <-- Gunakan data yang sudah URL-safe
                        ],
                        [
                            'class' => 'flex w-full justify-center rounded-lg bg-amber-500 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-amber-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-600 transition duration-200'
                        ]
                    );
                    ?>
                <?php else: ?>
                    <p class="text-danger fw-bold">Soal tidak ditemukan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css');
?>