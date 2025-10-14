<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Pengerjaan Soal";
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/sql/sql.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
?>

<style>
    /* gaya sama seperti versi kamu sebelumnya */
    .list-group {
        height: 100vh;
        background: #0f172a;
        border-right: 1px solid #1e293b;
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
        padding: 1.2rem;
        border-radius: 0.75rem;
        color: #e2e8f0;
    }

    .CodeMirror {
        border: 1px solid #475569;
        border-radius: 6px;
        height: 320px;
        background: #0f172a;
        color: #f1f5f9;
    }

    .output-box {
        background: #0f172a;
        color: #e2e8f0;
        border: 1px solid #334155;
        border-radius: 6px;
        padding: 12px;
        margin-top: 14px;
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
</style>

<div>
    <?php if (!empty($soalList)): ?>
        <div class="row g-0">
            <div class="col-md-3 bg-gray-800 d-flex flex-column justify-content-between">
                <div class="p-3">
                    <div class="list-group mt-3">
                        <?php foreach ($soalList as $index => $soal): ?>
                            <button type="button"
                                class="list-group-item soal-tab <?= $index === 0 ? 'active' : '' ?>"
                                data-target="soal-<?= $index ?>">
                                <div>
                                    <strong>Soal <?= $index + 1 ?></strong>
                                    <div class="small text-gray-400 mt-1">
                                        <?= Html::encode(mb_strimwidth($soal->teks_soal, 0, 60, '...')) ?>
                                    </div>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="p-3 text-center border-top border-gray-600">
                    <?= Html::a('<i class="bi bi-box-arrow-right"></i> Logout', ['site/logout'], [
                        'class' => 'btn btn-danger w-75',
                        'data' => [
                            'confirm' => 'Yakin ingin logout?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
            </div>

            <!-- Area pengerjaan -->
            <div class="col-md-9 p-4">
                <?php $form = ActiveForm::begin([
                    'action' => ['pengerjaan/mulai', 'kode_soal' => Yii::$app->request->get('kode_soal')],
                    'method' => 'post',
                    'options' => ['id' => 'jawaban-form']
                ]); ?>

                <?php foreach ($soalList as $index => $soal):
                    $soalId = $soal->id ?? $soal->soal_id;
                    $prefill = $existingAnswers[$soalId] ?? '';
                ?>
                    <div id="soal-<?= $index ?>" class="soal-content mb-4" style="<?= $index === 0 ? '' : 'display:none;' ?>">

                        <label class="text-gray-300 mb-2 fw-bold">Jawaban SQL Anda:</label>
                        <textarea name="jawaban[<?= $soalId ?>]" id="editor-<?= $index ?>" class="form-control"
                            rows="5"><?= Html::encode($prefill) ?></textarea>

                        <div id="output-<?= $index ?>" class="output-box mt-3"></div>

                        <div class="d-flex justify-content-between mt-4">
                            <?= Html::submitButton('<i class="bi bi-save"></i> Simpan Semua Jawaban', [
                                'class' => 'btn btn-success'
                            ]) ?>
                            <?= Html::button('<i class="bi bi-play-circle"></i> Jalankan SQL', [
                                'class' => 'btn bg-yellow-600 run-btn',
                                'data-index' => $index
                            ]) ?>
                        </div>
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
            editors[<?= $index ?>] = CodeMirror.fromTextArea(
                document.getElementById("editor-<?= $index ?>"), {
                    lineNumbers: true,
                    mode: "text/x-sql",
                    theme: "material-darker"
                }
            );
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

        // Jalankan SQL
        document.querySelectorAll('.run-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.dataset.index;
                const code = editors[index].getValue();
                const outputDiv = document.getElementById('output-' + index);
                outputDiv.textContent = 'Menjalankan SQL...\n\n' + code;

                fetch('<?= Url::to(['pengerjaan/run']) ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
                        },
                        body: new URLSearchParams({
                            code
                        })
                    })
                    .then(r => r.json())
                    .then(data => outputDiv.textContent = data.output)
                    .catch(err => outputDiv.textContent = 'Error: ' + err);
            });
        });


    });
</script>