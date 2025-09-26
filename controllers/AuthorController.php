<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use app\models\Author;
use yii\data\ActiveDataProvider;

class AuthorController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'subscribe'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Author::find(),
            'pagination' => ['pageSize' => 20],
        ]);
        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        $model = new Author();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    public function actionSubscribe($author_id)
    {
        $this->findModel($author_id);

        if (Yii::$app->user->isGuest) {
            $phone = Yii::$app->request->post('phone');
            if ($phone) {
                $sub = new \app\models\GuestAuthorSubscription();
                $sub->author_id = $author_id;
                $sub->phone = $phone;
                $sub->save();
            }
        } else {
            $userId = Yii::$app->user->id;
            if (!\app\models\AuthorSubscription::find()->where(['user_id' => $userId, 'author_id' => $author_id])->exists()) {
                $sub = new \app\models\AuthorSubscription();
                $sub->user_id = $userId;
                $sub->author_id = $author_id;
                $sub->save();
            }
        }

        return $this->redirect(['view', 'id' => $author_id]);
    }

    protected function findModel($id)
    {
        if (($model = Author::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Автор не найден');
    }

}