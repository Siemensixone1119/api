<?php

namespace app\controllers;

use Yii;
use app\models\User;
use yii\web\Controller;
use yii\web\Response;


class AuthController extends Controller
{
  public function beforeAction($action)
  {
    Yii::$app->response->format = Response::FORMAT_JSON;
    return parent::beforeAction($action);
  }
  public $enableCsrfValidation = false;

  public function actionRegister()
  {
    $raw = Yii::$app->request->getRawBody();
    $data = json_decode($raw, true);

    $user = new User();

    $user->attributes = $data;
    $user->validate();
    if ($user->hasErrors()) {
      Yii::$app->response->statusCode = 422;
      return [
        "error" => [
          'code' => 422,
          'message' => 'Ошибка валидации данных',
          'errors' => $user->getErrors()
        ]
      ];
    }

    $user->password_hash = Yii::$app->security->generatePasswordHash($user->password_hash);
    $user->save(false);
    Yii::$app->response->statusCode = 201;
    return [
      'data' =>
        [
          'user' =>
            [
              'name' => "{$user->last_name} {$user->first_name} {$user->patronymic}",
              'email' => "{$user->email}"
            ],
          "code" => 201,
          "message" => "Пользователь создан"
        ]
    ];
  }

  public function actionLogin()
  {
    $raw = Yii::$app->request->getRawBody();
    $data = json_decode($raw, true);

    if (empty($data['email']) || empty($data['password_hash'])) {
      Yii::$app->response->statusCode = 422;
      return [
        "error" => [
          "code" => 422,
          "message" => "Ошибка валидации данных",
          "errors" => [
            "email" => "Поле email обязательно",
            "password" => "Поле password обязательно"
          ]
        ]
      ];
    }

    $user = User::findOne(['email' => $data['email']]);
    if (!$user) {
      Yii::$app->response->statusCode = 401;
      return [
        "error" => [
          "code" => 401,
          "message" => "Неправильные логин или пароль"
        ]
      ];
    }

    if (!Yii::$app->security->validatePassword($data['password_hash'], $user->password_hash)) { {
        Yii::$app->response->statusCode = 401;
        return [
          "error" => [
            "code" => 401,
            "message" => "Неправильные логин или пароль"
          ]
        ];
      }
    }

    $payload = [
      'userId' => $user->id,
      'userEmail' => $user->email,
      'exp' => time() + 3600
    ];

    $token = $this->createJwt($payload);

    $user->jwt_token = $token;
    $user->save();

    return [
      "data" => [
        "user" => [
          "id" => 1,
          "name" => "{$user->last_name} {$user->first_name} {$user->patronymic}",
          "birth_date" => "{$user->birth_date}",
          "email" => "{$user->email}"
        ],
        "token" => "{$token}"
      ]
    ];
  }

  public function actionLogout()
  {
    $header = Yii::$app->request->headers->get('Authorization');
    if (!$header) {
      Yii::$app->response->statusCode = 401;
      return ["message" => "Login failed"];
    }
    $token = str_replace('Bearer', '', $header);
    $token = str_replace(' ', '', $token);
    if (!$token) {
      Yii::$app->response->statusCode = 401;
      return ["message" => "Login failed"];
    }

    $user = User::findOne(['jwt_token' => $token]);

    if (!$user) {
      Yii::$app->response->statusCode = 401;
      return ["message" => "Login failed"];
    }

    $user->jwt_token = null;
    $user->save();

    Yii::$app->response->statusCode = 204;
    return null;
  }

  private function createJwt($payload)
  {
    $secret = 'mySuperSecretKey';
    $header = ['alg' => 'HS256', 'typ' => 'JWT'];

    $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
    $base64UrlPayload = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');

    $signature = rtrim(strtr(base64_encode(hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $secret, true)), '+/', '-_'), '=');

    return "$base64UrlHeader.$base64UrlPayload.$signature";
  }
}

