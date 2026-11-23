// e-Circular Portal JavaScript Application
// Integrated with Vayupak Backend API (http://127.0.0.1:3000/api)
// Replaces LocalStorage / static JSON with real backend data

const API_BASE_URL = 'http://127.0.0.1:3000/api';

let allDocuments = [];
let currentCategory = 'all';
let currentSearch = '';
let currentDept = 'all';
let currentUrgency = 'all';
let currentSort = 'date-desc';
let currentPage = 1;
let itemsPerPage = 8;
let totalItems = 0;
let totalPages = 1;
let viewMode = 'list';
let starredIds = new Set(JSON.parse(localStorage.getItem('vayupak_starred') || '[]'));
let showStarredOnly = false;
let categories = [];
let departments = [];
let isLoading = false;
let loadError = null;

document.addEventListener('DOMContentLoaded', async () => {
  initFontSize();
  await loadCategories();
  await loadDepartments();
  await loadDocuments();
  setupEventListeners();
  render();
});

// ============================================================================
// API Helpers
// ============================================================================

// Format file size from bytes to human-readable (Thai context)
function formatFileSize(bytes) {
  if (!bytes) return 'PDF';
  if (bytes < 1024) return bytes + ' bytes';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

// Check if a URL is valid (http:// or https://)
function isValidUrl(url) {
  if (!url) return false;
  try {
    const u = new URL(url);
    return u.protocol === 'http:' || u.protocol === 'https:';
  } catch (e) {
    return false;
  }
}

// Disabled download message for file-type documents when no storage is available
const DOWNLOAD_UNAVAILABLE_MSG = 'ระบบดาวน์โหลดเอกสารอยู่ระหว่างดำเนินการ';

// Map API document response to frontend display format
function mapDocumentFromApi(doc) {
  // Format a fallback date display string when date_th is null
  let dateDisplay = doc.date_th || '';
  if (!dateDisplay && doc.doc_date) {
    const d = new Date(doc.doc_date);
    dateDisplay = d.toLocaleDateString('en-CA'); // YYYY-MM-DD
  }

  return {
    id: doc.id,
    doc_no: doc.doc_no,
    title: doc.title,
    category: doc.category,
    date: dateDisplay,
    date_th: dateDisplay,
    department: doc.department,
    urgency: doc.urgency,
    is_pinned: doc.is_pinned,
    file_name: doc.filename,
    file_path: doc.file_path,
    ext: doc.ext,
    file_size: formatFileSize(doc.size),
    views: doc.views,
    downloads: doc.downloads,
    description: doc.description,
    period: doc.period,
    doc_type: doc.doc_type,
    link_url: doc.link_url,
    is_published: doc.is_published
  };
}

// Load categories from backend API
async function loadCategories() {
  try {
    const res = await fetch(`${API_BASE_URL}/categories`);
    if (res.ok) {
      const data = await res.json();
      categories = data.data || [];
      renderCategoryTabs();
    }
  } catch (err) {
    console.error('loadCategories error:', err.message);
  }
}

// Load departments from backend API
async function loadDepartments() {
  try {
    const res = await fetch(`${API_BASE_URL}/departments`);
    if (res.ok) {
      const data = await res.json();
      departments = data.data || [];
      renderDepartmentFilter();
    }
  } catch (err) {
    console.error('loadDepartments error:', err.message);
  }
}

// Load documents from backend API with current filters
async function loadDocuments() {
  isLoading = true;
  loadError = null;
  renderLoadingState();

  try {
    const params = new URLSearchParams({
      page: currentPage,
      limit: itemsPerPage,
      search: currentSearch,
      category: currentCategory,
      department: currentDept,
      urgency: currentUrgency,
      sort: currentSort,
      published: 'true'
    });

    const res = await fetch(`${API_BASE_URL}/documents?${params}`);

    if (!res.ok) {
      throw new Error(`HTTP ${res.status}`);
    }

    const data = await res.json();

    if (data.success) {
      allDocuments = data.data.map(doc => mapDocumentFromApi(doc));
      totalItems = data.pagination?.total_items || 0;
      totalPages = data.pagination?.total_pages || 1;
      currentPage = data.pagination?.current_page || 1;

      // Update category counter chips
      updateCategoryCounters();
      renderCategoryTabs();

      isLoading = false;
      render();
    } else {
      throw new Error(data.message || 'ไม่สามารถโหลดข้อมูลได้');
    }
  } catch (err) {
    isLoading = false;
    loadError = err.message;
    console.error('loadDocuments error:', err.message);
    renderErrorState();
  }
}

// Render category tabs dynamically from API
function renderCategoryTabs() {
  const container = document.querySelector('.overflow-x-auto.scrollbar-none');
  if (!container) return;

  let html = `
    <button data-category="all" class="tab-btn importance-tab ${currentCategory === 'all' ? 'active' : ''} text-xs sm:text-sm">
      <i class="fa-solid fa-layer-group text-xs text-royal-600"></i>
      <span>หนังสือเวียนทั้งหมด</span>
      <span class="counter-chip" data-counter-category="all">${totalItems}</span>
    </button>
  `;

  categories.forEach(cat => {
    const isActive = currentCategory === cat.name;
    html += `
      <button data-category="${cat.name}" class="tab-btn importance-tab ${isActive ? 'active' : ''} text-xs sm:text-sm">
        <i class="fa-solid fa-scroll text-xs text-sky-600"></i>
        <span>${cat.name}</span>
        <span class="counter-chip" data-counter-category="${cat.name}">0</span>
      </button>
    `;
  });

  container.innerHTML = html;

  // Re-attach event listeners
  container.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentCategory = btn.dataset.category;
      currentPage = 1;

      const label = document.getElementById('active-category-label');
      if (label) {
        const catName = currentCategory === 'all' ? 'หนังสือเวียนทั้งหมด' : currentCategory;
        label.textContent = `หมวด: ${catName}`;
      }
      loadDocuments();
    });
  });
}

