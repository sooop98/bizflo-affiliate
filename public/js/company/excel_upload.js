document.addEventListener('DOMContentLoaded', function () {
  /* =========================
   * A. 업로드 모달 열기
   * ========================= */
  document.querySelector('.vir_excel')?.addEventListener('click', function (e) {
    e.preventDefault();
    $('#modalExcelUpload').modal('show');
  });

  /* =========================
   * B. 드래그&드롭 / 파일 선택
   * ========================= */
  const dropZone  = document.getElementById('dropZone');
  const fileInput = document.getElementById('excelFile');
  const fileName  = document.getElementById('fileName');
  const form      = document.getElementById('excelUploadForm');

  //if (!dropZone || !fileInput || !fileName || !form) return;

  function resetFileUI() {
    fileInput.value = '';
    fileName.textContent = '선택된 파일 없음';
    dropZone.classList.remove('has-file');
  }

  function setFile(file) {
    if (!file) return;
    if (!/\.(xlsx|xls)$/i.test(file.name)) {
      alert('엑셀 파일(.xlsx, .xls)만 업로드 가능합니다.');
      resetFileUI();
      return;
    }
    const dt = new DataTransfer();
    dt.items.add(file);
    fileInput.files = dt.files;
    fileName.textContent = file.name;
    dropZone.classList.add('has-file');
  }

  if (dropZone && fileInput && fileName) {
    dropZone.addEventListener('click', () => fileInput.click());
    dropZone.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fileInput.click(); }
    });

    fileInput.addEventListener('change', function () {
      if (fileInput.files && fileInput.files.length > 0) setFile(fileInput.files[0]);
      else resetFileUI();
    });

    ['dragenter', 'dragover'].forEach(evt => {
      dropZone.addEventListener(evt, function (e) {
        e.preventDefault(); e.stopPropagation();
        e.dataTransfer.dropEffect = 'copy';
        dropZone.classList.add('is-dragover');
      });
    });
    ['dragleave', 'dragend'].forEach(evt => {
      dropZone.addEventListener(evt, function () {
        dropZone.classList.remove('is-dragover');
      });
    });
    dropZone.addEventListener('drop', function (e) {
      e.preventDefault(); e.stopPropagation();
      dropZone.classList.remove('is-dragover');
      const files = e.dataTransfer.files;
      if (files && files.length > 0) setFile(files[0]);
    });
  }

  /* =========================
   * C. 제출: 검증 + 로딩 모달 + 중복제출 방지
   * ========================= */
  const submitBtn = form.querySelector('button[type="submit"]');
  let submitted = false;

  if (form) {
    form.addEventListener('submit', function (e) {
      if (!fileInput?.files || fileInput.files.length === 0) {
        e.preventDefault(); alert('파일을 선택해주세요.'); return;
      }
      if (submitted) { e.preventDefault(); return; }
      submitted = true;
      submitBtn?.setAttribute('disabled', 'disabled');
      $('#modalLoading').modal({ backdrop: 'static', keyboard: false, show: true });
    });
  }

  /* =========================
   * D. 결과 모달 (성공/시스템오류/엑셀오류)
   *  - 시트별 <ul> 있으면 리스트로,
   *    없으면 textarea(#excelDataErrorRows)에 범위 문자열로 표시
   * ========================= */
  (function showResultModal() {
    const el = document.getElementById('excelResult');
    if (!el) return;

    const status   = el.dataset.status || '';
    const count    = el.dataset.count || '0';
    const message  = el.dataset.message || '';
    const rowsCStr = el.dataset.rowsCompany || '[]';
    const rowsKStr = el.dataset.rowsContract || '[]';
    if (!status) return;

    function toRanges(arr) {
      const a = (arr || []).map(n => parseInt(n,10))
        .filter(Number.isFinite).sort((x,y)=>x-y);
      if (!a.length) return '';
      const out = []; let s=a[0], p=a[0];
      for (let i=1;i<a.length;i++){
        if (a[i] === p + 1) { p=a[i]; continue; }
        out.push(s===p?String(s):`${s}-${p}`); s=p=a[i];
      }
      out.push(s===p?String(s):`${s}-${p}`);
      return out.join(', ');
    }

    function renderErrorList(targetUlId, items) {
      const ul = document.getElementById(targetUlId);
      if (!ul) return false;
      ul.innerHTML = '';
      const arr = Array.isArray(items) ? items : [];
      arr.forEach(it => {
        const row    = (typeof it === 'object' && it) ? it.row : it;
        const reason = (typeof it === 'object' && it && it.reason) ? it.reason : '형식 오류';
        if (row == null) return;
        const li = document.createElement('li');
        li.textContent = `${row}행 – ${reason}`;
        ul.appendChild(li);
      });
      return true;
    }

    function hideLoadingIfAny() {
      // 결과 모달 뜰 때 로딩 모달은 숨김
      $('#modalLoading').modal('hide');
    }

    if (status === 'success') {
      hideLoadingIfAny();
      const cntEl = document.getElementById('excelSuccessCount');
      if (cntEl) cntEl.textContent = count;
      $('#modalExcelSuccess').modal('show');
      return;
    }

    if (status === 'system_error') {
      hideLoadingIfAny();
      const msgEl = document.getElementById('excelSystemErrorMsg');
      if (msgEl) msgEl.textContent = message || '파일 처리 중 알 수 없는 오류가 발생했습니다.';
      $('#modalExcelSystemError').modal('show');
      return;
    }

    if (status === 'excel_error') {
    let rowsCompany = [], rowsContract = [];
    try { rowsCompany = JSON.parse(rowsCStr) || []; } catch(e) {}
    try { rowsContract = JSON.parse(rowsKStr) || []; } catch(e) {}
    
    // 엑셀 업로드 시 오류 내역 다운로드
    function normalizeErrors(items, sheetLabel) {
    const arr = Array.isArray(items) ? items : [];
    return arr.map(it => {
      const row = (typeof it === 'object' && it) ? it.row : it;
      const reason = (typeof it === 'object' && it && it.reason) ? it.reason : '형식 오류';
      const n = parseInt(row, 10);
      return Number.isFinite(n) ? { sheet: sheetLabel, row: n, reason } : null;
    }).filter(Boolean);
  }

  const list1 = normalizeErrors(rowsCompany, '시트1(업체정보)');
  const list2 = normalizeErrors(rowsContract, '시트2(계약정보)');
  const all   = [...list1, ...list2].sort((a,b) => a.sheet.localeCompare(b.sheet) || a.row - b.row);

  function nowStamp() {
    const d = new Date();
    const p = n => String(n).padStart(2,'0');
    return `${d.getFullYear()}${p(d.getMonth()+1)}${p(d.getDate())}_${p(d.getHours())}${p(d.getMinutes())}${p(d.getSeconds())}`;
  }

  function downloadFile(filename, content, mime) {
    const blob = new Blob([content], { type: mime + ';charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 500);
  }

  // TXT 리포트 만들기
  function makeTxtReport() {
    const lines = [];
    lines.push('[엑셀 업로드 오류 보고서]');
    lines.push(`생성시각: ${new Date().toLocaleString()}`);
    lines.push(`총 오류 건수: ${all.length}`);
    lines.push('');
    if (list1.length) {
      lines.push(`■ 시트1(업체정보) – ${list1.length}건`);
      list1.forEach(e => lines.push(`- ${e.row}행: ${e.reason}`));
      lines.push('');
    }
    if (list2.length) {
      lines.push(`■ 시트2(계약정보) – ${list2.length}건`);
      list2.forEach(e => lines.push(`- ${e.row}행: ${e.reason}`));
      lines.push('');
    }
    return lines.join('\n');
  }

  document.getElementById('btnDownloadExcelErrorsTxt')?.addEventListener('click', () => {
    downloadFile(`엑셀업로드_오류_${nowStamp()}.txt`, makeTxtReport(), 'text/plain');
  });
  // 숫자 배열 → "5-7, 12, 16-18" 형태로 변환
  function toRanges(arr) {
    const a = (arr || []).map(n => parseInt(n,10))
      .filter(Number.isFinite).sort((x,y)=>x-y);
    if (!a.length) return '';
    const out=[]; let s=a[0], p=a[0];
    for (let i=1;i<a.length;i++){
      if (a[i] === p + 1) { p = a[i]; continue; }
      out.push(s===p?String(s):`${s}-${p}`); s=p=a[i];
    }
    out.push(s===p?String(s):`${s}-${p}`);
    return out.join(', ');
  }
  // [{row,reason}] or [number] → [number]
  function extractRows(items){
    return (Array.isArray(items) ? items : [])
      .map(x => (typeof x === 'object' && x) ? x.row : x)
      .map(n => parseInt(n,10))
      .filter(Number.isFinite);
  }

  const rowsC = Array.from(new Set(extractRows(rowsCompany))).sort((a,b)=>a-b);
  const rowsK = Array.from(new Set(extractRows(rowsContract))).sort((a,b)=>a-b);

  const hasC = rowsC.length > 0;
  const hasK = rowsK.length > 0;

  // 시트별 <ul>이 있으면 리스트도 채움 (있으면 그대로 유지)
  let rendered = false;
  rendered = (function(ulId, src, labelBlockId){
    const ul = document.getElementById(ulId);
    if (!ul || !src || !src.length) return false;
    ul.innerHTML = '';
    (Array.isArray(rowsCompany) ? rowsCompany : []).forEach(it => {
      if (!hasC) return;
      const row    = (typeof it === 'object' && it) ? it.row : it;
      const reason = (typeof it === 'object' && it && it.reason) ? it.reason : '형식 오류';
      if (row == null) return;
      const li = document.createElement('li');
      li.textContent = `${row}행 – ${reason}`;
      ul.appendChild(li);
    });
    const block = document.getElementById(labelBlockId);
    if (block) block.style.display = '';
    return true;
  })('excelDataErrorListSheet1', rowsC, 'sheet1ErrorBlock') || rendered;

  rendered = (function(ulId, src, labelBlockId){
    const ul = document.getElementById(ulId);
    if (!ul || !src || !src.length) return false;
    ul.innerHTML = '';
    (Array.isArray(rowsContract) ? rowsContract : []).forEach(it => {
      if (!hasK) return;
      const row    = (typeof it === 'object' && it) ? it.row : it;
      const reason = (typeof it === 'object' && it && it.reason) ? it.reason : '형식 오류';
      if (row == null) return;
      const li = document.createElement('li');
      li.textContent = `${row}행 – ${reason}`;
      ul.appendChild(li);
    });
    const block = document.getElementById(labelBlockId);
    if (block) block.style.display = '';
    return true;
  })('excelDataErrorListSheet2', rowsK, 'sheet2ErrorBlock') || rendered;

  // textarea 폴백: 시트별로 나눠 한 번에 표기
  const ta = document.getElementById('excelDataErrorRows');
  if (ta) {
    const lines = [];
    if (hasC) lines.push(`시트1(업체정보) 행 번호: ${toRanges(rowsC)}`);
    if (hasK) lines.push(`시트2(계약정보) 행 번호: ${toRanges(rowsK)}`);
    ta.value = lines.join('\n') || '행 정보를 찾을 수 없습니다.';
  }

  if (!hasC && !hasK && !ta) {
    const msgEl = document.getElementById('excelSystemErrorMsg');
    if (msgEl) msgEl.textContent = '형식 오류가 감지되었으나 행 정보가 없습니다.';
    $('#modalExcelSystemError').modal('show');
    return;
  }

  $('#modalLoading').modal('hide');
  $('#modalExcelDataError').modal('show');
}

  })();

  // 뒤로가기 시 결과 모달 잔상 방지
  window.addEventListener('pageshow', function(){
    $('#modalExcelSuccess, #modalExcelSystemError, #modalExcelDataError').modal('hide');
  });
});
