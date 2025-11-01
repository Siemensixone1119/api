<?php

namespace app\models;

use yii\db\ActiveRecord;

class Missions extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%missions}}';
    }

    public function rules()
    {
        return [
            [['name', 'launch_details', 'landing_details', 'spacecraft'], 'required'],
            ['name', 'string', 'max' => 100],
            [['launch_details', 'landing_details', 'spacecraft'], 'safe'],
        ];
    }

    public function afterFind()
    {
        parent::afterFind();

        if (is_string($this->launch_details)) {
            $this->launch_details = json_decode($this->launch_details, true);
        }

        if (is_string($this->landing_details)) {
            $this->landing_details = json_decode($this->landing_details, true);
        }

        if (is_string($this->spacecraft)) {
        $this->spacecraft = json_decode($this->spacecraft, true);
    }
    }
}