<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>หนังสือเวียนสำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี</title>
  <link rel="icon" type="image/webp" href="img/Ministry.webp">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            royal: {
              50: '#eff6ff',
              100: '#dbeafe',
              200: '#bfdbfe',
              500: '#3b82f6',
              600: '#2563eb',
              700: '#1d4ed8',
              800: '#1e40af',
              900: '#0f2759',
            },
            sky: {
              50: '#f0f9ff',
              100: '#e0f2fe',
              200: '#bae6fd',
              300: '#7dd3fc',
              400: '#38bdf8',
              500: '#0ea5e9',
              600: '#0284c7',
              700: '#0369a1',
            }
          }
        }
      }
    }
  </script>

  <!-- Font Awesome 6 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="assets/css/custom.css?v=20261217d">
  <style>
    /* Responsive support for all phones & tablets */
    html, body {
      overflow-x: hidden;
      max-width: 100%;
      -webkit-text-size-adjust: 100%;
    }
    html.font-size-normal { font-size: 16px; }
    html.font-size-lg { font-size: 19px; }
    html.font-size-xl { font-size: 22px; }
    html.font-size-lg .doc-card-modern h3 { font-size: 1.15rem !important; }
    html.font-size-xl .doc-card-modern h3 { font-size: 1.3rem !important; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
    @media (max-width: 1024px) {
      #filter-subcategory,
      #filter-department,
      #filter-urgency,
      #filter-date {
        min-width: 0;
        flex: 1 1 160px;
      }
    }
    @media (max-width: 639px) {
      header, nav, main, footer {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
      }
      #filter-subcategory,
      #filter-department,
      #filter-urgency,
      #filter-date {
        flex: 1 1 100%;
        width: 100%;
      }
      .doc-card-modern {
        padding: 0.875rem !important;
        gap: 0.75rem !important;
      }
      .doc-card-modern h3 {
        font-size: 0.9375rem !important;
        line-height: 1.45 !important;
        word-break: break-word;
      }
      #documents-container button,
      #documents-container a {
        min-height: 38px;
      }
    }
  </style>
