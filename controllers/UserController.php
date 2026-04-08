<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\LoginForm;
use app\models\User;
use app\models\Orders;
use app\models\Artists;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;

class UserController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'dashboard', 'register', 'pesan-art'],
                'rules' => [
                    [
                        'actions' => ['register', 'login'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout', 'dashboard', 'pesan-art'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    // --------------------- LOGIN -------------------------
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['dashboard']);
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(['dashboard']);
        }

        return $this->render('login', ['model' => $model]);
    }

    // --------------------- LOGOUT -------------------------
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    // --------------------- REGISTER -------------------------
   public function actionRegister()
    {
    $model = new User();

    if ($model->load(Yii::$app->request->post())) {

        // ambil password dari POST (PASTI MASUK)
        $plainPassword = Yii::$app->request->post('User')['password'] ?? null;

        if (!$plainPassword) {
            die('Password tidak terkirim!');
        }

        // hash dan simpan ke kolom password
        $model->setPassword($plainPassword);

        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Pendaftaran sukses. Silakan login.');
            return $this->redirect(['login']);
        } else {
            var_dump($model->errors);
            die;
        }
    }

    return $this->render('register', ['model' => $model]);
    }
    // --------------------- DASHBOARD -------------------------
    public function actionDashboard()
    {
        $user = Yii::$app->user->identity;

        $total = Orders::find()->where(['user_id' => $user->id])->count();

        $diterima = Orders::find()->where([
            'user_id' => $user->id,
            'status' => Orders::STATUS_DITERIMA
        ])->count();

        $ditolak = Orders::find()->where([
            'user_id' => $user->id,
            'status' => Orders::STATUS_DITOLAK
        ])->count();

        return $this->render('dashboard', [
            'user' => $user,
            'nama' => $user->nama,
            'total' => $total,
            'diterima' => $diterima,
            'ditolak' => $ditolak,
        ]);
    }

    // --------------------- PESAN ART -------------------------
    public function actionPesanArt($id)
    {
        $artist = Artists::findOne($id);

        if (!$artist) {
            throw new NotFoundHttpException("ART tidak ditemukan");
        }

        if (Yii::$app->request->post()) {

            $post = Yii::$app->request->post();

            $order = new Orders();
            $order->artist_id = $id;
            $order->nama_pelanggan = $post['nama'];
            $order->alamat = $post['alamat'];
            $order->nomor_telepon = $post['nomortelepon'];
            $order->tanggal_pesan = $post['tanggal'];
            $order->durasi_hari = $post['durasi'];
            $order->user_id = Yii::$app->user->id;
            $order->status = 'Pending';

            if ($order->save()) {
                Yii::$app->session->setFlash('success', 'Pemesanan berhasil!');
                return $this->redirect(['dashboard']);
            } else {
                Yii::$app->session->setFlash('error', json_encode($order->errors));
            }
        }

        return $this->render('pesan-art', [
            'artist' => $artist
        ]);
    }
}