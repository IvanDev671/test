<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%guest_author_subscription}}`.
 */
class m250926_090709_create_guest_author_subscription_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%guest_author_subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(32)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-guest-author-phone', '{{%guest_author_subscription}}', ['author_id', 'phone'], true);
        $this->addForeignKey('fk-guest-subscription-author', '{{%guest_author_subscription}}', 'author_id', '{{%author}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-guest-subscription-author', '{{%guest_author_subscription}}');
        $this->dropTable('{{%guest_author_subscription}}');
    }
}
