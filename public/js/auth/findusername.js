$(function(){
    'use strict';

    $('#findusernameform input').on('keyup', function() {
        // 입력값이 변경될 때마다 기존 커스텀 메시지 제거
        $(this).nextAll('.custom-error').remove();
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');

    const inputAreaBtn = document.getElementById('input_area').getElementsByTagName('button')[0];

    const representativeNameInput = document.getElementsByName('representative_name')[0];
    const mobileNumberInput = document.getElementsByName('mobile_number')[0];

    const btnGoFindPassword = document.getElementById('btnGoFindPassword');

    let isInputRepresentativeNamePassed = false; // 대표자명 입력값 통과 여부
    let isInputMobileNumberPassed = false; // 휴대폰 번호 입력값 통과 여부

    // 대표자명
    representativeNameInput.addEventListener('keyup', function() {
        const allowedPattern = /^[가-힣a-zA-Z]$/;
        // 대표자명 유효성 검사
        const representativeName = representativeNameInput.value;
        // 허용되는 문자만 남기고 나머지 제거
        const filtered = representativeName.split('').filter(char => allowedPattern.test(char)).join('');

        // 필터링된 값으로 다시 설정
        if (representativeName !== filtered) {
            representativeNameInput.value = filtered;
        }

        if (validateBusinessName(representativeName)) {
            isInputRepresentativeNamePassed = true;
        } else {
            isInputRepresentativeNamePassed = false;
        }

        checkBtnDisabled();
    });

    // 휴대폰 번호
    // 사용자는 숫자만 입력 10자리, 11자리 '-' 자동 삽입
    // 010-000-0000, 010-0000-0000 형식 허용
    mobileNumberInput.addEventListener('input', function() {
        // 입력값에서 숫자만 남기고 제거
        let mobileNumber = mobileNumberInput.value.replace(/[^0-9]/g, '');
        // 11자리 숫자만 허용
        if (mobileNumber.length > 11) {
            mobileNumber = mobileNumber.slice(0, 11);
        }
        // 첫번째 숫자가 0이 아니면
        if (mobileNumber.length > 0 && mobileNumber[0] !== '0') {
            mobileNumberInput.value = '';
            return;
        }
        // 두번째 숫자가 1이 아니면
        if (mobileNumber.length > 1 && mobileNumber[1] !== '1') {
            mobileNumberInput.value = '01';
            return;
        }
        // 세번째 숫자가 0, 1, 6, 7, 8, 9가 아니면
        if (mobileNumber.length > 2 && !['0', '1', '6', '7', '8', '9'].includes(mobileNumber[2])) {
            mobileNumberInput.value = '01';
            return;
        }
        // '-' 자동 삽입
        if (mobileNumber.length > 3 && mobileNumber.length <= 6) {
            mobileNumber = mobileNumber.replace(/(\d{3})(\d{0,4})/, '$1-$2');
        } else if (mobileNumber.length > 5 && mobileNumber.length <= 10) {
            mobileNumber = mobileNumber.replace(/(\d{3})(\d{3})(\d{0,4})/, '$1-$2-$3');
        } else if (mobileNumber.length > 6 && mobileNumber.length <= 11) {
            mobileNumber = mobileNumber.replace(/(\d{3})(\d{4})(\d{0,4})/, '$1-$2-$3');
        }
        // 입력란에 다시 설정
        mobileNumberInput.value = mobileNumber;

        if (validateMobileNumber(mobileNumber)) {
            isInputMobileNumberPassed = true;
        } else {
            isInputMobileNumberPassed = false;
        }

        checkBtnDisabled();
    });

    // 아이디 찾기 확인 버튼 활성/비활성 처리
    function checkBtnDisabled() {
        if (isInputRepresentativeNamePassed && isInputMobileNumberPassed) {
            inputAreaBtn.disabled = false;
            inputAreaBtn.classList.remove('disabled');
        } else {
            inputAreaBtn.disabled = true;
            inputAreaBtn.classList.add('disabled');
        }
    }

    // 폼 제출 이벤트 핸들러
    form.addEventListener('submit', function(event) {
        event.preventDefault(); // 폼 제출 방지

        // 대표자명 유효성 검사
        const representativeName = representativeNameInput.value.trim();
        if (representativeName === '') {
            parsleyMsg(representativeNameInput, '대표자명을 입력해 주세요.');
            representativeNameInput.focus(); // 대표자명 입력란에 포커스
            return;
        }
        if (!validateBusinessName(representativeName)) {
            parsleyMsg(representativeNameInput, '대표자명을 정확하게 입력해 주세요.');
            representativeNameInput.focus(); // 대표자명 입력란에 포커스
            return;
        }

        // 휴대폰 번호 유효성 검사
        const mobileNumber = mobileNumberInput.value.replace(/[^0-9]/g, ''); // 숫자만 남기고 제거
        if (mobileNumber === '') {
            parsleyMsg(mobileNumberInput, '휴대폰 번호를 입력해 주세요.');
            mobileNumberInput.focus(); // 휴대폰 번호 입력란에 포커스
            return;
        }
        if (!validateMobileNumber(mobileNumber)) {
            parsleyMsg(mobileNumberInput, '휴대폰 번호 형식이 맞지 않습니다.');
            mobileNumberInput.focus(); // 휴대폰 번호 입력란에 포커스
            return;
        }

        form.submit();
    });

    btnGoFindPassword.addEventListener('click', function() {
        window.location.href = '/findpassword';
    });

    // 이벤트 발생시켜 활성화 체크
    representativeNameInput.dispatchEvent(new Event('keyup'));
    mobileNumberInput.dispatchEvent(new Event('input'));
});

// 아이디 찾기 결과
function openResultArea(username) {
    const inputArea = document.getElementById('input_area');
    const resultArea = document.getElementById('result_area');
    const val_username = document.getElementById('val_username');
    val_username.textContent = username;
    resultArea.classList.remove('d-none');
    inputArea.style.display = 'none';
}
