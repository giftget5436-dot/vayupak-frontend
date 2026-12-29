<?php
// admin.php - Backoffice Document Management Portal for Staff
?>
<!DOCTYPE html>
<html lang="th" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>เจ้าหน้าที่ | ระบบจัดการหนังสือเวียน สป.กค.</title>
  <link rel="icon" type="image/webp" href="img/Ministry.webp">
  <script src="assets/js/auth-guard.js?v=20261225r" data-portal="admin"></script>
  <script src="assets/js/structure-manager.js?v=20261215a"></script>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Sarabun', 'Prompt', 'sans-serif'],
            doc: ['Sarabun', 'Prompt', 'sans-serif'],
          },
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
              950: '#0b1f48',
            },
            sky: {
              50: '#f0f9ff',
              100: '#e0f2fe',
              200: '#bae6fd',
              500: '#0ea5e9',
              600: '#0284c7',
              700: '#0369a1',
            }
          }
        }
      }
    }
  </script>

  <!-- Google Fonts & Font Awesome 6 -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="assets/css/custom.css">

  <style>
    body {
      font-family: 'Sarabun', 'Prompt', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: #f8fafc;
    }
    .font-doc { font-family: 'Sarabun', sans-serif; }

    /* ===================== FIXED LEFT SIDEBAR LAYOUT ===================== */
    #app-layout {
      display: flex;
      min-height: 100vh;
    }

    /* Fixed sidebar (ซ่อนเริ่มต้นทุกขนาดหน้าจอ จนกว่าจะกดขีด 3) */
    #app-sidebar {
      width: 260px;
      flex-shrink: 0;
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      background: #fff;
      border-right: 1px solid #e2e8f0;
      box-shadow: 2px 0 8px 0 rgba(15,39,89,.06);
      display: flex;
      flex-direction: column;
      z-index: 40;
      transform: translateX(-100%);
      transition: transform .28s cubic-bezier(.4,0,.2,1);
    }
    #app-sidebar.sidebar-open {
      transform: translateX(0);
    }

    /* Content area (เต็มหน้าจอเริ่มต้น) */
    #app-content {
      margin-left: 0;
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
      transition: margin-left .28s cubic-bezier(.4,0,.2,1);
    }
    @media (min-width: 1024px) {
      #app-content.sidebar-open {
        margin-left: 260px;
      }
    }

    /* Sidebar nav active item */
    .sidebar-nav-btn.active {
      background: #eff6ff;
      color: #1d4ed8;
      font-weight: 700;
    }
    .sidebar-nav-btn:not(.active):hover {
      background: #f8fafc;
    }

    /* Scrollbar styling */
    #app-sidebar nav::-webkit-scrollbar { width: 4px; }
    #app-sidebar nav::-webkit-scrollbar-track { background: transparent; }
    #app-sidebar nav::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    /* แถวที่ยังไม่โชว์ในเว็บ (ฉบับร่าง / ซ่อน): สีเทาชัดเจน ตัวหนังสือจางลง และติดแถบเตือน */
    tr.doc-unpublished,
    tr.doc-unpublished td {
      background-color: #f1f5f9 !important; /* พื้นหลังสีเทา */
      color: #94a3b8 !important;
    }
    tr.doc-unpublished {
      opacity: 0.55 !important;
      border-left: 5px solid #64748b !important; /* แถบเทาเข้มชัดเจน */
    }
    tr.doc-unpublished:hover,
    tr.doc-unpublished:hover td {
      opacity: 0.9 !important;
      background-color: #e2e8f0 !important;
    }
    tr.doc-unpublished .doc-title-link {
      color: #64748b !important;
      text-decoration: line-through !important;
      text-decoration-color: #94a3b8 !important;
    }
    tr.doc-unpublished input[type="checkbox"] {
      opacity: 0.6;
    }

    /* Toggle switch smooth transitions */
    .switch-checkbox:checked + .switch-label {
      background-color: #10b981;
    }
    .switch-checkbox:checked + .switch-label .switch-dot {
      transform: translateX(100%);
    }

    /* Clean Form Row Styling */
    .form-row {
      display: flex;
      flex-direction: column;
      padding: 1.125rem 0;
      border-bottom: 1px solid #f1f5f9;
      gap: 0.5rem;
    }
    @media (min-width: 768px) {
      .form-row {
        flex-direction: row;
        align-items: flex-start;
        gap: 2rem;
      }
      .form-label-col {
        width: 13rem;
        flex-shrink: 0;
        padding-top: 0.375rem;
      }
      .form-input-col {
        flex: 1 1 0%;
      }
    }
  </style>
