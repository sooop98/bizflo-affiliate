<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// 기본 진입: 로그인 페이지
$routes->get('/', '\App\Controllers\Auth\LoginController::loginView');

// ───────── 게스트(비인증) 영역 ─────────
$routes->get('login',    '\App\Controllers\Auth\LoginController::loginView');
$routes->post('login',   '\App\Controllers\Auth\LoginController::loginAction');
$routes->get('register', '\App\Controllers\Auth\RegisterController::registerView');
$routes->post('register', '\App\Controllers\Auth\RegisterController::registerAction');
$routes->get('logout',   '\App\Controllers\Auth\LoginController::logoutAction');

$routes->get('findusername', '\App\Controllers\Auth\FindController::findUsernameView');
$routes->post('findusername', '\App\Controllers\Auth\FindController::findUsernameAction');
$routes->get('findpassword', '\App\Controllers\Auth\FindController::findPasswordView');
$routes->post('findpassword', '\App\Controllers\Auth\FindController::findPasswordAction');
$routes->post('auth/send-verify-number',  '\App\Controllers\Auth\FindController::sendVerifyNumber');
$routes->get('auth/clear-verify-number',  '\App\Controllers\Auth\FindController::clearVerifyNumber');
$routes->post('auth/check-verify-number', '\App\Controllers\Auth\FindController::checkVerifyNumber');
$routes->get('resetpassword',  '\App\Controllers\Auth\FindController::resetPasswordView');
$routes->post('resetpassword', '\App\Controllers\Auth\FindController::resetPasswordAction');
$routes->post('auth/check-duplicate-username', '\App\Controllers\Auth\RegisterController::checkDuplicateUsername');
$routes->get('auth/terms/(:segment)', '\App\Controllers\Auth\RegisterController::getTerms/$1');
$routes->get('register/complete', '\App\Controllers\Auth\RegisterController::RegisterComplete');

// ───────── 인증 필요한 보호 영역 ─────────
$routes->group('', ['filter' => 'session'], static function ($routes) {
    // 대시보드
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('dashboard/extend-count', 'DashboardController::extendCount');

    // 비상주 업체
    $routes->get('company/virtual', 'Company\CompanyController::getVirtualCompanyList');
    $routes->get('company/register-modal', 'Company\CompanyController::virtualregisterModal');
    $routes->post('company/store', 'Company\CompanyController::registerVirtual');
    $routes->get('company/detail/(:num)', 'Company\CompanyController::detailVirtual/$1');
    $routes->post('company/update/(:num)', 'Company\CompanyController::updateVirtual/$1');

    // 상주 업체
    $routes->get('company/reside', 'Company\CompanyController::getResideCompanyList');
    $routes->get('company/reside-modal', 'Company\CompanyController::resideModal');
    $routes->post('company/reg_reside', 'Company\CompanyController::registerReside');
    $routes->get('company/reside-detail/(:num)', 'Company\CompanyController::detailReside/$1');
    $routes->post('company/reside-update/(:num)', 'Company\CompanyController::updateReside/$1');

    // 룸
    $routes->post('room/create', 'Room\RoomController::createRoom');
    $routes->get('room/list', 'Room\RoomController::listRoom');
    $routes->post('room/update/(:num)', 'Room\RoomController::updateRoom/$1');
    $routes->post('room/delete/(:num)', 'Room\RoomController::deleteRoom/$1');

    // 계약
    $routes->post('contract/update/(:any)', 'Contract\ContractController::update/$1');
    $routes->post('contract/register', 'Contract\ContractController::register');
    $routes->get('contract/get/(:segment)', 'Contract\ContractController::get/$1');
    $routes->post('contract/end', 'Contract\ContractController::end');

    // 업체 상세 계약 필터
    $routes->get('company/getFilteredContracts/(:num)', 'Company\CompanyController::getFilteredContracts/$1');

    // 연장 업체
    $routes->get('company/extension', 'Company\CompanyController::getExtensionCompanyList');
    $routes->post('company/updatextensionMemo/(:num)', 'Company\CompanyController::updatextensionMemo/$1');

    // 종료 업체
    $routes->get('company/terminated', 'Company\CompanyController::terminatedList');
    $routes->get('company/getMemoModal', 'Company\CompanyController::getMemoModal');
    $routes->post('company/updateMemo', 'Company\CompanyController::updateMemo');

    // 미수 업체
    $routes->get('company/receivable', 'Company\CompanyController::receivableList');

    // 당월 신규 업체
    $routes->get('company/monthcont', 'Company\CompanyController::thisMonthCompany');

    // 엑셀
    $routes->post('company/excel-upload', 'Company\CompanyController::excelUploadVirtual');
    $routes->get('company/template', 'Company\CompanyController::downloadTemplateVirtual');

    // 상주 엑셀
    $routes->post('company/excel-upload-reside', 'Company\CompanyController::excelUploadReside');
    $routes->get('company/template-reside', 'Company\CompanyController::downloadTemplateReside');

    // 비상주 업체 정보 삭제
    $routes->post('company/deletevirtual/(:num)', 'Company\CompanyController::companyVirtualDelete/$1');

    // 상주 업체 정보 삭제
    $routes->post('company/reside-delete/(:num)', 'Company\CompanyController::companyResideDelete/$1');

    // 계약 정보 선택 삭제
    $routes->post('contract/delete', 'Contract\ContractController::deleteContracts');

    // 공급가액 명세서
    $routes->group('ops', static function ($routes) {
        // 페이지 진입
        $routes->get('supply', 'Ops\OpsController::getSupplyStatementList');
        // 리스트 파셜
        $routes->get('supply/partial', 'Ops\OpsController::getSupplyStatementListPartial');
    });

    // 본사/지점 관리
    $routes->group('operation', static function ($routes) {
        $routes->get('manage', 'Operation\OperationController::index'); // 본사/지점 리스트
        $routes->get('registerOperation', 'Operation\OperationController::registerOperation'); // 본사/지점 관리 - 직영점 등록 폼
        $routes->post('storeOperation', 'Operation\OperationController::storeOperation'); // 직영점 등록
    });

    // 상단 셀렉트 박스 본사/지점 전환
    $routes->group('switch', static function ($routes) {
        $routes->post('change', 'Switch\SwitchController::change'); 
    });

});

// 404
$routes->set404Override(static function () {
    return view('errors/error_404');
});
