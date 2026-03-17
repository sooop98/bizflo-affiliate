document.addEventListener('DOMContentLoaded', function () {
  /* =========================
   * A. 업로드 모달 열기
   * ========================= */
  const btnResideExcel = document.querySelector('.reside_excel');
  if (btnResideExcel) {
    btnResideExcel.addEventListener('click', function () {
      $('#modalExcelUploadReside').modal('show');
    });
  }

  /* =========================
   * B. 드래그&드롭 / 파일 선택
   * ========================= */
  const dropZone = document.getElementById('dropZoneReside');
  const fileInput = document.getElementById('excelFileReside');
  const fileName = document.getElementById('fileNameReside');

  if (dropZone && fileInput && fileName) {
    dropZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function () {
      fileName.textContent = this.files[0] ? this.files[0].name : '선택된 파일 없음';
    });

    dropZone.addEventListener('dragover', function (e) {
      e.preventDefault();
      dropZone.classList.add('bg-light');
    });

    dropZone.addEventListener('dragleave', function (e) {
      e.preventDefault();
      dropZone.classList.remove('bg-light');
    });

    dropZone.addEventListener('drop', function (e) {
      e.preventDefault();
      dropZone.classList.remove('bg-light');
      if (e.dataTransfer.files.length > 0) {
        fileInput.files = e.dataTransfer.files;
        fileName.textContent = e.dataTransfer.files[0].name;
      }
    });
  }

  /* =========================
   * C. 결과 모달 (성공/시스템오류/엑셀오류) + 다운로드
   * ========================= */
  (function showResultModal() {
    const resultEl = document.getElementById('excelResult');
    if (!resultEl) return; 

    const status = resultEl.dataset.status || '';
    const count  = resultEl.dataset.count || 0;

    if (!status) return;

    $('#modalLoading').modal('hide');

    if (status === 'success') {
      const countEl = document.getElementById('excelSuccessCount');
      if (countEl) countEl.textContent = count;
      $('#modalExcelSuccess').modal('show');
      return;
    }

    if (status === 'system_error') {
      const msg = resultEl.dataset.message || '파일 처리 중 알 수 없는 오류가 발생했습니다.';
      const errorMsgEl = document.getElementById('excelSystemErrorMsg');
      if (errorMsgEl) errorMsgEl.textContent = msg;
      $('#modalExcelSystemError').modal('show');
      return;
    }

    if (status === 'excel_error') {
      let rowsCompany = [], rowsContract = [];
      try { rowsCompany  = JSON.parse(resultEl.dataset.rowsCompany  || '[]'); } catch(_) {}
      try { rowsContract = JSON.parse(resultEl.dataset.rowsContract || '[]'); } catch(_) {}

      const rows = [];
      (rowsCompany  || []).forEach(e => { if (e && e.row) rows.push(e.row); });
      (rowsContract || []).forEach(e => { if (e && e.row) rows.push(e.row); });
      const uniqueSorted = [...new Set(rows)].sort((a, b) => a - b);
      const textArea = document.getElementById('excelDataErrorRows');
      if (textArea) textArea.value = uniqueSorted.join(', ');

      // 업로드 시 오류 부분 파일 다운로드
      const normalize = (arr, sheetLabel) =>
        (Array.isArray(arr) ? arr : []).map(it => {
          const row = (typeof it === 'object' && it) ? parseInt(it.row, 10) : parseInt(it, 10);
          const reason = (typeof it === 'object' && it && it.reason) ? it.reason : '형식 오류';
          return Number.isFinite(row) ? { sheet: sheetLabel, row, reason } : null;
        }).filter(Boolean);

      const list1 = normalize(rowsCompany,  '시트1(업체정보)');
      const list2 = normalize(rowsContract, '시트2(계약정보)');
      const all   = [...list1, ...list2].sort((a,b) => a.sheet.localeCompare(b.sheet) || a.row - b.row);

      const stamp = (() => {
        const d=new Date(), p=n=>String(n).padStart(2,'0');
        return `${d.getFullYear()}${p(d.getMonth()+1)}${p(d.getDate())}_${p(d.getHours())}${p(d.getMinutes())}${p(d.getSeconds())}`;
      })();

      const downloadFile = (filename, content, mime) => {
        const blob = new Blob([content], { type: `${mime};charset=utf-8` });
        const url  = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = filename;
        document.body.appendChild(a);
        a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 500);
      };

      const makeTxt = () => {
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
      };

      const makeCsv = () => {
        const esc = v => /[",\n]/.test(v) ? `"${String(v).replace(/"/g,'""')}"` : String(v);
        const rows = [['sheet','row','reason'], ...all.map(e => [e.sheet, e.row, e.reason.replace(/\r?\n/g,' ')])];
        return rows.map(r => r.map(esc).join(',')).join('\n');
      };

      document.getElementById('btnDownloadExcelErrorsTxt')?.addEventListener('click', () => {
        downloadFile(`엑셀업로드_오류_${stamp}.txt`, makeTxt(), 'text/plain');
      });

      $('#modalExcelDataError').modal('show');
      return;
    }
  })();

  const uploadForm = document.getElementById('excelUploadFormReside');
  if (uploadForm) {
    uploadForm.addEventListener('submit', function () {
      $('#modalLoading').modal({ backdrop: 'static', keyboard: false, show: true });
    });
  }
});
