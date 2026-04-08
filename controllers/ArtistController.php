<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Artist;
use app\models\Orders;
use app\models\Wilayah;
use app\models\Kecamatan;
use yii\helpers\ArrayHelper;
use app\models\ArtistLoginForm;
use yii\web\Response;

class ArtistController extends Controller
{
    // =========================
    // LIST ART
    // =========================
    public function actionIndex()
    {
        $artists = Artist::find()->all();

        return $this->render('index', [
            'artists' => $artists
        ]);
    }

    // =========================
    // REGISTER ART
    // =========================
    public function actionRegister()
    {
        $model = new Artist();

        $wilayah = ArrayHelper::map(
            Wilayah::find()->all(),
            'id',
            'nama_wilayah'
        );

        if ($model->load(Yii::$app->request->post())) {

            $model->setPassword($model->password);

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Registrasi ART berhasil!');
                return $this->redirect(['login']);
            }
        }

        return $this->render('register', [
            'model' => $model,
            'wilayah' => $wilayah
        ]);
    }

    // =========================
    // AJAX KECAMATAN
    // =========================
    public function actionGetKecamatan($wilayah_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return Kecamatan::find()
            ->select(['id', 'nama_kecamatan'])
            ->where(['wilayah_id' => $wilayah_id])
            ->orderBy('nama_kecamatan')
            ->asArray()
            ->all();
    }

    // =========================
    // LOGIN ART
    // =========================
    public function actionLogin()
    {
        $model = new ArtistLoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {

            Yii::$app->session->set('artist_id', $model->getArtist()->id);

            Yii::$app->session->setFlash('success', 'Login berhasil');

            return $this->redirect(['dashboard']);
        }

        return $this->render('login', [
            'model' => $model
        ]);
    }

    // =========================
    // DASHBOARD ART
    // =========================
    public function actionDashboard()
    {
        $artistId = Yii::$app->session->get('artist_id');

        if (!$artistId) {
            return $this->redirect(['login']);
        }

        $artist = Artist::findOne($artistId);

        return $this->render('dashboard', [
            'artist' => $artist
        ]);
    }

    // =========================
    // PESANAN MASUK
    // =========================
    public function actionPesananMasuk()
    {
        $artistId = Yii::$app->session->get('artist_id');

        if (!$artistId) {
            return $this->redirect(['login']);
        }

        $orders = Orders::find()
            ->alias('o')
            ->select([
                'o.*',
                'u.nama AS nama_user'
            ])
            ->leftJoin('user u', 'u.id = o.user_id')
            ->where([
                'o.artist_id' => $artistId,
                'o.status' => 'Pending'
            ])
            ->orderBy(['o.created_at' => SORT_DESC])
            ->asArray()
            ->all();

        return $this->render('pesanan_masuk', [
            'orders' => $orders
        ]);
    }

    // =========================
    // RIWAYAT ART
    // =========================
    public function actionRiwayat()
    {
    $artistId = Yii::$app->session->get('artist_id');

    if (!$artistId) {
        return $this->redirect(['login']);
        }
            $orders = \app\models\Orders::find()
            ->alias('o')
            ->select([
            'o.*',
            'u.nama AS nama_user',
            'o.nomor_telepon'
            ])
            ->leftJoin('user u', 'u.id = o.user_id')
            ->where(['o.artist_id' => $artistId])
            ->andWhere(['!=', 'o.status', 'pending']) // 🔥 hanya yang sudah diproses
            ->orderBy(['o.created_at' => SORT_DESC])
            ->asArray()
            ->all();

            return $this->render('riwayat', [
            'orders' => $orders
        ]);
    }
    // =========================
    // TERIMA PESANAN
    // =========================
    public function actionTerima($id)
    {
        $artistId = Yii::$app->session->get('artist_id');

        $order = Orders::findOne([
            'id' => $id,
            'artist_id' => $artistId
        ]);

        if ($order) {
            $order->status = 'diterima';

            if (!$order->save()) {
                var_dump($order->errors); die; // 🔥 DEBUG
            }
        }

        return $this->redirect(['pesanan-masuk']);
    }

    // =========================
    // TOLAK PESANAN
    // =========================
    public function actionTolak($id)
    {
        $artistId = Yii::$app->session->get('artist_id');

        $order = Orders::findOne([
            'id' => $id,
            'artist_id' => $artistId
        ]);

        if ($order) {
            $order->status = 'ditolak';

            if (!$order->save()) {
                var_dump($order->errors); die; // 🔥 DEBUG
            }
        }

        return $this->redirect(['pesanan-masuk']);
    }

    // =========================
    // LOGOUT
    // =========================
    public function actionLogout()
    {
        Yii::$app->session->remove('artist_id');
        return $this->redirect(['login']);
    }
}