<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/sql/sql.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
?>
<h3>Kerjakan Soal</h3>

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

        <!-- KANAN: Code Editor -->
        <div class="col-md-8">
            <?php foreach ($soalList as $index => $soal): ?>
                <div id="soal-<?= $index ?>" class="soal-content" style="display:none;">
                    <div class="mb-3 p-3 border rounded">
                        <p><b>Teks Soal:</b> <?= Html::encode($soal->teks_soal) ?></p>

                        <?php $form = ActiveForm::begin([
                            'action' => [
                                'pengerjaan/mulai',
                                'soal_id' => $soal->id ?? $soal->soal_id,
                                'kode_soal' => $soal->kode_soal
                            ],
                            'method' => 'post'
                        ]); ?>

                        <?= $form->field($model, 'jawaban_teks')
                            ->textarea(['id' => 'code-editor-' . $index]) ?>

                        <div class="form-group mt-2 d-flex justify-content-between">
                            <?= Html::submitButton('Simpan Jawaban', ['class' => 'btn btn-success']) ?>
                            <button type="button" class="btn btn-primary run-btn" data-editor="<?= $index ?>">Run</button>
                        </div>

                        <!-- Output container -->
                        <div id="output-<?= $index ?>" class="mt-3 p-2 border rounded bg-light"
                            style="min-height:100px; font-family:monospace; white-space:pre-wrap;"></div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php else: ?>
    <p style="color:red;">Soal tidak ditemukan.</p>
<?php endif; ?>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Init CodeMirror
        const editors = [];
        <?php foreach ($soalList as $index => $soal): ?>
            editors[<?= $index ?>] = CodeMirror.fromTextArea(
                document.getElementById("code-editor-<?= $index ?>"), {
                    lineNumbers: true,
                    mode: "text/x-sql",
                    theme: "default"
                }
            );
        <?php endforeach; ?>

        // Default tampilkan soal pertama
        let firstSoal = document.querySelector(".soal-content");
        if (firstSoal) firstSoal.style.display = "block";

        // Navigasi soal
        document.querySelectorAll(".soal-tab").forEach(btn => {
            btn.addEventListener("click", function() {
                document.querySelectorAll(".soal-content").forEach(div => div.style.display = "none");
                document.getElementById(this.dataset.target).style.display = "block";
            });
        });

        // Run button handler
        document.querySelectorAll(".run-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                const idx = this.dataset.editor;
                const code = editors[idx].getValue();
                const outputDiv = document.getElementById("output-" + idx);

                outputDiv.textContent = "Running SQL...\n\n" + code;

                // Eksekusi via AJAX ke server
                fetch('<?= \yii\helpers\Url::to(['pengerjaan/run']) ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
                        },
                        body: new URLSearchParams({
                            code: code
                        })
                    })
                    .then(res => res.json().catch(() => {
                        return {
                            output: "Server Error"
                        }
                    }))
                    .then(data => {
                        outputDiv.textContent = data.output;
                    })
                    .catch(err => {
                        outputDiv.textContent = "Error: " + err;
                    });
            });
        });

    });
</script>