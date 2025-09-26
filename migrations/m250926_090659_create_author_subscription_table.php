<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%author_subscription}}`.
 */
class m250926_090659_create_author_subscription_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%author_subscription}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-user-author', '{{%author_subscription}}', ['user_id', 'author_id'], true);
        $this->addForeignKey('fk-subscription-user', '{{%author_subscription}}', 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-subscription-author', '{{%author_subscription}}', 'author_id', '{{%author}}', 'id', 'CASCADE', 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-subscription-user', '{{%author_subscription}}');
        $this->dropForeignKey('fk-subscription-author', '{{%author_subscription}}');
        $this->dropTable('{{%author_subscription}}');
    }
}
