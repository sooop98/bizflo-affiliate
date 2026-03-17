$(function(){
    'use strict';

    $('#resetpasswordform input').on('keyup', function() {
        // 입력값이 변경될 때마다 기존 커스텀 메시지 제거
        $(this).nextAll('.custom-error').remove();
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');

    const passwordInput = document.getElementById('floatingPasswordInput');
    const passwordConfirmInput = document.getElementById('floatingPasswordConfirmInput');
    const toggleBtn = document.getElementById('togglePassword');
    const toggleBtnConfirm = document.getElementById('togglePasswordConfirm');

    const userIdInput = document.getElementsByName('user_id')[0];

    toggleBtn.addEventListener('click', function() {
        const icon = toggleBtn.querySelector('i');
        if (icon.classList.contains('fa-eye-slash')) {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    });

    toggleBtnConfirm.addEventListener('click', function() {
        const icon = toggleBtnConfirm.querySelector('i');
        if (icon.classList.contains('fa-eye-slash')) {
            passwordConfirmInput.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            passwordConfirmInput.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    });

    // 비밀번호
    passwordInput.addEventListener('keyup', function() {
        // 비밀번호 유효성 검사
        if (passwordInput.value === '') {
            parsleyMsg(passwordInput, '비밀번호를 입력해 주세요.');
            return;
        }
        if (!validatePassword(passwordInput.value)) {
            parsleyMsg(passwordInput, '비밀번호 형식이 맞지 않습니다.');
            return;
        }
        parsleyMsg(passwordInput, '', 'success');
    });

    // 비밀번호 확인
    passwordConfirmInput.addEventListener('keyup', function() {
        // 비밀번호 유효성 검사
        if (passwordConfirmInput.value === '') {
            parsleyMsg(passwordConfirmInput, '비밀번호를 입력해 주세요.');
            return;
        }
        if (!validatePassword(passwordConfirmInput.value)) {
            parsleyMsg(passwordConfirmInput, '비밀번호 형식이 맞지 않습니다.');
            return;
        }
        parsleyMsg(passwordConfirmInput, '', 'success');
        if (passwordInput.value !== passwordConfirmInput.value) {
            parsleyMsg(passwordConfirmInput, '비밀번호가 일치하지 않습니다.');
            return;
        } else {
            parsleyMsg(passwordConfirmInput, '확인되었습니다.', 'success');
        }
    });

    // 비밀번호 변경 처리
    form.addEventListener('submit', function(event) {
        event.preventDefault(); // 폼 제출 방지

        // 비밀번호 유효성 검사
        if (passwordInput.value === '') {
            parsleyMsg(passwordInput, '비밀번호를 입력해 주세요.');
            passwordInput.focus(); // 비밀번호 입력란에 포커스
            return;
        }
        if (!validatePassword(passwordInput.value)) {
            parsleyMsg(passwordInput, '비밀번호 형식이 맞지 않습니다.');
            passwordInput.focus(); // 비밀번호 입력란에 포커스
            return;
        }
        // 비밀번호 확인 유효성 검사
        if (passwordConfirmInput.value === '') {
            parsleyMsg(passwordConfirmInput, '비밀번호 확인을 입력해 주세요.');
            passwordConfirmInput.focus(); // 비밀번호 확인 입력란에 포커스
            return;
        }
        if (!validatePassword(passwordConfirmInput.value)) {
            parsleyMsg(passwordConfirmInput, '비밀번호 형식이 맞지 않습니다.');
            passwordConfirmInput.focus(); // 비밀번호 확인 입력란에 포커스
            return;
        }

        // 비밀번호와 비밀번호 확인이 일치하는지 확인
        if (passwordInput.value !== passwordConfirmInput.value) {
            parsleyMsg(passwordConfirmInput, '비밀번호가 일치하지 않습니다.');
            passwordConfirmInput.focus(); // 비밀번호 확인 입력란에 포커스
            return;
        }
        parsleyMsg(passwordConfirmInput, '확인되었습니다.', 'success');

        // AJAX 요청을 통해 아이디 중복 확인
        fetch('/resetpassword', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="csrf_bizflo_name"]').getAttribute('value')
            },
            body: JSON.stringify({ user_id: userIdInput.value, password: passwordInput.value })
        })
        .then(response => response.json())
        .then(data => {
            if (!data || typeof data !== 'object') {
                parsleyMsg(passwordConfirmInput, '서버 응답이 올바르지 않습니다. 나중에 다시 시도해 주세요.');
                passwordConfirmInput.focus();
                return;
            }
            // CSRF 토큰 업데이트
            if (data.csrfToken) {
                document.querySelector('input[name="csrf_bizflo_name"]').setAttribute('value', data.csrfToken); // CSRF 토큰 업데이트
            }
            if (data.error) {
                parsleyMsg(passwordConfirmInput, data.error);
                passwordConfirmInput.focus();
                return;
            }
            if (data.result) {
                alertMsg('변경이 완료되었습니다.');
                // 3초후 로그인 페이지 이동
                setTimeout(function() {
                    window.location.href = '/login';
                }, 3000);
            } else {
                alertMsg('변경에 실패했습니다.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alertMsg('비밀번호 변경에 실패했습니다. 나중에 다시 시도해 주세요.');
        });
    });
});