// Render department filter dropdown dynamically from API
function renderDepartmentFilter() {
  const select = document.getElementById('dept-filter');
  if (!select) return;

  const allOption = select.querySelector('option[value="all"]');
  select.innerHTML = '';
  if (allOption) select.appendChild(allOption);

  departments.forEach(dept => {
    const option = document.createElement('option');
    option.value = dept.name;
    option.textContent = dept.name;
    select.appendChild(option);
  });
}

// Update category counter chips based on current results
function updateCategoryCounters() {
  const counts = {
    'all': totalItems
  };

  // Count per category from current page results (approximate for display)
  allDocuments.forEach(d => {
    if (counts[d.category] !== undefined) {
      counts[d.category]++;
    } else {
      counts[d.category] = 1;
    }
  });

  document.querySelectorAll('.counter-chip').forEach(badge => {
    const cat = badge.dataset.counterCategory;
    if (counts[cat] !== undefined) {
      badge.textContent = counts[cat];
    }
  });
}

// ============================================================================
// Loading / Error States
// ============================================================================

function renderLoadingState() {
  const container = document.getElementById('documents-container');
  if (container) {
    container.innerHTML = `
      <div class="bg-white rounded-3xl border-2 border-blue-200 p-12 text-center my-4 shadow-sm">
        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl border border-blue-200 flex items-center justify-center mx-auto mb-3 text-2xl animate-spin">
          <i class="fa-solid fa-circle-notch"></i>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">กำลังโหลดข้อมูล...</h3>
      </div>
    `;
  }
}

function renderErrorState() {
  const container = document.getElementById('documents-container');
  if (container) {
    container.innerHTML = `
      <div class="bg-white rounded-3xl border-2 border-rose-200 p-12 text-center my-4 shadow-sm">
        <div class="w-16 h-16 bg-rose-50 text-rose-600 rounded-2xl border border-rose-200 flex items-center justify-center mx-auto mb-3 text-2xl">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">ไม่สามารถโหลดข้อมูลเอกสารได้</h3>
        <p class="text-xs text-slate-500 max-w-sm mx-auto mb-5">${loadError || 'เกิดข้อผิดพลาดไม่ทราบสาเหตุ'}</p>
        <button onclick="loadDocuments()" class="px-5 py-2.5 bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold rounded-xl transition shadow-md shadow-blue-500/20 inline-flex items-center gap-2">
          <i class="fa-solid fa-rotate-left"></i> ลองใหม่
        </button>
      </div>
    `;
  }
}

// ============================================================================
// Filter & Sort Helpers
// ============================================================================

function getUrgencyBadge(urgency) {
  if (urgency === 'ด่วนที่สุด') {
    return `<span class="badge-urgent-highest px-2 py-0.5 rounded-md text-[11px] font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-ping"></span> ด่วนที่สุด</span>`;
  } else if (urgency === 'ด่วนมาก') {
    return `<span class="badge-urgent-high px-2 py-0.5 rounded-md text-[11px] font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span> ด่วนมาก</span>`;
  } else if (urgency === 'ด่วน') {
    return `<span class="badge-urgent-medium px-2 py-0.5 rounded-md text-[11px] font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> ด่วน</span>`;
  }
  return `<span class="badge-normal px-2 py-0.5 rounded-md text-[11px] font-normal">ปกติ</span>`;
}

function getCategoryBadge(cat) {
  const map = {
    'ประกาศ/คำสั่ง': 'text-purple-700 bg-purple-50 border-purple-200',
    'แต่งตั้งคณะกรรมการ': 'text-amber-800 bg-amber-50 border-amber-200',
    'ฝึกอบรม/สัมมนา': 'text-cyan-800 bg-cyan-50 border-cyan-200',
    'หนังสือเวียนทั่วไป': 'text-slate-600 bg-slate-50 border-slate-200'
  };
  const cls = map[cat] || 'text-slate-600 bg-slate-50 border-slate-200';
  return `<span class="text-[11px] px-2 py-0.5 rounded-md border font-medium ${cls}">${cat}</span>`;
}

// ============================================================================
// Render
// ============================================================================

