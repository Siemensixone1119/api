<?php
namespace app\controllers;

use Yii;
use app\controllers\BaseController;
use yii\web\UploadedFile;

class LunarWatermarkController extends BaseController
{

  public $enableCsrfValidation = false;

  public function actionIndex()
  {
    $file = UploadedFile::getInstanceByName("fileimage");
    $message = Yii::$app->request->post("message");

    if (!$file || !$message) {
      Yii::$app->response->statusCode = 422;
      return [
        "error" => [
          'code' => 422,
          'message' => 'Ошибка валидации данных',
          'errors' => [
            'fileimage' => !$file ? ['field fileimage can not be blank'] : [],
            'message' => !$message ? ['field message can not be blank'] : []
          ]
        ]
      ];
    }

    $message_len = mb_strlen($message);
    if (!($message_len > 10 && $message_len < 20)) {
      Yii::$app->response->statusCode = 422;
      return [
        "error" => [
          'code' => 422,
          'message' => 'Ошибка валидации данных',
          'errors' => [
            'message' => "Колечество символов должно быти не менее 8 и не более 20"
          ]
        ]
      ];
    }

    $image = @imagecreatefromjpeg($file->tempName);
    if (!$image) {
      $image = @imagecreatefrompng($file->tempName);
    }
    if (!$image) {
      $image = @imagecreatefromwebp($file->tempName);
    }
    if (!$image) {
      return [
        "error" => [
          'code' => 422,
          'message' => 'Ошибка валидации данных',
          'errors' => [
            'message' => "Неподдерживаемый формат файла"
          ]
        ]
      ];
    }

    $color = imagecolorallocatealpha($image, 0, 0, 0, 60);
    $font = 5;
    $textWidth = imagefontwidth($font) * $message_len;
    $textHeight = imagefontheight($font);

    $x = (imagesx($image) - $textWidth) / 2;
    $y = (imagesy($image) - $textHeight) / 2;

    imagestring(
      $image,
      $font,
      (int) round($x),
      (int) round($y),
      $message,
      $color
    );

    header("Content-type: image/png");
    imagesavealpha($image, true);
    imagepng($image);
    imagedestroy($image);
    return;
  }
}