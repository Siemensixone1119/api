<?php

namespace app\controllers;

use Yii;
use app\controllers\BaseController;
use app\models\Missions;

class MissionsController extends BaseController
{
  public $enableCsrfValidation = false;

  public function actionCreate()
  {
    $raw = Yii::$app->request->getRawBody();
    $data = json_decode($raw, true);

    $mission = new Missions();
    $mission->name = $data['mission']['name'];
    $mission->launch_details = $data['mission']['launch_details'];
    $mission->landing_details = $data['mission']['landing_details'];
    $mission->spacecraft = $data['mission']['spacecraft'];

    if (!($mission->validate())) {
      Yii::$app->response->statusCode = 422;
      return [
        "error" => [
          'code' => 422,
          'message' => 'Ошибка валидации данных',
          'errors' => $mission->getErrors()
        ]
      ];
    }

    $mission->save(false);

    Yii::$app->response->statusCode = 201;
    return [
      "data" => [
        "code" => 201,
        "message" => "Миссия добавлена"
      ]
    ];
  }

  public function actionIndex()
  {
    $missions = Missions::find()->all();

    foreach ($missions as $mission) {
      $result[] = [
        'name' => $mission->name,
        'launch_details' => $mission->launch_details,
        'landing_details' => $mission->landing_details,
        'spacecraft' => $mission->spacecraft
      ];
    }
    Yii::$app->response->statusCode = 200;
    return ['data' => $result];
  }

  public function actionDelete(int $id)
  {
    $mission = Missions::findOne($id);
    if (!$mission) {
      Yii::$app->response->statusCode = 404;
      return [
        "message" => "Not found",
        "code" => 404
      ];
    }

    if (!($mission->delete())) {
      Yii::$app->response->statusCode = 500;
      return [
        "error" => [
          'code' => 500,
          'message' => 'Не удалось удалить миссия',
        ]
      ];
    }

    Yii::$app->response->statusCode = 204;
    return null;
  }

  public function actionUpdate(int $id)
  {
    $raw = Yii::$app->request->getRawBody();
    $data = json_decode($raw, true);

    if (!$data || !isset($data['mission'])) {
      Yii::$app->response->statusCode = 400;
      return [
        "error" => [
          "code" => 400,
          "message" => "Некорректный JSON или отсутствует ключ 'mission'"
        ]
      ];
    }

    $mission = Missions::findOne($id);

    if (!$mission) {
      Yii::$app->response->statusCode = 404;
      return [
        "message" => "Not found",
        "code" => 404
      ];
    }

    $mission->attributes = $data["mission"];
    if (!($mission->save())) {
      Yii::$app->response->statusCode = 500;
      return [
        "error" => [
          'code' => 500,
          'message' => 'Не удалось обновить миссию',
        ]
      ];
    }

    Yii::$app->response->statusCode = 200;
    return [
      "data" => [
        "code" => 200,
        "message" => "Миссия обновлена"
      ]
    ];
  }

  public function actionSearch()
  {
    $query = Yii::$app->request->get("query");
    $missions = Missions::find()->where(['like', 'name', $query])->orWhere(new \yii\db\Expression("launch_details->>'launch_site' ILIKE :query", [':query' => "%$query%"]))->all();
    if (!$missions) {
      return [
        "message" => "Not found",
        "code" => 404
      ];
    }

    $result = [];

    foreach ($missions as $mission) {
      $result[] = [
        "type" => "Миссия",
        "name" => $mission->name,
        "launch_date" => $mission['launch_details']['launch_date'],
        "landing_date" => $mission['landing_details']['landing_date'],
        "crew" => array_map(function ($crewMember) {
          return [
            "name" => $crewMember["name"],
            "role" => $crewMember["role"],
          ];
        }, $mission["spacecraft"]["crew"])
        ,
        "landing_site" => $mission['landing_details']['landing_site']["name"],
      ];
    }

    return ["data" => $result];
  }
}