<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/sql/sql.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
?>

<h3>Kerjakan Soal</h3>

<?php $kodeSoalParam = Yii::$app->request->get('kode_soal'); ?>

<?php if (!empty($soalList)): ?>
    <div class="row">
        <!-- KIRI: Daftar Soal -->
        <div class="col-md-4">
            <div class="list-group">
                <?php foreach ($soalList as $index => $soal): ?>
                    <button type="button"
                        class="list-group-item list-group-item-action soal-tab"
                        data-target="soal-<?= $index ?>">
                        <b>Soal <?= $index + 1 ?></b><br>
                        <small><?= Html::encode($soal->teks_soal) ?></small>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- KANAN: Code Editor (Satu form untuk semua soal) -->
        <div class="col-md-8">
            <?php $form = ActiveForm::begin([
                'action' => ['pengerjaan/mulai', 'kode_soal' => $kodeSoalParam],
                'method' => 'post',
                'options' => ['id' => 'jawaban-form']
            ]); ?>

            <?php foreach ($soalList as $index => $soal):
                $soalId = $soal->id ?? $soal->soal_id;
                $prefill = isset($existingAnswers[$soalId]) ? $existingAnswers[$soalId] : '';
            ?>
                <div id="soal-<?= $index ?>" class="soal-content" style="display:none;">
                    <div class="mb-3 p-3 border rounded">
                        <p><b>Teks Soal:</b> <?= Html::encode($soal->teks_soal) ?></p>

                        <!-- textarea name 'jawaban[soal_id]' agar controller dapat array jawaban -->
                        <textarea name="jawaban[<?= $soalId ?>]" id="editor-<?= $index ?>" class="form-control" rows="12"><?= Html::encode($prefill) ?></textarea>

                        <!-- Output container -->
                        <div id="output-<?= $index ?>" class="mt-3 p-2 border rounded bg-light"
                            style="min-height:100px; font-family:monospace; white-space:pre-wrap;"></div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="d-flex justify-content-between mt-2">
                <?= Html::submitButton('Simpan Semua Jawaban', ['class' => 'btn btn-success', 'id' => 'save-all']) ?>
                <?= Html::button('Run Soal Saat Ini', ['class' => 'btn btn-primary', 'id' => 'run-current']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

<?php else: ?>
    <p style="color:red;">Soal tidak ditemukan.</p>
<?php endif; ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Init CodeMirror editors for each textarea
        const editors = [];
        <?php foreach ($soalList as $index => $soal): ?>
            editors[<?= $index ?>] = CodeMirror.fromTextArea(
                document.getElementById("editor-<?= $index ?>"), {
                    lineNumbers: true,
                    mode: "text/x-sql",
                    theme: "default"
                }
            );
        <?php endforeach; ?>

        // tampilkan soal pertama
        const soalContents = document.querySelectorAll('.soal-content');
        if (soalContents.length > 0) soalContents[0].style.display = 'block';

        // navigasi soal
        document.querySelectorAll(".soal-tab").forEach(btn => {
            btn.addEventListener("click", function() {
                document.querySelectorAll(".soal-content").forEach(div => div.style.display = "none");
                document.getElementById(this.dataset.target).style.display = "block";
            });
        });

        // sebelum submit form, sinkronkan semua editor ke textarea supaya POST kirim nilai terbaru
        document.getElementById('jawaban-form').addEventListener('submit', function(e) {
            for (let i = 0; i < editors.length; i++) {
                const ta = document.getElementById('editor-' + i);
                if (ta && editors[i]) ta.value = editors[i].getValue();
            }
            // biarkan form submit normal
        });

        // Run saat tombol Run Soal Saat Ini diklik -> ambil editor yang sedang tampil
        document.getElementById('run-current').addEventListener('click', function() {
            // cari indeks soal yang sedang tampil
            let visibleIndex = -1;
            for (let i = 0; i < soalContents.length; i++) {
                if (soalContents[i].style.display !== 'none') {
                    visibleIndex = i;
                    break;
                }
            }
            if (visibleIndex === -1) return alert('Pilih soal dulu.');

            // sinkronkan editor ke textarea
            const ta = document.getElementById('editor-' + visibleIndex);
            ta.value = editors[visibleIndex].getValue();

            // eksekusi via AJAX ke actionRun
            const code = ta.value;
            const outputDiv = document.getElementById('output-' + visibleIndex);
            outputDiv.textContent = 'Running SQL...\n\n' + code;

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