</head>
<body class="min-h-full bg-slate-50 text-slate-800 antialiased">

  <!-- Mobile Backdrop Overlay -->
  <div id="sidebar-backdrop" onclick="closeSidebarDrawer()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-30 hidden"></div>

  <!-- ========= APP LAYOUT WRAPPER ========= -->
  <div id="app-layout">

    <!-- ===================== FIXED LEFT SIDEBAR ===================== -->
    <aside id="app-sidebar">

      <!-- Sidebar Header (Logo + System Name) -->
      <div class="px-4 py-4 border-b border-slate-100 flex items-center gap-3 bg-slate-50/80 flex-shrink-0">
        <!-- Avatar -->
        <div id="sidebar-user-avatar" class="w-10 h-10 rounded-full bg-gradient-to-tr from-sky-500 to-royal-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm text-base font-bold">
          <i class="fa-solid fa-user-shield"></i>
        </div>
        <div class="min-w-0 flex-1">
          <div id="sidebar-user-name" class="font-bold text-slate-800 text-sm font-doc leading-tight truncate">-</div>
          <div id="sidebar-user-role" class="text-[11px] text-slate-500 font-doc truncate">เจ้าหน้าที่สารบรรณ</div>
        </div>
        <!-- Mobile close button -->
        <button type="button" onclick="closeSidebarDrawer()" class="ml-auto lg:hidden w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition flex items-center justify-center flex-shrink-0">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Navigation List -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">

        <button type="button" onclick="selectAppMenu('documents')" id="menu-nav-documents"
          class="sidebar-nav-btn active w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-royal-600 text-base"><i class="fa-solid fa-file-lines"></i></span>
            <span class="font-doc text-[13px]">การจัดการไฟล์ดาวน์โหลด</span>
          </div>
          <span id="tab-doc-badge" class="px-2 py-0.5 text-[10px] rounded-full bg-royal-100 text-royal-700 font-bold">14</span>
        </button>

        <button type="button" onclick="selectAppMenu('structure')" id="menu-nav-structure"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-sitemap"></i></span>
            <span class="font-doc text-[13px]">โครงสร้างสำนัก & หมวดหมู่</span>
          </div>
        </button>

        <button type="button" onclick="selectAppMenu('trash')" id="menu-nav-trash"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-trash-can-arrow-up"></i></span>
            <span class="font-doc text-[13px]">ถังขยะและกู้คืนเอกสาร</span>
          </div>
          <span id="nav-trash-badge" class="px-2 py-0.5 text-[10px] rounded-full bg-rose-100 text-rose-700 font-bold hidden">0</span>
        </button>

        <button type="button" onclick="selectAppMenu('account')" id="menu-nav-account"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-circle-user"></i></span>
            <span class="font-doc text-[13px]">ตั้งค่าบัญชีผู้ใช้งาน</span>
          </div>
        </button>

        <div class="my-2 mx-1 border-t border-slate-100"></div>

        <a href="https://circular.vayupak.net/vayupak/index" target="_blank" rel="noopener noreferrer" class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-landmark"></i></span>
            <span class="font-doc text-[13px]">หน้าหลักเว็บไซต์ (สป.กค.)</span>
          </div>
          <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400"></i>
        </a>

        <a href="https://circular.vayupak.net/vayupak/circular" target="_blank" rel="noopener noreferrer" class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-emerald-700 hover:bg-emerald-50">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-emerald-600 text-base"><i class="fa-solid fa-globe"></i></span>
            <span class="font-doc text-[13px] font-medium">หน้าหนังสือเวียน (vayupak.net)</span>
          </div>
          <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-emerald-500"></i>
        </a>

      </nav>

      <!-- Sidebar Footer (Logout) -->
      <div class="p-3 border-t border-slate-100 flex-shrink-0">
        <button type="button" onclick="vayupakLogout()" class="w-full flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition cursor-pointer">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>ออกจากระบบ</span>
        </button>
      </div>

    </aside>
    <!-- =================== END SIDEBAR =================== -->

    <!-- ============ RIGHT: KPI STRIP & MAIN CONTENT ============ -->
    <div id="app-content">

  <!-- 1. KPI DASHBOARD STRIP (สีน้ำเงินราชการตรงตามรูป #02449B) -->
  <div style="background-color: #02449b;" class="text-white border-b border-[#01357a] shadow-md sticky top-0 z-30">
    <div class="px-4 sm:px-6 py-4">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Left: Hamburger + Title + Desc -->
        <div class="flex items-center gap-3.5">
          <!-- Hamburger toggle: visible always, toggles sidebar on all screen sizes -->
          <button type="button" onclick="toggleSidebarDrawer(event)"
            class="w-9 h-9 rounded-xl bg-white/15 hover:bg-white/25 active:bg-white/30 text-white flex items-center justify-center border border-white/20 shadow-xs transition flex-shrink-0 cursor-pointer focus:outline-none"
            title="เปิด/ปิดเมนูด้านข้าง">
            <i class="fa-solid fa-bars text-base"></i>
          </button>
          <div>
            <h1 class="text-lg sm:text-xl font-bold text-white font-doc flex items-center gap-2">
              <span>ระบบจัดการหนังสือเวียนสำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี</span>
            </h1>
            <p class="text-xs text-sky-100 mt-0.5">
              สร้าง แก้ไข และจัดการหนังสือเวียนอิเล็กทรอนิกส์ เพื่อเผยแพร่ผ่านระบบหน้าเว็บไซต์หนังสือเวียน
            </p>
          </div>
        </div>

        <!-- Right: 4 KPI Cards in Contrast Solid Style -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
          <!-- Card 1: All Docs -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-royal-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-file-lines text-royal-600 text-[11px]"></i>
              <span>เอกสารทั้งหมด</span>
            </div>
            <div id="stat-total" class="text-xl font-extrabold text-slate-800 mt-0.5">14</div>
            <div class="text-[10px] text-slate-500">ในระบบ</div>
          </div>

          <!-- Card 2: Published -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-emerald-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-circle-check text-emerald-600 text-[11px]"></i>
              <span>เผยแพร่แล้ว</span>
            </div>
            <div id="stat-published" class="text-xl font-extrabold text-emerald-600 mt-0.5">14</div>
            <div class="text-[10px] text-emerald-700/80">สาธารณะ</div>
          </div>

          <!-- Card 3: Pinned -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-amber-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-thumbtack text-amber-600 text-[11px]"></i>
              <span>ปักหมุดแล้ว</span>
            </div>
            <div id="stat-pinned" class="text-xl font-extrabold text-amber-600 mt-0.5">5</div>
            <div class="text-[10px] text-amber-700/80">แสดงก่อน</div>
          </div>

          <!-- Card 4: Draft -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-slate-600 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-regular fa-file text-slate-500 text-[11px]"></i>
              <span>ฉบับร่าง</span>
            </div>
            <div id="stat-draft" class="text-xl font-extrabold text-slate-600 mt-0.5">0</div>
            <div class="text-[10px] text-slate-500">รอเผยแพร่</div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- 3. MAIN WORKSPACE -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 flex-1 w-full space-y-6">

    <!-- ========================================== -->
    <!-- VIEW 1: DOCUMENTS TABLE (หน้ารายการเอกสาร) -->
    <!-- ========================================== -->
    <section id="view-documents" class="space-y-6">

      <!-- Action Toolbar (ปุ่ม + เพิ่ม, ปุ่ม ลบ, ปุ่ม กรอง, ล้างการค้นหา) -->
      <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
          
          <!-- Primary Actions -->
          <div class="flex items-center gap-2 flex-wrap">
            <!-- + Add Button (Opens Full Creation Form View) -->
            <button onclick="openCreateDocView()" class="px-4 py-2 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow-md transition flex items-center gap-2">
              <i class="fa-solid fa-plus text-xs"></i>
              <span>เพิ่ม</span>
            </button>

            <!-- Delete Selected Button -->
            <button id="batch-delete-btn" onclick="confirmBatchDelete()" disabled class="px-3.5 py-2 bg-rose-50 text-rose-400 border border-rose-200 font-medium text-xs rounded-xl transition flex items-center gap-1.5 cursor-not-allowed">
              <i class="fa-regular fa-trash-can text-xs"></i>
              <span>ลบ (<span id="selected-count">0</span>)</span>
            </button>

            <!-- Toggle Filter Panel Button -->
            <button onclick="toggleFilterDrawer()" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-xs rounded-xl border border-slate-200 transition flex items-center gap-1.5">
              <i class="fa-solid fa-filter text-slate-500 text-xs"></i>
              <span>กรองข้อมูล</span>
              <i id="filter-chevron" class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-1 transition"></i>
            </button>

            <!-- Reset Filters -->
            <button onclick="resetAllFilters()" class="px-3.5 py-2 hover:bg-slate-100 text-slate-600 font-medium text-xs rounded-xl border border-transparent hover:border-slate-200 transition flex items-center gap-1.5">
              <i class="fa-solid fa-rotate-left text-slate-400 text-xs"></i>
              <span>ล้างข้อมูลการค้นหา</span>
            </button>

            <!-- Owner / Department Quick Filter -->
            <div class="inline-flex items-center gap-1 bg-slate-100 p-1 rounded-xl border border-slate-200 text-xs">
              <button type="button" id="owner-scope-all" onclick="setOwnerScope('all')" class="px-2.5 py-1.5 rounded-lg font-semibold bg-royal-600 text-white shadow-2xs transition">
                ทั้งหมด
              </button>
              <button type="button" id="owner-scope-mine" onclick="setOwnerScope('mine')" class="px-2.5 py-1.5 rounded-lg font-medium text-slate-600 hover:bg-white transition flex items-center gap-1">
                <i class="fa-regular fa-user text-[10px]"></i>
                <span>ที่ฉันอัปโหลด</span>
              </button>
              <button type="button" id="owner-scope-dept" onclick="setOwnerScope('dept')" class="px-2.5 py-1.5 rounded-lg font-medium text-slate-600 hover:bg-white transition flex items-center gap-1">
                <i class="fa-regular fa-building text-[10px]"></i>
                <span>ในส่วนงานของฉัน</span>
              </button>
            </div>
          </div>

          <!-- Quick Search Bar -->
          <div class="relative w-full lg:w-80">
            <input 
              type="text" 
              id="admin-search-input" 
              oninput="handleSearch(this.value)" 
              placeholder="ค้นหาชื่อไฟล์, เลขที่หนังสือ, ผู้สร้าง..." 
              class="w-full py-2 pl-9 pr-8 text-xs bg-slate-50 hover:bg-white focus:bg-white text-slate-800 placeholder-slate-400 rounded-xl border border-slate-200 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition"
            >
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-xs text-slate-400"></i>
            <button id="admin-search-clear" onclick="clearSearch()" class="hidden absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 text-xs">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

        </div>

        <!-- Collapsible Filter Drawer -->
        <div id="filter-drawer" class="hidden pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
          <div>
            <label class="block text-[11px] font-medium text-slate-500 mb-1">หมวดหมู่เอกสาร</label>
            <select id="filter-category" onchange="applyFilters()" class="w-full p-2 bg-slate-50 rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-sky-500">
              <option value="all">ทุกหมวดหมู่</option>
              <option value="ประกาศ/คำสั่ง">ประกาศ/คำสั่ง</option>
              <option value="แต่งตั้งคณะกรรมการ">แต่งตั้งคณะกรรมการ</option>
              <option value="ฝึกอบรม/สัมมนา">ฝึกอบรม/สัมมนา</option>
              <option value="หนังสือเวียนทั่วไป">หนังสือเวียนทั่วไป</option>
            </select>
          </div>
          <div>
            <label class="block text-[11px] font-medium text-slate-500 mb-1">หน่วยงานเจ้าของเรื่อง</label>
            <select id="filter-department" onchange="applyFilters()" class="w-full p-2 bg-slate-50 rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-sky-500">
              <option value="all">ทุกหน่วยงาน</option>
              <option value="สำนักงานปลัดกระทรวงการคลัง">สำนักงานปลัดกระทรวงการคลัง</option>
              <option value="กองคลัง สำนักงานปลัดกระทรวงการคลัง">กองคลัง สำนักงานปลัดกระทรวงการคลัง</option>
              <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
              <option value="สำนักงานเศรษฐกิจการคลัง">สำนักงานเศรษฐกิจการคลัง</option>
              <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
              <option value="สำนักงาน ป.ป.ช.">สำนักงาน ป.ป.ช.</option>
            </select>
          </div>
          <div>
            <label class="block text-[11px] font-medium text-slate-500 mb-1">สถานะ / การปักหมุด</label>
            <select id="filter-status" onchange="applyFilters()" class="w-full p-2 bg-slate-50 rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-sky-500">
              <option value="all">สถานะทั้งหมด</option>
              <option value="pending">รอ ผอ.ลงนาม</option>
              <option value="scheduled">ตั้งเวลาขึ้นหน้าเว็บ (รอถึงเวลา)</option>
              <option value="published">เผยแพร่แล้ว</option>
              <option value="vayupak_on">เผยแพร่บน vayupak.net ด้วย</option>
              <option value="vayupak_off">เฉพาะหน้า สป.กค. เท่านั้น</option>
              <option value="pinned">เฉพาะที่ปักหมุด</option>
              <option value="draft">ฉบับร่าง / ยังไม่ขึ้นหน้าเว็บ</option>
            </select>
          </div>
        </div>

      </div>

      <!-- Director Pending Approval Banner (กรอบแจ้งเตือนเอกสารที่รอ ผอ.ลงนามอนุมัติ) -->
      <div id="director-pending-banner" class="bg-gradient-to-r from-amber-50 via-yellow-50/40 to-white rounded-2xl border border-amber-200/90 shadow-2xs p-4 sm:p-4.5 transition">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-amber-100 pb-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center text-lg shadow-2xs flex-shrink-0">
              <i class="fa-solid fa-file-signature"></i>
            </div>
            <div>
              <div class="flex items-center gap-2 flex-wrap">
                <h3 class="text-sm font-bold text-amber-950 font-doc">
                  เอกสารที่รอ ผอ.สำนัก/กอง ลงนามอนุมัติ
                </h3>
                <span class="bg-amber-500 text-white text-[11px] font-bold px-2 py-0.5 rounded-full shadow-2xs flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                  <span id="director-pending-count">0</span> เรื่อง
                </span>
              </div>
              <p class="text-xs text-amber-800/80 mt-0.5">
                รายการหนังสือเวียนที่ส่งเข้าคิวพิจารณาแล้ว อยู่ระหว่างรอผู้อำนวยการสำนัก/กองลงนามอนุมัติเผยแพร่
              </p>
            </div>
          </div>
          <span class="inline-flex items-center gap-1.5 text-[11px] text-amber-800 font-semibold bg-amber-100/80 px-2.5 py-1 rounded-lg border border-amber-200 self-end sm:self-auto">
            <i class="fa-solid fa-clock text-amber-600"></i>
            <span>สถานะ: รอ ผอ.ลงนาม</span>
          </span>
        </div>

        <div id="director-pending-list" class="mt-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
        </div>
      </div>

      <!-- Director Revision Notification Banner (กรอบแจ้งเตือนเอกสารที่ ผอ. ส่งกลับมาให้แก้ไข) -->
      <div id="director-revision-banner" class="bg-gradient-to-r from-rose-50 via-amber-50/40 to-white rounded-2xl border border-rose-200/90 shadow-2xs p-4 sm:p-4.5 transition">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-rose-100 pb-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-600 to-amber-500 text-white flex items-center justify-center text-lg shadow-2xs flex-shrink-0">
              <i class="fa-solid fa-rotate-left"></i>
            </div>
            <div>
              <div class="flex items-center gap-2 flex-wrap">
                <h3 class="text-sm font-bold text-rose-950 font-doc">
                  เอกสารที่ ผอ.ส่วน ส่งกลับมาให้แก้ไข
                </h3>
                <span class="bg-rose-600 text-white text-[11px] font-bold px-2 py-0.5 rounded-full shadow-2xs flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                  <span id="director-revision-count">0</span> เรื่อง
                </span>
              </div>
              <p class="text-xs text-rose-800/80 mt-0.5">
                กรุณาตรวจสอบข้อเสนอแนะจาก ผอ.ส่วน และกดแก้ไขเอกสารเพื่อส่งพิจารณาใหม่
              </p>
            </div>
          </div>
          <span class="inline-flex items-center gap-1.5 text-[11px] text-rose-700 font-semibold bg-rose-100/80 px-2.5 py-1 rounded-lg border border-rose-200 self-end sm:self-auto">
            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
            <span>สถานะ: รอเจ้าหน้าที่แก้ไข</span>
          </span>
        </div>

        <div id="director-revision-list" class="mt-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
        </div>
      </div>

      <!-- Main Data Table -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead class="sticky top-0 z-10">
              <tr class="bg-slate-800 text-white text-[11px] uppercase tracking-wider font-semibold">
                <th class="py-3 px-2 text-center w-9">
                  <input type="checkbox" id="check-all" onchange="toggleSelectAll(this)" class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 cursor-pointer">
                </th>
                <th class="py-3 px-2 text-center w-10 text-slate-300">#</th>
                <th class="py-3 px-2 text-center w-14">ภาษา</th>
                <th class="py-3 px-3 min-w-[180px]">ชื่อไฟล์ / ชื่อเอกสาร</th>
                <th class="py-3 px-2 min-w-[110px]">ชื่อหมวดหมู่</th>
                <th class="py-3 px-2 text-center w-14">ปักหมุด</th>
                <th class="py-3 px-2 text-center w-14">สถานะ</th>
                <th class="py-3 px-2 text-center w-20">vayupak.net</th>
                <th class="py-3 px-2 whitespace-nowrap">วันที่สร้าง</th>
                <th class="py-3 px-2 whitespace-nowrap">สร้างโดย</th>
                <th class="py-3 px-2 whitespace-nowrap">วันที่แก้ไข</th>
                <th class="py-3 px-3 pr-4 text-center w-32">จัดการ</th>
              </tr>
            </thead>
            <tbody id="document-table-body" class="divide-y divide-slate-100 text-xs text-slate-700">
              <!-- Rendered dynamically by JavaScript -->
            </tbody>
          </table>
        </div>

        <!-- Table Footer: Pagination & Counter -->
        <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 bg-slate-50/60">
          <div>
            แสดงผล <span id="page-start" class="font-bold text-slate-800">1</span> - <span id="page-end" class="font-bold text-slate-800">10</span> จากทั้งหมด <span id="total-items" class="font-bold text-slate-800">14</span> รายการ
          </div>
          <div class="flex items-center gap-1.5" id="pagination-controls">
            <!-- Rendered by JS -->
          </div>
        </div>

      </div>

    </section>

    <!-- ========================================================================= -->
    <!-- VIEW 2: CREATE / EDIT DOCUMENT VIEW (ตามรูปแบบภาพเป๊ะๆ + แบ่งหมวดหมู่) -->
    <!-- ========================================================================= -->
    <section id="view-create-document" class="hidden space-y-6">
      
      <!-- View Header with Breadcrumbs & Action Buttons -->
      <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 text-xs text-slate-500 mb-1.5">
            <button onclick="closeCreateDocView()" class="hover:text-royal-700 flex items-center gap-1 font-medium transition text-royal-600">
              <i class="fa-solid fa-arrow-left text-[11px]"></i>
              <span>การจัดการไฟล์ดาวน์โหลด</span>
            </button>
            <span class="text-slate-300">/</span>
            <span id="breadcrumb-current-action" class="text-slate-700 font-medium">การสร้างเอกสารดาวน์โหลด</span>
          </div>
          <h1 id="create-view-title" class="text-xl sm:text-2xl font-bold text-slate-900 font-doc">
            การสร้างเอกสารดาวน์โหลด
          </h1>
          <p id="create-view-subtitle" class="text-xs sm:text-sm text-slate-500 mt-0.5">
            การจัดการการสร้างเอกสารดาวน์โหลด
          </p>
        </div>
      </div>

      <!-- Approval Requirement Switcher (เอกสารนี้ต้องให้ ผอ.ส่วน กดอนุมัติไหม) -->
      <div class="bg-white rounded-2xl border-2 border-amber-300 shadow-2xs p-4 sm:p-5 transition-all">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          
          <div class="flex items-start sm:items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-400 text-white flex items-center justify-center text-xl shadow-xs flex-shrink-0">
              <i class="fa-solid fa-user-check"></i>
            </div>
            <div>
              <div class="flex items-center gap-2 flex-wrap">
                <span class="font-bold text-slate-900 text-sm sm:text-base font-doc">
                  เอกสารนี้ต้องให้ ผอ.ส่วน กดอนุมัติไหม?
                </span>
                <span id="badge-approval-state" class="bg-sky-100 text-sky-900 text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-sky-300 flex items-center gap-1">
                  <i class="fa-solid fa-bolt text-[10px] text-sky-600"></i>
                  <span>เผยแพร่ทันที (ไม่ต้องอนุมัติ)</span>
                </span>
              </div>
              <p class="text-xs text-slate-500 mt-0.5">
                เลือกว่าต้องส่งเข้าคิวพิจารณาของผู้อำนวยการส่วนก่อนขึ้นหน้าเว็บไซต์ หรือสามารถเผยแพร่ได้ทันที
              </p>
            </div>
          </div>

          <!-- Buttons: ต้องให้ ผอ.ส่วน กดอนุมัติ / ไม่ต้อง (เผยแพร่ทันที) -->
          <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-2xl border border-slate-200 self-start sm:self-auto">
            <button 
              type="button" 
              id="opt-approval-yes" 
              onclick="toggleApprovalRequired(true)" 
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/80 transition flex items-center gap-2"
            >
              <i class="fa-solid fa-circle-check text-xs"></i>
              <span>ต้องให้ ผอ.ส่วน กดอนุมัติ</span>
            </button>
            <button 
              type="button" 
              id="opt-approval-no" 
              onclick="toggleApprovalRequired(false)" 
              class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-gradient-to-r from-sky-600 to-royal-600 text-white shadow-xs"
            >
              <i class="fa-solid fa-bolt text-xs"></i>
              <span>ไม่ต้อง (เผยแพร่ทันที)</span>
            </button>
          </div>

        </div>

        <input type="hidden" id="form-requires-approval" value="no">

      </div>

      <!-- Main Creation Form Card -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-6 md:p-8">
        <form id="create-doc-form" onsubmit="event.preventDefault(); submitCreateDocForm();" class="space-y-1 text-xs">
          <input type="hidden" id="form-edit-id" value="">

          <!-- Row 1: หมวดหมู่ของเอกสาร (ตามรูปภาพ) -->
          <div class="form-row">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              หมวดหมู่ของเอกสาร <span class="text-rose-500">*</span>
            </label>
            <div class="form-input-col space-y-1">
              <select 
                id="form-full-category" 
                required 
                onchange="handleCategorySelection(this.value)"
                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition cursor-pointer"
              >
                <option value="">เลือกหมวดหมู่</option>
                <option value="ประกาศ/คำสั่ง">ประกาศ/คำสั่ง</option>
                <option value="แต่งตั้งคณะกรรมการ">แต่งตั้งคณะกรรมการ</option>
                <option value="ฝึกอบรม/สัมมนา">ฝึกอบรม/สัมมนา</option>
                <option value="หนังสือเวียนทั่วไป">หนังสือเวียนทั่วไป</option>
              </select>
              <p class="text-[11px] text-slate-400">เลือกหมวดหมู่สำหรับไฟล์ดาวน์โหลดนี้</p>
            </div>
          </div>

          <!-- Row 1.5: หมวดหมู่ย่อยของเอกสาร -->
          <div id="row-sub-category" class="form-row hidden bg-slate-50/60 -mx-6 md:-mx-8 px-6 md:px-8 py-4 border-b border-slate-100 transition-all">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              หมวดหมู่ย่อย
            </label>
            <div class="form-input-col space-y-1">
              <select 
                id="form-full-sub-category" 
                onchange="window.vayupakUpdateCategoryDestinationHint && window.vayupakUpdateCategoryDestinationHint()"
                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition cursor-pointer"
              >
                <option value="">เลือกหมวดหมู่ย่อย</option>
              </select>
              <p class="text-[11px] text-slate-400">เลือกหมวดหมู่ย่อยที่สอดคล้องกับหมวดหมู่หลัก</p>
              <div id="category-destination-hint" class="hidden mt-1.5"></div>
            </div>
          </div>

          <!-- Row: DYNAMIC CATEGORY FIELD (แยกช่อง เลขที่หนังสือ + ลงวันที่ ลว. ของหนังสือ แต่แสดงหน้าเว็บรวมในกรอบเดียว) -->
          <div id="row-dynamic-number" class="form-row bg-sky-50/40 -mx-6 md:-mx-8 px-6 md:px-8 py-4 transition-all duration-300 border-y border-sky-100">
            <label id="dynamic-number-label" class="form-label-col font-medium text-royal-900 text-xs sm:text-sm flex items-center gap-1.5">
              <span>เลขที่หนังสือ / ลว.</span>
            </label>
            <div class="form-input-col space-y-2">
              <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-7 space-y-1">
                  <label for="form-full-doc-no" class="block text-[11px] font-semibold text-royal-900">เลขที่หนังสือ</label>
                  <input 
                    type="text" 
                    id="form-full-doc-no" 
                    oninput="updateDocNoDatePreview()"
                    placeholder="เช่น ที่ พน 0604/ว 2246" 
                    class="w-full px-3.5 py-2.5 bg-white border border-sky-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition"
                  >
                  <p id="dynamic-number-hint" class="text-[11px] text-sky-700 font-medium">
                    ตัวอย่าง ที่ พน 0604/ว 2246
                  </p>
                </div>
                <div class="sm:col-span-5 space-y-1">
                  <label for="form-full-date-picker" class="block text-[11px] font-semibold text-royal-900">ลงวันที่ (ลว.)</label>
                  <div class="relative">
                    <input 
                      type="date" 
                      id="form-full-date-picker" 
                      class="w-full pl-10 pr-3 py-2.5 bg-white border border-sky-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition cursor-pointer font-medium"
                      onchange="onDocDatePicked(this.value)"
                    >
                    <i class="fa-regular fa-calendar absolute left-3.5 top-3 text-sky-500 text-sm pointer-events-none"></i>
                    <input type="hidden" id="form-full-date" value="">
                  </div>
                  <p class="text-[11px] text-slate-500">
                    วันที่ลงในหนังสือ (ไม่ใช่วันที่อัปโหลด)
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Row 4: ชื่อเอกสาร (ตามรูปภาพ) -->
          <div class="form-row">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              ชื่อเอกสาร <span class="text-rose-500">*</span>
            </label>
            <div class="form-input-col space-y-1">
              <input 
                type="text" 
                id="form-full-title" 
                required 
                placeholder="กรุณาระบุชื่อเอกสาร หากไม่ได้ระบุระบบจะนำชื่อไฟล์มาใช้แทน" 
                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition font-doc"
              >
              <p class="text-[11px] text-slate-400">
                กรุณาระบุชื่อเอกสาร หากไม่ได้ระบุระบบจะนำชื่อไฟล์มาใช้แทนอัตโนมัติ
              </p>
            </div>
          </div>

          <!-- หน่วยงานเจ้าของเรื่อง & ความเร่งด่วน -->
          <div class="form-row">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              หน่วยงาน / ความเร่งด่วน
            </label>
            <div class="form-input-col grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-[11px] font-medium text-slate-500 mb-1">กระทรวง / สังกัดหลัก</label>
                <div class="flex items-center gap-1.5">
                  <div class="relative flex items-center flex-1 min-w-0">
                    <input type="text" id="form-full-ministry" list="ministry-options-list" placeholder="พิมพ์ค้นหา หรือพิมพ์เพิ่มกระทรวงใหม่..." class="w-full pl-3 pr-8 py-2 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                    <button type="button" tabindex="-1" onclick="const i=document.getElementById('form-full-ministry');i?.focus();" class="absolute right-2 text-slate-400 hover:text-slate-600 p-1" title="แสดงรายการกระทรวง">
                      <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>
                  </div>
                  <button type="button" onclick="const btn=this,inp=document.getElementById('form-full-ministry'),dl=document.getElementById('ministry-options-list'),v=(inp?.value||'').trim();if(!v){inp?.classList.remove('border-slate-300');inp?.classList.add('border-emerald-500','ring-2','ring-emerald-200','bg-emerald-50/40');if(inp)inp.placeholder='พิมพ์ชื่อกระทรวงใหม่ที่นี่...';inp?.focus();return;}inp?.classList.remove('border-emerald-500','ring-2','ring-emerald-200','bg-emerald-50/40');inp?.classList.add('border-slate-300');if(dl&&!Array.from(dl.options).some(o=>o.value===v)){const opt=document.createElement('option');opt.value=v;dl.appendChild(opt);}btn.innerHTML='<i class=\'fa-solid fa-check\'></i>';btn.className='px-2.5 py-2 rounded-xl bg-emerald-500 text-white border border-emerald-500 text-xs font-bold transition shrink-0';setTimeout(()=>{btn.innerHTML='<i class=\'fa-solid fa-plus\'></i>';btn.className='px-2.5 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition shrink-0';},2000);if(typeof showToast==='function')showToast('เพิ่มกระทรวง \"'+v+'\" แล้ว','success');" title="เพิ่มกระทรวงใหม่" class="px-2.5 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition shrink-0"><i class="fa-solid fa-plus"></i></button>
                </div>
                <datalist id="ministry-options-list">
                  <option value="กระทรวงการคลัง"></option>
                  <option value="กระทรวงศึกษาธิการ"></option>
                  <option value="กระทรวงมหาดไทย"></option>
                  <option value="กระทรวงสาธารณสุข"></option>
                  <option value="กระทรวงยุติธรรม"></option>
                  <option value="กระทรวงพาณิชย์"></option>
                  <option value="กระทรวงเกษตรและสหกรณ์"></option>
                  <option value="กระทรวงคมนาคม"></option>
                  <option value="กระทรวงพลังงาน"></option>
                  <option value="กระทรวงอุตสาหกรรม"></option>
                  <option value="กระทรวงแรงงาน"></option>
                  <option value="กระทรวงวัฒนธรรม"></option>
                  <option value="กระทรวงการต่างประเทศ"></option>
                  <option value="กระทรวงกลาโหม"></option>
                  <option value="กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม"></option>
                  <option value="กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม"></option>
                  <option value="สำนักนายกรัฐมนตรี"></option>
                  <option value="หน่วยงานอิสระ / อื่นๆ"></option>
                </datalist>
              </div>
              <div>
                <label class="block text-[11px] font-medium text-slate-500 mb-1">กรม/สำนัก</label>
                <select id="form-full-department" onfocus="this.dataset.prevValue = this.value" onchange="window.vayupakHandleDeptSelectChange(this)" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500">
                  <option value="__ADD_NEW_DEPT__">+ เพิ่มหน่วยงานเจ้าของเรื่องใหม่...</option>
                  <option value="สำนักงานปลัดกระทรวงการคลัง" selected>สำนักงานปลัดกระทรวงการคลัง</option>
                  <option value="กองคลัง สำนักงานปลัดกระทรวงการคลัง">กองคลัง สป.กค.</option>
                  <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
                  <option value="สำนักงานเศรษฐกิจการคลัง">สำนักงานเศรษฐกิจการคลัง</option>
                  <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
                  <option value="กรมสรรพสามิต">กรมสรรพสามิต</option>
                  <option value="สำนักงาน ป.ป.ช.">สำนักงาน ป.ป.ช.</option>
                </select>
              </div>
              <div>
                <label class="block text-[11px] font-medium text-slate-500 mb-1">ชั้นความเร็ว</label>
                <select id="form-full-urgency" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500">
                  <option value="ปกติ">ปกติ</option>
                  <option value="ด่วน">ด่วน</option>
                  <option value="ด่วนมาก">ด่วนมาก</option>
                  <option value="ด่วนที่สุด">ด่วนที่สุด</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Row 5: รายละเอียดเอกสาร (ตามรูปภาพ) -->
          <div class="form-row">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm flex flex-col gap-1.5">
              <span>รายละเอียดเอกสาร</span>
              <button type="button" onclick="autoSummarizeFromSelectedFile(true)" class="self-start px-2.5 py-1 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-[11px] font-semibold flex items-center gap-1 transition" title="สกัดและสรุปใจความสำคัญจากไฟล์ที่แนบ (ประมวลผลภายในเครื่อง 100%)">
                <i class="fa-solid fa-wand-magic-sparkles text-[10px]"></i>
                <span>สรุปจากไฟล์</span>
              </button>
            </label>
            <div class="form-input-col space-y-1">
              <textarea 
                id="form-full-desc" 
                rows="4" 
                placeholder="กรุณาระบุรายละเอียดเอกสาร" 
                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition leading-relaxed font-doc"
              ></textarea>
              <p class="text-[11px] text-slate-400">สรุปใจความสำคัญหรือรายละเอียดของเอกสารฉบับนี้</p>
            </div>
          </div>

          <!-- Row 6: Note (ตามรูปภาพ) -->
          <div class="form-row">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              Note
            </label>
            <div class="form-input-col space-y-1">
              <textarea 
                id="form-full-note" 
                rows="3" 
                placeholder="รายละเอียดไฟล์, คำอธิบายของไฟล์, หรือ บ่งบอกลักษณะของไฟล์ว่าเกี่ยวกับอะไรเพื่อไว้ใช้ค้นหาในภายหลัง ซึ่งข้อมูลนี้จะแสดงในหลังบ้านเท่านั้น" 
                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition leading-relaxed"
              ></textarea>
              <p class="text-[11px] text-slate-400">
                รายละเอียดไฟล์, คำอธิบายของไฟล์, หรือ บ่งบอกลักษณะของไฟล์ว่าเกี่ยวกับอะไรเพื่อไว้ใช้ค้นหาในภายหลัง ซึ่งข้อมูลนี้จะแสดงในหลังบ้านเท่านั้น
              </p>
            </div>
          </div>

          <!-- Row 7: เลือกภาษา (ตามรูปภาพ) -->
          <div class="form-row">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              เลือกภาษา
            </label>
            <div class="form-input-col space-y-1">
              <select 
                id="form-full-lang" 
                class="w-full max-w-xs px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition cursor-pointer"
              >
                <option value="แสดงทั้งหมด">แสดงทั้งหมด</option>
                <option value="ภาษาไทย">ภาษาไทย (TH)</option>
                <option value="English">English (EN)</option>
              </select>
              <p class="text-[11px] text-slate-400">กำหนดภาษาของเอกสารสำหรับตัวกรองบนเว็บไซต์</p>
            </div>
          </div>

          <!-- Row 9: ระยะเวลากิจกรรม (เช่น วันที่จัดอบรม, วันเปิดรับสมัคร) ด้วยปฏิทินเลือกวันที่ -->
          <div class="form-row bg-amber-50/40 -mx-6 md:-mx-8 px-6 md:px-8 py-5 border-y border-amber-200/80 transition-all">
            <label class="form-label-col font-medium text-amber-950 text-xs sm:text-sm flex flex-col gap-1">
              <span class="flex items-center gap-1.5 font-semibold">
                <i class="fa-solid fa-calendar-days text-amber-600"></i>
                <span>ระยะเวลากิจกรรม</span>
              </span>
              <span class="text-[11px] text-amber-700 font-normal">
                (เช่น วันที่จัดอบรม, วันเปิดรับสมัคร)
              </span>
            </label>
            <div class="form-input-col space-y-3">
              
              <!-- ตัวเลือกว่าจะระบุเวลาหรือไม่ (เริ่มต้น: ไม่ระบุเวลา) -->
              <div class="flex items-center gap-2 flex-wrap">
                <button type="button" onclick="setPeriodHasTime(false)" id="btn-period-none" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition border border-slate-300 bg-slate-700 text-white shadow-2xs flex items-center gap-1.5">
                  <i class="fa-solid fa-ban text-[11px]"></i>
                  <span>ไม่ระบุเวลา</span>
                </button>

                <button type="button" onclick="setPeriodHasTime(true)" id="btn-period-enable" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border border-amber-300 bg-white hover:bg-amber-50 text-amber-900 shadow-2xs flex items-center gap-1.5">
                  <i class="fa-regular fa-calendar-plus text-amber-600"></i>
                  <span>ระบุระยะเวลา</span>
                </button>
              </div>

              <!-- กล่องกรอกวันที่ (แสดงเมื่อกด "ระบุระยะเวลา") -->
              <div id="period-inputs-wrapper" class="hidden space-y-3 pt-1">
                
                <!-- ตัวเลือกโหมดปฏิทิน -->
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="text-[11px] font-medium text-amber-900">รูปแบบ:</span>
                  <button type="button" onclick="setPeriodMode('range')" id="period-mode-btn-range" class="px-3 py-1 rounded-lg text-xs font-semibold transition border border-amber-300 bg-amber-500 text-white shadow-2xs flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar-days text-[11px]"></i> ช่วงวันที่ (เริ่มต้น - สิ้นสุด)
                  </button>
                  <button type="button" onclick="setPeriodMode('single')" id="period-mode-btn-single" class="px-3 py-1 rounded-lg text-xs font-medium transition border border-amber-200 bg-white text-slate-700 hover:bg-amber-50 flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar-check text-amber-600 text-[11px]"></i> วันเดียว
                  </button>
                </div>

                <!-- ช่องเลือกปฏิทินแบบช่วงวันที่ (Range) -->
                <div id="period-range-container" class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-xl">
                  <div>
                    <label class="block text-[11px] font-medium text-amber-900 mb-1 flex items-center gap-1">
                      <i class="fa-regular fa-calendar-plus text-amber-600"></i> วันที่เริ่มต้น:
                    </label>
                    <div class="relative">
                      <input 
                        type="date" 
                        id="form-period-start" 
                        class="w-full pl-9 pr-3 py-2 bg-white border border-amber-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition cursor-pointer font-medium"
                        onchange="updatePeriodFromPickers()"
                      >
                      <i class="fa-regular fa-calendar absolute left-3 top-2.5 text-amber-500 text-xs pointer-events-none"></i>
                    </div>
                  </div>

                  <div>
                    <label class="block text-[11px] font-medium text-amber-900 mb-1 flex items-center gap-1">
                      <i class="fa-regular fa-calendar-check text-amber-600"></i> ถึงวันที่ (สิ้นสุด):
                    </label>
                    <div class="relative">
                      <input 
                        type="date" 
                        id="form-period-end" 
                        class="w-full pl-9 pr-3 py-2 bg-white border border-amber-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition cursor-pointer font-medium"
                        onchange="updatePeriodFromPickers()"
                      >
                      <i class="fa-regular fa-calendar absolute left-3 top-2.5 text-amber-500 text-xs pointer-events-none"></i>
                    </div>
                  </div>
                </div>

                <!-- ช่องเลือกปฏิทินแบบวันเดียว (Single Date) -->
                <div id="period-single-container" class="hidden max-w-xs">
                  <label class="block text-[11px] font-medium text-amber-900 mb-1 flex items-center gap-1">
                    <i class="fa-regular fa-calendar-check text-amber-600"></i> วันที่จัดกิจกรรม / กำหนดการ:
                  </label>
                  <div class="relative">
                    <input 
                      type="date" 
                      id="form-period-single" 
                      class="w-full pl-9 pr-3 py-2 bg-white border border-amber-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition cursor-pointer font-medium"
                      onchange="updatePeriodFromPickers()"
                    >
                    <i class="fa-regular fa-calendar absolute left-3 top-2.5 text-amber-500 text-xs pointer-events-none"></i>
                  </div>
                </div>

                <!-- สรุปผลการเลือก และ ป้ายแสดงผลบนหน้าเว็บ -->
                <div class="p-3 bg-white rounded-xl border border-amber-200 shadow-2xs space-y-2">
                  <div class="flex items-center justify-between gap-2 flex-wrap">
                    <span class="text-[11px] text-amber-900 font-semibold flex items-center gap-1.5">
                      <i class="fa-solid fa-tag text-amber-600"></i>
                      <span>ข้อความแสดงผลบนหน้าเว็บไซต์:</span>
                    </span>
                    <span id="period-badge-preview" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold shadow-2xs">
                      <i class="fa-regular fa-calendar-days text-amber-600"></i>
                      <span id="period-display-text">ไม่ได้ระบุระยะเวลา</span>
                    </span>
                  </div>

                  <!-- Input สำหรับข้อความสมบูรณ์ที่ส่งขึ้นหน้าเว็บ (แก้ไขได้อิสระ) -->
                  <input 
                    type="text" 
                    id="form-full-period" 
                    placeholder="เช่น 10 พ.ย. 2569 - 15 ธ.ค. 2569 หรือ สิ้นสุด 30 พ.ย. 2569" 
                    class="w-full px-3 py-2 bg-amber-50/30 border border-amber-200 rounded-lg text-slate-800 text-xs focus:outline-none focus:border-amber-500 transition font-sans"
                    oninput="onPeriodManualChange(this.value)"
                  >
                  
                  <p class="text-[10.5px] text-amber-800/80 leading-relaxed">
                    💡 เมื่อเลือกวันที่จากปฏิทิน ระบบจะแปลงเป็นปี พ.ศ. ให้โดยอัตโนมัติ และจะไปแสดงเป็นป้ายกำกับระยะเวลาบนหน้าเว็บไซต์
                  </p>
                </div>

              </div>

            </div>
          </div>

          <!-- ประเภทของเอกสาร (ดรอปดาวน์: 1.ไฟล์ 2.ลิงก์ 3.ไฟล์และลิงก์) -->
          <div class="form-row">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              ประเภทของเอกสาร <span class="text-rose-500">*</span>
            </label>
            <div class="form-input-col space-y-2">
              <div class="relative max-w-sm">
                <select 
                  id="form-full-doc-type" 
                  name="doc_type"
                  class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition cursor-pointer font-medium"
                  onchange="handleDocTypeChange(this.value)"
                >
                  <option value="file">ไฟล์ (ดาวน์โหลด PDF / แนบไฟล์)</option>
                  <option value="link">ลิงก์ (URL ลิงก์ภายนอก / เว็บไซต์)</option>
                  <option value="both">ไฟล์และลิงก์ (มีทั้งไฟล์ดาวน์โหลดและลิงก์ภายนอก)</option>
                </select>
              </div>
              <p class="text-[11px] text-slate-400">เลือกว่าเอกสารนี้เป็นไฟล์ดาวน์โหลด ลิงก์ภายนอก หรือมีทั้งไฟล์และลิงก์</p>
            </div>
          </div>

          <!-- ไฟล์ดาวน์โหลด (แสดงเมื่อเลือกประเภท "ไฟล์") -->
          <div id="row-file-upload" class="form-row bg-rose-50/20 -mx-6 md:-mx-8 px-6 md:px-8 py-4 border-y border-rose-100/60 transition-all">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm flex items-center gap-1.5">
              <span>ไฟล์ดาวน์โหลด</span> <span class="text-rose-500">*</span>
            </label>
            <div class="form-input-col space-y-2">
              <div 
                id="form-full-drop-zone" 
                onclick="document.getElementById('form-full-file-input').click()" 
                class="border-2 border-dashed border-sky-300 hover:border-sky-500 bg-sky-50/40 hover:bg-sky-50/70 rounded-2xl p-6 text-center cursor-pointer transition"
              >
                <input type="file" id="form-full-file-input" accept=".pdf,.doc,.docx" class="hidden" onchange="handleFullFileSelect(event)">
                
                <div id="full-drop-idle">
                  <div class="w-12 h-12 rounded-full bg-white shadow-xs flex items-center justify-center mx-auto text-2xl text-rose-500 mb-2 border border-sky-100">
                    <i class="fa-solid fa-file-pdf"></i>
                  </div>
                  <div class="font-semibold text-slate-700 text-xs sm:text-sm">
                    คลิกเพื่อเลือกไฟล์ หรือลากไฟล์มาวางที่นี่
                  </div>
                  <div class="text-[11px] text-slate-400 mt-1">
                    รองรับไฟล์ PDF, DOC, DOCX (ขนาดสูงสุด 50 MB)
                  </div>
                </div>

                <div id="full-drop-selected" class="hidden flex items-center justify-between gap-3 bg-white p-3.5 rounded-xl border border-sky-200 shadow-2xs">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xl flex-shrink-0">
                      <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div class="text-left">
                      <div id="full-file-name" class="font-bold text-slate-800 text-xs sm:text-sm truncate max-w-sm">document.pdf</div>
                      <div id="full-file-size" class="text-[11px] text-slate-400">1.8 MB</div>
                    </div>
                  </div>
                  <button type="button" onclick="removeFullSelectedFile(event)" class="text-slate-400 hover:text-rose-600 px-3 py-1.5 rounded-lg hover:bg-slate-50 transition" title="นำไฟล์ออก">
                    <i class="fa-solid fa-xmark text-sm"></i>
                  </button>
                </div>
              </div>
              <p class="text-[11px] text-slate-400">
                เมื่อเลือกไฟล์ หากยังไม่ได้ระบุชื่อเอกสาร ระบบจะดึงชื่อไฟล์มาใส่ในช่อง "ชื่อเอกสาร" ให้อัตโนมัติ
              </p>
            </div>
          </div>

          <!-- ลิงก์เอกสาร / URL (แสดงเมื่อเลือกประเภท "ลิงก์") -->
          <div id="row-link-url" class="form-row hidden bg-emerald-50/40 -mx-6 md:-mx-8 px-6 md:px-8 py-4 border-y border-emerald-100 transition-all">
            <label class="form-label-col font-medium text-emerald-900 text-xs sm:text-sm flex items-center gap-1.5">
              <span>ลิงก์เอกสาร / URL</span> <span class="text-rose-500">*</span>
            </label>
            <div class="form-input-col space-y-1">
              <div class="relative">
                <input 
                  type="url" 
                  id="form-full-link-url" 
                  placeholder="https://... เช่น https://mof.go.th/service/form1" 
                  class="w-full pl-9 pr-3.5 py-2.5 bg-white border border-emerald-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition"
                >
                <i class="fa-solid fa-link absolute left-3 top-3 text-emerald-500 text-xs"></i>
              </div>
              <p class="text-[11px] text-emerald-700 font-medium">
                เมื่อผู้ใช้งานคลิกที่ปุ่มในหน้าเว็บไซต์ จะเปลี่ยนเป็นปุ่ม "เปิดลิงก์" และนำไปยัง URL นี้ในแท็บใหม่
              </p>
            </div>
          </div>

          <!-- ขอบเขตการเผยแพร่เอกสาร (แสดงเฉพาะในหมวดหมู่ที่เลือก หรือ ทั้งหมวดที่เลือกและหน้าหนังสือเวียนทั้งหมด) -->
          <div id="row-display-scope" class="form-row bg-sky-50/50 -mx-6 md:-mx-8 px-6 md:px-8 py-4 border-y border-sky-100 transition-all">
            <label class="form-label-col font-medium text-slate-800 text-xs sm:text-sm flex flex-col gap-0.5">
              <span class="flex items-center gap-1.5 font-semibold text-royal-900">
                <i class="fa-solid fa-display text-sky-600"></i>
                <span>การเผยแพร่เอกสาร</span>
              </span>
              <span class="text-[11px] text-slate-500 font-normal">ขอบเขตการแสดงผลบนหน้าเว็บ</span>
            </label>
            <div class="form-input-col space-y-2">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                
                <!-- Option 1: แสดงทั้งในหมวดหมู่ที่เลือก และหน้าหนังสือเวียนทั้งหมด (ค่าเริ่มต้น) -->
                <label id="scope-card-both" class="relative flex items-start gap-3 p-3.5 bg-white border-2 border-royal-600 rounded-2xl cursor-pointer hover:border-royal-600 transition shadow-2xs">
                  <input 
                    type="radio" 
                    name="display_scope" 
                    value="both" 
                    id="scope-radio-both" 
                    checked 
                    onchange="handleScopeChange('both')"
                    class="w-4 h-4 text-royal-600 focus:ring-sky-500 mt-0.5 cursor-pointer"
                  >
                  <div class="space-y-1">
                    <span class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                      <i class="fa-solid fa-layer-group text-royal-600"></i>
                      <span>แสดงทั้ง 2 หน้า (หน้าทั้งหมด + หน้าหมวด)</span>
                    </span>
                    <p class="text-[11px] text-slate-600 leading-relaxed">
                      แสดงทั้งในหน้า <strong class="text-royal-800">"หนังสือเวียนทั้งหมด"</strong> และหน้าแท็บ <strong id="scope-target-cat-both" class="text-royal-800">หมวดหมู่ที่เลือก</strong> เพื่อให้ค้นพบได้ง่าย
                    </p>
                    <span class="inline-flex items-center gap-1 text-[10px] text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md font-medium border border-emerald-200">
                      <i class="fa-solid fa-check"></i> หน้าหลัก + หน้าหมวด
                    </span>
                  </div>
                </label>

                <!-- Option 2: แสดงเฉพาะในหมวดหมู่ที่เลือกเท่านั้น -->
                <label id="scope-card-category-only" class="relative flex items-start gap-3 p-3.5 bg-white border-2 border-slate-200 rounded-2xl cursor-pointer hover:border-sky-400 transition shadow-2xs">
                  <input 
                    type="radio" 
                    name="display_scope" 
                    value="category_only" 
                    id="scope-radio-category-only" 
                    onchange="handleScopeChange('category_only')"
                    class="w-4 h-4 text-royal-600 focus:ring-sky-500 mt-0.5 cursor-pointer"
                  >
                  <div class="space-y-1">
                    <span class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                      <i class="fa-solid fa-folder-open text-sky-600"></i>
                      <span>แสดงเฉพาะในหมวดหมู่ที่เลือกเท่านั้น</span>
                    </span>
                    <p class="text-[11px] text-slate-600 leading-relaxed">
                      แสดงเฉพาะเมื่อคลิกเข้าแท็บ <strong id="scope-target-cat-only" class="text-sky-800">หมวดหมู่ที่เลือก</strong> โดยตรงเท่านั้น (<span class="text-rose-600 font-semibold">ไม่แสดง</span> ในหน้า "หนังสือเวียนทั้งหมด")
                    </p>
                    <span class="inline-flex items-center gap-1 text-[10px] text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md font-medium border border-sky-200">
                      <i class="fa-solid fa-filter"></i> เฉพาะหน้าหมวดนี้เท่านั้น
                    </span>
                  </div>
                </label>

              </div>

              <!-- เลือกช่องทางเว็บไซต์ที่เผยแพร่แบบเข้าใจง่าย 3 ตัวเลือก -->
              <div class="pt-2 border-t border-sky-100 space-y-2">
                <div class="text-xs font-semibold text-slate-700">ช่องทางเว็บไซต์ที่ต้องการเผยแพร่</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                  <button type="button" onclick="setPublishChannel('sp_only')" id="ch-btn-sp" class="p-3 rounded-xl border-2 border-royal-600 bg-sky-50 text-left transition shadow-2xs">
                    <div class="font-bold text-xs text-slate-900 flex items-center gap-1.5"><i class="fa-solid fa-building text-royal-600"></i><span>เฉพาะหน้า สป.กค.</span></div>
                    <div class="text-[11px] text-slate-500 mt-0.5">แสดงใน สป.กค. เท่านั้น</div>
                  </button>
                  <button type="button" onclick="setPublishChannel('both_sites')" id="ch-btn-both" class="p-3 rounded-xl border-2 border-slate-200 bg-white hover:border-emerald-400 text-left transition">
                    <div class="font-bold text-xs text-slate-900 flex items-center gap-1.5"><i class="fa-solid fa-globe text-emerald-600"></i><span>ทั้ง 2 เว็บไซต์</span></div>
                    <div class="text-[11px] text-slate-500 mt-0.5">สป.กค. + vayupak.net</div>
                  </button>
                  <button type="button" onclick="setPublishChannel('vayupak_only')" id="ch-btn-vayupak" class="p-3 rounded-xl border-2 border-slate-200 bg-white hover:border-teal-400 text-left transition">
                    <div class="font-bold text-xs text-slate-900 flex items-center gap-1.5"><i class="fa-solid fa-share-from-square text-teal-600"></i><span>เฉพาะ vayupak.net</span></div>
                    <div class="text-[11px] text-slate-500 mt-0.5">ไม่แสดงบนหน้า สป.กค.</div>
                  </button>
                </div>
                <input type="checkbox" id="form-full-publish-vayupak" class="hidden">
                <input type="checkbox" id="form-full-vayupak-only-page" class="hidden">
              </div>
              <script>
                function setPublishChannel(mode) {
                  const pv = document.getElementById('form-full-publish-vayupak');
                  const vo = document.getElementById('form-full-vayupak-only-page');
                  const b = document.getElementById('scope-radio-both');
                  const c = document.getElementById('scope-radio-category-only');
                  const cb = document.getElementById('scope-card-both');
                  const cc = document.getElementById('scope-card-category-only');
                  const btns = {
                    sp_only: document.getElementById('ch-btn-sp'),
                    both_sites: document.getElementById('ch-btn-both'),
                    vayupak_only: document.getElementById('ch-btn-vayupak')
                  };
                  Object.entries(btns).forEach(([k, el]) => {
                    if (!el) return;
                    el.className = k === mode
                      ? 'p-3 rounded-xl border-2 border-royal-600 bg-sky-50 text-left transition shadow-2xs'
                      : 'p-3 rounded-xl border-2 border-slate-200 bg-white hover:border-slate-300 text-left transition';
                  });
                  if (pv) pv.checked = (mode === 'both_sites' || mode === 'vayupak_only');
                  if (vo) vo.checked = (mode === 'vayupak_only');
                  if (mode === 'vayupak_only') {
                    if (b) b.checked = false;
                    if (c) c.checked = false;
                    cb?.classList.add('opacity-50', 'pointer-events-none');
                    cc?.classList.add('opacity-50', 'pointer-events-none');
                  } else {
                    cb?.classList.remove('opacity-50', 'pointer-events-none');
                    cc?.classList.remove('opacity-50', 'pointer-events-none');
                    if (b && c && !b.checked && !c.checked) {
                      b.checked = true;
                      if (typeof handleScopeChange === 'function') handleScopeChange('both');
                    }
                  }
                }
                function syncChannelAvailabilityForCategory(catName, subCatName) {
                  const list = (typeof allCategories !== 'undefined' && Array.isArray(allCategories))
                    ? allCategories
                    : (typeof superCatsCache !== 'undefined' && Array.isArray(superCatsCache) ? superCatsCache : []);
                  const cName = String(catName || '').trim();
                  const sName = String(subCatName !== undefined ? subCatName : (document.getElementById('form-full-sub-category')?.value || '')).trim();
                  const found = list.find(x => String(x.name || '').trim() === cName);
                  const spOnlyCats = new Set(['แต่งตั้งคณะกรรมการ', 'หนังสือเวียนทั่วไป']);
                  const spOnlySubs = new Set(['แต่งตั้งคณะกรรมการ', 'ปาฐกถาผู้บริหารระดับสูง']);
                  const vayupakOnlySubs = new Set([
                    'ภาพอบรม/สัมมนา/เอกสารประกอบ', 'หลักสูตรฝึกอบรม/ทุน สพร.',
                    'มติคณะรัฐมนตรี', 'ข่าวการประชุมคณะรัฐมนตรี',
                    'ระเบียบ : กระทรวงการคลัง', 'ระเบียบ : สำนักนายกรัฐมนตรี', 'ระเบียบ  : หน่วยงานอื่น',
                    'แถลงข่าว', 'ข่าวเศรษฐกิจประจำวัน'
                  ]);

                  const allowVayupak = !spOnlyCats.has(cName) && !spOnlySubs.has(sName) && (!found || found.show_vayupak !== false);
                  const allowSp = !vayupakOnlySubs.has(sName) && (!found || found.show_sp !== false);

                  const btnSp = document.getElementById('ch-btn-sp');
                  const btnBoth = document.getElementById('ch-btn-both');
                  const btnVay = document.getElementById('ch-btn-vayupak');

                  if (btnSp) {
                    btnSp.disabled = !allowSp;
                    btnSp.classList.toggle('opacity-40', !allowSp);
                    btnSp.classList.toggle('cursor-not-allowed', !allowSp);
                    btnSp.title = allowSp ? '' : 'หมวดหมู่ย่อยนี้ไม่ได้เปิดแสดงบนหน้า สป.กค.';
                  }
                  if (btnBoth) {
                    const okBoth = allowSp && allowVayupak;
                    btnBoth.disabled = !okBoth;
                    btnBoth.classList.toggle('opacity-40', !okBoth);
                    btnBoth.classList.toggle('cursor-not-allowed', !okBoth);
                    btnBoth.title = okBoth ? '' : 'หมวดหมู่นี้ไม่รองรับการแสดงทั้ง 2 เว็บไซต์';
                  }
                  if (btnVay) {
                    btnVay.disabled = !allowVayupak;
                    btnVay.classList.toggle('opacity-40', !allowVayupak);
                    btnVay.classList.toggle('cursor-not-allowed', !allowVayupak);
                    btnVay.title = allowVayupak ? '' : 'หมวดหมู่นี้ไม่ได้เปิดแสดงบนหน้า vayupak.net';
                  }
                  if (!allowVayupak) setPublishChannel('sp_only');
                  else if (!allowSp) setPublishChannel('vayupak_only');
                }
                document.getElementById('form-full-category')?.addEventListener('change', (e) => syncChannelAvailabilityForCategory(e.target.value));
                document.getElementById('form-full-sub-category')?.addEventListener('change', (e) => syncChannelAvailabilityForCategory(document.getElementById('form-full-category')?.value || '', e.target.value));
              </script>

              <p class="text-[11px] text-slate-500">
                💡 เมื่อผู้ใช้งานเลือกหมวดหมู่แล้ว สามารถเลือกว่าต้องการให้แสดงเฉพาะในหมวดที่เลือก หรือแสดงทั้งในหมวดที่เลือกและหน้าหนังสือเวียนทั้งหมด
              </p>
            </div>
          </div>

          <!-- Row 11: การตั้งค่าสถานะ & ปักหมุด -->
          <div class="form-row border-b-0">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              การตั้งค่าการเผยแพร่
            </label>
            <div class="form-input-col space-y-4 pt-1">
              <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                <!-- Published Switch -->
                <label id="form-full-is-published-wrap" class="flex items-center gap-3 cursor-pointer transition">
                  <input type="checkbox" id="form-full-is-published" checked class="sr-only switch-checkbox">
                  <div class="w-10 h-6 bg-slate-300 rounded-full transition relative switch-label">
                    <div class="w-4 h-4 bg-white rounded-full absolute top-1 left-1 transition switch-dot shadow-sm"></div>
                  </div>
                  <div>
                    <span class="font-semibold text-slate-800 text-xs">สถานะเปิดใช้งาน</span>
                    <p id="form-full-is-published-hint" class="text-[11px] text-slate-400">เผยแพร่เอกสารให้ดาวน์โหลดบนเว็บไซต์ทันที</p>
                  </div>
                </label>

                <!-- Pin Switch -->
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="checkbox" id="form-full-is-pinned" class="sr-only switch-checkbox">
                  <div class="w-10 h-6 bg-slate-300 rounded-full transition relative switch-label">
                    <div class="w-4 h-4 bg-white rounded-full absolute top-1 left-1 transition switch-dot shadow-sm"></div>
                  </div>
                  <div>
                    <span class="font-semibold text-slate-800 text-xs">ปักหมุด (Pin to Top)</span>
                    <p class="text-[11px] text-slate-400">แสดงลำดับแรกบนหน้าเว็บไซต์</p>
                  </div>
                </label>
              </div>

              <!-- Scheduled Publish Date/Time (24-Hour Thai UI + Quick Presets) -->
              <div class="p-4 rounded-2xl bg-gradient-to-br from-slate-50 via-indigo-50/40 to-white border border-indigo-200/80 space-y-3">
                <input type="hidden" id="form-full-publish-start" value="">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                  <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0">
                      <i class="fa-regular fa-clock text-sm"></i>
                    </div>
                    <div>
                      <div class="text-xs font-bold text-slate-800">เวลาเผยแพร่ขึ้นหน้าเว็บไซต์</div>
                      <div class="text-[11px] text-slate-500">เลือกให้ขึ้นทันที หรือกำหนดวัน-เวลาล่วงหน้า</div>
                    </div>
                  </div>
                  <div class="inline-flex items-center bg-slate-200/80 p-1 rounded-xl gap-1 w-full sm:w-auto">
                    <button type="button" id="form-full-publish-mode-now" onclick="vayupakSetPublishScheduleMode('now', 'form-full')" class="flex-1 sm:flex-none px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-emerald-600 text-white shadow-xs">
                      <i class="fa-solid fa-bolt text-[11px]"></i>
                      <span>ขึ้นหน้าเว็บทันที</span>
                    </button>
                    <button type="button" id="form-full-publish-mode-schedule" onclick="vayupakSetPublishScheduleMode('schedule', 'form-full')" class="flex-1 sm:flex-none px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900 hover:bg-white/80">
                      <i class="fa-regular fa-calendar-days text-[11px]"></i>
                      <span>ตั้งวัน-เวลาล่วงหน้า</span>
                    </button>
                  </div>
                </div>

                <!-- Expandable Date & 24h Time Picker -->
                <div id="form-full-publish-schedule-panel" class="hidden pt-3 border-t border-indigo-100 space-y-3">
                  <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <!-- Date Picker -->
                    <div class="sm:col-span-6 space-y-1">
                      <label for="form-full-publish-date" class="block text-[11px] font-semibold text-indigo-950">วันที่ขึ้นหน้าเว็บ</label>
                      <div class="relative">
                        <input type="date" id="form-full-publish-date" onchange="vayupakSyncPublishSchedule('form-full')" class="w-full pl-9 pr-3 py-2 bg-white border border-indigo-300 rounded-xl text-slate-800 text-xs font-medium focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition cursor-pointer">
                        <i class="fa-regular fa-calendar text-indigo-500 text-xs absolute left-3 top-2.5 pointer-events-none"></i>
                      </div>
                    </div>

                    <!-- 24-Hour Time Dropdowns -->
                    <div class="sm:col-span-6 space-y-1">
                      <label class="block text-[11px] font-semibold text-indigo-950">เวลาขึ้นหน้าเว็บ (ระบบ 24 ชม.)</label>
                      <div class="flex items-center gap-1.5">
                        <div class="relative flex-1">
                          <select id="form-full-publish-hour" onchange="vayupakSyncPublishSchedule('form-full')" class="w-full px-3 py-2 bg-white border border-indigo-300 rounded-xl text-slate-800 text-xs font-bold font-mono text-center focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 cursor-pointer"></select>
                        </div>
                        <span class="text-sm font-bold text-indigo-400">:</span>
                        <div class="relative flex-1">
                          <select id="form-full-publish-minute" onchange="vayupakSyncPublishSchedule('form-full')" class="w-full px-3 py-2 bg-white border border-indigo-300 rounded-xl text-slate-800 text-xs font-bold font-mono text-center focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 cursor-pointer"></select>
                        </div>
                        <span class="text-xs font-semibold text-indigo-900 px-1">น.</span>
                      </div>
                    </div>
                  </div>

                  <!-- Quick Presets -->
                  <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] text-slate-500 font-medium mr-1">เลือกเวลาด่วน:</span>
                    <button type="button" onclick="vayupakApplyPublishPreset('plus1h', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">อีก 1 ชม.</button>
                    <button type="button" onclick="vayupakApplyPublishPreset('today1200', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">วันนี้ 12:00 น.</button>
                    <button type="button" onclick="vayupakApplyPublishPreset('today1630', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">วันนี้ 16:30 น.</button>
                    <button type="button" onclick="vayupakApplyPublishPreset('tomorrow0830', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">พรุ่งนี้ 08:30 น.</button>
                    <button type="button" onclick="vayupakApplyPublishPreset('tomorrow0900', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">พรุ่งนี้ 09:00 น.</button>
                  </div>

                  <!-- Live Thai Summary -->
                  <div id="form-full-publish-summary" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-indigo-50 border border-indigo-200 text-[11.5px] text-indigo-950 font-medium">
                    <i class="fa-solid fa-calendar-check text-indigo-600"></i>
                    <span>กรุณาเลือกวันที่และเวลาที่ต้องการให้เอกสารขึ้นหน้าเว็บ</span>
                  </div>

                  <p class="text-[11px] text-slate-500 leading-relaxed flex items-start gap-1.5">
                    <i class="fa-solid fa-eye-slash text-indigo-500 mt-0.5 flex-shrink-0"></i>
                    <span>ระหว่างที่ยังไม่ถึงเวลา เอกสารจะแสดง<strong>เฉพาะหน้าของผู้ที่อัปโหลดเท่านั้น</strong> คนอื่นจะไม่เห็น และจะขึ้นหน้าเว็บอัตโนมัติเมื่อถึงเวลาที่กำหนด</span>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom Actions -->
          <div class="pt-6 border-t border-slate-200 flex items-center justify-end gap-3">
            <button type="button" onclick="closeCreateDocView()" class="px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 font-medium text-xs transition">
              ยกเลิก
            </button>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-semibold text-xs shadow-md transition flex items-center gap-2">
              <i class="fa-solid fa-floppy-disk"></i>
              <span>บันทึกข้อมูล</span>
            </button>
          </div>

        </form>
      </div>

    </section>

    <!-- ============================================== -->
    <!-- VIEW 3: STRUCTURE (โครงสร้างสำนัก & หมวดหมู่) -->
    <!-- ============================================== -->
    <section id="view-structure" class="hidden space-y-6">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="font-bold text-slate-800 text-base font-doc flex items-center gap-2">
                <i class="fa-solid fa-landmark text-royal-600"></i>
                <span>โครงสร้างสำนัก / กอง </span>
                <span id="structure-depts-count" class="px-2 py-0.5 text-[11px] rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-bold">0</span>
              </h3>
              <p class="text-xs text-slate-400 mt-0.5">แสดงหน่วยงานพร้อมจำนวนเอกสารและสถานะการเผยแพร่</p>
            </div>
            <button type="button" onclick="openStructureDeptModal()" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white text-xs font-semibold flex items-center gap-1.5 shadow-xs transition shrink-0">
              <i class="fa-solid fa-plus text-[10px]"></i>
              <span>เพิ่มสำนัก/กอง</span>
            </button>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <div class="relative">
              <input type="text" id="structure-dept-search" oninput="renderStructureDeptsList()" placeholder="ค้นหาชื่อสำนัก / กอง..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-sky-500">
              <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
            </div>
            <select id="structure-ministry-filter" onchange="renderStructureDeptsList()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-sky-500 cursor-pointer">
              <option value="">ทุกกระทรวง / สังกัดหลัก</option>
              <option value="กระทรวงการคลัง">กระทรวงการคลัง</option>
              <option value="สำนักนายกรัฐมนตรี">สำนักนายกรัฐมนตรี</option>
              <option value="กระทรวงกลาโหม">กระทรวงกลาโหม</option>
              <option value="กระทรวงการต่างประเทศ">กระทรวงการต่างประเทศ</option>
              <option value="กระทรวงการท่องเที่ยวและกีฬา">กระทรวงการท่องเที่ยวและกีฬา</option>
              <option value="กระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์">กระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์</option>
              <option value="กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม">กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม</option>
              <option value="กระทรวงเกษตรและสหกรณ์">กระทรวงเกษตรและสหกรณ์</option>
              <option value="กระทรวงคมนาคม">กระทรวงคมนาคม</option>
              <option value="กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม">กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม</option>
              <option value="กระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม">กระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม</option>
              <option value="กระทรวงพลังงาน">กระทรวงพลังงาน</option>
              <option value="กระทรวงพาณิชย์">กระทรวงพาณิชย์</option>
              <option value="กระทรวงมหาดไทย">กระทรวงมหาดไทย</option>
              <option value="กระทรวงยุติธรรม">กระทรวงยุติธรรม</option>
              <option value="กระทรวงแรงงาน">กระทรวงแรงงาน</option>
              <option value="กระทรวงวัฒนธรรม">กระทรวงวัฒนธรรม</option>
              <option value="กระทรวงศึกษาธิการ">กระทรวงศึกษาธิการ</option>
              <option value="กระทรวงสาธารณสุข">กระทรวงสาธารณสุข</option>
              <option value="กระทรวงอุตสาหกรรม">กระทรวงอุตสาหกรรม</option>
              <option value="หน่วยงานอิสระ / อื่นๆ">หน่วยงานอิสระ / อื่นๆ</option>
            </select>
          </div>

          <div id="structure-depts-list" class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden max-h-[540px] overflow-y-auto custom-scrollbar">
            <div class="p-6 text-center text-xs text-slate-400">กำลังโหลดข้อมูลสำนัก/กอง...</div>
          </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="font-bold text-slate-800 text-base font-doc flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-indigo-600"></i>
                <span>โครงสร้างหมวดหมู่เอกสาร</span>
                <span id="structure-cats-count" class="px-2 py-0.5 text-[11px] rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold">0</span>
              </h3>
              <p class="text-xs text-slate-400 mt-0.5">แสดงหมวดหมู่พร้อมจำนวนเอกสารที่เผยแพร่</p>
            </div>
            <button type="button" onclick="openStructureCatModal()" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-xs font-semibold flex items-center gap-1.5 shadow-xs transition shrink-0">
              <i class="fa-solid fa-plus text-[10px]"></i>
              <span>เพิ่มหมวดหมู่</span>
            </button>
          </div>

          <div class="relative">
            <input type="text" id="structure-cat-search" oninput="renderStructureCatsList()" placeholder="ค้นหาชื่อหมวดหมู่..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-indigo-500">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
          </div>

          <div id="structure-cats-list" class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden max-h-[540px] overflow-y-auto custom-scrollbar">
            <div class="p-6 text-center text-xs text-slate-400">กำลังโหลดข้อมูลหมวดหมู่...</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================================== -->
    <!-- VIEW 4: ACCOUNT SETTINGS (ตั้งค่าบัญชีผู้ใช้งาน) -->
    <!-- ========================================== -->
    <section id="view-account" class="hidden space-y-6">

      <!-- Page Title -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 font-doc flex items-center gap-2.5">
            <span class="w-2.5 h-6 bg-royal-600 rounded-full inline-block"></span>
            <span>ตั้งค่าบัญชีผู้ใช้งาน</span>
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">จัดการข้อมูลส่วนตัวและประวัติการใช้งานระบบ</p>
        </div>
        <button onclick="saveAccountProfile()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-royal-700 hover:bg-royal-800 text-white text-xs font-semibold rounded-xl shadow-md transition">
          <i class="fa-solid fa-floppy-disk"></i>
          <span>บันทึกข้อมูลโปรไฟล์</span>
        </button>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT: Profile Form -->
        <div class="lg:col-span-1 space-y-5">

          <!-- Avatar Card -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-6 text-center space-y-3">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-royal-600 to-sky-500 text-white flex items-center justify-center text-3xl font-bold mx-auto shadow-md" id="account-avatar-circle">W</div>
            <div>
              <div class="font-bold text-slate-900 text-sm font-doc" id="account-display-name">Wiwanthanee</div>
              <div class="text-xs text-slate-500 mt-0.5" id="account-display-role">เจ้าหน้าที่สารบรรณ</div>
            </div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-200">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> กำลังใช้งาน
            </div>
          </div>

          <!-- Profile Edit Form -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-6 space-y-4">
            <h3 class="text-sm font-bold text-slate-800 font-doc flex items-center gap-2 pb-2 border-b border-slate-100">
              <i class="fa-solid fa-user-pen text-royal-600 text-xs"></i> ข้อมูลส่วนตัว
            </h3>

            <div class="space-y-3">
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>ชื่อ–นามสกุล</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="text" id="account-fullname" readonly placeholder="ชื่อ นามสกุล" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>ชื่อผู้ใช้งาน (Username)</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="text" id="account-username" readonly placeholder="username" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed font-mono">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>อีเมล</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="email" id="account-email" readonly placeholder="-" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">เบอร์โทรศัพท์</label>
                <input type="text" id="account-phone" placeholder="0XX-XXX-XXXX" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ส่วนงาน / หน่วยงาน / กอง / สำนัก (ใช้กำหนดสิทธิ์จัดการเอกสาร)</label>
                <input type="text" id="account-department" list="account-department-list" placeholder="กรอกหรือเลือกส่วนงาน / หน่วยงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                <datalist id="account-department-list">
                  <option value="สำนักงานปลัดกระทรวงการคลัง"></option>
                  <option value="สำนักบริหารทรัพยากรบุคคล"></option>
                  <option value="สำนักบริหารกลาง"></option>
                  <option value="สำนักพัฒนาองค์กรและบริหารงานบุคคล"></option>
                  <option value="สำนักนโยบายการคลัง"></option>
                  <option value="กรมบัญชีกลาง"></option>
                  <option value="กรมธนารักษ์"></option>
                  <option value="สำนักงานเศรษฐกิจการคลัง"></option>
                  <option value="สำนักงาน ป.ป.ช."></option>
                </datalist>
                <p class="text-[10.5px] text-slate-400 mt-1">สามารถพิมพ์ชื่อส่วนงานเองหรือเลือกจากรายการ เพื่อใช้กำหนดสิทธิ์แก้ไข/ลบเอกสารในส่วนงานนั้น</p>
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ตำแหน่ง</label>
                <input type="text" id="account-position" placeholder="ตำแหน่งงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
              </div>
            </div>

            <button type="button" onclick="saveAccountProfile()" class="w-full py-2.5 bg-royal-700 hover:bg-royal-800 text-white text-xs font-semibold rounded-xl shadow transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูล
            </button>
            <div id="account-save-status" class="hidden text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3.5 py-2 flex items-center gap-2">
              <i class="fa-solid fa-circle-check text-emerald-600"></i>
              <span>บันทึกข้อมูลโปรไฟล์สำเร็จแล้ว</span>
            </div>
          </div>

        </div>

        <!-- RIGHT: History + Trash -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Activity History Card -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden xl:-mx-12 2xl:-mx-24">
            <div class="bg-gradient-to-r from-sky-50 to-white px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
              <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-sm shadow-2xs">
                  <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                  <div class="font-bold text-slate-800 text-sm font-doc">ประวัติการใช้งาน</div>
                  <div class="text-[11px] text-slate-500">บันทึกกิจกรรมล่าสุดของบัญชีผู้ใช้งาน</div>
                </div>
              </div>
              <button onclick="renderActivityHistory()" class="text-[11px] text-sky-600 hover:text-sky-800 font-semibold flex items-center gap-1 transition">
                <i class="fa-solid fa-rotate-right text-[10px]"></i> รีเฟรช
              </button>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-xs">
                <thead>
                  <tr class="bg-slate-50/80 border-b border-slate-100">
                    <th class="text-left px-4 py-2.5 font-semibold text-slate-600 whitespace-nowrap">วันที่ / เวลา</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-slate-600">ผู้ดำเนินการ</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-slate-600">การกระทำ</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-slate-600">รายละเอียด</th>
                  </tr>
                </thead>
                <tbody id="activity-history-tbody">
                  <tr>
                    <td colspan="4" class="text-center py-10 text-slate-400">
                      <i class="fa-solid fa-spinner fa-spin text-xl mb-2 block"></i>
                      <span>กำลังโหลดประวัติ...</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </div>

    </section>

    <!-- ========================================== -->
    <!-- VIEW 5: TRASH & DOCUMENT RECOVERY          -->
    <!-- ========================================== -->
    <section id="view-trash" class="hidden space-y-6">

      <!-- Page Title & Header Actions -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 font-doc flex items-center gap-2.5">
            <span class="w-2.5 h-6 bg-rose-600 rounded-full inline-block"></span>
            <span>ถังขยะและกู้คืนเอกสาร (Document Recovery)</span>
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">
            รายการเอกสารที่ถูกลบ สามารถกดกู้คืนกลับสู่ระบบ หรือเลือกลบถาวรได้
          </p>
        </div>

        <div class="flex items-center gap-2">
          <button onclick="renderTrashDocs()" class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold shadow-2xs transition flex items-center gap-1.5">
            <i class="fa-solid fa-rotate-right text-slate-400"></i>
            <span>รีเฟรช</span>
          </button>
        </div>
      </div>

      <!-- Trash Container Card -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden xl:-mx-12 2xl:-mx-24">
        <div class="bg-gradient-to-r from-rose-50 to-white px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm shadow-2xs">
              <i class="fa-solid fa-trash-can-arrow-up"></i>
            </div>
            <div>
              <div class="font-bold text-slate-800 text-sm font-doc">รายการเอกสารในถังขยะ</div>
              <div class="text-[11px] text-slate-500">เอกสารที่ลบจะถูกเก็บไว้ที่นี่และสามารถกดกู้คืนได้ทันที</div>
            </div>
          </div>
          <span id="trash-count-badge" class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 border border-rose-200 hidden">0 รายการ</span>
        </div>

        <div id="trash-list-container" class="p-5 space-y-3">
          <div class="text-center py-10 text-slate-400">
            <i class="fa-solid fa-spinner fa-spin text-xl mb-2 block"></i>
            <span>กำลังโหลด...</span>
          </div>
        </div>
      </div>

    </section>

  </main>

  <!-- MODAL: ADD / EDIT DEPARTMENT -->
  <div id="modal-structure-dept" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden">
      <div class="px-5 py-4 bg-gradient-to-r from-royal-700 to-sky-700 text-white flex items-center justify-between">
        <h3 id="structure-dept-modal-title" class="font-bold text-sm font-doc">เพิ่มสำนัก / กองใหม่</h3>
        <button type="button" onclick="closeStructureDeptModal()" class="text-white/80 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form onsubmit="event.preventDefault(); saveStructureDept();" class="p-5 space-y-4 text-xs">
        <input type="hidden" id="structure-dept-edit-id" value="">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">ชื่อสำนัก / กอง <span class="text-rose-500">*</span></label>
          <input type="text" id="structure-dept-name" required placeholder="เช่น สำนักบริหารกลาง" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-sky-500">
          <div id="structure-dept-match-hint" class="hidden mt-2 p-2.5 rounded-xl bg-amber-50 border border-amber-300 text-[11px] text-amber-950 flex items-start gap-2"></div>
        </div>
        <label class="flex items-center gap-2.5 cursor-pointer">
          <input type="checkbox" id="structure-dept-publish" checked class="w-4 h-4 rounded text-emerald-600">
          <span class="font-medium text-slate-700">เปิดใช้งานหน่วยงานนี้</span>
        </label>
        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
          <button type="button" onclick="closeStructureDeptModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium">ยกเลิก</button>
          <button type="submit" class="px-5 py-2 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold shadow-xs">บันทึก</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: ADD / EDIT CATEGORY -->
  <div id="modal-structure-cat" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden">
      <div class="px-5 py-4 bg-gradient-to-r from-indigo-700 to-purple-700 text-white flex items-center justify-between">
        <h3 id="structure-cat-modal-title" class="font-bold text-sm font-doc">เพิ่มหมวดหมู่เอกสารใหม่</h3>
        <button type="button" onclick="closeStructureCatModal()" class="text-white/80 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form onsubmit="event.preventDefault(); saveStructureCat();" class="p-5 space-y-4 text-xs">
        <input type="hidden" id="structure-cat-edit-id" value="">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">ประเภท / สังกัดหมวดหมู่ใหญ่</label>
          <select id="structure-cat-parent" onchange="onStructureCatParentChange(this.value)" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
            <option value="">เป็นหมวดหมู่ใหญ่ (หัวข้อหลัก)</option>
          </select>
          <div id="structure-cat-custom-parent-wrap" class="hidden mt-2">
            <input type="text" id="structure-cat-custom-parent-name" placeholder="ระบุชื่อหมวดหมู่ใหญ่ใหม่ที่ต้องการสร้าง..." class="w-full px-3.5 py-2 bg-indigo-50/40 border border-indigo-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
          </div>
          <p class="text-[11px] text-slate-400 mt-1">เลือกหมวดหมู่ใหญ่ที่มีอยู่ หรือเลือกกรอกชื่อหมวดหมู่ใหญ่ใหม่เอง</p>
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">ชื่อหมวดหมู่ <span class="text-rose-500">*</span></label>
          <input type="text" id="structure-cat-name" required placeholder="เช่น ประกาศ/คำสั่ง หรือ คำสั่งแต่งตั้ง" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">รหัสอ้างอิง (Alias)</label>
          <input type="text" id="structure-cat-alias" placeholder="เช่น announcement-order (ไม่ระบุก็ได้)" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">คำอธิบาย</label>
          <input type="text" id="structure-cat-text" placeholder="คำอธิบายหมวดหมู่" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
        </div>
        <div class="p-3 rounded-xl bg-sky-50/60 border border-sky-200 space-y-2">
          <label class="block font-semibold text-slate-700 text-[11px]">แสดงผลบนหน้าเว็บไซต์</label>
          <div class="flex flex-wrap items-center gap-4">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" id="structure-cat-show-sp" checked class="w-4 h-4 rounded text-royal-600">
              <span class="font-medium text-slate-700">หน้า สป.กค. (index)</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" id="structure-cat-show-vayupak" checked class="w-4 h-4 rounded text-emerald-600">
              <span class="font-medium text-slate-700">หน้า vayupak.net (หนังสือเวียน)</span>
            </label>
          </div>
        </div>
        <label class="flex items-center gap-2.5 cursor-pointer">
          <input type="checkbox" id="structure-cat-publish" checked class="w-4 h-4 rounded text-emerald-600">
          <span class="font-medium text-slate-700">เปิดใช้งานหมวดหมู่นี้</span>
        </label>
        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
          <button type="button" onclick="closeStructureCatModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium">ยกเลิก</button>
          <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-xs">บันทึก</button>
        </div>
      </form>
    </div>
  </div>

  <!-- DOCUMENT PREVIEW MODAL -->
  <div id="modal-admin-preview-doc" class="fixed inset-0 z-50 bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6 hidden">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-5xl h-[88vh] flex flex-col overflow-hidden">
      <div class="px-5 py-3.5 bg-gradient-to-r from-royal-900 to-royal-700 text-white flex items-center justify-between gap-3 shrink-0">
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
            <i class="fa-solid fa-file-pdf text-rose-300"></i>
          </div>
          <div class="min-w-0">
            <h3 id="admin-preview-title" class="font-bold text-sm truncate">เปิดดูเอกสาร</h3>
            <p id="admin-preview-meta" class="text-[11px] text-blue-100 truncate">-</p>
          </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <a id="admin-preview-download-btn" href="#" download class="px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition flex items-center gap-1.5">
            <i class="fa-solid fa-download text-xs"></i>
            <span>ดาวน์โหลด</span>
          </a>
          <button type="button" onclick="closeAdminPreviewModal()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition" title="ปิดหน้าต่าง">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>
      <div class="flex-1 bg-slate-100 relative">
        <iframe id="admin-preview-iframe" src="" class="w-full h-full border-0" title="ตัวอย่างเอกสาร PDF"></iframe>
      </div>
    </div>
  </div>

  <!-- CONFIRM DELETE MODAL -->
  <div id="delete-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeDeleteModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
      <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-100 p-6 text-center space-y-4">
        <div class="w-14 h-14 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-2xl mx-auto shadow-inner">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
          <h3 class="text-base font-bold text-slate-900 font-doc">ยืนยันการลบเอกสารดาวน์โหลด</h3>
          <p id="delete-modal-msg" class="text-xs text-slate-500 mt-1">
            คุณต้องการลบเอกสารรายการนี้ใช่หรือไม่? การกระทำนี้ไม่สามารถย้อนกลับได้
          </p>
        </div>
        <div class="flex items-center justify-center gap-3 pt-2">
          <button onclick="closeDeleteModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-medium transition">
            ยกเลิก
          </button>
          <button id="confirm-delete-action-btn" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-md transition">
            ยืนยันการลบ
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-200 bg-slate-900 text-white text-xs px-4 py-3 rounded-2xl shadow-xl flex items-center gap-2.5 border border-slate-800">
    <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
    <span id="toast-msg" class="font-medium">ทำรายการสำเร็จ</span>
  </div>

  <!-- Backoffice JavaScript -->
  <script>
    // State management
    let documents = [];
    let filteredDocuments = [];
    let selectedIds = new Set();
    let currentPage = 1;
    const itemsPerPage = 20;
    let totalServerItems = 0;
    let totalServerPages = 1;
    let currentOwnerScope = 'all';
    let currentDeleteTarget = null;
    let selectedFullFile = null;

    // On Load
    document.addEventListener('DOMContentLoaded', async () => {
      loadAccountProfile();
      await loadInitialData();
    });

    window.addEventListener('vayupak:auth-ready', () => {
      loadAccountProfile();
      if (currentOwnerScope === 'dept') {
        fetchAdminDocumentsPage();
      } else {
        renderTable();
      }
      renderDirectorPendingBanner();
      renderDirectorRevisionBanner();
    });

    function setOwnerScope(scope) {
      currentOwnerScope = scope || 'all';
      ['all', 'mine', 'dept'].forEach(key => {
        const btn = document.getElementById(`owner-scope-${key}`);
        if (!btn) return;
        if (key === currentOwnerScope) {
          btn.className = 'px-2.5 py-1.5 rounded-lg font-semibold bg-royal-600 text-white shadow-2xs transition flex items-center gap-1';
        } else {
          btn.className = 'px-2.5 py-1.5 rounded-lg font-medium text-slate-600 hover:bg-white transition flex items-center gap-1';
        }
      });
      applyFilters();
    }

    async function fetchAdminDocumentsPage() {
      const searchQuery = (document.getElementById('admin-search-input')?.value || '').trim();
      const catVal = document.getElementById('filter-category')?.value || 'all';
      const deptVal = document.getElementById('filter-department')?.value || 'all';
      const statusVal = document.getElementById('filter-status')?.value || 'all';

      const authUser = window.vayupakAuthUser || (() => {
        try { return JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null'); } catch { return null; }
      })();

      const params = new URLSearchParams({
        page: String(currentPage),
        limit: String(itemsPerPage)
      });
      if (searchQuery) params.set('search', searchQuery);
      if (catVal && catVal !== 'all') params.set('category', catVal);
      if (deptVal && deptVal !== 'all') params.set('department', deptVal);
      if (statusVal === 'published') params.set('published', 'true');
      else if (statusVal === 'scheduled') params.set('published', 'scheduled');
      else if (statusVal === 'draft') params.set('published', 'false');
      else if (statusVal === 'pending') params.set('approval_status', 'pending');
      else if (statusVal === 'vayupak_on') params.set('vayupak_only', 'true');
      else if (statusVal === 'vayupak_off') params.set('vayupak_only', 'false');

      if (currentOwnerScope === 'mine') {
        if (authUser && authUser.legacy_id != null) {
          params.set('created_by', String(authUser.legacy_id));
        } else {
          documents = [];
          filteredDocuments = [];
          totalServerItems = 0;
          totalServerPages = 1;
          renderTable();
          updateStats();
          return;
        }
      } else if (currentOwnerScope === 'dept') {
        if (authUser && authUser.department) {
          params.set('uploader_department', String(authUser.department).trim());
        } else {
          showToast('บัญชีของท่านยังไม่ได้ระบุส่วนงาน');
          documents = [];
          filteredDocuments = [];
          totalServerItems = 0;
          totalServerPages = 1;
          renderTable();
          updateStats();
          return;
        }
      }

      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/documents?${params}`, {
          headers: window.vayupakAuthHeaders()
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const json = await res.json();
        documents = (json.data || []).map(window.vayupakMapApiDoc);
        totalServerItems = json.pagination?.total_items ?? documents.length;
        totalServerPages = Math.max(1, json.pagination?.total_pages || 1);
        currentPage = json.pagination?.current_page || currentPage;
        filteredDocuments = statusVal === 'pinned'
          ? documents.filter(d => d.is_pinned)
          : documents;
        const statusEl = document.getElementById('filter-status');
        if (statusEl && json.stats && typeof json.stats.vayupak_on === 'number') {
          const optOn = statusEl.querySelector('option[value="vayupak_on"]');
          const optOff = statusEl.querySelector('option[value="vayupak_off"]');
          if (optOn) optOn.textContent = `เผยแพร่บน vayupak.net ด้วย (${json.stats.vayupak_on.toLocaleString()})`;
          if (optOff) optOff.textContent = `เฉพาะหน้า สป.กค. เท่านั้น (${(json.stats.vayupak_off || 0).toLocaleString()})`;
        }
      } catch (err) {
        console.error('Fetch error:', err);
        documents = [];
        filteredDocuments = [];
        totalServerItems = 0;
        totalServerPages = 1;
      }

      renderTable();
      updateStats();
    }

    // Load real documents from PostgreSQL Backend API
    async function loadInitialData() {
      await fetchAdminDocumentsPage();
      renderDirectorPendingBanner();
      renderDirectorRevisionBanner();
      renderTrashDocs();
    }

    function saveToStorage() {
      try {
        localStorage.setItem('vayupak_admin_docs', JSON.stringify(documents));
      } catch (e) {
        console.warn('Storage save failed:', e);
      }
    }

    // Sidebar Menu Controls (Fixed Left Sidebar - ซ่อนเริ่มต้น ต้องกด 3 ขีดก่อน)
    function openSidebarDrawer() {
      const sidebar = document.getElementById('app-sidebar');
      const backdrop = document.getElementById('sidebar-backdrop');
      const content = document.getElementById('app-content');
      if (!sidebar) return;

      sidebar.classList.add('sidebar-open');
      if (content && window.innerWidth >= 1024) {
        content.classList.add('sidebar-open');
      }
      if (backdrop && window.innerWidth < 1024) {
        backdrop.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }
    }

    function closeSidebarDrawer() {
      const sidebar = document.getElementById('app-sidebar');
      const backdrop = document.getElementById('sidebar-backdrop');
      const content = document.getElementById('app-content');
      if (!sidebar) return;

      sidebar.classList.remove('sidebar-open');
      if (content) {
        content.classList.remove('sidebar-open');
      }
      if (backdrop) {
        backdrop.classList.add('hidden');
      }
      document.body.style.overflow = '';
    }

    function toggleSidebarDrawer(e) {
      if (e) { e.stopPropagation(); e.preventDefault(); }
      const sidebar = document.getElementById('app-sidebar');
      if (!sidebar) return;

      if (sidebar.classList.contains('sidebar-open')) {
        closeSidebarDrawer();
      } else {
        openSidebarDrawer();
      }
    }

    // Alias for compatibility
    function toggleAppMenu(e) {
      toggleSidebarDrawer(e);
    }

    function selectAppMenu(tabName) {
      switchAdminTab(tabName);
      if (window.innerWidth < 1024) {
        closeSidebarDrawer();
      }
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeSidebarDrawer();
    });

    // Switch between Sub-Tabs
    function switchAdminTab(tabName) {
      if (tabName === 'categories' || tabName === 'departments') tabName = 'structure';
      // Hide creation view if open
      const createView = document.getElementById('view-create-document');
      if (createView) createView.classList.add('hidden');

      if (tabName === 'account') {
        loadAccountProfile();
        renderActivityHistory();
      } else if (tabName === 'trash') {
        renderTrashDocs();
      } else if (tabName === 'structure') {
        loadStructureData();
      }

      ['documents', 'structure', 'account', 'trash'].forEach(tab => {
        const btn = document.getElementById(`tab-nav-${tab}`);
        const view = document.getElementById(`view-${tab}`);
        const menuItem = document.getElementById(`menu-nav-${tab}`);

        if (view) {
          if (tab === tabName) {
            view.classList.remove('hidden');
          } else {
            view.classList.add('hidden');
          }
        }

        if (btn) {
          if (tab === tabName) {
            btn.classList.add('text-royal-700', 'border-royal-600', 'bg-sky-50/50');
            btn.classList.remove('text-slate-500', 'border-transparent');
          } else {
            btn.classList.remove('text-royal-700', 'border-royal-600', 'bg-sky-50/50');
            btn.classList.add('text-slate-500', 'border-transparent');
          }
        }

        if (menuItem) {
          if (tab === tabName) {
            menuItem.classList.add('active');
            menuItem.classList.remove('text-slate-700');
          } else {
            menuItem.classList.remove('active');
            menuItem.classList.add('text-slate-700');
          }
        }
      });
    }

    // =======================================================
    // THAI DATE & CALENDAR PICKER HELPERS
    // =======================================================
    const THAI_MONTHS_SHORT = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
    let currentPeriodMode = 'range'; // 'range' or 'single'

    function formatThaiDateFromYMD(ymdStr) {
      if (!ymdStr) return '';
      const parts = ymdStr.split('-');
      if (parts.length !== 3) return '';
      const y = parseInt(parts[0], 10);
      const m = parseInt(parts[1], 10) - 1;
      const d = parseInt(parts[2], 10);
      if (isNaN(y) || isNaN(m) || isNaN(d) || m < 0 || m > 11) return '';
      const thaiYear = y > 2400 ? y : y + 543;
      return `${d} ${THAI_MONTHS_SHORT[m]} ${thaiYear}`;
    }

    function parseThaiDateToYMD(thaiStr) {
      if (!thaiStr) return '';
      const match = thaiStr.match(/(\d{1,2})\s+([^\s\d]+)\s+(\d{4})/);
      if (!match) return '';
      const d = String(parseInt(match[1], 10)).padStart(2, '0');
      const mIdx = THAI_MONTHS_SHORT.indexOf(match[2].trim());
      if (mIdx === -1) return '';
      let y = parseInt(match[3], 10);
      if (y > 2400) y -= 543;
      const mm = String(mIdx + 1).padStart(2, '0');
      return `${y}-${mm}-${d}`;
    }

    function parseLetterDateFromDocNo(docNoStr) {
      if (!docNoStr) return '';
      const m = String(docNoStr).match(/ลว\.?\s*(\d{1,2})\s+([^\s\d]+)\s+(\d{2,4})/);
      if (!m) return '';
      const d = String(parseInt(m[1], 10)).padStart(2, '0');
      const mIdx = THAI_MONTHS_SHORT.indexOf(m[2].trim());
      if (mIdx === -1) return '';
      let y = parseInt(m[3], 10);
      if (y < 100) y = 2500 + y;
      if (y > 2400) y -= 543;
      return `${y}-${String(mIdx + 1).padStart(2, '0')}-${d}`;
    }

    function updateDocNoDatePreview() {
      const previewEl = document.getElementById('doc-date-th-preview');
      if (!previewEl) return;
      const docNo = (document.getElementById('form-full-doc-no')?.value || '').trim();
      const ymdVal = (document.getElementById('form-full-date-picker')?.value || '').trim();
      const thFull = ymdVal ? formatThaiDateFromYMD(ymdVal) : (document.getElementById('form-full-date')?.value || '').trim();
      const thShort = thFull ? thFull.replace(/\b25(\d{2})\b/, '$1') : '';
      if (docNo && thShort && !/ลว\.?/.test(docNo)) {
        previewEl.textContent = `${docNo} ลว. ${thShort}`;
      } else if (docNo) {
        previewEl.textContent = docNo;
      } else if (thShort) {
        previewEl.textContent = `ลว. ${thShort}`;
      } else {
        previewEl.textContent = 'ที่ พน 0604/ว 2246 ลว. 26 พ.ย. 69';
      }
    }

    function onDocDatePicked(ymdVal) {
      const hiddenEl = document.getElementById('form-full-date');
      if (!ymdVal) {
        if (hiddenEl) hiddenEl.value = '';
        updateDocNoDatePreview();
        return;
      }
      const thStr = formatThaiDateFromYMD(ymdVal);
      if (thStr && hiddenEl) {
        hiddenEl.value = thStr;
      }
      updateDocNoDatePreview();
    }

    function setPeriodHasTime(hasTime) {
      const wrapper = document.getElementById('period-inputs-wrapper');
      const btnNone = document.getElementById('btn-period-none');
      const btnEnable = document.getElementById('btn-period-enable');
      if (!wrapper) return;

      if (hasTime) {
        wrapper.classList.remove('hidden');
        if (btnEnable) {
          btnEnable.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition border border-amber-400 bg-amber-500 text-white shadow-2xs flex items-center gap-1.5';
        }
        if (btnNone) {
          btnNone.className = 'px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 shadow-2xs flex items-center gap-1.5';
        }
        // If pickers are empty, initialize
        if (!document.getElementById('form-period-start')?.value && !document.getElementById('form-period-single')?.value) {
          setPeriodMode(currentPeriodMode || 'range');
        }
      } else {
        wrapper.classList.add('hidden');
        if (btnNone) {
          btnNone.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition border border-slate-700 bg-slate-800 text-white shadow-2xs flex items-center gap-1.5';
        }
        if (btnEnable) {
          btnEnable.className = 'px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border border-amber-300 bg-white hover:bg-amber-50 text-amber-900 shadow-2xs flex items-center gap-1.5';
        }
        clearPeriodSelection();
      }
    }

    function setPeriodMode(mode) {
      currentPeriodMode = mode;
      const btnRange = document.getElementById('period-mode-btn-range');
      const btnSingle = document.getElementById('period-mode-btn-single');
      const rangeBox = document.getElementById('period-range-container');
      const singleBox = document.getElementById('period-single-container');

      if (mode === 'range') {
        if (btnRange) {
          btnRange.className = 'px-3 py-1.5 rounded-xl text-xs font-semibold transition border border-amber-300 bg-amber-500 text-white shadow-2xs flex items-center gap-1.5';
        }
        if (btnSingle) {
          btnSingle.className = 'px-3 py-1.5 rounded-xl text-xs font-medium transition border border-amber-200 bg-white text-slate-700 hover:bg-amber-50 flex items-center gap-1.5';
        }
        if (rangeBox) rangeBox.classList.remove('hidden');
        if (singleBox) singleBox.classList.add('hidden');
      } else {
        if (btnSingle) {
          btnSingle.className = 'px-3 py-1.5 rounded-xl text-xs font-semibold transition border border-amber-300 bg-amber-500 text-white shadow-2xs flex items-center gap-1.5';
        }
        if (btnRange) {
          btnRange.className = 'px-3 py-1.5 rounded-xl text-xs font-medium transition border border-amber-200 bg-white text-slate-700 hover:bg-amber-50 flex items-center gap-1.5';
        }
        if (rangeBox) rangeBox.classList.add('hidden');
        if (singleBox) singleBox.classList.remove('hidden');
      }

      updatePeriodFromPickers();
    }

    function updatePeriodFromPickers() {
      const fullInput = document.getElementById('form-full-period');
      const previewText = document.getElementById('period-display-text');
      const previewBadge = document.getElementById('period-badge-preview');

      let periodStr = '';

      if (currentPeriodMode === 'range') {
        const startVal = document.getElementById('form-period-start')?.value || '';
        const endVal = document.getElementById('form-period-end')?.value || '';

        const startTh = formatThaiDateFromYMD(startVal);
        const endTh = formatThaiDateFromYMD(endVal);

        if (startTh && endTh) {
          if (startVal === endVal) {
            periodStr = startTh;
          } else {
            periodStr = `${startTh} - ${endTh}`;
          }
        } else if (startTh) {
          periodStr = `ตั้งแต่ ${startTh}`;
        } else if (endTh) {
          periodStr = `สิ้นสุด ${endTh}`;
        }
      } else {
        const singleVal = document.getElementById('form-period-single')?.value || '';
        const singleTh = formatThaiDateFromYMD(singleVal);
        if (singleTh) {
          periodStr = singleTh;
        }
      }

      if (fullInput) fullInput.value = periodStr;

      if (previewText && previewBadge) {
        if (periodStr) {
          previewText.textContent = periodStr;
          previewBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold shadow-2xs';
        } else {
          previewText.textContent = 'ไม่ได้ระบุระยะเวลา';
          previewBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 text-slate-500 border border-slate-200 text-xs font-medium';
        }
      }
    }

    function clearPeriodSelection() {
      const startEl = document.getElementById('form-period-start');
      const endEl = document.getElementById('form-period-end');
      const singleEl = document.getElementById('form-period-single');
      const fullInput = document.getElementById('form-full-period');
      const previewText = document.getElementById('period-display-text');
      const previewBadge = document.getElementById('period-badge-preview');

      if (startEl) startEl.value = '';
      if (endEl) endEl.value = '';
      if (singleEl) singleEl.value = '';
      if (fullInput) fullInput.value = '';

      if (previewText) previewText.textContent = 'ไม่ได้ระบุระยะเวลา';
      if (previewBadge) {
        previewBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 text-slate-500 border border-slate-200 text-xs font-medium';
      }
    }

    function onPeriodManualChange(val) {
      const previewText = document.getElementById('period-display-text');
      const previewBadge = document.getElementById('period-badge-preview');
      const trimmed = val.trim();
      if (previewText && previewBadge) {
        if (trimmed) {
          previewText.textContent = trimmed;
          previewBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold shadow-2xs';
        } else {
          previewText.textContent = 'ไม่ได้ระบุระยะเวลา';
          previewBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 text-slate-500 border border-slate-200 text-xs font-medium';
        }
      }
    }

    // =======================================================
    // DISPLAY SCOPE SELECTION (หน้าทั้งหมด + หมวด vs เฉพาะหมวด)
    // =======================================================
    function handleScopeChange(scope) {
      const cardBoth = document.getElementById('scope-card-both');
      const cardCatOnly = document.getElementById('scope-card-category-only');
      const radioBoth = document.getElementById('scope-radio-both');
      const radioCatOnly = document.getElementById('scope-radio-category-only');

      if (scope === 'category_only') {
        if (radioCatOnly) radioCatOnly.checked = true;
        if (cardCatOnly) {
          cardCatOnly.classList.add('border-royal-600', 'bg-sky-50/40');
          cardCatOnly.classList.remove('border-slate-200');
        }
        if (cardBoth) {
          cardBoth.classList.remove('border-royal-600', 'bg-sky-50/40');
          cardBoth.classList.add('border-slate-200');
        }
      } else {
        if (radioBoth) radioBoth.checked = true;
        if (cardBoth) {
          cardBoth.classList.add('border-royal-600', 'bg-sky-50/40');
          cardBoth.classList.remove('border-slate-200');
        }
        if (cardCatOnly) {
          cardCatOnly.classList.remove('border-royal-600', 'bg-sky-50/40');
          cardCatOnly.classList.add('border-slate-200');
        }
      }
    }

    // =======================================================
    // FULL-PAGE CREATION / EDIT VIEW LOGIC (ตามรูปภาพเป๊ะๆ)
    // =======================================================
    function handleDocTypeChange(type) {
      const linkRow = document.getElementById('row-link-url');
      const fileRow = document.getElementById('row-file-upload');
      const selectDocType = document.getElementById('form-full-doc-type');

      if (selectDocType && selectDocType.value !== type) {
        selectDocType.value = type;
      }

      if (type === 'link') {
        if (linkRow) linkRow.classList.remove('hidden');
        if (fileRow) fileRow.classList.add('hidden');
      } else if (type === 'both') {
        if (linkRow) linkRow.classList.remove('hidden');
        if (fileRow) fileRow.classList.remove('hidden');
      } else {
        // 'file' is default
        if (linkRow) linkRow.classList.add('hidden');
        if (fileRow) fileRow.classList.remove('hidden');
      }
    }

    // Toggle whether document requires Director's approval
    function toggleApprovalRequired(isRequired) {
      const input = document.getElementById('form-requires-approval');
      const btnYes = document.getElementById('opt-approval-yes');
      const btnNo = document.getElementById('opt-approval-no');
      const badge = document.getElementById('badge-approval-state');
      const boxYes = document.getElementById('box-approval-info-yes');
      const boxNo = document.getElementById('box-approval-info-no');

      if (!input || !btnYes || !btnNo) return;

      if (isRequired) {
        input.value = 'yes';
        btnYes.className = 'px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-gradient-to-r from-amber-500 to-amber-600 text-white shadow-xs';
        btnNo.className = 'px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/80 transition flex items-center gap-2';
        if (badge) {
          badge.className = 'bg-amber-100 text-amber-900 text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-amber-300 flex items-center gap-1';
          badge.innerHTML = '<i class="fa-solid fa-clock-rotate-left text-[10px] text-amber-600"></i><span>ต้องส่งให้ ผอ.ส่วน กดอนุมัติ</span>';
        }
        if (boxYes) {
          boxYes.classList.remove('hidden');
          boxYes.classList.add('flex');
        }
        if (boxNo) {
          boxNo.classList.add('hidden');
          boxNo.classList.remove('flex');
        }
      } else {
        input.value = 'no';
        btnNo.className = 'px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-gradient-to-r from-sky-600 to-royal-600 text-white shadow-xs';
        btnYes.className = 'px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/80 transition flex items-center gap-2';
        if (badge) {
          badge.className = 'bg-sky-100 text-sky-900 text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-sky-300 flex items-center gap-1';
          badge.innerHTML = '<i class="fa-solid fa-bolt text-[10px] text-sky-600"></i><span>เผยแพร่ทันที (ไม่ต้องอนุมัติ)</span>';
        }
        if (boxNo) {
          boxNo.classList.remove('hidden');
          boxNo.classList.add('flex');
        }
        if (boxYes) {
          boxYes.classList.add('hidden');
          boxYes.classList.remove('flex');
        }
      }

      if (typeof window.vayupakRefreshPublishLockState === 'function') {
        window.vayupakRefreshPublishLockState('form-full', !isRequired);
      }
      if (typeof window.vayupakSyncPublishSchedule === 'function') {
        window.vayupakSyncPublishSchedule('form-full');
      }
    }

    function openCreateDocView(id = null) {
      if (id) {
        const targetDoc = documents.find(d => d.id === id);
        if (!targetDoc) return;
        if (window.vayupakCanEditDoc && !window.vayupakCanEditDoc(targetDoc)) {
          showToast('แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง');
          return;
        }
      }

      // Hide all main tabs
      document.getElementById('view-documents')?.classList.add('hidden');
      document.getElementById('view-structure')?.classList.add('hidden');
      document.getElementById('view-account')?.classList.add('hidden');
      document.getElementById('view-trash')?.classList.add('hidden');

      // Show creation view
      const createView = document.getElementById('view-create-document');
      createView.classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      // Reset file selection
      selectedFullFile = null;
      document.getElementById('form-full-file-input').value = '';
      document.getElementById('full-drop-idle').classList.remove('hidden');
      document.getElementById('full-drop-selected').classList.add('hidden');

      if (id) {
        // Edit Mode
        const doc = documents.find(d => d.id === id);
        if (!doc) return;

        document.getElementById('form-edit-id').value = doc.id;
        document.getElementById('breadcrumb-current-action').textContent = 'การแก้ไขเอกสารดาวน์โหลด';
        document.getElementById('create-view-title').textContent = 'การแก้ไขเอกสารดาวน์โหลด';
        document.getElementById('create-view-subtitle').textContent = 'การจัดการแก้ไขข้อมูลเอกสารดาวน์โหลด';

        const resolvedCat = typeof window.vayupakResolveMainAndSubCategory === 'function'
          ? window.vayupakResolveMainAndSubCategory(doc.category, doc.sub_category, SUB_CATEGORIES_MAP)
          : { mainCategory: doc.category || '', subCategory: doc.sub_category || '' };
        document.getElementById('form-full-category').value = resolvedCat.mainCategory || '';
        document.getElementById('form-full-doc-no').value = doc.doc_no || '';
        document.getElementById('form-full-title').value = doc.title || '';
        document.getElementById('form-full-desc').value = doc.description || '';
        document.getElementById('form-full-note').value = doc.note || '';
        const rawLang = String(doc.language || doc.lang || '').trim().toLowerCase();
        document.getElementById('form-full-lang').value = (rawLang === 'th' || rawLang === 'ภาษาไทย') ? 'ภาษาไทย' : (rawLang === 'en' || rawLang === 'english') ? 'English' : 'แสดงทั้งหมด';
        
        // Date handling (แยกเลขที่หนังสือ กับ ลว. คนละช่องในฟอร์ม แต่แสดงรวมกันหน้าเว็บ)
        const rawDocNo = doc.doc_no || '';
        const parsedFromNo = parseLetterDateFromDocNo(rawDocNo);
        const parsedDateYMD = parsedFromNo || doc.date || parseThaiDateToYMD(doc.date_th || '');
        const cleanDocNoOnly = rawDocNo.replace(/\s*ลว\.?\s*\d{1,2}\s+[^\s\d]+\s+\d{2,4}\s*$/, '').trim();
        const docDateTh = parsedDateYMD ? formatThaiDateFromYMD(parsedDateYMD) : (doc.date_th || '');
        document.getElementById('form-full-doc-no').value = cleanDocNoOnly;
        document.getElementById('form-full-date').value = docDateTh;
        document.getElementById('form-full-date-picker').value = parsedDateYMD || '';
        updateDocNoDatePreview();

        document.getElementById('form-full-department').value = doc.department || 'สำนักงานปลัดกระทรวงการคลัง';
        document.getElementById('form-full-urgency').value = doc.urgency || 'ปกติ';
        document.getElementById('form-full-link-url').value = doc.link_url || '';

        // Period handling with Calendar
        const periodVal = doc.period || '';
        document.getElementById('form-full-period').value = periodVal;

        if (periodVal) {
          setPeriodHasTime(true);
          if (doc.period_start || doc.period_end) {
            document.getElementById('form-period-start').value = doc.period_start || '';
            document.getElementById('form-period-end').value = doc.period_end || '';
            setPeriodMode(doc.period_mode || 'range');
          } else if (periodVal.includes(' - ')) {
            const parts = periodVal.split(' - ');
            const sYMD = parseThaiDateToYMD(parts[0]);
            const eYMD = parseThaiDateToYMD(parts[1]);
            document.getElementById('form-period-start').value = sYMD;
            document.getElementById('form-period-end').value = eYMD;
            setPeriodMode('range');
          } else {
            const sYMD = parseThaiDateToYMD(periodVal.replace(/^(ตั้งแต่|สิ้นสุด)\s*/, ''));
            if (sYMD) {
              document.getElementById('form-period-single').value = sYMD;
              setPeriodMode('single');
            } else {
              setPeriodMode('range');
            }
          }
          document.getElementById('period-display-text').textContent = periodVal;
          document.getElementById('period-badge-preview').className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold shadow-2xs';
        } else {
          setPeriodHasTime(false);
          setPeriodMode('range');
        }

        // Doc type
        handleDocTypeChange(doc.doc_type || 'file');

        // Scope handling (หน้าทั้งหมด + หมวด vs เฉพาะหมวด)
        const displayScope = doc.display_scope || 'both';
        handleScopeChange(displayScope);

        // Approval requirement
        const reqApproval = doc.requires_approval !== false && doc.approval_status !== 'approved';
        toggleApprovalRequired(reqApproval);

        document.getElementById('form-full-is-pinned').checked = !!doc.is_pinned;
        const vayupakCheckEdit = document.getElementById('form-full-publish-vayupak');
        if (vayupakCheckEdit) {
          vayupakCheckEdit.checked = doc.publish_vayupak === true;
          if (typeof window.vayupakSyncVayupakCard === 'function') window.vayupakSyncVayupakCard();
        }
        if (typeof window.vayupakLoadPublishSchedule === 'function') {
          window.vayupakLoadPublishSchedule(doc.publish_start_local || '', 'form-full', doc.is_live);
        } else {
          document.getElementById('form-full-is-published').checked = doc.is_live !== false;
        }

        // Show file if exists
        if (doc.file_name) {
          document.getElementById('full-drop-idle').classList.add('hidden');
          document.getElementById('full-drop-selected').classList.remove('hidden');
          document.getElementById('full-file-name').textContent = doc.file_name;
          document.getElementById('full-file-size').textContent = doc.file_size || '1.8 MB';
        }

        // Trigger category field adjustment
        handleCategorySelection(resolvedCat.mainCategory || '', resolvedCat.subCategory || '');
      } else {
        // New Create Mode
        document.getElementById('form-edit-id').value = '';
        document.getElementById('breadcrumb-current-action').textContent = 'การสร้างเอกสารดาวน์โหลด';
        document.getElementById('create-view-title').textContent = 'การสร้างเอกสารดาวน์โหลด';
        document.getElementById('create-view-subtitle').textContent = 'การจัดการการสร้างเอกสารดาวน์โหลด';

        document.getElementById('create-doc-form').reset();
        document.getElementById('form-full-link-url').value = '';
        setPeriodHasTime(false);
        setPeriodMode('range');
        handleDocTypeChange('file');
        handleScopeChange('both');
        toggleApprovalRequired(false);

        document.getElementById('form-full-is-pinned').checked = false;
        const vayupakCheckNew = document.getElementById('form-full-publish-vayupak');
        if (vayupakCheckNew) {
          vayupakCheckNew.checked = false;
          if (typeof window.vayupakSyncVayupakCard === 'function') window.vayupakSyncVayupakCard();
        }
        if (typeof window.vayupakLoadPublishSchedule === 'function') {
          window.vayupakLoadPublishSchedule('', 'form-full', true);
        } else {
          document.getElementById('form-full-is-published').checked = true;
        }

        const deptSelect = document.getElementById('form-full-department');
        const authUser = window.vayupakAuthUser || (() => {
          try { return JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null'); } catch { return null; }
        })();
        if (deptSelect && authUser && authUser.department) {
          const deptVal = String(authUser.department).trim();
          const hasOpt = Array.from(deptSelect.options).some(o => o.value === deptVal);
          if (!hasOpt && deptVal) {
            const opt = document.createElement('option');
            opt.value = deptVal;
            opt.textContent = deptVal;
            deptSelect.appendChild(opt);
          }
          deptSelect.value = deptVal;
        }

        // เว้นว่าง ลว. ของหนังสือไว้ให้ผู้ใช้เลือกเองตามหนังสือจริง (ไม่ใช่วันที่อัปโหลดลงระบบ)
        document.getElementById('form-full-date-picker').value = '';
        document.getElementById('form-full-date').value = '';
        const previewEl = document.getElementById('doc-date-th-preview');
        if (previewEl) previewEl.textContent = 'ระบุวันที่ลงในหนังสือ (ลว.) ไม่ใช่วันที่อัปโหลดลงระบบ';

        // Reset category field
        handleCategorySelection('');
      }
    }

    function closeCreateDocView() {
      document.getElementById('view-create-document').classList.add('hidden');
      document.getElementById('view-documents').classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    const SUB_CATEGORIES_MAP = {
      'ประกาศ/คำสั่ง': ['มติคณะรัฐมนตรี', 'ระเบียบ : กระทรวงการคลัง', 'คำสั่ง/ประกาศ/หนังสือเวียน', 'คำสั่งมอบหมายและมอบอำนาจ', 'ระเบียบ : สำนักนายกรัฐมนตรี', 'ระเบียบและข้อบังคับต่างๆ', 'ระเบียบ', 'กฎกระทรวงแบ่งส่วนราชการ พ.ศ.2551', 'ระเบียบ  : หน่วยงานอื่น', 'PDPA', 'กฎหมายไอซีที', 'รัฐธรรมนูญ พ.ศ.๒๕๕๐'],
      'แต่งตั้งคณะกรรมการ': ['แต่งตั้ง/โยกย้าย', 'เลื่อนตำแหน่ง/เงินเดือน', 'ค.ต.ป. ประจำกระทรวงการคลัง', 'ส่วนตรวจสอบภายในระดับกระทรวง', 'การบรรจุ แต่งตั้ง', 'แต่งตั้งคณะกรรมการ'],
      'ฝึกอบรม/สัมมนา': ['หลักสูตรฝึกอบรมทั่วไป', 'ภาพอบรม/สัมมนา/เอกสารประกอบ', 'ฝึกอบรมด้าน ICT', 'ระเบียบและข้อบังคับต่างๆ', 'หลักสูตรฝึกอบรม/ทุน สพร.', 'ฝึกอบรม/สัมมนา', 'ปาฐกถาผู้บริหารระดับสูง'],
      'หนังสือเวียนทั่วไป': ['ทั่วไป', 'แถลงข่าว', 'ข่าวการประชุมคณะรัฐมนตรี', 'แบบฟอร์มสหกรณ์ออมทรัพย์กระทรวงการคลัง', 'แบบรายงานผลการประเมินตนเอง', 'หนังสือเวียน', 'แบบฟอร์ม', 'ข่าวเศรษฐกิจประจำวัน', 'สมุดโทรศัพท์']
    };
    window.SUB_CATEGORIES_MAP = SUB_CATEGORIES_MAP;

    // Dynamic field changing based on Category (ตามภาพที่ 1 และ 2)
    function handleCategorySelection(category, selectedSubCat = '') {
      // Update scope labels with category name
      const catBothSpan = document.getElementById('scope-target-cat-both');
      const catOnlySpan = document.getElementById('scope-target-cat-only');
      const catDisplay = category ? `"${category}"` : 'หมวดหมู่ที่เลือก';
      if (catBothSpan) catBothSpan.textContent = catDisplay;
      if (catOnlySpan) catOnlySpan.textContent = catDisplay;

      // Update sub-category dropdown
      const subRow = document.getElementById('row-sub-category');
      const subSelect = document.getElementById('form-full-sub-category');
      if (subRow && subSelect) {
        subSelect.innerHTML = '<option value="">เลือกหมวดหมู่ย่อย</option>';
        if (category && SUB_CATEGORIES_MAP[category]) {
          subRow.classList.remove('hidden');
          SUB_CATEGORIES_MAP[category].forEach(sub => {
            const opt = document.createElement('option');
            opt.value = sub;
            opt.textContent = sub;
            subSelect.appendChild(opt);
          });
          if (selectedSubCat && !SUB_CATEGORIES_MAP[category].includes(selectedSubCat)) {
            const extraOpt = document.createElement('option');
            extraOpt.value = selectedSubCat;
            extraOpt.textContent = selectedSubCat;
            subSelect.appendChild(extraOpt);
          }
          subSelect.value = selectedSubCat || '';
        } else {
          subRow.classList.add('hidden');
          subSelect.value = '';
        }
      }

      const row = document.getElementById('row-dynamic-number');
      const label = document.getElementById('dynamic-number-label');
      const input = document.getElementById('form-full-doc-no');
      const hint = document.getElementById('dynamic-number-hint');

      if (!row || !label || !input || !hint) return;

      if (!category) {
        row.classList.remove('hidden');
        label.innerHTML = `<span>เลขที่หนังสือ / ลว.</span>`;
        input.placeholder = 'เช่น ที่ พน 0604/ว 2246';
        hint.textContent = 'ตัวอย่าง ที่ พน 0604/ว 2246';
        updateDocNoDatePreview();
        if (typeof window.vayupakUpdateCategoryDestinationHint === 'function') window.vayupakUpdateCategoryDestinationHint();
        return;
      }

      row.classList.remove('hidden');

      if (category === 'ประกาศ/คำสั่ง') {
        label.innerHTML = `<span>เลขที่ประกาศ/คำสั่ง</span>`;
        input.placeholder = 'ระบุเลขที่ประกาศหรือคำสั่ง';
        hint.textContent = 'ตัวอย่าง คำสั่ง สป.กค. ที่ 15/2569';
      } else if (category === 'แต่งตั้งคณะกรรมการ') {
        label.innerHTML = `<span>เลขที่คำสั่งแต่งตั้ง</span>`;
        input.placeholder = 'ระบุเลขที่คำสั่งแต่งตั้ง';
        hint.textContent = 'ตัวอย่าง กค 0201.2/ว 1092';
      } else if (category === 'ฝึกอบรม/สัมมนา') {
        label.innerHTML = `<span>เลขที่หนังสือ / รุ่นที่</span>`;
        input.placeholder = 'ระบุเลขที่หนังสือหรือรุ่นที่จัดอบรม';
        hint.textContent = 'ตัวอย่าง กค 0201.3/ว 540 รุ่นที่ 1';
      } else {
        // หนังสือเวียนทั่วไป
        label.innerHTML = `<span>เลขที่หนังสือเวียน</span>`;
        input.placeholder = 'ระบุเลขที่หนังสือเวียน';
        hint.textContent = 'ตัวอย่าง กค 0306/ว 1420';
      }
      if (typeof window.vayupakUpdateCategoryDestinationHint === 'function') window.vayupakUpdateCategoryDestinationHint();
    }

    let selectedFullFileDataUrl = null;

    // File Selection in full form
    function handleFullFileSelect(e) {
      const file = e.target.files && e.target.files[0];
      if (file) {
        selectedFullFile = file;
        document.getElementById('full-drop-idle').classList.add('hidden');
        document.getElementById('full-drop-selected').classList.remove('hidden');
        document.getElementById('full-file-name').textContent = file.name;
        document.getElementById('full-file-size').textContent = `${(file.size / (1024 * 1024)).toFixed(1)} MB`;

        // Read file as Data URL so Director can view actual attached document!
        const reader = new FileReader();
        reader.onload = function(evt) {
          selectedFullFileDataUrl = evt.target.result;
        };
        reader.readAsDataURL(file);

        // If title is empty, auto-fill with file name (without extension) as instructed!
        const titleInput = document.getElementById('form-full-title');
        if (titleInput && !titleInput.value.trim()) {
          const nameWithoutExt = file.name.replace(/\.[^/.]+$/, "");
          titleInput.value = nameWithoutExt;
          showToast('นำชื่อไฟล์มาใช้เป็นชื่อเอกสารอัตโนมัติแล้ว');
        }
        autoSummarizeFromSelectedFile(false);
      }
    }

    async function autoSummarizeFromSelectedFile(force = false) {
      return window.vayupakApplyAutoSummaryToForm(selectedFullFile, force);
    }

    function removeFullSelectedFile(e) {
      e.stopPropagation();
      selectedFullFile = null;
      selectedFullFileDataUrl = null;
      document.getElementById('form-full-file-input').value = '';
      document.getElementById('full-drop-idle').classList.remove('hidden');
      document.getElementById('full-drop-selected').classList.add('hidden');
    }

    // Submit Document Form
    async function submitCreateDocForm() {
      const category = document.getElementById('form-full-category').value;
      const subCategory = document.getElementById('form-full-sub-category')?.value || '';
      if (!category) {
        alert('กรุณาเลือกหมวดหมู่ของเอกสาร');
        document.getElementById('form-full-category').focus();
        return;
      }

      const docNo = document.getElementById('form-full-doc-no').value.trim();
      let title = document.getElementById('form-full-title').value.trim();

      // Fallback title to filename if empty
      if (!title && selectedFullFile) {
        title = selectedFullFile.name.replace(/\.[^/.]+$/, "");
      }

      if (!title) {
        alert('กรุณาระบุชื่อเอกสาร');
        document.getElementById('form-full-title').focus();
        return;
      }

      const editId = document.getElementById('form-edit-id').value;
      const docTypeSelect = document.getElementById('form-full-doc-type');
      const docType = docTypeSelect ? docTypeSelect.value : (document.querySelector('input[name="doc_type"]:checked')?.value || 'file');
      const displayScope = document.querySelector('input[name="display_scope"]:checked')?.value || 'both';
      const linkUrl = document.getElementById('form-full-link-url').value.trim();
      const period = document.getElementById('form-full-period').value.trim();
      const periodStart = document.getElementById('form-period-start')?.value || '';
      const periodEnd = document.getElementById('form-period-end')?.value || '';
      const periodMode = currentPeriodMode;

      const existingDoc = editId ? documents.find(d => String(d.id) === String(editId)) : null;
      const hasExistingFile = Boolean(
        existingDoc &&
        (existingDoc.file_path || (existingDoc.doc_type !== 'link' && existingDoc.file_name)) &&
        !document.getElementById('full-drop-selected')?.classList.contains('hidden')
      );

      if ((docType === 'file' || docType === 'both') && !selectedFullFile && !hasExistingFile) {
        const dropZone = document.getElementById('form-full-drop-zone');
        if (dropZone) {
          dropZone.classList.add('border-rose-500', 'ring-2', 'ring-rose-200', 'bg-rose-50/40');
          dropZone.scrollIntoView({ behavior: 'smooth', block: 'center' });
          setTimeout(() => dropZone.classList.remove('border-rose-500', 'ring-2', 'ring-rose-200', 'bg-rose-50/40'), 3000);
        }
        showToast('กรุณาอัปโหลดไฟล์เอกสารก่อนบันทึกข้อมูล', 'error');
        return;
      }

      if ((docType === 'link' || docType === 'both') && !linkUrl) {
        const linkEl = document.getElementById('form-full-link-url');
        showToast('กรุณาระบุลิงก์เอกสาร (URL) ก่อนบันทึกข้อมูล', 'error');
        if (linkEl) {
          linkEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
          linkEl.focus();
        }
        return;
      }

      if ((docType === 'link' || docType === 'both') && !/^https?:\/\/.+/i.test(linkUrl)) {
        const linkEl = document.getElementById('form-full-link-url');
        showToast('รูปแบบลิงก์ไม่ถูกต้อง กรุณาขึ้นต้นด้วย http:// หรือ https://', 'error');
        if (linkEl) {
          linkEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
          linkEl.focus();
        }
        return;
      }

      const desc = document.getElementById('form-full-desc').value.trim();
      const note = document.getElementById('form-full-note').value.trim();
      const lang = document.getElementById('form-full-lang').value;
      const docDateYmd = (document.getElementById('form-full-date-picker')?.value || '').trim() || parseLetterDateFromDocNo(docNo);
      const docDate = (document.getElementById('form-full-date')?.value || '').trim() || (docDateYmd ? formatThaiDateFromYMD(docDateYmd) : '');
      const department = document.getElementById('form-full-department').value;
      const urgency = document.getElementById('form-full-urgency').value;
      const requiresApproval = document.getElementById('form-requires-approval')?.value === 'yes';
      const approvalStatus = requiresApproval ? 'pending' : 'approved';
      const publishStartRaw = (document.getElementById('form-full-publish-start')?.value || '').trim();
      const publishStartIso = publishStartRaw ? new Date(publishStartRaw).toISOString() : null;
      const isFutureScheduled = Boolean(publishStartIso && new Date(publishStartIso).getTime() > Date.now());
      // หากตั้งเวลาล่วงหน้า (ไม่ต้องอนุมัติ) ให้บันทึก is_published=true เพื่อรอขึ้นหน้าเว็บอัตโนมัติตาม publish_start (สถานะหน้าเว็บจะยังปิดจนถึงเวลา)
      // หากต้องส่ง ผอ.ส่วน อนุมัติ ให้ is_published=false และเก็บ publish_start ไว้ เมื่อ ผอ.อนุมัติระบบจะขึ้นตามเวลาที่กำหนด
      const isPublished = requiresApproval
        ? false
        : (isFutureScheduled ? true : document.getElementById('form-full-is-published').checked);
      const isPinned = document.getElementById('form-full-is-pinned').checked;
      const publishVayupak = Boolean(document.getElementById('form-full-publish-vayupak')?.checked);

      const fileName = docType === 'link' ? (title + ' (ลิงก์)') : (selectedFullFile ? selectedFullFile.name : (docNo ? 'ว_' + docNo.replace(/[^a-zA-Z0-9ก-๙]/g, '_') + '.pdf' : 'เอกสาร.pdf'));
      const fileSize = docType === 'link' ? 'ลิงก์ภายนอก' : (selectedFullFile ? `${(selectedFullFile.size / (1024 * 1024)).toFixed(1)} MB` : '1.8 MB');

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const payload = {
          title,
          doc_no: docNo,
          category,
          sub_category: subCategory || null,
          department,
          urgency,
          description: desc,
          note,
          language: lang,
          doc_type: docType,
          display_scope: displayScope,
          link_url: linkUrl,
          period: period || null,
          doc_date: docDateYmd || null,
          date_th: docDate || null,
          is_published: isPublished,
          is_pinned: isPinned,
          publish_vayupak: publishVayupak,
          publish_start: publishStartIso,
          approval_status: approvalStatus,
          ...(editId ? { director_note: '' } : {})
        };

        if (editId) {
          let updated = null;
          if (selectedFullFile) {
            const fd = new FormData();
            Object.entries(payload).forEach(([k, v]) => {
              if (k === 'publish_start') {
                fd.append(k, v ? String(v) : '');
              } else if (v !== undefined && v !== null) {
                fd.append(k, String(v));
              }
            });
            fd.append('file', selectedFullFile);
            const res = await fetch(`${window.VAYUPAK_API_BASE}/documents/${Number(editId)}`, {
              method: 'PUT',
              headers: { Authorization: `Bearer ${token}` },
              body: fd
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถบันทึกการแก้ไขได้');
            updated = json.data ? window.vayupakMapApiDoc(json.data) : null;
            selectedFullFile = null;
            selectedFullFileDataUrl = null;
          } else {
            updated = await window.vayupakUpdateDocApi(Number(editId), payload);
          }
          const idx = documents.findIndex(d => d.id == editId);
          if (idx !== -1 && updated) {
            documents[idx] = { ...documents[idx], ...updated };
          }
          addAuditLog('แก้ไขเอกสาร', `${title || '-'} (${docNo || '-'})`);
          showToast('บันทึกการแก้ไขเอกสารเรียบร้อยแล้ว');
        } else {
          const fd = new FormData();
          Object.entries(payload).forEach(([k, v]) => {
            if (v !== undefined && v !== null) fd.append(k, String(v));
          });
          if (selectedFullFile) {
            fd.append('file', selectedFullFile);
          }
          const res = await fetch(`${window.VAYUPAK_API_BASE}/documents`, {
            method: 'POST',
            headers: { Authorization: `Bearer ${token}` },
            body: fd
          });
          const json = await res.json().catch(() => ({}));
          if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถสร้างเอกสารได้');
          selectedFullFile = null;
          selectedFullFileDataUrl = null;
          const mapped = window.vayupakMapApiDoc(json.data);
          documents.unshift(mapped);
          addAuditLog('เพิ่มเอกสาร', `${title || '-'} (${docNo || '-'})`);
          showToast(
            requiresApproval && isFutureScheduled
              ? 'ส่งต่อให้ "ผอ.ส่วน" พิจารณาแล้ว — เมื่ออนุมัติระบบจะขึ้นหน้าเว็บตามเวลาที่กำหนด'
              : (requiresApproval
                  ? 'บันทึกข้อมูลและส่งต่อให้ "ผอ.ส่วน" พิจารณาอนุมัติเรียบร้อยแล้ว'
                  : (isFutureScheduled
                      ? 'ตั้งเวลาขึ้นหน้าเว็บแล้ว (สถานะปิดอยู่ และจะเผยแพร่อัตโนมัติเมื่อถึงเวลา)'
                      : 'สร้างเอกสารดาวน์โหลดสำเร็จเรียบร้อยแล้ว'))
          );
        }

        closeCreateDocView();
        applyFilters();
        renderDirectorPendingBanner();
        renderDirectorRevisionBanner();
      } catch (err) {
        alert(err.message || 'เกิดข้อผิดพลาดในการบันทึกเอกสาร');
      }
    }

    // ==========================================
    // FILTER & SEARCH LOGIC
    // ==========================================
    async function applyFilters() {
      currentPage = 1;
      await fetchAdminDocumentsPage();
    }

    function handleSearch(val) {
      const clearBtn = document.getElementById('admin-search-clear');
      if (clearBtn) {
        if (val.length > 0) clearBtn.classList.remove('hidden');
        else clearBtn.classList.add('hidden');
      }
      applyFilters();
    }

    function clearSearch() {
      const input = document.getElementById('admin-search-input');
      if (input) input.value = '';
      const clearBtn = document.getElementById('admin-search-clear');
      if (clearBtn) clearBtn.classList.add('hidden');
      applyFilters();
    }

    function toggleFilterDrawer() {
      const drawer = document.getElementById('filter-drawer');
      const chevron = document.getElementById('filter-chevron');
      if (drawer) {
        drawer.classList.toggle('hidden');
        if (chevron) {
          chevron.classList.toggle('rotate-180');
        }
      }
    }

    function resetAllFilters() {
      const searchInput = document.getElementById('admin-search-input');
      if (searchInput) searchInput.value = '';
      const cat = document.getElementById('filter-category');
      if (cat) cat.value = 'all';
      const dept = document.getElementById('filter-department');
      if (dept) dept.value = 'all';
      const st = document.getElementById('filter-status');
      if (st) st.value = 'all';
      
      const clearBtn = document.getElementById('admin-search-clear');
      if (clearBtn) clearBtn.classList.add('hidden');

      setOwnerScope('all');
      showToast('ล้างการค้นหาและตัวกรองเรียบร้อยแล้ว');
    }

    // ==========================================
    // RENDER TABLE ROWS (ตามรูปภาพ)
    // ==========================================
    function renderTable() {
      const tbody = document.getElementById('document-table-body');
      if (!tbody) return;

      const total = totalServerItems;
      const totalPages = totalServerPages;
      if (currentPage > totalPages) currentPage = totalPages;

      const startIndex = (currentPage - 1) * itemsPerPage;
      const pageDocs = filteredDocuments;
      const endIndex = total > 0 ? Math.min(startIndex + pageDocs.length, total) : 0;

      // Update counters
      const pageStartEl = document.getElementById('page-start');
      const pageEndEl = document.getElementById('page-end');
      const totalItemsEl = document.getElementById('total-items');
      const statTotalEl = document.getElementById('stat-total');
      if (pageStartEl) pageStartEl.textContent = total > 0 ? (startIndex + 1).toLocaleString() : 0;
      if (pageEndEl) pageEndEl.textContent = endIndex.toLocaleString();
      if (totalItemsEl) totalItemsEl.textContent = total.toLocaleString();
      if (statTotalEl) statTotalEl.textContent = total.toLocaleString();

      if (pageDocs.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="12" class="py-12 text-center text-slate-400">
              <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-xl">
                <i class="fa-regular fa-folder-open"></i>
              </div>
              <p class="font-medium">ไม่พบรายการเอกสารตามเงื่อนไขที่ค้นหา</p>
              <button onclick="resetAllFilters()" class="mt-2 text-xs text-sky-600 hover:underline">ล้างตัวกรองทั้งหมด</button>
            </td>
          </tr>
        `;
        renderPagination(totalPages);
        return;
      }

      let html = '';
      pageDocs.forEach((doc, idx) => {
        const itemNumber = startIndex + idx + 1;
        const isChecked = selectedIds.has(doc.id);
        const isPinned = !!doc.is_pinned;
        const isPublished = doc.is_published !== false;
        const isScheduled = !!doc.is_scheduled;
        const isLive = doc.is_live !== undefined ? !!doc.is_live : (isPublished && !isScheduled);

        // Category style
        let catBadge = 'bg-blue-50 text-blue-700 border-blue-200';
        if (doc.category === 'ประกาศ/คำสั่ง') catBadge = 'bg-purple-50 text-purple-700 border-purple-200';
        else if (doc.category === 'แต่งตั้งคณะกรรมการ') catBadge = 'bg-amber-50 text-amber-700 border-amber-200';
        else if (doc.category === 'ฝึกอบรม/สัมมนา') catBadge = 'bg-sky-50 text-sky-700 border-sky-200';

        html += `
          <tr id="doc-row-${doc.id}" class="transition border-b border-slate-200/80 ${!isPublished ? 'doc-unpublished' : (isScheduled ? 'bg-indigo-50/40 hover:bg-indigo-50/70 text-slate-700' : (isChecked ? 'bg-sky-50/80' : 'hover:bg-sky-50/40 text-slate-700'))}">
            <!-- Checkbox -->
            <td class="py-3 px-3 text-center">
              ${window.vayupakCanEditDoc(doc) ? `
                <input type="checkbox" onchange="toggleSelectDoc(${doc.id}, this)" ${isChecked ? 'checked' : ''} class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 cursor-pointer">
              ` : `
                <input type="checkbox" disabled title="จัดการได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง" class="w-4 h-4 rounded text-slate-300 cursor-not-allowed opacity-50">
              `}
            </td>

            <!-- # -->
            <td class="py-3 px-3 text-center text-slate-400 font-mono text-[11px]">${itemNumber}</td>

            <!-- ภาษา & ชนิด (ธงชาติไทย + PDF หรือ ลิงก์) -->
            <td class="py-3 px-3 text-center">
              <div class="inline-flex flex-col items-center gap-1">
                <span class="text-base" title="${escapeHtml(doc.language || 'ภาษาไทย')}">🇹🇭</span>
                ${doc.doc_type === 'link' ? `
                  <span class="text-[10px] bg-emerald-50 text-emerald-700 font-bold px-1.5 py-0.5 rounded border border-emerald-200 flex items-center gap-0.5"><i class="fa-solid fa-link text-[9px]"></i> ลิงก์</span>
                ` : doc.doc_type === 'both' ? `
                  <span class="text-[10px] bg-sky-50 text-royal-700 font-bold px-1.5 py-0.5 rounded border border-sky-200 flex items-center gap-0.5"><i class="fa-solid fa-file-lines text-[9px]"></i> ไฟล์+ลิงก์</span>
                ` : `
                  <span class="text-[10px] bg-rose-50 text-rose-600 font-bold px-1.5 py-0.5 rounded border border-rose-200 flex items-center gap-0.5"><i class="fa-solid fa-file-pdf text-[9px]"></i> PDF</span>
                `}
              </div>
            </td>

            <!-- ชื่อไฟล์ / ชื่อเอกสาร -->
            <td class="py-3 px-4">
              <div class="flex items-center gap-2 mb-1 flex-wrap">
                <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded-md bg-royal-50 text-royal-700 border border-royal-200">
                  ${escapeHtml(doc.doc_no_display || doc.doc_no || 'ไม่ระบุเลขที่')}
                </span>
                ${doc.urgency && doc.urgency !== 'ปกติ' ? `
                  <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full ${doc.urgency === 'ด่วนที่สุด' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800'}">
                    ${escapeHtml(doc.urgency)}
                  </span>
                ` : ''}
                ${doc.approval_status === 'pending' ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <span>รอ ผอ.ลงนาม</span>
                  </span>
                ` : ''}
                ${doc.approval_status === 'revision' ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-300">
                    <i class="fa-solid fa-rotate-left text-[9px]"></i>
                    <span>ผอ.ส่วน ส่งกลับแก้ไข</span>
                  </span>
                ` : ''}
                ${doc.publish_vayupak ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200" title="เอกสารนี้เผยแพร่บนหน้าหนังสือเวียน (vayupak.net) ด้วย">
                    <i class="fa-solid fa-globe text-[9px]"></i>
                    <span>vayupak.net</span>
                  </span>
                ` : ''}
                ${isScheduled ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800 border border-indigo-300" title="สถานะปิดอยู่ จะขึ้นหน้าเว็บอัตโนมัติตามเวลาที่กำหนด">
                    <i class="fa-regular fa-clock text-[9px]"></i>
                    <span>${doc.approval_status === 'pending' ? `กำหนดขึ้นเว็บหลังอนุมัติ: ${escapeHtml(doc.publish_start_th)}` : `ตั้งเวลาขึ้นเว็บ: ${escapeHtml(doc.publish_start_th)} (ปิดอยู่ • เห็นเฉพาะผู้อัปโหลด)`}</span>
                  </span>
                ` : ''}
                ${!isPublished && doc.approval_status !== 'pending' ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 border border-slate-300">
                    <i class="fa-solid fa-eye-slash text-[9px]"></i>
                    <span>ยังไม่โชว์ในเว็บ (ฉบับร่าง • เห็นเฉพาะผู้อัปโหลด)</span>
                  </span>
                ` : ''}
              </div>

              <!-- Title -->
              <a href="#" onclick="openCreateDocView(${doc.id}); return false;" class="doc-title-link text-xs sm:text-sm font-semibold ${isPublished ? 'text-slate-900 hover:text-royal-700' : 'text-slate-600'} transition font-doc line-clamp-2 leading-snug" title="${escapeHtml(doc.title)}">
                ${escapeHtml(doc.title)}
              </a>

              <!-- Period Badge (หากมีระยะเวลากิจกรรม) -->
              ${doc.period ? `
                <div class="mt-1.5">
                  <span class="inline-flex items-center gap-1.5 text-[11px] px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-300 font-medium">
                    <i class="fa-regular fa-calendar-days text-amber-600 text-[11px]"></i>
                    <span>กำหนดการ/ระยะเวลากิจกรรม: <strong>${escapeHtml(doc.period)}</strong></span>
                  </span>
                </div>
              ` : ''}

              <!-- Sub-metadata -->
              <div class="text-[11px] text-slate-400 mt-1.5 flex items-center gap-3 flex-wrap">
                ${doc.doc_type === 'link' ? `
                  <a href="${escapeHtml(doc.link_url || '#')}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 hover:underline font-mono truncate max-w-xs flex items-center gap-1">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-emerald-500"></i>
                    <span>${escapeHtml(doc.link_url || 'https://...')}</span>
                  </a>
                ` : doc.doc_type === 'both' ? `
                  <span class="text-slate-500 font-mono"><i class="fa-solid fa-paperclip text-[10px] mr-1 text-slate-400"></i>${escapeHtml(doc.file_name || 'เอกสาร.pdf')} (${escapeHtml(doc.file_size || '1.2 MB')})</span>
                  <a href="${escapeHtml(doc.link_url || '#')}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 hover:underline font-mono truncate max-w-xs flex items-center gap-1">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-emerald-500"></i>
                    <span>${escapeHtml(doc.link_url || 'https://...')}</span>
                  </a>
                ` : `
                  <span class="text-slate-500 font-mono"><i class="fa-solid fa-paperclip text-[10px] mr-1 text-slate-400"></i>${escapeHtml(doc.file_name || 'เอกสาร.pdf')} (${escapeHtml(doc.file_size || '1.2 MB')})</span>
                `}
                <span class="text-slate-400">• ID: ${doc.id}</span>
              </div>
            </td>

            <!-- ชื่อหมวดหมู่ & ขอบเขตการแสดงผล -->
            <td class="py-3 px-3 whitespace-nowrap">
              <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-lg border ${catBadge}">
                ${escapeHtml(doc.category || 'ทั่วไป')}
              </span>
              <div class="mt-1">
                ${doc.display_scope === 'category_only' ? `
                  <span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-300 font-medium" title="แสดงเฉพาะเมื่อเข้าแท็บหมวด ${escapeHtml(doc.category)} เท่านั้น ไม่แสดงในหน้าหนังสือเวียนทั้งหมด">
                    <i class="fa-solid fa-filter text-amber-600 text-[9px]"></i>
                    <span>เฉพาะในหมวด</span>
                  </span>
                ` : `
                  <span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-md bg-sky-50 text-royal-700 border border-sky-200 font-medium" title="แสดงทั้งในหน้าหมวดหมู่และหน้าหนังสือเวียนทั้งหมด">
                    <i class="fa-solid fa-layer-group text-royal-600 text-[9px]"></i>
                    <span>หน้าทั้งหมด + หมวด</span>
                  </span>
                `}
              </div>
            </td>

            <!-- ปักหมุด Toggle (ตามรูปภาพ) -->
            <td class="py-3 px-3 text-center">
              ${(() => { const canEdit = window.vayupakCanEditDoc(doc); return `
              <label class="inline-flex items-center ${canEdit ? 'cursor-pointer' : 'cursor-not-allowed opacity-50'}" title="${canEdit ? 'สลับสถานะปักหมุด' : 'แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง'}">
                <input type="checkbox" ${canEdit ? `onchange="togglePin(${doc.id}, this.checked)"` : 'disabled'} ${isPinned ? 'checked' : ''} class="sr-only switch-checkbox">
                <div class="w-9 h-5 bg-slate-300 rounded-full transition relative switch-label">
                  <div class="w-3.5 h-3.5 bg-white rounded-full absolute top-0.5 left-0.5 transition switch-dot shadow-2xs"></div>
                </div>
              </label>`; })()}
            </td>

            <!-- สถานะ Toggle (ปิดอยู่หากตั้งเวลาล่วงหน้าหรือรอ ผอ.ลงนาม) -->
            <td class="py-3 px-3 text-center">
              ${(() => {
                const canEdit = window.vayupakCanEditDoc(doc);
                const isPendingApproval = doc.approval_status === 'pending';
                const canToggleNow = canEdit && !isPendingApproval;
                const tip = isPendingApproval
                  ? 'รอ ผอ.ส่วน อนุมัติก่อนเผยแพร่'
                  : (isScheduled
                      ? `ตั้งเวลาขึ้นเว็บ ${doc.publish_start_th} (เปิดสวิตช์เพื่อเผยแพร่ทันที)`
                      : (canEdit ? 'เปิด/ปิด การแสดงผลบนเว็บไซต์' : 'แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง'));
                return `
              <label class="inline-flex items-center ${canToggleNow ? 'cursor-pointer' : 'cursor-not-allowed opacity-50'}" title="${escapeHtml(tip)}">
                <input type="checkbox" ${canToggleNow ? `onchange="togglePublish(${doc.id}, this.checked)"` : 'disabled'} ${isLive ? 'checked' : ''} class="sr-only switch-checkbox">
                <div class="w-9 h-5 bg-slate-300 rounded-full transition relative switch-label">
                  <div class="w-3.5 h-3.5 bg-white rounded-full absolute top-0.5 left-0.5 transition switch-dot shadow-2xs"></div>
                </div>
              </label>`;
              })()}
            </td>

            <!-- vayupak.net Toggle -->
            <td class="py-3 px-3 text-center">
              ${(() => {
                const canEdit = window.vayupakCanEditDoc(doc);
                const isVayupak = doc.publish_vayupak === true;
                return `
              <label class="inline-flex items-center ${canEdit ? 'cursor-pointer' : 'cursor-not-allowed opacity-50'}" title="${canEdit ? 'เปิด/ปิด การเผยแพร่บนหน้าหนังสือเวียน (vayupak.net)' : 'แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง'}">
                <input type="checkbox" ${canEdit ? `onchange="toggleVayupak(${doc.id}, this.checked)"` : 'disabled'} ${isVayupak ? 'checked' : ''} class="sr-only switch-checkbox">
                <div class="w-9 h-5 bg-slate-300 rounded-full transition relative switch-label">
                  <div class="w-3.5 h-3.5 bg-white rounded-full absolute top-0.5 left-0.5 transition switch-dot shadow-2xs"></div>
                </div>
              </label>`;
              })()}
            </td>

            <!-- วันที่สร้าง (ตามรูปภาพ) -->
            <td class="py-3 px-3 text-[11px] text-slate-600 whitespace-nowrap">
              ${escapeHtml(doc.date_th || doc.date || '9 พ.ย. 2569')}
            </td>

            <!-- สร้างโดย (ตามรูปภาพ) -->
            <td class="py-3 px-3 text-[11px] text-slate-600 whitespace-nowrap">
              <span class="font-mono text-slate-700">
                ${escapeHtml(doc.created_by || 'Wiwanthanee')}
              </span>
            </td>

            <!-- วันที่แก้ไข (ตามรูปภาพ) -->
            <td class="py-3 px-3 text-[11px] text-slate-500 whitespace-nowrap">
              ${escapeHtml(doc.updated_at || '-')}
            </td>

            <!-- จัดการ (แก้ไข, เปิดดู, ลบ) -->
            <td class="py-3 px-3 text-center">
              <div class="flex items-center justify-center gap-1.5">
                ${window.vayupakCanEditDoc(doc) ? `
                  <button onclick="openCreateDocView(${doc.id})" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไข">
                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                  </button>
                ` : `
                  <button disabled class="w-7 h-7 rounded-lg bg-slate-100 text-slate-300 flex items-center justify-center cursor-not-allowed" title="แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง">
                    <i class="fa-solid fa-lock text-[10px]"></i>
                  </button>
                `}
                ${doc.doc_type === 'link' ? `
                  <a href="${escapeHtml(doc.link_url || '#')}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 flex items-center justify-center transition" title="เปิดลิงก์ภายนอก">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                  </a>
                ` : doc.doc_type === 'both' ? `
                  <button onclick="previewDocument(${doc.id})" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" title="ดูเอกสาร">
                    <i class="fa-solid fa-file-pdf text-xs text-rose-600"></i>
                  </button>
                  <a href="${escapeHtml(doc.link_url || '#')}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 flex items-center justify-center transition" title="เปิดลิงก์ภายนอก">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                  </a>
                ` : `
                  <button onclick="previewDocument(${doc.id})" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" title="ดูเอกสาร">
                    <i class="fa-solid fa-file-pdf text-xs text-rose-600"></i>
                  </button>
                `}
                ${window.vayupakCanEditDoc(doc) ? `
                  <button onclick="confirmSingleDelete(${doc.id})" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบ">
                    <i class="fa-regular fa-trash-can text-xs"></i>
                  </button>
                ` : ''}
              </div>
            </td>
          </tr>
        `;
      });

      tbody.innerHTML = html;
      renderPagination(totalPages);
      updateBatchDeleteButton();
    }

    // Pagination Controls
    function renderPagination(totalPages) {
      const container = document.getElementById('pagination-controls');
      if (!container) return;

      if (totalPages <= 1) {
        container.innerHTML = '';
        return;
      }

      let html = `
        <button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''} class="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center text-slate-600 text-xs ${currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-200'}">
          <i class="fa-solid fa-chevron-left text-[10px]"></i>
        </button>
      `;

      const pages = [];
      const delta = 2;
      for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - delta && i <= currentPage + delta)) {
          pages.push(i);
        } else if (pages[pages.length - 1] !== '...') {
          pages.push('...');
        }
      }

      pages.forEach(p => {
        if (p === '...') {
          html += `<span class="px-1.5 text-slate-400 text-xs">...</span>`;
        } else {
          const isActive = p === currentPage;
          html += `
            <button onclick="changePage(${p})" class="min-w-[28px] px-1.5 h-7 rounded-lg text-xs font-semibold ${isActive ? 'bg-royal-600 text-white shadow-2xs' : 'border border-slate-200 text-slate-700 hover:bg-slate-100'}">
              ${p.toLocaleString()}
            </button>
          `;
        }
      });

      html += `
        <button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''} class="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center text-slate-600 text-xs ${currentPage === totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-200'}">
          <i class="fa-solid fa-chevron-right text-[10px]"></i>
        </button>
      `;

      container.innerHTML = html;
    }

    async function changePage(page) {
      if (page < 1 || page > totalServerPages) return;
      currentPage = page;
      await fetchAdminDocumentsPage();
      const tableEl = document.getElementById('document-table-body')?.closest('table');
      if (tableEl) tableEl.scrollIntoView({ behavior: 'instant', block: 'start' });
    }

    // Toggle Checkboxes (only allow selecting documents user can edit)
    function toggleSelectAll(masterCheckbox) {
      const isChecked = masterCheckbox.checked;
      filteredDocuments.forEach(doc => {
        if (!window.vayupakCanEditDoc || window.vayupakCanEditDoc(doc)) {
          if (isChecked) selectedIds.add(doc.id);
          else selectedIds.delete(doc.id);
        }
      });
      renderTable();
    }

    function toggleSelectDoc(id, checkbox) {
      if (checkbox.checked) selectedIds.add(id);
      else selectedIds.delete(id);
      updateBatchDeleteButton();
    }

    function updateBatchDeleteButton() {
      const btn = document.getElementById('batch-delete-btn');
      const counter = document.getElementById('selected-count');
      const count = selectedIds.size;
      if (counter) counter.textContent = count;
      if (btn) {
        if (count > 0) {
          btn.disabled = false;
          btn.classList.remove('bg-rose-50', 'text-rose-400', 'border-rose-200', 'cursor-not-allowed');
          btn.classList.add('bg-rose-600', 'text-white', 'border-transparent', 'hover:bg-rose-700', 'shadow-xs');
        } else {
          btn.disabled = true;
          btn.classList.add('bg-rose-50', 'text-rose-400', 'border-rose-200', 'cursor-not-allowed');
          btn.classList.remove('bg-rose-600', 'text-white', 'border-transparent', 'hover:bg-rose-700', 'shadow-xs');
        }
      }
    }

    // Interactive Toggles: Pin & Published (with API + role/department guard)
    async function togglePin(id, isPinned) {
      const doc = documents.find(d => d.id === id);
      if (!doc) return;
      if (!window.vayupakCanEditDoc(doc)) {
        showToast('ไม่มีสิทธิ์แก้ไขเอกสารนอกส่วนงานของท่าน');
        applyFilters();
        return;
      }
      try {
        await window.vayupakUpdateDocApi(id, { is_pinned: isPinned });
        doc.is_pinned = isPinned;
        updateStats();
        showToast(isPinned ? 'ปักหมุดเอกสารนี้แล้ว' : 'ยกเลิกการปักหมุดแล้ว');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกการปักหมุดได้');
        applyFilters();
      }
    }

    async function togglePublish(id, isPublished) {
      const doc = documents.find(d => String(d.id) === String(id));
      if (!doc) return;
      if (!window.vayupakCanEditDoc(doc)) {
        showToast('ไม่มีสิทธิ์แก้ไขเอกสารนอกส่วนงานของท่าน');
        applyFilters();
        return;
      }
      try {
        const updateBody = (isPublished && doc.is_scheduled)
          ? { is_published: true, publish_start: null }
          : { is_published: isPublished };
        await window.vayupakUpdateDocApi(id, updateBody);
        doc.is_published = isPublished;
        if (updateBody.publish_start === null) {
          doc.publish_start = null;
          doc.is_scheduled = false;
        }
        applyFilters();
        showToast(
          updateBody.publish_start === null
            ? 'เปิดการเผยแพร่เอกสารทันทีแล้ว (ยกเลิกการตั้งเวลาล่วงหน้า)'
            : (isPublished ? 'เปิดการเผยแพร่เอกสารแล้ว (แสดงบนเว็บไซต์)' : 'ปิดการแสดงผลแล้ว (แถบสีเทา / ฉบับร่าง)')
        );
      } catch (err) {
        showToast(err.message || 'ไม่สามารถเปลี่ยนสถานะเผยแพร่ได้');
        applyFilters();
      }
    }

    async function toggleVayupak(id, isVayupak) {
      const doc = documents.find(d => String(d.id) === String(id));
      if (!doc) return;
      if (!window.vayupakCanEditDoc(doc)) {
        showToast('ไม่มีสิทธิ์แก้ไขเอกสารนอกส่วนงานของท่าน');
        applyFilters();
        return;
      }
      try {
        await window.vayupakUpdateDocApi(id, { publish_vayupak: isVayupak });
        doc.publish_vayupak = isVayupak;
        renderTable();
        showToast(isVayupak ? 'เปิดการเผยแพร่บนหน้า vayupak.net แล้ว' : 'ปิดการเผยแพร่บนหน้า vayupak.net แล้ว (แสดงเฉพาะหน้า สป.กค.)');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถเปลี่ยนสถานะ vayupak.net ได้');
        applyFilters();
      }
    }

    // Stats update
    function updateStats() {
      const total = totalServerItems || documents.length;
      const published = documents.filter(d => d.is_published !== false).length;
      const pinned = documents.filter(d => !!d.is_pinned).length;
      const draft = documents.length - published;

      document.getElementById('stat-total').textContent = total.toLocaleString();
      document.getElementById('stat-published').textContent = published;
      document.getElementById('stat-pinned').textContent = pinned;
      document.getElementById('stat-draft').textContent = draft;

      const badge = document.getElementById('tab-doc-badge');
      if (badge) badge.textContent = total.toLocaleString();
    }

    async function renderDirectorPendingBanner() {
      const banner = document.getElementById('director-pending-banner');
      const listContainer = document.getElementById('director-pending-list');
      const countEl = document.getElementById('director-pending-count');
      if (!banner || !listContainer) return;

      let pendingDocs = [];
      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/documents?page=1&limit=100&approval_status=pending`, {
          headers: window.vayupakAuthHeaders()
        });
        if (res.ok) {
          const json = await res.json();
          pendingDocs = (json.data || [])
            .map(window.vayupakMapApiDoc)
            .filter(d => d.approval_status === 'pending' && (!window.vayupakCanEditDoc || window.vayupakCanEditDoc(d)));

          pendingDocs.forEach(pd => {
            if (!documents.some(d => String(d.id) === String(pd.id))) {
              documents.push(pd);
            }
          });
        }
      } catch (err) {
        console.warn('renderDirectorPendingBanner error:', err.message);
      }

      if (countEl) countEl.textContent = pendingDocs.length;
      if (pendingDocs.length === 0) {
        listContainer.innerHTML = `
          <div class="col-span-full py-4 text-center text-xs text-slate-400">
            ยังไม่มีเอกสารที่รอ ผอ.ลงนามในขณะนี้
          </div>
        `;
        return;
      }

      banner.classList.remove('hidden');
      listContainer.innerHTML = pendingDocs.map(doc => {
        const docNo = doc.doc_no || doc.doc_number || '-';
        const uploaderName = doc.created_by || 'เจ้าหน้าที่';
        const dateTh = doc.date_th || doc.date || '-';
        return `
          <div class="bg-white rounded-xl border border-amber-200 p-3 shadow-2xs hover:shadow-xs hover:border-amber-400 transition flex flex-col justify-between gap-2">
            <div class="space-y-1.5">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-900 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-300">
                  <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                  <span>รอ ผอ.ลงนาม</span>
                </span>
                <span class="text-[11px] font-mono font-medium text-slate-500">${escapeHtml(docNo)}</span>
              </div>
              <h4 class="text-xs font-bold text-slate-800 line-clamp-2 font-doc leading-snug" title="${escapeHtml(doc.title || '')}">
                ${escapeHtml(doc.title || '')}
              </h4>
              ${doc.is_scheduled && doc.publish_start_th ? `
                <div class="inline-flex items-center gap-1 text-[10px] font-semibold text-indigo-800 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200">
                  <i class="fa-regular fa-clock text-[9px] text-indigo-600"></i>
                  <span>ขึ้นเว็บหลังอนุมัติ: ${escapeHtml(doc.publish_start_th)}</span>
                </div>
              ` : ''}
              <div class="text-[11px] text-slate-500 flex items-center justify-between gap-2">
                <span class="truncate"><i class="fa-regular fa-user text-amber-600 mr-1"></i>${escapeHtml(uploaderName)}</span>
                <span class="font-mono text-[10.5px] text-slate-400 flex-shrink-0">${escapeHtml(dateTh)}</span>
              </div>
            </div>
            <div class="pt-1 flex justify-end">
              <button type="button" onclick="openCreateDocView(${doc.id})" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-semibold transition flex items-center gap-1.5">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>ดู / แก้ไขเอกสาร</span>
              </button>
            </div>
          </div>
        `;
      }).join('');
    }

    async function renderDirectorRevisionBanner() {
      const banner = document.getElementById('director-revision-banner');
      const listContainer = document.getElementById('director-revision-list');
      const countEl = document.getElementById('director-revision-count');
      if (!banner || !listContainer) return;

      let revisionDocs = [];
      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/documents?page=1&limit=100&approval_status=revision`, {
          headers: window.vayupakAuthHeaders()
        });
        if (res.ok) {
          const json = await res.json();
          revisionDocs = (json.data || [])
            .map(window.vayupakMapApiDoc)
            .filter(d => d.approval_status === 'revision' && (!window.vayupakCanEditDoc || window.vayupakCanEditDoc(d)));

          revisionDocs.forEach(rd => {
            if (!documents.some(d => String(d.id) === String(rd.id))) {
              documents.push(rd);
            }
          });
        }
      } catch (err) {
        console.warn('renderDirectorRevisionBanner error:', err.message);
      }

      if (countEl) countEl.textContent = revisionDocs.length;
      if (revisionDocs.length === 0) {
        listContainer.innerHTML = `
          <div class="col-span-full py-4 text-center text-xs text-slate-400">
            ยังไม่มีเอกสารที่ ผอ.ส่วน ส่งกลับมาให้แก้ไขในขณะนี้
          </div>
        `;
        return;
      }

      banner.classList.remove('hidden');
      listContainer.innerHTML = revisionDocs.map(doc => {
        const docNo = doc.doc_no || doc.doc_number || '-';
        const reason = String(doc.director_note || '').trim() || 'กรุณาตรวจสอบและแก้ไขข้อมูล';
        return `
          <div class="bg-white rounded-xl border border-rose-200 p-3 shadow-2xs hover:shadow-xs hover:border-rose-400 transition flex flex-col justify-between gap-2">
            <div class="space-y-1.5">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-rose-800 bg-rose-50 px-2 py-0.5 rounded-md border border-rose-200">
                  <i class="fa-solid fa-rotate-left text-rose-600"></i>
                  <span>ส่งกลับแก้ไข</span>
                </span>
                <span class="text-[11px] font-mono font-medium text-slate-500">${escapeHtml(docNo)}</span>
              </div>
              <h4 class="text-xs font-bold text-slate-800 line-clamp-2 font-doc leading-snug" title="${escapeHtml(doc.title || '')}">
                ${escapeHtml(doc.title || '')}
              </h4>
              ${doc.is_scheduled && doc.publish_start_th ? `
                <div class="inline-flex items-center gap-1 text-[10px] font-semibold text-indigo-800 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200">
                  <i class="fa-regular fa-clock text-[9px] text-indigo-600"></i>
                  <span>ขึ้นเว็บหลังอนุมัติ: ${escapeHtml(doc.publish_start_th)}</span>
                </div>
              ` : ''}
              <p class="text-[11px] text-rose-700 bg-rose-50/70 border border-rose-100 rounded-lg px-2 py-1.5 leading-snug">
                <strong>หมายเหตุ ผอ.ส่วน:</strong> ${escapeHtml(reason)}
              </p>
            </div>
            <div class="pt-1 flex justify-end">
              <button type="button" onclick="openCreateDocView(${doc.id})" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-semibold transition flex items-center gap-1.5">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>แก้ไขเอกสาร</span>
              </button>
            </div>
          </div>
        `;
      }).join('');
    }

    // Delete Operations
    function confirmSingleDelete(id) {
      const doc = documents.find(d => String(d.id) === String(id));
      if (doc && window.vayupakCanEditDoc && !window.vayupakCanEditDoc(doc)) {
        showToast('ลบได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง');
        return;
      }
      currentDeleteTarget = { type: 'single', id: id };
      document.getElementById('delete-modal-msg').innerHTML = `
        ยืนยันว่าจะลบเอกสารเลขที่ <strong>${escapeHtml(doc?.doc_no || '-')}</strong>: <br>
        <span class="text-slate-700 italic">"${escapeHtml(doc?.title || '')}"</span> ใช่หรือไม่?
      `;
      document.getElementById('confirm-delete-action-btn').onclick = executeDelete;
      document.getElementById('delete-modal').classList.remove('hidden');
    }

    function confirmBatchDelete() {
      if (selectedIds.size === 0) return;
      currentDeleteTarget = { type: 'batch', id: null };
      document.getElementById('delete-modal-msg').innerHTML = `
        ยืนยันว่าจะลบเอกสารที่เลือกไว้ทั้งหมดจำนวน <strong>${selectedIds.size} รายการ</strong> ใช่หรือไม่?
      `;
      document.getElementById('confirm-delete-action-btn').onclick = executeDelete;
      document.getElementById('delete-modal').classList.remove('hidden');
    }

    function closeDeleteModal() {
      document.getElementById('delete-modal').classList.add('hidden');
      currentDeleteTarget = null;
    }

    async function executeDelete() {
      if (!currentDeleteTarget) return;

      const now = new Date();
      const thaiMonths = ["ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
      const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543}`;
      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');

      try {
        if (currentDeleteTarget.type === 'single') {
          const id = currentDeleteTarget.id;
          const docToDelete = documents.find(d => String(d.id) === String(id));
          await window.vayupakDeleteDocApi(id);
          if (docToDelete) {
            trash.unshift({ ...docToDelete, deleted_at: dateStr, deleted_by: 'เจ้าหน้าที่สารบรรณ' });
            addAuditLog('ลบเอกสาร', `${docToDelete.title || '-'} (${docToDelete.doc_no || docToDelete.doc_number || '-'})`);
          }
          documents = documents.filter(d => String(d.id) !== String(id));
          selectedIds.delete(id);
          showToast('ลบเอกสารเรียบร้อยแล้ว');
        } else if (currentDeleteTarget.type === 'batch') {
          const idsToDelete = Array.from(selectedIds);
          let deletedCount = 0;
          for (const id of idsToDelete) {
            const d = documents.find(doc => String(doc.id) === String(id));
            if (d && window.vayupakCanEditDoc && !window.vayupakCanEditDoc(d)) continue;
            await window.vayupakDeleteDocApi(id);
            deletedCount++;
            if (d) {
              trash.unshift({ ...d, deleted_at: dateStr, deleted_by: 'เจ้าหน้าที่สารบรรณ' });
              addAuditLog('ลบเอกสาร', `${d.title || '-'} (${d.doc_no || d.doc_number || '-'})`);
            }
            documents = documents.filter(doc => String(doc.id) !== String(id));
            selectedIds.delete(id);
          }
          showToast(`ลบเอกสาร ${deletedCount} รายการเรียบร้อยแล้ว`);
        }

        closeDeleteModal();
        applyFilters();
        renderTrashDocs();
      } catch (err) {
        closeDeleteModal();
        showToast(err.message || 'ไม่สามารถลบเอกสารได้');
      }
    }

    // Toast notification
    function showToast(msg) {
      const toast = document.getElementById('toast');
      const text = document.getElementById('toast-msg');
      if (!toast || !text) return;
      text.textContent = msg;
      toast.classList.remove('translate-y-20', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');

      setTimeout(() => {
        toast.classList.add('translate-y-20', 'opacity-0');
        toast.classList.remove('translate-y-0', 'opacity-100');
      }, 2500);
    }

    // Helper: escape HTML
    function escapeHtml(text) {
      if (!text) return '';
      return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    // =======================================================
    // ACCOUNT SETTINGS FUNCTIONS
    // =======================================================

    async function loadAccountDepartmentOptions() {
      const dl = document.getElementById('account-department-list');
      if (!dl) return;
      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/departments`);
        if (!res.ok) return;
        const json = await res.json();
        const names = (json.data || []).map(d => d.name).filter(Boolean);
        if (names.length > 0) {
          dl.innerHTML = names.map(n => `<option value="${escapeHtml(n)}"></option>`).join('');
        }
      } catch (e) {}
    }

    function loadAccountProfile() {
      loadAccountDepartmentOptions();
      const authUser = window.vayupakAuthUser || (() => {
        try { return JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null'); } catch { return null; }
      })();
      const currentUser = authUser ? {
        name: authUser.name || authUser.full_name || authUser.username || 'ผู้ใช้งาน',
        username: authUser.username || '',
        email: authUser.email || '',
        phone: authUser.phone || '',
        department: authUser.department || '',
        position: authUser.position || '',
        roleName: authUser.role === 'superadmin' ? 'ซุปเปอร์แอดมิน' : (authUser.role === 'director' ? 'ผอ.ส่วน' : 'เจ้าหน้าที่สารบรรณ')
      } : {
        name: 'ผู้ใช้งาน',
        username: '',
        email: '',
        phone: '',
        department: '',
        position: '',
        roleName: 'เจ้าหน้าที่สารบรรณ'
      };

      const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
      setVal('account-fullname', currentUser.name);
      setVal('account-username', currentUser.username);
      setVal('account-email', currentUser.email);
      setVal('account-phone', currentUser.phone);
      setVal('account-department', currentUser.department);
      setVal('account-position', currentUser.position);

      const avatarEl = document.getElementById('account-avatar-circle');
      const nameEl = document.getElementById('account-display-name');
      const roleEl = document.getElementById('account-display-role');
      const sideAvatarEl = document.getElementById('sidebar-user-avatar');
      const sideNameEl = document.getElementById('sidebar-user-name');
      const sideRoleEl = document.getElementById('sidebar-user-role');
      const initialChar = (currentUser.name || 'U').charAt(0).toUpperCase();
      const roleText = currentUser.department ? `${currentUser.roleName} • ${currentUser.department}` : currentUser.roleName;
      if (avatarEl) avatarEl.textContent = initialChar;
      if (nameEl) nameEl.textContent = currentUser.name || '-';
      if (roleEl) roleEl.textContent = roleText;
      if (sideAvatarEl) sideAvatarEl.textContent = initialChar;
      if (sideNameEl) sideNameEl.textContent = currentUser.name || '-';
      if (sideRoleEl) sideRoleEl.textContent = roleText;
    }

    async function saveAccountProfile() {
      const phone = document.getElementById('account-phone').value.trim();
      const department = document.getElementById('account-department').value.trim();
      const position = document.getElementById('account-position').value.trim();

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/auth/me`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`
          },
          body: JSON.stringify({ phone, position, department })
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok || !json.success) {
          throw new Error(json.message || 'ไม่สามารถบันทึกข้อมูลส่วนตัวได้');
        }
        if (json.user) {
          const mergedUser = { ...(window.vayupakAuthUser || {}), ...json.user };
          window.vayupakAuthUser = mergedUser;
          sessionStorage.setItem('vayupak_auth_user', JSON.stringify(mergedUser));
        }
        const fullname = (window.vayupakAuthUser && (window.vayupakAuthUser.name || window.vayupakAuthUser.username)) || 'ผู้ใช้งาน';

        addAuditLog('แก้ไขโปรไฟล์', `แก้ไขข้อมูลบัญชี: ${fullname} (ส่วนงาน: ${department || '-'})`);

        const avatarEl = document.getElementById('account-avatar-circle');
        const nameEl = document.getElementById('account-display-name');
        const roleEl = document.getElementById('account-display-role');
        const sideAvatarEl = document.getElementById('sidebar-user-avatar');
        const sideNameEl = document.getElementById('sidebar-user-name');
        const sideRoleEl = document.getElementById('sidebar-user-role');
        const initialChar = fullname.charAt(0).toUpperCase();
        if (avatarEl) avatarEl.textContent = initialChar;
        if (nameEl) nameEl.textContent = fullname;
        if (sideAvatarEl) sideAvatarEl.textContent = initialChar;
        if (sideNameEl) sideNameEl.textContent = fullname;
        if (window.vayupakAuthUser) {
          const rName = window.vayupakAuthUser.role === 'superadmin' ? 'ซุปเปอร์แอดมิน' : (window.vayupakAuthUser.role === 'director' ? 'ผอ.ส่วน' : 'เจ้าหน้าที่สารบรรณ');
          const roleText = department ? `${rName} • ${department}` : rName;
          if (roleEl) roleEl.textContent = roleText;
          if (sideRoleEl) sideRoleEl.textContent = roleText;
        }

        renderTable();
        renderDirectorPendingBanner();
        renderDirectorRevisionBanner();
        renderTrashDocs();
        renderActivityHistory();
        const statusBanner = document.getElementById('account-save-status');
        if (statusBanner) {
          statusBanner.classList.remove('hidden');
          setTimeout(() => statusBanner.classList.add('hidden'), 4000);
        }
        showToast('บันทึกข้อมูลโปรไฟล์และสิทธิ์ส่วนงานสำเร็จแล้ว');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกข้อมูลส่วนตัวได้');
      }
    }

    function addAuditLog(action, detail) {
      if (typeof window.vayupakAddUserActivityLog === 'function') {
        window.vayupakAddUserActivityLog(action, detail);
      }
    }

    async function renderActivityHistory() {
      const tbody = document.getElementById('activity-history-tbody');
      if (!tbody) return;
      const logs = typeof window.vayupakFetchUserActivityLogsApi === 'function'
        ? await window.vayupakFetchUserActivityLogsApi()
        : (typeof window.vayupakGetUserActivityLogs === 'function' ? window.vayupakGetUserActivityLogs() : []);

      if (logs.length === 0) {
        tbody.innerHTML = `<tr><td colspan="4" class="text-center py-10 text-slate-400 text-xs">
          <i class="fa-solid fa-clock-rotate-left text-2xl mb-2 block opacity-30"></i>ยังไม่มีประวัติการใช้งาน</td></tr>`;
        return;
      }

      const actionColor = {
        'เพิ่มเอกสาร': 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'สร้างเอกสาร': 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'แก้ไขเอกสาร': 'bg-sky-100 text-sky-700 border-sky-200',
        'แก้ไขโปรไฟล์': 'bg-sky-100 text-sky-700 border-sky-200',
        'ลบเอกสาร': 'bg-rose-100 text-rose-700 border-rose-200',
        'กู้คืนเอกสาร': 'bg-amber-100 text-amber-700 border-amber-200',
        'ลบถาวร': 'bg-rose-100 text-rose-700 border-rose-200',
        'อนุมัติเอกสาร': 'bg-emerald-100 text-emerald-700 border-emerald-200',
      };

      const rows = logs.slice(0, 50).map(log => {
        const color = Object.entries(actionColor).find(([k]) => log.action && log.action.includes(k));
        const cls = color ? color[1] : 'bg-slate-100 text-slate-600 border-slate-200';
        const dateStr = log.date_th || log.time || (log.timestamp ? new Date(log.timestamp).toLocaleString('th-TH') : '-');
        const detailStr = log.detail || log.target || '-';
        return `<tr class="border-b border-slate-50 hover:bg-slate-50/60 transition">
          <td class="px-4 py-3 text-[11px] text-slate-500 whitespace-nowrap">${escapeHtml(dateStr)}</td>
          <td class="px-4 py-3 text-xs font-semibold text-slate-700">${escapeHtml(log.user || 'ระบบ')}</td>
          <td class="px-4 py-3">
            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-semibold border ${cls}">${escapeHtml(log.action || '-')}</span>
          </td>
          <td class="px-4 py-3 text-xs text-slate-700 font-doc max-w-xs truncate" title="${escapeHtml(detailStr)}">${escapeHtml(detailStr)}</td>
        </tr>`;
      }).join('');

      tbody.innerHTML = rows;
    }

    let adminTrashCache = [];

    async function renderTrashDocs() {
      const container = document.getElementById('trash-list-container');
      const badge = document.getElementById('trash-count-badge');
      const navBadge = document.getElementById('nav-trash-badge');
      if (!container) return;

      let trash = [];
      try {
        trash = await window.vayupakFetchTrashApi();
        adminTrashCache = trash;
      } catch (err) {
        console.warn('renderTrashDocs error:', err.message);
        trash = [];
      }

      if (navBadge) {
        navBadge.textContent = trash.length;
        if (trash.length > 0) navBadge.classList.remove('hidden');
        else navBadge.classList.add('hidden');
      }

      if (badge) {
        if (trash.length > 0) {
          badge.textContent = `${trash.length} รายการ`;
          badge.classList.remove('hidden');
        } else {
          badge.classList.add('hidden');
        }
      }

      if (trash.length === 0) {
        container.innerHTML = `<div class="text-center py-10 text-slate-400">
          <i class="fa-solid fa-trash-can text-3xl mb-3 block opacity-20"></i>
          <div class="text-sm font-medium text-slate-500">ไม่มีเอกสารในถังขยะ</div>
          <div class="text-xs text-slate-400 mt-1">เอกสารที่ถูกลบจะปรากฏที่นี่</div>
        </div>`;
        return;
      }

      const items = trash.map(doc => {
        const icon = doc.category === 'ประกาศ/คำสั่ง' ? 'fa-gavel' :
                     doc.category === 'ฝึกอบรม/สัมมนา' ? 'fa-chalkboard-teacher' :
                     doc.category === 'แต่งตั้งคณะกรรมการ' ? 'fa-users' : 'fa-file-lines';
        return `<div class="flex items-center gap-3 p-3.5 bg-rose-50/40 border border-rose-100 rounded-xl hover:border-rose-200 transition group">
          <div class="w-9 h-9 rounded-lg bg-rose-100 text-rose-500 flex items-center justify-center text-sm flex-shrink-0">
            <i class="fa-solid ${icon}"></i>
          </div>
          <div class="flex-1 min-w-0">
            <div class="font-semibold text-slate-800 text-xs truncate font-doc">${escapeHtml(doc.title || '-')}</div>
            <div class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-2 flex-wrap">
              <span class="font-mono">${escapeHtml(doc.doc_no || doc.doc_number || '-')}</span>
              <span class="text-slate-300">|</span>
              <span>${escapeHtml(doc.category || '-')}</span>
              ${doc.deleted_at ? `<span class="text-rose-500"><i class="fa-solid fa-trash-can text-[9px]"></i> ลบเมื่อ: ${escapeHtml(doc.deleted_at)}</span>` : ''}
            </div>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0">
            <button onclick="recoverDoc('${escapeHtml(String(doc.id))}')" class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-semibold rounded-lg shadow-xs transition">
              <i class="fa-solid fa-rotate-left"></i> กู้คืน
            </button>
            <button onclick="permanentDeleteDoc('${escapeHtml(String(doc.id))}')" class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-[10px] font-semibold rounded-lg shadow-xs transition">
              <i class="fa-solid fa-trash"></i> ลบถาวร
            </button>
          </div>
        </div>`;
      }).join('');

      container.innerHTML = `<div class="space-y-2.5">${items}</div>`;
    }

    async function recoverDoc(id) {
      const doc = adminTrashCache.find(d => String(d.id) === String(id));
      if (!doc) { showToast('ไม่พบเอกสารในถังขยะ'); return; }

      try {
        const restored = await window.vayupakRestoreDocApi(id);
        if (restored) {
          documents.unshift(restored);
        }
        addAuditLog('กู้คืนเอกสาร', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'})`);
        await renderTrashDocs();
        applyFilters();
        showToast(`กู้คืนเอกสาร "${doc.title || ''}" สำเร็จแล้ว`);
      } catch (err) {
        showToast(err.message || 'ไม่สามารถกู้คืนเอกสารได้');
      }
    }

    async function permanentDeleteDoc(id) {
      const doc = adminTrashCache.find(d => String(d.id) === String(id));
      if (!doc) return;

      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการลบเอกสารถาวร',
        messageHtml: `ยืนยันการลบเอกสารเลขที่ <strong>${escapeHtml(doc.doc_no || doc.doc_number || '-')}</strong>: <br><span class="text-slate-700 italic">"${escapeHtml(doc.title || '')}"</span> อย่างถาวร?<br><span class="text-rose-600 font-medium">การกระทำนี้ไม่สามารถย้อนกลับได้</span>`,
        confirmText: 'ยืนยันการลบถาวร'
      });
      if (!confirmed) return;

      try {
        await window.vayupakPermanentDeleteDocApi(id);
        addAuditLog('ลบถาวร', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'})`);
        await renderTrashDocs();
        showToast('ลบเอกสารอย่างถาวรเรียบร้อยแล้ว');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถลบเอกสารอย่างถาวรได้');
      }
    }

    function previewDocument(docId) {
      const doc = (typeof documents !== 'undefined' && Array.isArray(documents))
        ? documents.find(d => String(d.id) === String(docId))
        : null;
      if (!doc) {
        showToast('ไม่พบข้อมูลเอกสารในระบบ');
        return;
      }
      if (doc.doc_type === 'link' && doc.link_url) {
        window.open(doc.link_url, '_blank', 'noopener,noreferrer');
        return;
      }
      const apiBase = window.VAYUPAK_API_BASE || '/api';
      const inlineUrl = doc.file_data_url || window.vayupakDocFileUrl(doc.id, true);
      const downloadUrl = doc.file_data_url || window.vayupakDocFileUrl(doc.id, false);

      const modal = document.getElementById('modal-admin-preview-doc');
      const iframe = document.getElementById('admin-preview-iframe');
      const titleEl = document.getElementById('admin-preview-title');
      const metaEl = document.getElementById('admin-preview-meta');
      const dlBtn = document.getElementById('admin-preview-download-btn');

      if (titleEl) titleEl.textContent = doc.title || 'เปิดดูเอกสาร';
      if (metaEl) metaEl.textContent = `${doc.doc_no || '-'} • ${doc.date_th || doc.date || '-'}`;
      if (iframe) iframe.src = inlineUrl;
      if (dlBtn) {
        dlBtn.href = downloadUrl;
        dlBtn.setAttribute('download', doc.file_name || ((doc.doc_no || 'document') + '.pdf'));
      }
      if (modal) modal.classList.remove('hidden');
    }

    function closeAdminPreviewModal() {
      const modal = document.getElementById('modal-admin-preview-doc');
      const iframe = document.getElementById('admin-preview-iframe');
      if (modal) modal.classList.add('hidden');
      if (iframe) iframe.src = '';
    }
  </script>

    </div><!-- /#app-content -->
  </div><!-- /#app-layout -->

</body>
</html>
