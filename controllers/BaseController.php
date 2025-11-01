<?php
namespace app\controllers;

use Yii;
use yii\web\Response;
use yii\web\Controller;
use yii\web\UnauthorizedHttpException;

class BaseController extends Controller
{
  public function beforeAction($action)
  {
    Yii::$app->response->format = Response::FORMAT_JSON;

    $allowedActions = ['login', 'register'];

    if (in_array($action->id, $allowedActions)) {
      return parent::beforeAction($action);
    }

    $authHeader = Yii::$app->request->headers->get('Authorization');
    if (!$authHeader || !preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches)) {
      throw new UnauthorizedHttpException('Отсутствует токен авторизации.');
    }

    $token = $matches[1];

    if (!$this->verifyJwt($token)) {
      throw new UnauthorizedHttpException('Недействительный или просроченный токен.');
    }

    return parent::beforeAction($action);
  }

  protected function verifyJwt($jwt)
  {
    $secret = 'mySuperSecretKey';

    $parts = explode('.', $jwt);
    if (count($parts) !== 3) {
      return false;
    }

    [$header, $payload, $signature] = $parts;

    $base64UrlDecode = function ($data) {
      $remainder = strlen($data) % 4;
      if ($remainder) {
        $padlen = 4 - $remainder;
        $data .= str_repeat('=', $padlen);
      }
      return base64_decode(strtr($data, '-_', '+/'));
    };

    $payloadDecoded = $base64UrlDecode($payload);
    $signatureDecoded = $base64UrlDecode($signature);

    $expected = hash_hmac('sha256', "$header.$payload", $secret, true);
    if (!hash_equals($expected, $signatureDecoded)) {
      return false;
    }

    $data = json_decode($payloadDecoded, true);
    if (!isset($data['exp']) || $data['exp'] < time()) {
      return false;
    }

    Yii::$app->params['jwt_payload'] = $data;
    return true;
  }
}
