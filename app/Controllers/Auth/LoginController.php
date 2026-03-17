<?php

namespace App\Controllers\Auth;

use CodeIgniter\Shield\Controllers\LoginController as BaseLoginController;
use CodeIgniter\HTTP\RedirectResponse;

use App\Services\UserService;

class LoginController extends BaseLoginController
{
    protected UserService $userService;

    public function __construct()
    {
        // 사용자 서비스 인스턴스 생성
        $this->userService = new UserService();
    }

    /**
     * Displays the form the login to the site.
     *
     * @return RedirectResponse|string
     */
    public function loginView()
    {
        // 이미 로그인이라면 항상 대시보드로 (설정값 사용 X)
        if (auth()->loggedIn()) {
            return redirect()->to(site_url('dashboard'));
        }

        $authenticator = auth('session')->getAuthenticator();

        if ($authenticator->hasAction()) {
            return redirect()->route('auth-action-show');
        }

        // 💡 남아있는 remember-me 쿠키가 꼬였을 때를 대비해 로그인 화면 진입 시 한 번 정리
        try { auth()->forget(); } catch (\Throwable $e) {}

        return $this->view(setting('Auth.views')['login']);
    }

    /**
     * Attempts to log the user in.
     */
    public function loginAction(): RedirectResponse
    {
        $username = $this->request->getPost('username'); // 아이디
        $password = $this->request->getPost('password'); // 비밀번호

        $check_data = [
            'username' => $username,
            'password' => $password,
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
        ];

        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            return redirect()->route('login')->withInput()->with('error', '아이디 또는 비밀번호가 맞지 않습니다.<br>다시 확인해 주세요.');
        }

        // 등록 여부 체크
        $result = $this->userService->checkRegistration($username);
        if (!$result['result']) {
            return redirect()->route('login')->withInput()->with('error', '아이디 및 비밀번호가 맞지 않습니다.<br>다시 확인해 주세요.');
        }

        // 승인 여부 체크
        $result = $this->userService->checkApproval($username);
        if (!$result['result']) {
            return redirect()->route('login')->withInput()->with('error', '승인되지 않은 계정입니다.<br>승인이 완료된 후 다시 시도해 주세요.');
        }

        // 활성화 여부 체크
        $result = $this->userService->checkActive($username);
        if (!$result['result']) {
            return redirect()->route('login')->withInput()->with('error', '계정이 비활성화되었습니다.<br>자세한 내용은 고객센터에 문의해 주세요.');
        }
        
        $credentials['password'] = $this->request->getPost('password');
        $credentials['username'] = $this->request->getPost('username');
        $remember                = false;

        /** @var Session $authenticator */
        $authenticator = auth('session')->getAuthenticator();

        // Attempt to login
        $result = $authenticator->remember($remember)->attempt($credentials);
        if (! $result->isOK()) {
            return redirect()->route('login')->withInput()->with('error', '아이디 또는 비밀번호가 맞지 않습니다.<br>다시 확인해 주세요.');
        }

        // Check if the user belongs to the 'user' group
        $user = $authenticator->getUser();
        if (! $user->inGroup('user')) {
            auth()->logout();
            return redirect()->route('login')->with('error', '접근할 수 있는 권한이 없습니다.');
        }

        return redirect()->to(site_url('dashboard'))->withCookies();
    }

    /**
     * Logs the current user out.
     */
    public function logoutAction(): RedirectResponse
    {
        // Capture logout redirect URL before auth logout,
        // otherwise you cannot check the user in `logoutRedirect()`.
        $url = config('Auth')->logoutRedirect();

        auth()->logout();

        return redirect()->to($url)->with('message', lang('Auth.successLogout'));
    }
}
