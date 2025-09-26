<?php
namespace app\components;

use yii\base\Component;

class Sms extends Component
{
    public $apiKey = 'EMULATOR_KEY';

    public function send($phone, $message)
    {
        $ch = curl_init('https://smspilot.ru/api.php');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'send' => 1,
            'to' => $phone,
            'msg' => $message,
            'apikey' => $this->apiKey,
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        return $response !== false && !$error;
    }
}