<?php

use aneeshikmat\yii2\Yii2TimerCountDown\Yii2TimerCountDown;
use app\models\Jadwal;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Pengerjaan Soal";
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/sql/sql.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.14/mode/clike/clike.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/theme/material-darker.min.css');


date_default_timezone_set('Asia/Jakarta');

// $jadwal = Jadwal::find()
//     ->where(['tanggal_jadwal' => date('Y-m-d')])
//     ->orderBy(['waktu_mulai' => SORT_ASC])
//     ->one();

$jadwal = Jadwal::find()
    ->where(['<=', 'tanggal_jadwal', date('Y-m-d')])
    ->orderBy(['tanggal_jadwal' => SORT_DESC])
    ->one();

$waktuMulai = strtotime($jadwal->tanggal_jadwal . ' ' . $jadwal->waktu_mulai) * 1000;
$waktuSelesai = strtotime($jadwal->tanggal_jadwal . ' ' . $jadwal->waktu_selesai) * 1000;
$waktuSekarang = time() * 1000;

// $data_from_url = Yii::$app->request->get('data');
?>

<style>
    .list-group {
        height: calc(90vh - 100px);
        overflow-y: auto;
        background: #0f172a;
        border-right: 1px solid #1e293b;
    }

    .list-group::-webkit-scrollbar {
        width: 6px;
    }

    .list-group::-webkit-scrollbar-thumb {
        background: #334155;
        border-radius: 3px;
    }

    .soal-tab {
        transition: 0.2s;
        background: transparent;
        color: gray;
        border: none;
    }

    .soal-tab.active {
        background: #1e3a8a;
        color: white;
        font-weight: 700;
        border-left: 4px solid #3b82f6;
        padding: 1.1rem 0;
    }

    .soal-tab:hover {
        background: #1d4ed8;
        color: #f8fafc;
    }

    .soal-content {
        background: #1e293b;
        border: 1px solid #334155;
        padding: 0.7rem;
        border-radius: 0.75rem;
        color: #e2e8f0;
    }

    .CodeMirror {
        border: 1px solid #475569;
        border-radius: 6px;
        height: 320px;
        background: #0f172a;
        color: white;
    }

    /* Tambahan agar teks di dalam editor juga putih */
    .CodeMirror-lines,
    .CodeMirror pre,
    .CodeMirror span {
        /* color: white !important; */
    }

    /* Kursor juga putih */
    .CodeMirror-cursor {
        border-left: 1px solid white !important;
    }

    .output-box {
        background: #0f172a;
        /* color: #e2e8f0; */
        border: 1px solid #334155;
        border-radius: 6px;
        padding: 12px;
        min-height: 120px;
    }

    .btn-success {
        background: #16a34a;
        border-color: #16a34a;
    }

    .btn-success:hover {
        background: #15803d;
    }

    .bg-yellow-600 {
        background-color: #ca8a04;
        color: white;
    }

    .bg-yellow-600:hover {
        background-color: #b45309;
    }

    .page-header {
        font-size: 1.8rem;
        font-weight: 600;
        color: #f1f5f9;
    }

    .text-gray-300 {
        color: #d1d5db;
    }

    .text-gray-400 {
        color: #94a3b8;
    }

    .layout-kanan {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        background: #1e293b;
    }

    .sql-result-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 8px;
        color: #e0e0e0;
        background-color: #1e1e1e;
        border: 1px solid #333;
    }

    .sql-result-table th,
    .sql-result-table td {
        border: 1px solid #333;
        padding: 6px 10px;
        text-align: left;
    }

    .sql-result-table th {
        background-color: #2c2c2c;
        color: #4fc3f7;
    }

    .sql-result-table tr:nth-child(even) {
        background-color: #252525;
    }
</style>

