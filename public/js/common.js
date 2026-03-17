// 모든 AJAX 요청에 대해 자동으로 로딩 애니메이션 처리
$(document).ajaxStart(function() {
    $('#loading').show(); // 요청이 시작되면 로딩 애니메이션 표시
});

$(document).ajaxStop(function() {
    $('#loading').hide(); // 모든 AJAX 요청이 완료되면 로딩 애니메이션 숨김
});

$(document).ajaxError(function() {
    $('#loading').hide(); // 오류가 발생한 경우 로딩 애니메이션 숨김
});

// alert
function alertMsg(msg) {
    $('.msgArea').html('');
    $('.msgArea').html(msg);
    $('#modalAlertMsg').modal('show');
}

// success alert
function alertMsgSuccess(msg) {
    $('.msgSuccessArea').html('');
    $('.msgSuccessArea').html(msg);
    $('#modalAlertMsgSuccess').modal('show');
}

// error alert
function alertMsgError(msg, msg2) {
    $('.msgErrorArea').html('');
    $('.msgErrorDetailArea').html('');
    $('.msgErrorArea').html(msg);
    $('.msgErrorDetailArea').html(msg2);
    $('#modalAlertMsgError').modal('show');
}

// parsley message
function parsleyMsg(obj, msg, msg_type = '') {
    const $input = $(obj);

    // 기존 parsley 오류 메시지 제거
    $input.nextAll('.parsley-errors-list').remove();

    var addClass = '';
    if(msg_type === 'success') addClass = ' tx-success';
    else if(msg_type === 'warning') addClass = ' tx-warning';
    else if(msg_type === 'info') addClass = ' tx-info';

    // 새 커스텀 메시지 삽입
    $input.removeClass('parsley-success'); // 기존 parsley 성공 클래스 제거
    $input.removeClass('parsley-error'); // 기존 parsley 오류 클래스 제거
    if(msg_type === 'success') $input.addClass('parsley-success'); // parsley 성공 클래스 추가
    else $input.addClass('parsley-error'); // parsley 오류 클래스 추가
    $input.after(`
    <ul class="parsley-errors-list filled custom-error">
        <li class="` + addClass + `">` + msg + `</li>
    </ul>
    `);
}

// Datepicker
$('.fc-datepicker, .fc-datepicker2').datepicker({
    dateFormat: 'yy/mm/dd',
    showOtherMonths: true,
    selectOtherMonths: true,
});

// Timepicker
$('.fc-timepicker').timepicker({
    timeFormat: 'H:i',
    step: 30,
});

// 파일 선택 이벤트 핸들러
$('.custom-file-input').on('change', function () {
    // 선택한 파일의 이름 가져오기
    var fileName = $(this).val().split('\\').pop();

    // 파일명이 없으면 기본 텍스트 표시
    if (!fileName) {
        fileName = '파일 선택...';
    }

    // 파일명을 <span> 태그에 업데이트
    $(this).next('.custom-file-control').text(fileName);
});

function validateDateFormat(date) {
    var datePattern = /^\d{4}\/\d{2}\/\d{2}$/; // YYYY/MM/DD 형식
    return datePattern.test(date);
}

// 왼족 서브 메뉴 on/off
$(document).ready(function() {
    var currentUrl = window.location.href; // 현재 url 가져오기
    const arrSubPath = {
        '/banner/':2,
        '/report/':3,
        '/config/':4,
        '/user/':1,
    };
    
    $('.br-menu-link').removeClass('show-sub'); // 서브 메뉴 off
    // url 체크 서브 메뉴 on
    for (const [path, idx] of Object.entries(arrSubPath)) {
        if (currentUrl.indexOf(path) !== -1) {
            $('.br-menu-link:eq('+idx+')').trigger('click'); // 서브 메뉴 on
            break;
        }
    }
});

function validateUsername(username) {
    // 영문 소문자 및 숫자를 조합하여 사용한다
    // 아이디의 첫 글자는 반드시 영문으로한다
    // 아이디는 6자 이상 15자 이하로 한다
    // 예시: abc123, a1b2c3, user1234
    const regex = /^[a-z][a-z0-9]{5,14}$/;
    return regex.test(username);
}

