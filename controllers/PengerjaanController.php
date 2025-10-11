<?php

namespace app\controllers;

use app\models\DetailSoal;
use app\models\Pengerjaan;
use app\models\PengerjaanSearch;
use Yii;
use yii\web\Response;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PengerjaanController implements the CRUD actions for Pengerjaan model.
 */
class PengerjaanController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex($kode_soal = null, $id = null)
    {
        $soal = null;

        // Ambil berdasarkan kode soal kalau ada
        if ($kode_soal !== null) {
            $soal = \app\models\DetailSoal::findOne(['kode_soal' => $kode_soal]);
            if (!$soal) {
                throw new \yii\web\NotFoundHttpException("Soal dengan kode {$kode_soal} tidak ditemukan.");
            }
        }
        // Kalau tidak ada kode_soal, tapi ada id
        elseif ($id !== null) {
            $soal = \app\models\DetailSoal::findOne($id);
            if (!$soal) {
                throw new \yii\web\NotFoundHttpException("Soal dengan ID {$id} tidak ditemukan.");
            }
        } else {
            throw new \yii\web\BadRequestHttpException("Parameter kode_soal atau id harus disertakan.");
        }

        // Kirim ke layout (untuk navbar)
        Yii::$app->view->params['soal'] = $soal;

        // Kirim ke view
        return $this->render('peraturan', [
            'soal' => $soal,
        ]);
    }


    public function actionRun()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $sql = Yii::$app->request->post('code');

        if (empty($sql)) {
            return ['output' => "ERROR: Query kosong"];
        }

        try {
            $command = Yii::$app->db->createCommand($sql);

            if (preg_match('/^\s*select/i', $sql)) {
                $result = $command->queryAll();
                $output = print_r($result, true);
            } else {
                $affected = $command->execute();
                $output = "Query OK, $affected row(s) affected";
            }

            return ['output' => $output];
        } catch (\yii\db\Exception $e) {
            $errorInfo = $e->errorInfo;

            if ($errorInfo && isset($errorInfo[1])) {
                // format mirip MySQL
                $output = "ERROR {$errorInfo[1]} ({$errorInfo[0]}): {$errorInfo[2]}";
            } else {
                $output = "ERROR: " . $e->getMessage();
            }

            return ['output' => $output];
        }
    }
    public function actionMulai($kode_soal, $soal_id = null)
    {
        $mahasiswa = \app\models\Mahasiswa::findOne(Yii::$app->user->id);
        if (!$mahasiswa) {
            throw new \yii\web\NotFoundHttpException("Mahasiswa tidak ditemukan.");
        }

        $soalList = \app\models\DetailSoal::find()
            ->where([
                // 'sesi_id' => $mahasiswa->sesi_id,
                'kode_soal' => $kode_soal,
            ])->all();

        if (empty($soalList)) {
            throw new \yii\web\NotFoundHttpException("Soal tidak ditemukan untuk sesi ini.");
        }

        // ambil soal pertama untuk navbar
        $soal = reset($soalList);
        $this->view->params['soal'] = $soal;

        // jika POST: proses penyimpanan untuk semua jawaban (array 'jawaban')
        if (Yii::$app->request->isPost) {
            $jawabanArr = Yii::$app->request->post('jawaban', []);
            foreach ($jawabanArr as $soalId => $jawabanTeks) {
                // normalisasi id jadi integer
                $soalId = (int)$soalId;
                // temukan existing record (update) atau buat baru (insert)
                $p = \app\models\Pengerjaan::findOne([
                    'mahasiswa_id' => $mahasiswa->id,
                    'soal_id' => $soalId,
                ]);
                if (!$p) {
                    $p = new \app\models\Pengerjaan();
                    $p->mahasiswa_id = $mahasiswa->id;
                    $p->soal_id = $soalId;
                    $p->kode_soal = $kode_soal;
                }
                $p->jawaban_teks = $jawabanTeks;
                $p->waktu_pengumpulan = date('Y-m-d H:i:s');
                $p->save(false);
            }

            Yii::$app->session->setFlash('success', 'Jawaban berhasil disimpan');
            return $this->redirect([
                'pengerjaan/mulai',
                'kode_soal' => $kode_soal,
                'soal_id' => $soal_id
            ]);
        }

        // Ambil jawaban yang sudah tersimpan untuk prefill
        $existingAnswers = [];
        $saved = \app\models\Pengerjaan::find()
            ->where(['mahasiswa_id' => $mahasiswa->id, 'kode_soal' => $kode_soal])
            ->all();
        foreach ($saved as $row) {
            $existingAnswers[(int)$row->soal_id] = $row->jawaban_teks;
        }

        return $this->render('mulai', [
            'model' => new \app\models\Pengerjaan(),
            'soalList' => $soalList,
            'existingAnswers' => $existingAnswers,
        ]);
    }

    // public function actionMulai($kode_soal, $soal_id = null)
    // {
    //     $mahasiswa = \app\models\Mahasiswa::findOne(Yii::$app->user->id);
    //     if (!$mahasiswa) {
    //         throw new \yii\web\NotFoundHttpException("Mahasiswa tidak ditemukan.");
    //     }

    //     $soalList = \app\models\DetailSoal::find()
    //         ->where([
    //             // 'sesi_id' => $mahasiswa->sesi_id,
    //             'kode_soal' => $kode_soal,
    //         ])
    //         ->all();

    //     if (empty($soalList)) {
    //         throw new \yii\web\NotFoundHttpException("Soal tidak ditemukan untuk sesi ini.");
    //     }

    //     // Ambil salah satu soal (misalnya soal pertama untuk ditampilkan di navbar)
    //     $soal = reset($soalList);

    //     // kirim ke layout main.php agar navbar bisa pakai
    //     $this->view->params['soal'] = $soal;

    //     $model = new \app\models\Pengerjaan();
    //     $model->kode_soal = $kode_soal;
    //     $model->mahasiswa_id = Yii::$app->user->id;
    //     $model->soal_id = $soal_id ?? ($soal->id ?? $soal->soal_id);

    //     if ($model->load(Yii::$app->request->post())) {
    //         $model->waktu_pengumpulan = date('Y-m-d H:i:s');
    //         if ($model->save()) {
    //             Yii::$app->session->setFlash('success', 'Jawaban berhasil disimpan');
    //             // redirect ulang ke halaman yang sama supaya tetap di "mulai"
    //             return $this->redirect([
    //                 'pengerjaan/mulai',
    //                 'soal_id' => $model->soal_id,
    //                 'kode_soal' => $kode_soal
    //             ]);
    //         }
    //     }

    //     return $this->render('mulai', [
    //         'model' => $model,
    //         'soalList' => $soalList, // seluruh soal dalam satu sesi
    //     ]);
    // }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new Pengerjaan();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Pengerjaan::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
