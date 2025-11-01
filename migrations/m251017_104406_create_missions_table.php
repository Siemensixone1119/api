<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%missions}}`.
 */
class m251017_104406_create_missions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%missions}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull(),
            'launch_details' => $this->json()->notNull(),
            'landing_details' => $this->json()->notNull(),
            'spacecraft' => $this->json()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%missions}}');
    }
}
