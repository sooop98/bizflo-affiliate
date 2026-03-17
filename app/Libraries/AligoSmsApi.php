<?php

namespace App\Libraries;

use App\Models\SmsHistoryModel;

class AligoSmsApi
{
    /**
     * 알리고 SMS API - 문자보내기
     */
    public function sendSMS($sender = '', $receiver = '', $msg = '')
    {
        $url = env('ALIGO_API_URL');
        $key = env('ALIGO_API_KEY');
        $user_id = env('ALIGO_USER_ID');
        if (!$sender) {
            $sender = env('ALIGO_SENDER'); // 발신번호(변경시 등록 필요)
        }

        if (!$receiver || !$msg) {
            return false;
        }

        // 단문
        $form_params = [
            'key' => $key,
            'user_id' => $user_id,
            'sender' => $sender,
            'receiver' => $receiver,
            'msg' => $msg,
            'msg_type' => 'SMS',
        ];
        // 테스트모드(Y)
        if (env('ALIGO_TESTMODE') == 'Y') {
            $form_params['testmode_yn'] = env('ALIGO_TESTMODE');
        }

        $client = \Config\Services::curlrequest();
        $response = $client->post($url.'/send/', [
            'form_params' => $form_params,
        ]);
        
        // 응답 본문 가져오기
        $body = $response->getBody();

        // JSON 파싱
        $data = json_decode($body, true);

        // var_dump($data);
        // exit;

        $logs = [
            'sender_phone' => $sender,
            'recipient_phone' => $receiver,
            'send_msg' => $msg,
            'sms_type' => 1,
        ];

        $smsHistoryModel = new SmsHistoryModel();

        // 결과 처리
        if ($data['result_code'] < 0) {
            // 실패
            $logs['status'] = 'F';
            $logs['etc_msg'] = $data['message'];
            $smsHistoryModel->saveSMSLog($logs);
            return false;
        } else {
            // 성공
            $logs['status'] = 'S';
            $smsHistoryModel->saveSMSLog($logs);
            return true;
        }
    }

    // 인증번호 생성
    // 랜덤 숫자 6자리
    public function generateRandomNumber()
    {
        return random_int(100000, 999999);
    }
}