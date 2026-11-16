// e-Circular Portal JavaScript Application

let allDocuments = [];
let currentCategory = 'all';
let currentSearch = '';
let currentDept = 'all';
let currentUrgency = 'all';
let currentYear = 'all';
let currentSort = 'date-desc';
let currentPage = 1;
let itemsPerPage = 8;
let viewMode = 'list'; // 'list' or 'grid'
let starredIds = new Set(JSON.parse(localStorage.getItem('vayupak_starred') || '[]'));

document.addEventListener('DOMContentLoaded', async () => {
  initFontSize();
  await loadDocuments();
  setupEventListeners();
  render();
});

// Load document data
async function loadDocuments() {
  // Check if admin has created/updated documents in localStorage
  const stored = localStorage.getItem('vayupak_admin_docs');
  if (stored) {
    try {
      const parsed = JSON.parse(stored);
      if (Array.isArray(parsed) && parsed.length > 0) {
        allDocuments = parsed.filter(d => d.is_published !== false);
        return;
      }
    } catch (e) {}
  }

  try {
    const res = await fetch('assets/data/documents.json');
    if (res.ok) {
      allDocuments = await res.json();
      return;
    }
  } catch (err) {
    // If opened via file:// protocol or fetch blocked, fallback to embedded dataset
  }
  allDocuments = getFallbackData();
}

