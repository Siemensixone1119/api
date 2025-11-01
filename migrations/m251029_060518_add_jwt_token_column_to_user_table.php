<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%user}}`.
 */
class m251029_060518_add_jwt_token_column_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        echo "=== Добавляем jwt_token в user ===\n";
        $this->addColumn('user', 'jwt_token', $this->string(600)->defaultValue(''));
        echo "=== Колонка добавлена ===\n";
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('user', 'jwt_token');
    }
}