function render() {
  const container = document.getElementById('documents-container');
  const countBadge = document.getElementById('results-count');
  const resetBtn = document.getElementById('reset-filter-btn');

  if (countBadge) {
    countBadge.textContent = `พบ ${totalItems.toLocaleString()} รายการ`;
  }

  // Toggle reset button visibility
  if (resetBtn) {
    const isFiltered = (currentCategory !== 'all' || currentDept !== 'all' || currentUrgency !== 'all' || currentSearch !== '');
    if (isFiltered) resetBtn.classList.remove('hidden');
    else resetBtn.classList.add('hidden');
  }

  if (allDocuments.length === 0) {
    container.innerHTML = `
      <div class="bg-white rounded-3xl border-2 border-blue-200 p-12 text-center my-4 shadow-sm">
        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl border border-blue-200 flex items-center justify-center mx-auto mb-3 text-2xl">
          <i class="fa-regular fa-folder-open"></i>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">ไม่พบหนังสือเวียนที่ตรงตามเงื่อนไข</h3>
        <p class="text-xs text-slate-500 max-w-sm mx-auto mb-5">ลองค้นหาด้วยคำอื่น หรือกดรีเซ็ตตัวกรองเพื่อดูหนังสือทั้งหมด</p>
        <button onclick="resetFilters()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition shadow-md shadow-blue-500/20 inline-flex items-center gap-2">
          <i class="fa-solid fa-rotate-left"></i> ล้างตัวกรองทั้งหมด
        </button>
      </div>
    `;
    renderPagination(totalItems, totalPages);
    return;
  }

  if (viewMode === 'list') {
    renderListView(allDocuments, container);
  } else if (viewMode === 'table') {
    renderTableView(allDocuments, container);
  } else {
    renderGridView(allDocuments, container);
  }

  renderPagination(totalItems, totalPages);
}

// Render Compact Table View
function renderTableView(items, container) {
  let html = `
    <div class="bg-white rounded-2xl border-2 border-blue-200 overflow-hidden shadow-2xs">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-blue-50/70 border-b border-blue-100 text-blue-900 font-bold uppercase tracking-wider">
              <th class="py-3 px-3 text-center w-12">ติดดาว</th>
              <th class="py-3 px-3 w-28">วันที่</th>
              <th class="py-3 px-3 w-36">เลขที่หนังสือ</th>
              <th class="py-3 px-4">ชื่อเรื่องหนังสือเวียน</th>
              <th class="py-3 px-3 w-36">หน่วยงาน</th>
              <th class="py-3 px-3 w-24 text-center">ความเร่งด่วน</th>
              <th class="py-3 px-3 w-24 text-right">ดำเนินการ</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-slate-700 font-normal">
  `;

  items.forEach(doc => {
    const isStarred = starredIds.has(doc.id);
    const urgencyBadge = getUrgencyBadge(doc.urgency);

    html += `
      <tr class="table-row-item hover:bg-blue-50/40 cursor-pointer transition" onclick="openDocModal(${doc.id})">
        <td class="py-3 px-3 text-center" onclick="event.stopPropagation()">
          <button onclick="toggleStar(${doc.id}, event)" class="star-btn ${isStarred ? 'starred' : 'text-slate-300 hover:text-amber-400'} text-sm">
            <i class="${isStarred ? 'fa-solid' : 'fa-regular'} fa-star"></i>
          </button>
        </td>
        <td class="py-3 px-3 whitespace-nowrap font-medium text-slate-800">
          ${doc.date_th}
        </td>
        <td class="py-3 px-3 whitespace-nowrap font-mono text-blue-700 font-medium">
          ${doc.doc_no}
        </td>
        <td class="py-3 px-4 font-doc text-slate-900 font-medium leading-snug hover:text-blue-700">
          <div class="line-clamp-2">${doc.title}</div>
          ${doc.period ? `
            <div class="text-[10.5px] text-amber-800 mt-1 flex items-center gap-1.5 font-sans">
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-200">
                <i class="fa-regular fa-calendar-days text-amber-600"></i>
                <span>กำหนดการ: <strong>${doc.period}</strong></span>
              </span>
            </div>
          ` : ''}
        </td>
        <td class="py-3 px-3 text-slate-600 truncate max-w-[140px]" title="${doc.department}">
          ${doc.department}
        </td>
        <td class="py-3 px-3 text-center whitespace-nowrap">
          ${urgencyBadge}
        </td>
        <td class="py-3 px-3 text-right whitespace-nowrap" onclick="event.stopPropagation()">
          ${doc.doc_type === 'link' && isValidUrl(doc.link_url) ? `
            <a href="${doc.link_url}" target="_blank" rel="noopener noreferrer" title="เปิดลิงก์ภายนอก" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-lg transition border border-emerald-200 inline-flex items-center gap-1 font-semibold text-xs">
              <i class="fa-solid fa-arrow-up-right-from-square"></i> ลิงก์
            </a>
          ` : doc.doc_type === 'file' ? `
            <button onclick="downloadDoc(${doc.id}, event)" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-lg transition border border-emerald-200 inline-flex items-center gap-1 font-semibold text-xs" title="ดาวน์โหลดไฟล์">
              <i class="fa-solid fa-file-pdf"></i>
            </button>
          ` : `
            <button disabled class="px-2.5 py-1 bg-slate-200 text-slate-400 rounded-lg border border-slate-300" title="ลิงก์ไม่ถูกต้อง">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </button>
          `}
        </td>
      </tr>
    `;
  });

  html += `
          </tbody>
        </table>
      </div>
    </div>
  `;
  container.innerHTML = html;
}