<div class="bg-gray-800 h-screen">
    <?php if (!empty($soalList)): ?>

        <div class="flex flex-row justify-between ">
            <!-- Sebelah Kiri -->
            <div class="col-md-3  d-flex flex-column justfiy-content-between">
                <div class="p-3">
                    <div style="padding: 5px; border: 1px solid #334155; border-radius: 6px; background: #fff; text-align: center; margin-bottom: 10px;">
                        <div id="timer" style="font-weight: bold; font-size: 1.2rem; color:red;">Loading...</div>
                    </div>
                    <div class="list-group ">
                        <?php foreach ($soalList as $index => $soal): ?>
                            <button type="button"
                                class="list-group-item soal-tab <?= $index === 0 ? 'active' : '' ?>"
                                data-target="soal-<?= $index ?>">
                                <div style="margin: 12px 0px;">
                                    <strong>Soal <?= $index + 1 ?></strong>
                                    <div class="smal px-2 text-sm  mt-1">
                                        <?= Html::encode($soal->teks_soal, 0,) ?>
                                    </div>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-2">
                        <?= Html::a('<i class="bi bi-box-arrow-right"></i> Logout', ['site/logout'], [
                            'class' => 'btn btn-danger w-75',
                            'data' => [
                                'confirm' => 'Yakin ingin logout?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>
                </div>


            </div>

            <div class="col-md-9 p-3">

                <?php
                $form = ActiveForm::begin([
                    'action' => [
                        'pengerjaan/mulai',
                        'soal_id' => $soal->id ?? $soal->soal_id,
                        'kode_soal' => $soal->kode_soal
                        // 'data' => $data_from_url // <-- Ini adalah perbaikannya
                    ],
                    'method' => 'post',
                    'options' => ['id' => 'jawaban-form']
                ]); ?>

                <?php foreach ($soalList as $index => $soal):
                    $soalId = $soal->id ?? $soal->soal_id;
                    $prefill = $existingAnswers[$soalId] ?? '';
                ?>
                    <div id="soal-<?= $index ?>" class="soal-content " style="<?= $index === 0 ? '' : 'display:none;' ?>">
                        <label class="text-gray-300 mb-2 fw-bold">Input:</label>
                        <?php
                        $type = (int) $soal->type; //Tipe integeerr
                        $bahasa = (int) $soal->bahasa; // Bahasa pemrograman
                        ?>
                        <!-- <?php var_dump($type) ?> -->
                        <?php if ($type === 1): ?>
                            <!-- Jika type = 1, gunakan textarea -->
                            <textarea
                                style="background:#0f172a; color:white; caret-color:white; border:1px solid #475569; border-radius:6px;"
                                name="jawaban[<?= $soalId ?>]" id="editor-<?= $index ?>" class="form-control"
                                rows="3"><?= Html::encode($prefill) ?></textarea>
                            <div class="mt-2">
                                <div class="mt-2">
                                    <label class="text-gray-300 mb-2 fw-bold">Output:</label>
                                    <?php if ($bahasa === 1): ?>
                                        <div id="output-sql-<?= $index ?>" class="output-box "></div>
                                    <?php else: ?>
                                        <div id="output-cpp-<?= $index ?>" class="output-box "></div>
                                    <?php endif; ?>
                                </div>

                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <?= Html::submitButton('<i class="bi bi-save"></i> Simpan Semua Jawaban', [
                                    'class' => 'btn btn-success'
                                ]) ?>
                                <?= Html::button('<i class="bi bi-play-circle"></i> Run', [
                                    'class' => 'btn bg-yellow-600 run-btn',
                                    'data-index' => $index
                                ]) ?>
                            </div>


                        <?php elseif ($type === 2): ?>
                            <!-- Jika type = 2, gunakan input text biasa -->
                            <input type="text" name="jawaban[<?= $soalId ?>]" id="editor-<?= $index ?>"
                                class="form-control" value="<?= Html::encode($prefill) ?>">
                            <div class="d-flex justify-content-between mt-4">
                                <?= Html::submitButton('<i class="bi bi-save"></i> Simpan Semua Jawaban', [
                                    'class' => 'btn btn-success'
                                ]) ?>
                            </div>
                        <?php else: ?>
                            <!-- Fallback kalau tipe tidak dikenali -->
                            <textarea name="jawaban[<?= $soalId ?>]" id="editor-<?= $index ?>" class="form-control"
                                rows="3" placeholder="Tipe soal tidak dikenali"><?= Html::encode($prefill) ?></textarea>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php ActiveForm::end(); ?>
            </div>

        </div>
    <?php else: ?>
        <div class="alert alert-danger text-center">Soal tidak ditemukan.</div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const editors = [];
        <?php foreach ($soalList as $index => $soal): ?>
            <?php if ((int)$soal->type === 1): ?>
                editors[<?= $index ?>] = CodeMirror.fromTextArea(
                    document.getElementById("editor-<?= $index ?>"), {
                        lineNumbers: true,
                        mode: "text/x-sql",
                        theme: "material-darker"
                    }
                );
            <?php else: ?>
                editors[<?= $index ?>] = {
                    getValue: () => document.getElementById("editor-<?= $index ?>").value
                };
            <?php endif; ?>
        <?php endforeach; ?>

        // Navigasi antar soal
        const soalTabs = document.querySelectorAll(".soal-tab");
        const soalContents = document.querySelectorAll(".soal-content");

        soalTabs.forEach((btn, i) => {
            btn.addEventListener("click", function() {
                soalTabs.forEach(b => b.classList.remove("active"));
                this.classList.add("active");

                soalContents.forEach(div => div.style.display = "none");
                document.getElementById(this.dataset.target).style.display = "block";
                setTimeout(() => editors[i].refresh(), 100);
            });
        });

        // Simpan semua jawaban
        document.getElementById('jawaban-form').addEventListener('submit', function() {
            editors.forEach((ed, i) => {
                document.getElementById('editor-' + i).value = ed.getValue();
            });
        });


        document.querySelectorAll('.run-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.dataset.index;
                const code = editors[index].getValue();
                const lang = <?= json_encode(array_map(fn($s) => (int)$s->bahasa, $soalList)) ?>[index];

                // Pilih output div berdasarkan bahasa
                const outputDiv = (lang === 1) ?
                    document.getElementById('output-sql-' + index) :
                    document.getElementById('output-cpp-' + index);

                outputDiv.innerHTML = `<pre class="text-gray-400">⏳ Menjalankan kode...</pre>`;

                // Tentukan URL sesuai bahasa
                const url = (lang === 1) ?
                    '<?= Url::to(['pengerjaan/run-mysql']) ?>' :
                    '<?= Url::to(['pengerjaan/run-cpp']) ?>';


                fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
                        },
                        body: new URLSearchParams({
                            code
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data || !data.output) {
                            outputDiv.innerHTML = `<pre class="text-red-400">❌ Tidak ada output</pre>`;
                            return;
                        }

                        if (lang === 1) {
                            // SQL
                            if (data.data && data.data.length > 0) {
                                let html = `<p class="text-green-400">${data.output} (${data.rows} row)</p>`;
                                html += `<table class="sql-result-table">
                        <thead><tr>${Object.keys(data.data[0]).map(k => `<th>${k}</th>`).join('')}</tr></thead>
                        <tbody>`;
                                data.data.forEach(row => {
                                    html += `<tr>${Object.values(row).map(v => `<td>${v}</td>`).join('')}</tr>`;
                                });
                                html += `</tbody></table>`;
                                outputDiv.innerHTML = html;
                            } else {
                                outputDiv.innerHTML = `<pre class="text-green-400">${data.output}</pre>`;
                            }
                        } else if (lang === 2) {
                            // C++
                            outputDiv.innerHTML = `<pre class="text-blue-400">${data.output}</pre>`;
                        }
                    })
                    .catch(err => {
                        outputDiv.innerHTML = `<pre class="text-red-400">❌ Error: ${err}</pre>`;
                    });
            });
        });
    });

    let waktuMulai = <?= $waktuMulai ?>;
    let waktuSelesai = <?= $waktuSelesai ?>;
    let now = <?= $waktuSekarang ?>;

    function updateTimer() {
        let timerEl = document.getElementById('timer');
        let diff, message;

        if (now < waktuMulai) {
            diff = waktuMulai - now;
            message = 'Mulai dalam';
        } else if (now >= waktuMulai && now < waktuSelesai) {
            diff = waktuSelesai - now;
            message = '';
        } else {
            timerEl.innerText = 'Waktu Telah Habis';
            clearInterval(timerInterval);
            return;
        }

        let totalSeconds = Math.floor(diff / 1000);
        let hours = Math.floor(totalSeconds / 3600);
        let minutes = Math.floor((totalSeconds % 3600) / 60);
        let seconds = totalSeconds % 60;

        timerEl.innerText = message + '' +
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        now += 1000; // increment waktu setiap detik
    }

    // tampil awal
    updateTimer();
    // update tiap detik
    let timerInterval = setInterval(updateTimer, 1000);
</script>