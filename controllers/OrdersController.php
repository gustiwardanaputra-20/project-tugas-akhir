<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Artist;
use yii\web\NotFoundHttpException;
use app\models\Orders;
use yii\helpers\ArrayHelper;
use app\models\Wilayah;
use app\models\Kecamatan;

class OrdersController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionPesanArt()
    {
        $wilayah   = Yii::$app->request->get('wilayah');
        $kecamatan = Yii::$app->request->get('kecamatan');

        $wilayahList = ArrayHelper::map(
            Wilayah::find()->all(),
            'id',
            'nama_wilayah'
        );

        $kecamatanList = [];

        if ($wilayah) {
            $kecamatanList = ArrayHelper::map(
                Kecamatan::find()
                    ->where(['wilayah_id' => $wilayah])
                    ->all(),
                'id',
                'nama_kecamatan'
            );
        }

        $artists = [];

        if ($wilayah && $kecamatan) {
            $artists = Artist::find()
                ->where([
                    'wilayah_id'   => $wilayah,
                    'kecamatan_id' => $kecamatan,
                ])
                ->all();
        }

        return $this->render('pesan_art', compact(
            'wilayah',
            'kecamatan',
            'wilayahList',
            'kecamatanList',
            'artists'
        ));
    }

    public function actionGetKecamatan($wilayah_id)
    {
        $data = Kecamatan::find()
            ->where(['wilayah_id' => $wilayah_id])
            ->all();

        $result = [];

        foreach ($data as $d) {
            $result[] = [
                'id' => $d->id,
                'nama' => $d->nama_kecamatan
            ];
        }

        return $this->asJson($result);
    }

    public function actionCreate($id)
    {
        $artist = Artist::findOne($id);

        if (!$artist) {
            throw new NotFoundHttpException('ART tidak ditemukan');
        }

        $order = new Orders();

        // 🔥 JIKA SUBMIT FORM
        if ($order->load(Yii::$app->request->post())) {

            // validasi tanggal
            if (empty($order->tanggal_pesan)) {
                Yii::$app->session->setFlash('error', 'Tanggal harus diisi');
                return $this->refresh();
            }

            // 🔥 CEK DOUBLE BOOKING
            // 🔥 HITUNG RANGE TANGGAL BARU
            $tanggalMulai = $order->tanggal_pesan;
            $tanggalSelesai = date('Y-m-d', strtotime($tanggalMulai . ' + ' . ($order->durasi_hari - 1) . ' days'));

            // 🔥 AMBIL SEMUA ORDER ART YANG MASIH AKTIF
            $orders = Orders::find()
                ->where(['artist_id' => $artist->id])
                ->andWhere(['in', 'status', ['pending', 'diterima']])
                ->all();

            $tabrakan = false;

            foreach ($orders as $o) {

                $start = $o->tanggal_pesan;
                $end   = date('Y-m-d', strtotime($start . ' + ' . ($o->durasi_hari - 1) . ' days'));

                // 🔥 CEK OVERLAP
                if ($tanggalMulai <= $end && $tanggalSelesai >= $start) {
                    $tabrakan = true;
                    break;
                }
            }

            if ($tabrakan) {
                Yii::$app->session->setFlash('error', 'ART tidak tersedia pada rentang tanggal tersebut.');
                return $this->refresh();
            }

            // 🔥 SET DATA
            $order->artist_id = $artist->id;
            $order->user_id   = Yii::$app->user->id;
            $order->status    = 'pending';

            if ($order->save()) {
                Yii::$app->session->setFlash('success', 'Pesanan berhasil!');
                return $this->redirect(['/user/dashboard']);
            } else {
                var_dump($order->errors); die;
            }
        }

        // 🔥 INI YANG KAMU LUPA (PENTING BANGET)
        return $this->render('create', [
            'artist' => $artist,
            'order'  => $order,
        ]);
    }
    public function actionSaw()
    {
    $wilayahUser   = Yii::$app->request->get('wilayah');
    $kecamatanUser = Yii::$app->request->get('kecamatan');

    if (!$wilayahUser || !$kecamatanUser) {
        return $this->redirect(['/orders/pesan-art']);
    }

    // ambil semua ART (tidak difilter!)
    $artists = Artist::find()->asArray()->all();

    if (empty($artists)) {
        Yii::$app->session->setFlash('error', 'Belum ada ART');
        return $this->redirect(['/orders/pesan-art']);
    }

    /* ===============================
       HITUNG NILAI LOKASI
       =============================== */
    foreach ($artists as &$a) {

        if ($a['wilayah_id'] == $wilayahUser && $a['kecamatan_id'] == $kecamatanUser) {
            $a['lokasi'] = 3;
        } elseif ($a['wilayah_id'] == $wilayahUser) {
            $a['lokasi'] = 2;
        } else {
            $a['lokasi'] = 1;
        }
    }
    unset($a);

    /* ===============================
       KRITERIA SAW
       =============================== */
    $criteria = [
        'gaji'         => ['type' => 'cost',    'weight' => 0.2],
        'pengalaman'   => ['type' => 'benefit', 'weight' => 0.2],
        'keterampilan' => ['type' => 'benefit', 'weight' => 0.2],
        'usia'         => ['type' => 'cost',    'weight' => 0.1],
        'lokasi'       => ['type' => 'benefit', 'weight' => 0.3],
    ];

    /* ===============================
       NORMALISASI
       =============================== */
    $max = $min = [];

    foreach ($criteria as $key => $c) {
        $values = array_column($artists, $key);
        $max[$key] = max($values);
        $min[$key] = min($values);
    }

    /* ===============================
       HITUNG NILAI AKHIR
       =============================== */
    foreach ($artists as &$a) {
        $score = 0;

        foreach ($criteria as $key => $c) {

            if ($c['type'] === 'benefit') {
                $r = $a[$key] / $max[$key];
            } else {
                $r = $min[$key] / $a[$key];
            }

            $score += $c['weight'] * $r;
        }

        $a['score'] = round($score, 4);
    }
    unset($a);

    /* ===============================
       SORTING RANKING
       =============================== */
    usort($artists, function ($a, $b) {
        return $b['score'] <=> $a['score'];
    });

    /* ===============================
       KIRIM KE VIEW
       =============================== */
    $wilayahModel = \app\models\Wilayah::findOne($wilayahUser);
    $kecamatanModel = \app\models\Kecamatan::findOne($kecamatanUser);

    return $this->render('saw', [
        'artists'   => $artists,
        'wilayah'   => $wilayahModel->nama_wilayah ?? '-',
        'kecamatan' => $kecamatanModel->nama_kecamatan ?? '-',
    ]);
    }
    public function actionRiwayat()
    {
    $userId = Yii::$app->user->id;

    $orders = Orders::find()
        ->alias('o')
        ->select([
            'o.*',
            'a.name AS artist_name'
        ])
        ->leftJoin('artists a', 'a.id = o.artist_id')
        ->where(['o.user_id' => $userId])
        ->orderBy(['o.id' => SORT_DESC])
        ->asArray() // 🔥 WAJIB karena pakai alias
        ->all();

    return $this->render('riwayat', [
        'orders' => $orders
    ]);
    }
    public function actionStatus()
    {
    $userId = Yii::$app->user->id;

    $orders = Orders::find()
        ->alias('o')
        ->select([
            'o.*',
            'a.name AS art_nama' // 🔥 sesuai view kamu
        ])
        ->leftJoin('artists a', 'a.id = o.artist_id')
        ->where(['o.user_id' => $userId])
        ->orderBy(['o.created_at' => SORT_DESC])
        ->asArray() // 🔥 WAJIB karena pakai alias
        ->all();

    return $this->render('status', [
        'orders' => $orders,
    ]);
    }
    public function actionSelesai($id)
    {
    $userId = Yii::$app->user->id;

    // ambil order milik user
    $order = Orders::findOne([
        'id' => $id,
        'user_id' => $userId
    ]);

    if (!$order) {
        throw new NotFoundHttpException('Pesanan tidak ditemukan');
    }

    // hanya bisa jika status diterima
    if ($order->status !== 'diterima') {
        Yii::$app->session->setFlash('error', 'Pesanan belum diterima');
        return $this->redirect(['status']);
    }

    // update status
    $order->status = 'selesai';
    $order->save(false);

    Yii::$app->session->setFlash('success', 'Pesanan selesai');
    return $this->redirect(['status']);
    }
}