// Render List View
function renderListView(items, container) {
  let html = `<div class="space-y-3">`;

  items.forEach(doc => {
    const isStarred = starredIds.has(doc.id);
    const urgencyBadge = getUrgencyBadge(doc.urgency);
    const categoryBadge = getCategoryBadge(doc.category);
    const dateParts = doc.date_th ? doc.date_th.split(' ') : ['', '', '2569'];
    const dayMonth = `${dateParts[0]} ${dateParts[1]}`;
    const year = dateParts[2] || '2569';

    html += `
      <div class="doc-card-modern rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 cursor-pointer group shadow-2xs" onclick="openDocModal(${doc.id})">

        <div class="flex items-start gap-4 flex-1 min-w-0">

          <div class="flex-shrink-0 flex flex-col items-center justify-center w-14 sm:w-16 h-14 sm:h-16 rounded-2xl bg-gradient-to-b from-blue-50 to-sky-50/70 border border-sky-200 text-center group-hover:border-sky-400 transition">
            <span class="text-xs sm:text-sm font-bold text-royal-700 font-en tracking-tight leading-tight">${dayMonth}</span>
            <span class="text-[10px] text-sky-600 font-mono mt-0.5">${year}</span>
          </div>

          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap mb-1.5">
              <span onclick="copyDocNo('${doc.doc_no}', event)" title="คลิกเพื่อคัดลอกเลขที่หนังสือ" class="text-[11px] font-mono text-royal-800 bg-sky-50 border border-sky-200 px-2 py-0.5 rounded-md hover:bg-sky-100 transition flex items-center gap-1 font-medium">
                <span>${doc.doc_no}</span>
                <i class="fa-regular fa-copy text-[10px] text-sky-600"></i>
              </span>
              ${urgencyBadge}
              ${categoryBadge}
              ${doc.is_pinned ? `<span class="text-[11px] text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-md flex items-center gap-1 font-medium"><i class="fa-solid fa-thumbtack text-[10px] text-amber-500"></i>ปักหมุด</span>` : ''}
              ${doc.period ? `
                <span class="text-[11px] text-amber-900 bg-amber-50 border border-amber-300 px-2.5 py-0.5 rounded-lg flex items-center gap-1.5 font-medium shadow-2xs" title="กำหนดการ / ระยะเวลากิจกรรม">
                  <i class="fa-regular fa-calendar-days text-[11px] text-amber-600"></i>
                  <span>กำหนดการ: <strong>${doc.period}</strong></span>
                </span>
              ` : ''}
            </div>

            <h3 class="text-sm sm:text-base font-semibold text-slate-800 group-hover:text-royal-600 transition font-doc leading-relaxed">
              ${doc.title}
            </h3>

            <div class="flex items-center gap-3 mt-1.5 text-xs text-slate-500 flex-wrap">
              <span class="flex items-center gap-1.5 text-slate-700 font-medium">
                <i class="fa-regular fa-building text-sky-600"></i>
                <span>${doc.department}</span>
              </span>
              <span class="text-slate-300">•</span>
              <span class="text-slate-500">
                <i class="fa-regular fa-file text-slate-400 mr-1"></i>${doc.file_size || 'PDF'}
              </span>
              <span class="text-slate-300">•</span>
              <span class="text-slate-500">
                <i class="fa-regular fa-eye text-slate-400 mr-1"></i>${doc.views || 0}
              </span>
              <span class="text-slate-300">•</span>
              <span class="text-slate-500">
                <i class="fa-solid fa-download text-slate-400 mr-1"></i>${doc.downloads || 0}
              </span>
            </div>
          </div>
        </div>

        <div class="flex items-center gap-2 self-end sm:self-center flex-shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100 w-full sm:w-auto justify-end" onclick="event.stopPropagation()">
          <button onclick="toggleStar(${doc.id}, event)" title="${isStarred ? 'เลิกบันทึกรายการโปรด' : 'บันทึกรายการโปรด'}" class="star-btn ${isStarred ? 'starred' : 'text-slate-300 hover:text-amber-400'} p-2 rounded-xl text-base transition">
            <i class="${isStarred ? 'fa-solid' : 'fa-regular'} fa-star"></i>
          </button>

          <button onclick="openDocModal(${doc.id})" title="เปิดดูรายละเอียด" class="px-3.5 py-1.5 text-xs text-slate-700 hover:text-royal-700 bg-white hover:bg-sky-50 font-medium rounded-xl transition border border-slate-200 hover:border-sky-300">
            ดูข้อมูล
          </button>

          ${doc.doc_type === 'link' && isValidUrl(doc.link_url) ? `
            <a href="${doc.link_url}" target="_blank" rel="noopener noreferrer" class="px-4 py-1.5 text-xs bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-medium rounded-xl transition flex items-center gap-1.5 shadow-2xs whitespace-nowrap" title="เปิดลิงก์ภายนอก">
              <i class="fa-solid fa-arrow-up-right-from-square text-teal-100 text-[11px]"></i>
              <span>เปิดลิงก์</span>
            </a>
          ` : doc.doc_type === 'file' ? `
            <button onclick="downloadDoc(${doc.id}, event)" class="px-4 py-1.5 text-xs bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-medium rounded-xl transition flex items-center gap-1.5 shadow-2xs whitespace-nowrap" title="ดาวน์โหลดไฟล์">
              <i class="fa-solid fa-file-pdf text-emerald-700"></i>
              <span class="text-emerald-700">ดาวน์โหลด</span>
            </button>
          ` : `
            <button disabled class="px-4 py-1.5 text-xs bg-slate-200 text-slate-400 font-medium rounded-xl flex items-center gap-1.5 shadow-2xs whitespace-nowrap" title="ลิงก์ไม่ถูกต้อง">
              <i class="fa-solid fa-arrow-up-right-from-square text-slate-400"></i>
              <span class="text-slate-400">ลิงก์ไม่ถูกต้อง</span>
            </button>
          `}
        </div>
      </div>
    `;
  });

  html += `</div>`;
  container.innerHTML = html;
}

