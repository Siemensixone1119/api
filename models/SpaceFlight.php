<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class SpaceFlight extends ActiveRecord
{

  public static function tableName()
  {
    return '{{%space_flights}}';
  }

  public function rules()
  {
    return [
      [['flight_number', 'destination', 'launch_date', 'seats_available'], 'required'],
      [['flight_number', 'destination'], 'string', 'max' => '50'],
      ['launch_date', 'date', 'format' => 'php:Y-m-d'],
      ['seats_available', 'integer']
    ];
  }
}