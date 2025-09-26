<?php
namespace app\models;

use yii\db\ActiveRecord;
use Yii;

class Book extends ActiveRecord
{
    public $authorIds = [];
    public $coverFile;

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $this->unlinkAll('authors', true);
        foreach ($this->authorIds as $authorId) {
            $author = Author::findOne($authorId);
            if ($author) $this->link('authors', $author);
        }

        if ($insert) {
            foreach ($this->authors as $author) {
                $userSubs = AuthorSubscription::find()->where(['author_id' => $author->id])->all();
                foreach ($userSubs as $sub) {
                    Yii::$app->mailer->compose()
                        ->setTo($sub->user->email)
                        ->setFrom(Yii::$app->params['senderEmail'])
                        ->setSubject("Новая книга от {$author->full_name}")
                        ->setTextBody("Вышла новая книга: {$this->title}")
                        ->send();
                }

                $guestSubs = GuestAuthorSubscription::find()->where(['author_id' => $author->id])->all();
                foreach ($guestSubs as $sub) {
                    Yii::$app->sms->send($sub->phone, "Новая книга {$this->title} от {$author->full_name}");
                }
            }
        }
    }

    public static function tableName()
    {
        return '{{%book}}';
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
        ];
    }

    public function rules()
    {
        return [
            [['title', 'year', 'isbn'], 'required'],
            [['title', 'isbn'], 'string', 'max' => 255],
            [['year'], 'integer'],
            [['description'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название книги',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_path' => 'Обложка',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }
}