// Render Grid View
function renderGridView(items, container) {
  let html = `<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">`;

  items.forEach(doc => {
    const isStarred = starredIds.has(doc.id);
    const urgencyBadge = getUrgencyBadge(doc.urgency);
    const categoryBadge = getCategoryBadge(doc.category);

    html += `
      <div class="doc-card rounded-2xl p-5 flex flex-col justify-between cursor-pointer group shadow-2xs" onclick="openDocModal(${doc.id})">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-[11px] font-mono text-blue-800 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded-md font-medium">
              ${doc.doc_no}
            </span>
            <button onclick="toggleStar(${doc.id}, event)" class="star-btn ${isStarred ? 'starred' : 'text-slate-300 hover:text-amber-400'} text-base">
              <i class="${isStarred ? 'fa-solid' : 'fa-regular'} fa-star"></i>
            </button>
          </div>

          <div class="flex items-center gap-1.5 flex-wrap mb-2.5">
            ${urgencyBadge}
            ${categoryBadge}
            ${doc.period ? `
              <span class="text-[10.5px] text-amber-900 bg-amber-50 border border-amber-300 px-2 py-0.5 rounded-lg flex items-center gap-1 font-medium shadow-2xs" title="กำหนดการ / ระยะเวลากิจกรรม">
                <i class="fa-regular fa-calendar-days text-amber-600"></i> กำหนดการ: ${doc.period}
              </span>
            ` : ''}
          </div>

          <h4 class="text-sm font-semibold text-slate-800 group-hover:text-blue-700 transition font-doc line-clamp-3 leading-relaxed mb-3">
            ${doc.title}
          </h4>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
          <div class="truncate mr-2 flex items-center gap-1 text-slate-600 font-medium">
            <i class="fa-regular fa-building text-blue-500"></i>
            <span class="truncate">${doc.department}</span>
          </div>
          ${doc.doc_type === 'link' && isValidUrl(doc.link_url) ? `
            <a href="${doc.link_url}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()" class="text-emerald-600 hover:text-emerald-800 font-semibold flex items-center gap-1 flex-shrink-0">
              <i class="fa-solid fa-arrow-up-right-from-square"></i> เปิดลิงก์
            </a>
          ` : doc.doc_type === 'file' ? `
            <button onclick="downloadDoc(${doc.id}, event)" class="text-emerald-700 hover:text-emerald-900 font-semibold flex items-center gap-1 flex-shrink-0" title="ดาวน์โหลดไฟล์">
              <i class="fa-solid fa-file-pdf"></i> ดาวน์โหลด
            </button>
          ` : `
            <button disabled class="text-slate-400 font-semibold flex items-center gap-1 flex-shrink-0" title="ลิงก์ไม่ถูกต้อง">
              <i class="fa-solid fa-arrow-up-right-from-square text-slate-400"></i> ลิงก์ไม่ถูกต้อง
            </button>
          `}
        </div>
      </div>
    `;
  });

  html += `</div>`;
  container.innerHTML = html;
}

// ============================================================================
// Pagination
// ============================================================================

