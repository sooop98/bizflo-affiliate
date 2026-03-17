<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

return [
    // 예외
    'unknownAuthenticator' => '{0}은 유효한 인증자가 아닙니다.',
    'unknownUserProvider' => '사용할 사용자 공급자를 결정할 수 없습니다.',
    'invalidUser' => '지정된 사용자를 찾을 수 없습니다.',
    'bannedUser' => '현재 금지되어 로그인할 수 없습니다.',
    'logOutBannedUser' => '금지되어 로그아웃되었습니다.',
    'badAttempt' => '로그인할 수 없습니다. 자격 증명을 확인하세요.',
    'noPassword' => '비밀번호가 없는 사용자를 검증할 수 없습니다.',
    'invalidPassword' => '로그인할 수 없습니다. 비밀번호를 확인하세요.',
    'noToken' => '모든 요청은 {0} 헤더에 베어러 토큰이 있어야 합니다.',
    'badToken' => '액세스 토큰이 잘못되었습니다.',
    'oldToken' => '액세스 토큰이 만료되었습니다.',
    'noUserEntity' => '비밀번호 검증을 위해 사용자 엔터티를 제공해야 합니다.',
    'invalidEmail' => '이메일 주소가 기록된 이메일과 일치하는지 확인할 수 없습니다.',
    'unableSendEmailToUser' => '죄송합니다. 이메일을 보내는 데 문제가 있었습니다. "{0}"으로 이메일을 보낼 수 없습니다.',
    'throttled' => '이 IP 주소에서 너무 많은 요청이 이루어졌습니다. {0}초 후에 다시 시도하세요.',
    'notEnoughPrivilege' => '원하는 작업을 수행하는 데 필요한 권한이 없습니다.',
    // JWT 예외
    'invalidJWT' => '토큰이 잘못되었습니다.',
    'expiredJWT' => '토큰이 만료되었습니다.',
    'beforeValidJWT' => '토큰을 아직 사용할 수 없습니다.',

    'email' => '이메일 주소',
    'username' => '아이디',
    'password' => '비밀번호',
    'passwordConfirm' => '비밀번호(다시)',
    'haveAccount' => '이미 계정이 있습니까?',
    'token' => '토큰',

    // 버튼
    'confirm' => '확인',
    'send' => '보내기',

    // 등록
    'register' => '등록',
    'registerDisabled' => '현재 등록이 허용되지 않습니다.',
    'registerSuccess' => '환영합니다!',

    // 로그인
    'login' => '로그인',
    'needAccount' => '계정이 필요하세요?',
    'rememberMe' => '기억해 주세요?',
    'forgotPassword' => '비밀번호 찾기',
    'useMagicLink' => '로그인 링크 사용',
    'magicLinkSubject' => '로그인 링크',
    'magicTokenNotFound' => '링크를 확인할 수 없습니다.',
    'magicLinkExpired' => '죄송합니다. 링크가 만료되었습니다.',
    'checkYourEmail' => '이메일을 확인하세요!',
    'magicLinkDetails' => '로그인 링크가 포함된 이메일을 보냈습니다. {0}분 동안만 유효합니다.',
    'magicLinkDisabled' => '현재 MagicLink 사용이 허용되지 않습니다.',
    'successLogout' => '성공적으로 로그아웃되었습니다.',
    'backToLogin' => '로그인으로 돌아가기',

    // 비밀번호
    'errorPasswordLength' => '비밀번호는 최소 {0, number}자 이상이어야 합니다.',
    'suggestPasswordLength' => '암호 문구 - 최대 255자 - 기억하기 쉬운 보안 비밀번호를 만드세요.',
    'errorPasswordCommon' => '비밀번호는 일반적인 비밀번호가 아니어야 합니다.',
    'suggestPasswordCommon' => '비밀번호는 65,000개 이상의 일반적으로 사용되는 비밀번호 또는 해킹을 통해 유출된 비밀번호와 비교되었습니다.',
    'errorPasswordPersonal' => '비밀번호에는 재해시된 개인 정보가 포함될 수 없습니다.',
    'suggestPasswordPersonal' => '이메일 주소나 사용자 이름의 변형은 비밀번호로 사용해서는 안 됩니다.',
    'errorPasswordTooSimilar' => '비밀번호가 사용자 이름과 너무 비슷합니다.',
    'suggestPasswordTooSimilar' => '사용자 이름의 일부를 비밀번호에 사용하지 마세요.',
    'errorPasswordPwned' => '비밀번호 {0}은 데이터 침해로 인해 노출되었으며 손상된 비밀번호 {2}개 중 {1, number}번 발견되었습니다.',
    'suggestPasswordPwned' => '{0}은 비밀번호로 사용해서는 안 됩니다. 어디에서든 사용 중이라면 즉시 변경하세요.',
    'errorPasswordEmpty' => '비밀번호가 필요합니다.',
    'errorPasswordTooLongBytes' => '비밀번호는 길이가 {param}바이트를 초과할 수 없습니다.',
    'passwordChangeSuccess' => '비밀번호가 성공적으로 변경되었습니다.',
    'userDoesNotExist' => '비밀번호가 변경되지 않았습니다. 사용자가 존재하지 않습니다.',
    'resetTokenExpired' => '죄송합니다. 재설정 토큰이 만료되었습니다.',

    // Email Globals
    'emailInfo' => '해당 사람에 대한 정보:',
    'emailIpAddress' => 'IP 주소:',
    'emailDevice' => '기기:',
    'emailDate' => '날짜:',

    // 2FA
    'email2FATitle' => '2단계 인증',
    'confirmEmailAddress' => '이메일 주소를 확인하세요.',
    'emailEnterCode' => '이메일을 확인하세요.',
    'emailConfirmCode' => '이메일 주소로 방금 보낸 6자리 코드를 입력하세요.',
    'email2FASubject' => '인증 코드',
    'email2FAMailBody' => '인증 코드는 다음과 같습니다.',
    'invalid2FAToken' => '코드가 올바르지 않습니다.',
    'need2FA' => '2단계 인증을 완료해야 합니다.',
    'needVerification' => '계정 활성화를 완료하려면 이메일을 확인하세요.',

    // 활성화
    'emailActivateTitle' => '이메일 활성화',
    'emailActivateBody' => '이메일 주소를 확인하기 위한 코드가 담긴 이메일을 방금 보냈습니다. 해당 코드를 복사하여 아래에 붙여넣으세요.',
    'emailActivateSubject' => '활성화 코드',
    'emailActivateMailBody' => '아래 코드를 사용하여 계정을 활성화하고 사이트 사용을 시작하세요.',
    'invalidActivateToken' => '코드가 올바르지 않습니다.',
    'needActivate' => '이메일 주소로 전송된 코드를 확인하여 등록을 완료해야 합니다.',
    'activationBlocked' => '로그인하기 전에 계정을 활성화해야 합니다.',

    // 그룹
    'unknownGroup' => '{0}은 유효한 그룹이 아닙니다.',
    'missingTitle' => '그룹에는 제목이 있어야 합니다.',

    // 권한
    'unknownPermission' => '{0}은 유효한 권한이 아닙니다.',

    // // Exceptions
    // 'unknownAuthenticator'  => '{0} is not a valid authenticator.',
    // 'unknownUserProvider'   => 'Unable to determine the User Provider to use.',
    // 'invalidUser'           => 'Unable to locate the specified user.',
    // 'bannedUser'            => 'Can not log you in as you are currently banned.',
    // 'logOutBannedUser'      => 'You have been logged out because you have been banned.',
    // 'badAttempt'            => 'Unable to log you in. Please check your credentials.',
    // 'noPassword'            => 'Cannot validate a user without a password.',
    // 'invalidPassword'       => 'Unable to log you in. Please check your password.',
    // 'noToken'               => 'Every request must have a bearer token in the {0} header.',
    // 'badToken'              => 'The access token is invalid.',
    // 'oldToken'              => 'The access token has expired.',
    // 'noUserEntity'          => 'User Entity must be provided for password validation.',
    // 'invalidEmail'          => 'Unable to verify the email address matches the email on record.',
    // 'unableSendEmailToUser' => 'Sorry, there was a problem sending the email. We could not send an email to "{0}".',
    // 'throttled'             => 'Too many requests made from this IP address. You may try again in {0} seconds.',
    // 'notEnoughPrivilege'    => 'You do not have the necessary permission to perform the desired operation.',
    // // JWT Exceptions
    // 'invalidJWT'     => 'The token is invalid.',
    // 'expiredJWT'     => 'The token has expired.',
    // 'beforeValidJWT' => 'The token is not yet available.',

    // 'email'           => 'Email Address',
    // 'username'        => 'Username',
    // 'password'        => 'Password',
    // 'passwordConfirm' => 'Password (again)',
    // 'haveAccount'     => 'Already have an account?',
    // 'token'           => 'Token',

    // // Buttons
    // 'confirm' => 'Confirm',
    // 'send'    => 'Send',

    // // Registration
    // 'register'         => 'Register',
    // 'registerDisabled' => 'Registration is not currently allowed.',
    // 'registerSuccess'  => 'Welcome aboard!',

    // // Login
    // 'login'              => '로그인',
    // 'needAccount'        => 'Need an account?',
    // 'rememberMe'         => 'Remember me?',
    // 'forgotPassword'     => 'Forgot your password?',
    // 'useMagicLink'       => 'Use a Login Link',
    // 'magicLinkSubject'   => 'Your Login Link',
    // 'magicTokenNotFound' => 'Unable to verify the link.',
    // 'magicLinkExpired'   => 'Sorry, link has expired.',
    // 'checkYourEmail'     => 'Check your email!',
    // 'magicLinkDetails'   => 'We just sent you an email with a Login link inside. It is only valid for {0} minutes.',
    // 'magicLinkDisabled'  => 'Use of MagicLink is currently not allowed.',
    // 'successLogout'      => 'You have successfully logged out.',
    // 'backToLogin'        => 'Back to Login',

    // // Passwords
    // 'errorPasswordLength'       => 'Passwords must be at least {0, number} characters long.',
    // 'suggestPasswordLength'     => 'Pass phrases - up to 255 characters long - make more secure passwords that are easy to remember.',
    // 'errorPasswordCommon'       => 'Password must not be a common password.',
    // 'suggestPasswordCommon'     => 'The password was checked against over 65k commonly used passwords or passwords that have been leaked through hacks.',
    // 'errorPasswordPersonal'     => 'Passwords cannot contain re-hashed personal information.',
    // 'suggestPasswordPersonal'   => 'Variations on your email address or username should not be used for passwords.',
    // 'errorPasswordTooSimilar'   => 'Password is too similar to the username.',
    // 'suggestPasswordTooSimilar' => 'Do not use parts of your username in your password.',
    // 'errorPasswordPwned'        => 'The password {0} has been exposed due to a data breach and has been seen {1, number} times in {2} of compromised passwords.',
    // 'suggestPasswordPwned'      => '{0} should never be used as a password. If you are using it anywhere change it immediately.',
    // 'errorPasswordEmpty'        => 'A Password is required.',
    // 'errorPasswordTooLongBytes' => 'Password cannot exceed {param} bytes in length.',
    // 'passwordChangeSuccess'     => 'Password changed successfully',
    // 'userDoesNotExist'          => 'Password was not changed. User does not exist',
    // 'resetTokenExpired'         => 'Sorry. Your reset token has expired.',

    // // Email Globals
    // 'emailInfo'      => 'Some information about the person:',
    // 'emailIpAddress' => 'IP Address:',
    // 'emailDevice'    => 'Device:',
    // 'emailDate'      => 'Date:',

    // // 2FA
    // 'email2FATitle'       => 'Two Factor Authentication',
    // 'confirmEmailAddress' => 'Confirm your email address.',
    // 'emailEnterCode'      => 'Confirm your Email',
    // 'emailConfirmCode'    => 'Enter the 6-digit code we just sent to your email address.',
    // 'email2FASubject'     => 'Your authentication code',
    // 'email2FAMailBody'    => 'Your authentication code is:',
    // 'invalid2FAToken'     => 'The code was incorrect.',
    // 'need2FA'             => 'You must complete a two-factor verification.',
    // 'needVerification'    => 'Check your email to complete account activation.',

    // // Activate
    // 'emailActivateTitle'    => 'Email Activation',
    // 'emailActivateBody'     => 'We just sent an email to you with a code to confirm your email address. Copy that code and paste it below.',
    // 'emailActivateSubject'  => 'Your activation code',
    // 'emailActivateMailBody' => 'Please use the code below to activate your account and start using the site.',
    // 'invalidActivateToken'  => 'The code was incorrect.',
    // 'needActivate'          => 'You must complete your registration by confirming the code sent to your email address.',
    // 'activationBlocked'     => 'You must activate your account before logging in.',

    // // Groups
    // 'unknownGroup' => '{0} is not a valid group.',
    // 'missingTitle' => 'Groups must have a title.',

    // // Permissions
    // 'unknownPermission' => '{0} is not a valid permission.',
];
