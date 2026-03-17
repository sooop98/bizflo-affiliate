$(function(){
    'use strict';

    $('#registerform input').on('keyup', function() {
        // 입력값이 변경될 때마다 기존 커스텀 메시지 제거
        $(this).nextAll('.custom-error').remove();
    });

    $('#registerform input[name=business_type]').on('click', function() {
        // 사업자 유형 선택 시 기존 커스텀 메시지 제거
        $(this).closest('.business_type_row').parent().find('.custom-error').remove();
    });

    // 약관보기
    $('.agreeService, .agreePrivacy, .agreeThirdParty, .agreeMarketing').on('click', function() {
        const terms_type = $(this).data('type');
        $.ajax({
            url: '/auth/terms/' + terms_type,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if(data.content) {
                    alertMsg(data.content);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alertMsgError('약관을 불러오는 데 실패했습니다.', errorThrown);
            }
        });
    });

});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');

    const usernameInput = document.getElementsByName('username')[0];
    const passwordInput = document.getElementsByName('password')[0];
    const passwordConfirmInput = document.getElementsByName('password_confirm')[0];
    const toggleBtn = document.getElementById('togglePassword');
    const toggleBtnConfirm = document.getElementById('togglePasswordConfirm');
    const businesstypeInput0 = document.getElementsByName('business_type')[0];
    const businesstypeInput1 = document.getElementsByName('business_type')[1];
    const businessNameInput = document.getElementsByName('business_name')[0];
    const businessNumberInput = document.getElementsByName('business_number')[0];
    const businessFileInput = document.getElementsByName('business_file')[0];
    const representativeNameInput = document.getElementsByName('representative_name')[0];
    const mobileNumberInput = document.getElementsByName('mobile_number')[0];
    const emailInput = document.getElementsByName('email')[0];

    const addManagerBtn = document.getElementById('addStaff');

    // area_staff 요소를 템플릿으로 가져오기
    const staffTemplate = document.querySelector('.area_staff').cloneNode(true);

    const allAgreeCheckbox = document.getElementById('agreeAll');
    const agreeServiceCheckbox = document.getElementById('agreeService');
    const agreePrivacyCheckbox = document.getElementById('agreePrivacy');
    const agreeThirdPartyCheckbox = document.getElementById('agreeThirdParty');
    const agreeMarketingCheckbox = document.getElementById('agreeMarketing');

    // 눈금자 처리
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

    // 아이디 중복 확인 버튼 클릭 이벤트 핸들러
    const checkDuplicateBtn = document.getElementById('checkDuplicateBtn');
    checkDuplicateBtn.addEventListener('click', function() {
        const username = usernameInput.value.trim().toLowerCase();
        usernameInput.value = username; // 소문자로 변환하여 입력란에 다시 설정

        // 아이디 입력값이 비어있는지 확인
        if (username === '') {
            parsleyMsg(usernameInput, '아이디를 입력해 주세요.');
            usernameInput.focus();
            return;
        }
        if (!validateUsername(username)) {
            parsleyMsg(usernameInput, '아이디는 영소문자로 시작하고, 숫자 포함 6~15자여야 합니다.');
            usernameInput.focus();
            return;
        }

        // AJAX 요청을 통해 아이디 중복 확인
        fetch('/auth/check-duplicate-username', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="csrf_bizflo_name"]').getAttribute('value')
            },
            body: JSON.stringify({ username: username })
        })
        .then(response => response.json())
        .then(data => {
            if (!data || typeof data !== 'object') {
                parsleyMsg(usernameInput, '서버 응답이 올바르지 않습니다. 나중에 다시 시도해 주세요.');
                usernameInput.focus();
                return;
            }
            // CSRF 토큰 업데이트
            if (data.csrfToken) {
                document.querySelector('input[name="csrf_bizflo_name"]').setAttribute('value', data.csrfToken); // CSRF 토큰 업데이트
            }
            if (data.error) {
                parsleyMsg(usernameInput, data.error);
                usernameInput.focus();
                return;
            }
            if (data.exists) {
                parsleyMsg(usernameInput, '이미 사용 중인 아이디입니다.');
                usernameInput.focus();
            } else {
                parsleyMsg(usernameInput, '사용 가능한 아이디입니다.', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alertMsg('아이디 중복 확인에 실패했습니다. 나중에 다시 시도해 주세요.');
        });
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
        if (passwordInput.value !== passwordConfirmInput.value) {
            parsleyMsg(passwordConfirmInput, '비밀번호가 일치하지 않습니다.');
            return;
        }
        parsleyMsg(passwordConfirmInput, '', 'success');
    });
    
    // 상호/법인명
    businessNameInput.addEventListener('keyup', function() {
        const allowedPattern = /^[가-힣a-zA-Z]$/;
        // 상호/법인명 유효성 검사
        const businessName = businessNameInput.value;
        // 허용되는 문자만 남기고 나머지 제거
        const filtered = businessName.split('').filter(char => allowedPattern.test(char)).join('');

        // 필터링된 값으로 다시 설정
        if (businessName !== filtered) {
            businessNameInput.value = filtered;
        }
    });

    // 사업자등록번호
    businessNumberInput.addEventListener('keyup', function() {
        // 입력값에서 숫자만 남기고 제거
        let businessnumber = businessNumberInput.value.replace(/[^0-9]/g, '');

        // 10자리 숫자만 허용
        if (businessnumber.length > 10) {
            businessnumber = businessnumber.slice(0, 10);
        }

         // 입력란에 다시 설정
        businessNumberInput.value = businessnumber;
    });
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
            parsleyMsg(usernameInput, '아이디는 영소문자로 시작하고, 숫자 포함 6~15자여야 합니다.');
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

        // 사업자 유형 선택 확인
        if (!businesstypeInput0.checked && !businesstypeInput1.checked) {
            parsleyMsg(document.getElementsByClassName('business_type_row')[0], '사업자 유형을 선택해 주세요.');
            businesstypeInput0.focus(); // 사업자 유형 입력란에 포커스
            return;
        }

        // 상호/법인명 유효성 검사
        const businessName = businessNameInput.value.trim();
        if (businessName === '') {
            parsleyMsg(businessNameInput, '상호/법인명을 입력해 주세요.');
            businessNameInput.focus(); // 상호/법인명 입력란에 포커스
            return;
        }
        if (!validateBusinessName(businessName)) {
            parsleyMsg(businessNameInput, '상호/법인명을 정확하게 입력해 주세요.');
            businessNameInput.focus(); // 상호/법인명 입력란에 포커스
            return;
        }

        // 사업자등록번호가 있다면 유효성 검사
        // 숫자만, 10자리로 입력
        if (businessNumberInput.value.trim() !== '') {
            const businessNumber = businessNumberInput.value.trim();
            const regex = /^\d{10}$/; // 10자리 숫자
            if (!regex.test(businessNumber)) {
                parsleyMsg(businessNumberInput, '사업자등록번호는 10자리 숫자로 입력해 주세요.');
                businessNumberInput.focus(); // 사업자등록번호 입력란에 포커스
                return;
            }
        }

        // 사업자등록증 파일을 선택했다면 유효성 검사
        if (businessFileInput.files.length > 0) {
            const file = businessFileInput.files[0];
            const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            const maxSize = 5 * 1024 * 1024; // 5MB

            // 파일 타입 검사
            if (!allowedTypes.includes(file.type)) {
                parsleyMsg(businessFileInput, 'jpg, png, pdf 형식의 파일만 등록 가능합니다.');
                businessFileInput.focus(); // 사업자등록증 입력란에 포커스
                return;
            }

            // 파일 크기 검사
            if (file.size > maxSize) {
                parsleyMsg(businessFileInput, '파일 크기는 5MB 이하로 등록해 주세요.');
                businessFileInput.focus(); // 사업자등록증 입력란에 포커스
                return;
            }
        }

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

        // 이메일 유효성 검사
        const email = emailInput.value.trim();
        if (email === '') {
            parsleyMsg(emailInput, '이메일을 입력해 주세요.');
            emailInput.focus(); // 이메일 입력란에 포커스
            return;
        }
        if (!validateEmail(email)) {
            parsleyMsg(emailInput, '이메일 형식이 맞지 않습니다.');
            emailInput.focus(); // 이메일 입력란에 포커스
            return;
        }

        // 약관 동의 유효성 검사
        if (!agreeServiceCheckbox.checked) {
            alertMsg('서비스 이용약관에 동의해 주세요.');
            return;
        }
        if (!agreePrivacyCheckbox.checked) {
            alertMsg('개인정보 수집 및 이용에 동의해 주세요.');
            return;
        }
        if (!agreeThirdPartyCheckbox.checked) {
            alertMsg('제3자 제공 동의에 동의해 주세요.');
            return;
        }

        form.submit();
    });

    // 담당자 정보 추가하기
    addManagerBtn.addEventListener('click', function() {
        // staffTemplate를 복제하여 새로운 담당자 정보 추가
        const newStaff = staffTemplate.cloneNode(true);
        newStaff.classList.remove('d-none'); // 숨김 클래스 제거

        // addManagerBtn element의 부모 요소에서 담당자 정보 템플릿 추가하기
        addManagerBtn.closest('h6').insertAdjacentElement('afterend', newStaff);
    });

    // 담당자 정보 삭제하기
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('removeStaff')) {
            const staffRow = event.target.closest('.area_staff');
            if (staffRow) {
                staffRow.remove(); // 해당 담당자 정보 삭제
            }
        }
    });

    // 담당자 정보 입력값 유효성 검사
    document.addEventListener('keyup', function(event) {
        // 담당자 이름 유효성 검사
        if (event.target.classList.contains('staff_name')) {
            const staffName = event.target.value.trim();
            if (staffName !== '') {
                const allowedPattern = /^[가-힣a-zA-Z]$/;
                // 허용되는 문자만 남기고 나머지 제거
                const filtered = staffName.split('').filter(char => allowedPattern.test(char)).join('');

                // 필터링된 값으로 다시 설정
                if (staffName !== filtered) {
                    event.target.value = filtered;
                }
            }
        }
    });
    document.addEventListener('input', function(event) {
        // 담당자 휴대폰 번호 유효성 검사
        if (event.target.classList.contains('staff_mobile')) {
            let mobileNumber = event.target.value.replace(/[^0-9]/g, ''); // 숫자만 남기고 제거
            // 11자리 숫자만 허용
            if (mobileNumber.length > 11) {
                mobileNumber = mobileNumber.slice(0, 11);
            }
            // 첫번째 숫자가 0이 아니면
            if (mobileNumber.length > 0 && mobileNumber[0] !== '0') {
                event.target.value = '';
                return;
            }
            // 두번째 숫자가 1이 아니면
            if (mobileNumber.length > 1 && mobileNumber[1] !== '1') {
                event.target.value = '01';
                return;
            }
            // 세번째 숫자가 0, 1, 6, 7, 8, 9가 아니면
            if (mobileNumber.length > 2 && !['0', '1', '6', '7', '8', '9'].includes(mobileNumber[2])) {
                event.target.value = '01';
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
            event.target.value = mobileNumber;
        }
    });

    // 약관 전체 동의 처리
    allAgreeCheckbox.addEventListener('click', function() {
        agreeServiceCheckbox.checked = allAgreeCheckbox.checked;
        agreeMarketingCheckbox.checked = allAgreeCheckbox.checked;
        agreeThirdPartyCheckbox.checked = allAgreeCheckbox.checked;
        agreePrivacyCheckbox.checked = allAgreeCheckbox.checked; // 개인정보 수집 및 이용 동의도 전체 동의에 포함
    });
});