function renderPagination(totalItems, totalPages) {
  const paginationContainer = document.getElementById('pagination-container');
  if (!paginationContainer) return;

  if (totalPages <= 1) {
    paginationContainer.innerHTML = '';
    return;
  }

  let html = `
    <div class="flex items-center justify-between flex-wrap gap-4 pt-4 border-t border-blue-100">
      <div class="text-xs text-slate-500">
        แสดงหน้า <span class="font-bold text-slate-900">${currentPage}</span> จากทั้งหมด <span class="font-bold text-slate-900">${totalPages}</span> หน้า
      </div>
      <div class="flex items-center gap-1.5">
        <button onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''} class="px-3 py-1.5 text-xs font-medium rounded-xl border border-blue-200 bg-white ${currentPage === 1 ? 'opacity-30 cursor-not-allowed' : 'hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition'} flex items-center gap-1">
          <i class="fa-solid fa-chevron-left text-[10px]"></i> ก่อนหน้า
        </button>
  `;

  const maxButtons = 5;
  let startPage = Math.max(1, currentPage - 2);
  let endPage = Math.min(totalPages, startPage + maxButtons - 1);

  if (endPage - startPage < maxButtons - 1) {
    startPage = Math.max(1, endPage - maxButtons + 1);
  }

  if (startPage > 1) {
    html += `<button onclick="goToPage(1)" class="w-8 h-8 text-xs rounded-xl border border-blue-200 bg-white hover:bg-blue-50 text-slate-700 transition">1</button>`;
    if (startPage > 2) html += `<span class="px-1 text-slate-400 text-xs">...</span>`;
  }

  for (let i = startPage; i <= endPage; i++) {
    if (i === currentPage) {
      html += `<button class="w-8 h-8 text-xs font-bold rounded-xl bg-blue-600 text-white shadow-sm">${i}</button>`;
    } else {
      html += `<button onclick="goToPage(${i})" class="w-8 h-8 text-xs rounded-xl border border-blue-200 bg-white hover:bg-blue-50 text-slate-700 transition">${i}</button>`;
    }
  }

  if (endPage < totalPages) {
    if (endPage < totalPages - 1) html += `<span class="px-1 text-slate-400 text-xs">...</span>`;
    html += `<button onclick="goToPage(${totalPages})" class="w-8 h-8 text-xs rounded-xl border border-blue-200 bg-white hover:bg-blue-50 text-slate-700 transition">${totalPages}</button>`;
  }

  html += `
        <button onclick="goToPage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''} class="px-3 py-1.5 text-xs font-medium rounded-xl border border-blue-200 bg-white ${currentPage === totalPages ? 'opacity-30 cursor-not-allowed' : 'hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition'} flex items-center gap-1">
          ถัดไป <i class="fa-solid fa-chevron-right text-[10px]"></i>
        </button>
      </div>
    </div>
  `;

  paginationContainer.innerHTML = html;
}

function goToPage(page) {
  if (page < 1 || page > totalPages) return;
  currentPage = page;
  loadDocuments();
  window.scrollTo({ top: 220, behavior: 'smooth' });
}

// ============================================================================
// Event Listeners
// ============================================================================

function setupEventListeners() {
  // Global Keyboard Shortcut: Ctrl+K or Cmd+K to focus search
  window.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      const searchInput = document.getElementById('search-input');
      if (searchInput) {
        searchInput.focus();
        showToast('เปิดช่องค้นหาด่วน (Ctrl + K)');
      }
    }
  });

  // Search input
  const searchInput = document.getElementById('search-input');
  const clearBtn = document.getElementById('clear-search-btn');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      currentSearch = e.target.value.trim();
      currentPage = 1;
      if (clearBtn) {
        if (currentSearch) clearBtn.classList.remove('hidden');
        else clearBtn.classList.add('hidden');
      }
      loadDocuments();
    });
  }

  // Clear search
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      if (searchInput) searchInput.value = '';
      currentSearch = '';
      clearBtn.classList.add('hidden');
      currentPage = 1;
      loadDocuments();
    });
  }

  // Filter dropdowns
  const deptFilter = document.getElementById('dept-filter');
  if (deptFilter) {
    deptFilter.addEventListener('change', (e) => {
      currentDept = e.target.value;
      currentPage = 1;
      loadDocuments();
    });
  }

  const urgencyFilter = document.getElementById('urgency-filter');
  if (urgencyFilter) {
    urgencyFilter.addEventListener('change', (e) => {
      currentUrgency = e.target.value;
      currentPage = 1;
      loadDocuments();
    });
  }

  const sortSelect = document.getElementById('sort-select');
  if (sortSelect) {
    sortSelect.addEventListener('change', (e) => {
      currentSort = e.target.value;
      loadDocuments();
    });
  }

  // Modal close handlers
  document.querySelectorAll('[data-close-modal]').forEach(el => {
    el.addEventListener('click', () => {
      closeAllModals();
    });
  });

  // Modal backdrop click
  window.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-backdrop')) {
      closeAllModals();
    }
  });
}

// Copy document number helper
function copyDocNo(docNo, event) {
  if (event) event.stopPropagation();
  navigator.clipboard?.writeText(docNo);
  showToast(`คัดลอกเลขที่: ${docNo} แล้ว`);
}

// Filter reset
function resetFilters() {
  currentCategory = 'all';
  currentSearch = '';
  currentDept = 'all';
  currentUrgency = 'all';
  currentSort = 'date-desc';
  currentPage = 1;
  showStarredOnly = false;

  const starBtn = document.getElementById('star-filter-btn');
  if (starBtn) {
    starBtn.classList.remove('bg-amber-500', 'text-white', 'border-amber-600');
    starBtn.classList.add('bg-amber-50', 'text-amber-900', 'border-amber-200');
  }

  const searchInput = document.getElementById('search-input');
  if (searchInput) searchInput.value = '';

  const clearBtn = document.getElementById('clear-search-btn');
  if (clearBtn) clearBtn.classList.add('hidden');

  const deptFilter = document.getElementById('dept-filter');
  if (deptFilter) deptFilter.value = 'all';

  const urgencyFilter = document.getElementById('urgency-filter');
  if (urgencyFilter) urgencyFilter.value = 'all';

  const sortSelect = document.getElementById('sort-select');
  if (sortSelect) sortSelect.value = 'date-desc';

  document.querySelectorAll('.tab-btn').forEach(b => {
    if (b.dataset.category === 'all') b.classList.add('active');
    else b.classList.remove('active');
  });

  const label = document.getElementById('active-category-label');
  if (label) label.textContent = 'หมวด: หนังสือเวียนทั้งหมด';

  loadDocuments();
  showToast('รีเซ็ตตัวกรองทั้งหมดแล้ว');
}

