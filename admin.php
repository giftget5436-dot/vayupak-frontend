<?php
// admin.php - Backoffice Document Management Portal for Staff
?>
<!DOCTYPE html>
<html lang="th" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ระบบจัดการหนังสือเวียนสำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี</title>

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
        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-sky-500 to-royal-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm text-base font-bold">
          <i class="fa-solid fa-user-shield"></i>
        </div>
        <div class="min-w-0 flex-1">
          <div class="font-bold text-slate-800 text-sm font-doc leading-tight truncate">Wiwanthanee</div>
          <div class="text-[11px] text-slate-500 font-doc truncate">เจ้าหน้าที่ · สำนักบริหารกลาง</div>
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

        <button type="button" onclick="selectAppMenu('categories')" id="menu-nav-categories"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-list-ul"></i></span>
            <span class="font-doc text-[13px]">การจัดการหมวดหมู่ไฟล์</span>
          </div>
          <span class="px-2 py-0.5 text-[10px] rounded-full bg-slate-100 text-slate-500 font-bold">5</span>
        </button>

        <button type="button" onclick="selectAppMenu('departments')" id="menu-nav-departments"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-sitemap"></i></span>
            <span class="font-doc text-[13px]">การจัดการหน่วยงาน</span>
          </div>
          <span class="px-2 py-0.5 text-[10px] rounded-full bg-slate-100 text-slate-500 font-bold">6</span>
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

        <a href="index.php" class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-globe"></i></span>
            <span class="font-doc text-[13px]">หน้าหลักเว็บไซต์ (Portal)</span>
          </div>
          <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400"></i>
        </a>

      </nav>

      <!-- Sidebar Footer (User Info) -->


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
              <option value="published">เผยแพร่แล้ว</option>
              <option value="pinned">เฉพาะที่ปักหมุด</option>
              <option value="draft">ฉบับร่าง (ยังไม่เผยแพร่)</option>
            </select>
          </div>
        </div>

      </div>

      <!-- Director Approval Notification Banner (กรอบแจ้งเตือนเอกสารที่ ผอ. อนุมัติแล้ว) -->
      <div id="director-approved-banner" class="bg-gradient-to-r from-emerald-50 via-teal-50/50 to-white rounded-2xl border border-emerald-200/90 shadow-2xs p-4 sm:p-4.5 transition">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-emerald-100 pb-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center text-lg shadow-2xs flex-shrink-0">
              <i class="fa-solid fa-file-circle-check"></i>
            </div>
            <div>
              <div class="flex items-center gap-2 flex-wrap">
                <h3 class="text-sm font-bold text-emerald-950 font-doc">
                  เอกสารที่ได้รับการลงนามอนุมัติจาก ผอ.สำนัก/กอง แล้ว
                </h3>
                <span id="director-approved-badge" class="bg-emerald-600 text-white text-[11px] font-bold px-2 py-0.5 rounded-full shadow-2xs flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                  <span id="director-approved-count">0</span> เรื่อง
                </span>
              </div>
              <p class="text-xs text-emerald-800/80 mt-0.5">
                เอกสารที่ผ่านการพิจารณา ตรวจสอบ และลงนามอนุมัติเผยแพร่เรียบร้อยแล้วโดยผู้อำนวยการ
              </p>
            </div>
          </div>
          <div class="flex items-center gap-2 self-end sm:self-auto">
            <span class="inline-flex items-center gap-1.5 text-[11px] text-emerald-700 font-semibold bg-emerald-100/70 px-2.5 py-1 rounded-lg border border-emerald-200">
              <i class="fa-solid fa-shield-check text-emerald-600"></i>
              <span>สถานะ: อนุมัติและเผยแพร่แล้ว</span>
            </span>
          </div>
        </div>

        <!-- Approved Documents List Container -->
        <div id="director-approved-list" class="mt-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
          <!-- Rendered dynamically by JavaScript -->
        </div>
      </div>

      <!-- Main Data Table -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-800 text-white text-[11.5px] uppercase tracking-wider font-semibold">
                <th class="py-3.5 px-3 text-center w-12">
                  <input type="checkbox" id="check-all" onchange="toggleSelectAll(this)" class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 cursor-pointer">
                </th>
                <th class="py-3.5 px-3 text-center w-12 text-slate-300">#</th>
                <th class="py-3.5 px-3 text-center w-16">ภาษา</th>
                <th class="py-3.5 px-4 min-w-[280px]">ชื่อไฟล์ / ชื่อเอกสาร</th>
                <th class="py-3.5 px-3 min-w-[140px]">ชื่อหมวดหมู่</th>
                <th class="py-3.5 px-3 text-center w-24">ปักหมุด</th>
                <th class="py-3.5 px-3 text-center w-24">สถานะ</th>
                <th class="py-3.5 px-3 min-w-[110px]">วันที่สร้าง</th>
                <th class="py-3.5 px-3 min-w-[100px]">สร้างโดย</th>
                <th class="py-3.5 px-3 min-w-[110px]">วันที่แก้ไข</th>
                <th class="py-3.5 px-3 text-center w-24">จัดการ</th>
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
                <span id="badge-approval-state" class="bg-amber-100 text-amber-900 text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-amber-300 flex items-center gap-1">
                  <i class="fa-solid fa-clock-rotate-left text-[10px] text-amber-600"></i>
                  <span>ต้องส่งให้ ผอ.ส่วน กดอนุมัติ</span>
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
              class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-gradient-to-r from-amber-500 to-amber-600 text-white shadow-xs"
            >
              <i class="fa-solid fa-circle-check text-xs"></i>
              <span>ต้องให้ ผอ.ส่วน กดอนุมัติ</span>
            </button>
            <button 
              type="button" 
              id="opt-approval-no" 
              onclick="toggleApprovalRequired(false)" 
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/80 transition flex items-center gap-2"
            >
              <i class="fa-solid fa-bolt text-xs text-slate-400"></i>
              <span>ไม่ต้อง (เผยแพร่ทันที)</span>
            </button>
          </div>

        </div>

        <input type="hidden" id="form-requires-approval" value="yes">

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

          <!-- Row: DYNAMIC CATEGORY FIELD (สลับตามหมวดหมู่ ตามรูปที่ 2!) -->
          <div id="row-dynamic-number" class="form-row hidden bg-sky-50/40 -mx-6 md:-mx-8 px-6 md:px-8 py-4 transition-all duration-300 border-y border-sky-100">
            <label id="dynamic-number-label" class="form-label-col font-medium text-royal-900 text-xs sm:text-sm flex items-center gap-1.5">
              <span>เลขที่ข่าว</span> <span class="text-rose-500">*</span>
            </label>
            <div class="form-input-col space-y-1">
              <input 
                type="text" 
                id="form-full-doc-no" 
                placeholder="กรุณาระบุเลขที่ข่าว" 
                class="w-full px-3.5 py-2.5 bg-white border border-sky-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition"
              >
              <p id="dynamic-number-hint" class="text-[11px] text-sky-700 font-medium">
                ตัวอย่าง ข่าวที่ 001/2569
              </p>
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
            <div class="form-input-col grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-medium text-slate-500 mb-1">หน่วยงานเจ้าของเรื่อง</label>
                <select id="form-full-department" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500">
                  <option value="สำนักงานปลัดกระทรวงการคลัง">สำนักงานปลัดกระทรวงการคลัง</option>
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
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              รายละเอียดเอกสาร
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

          <!-- Row 8: วันที่สร้าง (วันที่ลงหนังสือ) พร้อมปฏิทินเลือกวันที่ -->
          <div class="form-row">
            <label class="form-label-col font-medium text-slate-700 text-xs sm:text-sm">
              วันที่สร้าง
            </label>
            <div class="form-input-col space-y-1.5">
              <div class="relative max-w-xs">
                <input 
                  type="date" 
                  id="form-full-date-picker" 
                  class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition cursor-pointer font-medium"
                  onchange="onDocDatePicked(this.value)"
                >
                <i class="fa-regular fa-calendar absolute left-3.5 top-3 text-slate-400 text-sm pointer-events-none"></i>
                <input type="hidden" id="form-full-date" value="">
              </div>
              <p class="text-[11px] text-slate-400">เลือกวันที่ลงหนังสือราชการจากปฏิทิน</p>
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
            <div class="form-input-col flex flex-col sm:flex-row items-start sm:items-center gap-6 pt-1">
              <!-- Published Switch -->
              <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" id="form-full-is-published" checked class="sr-only switch-checkbox">
                <div class="w-10 h-6 bg-slate-300 rounded-full transition relative switch-label">
                  <div class="w-4 h-4 bg-white rounded-full absolute top-1 left-1 transition switch-dot shadow-sm"></div>
                </div>
                <div>
                  <span class="font-semibold text-slate-800 text-xs">สถานะเปิดใช้งาน</span>
                  <p class="text-[11px] text-slate-400">เผยแพร่เอกสารให้ดาวน์โหลดบนเว็บไซต์ทันที</p>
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
    <!-- VIEW 3: CATEGORIES MANAGEMENT (TAB หมวดหมู่) -->
    <!-- ============================================== -->
    <section id="view-categories" class="hidden space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-xl font-bold text-slate-900 font-doc">การจัดการหมวดหมู่ไฟล์ดาวน์โหลด</h2>
          <p class="text-xs text-slate-500 mt-0.5">กำหนดและจัดการกลุ่มหมวดหมู่หนังสือเวียนบนเว็บไซต์</p>
        </div>
        <button onclick="showToast('จำลอง: เพิ่มหมวดหมู่ใหม่')" class="px-3.5 py-2 bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold rounded-xl flex items-center gap-2">
          <i class="fa-solid fa-folder-plus"></i> เพิ่มหมวดหมู่ใหม่
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" id="categories-grid">
        <!-- Category Card: ประกาศ/คำสั่ง -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-3">
          <div class="flex items-center justify-between">
            <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-sm font-bold">1</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 font-medium">ใช้งาน</span>
          </div>
          <div>
            <h3 class="font-bold text-slate-800 text-sm">ประกาศ/คำสั่ง</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">ประกาศ ข้อสั่งการ และแนวปฏิบัติ</p>
          </div>
          <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>เอกสาร: 4 รายการ</span>
            <div class="flex gap-2">
              <button class="hover:text-royal-600" title="แก้ไข"><i class="fa-solid fa-pen-to-square"></i></button>
              <button class="hover:text-rose-600" title="ลบ"><i class="fa-regular fa-trash-can"></i></button>
            </div>
          </div>
        </div>

        <!-- Category Card: แต่งตั้งคณะกรรมการ -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-3">
          <div class="flex items-center justify-between">
            <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold">3</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 font-medium">ใช้งาน</span>
          </div>
          <div>
            <h3 class="font-bold text-slate-800 text-sm">แต่งตั้งคณะกรรมการ</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">คำสั่งแต่งตั้ง โยกย้าย คณะทำงาน</p>
          </div>
          <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>เอกสาร: 3 รายการ</span>
            <div class="flex gap-2">
              <button class="hover:text-royal-600" title="แก้ไข"><i class="fa-solid fa-pen-to-square"></i></button>
              <button class="hover:text-rose-600" title="ลบ"><i class="fa-regular fa-trash-can"></i></button>
            </div>
          </div>
        </div>

        <!-- Category Card: ฝึกอบรม/สัมมนา -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-3">
          <div class="flex items-center justify-between">
            <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold">4</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 font-medium">ใช้งาน</span>
          </div>
          <div>
            <h3 class="font-bold text-slate-800 text-sm">ฝึกอบรม/สัมมนา</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">หลักสูตรพัฒนาศักยภาพบุคลากร</p>
          </div>
          <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>เอกสาร: 2 รายการ</span>
            <div class="flex gap-2">
              <button class="hover:text-royal-600" title="แก้ไข"><i class="fa-solid fa-pen-to-square"></i></button>
              <button class="hover:text-rose-600" title="ลบ"><i class="fa-regular fa-trash-can"></i></button>
            </div>
          </div>
        </div>

        <!-- Category Card: หนังสือเวียนทั่วไป -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-3">
          <div class="flex items-center justify-between">
            <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-sm font-bold">5</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 font-medium">ใช้งาน</span>
          </div>
          <div>
            <h3 class="font-bold text-slate-800 text-sm">หนังสือเวียนทั่วไป</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">เรื่องประชาสัมพันธ์และหนังสือแจ้งเวียน</p>
          </div>
          <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>เอกสาร: 5 รายการ</span>
            <div class="flex gap-2">
              <button class="hover:text-royal-600" title="แก้ไข"><i class="fa-solid fa-pen-to-square"></i></button>
              <button class="hover:text-rose-600" title="ลบ"><i class="fa-regular fa-trash-can"></i></button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================================== -->
    <!-- VIEW 4: DEPARTMENTS MANAGEMENT (TAB หน่วยงาน) -->
    <!-- ============================================== -->
    <section id="view-departments" class="hidden space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-xl font-bold text-slate-900 font-doc">การจัดการหน่วยงาน</h2>
          <p class="text-xs text-slate-500 mt-0.5">จัดการหน่วยงานเจ้าของเรื่องภายในสังกัดกระทรวงการคลัง</p>
        </div>
        <button onclick="showToast('จำลอง: เพิ่มหน่วยงานใหม่')" class="px-3.5 py-2 bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold rounded-xl flex items-center gap-2">
          <i class="fa-solid fa-building-circle-check"></i> เพิ่มหน่วยงานใหม่
        </button>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-4">
        <ul class="divide-y divide-slate-100 text-xs">
          <li class="py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center font-bold">1</div>
              <div>
                <div class="font-semibold text-slate-800 text-sm">สำนักงานปลัดกระทรวงการคลัง (สป.กค.)</div>
                <div class="text-slate-400 text-[11px]">สังกัด: กระทรวงการคลัง</div>
              </div>
            </div>
            <span class="text-xs text-emerald-600 font-medium">เปิดใช้งาน</span>
          </li>
          <li class="py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center font-bold">2</div>
              <div>
                <div class="font-semibold text-slate-800 text-sm">กองคลัง สำนักงานปลัดกระทรวงการคลัง</div>
                <div class="text-slate-400 text-[11px]">สังกัด: สำนักงานปลัดกระทรวงการคลัง</div>
              </div>
            </div>
            <span class="text-xs text-emerald-600 font-medium">เปิดใช้งาน</span>
          </li>
          <li class="py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center font-bold">3</div>
              <div>
                <div class="font-semibold text-slate-800 text-sm">สำนักบริหารทรัพยากรบุคคล (สบร.)</div>
                <div class="text-slate-400 text-[11px]">สังกัด: สำนักงานปลัดกระทรวงการคลัง</div>
              </div>
            </div>
            <span class="text-xs text-emerald-600 font-medium">เปิดใช้งาน</span>
          </li>
          <li class="py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center font-bold">4</div>
              <div>
                <div class="font-semibold text-slate-800 text-sm">สำนักงานเศรษฐกิจการคลัง (สศค.)</div>
                <div class="text-slate-400 text-[11px]">สังกัด: กระทรวงการคลัง</div>
              </div>
            </div>
            <span class="text-xs text-emerald-600 font-medium">เปิดใช้งาน</span>
          </li>
          <li class="py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center font-bold">5</div>
              <div>
                <div class="font-semibold text-slate-800 text-sm">กรมบัญชีกลาง</div>
                <div class="text-slate-400 text-[11px]">สังกัด: กระทรวงการคลัง</div>
              </div>
            </div>
            <span class="text-xs text-emerald-600 font-medium">เปิดใช้งาน</span>
          </li>
        </ul>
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
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ชื่อ–นามสกุล <span class="text-rose-500">*</span></label>
                <input type="text" id="account-fullname" placeholder="ชื่อ นามสกุล" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ชื่อผู้ใช้งาน (Username)</label>
                <input type="text" id="account-username" placeholder="username" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-600 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition font-mono">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">อีเมล</label>
                <input type="email" id="account-email" placeholder="example@email.com" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">เบอร์โทรศัพท์</label>
                <input type="text" id="account-phone" placeholder="0XX-XXX-XXXX" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">หน่วยงาน / กอง / สำนัก</label>
                <select id="account-department" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition cursor-pointer">
                  <option value="">เลือกหน่วยงาน</option>
                  <option value="สำนักงานปลัดกระทรวงการคลัง">สำนักงานปลัดกระทรวงการคลัง</option>
                  <option value="สำนักนโยบายการคลัง">สำนักนโยบายการคลัง</option>
                  <option value="สำนักงาน ป.ป.ช.">สำนักงาน ป.ป.ช.</option>
                  <option value="กรมธนารักษ์">กรมธนารักษ์</option>
                  <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
                  <option value="สำนักงานเศรษฐกิจการคลัง">สำนักงานเศรษฐกิจการคลัง</option>
                </select>
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ตำแหน่ง</label>
                <input type="text" id="account-position" placeholder="ตำแหน่งงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
              </div>
            </div>

            <button onclick="saveAccountProfile()" class="w-full py-2.5 bg-royal-700 hover:bg-royal-800 text-white text-xs font-semibold rounded-xl shadow transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูล
            </button>
          </div>

        </div>

        <!-- RIGHT: History + Trash -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Activity History Card -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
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
                    <th class="text-left px-4 py-2.5 font-semibold text-slate-600">การกระทำ</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-slate-600">รายละเอียด</th>
                  </tr>
                </thead>
                <tbody id="activity-history-tbody">
                  <tr>
                    <td colspan="3" class="text-center py-10 text-slate-400">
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
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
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
    const itemsPerPage = 8;
    let currentDeleteTarget = null;
    let selectedFullFile = null;

    // On Load
    document.addEventListener('DOMContentLoaded', async () => {
      await loadInitialData();
    });

    // Load documents from localStorage or documents.json
    async function loadInitialData() {
      const stored = localStorage.getItem('vayupak_admin_docs');
      if (stored) {
        try {
          documents = JSON.parse(stored);
        } catch (e) {
          documents = [];
        }
      }
      
      if (!documents || documents.length === 0) {
        try {
          const res = await fetch('assets/data/documents.json');
          if (res.ok) {
            const json = await res.json();
            documents = json.map(doc => ({
              ...doc,
              is_published: doc.is_published !== undefined ? doc.is_published : true,
              created_by: doc.created_by || 'Wiwanthanee',
              updated_by: doc.updated_by || 'Wiwanthanee',
              updated_at: doc.date_th || '9 พ.ย. 2569',
              note: doc.description || ''
            }));
            saveToStorage();
          }
        } catch (err) {
          console.error('Fetch error:', err);
        }
      }

      applyFilters();
      updateStats();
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
      // Hide creation view if open
      const createView = document.getElementById('view-create-document');
      if (createView) createView.classList.add('hidden');

      if (tabName === 'account') {
        loadAccountProfile();
        renderActivityHistory();
      } else if (tabName === 'trash') {
        renderTrashDocs();
      }

      ['documents', 'categories', 'departments', 'account', 'trash'].forEach(tab => {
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

    function onDocDatePicked(ymdVal) {
      if (!ymdVal) return;
      const thStr = formatThaiDateFromYMD(ymdVal);
      if (thStr) {
        document.getElementById('form-full-date').value = thStr;
      }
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
    }

    function openCreateDocView(id = null) {
      // Hide all main tabs
      document.getElementById('view-documents').classList.add('hidden');
      document.getElementById('view-categories').classList.add('hidden');
      document.getElementById('view-departments').classList.add('hidden');
      document.getElementById('view-account').classList.add('hidden');
      document.getElementById('view-trash').classList.add('hidden');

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

        document.getElementById('form-full-category').value = doc.category || '';
        document.getElementById('form-full-doc-no').value = doc.doc_no || '';
        document.getElementById('form-full-title').value = doc.title || '';
        document.getElementById('form-full-desc').value = doc.description || '';
        document.getElementById('form-full-note').value = doc.note || '';
        document.getElementById('form-full-lang').value = doc.language || 'แสดงทั้งหมด';
        
        // Date handling
        const docDateTh = doc.date_th || doc.date || '';
        document.getElementById('form-full-date').value = docDateTh;
        const parsedDateYMD = doc.date || parseThaiDateToYMD(docDateTh);
        if (parsedDateYMD) {
          document.getElementById('form-full-date-picker').value = parsedDateYMD;
        } else {
          document.getElementById('form-full-date-picker').value = '';
        }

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

        document.getElementById('form-full-is-published').checked = doc.is_published !== false;
        document.getElementById('form-full-is-pinned').checked = !!doc.is_pinned;

        // Show file if exists
        if (doc.file_name) {
          document.getElementById('full-drop-idle').classList.add('hidden');
          document.getElementById('full-drop-selected').classList.remove('hidden');
          document.getElementById('full-file-name').textContent = doc.file_name;
          document.getElementById('full-file-size').textContent = doc.file_size || '1.8 MB';
        }

        // Trigger category field adjustment
        handleCategorySelection(doc.category || '');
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
        toggleApprovalRequired(true);

        document.getElementById('form-full-is-published').checked = true;
        document.getElementById('form-full-is-pinned').checked = false;

        // Set default Thai date & calendar picker
        const now = new Date();
        const yyyy = now.getFullYear();
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');
        document.getElementById('form-full-date-picker').value = `${yyyy}-${mm}-${dd}`;
        document.getElementById('form-full-date').value = `${now.getDate()} ${THAI_MONTHS_SHORT[now.getMonth()]} ${yyyy + 543}`;

        // Reset category field
        handleCategorySelection('');
      }
    }

    function closeCreateDocView() {
      document.getElementById('view-create-document').classList.add('hidden');
      document.getElementById('view-documents').classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Dynamic field changing based on Category (ตามภาพที่ 1 และ 2)
    function handleCategorySelection(category) {
      // Update scope labels with category name
      const catBothSpan = document.getElementById('scope-target-cat-both');
      const catOnlySpan = document.getElementById('scope-target-cat-only');
      const catDisplay = category ? `"${category}"` : 'หมวดหมู่ที่เลือก';
      if (catBothSpan) catBothSpan.textContent = catDisplay;
      if (catOnlySpan) catOnlySpan.textContent = catDisplay;

      const row = document.getElementById('row-dynamic-number');
      const label = document.getElementById('dynamic-number-label');
      const input = document.getElementById('form-full-doc-no');
      const hint = document.getElementById('dynamic-number-hint');

      if (!row || !label || !input || !hint) return;

      if (!category) {
        row.classList.add('hidden');
        return;
      }

      row.classList.remove('hidden');

      if (category === 'ประกาศ/คำสั่ง') {
        label.innerHTML = `<span>เลขที่ประกาศ/คำสั่ง</span> <span class="text-rose-500">*</span>`;
        input.placeholder = 'กรุณาระบุเลขที่ประกาศหรือคำสั่ง';
        hint.textContent = 'ตัวอย่าง คำสั่ง สป.กค. ที่ 15/2569';
      } else if (category === 'แต่งตั้งคณะกรรมการ') {
        label.innerHTML = `<span>เลขที่คำสั่งแต่งตั้ง</span> <span class="text-rose-500">*</span>`;
        input.placeholder = 'กรุณาระบุเลขที่คำสั่งแต่งตั้ง';
        hint.textContent = 'ตัวอย่าง กค 0201.2/ว 1092';
      } else if (category === 'ฝึกอบรม/สัมมนา') {
        label.innerHTML = `<span>เลขที่หนังสือ / รุ่นที่</span> <span class="text-rose-500">*</span>`;
        input.placeholder = 'กรุณาระบุเลขที่หนังสือหรือรุ่นที่จัดอบรม';
        hint.textContent = 'ตัวอย่าง กค 0201.3/ว 540 รุ่นที่ 1';
      } else {
        // หนังสือเวียนทั่วไป
        label.innerHTML = `<span>เลขที่หนังสือเวียน</span> <span class="text-rose-500">*</span>`;
        input.placeholder = 'กรุณาระบุเลขที่หนังสือเวียน';
        hint.textContent = 'ตัวอย่าง กค 0306/ว 1420';
      }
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
      }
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
    function submitCreateDocForm() {
      const category = document.getElementById('form-full-category').value;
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

      if ((docType === 'link' || docType === 'both') && !linkUrl) {
        alert('กรุณาระบุลิงก์เอกสาร หรือ URL');
        document.getElementById('form-full-link-url').focus();
        return;
      }

      const desc = document.getElementById('form-full-desc').value.trim();
      const note = document.getElementById('form-full-note').value.trim();
      const lang = document.getElementById('form-full-lang').value;
      const docDate = document.getElementById('form-full-date').value.trim() || '10 พ.ย. 2569';
      const department = document.getElementById('form-full-department').value;
      const urgency = document.getElementById('form-full-urgency').value;
      const requiresApproval = document.getElementById('form-requires-approval')?.value === 'yes';
      const approvalStatus = requiresApproval ? 'pending' : 'approved';
      const isPublished = document.getElementById('form-full-is-published').checked;
      const isPinned = document.getElementById('form-full-is-pinned').checked;

      const fileName = docType === 'link' ? (title + ' (ลิงก์)') : (selectedFullFile ? selectedFullFile.name : (docNo ? 'ว_' + docNo.replace(/[^a-zA-Z0-9ก-๙]/g, '_') + '.pdf' : 'เอกสาร.pdf'));
      const fileSize = docType === 'link' ? 'ลิงก์ภายนอก' : (selectedFullFile ? `${(selectedFullFile.size / (1024 * 1024)).toFixed(1)} MB` : '1.8 MB');

      let targetDocId = editId;

      if (editId) {
        // Edit existing
        const idx = documents.findIndex(d => d.id == editId);
        if (idx !== -1) {
          documents[idx] = {
            ...documents[idx],
            category: category,
            doc_type: docType,
            display_scope: displayScope,
            link_url: linkUrl,
            period: period,
            period_start: periodStart,
            period_end: periodEnd,
            period_mode: periodMode,
            doc_no: docNo,
            title: title,
            description: desc,
            note: note,
            language: lang,
            date_th: docDate,
            department: department,
            urgency: urgency,
            requires_approval: requiresApproval,
            approval_status: approvalStatus,
            is_published: isPublished,
            is_pinned: isPinned,
            file_name: fileName,
            file_size: fileSize,
            updated_at: docDate,
            updated_by: 'Wiwanthanee'
          };
        }
      } else {
        // Create new
        const newId = documents.length > 0 ? Math.max(...documents.map(d => Number(d.id) || 0)) + 1 : 1;
        targetDocId = newId;
        const newDoc = {
          id: newId,
          category: category,
          doc_type: docType,
          display_scope: displayScope,
          link_url: linkUrl,
          period: period,
          period_start: periodStart,
          period_end: periodEnd,
          period_mode: periodMode,
          doc_no: docNo || ('กค 0201/ว ' + newId),
          title: title,
          description: desc,
          note: note,
          language: lang,
          date_th: docDate,
          date: new Date().toISOString().split('T')[0],
          department: department,
          urgency: urgency,
          requires_approval: requiresApproval,
          approval_status: approvalStatus,
          is_published: isPublished,
          is_pinned: isPinned,
          file_name: fileName,
          file_size: fileSize,
          file_data_url: selectedFullFileDataUrl || '',
          views: 1,
          downloads: 0,
          created_by: 'Wiwanthanee',
          updated_by: 'Wiwanthanee',
          updated_at: docDate
        };
        documents.unshift(newDoc); // add to top
      }

      // Sync to Director's approval portal queue
      try {
        let dirDocs = JSON.parse(localStorage.getItem('vayupak_director_docs') || '[]');
        const syncId = Number(targetDocId);
        const existingIdx = dirDocs.findIndex(d => d.id === syncId);
        const syncItem = {
          id: syncId,
          doc_no: docNo || ('กค 0201/ว ' + syncId),
          title: title,
          category: category,
          category_label: category,
          department: department,
          urgency: urgency,
          date_th: docDate,
          created_by: 'น.ส. วิวรรธนี ประเสริฐสุข',
          created_role: 'เจ้าหน้าที่สารบรรณ',
          created_at: docDate,
          file_name: fileName,
          file_size: fileSize,
          file_url: docType === 'link' ? linkUrl : 'assets/data/sample.pdf',
          file_data_url: selectedFullFileDataUrl || '',
          doc_type: docType,
          period: period,
          approval_status: approvalStatus,
          director_note: requiresApproval ? '' : 'อนุมัติอัตโนมัติ (เจ้าหน้าที่เลือกเผยแพร่ทันที)'
        };
        if (existingIdx !== -1) {
          dirDocs[existingIdx] = syncItem;
        } else {
          dirDocs.unshift(syncItem);
        }
        localStorage.setItem('vayupak_director_docs', JSON.stringify(dirDocs));
      } catch (e) {
        console.warn('Sync to director docs failed:', e);
      }

      if (requiresApproval) {
        showToast('บันทึกข้อมูลและส่งต่อให้ "ผอ.ส่วน" พิจารณาอนุมัติเรียบร้อยแล้ว');
      } else {
        showToast(editId ? 'บันทึกการแก้ไขเอกสารเรียบร้อยแล้ว' : 'สร้างเอกสารดาวน์โหลดสำเร็จเรียบร้อยแล้ว');
      }

      saveToStorage();
      closeCreateDocView();
      applyFilters();
    }

    // ==========================================
    // FILTER & SEARCH LOGIC
    // ==========================================
    function applyFilters() {
      const searchQuery = (document.getElementById('admin-search-input')?.value || '').trim().toLowerCase();
      const catVal = document.getElementById('filter-category')?.value || 'all';
      const deptVal = document.getElementById('filter-department')?.value || 'all';
      const statusVal = document.getElementById('filter-status')?.value || 'all';

      filteredDocuments = documents.filter(doc => {
        // Search match
        if (searchQuery) {
          const matchTitle = (doc.title || '').toLowerCase().includes(searchQuery);
          const matchNo = (doc.doc_no || '').toLowerCase().includes(searchQuery);
          const matchCreator = (doc.created_by || '').toLowerCase().includes(searchQuery);
          const matchDept = (doc.department || '').toLowerCase().includes(searchQuery);
          const matchFile = (doc.file_name || '').toLowerCase().includes(searchQuery);
          if (!matchTitle && !matchNo && !matchCreator && !matchDept && !matchFile) return false;
        }

        // Category filter
        if (catVal !== 'all' && doc.category !== catVal) return false;

        // Department filter
        if (deptVal !== 'all' && doc.department !== deptVal) return false;

        // Status filter
        if (statusVal === 'published' && !doc.is_published) return false;
        if (statusVal === 'draft' && doc.is_published) return false;
        if (statusVal === 'pinned' && !doc.is_pinned) return false;

        return true;
      });

      currentPage = 1;
      renderTable();
      updateStats();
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

      applyFilters();
      showToast('ล้างการค้นหาและตัวกรองเรียบร้อยแล้ว');
    }

    // ==========================================
    // RENDER TABLE ROWS (ตามรูปภาพ)
    // ==========================================
    function renderTable() {
      const tbody = document.getElementById('document-table-body');
      if (!tbody) return;

      const total = filteredDocuments.length;
      const totalPages = Math.ceil(total / itemsPerPage) || 1;
      if (currentPage > totalPages) currentPage = totalPages;

      const startIndex = (currentPage - 1) * itemsPerPage;
      const endIndex = Math.min(startIndex + itemsPerPage, total);
      const pageDocs = filteredDocuments.slice(startIndex, endIndex);

      // Update counters
      const pageStartEl = document.getElementById('page-start');
      const pageEndEl = document.getElementById('page-end');
      const totalItemsEl = document.getElementById('total-items');
      if (pageStartEl) pageStartEl.textContent = total > 0 ? (startIndex + 1) : 0;
      if (pageEndEl) pageEndEl.textContent = endIndex;
      if (totalItemsEl) totalItemsEl.textContent = total;

      if (pageDocs.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="11" class="py-12 text-center text-slate-400">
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

        // Category style
        let catBadge = 'bg-blue-50 text-blue-700 border-blue-200';
        if (doc.category === 'ประกาศ/คำสั่ง') catBadge = 'bg-purple-50 text-purple-700 border-purple-200';
        else if (doc.category === 'แต่งตั้งคณะกรรมการ') catBadge = 'bg-amber-50 text-amber-700 border-amber-200';
        else if (doc.category === 'ฝึกอบรม/สัมมนา') catBadge = 'bg-sky-50 text-sky-700 border-sky-200';

        html += `
          <tr id="doc-row-${doc.id}" class="transition border-b border-slate-200/80 ${!isPublished ? 'doc-unpublished' : (isChecked ? 'bg-sky-50/80' : 'hover:bg-sky-50/40 text-slate-700')}">
            <!-- Checkbox -->
            <td class="py-3 px-3 text-center">
              <input type="checkbox" onchange="toggleSelectDoc(${doc.id}, this)" ${isChecked ? 'checked' : ''} class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 cursor-pointer">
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
                  ${escapeHtml(doc.doc_no || 'ไม่ระบุเลขที่')}
                </span>
                ${doc.urgency && doc.urgency !== 'ปกติ' ? `
                  <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full ${doc.urgency === 'ด่วนที่สุด' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800'}">
                    ${escapeHtml(doc.urgency)}
                  </span>
                ` : ''}
                ${doc.approval_status === 'pending' ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <span>รอ ผอ.ส่วน อนุมัติ</span>
                  </span>
                ` : ''}
                ${!isPublished ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 border border-slate-300">
                    <i class="fa-solid fa-eye-slash text-[9px]"></i>
                    <span>ยังไม่โชว์ในเว็บ (ฉบับร่าง)</span>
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
              <label class="inline-flex items-center cursor-pointer" title="สลับสถานะปักหมุด">
                <input type="checkbox" onchange="togglePin(${doc.id}, this.checked)" ${isPinned ? 'checked' : ''} class="sr-only switch-checkbox">
                <div class="w-9 h-5 bg-slate-300 rounded-full transition relative switch-label">
                  <div class="w-3.5 h-3.5 bg-white rounded-full absolute top-0.5 left-0.5 transition switch-dot shadow-2xs"></div>
                </div>
              </label>
            </td>

            <!-- สถานะ Toggle (ตามรูปภาพ) -->
            <td class="py-3 px-3 text-center">
              <label class="inline-flex items-center cursor-pointer" title="เปิด/ปิด การแสดงผลบนเว็บไซต์">
                <input type="checkbox" onchange="togglePublish(${doc.id}, this.checked)" ${isPublished ? 'checked' : ''} class="sr-only switch-checkbox">
                <div class="w-9 h-5 bg-slate-300 rounded-full transition relative switch-label">
                  <div class="w-3.5 h-3.5 bg-white rounded-full absolute top-0.5 left-0.5 transition switch-dot shadow-2xs"></div>
                </div>
              </label>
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
                <button onclick="openCreateDocView(${doc.id})" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไข">
                  <i class="fa-solid fa-pen-to-square text-xs"></i>
                </button>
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
                <button onclick="confirmSingleDelete(${doc.id})" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบ">
                  <i class="fa-regular fa-trash-can text-xs"></i>
                </button>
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
        <button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled class="opacity-40 cursor-not-allowed"' : 'class="hover:bg-slate-200"'} class="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center text-slate-600 text-xs">
          <i class="fa-solid fa-chevron-left text-[10px]"></i>
        </button>
      `;

      for (let i = 1; i <= totalPages; i++) {
        const isActive = i === currentPage;
        html += `
          <button onclick="changePage(${i})" class="w-7 h-7 rounded-lg text-xs font-semibold ${isActive ? 'bg-royal-600 text-white shadow-2xs' : 'border border-slate-200 text-slate-700 hover:bg-slate-100'}">
            ${i}
          </button>
        `;
      }

      html += `
        <button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled class="opacity-40 cursor-not-allowed"' : 'class="hover:bg-slate-200"'} class="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center text-slate-600 text-xs">
          <i class="fa-solid fa-chevron-right text-[10px]"></i>
        </button>
      `;

      container.innerHTML = html;
    }

    function changePage(page) {
      const totalPages = Math.ceil(filteredDocuments.length / itemsPerPage) || 1;
      if (page < 1 || page > totalPages) return;
      currentPage = page;
      renderTable();
    }

    // Toggle Checkboxes
    function toggleSelectAll(masterCheckbox) {
      const isChecked = masterCheckbox.checked;
      filteredDocuments.forEach(doc => {
        if (isChecked) selectedIds.add(doc.id);
        else selectedIds.delete(doc.id);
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

    // Interactive Toggles: Pin & Published
    function togglePin(id, isPinned) {
      const doc = documents.find(d => d.id === id);
      if (doc) {
        doc.is_pinned = isPinned;
        saveToStorage();
        updateStats();
        showToast(isPinned ? 'ปักหมุดเอกสารนี้แล้ว' : 'ยกเลิกการปักหมุดแล้ว');
      }
    }

    function togglePublish(id, isPublished) {
      const doc = documents.find(d => String(d.id) === String(id));
      if (doc) {
        doc.is_published = isPublished;
        saveToStorage();
        
        // อัปเดต Class ของแถว TR นั้นแบบ Direct DOM ทันที
        const row = document.getElementById(`doc-row-${id}`);
        if (row) {
          if (!isPublished) {
            row.classList.add('doc-unpublished');
            row.classList.remove('hover:bg-sky-50/40', 'text-slate-700');
          } else {
            row.classList.remove('doc-unpublished');
            row.classList.add('hover:bg-sky-50/40', 'text-slate-700');
          }
        }

        applyFilters(); // Re-render table & stats ทันทีเพื่อให้เห็นแถบสีเทาอย่างชัดเจน
        showToast(isPublished ? 'เปิดการเผยแพร่เอกสารแล้ว (แสดงบนเว็บไซต์)' : 'ปิดการแสดงผลแล้ว (แถบสีเทา / ฉบับร่าง)');
      }
    }

    // Stats update
    function updateStats() {
      const total = documents.length;
      const published = documents.filter(d => d.is_published !== false).length;
      const pinned = documents.filter(d => !!d.is_pinned).length;
      const draft = total - published;

      document.getElementById('stat-total').textContent = total;
      document.getElementById('stat-published').textContent = published;
      document.getElementById('stat-pinned').textContent = pinned;
      document.getElementById('stat-draft').textContent = draft;

      const badge = document.getElementById('tab-doc-badge');
      if (badge) badge.textContent = total;

      renderDirectorApprovedBanner();
    }

    // Render Director Approved Documents Notification Banner
    function renderDirectorApprovedBanner() {
      const banner = document.getElementById('director-approved-banner');
      const listContainer = document.getElementById('director-approved-list');
      const countEl = document.getElementById('director-approved-count');
      if (!banner || !listContainer) return;

      // กรองเอกสารที่ ผอ. อนุมัติแล้ว (มี approved_by หรือ approval_status === 'approved' หรือมี approved_at)
      let approvedDocs = documents.filter(d => 
        d.approval_status === 'approved' || 
        !!d.approved_at || 
        !!d.approved_by ||
        d.is_published === true
      );

      // ถ้าไม่มีฟิลด์เฉพาะเจาะจง ให้ดึงรายการเอกสารที่เผยแพร่ล่าสุดมาแสดงเป็นตัวอย่างการอนุมัติ
      if (approvedDocs.length === 0) {
        approvedDocs = documents.filter(d => d.is_published !== false);
      }

      if (countEl) countEl.textContent = approvedDocs.length;

      if (approvedDocs.length === 0) {
        listContainer.innerHTML = `
          <div class="col-span-full py-4 text-center text-xs text-slate-400">
            ยังไม่มีรายการเอกสารที่ผ่านการอนุมัติจาก ผอ. ในขณะนี้
          </div>
        `;
        return;
      }

      // แสดงเอกสารที่อนุมัติแล้ว 3 รายการล่าสุด
      const displayDocs = approvedDocs.slice(0, 3);
      listContainer.innerHTML = displayDocs.map(doc => {
        const approvedAt = doc.approved_at || doc.date_th || '9 พ.ย. 2569';
        const approvedBy = doc.approved_by || 'นายปริญญา ศิริวัฒน์ (ผอ.สำนัก)';
        const docNo = doc.doc_no || doc.doc_number || 'กค 0201.3/ว ' + doc.id;
        
        return `
          <div class="bg-white rounded-xl border border-emerald-200/80 p-3 shadow-2xs hover:shadow-xs hover:border-emerald-400 transition flex flex-col justify-between gap-2">
            <div class="space-y-1.5">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                  <i class="fa-solid fa-circle-check text-emerald-600"></i>
                  <span>อนุมัติแล้ว</span>
                </span>
                <span class="text-[11px] font-mono font-medium text-slate-500">${escapeHtml(docNo)}</span>
              </div>
              <h4 class="text-xs font-bold text-slate-800 line-clamp-2 font-doc leading-snug" title="${escapeHtml(doc.title || '')}">
                ${escapeHtml(doc.title || '')}
              </h4>
              <div class="text-[11px] text-slate-500 flex items-center gap-1.5">
                <i class="fa-regular fa-building text-slate-400 text-[10px]"></i>
                <span class="truncate">${escapeHtml(doc.department || 'สำนักงานปลัดกระทรวงการคลัง')}</span>
              </div>
            </div>
            
            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[10.5px]">
              <span class="text-emerald-700 font-medium truncate flex items-center gap-1">
                <i class="fa-solid fa-signature text-emerald-600"></i>
                <span class="truncate" title="${escapeHtml(approvedBy)}">${escapeHtml(approvedBy)}</span>
              </span>
              <span class="text-slate-400 font-mono text-[10px] flex-shrink-0">${escapeHtml(approvedAt)}</span>
            </div>
          </div>
        `;
      }).join('');
    }

    // Delete Operations
    function confirmSingleDelete(id) {
      currentDeleteTarget = { type: 'single', id: id };
      const doc = documents.find(d => d.id === id);
      document.getElementById('delete-modal-msg').innerHTML = `
        คุณต้องการลบเอกสารเลขที่ <strong>${escapeHtml(doc?.doc_no || '')}</strong>: <br>
        <span class="text-slate-700 italic">"${escapeHtml(doc?.title || '')}"</span> ใช่หรือไม่?
      `;
      document.getElementById('confirm-delete-action-btn').onclick = executeDelete;
      document.getElementById('delete-modal').classList.remove('hidden');
    }

    function confirmBatchDelete() {
      if (selectedIds.size === 0) return;
      currentDeleteTarget = { type: 'batch', id: null };
      document.getElementById('delete-modal-msg').innerHTML = `
        คุณต้องการลบเอกสารที่เลือกไว้ทั้งหมดจำนวน <strong>${selectedIds.size} รายการ</strong> ใช่หรือไม่?
      `;
      document.getElementById('confirm-delete-action-btn').onclick = executeDelete;
      document.getElementById('delete-modal').classList.remove('hidden');
    }

    function closeDeleteModal() {
      document.getElementById('delete-modal').classList.add('hidden');
      currentDeleteTarget = null;
    }

    function executeDelete() {
      if (!currentDeleteTarget) return;

      const now = new Date();
      const thaiMonths = ["ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
      const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543}`;

      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');

      if (currentDeleteTarget.type === 'single') {
        const id = currentDeleteTarget.id;
        const docToDelete = documents.find(d => d.id === id);
        if (docToDelete) {
          trash.unshift({ ...docToDelete, deleted_at: dateStr, deleted_by: 'เจ้าหน้าที่สารบรรณ' });
          addAuditLog('ลบเอกสาร', `${docToDelete.title || '-'} (${docToDelete.doc_no || docToDelete.doc_number || '-'})`);
        }
        documents = documents.filter(d => d.id !== id);
        selectedIds.delete(id);
        showToast('ย้ายเอกสารไปยังถังขยะแล้ว');
      } else if (currentDeleteTarget.type === 'batch') {
        const count = selectedIds.size;
        documents.forEach(d => {
          if (selectedIds.has(d.id)) {
            trash.unshift({ ...d, deleted_at: dateStr, deleted_by: 'เจ้าหน้าที่สารบรรณ' });
            addAuditLog('ลบเอกสาร', `${d.title || '-'} (${d.doc_no || d.doc_number || '-'})`);
          }
        });
        documents = documents.filter(d => !selectedIds.has(d.id));
        selectedIds.clear();
        showToast(`ย้ายเอกสาร ${count} รายการไปยังถังขยะแล้ว`);
      }

      localStorage.setItem('vayupak_trash_docs', JSON.stringify(trash));
      saveToStorage();
      closeDeleteModal();
      applyFilters();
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

    function loadAccountProfile() {
      const users = JSON.parse(localStorage.getItem('vayupak_users') || '[]');
      const currentUser = users.find(u => u.name === 'Wiwanthanee') || {
        name: 'Wiwanthanee',
        username: 'wiwanthanee',
        email: 'wiwanthanee@mof.go.th',
        phone: '02-273-9020',
        department: 'สำนักงานปลัดกระทรวงการคลัง',
        position: 'เจ้าหน้าที่สารบรรณ',
        roleName: 'เจ้าหน้าที่สารบรรณ'
      };

      const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
      setVal('account-fullname', currentUser.name);
      setVal('account-username', currentUser.username || currentUser.name.toLowerCase().replace(/\s/g, ''));
      setVal('account-email', currentUser.email);
      setVal('account-phone', currentUser.phone);
      setVal('account-department', currentUser.department);
      setVal('account-position', currentUser.position);

      const avatarEl = document.getElementById('account-avatar-circle');
      const nameEl = document.getElementById('account-display-name');
      const roleEl = document.getElementById('account-display-role');
      if (avatarEl) avatarEl.textContent = (currentUser.name || 'U').charAt(0).toUpperCase();
      if (nameEl) nameEl.textContent = currentUser.name || '-';
      if (roleEl) roleEl.textContent = currentUser.roleName || currentUser.position || '-';
    }

    function saveAccountProfile() {
      const fullname = document.getElementById('account-fullname').value.trim();
      const username = document.getElementById('account-username').value.trim();
      const email = document.getElementById('account-email').value.trim();
      const phone = document.getElementById('account-phone').value.trim();
      const department = document.getElementById('account-department').value;
      const position = document.getElementById('account-position').value.trim();

      if (!fullname) { showToast('กรุณาระบุชื่อ–นามสกุล'); return; }

      let users = JSON.parse(localStorage.getItem('vayupak_users') || '[]');
      const idx = users.findIndex(u => u.name === 'Wiwanthanee');
      const updatedUser = {
        id: idx >= 0 ? users[idx].id : Date.now(),
        name: fullname,
        username: username,
        email: email,
        phone: phone,
        department: department,
        position: position,
        role: 'admin',
        roleName: 'เจ้าหน้าที่สารบรรณ',
        status: 'active',
        lastLogin: new Date().toISOString()
      };
      if (idx >= 0) users[idx] = { ...users[idx], ...updatedUser };
      else users.push(updatedUser);
      localStorage.setItem('vayupak_users', JSON.stringify(users));

      addAuditLog('แก้ไขโปรไฟล์', `แก้ไขข้อมูลบัญชี: ${fullname}`);

      const avatarEl = document.getElementById('account-avatar-circle');
      const nameEl = document.getElementById('account-display-name');
      if (avatarEl) avatarEl.textContent = fullname.charAt(0).toUpperCase();
      if (nameEl) nameEl.textContent = fullname;

      showToast('บันทึกข้อมูลโปรไฟล์สำเร็จแล้ว');
    }

    function renderActivityHistory() {
      const tbody = document.getElementById('activity-history-tbody');
      if (!tbody) return;
      const logs = JSON.parse(localStorage.getItem('vayupak_audit_logs') || '[]');

      if (logs.length === 0) {
        tbody.innerHTML = `<tr><td colspan="3" class="text-center py-10 text-slate-400 text-xs">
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
        const dateStr = log.date_th || (log.timestamp ? new Date(log.timestamp).toLocaleString('th-TH') : '-');
        return `<tr class="border-b border-slate-50 hover:bg-slate-50/60 transition">
          <td class="px-4 py-3 text-[11px] text-slate-500 whitespace-nowrap">${escapeHtml(dateStr)}</td>
          <td class="px-4 py-3">
            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-semibold border ${cls}">${escapeHtml(log.action || '-')}</span>
          </td>
          <td class="px-4 py-3 text-xs text-slate-700 font-doc max-w-xs truncate" title="${escapeHtml(log.detail || '')}">${escapeHtml(log.detail || '-')}</td>
        </tr>`;
      }).join('');

      tbody.innerHTML = rows;
    }

    function renderTrashDocs() {
      const container = document.getElementById('trash-list-container');
      const badge = document.getElementById('trash-count-badge');
      const navBadge = document.getElementById('nav-trash-badge');
      if (!container) return;

      const trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');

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

    function recoverDoc(id) {
      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      const idx = trash.findIndex(d => String(d.id) === String(id));
      if (idx < 0) { showToast('ไม่พบเอกสารในถังขยะ'); return; }

      const doc = { ...trash[idx] };
      delete doc.deleted_at;
      delete doc.deleted_by;

      let docs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
      docs.unshift(doc);
      localStorage.setItem('vayupak_admin_docs', JSON.stringify(docs));

      trash.splice(idx, 1);
      localStorage.setItem('vayupak_trash_docs', JSON.stringify(trash));

      documents = docs;
      addAuditLog('กู้คืนเอกสาร', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'})`);
      renderTrashDocs();
      applyFilters();
      showToast(`กู้คืนเอกสาร "${doc.title || ''}" สำเร็จแล้ว`);
    }

    function permanentDeleteDoc(id) {
      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      const idx = trash.findIndex(d => String(d.id) === String(id));
      if (idx < 0) return;
      const doc = trash[idx];

      if (!confirm(`ยืนยันการลบ "${doc.title || ''}" อย่างถาวร? การกระทำนี้ไม่สามารถย้อนกลับได้`)) return;

      trash.splice(idx, 1);
      localStorage.setItem('vayupak_trash_docs', JSON.stringify(trash));

      addAuditLog('ลบถาวร', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'})`);
      renderTrashDocs();
      showToast('ลบเอกสารอย่างถาวรเรียบร้อยแล้ว');
    }
  </script>

    </div><!-- /#app-content -->
  </div><!-- /#app-layout -->

</body>
</html>
