$(function(){
    'use strict';

    $('#loginform input').on('keyup', function() {
        // 입력값이 변경될 때마다 기존 커스텀 메시지 제거
        $(this).nextAll('.custom-error').remove();
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');

    const usernameInput = document.getElementsByName('username')[0];
    const passwordInput = document.getElementsByName('password')[0];
    const toggleBtn = document.getElementById('togglePassword');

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

    // 폼 제출 이벤트 핸들러
    form.addEventListener('submit', function(event) {
        event.preventDefault(); // 폼 제출 방지

        const username = usernameInput.value.trim().toLowerCase();
        usernameInput.value = username; // 소문자로 변환하여 입력란에 다시 설정

        // 아이디 유효성 검사
        if (username === '') {
            parsleyMsg(usernameInput, '아이디를 입력해 주세요.');
            usernameInput.focus();
            return;
        }
        if (!validateUsername(username)) {
            parsleyMsg(usernameInput, '아이디를 정확하게 입력해 주세요.');
            usernameInput.focus();
            return;
        }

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

        form.submit();
    });
});
