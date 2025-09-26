<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use app\models\Book;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use app\models\Author;
use yii\web\UploadedFile;

class BookController extends Controller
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
            'query' => Book::find(),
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
        $model = new Book();
        $authorsList = ArrayHelper::map(Author::find()->all(), 'id', 'full_name');

        if ($model->load(Yii::$app->request->post())) {
            $model->authorIds = Yii::$app->request->post('Book')['authorIds'] ?? [];

            $model->coverFile = UploadedFile::getInstance($model, 'coverFile');
            if ($model->coverFile) {
                $fileName = 'uploads/covers/' . uniqid() . '.' . $model->coverFile->extension;

                if ($model->coverFile->saveAs($fileName)) {
                    $model->cover_path = '/' . $fileName;
                }
            }

            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'authorsList' => $authorsList,
        ]);
    }


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $authorsList = ArrayHelper::map(Author::find()->all(), 'id', 'full_name');

        if (Yii::$app->request->isGet) {
            $model->authorIds = ArrayHelper::getColumn($model->authors, 'id');
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->authorIds = Yii::$app->request->post('Book')['authorIds'] ?? [];

            $model->coverFile = UploadedFile::getInstance($model, 'coverFile');
            if ($model->coverFile) {
                $dir = 'uploads/covers';

                $fileName = $dir . '/' . uniqid() . '.' . $model->coverFile->extension;
                if ($model->coverFile->saveAs($fileName)) {
                    $model->cover_path = '/' . $fileName;
                }
            }

            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'authorsList' => $authorsList,
        ]);
    }


    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Книга не найдена.');
    }
}