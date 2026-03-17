<?php

namespace App\Controllers\Auth;

use CodeIgniter\Shield\Controllers\RegisterController as BaseRegisterController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Exceptions\ValidationException;
use App\Libraries\FileHandler;

use App\Services\UserService;

class RegisterController extends BaseRegisterController
{
    protected UserService $userService;
    protected $fileHandler;

    public function __construct()
    {
        // 사용자 서비스 인스턴스 생성
        $this->userService = new UserService();
        $this->fileHandler = new FileHandler();
    }

    /**
     * 회원가입
     */
    public function registerView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        return $this->view(setting('Auth.views')['register']);
    }

    /**
     * 아이디 중복 확인
     */
    public function checkDuplicateUsername(): ResponseInterface
    {
        $username = $this->request->getJSON()->username ?? $this->request->getPost('username');
        // 아이디가 비어있으면 오류 메시지 반환
        if (empty($username)) {
            $data = [
                'error' => '아이디를 입력해 주세요.',
                'csrfToken' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        $check_data = [
            'username' => $username,
        ];

        // validation 체크
        $rules = [
            'username' => [
                'rules' => 'required|regex_match[/^[a-z][a-z0-9]{5,14}$/]',
            ],
        ];
        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            // $validation_errors = $this->validator->getErrors();
            $data = [
                'error' => '아이디는 영소문자로 시작하고, 숫자 포함 6~15자여야 합니다.',
                'csrfToken' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        // 서비스에서 아이디 중복 확인
        $result = $this->userService->checkDuplicateUsername($username);
        $result['csrfToken'] = csrf_hash();  // 새로운 CSRF 토큰

        // JSON 형식으로 반환
        return $this->response->setJSON($result);
    }

    /**
     * 약관 정보 가져오기
     */
    public function getTerms($terms_type): ResponseInterface
    {
        $arrTerms = ['service', 'privacy', 'thirdparty', 'marketing'];
        $data = [
            'content' => '',
        ];
        if(!in_array($terms_type, $arrTerms)) {
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        // 파일에서 내용 가져오기
        $path = WRITEPATH . 'static/'.$terms_type.'.html';
        if (file_exists($path)) {
            $content = file_get_contents($path);
            $data['content'] = $content;
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        } else {
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }
    }

    /**
     * 회원가입 처리
     */
    public function registerAction(): RedirectResponse
    {
        // Check if registration is allowed
        if (! setting('Auth.allowRegistration')) {
            return redirect()->to('/register')->withInput()
                ->with('error', lang('Auth.registerDisabled'));
        }

        $username = $this->request->getPost('username'); // 아이디
        $password = $this->request->getPost('password'); // 비밀번호
        $business_type = $this->request->getPost('business_type'); // 회원유형
        $business_name = $this->request->getPost('business_name'); // 상호/법인명
        $business_number = $this->request->getPost('business_number'); // 사업자등록번호
        $representative_name = $this->request->getPost('representative_name'); // 대표자명
        $mobile_number = $this->request->getPost('mobile_number'); // 휴대폰
        $email = $this->request->getPost('email'); // 이메일
        $address = $this->request->getPost('address'); // 주소

        $staff_name = $this->request->getPost('staff_name'); // 담당자명
        $staff_mobile = $this->request->getPost('staff_mobile'); // 담당자 휴대폰
        $staff_email = $this->request->getPost('staff_email'); // 담당자 이메일

        $marketing_consent = $this->request->getPost('marketing_consent'); // 마케팅 활용 동의

        $check_data = [
            'username' => $username,
            'password' => $password,
            'business_type' => $business_type,
            'business_name' => $business_name,
            'business_number' => $business_number,
            'representative_name' => $representative_name,
            'mobile_number' => $mobile_number,
            'email' => $email,
            'address' => $address,
            'staff_name' => $staff_name,
            'staff_mobile' => $staff_mobile,
            'staff_email' => $staff_email,
            'marketing_consent' => $marketing_consent,
        ];

        // validation 체크
        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|regex_match[/^[a-z][a-z0-9]{5,14}$/]',
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|strong_password_check',
            ],
            'business_type' => [
                'label' => 'Business Type',
                'rules' => 'required|in_list[P,C]',
            ],
            'business_name' => [
                'label' => 'Business Name',
                'rules' => 'required|min_length[2]|max_length[20]|regex_match[/^[가-힣a-zA-Z\s]+$/]',
            ],
            'business_number' => [
                'label' => 'Business Number',
                'rules' => 'permit_empty|min_length[10]|max_length[10]|regex_match[/^[0-9]+$/]',
            ],
            'business_file' => [
                'label' => 'Business File',
                'rules' => 'permit_empty|uploaded[business_file]|ext_in[business_file,jpg,png,pdf]|is_image[business_file]|max_size[business_file,1024]',
            ],
            'representative_name' => [
                'label' => 'Representative Name',
                'rules' => 'required|min_length[2]|max_length[20]|regex_match[/^[가-힣a-zA-Z\s]+$/]',
            ],
            'mobile_number' => [
                'label' => 'Mobile Number',
                'rules' => 'permit_empty|regex_match[/^01[016789]-\d{3,4}-\d{4}$/]|min_length[12]|max_length[13]',
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required|valid_email',
            ],
        ];

        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            return redirect()->to('/register')->withInput()->with('errors', $this->validator->getErrors());
        }

        // 아이디 중복 체크
        $result = $this->userService->checkDuplicateUsername($username);
        if($result['exists']) {
            return redirect()->to('/register')->withInput()->with('error', '이미 존재하는 아이디입니다.');
        }

        $check_data['business_file'] = '';
        try {
            $business_file = $this->request->getFile('business_file');

            // 파일 업로드 처리
            if (isset($business_file) && $business_file->isValid() && !$business_file->hasMoved()) {
                $uploadedPath = $this->fileHandler->uploadFile(
                    $business_file,
                    'biz_no', // 저장 경로
                    ['jpg', 'jpeg', 'png', 'pdf'], // 허용 확장자
                    1024 // 최대 크기 (KB)
                );

                if ($uploadedPath === false) {
                    return redirect()->to('/register')->withInput()->with('error', '파일 업로드에 실패했습니다.');
                }

                // 업로드된 파일 경로를 데이터베이스에 저장할 값으로 설정
                $check_data['business_file'] = $uploadedPath;
            }
        } catch (\Throwable $th) {
            return redirect()->to('/register')->withInput()->with('error', $th->getMessage());
        }

        // 서비스에서 회원 가입 신청 처리
        $result = $this->userService->setUser($check_data);

        // 결과 성공이 아니라면 업로드 이미지 삭제
        if ($result['result'] !== 'ok' && isset($uploadedPath)) {
            $this->fileHandler->deleteFile($uploadedPath);
        }

        if ($result['result'] !== 'ok') {
            return redirect()->to('/register')->withInput()->with('error', $result['message']);
        }

        return redirect()->route('register/complete');
    }

    /**
     * 회원가입 신청 완료
     */
    public function RegisterComplete()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        return $this->view('auth/register_complete');
   }
}