// Fallback data containing complete dataset
function getFallbackData() {
  return [
    {
      id: 1,
      doc_no: "กค 0201.2/ว 1092",
      title: "ขอความอนุเคราะห์เผยแพร่ประชาสัมพันธ์รายละเอียดการรับสมัครบุคคลผู้สมควรได้รับการแต่งตั้งเป็นกรรมการป้องกันและปราบปรามการทุจริตแห่งชาติ (แทนตำแหน่งที่ว่าง)",
      category: "แต่งตั้งคณะกรรมการ",
      date: "2026-11-04",
      date_th: "4 พ.ย. 2569",
      department: "สำนักงาน ป.ป.ช.",
      urgency: "ด่วนที่สุด",
      is_pinned: true,
      file_name: "ว1092_รับสมัครกรรมการปปช.pdf",
      file_size: "2.4 MB",
      views: 482,
      downloads: 195,
      description: "สำนักงานเลขาธิการวุฒิสภา ปฏิบัติหน้าที่สำนักงานเลขานุการคณะกรรมการสรรหากรรมการป้องกันและปราบปรามการทุจริตแห่งชาติ ขอความอนุเคราะห์ประชาสัมพันธ์การรับสมัครบุคคลผู้สมควรได้รับการแต่งตั้งเป็นกรรมการ ป.ป.ช."
    },
    {
      id: 2,
      doc_no: "กค 0205.1/ว 884",
      title: "ขอปรับราคาจำหน่ายรถยนต์ ครุภัณฑ์เก่าทุกประเภท",
      category: "ประกาศ/คำสั่ง",
      date: "2026-11-04",
      date_th: "4 พ.ย. 2569",
      department: "กองคลัง สำนักงานปลัดกระทรวงการคลัง",
      urgency: "ด่วน",
      is_pinned: true,
      file_name: "ว884_ปรับราคาจำหน่ายรถยนต์ครุภัณฑ์.pdf",
      file_size: "1.8 MB",
      views: 620,
      downloads: 312,
      description: "แนวทางปฏิบัติการจำหน่ายรถยนต์ราชการและครุภัณฑ์เก่าที่ชำรุดเสื่อมสภาพ ประจำปีงบประมาณ พ.ศ. 2570 เพื่อให้การจำหน่ายพัสดุเป็นไปด้วยความเรียบร้อยและคุ้มค่าสูงสุด"
    },
    {
      id: 3,
      doc_no: "กค 0306/ว 1420",
      title: "ขอนำส่งรายงานผลการศึกษาและข้อเสนอแนะเชิงนโยบายโครงการศึกษาการเพิ่มมูลค่าการค้าสินค้าอุตสาหกรรมไทยเชิงพาณิชย์ด้วยซอฟต์พาวเวอร์",
      category: "หนังสือเวียนทั่วไป",
      date: "2026-11-04",
      date_th: "4 พ.ย. 2569",
      department: "สำนักงานเศรษฐกิจการคลัง",
      urgency: "ปกติ",
      is_pinned: false,
      file_name: "ว1420_รายงานผลการศึกษาซอฟต์พาวเวอร์.pdf",
      file_size: "8.5 MB",
      views: 310,
      downloads: 88,
      description: "รายงานผลการศึกษาและข้อเสนอแนะเชิงนโยบายโครงการศึกษาการเพิ่มมูลค่าสินค้าและบริการอุตสาหกรรมเชิงพาณิชย์โดยใช้ Soft Power ไทย เพื่อเป็นประโยชน์แก่หน่วยงานในสังกัด"
    },
    {
      id: 4,
      doc_no: "นร 1008/ว 22",
      title: "ระบบข้าราชการผู้มีผลสัมฤทธิ์สูง (High Performance and Potential System : HiPPS) ประจำปีงบประมาณ พ.ศ. 2570",
      category: "ฝึกอบรม/สัมมนา",
      date: "2026-11-04",
      date_th: "4 พ.ย. 2569",
      department: "สำนักบริหารทรัพยากรบุคคล (สป.กค.)",
      urgency: "ด่วนมาก",
      is_pinned: true,
      file_name: "ว22_ระบบข้าราชการผู้มีผลสัมฤทธิ์สูง.pdf",
      file_size: "3.1 MB",
      views: 894,
      downloads: 441,
      description: "แนวทางการคัดเลือกและพัฒนากำลังคนคุณภาพในระบบราชการรุ่นใหม่ ภายใต้ระบบ HiPPS ประจำปีงบประมาณ พ.ศ. 2570 พร้อมกำหนดการรับสมัครและทดสอบความรู้ความสามารถ"
    },
    {
      id: 5,
      doc_no: "กค 0601/ว 319",
      title: "ขอเชิญร่วมเป็นเจ้าภาพถวายผ้าพระกฐินพระราชทานของกรมสรรพสามิต ประจำปี 2569",
      category: "หนังสือเวียนทั่วไป",
      date: "2026-11-04",
      date_th: "4 พ.ย. 2569",
      department: "กรมสรรพสามิต",
      urgency: "ปกติ",
      is_pinned: false,
      file_name: "ว319_กฐินพระราชทานกรมสรรพสามิต.pdf",
      file_size: "1.2 MB",
      views: 256,
      downloads: 67,
      description: "กำหนดการจัดพิธีถวายผ้าพระกฐินพระราชทาน กรมสรรพสามิต ประจำปีพุทธศักราช 2569 ณ วัดพระอารามหลวง และเชิญชวนผู้มีจิตศรัทธาร่วมสมทบทุนโดยเสด็จพระราชกุศล"
    },
    {
      id: 6,
      doc_no: "กค 0408.4/ว 911",
      title: "ค่าไฟฟ้าค้างชำระของส่วนราชการ และแนวทางการบริหารจัดการหนี้สาธารณูปโภค",
      category: "ประกาศ/คำสั่ง",
      date: "2026-11-04",
      date_th: "4 พ.ย. 2569",
      department: "กรมบัญชีกลาง",
      urgency: "ด่วนที่สุด",
      is_pinned: true,
      file_name: "ว911_ค่าไฟฟ้าค้างชำระส่วนราชการ.pdf",
      file_size: "2.0 MB",
      views: 780,
      downloads: 390,
      description: "มาตรการเร่งรัดและติดตามหนี้ค่าสาธารณูปโภค (ค่าไฟฟ้าและน้ำประปา) ค้างชำระของส่วนราชการ และแนวทางจัดสรรงบประมาณเพื่อชำระหนี้ตามมติคณะรัฐมนตรี"
    },
    {
      id: 7,
      doc_no: "กษ 1201/ว 774",
      title: "ขอเชิญร่วมอนุโมทนาถวายผ้าพระกฐินพระราชทานของสำนักงานการปฏิรูปที่ดินเพื่อเกษตรกรรม ประจำปี พ.ศ. 2569",
      category: "หนังสือเวียนทั่วไป",
      date: "2026-11-04",
      date_th: "4 พ.ย. 2569",
      department: "สำนักงานการปฏิรูปที่ดินเพื่อเกษตรกรรม (ส.ป.ก.)",
      urgency: "ปกติ",
      is_pinned: false,
      file_name: "ว774_กฐินพระราชทานสปก.pdf",
      file_size: "950 KB",
      views: 182,
      downloads: 43,
      description: "ขอเชิญร่วมทำบุญสมทบทุนถวายผ้าพระกฐินพระราชทาน ประจำปี 2569 เพื่อเป็นการทำนุบำรุงพระพุทธศาสนาและพระอารามหลวง"
    },
    {
      id: 8,
      doc_no: "ตผ 0012/ว 532",
      title: "รายงานการศึกษาวิเคราะห์การประเมินการรักษาวินัยการเงินการคลังของหน่วยรับตรวจจากการตรวจสอบรายงานการเงิน ของสำนักงานการตรวจเงินแผ่นดิน",
      category: "ประกาศ/คำสั่ง",
      date: "2026-11-03",
      date_th: "3 พ.ย. 2569",
      department: "สำนักงานการตรวจเงินแผ่นดิน (สตง.)",
      urgency: "ปกติ",
      is_pinned: false,
      file_name: "ว532_รายงานวิเคราะห์วินัยการเงินการคลังสตง.pdf",
      file_size: "6.4 MB",
      views: 512,
      downloads: 245,
      description: "ผลการประเมินการรักษาวินัยการเงินการคลังของรัฐ ตาม พ.ร.บ. วินัยการเงินการคลังของรัฐ พ.ศ. 2561 ประจำปีงบประมาณ เพื่อเป็นแนวทางปรับปรุงระบบการควบคุมภายใน"
    },
    {
      id: 9,
      doc_no: "กท 0200/ว 114",
      title: "ขอแจ้งเปลี่ยนแปลง e-Mail สำหรับรับ-ส่งหนังสือราชการ และติดต่อประสานงานของกรมการท่องเที่ยว",
      category: "หนังสือเวียนทั่วไป",
      date: "2026-11-03",
      date_th: "3 พ.ย. 2569",
      department: "กรมการท่องเที่ยว",
      urgency: "ปกติ",
      is_pinned: false,
      file_name: "ว114_เปลี่ยนอีเมลราชการกรมการท่องเที่ยว.pdf",
      file_size: "820 KB",
      views: 339,
      downloads: 110,
      description: "กรมการท่องเที่ยวได้ปรับปรุงระบบสารบรรณอิเล็กทรอนิกส์และที่อยู่อีเมลกลาง saraban@tourism.go.th จึงขอแจ้งส่วนราชการเพื่อใช้ประสานงานต่อไป"
    },
    {
      id: 10,
      doc_no: "กค 0201.1/คำสั่งที่ 158/2569",
      title: "คำสั่งแต่งตั้งคณะกรรมการขับเคลื่อนการเปลี่ยนผ่านสู่รัฐบาลดิจิทัล กระทรวงการคลัง (Digital Ministry Committee)",
      category: "แต่งตั้งคณะกรรมการ",
      date: "2026-11-02",
      date_th: "2 พ.ย. 2569",
      department: "สำนักงานปลัดกระทรวงการคลัง",
      urgency: "ด่วนมาก",
      is_pinned: true,
      file_name: "คำสั่ง158_กรรมการดิจิทัลกค.pdf",
      file_size: "3.8 MB",
      views: 1025,
      downloads: 612,
      description: "แต่งตั้งคณะกรรมการและคณะทำงานเพื่อวางแผนยุทธศาสตร์บูรณาการข้อมูลและพัฒนานวัตกรรมบริการภาครัฐสู่ประชาชนแบบ One-Stop Platform"
    },
    {
      id: 11,
      doc_no: "กค 0207/ว 45",
      title: "โครงการฝึกอบรมหลักสูตร การพัฒนาทักษะปัญญาประดิษฐ์ (AI & Prompt Engineering) สำหรับผู้ปฏิบัติงานภาครัฐ",
      category: "ฝึกอบรม/สัมมนา",
      date: "2026-11-01",
      date_th: "1 พ.ย. 2569",
      department: "สถาบันวิทยาการจัดการ สป.กค.",
      urgency: "ด่วน",
      is_pinned: false,
      file_name: "ว45_อบรมAIภาครัฐ.pdf",
      file_size: "4.2 MB",
      views: 1420,
      downloads: 750,
      description: "เชิญชวนข้าราชการและบุคลากรเข้าร่วมการฝึกอบรมเชิงปฏิบัติการ การประยุกต์ใช้ Generative AI ในงานสารบรรณและการวิเคราะห์ข้อมูลการคลัง ระหว่างวันที่ 20-22 พ.ย. 2569"
    },
    {
      id: 12,
      doc_no: "กค 0503/ว 78",
      title: "ประกาศแนวปฏิบัติในการรักษาความมั่นคงปลอดภัยสารสนเทศและระบบคลาวด์กลางภาครัฐ",
      category: "ประกาศ/คำสั่ง",
      date: "2026-10-30",
      date_th: "30 ต.ค. 2569",
      department: "ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร (ศทส.)",
      urgency: "ด่วนที่สุด",
      is_pinned: false,
      file_name: "ว78_ความมั่นคงปลอดภัยสารสนเทศ.pdf",
      file_size: "2.9 MB",
      views: 670,
      downloads: 320,
      description: "แนวทางปฏิบัติการจัดการรหัสผ่าน การใช้งานอุปกรณ์ส่วนตัว (BYOD) และการป้องกันภัยคุกคามทางไซเบอร์ตาม พ.ร.บ. การรักษาความมั่นคงปลอดภัยไซเบอร์ พ.ศ. 2562"
    },
    {
      id: 13,
      doc_no: "กค 0201.3/คำสั่งที่ 142/2569",
      title: "แต่งตั้งคณะกรรมการจัดทำแผนปฏิบัติราชการ 5 ปี กระทรวงการคลัง (พ.ศ. 2570 - 2574)",
      category: "แต่งตั้งคณะกรรมการ",
      date: "2026-10-28",
      date_th: "28 ต.ค. 2569",
      department: "สำนักงานปลัดกระทรวงการคลัง",
      urgency: "ปกติ",
      is_pinned: false,
      file_name: "คำสั่ง142_กรรมการแผน5ปี.pdf",
      file_size: "2.1 MB",
      views: 430,
      downloads: 180,
      description: "คำสั่งแต่งตั้งคณะกรรมการจัดทำกรอบยุทธศาสตร์และการจัดสรรงบประมาณเชิงรุกเพื่อตอบสนองต่อการเปลี่ยนแปลงเศรษฐกิจโลก"
    },
    {
      id: 14,
      doc_no: "กค 0802/ว 95",
      title: "ขอเชิญเข้าร่วมสัมมนาวิชาการ 'อนาคตระบบการเงินไทยสู่ยุคเศรษฐกิจสีเขียว (Green Finance Seminar 2026)'",
      category: "ฝึกอบรม/สัมมนา",
      date: "2026-10-25",
      date_th: "25 ต.ค. 2569",
      department: "สำนักงานเศรษฐกิจการคลัง",
      urgency: "ปกติ",
      is_pinned: false,
      file_name: "ว95_สัมมนาGreenFinance.pdf",
      file_size: "5.3 MB",
      views: 810,
      downloads: 415,
      description: "สัมมนาทางวิชาการแลกเปลี่ยนมุมมองการขับเคลื่อนเศรษฐกิจคาร์บอนต่ำ การออกพันธบัตรเพื่อความยั่งยืน และบทบาทของกระทรวงการคลังในการพัฒนาประเทศ"
    }
  ];
}

