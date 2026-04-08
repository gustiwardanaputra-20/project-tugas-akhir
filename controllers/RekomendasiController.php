<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Artist;

class RekomendasiController extends Controller
{
    public function actionIndex()
    {
        $request = Yii::$app->request;

        /* ===============================
           INPUT LOKASI USER
        =============================== */
        $wilayahUser   = strtolower(trim($request->get('wilayah', '')));
        $kecamatanUser = strtolower(trim($request->get('kecamatan', '')));

        if ($wilayahUser === '' || $kecamatanUser === '') {
            Yii::$app->session->setFlash('error', 'Lokasi belum dipilih');
            return $this->redirect(['site/index']);
        }

        /* ===============================
           AMBIL DATA ART
        =============================== */
        $artists = Artist::find()->asArray()->all();

        if (empty($artists)) {
            Yii::$app->session->setFlash('error', 'Belum ada ART dalam sistem');
            return $this->redirect(['site/index']);
        }

        /* ===============================
           HITUNG NILAI LOKASI
           OPSI 1 (DISKRIT – AMAN AKADEMIK)
        =============================== */
        foreach ($artists as $i => $a) {

            $wArt = strtolower($a['wilayah']);
            $kArt = strtolower($a['kecamatan']);

            if ($wilayahUser === $wArt && $kecamatanUser === $kArt) {
                $lokasi = 3;
            } elseif ($wilayahUser === $wArt) {
                $lokasi = 2;
            } else {
                $lokasi = 1;
            }

            $artists[$i]['lokasi'] = $lokasi;
        }

        /* ===============================
           KRITERIA & BOBOT SAW
        =============================== */
        $criteria = [
            'gaji'         => ['type' => 'cost',    'weight' => 0.15],
            'pengalaman'   => ['type' => 'benefit', 'weight' => 0.20],
            'usia'         => ['type' => 'cost',    'weight' => 0.10],
            'keterampilan' => ['type' => 'benefit', 'weight' => 0.20],
            'lokasi'       => ['type' => 'benefit', 'weight' => 0.35],
        ];

        /* ===============================
           NORMALISASI (MIN & MAX)
        =============================== */
        $max = $min = [];

        foreach ($criteria as $key => $c) {
            $values = array_column($artists, $key);
            $max[$key] = max($values);
            $min[$key] = min($values);
        }

        /* ===============================
           HITUNG NILAI SAW
        =============================== */
        foreach ($artists as $i => $a) {

            $score = 0;

            foreach ($criteria as $key => $c) {

                if ($c['type'] === 'benefit') {
                    $r = $a[$key] / $max[$key];
                } else {
                    $r = $min[$key] / $a[$key];
                }

                $score += $c['weight'] * $r;
            }

            $artists[$i]['score'] = round($score, 4);
        }

        /* ===============================
           SORTING RANKING
        =============================== */
        usort($artists, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return $this->render('index', [
            'artists'       => $artists,
            'wilayahUser'   => $wilayahUser,
            'kecamatanUser' => $kecamatanUser,
        ]);
    }
}
