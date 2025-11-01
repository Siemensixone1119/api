<?php
namespace app\controllers;

use Yii;
use app\controllers\BaseController;

use app\models\SpaceFlight;

class FlightsController extends BaseController
{
  public $enableCsrfValidation = false;

  public function actionCreate()
  {
    $raw = Yii::$app->request->getRawBody();
    $data = json_decode($raw, true);

    $flight = new SpaceFlight();
    $flight->attributes = $data;

    if (!$flight->validate()) {
      Yii::$app->response->statusCode = 422;

      return [
        "error" => [
          'code' => 422,
          'message' => 'Ошибка валидации данных',
          'errors' => $flight->getErrors()
        ]
      ];
    }

    $flight->save(false);

    Yii::$app->response->statusCode = 201;
    return [
      "data" => [
        "code" => 201,
        "message" => "Космический полет создан"
      ]
    ];
  }

  public function actionIndex()
  {
    $flights = SpaceFlight::find()->all();
    Yii::$app->response->statusCode = 200;
    return $flights;
  }

  public function actionBook()
  {
    $raw = Yii::$app->request->getRawBody();
    $data = json_decode($raw, true);

    if (!$data) {
      Yii::$app->response->statusCode = 422;

    }
    $flight = SpaceFlight::findOne(['flight_number' => $data['flight_number']]);
    if ($flight) {
      Yii::$app->response->statusCode = 201;
      return [
        "data" => [
          "code" => 201,
          "message" => "Рейс забронирован"
        ]
      ];
    }
  }

  public function actionFlight()
  {
    Yii::$app->response->statusCode = 200;

    return [
      "data" => [
        "name" => "Аполлон-11",
        "crew_capacity" => 3,
        "cosmonaut" => [
          [
            "name" => "Нил Армстронг",
            "role" => "Командир"
          ],
          [
            "name" => "Базз Олдрин",
            "role" => "Пилот лунного модуля"
          ],
          [
            "name" => "Майкл Коллинз",
            "role" => "Пилот командного модуля"
          ]
        ],
        "launch_details" => [
          "launch_date" => "1969-07-16",
          "launch_site" => [
            "name" => "Космический центр имени Кеннеди",
            "latitude" => "28.5721000",
            "longitude" => "-80.6480000"
          ]
        ],
        "landing_details" => [
          "landing_date" => "1969-07-20",
          "landing_site" => [
            "name" => "Море спокойствия",
            "latitude" => "0.6740000",
            "longitude" => "23.4720000"
          ]
        ]
      ]
    ];
  }

  public function actionGagarin()
  {
    Yii::$app->response->statusCode = 200;
    return [
      [
        "mission" => [
          "name" => "Аполлон-11",
          "launch_details" => [
            "launch_date" => "1969-07-16",
            "launch_site" => [
              "name" => "Космический центр имени Кеннеди",
              "location" => [
                "latitude" => "28.5721000",
                "longitude" => "-80.6480000"
              ]
            ]
          ],
          "landing_details" => [
            "landing_date" => "1969-07-20",
            "landing_site" => [
              "name" => "Море спокойствия",
              "coordinates" => [
                "latitude" => "0.6740000",
                "longitude" => "23.4720000"
              ]
            ]
          ],
          "spacecraft" => [
            "command_module" => "Колумбия",
            "lunar_module" => "Орел",
            "crew" => [
              [
                "name" => "Нил Армстронг",
                "role" => "Командир"
              ],
              [
                "name" => "Базз Олдрин",
                "role" => "Пилот лунного модуля"
              ],
              [
                "name" => "Майкл Коллинз",
                "role" => "Пилот командного модуля"
              ]
            ]
          ]
        ]
      ],
      [
        "mission" => [
          "name" => "Аполлон-17",
          "launch_details" => [
            "launch_date" => "1972-12-07",
            "launch_site" => [
              "name" => "Космический центр имени Кеннеди",
              "location" => [
                "latitude" => "28.5721000",
                "longitude" => "-80.6480000"
              ]
            ]
          ],
          "landing_details" => [
            "landing_date" => "1972-12-19",
            "landing_site" => [
              "name" => "Телец-Литтров",
              "coordinates" => [
                "latitude" => "20.1908000",
                "longitude" => "30.7717000"
              ]
            ]
          ],
          "spacecraft" => [
            "command_module" => "Америка",
            "lunar_module" => "Челленджер",
            "crew" => [
              [
                "name" => "Евгений Сернан",
                "role" => "Командир"
              ],
              [
                "name" => "Харрисон Шмитт",
                "role" => "Пилот лунного модуля"
              ],
              [
                "name" => "Рональд Эванс",
                "role" => "Пилот командного модуля"
              ]
            ]
          ]
        ]
      ]
    ];

  }
}