// Quick search helper
function quickSearch(term) {
  const searchInput = document.getElementById('search-input');
  if (searchInput) {
    searchInput.value = term;
    currentSearch = term.toLowerCase();
    currentPage = 1;
    render();
  }
}

// Quick urgent filter
function quickFilterUrgent() {
  const urgencyFilter = document.getElementById('urgency-filter');
  if (urgencyFilter) urgencyFilter.value = 'ด่วนที่สุด';
  currentUrgency = 'ด่วนที่สุด';
  currentPage = 1;
  render();
  showToast('กรองเฉพาะหนังสือด่วนที่สุด');
}

// Filter starred items only
let filterStarredActive = false;
function filterStarredOnly() {
  filterStarredActive = !filterStarredActive;
  const btn = document.getElementById('star-filter-btn');
  if (btn) {
    if (filterStarredActive) {
      btn.classList.add('bg-amber-500', 'text-white', 'border-amber-600');
      btn.classList.remove('bg-amber-50', 'text-amber-900', 'border-amber-200');
      showToast('แสดงเฉพาะรายการโปรด');
    } else {
      btn.classList.remove('bg-amber-500', 'text-white', 'border-amber-600');
      btn.classList.add('bg-amber-50', 'text-amber-900', 'border-amber-200');
      showToast('แสดงหนังสือทั้งหมด');
    }
  }
  currentPage = 1;
  render();
}

