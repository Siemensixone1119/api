<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%space_flights}}`.
 */
class m251024_114954_create_space_flights_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%space_flights}}', [
            'id' => $this->primaryKey(),
            'flight_number' => $this->string(50)->notNull(),
            'destination' => $this->string(50)->notNull(),
            'launch_date' => $this->date()->notNull(),
            'seats_available' => $this->integer()->notNull()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%space_flights}}');
    }
}
