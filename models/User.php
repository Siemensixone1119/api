<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class User extends ActiveRecord
{

    public static function tableName()
    {
        return '{{%user}}';
    }

    public function rules()
    {
        return [
            [['first_name', 'last_name', 'patronymic', 'email', 'password_hash', 'birth_date'], 'required'],
            [['first_name', 'last_name', 'patronymic'], 'string', 'max' => 60],
            ['email', 'email'],
            ['email', 'unique'],
            ['password_hash', 'string', 'min' => 8],
            ['jwt_token', 'string', 'max' => 600],
            ['birth_date', 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function validatePassword($password){
        Yii::$app->security->validatePassword($password, $this->password_hash);
    }
}