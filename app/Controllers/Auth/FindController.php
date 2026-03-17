<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

use App\Services\UserService;

class FindController extends BaseController
{
    protected UserService $userService;

    public function __construct()
    {
        // 사용자 서비스 인스턴스 생성
        $this->userService = new UserService();
    }

    /**
     * 아이디 찾기
     */
    public function findUsernameView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        // 뷰에 데이터 전달
        $data = [
            'title' => '아이디 찾기',
        ];
        return view('auth/findusername', $data);
    }

    /**
     * 아이디 찾기 처리
     */
    public function findUsernameAction(): RedirectResponse
    {
        $representative_name = $this->request->getPost('representative_name');
        $mobile_number = $this->request->getPost('mobile_number');

        $check_data = [
            'representative_name' => $representative_name,
            'mobile_number' => $mobile_number,
        ];

        // validation 체크
        $rules = [
            'representative_name' => [
                'label' => 'Representative Name',
                'rules' => 'required|min_length[2]|max_length[20]|regex_match[/^[가-힣a-zA-Z\s]+$/]',
            ],
            'mobile_number' => [
                'label' => 'Mobile Number',
                'rules' => 'required|regex_match[/^01[016789]-\d{3,4}-\d{4}$/]|min_length[12]|max_length[13]',
            ],
        ];

        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            return redirect()->to('/findusername')->withInput()->with('errors', $this->validator->getErrors());
        }

        // 아이디 정보 가져오기
        $result = $this->userService->getUsernameByInfo($representative_name, $mobile_number);
        if($result['exists']) {
            return redirect()->to('/findusername')->withInput()->with('message', $result['username']);
        } else {
            return redirect()->to('/findusername')->withInput()->with('error', '등록된 정보와 일치하지 않습니다.');
        }
    }

    /**
     * 비밀번호 찾기
     */
    public function findPasswordView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        // 뷰에 데이터 전달
        $data = [
            'title' => '비밀번호 찾기',
        ];
        return view('auth/findpassword', $data);
    }

    /**
     * 인증번호 받기
     */
    public function sendVerifyNumber(): ResponseInterface
    {
        $username = $this->request->getJSON()->username ?? $this->request->getPost('username');
        $mobile_number = $this->request->getJSON()->mobile_number ?? $this->request->getPost('mobile_number');
        // 아이디가 비어있으면 오류 메시지 반환
        if (empty($username)) {
            $data = [
                'error' => '아이디를 입력해 주세요.',
                'csrfToken' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }
        // 휴대폰 비어있으면 오류 메시지 반환
        if (empty($username)) {
            $data = [
                'error' => '휴대폰 번호를 입력해 주세요.',
                'csrfToken' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        $check_data = [
            'username' => $username,
            'mobile_number' => $mobile_number,
        ];

        // validation 체크
        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|regex_match[/^[a-z][a-z0-9]{5,14}$/]',
            ],
            'mobile_number' => [
                'label' => 'Mobile Number',
                'rules' => 'required|regex_match[/^01[016789]-\d{3,4}-\d{4}$/]|min_length[12]|max_length[13]',
            ],
        ];
        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            // $validation_errors = $this->validator->getErrors();
            $data = [
                'error' => '등록된 정보와 일치하지 않습니다.',
                'csrfToken' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        $result = $this->userService->sendVerifyNumber($username, $mobile_number);
        $result['csrfToken'] = csrf_hash();  // 새로운 CSRF 토큰

        // JSON 형식으로 반환
        return $this->response->setJSON($result);
    }

    /**
     * 인증번호 폐기
     */
    public function clearVerifyNumber(): ResponseInterface
    {
        try {
            $session = session();
            $session->remove(['sms_auth_code', 'sms_auth_expire']);

            return $this->response->setJSON(['isClear' => true]);
        } catch (\Throwable $th) {
            return $this->response->setJSON(['isClear' => false]);
        }
    }

    /**
     * 인증번호 검증
     */
    public function checkVerifyNumber(): ResponseInterface
    {
        $verify_number = $this->request->getJSON()->verify_number ?? $this->request->getPost('verify_number');
        // 인증번호가 비어있으면 오류 메시지 반환
        if (empty($verify_number)) {
            $data = [
                'error' => '인증번호를 입력해 주세요.',
                'csrfToken' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        $data = [
            'error' => '유효하지 않거나 만료된 인증번호 입니다.',
            'csrfToken' => csrf_hash(),  // 새로운 CSRF 토큰
        ];

        $check_data = [
            'verify_number' => $verify_number,
        ];

        // validation 체크
        $rules = [
            'verify_number' => [
                'label' => 'Verify Number',
                'rules' => 'required|regex_match[/^[0-9]{6}$/]',
            ],
        ];
        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            // $validation_errors = $this->validator->getErrors();
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        $session = session();
        $sessionCode = $session->get('sms_auth_code');
        $expireTime = $session->get('sms_auth_expire');

        if (time() > $expireTime) {
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        if ((int)$verify_number === (int)$sessionCode) {
            $session->set('is_verified', true);
            $data['error'] = '';
            $data['is_verified'] = true;

            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        } else {
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }
    }

    /**
     * 비밀번호 찾기 처리
     */
    public function findPasswordAction(): RedirectResponse
    {
        $username = $this->request->getPost('username');
        $mobile_number = $this->request->getPost('mobile_number');

        $check_data = [
            'username' => $username,
            'mobile_number' => $mobile_number,
        ];

        // validation 체크
        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|regex_match[/^[a-z][a-z0-9]{5,14}$/]',
            ],
            'mobile_number' => [
                'label' => 'Mobile Number',
                'rules' => 'required|regex_match[/^01[016789]-\d{3,4}-\d{4}$/]|min_length[12]|max_length[13]',
            ],
        ];
        if (! $this->validateData($check_data, $rules)) {
            return redirect()->to('/findpassword')->withInput()->with('error', '등록된 정보와 일치하지 않습니다.');
        }

        // 인증성공 값 체크
        $session = session();
        if (!$session->get('is_verified')) {
            return redirect()->to('/findpassword')->withInput()->with('error', '등록된 정보와 일치하지 않습니다.');
        }

        // 회원정보 키 값 저장
        $user_id = $this->userService->getUserIDByInfo($username, $mobile_number);
        if ($user_id) {
            $session->set('user_id', $user_id);

            // 비밀번호 재설정 페이지로 이동
            return redirect()->to('/resetpassword');
        } else {
            return redirect()->to('/findpassword')->withInput()->with('error', '등록된 정보와 일치하지 않습니다.');
        }
    }
    
    /**
     * 비밀번호 재설정
     */
    public function resetPasswordView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        // 인증했는지 체크
        $session = session();
        if (!$session->get('is_verified') || !$session->get('user_id')) {
            return redirect()->to('/findpassword');
        }

        // 뷰에 데이터 전달
        $data = [
            'title' => '비밀번호 재설정',
            'user_id' => $session->get('user_id'),
        ];
        return view('auth/resetpassword', $data);
    }

    /**
     * 비밀번호 재설정 처리
     */
    public function resetPasswordAction(): ResponseInterface
    {
        // 인증했는지 체크
        $session = session();
        if (!$session->get('is_verified') || !$session->get('user_id')) {
            return redirect()->to('/findpassword');
        }

        $user_id = $this->request->getJSON()->user_id ?? $this->request->getPost('user_id');
        $password = $this->request->getJSON()->password ?? $this->request->getPost('password');

        $check_data = [
            'user_id' => $user_id,
            'password' => $password,
        ];

        $data = [
            'error' => '비밀번호 변경에 실패했습니다.',
            'csrf_token' => csrf_hash(),  // 새로운 CSRF 토큰
        ];

        // validation 체크
        $rules = [
            'user_id'     => 'required|greater_than[0]|integer',  // user_id는 필수, 0보다 큰 정수
            'password' => [
                'label' => 'Password',
                'rules' => 'required|strong_password_check',
            ],
        ];
        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            // $validation_errors = $this->validator->getErrors();
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        // 인증 체크
        if ($session->get('user_id') == $user_id) {
            // 비밀번호 변경
            $result = $this->userService->updatePassword($user_id, $password);
            unset($data['error']);
            $data['result'] = $result;
            if ($result) {
                // 세션 삭제
                $session->remove(['is_verified', 'user_id']);
            }
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        } else {
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }
    }
}