// Starred-only filter toggle
function filterStarredOnly() {
  showStarredOnly = !showStarredOnly;
  const starBtn = document.getElementById('star-filter-btn');
  const starCountChip = document.getElementById('star-count-chip');

  if (showStarredOnly) {
    starBtn.classList.remove('bg-slate-50', 'text-slate-700', 'border-slate-200');
    starBtn.classList.add('bg-amber-500', 'text-white', 'border-amber-600');
    const starredDocs = allDocuments.filter(d => starredIds.has(d.id));
    if (starCountChip) starCountChip.textContent = starredDocs.length;
    renderStarred(starredDocs);
  } else {
    starBtn.classList.remove('bg-amber-500', 'text-white', 'border-amber-600');
    starBtn.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200');
    if (starCountChip) starCountChip.textContent = starredIds.size;
    render();
  }
}

function renderStarred(items) {
  const container = document.getElementById('documents-container');
  const countBadge = document.getElementById('results-count');
  const resetBtn = document.getElementById('reset-filter-btn');

  if (countBadge) {
    countBadge.textContent = `พบ ${items.length} รายการ (ดาว)`;
  }

  if (resetBtn) resetBtn.classList.remove('hidden');

  if (items.length === 0) {
    container.innerHTML = `
      <div class="bg-white rounded-3xl border-2 border-blue-200 p-12 text-center my-4 shadow-sm">
        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl border border-blue-200 flex items-center justify-center mx-auto mb-3 text-2xl">
          <i class="fa-regular fa-star"></i>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">ยังไม่มีรายการโปรด</h3>
        <p class="text-xs text-slate-500 max-w-sm mx-auto mb-5">กดดาวที่ตัวหนังสือเวียนเพื่อบันทึกรายการโปรด</p>
      </div>
    `;
    const paginationContainer = document.getElementById('pagination-container');
    if (paginationContainer) paginationContainer.innerHTML = '';
    return;
  }

  if (viewMode === 'list') {
    renderListView(items, container);
  } else if (viewMode === 'table') {
    renderTableView(items, container);
  } else {
    renderGridView(items, container);
  }

  const paginationContainer = document.getElementById('pagination-container');
  if (paginationContainer) paginationContainer.innerHTML = '';
}

// ============================================================================
// Document Detail Modal
// ============================================================================

function openDocModal(id) {
  const doc = allDocuments.find(d => d.id === id);
  if (!doc) return;

  // Increment view count via API
  fetch(`${API_BASE_URL}/documents/${id}/metrics`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ metric: 'view' })
  }).catch(err => console.error('metrics error:', err.message));

  document.getElementById('modal-doc-no').textContent = doc.doc_no;
  document.getElementById('modal-date').textContent = doc.date_th || '-';
  document.getElementById('modal-dept').textContent = doc.department || '-';
  document.getElementById('modal-title').textContent = doc.title;
  document.getElementById('modal-desc').textContent = doc.description || 'ไม่มีรายละเอียดเพิ่มเติม';
  document.getElementById('modal-category-badge').innerHTML = getCategoryBadge(doc.category);
  document.getElementById('modal-urgency-badge').innerHTML = getUrgencyBadge(doc.urgency);
  document.getElementById('modal-file-name').textContent = doc.file_name || 'เอกสารหนังสือเวียน.pdf';
  document.getElementById('modal-file-size').textContent = doc.file_size || 'PDF';
  document.getElementById('modal-views').textContent = doc.views || 0;
  document.getElementById('modal-downloads').textContent = doc.downloads || 0;

  // Handle period badge in modal
  const periodBadge = document.getElementById('modal-period-badge');
  const periodText = document.getElementById('modal-period');
  if (periodBadge && periodText) {
    if (doc.period) {
      periodText.textContent = doc.period;
      periodBadge.classList.remove('hidden');
    } else {
      periodBadge.classList.add('hidden');
    }
  }

  // Set action triggers
  const downloadBtn = document.getElementById('modal-download-btn');
  let modalSecondaryLinkBtn = document.getElementById('modal-secondary-link-btn');

  if (downloadBtn) {
    if (doc.doc_type === 'link' && isValidUrl(doc.link_url)) {
      downloadBtn.innerHTML = '<i class="fa-solid fa-arrow-up-right-from-square"></i> เปิดลิงก์ภายนอก';
      downloadBtn.className = 'px-4 py-2.5 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      downloadBtn.onclick = () => window.open(doc.link_url, '_blank');
      downloadBtn.disabled = false;
      if (modalSecondaryLinkBtn) modalSecondaryLinkBtn.remove();
    } else if (doc.doc_type === 'file') {
      downloadBtn.innerHTML = '<i class="fa-solid fa-file-pdf"></i> ดาวน์โหลดไฟล์';
      downloadBtn.className = 'px-4 py-2.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      downloadBtn.onclick = (e) => { e.stopPropagation(); downloadDoc(doc.id, e); };
      downloadBtn.disabled = false;
      if (modalSecondaryLinkBtn) modalSecondaryLinkBtn.remove();
    } else {
      downloadBtn.innerHTML = '<i class="fa-solid fa-file-pdf text-slate-400"></i> ลิงก์ไม่ถูกต้อง';
      downloadBtn.className = 'px-4 py-2.5 bg-slate-200 text-slate-400 rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      downloadBtn.disabled = true;
      downloadBtn.onclick = null;
      if (modalSecondaryLinkBtn) modalSecondaryLinkBtn.remove();
    }
  }

  const shareBtn = document.getElementById('modal-share-btn');
  if (shareBtn) {
    shareBtn.onclick = () => {
      navigator.clipboard?.writeText(window.location.href);
      showToast('คัดลอกลิงก์หนังสือเวียนแล้ว');
    };
  }

  const modal = document.getElementById('document-detail-modal');
  if (modal) modal.classList.remove('hidden');
}

