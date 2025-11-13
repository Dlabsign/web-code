<?php

namespace app\components;

use Yii;

class EncryptToken
{
    private static function key()
    {
        return Yii::$app->params['encryptKey'];
    }

    private static function b64e($d)
    {
        return rtrim(strtr(base64_encode($d), '+/', '-_'), '=');
    }
    private static function b64d($d)
    {
        $r = strlen($d) % 4;
        if ($r) $d .= str_repeat('=', 4 - $r);
        return base64_decode(strtr($d, '-_', '+/'));
    }

    public static function make($data)
    {
        $json = json_encode($data);
        $cipher = Yii::$app->security->encryptByKey($json, self::key());
        return self::b64e($cipher);
    }

    public static function open($token)
    {
        $cipher = self::b64d($token);
        if (!$cipher) return null;

        $json = Yii::$app->security->decryptByKey($cipher, self::key());
        if (!$json) return null;

        return json_decode($json, true);
    }
}
