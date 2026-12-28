// e-Circular Portal JavaScript Application
// Integrated with Vayupak Backend API (http://127.0.0.1:3000/api)
// Replaces LocalStorage / static JSON with real backend data

const API_BASE_URL = new URL('api', window.location.href).pathname.replace(/\/$/, '');
const IS_VAYUPAK_PORTAL = window.VAYUPAK_PORTAL_MODE === 'vayupak';

let allDocuments = [];
let currentCategory = 'all';
let currentSubCategory = 'all';
let currentSearch = '';
let currentDept = 'all';
let currentUrgency = 'all';
let currentDate = '';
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
let othersDepartmentCount = 0;
let isLoading = false;
let loadError = null;

document.addEventListener('DOMContentLoaded', async () => {
  initFontSize();
  await loadCategories();
  await loadDepartments();
  await loadDocuments();
  setupEventListeners();
  render();

  const docParam = new URLSearchParams(window.location.search).get('doc');
  if (docParam && !Number.isNaN(Number(docParam))) {
    await openDocModal(Number(docParam));
  }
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

const THAI_SHORT_MONTHS = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];

// Format ISO/Date value into Thai short date "D MMM YYYY" (Buddhist Era)
function formatThaiShortDate(dateValue) {
  if (!dateValue) return '';
  const d = new Date(dateValue);
  if (Number.isNaN(d.getTime())) return '';
  const day = d.getDate();
  const month = THAI_SHORT_MONTHS[d.getMonth()];
  const beYear = d.getFullYear() + 543;
  return `${day} ${month} ${beYear}`;
}

function formatThaiShortDate2DigitYear(rawDate, fallbackThaiStr = '') {
  if (rawDate) {
    const d = new Date(rawDate);
    if (!Number.isNaN(d.getTime())) {
      const day = d.getDate();
      const month = THAI_SHORT_MONTHS[d.getMonth()];
      const beYear2 = String(d.getFullYear() + 543).slice(-2);
      return `${day} ${month} ${beYear2}`;
    }
  }
  if (fallbackThaiStr && String(fallbackThaiStr).trim()) {
    return String(fallbackThaiStr).trim().replace(/\b25(\d{2})\b/, '$1');
  }
  return '';
}

// Map API document response to frontend display format
function mapDocumentFromApi(doc) {
  // วันที่แสดงบนการ์ด/ตาราง = วันที่อัปโหลด/เผยแพร่ลงระบบ (ไม่ใช่วันที่ ลว. ของหนังสือ)
  const uploadRawDate = doc.publish_start || doc.created_at || doc.doc_date || doc.date_file;
  let isoDate = '';
  if (uploadRawDate) {
    const d = new Date(uploadRawDate);
    if (!Number.isNaN(d.getTime())) {
      isoDate = d.toLocaleDateString('en-CA'); // YYYY-MM-DD
    }
  }
  const uploadDateDisplay = formatThaiShortDate(uploadRawDate) || doc.date_th || '-';

  // วันที่ ลว. ของหนังสือ (จาก doc_date / date_file / date_th)
  const letterRawDate = doc.doc_date || doc.date_file || null;
  const letterDateShort = formatThaiShortDate2DigitYear(letterRawDate, doc.date_th || '');

  let cleanDocNo = (doc.doc_no && doc.doc_no.trim() !== '' && doc.doc_no.trim() !== '-')
    ? doc.doc_no.trim()
    : ((doc.number_new && doc.number_new.trim()) || (doc.number_file && doc.number_file.trim() !== '-' && doc.number_file.trim()) || '-');

  if (cleanDocNo !== '-') {
    cleanDocNo = cleanDocNo
      .replace(/^(?:ด่วนที่สุด|ด่วนมาก|ด่วน)\s*/g, '')
      .trim() || cleanDocNo;
  }

  let docNoWithDate = cleanDocNo;
  if (cleanDocNo !== '-' && letterDateShort && !/ลว\.?/.test(cleanDocNo)) {
    docNoWithDate = `${cleanDocNo} ลว. ${letterDateShort}`;
  } else if (cleanDocNo === '-' && letterDateShort) {
    docNoWithDate = `ลว. ${letterDateShort}`;
  }

  return {
    id: doc.id,
    doc_no: cleanDocNo,
    doc_no_display: docNoWithDate,
    letter_date_short: letterDateShort,
    title: doc.title,
    category: doc.category,
    date: isoDate || uploadDateDisplay,
    date_th: uploadDateDisplay,
    department: (doc.department && String(doc.department).trim()) ? String(doc.department).trim() : 'ไม่ระบุ',
    urgency: doc.urgency,
    is_pinned: doc.is_pinned,
    file_name: doc.filename,
    file_path: doc.file_path,
    ext: doc.ext,
    file_size: formatFileSize(doc.size),
    views: doc.views,
    downloads: doc.downloads,
    description: doc.description || doc.text || doc.note || '',
    period: doc.period,
    doc_type: doc.doc_type,
    link_url: doc.link_url,
    is_published: doc.is_published,
    uploader_name: doc.uploader_name || null
  };
}

const MAIN_CATEGORY_CONFIG = [
  {
    key: 'ประกาศ/คำสั่ง',
    label: 'ประกาศ/คำสั่ง',
    icon: 'fa-solid fa-scroll text-xs text-sky-600',
    subCategories: [
      'มติคณะรัฐมนตรี',
      'ระเบียบ : กระทรวงการคลัง',
      'คำสั่ง/ประกาศ/หนังสือเวียน',
      'คำสั่งมอบหมายและมอบอำนาจ',
      'ระเบียบ : สำนักนายกรัฐมนตรี',
      'ระเบียบและข้อบังคับต่างๆ',
      'ระเบียบ',
      'กฎกระทรวงแบ่งส่วนราชการ พ.ศ.2551',
      'ระเบียบ  : หน่วยงานอื่น',
      'PDPA',
      'กฎหมายไอซีที',
      'รัฐธรรมนูญ พ.ศ.๒๕๕๐',
      'ประกาศ/คำสั่ง'
    ]
  },
  {
    key: 'แต่งตั้งคณะกรรมการ',
    label: 'แต่งตั้งคณะกรรมการ',
    icon: 'fa-solid fa-users-gear text-xs text-amber-600',
    subCategories: [
      'แต่งตั้ง/โยกย้าย',
      'เลื่อนตำแหน่ง/เงินเดือน',
      'ค.ต.ป. ประจำกระทรวงการคลัง',
      'ส่วนตรวจสอบภายในระดับกระทรวง',
      'การบรรจุ แต่งตั้ง',
      'แต่งตั้งคณะกรรมการ'
    ]
  },
  {
    key: 'ฝึกอบรม/สัมมนา',
    label: 'ฝึกอบรม/สัมมนา',
    icon: 'fa-solid fa-graduation-cap text-xs text-royal-500',
    subCategories: [
      'หลักสูตรฝึกอบรมทั่วไป',
      'ฝึกอบรม/สัมมนา',
      'ฝึกอบรมด้าน ICT',
      'ปาฐกถาผู้บริหารระดับสูง'
    ]
  },
  {
    key: 'หนังสือเวียนทั่วไป',
    label: 'หนังสือเวียนทั่วไป',
    icon: 'fa-regular fa-newspaper text-xs text-slate-500',
    subCategories: [
      'ทั่วไป',
      'แถลงข่าว',
      'ข่าวการประชุมคณะรัฐมนตรี',
      'แบบฟอร์มสหกรณ์ออมทรัพย์กระทรวงการคลัง',
      'แบบรายงานผลการประเมินตนเอง',
      'หนังสือเวียน',
      'แบบฟอร์ม',
      'ข่าวเศรษฐกิจประจำวัน',
      'สมุดโทรศัพท์',
      'หนังสือเวียนทั่วไป'
    ]
  }
];

const VAYUPAK_CATEGORY_CONFIG = [
  {
    key: 'ประกาศ/คำสั่ง',
    label: 'ประกาศ/คำสั่ง',
    icon: 'fa-solid fa-scroll text-xs text-amber-600',
    hasSubMenu: true,
    subCategories: [
      'แต่งตั้ง/โยกย้าย',
      'เลื่อนตำแหน่ง/เงินเดือน',
      'คำสั่ง/ประกาศ/หนังสือเวียน',
      'คำสั่งมอบหมายและมอบอำนาจ',
      'ประกาศ/คำสั่ง',
      'แต่งตั้งคณะกรรมการ'
    ],
    featuredSubs: [
      { value: 'แต่งตั้ง/โยกย้าย', label: 'แต่งตั้ง/โยกย้าย' },
      { value: 'เลื่อนตำแหน่ง/เงินเดือน', label: 'เลื่อนตำแหน่ง/เงินเดือน' },
      { value: 'คำสั่ง/ประกาศ/หนังสือเวียน', label: 'คำสั่ง/ประกาศ/หนังสือเวียน' },
      { value: 'คำสั่งมอบหมายและมอบอำนาจ', label: 'คำสั่งมอบหมายและมอบอำนาจ' }
    ]
  },
  {
    key: 'มติคณะรัฐมนตรี',
    label: 'มติคณะรัฐมนตรี',
    icon: 'fa-solid fa-landmark text-xs text-royal-600',
    subCategories: ['มติคณะรัฐมนตรี']
  },
  {
    key: 'ระเบียบ',
    label: 'ระเบียบ',
    icon: 'fa-solid fa-scale-balanced text-xs text-sky-600',
    hasSubMenu: true,
    subCategories: [
      'ระเบียบ : กระทรวงการคลัง',
      'ระเบียบ : สำนักนายกรัฐมนตรี',
      'ระเบียบ  : หน่วยงานอื่น',
      'ระเบียบ'
    ],
    featuredSubs: [
      { value: 'ระเบียบ : กระทรวงการคลัง', label: 'กระทรวงการคลัง' },
      { value: 'ระเบียบ : สำนักนายกรัฐมนตรี', label: 'สำนักนายกรัฐมนตรี' },
      { value: 'ระเบียบ  : หน่วยงานอื่น', label: 'หน่วยงานอื่น' }
    ]
  },
  {
    key: 'ทั่วไป',
    label: 'ทั่วไป',
    icon: 'fa-regular fa-newspaper text-xs text-slate-600',
    subCategories: ['ทั่วไป', 'หนังสือเวียนทั่วไป', 'หนังสือเวียน']
  },
  {
    key: 'ฝึกอบรม',
    label: 'ฝึกอบรม',
    icon: 'fa-solid fa-graduation-cap text-xs text-teal-600',
    subCategories: [
      'หลักสูตรฝึกอบรมทั่วไป',
      'ภาพอบรม/สัมมนา/เอกสารประกอบ',
      'ฝึกอบรมด้าน ICT',
      'ระเบียบและข้อบังคับต่างๆ',
      'หลักสูตรฝึกอบรม/ทุน สพร.'
    ]
  }
];

const ACTIVE_CATEGORY_CONFIG = IS_VAYUPAK_PORTAL ? VAYUPAK_CATEGORY_CONFIG : MAIN_CATEGORY_CONFIG;
const VAYUPAK_ALL_SUBCATEGORIES = VAYUPAK_CATEGORY_CONFIG.flatMap(g => g.subCategories);

function getMainGroupForSubCategory(subName) {
  return ACTIVE_CATEGORY_CONFIG.find(g => g.subCategories.includes(subName)) || null;
}

function getEffectiveCategoryParam() {
  if (currentSubCategory && currentSubCategory !== 'all') {
    return currentSubCategory;
  }
  if (currentCategory && currentCategory !== 'all') {
    const group = ACTIVE_CATEGORY_CONFIG.find(g => g.key === currentCategory);
    if (group) return group.subCategories.join('|');
    return currentCategory;
  }
  if (IS_VAYUPAK_PORTAL) {
    return VAYUPAK_ALL_SUBCATEGORIES.join('|');
  }
  return 'all';
}

// Load categories from backend API
async function loadCategories() {
  try {
    const qs = IS_VAYUPAK_PORTAL ? '?vayupak_only=true' : '';
    const res = await fetch(`${API_BASE_URL}/categories${qs}`);
    if (res.ok) {
      const data = await res.json();
      categories = data.data || [];
      renderCategoryTabs();
      renderSubCategoryFilter();
    }
  } catch (err) {
    console.error('loadCategories error:', err.message);
  }
}

// Load departments from backend API
async function loadDepartments() {
  try {
    const params = new URLSearchParams();
    if (IS_VAYUPAK_PORTAL) params.set('vayupak_only', 'true');
    const effCat = typeof getEffectiveCategoryParam === 'function' ? getEffectiveCategoryParam() : 'all';
    if (effCat && effCat !== 'all') params.set('category', effCat);
    const qs = params.toString() ? `?${params.toString()}` : '';
    const res = await fetch(`${API_BASE_URL}/departments${qs}`);
    if (res.ok) {
      const data = await res.json();
      departments = data.data || [];
      othersDepartmentCount = Number(data.others_count) || 0;
      renderDepartmentFilter();
    }
  } catch (err) {
    console.error('loadDepartments error:', err.message);
  }
}

// Load documents from backend API with current filters
async function loadDocuments() {
  loadDepartments();
  isLoading = true;
  loadError = null;
  renderLoadingState();

  try {
    const params = new URLSearchParams({
      page: currentPage,
      limit: itemsPerPage,
      search: currentSearch,
      category: getEffectiveCategoryParam(),
      department: getEffectiveDepartmentParam(),
      urgency: currentUrgency,
      date: currentDate,
      sort: currentSort,
      published: 'true'
    });
    if (IS_VAYUPAK_PORTAL) {
      params.set('vayupak_only', 'true');
    }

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

      // Re-render category tabs with accurate counts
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

// Render main category tabs dynamically with accurate grouped counts
function renderCategoryTabs() {
  const container = document.querySelector('.overflow-x-auto.scrollbar-none');
  if (!container) return;

  const countByName = new Map(categories.map(c => [c.name, Number(c.doc_count) || 0]));
  const allCount = IS_VAYUPAK_PORTAL
    ? VAYUPAK_ALL_SUBCATEGORIES.reduce((sum, sub) => sum + (countByName.get(sub) || 0), 0)
    : (categories.reduce((sum, cat) => sum + (Number(cat.doc_count) || 0), 0) || totalItems);

  let html = `
    <button data-category="all" class="tab-btn importance-tab ${currentCategory === 'all' ? 'active' : ''} text-xs sm:text-sm">
      <i class="fa-solid fa-layer-group text-xs text-royal-600"></i>
      <span>หนังสือเวียนทั้งหมด</span>
      <span class="counter-chip" data-counter-category="all">${allCount.toLocaleString()}</span>
    </button>
  `;

  ACTIVE_CATEGORY_CONFIG.forEach(group => {
    const isActive = currentCategory === group.key;
    const groupCount = group.subCategories.reduce((sum, sub) => sum + (countByName.get(sub) || 0), 0);
    html += `
      <button data-category="${group.key}" class="tab-btn importance-tab ${isActive ? 'active' : ''} text-xs sm:text-sm">
        <i class="${group.icon}"></i>
        <span>${group.label}</span>
        <span class="counter-chip" data-counter-category="${group.key}">${groupCount.toLocaleString()}</span>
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
      currentSubCategory = 'all';
      currentPage = 1;

      renderCircularSubTabs();
      renderSubCategoryFilter();
      updateActiveCategoryLabel();
      loadDocuments();
    });
  });

  renderCircularSubTabs();
}

function renderCircularSubTabs() {
  const bar = document.getElementById('circular-sub-tabs');
  const inner = document.getElementById('circular-sub-tabs-inner');
  if (!bar || !inner) return;

  if (!IS_VAYUPAK_PORTAL) {
    bar.classList.add('hidden');
    return;
  }

  const group = ACTIVE_CATEGORY_CONFIG.find(g => g.key === currentCategory);
  if (!group || !Array.isArray(group.featuredSubs) || group.featuredSubs.length === 0) {
    bar.classList.add('hidden');
    inner.innerHTML = '';
    return;
  }

  const countByName = new Map(categories.map(c => [c.name, Number(c.doc_count) || 0]));
  const totalGroup = group.subCategories.reduce((sum, sub) => sum + (countByName.get(sub) || 0), 0);

  let html = `
    <span class="text-[11px] font-semibold text-slate-600 mr-1 whitespace-nowrap">หมวดย่อย (${group.label}):</span>
    <button type="button" data-subcat="all" class="px-3 py-1 rounded-md text-xs font-semibold transition whitespace-nowrap border ${currentSubCategory === 'all' ? 'bg-[#1a4999] text-white border-[#1a4999]' : 'bg-white text-slate-700 border-slate-300 hover:border-[#1a4999] hover:text-[#153c7d]'}">
      ทั้งหมด <span class="opacity-80 font-mono text-[10.5px]">(${totalGroup.toLocaleString()})</span>
    </button>
  `;

  group.featuredSubs.forEach(sub => {
    const cnt = countByName.get(sub.value) || 0;
    const active = currentSubCategory === sub.value;
    html += `
      <button type="button" data-subcat="${sub.value}" class="px-3 py-1 rounded-md text-xs font-semibold transition whitespace-nowrap border ${active ? 'bg-[#1a4999] text-white border-[#1a4999]' : 'bg-white text-slate-700 border-slate-300 hover:border-[#1a4999] hover:text-[#153c7d]'}">
        ${sub.label} <span class="opacity-80 font-mono text-[10.5px]">(${cnt.toLocaleString()})</span>
      </button>
    `;
  });

  inner.innerHTML = html;
  bar.classList.remove('hidden');

  inner.querySelectorAll('button[data-subcat]').forEach(btn => {
    btn.addEventListener('click', () => {
      currentSubCategory = btn.dataset.subcat || 'all';
      currentPage = 1;
      renderCircularSubTabs();
      renderSubCategoryFilter();
      updateActiveCategoryLabel();
      loadDocuments();
    });
  });
}

function updateActiveCategoryLabel() {
  const label = document.getElementById('active-category-label');
  if (!label) return;
  const mainName = currentCategory === 'all' ? 'หนังสือเวียนทั้งหมด' : currentCategory;
  if (currentSubCategory && currentSubCategory !== 'all') {
    const group = ACTIVE_CATEGORY_CONFIG.find(g => g.key === currentCategory);
    const matchedSub = group && group.featuredSubs ? group.featuredSubs.find(s => s.value === currentSubCategory) : null;
    const subLabel = matchedSub ? matchedSub.label : currentSubCategory;
    label.textContent = `หมวด: ${mainName} > ${subLabel}`;
  } else {
    label.textContent = `หมวด: ${mainName}`;
  }
}

// Render sub-category dropdown filtered by the active main category
function renderSubCategoryFilter() {
  const select = document.getElementById('subcategory-filter');
  if (!select) return;

  const group = ACTIVE_CATEGORY_CONFIG.find(g => g.key === currentCategory);
  const orderList = group
    ? group.subCategories
    : (IS_VAYUPAK_PORTAL ? VAYUPAK_ALL_SUBCATEGORIES : []);
  const allowedSet = orderList.length > 0 ? new Set(orderList) : null;
  const visibleCats = allowedSet ? categories.filter(c => allowedSet.has(c.name)) : [...categories];
  if (orderList.length > 0) {
    visibleCats.sort((a, b) => {
      const ia = orderList.indexOf(a.name);
      const ib = orderList.indexOf(b.name);
      return (ia === -1 ? 9999 : ia) - (ib === -1 ? 9999 : ib);
    });
  }

  select.innerHTML = '';
  const defaultOpt = document.createElement('option');
  defaultOpt.value = 'all';
  defaultOpt.textContent = group ? `เรื่องย่อย (${group.label}): ทั้งหมด` : 'เรื่องย่อย: ทั้งหมด';
  select.appendChild(defaultOpt);

  const labelMap = new Map();
  if (group && Array.isArray(group.featuredSubs)) {
    group.featuredSubs.forEach(s => labelMap.set(s.value, s.label));
  }

  visibleCats.forEach(cat => {
    const option = document.createElement('option');
    option.value = cat.name;
    const displayName = labelMap.get(cat.name) || cat.name;
    option.textContent = `${displayName} (${(Number(cat.doc_count) || 0).toLocaleString()})`;
    select.appendChild(option);
  });

  select.value = visibleCats.some(c => c.name === currentSubCategory) ? currentSubCategory : 'all';
}

let smallDeptsParam = '';

function getEffectiveDepartmentParam() {
  if (currentDept === '__SMALL_OTHERS__') {
    return smallDeptsParam || '__SMALL_OTHERS__';
  }
  if (currentDept === '__UNSPECIFIED__' || currentDept === '__OTHERS__') {
    return '__UNSPECIFIED__';
  }
  return currentDept;
}

// Render department filter dropdown dynamically directly from backend departments table;
// departments with <= 5 docs are grouped under อื่นๆ, and documents without a department go under ไม่ระบุ
function renderDepartmentFilter() {
  const select = document.getElementById('dept-filter');
  if (!select) return;

  select.innerHTML = '';
  const allOption = document.createElement('option');
  allOption.value = 'all';
  allOption.textContent = 'ทุกหน่วยงาน';
  select.appendChild(allOption);

  // Deduplicate by trimmed department name and sum doc_count
  const merged = new Map();
  departments.forEach(dept => {
    const name = (dept.name || '').trim();
    if (!name) return;
    const count = Number(dept.doc_count) || 0;
    merged.set(name, (merged.get(name) || 0) + count);
  });

  const MINISTRY_KEYWORDS = [
    ['กระทรวงการคลัง', ['กระทรวงการคลัง', 'สำนักงานปลัดกระทรวงการคลัง', 'สำนักงานรัฐมนตรี', 'กรมธนารักษ์', 'กรมบัญชีกลาง', 'กรมศุลกากร', 'กรมสรรพสามิต', 'กรมสรรพากร', 'สำนักงานคณะกรรมการนโยบายรัฐวิสาหกิจ', 'สำนักงานบริหารหนี้สาธารณะ', 'สำนักงานเศรษฐกิจการคลัง', 'กลุ่มกฎหมาย', 'กลุ่มตรวจสอบภายใน', 'กลุ่มพัฒนาระบบบริหาร', 'กลุ่มสารนิเทศการคลัง', 'ศูนย์ปฏิบัติการต่อต้านการทุจริต', 'ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร', 'สำนักตรวจสอบและประเมินผล', 'สำนักนโยบายและยุทธศาสตร์', 'สำนักบริหารกลาง', 'สำนักบริหารทรัพยากรบุคคล', 'ส่วนตรวจสอบภายในระดับกระทรวง', 'กลุ่มพัฒนาบุคคล สป. กค.', 'สตก.', 'กยศ.', 'ธนาคารกรุงไทย', 'ธนาคารออมสิน', 'ธนาคารเพื่อการเกษตรและสหกรณ์การเกษตร', 'ธนาคารอาคารสงเคราะห์', 'ธนาคารเพื่อการส่งออกและนำเข้า', 'ธนาคารพัฒนาวิสาหกิจขนาดกลางและขนาดย่อมแห่งประเทศไทย', 'ธนาคารอิสลามแห่งประเทศไทย', 'บรรษัทประกันสินเชื่ออุตสาหกรรมขนาดย่อม', 'สำนักงานสลากกินแบ่งรัฐบาล', 'ธนารักษ์พัฒนาสินทรัพย์', 'องค์การสุรา', 'การยาสูบแห่งประเทศไทย', 'โรงงานไพ่', 'ธนาคารแห่งประเทศไทย', 'กำกับหลักทรัพย์และตลาดหลักทรัพย์', 'กำกับและส่งเสริมการประกอบธุรกิจประกันภัย', 'สถาบันคุ้มครองเงินฝาก', 'มูลนิธิสถาบันวิจัยนโยบายเศรษฐกิจการคลัง', 'กองทุนบำเหน็จบำนาญข้าราชการ', 'ความร่วมมือพัฒนาเศรษฐกิจกับประเทศเพื่อนบ้าน', 'กองทุนการออมแห่งชาติ']],
    ['สำนักนายกรัฐมนตรี', ['สำนักนายกรัฐมนตรี', 'สำนักงานปลัดสำนักนายกรัฐมนตรี', 'สำนักเลขาธิการนายกรัฐมนตรี', 'สำนักเลขาธิการคณะรัฐมนตรี', 'สำนักงานเลขาธิการคณะรัฐมนตรี', 'สำนักงบประมาณ', 'สำนักงานสภาความมั่นคงแห่งชาติ', 'สำนักงานคณะกรรมการกฤษฎีกา', 'สำนักงาน ก.พ', 'สำนักงาน ก.พ.ร.', 'สำนักงานสภาพัฒนาการเศรษฐกิจและสังคมแห่งชาติ', 'สำนักงานคณะกรรมการส่งเสริมการลงทุน', 'สำนักงานทรัพยากรน้ำแห่งชาติ', 'กรมประชาสัมพันธ์', 'สำนักงานคณะกรรมการคุ้มครองผู้บริโภค', 'คสช(คตร)']],
    ['กระทรวงกลาโหม', ['กลาโหม', 'กองทัพ', 'กรมราชองครักษ์', 'สถาบันเทคโนโลยีป้องกันประเทศ']],
    ['กระทรวงการต่างประเทศ', ['การต่างประเทศ', 'กรมการกงสุล', 'กรมพิธีการทูต', 'กรมยุโรป', 'กรมเศรษฐกิจระหว่างประเทศ', 'กรมสนธิสัญญาและกฎหมาย', 'กรมสารนิเทศ', 'กรมองค์การระหว่างประเทศ', 'กรมอาเซียน']],
    ['กระทรวงการท่องเที่ยวและกีฬา', ['ท่องเที่ยวและกีฬา', 'กรมพลศึกษา', 'กรมการท่องเที่ยว']],
    ['กระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์', ['พัฒนาสังคม', 'กรมกิจการเด็กและเยาวชน', 'กรมกิจการผู้สูงอายุ', 'กรมกิจการสตรี', 'กรมพัฒนาสังคมและสวัสดิการ']],
    ['กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม', ['อุดมศึกษา', 'วิทยาศาสตร์บริการ', 'การวิจัยแห่งชาติ', 'ปรมาณูเพื่อสันติ']],
    ['กระทรวงเกษตรและสหกรณ์', ['เกษตรและสหกรณ์', 'กรมชลประทาน', 'กรมตรวจบัญชีสหกรณ์', 'กรมประมง', 'กรมปศุสัตว์', 'กรมพัฒนาที่ดิน', 'กรมวิชาการเกษตร', 'กรมส่งเสริมการเกษตร', 'กรมส่งเสริมสหกรณ์', 'กรมหม่อนไหม', 'กรมการข้าว', 'กรมฝนหลวง']],
    ['กระทรวงคมนาคม', ['คมนาคม', 'กรมเจ้าท่า', 'กรมการขนส่งทางบก', 'กรมท่าอากาศยาน', 'กรมทางหลวง', 'กรมการขนส่งทางราง', 'การท่าเรือแห่งประเทศไทย']],
    ['กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม', ['ดิจิทัลเพื่อเศรษฐกิจ', 'กรมอุตุนิยมวิทยา', 'สำนักงานสถิติแห่งชาติ']],
    ['กระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม', ['ทรัพยากรธรรมชาติ', 'กรมควบคุมมลพิษ', 'กรมทรัพยากร', 'กรมป่าไม้', 'กรมอุทยานแห่งชาติ']],
    ['กระทรวงพลังงาน', ['พลังงาน', 'กรมเชื้อเพลิงธรรมชาติ', 'กรมธุรกิจพลังงาน', 'กรมพัฒนาพลังงาน']],
    ['กระทรวงพาณิชย์', ['พาณิชย์', 'กรมการค้าต่างประเทศ', 'กรมการค้าภายใน', 'กรมเจรจาการค้าระหว่างประเทศ', 'กรมทรัพย์สินทางปัญญา', 'กรมพัฒนาธุรกิจการค้า', 'กรมส่งเสริมการค้าระหว่างประเทศ']],
    ['กระทรวงมหาดไทย', ['มหาดไทย', 'กรมการปกครอง', 'กรมการพัฒนาชุมชน', 'กรมที่ดิน', 'กรมป้องกันและบรรเทาสาธารณภัย', 'กรมโยธาธิการและผังเมือง', 'กรมส่งเสริมการปกครองท้องถิ่น']],
    ['กระทรวงยุติธรรม', ['ยุติธรรม', 'กรมคุมประพฤติ', 'กรมคุ้มครองสิทธิ', 'กรมบังคับคดี', 'กรมพินิจ', 'กรมราชทัณฑ์', 'กรมสอบสวนคดีพิเศษ', 'สถาบันนิติวิทยาศาสตร์']],
    ['กระทรวงแรงงาน', ['แรงงาน', 'กรมการจัดหางาน', 'กรมพัฒนาฝีมือแรงงาน', 'กรมสวัสดิการและคุ้มครองแรงงาน', 'สำนักงานประกันสังคม']],
    ['กระทรวงวัฒนธรรม', ['วัฒนธรรม', 'กรมการศาสนา', 'กรมศิลปากร', 'กรมส่งเสริมวัฒนธรรม']],
    ['กระทรวงศึกษาธิการ', ['ศึกษาธิการ', 'สภาการศึกษา', 'การศึกษาขั้นพื้นฐาน', 'อาชีวศึกษา', 'ส่งเสริมการเรียนรู้']],
    ['กระทรวงสาธารณสุข', ['สาธารณสุข', 'กรมการแพทย์', 'กรมควบคุมโรค', 'กรมวิทยาศาสตร์การแพทย์', 'กรมสนับสนุนบริการสุขภาพ', 'กรมสุขภาพจิต', 'กรมอนามัย', 'อาหารและยา']],
    ['กระทรวงอุตสาหกรรม', ['อุตสาหกรรม', 'กรมโรงงานอุตสาหกรรม', 'กรมส่งเสริมอุตสาหกรรม', 'มาตรฐานผลิตภัณฑ์อุตสาหกรรม']]
  ];

  const getMinistryGroup = (deptName) => {
    for (const [ministry, keywords] of MINISTRY_KEYWORDS) {
      if (keywords.some(kw => deptName.includes(kw))) return ministry;
    }
    const mMatch = deptName.match(/กระทรวง[^\s]+/);
    if (mMatch) return mMatch[0];
    return 'หน่วยงานอิสระ / อื่นๆ';
  };

  const majorDepts = [];
  const smallDeptNames = [];
  let smallDeptsCount = 0;

  Array.from(merged.entries())
    .sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0], 'th'))
    .forEach(([name, count]) => {
      const minGroup = getMinistryGroup(name);
      if (count <= 5 && minGroup === 'หน่วยงานอิสระ / อื่นๆ') {
        smallDeptNames.push(name);
        smallDeptsCount += count;
      } else if (count > 0) {
        majorDepts.push([name, count]);
      }
    });

  smallDeptsParam = smallDeptNames.join('|');

  const groupedMajor = new Map();
  majorDepts.forEach(([name, count]) => {
    const min = getMinistryGroup(name);
    if (!groupedMajor.has(min)) groupedMajor.set(min, []);
    groupedMajor.get(min).push([name, count]);
  });

  const orderedMinistries = Array.from(groupedMajor.keys()).sort((a, b) => {
    if (a === 'กระทรวงการคลัง') return -1;
    if (b === 'กระทรวงการคลัง') return 1;
    if (a === 'สำนักนายกรัฐมนตรี') return -1;
    if (b === 'สำนักนายกรัฐมนตรี') return 1;
    if (a === 'หน่วยงานอิสระ / อื่นๆ') return 1;
    if (b === 'หน่วยงานอิสระ / อื่นๆ') return -1;
    return a.localeCompare(b, 'th');
  });

  orderedMinistries.forEach(ministry => {
    const optgroup = document.createElement('optgroup');
    optgroup.label = ministry;
    groupedMajor.get(ministry).forEach(([name, count]) => {
      const option = document.createElement('option');
      option.value = name;
      option.textContent = `${name} (${count.toLocaleString()})`;
      optgroup.appendChild(option);
    });
    select.appendChild(optgroup);
  });

  if (smallDeptsCount > 0) {
    const smallOthersOption = document.createElement('option');
    smallOthersOption.value = '__SMALL_OTHERS__';
    smallOthersOption.textContent = `อื่นๆ (${smallDeptsCount.toLocaleString()})`;
    select.appendChild(smallOthersOption);
  }

  if (othersDepartmentCount > 0) {
    const unspecifiedOption = document.createElement('option');
    unspecifiedOption.value = '__UNSPECIFIED__';
    unspecifiedOption.textContent = `ไม่ระบุ (${othersDepartmentCount.toLocaleString()})`;
    select.appendChild(unspecifiedOption);
  }

  select.value = Array.from(select.options).some(o => o.value === currentDept) ? currentDept : 'all';

  if (typeof initDeptCascade === 'function') {
    initDeptCascade(merged);
  }
}

const DEPT_DIVISION_MAP = {
  'สำนักงานปลัดกระทรวงการคลัง': [
    'ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร',
    'สำนักบริหารทรัพยากรบุคคล',
    'สำนักบริหารกลาง',
    'สำนักนโยบายและยุทธศาสตร์',
    'สำนักตรวจสอบและประเมินผล',
    'กลุ่มกฎหมาย',
    'กลุ่มตรวจสอบภายใน',
    'กลุ่มพัฒนาระบบบริหาร',
    'กลุ่มสารนิเทศการคลัง',
    'ศูนย์ปฏิบัติการต่อต้านการทุจริต',
    'ส่วนตรวจสอบภายในระดับกระทรวง',
    'กลุ่มพัฒนาบุคคล สป. กค.',
    'สตก.'
  ]
};

let deptCascadeBound = false;
let cascadeMinGroups = new Map();
function initDeptCascade(mergedMap) {
  const wrapper = document.getElementById('dept-cascade-wrapper');
  const btn = document.getElementById('dept-cascade-btn');
  const panel = document.getElementById('dept-cascade-panel');
  const labelEl = document.getElementById('dept-cascade-label');
  const resetBtn = document.getElementById('dept-cascade-reset');
  const minSel = document.getElementById('cascade-ministry-select');
  const deptWrap = document.getElementById('cascade-dept-wrap');
  const deptSel = document.getElementById('cascade-dept-select');
  const divWrap = document.getElementById('cascade-div-wrap');
  const divSel = document.getElementById('cascade-div-select');
  const hiddenSelect = document.getElementById('dept-filter');
  if (!wrapper || !btn || !panel || !minSel || !deptSel || !divSel || !hiddenSelect) return;

  const allDivisions = new Set(Object.values(DEPT_DIVISION_MAP).flat());
  const minGroups = new Map();
  Array.from(hiddenSelect.querySelectorAll('optgroup')).forEach(og => {
    const mName = og.label;
    const opts = Array.from(og.querySelectorAll('option')).map(o => ({
      value: o.value,
      text: o.textContent
    }));
    if (opts.length > 0) minGroups.set(mName, opts);
  });

  cascadeMinGroups = minGroups;

  const prevMin = minSel.value;
  minSel.innerHTML = '<option value="">-- เลือกกระทรวง --</option>';
  Array.from(minGroups.keys()).forEach(m => {
    const opt = document.createElement('option');
    opt.value = m;
    opt.textContent = m;
    minSel.appendChild(opt);
  });
  const unspecOpt = Array.from(hiddenSelect.options).find(o => o.value === '__UNSPECIFIED__');
  if (unspecOpt) {
    const opt = document.createElement('option');
    opt.value = '__UNSPECIFIED__';
    opt.textContent = unspecOpt.textContent;
    minSel.appendChild(opt);
  }
  const smallOpt = Array.from(hiddenSelect.options).find(o => o.value === '__SMALL_OTHERS__');
  if (smallOpt) {
    const opt = document.createElement('option');
    opt.value = '__SMALL_OTHERS__';
    opt.textContent = smallOpt.textContent;
    minSel.appendChild(opt);
  }
  if (prevMin && (minGroups.has(prevMin) || prevMin === '__UNSPECIFIED__' || prevMin === '__SMALL_OTHERS__')) minSel.value = prevMin;

  const applySelection = (val, displayText) => {
    currentDept = val || 'all';
    hiddenSelect.value = Array.from(hiddenSelect.options).some(o => o.value === currentDept) ? currentDept : 'all';
    if (labelEl) labelEl.textContent = displayText || 'ทุกหน่วยงาน';
    currentPage = 1;
    loadDocuments(1);
  };

  if (!deptCascadeBound) {
    deptCascadeBound = true;
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      panel.classList.toggle('hidden');
    });
    document.addEventListener('click', (e) => {
      if (!wrapper.contains(e.target)) panel.classList.add('hidden');
    });
    resetBtn?.addEventListener('click', () => {
      minSel.value = '';
      deptWrap.classList.add('hidden');
      divWrap.classList.add('hidden');
      applySelection('all', 'ทุกหน่วยงาน');
      panel.classList.add('hidden');
    });
    minSel.addEventListener('change', () => {
      const m = minSel.value;
      divWrap.classList.add('hidden');
      divSel.innerHTML = '<option value="">-- ทั้งหมดในกรมนี้ --</option>';
      if (!m) {
        deptWrap.classList.add('hidden');
        applySelection('all', 'ทุกหน่วยงาน');
        return;
      }
      if (m === '__UNSPECIFIED__' || m === '__SMALL_OTHERS__') {
        deptWrap.classList.add('hidden');
        const lbl = m === '__UNSPECIFIED__' ? 'ไม่ระบุ' : 'อื่นๆ';
        applySelection(m, lbl);
        panel.classList.add('hidden');
        return;
      }
      const opts = (cascadeMinGroups.get(m) || []).filter(o => !allDivisions.has(o.value));
      deptSel.innerHTML = '<option value="">-- เลือกกรม / หน่วยงาน --</option>';
      opts.forEach(o => {
        const opt = document.createElement('option');
        opt.value = o.value;
        opt.textContent = o.text;
        deptSel.appendChild(opt);
      });
      deptWrap.classList.remove('hidden');
    });
    deptSel.addEventListener('change', () => {
      const d = deptSel.value;
      if (!d) {
        divWrap.classList.add('hidden');
        return;
      }
      const divs = (DEPT_DIVISION_MAP[d] || []).filter(dv => mergedMap.has(dv));
      if (divs.length > 0) {
        divSel.innerHTML = '<option value="">-- ทั้งหมดในกรมนี้ --</option>';
        divs.forEach(dv => {
          const cnt = mergedMap.get(dv) || 0;
          const opt = document.createElement('option');
          opt.value = dv;
          opt.textContent = `${dv} (${cnt.toLocaleString()})`;
          divSel.appendChild(opt);
        });
        divWrap.classList.remove('hidden');
      } else {
        divWrap.classList.add('hidden');
      }
      applySelection(d, d);
    });
    divSel.addEventListener('change', () => {
      const dv = divSel.value;
      if (dv) {
        applySelection(dv, dv);
        panel.classList.add('hidden');
      } else if (deptSel.value) {
        applySelection(deptSel.value, deptSel.value);
      }
    });
  }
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

function getUrgencyBadge(urgency, showNormal = false) {
  if (urgency === 'ด่วนที่สุด') {
    return `<span class="badge-urgent-highest px-2 py-0.5 rounded-full text-[11px] font-bold inline-flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-[#991b1b] text-[10px]"></i> ด่วนที่สุด</span>`;
  } else if (urgency === 'ด่วนมาก') {
    return `<span class="badge-urgent-high px-2 py-0.5 rounded-full text-[11px] font-bold inline-flex items-center gap-1"><i class="fa-solid fa-triangle-exclamation text-[#9a3412] text-[10px]"></i> ด่วนมาก</span>`;
  } else if (urgency === 'ด่วน') {
    return `<span class="badge-urgent-medium px-2 py-0.5 rounded-full text-[11px] font-semibold inline-flex items-center gap-1"><i class="fa-regular fa-clock text-[#854d0e] text-[10px]"></i> ด่วน</span>`;
  }
  return showNormal ? `<span class="badge-normal px-2.5 py-0.5 rounded-full text-[11px] font-medium">ปกติ</span>` : '';
}

function getCategoryBadge(cat, boxed = false) {
  if (!cat) return '';
  let dotCls = 'bg-slate-400';
  if (cat.includes('คำสั่ง') || cat.includes('ประกาศ') || cat.includes('มอบหมาย') || cat.includes('กฏหมาย') || cat.includes('กฎหมาย')) {
    dotCls = 'bg-[#2554a3]';
  } else if (cat.includes('ระเบียบ') || cat.includes('มติคณะรัฐมนตรี') || cat.includes('กฎกระทรวง')) {
    dotCls = 'bg-sky-500';
  } else if (cat.includes('แต่งตั้ง') || cat.includes('เลื่อนตำแหน่ง') || cat.includes('บรรจุ')) {
    dotCls = 'bg-amber-500';
  } else if (cat.includes('ฝึกอบรม') || cat.includes('สัมมนา')) {
    dotCls = 'bg-indigo-400';
  } else if (cat.includes('ข่าว') || cat.includes('แถลงข่าว')) {
    dotCls = 'bg-emerald-500';
  }
  if (boxed) {
    return `<span class="inline-flex items-center gap-1.5 text-xs text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg font-medium"><span class="w-1.5 h-1.5 rounded-full ${dotCls} flex-shrink-0"></span><span>${cat}</span></span>`;
  }
  return `<span class="inline-flex items-center gap-1.5 text-xs text-slate-500 font-medium"><span class="w-1.5 h-1.5 rounded-full ${dotCls} flex-shrink-0"></span><span>${cat}</span></span>`;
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
          ${doc.doc_no_display || doc.doc_no}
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
          ` : (doc.doc_type === 'file' || doc.doc_type === 'both') ? `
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
  let html = `<div class="space-y-3.5">`;

  items.forEach(doc => {
    const isStarred = starredIds.has(doc.id);
    const urgencyBadge = getUrgencyBadge(doc.urgency, false);
    const categoryBadge = getCategoryBadge(doc.category, false);
    const dateParts = doc.date_th ? doc.date_th.trim().split(/\s+/) : [];
    const dayNum = dateParts[0] || '-';
    const monthShort = dateParts.length >= 2 ? dateParts[1] : '';
    const year = dateParts[2] || '';
    const hasDocNo = Boolean(doc.doc_no_display && doc.doc_no_display !== '-');

    html += `
      <div class="doc-card-modern rounded-xl p-4 sm:px-6 sm:py-4.5 flex flex-col sm:flex-row items-stretch sm:items-stretch justify-between gap-4 sm:gap-6 cursor-pointer group" onclick="openDocModal(${doc.id})">

        <div class="flex items-stretch gap-4 sm:gap-5 flex-1 min-w-0">

          <!-- Formal Official Date Box (Deep Slate-Royal Navy Strip + Crisp White Body) -->
          <div class="flex-shrink-0 flex flex-col w-16 sm:w-[72px] min-h-[76px] rounded-lg overflow-hidden border border-slate-300/90 bg-white text-center shadow-2xs self-stretch">
            <div class="bg-[#1e3b70] text-white border-b border-[#162d57] text-[11px] font-mono font-bold py-1 tracking-wide leading-none">${year || 'พ.ศ.'}</div>
            <div class="py-2 px-1.5 flex flex-col items-center justify-center flex-1">
              <span class="text-lg sm:text-xl font-bold text-[#1e3b70] font-en leading-none">${dayNum}</span>
              ${monthShort ? `<span class="text-xs font-medium text-slate-500 mt-1 leading-none">${monthShort}</span>` : ''}
            </div>
          </div>

          <div class="flex-1 min-w-0 flex flex-col justify-center">
            <!-- Line 1: Calm Minimal Header Strip (Doc No + Optional Urgent/Pinned) -->
            ${(hasDocNo || urgencyBadge || (!IS_VAYUPAK_PORTAL && doc.is_pinned) || (doc.period && String(doc.period).trim() && String(doc.period).trim() !== '-')) ? `
              <div class="flex items-center gap-2.5 flex-wrap mb-1.5">
                ${hasDocNo ? `
                  <span onclick="copyDocNo('${doc.doc_no_display.replace(/'/g, "\\'")}', event)" title="คลิกเพื่อคัดลอกเลขที่หนังสือ" class="inline-flex items-center gap-1.5 text-xs font-mono text-[#075985] bg-[#e0f2fe] hover:bg-[#bae6fd] border border-[#bae6fd] hover:border-[#7dd3fc] px-2.5 py-0.5 rounded-md transition font-semibold">
                    <span>${doc.doc_no_display}</span>
                    <i class="fa-regular fa-copy text-[10px] text-[#0284c7] group-hover:text-[#075985] transition"></i>
                  </span>
                ` : ''}
                ${urgencyBadge}
                ${(!IS_VAYUPAK_PORTAL && doc.is_pinned) ? `<span class="inline-flex items-center gap-1 text-[11px] text-[#9e7420] font-semibold" title="ปักหมุด"><i class="fa-solid fa-thumbtack text-[10px] text-[#c5983b]"></i><span>ปักหมุด</span></span>` : ''}
                ${(doc.period && String(doc.period).trim() && String(doc.period).trim() !== '-') ? `
                  <span class="inline-flex items-center gap-1.5 text-[11px] text-[#991b1b] bg-red-50/70 px-2 py-0.5 rounded-md font-medium" title="กำหนดการ / ระยะเวลากิจกรรม">
                    <i class="fa-regular fa-calendar-days text-[10.5px] text-[#b91c1c]"></i>
                    <span>กำหนดการ: <strong>${doc.period}</strong></span>
                  </span>
                ` : ''}
              </div>
            ` : ''}

            <!-- Line 2: Clear Document Title -->
            <h3 class="text-[15px] sm:text-[16px] font-bold text-slate-800 group-hover:text-[#153c7d] transition font-doc leading-relaxed">
              ${doc.title}
            </h3>

            <!-- Line 3: Calm Metadata Line (Department • Category • Stats) -->
            <div class="flex items-center gap-2.5 mt-2 text-xs text-slate-500 flex-wrap">
              <span class="inline-flex items-center gap-1.5 text-slate-600 font-medium">
                <i class="fa-regular fa-building text-slate-400 text-[11px]"></i>
                <span>${doc.department || '-'}</span>
              </span>
              ${categoryBadge ? `<span class="text-slate-300">•</span>${categoryBadge}` : ''}
              <span class="text-slate-300">•</span>
              <span class="text-slate-500">${doc.file_size || 'PDF'}</span>
              <span class="text-slate-300 hidden sm:inline">•</span>
              <span class="text-slate-500 hidden sm:inline-flex items-center gap-1">
                <i class="fa-regular fa-eye text-[11px] text-slate-400"></i>${doc.views || 0}
              </span>
              <span class="text-slate-300 hidden sm:inline">•</span>
              <span class="text-slate-500 hidden sm:inline-flex items-center gap-1">
                <i class="fa-solid fa-download text-[10px] text-slate-400"></i>${doc.downloads || 0}
              </span>
            </div>
          </div>
        </div>

        <div class="flex flex-col items-end justify-center gap-1.5 self-end sm:self-center flex-shrink-0 pt-2.5 sm:pt-0 border-t sm:border-t-0 border-slate-100 w-full sm:w-auto" onclick="event.stopPropagation()">
          <div class="flex items-center gap-2 justify-end">
            <button onclick="openAiSummaryModal(${doc.id}, event)" title="อ่านสรุปใจความสำคัญจากเอกสาร (AI / OCR)" class="px-3.5 py-1.5 text-xs text-white bg-gradient-to-r from-cyan-500 via-sky-500 to-indigo-600 hover:from-cyan-600 hover:via-sky-600 hover:to-indigo-700 font-semibold rounded-lg transition shadow-md shadow-sky-500/35 ring-1 ring-sky-400/50 flex items-center gap-1.5 whitespace-nowrap">
              <i class="fa-solid fa-wand-magic-sparkles text-amber-300 text-[11px]"></i>
              <span>AI สรุป</span>
            </button>

            ${doc.doc_type === 'link' && isValidUrl(doc.link_url) ? `
              <a href="${doc.link_url}" target="_blank" rel="noopener noreferrer" class="px-4 py-1.5 text-xs bg-[#1a4999] hover:bg-[#13397a] text-white font-semibold rounded-lg transition flex items-center gap-1.5 shadow-2xs whitespace-nowrap" title="เปิดลิงก์ภายนอก">
                <i class="fa-solid fa-arrow-up-right-from-square text-blue-100 text-[11px]"></i>
                <span>เปิดลิงก์</span>
              </a>
            ` : (doc.doc_type === 'file' || doc.doc_type === 'both') ? `
              ${doc.doc_type === 'both' && isValidUrl(doc.link_url) ? `
                <a href="${doc.link_url}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 text-xs bg-slate-50/80 hover:bg-[#f0f5fc] text-slate-700 hover:text-[#153c7d] font-semibold rounded-lg transition border border-slate-200 hover:border-[#c5d6f0] flex items-center gap-1.5 whitespace-nowrap" title="เปิดลิงก์ภายนอก">
                  <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                  <span>เปิดลิงก์</span>
                </a>
              ` : ''}
              <button onclick="downloadDoc(${doc.id}, event)" class="px-4 py-1.5 text-xs bg-[#1a4999] hover:bg-[#13397a] text-white font-semibold rounded-lg transition flex items-center gap-1.5 shadow-2xs whitespace-nowrap" title="ดาวน์โหลดไฟล์">
                <i class="fa-solid fa-file-pdf text-blue-100"></i>
                <span>ดาวน์โหลด</span>
              </button>
            ` : `
              <button disabled class="px-4 py-1.5 text-xs bg-slate-100 text-slate-400 font-medium rounded-lg flex items-center gap-1.5 whitespace-nowrap" title="ลิงก์ไม่ถูกต้อง">
                <i class="fa-solid fa-arrow-up-right-from-square text-slate-400"></i>
                <span class="text-slate-400">ลิงก์ไม่ถูกต้อง</span>
              </button>
            `}
          </div>
          ${doc.uploader_name ? `
            <div class="text-[11px] text-slate-400 flex items-center gap-1.5" title="ผู้อัปโหลดเอกสาร">
              <i class="fa-regular fa-user text-slate-300 text-[10px]"></i>
              <span>${doc.uploader_name}</span>
            </div>
          ` : `<div class="hidden sm:block h-[16.5px]"></div>`}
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
            ${(doc.doc_no_display && doc.doc_no_display !== '-') ? `
              <span onclick="copyDocNo('${doc.doc_no_display.replace(/'/g, "\\'")}', event)" title="คลิกเพื่อคัดลอกเลขที่หนังสือ" class="inline-flex items-center gap-1.5 text-[11px] font-mono text-[#075985] bg-[#e0f2fe] hover:bg-[#bae6fd] border border-[#bae6fd] hover:border-[#7dd3fc] px-2 py-0.5 rounded-md transition font-semibold">
                <span>${doc.doc_no_display}</span>
                <i class="fa-regular fa-copy text-[10px] text-[#0284c7]"></i>
              </span>
            ` : '<span></span>'}
            <button onclick="toggleStar(${doc.id}, event)" class="star-btn ${isStarred ? 'starred' : 'text-slate-300 hover:text-amber-400'} text-base">
              <i class="${isStarred ? 'fa-solid' : 'fa-regular'} fa-star"></i>
            </button>
          </div>

          <div class="flex items-center gap-1.5 flex-wrap mb-2.5">
            ${urgencyBadge}
            ${categoryBadge}
            ${doc.period ? `
              <span class="text-[10.5px] text-red-700 bg-red-50 border border-red-300 px-2 py-0.5 rounded-lg flex items-center gap-1 font-medium shadow-2xs" title="กำหนดการ / ระยะเวลากิจกรรม">
                <i class="fa-regular fa-calendar-days text-red-600"></i> กำหนดการ: ${doc.period}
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
          ` : (doc.doc_type === 'file' || doc.doc_type === 'both') ? `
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
    <div class="flex items-center justify-between flex-wrap gap-4 pt-4 border-t border-slate-300">
      <div class="text-xs text-slate-600">
        แสดงหน้า <span class="font-bold text-[#153c7d]">${currentPage}</span> จากทั้งหมด <span class="font-bold text-[#153c7d]">${totalPages}</span> หน้า
      </div>
      <div class="flex items-center gap-1.5">
        <button onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''} class="px-3 py-1.5 text-xs font-semibold rounded-md border border-slate-300 bg-white ${currentPage === 1 ? 'opacity-35 cursor-not-allowed' : 'hover:border-[#1a4999] hover:text-[#153c7d] text-slate-700 transition'} flex items-center gap-1">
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
    html += `<button onclick="goToPage(1)" class="w-8 h-8 text-xs font-medium rounded-md border border-slate-300 bg-white hover:border-[#1a4999] hover:text-[#153c7d] text-slate-700 transition">1</button>`;
    if (startPage > 2) html += `<span class="px-1 text-slate-400 text-xs">...</span>`;
  }

  for (let i = startPage; i <= endPage; i++) {
    if (i === currentPage) {
      html += `<button class="w-8 h-8 text-xs font-bold rounded-md bg-[#1a4999] text-white border border-[#1a4999] shadow-2xs">${i}</button>`;
    } else {
      html += `<button onclick="goToPage(${i})" class="w-8 h-8 text-xs font-medium rounded-md border border-slate-300 bg-white hover:border-[#1a4999] hover:text-[#153c7d] text-slate-700 transition">${i}</button>`;
    }
  }

  if (endPage < totalPages) {
    if (endPage < totalPages - 1) html += `<span class="px-1 text-slate-400 text-xs">...</span>`;
    html += `<button onclick="goToPage(${totalPages})" class="w-8 h-8 text-xs font-medium rounded-md border border-slate-300 bg-white hover:border-[#1a4999] hover:text-[#153c7d] text-slate-700 transition">${totalPages}</button>`;
  }

  html += `
        <button onclick="goToPage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''} class="px-3 py-1.5 text-xs font-semibold rounded-md border border-slate-300 bg-white ${currentPage === totalPages ? 'opacity-35 cursor-not-allowed' : 'hover:border-[#1a4999] hover:text-[#153c7d] text-slate-700 transition'} flex items-center gap-1">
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
  const subCategoryFilter = document.getElementById('subcategory-filter');
  if (subCategoryFilter) {
    subCategoryFilter.addEventListener('change', (e) => {
      currentSubCategory = e.target.value;
      currentPage = 1;
      renderCircularSubTabs();
      updateActiveCategoryLabel();
      loadDocuments();
    });
  }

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

  const dateFilter = document.getElementById('date-filter');
  const clearDateBtn = document.getElementById('clear-date-filter');
  if (dateFilter) {
    dateFilter.addEventListener('change', (e) => {
      currentDate = e.target.value || '';
      currentPage = 1;
      if (clearDateBtn) {
        if (currentDate) clearDateBtn.classList.remove('hidden');
        else clearDateBtn.classList.add('hidden');
      }
      loadDocuments();
    });
  }
  if (clearDateBtn) {
    clearDateBtn.addEventListener('click', () => {
      currentDate = '';
      currentPage = 1;
      if (dateFilter) dateFilter.value = '';
      clearDateBtn.classList.add('hidden');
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
function copyTextToClipboard(text) {
  const str = String(text || '');
  if (navigator.clipboard && navigator.clipboard.writeText) {
    return navigator.clipboard.writeText(str).catch(() => {});
  }
  const ta = document.createElement('textarea');
  ta.value = str;
  ta.style.position = 'fixed';
  ta.style.opacity = '0';
  document.body.appendChild(ta);
  ta.select();
  try { document.execCommand('copy'); } catch (e) {}
  document.body.removeChild(ta);
  return Promise.resolve();
}

function copyDocNo(docNo, event) {
  if (event) event.stopPropagation();
  copyTextToClipboard(docNo);
  showToast(`คัดลอกเลขที่: ${docNo} แล้ว`);
}

// Filter reset
function resetFilters() {
  currentCategory = 'all';
  currentSubCategory = 'all';
  currentSearch = '';
  currentDept = 'all';
  currentUrgency = 'all';
  currentDate = '';
  currentSort = 'date-desc';
  currentPage = 1;
  showStarredOnly = false;

  renderCategoryTabs();
  renderSubCategoryFilter();
  updateActiveCategoryLabel();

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

  const dateFilter = document.getElementById('date-filter');
  if (dateFilter) dateFilter.value = '';
  const clearDateBtn = document.getElementById('clear-date-filter');
  if (clearDateBtn) clearDateBtn.classList.add('hidden');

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

async function openDocModal(id) {
  let doc = allDocuments.find(d => d.id === id);
  if (!doc) {
    try {
      const res = await fetch(`${API_BASE_URL}/documents/${id}`);
      if (res.ok) {
        const json = await res.json();
        if (json.success && json.data) {
          doc = mapDocumentFromApi(json.data);
          allDocuments.push(doc);
        }
      }
    } catch (err) {
      console.error('openDocModal fetch error:', err.message);
    }
  }
  if (!doc) {
    showToast('ไม่พบหนังสือเวียนที่ระบุ');
    return;
  }

  // Increment view count via API and update local UI immediately
  doc.views = Number(doc.views || 0) + 1;
  render();
  fetch(`${API_BASE_URL}/documents/${id}/metrics`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ metric: 'view' })
  }).catch(err => console.error('metrics error:', err.message));

  document.getElementById('modal-doc-no').textContent = doc.doc_no_display || doc.doc_no;
  document.getElementById('modal-date').textContent = doc.date_th || '-';
  document.getElementById('modal-dept').textContent = doc.department || '-';
  const uploaderBadge = document.getElementById('modal-uploader-badge');
  const uploaderText = document.getElementById('modal-uploader');
  if (uploaderBadge && uploaderText) {
    if (doc.uploader_name) {
      uploaderText.textContent = `ผู้อัปโหลด: ${doc.uploader_name}`;
      uploaderBadge.classList.remove('hidden');
    } else {
      uploaderBadge.classList.add('hidden');
    }
  }
  document.getElementById('modal-title').textContent = doc.title;
  const descEl = document.getElementById('modal-desc');
  if (descEl) {
    if (doc.description && doc.description.trim()) {
      descEl.textContent = doc.description.trim();
    } else {
      descEl.textContent = 'กำลังตรวจสอบสาระสำคัญจากเอกสาร...';
      fetch(`${API_BASE_URL}/documents/${id}`)
        .then(r => r.ok ? r.json() : null)
        .then(json => {
          const fetchedDesc = json?.data?.description || json?.data?.text || '';
          if (fetchedDesc && fetchedDesc.trim()) {
            doc.description = fetchedDesc.trim();
            if (document.getElementById('modal-title')?.textContent === doc.title) {
              descEl.textContent = doc.description;
            }
          } else if (document.getElementById('modal-title')?.textContent === doc.title) {
            descEl.textContent = 'ไม่มีรายละเอียดเพิ่มเติม';
          }
        })
        .catch(() => {
          if (document.getElementById('modal-title')?.textContent === doc.title) {
            descEl.textContent = 'ไม่มีรายละเอียดเพิ่มเติม';
          }
        });
    }
  }
  document.getElementById('modal-category-badge').innerHTML = getCategoryBadge(doc.category, true);
  document.getElementById('modal-urgency-badge').innerHTML = getUrgencyBadge(doc.urgency, true);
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
  const previewBtn = document.getElementById('modal-preview-btn');
  const downloadBtn = document.getElementById('modal-download-btn');
  let modalSecondaryLinkBtn = document.getElementById('modal-secondary-link-btn');

  if (previewBtn) {
    if (doc.doc_type === 'file' || doc.doc_type === 'both') {
      previewBtn.classList.remove('hidden');
      previewBtn.onclick = (e) => {
        e.stopPropagation();
        previewDocInline(doc.id, doc.title, doc.file_name);
      };
    } else {
      previewBtn.classList.add('hidden');
      previewBtn.onclick = null;
    }
  }

  if (downloadBtn) {
    if (doc.doc_type === 'link' && isValidUrl(doc.link_url)) {
      downloadBtn.innerHTML = '<i class="fa-solid fa-arrow-up-right-from-square"></i> เปิดลิงก์ภายนอก';
      downloadBtn.className = 'px-4 py-2.5 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      downloadBtn.onclick = () => window.open(doc.link_url, '_blank');
      downloadBtn.disabled = false;
      if (modalSecondaryLinkBtn) modalSecondaryLinkBtn.remove();
    } else if (doc.doc_type === 'file' || doc.doc_type === 'both') {
      downloadBtn.innerHTML = '<i class="fa-solid fa-file-pdf"></i> ดาวน์โหลดไฟล์';
      downloadBtn.className = 'px-4 py-2.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      downloadBtn.onclick = (e) => { e.stopPropagation(); downloadDoc(doc.id, e); };
      downloadBtn.disabled = false;
      if (doc.doc_type === 'both' && isValidUrl(doc.link_url)) {
        if (!modalSecondaryLinkBtn && downloadBtn.parentElement) {
          modalSecondaryLinkBtn = document.createElement('a');
          modalSecondaryLinkBtn.id = 'modal-secondary-link-btn';
          modalSecondaryLinkBtn.target = '_blank';
          modalSecondaryLinkBtn.rel = 'noopener noreferrer';
          modalSecondaryLinkBtn.className = 'px-4 py-2.5 bg-sky-50 hover:bg-sky-600 text-sky-700 hover:text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap border border-sky-200';
          modalSecondaryLinkBtn.innerHTML = '<i class="fa-solid fa-arrow-up-right-from-square"></i> เปิดลิงก์';
          downloadBtn.parentElement.appendChild(modalSecondaryLinkBtn);
        }
        if (modalSecondaryLinkBtn) modalSecondaryLinkBtn.href = doc.link_url;
      } else if (modalSecondaryLinkBtn) {
        modalSecondaryLinkBtn.remove();
      }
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
      const shareUrl = new URL(window.location.href);
      shareUrl.searchParams.set('doc', doc.id);
      const urlStr = shareUrl.toString();
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(urlStr).catch(() => {});
      } else {
        const ta = document.createElement('textarea');
        ta.value = urlStr;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
      }
      showToast('คัดลอกลิงก์หนังสือเวียนแล้ว');
    };
  }

  const modal = document.getElementById('document-detail-modal');
  if (modal) modal.classList.remove('hidden');
}

// Close modals
function closeAllModals() {
  document.querySelectorAll('.modal-instance').forEach(m => m.classList.add('hidden'));
  closePdfPreviewModal();
}

async function previewDocInline(id, title = '', fileName = '') {
  const modal = document.getElementById('pdf-preview-modal');
  const iframe = document.getElementById('pdf-preview-iframe');
  const titleEl = document.getElementById('pdf-preview-title');
  const newTabLink = document.getElementById('pdf-preview-newtab');
  if (!modal || !iframe) return;

  const previewUrl = `${API_BASE_URL}/documents/${id}/download?inline=1`;
  if (titleEl) titleEl.textContent = title || fileName || 'ตัวอย่างเอกสาร';
  if (newTabLink) {
    newTabLink.onclick = (e) => {
      e.preventDefault();
      downloadDoc(id, e);
    };
  }
  modal.classList.remove('hidden');

  if (typeof window.pdfjsLib !== 'undefined') {
    window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    iframe.classList.add('hidden');
    iframe.src = 'about:blank';

    let container = document.getElementById('pdf-js-canvas-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'pdf-js-canvas-container';
      container.className = 'w-full max-h-[80vh] overflow-y-auto bg-slate-200/80 p-3 sm:p-5 space-y-4 flex flex-col items-center';
      iframe.parentNode.appendChild(container);
    }
    container.classList.remove('hidden');
    container.innerHTML = '<div class="py-16 text-slate-600 text-sm font-medium flex items-center gap-2"><i class="fa-solid fa-spinner fa-spin text-[#153c7d]"></i><span>กำลังโหลดเอกสาร...</span></div>';

    try {
      const res = await fetch(previewUrl);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const buf = await res.arrayBuffer();
      const pdf = await window.pdfjsLib.getDocument({ data: buf }).promise;
      container.innerHTML = '';

      const targetWidth = Math.min((container.clientWidth || 800) - 32, 900);
      for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
        const page = await pdf.getPage(pageNum);
        const baseViewport = page.getViewport({ scale: 1 });
        const scale = Math.max(1, targetWidth / baseViewport.width);
        const viewport = page.getViewport({ scale });

        const canvas = document.createElement('canvas');
        canvas.className = 'bg-white shadow-md rounded max-w-full h-auto shrink-0';
        canvas.width = viewport.width;
        canvas.height = viewport.height;
        container.appendChild(canvas);

        await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
      }
      return;
    } catch (err) {
      console.error('PDF.js preview error, falling back to iframe:', err);
      container.classList.add('hidden');
    }
  }

  iframe.classList.remove('hidden');
  iframe.src = `${previewUrl}#toolbar=0&navpanes=0`;
}

function closePdfPreviewModal() {
  const modal = document.getElementById('pdf-preview-modal');
  const iframe = document.getElementById('pdf-preview-iframe');
  const container = document.getElementById('pdf-js-canvas-container');
  if (iframe) iframe.src = 'about:blank';
  if (container) {
    container.innerHTML = '';
    container.classList.add('hidden');
  }
  if (modal) modal.classList.add('hidden');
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
      doc.downloads = Number(doc.downloads || 0) + 1;
      const modalDownloadsEl = document.getElementById('modal-downloads');
      if (modalDownloadsEl && typeof currentModalDocId !== 'undefined' && currentModalDocId === doc.id) {
        modalDownloadsEl.textContent = doc.downloads;
      }
      fetch(`${API_BASE_URL}/documents/${id}/metrics`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ metric: 'download' })
      }).catch(err => console.error('metrics error:', err.message));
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
      const utf8Match = contentDisposition.match(/filename\*=UTF-8''([^;\n]+)/i);
      if (utf8Match && utf8Match[1]) {
        try {
          filename = decodeURIComponent(utf8Match[1].trim());
        } catch (e) {
          filename = utf8Match[1].trim();
        }
      } else {
        const match = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
        if (match) filename = match[1].replace(/['"]/g, '');
      }
    }
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);

    doc.downloads = Number(doc.downloads || 0) + 1;
    const modalDownloadsEl = document.getElementById('modal-downloads');
    if (modalDownloadsEl && typeof currentModalDocId !== 'undefined' && currentModalDocId === doc.id) {
      modalDownloadsEl.textContent = doc.downloads;
    }
    render();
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

window.closeAiSummaryModal = function () {
  const modal = document.getElementById('ai-ocr-summary-modal');
  if (modal) modal.classList.add('hidden');
};

window.openAiSummaryModal = function (docId, event) {
  if (event) event.stopPropagation();
  const list = (typeof allDocs !== 'undefined' && Array.isArray(allDocs)) ? allDocs : [];
  const doc = list.find(d => Number(d.id) === Number(docId));

  let modal = document.getElementById('ai-ocr-summary-modal');
  if (!modal) {
    modal = document.createElement('div');
    modal.id = 'ai-ocr-summary-modal';
    modal.className = 'hidden fixed inset-0 z-[9999] overflow-y-auto';
    modal.innerHTML = `
      <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeAiSummaryModal()"></div>
      <div class="relative z-10 flex min-h-full items-center justify-center p-4 pointer-events-none">
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden pointer-events-auto">
          <div class="px-5 py-3.5 bg-gradient-to-r from-[#153c7d] to-indigo-700 text-white flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
              <i class="fa-solid fa-wand-magic-sparkles text-amber-300 text-sm flex-shrink-0"></i>
              <h3 class="font-bold text-sm font-doc truncate">สรุปใจความสำคัญด้วย AI</h3>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
              <button type="button" id="ai-ocr-copy-btn" class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-white text-[11px] font-semibold transition flex items-center gap-1">
                <i class="fa-regular fa-copy"></i>
                <span>คัดลอก</span>
              </button>
              <button type="button" onclick="closeAiSummaryModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                <i class="fa-solid fa-xmark text-base"></i>
              </button>
            </div>
          </div>
          <div class="p-5">
            <div id="ai-ocr-modal-summary" class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line max-h-80 overflow-y-auto pr-1"></div>
          </div>
          <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end">
            <button type="button" onclick="closeAiSummaryModal()" class="px-5 py-1.5 rounded-xl bg-[#153c7d] hover:bg-[#102d5e] text-white text-xs font-semibold transition">
              ปิด
            </button>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(modal);
  }

  const summaryEl = document.getElementById('ai-ocr-modal-summary');
  const copyBtn = document.getElementById('ai-ocr-copy-btn');

  const summaryText = ((doc && (doc.description || doc.summary)) || '').trim();
  if (summaryEl) {
    if (summaryText) {
      summaryEl.textContent = summaryText;
      summaryEl.classList.remove('text-slate-400', 'italic');
    } else {
      summaryEl.textContent = 'กำลังโหลดข้อมูลสรุปจากเอกสาร...';
      summaryEl.classList.add('text-slate-400', 'italic');
      fetch(`${API_BASE_URL}/documents/${docId}`)
        .then(r => (r.ok ? r.json() : null))
        .then(json => {
          const fetched = (json?.data?.description || json?.data?.summary || json?.data?.text || '').trim();
          if (fetched) {
            if (doc) doc.description = fetched;
            summaryEl.textContent = fetched;
            summaryEl.classList.remove('text-slate-400', 'italic');
          } else {
            summaryEl.textContent = 'ยังไม่มีข้อมูลสรุปจากการอ่านเอกสาร (OCR) สำหรับรายการนี้';
          }
        })
        .catch(() => {
          summaryEl.textContent = 'ยังไม่มีข้อมูลสรุปจากการอ่านเอกสาร (OCR) สำหรับรายการนี้';
        });
    }
  }

  if (copyBtn) {
    copyBtn.onclick = () => {
      const currentText = (summaryEl?.textContent || '').trim();
      if (!currentText || currentText.startsWith('กำลังโหลด') || currentText.startsWith('ยังไม่มีข้อมูล')) return;
      copyTextToClipboard(currentText).then(() => {
        if (typeof showToast === 'function') showToast('คัดลอกข้อความสรุปเรียบร้อยแล้ว', 'success');
      });
    };
  }

  modal.classList.remove('hidden');
};
