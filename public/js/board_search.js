// 날짜 형식 지정 함수 (yyyy/mm/dd)
function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}/${month}/${day}`;
}

// 날짜 범위를 설정하는 함수
function setDateRange(startDate, endDate) {
    document.getElementById('search_date_start').value = startDate ? startDate : '';
    document.getElementById('search_date_end').value = endDate ? endDate : '';
}

// 버튼 클릭 이벤트 핸들러
document.getElementById('thisMonthBtn').addEventListener('click', function() {
    const today = new Date();
    const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1); // 이번달 시작일
    const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0); // 이번달 마지막 날
    setDateRange(formatDate(startOfMonth), formatDate(endOfMonth)); // 시작일은 이번 달의 첫 날, 종료일은 이번달 마지막 날
});

document.getElementById('lastMonthBtn').addEventListener('click', function() {
    const today = new Date();
    const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1); // 지난달 시작일
    const endOfLastMonth = new Date(today.getFullYear(), today.getMonth(), 0); // 지난달 마지막 날
    setDateRange(formatDate(lastMonth), formatDate(endOfLastMonth)); // 시작일은 지난달 첫 날, 종료일은 지난달 마지막 날
});

document.getElementById('3MonthsBtn').addEventListener('click', function() {
    const today = new Date();
    const startOf3MonthsAgo = new Date(today.getFullYear(), today.getMonth() - 2, 1); // 3개월 전 시작일
    const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0); // 이번달 마지막 날
    setDateRange(formatDate(startOf3MonthsAgo), formatDate(endOfMonth)); // 시작일은 3개월 전의 첫 날, 종료일은 이번달 마지막 날
});

document.getElementById('6MonthsBtn').addEventListener('click', function() {
    const today = new Date();
    const startOf6MonthsAgo = new Date(today.getFullYear(), today.getMonth() - 5, 1); // 6개월 전 시작일
    const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0); // 이번달 마지막 날
    setDateRange(formatDate(startOf6MonthsAgo), formatDate(endOfMonth)); // 시작일은 6개월 전의 첫 날, 종료일은 이번달 마지막 날
});

document.getElementById('1YearBtn').addEventListener('click', function() {
    const today = new Date();
    const startOf1YearAgo = new Date(today.getFullYear(), today.getMonth() - 11, 1); // 1년 전 시작일
    const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0); // 이번달 마지막 날
    setDateRange(formatDate(startOf1YearAgo), formatDate(endOfMonth)); // 시작일은 1년 전의 첫 날, 종료일은 이번달 마지막 날
});

document.getElementById('allBtn').addEventListener('click', function() {
    setDateRange('', ''); // 전체 버튼 클릭 시 시작일과 종료일을 모두 비움
});
