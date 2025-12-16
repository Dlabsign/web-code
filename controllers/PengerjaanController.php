<?php

namespace app\controllers;

use app\models\DetailSoal;
use app\models\Jadwal;
use app\models\Pengerjaan;
use app\models\PengerjaanSearch;
use Yii;
use yii\filters\AccessControl;
use yii\web\Response;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;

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
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'], // aksi yang dibatasi
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // hanya pengguna login
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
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

        // Buat token terenkripsi untuk link supaya URL tidak menampilkan id/kode secara terang-terangan
        $params = [
            'kode_soal' => $soal->kode_soal,
            'soal_id' => $soal->id,
        ];
        $token = base64_encode(Yii::$app->security->encryptByPassword(Json::encode($params), $this->secretKey));

        // Kirim ke view
        return $this->render('peraturan', [
            'soal' => $soal,
            'token' => $token,
        ]);
    }


    // public function actionRun()
    // {
    //     Yii::$app->response->format = Response::FORMAT_JSON;
    //     $sql = Yii::$app->request->post('code');

    //     if (empty($sql)) {
    //         return ['output' => "ERROR: Query kosong"];
    //     }

    //     try {
    //         $command = Yii::$app->db->createCommand($sql);
    //         // lama
    //         // if (preg_match('/^\s*select/i', $sql)) {
    //         //     $result = $command->queryAll();
    //         //     $output = print_r($result, true);
    //         // } else {
    //         //     $affected = $command->execute();
    //         //     $output = "Query OK, $affected row(s) affected";
    //         // }

    //         if (preg_match('/^\s*select/i', $sql)) {
    //             $result = $command->queryAll();

    //             if (empty($result)) {
    //                 $output = "Tidak ada data ditemukan.";
    //             } else {
    //                 $headers = array_keys($result[0]);
    //                 $html = "<table border='1' cellpadding='4' cellspacing='0'><tr>";
    //                 foreach ($headers as $h) {
    //                     $html .= "<th>{$h}</th>";
    //                 }
    //                 $html .= "</tr>";
    //                 foreach ($result as $row) {
    //                     $html .= "<tr>";
    //                     foreach ($row as $val) {
    //                         $html .= "<td>" . htmlspecialchars($val) . "</td>";
    //                     }
    //                     $html .= "</tr>";
    //                 }
    //                 $html .= "</table>";
    //                 $output = $html;
    //             }
    //         } else {
    //             $affected = $command->execute();
    //             $output = "Query OK, $affected row(s) affected";
    //         }


    //         return ['output' => $output];
    //     } catch (\yii\db\Exception $e) {
    //         $errorInfo = $e->errorInfo;

    //         if ($errorInfo && isset($errorInfo[1])) {
    //             // format mirip MySQL
    //             $output = "ERROR {$errorInfo[1]} ({$errorInfo[0]}): {$errorInfo[2]}";
    //         } else {
    //             $output = "ERROR: " . $e->getMessage();
    //         }

    //         return ['output' => $output];
    //     }
    // }
    // public function actionRunCpp()
    // {
    //     $code = Yii::$app->request->post('code');
    //     // Cegah eksekusi asli
    //     if (empty($code)) {
    //         return $this->asJson(['output' => "Tidak ada kode untuk dijalankan."]);
    //     }
    //     // Simulasi output berdasar isi kode
    //     $simulasi = "";
    //     // Contoh sederhana: deteksi perintah "cout"
    //     if (strpos($code, 'cout') !== false) {
    //         // Tangkap teks setelah cout
    //         preg_match_all('/cout\s*<<\s*["\']([^"\']+)["\']/', $code, $matches);
    //         if (!empty($matches[1])) {
    //             $simulasi = implode("\n", $matches[1]);
    //         } else {
    //             $simulasi = "Output simulasi: cout terdeteksi, tapi tidak ada teks yang dicetak.";
    //         }
    //     } elseif (strpos($code, 'for') !== false) {
    //         $simulasi = "Simulasi: perulangan for() terdeteksi. Program berjalan tanpa error.";
    //     } elseif (strpos($code, 'if') !== false) {
    //         $simulasi = "Simulasi: kondisi if() terdeteksi. Semua berjalan lancar.";
    //     } else {
    //         $simulasi = "Simulasi C++ berhasil dijalankan.\nTidak ada output spesifik terdeteksi.";
    //     }

    //     return $this->asJson(['output' => $simulasi]);
    // }

    public function actionRunCpp()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $code = Yii::$app->request->post('code');
        $input = Yii::$app->request->post('input');

        $tmpDir = sys_get_temp_dir();
        $cppFile = $tmpDir . '/temp.cpp';
        $exeFile = $tmpDir . '/temp.out';

        file_put_contents($cppFile, $code);

        // Kompilasi pakai path absolut G++
        $compileCmd = "\"C:\\MinGW\\bin\\g++.exe\" \"$cppFile\" -o \"$exeFile\" 2>&1";
        $compileOutput = shell_exec($compileCmd);

        if (!file_exists($exeFile)) {
            return ['output' => "❌ Compile error:\n" . $compileOutput];
        }

        // Jalankan program dengan input
        $descriptorSpec = [
            0 => ["pipe", "r"],  // stdin
            1 => ["pipe", "w"],  // stdout
            2 => ["pipe", "w"]   // stderr
        ];

        $process = proc_open("\"$exeFile\"", $descriptorSpec, $pipes);
        if (is_resource($process)) {
            fwrite($pipes[0], $input);
            fclose($pipes[0]);

            $output = stream_get_contents($pipes[1]);
            $error = stream_get_contents($pipes[2]);

            fclose($pipes[1]);
            fclose($pipes[2]);
            proc_close($process);

            @unlink($cppFile);
            @unlink($exeFile);

            if ($error) {
                return ['output' => "⚠️ Runtime error:\n" . $error];
            }

            return ['output' => $output ?: "Program tidak menghasilkan output."];
        }

        return ['output' => "❌ Gagal menjalankan program."];
    }
    public function actionRunMysql()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $sql = Yii::$app->request->post('code');

        if (empty($sql)) {
            return ['output' => "ERROR: Query kosong"];
        }

        try {
            $command = Yii::$app->db->createCommand($sql);

            // Jika query SELECT
            if (preg_match('/^\s*(select|show|describe|explain)/i', $sql)) {
                $result = $command->queryAll();
                return [
                    'output' => 'Query OK',
                    'rows' => count($result),
                    'data' => $result
                ];
            }

            // Query non-SELECT
            $affected = $command->execute();
            return ['output' => "Query OK, $affected row(s) affected"];
        } catch (\yii\db\Exception $e) {
            $errorInfo = $e->errorInfo;
            if ($errorInfo && isset($errorInfo[1])) {
                $output = "ERROR {$errorInfo[1]} ({$errorInfo[0]}): {$errorInfo[2]}";
            } else {
                $output = "ERROR: " . $e->getMessage();
            }
            return ['output' => $output];
        }
    }




    // public function actionMulai($kode_soal, $soal_id = null)
    // {
    //     $mahasiswa = \app\models\Mahasiswa::findOne(Yii::$app->user->id);
    //     if (!$mahasiswa) {
    //         throw new \yii\web\NotFoundHttpException("Mahasiswa tidak ditemukan.");
    //     }

    //     // Ambil semua soal
    //     $soalList = \app\models\DetailSoal::find()
    //         ->where(['kode_soal' => $kode_soal])
    //         ->orderBy(['id' => SORT_ASC])
    //         ->all();

    //     if (empty($soalList)) {
    //         throw new \yii\web\NotFoundHttpException("Soal tidak ditemukan untuk kode soal ini.");
    //     }

    //     $soalPertama = reset($soalList);
    //     $this->view->params['soal'] = $soalPertama;

    //     // ==== PROSES SIMPAN JAWABAN ====
    //     if (Yii::$app->request->isPost) {
    //         $jawabanArr = Yii::$app->request->post('jawaban', []);

    //         // Cek apakah jumlah soal sama dengan jumlah jawaban terisi
    //         $jumlahSoal = count($soalList);
    //         $jumlahTerisi = 0;

    //         foreach ($soalList as $soal) {
    //             $idSoal = $soal->id;
    //             if (!empty(trim($jawabanArr[$idSoal] ?? ''))) {
    //                 $jumlahTerisi++;
    //             }
    //         }

    //         // Jika ada jawaban kosong
    //         if ($jumlahTerisi < $jumlahSoal) {
    //             Yii::$app->session->setFlash(
    //                 'error',
    //                 'Semua soal harus dijawab sebelum menyimpan. (' . ($jumlahSoal - $jumlahTerisi) . ' soal belum dijawab)'
    //             );
    //             return $this->redirect(['pengerjaan/mulai', 'kode_soal' => $kode_soal, 'soal_id' => $soal_id]);
    //         }

    //         // Jika semua soal terisi, lanjut simpan
    //         $totalDisimpan = 0;

    //         foreach ($jawabanArr as $soalId => $jawabanTeks) {
    //             $soalId = (int)$soalId;
    //             $jawabanTeks = trim($jawabanTeks);

    //             $p = \app\models\Pengerjaan::findOne([
    //                 'mahasiswa_id' => $mahasiswa->id,
    //                 'soal_id' => $soalId,
    //             ]);

    //             if (!$p) {
    //                 $p = new \app\models\Pengerjaan();
    //                 $p->mahasiswa_id = $mahasiswa->id;
    //                 $p->soal_id = $soalId;
    //                 $p->kode_soal = $kode_soal;
    //             }

    //             $p->jawaban_teks = $jawabanTeks;
    //             date_default_timezone_set('Asia/Jakarta');

    //             // $p->waktu_pengumpulan = date('Y-m-d H:i:s', time());

    //             $p->waktu_pengumpulan = date('Y-m-d H:i:s');

    //             if ($p->save(false)) {
    //                 $totalDisimpan++;
    //             }
    //         }

    //         Yii::$app->session->setFlash('success', 'Semua jawaban berhasil disimpan (' . $totalDisimpan . ' soal).');
    //         return $this->redirect(['pengerjaan/mulai', 'kode_soal' => $kode_soal, 'soal_id' => $soal_id]);
    //     }

    //     // ==== PREFILL JAWABAN ====
    //     $existingAnswers = [];
    //     $saved = \app\models\Pengerjaan::find()
    //         ->where(['mahasiswa_id' => $mahasiswa->id, 'kode_soal' => $kode_soal])
    //         ->all();

    //     foreach ($saved as $row) {
    //         $existingAnswers[(int)$row->soal_id] = $row->jawaban_teks;
    //     }

    //     // ==== DEFAULT SOAL YANG AKTIF ====
    //     if ($soal_id === null && !empty($soalList)) {
    //         $soal_id = $soalPertama->id;
    //     }

    //     return $this->render('mulai', [
    //         'model' => new \app\models\Pengerjaan(),
    //         'soalList' => $soalList,
    //         'existingAnswers' => $existingAnswers,
    //     ]);
    // }


    // public function actionMulai($kode_soal, $soal_id = null)
    // {


    //     $mahasiswa = \app\models\Mahasiswa::findOne(Yii::$app->user->id);
    //     if (!$mahasiswa) {
    //         throw new \yii\web\NotFoundHttpException("Mahasiswa tidak ditemukan.");
    //     }
    //     // Ambil semua soal
    //     $soalList = \app\models\DetailSoal::find()
    //         ->where(['kode_soal' => $kode_soal])
    //         ->orderBy(['id' => SORT_ASC])
    //         ->all();

    //     if (empty($soalList)) {
    //         throw new \yii\web\NotFoundHttpException("Soal tidak ditemukan untuk kode soal ini.");
    //     }

    //     $soalPertama = reset($soalList);
    //     $this->view->params['soal'] = $soalPertama;

    //     // ==== PROSES SIMPAN JAWABAN ====
    //     if (Yii::$app->request->isPost) {
    //         $jawabanArr = Yii::$app->request->post('jawaban', []);
    //         $jumlahSoal = count($soalList);
    //         $jumlahTerisi = 0;
    //         $totalDisimpan = 0;

    //         foreach ($soalList as $soal) {
    //             $idSoal = $soal->id;
    //             $jawabanTeks = trim($jawabanArr[$idSoal] ?? '');

    //             // Hitung jumlah yang diisi
    //             if ($jawabanTeks !== '') {
    //                 $jumlahTerisi++;

    //                 // Simpan atau update jawaban
    //                 $p = \app\models\Pengerjaan::findOne([
    //                     'mahasiswa_id' => $mahasiswa->id,
    //                     'soal_id' => $idSoal,
    //                 ]);

    //                 if (!$p) {
    //                     $p = new \app\models\Pengerjaan();
    //                     $p->mahasiswa_id = $mahasiswa->id;
    //                     $p->soal_id = $idSoal;
    //                     $p->kode_soal = $kode_soal;
    //                 }

    //                 $p->jawaban_teks = $jawabanTeks;
    //                 date_default_timezone_set('Asia/Jakarta');
    //                 $p->waktu_pengumpulan = date('Y-m-d H:i:s');

    //                 if ($p->save(false)) {
    //                     $totalDisimpan++;
    //                 }
    //             }
    //         }

    //         // Beri notifikasi sesuai kondisi
    //         if ($jumlahTerisi < $jumlahSoal) {
    //             Yii::$app->session->setFlash(
    //                 'warning',
    //                 'Beberapa soal belum dijawab (' . ($jumlahSoal - $jumlahTerisi) . ' soal belum dijawab). ' .
    //                     'Jawaban yang sudah diisi telah disimpan.'
    //             );
    //         } else {
    //             Yii::$app->session->setFlash(
    //                 'success',
    //                 'Semua jawaban berhasil disimpan (' . $totalDisimpan . ' soal).'
    //             );
    //         }

    //         return $this->redirect(['pengerjaan/mulai', 'kode_soal' => $kode_soal, 'soal_id' => $soal_id]);
    //     }

    //     // ==== PREFILL JAWABAN ====
    //     $existingAnswers = [];
    //     $saved = \app\models\Pengerjaan::find()
    //         ->where(['mahasiswa_id' => $mahasiswa->id, 'kode_soal' => $kode_soal])
    //         ->all();

    //     foreach ($saved as $row) {
    //         $existingAnswers[(int)$row->soal_id] = $row->jawaban_teks;
    //     }

    //     // ==== DEFAULT SOAL YANG AKTIF ====
    //     if ($soal_id === null && !empty($soalList)) {
    //         $soal_id = $soalPertama->id;
    //     }

    //     return $this->render('mulai', [
    //         'model' => new \app\models\Pengerjaan(),
    //         'soalList' => $soalList,
    //         'existingAnswers' => $existingAnswers,
    //     ]);
    // }

    private $secretKey = 'kunci_rahasia_tugas_akhir_anda';

    public function actionMulai($token)
    {
        // ==== 1. PROSES DEKRIPSI TOKEN ====
        try {
            // Decode Base64 dulu, baru Decrypt
            $decryptedData = Yii::$app->security->decryptByPassword(base64_decode($token), $this->secretKey);

            if ($decryptedData === false) {
                throw new \Exception("Gagal mendekripsi data.");
            }

            // Ubah JSON string kembali menjadi Array
            $params = Json::decode($decryptedData);

            // Ambil variabel dari hasil dekripsi
            $kode_soal = $params['kode_soal'] ?? null;
            $soal_id = $params['soal_id'] ?? null;

            if (!$kode_soal) {
                throw new \yii\web\NotFoundHttpException("Data token tidak lengkap.");
            }

        } catch (\Exception $e) {
            throw new \yii\web\BadRequestHttpException("Token URL tidak valid atau sudah kadaluarsa.");
        }

        // ==== LOGIKA ASLI ANDA DI BAWAH INI (TIDAK BANYAK BERUBAH) ====

        $mahasiswa = \app\models\Mahasiswa::findOne(Yii::$app->user->id);
        if (!$mahasiswa) {
            throw new \yii\web\NotFoundHttpException("Mahasiswa tidak ditemukan.");
        }

        // Ambil semua soal
        $soalList = \app\models\DetailSoal::find()
            ->where(['kode_soal' => $kode_soal])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        if (empty($soalList)) {
            throw new \yii\web\NotFoundHttpException("Soal tidak ditemukan untuk kode soal ini.");
        }

        $soalPertama = reset($soalList);
        $this->view->params['soal'] = $soalPertama;

        // ==== PROSES SIMPAN JAWABAN ====
        if (Yii::$app->request->isPost) {
            $jawabanArr = Yii::$app->request->post('jawaban', []);
            $jumlahSoal = count($soalList);
            $jumlahTerisi = 0;
            $totalDisimpan = 0;

            foreach ($soalList as $soal) {
                $idSoal = $soal->id;
                $jawabanTeks = trim($jawabanArr[$idSoal] ?? '');

                if ($jawabanTeks !== '') {
                    $jumlahTerisi++;
                    $p = \app\models\Pengerjaan::findOne([
                        'mahasiswa_id' => $mahasiswa->id,
                        'soal_id' => $idSoal,
                    ]);

                    if (!$p) {
                        $p = new \app\models\Pengerjaan();
                        $p->mahasiswa_id = $mahasiswa->id;
                        $p->soal_id = $idSoal;
                        $p->kode_soal = $kode_soal;
                    }

                    $p->jawaban_teks = $jawabanTeks;
                    date_default_timezone_set('Asia/Jakarta');
                    $p->waktu_pengumpulan = date('Y-m-d H:i:s');

                    if ($p->save(false)) {
                        $totalDisimpan++;
                    }
                }
            }

            if ($jumlahTerisi < $jumlahSoal) {
                Yii::$app->session->setFlash('warning', 'Beberapa soal belum dijawab. Jawaban tersimpan.');
            } else {
                Yii::$app->session->setFlash('success', 'Semua jawaban berhasil disimpan.');
            }

            // ==== MODIFIKASI REDIRECT (ENKRIPSI ULANG) ====
            // Kita harus mengenkripsi lagi parameter untuk redirect
            $newParams = [
                'kode_soal' => $kode_soal,
                'soal_id' => $soal_id // Menggunakan ID yang sedang aktif
            ];
            $newToken = base64_encode(Yii::$app->security->encryptByPassword(Json::encode($newParams), $this->secretKey));

            return $this->redirect(['pengerjaan/mulai', 'token' => $newToken]);
        }

        // ==== PREFILL JAWABAN ====
        $existingAnswers = [];
        $saved = \app\models\Pengerjaan::find()
            ->where(['mahasiswa_id' => $mahasiswa->id, 'kode_soal' => $kode_soal])
            ->all();

        foreach ($saved as $row) {
            $existingAnswers[(int) $row->soal_id] = $row->jawaban_teks;
        }

        // ==== DEFAULT SOAL YANG AKTIF ====
        if ($soal_id === null && !empty($soalList)) {
            $soal_id = $soalPertama->id;
        }

        return $this->render('mulai', [
            'model' => new \app\models\Pengerjaan(),
            'soalList' => $soalList,
            'existingAnswers' => $existingAnswers,
            // Kirim token juga ke view jika diperlukan untuk link navigasi (next/prev)
            'currentKodeSoal' => $kode_soal,
            'secretKey' => $this->secretKey, // Hati-hati mengirim ini, sebaiknya buat helper di View
            'token' => $token,
        ]);
    }

    // public function actionMulai($data)
    // {
    //     // 1. BARU: Kembalikan karakter Base64 asli
    //     $base64Data = strtr($data, '-_~', '+/=');

    //     // 2. Dekripsi (gunakan $base64Data, bukan $data)
    //     $decryptedJson = Yii::$app->security->decryptByKey($base64Data, 'sistemlab');

    //     // 3. Ubah string JSON kembali menjadi array PHP
    //     $decryptedData = json_decode($decryptedJson, true);

    //     // 4. Cek data (logika ini sekarang akan berhasil)
    //     if ($decryptedData === null || !is_array($decryptedData) || !isset($decryptedData['kode'])) {
    //         throw new \yii\web\BadRequestHttpException("Link praktikum tidak valid.");
    //     }

    //     // Ekstrak data (ini tetap sama)
    //     $kode_soal = $decryptedData['kode'];
    //     $soal_id   = $decryptedData['id'] ?? null;


    //     $mahasiswa = \app\models\Mahasiswa::findOne(Yii::$app->user->id);
    //     if (!$mahasiswa) {
    //         throw new \yii\web\NotFoundHttpException("Mahasiswa tidak ditemukan.");
    //     }
    //     // Ambil semua soal
    //     $soalList = \app\models\DetailSoal::find()
    //         ->where(['kode_soal' => $kode_soal])
    //         ->orderBy(['id' => SORT_ASC])
    //         ->all();

    //     if (empty($soalList)) {
    //         throw new \yii\web\NotFoundHttpException("Soal tidak ditemukan untuk kode soal ini.");
    //     }

    //     $soalPertama = reset($soalList);
    //     $this->view->params['soal'] = $soalPertama;

    //     // ==== PROSES SIMPAN JAWABAN ====
    //     if (Yii::$app->request->isPost) {
    //         $jawabanArr = Yii::$app->request->post('jawaban', []);
    //         $jumlahSoal = count($soalList);
    //         $jumlahTerisi = 0;
    //         $totalDisimpan = 0;

    //         foreach ($soalList as $soal) {
    //             $idSoal = $soal->id;
    //             $jawabanTeks = trim($jawabanArr[$idSoal] ?? '');

    //             // Hitung jumlah yang diisi
    //             if ($jawabanTeks !== '') {
    //                 $jumlahTerisi++;

    //                 // Simpan atau update jawaban
    //                 $p = \app\models\Pengerjaan::findOne([
    //                     'mahasiswa_id' => $mahasiswa->id,
    //                     'soal_id' => $idSoal,
    //                 ]);

    //                 if (!$p) {
    //                     $p = new \app\models\Pengerjaan();
    //                     $p->mahasiswa_id = $mahasiswa->id;
    //                     $p->soal_id = $idSoal;
    //                     $p->kode_soal = $kode_soal;
    //                 }

    //                 $p->jawaban_teks = $jawabanTeks;
    //                 date_default_timezone_set('Asia/Jakarta');
    //                 $p->waktu_pengumpulan = date('Y-m-d H:i:s');

    //                 if ($p->save(false)) {
    //                     $totalDisimpan++;
    //                 }
    //             }
    //         }

    //         // Beri notifikasi sesuai kondisi
    //         if ($jumlahTerisi < $jumlahSoal) {
    //             Yii::$app->session->setFlash(
    //                 'warning',
    //                 'Beberapa soal belum dijawab (' . ($jumlahSoal - $jumlahTerisi) . ' soal belum dijawab). ' .
    //                     'Jawaban yang sudah diisi telah disimpan.'
    //             );
    //         } else {
    //             Yii::$app->session->setFlash(
    //                 'success',
    //                 'Semua jawaban berhasil disimpan (' . $totalDisimpan . ' soal).'
    //             );
    //         }

    //         // --- UBAH: Bagian Redirect ---
    //         // Kita harus mengenkripsi ulang data untuk URL redirect
    //         $dataToRedirect = [
    //             'kode' => $kode_soal,
    //             'id'   => $soal_id
    //         ];

    //         $jsonToRedirect = json_encode($dataToRedirect);
    //         $encryptedRedirect = Yii::$app->security->encryptByKey($jsonToRedirect, 'sistemlab');

    //         // BARU: Buat URL-safe untuk redirect
    //         $urlSafeRedirect = strtr($encryptedRedirect, '+/=', '-_~');

    //         // Redirect dengan 'data' yang sudah URL-safe
    //         return $this->redirect(['pengerjaan/mulai', 'data' => $urlSafeRedirect]);
    //     }

    //     // ==== PREFILL JAWABAN ====
    //     $existingAnswers = [];
    //     $saved = \app\models\Pengerjaan::find()
    //         ->where(['mahasiswa_id' => $mahasiswa->id, 'kode_soal' => $kode_soal])
    //         ->all();

    //     foreach ($saved as $row) {
    //         $existingAnswers[(int)$row->soal_id] = $row->jawaban_teks;
    //     }

    //     // ==== DEFAULT SOAL YANG AKTIF ====
    //     if ($soal_id === null && !empty($soalList)) {
    //         $soal_id = $soalPertama->id;
    //     }

    //     // --- UBAH: Bagian Render ---
    //     // Sangat disarankan mengirim 'activeSoalId' agar view tahu
    //     // soal mana yang harus ditampilkan/di-highlight
    //     return $this->render('mulai', [
    //         'model' => new \app\models\Pengerjaan(),
    //         'soalList' => $soalList,
    //         'existingAnswers' => $existingAnswers,
    //         'activeSoalId' => $soal_id // <-- TAMBAHKAN INI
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