</head>
<body class="bg-clean-canvas min-h-screen flex flex-col text-slate-900 antialiased selection:bg-[#1a4999] selection:text-white">

  <!-- 1. TOP OFFICIAL GOVERNMENT BAR (แถบมาตรฐานภาครัฐ) -->
  <header class="bg-[#071530] border-b border-[#c5983b]/40 text-xs py-1.5 px-6 sm:px-10 text-slate-100">
    <div class="w-full flex items-center justify-between gap-4">
      
      <!-- Left: Government Entity Hierarchy -->
      <div class="flex items-center gap-2.5 text-xs">
        <span class="font-semibold text-white flex items-center gap-2 tracking-wide">
          <i class="fa-solid fa-landmark text-[#e2be69] text-xs"></i>
          <span>สำนักงานปลัดกระทรวงการคลัง</span>
        </span>
        <span class="text-blue-200/40 hidden md:inline">|</span>
        <span class="text-blue-100/90 hidden md:inline text-[11px] font-normal">
          กระทรวงการคลัง (Ministry of Finance)
        </span>
      </div>

      <!-- Right: Official Portal Tools & Accessibility -->
      <div class="flex items-center gap-3">
        <!-- Direct Link to MOF main site -->
        <a href="https://eoffice.vayupak.net" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 text-[11px] text-blue-100/90 hover:text-[#f5d57a] transition px-2 py-0.5 rounded hover:bg-white/10" title="ไปยังเว็บไซต์หลักกระทรวงการคลัง">
          <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-[#e2be69]"></i>
          <span>ระบบสำนักงานดิจิทัล (MOF Digital Office)</span>
        </a>

        <span class="text-blue-200/40 hidden sm:inline">|</span>

        <!-- Text resize controls (มาตรฐานการเข้าถึงข้อมูลภาครัฐ: ปกติ 16px, ใหญ่ 20px, ใหญ่มาก 24px) -->
        <div class="flex items-center bg-white/10 rounded p-0.5 text-blue-50 text-[11px] border border-white/15">
          <span class="text-blue-100 mr-1 px-1.5 hidden sm:inline">ขนาดอักษร:</span>
          <button id="font-btn-sm" onclick="setFontSize('sm')" class="font-size-btn px-2 py-0.5 rounded-sm text-slate-200 hover:text-white transition active" title="ขนาดปกติ (16px)">ก</button>
          <button id="font-btn-lg" onclick="setFontSize('lg')" class="font-size-btn px-2 py-0.5 rounded-sm text-slate-200 hover:text-white transition" title="ขนาดใหญ่ (20px)">ก+</button>
          <button id="font-btn-xl" onclick="setFontSize('xl')" class="font-size-btn px-2 py-0.5 rounded-sm text-slate-200 hover:text-white transition" title="ขนาดใหญ่มาก (24px)">ก++</button>
        </div>
      </div>

    </div>
  </header>

  <!-- 2. MAIN HEADER (OFFICIAL NAVY & GOLD MASTHEAD) -->
  <div class="glass-header shadow-xs">
    <div class="formal-masthead">
      <div class="w-full px-6 sm:px-10 py-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
          
          <!-- Organization Brand & Logo -->
          <div class="flex items-center gap-4">
            <div onclick="window.location.search ? (window.location.href = window.location.pathname) : window.location.reload();" role="button" tabindex="0" title="รีเฟรชหน้าแรก" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.search ? (window.location.href = window.location.pathname) : window.location.reload();}" class="w-16 h-16 rounded-full bg-white flex items-center justify-center shadow-md ring-2 ring-[#c5983b]/80 flex-shrink-0 overflow-hidden p-1.5 cursor-pointer hover:ring-[#e6c473] transition">
              <img src="img/Ministry.webp" alt="ตราสัญลักษณ์สำนักงานปลัดกระทรวงการคลัง" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='assets/images/logo.svg';">
            </div>
            <div>
              <h1 class="text-xl sm:text-[26px] font-bold tracking-normal text-white font-doc leading-snug">
                หนังสือเวียนสำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี
              </h1>
              <p class="text-xs text-[#e6c473] font-medium mt-0.5">
                ระบบสารสนเทศหนังสือเวียนอิเล็กทรอนิกส์ • กระทรวงการคลัง
              </p>
            </div>
          </div>

          <!-- Formal Search Input -->
          <div class="w-full md:w-80 lg:w-96">
            <div class="relative flex items-center bg-white rounded-md border border-slate-300 focus-within:border-[#d4aa4f] focus-within:ring-2 focus-within:ring-[#d4aa4f]/35 transition shadow-xs">
              <span class="pl-3.5 text-[#1a4999]">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
              </span>
              <input 
                type="text" 
                id="search-input" 
                placeholder="ค้นหาชื่อเรื่อง, เลขที่หนังสือ..." 
                class="w-full py-2.5 pl-2.5 pr-8 bg-transparent text-slate-900 placeholder-slate-400 text-sm focus:outline-none"
                autocomplete="off"
              >
              <button id="clear-search-btn" class="hidden pr-3 text-slate-400 hover:text-slate-700" title="ล้างการค้นหา">
                <i class="fa-solid fa-xmark text-xs"></i>
              </button>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- 3. CATEGORY TABS (แถบหมวดหมู่ทางการ พื้นขาวขลิบทอง) -->
    <div class="bg-white border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center gap-1 overflow-x-auto scrollbar-none">
          
          <!-- Tab 1: ความสำคัญที่ 1 - ภาพรวมทั้งหมด -->
          <button data-category="all" class="tab-btn importance-tab active text-xs sm:text-sm">
            <i class="fa-solid fa-layer-group text-xs text-royal-600"></i>
            <span>หนังสือเวียนทั้งหมด</span>
            <span class="counter-chip" data-counter-category="all">14</span>
          </button>

          <!-- Tab 2: ความสำคัญที่ 2 - ประกาศ/คำสั่ง -->
          <button data-category="ประกาศ/คำสั่ง" class="tab-btn importance-tab text-xs sm:text-sm">
            <i class="fa-solid fa-scroll text-xs text-sky-600"></i>
            <span>ประกาศ/คำสั่ง</span>
            <span class="counter-chip" data-counter-category="ประกาศ/คำสั่ง">4</span>
          </button>

          <!-- Tab 3: ความสำคัญที่ 3 - แต่งตั้งคณะกรรมการ -->
          <button data-category="แต่งตั้งคณะกรรมการ" class="tab-btn importance-tab text-xs sm:text-sm">
            <i class="fa-solid fa-users-gear text-xs text-amber-600"></i>
            <span>แต่งตั้งคณะกรรมการ</span>
            <span class="counter-chip" data-counter-category="แต่งตั้งคณะกรรมการ">3</span>
          </button>

          <!-- Tab 4: ความสำคัญที่ 4 - ฝึกอบรม/สัมมนา -->
          <button data-category="ฝึกอบรม/สัมมนา" class="tab-btn importance-tab text-xs sm:text-sm">
            <i class="fa-solid fa-graduation-cap text-xs text-royal-500"></i>
            <span>ฝึกอบรม/สัมมนา</span>
            <span class="counter-chip" data-counter-category="ฝึกอบรม/สัมมนา">3</span>
          </button>

          <!-- Tab 5: ความสำคัญที่ 5 - หนังสือเวียนทั่วไป -->
          <button data-category="หนังสือเวียนทั่วไป" class="tab-btn importance-tab text-xs sm:text-sm">
            <i class="fa-regular fa-newspaper text-xs text-slate-500"></i>
            <span>หนังสือเวียนทั่วไป</span>
            <span class="counter-chip" data-counter-category="หนังสือเวียนทั่วไป">4</span>
          </button>

        </div>
      </div>
    </div>
  </div>

  <!-- 4. MAIN CONTENT AREA -->
  <div class="bg-[#f3f5f9] flex-1 w-full">
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
      
      <!-- FORMAL FILTER & STATUS STRIP -->
      <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-2.5 mb-4 bg-white p-3 rounded-xl border border-slate-200 shadow-2xs">
        
        <!-- Left Info -->
        <div class="flex items-center gap-2.5 text-xs min-w-0">
          <span id="results-count" class="font-bold text-[#153c7d] bg-[#f0f5fc] border border-[#cddcf2] px-3 py-1 rounded-md whitespace-nowrap shrink-0">
            พบ 0 รายการ
          </span>
          <span id="active-category-label" class="text-slate-700 font-semibold truncate">
            ในหมวด: หนังสือเวียนทั้งหมด
          </span>
        </div>

        <!-- Right Filter Dropdowns -->
        <div class="flex items-center gap-1.5 flex-wrap lg:flex-nowrap justify-end text-xs shrink-0">
          
          <!-- Sub-Category Filter -->
          <select id="subcategory-filter" class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-md border border-slate-300 focus:outline-none focus:border-[#1a4999] cursor-pointer font-medium transition max-w-[165px]">
            <option value="all">เรื่องย่อย: ทั้งหมด</option>
          </select>

          <!-- Department Filter (3-level cascade on index.php) -->
          <select id="dept-filter" class="hidden">
            <option value="all">ทุกหน่วยงาน</option>
          </select>
          <div id="dept-cascade-wrapper" class="relative inline-block">
            <button type="button" id="dept-cascade-btn" class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-md border border-slate-300 focus:outline-none focus:border-[#1a4999] cursor-pointer font-medium transition max-w-[210px] flex items-center gap-1.5 text-xs sm:text-sm">
              <span id="dept-cascade-label" class="truncate">ทุกหน่วยงาน</span>
              <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 shrink-0"></i>
            </button>
            <div id="dept-cascade-panel" class="hidden absolute left-0 top-full mt-1.5 w-72 sm:w-80 bg-white border border-slate-200 rounded-xl shadow-xl z-50 p-3 space-y-2.5 text-xs">
              <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <span class="font-bold text-slate-700">เลือกหน่วยงานตามลำดับชั้น</span>
                <button type="button" id="dept-cascade-reset" class="text-[11px] text-sky-600 hover:text-sky-800 font-semibold">ทุกหน่วยงาน</button>
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">1. กระทรวง / สังกัดหลัก</label>
                <select id="cascade-ministry-select" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:outline-none focus:border-[#1a4999] cursor-pointer">
                  <option value="">-- เลือกกระทรวง --</option>
                </select>
              </div>
              <div id="cascade-dept-wrap" class="hidden">
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">2. กรม / หน่วยงานหลัก</label>
                <select id="cascade-dept-select" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:outline-none focus:border-[#1a4999] cursor-pointer">
                  <option value="">-- เลือกกรม / หน่วยงาน --</option>
                </select>
              </div>
              <div id="cascade-div-wrap" class="hidden">
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">3. กอง / ศูนย์ / สำนัก</label>
                <select id="cascade-div-select" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:outline-none focus:border-[#1a4999] cursor-pointer">
                  <option value="">-- ทั้งหมดในกรมนี้ --</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Urgency Filter -->
          <select id="urgency-filter" class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-md border border-slate-300 focus:outline-none focus:border-[#1a4999] cursor-pointer font-medium transition shrink-0">
            <option value="all">ความเร่งด่วน: ทั้งหมด</option>
            <option value="ด่วนที่สุด">ด่วนที่สุด</option>
            <option value="ด่วนมาก">ด่วนมาก</option>
            <option value="ด่วน">ด่วน</option>
            <option value="ปกติ">ปกติ</option>
          </select>

          <!-- Date Picker Filter -->
          <div class="relative flex items-center gap-1 shrink-0">
            <input type="date" id="date-filter" title="เลือกวันที่ลงเอกสาร"
              class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-md border border-slate-300 focus:outline-none focus:border-[#1a4999] cursor-pointer font-medium transition text-xs">
            <button type="button" id="clear-date-filter" title="ล้างวันที่" class="hidden w-7 h-7 rounded-md bg-slate-100 hover:bg-rose-50 text-slate-500 hover:text-rose-700 flex items-center justify-center transition">
              <i class="fa-solid fa-xmark text-xs"></i>
            </button>
          </div>

          <!-- Star Filter Button -->


          <!-- Reset Button -->
          <button onclick="resetFilters()" id="reset-filter-btn" class="hidden text-[#1a4999] hover:text-[#13397a] text-xs px-2 py-1 font-semibold hover:underline whitespace-nowrap shrink-0">
            <i class="fa-solid fa-rotate-left mr-1"></i>รีเซ็ต
          </button>
        </div>

      </div>

      <!-- DOCUMENT ROWS CONTAINER -->
      <div id="documents-container" class="space-y-2.5 min-h-[420px]">
        <!-- Clean rows rendered here via JS -->
      </div>

      <!-- PAGINATION CONTAINER -->
      <div id="pagination-container" class="mt-6">
        <!-- Pagination rendered here -->
      </div>

    </main>
  </div>

  <!-- 5. DOCUMENT DETAIL & PDF VIEWER MODAL -->
  <div id="document-detail-modal" class="modal-instance hidden fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
    <div class="bg-white rounded-xl shadow-2xl border border-slate-300 max-w-2xl w-full max-h-[90vh] flex flex-col overflow-hidden animate-fade-in text-slate-900">
      
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b-2 border-[#d4aa4f] flex items-center justify-between bg-gradient-to-r from-[#13397a] to-[#1a4999] text-white">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg bg-white/15 border border-[#d4aa4f]/60 text-[#f5d57a] flex items-center justify-center text-base">
            <i class="fa-solid fa-file-shield"></i>
          </div>
          <div>
            <h3 class="text-sm font-bold text-white">รายละเอียดหนังสือเวียนราชการ</h3>
            <span id="modal-doc-no" class="text-xs text-[#e6c473] font-mono font-medium"></span>
          </div>
        </div>
        <button data-close-modal class="w-8 h-8 rounded-md bg-white/10 hover:bg-white/20 text-slate-200 hover:text-white flex items-center justify-center text-xs transition border border-white/15">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 overflow-y-auto space-y-4">
        <div class="flex flex-wrap items-center gap-2">
          <span id="modal-urgency-badge"></span>
          <span id="modal-category-badge"></span>
          <span id="modal-period-badge" class="hidden text-xs text-red-700 bg-red-50 border border-red-300 px-3 py-1 rounded-lg flex items-center gap-1.5 font-medium shadow-2xs">
            <i class="fa-regular fa-calendar-days text-red-600 text-sm"></i> <span>กำหนดการ/ระยะเวลากิจกรรม: <strong id="modal-period" class="text-red-900 font-bold"></strong></span>
          </span>
          <span class="text-xs text-slate-600 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg flex items-center gap-1.5">
            <i class="fa-regular fa-calendar text-sky-600"></i> <span id="modal-date"></span>
          </span>
          <span class="text-xs text-slate-600 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg flex items-center gap-1.5">
            <i class="fa-regular fa-building text-slate-500"></i> <span id="modal-dept"></span>
          </span>
          <span id="modal-uploader-badge" class="hidden text-xs text-slate-600 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg flex items-center gap-1.5">
            <i class="fa-regular fa-user text-sky-600"></i> <span id="modal-uploader"></span>
          </span>
        </div>

        <div>
          <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">ชื่อเรื่อง / รายการสารบรรณ</label>
          <h2 id="modal-title" class="text-base sm:text-lg font-bold text-slate-900 leading-snug font-doc"></h2>
        </div>



        <div class="bg-sky-50/60 border border-sky-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 border border-red-200 flex items-center justify-center text-xl shadow-2xs shrink-0">
              <i class="fa-solid fa-file-pdf"></i>
            </div>
            <div class="min-w-0">
              <div id="modal-file-name" class="text-xs sm:text-sm font-semibold text-slate-900 break-words">เอกสารหนังสือเวียน.pdf</div>
              <div class="text-[11px] text-slate-500 flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5">
                <span id="modal-file-size" class="text-sky-700 font-medium">2.4 MB</span>
                <span>•</span>
                <span>เปิดอ่านแล้ว <span id="modal-views">0</span> ครั้ง</span>
                <span>•</span>
                <span>ดาวน์โหลด <span id="modal-downloads">0</span> ครั้ง</span>
              </div>
            </div>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <button id="modal-preview-btn" type="button" class="px-4 py-2 bg-white hover:bg-[#f0f5fc] text-[#153c7d] border border-[#cddcf2] rounded-md text-xs font-semibold transition flex items-center gap-2 whitespace-nowrap">
              <i class="fa-solid fa-eye"></i> ดูเอกสาร
            </button>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
        <button id="modal-share-btn" class="text-xs text-slate-600 hover:text-royal-700 font-medium flex items-center gap-1.5 transition">
          <i class="fa-regular fa-copy"></i> คัดลอกลิงก์หนังสือเวียน
        </button>
        <button data-close-modal class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-medium rounded-xl transition">
          ปิดหน้าต่าง
        </button>
      </div>

    </div>
  </div>

  <!-- 6. BACKOFFICE UPLOAD MODAL (สำหรับเจ้าหน้าที่จากสำนักอื่นๆ) -->
  <div id="upload-preview-modal" class="modal-instance hidden fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
    <div class="bg-white rounded-3xl shadow-2xl border-2 border-sky-200 max-w-xl w-full overflow-hidden animate-fade-in text-slate-800">
      
      <div class="px-6 py-5 border-b border-sky-100 flex items-center justify-between bg-sky-50/50">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-royal-600 to-sky-600 text-white flex items-center justify-center text-base shadow-sm">
            <i class="fa-solid fa-cloud-arrow-up"></i>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-900">ระบบอัปโหลดหนังสือเวียน (หลังบ้าน)</h3>
            <p class="text-xs text-sky-700">สำหรับเจ้าหน้าที่สารบรรณทุกสำนัก/กอง/กรมในสังกัด</p>
          </div>
        </div>
        <button data-close-modal class="w-8 h-8 rounded-full bg-white hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center text-xs transition border border-slate-200">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="p-6 space-y-4">
        <div class="p-3 bg-sky-50 border border-sky-200 rounded-xl text-xs text-sky-900 flex items-start gap-2">
          <i class="fa-solid fa-circle-info text-sky-600 mt-0.5"></i>
          <span><strong>ระบบเชื่อมโยงข้อมูลหลายสำนัก:</strong> หน้านี้ออกแบบไว้พร้อมให้หน่วยงานอื่นเข้ามาส่งหนังสือเวียนขึ้นสู่หน้าบ้านได้ทันทีหลังเชื่อมต่อฐานข้อมูล</span>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">หมวดหมู่หนังสือ <span class="text-rose-500">*</span></label>
            <select class="w-full px-3 py-2 bg-slate-50 border border-sky-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-sky-500 focus:bg-white">
              <option>ประกาศ/คำสั่ง</option>
              <option>แต่งตั้งคณะกรรมการ</option>
              <option>ฝึกอบรม/สัมมนา</option>
              <option>หนังสือเวียนทั่วไป</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">ความเร่งด่วน <span class="text-rose-500">*</span></label>
            <select class="w-full px-3 py-2 bg-slate-50 border border-sky-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-sky-500 focus:bg-white">
              <option>ปกติ</option>
              <option>ด่วน</option>
              <option>ด่วนมาก</option>
              <option>ด่วนที่สุด</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">เลขที่หนังสือราชการ <span class="text-rose-500">*</span></label>
            <input type="text" placeholder="เช่น กค 0201.2/ว 1234" class="w-full px-3 py-2 bg-slate-50 border border-sky-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:bg-white">
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">สำนัก/หน่วยงานเจ้าของเรื่อง <span class="text-rose-500">*</span></label>
            <input type="text" placeholder="เช่น กรมสรรพสามิต, สป.กค." class="w-full px-3 py-2 bg-slate-50 border border-sky-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:bg-white">
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-slate-700 mb-1">ชื่อเรื่องหนังสือเวียน <span class="text-rose-500">*</span></label>
          <input type="text" placeholder="ระบุชื่อเรื่องอย่างเป็นทางการ..." class="w-full px-3 py-2 bg-slate-50 border border-sky-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:bg-white">
        </div>

        <div>
          <label class="block text-xs font-medium text-slate-700 mb-1">แนบไฟล์ PDF ต้นฉบับ <span class="text-rose-500">*</span></label>
          <div class="border-2 border-dashed border-sky-300 hover:border-sky-600 rounded-2xl p-6 text-center cursor-pointer bg-sky-50/30 hover:bg-sky-50 transition">
            <i class="fa-solid fa-cloud-arrow-up text-3xl text-sky-600 mb-1.5"></i>
            <div class="text-xs font-medium text-slate-800">ลากไฟล์ PDF มาวางที่นี่ หรือคลิกเพื่อเลือกไฟล์</div>
            <div class="text-[11px] text-slate-500 mt-0.5">รองรับไฟล์ .PDF ความจุสูงสุด 50MB พร้อมสแกนไวรัสอัตโนมัติ</div>
          </div>
        </div>
      </div>

      <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
        <button data-close-modal class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-medium rounded-xl transition">
          ยกเลิก
        </button>
        <button onclick="showToast('จำลองการบันทึกและเผยแพร่หนังสือสำเร็จ'); closeAllModals();" class="px-5 py-2 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white text-xs font-semibold rounded-xl transition shadow-md shadow-sky-500/20">
          เผยแพร่หนังสือเวียน
        </button>
      </div>

    </div>
  </div>

  <!-- 7. FLOATING TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-200 bg-slate-900 text-white text-xs px-4 py-3 rounded-2xl shadow-xl flex items-center gap-2.5 border border-slate-800">
    <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
    <span class="toast-text font-medium">ทำรายการสำเร็จ</span>
  </div>

  <!-- 8. OFFICIAL GOVERNMENT FOOTER (ท้ายเว็บไซต์มาตรฐานภาครัฐ กรมท่าเข้ม-ทอง) -->
  <footer class="mt-auto border-t-[3px] border-[#c5983b] bg-gradient-to-b from-[#0d2350] to-[#0a1b3f] text-slate-200 text-xs">
    <!-- Main Footer Information Section -->
    <div class="w-full px-6 sm:px-10 py-7">
      <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-8">
        
        <!-- Left: Organization & Identity -->
        <div class="md:max-w-xl space-y-3">
          <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-full bg-white p-1.5 flex items-center justify-center flex-shrink-0 shadow-sm ring-2 ring-[#c5983b]/75">
              <img src="img/Ministry.webp" alt="ตราสัญลักษณ์กระทรวงการคลัง" class="w-full h-full object-contain">
            </div>
            <div>
              <div class="text-white font-bold text-base leading-snug font-doc">
                สำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี
              </div>
              <div class="text-[#e6c473] text-xs font-medium tracking-wide">
                กระทรวงการคลัง (Ministry of Finance)
              </div>
            </div>
          </div>
          <p class="text-slate-300 text-xs leading-relaxed font-doc md:whitespace-nowrap">
            หนังสือเวียนอิเล็กทรอนิกส์ เพื่อการสื่อสาร ระเบียบ ประกาศ และคำสั่งทางราชการอย่างถูกต้อง ครบถ้วน เพื่อสนับสนุนการทำงานของเจ้าหน้าที่
          </p>
        </div>

        <!-- Right: Official Contact Information -->
        <div class="w-full md:w-auto md:min-w-[360px] space-y-2.5 text-xs">
          <div class="text-white font-bold text-[13px] flex items-center gap-2 border-b border-[#c5983b]/40 pb-2 font-doc">
            <i class="fa-solid fa-landmark text-[#d4aa4f] text-xs"></i>
            <span>ข้อมูลติดต่อราชการ</span>
          </div>
          <div class="flex items-start gap-2.5 text-slate-200">
            <i class="fa-solid fa-location-dot mt-1 text-[#d4aa4f] text-xs w-3.5 text-center flex-shrink-0"></i>
            <span>ถนนพระรามที่ 6 แขวงพญาไท เขตพญาไท กรุงเทพมหานคร 10400</span>
          </div>
          <div class="flex items-center gap-2.5 text-slate-200">
            <i class="fa-solid fa-phone text-[#d4aa4f] text-xs w-3.5 text-center flex-shrink-0"></i>
            <span>โทรศัพท์: 0 2126 5800</span>
          </div>
          <div class="flex items-center gap-2.5 text-slate-200">
            <i class="fa-solid fa-envelope text-[#d4aa4f] text-xs w-3.5 text-center flex-shrink-0"></i>
            <span>อีเมลสารบรรณกลาง: saraban@mof.go.th</span>
          </div>
        </div>

      </div>
    </div>
  </footer>

  <!-- PDF Inline Preview Modal -->
  <div id="pdf-preview-modal" class="fixed inset-0 z-[60] bg-slate-950/75 backdrop-blur-xs flex items-center justify-center p-2 sm:p-5 hidden">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-5xl h-[90vh] flex flex-col overflow-hidden">
      <div class="px-5 py-3.5 bg-[#153c7d] text-white flex items-center justify-between gap-3 flex-shrink-0">
        <div class="flex items-center gap-2.5 min-w-0">
          <i class="fa-solid fa-file-pdf text-rose-400 text-base"></i>
          <h3 id="pdf-preview-title" class="font-bold text-xs sm:text-sm font-doc truncate">ตัวอย่างเอกสาร</h3>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <button type="button" id="pdf-preview-newtab" class="px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-semibold flex items-center gap-1.5 transition">
            <i class="fa-solid fa-download text-[11px]"></i>
            <span>ดาวน์โหลด</span>
          </button>
          <button type="button" onclick="closePdfPreviewModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-rose-500 text-white flex items-center justify-center transition" title="ปิด">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>
      <div class="flex-1 bg-slate-100">
        <iframe id="pdf-preview-iframe" src="about:blank" class="w-full h-full border-0" title="ตัวอย่างเอกสาร PDF"></iframe>
      </div>
    </div>
  </div>

  <!-- App Script -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
  <script src="assets/js/app.js?v=20261225g"></script>
</body>
</html>