// Setup Event Listeners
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

  // Category navigation items
  document.querySelectorAll('.tab-btn').forEach(btn => {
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
      render();
    });
  });

  // Search input
  const searchInput = document.getElementById('search-input');
  const clearBtn = document.getElementById('clear-search-btn');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      currentSearch = e.target.value.trim().toLowerCase();
      currentPage = 1;
      if (clearBtn) {
        if (currentSearch) clearBtn.classList.remove('hidden');
        else clearBtn.classList.add('hidden');
      }
      render();
    });
  }

  // Clear search
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      if (searchInput) searchInput.value = '';
      currentSearch = '';
      clearBtn.classList.add('hidden');
      currentPage = 1;
      render();
    });
  }

  // Filter dropdowns
  const deptFilter = document.getElementById('dept-filter');
  if (deptFilter) {
    deptFilter.addEventListener('change', (e) => {
      currentDept = e.target.value;
      currentPage = 1;
      render();
    });
  }

  const urgencyFilter = document.getElementById('urgency-filter');
  if (urgencyFilter) {
    urgencyFilter.addEventListener('change', (e) => {
      currentUrgency = e.target.value;
      currentPage = 1;
      render();
    });
  }

  const sortSelect = document.getElementById('sort-select');
  if (sortSelect) {
    sortSelect.addEventListener('change', (e) => {
      currentSort = e.target.value;
      render();
    });
  }

  // 3-Way View switch (Detailed List / Compact Table / Grid)
  const btnListView = document.getElementById('view-list-btn');
  const btnTableView = document.getElementById('view-table-btn');
  const btnGridView = document.getElementById('view-grid-btn');

  function updateViewButtons(active) {
    [btnListView, btnTableView, btnGridView].forEach(btn => {
      if (!btn) return;
      btn.classList.remove('bg-white', 'text-blue-700', 'font-semibold', 'shadow-2xs');
      btn.classList.add('text-slate-500');
    });
    if (active) {
      active.classList.add('bg-white', 'text-blue-700', 'font-semibold', 'shadow-2xs');
      active.classList.remove('text-slate-500');
    }
  }

  if (btnListView) {
    btnListView.addEventListener('click', () => {
      viewMode = 'list';
      updateViewButtons(btnListView);
      render();
    });
  }

  if (btnTableView) {
    btnTableView.addEventListener('click', () => {
      viewMode = 'table';
      updateViewButtons(btnTableView);
      render();
    });
  }

  if (btnGridView) {
    btnGridView.addEventListener('click', () => {
      viewMode = 'grid';
      updateViewButtons(btnGridView);
      render();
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

// Filter and sort items
function getFilteredDocuments() {
  return allDocuments.filter(item => {
    // Unpublished check
    if (item.is_published === false) {
      return false;
    }

    // Starred filter
    if (filterStarredActive && !starredIds.has(item.id)) {
      return false;
    }

    // Category and Display Scope match
    if (currentCategory !== 'all') {
      if (item.category !== currentCategory) return false;
    } else {
      // In "หนังสือเวียนทั้งหมด" (All tab):
      // Hide items that are set to display ONLY in their specific category
      if (item.display_scope === 'category_only') {
        return false;
      }
    }

    // Dept match
    if (currentDept !== 'all') {
      if (!item.department.toLowerCase().includes(currentDept.toLowerCase())) return false;
    }

    // Urgency match
    if (currentUrgency !== 'all') {
      if (item.urgency !== currentUrgency) return false;
    }

    // Search query
    if (currentSearch) {
      const matchTitle = item.title.toLowerCase().includes(currentSearch);
      const matchDocNo = item.doc_no.toLowerCase().includes(currentSearch);
      const matchDept = item.department.toLowerCase().includes(currentSearch);
      const matchDesc = item.description ? item.description.toLowerCase().includes(currentSearch) : false;
      if (!matchTitle && !matchDocNo && !matchDept && !matchDesc) return false;
    }

    return true;
  }).sort((a, b) => {
    // Pinned always on top
    if (a.is_pinned && !b.is_pinned) return -1;
    if (!a.is_pinned && b.is_pinned) return 1;

    if (currentSort === 'date-desc') {
      return new Date(b.date) - new Date(a.date);
    } else if (currentSort === 'date-asc') {
      return new Date(a.date) - new Date(b.date);
    } else if (currentSort === 'views') {
      return (b.views || 0) - (a.views || 0);
    } else if (currentSort === 'downloads') {
      return (b.downloads || 0) - (a.downloads || 0);
    }
    return 0;
  });
}

// Copy document number helper
function copyDocNo(docNo, event) {
  if (event) event.stopPropagation();
  navigator.clipboard?.writeText(docNo);
  showToast(`คัดลอกเลขที่: ${docNo} แล้ว`);
}

// Render function
function render() {
  updateCategoryCounters();

  const filtered = getFilteredDocuments();
  const totalItems = filtered.length;
  const totalPages = Math.ceil(totalItems / itemsPerPage) || 1;

  if (currentPage > totalPages) currentPage = totalPages;
  if (currentPage < 1) currentPage = 1;

  const startIndex = (currentPage - 1) * itemsPerPage;
  const pagedItems = filtered.slice(startIndex, startIndex + itemsPerPage);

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

  if (pagedItems.length === 0) {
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
    renderPagination(0, 1);
    return;
  }

  if (viewMode === 'list') {
    renderListView(pagedItems, container);
  } else if (viewMode === 'table') {
    renderTableView(pagedItems, container);
  } else {
    renderGridView(pagedItems, container);
  }

  renderPagination(totalItems, totalPages);
}

// Render Compact Table View (มุมมองตารางสารบรรณกะทัดรัด ทันสมัย)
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
          ${doc.doc_type === 'link' ? `
            <a href="${doc.link_url || '#'}" target="_blank" rel="noopener noreferrer" title="เปิดลิงก์ภายนอก" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-lg transition border border-emerald-200 inline-flex items-center gap-1 font-semibold text-xs">
              <i class="fa-solid fa-arrow-up-right-from-square"></i> ลิงก์
            </a>
          ` : doc.doc_type === 'both' ? `
            <div class="inline-flex items-center gap-1">
              <button onclick="downloadDoc(${doc.id}, event)" title="ดาวน์โหลดไฟล์ PDF" class="px-2.5 py-1 bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white rounded-lg transition border border-blue-200">
                <i class="fa-solid fa-file-pdf"></i>
              </button>
              <a href="${doc.link_url || '#'}" target="_blank" rel="noopener noreferrer" title="เปิดลิงก์ภายนอก" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-lg transition border border-emerald-200 inline-flex items-center gap-1 font-semibold text-xs">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> ลิงก์
              </a>
            </div>
          ` : `
            <button onclick="downloadDoc(${doc.id}, event)" title="ดาวน์โหลดไฟล์ PDF" class="px-2.5 py-1 bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white rounded-lg transition border border-blue-200">
              <i class="fa-solid fa-file-pdf"></i>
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

// Render List (White Surface with Crisp Blue Border Accents)
function renderListView(items, container) {
  let html = `<div class="space-y-3">`;

  items.forEach(doc => {
    const isStarred = starredIds.has(doc.id);
    const urgencyBadge = getUrgencyBadge(doc.urgency);
    const categoryBadge = getCategoryBadge(doc.category);
    const dateParts = doc.date_th.split(' ');
    const dayMonth = `${dateParts[0]} ${dateParts[1]}`;
    const year = dateParts[2] || '2569';

    html += `
      <div class="doc-card-modern rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 cursor-pointer group shadow-2xs" onclick="openDocModal(${doc.id})">
        
        <!-- Left & Center content -->
        <div class="flex items-start gap-4 flex-1 min-w-0">
          
          <!-- Thai Date Pillar (Soft Blue Box) -->
          <div class="flex-shrink-0 flex flex-col items-center justify-center w-14 sm:w-16 h-14 sm:h-16 rounded-2xl bg-gradient-to-b from-blue-50 to-sky-50/70 border border-sky-200 text-center group-hover:border-sky-400 transition">
            <span class="text-xs sm:text-sm font-bold text-royal-700 font-en tracking-tight leading-tight">${dayMonth}</span>
            <span class="text-[10px] text-sky-600 font-mono mt-0.5">${year}</span>
          </div>

          <!-- Main Info -->
          <div class="flex-1 min-w-0">
            <!-- Badges line -->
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

            <!-- Title -->
            <h3 class="text-sm sm:text-base font-semibold text-slate-800 group-hover:text-royal-600 transition font-doc leading-relaxed">
              ${doc.title}
            </h3>

            <!-- Department & Metadata -->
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

        <!-- Right Action Buttons -->
        <div class="flex items-center gap-2 self-end sm:self-center flex-shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100 w-full sm:w-auto justify-end" onclick="event.stopPropagation()">
          <button onclick="toggleStar(${doc.id}, event)" title="${isStarred ? 'เลิกบันทึกรายการโปรด' : 'บันทึกรายการโปรด'}" class="star-btn ${isStarred ? 'starred' : 'text-slate-300 hover:text-amber-400'} p-2 rounded-xl text-base transition">
            <i class="${isStarred ? 'fa-solid' : 'fa-regular'} fa-star"></i>
          </button>
          
          <button onclick="openDocModal(${doc.id})" title="เปิดดูรายละเอียด" class="px-3.5 py-1.5 text-xs text-slate-700 hover:text-royal-700 bg-white hover:bg-sky-50 font-medium rounded-xl transition border border-slate-200 hover:border-sky-300">
            ดูข้อมูล
          </button>

          ${doc.doc_type === 'link' ? `
            <a href="${doc.link_url || '#'}" target="_blank" rel="noopener noreferrer" class="px-4 py-1.5 text-xs bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-medium rounded-xl transition flex items-center gap-1.5 shadow-2xs whitespace-nowrap" title="เปิดลิงก์ภายนอก">
              <i class="fa-solid fa-arrow-up-right-from-square text-teal-100 text-[11px]"></i>
              <span>เปิดลิงก์</span>
            </a>
          ` : doc.doc_type === 'both' ? `
            <button onclick="downloadDoc(${doc.id}, event)" title="ดาวน์โหลดไฟล์ PDF" class="px-3 py-1.5 text-xs bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-medium rounded-xl transition flex items-center gap-1.5 shadow-2xs whitespace-nowrap">
              <i class="fa-solid fa-file-pdf text-red-100"></i>
              <span>PDF</span>
            </button>
            <a href="${doc.link_url || '#'}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 text-xs bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-medium rounded-xl transition flex items-center gap-1.5 shadow-2xs whitespace-nowrap" title="เปิดลิงก์ภายนอก">
              <i class="fa-solid fa-arrow-up-right-from-square text-teal-100 text-[11px]"></i>
              <span>ลิงก์</span>
            </a>
          ` : `
            <button onclick="downloadDoc(${doc.id}, event)" title="ดาวน์โหลดไฟล์ PDF" class="px-4 py-1.5 text-xs bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-medium rounded-xl transition flex items-center gap-1.5 shadow-2xs whitespace-nowrap">
              <i class="fa-solid fa-file-pdf text-red-100"></i>
              <span>PDF</span>
            </button>
          `}
        </div>

      </div>
    `;
  });

  html += `</div>`;
  container.innerHTML = html;
}

// Render Grid (White Cards with Blue Borders)
function renderGridView(items, container) {
  let html = `<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">`;

  items.forEach(doc => {
    const isStarred = starredIds.has(doc.id);
    const urgencyBadge = getUrgencyBadge(doc.urgency);
    const categoryBadge = getCategoryBadge(doc.category);

    html += `
      <div class="doc-card rounded-2xl p-5 flex flex-col justify-between cursor-pointer group shadow-2xs" onclick="openDocModal(${doc.id})">
        <div>
          <!-- Top Row -->
          <div class="flex items-center justify-between mb-3">
            <span class="text-[11px] font-mono text-blue-800 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded-md font-medium">
              ${doc.doc_no}
            </span>
            <button onclick="toggleStar(${doc.id}, event)" class="star-btn ${isStarred ? 'starred' : 'text-slate-300 hover:text-amber-400'} text-base">
              <i class="${isStarred ? 'fa-solid' : 'fa-regular'} fa-star"></i>
            </button>
          </div>

          <!-- Badges -->
          <div class="flex items-center gap-1.5 flex-wrap mb-2.5">
            ${urgencyBadge}
            ${categoryBadge}
            ${doc.period ? `
              <span class="text-[10.5px] text-amber-900 bg-amber-50 border border-amber-300 px-2 py-0.5 rounded-lg flex items-center gap-1 font-medium shadow-2xs" title="กำหนดการ / ระยะเวลากิจกรรม">
                <i class="fa-regular fa-calendar-days text-amber-600"></i> กำหนดการ: ${doc.period}
              </span>
            ` : ''}
          </div>

          <!-- Title -->
          <h4 class="text-sm font-semibold text-slate-800 group-hover:text-blue-700 transition font-doc line-clamp-3 leading-relaxed mb-3">
            ${doc.title}
          </h4>
        </div>

        <!-- Card Footer -->
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
          <div class="truncate mr-2 flex items-center gap-1 text-slate-600 font-medium">
            <i class="fa-regular fa-building text-blue-500"></i>
            <span class="truncate">${doc.department}</span>
          </div>
          ${doc.doc_type === 'link' ? `
            <a href="${doc.link_url || '#'}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()" class="text-emerald-600 hover:text-emerald-800 font-semibold flex items-center gap-1 flex-shrink-0">
              <i class="fa-solid fa-arrow-up-right-from-square"></i> เปิดลิงก์
            </a>
          ` : doc.doc_type === 'both' ? `
            <div class="flex items-center gap-2">
              <button onclick="downloadDoc(${doc.id}, event)" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1 flex-shrink-0">
                <i class="fa-solid fa-file-pdf text-red-500"></i> PDF
              </button>
              <a href="${doc.link_url || '#'}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()" class="text-emerald-600 hover:text-emerald-800 font-semibold flex items-center gap-1 flex-shrink-0">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> ลิงก์
              </a>
            </div>
          ` : `
            <button onclick="downloadDoc(${doc.id}, event)" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1 flex-shrink-0">
              <i class="fa-solid fa-file-pdf text-red-500"></i> PDF
            </button>
          `}
        </div>
      </div>
    `;
  });

  html += `</div>`;
  container.innerHTML = html;
}

// Urgency Badges (Clean Pastel style)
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

// Category Badges (Clean Soft Tint with Border)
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

// Category counters
function updateCategoryCounters() {
  const counts = {
    'all': 0,
    'ประกาศ/คำสั่ง': 0,
    'แต่งตั้งคณะกรรมการ': 0,
    'ฝึกอบรม/สัมมนา': 0,
    'หนังสือเวียนทั่วไป': 0
  };

  allDocuments.forEach(d => {
    if (d.is_published === false) return;

    // Only count in 'all' if NOT category_only
    if (d.display_scope !== 'category_only') {
      counts['all']++;
    }

    if (counts[d.category] !== undefined) {
      counts[d.category]++;
    }
  });

  document.querySelectorAll('.counter-chip').forEach(badge => {
    const cat = badge.dataset.counterCategory;
    if (counts[cat] !== undefined) {
      badge.textContent = counts[cat];
    }
  });

  const starCountChip = document.getElementById('star-count-chip');
  if (starCountChip) {
    starCountChip.textContent = starredIds.size;
  }
}

// Stats top widgets
function updateStats() {
  const statTotal = document.getElementById('stat-total');
  const statMonth = document.getElementById('stat-month');
  const statUrgent = document.getElementById('stat-urgent');
  const statStarred = document.getElementById('stat-starred');

  if (statTotal) statTotal.textContent = allDocuments.length;
  if (statMonth) {
    const thisMonthCount = allDocuments.filter(d => d.date && d.date.startsWith('2026-11')).length;
    statMonth.textContent = thisMonthCount;
  }
  if (statUrgent) {
    const urgentCount = allDocuments.filter(d => d.urgency === 'ด่วนที่สุด' || d.urgency === 'ด่วนมาก').length;
    statUrgent.textContent = urgentCount;
  }
  if (statStarred) {
    statStarred.textContent = starredIds.size;
  }
}

// Render pagination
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
        <button onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled class="opacity-30 cursor-not-allowed"' : 'class="hover:bg-blue-50 text-slate-700 hover:text-blue-700"'} class="px-3 py-1.5 text-xs font-medium rounded-xl border border-blue-200 bg-white transition flex items-center gap-1">
          <i class="fa-solid fa-chevron-left text-[10px]"></i> ก่อนหน้า
        </button>
  `;

  // Page numbers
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
        <button onclick="goToPage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled class="opacity-30 cursor-not-allowed"' : 'class="hover:bg-blue-50 text-slate-700 hover:text-blue-700"'} class="px-3 py-1.5 text-xs font-medium rounded-xl border border-blue-200 bg-white transition flex items-center gap-1">
          ถัดไป <i class="fa-solid fa-chevron-right text-[10px]"></i>
        </button>
      </div>
    </div>
  `;

  paginationContainer.innerHTML = html;
}

function goToPage(page) {
  currentPage = page;
  render();
  window.scrollTo({ top: 220, behavior: 'smooth' });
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

// Filter reset
function resetFilters() {
  currentCategory = 'all';
  currentSearch = '';
  currentDept = 'all';
  currentUrgency = 'all';
  currentSort = 'date-desc';
  currentPage = 1;
  filterStarredActive = false;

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

  render();
  showToast('รีเซ็ตตัวกรองทั้งหมดแล้ว');
}

// Open Detail Modal
function openDocModal(id) {
  const doc = allDocuments.find(d => d.id === id);
  if (!doc) return;

  // Increment view
  doc.views = (doc.views || 0) + 1;

  document.getElementById('modal-doc-no').textContent = doc.doc_no;
  document.getElementById('modal-date').textContent = doc.date_th;
  document.getElementById('modal-dept').textContent = doc.department;
  document.getElementById('modal-title').textContent = doc.title;
  document.getElementById('modal-desc').textContent = doc.description || 'ไม่มีรายละเอียดเพิ่มเติม';
  document.getElementById('modal-category-badge').innerHTML = getCategoryBadge(doc.category);
  document.getElementById('modal-urgency-badge').innerHTML = getUrgencyBadge(doc.urgency);
  document.getElementById('modal-file-name').textContent = doc.file_name || 'เอกสารหนังสือเวียน.pdf';
  document.getElementById('modal-file-size').textContent = doc.file_size || '2.0 MB';
  document.getElementById('modal-views').textContent = doc.views;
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
    if (doc.doc_type === 'link') {
      downloadBtn.innerHTML = '<i class="fa-solid fa-arrow-up-right-from-square"></i> เปิดลิงก์ภายนอก';
      downloadBtn.className = 'px-4 py-2.5 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      downloadBtn.onclick = () => window.open(doc.link_url || '#', '_blank');
      if (modalSecondaryLinkBtn) modalSecondaryLinkBtn.remove();
    } else if (doc.doc_type === 'both') {
      downloadBtn.innerHTML = '<i class="fa-solid fa-download"></i> ดาวน์โหลด PDF';
      downloadBtn.className = 'px-4 py-2.5 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      downloadBtn.onclick = () => downloadDoc(doc.id);

      if (!modalSecondaryLinkBtn) {
        modalSecondaryLinkBtn = document.createElement('button');
        modalSecondaryLinkBtn.id = 'modal-secondary-link-btn';
        downloadBtn.parentNode.appendChild(modalSecondaryLinkBtn);
      }
      modalSecondaryLinkBtn.innerHTML = '<i class="fa-solid fa-arrow-up-right-from-square"></i> เปิดลิงก์';
      modalSecondaryLinkBtn.className = 'px-4 py-2.5 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      modalSecondaryLinkBtn.onclick = () => window.open(doc.link_url || '#', '_blank');
    } else {
      downloadBtn.innerHTML = '<i class="fa-solid fa-download"></i> ดาวน์โหลด PDF';
      downloadBtn.className = 'px-4 py-2.5 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap';
      downloadBtn.onclick = () => downloadDoc(doc.id);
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

// Download doc simulation
function downloadDoc(id, event) {
  if (event) event.stopPropagation();
  const doc = allDocuments.find(d => d.id === id);
  if (doc) {
    doc.downloads = (doc.downloads || 0) + 1;
    showToast(`กำลังดาวน์โหลด: ${doc.file_name || 'เอกสาร.pdf'}`);
    render();
  }
}

// Toast notification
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

// Backoffice Mock Modal trigger
function openUploadModal() {
  const modal = document.getElementById('upload-preview-modal');
  if (modal) modal.classList.remove('hidden');
}

// Accessibility font resizing (ปกติ: 16px, ใหญ่: 20px, ใหญ่มาก: 24px)
function initFontSize() {
  const saved = localStorage.getItem('preferred_font_size') || 'sm';
  setFontSize(saved);
}

function setFontSize(size) {
  const html = document.documentElement;
  const body = document.body;

  // Normalize
  if (!['sm', 'lg', 'xl'].includes(size)) {
    size = 'sm';
  }

  // Remove existing font-size classes
  html.classList.remove('font-size-sm', 'font-size-normal', 'font-size-lg', 'font-size-xl');
  body.classList.remove('font-size-sm', 'font-size-normal', 'font-size-lg', 'font-size-xl');

  // Update button states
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

  // Apply new size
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


