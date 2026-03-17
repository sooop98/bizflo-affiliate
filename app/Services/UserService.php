<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\UserDetailsModel;
use App\Models\AuthIdentitiesModel;
use Config\App;

use App\Libraries\AligoSmsApi;

class UserService
{
    protected $userModel;
    protected $userDetailsModel;
    protected $authIdentitiesModel;

    protected $aligoSmsApi;

    public function __construct()
    {
        // UserModel 인스턴스를 생성
        $this->userModel = new UserModel();
        $this->userDetailsModel = new UserDetailsModel();
        $this->authIdentitiesModel = new AuthIdentitiesModel();

        $this->aligoSmsApi = new AligoSmsApi();
    }

    // 아이디 중복 체크 메소드
    public function checkDuplicateUsername(string $username): array
    {
        return $this->userModel->checkDuplicateUsername($username);
    }
    
    // 회원가입 신청 처리 메소드
    public function setUser($updatedFields)
    {
        $res = $this->userModel->setUser($updatedFields);
        if($res === false) {
            $ret_data = [
                'result' => false,
                'message' => '회원가입 신청 저장에 실패했습니다.',
            ];
            return $ret_data;
        }
        $ret_data = [
            'result' => 'ok',
            'message' => '회원가입 신청 저장에 성공하였습니다.',
        ];
        return $ret_data;
    }

    // 등록된 아이디 체크 메소드
    public function checkRegistration($username): array
    {
        return $this->userDetailsModel->checkRegistration($username);
    }

    // 승인된 아이디 체크 메소드
    public function checkApproval($username): array
    {
        return $this->userDetailsModel->checkApproval($username);
    }

    // 활성화된 아이디 체크 메소드
    public function checkActive($username): array
    {
        return $this->userDetailsModel->checkActive($username);
    }

    // 아이디 찾기 메소드
    public function getUsernameByInfo(string $representative_name, string $mobile_number): array
    {
        $username = $this->authIdentitiesModel->getUsernameByInfo($representative_name, $mobile_number);
        if($username) {
            // username 끝자리 2개 * 처리
            $username = substr($username, 0, -2) . '**';
            return [
                'exists' => true,
                'username' => $username,
            ];
        } else {
            return [
                'exists' => false,
            ];
        }
    }

    // 인증번호 받기 메소드
    public function sendVerifyNumber(string $username, string $mobile_number): array
    {
        // username / mobile 개별 판별
        $result = $this->userDetailsModel->checkUsernameAndMobile($username, $mobile_number);

        // username 없으면 바로 return
            if (!$result['usernameMatched']) {
                return [
                    'exists'          => false,
                    'usernameMatched' => false,
                    'mobileMatched'   => false,
                ];
            }

            // username은 존재하나 휴대폰 번호가 다르면
            if (!$result['mobileMatched']) {
                return [
                    'exists'          => false,
                    'usernameMatched' => true,
                    'mobileMatched'   => false,
                ];
            }

        if($result) {
            // 하이픈 제거
            $mobile_number = str_replace('-', '', $mobile_number);
            // 인증번호 생성
            $verify_number = $this->aligoSmsApi->generateRandomNumber();
            // $verify_number = 123456;

            $sms_message = "[Bizflo] 본인확인 인증번호는 {$verify_number} 입니다.";

            // 인증문자 발송
            $response = $this->aligoSmsApi->sendSMS('', $mobile_number, $sms_message);
            // $response = true;

            // 발송성공
            if ($response) {
                // 세션 저장
                $session = session();
                $session->set('sms_auth_code', $verify_number);
                $session->set('sms_auth_expire', time() + 180); // 3분 유효시간

                return [
                    'exists'          => true,
                    'usernameMatched' => true,
                    'mobileMatched'   => true,
                    'sendsms'         => true,
                ];
            } else {
                return [
                    'exists'          => true,
                    'usernameMatched' => true,
                    'mobileMatched'   => true,
                    'sendsms'         => false,
                ];
            }
        }
    }
    // 회원정보 키 값 가져오기
    public function getUserIDByInfo(string $username, string $mobile_number): int
    {
        $result = $this->userDetailsModel->getUserIDByInfo($username, $mobile_number);
        if($result) {
            return $result['user_id'];
        } else {
            return 0;
        }
    }

    // 비밀번호 변경 메소드
    public function updatePassword(int $user_id, string $password): bool
    {
        $updateFields = [
            'user_id' => $user_id,
            'password' => $password,
        ];

        $res = $this->authIdentitiesModel->updatePassword($updateFields);
        if($res === false) {
            return false;
        }
        return true;
    }
}