// Close modals
function closeAllModals() {
  document.querySelectorAll('.modal-instance').forEach(m => m.classList.add('hidden'));
}

// Check whether a link URL is safe to open (http/https only, well-formed)
function isValidExternalUrl(url) {
  if (!url || typeof url !== 'string' || url.trim() === '') return false;
  try {
    const u = new URL(url.trim());
    return u.protocol === 'http:' || u.protocol === 'https:';
  } catch (err) {
    return false;
  }
}

// Download document / open link. File-type documents call the backend download
// endpoint to stream the real file from Storage. Link-type documents open the
// external URL only when URL is valid.
async function downloadDoc(id, event) {
  if (event) event.stopPropagation();
  const doc = allDocuments.find(d => d.id === id);
  if (!doc) return;

  // Link-type documents: open external URL only when URL is valid
  if (doc.doc_type === 'link') {
    if (isValidExternalUrl(doc.link_url)) {
      window.open(doc.link_url, '_blank');
      showToast('กำลังเปิดลิงก์เอกสาร');
    } else {
      showToast('ลิงก์เอกสารไม่ถูกต้อง ไม่สามารถเปิดได้');
    }
    render();
    return;
  }

  // File-type documents: call backend download API to stream real file
  try {
    const res = await fetch(`${API_BASE_URL}/documents/${id}/download`);
    if (!res.ok) {
      const errorData = await res.json().catch(() => ({}));
      throw new Error(errorData.message || `HTTP ${res.status}`);
    }
    const blob = await res.blob();
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    const contentDisposition = res.headers.get('content-disposition');
    let filename = doc.file_name || 'document';
    if (contentDisposition) {
      const match = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
      if (match) filename = match[1].replace(/['"]/g, '');
    }
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
    showToast('ดาวน์โหลดไฟล์สำเร็จ');
  } catch (err) {
    console.error('downloadDoc error:', err.message);
    showToast('ดาวน์โหลดไฟล์ไม่สำเร็จ: ' + err.message);
  }
}

// Star toggle
function toggleStar(id, event) {
  if (event) event.stopPropagation();
  if (starredIds.has(id)) {
    starredIds.delete(id);
    showToast('นำออกจากรายการโปรดแล้ว');
  } else {
    starredIds.add(id);
    showToast('บันทึกลงรายการโปรดเรียบร้อย');
  }
  localStorage.setItem('vayupak_starred', JSON.stringify(Array.from(starredIds)));
  render();
}

// ============================================================================
// Toast notification
// ============================================================================

function showToast(message) {
  const toast = document.getElementById('toast');
  if (!toast) return;
  toast.querySelector('.toast-text').textContent = message;
  toast.classList.remove('translate-y-20', 'opacity-0');
  toast.classList.add('translate-y-0', 'opacity-100');

  setTimeout(() => {
    toast.classList.add('translate-y-20', 'opacity-0');
    toast.classList.remove('translate-y-0', 'opacity-100');
  }, 2500);
}

// ============================================================================
// Backoffice Mock Modal trigger
// ============================================================================

function openUploadModal() {
  const modal = document.getElementById('upload-preview-modal');
  if (modal) modal.classList.remove('hidden');
}

// ============================================================================
// Accessibility font resizing (ปกติ: 16px, ใหญ่: 20px, ใหญ่มาก: 24px)
// ============================================================================

function initFontSize() {
  const saved = localStorage.getItem('preferred_font_size') || 'sm';
  setFontSize(saved);
}

function setFontSize(size) {
  const html = document.documentElement;
  const body = document.body;

  if (!['sm', 'lg', 'xl'].includes(size)) {
    size = 'sm';
  }

  html.classList.remove('font-size-sm', 'font-size-normal', 'font-size-lg', 'font-size-xl');
  body.classList.remove('font-size-sm', 'font-size-normal', 'font-size-lg', 'font-size-xl');

  ['sm', 'lg', 'xl'].forEach(s => {
    const btn = document.getElementById(`font-btn-${s}`);
    if (btn) {
      if (s === size) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    }
  });

  if (size === 'lg') {
    html.classList.add('font-size-lg');
    body.classList.add('font-size-lg');
  } else if (size === 'xl') {
    html.classList.add('font-size-xl');
    body.classList.add('font-size-xl');
  } else {
    html.classList.add('font-size-normal');
    body.classList.add('font-size-normal');
  }

  try {
    localStorage.setItem('preferred_font_size', size);
  } catch (e) {}
}
