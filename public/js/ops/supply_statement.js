// public/js/ops/supply_statement.js
(function () {
  const yearSel = document.getElementById("yearSelect");
  const periodSel = document.getElementById("periodSelect");
  const form = document.getElementById("virtualSearchForm");
  const btnSearch = document.getElementById("btnSearchSupply");
  const btnExcel = document.getElementById("btnExcel");
  const tbody = document.getElementById("supplyTbody");
  const pager = document.getElementById("supplyPager");

  // 1) 연도 옵션 채우기 (현재연도 ~ 현재연도-5)
  const currentYear = new Date().getFullYear();
  for (let y = currentYear; y >= currentYear - 5; y--) {
    const opt = document.createElement("option");
    opt.value = String(y);
    opt.textContent = String(y);
    yearSel.appendChild(opt);
  }
  yearSel.value = String(currentYear);

  // 2) 검색 submit → 비동기 호출
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    fetchList(1);
  });

  // 3) 목록 조회
  async function fetchList(page) {
    btnSearch.disabled = true;
    try {
      const params = new URLSearchParams({
        page: String(page || 1),
        year: yearSel.value,
        period: (periodSel.value || "").toUpperCase(),
      });

      const res = await fetch(`/ops/supply/partial?${params.toString()}`, {
        headers: { "X-Requested-With": "XMLHttpRequest" },
      });
      const data = await res.json();

      renderRows(data.rows || []);
      renderPager(data.total || 0, data.page || 1, data.perPage || 10);

      // 엑셀 버튼은 결과 있을 때만 활성
      btnExcel.disabled = !(data.rows && data.rows.length);
      // 필요 시 엑셀용 파라미터 저장
      btnExcel.dataset.year = yearSel.value;
      btnExcel.dataset.period = periodSel.value || "";
    } catch (err) {
      renderRows([]); // 에러 시도 빈표시
      btnExcel.disabled = true;
      console.error(err);
    } finally {
      btnSearch.disabled = false;
    }
  }

  // 4) 테이블 렌더 (서비스가 esc 처리했으므로 그대로 출력)
  function renderRows(rows) {
    if (!rows || rows.length === 0) {
      tbody.innerHTML = `<tr><td colspan="15">검색 결과가 없습니다.</td></tr>`;
      return;
    }

    const nf = new Intl.NumberFormat("ko-KR");
    let html = "";
    for (const r of rows) {
      html += `
                    <tr>
                    <td>${r.floor_no ?? ""}</td>
                    <td>${r.company_room ?? ""}</td>
                    <td>${r.room_area ?? ""}</td>
                    <td>${r.company_name ?? ""}</td>
                    <td>${r.ceo_name ?? ""}</td>
                    <td>${r.company_businessnum ?? ""}</td>
                    <td>${r.resident_number ?? ""}</td>
                    <td>${r.start_contract ?? ""}</td>
                    <td>${r.end_contract ?? ""}</td>
                    <td>${r.contract_month ?? ""}</td>
                    <td>${nf.format(Number(r.contract_money || 0))}</td>
                    <td>${nf.format(Number(r.monthly_rent || 0))}</td>
                    <td>${nf.format(Number(r.security_deposit || 0))}</td>
                    <td>${nf.format(Number(r.maintenance_fee || 0))}</td>
                    <td>${r.tax_invoice ?? ""}</td>
                    </tr>
                `;
    }
    tbody.innerHTML = html;
  }

  // 5) 페이징
  function renderPager(total, page, perPage) {
    const totalPages = Math.max(1, Math.ceil(total / Math.max(1, perPage)));
    if (totalPages <= 1) {
      pager.innerHTML = "";
      return;
    }
    let html = `<nav class="pagination">`;
    if (page > 1)
      html += `<button class="btn btn-outline-secondary btn-sm" data-p="${
        page - 1
      }">〈</button>`;

    // 간단 1~N (필요시 ... 축약 로직 추가 가능)
    for (let p = 1; p <= totalPages; p++) {
      html += `<button class="btn btn-sm ${
        p === page ? "btn-primary" : "btn-outline-secondary"
      }" data-p="${p}">${p}</button>`;
    }
    if (page < totalPages)
      html += `<button class="btn btn-outline-secondary btn-sm" data-p="${
        page + 1
      }">〉</button>`;
    html += `</nav>`;
    pager.innerHTML = html;

    pager.querySelectorAll("button[data-p]").forEach((b) => {
      b.addEventListener("click", () => fetchList(Number(b.dataset.p)));
    });
  }

  // (옵션) 엑셀 버튼은 후속 단계에서 구현
  document.getElementById("btnExcel").addEventListener("click", function () {
    // 예: location.href = `/ops/supply/excel?year=${this.dataset.year}&period=${this.dataset.period}`;
    alert("엑셀은 마지막 단계에서 붙일게요!");
  });
})();
