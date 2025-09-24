<?php

namespace app\controllers;

use app\models\DetailSoal;
use app\models\Pengerjaan;
use app\models\PengerjaanSearch;
use Yii;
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

    /**
     * Lists all Pengerjaan models.
     *
     * @return string
     */
    public function actionIndex($kode_soal = null)
    {
        $soal = null;

        if ($kode_soal !== null) {
            $soal = \app\models\DetailSoal::findOne(['kode_soal' => $kode_soal]);

            if (!$soal) {
                throw new \yii\web\NotFoundHttpException("Soal dengan kode {$kode_soal} tidak ditemukan.");
            }
        }
        Yii::$app->view->params['soal'] = $soal;

        return $this->render('peraturan', [
            'soal' => $soal,
        ]);
    }



    // public function actionMulai($id)
    // {
    //     $model = new DetailSoal();
    //     $model->id = $id;
    //     $model->mahasiswa_id = Yii::$app->user->id;
    //     $model->waktu_pengumpulan = date('Y-m-d H:i:s');
    //     if ($model->load(Yii::$app->request->post()) && $model->save()) {
    //         Yii::$app->session->setFlash('success', 'Jawaban berhasil disimpan');
    //     }

    //     return $this->render('mulai', [
    //         'model' => $model,
    //     ]);
    // }
    // public function actionMulai($soal_id, $kode_soal)
    // {
    //     // ambil data mahasiswa yg login
    //     $mahasiswa = \app\models\Mahasiswa::findOne(Yii::$app->user->id);

    //     if (!$mahasiswa) {
    //         throw new \yii\web\NotFoundHttpException("Mahasiswa tidak ditemukan.");
    //     }

    //     // cari soal berdasarkan sesi_id mahasiswa dan kode_soal
    //     $soalList = \app\models\DetailSoal::find()
    //         ->where([
    //             'sesi_id' => $mahasiswa->sesi_id,
    //             'kode_soal' => $kode_soal,
    //         ])
    //         ->all();

    //     if (!$soalList) {
    //         throw new \yii\web\NotFoundHttpException("Soal tidak ditemukan untuk sesi ini.");
    //     }

    //     $model = new \app\models\Pengerjaan();
    //     $model->soal_id = $soal_id;
    //     $model->kode_soal = $kode_soal;
    //     $model->mahasiswa_id = Yii::$app->user->id;
    //     $model->waktu_pengumpulan = date('Y-m-d H:i:s');

    //     if ($model->load(Yii::$app->request->post()) && $model->save()) {
    //         Yii::$app->session->setFlash('success', 'Jawaban berhasil disimpan');
    //     }

    //     return $this->render('mulai', [
    //         'model' => $model,
    //         'soalList' => $soalList, // kirim soal ke view
    //     ]);
    // }


    public function actionMulai($kode_soal, $soal_id = null)
{
    $mahasiswa = \app\models\Mahasiswa::findOne(Yii::$app->user->id);
    if (!$mahasiswa) {
        throw new \yii\web\NotFoundHttpException("Mahasiswa tidak ditemukan.");
    }

    $soalList = \app\models\DetailSoal::find()
        ->where([
            'sesi_id' => $mahasiswa->sesi_id,
            'kode_soal' => $kode_soal,
        ])
        ->all();

    if (empty($soalList)) {
        throw new \yii\web\NotFoundHttpException("Soal tidak ditemukan untuk sesi ini.");
    }

    // Ambil salah satu soal (misalnya soal pertama untuk ditampilkan di navbar)
    $soal = reset($soalList);

    // kirim ke layout main.php agar navbar bisa pakai
    $this->view->params['soal'] = $soal;

    $model = new \app\models\Pengerjaan();
    $model->kode_soal = $kode_soal;
    $model->mahasiswa_id = Yii::$app->user->id;
    $model->soal_id = $soal_id ?? ($soal->id ?? $soal->soal_id);

    if ($model->load(Yii::$app->request->post())) {
        $model->waktu_pengumpulan = date('Y-m-d H:i:s');
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Jawaban berhasil disimpan');
            // redirect ulang ke halaman yang sama supaya tetap di "mulai"
            return $this->redirect([
                'pengerjaan/mulai',
                'soal_id' => $model->soal_id,
                'kode_soal' => $kode_soal
            ]);
        }
    }

    return $this->render('mulai', [
        'model' => $model,
        'soalList' => $soalList, // seluruh soal dalam satu sesi
    ]);
}



    /**
     * Displays a single Pengerjaan model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Pengerjaan model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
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

    /**
     * Updates an existing Pengerjaan model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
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

    /**
     * Deletes an existing Pengerjaan model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Pengerjaan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Pengerjaan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Pengerjaan::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
