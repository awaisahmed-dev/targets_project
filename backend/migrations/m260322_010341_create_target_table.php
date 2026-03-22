<?php

// namespace backend\migrations;   <-- comment out or remove
use yii\db\Migration;

class m260322_010341_create_target_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%target}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'year' => $this->integer()->notNull(),
            'organization_id' => $this->integer()->notNull(),
            'account_id' => $this->integer()->notNull(),
            'status' => $this->smallInteger()->notNull()->defaultValue(1),
            'created_by' => $this->integer()->notNull(),
            'updated_by' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%target}}');
    }
}