function validatePassword(password) {
    // 영문 대문자, 영문 소문자, 숫자, 특수문자 중 3가지를 필수 포함한다
    // 허용 가능 특수문자 : !@#$%^&*()-_+=
    // 비밀번호는 8자 이상 16자 이하로 한다
    // 예시: Abc123!, a1B2c3@, User1234#
    let totalCount = 0;
    // 영문 대문자 확인
    const hasUpperCase = /[A-Z]/.test(password);
    if (hasUpperCase) totalCount++;
    // 영문 소문자 확인
    const hasLowerCase = /[a-z]/.test(password);
    if (hasLowerCase) totalCount++;
    // 숫자 확인
    const hasNumber = /\d/.test(password);
    if (hasNumber) totalCount++;
    // 특수문자 확인
    const hasSpecialChar = /[!@#$%^&*()\-_\+=]/.test(password);
    if (hasSpecialChar) totalCount++;
    // 영문 대문자, 영문 소문자, 숫자, 허용 가능 특수문자에 포함되지 않은 문자 확인
    const hasInvalidChar = /[^a-zA-Z0-9!@#$%^&*()\-_\+=]/.test(password);
    if (hasInvalidChar) {
        return false;
    }

    // 3가지 이상의 조건을 만족하고, 길이가 8자 이상 16자 이하인지 확인
    return totalCount >= 3 && password.length >= 8 && password.length <= 16;
}

function validateBusinessName(businessName) {
    // 한글, 영문 2자 이상 20자 이하
    const regex = /^[가-힣a-zA-Z]{2,20}$/;
    return regex.test(businessName);
}

function validateMobileNumber(mobileNumber) {
    // 휴대폰 번호는 10자리 또는 11자리 숫자
    // 01[016789]-\d{3,4}-\d{4} 형식
    // 010-000-0000, 010-0000-0000 형식
    mobileNumber = mobileNumber.replace(/[^0-9]/g, ''); // 숫자만 남기고 제거
    if (mobileNumber.length < 10 || mobileNumber.length > 11) {
        return false; // 10자리 또는 11자리 숫자가 아니면 false
    }
    const regex = /^01[016789]\d{3,4}\d{4}$/;
    return regex.test(mobileNumber);
}

function validateEmail(email) {
    // 이메일 형식 검사
    const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return regex.test(email);
}

function formatPhone($phone) {
    $phone = preg_replace('/\D/', '', $phone); // 숫자만 남기기
    return preg_match('/^01[016789][0-9]{3,4}[0-9]{4}$/', $phone)
        ? preg_replace('/^(\d{3})(\d{3,4})(\d{4})$/', '$1-$2-$3', $phone)
        : '-';
}

    // 상단 셀렉트 박스 본사/지점 전환 js
    document.addEventListener('DOMContentLoaded', function () {
    var sel  = document.getElementById('switchSelect');
    var form = document.getElementById('switchPostForm');
    var hid  = document.getElementById('switchTargetHidden');

    if (!sel || !form || !hid) return;

    sel.addEventListener('change', function () {
        hid.value = sel.value;
        console.log('[SWITCH] submit ->', form.action, hid.value); 
        form.submit(); 
    });

    // 게이트 상태/모달 선택자 읽기
    function getGateContext() {
    var side = document.querySelector('.br-sideleft');
    return {
        gateOpen: side && side.dataset.gateOpen === '1',
        modalSel: (side && side.dataset.lockModal) || '#serviceLockModal'
    };
    }

    // 서비스 중 아닐 시 메뉴 진입 차단
    document.addEventListener('click', function (e) {
    var a = e.target.closest('a.menu-requires-service');
    if (!a) return;

    var ctx = getGateContext();
    if (!ctx.gateOpen) {
        e.preventDefault();
        if (window.jQuery && $(ctx.modalSel).modal) {
        $(ctx.modalSel).modal('show');
        } else {
        // fallback: 부트스트랩 미사용 환경
        var m = document.querySelector(ctx.modalSel);
        if (m) m.classList.add('show');
        }
    }
    });
});