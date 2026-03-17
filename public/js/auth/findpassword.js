$(function(){
    'use strict';

    $('#findpasswordform input').on('keyup', function() {
        // 입력값이 변경될 때마다 기존 커스텀 메시지 제거
        $(this).nextAll('.custom-error').remove();
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const formBtn = document.querySelector('form').getElementsByTagName('button')[1];

    const usernameInput = document.getElementsByName('username')[0];
    const mobileNumberInput = document.getElementsByName('mobile_number')[0];
    const verificationNumberInput = document.getElementsByName('verification_number')[0];

    let isInputUsernamePassed = false; // 아이디 입력값 통과 여부
    let isInputMobileNumberPassed = false; // 휴대폰 번호 입력값 통과 여부

    const btnReceiveVerifyNumber = document.getElementById('btnReceiveVerifyNumber');
    const countArea = document.getElementById('count_area'); // 인증번호 카운트

    let goTimer = false; // 타이머 작동 여부

    // 아이디
    usernameInput.addEventListener('keyup', function() {
        let username = usernameInput.value.trim().toLowerCase();
        usernameInput.value = username; // 소문자로 변환하여 입력란에 다시 설정
        
        // 입력값에서 영소문자, 숫자만 남기고 제거
        username = usernameInput.value.replace(/[^a-z0-9]/g, '');

        // 첫번째 영소문자 아니면
        if (username.length > 0 && username[0].replace(/[^a-z]/g, '') === '') {
            usernameInput.value = '';
            return;
        }

        // 필터링된 값으로 다시 설정
        usernameInput.value = username;

        if (validateUsername(usernameInput.value)) {
            isInputUsernamePassed = true;
        } else {
            isInputUsernamePassed = false;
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

    // 인증번호 받기 버튼 활성/비활성 처리
    function checkBtnDisabled() {
        if (isInputUsernamePassed && isInputMobileNumberPassed) {
            btnReceiveVerifyNumber.disabled = false;
            btnReceiveVerifyNumber.classList.remove('disabled');
        } else {
            btnReceiveVerifyNumber.disabled = true;
            btnReceiveVerifyNumber.classList.add('disabled');
        }
    }

    // 인증번호 받기 이벤트 핸들러
    btnReceiveVerifyNumber.addEventListener('click', function() {
        const username = usernameInput.value.trim().toLowerCase();
        const mobile_number = mobileNumberInput.value;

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

        // 휴대폰 유효성 검사
        if (mobile_number === '') {
            parsleyMsg(mobileNumberInput, '휴대폰 번호를 입력해 주세요.');
            mobileNumberInput.focus();
            return;
        }
        if (!validateMobileNumber(mobile_number)) {
            parsleyMsg(mobileNumberInput, '휴대폰 번호를 정확하게 입력해 주세요.');
            mobileNumberInput.focus();
            return;
        }

        // 인증번호 받기
        fetch('/auth/send-verify-number', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="csrf_bizflo_name"]').getAttribute('value')
            },
            body: JSON.stringify({ username: username, mobile_number: mobile_number })
        })
        .then(response => response.json())
        .then(data => {
            if (!data || typeof data !== 'object') {
                parsleyMsg(mobileNumberInput, '서버 응답이 올바르지 않습니다. 나중에 다시 시도해 주세요.');
                mobileNumberInput.focus();
                return;
            }
            // CSRF 토큰 업데이트
            if (data.csrfToken) {
                document.querySelector('input[name="csrf_bizflo_name"]').setAttribute('value', data.csrfToken); // CSRF 토큰 업데이트
            }
            if (data.error) {
                parsleyMsg(mobileNumberInput, data.error);
                mobileNumberInput.focus();
                return;
            }
            if (!data.exists) {
                if (!data.usernameMatched) {
                    parsleyMsg(usernameInput, '아이디가 등록된 정보와 일치하지 않습니다.');
                    usernameInput.focus();
                } else if (!data.mobileMatched) {
                    parsleyMsg(mobileNumberInput, '휴대폰 번호가 등록된 정보와 일치하지 않습니다.');
                    mobileNumberInput.focus();
                }
            } else {
                if (!data.sendsms) {
                    parsleyMsg(mobileNumberInput, '인증번호 문자발송에 실패하였습니다.');
                    mobileNumberInput.focus();
                } else {
                    // input, button 비활성화
                    usernameInput.disabled = true;
                    mobileNumberInput.disabled = true;
                    btnReceiveVerifyNumber.disabled = true;
                    btnReceiveVerifyNumber.classList.add('disabled');

                    // 인증번호 입력 활성화
                    verificationNumberInput.disabled = false;
                    verificationNumberInput.focus();

                    // 카운트 활성화
                    countArea.classList.remove('d-none');
                    goTimer = true;
                    timerRemain(180);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alertMsg('인증번호 받기에 실패했습니다. 나중에 다시 시도해 주세요.');
        });
    });

    // 남은 시간 계산
    function timerRemain(count) {
        if (count > 0) {
            // 카운트 값을 분:초 로 출력
            let minutes = Math.floor(count / 60);
            let seconds = count % 60;
            let formattedTime = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            countArea.textContent = formattedTime;
            count--;
            if (goTimer === true) {
                setTimeout(function() {
                    timerRemain(count);
                }, 1000);
            }
        } else {
            // 인증번호 폐기
            clearVerifyNumber();

            // 카운트 종료
            countArea.classList.add('d-none');
            // input, button 활성화
            usernameInput.disabled = false;
            mobileNumberInput.disabled = false;
            btnReceiveVerifyNumber.disabled = false;
            btnReceiveVerifyNumber.classList.remove('disabled');
            // 인증번호 입력 비활성화
            verificationNumberInput.disabled = true;
            verificationNumberInput.value = '';
        }
    }

    // 인증번호 폐기
    function clearVerifyNumber() {
        // 인증번호 받기
        fetch('/auth/clear-verify-number', {
            method: 'GET',
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // 인증번호 입력
    verificationNumberInput.addEventListener('input', function() {
        // 입력값에서 숫자만 남기고 제거
        let verificationNumber = verificationNumberInput.value.replace(/[^0-9]/g, '');
        // 6자리 숫자만 허용
        if (verificationNumber.length > 6) {
            verificationNumber = verificationNumber.slice(0, 6);
        }
        verificationNumberInput.value = verificationNumber;

        if (verificationNumber.length === 6) {
            // 인증번호 검증
            checkVerifyNumber(verificationNumber);
        }
    });

    // 인증번호 검증
    function checkVerifyNumber(verify_number) {
        // 인증번호 체크
        fetch('/auth/check-verify-number', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="csrf_bizflo_name"]').getAttribute('value')
            },
            body: JSON.stringify({ verify_number: verify_number })
        })
        .then(response => response.json())
        .then(data => {
            if (!data || typeof data !== 'object') {
                parsleyMsg(verificationNumberInput, '서버 응답이 올바르지 않습니다. 나중에 다시 시도해 주세요.');
                verificationNumberInput.focus();
                return;
            }
            // CSRF 토큰 업데이트
            if (data.csrfToken) {
                document.querySelector('input[name="csrf_bizflo_name"]').setAttribute('value', data.csrfToken); // CSRF 토큰 업데이트
            }
            if (data.error) {
                parsleyMsg(verificationNumberInput, data.error);
                verificationNumberInput.focus();
                return;
            }
            if (!data.is_verified) {
                parsleyMsg(verificationNumberInput, '유효하지 않거나 만료된 인증번호 입니다.');
                verificationNumberInput.focus();
            } else {
                // 검증 성공
                parsleyMsg(verificationNumberInput, '확인되었습니다.', 'success');

                // 인증번호 입력 비활성화
                verificationNumberInput.disabled = true;
                verificationNumberInput.value = '';

                // 카운트 활성화
                goTimer = false;
                countArea.classList.add('d-none');

                // 확인 버튼 활성화
                formBtn.disabled = false;
                formBtn.classList.remove('disabled');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alertMsg('인증번호 받기에 실패했습니다. 나중에 다시 시도해 주세요.');
        });
    }

    // 확인 클리
    form.addEventListener('submit', function(event) {
        usernameInput.disabled = false;
        mobileNumberInput.disabled = false;
    });
});
