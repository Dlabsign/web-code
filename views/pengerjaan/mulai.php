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
    /* === SIDEBAR KIRI === */
    .list-group {
        height: 100vh;
        /* overflow-y: auto; */
        background: #0f172a;
        /* biru tua gelap */
        border-right: 1px solid #1e293b;
    }

    .soal-tab {
        transition: all 0.2s ease-in-out;
        font-weight: 400;
        background-color: transparent;
        /* abu muda */
        color: gray;
        border: none;
    }

    .soal-tab.active {
        background-color: #1e3a8a;
        /* biru navy */
        color: white;
        /* putih */
        font-weight: 700;
        border-left: 4px solid #3b82f6;
        padding:1.1rem 0;
    }

    .soal-tab:hover {
        background-color: #1d4ed8;
        /* hover biru */
        color: #f8fafc;
    }

    /* === AREA KANAN === */
    .soal-content {
        background: #1e293b;
        /* latar belakang gelap */
        border: 1px solid #334155;
        padding: 1.2rem;
        border-radius: 0.75rem;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
        color: #e2e8f0;
    }

    .CodeMirror {
        border: 1px solid #475569;
        border-radius: 6px;
        height: 320px;
        font-size: 15px;
        background: #0f172a;
        color: #f1f5f9;
    }

    .output-box {
        background: #0f172a;
        color: #e2e8f0;
        border: 1px solid #334155;
        border-radius: 6px;
        padding: 12px 16px;
        margin-top: 14px;
        font-family: monospace;
        white-space: pre-wrap;
        min-height: 120px;
        box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.4);
    }

    /* === BUTTON === */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        padding: 8px 18px;
        transition: 0.25s all;
    }

    .btn-success {
        background-color: #16a34a;
        border-color: #16a34a;
        color: white;
    }

    .btn-success:hover {
        background-color: #15803d;
        border-color: #15803d;
    }

    .btn.bg-yellow-600 {
        background-color: #ca8a04;
        color: #fff;
    }

    .btn.bg-yellow-600:hover {
        background-color: #b45309;
        color: #fff;
    }

    /* === HEADER === */
    .page-header {
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: #f1f5f9;
    }

    /* === TEKS TAMBAHAN === */
    .text-gray-300 {
        color: #d1d5db !important;
    }

    .text-gray-400 {
        color: #94a3b8 !important;
    }
</style>

<div class="bg-gray-700">
    <?php $kodeSoalParam = Yii::$app->request->get('kode_soal'); ?>
    <?php if (!empty($soalList)): ?>
        <div class="row ">
            <!-- KIRI: Daftar Soal -->
            <div class="col-md-3 p-0 ">
                <div class="list-group shadow-sm ">
                    <?php foreach ($soalList as $index => $soal): ?>
                        <button type="button"
                            class="list-group-item list-group-item-action    hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium  text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800  soal-tab <?= $index === 0 ? 'active' : '' ?>"
                            data-target="soal-<?= $index ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <b>Soal <?= $index + 1 ?></b>
                                    <div class=" "><?= Html::encode($soal->teks_soal, 0, 50,) ?></div>
                                </div>
                                <i class="bi bi-chevron-right text-secondary"></i>
                            </div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- KANAN: Editor -->
            <div class="col-md-9 p-4">
                <?php $form = ActiveForm::begin([
                    'action' => ['pengerjaan/mulai', 'kode_soal' => $kodeSoalParam],
                    'method' => 'post',
                    'options' => ['id' => 'jawaban-form']
                ]); ?>

                <?php foreach ($soalList as $index => $soal):
                    $soalId = $soal->id ?? $soal->soal_id;
                    $prefill = isset($existingAnswers[$soalId]) ? $existingAnswers[$soalId] : '';
                ?>
                    <div id="soal-<?= $index ?>" class="soal-content" style="<?= $index === 0 ? '' : 'display:none;' ?>">
                        <h6 class="mb-2 text-gray-300 fw-bold">Jawaban SQL Anda:</h6>
                        <textarea name="jawaban[<?= $soalId ?>]" id="editor-<?= $index ?>" class="form-control"
                            rows="5"><?= Html::encode($prefill) ?></textarea>

                        <div id="output-<?= $index ?>" class="output-box mt-3"></div>

                        <div class="d-flex justify-content-between mt-4">
                            <?= Html::submitButton('<i class="bi bi-save"></i> Simpan Semua Jawaban', [
                                'class' => 'btn btn-success',
                                'id' => 'save-all'
                            ]) ?>
                            <?= Html::button('<i class="bi bi-play-circle"></i> Run', [
                                'class' => 'btn bg-yellow-600',
                                'id' => 'run-current'
                            ]) ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger shadow-sm">Soal tidak ditemukan.</div>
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

        const soalTabs = document.querySelectorAll(".soal-tab");
        const soalContents = document.querySelectorAll(".soal-content");

        soalTabs.forEach((btn, i) => {
            btn.addEventListener("click", function() {
                soalTabs.forEach(b => b.classList.remove("active"));
                this.classList.add("active");

                soalContents.forEach(div => div.style.display = "none");
                const target = document.getElementById(this.dataset.target);
                target.style.display = "block";

                // Perbaiki layout CodeMirror agar penomoran muncul sempurna
                setTimeout(() => editors[i].refresh(), 100);
            });
        });

        // Pastikan semua editor disimpan saat submit
        document.getElementById('jawaban-form').addEventListener('submit', function() {
            for (let i = 0; i < editors.length; i++) {
                const ta = document.getElementById('editor-' + i);
                if (ta && editors[i]) ta.value = editors[i].getValue();
            }
        });

        // Jalankan SQL saat tombol ditekan
        document.getElementById('run-current').addEventListener('click', function() {
            let visibleIndex = -1;
            soalContents.forEach((s, i) => {
                if (s.style.display !== 'none') visibleIndex = i;
            });
            if (visibleIndex === -1) return alert('Pilih soal dulu.');

            const ta = document.getElementById('editor-' + visibleIndex);
            ta.value = editors[visibleIndex].getValue();

            const code = ta.value;
            const outputDiv = document.getElementById('output-' + visibleIndex);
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
                .then(data => {
                    outputDiv.textContent = data.output;
                })
                .catch(err => {
                    outputDiv.textContent = 'Error: ' + err;
                });
        });
    });
</script>