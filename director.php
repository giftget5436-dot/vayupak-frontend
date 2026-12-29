<?php
// director.php - Director & Executive Approval Portal (สำหรับ ผอ. สำนัก/กอง)
?>
<!DOCTYPE html>
<html lang="th" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ผอ.ส่วน | ระบบจัดการหนังสือเวียน สป.กค.</title>
  <link rel="icon" type="image/webp" href="img/Ministry.webp">
  <script src="assets/js/auth-guard.js?v=20261225r" data-portal="director"></script>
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
      background: #fef3c7;
      color: #92400e;
      font-weight: 700;
    }
    .sidebar-nav-btn:not(.active):hover {
      background: #f8fafc;
    }

    /* Scrollbar styling */
    #app-sidebar nav::-webkit-scrollbar { width: 4px; }
    #app-sidebar nav::-webkit-scrollbar-track { background: transparent; }
    #app-sidebar nav::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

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

      <!-- Sidebar Header (User Info) -->
      <div class="px-4 py-4 border-b border-slate-100 flex items-center gap-3 bg-amber-50/60 flex-shrink-0">
        <!-- Avatar -->
        <div id="dir-sidebar-avatar" class="w-10 h-10 rounded-full bg-gradient-to-tr from-amber-500 to-amber-300 text-royal-950 flex items-center justify-center flex-shrink-0 shadow-sm text-base font-bold border border-amber-200">
          <i class="fa-solid fa-user-tie"></i>
        </div>
        <div class="min-w-0 flex-1">
          <div id="dir-sidebar-name" class="font-bold text-slate-800 text-sm font-doc leading-tight truncate">-</div>
          <div id="dir-sidebar-role" class="text-[11px] text-amber-900 font-doc truncate">ผอ.ส่วน / ผู้อนุมัติ</div>
        </div>
        <!-- Mobile close button -->
        <button type="button" onclick="closeSidebarDrawer()" class="ml-auto lg:hidden w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition flex items-center justify-center flex-shrink-0">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Navigation List -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">

        <button type="button" onclick="selectDirectorMenu('docs')" id="dir-menu-docs"
          class="sidebar-nav-btn active w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-amber-600 text-base"><i class="fa-solid fa-file-signature"></i></span>
            <span class="font-doc text-[13px]">พิจารณาและอนุมัติเอกสาร</span>
          </div>
          <span id="nav-pending-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white shadow-2xs">3</span>
        </button>

        <button type="button" onclick="selectDirectorMenu('public')" id="dir-menu-public"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-globe"></i></span>
            <span class="font-doc text-[13px]">คลังหนังสือเวียนหน้าเว็บ</span>
          </div>
          <span id="nav-public-count" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">14</span>
        </button>

        <button type="button" onclick="selectDirectorMenu('structure')" id="dir-menu-structure"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-sitemap"></i></span>
            <span class="font-doc text-[13px]">โครงสร้างสำนัก & หมวดหมู่</span>
          </div>
        </button>

        <button type="button" onclick="selectDirectorMenu('trash')" id="dir-menu-trash"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-trash-can-arrow-up"></i></span>
            <span class="font-doc text-[13px]">ถังขยะและกู้คืนเอกสาร</span>
          </div>
          <span id="nav-dir-trash-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 hidden">0</span>
        </button>

        <button type="button" onclick="selectDirectorMenu('account')" id="dir-menu-account"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-circle-user"></i></span>
            <span class="font-doc text-[13px]">ตั้งค่าบัญชีผู้ใช้งาน</span>
          </div>
        </button>

        <div class="my-2 mx-1 border-t border-slate-100"></div>

        <a href="https://circular.vayupak.net/vayupak/index" target="_blank" class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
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

  <!-- 1. KPI DASHBOARD STRIP (สีน้ำเงินราชการ #02449B ตาม admin.php) -->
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

        <!-- 4 Director KPI Cards in Contrast Solid Style -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
          
          <!-- Card 1: Pending -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-amber-900 font-semibold flex items-center justify-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
              <span>รออนุมัติ</span>
            </div>
            <div id="stat-pending" class="text-xl font-extrabold text-amber-600 mt-0.5">3</div>
            <div class="text-[10px] text-slate-500">เรื่องด่วน 2 เรื่อง</div>
          </div>

          <!-- Card 2: Approved this month -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-emerald-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-circle-check text-emerald-600 text-[11px]"></i>
              <span>อนุมัติแล้ว</span>
            </div>
            <div id="stat-approved" class="text-xl font-extrabold text-emerald-600 mt-0.5">11</div>
            <div class="text-[10px] text-slate-500">ในรอบเดือนนี้</div>
          </div>

          <!-- Card 3: Rejected / Needs Revision -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-rose-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-rotate-left text-rose-600 text-[11px]"></i>
              <span>ส่งกลับแก้ไข</span>
            </div>
            <div id="stat-revision" class="text-xl font-extrabold text-rose-600 mt-0.5">1</div>
            <div class="text-[10px] text-slate-500">รอปรับปรุง</div>
          </div>

          <!-- Card 4: Avg Response Time -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-royal-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-regular fa-clock text-sky-600 text-[11px]"></i>
              <span>เวลาพิจารณาเฉลี่ย</span>
            </div>
            <div class="text-xl font-extrabold text-slate-800 mt-0.5">1.2 วัน</div>
            <div class="text-[10px] text-emerald-600 font-medium">เร็วกว่าเกณฑ์ 40%</div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- 3. MAIN WORKSPACE -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 flex-1 w-full space-y-6">



    <!-- ========== DOCS VIEW ========== -->
    <div id="dir-view-docs" class="space-y-6">

    <!-- ========================================================================= -->
    <!-- 1. DEDICATED PENDING APPROVAL QUEUE (แยกรายการที่รอการอนุมัติออกมาให้ ผอ. เห็นชัดเจน) -->
    <!-- ========================================================================= -->
    <section id="section-pending-urgent" class="bg-gradient-to-br from-amber-50/90 via-white to-amber-50/40 rounded-3xl border-2 border-amber-300 shadow-sm p-5 sm:p-6 space-y-4">
      
      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-amber-200/80 pb-4">
        <div class="flex items-center gap-3.5">
          <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-400 text-white flex items-center justify-center text-xl shadow-xs flex-shrink-0">
            <i class="fa-solid fa-bell-concierge"></i>
          </div>
          <div>
            <div class="flex items-center gap-2.5 flex-wrap">
              <h2 class="text-base sm:text-lg font-bold text-slate-900 font-doc">
                รายการหนังสือเวียนรอการพิจารณาอนุมัติเร่งด่วน
              </h2>
              <span id="urgent-pending-badge" class="bg-rose-500 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow-2xs flex items-center gap-1.5 animate-pulse">
                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                <span>รอ ผอ. ลงนาม <strong id="urgent-pending-count">3</strong> เรื่อง</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Pending Items Grid Cards -->
      <div id="pending-cards-container" class="grid grid-cols-1 gap-3.5">
        <!-- Dynamically rendered by renderPendingCards() -->
      </div>

      <!-- Empty State for Pending Queue -->
      <div id="pending-cards-empty" class="hidden p-8 text-center bg-white rounded-2xl border border-amber-200/60 space-y-2">
        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-xl border border-emerald-200">
          <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="font-bold text-slate-800 text-sm">ไม่มีหนังสือเวียนค้างรออนุมัติในขณะนี้</div>
        <p class="text-xs text-slate-500">ท่านได้พิจารณาอนุมัติและลงนามหนังสือเวียนครบถ้วนทั้งหมดแล้ว</p>
      </div>

    </section>

    <!-- SECTION TITLE FOR HISTORY & REGISTRY -->
    <div class="flex items-center justify-between pt-2">
      <div>
        <h3 class="text-sm sm:text-base font-bold text-slate-900 font-doc flex items-center gap-2">
          <i class="fa-solid fa-folder-open text-royal-700"></i>
          <span>ประวัติและคลังหนังสือเวียนของส่วนงาน: <span id="history-dept-title" class="text-amber-800 font-extrabold underline decoration-amber-400">สำนักบริหารทรัพยากรบุคคล</span></span>
        </h3>
        <p class="text-[11px] text-slate-500">ตรวจสอบประวัติการอนุมัติและเอกสารเฉพาะในส่วนงานที่ท่านรับผิดชอบ (ตรวจดูเอกสารทุกสำนักได้ที่แท็บ "คลังหนังสือเวียนหน้าหลักเว็บไซต์")</p>
      </div>
    </div>

    <!-- Filter and Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-3">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        
        <div class="flex items-center gap-2 flex-wrap">
          <!-- + Add Button (Opens Full Creation Form View) -->
          <button type="button" onclick="openCreateDocView()" class="px-4 py-2 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow-md transition flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>เพิ่ม</span>
          </button>

          <!-- Tab status buttons -->
          <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl text-xs flex-wrap font-medium">
          <button onclick="setApprovalFilter('approved')" id="tab-status-approved" class="px-3.5 py-1.5 rounded-lg bg-white text-royal-900 font-bold shadow-2xs transition flex items-center gap-1.5">
            <i class="fa-solid fa-check text-emerald-600 text-[10px]"></i>
            <span>อนุมัติแล้ว</span>
            <span id="badge-count-approved" class="px-1.5 py-0.2 rounded-full bg-slate-200 text-slate-700 text-[10px] font-bold">11</span>
          </button>
          <button onclick="setApprovalFilter('revision')" id="tab-status-revision" class="px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-royal-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-rotate-left text-rose-500 text-[10px]"></i>
            <span>ส่งกลับแก้ไข</span>
            <span id="badge-count-revision" class="px-1.5 py-0.2 rounded-full bg-slate-200 text-slate-700 text-[10px] font-bold">1</span>
          </button>
          <button onclick="setApprovalFilter('all')" id="tab-status-all" class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-royal-900 transition">
            <span>ทั้งหมด</span>
          </button>
        </div>
        </div>

        <!-- Search and Department dropdown -->
        <div class="flex items-center gap-2 flex-wrap text-xs">
          <!-- Search Input -->
          <div class="relative min-w-[220px] flex-1 sm:flex-initial">
            <input 
              type="text" 
              id="director-search" 
              placeholder="ค้นหาชื่อเรื่อง, เลขที่หนังสือ..." 
              oninput="handleSearch(this.value)"
              class="w-full pl-9 pr-3.5 py-2 bg-slate-50 hover:bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition"
            >
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
          </div>

          <!-- Urgency Filter -->
          <select id="filter-urgency" onchange="applyFilters()" class="px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 text-xs focus:outline-none focus:border-royal-600 cursor-pointer font-medium">
            <option value="all">ความเร่งด่วน: ทั้งหมด</option>
            <option value="ด่วนที่สุด">ด่วนที่สุด</option>
            <option value="ด่วนมาก">ด่วนมาก</option>
            <option value="ด่วน">ด่วน</option>
            <option value="ปกติ">ปกติ</option>
          </select>
        </div>

      </div>
    </div>

    <!-- Approval Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
      
      <!-- Table Header & Counter -->
      <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-3 text-xs">
        <div class="font-semibold text-slate-700 flex items-center gap-2">
          <i class="fa-solid fa-inbox text-royal-600"></i>
          <span id="table-summary-text">แสดง 3 รายการรอพิจารณา</span>
        </div>
        <div class="text-[11px] text-slate-500">
          💡 คลิก <strong>"ตรวจเอกสาร"</strong> เพื่อดูเนื้อหา สาระสำคัญ และไฟล์แนบก่อนลงนามอนุมัติ
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-slate-100/75 border-b border-slate-200 text-slate-600 font-semibold">
              <th class="py-3 px-3 text-center w-12 text-slate-400">#</th>
              <th class="py-3 px-4 min-w-[280px]">ชื่อเรื่อง / เอกสารหนังสือเวียน</th>
              <th class="py-3 px-3 min-w-[140px]">หน่วยงานที่ส่ง / เจ้าหน้าที่</th>
              <th class="py-3 px-3 min-w-[120px]">หมวดหมู่</th>
              <th class="py-3 px-3 text-center w-24">ความเร่งด่วน</th>
              <th class="py-3 px-3 text-center w-28">สถานะพิจารณา</th>
              <th class="py-3 px-4 text-center min-w-[200px]">การจัดการของ ผอ.</th>
            </tr>
          </thead>
          <tbody id="approval-table-body" class="divide-y divide-slate-100">
            <!-- Dynamic rows populated by JavaScript -->
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div id="table-empty-state" class="hidden p-12 text-center space-y-3">
        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl border border-slate-200">
          <i class="fa-solid fa-clipboard-check"></i>
        </div>
        <div class="font-bold text-slate-700 text-sm">ไม่มีหนังสือเวียนในหมวดนี้</div>
        <p class="text-xs text-slate-500 max-w-sm mx-auto">
          ท่านได้พิจารณาและอนุมัติเอกสารทั้งหมดครบถ้วนเรียบร้อยแล้ว
        </p>
      </div>

    </div>

    </div><!-- end dir-view-docs -->

    <!-- ======================================================= -->
    <!-- VIEW 2: PUBLIC WEBSITE REPOSITORY (คลังหนังสือเวียนหน้าหลัก) -->
    <!-- ======================================================= -->
    <div id="dir-view-public" class="hidden space-y-6">

      <!-- Header & Action -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 font-doc flex items-center gap-2.5">
            <span>คลังหนังสือเวียนหน้าหลักเว็บไซต์ (เอกสารทั้งหมด)</span>
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">
            ตรวจดูรายการหนังสือเวียนทั้งหมดที่เผยแพร่บนหน้าหลักเว็บไซต์กระทรวงการคลัง ทั้งของทุกสำนักและหน่วยงาน
          </p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
          <button type="button" onclick="openCreateDocView()" class="px-4 py-2 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow-md transition flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>เพิ่ม</span>
          </button>
          <button onclick="renderPublicDocsView()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-2xs transition">
            <i class="fa-solid fa-rotate-right text-slate-400"></i>
            <span>รีเฟรชข้อมูล</span>
          </button>
          <a href="index.php" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-royal-700 hover:bg-royal-800 text-white text-xs font-semibold rounded-xl shadow-md transition">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>หน้าหลัก (สป.กค.)</span>
          </a>
          <a href="circular.php" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-md transition">
            <i class="fa-solid fa-globe"></i>
            <span>หน้าหนังสือเวียน (vayupak.net)</span>
          </a>
        </div>
      </div>

      <!-- 4 Quick Stats -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 shadow-2xs">
          <div class="text-[11px] text-slate-500 font-medium">เอกสารทั้งหมดบนหน้าเว็บ</div>
          <div id="pub-stat-total" class="text-2xl font-bold text-slate-900 mt-0.5">0</div>
          <div class="text-[10px] text-emerald-600 font-medium mt-0.5">● เผยแพร่สถานะสมบูรณ์</div>
        </div>
        <div class="bg-white border border-sky-200/80 rounded-2xl p-3.5 shadow-2xs bg-sky-50/20">
          <div class="text-[11px] text-sky-800 font-medium">ประกาศ/คำสั่ง</div>
          <div id="pub-stat-orders" class="text-2xl font-bold text-sky-700 mt-0.5">0</div>
          <div class="text-[10px] text-slate-400 mt-0.5">เอกสารคำสั่งทางการ</div>
        </div>
        <div class="bg-white border border-purple-200/80 rounded-2xl p-3.5 shadow-2xs bg-purple-50/20">
          <div class="text-[11px] text-purple-800 font-medium">ฝึกอบรม/สัมมนา</div>
          <div id="pub-stat-trainings" class="text-2xl font-bold text-purple-700 mt-0.5">0</div>
          <div class="text-[10px] text-slate-400 mt-0.5">กิจกรรมและพัฒนาบุคลากร</div>
        </div>
        <div class="bg-white border border-amber-200/80 rounded-2xl p-3.5 shadow-2xs bg-amber-50/20">
          <div class="text-[11px] text-amber-800 font-medium">หนังสือเวียนทั่วไป / อื่นๆ</div>
          <div id="pub-stat-general" class="text-2xl font-bold text-amber-700 mt-0.5">0</div>
          <div class="text-[10px] text-slate-400 mt-0.5">เวียนแจ้งทุกหน่วยงาน</div>
        </div>
      </div>

      <!-- Search & Filters Toolbar -->
      <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
          
          <!-- Search input -->
          <div class="relative flex-1">
            <input type="text" id="pub-search-input" oninput="handlePublicDocsSearch(this.value)" placeholder="ค้นหาชื่อเรื่อง, เลขที่หนังสือ, คำสำคัญ..." class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 hover:bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:bg-white transition">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400 text-xs"></i>
          </div>

          <!-- Dropdowns -->
          <div class="flex items-center gap-2 flex-wrap text-xs">
            <!-- Category dropdown -->
            <select id="pub-category-filter" onchange="applyPublicDocsFilters()" class="px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 text-xs focus:outline-none focus:border-sky-500 cursor-pointer font-medium">
              <option value="all">หมวดหมู่: ทั้งหมด</option>
              <option value="ประกาศ/คำสั่ง">ประกาศ/คำสั่ง</option>
              <option value="แต่งตั้งคณะกรรมการ">แต่งตั้งคณะกรรมการ</option>
              <option value="ฝึกอบรม/สัมมนา">ฝึกอบรม/สัมมนา</option>
              <option value="หนังสือเวียนทั่วไป">หนังสือเวียนทั่วไป</option>
              <option value="ระเบียบ/ข้อบังคับ">ระเบียบ/ข้อบังคับ</option>
            </select>

            <!-- Department dropdown -->
            <select id="pub-dept-filter" onchange="applyPublicDocsFilters()" class="px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 text-xs focus:outline-none focus:border-sky-500 cursor-pointer font-medium max-w-[200px]">
              <option value="all">หน่วยงาน: ทุกหน่วยงาน</option>
              <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
              <option value="กองคลัง สำนักงานปลัดกระทรวงการคลัง">กองคลัง สป.กค.</option>
              <option value="สำนักงานปลัดกระทรวงการคลัง">สำนักงานปลัดกระทรวงการคลัง</option>
              <option value="สำนักนโยบายการคลัง">สำนักนโยบายการคลัง</option>
              <option value="สำนักงาน ป.ป.ช.">สำนักงาน ป.ป.ช.</option>
              <option value="สำนักงานเศรษฐกิจการคลัง">สำนักงานเศรษฐกิจการคลัง</option>
              <option value="กรมธนารักษ์">กรมธนารักษ์</option>
              <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
              <option value="ศูนย์เทคโนโลยีสารสนเทศ">ศูนย์เทคโนโลยีสารสนเทศ</option>
            </select>

            <!-- Vayupak Portal Filter -->
            <select id="pub-vayupak-filter" onchange="applyPublicDocsFilters()" class="px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 text-xs focus:outline-none focus:border-emerald-500 cursor-pointer font-medium">
              <option value="all">ช่องทาง: ทั้งหมด</option>
              <option value="true">เผยแพร่บน vayupak.net ด้วย</option>
              <option value="false">เฉพาะหน้า สป.กค. เท่านั้น</option>
            </select>
          </div>

        </div>
      </div>

      <!-- Public Documents Table Card -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between text-xs">
          <div class="font-semibold text-slate-700 flex items-center gap-2">
            <i class="fa-solid fa-list-check text-sky-600"></i>
            <span id="pub-table-summary">กำลังโหลดเอกสาร...</span>
          </div>
          <span class="text-[11px] text-slate-400">💡 ผอ. สามารถคลิกที่ชื่อเรื่องหรือปุ่มดูตัวอย่างเพื่อตรวจดูเอกสารฉบับเต็มได้</span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse">
            <thead class="sticky top-0 z-10">
              <tr class="bg-[#162033] text-white font-semibold whitespace-nowrap text-xs">
                <th class="py-3.5 px-2 text-center w-10">#</th>
                <th class="py-3.5 px-2 text-center w-16">ภาษา</th>
                <th class="py-3.5 px-3 min-w-[220px]">ชื่อไฟล์ / ชื่อเอกสาร</th>
                <th class="py-3.5 px-2.5">ชื่อหมวดหมู่</th>
                <th class="py-3.5 px-2 text-center w-16">ปักหมุด</th>
                <th class="py-3.5 px-2 text-center w-16">สถานะ</th>
                <th class="py-3.5 px-2 text-center w-20">vayupak.net</th>
                <th class="py-3.5 px-2.5 whitespace-nowrap">วันที่สร้าง</th>
                <th class="py-3.5 px-2.5 whitespace-nowrap">สร้างโดย</th>
                <th class="py-3.5 px-2.5 whitespace-nowrap">วันที่แก้ไข</th>
                <th class="py-3.5 px-3 pr-4 text-center w-32">จัดการ</th>
              </tr>
            </thead>
            <tbody id="pub-docs-table-body" class="divide-y divide-slate-100">
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>

        <div id="pub-docs-empty" class="hidden p-12 text-center space-y-3">
          <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl border border-slate-200">
            <i class="fa-solid fa-magnifying-glass"></i>
          </div>
          <div class="font-bold text-slate-700 text-sm">ไม่พบเอกสารตรงตามเงื่อนไขที่ค้นหา</div>
          <p class="text-xs text-slate-500 max-w-sm mx-auto">
            ลองปรับเปลี่ยนคำค้นหา หรือเลือกตัวกรองหมวดหมู่และหน่วยงานเป็น "ทั้งหมด"
          </p>
        </div>

        <div id="pub-docs-pagination" class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3 text-xs">
        </div>
      </div>

    </div><!-- end dir-view-public -->

    <!-- ========================================== -->
    <!-- DIRECTOR ACCOUNT SETTINGS VIEW             -->
    <!-- ========================================== -->
    <div id="dir-view-account" class="hidden space-y-6">

      <!-- Page Title -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 font-doc flex items-center gap-2.5">
            <span>ตั้งค่าบัญชีผู้ใช้งาน</span>
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">จัดการข้อมูลส่วนตัวและประวัติการใช้งานระบบ</p>
        </div>
        <button onclick="saveDirAccountProfile()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow-md transition">
          <i class="fa-solid fa-floppy-disk"></i>
          <span>บันทึกข้อมูลโปรไฟล์</span>
        </button>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT: Profile Form -->
        <div class="lg:col-span-1 space-y-5">

          <!-- Avatar Card -->
          <div class="bg-white rounded-2xl border border-amber-200 shadow-2xs p-6 text-center space-y-3">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-amber-500 to-amber-300 text-white flex items-center justify-center text-3xl font-bold mx-auto shadow-md" id="dir-account-avatar">ผ</div>
            <div>
              <div class="font-bold text-slate-900 text-sm font-doc" id="dir-account-display-name">-</div>
              <div class="text-xs text-slate-500 mt-0.5" id="dir-account-display-role">ผอ.สำนัก/กอง</div>
            </div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold border border-amber-200">
              <i class="fa-solid fa-user-tie text-amber-500 text-[10px]"></i> ผอ.สำนัก/กอง
            </div>
          </div>

          <!-- Profile Edit Form -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-6 space-y-4">
            <h3 class="text-sm font-bold text-slate-800 font-doc flex items-center gap-2 pb-2 border-b border-slate-100">
              <i class="fa-solid fa-user-pen text-amber-600 text-xs"></i> ข้อมูลส่วนตัว
            </h3>
            <div class="space-y-3">
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>ชื่อ–นามสกุล</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="text" id="dir-account-fullname" readonly placeholder="ชื่อ นามสกุล" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>ชื่อผู้ใช้งาน (Username)</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="text" id="dir-account-username" readonly placeholder="username" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed font-mono">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>อีเมล</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="email" id="dir-account-email" readonly placeholder="-" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">เบอร์โทรศัพท์</label>
                <input type="text" id="dir-account-phone" placeholder="0XX-XXX-XXXX" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ส่วนงาน / หน่วยงาน / กอง / สำนัก (ใช้กำหนดสิทธิ์จัดการเอกสาร)</label>
                <input type="text" id="dir-account-department" list="dir-account-department-list" placeholder="กรอกหรือเลือกส่วนงาน / หน่วยงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition">
                <datalist id="dir-account-department-list">
                  <option value="สำนักบริหารทรัพยากรบุคคล"></option>
                  <option value="สำนักงานปลัดกระทรวงการคลัง"></option>
                  <option value="สำนักบริหารกลาง"></option>
                  <option value="สำนักนโยบายการคลัง"></option>
                  <option value="กรมบัญชีกลาง"></option>
                  <option value="กรมธนารักษ์"></option>
                  <option value="สำนักงานเศรษฐกิจการคลัง"></option>
                  <option value="สำนักงาน ป.ป.ช."></option>
                </datalist>
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ตำแหน่ง</label>
                <input type="text" id="dir-account-position" placeholder="ตำแหน่งงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition">
              </div>
            </div>
            <button type="button" onclick="saveDirAccountProfile()" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูล
            </button>
            <div id="dir-account-save-status" class="hidden text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3.5 py-2 flex items-center gap-2">
              <i class="fa-solid fa-circle-check text-emerald-600"></i>
              <span>บันทึกข้อมูลโปรไฟล์สำเร็จแล้ว</span>
            </div>
          </div>

        </div>

        <!-- RIGHT: History + Trash -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Activity History Card -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="bg-gradient-to-r from-amber-50 to-white px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
              <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm shadow-2xs">
                  <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                  <div class="font-bold text-slate-800 text-sm font-doc">ประวัติการใช้งาน</div>
                  <div class="text-[11px] text-slate-500">บันทึกกิจกรรมการอนุมัติและแก้ไขเอกสาร</div>
                </div>
              </div>
              <button onclick="renderDirActivityHistory()" class="text-[11px] text-amber-600 hover:text-amber-800 font-semibold flex items-center gap-1 transition">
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
                <tbody id="dir-activity-history-tbody">
                  <tr><td colspan="4" class="text-center py-10 text-slate-400"><i class="fa-solid fa-spinner fa-spin text-xl mb-2 block"></i>กำลังโหลดประวัติ...</td></tr>
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </div>

    </div><!-- end dir-view-account -->

    <!-- ========================================================= -->
    <!-- VIEW 4: DIRECTOR TRASH & RECOVERY (ถังขยะและกู้คืนเอกสาร)   -->
    <!-- ========================================================= -->
    <div id="dir-view-trash" class="hidden space-y-6">

      <!-- Header & Action -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 font-doc flex items-center gap-2.5">
            <span>ถังขยะและกู้คืนเอกสาร (Document Recovery)</span>
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">
            รายการเอกสารที่ถูกลบในส่วนงานของท่าน สามารถกู้คืนกลับสู่ระบบเพื่อนำไปพิจารณาอนุมัติหรือเผยแพร่ใหม่ได้
          </p>
        </div>

        <button onclick="renderDirTrashDocs()" class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold shadow-2xs transition flex items-center gap-1.5 self-start md:self-auto">
          <i class="fa-solid fa-rotate-right text-slate-400"></i>
          <span>รีเฟรช</span>
        </button>
      </div>

      <!-- Trash Container Card -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="bg-gradient-to-r from-rose-50 to-white px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm shadow-2xs">
              <i class="fa-solid fa-trash-can-arrow-up"></i>
            </div>
            <div>
              <div class="font-bold text-slate-800 text-sm font-doc">เอกสารในถังขยะ</div>
              <div class="text-[11px] text-slate-500">เอกสารที่ลบแล้วสามารถกู้คืนได้ภายใน 30 วัน</div>
            </div>
          </div>
          <span id="dir-trash-count-badge" class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 border border-rose-200 hidden">0 รายการ</span>
        </div>
        <div id="dir-trash-list-container" class="p-5">
          <div class="text-center py-10 text-slate-400"><i class="fa-solid fa-spinner fa-spin text-xl mb-2 block"></i>กำลังโหลด...</div>
        </div>
      </div>

    </div><!-- end dir-view-trash -->

    <!-- ========================================================================= -->
    <!-- VIEW: CREATE / EDIT DOCUMENT VIEW (แบบเดียวกับหน้าแอดมิน) -->
    <!-- ========================================================================= -->
    <section id="view-create-document" class="hidden space-y-6">
      
      <!-- View Header with Breadcrumbs -->
      <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 text-xs text-slate-500 mb-1.5">
            <button type="button" onclick="closeCreateDocView()" class="hover:text-royal-700 flex items-center gap-1 font-medium transition text-royal-600">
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

      <!-- Main Creation Form Card -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-6 md:p-8">
        <form id="create-doc-form" onsubmit="event.preventDefault(); submitCreateDocForm();" class="space-y-1 text-xs">
          <input type="hidden" id="form-edit-id" value="">

          <!-- Row 1: หมวดหมู่ของเอกสาร -->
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

          <!-- Row 4: ชื่อเอกสาร -->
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

          <!-- Row 5: รายละเอียดเอกสาร -->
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

          <!-- Row 6: Note -->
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

          <!-- Row 7: เลือกภาษา -->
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

          <!-- Row 9: ระยะเวลากิจกรรม -->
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

              <div id="period-inputs-wrapper" class="hidden space-y-3 pt-1">
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="text-[11px] font-medium text-amber-900">รูปแบบ:</span>
                  <button type="button" onclick="setPeriodMode('range')" id="period-mode-btn-range" class="px-3 py-1 rounded-lg text-xs font-semibold transition border border-amber-300 bg-amber-500 text-white shadow-2xs flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar-days text-[11px]"></i> ช่วงวันที่ (เริ่มต้น - สิ้นสุด)
                  </button>
                  <button type="button" onclick="setPeriodMode('single')" id="period-mode-btn-single" class="px-3 py-1 rounded-lg text-xs font-medium transition border border-amber-200 bg-white text-slate-700 hover:bg-amber-50 flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar-check text-amber-600 text-[11px]"></i> วันเดียว
                  </button>
                </div>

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

          <!-- ประเภทของเอกสาร -->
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

          <!-- ไฟล์ดาวน์โหลด -->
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

          <!-- ลิงก์เอกสาร / URL -->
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

          <!-- ขอบเขตการเผยแพร่เอกสาร -->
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
                    <div class="sm:col-span-6 space-y-1">
                      <label for="form-full-publish-date" class="block text-[11px] font-semibold text-indigo-950">วันที่ขึ้นหน้าเว็บ</label>
                      <div class="relative">
                        <input type="date" id="form-full-publish-date" onchange="vayupakSyncPublishSchedule('form-full')" class="w-full pl-9 pr-3 py-2 bg-white border border-indigo-300 rounded-xl text-slate-800 text-xs font-medium focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition cursor-pointer">
                        <i class="fa-regular fa-calendar text-indigo-500 text-xs absolute left-3 top-2.5 pointer-events-none"></i>
                      </div>
                    </div>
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

                  <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] text-slate-500 font-medium mr-1">เลือกเวลาด่วน:</span>
                    <button type="button" onclick="vayupakApplyPublishPreset('plus1h', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">อีก 1 ชม.</button>
                    <button type="button" onclick="vayupakApplyPublishPreset('today1200', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">วันนี้ 12:00 น.</button>
                    <button type="button" onclick="vayupakApplyPublishPreset('today1630', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">วันนี้ 16:30 น.</button>
                    <button type="button" onclick="vayupakApplyPublishPreset('tomorrow0830', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">พรุ่งนี้ 08:30 น.</button>
                    <button type="button" onclick="vayupakApplyPublishPreset('tomorrow0900', 'form-full')" class="px-2.5 py-1 rounded-lg bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium transition">พรุ่งนี้ 09:00 น.</button>
                  </div>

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

    <!-- ========== STRUCTURE VIEW (โครงสร้างสำนัก & หมวดหมู่) ========== -->
    <div id="dir-view-structure" class="hidden space-y-6">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="font-bold text-slate-800 text-base font-doc flex items-center gap-2">
                <i class="fa-solid fa-landmark text-royal-600"></i>
                <span>โครงสร้างสำนัก / กอง ในระบบจริง</span>
                <span id="structure-depts-count" class="px-2 py-0.5 text-[11px] rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-bold">0</span>
              </h3>
              <p class="text-xs text-slate-400 mt-0.5">แสดงหน่วยงานจริงจากฐานข้อมูล พร้อมจำนวนเอกสารและสถานะการเผยแพร่</p>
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
                <span>โครงสร้างหมวดหมู่เอกสารหน้าเว็บจริง</span>
                <span id="structure-cats-count" class="px-2 py-0.5 text-[11px] rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold">0</span>
              </h3>
              <p class="text-xs text-slate-400 mt-0.5">แสดงหมวดหมู่จริงจากฐานข้อมูล พร้อมจำนวนเอกสารที่เผยแพร่</p>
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
    </div>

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

  <!-- 4. REVIEW & APPROVAL MODAL (หน้าต่างตรวจสอบเอกสารและลงนามอนุมัติ) -->
  <div id="review-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-2xs">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-4xl w-full max-h-[94vh] flex flex-col overflow-hidden animate-fade-in text-slate-800">
      
      <!-- Modal Header -->
      <div class="px-6 py-4.5 bg-gradient-to-r from-[#0b1f48] via-[#0f2759] to-[#0b1f48] text-white flex items-center justify-between flex-shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-400 text-royal-950 flex items-center justify-center text-lg font-bold shadow-xs">
            <i class="fa-solid fa-file-signature"></i>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h3 class="text-sm sm:text-base font-bold font-doc">การพิจารณาตรวจสอบหนังสือเวียน</h3>
              <span id="modal-status-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/40">รออนุมัติ</span>
            </div>
            <div id="modal-doc-no" class="text-xs text-blue-200 font-mono mt-0.5">กค 0201.2/ว 1092</div>
          </div>
        </div>
        <button onclick="closeReviewModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-blue-100 hover:text-white flex items-center justify-center text-xs transition">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Modal Scrollable Content -->
      <div class="p-6 overflow-y-auto space-y-4 text-xs">
        
        <!-- Metadata Badges -->
        <div class="flex flex-wrap items-center gap-2">
          <span id="modal-urgency-badge"></span>
          <span id="modal-category-badge" class="px-2.5 py-1 rounded-lg bg-sky-50 text-royal-700 border border-sky-200 font-semibold"></span>
          <span id="modal-period-badge" class="hidden px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900 border border-amber-300 font-medium flex items-center gap-1.5">
            <i class="fa-regular fa-calendar-days text-amber-600"></i>
            <span>กำหนดการ: <strong id="modal-period-text"></strong></span>
          </span>
          <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 border border-slate-200 flex items-center gap-1.5">
            <i class="fa-regular fa-building text-slate-500"></i>
            <span id="modal-dept"></span>
          </span>
          <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 border border-slate-200 flex items-center gap-1.5">
            <i class="fa-regular fa-calendar text-slate-500"></i>
            <span id="modal-date"></span>
          </span>
        </div>

        <!-- Document Official Title -->
        <div class="space-y-1">
          <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">ชื่อเรื่องอย่างเป็นทางการ</label>
          <h2 id="modal-title" class="text-base sm:text-lg font-bold text-slate-900 leading-snug font-doc"></h2>
        </div>

        <!-- Description / Summary -->
        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/90 space-y-1">
          <label class="text-[11px] font-semibold text-royal-800 uppercase tracking-wider flex items-center gap-1">
            <i class="fa-solid fa-align-left text-royal-600"></i>
            <span>สาระสำคัญโดยสังเขป</span>
          </label>
          <p id="modal-desc" class="text-slate-700 leading-relaxed font-doc text-xs sm:text-sm"></p>
        </div>

        <!-- Attached File & Official Document Viewer Section -->
        <div class="space-y-3 pt-2">
          
          <!-- Attachment Metadata Banner -->
          <div class="p-4 bg-sky-50/70 rounded-2xl border-2 border-sky-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
            <div class="flex items-center gap-3.5">
              <div id="modal-file-icon" class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl shadow-xs border border-rose-200 flex-shrink-0">
                <i class="fa-solid fa-file-pdf"></i>
              </div>
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <span id="modal-file-name" class="font-bold text-slate-900 text-xs sm:text-sm">เอกสารหนังสือเวียน.pdf</span>
                  <span id="modal-file-type-badge" class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200">ไฟล์ PDF แนบ</span>
                </div>
                <div class="text-[11px] text-slate-500 flex items-center gap-2 mt-0.5 flex-wrap">
                  <span id="modal-file-size" class="text-sky-700 font-semibold">2.4 MB</span>
                  <span>•</span>
                  <span id="modal-creator-info">จัดส่งโดย: Wiwanthanee (เจ้าหน้าที่สารบรรณ)</span>
                  <span>•</span>
                  <span class="text-emerald-700 font-medium"><i class="fa-solid fa-shield-check text-[10px]"></i> พร้อมให้ ผอ. ตรวจสอบ</span>
                </div>
              </div>
            </div>

            <!-- View / Download Actions -->
            <div class="flex items-center gap-2 self-start sm:self-auto">
              <a id="modal-file-download-btn" href="#" download class="px-3.5 py-2 bg-royal-700 hover:bg-royal-800 text-white rounded-xl font-semibold text-xs transition flex items-center gap-1.5 shadow-2xs">
                <i class="fa-solid fa-download"></i>
                <span>ดาวน์โหลดไฟล์</span>
              </a>
            </div>
          </div>

          <!-- DOCUMENT PREVIEW CANVAS (พื้นที่แสดงเอกสารที่ผู้ใช้งานแนบมาฉบับเต็ม) -->
          <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs">
              <span class="font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-file-lines text-royal-600"></i>
                <span>เอกสารฉบับจริงที่ผู้ใช้งานแนบมา (Document Viewer)</span>
              </span>
              <span class="text-[11px] text-slate-400">ตรวจสอบสาระสำคัญตราครุฑ ลำดับความเร่งด่วน และความถูกต้องก่อนลงนาม</span>
            </div>

            <div id="modal-document-preview-container" class="bg-slate-100/90 rounded-2xl border-2 border-slate-300 p-4 sm:p-6 shadow-inner max-h-[520px] overflow-y-auto custom-scrollbar">
              
              <!-- Case 1: Uploaded File DataURL iframe (เมื่อมีไฟล์ PDF/DOC จริงที่อัปโหลด) -->
              <div id="modal-preview-iframe-wrapper" class="hidden w-full h-[480px]">
                <iframe id="modal-preview-iframe" class="w-full h-full rounded-xl border border-slate-300 bg-white" src=""></iframe>
              </div>

              <!-- Case 2: Royal Thai Government Memorandum Layout (แบบบันทึกข้อความ ตราครุฑ ทางราชการ) -->
              <div id="modal-preview-paper" class="bg-white rounded-xl shadow-md border border-slate-300/80 p-6 sm:p-10 max-w-2xl mx-auto space-y-6 text-slate-800 font-doc relative">
                
                <!-- Watermark -->
                <div id="paper-watermark" class="pointer-events-none absolute inset-0 flex items-center justify-center select-none rotate-[-20deg] z-10 opacity-15">
                  <span class="text-4xl sm:text-5xl font-black border-4 sm:border-8 border-amber-600 text-amber-600 px-6 py-3 rounded-2xl">รอการลงนาม</span>
                </div>

                <!-- Top Official Garuda Seal & Header -->
                <div class="text-center relative">
                  <div class="w-16 h-16 mx-auto mb-2 flex items-center justify-center">
                    <img src="img/Ministry.webp" alt="ตราครุฑ" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='assets/images/logo.svg';">
                  </div>
                  <h1 class="text-xl sm:text-2xl font-black tracking-widest text-slate-900 font-doc">บันทึกข้อความ</h1>
                </div>

                <!-- Government Memo Metadata Lines -->
                <div class="space-y-2 text-xs sm:text-sm border-b-2 border-slate-900 pb-4 font-doc">
                  <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2">
                    <div>
                      <span class="font-bold text-slate-900">ส่วนราชการ:</span> 
                      <span id="paper-dept" class="font-medium text-slate-800">สำนักบริหารทรัพยากรบุคคล สป.กค. โทร. 0 2126 5800</span>
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div>
                      <span class="font-bold text-slate-900">ที่:</span> 
                      <span id="paper-doc-no" class="font-mono font-bold text-royal-800">กค 0201.2/ว 1150</span>
                    </div>
                    <div class="sm:text-right">
                      <span class="font-bold text-slate-900">วันที่:</span> 
                      <span id="paper-date" class="font-medium text-slate-800">8 พฤศจิกายน 2569</span>
                    </div>
                  </div>

                  <div>
                    <span class="font-bold text-slate-900">เรื่อง:</span> 
                    <span id="paper-title" class="font-bold text-slate-950 font-doc">ขอความอนุเคราะห์ประชาสัมพันธ์กำหนดการจัดอบรม</span>
                  </div>
                </div>

                <!-- Salutation -->
                <div class="text-xs sm:text-sm font-bold text-slate-900 pt-1 font-doc">
                  เรียน <span id="paper-salutation">ปลัดกระทรวงการคลัง / อธิบดี / ผู้ว่าราชการจังหวัด / ผู้อำนวยการสำนัก</span>
                </div>

                <!-- Main Memo Content Body -->
                <div class="space-y-4 text-xs sm:text-sm leading-relaxed text-slate-800 font-doc text-justify">
                  <p id="paper-desc" class="indent-8 leading-loose text-slate-800">
                    ด้วยสำนักงานปลัดกระทรวงการคลัง โดยหน่วยงานเจ้าของเรื่อง ได้จัดทำหนังสือเวียนฉบับนี้เพื่อกำหนดแนวทางปฏิบัติราชการและแจ้งเวียนสาระสำคัญให้ส่วนราชการและหน่วยงานในสังกัดทราบและถือปฏิบัติตามขั้นตอน
                  </p>

                  <!-- Period Box inside memo if present -->
                  <div id="paper-period-container" class="hidden p-3.5 bg-amber-50 rounded-xl border border-amber-300 text-xs text-amber-950">
                    <div class="font-bold flex items-center gap-1.5 mb-1 text-amber-900">
                      <i class="fa-regular fa-calendar-days text-amber-600"></i>
                      <span>กำหนดการและระยะเวลาดำเนินกิจกรรม:</span>
                    </div>
                    <div id="paper-period-val" class="font-semibold text-slate-800"></div>
                  </div>

                  <p class="indent-8 leading-loose text-slate-800">
                    จึงเรียนมาเพื่อโปรดทราบ และขอความอนุเคราะห์แจ้งเวียนให้ข้าราชการและเจ้าหน้าที่ในสังกัดทราบและถือปฏิบัติต่อไป
                  </p>
                </div>

                <!-- Executive Signature Block -->
                <div class="pt-8 flex flex-col items-end text-center text-xs sm:text-sm font-doc">
                  <div class="w-64 space-y-1">
                    <!-- E-signature line/stamp -->
                    <div id="paper-sign-stamp" class="py-2">
                      <span id="paper-sign-stamp-name" class="font-serif italic text-base text-royal-800 font-semibold">(-)</span>
                    </div>
                    <div id="paper-sign-full-name" class="font-bold text-slate-900">(-)</div>
                    <div id="paper-sign-dept-title" class="text-slate-600 text-xs">ผู้อำนวยการส่วนงาน</div>
                    <div class="text-slate-500 text-[11px]">สำนักงานปลัดกระทรวงการคลัง</div>
                  </div>
                </div>

              </div>

              <!-- Case 3: External Link Preview if doc_type is link -->
              <div id="modal-preview-link-card" class="hidden bg-white p-6 rounded-2xl border-2 border-emerald-300 shadow-md text-center space-y-4 max-w-xl mx-auto">
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mx-auto shadow-2xs">
                  <i class="fa-solid fa-link"></i>
                </div>
                <div>
                  <h4 class="font-bold text-slate-900 text-sm sm:text-base font-doc">เอกสารนี้เป็นลิงก์ระบบภายนอก / เว็บไซต์</h4>
                  <p class="text-xs text-slate-500 mt-1">ผู้ใช้งานได้ระบุ URL ลิงก์ปลายทางไว้ดังนี้:</p>
                  <div class="mt-2 p-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono text-xs text-royal-700 break-all select-all" id="modal-preview-link-url"></div>
                </div>
                <a id="modal-preview-link-btn" href="#" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-md transition">
                  <i class="fa-solid fa-arrow-up-right-from-square"></i>
                  <span>ทดสอบเปิดลิงก์ในแท็บใหม่</span>
                </a>
              </div>

            </div>
          </div>

        </div>

        <!-- Director's Comment & Remarks -->
        <div class="space-y-1.5 pt-2">
          <label class="font-semibold text-slate-800 flex items-center justify-between text-xs">
            <span class="flex items-center gap-1.5">
              <i class="fa-solid fa-pen-nib text-amber-600"></i>
              <span>ข้อสั่งการ / ความเห็นประกอบการพิจารณาของ ผอ.</span>
            </span>
            <span class="text-[11px] text-slate-400 font-normal">ความเห็นนี้จะถูกบันทึกลงประวัติสารบรรณ</span>
          </label>
          <textarea 
            id="modal-director-note" 
            rows="2" 
            placeholder="เช่น ตรวจสอบความถูกต้องแล้ว อนุมัติเผยแพร่ หรือ ระบุข้อเสนอแนะที่ต้องการให้เจ้าหน้าที่ปรับปรุง..." 
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition"
          ></textarea>
        </div>

      </div>

      <!-- Modal Footer Action Buttons -->
      <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
        <button onclick="closeReviewModal()" class="w-full sm:w-auto px-4 py-2 bg-white hover:bg-slate-100 text-slate-600 border border-slate-300 rounded-xl font-medium text-xs transition">
          ปิดหน้าต่าง
        </button>

        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
          <!-- Edit Document Button in Review Modal -->
          <button onclick="openDirectorEditModal(currentReviewDocId)" class="flex-1 sm:flex-initial px-4 py-2 rounded-xl bg-white hover:bg-sky-50 text-royal-700 hover:text-royal-800 border border-sky-300 font-bold text-xs transition flex items-center justify-center gap-1.5 shadow-2xs">
            <i class="fa-solid fa-pen-to-square text-sky-600"></i>
            <span>แก้ไขเอกสาร</span>
          </button>

          <!-- Reject / Request Revision Button -->
          <button onclick="confirmRejectDoc()" class="flex-1 sm:flex-initial px-4 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-600 hover:text-rose-700 border border-rose-300 font-semibold text-xs transition flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-arrow-rotate-left"></i>
            <span>ส่งกลับแก้ไข</span>
          </button>

          <!-- Approve Button -->
          <button onclick="confirmApproveDoc()" class="flex-1 sm:flex-initial px-5 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-signature"></i>
            <span>ลงนามอนุมัติและเผยแพร่</span>
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- 4.1 DIRECTOR EDIT MODAL (หน้าต่าง ผอ. เข้าไปแก้ไขเนื้อหาเอกสาร) -->
  <div id="director-edit-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-2xs">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-2xl w-full max-h-[92vh] flex flex-col overflow-hidden animate-fade-in text-slate-800">
      
      <!-- Modal Header -->
      <div class="px-6 py-4 bg-gradient-to-r from-royal-950 via-royal-900 to-indigo-950 text-white flex items-center justify-between flex-shrink-0 border-b border-royal-800">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-amber-500 text-royal-950 flex items-center justify-center text-lg font-bold shadow-xs">
            <i class="fa-solid fa-pen-to-square"></i>
          </div>
          <div>
            <h3 class="text-sm sm:text-base font-bold font-doc">แก้ไขข้อมูลเอกสารโดย ผอ.ส่วน/สำนัก</h3>
            <p class="text-xs text-blue-200">ปรับปรุงรายละเอียดก่อนการลงนามอนุมัติและเผยแพร่</p>
          </div>
        </div>
        <button onclick="closeDirectorEditModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-blue-100 hover:text-white flex items-center justify-center text-xs transition">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Modal Body (Form) -->
      <form id="director-edit-form" onsubmit="event.preventDefault(); saveDirectorEdit(false);" class="p-6 overflow-y-auto space-y-4 text-xs flex-1">
        <input type="hidden" id="edit-doc-id" value="">

        <!-- Row 1: เลขที่หนังสือ & หมวดหมู่ -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">เลขที่หนังสือ</label>
            <input type="text" id="edit-doc-no" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 font-mono text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition">
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">หมวดหมู่เอกสาร <span class="text-rose-500">*</span></label>
            <select id="edit-doc-category" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition cursor-pointer">
              <option value="ประกาศ/คำสั่ง">ประกาศ/คำสั่ง</option>
              <option value="แต่งตั้งคณะกรรมการ">แต่งตั้งคณะกรรมการ</option>
              <option value="ฝึกอบรม/สัมมนา">ฝึกอบรม/สัมมนา</option>
              <option value="หนังสือเวียนทั่วไป">หนังสือเวียนทั่วไป</option>
              <option value="ระเบียบ/ข้อบังคับ">ระเบียบ/ข้อบังคับ</option>
            </select>
          </div>
        </div>

        <!-- Row 2: ชื่อเรื่อง / ชื่อเอกสาร -->
        <div>
          <label class="block font-semibold text-slate-700 mb-1">ชื่อเอกสาร / ชื่อเรื่องอย่างเป็นทางการ <span class="text-rose-500">*</span></label>
          <input type="text" id="edit-doc-title" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 font-doc text-xs sm:text-sm focus:outline-none focus:border-royal-600 focus:bg-white transition font-medium">
        </div>

        <!-- Row 3: หน่วยงาน & ความเร่งด่วน -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">หน่วยงานเจ้าของเรื่อง</label>
            <input type="text" id="edit-doc-department" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition">
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">ชั้นความเร่งด่วน</label>
            <select id="edit-doc-urgency" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition cursor-pointer">
              <option value="ด่วนที่สุด">ด่วนที่สุด (สีแดง)</option>
              <option value="ด่วนมาก">ด่วนมาก (สีส้ม)</option>
              <option value="ด่วน">ด่วน (สีเหลือง)</option>
              <option value="ปกติ">ปกติ (สีเทา)</option>
            </select>
          </div>
        </div>

        <!-- Row 4: ประเภทเอกสาร (ไฟล์ / ลิงก์) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">ประเภทเอกสาร</label>
            <select id="edit-doc-type" onchange="toggleDirectorEditType(this.value)" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition cursor-pointer">
              <option value="file">ไฟล์ดาวน์โหลด (PDF/DOC)</option>
              <option value="link">ลิงก์ภายนอก / เว็บไซต์ (URL)</option>
            </select>
          </div>
          <div id="edit-doc-link-container" class="hidden">
            <label class="block font-semibold text-slate-700 mb-1">ลิงก์เอกสาร / URL ปลายทาง</label>
            <input type="url" id="edit-doc-link-url" placeholder="https://..." class="w-full px-3.5 py-2 bg-slate-50 border border-emerald-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-emerald-600 focus:bg-white transition">
          </div>
        </div>

        <!-- Row 5: ส่วนจัดการและแสดงไฟล์เอกสารแนบ (เหมือน Super Admin) -->
        <div id="director-edit-file-section" class="p-4 bg-slate-50/90 rounded-2xl border border-slate-200/90 space-y-3">
          <div class="flex items-center justify-between">
            <label class="block font-semibold text-slate-800 text-xs sm:text-sm flex items-center gap-1.5">
              <i class="fa-solid fa-paperclip text-rose-500"></i>
              <span>ไฟล์เอกสารแนบจากผู้เสนอเรื่อง</span>
            </label>
            <span id="edit-modal-file-status-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
              <span>มีไฟล์เอกสารแนบในระบบ</span>
            </span>
          </div>

          <!-- Existing File Display Card -->
          <div id="director-edit-current-file-box" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3.5 rounded-xl border border-slate-200 shadow-2xs">
            <div class="flex items-center gap-3 min-w-0">
              <div id="edit-modal-file-icon" class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-file-pdf"></i>
              </div>
              <div class="min-w-0">
                <div id="edit-modal-file-name" class="font-bold text-slate-800 text-xs sm:text-sm truncate">เอกสารหนังสือเวียน.pdf</div>
                <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                  <span id="edit-modal-file-size">2.4 MB</span>
                  <span>•</span>
                  <span id="edit-modal-file-uploader" class="text-slate-500">แนบโดย: เจ้าหน้าที่สารบรรณ</span>
                </div>
              </div>
            </div>

            <!-- Action buttons: View Preview, Download, Replace -->
            <div class="flex items-center gap-1.5 self-end sm:self-auto flex-shrink-0">
              <button type="button" onclick="previewFromEditModal()" class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 font-bold text-xs transition flex items-center gap-1.5 border border-sky-200 shadow-2xs cursor-pointer" title="เปิดดูเอกสารตัวอย่าง">
                <i class="fa-solid fa-eye text-xs"></i>
                <span>เปิดดูเอกสาร</span>
              </button>
              <a id="edit-modal-file-download-btn" href="#" download class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-1.5 border border-slate-300 shadow-2xs cursor-pointer" title="ดาวน์โหลดไฟล์">
                <i class="fa-solid fa-download text-xs"></i>
                <span>ดาวน์โหลด</span>
              </a>
              <button type="button" onclick="toggleDirectorFileReplaceZone()" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs transition flex items-center gap-1.5 border border-amber-300 shadow-2xs cursor-pointer" title="เปลี่ยนไฟล์เอกสารใหม่แทนที่">
                <i class="fa-solid fa-arrow-up-from-bracket text-xs"></i>
                <span>เปลี่ยนไฟล์ใหม่</span>
              </button>
            </div>
          </div>

          <!-- Replace File Zone (hidden by default) -->
          <div id="director-edit-replace-zone" class="hidden border-2 border-dashed border-amber-300 bg-amber-50/50 rounded-xl p-4 text-center space-y-2 transition">
            <input type="file" id="director-edit-file-input" accept=".pdf,.doc,.docx" class="hidden" onchange="handleDirectorFileSelect(event)">
            
            <div class="w-10 h-10 rounded-full bg-white shadow-xs flex items-center justify-center mx-auto text-amber-600 border border-amber-200">
              <i class="fa-solid fa-cloud-arrow-up text-lg"></i>
            </div>
            <div>
              <button type="button" onclick="document.getElementById('director-edit-file-input').click()" class="px-4 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-xs transition cursor-pointer">
                คลิกเลือกไฟล์ใหม่
              </button>
              <span class="text-xs text-slate-600 ml-2">หรือลากไฟล์มาวางที่นี่</span>
            </div>
            <p class="text-[11px] text-slate-400">รองรับ PDF, DOC, DOCX (สูงสุด 50 MB) หากเลือกแล้วจะแทนที่ไฟล์เดิมเมื่อกดบันทึกหรืออนุมัติ</p>

            <!-- Selected New File Preview Box -->
            <div id="director-edit-new-file-info" class="hidden mt-2 p-3 bg-white rounded-xl border border-emerald-300 shadow-2xs flex items-center justify-between">
              <div class="flex items-center gap-2.5 text-left">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                  <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                  <div id="director-edit-new-file-name" class="font-bold text-slate-800 text-xs">document-new.pdf</div>
                  <div id="director-edit-new-file-size" class="text-[10px] text-emerald-600 font-semibold">1.8 MB (เตรียมแทนที่ไฟล์เดิมเมื่อกดบันทึก)</div>
                </div>
              </div>
              <button type="button" onclick="cancelDirectorFileReplace()" class="text-rose-600 hover:text-rose-800 text-xs font-bold px-2.5 py-1 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                <i class="fa-solid fa-xmark mr-1"></i>ยกเลิก
              </button>
            </div>
          </div>
        </div>

        <!-- Row 4: กำหนดการ / ระยะเวลากิจกรรม -->
        <div>
          <label class="block font-semibold text-slate-700 mb-1">กำหนดการ / ระยะเวลากิจกรรม (เช่น วันที่จัดอบรม, วันเปิดรับสมัคร)</label>
          <input type="text" id="edit-doc-period" placeholder="เช่น 20 พ.ย. 2569 - 22 พ.ย. 2569 หรือ ไม่ระบุ" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition">
        </div>

        <!-- Row 5: สาระสำคัญ / รายละเอียดเอกสาร -->
        <div>
          <label class="block font-semibold text-slate-700 mb-1">สาระสำคัญโดยสังเขป / คำอธิบายเอกสาร</label>
          <textarea id="edit-doc-desc" rows="3" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 font-doc text-xs leading-relaxed focus:outline-none focus:border-royal-600 focus:bg-white transition"></textarea>
        </div>

        <!-- Row 6: ข้อสั่งการ/บันทึกความเห็น ผอ. -->
        <div class="p-3.5 bg-amber-50/70 rounded-xl border border-amber-200">
          <label class="block font-semibold text-amber-950 mb-1 flex items-center gap-1.5">
            <i class="fa-solid fa-comment-dots text-amber-600"></i>
            <span>ข้อสั่งการ / บันทึกความเห็นของ ผอ.</span>
          </label>
          <input type="text" id="edit-doc-director-note" placeholder="เช่น ตรวจสอบความถูกต้องและปรับปรุงข้อความเรียบร้อยแล้ว อนุมัติเผยแพร่ได้" class="w-full px-3.5 py-2 bg-white border border-amber-300 rounded-lg text-slate-800 text-xs focus:outline-none focus:border-amber-600 transition">
        </div>

      </form>

      <!-- Modal Footer -->
      <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2.5">
        <button type="button" onclick="closeDirectorEditModal()" class="w-full sm:w-auto px-4 py-2 bg-white hover:bg-slate-100 text-slate-600 border border-slate-300 rounded-xl font-medium text-xs transition">
          ยกเลิก
        </button>

        <div class="flex items-center gap-2 w-full sm:w-auto justify-end flex-wrap">
          <button type="button" onclick="saveDirectorEdit('save')" class="flex-1 sm:flex-initial px-4 py-2 rounded-xl bg-white hover:bg-sky-50 text-royal-700 border border-sky-300 font-bold text-xs transition flex items-center justify-center gap-1.5 shadow-2xs">
            <i class="fa-solid fa-floppy-disk text-royal-600"></i>
            <span>บันทึกการแก้ไข</span>
          </button>

          <button type="button" onclick="saveDirectorEdit('return')" class="flex-1 sm:flex-initial px-5 py-2 rounded-xl bg-gradient-to-r from-rose-500 to-amber-600 hover:from-rose-600 hover:to-amber-700 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-arrow-rotate-left"></i>
            <span>บันทึกและส่งกลับไปแก้ไข</span>
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- 5. TOAST NOTIFICATION -->
  <div id="toast" class="hidden fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3 rounded-2xl shadow-xl flex items-center gap-3 text-xs animate-fade-in border border-slate-700">
    <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center flex-shrink-0 text-sm">
      <i class="fa-solid fa-check"></i>
    </div>
    <span id="toast-msg">ดำเนินการสำเร็จ</span>
  </div>

  <!-- JAVASCRIPT LOGIC -->
  <script>
    let documents = [];
    let currentFilter = 'approved'; // หน้าประวัติเริ่มต้นแสดงเอกสารที่อนุมัติแล้ว
    let currentSearch = '';
    let currentUrgency = 'all';
    let currentReviewDocId = null;
    let directorCurrentDept = 'สำนักบริหารทรัพยากรบุคคล';

    function isDocInDirectorDept(doc) {
      const targetDept = String(directorCurrentDept || '').trim();
      if (!targetDept || !doc) return false;
      const ownerDept = String(doc.uploader_department || '').trim();
      return ownerDept === targetDept;
    }

    function getPendingDocs() {
      return documents.filter(d => {
        if (d.approval_status !== 'pending') return false;
        return isDocInDirectorDept(d);
      });
    }

    async function changeDirectorActiveDept(dept) {
      directorCurrentDept = dept;
      const deptNameEl = document.getElementById('director-active-dept-name');
      if (deptNameEl) deptNameEl.textContent = dept;
      const titleEl = document.getElementById('history-dept-title');
      if (titleEl) titleEl.textContent = dept;

      await initApprovalData(true);
    }

    // Default Seed Documents with Approval Status
    const DEFAULT_APPROVAL_DOCS = [
      {
        id: 101,
        doc_no: "กค 0201.2/ว 1150",
        title: "ขอความอนุเคราะห์ประชาสัมพันธ์กำหนดการจัดอบรมหลักสูตรการบริหารความเสี่ยงสำหรับผู้บริหารภาครัฐ รุ่นที่ 14",
        category: "ฝึกอบรม/สัมมนา",
        department: "สำนักบริหารทรัพยากรบุคคล",
        urgency: "ด่วนที่สุด",
        date: "2026-11-08",
        date_th: "8 พ.ย. 2569",
        period: "20 พ.ย. 2569 - 22 พ.ย. 2569",
        doc_type: "file",
        file_name: "ว1150_อบรมบริหารความเสี่ยงรุ่น14.pdf",
        file_size: "3.2 MB",
        created_by: "Wiwanthanee (เจ้าหน้าที่สารบรรณ)",
        approval_status: "pending", // pending, approved, revision
        description: "สำนักบริหารทรัพยากรบุคคล สป.กค. กำหนดจัดการฝึกอบรมเพื่อเสริมสร้างขีดความสามารถการประเมินและบริหารจัดการความเสี่ยงเชิงยุทธศาสตร์ จึงขอความอนุเคราะห์แจ้งเวียนให้ข้าราชการระดับชำนาญการขึ้นไปสมัครเข้าร่วม",
        director_note: ""
      },
      {
        id: 105,
        doc_no: "กค 0201.2/ว 980",
        title: "แนวทางการประเมินผลการปฏิบัติราชการและการเลื่อนเงินเดือนข้าราชการ สังกัดสำนักบริหารทรัพยากรบุคคล รอบที่ 1/2570",
        category: "ประกาศ/คำสั่ง",
        department: "สำนักบริหารทรัพยากรบุคคล",
        urgency: "ด่วน",
        date: "2026-11-05",
        date_th: "5 พ.ย. 2569",
        doc_type: "file",
        file_name: "ว980_แนวทางประเมินผลราชการ2570.pdf",
        file_size: "1.9 MB",
        created_by: "Wiwanthanee",
        approval_status: "approved",
        approved_at: "5 พ.ย. 2569 11:20 น.",
        approved_by: "นายปริญญา ศิริวัฒน์ (ผอ.สำนัก)",
        description: "หลักเกณฑ์และแนวทางการประเมินผลสัมฤทธิ์ของงานและพฤติกรรมการปฏิบัติราชการ (สมรรถนะ) ประจำปีงบประมาณ พ.ศ. 2570",
        director_note: "อนุมัติประกาศใช้เป็นแนวปฏิบัติ"
      },
      {
        id: 106,
        doc_no: "กค 0201.2/ว 765",
        title: "โครงการพัฒนาทักษะดิจิทัลสำหรับบุคลากรสำนักบริหารทรัพยากรบุคคล (HR Digital Literacy Program)",
        category: "ฝึกอบรม/สัมมนา",
        department: "สำนักบริหารทรัพยากรบุคคล",
        urgency: "ปกติ",
        date: "2026-11-02",
        date_th: "2 พ.ย. 2569",
        doc_type: "file",
        file_name: "ว765_โครงการดิจิทัลHR.pdf",
        file_size: "2.1 MB",
        created_by: "Wiwanthanee",
        approval_status: "approved",
        approved_at: "3 พ.ย. 2569 09:15 น.",
        approved_by: "นายปริญญา ศิริวัฒน์ (ผอ.สำนัก)",
        description: "หลักสูตรพัฒนาศักยภาพการใช้ระบบข้อมูลและสารบรรณดิจิทัลอย่างมีประสิทธิภาพ",
        director_note: "เห็นชอบให้ดำเนินการตามแผนงาน"
      },
      {
        id: 102,
        doc_no: "กค 0205.1/ว 920",
        title: "ประกาศแนวทางปฏิบัติการเบิกจ่ายค่ารักษาพยาบาลและการจัดทำสวัสดิการข้าราชการ ประจำปีงบประมาณ พ.ศ. 2570",
        category: "ประกาศ/คำสั่ง",
        department: "กองคลัง สำนักงานปลัดกระทรวงการคลัง",
        urgency: "ด่วนมาก",
        date: "2026-11-07",
        date_th: "7 พ.ย. 2569",
        period: "1 ธ.ค. 2569",
        doc_type: "file",
        file_name: "ว920_แนวทางปฏิบัติเบิกจ่ายสวัสดิการ2570.pdf",
        file_size: "2.5 MB",
        created_by: "Hatchanok (เจ้าหน้าที่การเงิน)",
        approval_status: "pending",
        description: "กองคลัง สป.กค. ได้สรุปขั้นตอนและระบบเอกสารหลักฐานประกอบการเบิกจ่ายค่าสวัสดิการ เพื่อให้การบริหารงบประมาณเป็นไปอย่างโปร่งใส ถูกต้อง และรวดเร็ว",
        director_note: ""
      },
      {
        id: 103,
        doc_no: "กค 0201.4/ว 408",
        title: "ระบบลงทะเบียนเสนอผลงานวิชาการและนวัตกรรมเพื่อการพัฒนาองค์กรสู่ความยั่งยืน (MOF Innovation Award 2026)",
        category: "หนังสือเวียนทั่วไป",
        department: "สำนักงานเศรษฐกิจการคลัง",
        urgency: "ด่วน",
        date: "2026-11-06",
        date_th: "6 พ.ย. 2569",
        period: "10 พ.ย. 2569 - 15 ธ.ค. 2569",
        doc_type: "link",
        link_url: "https://mof.go.th/innovation2026",
        file_name: "https://mof.go.th/innovation2026",
        file_size: "ลิงก์ภายนอก",
        created_by: "Thitiwat (นักวิชาการคลัง)",
        approval_status: "pending",
        description: "ขอเชิญชวนบุคลากรทุกส่วนราชการในสังกัดกระทรวงการคลัง ส่งผลงานวิจัย นวัตกรรมการบริการ หรือแนวคิดการพัฒนางานดิจิทัลเข้าร่วมการประกวด",
        director_note: ""
      },
      {
        id: 1,
        doc_no: "กค 0201.2/ว 1092",
        title: "ขอความอนุเคราะห์เผยแพร่ประชาสัมพันธ์รายละเอียดการรับสมัครบุคคลผู้สมควรได้รับการแต่งตั้งเป็นกรรมการป้องกันและปราบปรามการทุจริตแห่งชาติ (แทนตำแหน่งที่ว่าง)",
        category: "แต่งตั้งคณะกรรมการ",
        department: "สำนักงาน ป.ป.ช.",
        urgency: "ด่วนที่สุด",
        date: "2026-11-04",
        date_th: "4 พ.ย. 2569",
        period: "4 พ.ย. 2569 - 30 พ.ย. 2569",
        doc_type: "file",
        file_name: "ว1092_รับสมัครกรรมการปปช.pdf",
        file_size: "2.4 MB",
        created_by: "Wiwanthanee",
        approval_status: "approved",
        approved_at: "5 พ.ย. 2569 09:30 น.",
        approved_by: "นายปริญญา ศิริวัฒน์ (ผอ.สำนัก)",
        description: "สำนักงานเลขาธิการวุฒิสภา ปฏิบัติหน้าที่สำนักงานเลขานุการคณะกรรมการสรรหากรรมการ ป.ป.ช. ขอความอนุเคราะห์ประชาสัมพันธ์",
        director_note: "อนุมัติเผยแพร่ได้ตามขั้นตอน"
      },
      {
        id: 2,
        doc_no: "กค 0205.1/ว 884",
        title: "ขอปรับราคาจำหน่ายรถยนต์ ครุภัณฑ์เก่าทุกประเภท ประจำปี 2570",
        category: "ประกาศ/คำสั่ง",
        department: "กองคลัง สำนักงานปลัดกระทรวงการคลัง",
        urgency: "ด่วน",
        date: "2026-11-04",
        date_th: "4 พ.ย. 2569",
        doc_type: "file",
        file_name: "ว884_ปรับราคาจำหน่ายรถยนต์.pdf",
        file_size: "1.8 MB",
        created_by: "Hatchanok",
        approval_status: "approved",
        approved_at: "4 พ.ย. 2569 14:15 น.",
        approved_by: "นายปริญญา ศิริวัฒน์ (ผอ.สำนัก)",
        description: "แนวทางปฏิบัติการจำหน่ายรถยนต์ราชการและครุภัณฑ์เก่าที่ชำรุดเสื่อมสภาพ",
        director_note: "ตรวจสอบแล้ว ถูกต้องตามระเบียบพัสดุ"
      },
      {
        id: 104,
        doc_no: "กค 0203/ว 112",
        title: "การจัดทำแบบสำรวจความพึงพอใจการใช้บริการระบบสารบรรณอิเล็กทรอนิกส์ ประจำปีงบประมาณ พ.ศ. 2569",
        category: "หนังสือเวียนทั่วไป",
        department: "ศูนย์เทคโนโลยีสารสนเทศ",
        urgency: "ปกติ",
        date: "2026-11-03",
        date_th: "3 พ.ย. 2569",
        doc_type: "file",
        file_name: "ว112_แบบสำรวจความพึงพอใจ.pdf",
        file_size: "1.1 MB",
        created_by: "Anon (นักวิชาการคอมพิวเตอร์)",
        approval_status: "revision",
        rejected_at: "3 พ.ย. 2569 16:45 น.",
        rejected_by: "นายปริญญา ศิริวัฒน์ (ผอ.สำนัก)",
        description: "ขอความร่วมมือตอบแบบสำรวจความพึงพอใจการใช้งานระบบสารบรรณ",
        director_note: "ขอให้ปรับแก้หัวข้อแบบสำรวจในข้อ 3 และ 4 ให้ครอบคลุมการใช้งานผ่านโทรศัพท์มือถือด้วย แล้วส่งเรื่องกลับมาอีกครั้ง"
      }
    ];

    // =====================================================
    // โหลดและรวมเอกสารจากหน้าผู้อำนวยการและคลังเอกสารเดิม
    // =====================================================
    function getDocumentKey(doc) {
      if (doc.id !== undefined && doc.id !== null && String(doc.id).trim() !== '') {
        return `id:${String(doc.id).trim()}`;
      }
      if (doc.doc_no) return `docno:${String(doc.doc_no).trim().toLowerCase()}`;
      return `title:${String(doc.title || '').trim().toLowerCase()}|${String(doc.department || '').trim().toLowerCase()}`;
    }

    function isValidApprovalStatus(status) {
      return ['pending', 'approved', 'revision'].includes(status);
    }

    function inferApprovalStatus(doc) {
      if (doc.approval_status === 'revision' || doc.rejected_at || doc.rejected_by) return 'revision';
      if (doc.approval_status === 'approved' || doc.approved_at || doc.is_published === true) return 'approved';
      // เอกสารเก่าก่อนระบบอนุมัติ (id < 16250) ไม่ต้องนำมารอ ผอ.ส่วน อนุมัติ
      if (Number(doc.id) < 16250 && doc.requires_approval !== true) return 'legacy_draft';
      return 'pending';
    }

    async function initApprovalData(keepSelectedDept = false) {
      if (!keepSelectedDept) {
        const authUser = window.vayupakAuthUser || (() => {
          try { return JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null'); } catch { return null; }
        })();
        if (authUser) {
          directorCurrentDept = authUser.department ? String(authUser.department).trim() : (authUser.role === 'superadmin' ? 'สำนักบริหารทรัพยากรบุคคล' : '');
        }
        const deptNameEl = document.getElementById('director-active-dept-name');
        if (deptNameEl) deptNameEl.textContent = directorCurrentDept || 'ยังไม่ได้ระบุส่วนงาน';
      }

      const titleEl = document.getElementById('history-dept-title');
      if (titleEl) titleEl.textContent = directorCurrentDept || 'ยังไม่ได้ระบุส่วนงาน';

      if (!directorCurrentDept) {
        documents = [];
        updateCounts();
        renderPendingCards();
        renderApprovalTable();
        renderPublicDocsTable();
        renderDirTrashDocs();
        return;
      }

      try {
        const deptParam = `&uploader_department=${encodeURIComponent(directorCurrentDept)}`;
        const [pendingRes, revisionRes, approvedRes] = await Promise.all([
          fetch(`${window.VAYUPAK_API_BASE}/documents?page=1&limit=100&approval_status=pending${deptParam}`, { headers: window.vayupakAuthHeaders() }),
          fetch(`${window.VAYUPAK_API_BASE}/documents?page=1&limit=100&approval_status=revision${deptParam}`, { headers: window.vayupakAuthHeaders() }),
          fetch(`${window.VAYUPAK_API_BASE}/documents?page=1&limit=100${deptParam}`, { headers: window.vayupakAuthHeaders() })
        ]);
        const pendingJson = pendingRes.ok ? await pendingRes.json() : { data: [] };
        const revisionJson = revisionRes.ok ? await revisionRes.json() : { data: [] };
        const approvedJson = approvedRes.ok ? await approvedRes.json() : { data: [] };
        const mergedRaw = [...(pendingJson.data || []), ...(revisionJson.data || []), ...(approvedJson.data || [])];
        const seen = new Set();
        documents = mergedRaw
          .filter(d => {
            if (seen.has(d.id)) return false;
            seen.add(d.id);
            return true;
          })
          .map(raw => {
            const doc = window.vayupakMapApiDoc(raw);
            return {
              ...doc,
              approval_status: inferApprovalStatus(doc)
            };
          });
      } catch (e) {
        console.error('โหลดข้อมูลเอกสารไม่สำเร็จ:', e);
        documents = [];
      }

      updateCounts();
      renderPendingCards();
      renderApprovalTable();
      renderPublicDocsTable();
      renderDirTrashDocs();
    }

    // Render Dedicated Pending Approval Queue Section for Director
    function renderPendingCards() {
      const pendingDocs = getPendingDocs();
      const container = document.getElementById('pending-cards-container');
      const emptyBox = document.getElementById('pending-cards-empty');
      const countBadge = document.getElementById('urgent-pending-count');
      const badgeContainer = document.getElementById('urgent-pending-badge');
      const navPendingBadge = document.getElementById('nav-pending-badge');

      if (!container) return;

      if (countBadge) countBadge.textContent = pendingDocs.length;
      if (navPendingBadge) navPendingBadge.textContent = pendingDocs.length;

      if (pendingDocs.length === 0) {
        container.innerHTML = '';
        container.classList.add('hidden');
        if (emptyBox) {
          emptyBox.classList.remove('hidden');
          const deptNotice = directorCurrentDept ? `ในส่วน "${directorCurrentDept}"` : 'ในระบบทั้งหมด';
          emptyBox.innerHTML = `
            <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-xl border border-emerald-200">
              <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="font-bold text-slate-800 text-sm">ไม่มีหนังสือเวียนค้างรออนุมัติ${deptNotice}ในขณะนี้</div>
            <p class="text-xs text-slate-500">ท่านได้พิจารณาอนุมัติและลงนามหนังสือเวียนครบถ้วนทั้งหมดแล้ว หรือเลือกดู "เอกสารทุกส่วนงาน" เพื่อตรวจสอบส่วนงานอื่น</p>
          `;
        }
        if (badgeContainer) {
          badgeContainer.className = 'bg-emerald-600 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow-2xs flex items-center gap-1.5';
          badgeContainer.innerHTML = '<i class="fa-solid fa-check text-[10px]"></i><span>พิจารณาครบทั้งหมดแล้ว</span>';
        }
        return;
      }

      container.classList.remove('hidden');
      if (emptyBox) emptyBox.classList.add('hidden');
      if (badgeContainer) {
        badgeContainer.className = 'bg-rose-500 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow-2xs flex items-center gap-1.5 animate-pulse';
        badgeContainer.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-white"></span><span>รอ ผอ. ลงนาม <strong id="urgent-pending-count">${pendingDocs.length}</strong> เรื่อง</span>`;
      }

      let html = '';
      pendingDocs.forEach((doc) => {
        // Urgency badge
        let urgencyBadge = '';
        if (doc.urgency === 'ด่วนที่สุด') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 border border-rose-300 animate-pulse"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> ด่วนที่สุด</span>`;
        } else if (doc.urgency === 'ด่วนมาก') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300">ด่วนมาก</span>`;
        } else if (doc.urgency === 'ด่วน') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-800 border border-yellow-300">ด่วน</span>`;
        } else {
          urgencyBadge = `<span class="text-[11px] text-slate-600 font-medium px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200">ปกติ</span>`;
        }

        const isLink = doc.doc_type === 'link';
        const fileTargetUrl = isLink ? (doc.link_url || '#') : (doc.file_url || 'assets/data/sample.pdf');

        html += `
          <div class="bg-white rounded-xl border border-amber-300 hover:border-amber-500 p-3 sm:p-3.5 shadow-2xs hover:shadow-xs transition space-y-2 relative group">
            
            <!-- Top Meta Row -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 text-xs">
              <div class="flex items-center gap-1.5 flex-wrap">
                <span class="font-mono font-bold text-[11px] px-2 py-0.5 rounded-md bg-royal-50 text-royal-700 border border-royal-200">
                  ${escapeHtml(doc.doc_no_display || doc.doc_no)}
                </span>
                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-200">
                  ${escapeHtml(doc.category)}
                </span>
                ${urgencyBadge}
                ${doc.period ? `
                  <span class="inline-flex items-center gap-1 text-[11px] px-2 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-200 font-medium">
                    <i class="fa-regular fa-calendar text-[10px] text-amber-600"></i>
                    <span>${escapeHtml(doc.period)}</span>
                  </span>
                ` : ''}
                ${doc.has_future_schedule && doc.publish_start_th ? `
                  <span class="inline-flex items-center gap-1 text-[11px] px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-800 border border-indigo-200 font-semibold" title="เมื่อ ผอ.ส่วน อนุมัติแล้ว ระบบจะนำเอกสารขึ้นหน้าเว็บอัตโนมัติตามเวลานี้">
                    <i class="fa-regular fa-clock text-[10px] text-indigo-600"></i>
                    <span>กำหนดขึ้นเว็บหลังอนุมัติ: ${escapeHtml(doc.publish_start_th)}</span>
                  </span>
                ` : ''}
                ${doc.publish_vayupak ? `
                  <span class="inline-flex items-center gap-1 text-[10.5px] px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold" title="จะเผยแพร่บนหน้าหนังสือเวียน (vayupak.net) ด้วย">
                    <i class="fa-solid fa-globe text-[9px] text-emerald-600"></i>
                    <span>vayupak.net</span>
                  </span>
                ` : ''}
              </div>

              <div class="text-[11px] text-slate-500 flex items-center gap-2">
                <span>ส่ง: <strong class="text-slate-700 font-medium">${escapeHtml(doc.created_by || 'เจ้าหน้าที่')}</strong></span>
                <span class="text-slate-300">•</span>
                <span class="text-slate-400 font-mono text-[10.5px]">${escapeHtml(doc.date_th || doc.date)}</span>
              </div>
            </div>

            <!-- Middle Row: Title & Attachment in Compact Layout -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
              <div class="min-w-0 flex-1">
                <h3 class="text-xs sm:text-[13.5px] font-bold text-slate-900 font-doc leading-snug hover:text-royal-700 cursor-pointer line-clamp-1" onclick="openReviewModal(${doc.id})" title="${escapeHtml(doc.title)}">
                  ${escapeHtml(doc.title)}
                </h3>
                ${doc.description ? `
                  <p class="text-[11px] text-slate-500 font-doc line-clamp-1 mt-0.5">
                    ${escapeHtml(doc.description)}
                  </p>
                ` : ''}
              </div>

              <!-- Compact Attachment Pill -->
              <a href="${escapeHtml(fileTargetUrl)}" target="_blank" class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-sky-50/70 hover:bg-sky-100 text-slate-700 hover:text-royal-700 border border-sky-200 transition text-[11px] flex-shrink-0" title="คลิกเพื่อเปิดดูเอกสารแนบ">
                <div class="w-5 h-5 rounded ${isLink ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600'} flex items-center justify-center text-[10px] flex-shrink-0">
                  ${isLink ? '<i class="fa-solid fa-link"></i>' : '<i class="fa-solid fa-file-pdf"></i>'}
                </div>
                <span class="truncate max-w-[150px] font-medium text-slate-800">${escapeHtml(doc.file_name || 'เปิดดูเอกสารแนบ')}</span>
                <span class="text-[10px] text-slate-400">(${escapeHtml(doc.file_size || 'ไฟล์แนบ')})</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
              </a>
            </div>

            <!-- Bottom Row: Compact Action Buttons for Director -->
            <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-slate-100">
              <span class="text-[10.5px] text-slate-400 flex items-center gap-1">
                <i class="fa-solid fa-shield-check text-amber-500"></i>
                <span>รอ ผอ. สำนักลงนามอนุมัติ</span>
              </span>

              <div class="flex items-center gap-1.5 flex-wrap">
                <!-- 1. Edit Button (อนุญาตเฉพาะเอกสารในส่วนงานตัวเองหรือที่เพิ่มเอง) -->
                ${window.vayupakCanEditDoc(doc) ? `
                  <button onclick="openDirectorEditModal(${doc.id})" class="px-2.5 py-1 rounded-lg bg-white hover:bg-sky-50 text-royal-700 border border-sky-200 hover:border-royal-300 font-semibold text-[11px] transition flex items-center gap-1 shadow-2xs" title="แก้ไขข้อมูลเอกสารนี้">
                    <i class="fa-solid fa-pen-to-square text-sky-600 text-[10px]"></i>
                    <span>แก้ไข</span>
                  </button>
                ` : `
                  <button disabled class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-400 border border-slate-200 font-semibold text-[11px] cursor-not-allowed flex items-center gap-1" title="แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง">
                    <i class="fa-solid fa-lock text-[10px]"></i>
                    <span>นอกส่วนงาน</span>
                  </button>
                `}

                <!-- 4. Approve & Sign Button -->
                <button onclick="quickApprove(${doc.id})" class="px-3 py-1 rounded-lg bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-[11.5px] shadow-2xs hover:shadow-xs transition flex items-center gap-1.5" title="ลงนามอนุมัติและเผยแพร่ทันที">
                  <i class="fa-solid fa-file-circle-check text-[11px]"></i>
                  <span>ลงนามอนุมัติ</span>
                </button>
              </div>
            </div>

          </div>
        `;
      });

      container.innerHTML = html;
    }

    // =======================================================
    // DIRECTOR FULL CREATION / EDIT VIEW LOGIC (เหมือนหน้า admin.php)
    // =======================================================
    const THAI_MONTHS_SHORT = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
    let currentPeriodMode = 'range';
    let selectedFullFile = null;
    let selectedFullFileDataUrl = null;
    let lastDirectorTab = 'docs';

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
        if (btnRange) btnRange.className = 'px-3 py-1.5 rounded-xl text-xs font-semibold transition border border-amber-300 bg-amber-500 text-white shadow-2xs flex items-center gap-1.5';
        if (btnSingle) btnSingle.className = 'px-3 py-1.5 rounded-xl text-xs font-medium transition border border-amber-200 bg-white text-slate-700 hover:bg-amber-50 flex items-center gap-1.5';
        if (rangeBox) rangeBox.classList.remove('hidden');
        if (singleBox) singleBox.classList.add('hidden');
      } else {
        if (btnSingle) btnSingle.className = 'px-3 py-1.5 rounded-xl text-xs font-semibold transition border border-amber-300 bg-amber-500 text-white shadow-2xs flex items-center gap-1.5';
        if (btnRange) btnRange.className = 'px-3 py-1.5 rounded-xl text-xs font-medium transition border border-amber-200 bg-white text-slate-700 hover:bg-amber-50 flex items-center gap-1.5';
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
          periodStr = startVal === endVal ? startTh : `${startTh} - ${endTh}`;
        } else if (startTh) {
          periodStr = `ตั้งแต่ ${startTh}`;
        } else if (endTh) {
          periodStr = `สิ้นสุด ${endTh}`;
        }
      } else {
        const singleVal = document.getElementById('form-period-single')?.value || '';
        const singleTh = formatThaiDateFromYMD(singleVal);
        if (singleTh) periodStr = singleTh;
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
      if (previewBadge) previewBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 text-slate-500 border border-slate-200 text-xs font-medium';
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
        if (linkRow) linkRow.classList.add('hidden');
        if (fileRow) fileRow.classList.remove('hidden');
      }
    }

    function toggleApprovalRequired(isRequired) {
      const input = document.getElementById('form-requires-approval');
      const btnYes = document.getElementById('opt-approval-yes');
      const btnNo = document.getElementById('opt-approval-no');
      const badge = document.getElementById('badge-approval-state');

      if (!input || !btnYes || !btnNo) return;

      if (isRequired) {
        input.value = 'yes';
        btnYes.className = 'px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-gradient-to-r from-amber-500 to-amber-600 text-white shadow-xs';
        btnNo.className = 'px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/80 transition flex items-center gap-2';
        if (badge) {
          badge.className = 'bg-amber-100 text-amber-900 text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-amber-300 flex items-center gap-1';
          badge.innerHTML = '<i class="fa-solid fa-clock-rotate-left text-[10px] text-amber-600"></i><span>ต้องส่งให้ ผอ.ส่วน กดอนุมัติ</span>';
        }
      } else {
        input.value = 'no';
        btnNo.className = 'px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-gradient-to-r from-sky-600 to-royal-600 text-white shadow-xs';
        btnYes.className = 'px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/80 transition flex items-center gap-2';
        if (badge) {
          badge.className = 'bg-sky-100 text-sky-900 text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-sky-300 flex items-center gap-1';
          badge.innerHTML = '<i class="fa-solid fa-bolt text-[10px] text-sky-600"></i><span>เผยแพร่ทันที (ไม่ต้องอนุมัติ)</span>';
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
      ['dir-view-docs', 'dir-view-public', 'dir-view-trash', 'dir-view-account'].forEach(viewId => {
        const el = document.getElementById(viewId);
        if (el) el.classList.add('hidden');
      });

      const createView = document.getElementById('view-create-document');
      if (createView) createView.classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      selectedFullFile = null;
      selectedFullFileDataUrl = null;
      const fileInput = document.getElementById('form-full-file-input');
      if (fileInput) fileInput.value = '';
      document.getElementById('full-drop-idle')?.classList.remove('hidden');
      document.getElementById('full-drop-selected')?.classList.add('hidden');

      if (id) {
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

        const rawDocNo = doc.doc_no || '';
        const parsedFromNo = parseLetterDateFromDocNo(rawDocNo);
        const parsedDateYMD = parsedFromNo || doc.date || parseThaiDateToYMD(doc.date_th || '');
        const cleanDocNoOnly = rawDocNo.replace(/\s*ลว\.?\s*\d{1,2}\s+[^\s\d]+\s+\d{2,4}\s*$/, '').trim();
        const docDateTh = parsedDateYMD ? formatThaiDateFromYMD(parsedDateYMD) : (doc.date_th || '');
        document.getElementById('form-full-doc-no').value = cleanDocNoOnly;
        document.getElementById('form-full-date').value = docDateTh;
        document.getElementById('form-full-date-picker').value = parsedDateYMD || '';
        updateDocNoDatePreview();

        document.getElementById('form-full-department').value = doc.department || directorCurrentDept || 'สำนักงานปลัดกระทรวงการคลัง';
        document.getElementById('form-full-urgency').value = doc.urgency || 'ปกติ';
        document.getElementById('form-full-link-url').value = doc.link_url || '';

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
            document.getElementById('form-period-start').value = parseThaiDateToYMD(parts[0]);
            document.getElementById('form-period-end').value = parseThaiDateToYMD(parts[1]);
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

        handleDocTypeChange(doc.doc_type || 'file');
        handleScopeChange(doc.display_scope || 'both');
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

        if (doc.file_name) {
          document.getElementById('full-drop-idle').classList.add('hidden');
          document.getElementById('full-drop-selected').classList.remove('hidden');
          document.getElementById('full-file-name').textContent = doc.file_name;
          document.getElementById('full-file-size').textContent = doc.file_size || '1.8 MB';
        }
        handleCategorySelection(resolvedCat.mainCategory || '', resolvedCat.subCategory || '');
      } else {
        document.getElementById('form-edit-id').value = '';
        document.getElementById('breadcrumb-current-action').textContent = 'การสร้างเอกสารดาวน์โหลด';
        document.getElementById('create-view-title').textContent = 'การสร้างเอกสารดาวน์โหลด';
        document.getElementById('create-view-subtitle').textContent = 'การจัดการการสร้างเอกสารดาวน์โหลด';

        document.getElementById('create-doc-form').reset();
        const dirDeptSelect = document.getElementById('form-full-department');
        const defaultDirDept = directorCurrentDept || 'สำนักงานปลัดกระทรวงการคลัง';
        if (dirDeptSelect) {
          const hasOpt = Array.from(dirDeptSelect.options).some(o => o.value === defaultDirDept);
          if (!hasOpt && defaultDirDept) {
            const opt = document.createElement('option');
            opt.value = defaultDirDept;
            opt.textContent = defaultDirDept;
            dirDeptSelect.appendChild(opt);
          }
          dirDeptSelect.value = defaultDirDept;
        }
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

        document.getElementById('form-full-date-picker').value = '';
        document.getElementById('form-full-date').value = '';
        const previewEl = document.getElementById('doc-date-th-preview');
        if (previewEl) previewEl.textContent = 'ระบุวันที่ลงในหนังสือ (ลว.) ไม่ใช่วันที่อัปโหลดลงระบบ';
        handleCategorySelection('');
      }
    }

    function closeCreateDocView() {
      const createView = document.getElementById('view-create-document');
      if (createView) createView.classList.add('hidden');
      switchDirectorTab(lastDirectorTab || 'docs');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    const SUB_CATEGORIES_MAP = {
      'ประกาศ/คำสั่ง': ['มติคณะรัฐมนตรี', 'ระเบียบ : กระทรวงการคลัง', 'คำสั่ง/ประกาศ/หนังสือเวียน', 'คำสั่งมอบหมายและมอบอำนาจ', 'ระเบียบ : สำนักนายกรัฐมนตรี', 'ระเบียบและข้อบังคับต่างๆ', 'ระเบียบ', 'กฎกระทรวงแบ่งส่วนราชการ พ.ศ.2551', 'ระเบียบ  : หน่วยงานอื่น', 'PDPA', 'กฎหมายไอซีที', 'รัฐธรรมนูญ พ.ศ.๒๕๕๐'],
      'แต่งตั้งคณะกรรมการ': ['แต่งตั้ง/โยกย้าย', 'เลื่อนตำแหน่ง/เงินเดือน', 'ค.ต.ป. ประจำกระทรวงการคลัง', 'ส่วนตรวจสอบภายในระดับกระทรวง', 'การบรรจุ แต่งตั้ง', 'แต่งตั้งคณะกรรมการ'],
      'ฝึกอบรม/สัมมนา': ['หลักสูตรฝึกอบรมทั่วไป', 'ภาพอบรม/สัมมนา/เอกสารประกอบ', 'ฝึกอบรมด้าน ICT', 'ระเบียบและข้อบังคับต่างๆ', 'หลักสูตรฝึกอบรม/ทุน สพร.', 'ฝึกอบรม/สัมมนา', 'ปาฐกถาผู้บริหารระดับสูง'],
      'หนังสือเวียนทั่วไป': ['ทั่วไป', 'แถลงข่าว', 'ข่าวการประชุมคณะรัฐมนตรี', 'แบบฟอร์มสหกรณ์ออมทรัพย์กระทรวงการคลัง', 'แบบรายงานผลการประเมินตนเอง', 'หนังสือเวียน', 'แบบฟอร์ม', 'ข่าวเศรษฐกิจประจำวัน', 'สมุดโทรศัพท์']
    };
    window.SUB_CATEGORIES_MAP = SUB_CATEGORIES_MAP;

    function handleCategorySelection(category, selectedSubCat = '') {
      const catBothSpan = document.getElementById('scope-target-cat-both');
      const catOnlySpan = document.getElementById('scope-target-cat-only');
      const catDisplay = category ? `"${category}"` : 'หมวดหมู่ที่เลือก';
      if (catBothSpan) catBothSpan.textContent = catDisplay;
      if (catOnlySpan) catOnlySpan.textContent = catDisplay;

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
        label.innerHTML = `<span>เลขที่หนังสือเวียน</span>`;
        input.placeholder = 'ระบุเลขที่หนังสือเวียน';
        hint.textContent = 'ตัวอย่าง กค 0306/ว 1420';
      }
      if (typeof window.vayupakUpdateCategoryDestinationHint === 'function') window.vayupakUpdateCategoryDestinationHint();
    }

    function handleFullFileSelect(e) {
      const file = e.target.files && e.target.files[0];
      if (file) {
        selectedFullFile = file;
        document.getElementById('full-drop-idle').classList.add('hidden');
        document.getElementById('full-drop-selected').classList.remove('hidden');
        document.getElementById('full-file-name').textContent = file.name;
        document.getElementById('full-file-size').textContent = `${(file.size / (1024 * 1024)).toFixed(1)} MB`;

        const reader = new FileReader();
        reader.onload = function(evt) {
          selectedFullFileDataUrl = evt.target.result;
        };
        reader.readAsDataURL(file);

        const titleInput = document.getElementById('form-full-title');
        if (titleInput && !titleInput.value.trim()) {
          titleInput.value = file.name.replace(/\.[^/.]+$/, "");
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
      if (!title && selectedFullFile) {
        title = selectedFullFile.name.replace(/\.[^/.]+$/, "");
      }
      if (!title) {
        alert('กรุณาระบุชื่อเอกสาร');
        document.getElementById('form-full-title').focus();
        return;
      }

      const editId = document.getElementById('form-edit-id').value.trim();
      const docTypeSelect = document.getElementById('form-full-doc-type');
      const docType = docTypeSelect ? docTypeSelect.value : 'file';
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
      const docDateTh = (document.getElementById('form-full-date')?.value || '').trim() || (docDateYmd ? formatThaiDateFromYMD(docDateYmd) : '');
      const department = document.getElementById('form-full-department').value;
      const urgency = document.getElementById('form-full-urgency').value;
      const requiresApproval = document.getElementById('form-requires-approval')?.value === 'yes';
      const approvalStatus = requiresApproval ? 'pending' : 'approved';
      const publishStartRaw = (document.getElementById('form-full-publish-start')?.value || '').trim();
      const publishStartIso = publishStartRaw ? new Date(publishStartRaw).toISOString() : null;
      const isFutureScheduled = Boolean(publishStartIso && new Date(publishStartIso).getTime() > Date.now());
      const isPublished = requiresApproval
        ? false
        : (isFutureScheduled ? true : document.getElementById('form-full-is-published').checked);
      const isPinned = document.getElementById('form-full-is-pinned').checked;
      const publishVayupak = Boolean(document.getElementById('form-full-publish-vayupak')?.checked);
      const fileName = docType === 'link' ? (title + ' (ลิงก์)') : (selectedFullFile ? selectedFullFile.name : (docNo ? 'ว_' + docNo.replace(/[^a-zA-Z0-9ก-๙]/g, '_') + '.pdf' : 'เอกสาร.pdf'));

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
          link_url: linkUrl,
          display_scope: displayScope,
          period: period || null,
          doc_date: docDateYmd || null,
          date_th: docDateTh || null,
          period_start: periodStart || null,
          period_end: periodEnd || null,
          period_mode: periodMode,
          requires_approval: requiresApproval,
          approval_status: approvalStatus,
          is_published: isPublished,
          is_pinned: isPinned,
          publish_vayupak: publishVayupak,
          publish_start: publishStartIso,
          filename: fileName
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
            headers: {
              Authorization: `Bearer ${token}`
            },
            body: fd
          });
          const json = await res.json();
          if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถสร้างเอกสารได้');
          selectedFullFile = null;
          selectedFullFileDataUrl = null;
          const mapped = window.vayupakMapApiDoc(json.data);
          documents.unshift(mapped);
          showToast(
            requiresApproval && isFutureScheduled
              ? 'ส่งเข้าคิวพิจารณาแล้ว — เมื่ออนุมัติระบบจะขึ้นหน้าเว็บตามเวลาที่กำหนด'
              : (requiresApproval
                  ? 'บันทึกข้อมูลและส่งเข้าคิวพิจารณาอนุมัติเรียบร้อยแล้ว'
                  : (isFutureScheduled
                      ? 'ตั้งเวลาขึ้นหน้าเว็บแล้ว (สถานะปิดอยู่ และจะเผยแพร่อัตโนมัติเมื่อถึงเวลา)'
                      : 'สร้างเอกสารดาวน์โหลดสำเร็จเรียบร้อยแล้ว'))
          );
        }

        updateCounts();
        renderPendingCards();
        applyFilters();
        renderPublicDocsTable();
        closeCreateDocView();
      } catch (err) {
        alert(err.message || 'เกิดข้อผิดพลาดในการบันทึกเอกสาร');
      }
    }
    // Modal Handling for Director Document Editing
    let selectedDirectorNewFile = null;
    let selectedDirectorNewFileDataUrl = null;

    function openDirectorCreateModal() {
      selectedDirectorNewFile = null;
      selectedDirectorNewFileDataUrl = null;

      document.getElementById('edit-doc-id').value = '';
      document.getElementById('edit-doc-no').value = '';
      document.getElementById('edit-doc-category').value = 'หนังสือเวียนทั่วไป';
      document.getElementById('edit-doc-title').value = '';
      document.getElementById('edit-doc-department').value = directorCurrentDept || 'สำนักงานปลัดกระทรวงการคลัง';
      document.getElementById('edit-doc-urgency').value = 'ปกติ';
      document.getElementById('edit-doc-period').value = '';
      document.getElementById('edit-doc-desc').value = '';
      document.getElementById('edit-doc-director-note').value = '';

      const replaceZone = document.getElementById('director-edit-replace-zone');
      if (replaceZone) replaceZone.classList.add('hidden');
      const newFileInfo = document.getElementById('director-edit-new-file-info');
      if (newFileInfo) newFileInfo.classList.add('hidden');
      const fileInput = document.getElementById('director-edit-file-input');
      if (fileInput) fileInput.value = '';

      const typeSelect = document.getElementById('edit-doc-type');
      if (typeSelect) typeSelect.value = 'file';
      const linkInput = document.getElementById('edit-doc-link-url');
      if (linkInput) linkInput.value = '';
      toggleDirectorEditType('file');

      document.getElementById('director-edit-modal').classList.remove('hidden');
    }

    function openDirectorEditModal(id) {
      const doc = documents.find(d => d.id === id);
      if (!doc) return;
      if (window.vayupakCanEditDoc && !window.vayupakCanEditDoc(doc)) {
        showToast('แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง', 'error');
        return;
      }

      selectedDirectorNewFile = null;
      selectedDirectorNewFileDataUrl = null;

      document.getElementById('edit-doc-id').value = doc.id;
      document.getElementById('edit-doc-no').value = doc.doc_no || '';
      document.getElementById('edit-doc-category').value = doc.category || 'หนังสือเวียนทั่วไป';
      document.getElementById('edit-doc-title').value = doc.title || '';
      document.getElementById('edit-doc-department').value = doc.department || 'สำนักงานปลัดกระทรวงการคลัง';
      document.getElementById('edit-doc-urgency').value = doc.urgency || 'ปกติ';
      document.getElementById('edit-doc-period').value = doc.period || '';
      document.getElementById('edit-doc-desc').value = doc.description || '';
      document.getElementById('edit-doc-director-note').value = doc.director_note || '';

      // Reset replace zone & file input
      const replaceZone = document.getElementById('director-edit-replace-zone');
      if (replaceZone) replaceZone.classList.add('hidden');
      const newFileInfo = document.getElementById('director-edit-new-file-info');
      if (newFileInfo) newFileInfo.classList.add('hidden');
      const fileInput = document.getElementById('director-edit-file-input');
      if (fileInput) fileInput.value = '';

      // Set type & link
      const docType = doc.doc_type || 'file';
      const typeSelect = document.getElementById('edit-doc-type');
      if (typeSelect) typeSelect.value = docType;
      const linkInput = document.getElementById('edit-doc-link-url');
      if (linkInput) linkInput.value = doc.link_url || '';
      toggleDirectorEditType(docType);

      // Populate attached file info
      const fileName = doc.file_name || (doc.title ? (doc.title.substring(0, 45) + '.pdf') : 'เอกสารหนังสือเวียน.pdf');
      const fileSize = doc.file_size || '2.4 MB';
      const fileUploader = doc.created_by || 'เจ้าหน้าที่สารบรรณ';

      const fileNameEl = document.getElementById('edit-modal-file-name');
      const fileSizeEl = document.getElementById('edit-modal-file-size');
      const fileUploaderEl = document.getElementById('edit-modal-file-uploader');
      const fileIconEl = document.getElementById('edit-modal-file-icon');

      if (fileNameEl) fileNameEl.textContent = fileName;
      if (fileSizeEl) fileSizeEl.textContent = fileSize;
      if (fileUploaderEl) fileUploaderEl.textContent = `แนบโดย: ${fileUploader}`;

      if (fileIconEl) {
        if (docType === 'link') {
          fileIconEl.className = 'w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0';
          fileIconEl.innerHTML = '<i class="fa-solid fa-link"></i>';
        } else {
          fileIconEl.className = 'w-11 h-11 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center text-xl flex-shrink-0';
          fileIconEl.innerHTML = '<i class="fa-solid fa-file-pdf"></i>';
        }
      }

      // Download button
      const downloadBtn = document.getElementById('edit-modal-file-download-btn');
      if (downloadBtn) {
        if (doc.file_data_url) {
          downloadBtn.href = doc.file_data_url;
          downloadBtn.setAttribute('download', fileName);
          downloadBtn.onclick = null;
        } else if (doc.file_url && doc.file_url !== '#') {
          downloadBtn.href = doc.file_url;
          downloadBtn.setAttribute('download', fileName);
          downloadBtn.onclick = null;
        } else {
          downloadBtn.href = 'javascript:void(0);';
          downloadBtn.onclick = () => previewFromEditModal();
        }
      }

      closeReviewModal();
      document.getElementById('director-edit-modal').classList.remove('hidden');
    }

    function toggleDirectorEditType(type) {
      const linkContainer = document.getElementById('edit-doc-link-container');
      const fileSec = document.getElementById('director-edit-file-section');
      if (type === 'link') {
        if (linkContainer) linkContainer.classList.remove('hidden');
        if (fileSec) fileSec.classList.add('hidden');
      } else {
        if (linkContainer) linkContainer.classList.add('hidden');
        if (fileSec) fileSec.classList.remove('hidden');
      }
    }

    function toggleDirectorFileReplaceZone() {
      const zone = document.getElementById('director-edit-replace-zone');
      if (zone) zone.classList.toggle('hidden');
    }

    function handleDirectorFileSelect(e) {
      const file = e.target.files && e.target.files[0];
      if (file) {
        selectedDirectorNewFile = file;
        const nameEl = document.getElementById('director-edit-new-file-name');
        const sizeEl = document.getElementById('director-edit-new-file-size');
        const box = document.getElementById('director-edit-new-file-info');

        if (nameEl) nameEl.textContent = file.name;
        if (sizeEl) sizeEl.textContent = `${(file.size / (1024 * 1024)).toFixed(1)} MB (เตรียมแทนที่ไฟล์เดิมเมื่อกดบันทึก)`;
        if (box) box.classList.remove('hidden');

        const reader = new FileReader();
        reader.onload = function(evt) {
          selectedDirectorNewFileDataUrl = evt.target.result;
        };
        reader.readAsDataURL(file);
      }
    }

    function cancelDirectorFileReplace() {
      selectedDirectorNewFile = null;
      selectedDirectorNewFileDataUrl = null;
      const input = document.getElementById('director-edit-file-input');
      if (input) input.value = '';
      const box = document.getElementById('director-edit-new-file-info');
      if (box) box.classList.add('hidden');
    }

    function previewFromEditModal() {
      const id = Number(document.getElementById('edit-doc-id').value);
      closeDirectorEditModal();
      openReviewModal(id);
    }

    function closeDirectorEditModal() {
      document.getElementById('director-edit-modal').classList.add('hidden');
    }

    async function saveDirectorEdit(action = 'save') {
      const rawId = document.getElementById('edit-doc-id').value.trim();
      const title = document.getElementById('edit-doc-title').value.trim();
      const docNo = document.getElementById('edit-doc-no').value.trim();
      const category = document.getElementById('edit-doc-category').value;
      const dept = document.getElementById('edit-doc-department').value.trim();
      const urgency = document.getElementById('edit-doc-urgency').value;
      const period = document.getElementById('edit-doc-period').value.trim();
      const desc = document.getElementById('edit-doc-desc').value.trim();
      const directorNote = document.getElementById('edit-doc-director-note').value.trim();

      if (!title) {
        showToast('กรุณากรอกชื่อเรื่องเอกสาร', 'error');
        return;
      }

      const docTypeEl = document.getElementById('edit-doc-type');
      const linkUrlEl = document.getElementById('edit-doc-link-url');

      if (!rawId) {
        const docType = docTypeEl ? docTypeEl.value : 'file';
        const linkUrl = linkUrlEl ? linkUrlEl.value.trim() : '';
        try {
          const token = sessionStorage.getItem('vayupak_auth_token');
          const fd = new FormData();
          fd.append('title', title);
          fd.append('doc_no', docNo);
          fd.append('category', category);
          fd.append('department', dept);
          fd.append('urgency', urgency);
          if (period) fd.append('period', period);
          fd.append('description', desc);
          fd.append('doc_type', docType);
          fd.append('link_url', linkUrl);
          fd.append('is_published', String(action === 'approve'));
          if (selectedDirectorNewFile) {
            fd.append('file', selectedDirectorNewFile);
          }

          const res = await fetch(`${window.VAYUPAK_API_BASE}/documents`, {
            method: 'POST',
            headers: {
              Authorization: `Bearer ${token}`
            },
            body: fd
          });
          const json = await res.json();
          if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถเพิ่มเอกสารได้');
          selectedDirectorNewFile = null;
          selectedDirectorNewFileDataUrl = null;
          const mapped = window.vayupakMapApiDoc(json.data);
          documents.unshift(mapped);
          closeDirectorEditModal();
          updateCounts();
          renderPendingCards();
          renderApprovalTable();
          renderPublicDocsTable();
          showToast('เพิ่มเอกสารใหม่เรียบร้อยแล้ว');
        } catch (err) {
          showToast(err.message || 'ไม่สามารถเพิ่มเอกสารได้', 'error');
        }
        return;
      }

      const id = Number(rawId);
      const idx = documents.findIndex(d => d.id === id);
      if (idx === -1) return;

      const docType = docTypeEl ? docTypeEl.value : (documents[idx].doc_type || 'file');
      const linkUrl = linkUrlEl ? linkUrlEl.value.trim() : (documents[idx].link_url || '');

      try {
        if (selectedDirectorNewFile) {
          const token = sessionStorage.getItem('vayupak_auth_token');
          const fd = new FormData();
          fd.append('title', title);
          fd.append('doc_no', docNo);
          fd.append('category', category);
          fd.append('department', dept);
          fd.append('urgency', urgency);
          fd.append('period', period || '');
          fd.append('description', desc);
          fd.append('doc_type', docType);
          fd.append('link_url', linkUrl);
          fd.append('file', selectedDirectorNewFile);
          const res = await fetch(`${window.VAYUPAK_API_BASE}/documents/${id}`, {
            method: 'PUT',
            headers: { Authorization: `Bearer ${token}` },
            body: fd
          });
          const json = await res.json().catch(() => ({}));
          if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถบันทึกการแก้ไขได้');
          if (json.data) {
            documents[idx] = { ...documents[idx], ...window.vayupakMapApiDoc(json.data) };
          }
          selectedDirectorNewFile = null;
          selectedDirectorNewFileDataUrl = null;
        } else {
          await window.vayupakUpdateDocApi(id, {
            title,
            doc_no: docNo,
            category,
            department: dept,
            urgency,
            period: period || null,
            description: desc,
            doc_type: docType,
            link_url: linkUrl
          });
        }
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกการแก้ไขได้', 'error');
        return;
      }

      if (!title) {
        alert('กรุณากรอกชื่อเอกสารให้ครบถ้วน');
        return;
      }

      documents[idx].title = title;
      documents[idx].doc_no = docNo;
      documents[idx].category = category;
      documents[idx].category_label = category;
      documents[idx].department = dept || documents[idx].department;
      documents[idx].urgency = urgency;
      documents[idx].period = period;
      documents[idx].description = desc;
      documents[idx].director_note = directorNote;
      documents[idx].doc_type = docType;
      documents[idx].link_url = linkUrl;

      // If new file chosen to replace old file
      if (selectedDirectorNewFile && selectedDirectorNewFileDataUrl) {
        documents[idx].file_name = selectedDirectorNewFile.name;
        documents[idx].file_size = `${(selectedDirectorNewFile.size / (1024 * 1024)).toFixed(1)} MB`;
        documents[idx].file_data_url = selectedDirectorNewFileDataUrl;
        documents[idx].file_url = selectedDirectorNewFileDataUrl;
      }

      const now = new Date();
      const thaiMonths = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
      const timeStr = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')} น.`;
      const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543} เวลา ${timeStr}`;

      if (action === 'return' || action === 'revision') {
        // บันทึกและส่งกลับไปแก้ไข
        const revMsg = directorNote || 'ผอ. ได้แก้ไขข้อมูลเบื้องต้นและส่งกลับให้เจ้าหน้าที่ตรวจสอบปรับปรุงเพิ่มเติม';
        try {
          await window.vayupakUpdateDocApi(id, { is_published: false, approval_status: 'revision', director_note: revMsg });
        } catch (err) {
          showToast(err.message || 'ไม่สามารถบันทึกการส่งกลับแก้ไขได้', 'error');
          return;
        }
        documents[idx].approval_status = 'revision';
        documents[idx].rejected_at = dateStr;
        documents[idx].rejected_by = 'ผอ.ส่วน';
        documents[idx].director_note = revMsg;
        documents[idx].is_published = false;
      } else if (action === true || action === 'approve') {
        // กรณีอนุมัติ
        try {
          await window.vayupakUpdateDocApi(id, { is_published: true, approval_status: 'approved', director_note: directorNote || 'ลงนามอนุมัติและเผยแพร่หนังสือเวียน' });
        } catch (err) {
          showToast(err.message || 'ไม่สามารถบันทึกการอนุมัติได้', 'error');
          return;
        }
        documents[idx].approval_status = 'approved';
        documents[idx].approved_at = dateStr;
        documents[idx].approved_by = 'ผอ.ส่วน';
        documents[idx].director_note = directorNote || '';
        documents[idx].is_published = true;
      }

      syncToPublicDocs(documents[idx]);
      saveApprovalData();
      updateCounts();
      renderPendingCards();
      renderApprovalTable();
      renderPublicDocsTable();
      addDirectorAuditLog(
        action === 'return' || action === 'revision' ? 'ส่งกลับแก้ไข' : (action === true || action === 'approve' ? 'อนุมัติเอกสาร' : 'แก้ไขเอกสาร'),
        `${title || '-'} (${docNo || '-'})`
      );
      closeDirectorEditModal();
      if (action === 'return' || action === 'revision' || action === true || action === 'approve') {
        if (typeof closeReviewModal === 'function') closeReviewModal();
      }

      if (action === 'return' || action === 'revision') {
        showToast(`บันทึกข้อมูลและส่งกลับหนังสือ "${docNo}" ให้เจ้าหน้าที่แก้ไขเรียบร้อยแล้ว`);
      } else if (action === true || action === 'approve') {
        showToast(`บันทึกการแก้ไขและลงนามอนุมัติ "${docNo}" เรียบร้อยแล้ว`);
      } else {
        showToast(`บันทึกการแก้ไขข้อมูลหนังสือ "${docNo}" เรียบร้อยแล้ว`);
      }
    }

    function saveApprovalData() {
      try {
        localStorage.setItem('vayupak_director_docs', JSON.stringify(documents));
      } catch (e) {
        console.warn('Storage failed:', e);
      }
    }

    function updateCounts() {
      const deptDocs = documents.filter(isDocInDirectorDept);
      const pendingCount = deptDocs.filter(d => d.approval_status === 'pending').length;
      const approvedCount = deptDocs.filter(d => d.approval_status === 'approved').length;
      const revisionCount = deptDocs.filter(d => d.approval_status === 'revision').length;

      const statPending = document.getElementById('stat-pending');
      const statApproved = document.getElementById('stat-approved');
      const statRevision = document.getElementById('stat-revision');
      const badgePending = document.getElementById('badge-count-pending');
      const badgeApproved = document.getElementById('badge-count-approved');
      const badgeRevision = document.getElementById('badge-count-revision');
      const navPendingBadge = document.getElementById('nav-pending-badge');
      const urgentPendingCount = document.getElementById('urgent-pending-count');

      if (statPending) statPending.textContent = pendingCount;
      if (urgentPendingCount) urgentPendingCount.textContent = pendingCount;
      if (navPendingBadge) navPendingBadge.textContent = pendingCount;
      if (statApproved) statApproved.textContent = approvedCount;
      if (statRevision) statRevision.textContent = revisionCount;
      if (badgePending) badgePending.textContent = pendingCount;
      if (badgeApproved) badgeApproved.textContent = approvedCount;
      if (badgeRevision) badgeRevision.textContent = revisionCount;

      try {
        const publicDocs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
        const navCount = document.getElementById('nav-public-count');
        if (navCount) navCount.textContent = publicDocs.length;
      } catch(e) {}
    }

    function setApprovalFilter(status) {
      // หน้าประวัติไม่แสดงรายการ pending เพราะแสดงในกรอบรออนุมัติด้านบนเท่านั้น
      if (!['approved', 'revision', 'all'].includes(status)) status = 'approved';
      currentFilter = status;
      ['approved', 'revision', 'all'].forEach(s => {
        const btn = document.getElementById(`tab-status-${s}`);
        if (btn) {
          if (s === status) {
            btn.className = 'px-3.5 py-1.5 rounded-lg bg-white text-royal-900 font-bold shadow-2xs transition flex items-center gap-1.5';
          } else {
            btn.className = 'px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-royal-900 transition flex items-center gap-1.5';
          }
        }
      });
      renderApprovalTable();
    }

    function handleSearch(val) {
      currentSearch = val.trim().toLowerCase();
      renderApprovalTable();
    }

    function applyFilters() {
      currentUrgency = document.getElementById('filter-urgency').value;
      renderApprovalTable();
    }

    function getFilteredApprovalDocs() {
      return documents.filter(doc => {
        // บังคับแสดงเฉพาะเอกสารและประวัติของเจ้าหน้าที่ในสำนัก/ส่วนงานของ ผอ. เท่านั้น
        if (!isDocInDirectorDept(doc)) {
          return false;
        }

        // เอกสาร pending แสดงเฉพาะในกรอบรออนุมัติด้านบน ไม่แสดงซ้ำในประวัติ
        if (doc.approval_status === 'pending') return false;

        // Status filter
        if (currentFilter !== 'all' && doc.approval_status !== currentFilter) {
          return false;
        }
        // Urgency filter
        if (currentUrgency !== 'all' && doc.urgency !== currentUrgency) {
          return false;
        }
        // Search query
        if (currentSearch) {
          const matchTitle = (doc.title || '').toLowerCase().includes(currentSearch);
          const matchNo = (doc.doc_no || '').toLowerCase().includes(currentSearch);
          if (!matchTitle && !matchNo) return false;
        }
        return true;
      });
    }

    function renderApprovalTable() {
      const filtered = getFilteredApprovalDocs();
      const tbody = document.getElementById('approval-table-body');
      const emptyState = document.getElementById('table-empty-state');
      const summaryText = document.getElementById('table-summary-text');
      const deptTotalDocs = documents.filter(d => isDocInDirectorDept(d) && d.approval_status !== 'pending').length;

      summaryText.textContent = `แสดง ${filtered.length} รายการ (เฉพาะส่วนงาน: ${directorCurrentDept})`;

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        emptyState.classList.remove('hidden');
        const emptyDesc = document.getElementById('table-empty-desc');
        if (emptyDesc) {
          emptyDesc.textContent = `ไม่มีประวัติเอกสารในสถานะนี้ของส่วนงาน ${directorCurrentDept}`;
        }
        return;
      }
      emptyState.classList.add('hidden');

      let html = '';
      filtered.forEach((doc, idx) => {
        // Urgency Badge
        let urgencyBadge = '';
        if (doc.urgency === 'ด่วนที่สุด') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 border border-rose-200 animate-pulse"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> ด่วนที่สุด</span>`;
        } else if (doc.urgency === 'ด่วนมาก') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">ด่วนมาก</span>`;
        } else if (doc.urgency === 'ด่วน') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">ด่วน</span>`;
        } else {
          urgencyBadge = `<span class="text-[10px] text-slate-500 font-medium px-2 py-0.5 rounded-md bg-slate-100">ปกติ</span>`;
        }

        // Status Badge
        let statusBadge = '';
        if (doc.approval_status === 'pending') {
          statusBadge = `<span class="inline-flex items-center gap-1 text-[10.5px] px-2.5 py-1 rounded-full bg-amber-50 text-amber-900 border border-amber-300 font-bold"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> รอพิจารณา</span>`;
        } else if (doc.approval_status === 'approved') {
          statusBadge = doc.has_future_schedule && doc.publish_start_th
            ? `<span class="inline-flex items-center gap-1 text-[10.5px] px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-800 border border-indigo-300 font-bold" title="อนุมัติแล้ว รอขึ้นหน้าเว็บอัตโนมัติตามเวลา"><i class="fa-regular fa-clock text-[10px] text-indigo-600"></i> อนุมัติแล้ว • รอขึ้น ${escapeHtml(doc.publish_start_th)}</span>`
            : `<span class="inline-flex items-center gap-1 text-[10.5px] px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-300 font-bold"><i class="fa-solid fa-circle-check text-[10px] text-emerald-600"></i> อนุมัติแล้ว</span>`;
        } else {
          statusBadge = `<span class="inline-flex items-center gap-1 text-[10.5px] px-2.5 py-1 rounded-full bg-rose-50 text-rose-800 border border-rose-300 font-bold"><i class="fa-solid fa-rotate-left text-[10px] text-rose-500"></i> ส่งกลับแก้ไข</span>`;
        }

        html += `
          <tr class="hover:bg-slate-50/80 transition">
            <td class="py-3.5 px-3 text-center text-slate-400 font-mono text-[11px]">${idx + 1}</td>
            
            <!-- Doc Title & Info -->
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-2 mb-1 flex-wrap">
                <span class="font-mono font-bold text-royal-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200 text-[11px]">
                  ${escapeHtml(doc.doc_no_display || doc.doc_no)}
                </span>
                <span class="text-slate-400 text-[10px]">ส่งเมื่อ: ${escapeHtml(doc.date_th || doc.date)}</span>
              </div>
              <div class="font-bold text-slate-900 hover:text-royal-700 text-xs sm:text-sm font-doc line-clamp-2 cursor-pointer leading-snug" onclick="openReviewModal(${doc.id})">
                ${escapeHtml(doc.title)}
              </div>
              ${doc.period ? `
                <div class="mt-1">
                  <span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded bg-amber-50 text-amber-900 border border-amber-200 font-medium">
                    <i class="fa-regular fa-calendar-days text-amber-600"></i>
                    <span>กำหนดการ: ${escapeHtml(doc.period)}</span>
                  </span>
                </div>
              ` : ''}
              ${doc.director_note ? `
                <div class="mt-1.5 p-1.5 rounded-lg bg-amber-50/60 border border-amber-200/80 text-[10.5px] text-amber-950 flex items-start gap-1.5">
                  <i class="fa-solid fa-comment-dots text-amber-600 mt-0.5"></i>
                  <span><strong>ความเห็น ผอ.:</strong> ${escapeHtml(doc.director_note)}</span>
                </div>
              ` : ''}
            </td>

            <!-- Department & Sender -->
            <td class="py-3.5 px-3">
              <div class="font-semibold text-slate-800 text-xs">${escapeHtml(doc.department)}</div>
              <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1">
                <i class="fa-solid fa-user-pen text-[9px]"></i>
                <span>${escapeHtml(doc.created_by || 'เจ้าหน้าที่')}</span>
              </div>
            </td>

            <!-- Category -->
            <td class="py-3.5 px-3">
              <span class="inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-md bg-sky-50 text-royal-800 border border-sky-200">
                ${escapeHtml(doc.category)}
              </span>
            </td>

            <!-- Urgency -->
            <td class="py-3.5 px-3 text-center whitespace-nowrap">
              ${urgencyBadge}
            </td>

            <!-- Status -->
            <td class="py-3.5 px-3 text-center whitespace-nowrap">
              ${statusBadge}
            </td>

            <!-- Action Buttons for Director -->
            <td class="py-3.5 px-4 text-center whitespace-nowrap">
              <div class="flex items-center justify-center gap-1.5">
                
                <!-- Director Edit Button -->
                <button onclick="openDirectorEditModal(${doc.id})" class="px-2.5 py-1.5 bg-white hover:bg-sky-50 text-royal-700 border border-sky-300 rounded-xl font-bold text-xs transition flex items-center gap-1 shadow-2xs" title="ผอ. เข้าไปแก้ไขข้อมูลเอกสาร">
                  <i class="fa-solid fa-pen-to-square text-sky-600"></i>
                  <span>แก้ไข</span>
                </button>

                <!-- Review Button -->
                <button onclick="openReviewModal(${doc.id})" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl font-medium text-xs transition flex items-center gap-1 shadow-2xs" title="เปิดตรวจรายละเอียด">
                  <i class="fa-regular fa-eye text-slate-500"></i>
                  <span>ตรวจเอกสาร</span>
                </button>

                ${doc.approval_status === 'pending' ? `
                  <!-- Quick Approve Button -->
                  <button onclick="quickApprove(${doc.id})" class="px-3 py-1.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-xl font-semibold text-xs transition flex items-center gap-1 shadow-2xs" title="ลงนามอนุมัติทันที">
                    <i class="fa-solid fa-check"></i>
                    <span>อนุมัติ</span>
                  </button>

                  <!-- Quick Reject / Revision Button -->
                  <button onclick="openReviewModal(${doc.id})" class="px-2.5 py-1.5 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 rounded-xl font-medium text-xs transition" title="ส่งกลับให้แก้ไข">
                    <i class="fa-solid fa-arrow-rotate-left"></i>
                  </button>
                ` : `
                  <!-- Re-examine Button -->
                  <span class="text-[10px] text-slate-400 italic">พิจารณาแล้ว</span>
                `}

              </div>
            </td>

          </tr>
        `;
      });

      tbody.innerHTML = html;
    }

    // Modal Handling
    function openReviewModal(id) {
      const doc = documents.find(d => d.id === id);
      if (!doc) return;

      currentReviewDocId = id;

      const reviewEditBtn = document.querySelector('button[onclick="openDirectorEditModal(currentReviewDocId)"]');
      if (reviewEditBtn) {
        const canEdit = window.vayupakCanEditDoc ? window.vayupakCanEditDoc(doc) : false;
        reviewEditBtn.classList.toggle('hidden', !canEdit);
      }

      document.getElementById('modal-doc-no').textContent = doc.doc_no || 'ไม่ระบุเลขที่';
      document.getElementById('modal-title').textContent = doc.title || '';
      document.getElementById('modal-desc').textContent = doc.description || 'ไม่มีรายละเอียดเพิ่มเติม';
      document.getElementById('modal-dept').textContent = doc.department || 'สำนักงานปลัดกระทรวงการคลัง';
      document.getElementById('modal-date').textContent = doc.date_th || doc.date || '';
      document.getElementById('modal-category-badge').textContent = doc.category || 'ทั่วไป';

      // Status badge
      const statusBadge = document.getElementById('modal-status-badge');
      if (doc.approval_status === 'pending') {
        statusBadge.textContent = 'รอพิจารณาอนุมัติ';
        statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/40';
      } else if (doc.approval_status === 'approved') {
        statusBadge.textContent = 'อนุมัติเรียบร้อยแล้ว';
        statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/40';
      } else {
        statusBadge.textContent = 'ส่งกลับแก้ไข';
        statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-400/40';
      }

      // Urgency
      const urgencyBadge = document.getElementById('modal-urgency-badge');
      urgencyBadge.className = `px-2.5 py-1 rounded-lg text-xs font-semibold ${
        doc.urgency === 'ด่วนที่สุด' ? 'bg-rose-100 text-rose-700' : 
        doc.urgency === 'ด่วนมาก' ? 'bg-amber-100 text-amber-800' :
        doc.urgency === 'ด่วน' ? 'bg-yellow-100 text-yellow-800' : 'bg-slate-100 text-slate-700'
      }`;
      urgencyBadge.textContent = doc.urgency || 'ปกติ';

      // Period
      const periodBadge = document.getElementById('modal-period-badge');
      const periodText = document.getElementById('modal-period-text');
      if (doc.period) {
        periodText.textContent = doc.period;
        periodBadge.classList.remove('hidden');
      } else {
        periodBadge.classList.add('hidden');
      }

      // File / Link / Document Preview Handling
      const fileNameEl = document.getElementById('modal-file-name');
      const fileSizeEl = document.getElementById('modal-file-size');
      const fileTypeBadge = document.getElementById('modal-file-type-badge');
      const fileIconEl = document.getElementById('modal-file-icon');
      const creatorEl = document.getElementById('modal-creator-info');
      const downloadBtn = document.getElementById('modal-file-download-btn');

      const iframeWrapper = document.getElementById('modal-preview-iframe-wrapper');
      const iframe = document.getElementById('modal-preview-iframe');
      const officialPaper = document.getElementById('modal-preview-paper');
      const linkCard = document.getElementById('modal-preview-link-card');

      creatorEl.textContent = `จัดทำและส่งเรื่องโดย: ${doc.created_by || 'เจ้าหน้าที่สารบรรณ'}`;
      fileNameEl.textContent = doc.file_name || (doc.doc_type === 'link' ? (doc.title + ' (ลิงก์ภายนอก)') : 'เอกสารหนังสือเวียน.pdf');
      fileSizeEl.textContent = doc.file_size || (doc.doc_type === 'link' ? 'ลิงก์ภายนอก' : '2.4 MB');

      if (doc.doc_type === 'link') {
        if (fileTypeBadge) {
          fileTypeBadge.textContent = 'ลิงก์ภายนอก';
          fileTypeBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300';
        }
        fileIconEl.className = 'w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl shadow-xs border border-emerald-200 flex-shrink-0';
        fileIconEl.innerHTML = '<i class="fa-solid fa-link"></i>';

        iframeWrapper.classList.add('hidden');
        officialPaper.classList.add('hidden');
        linkCard.classList.remove('hidden');

        document.getElementById('modal-preview-link-url').textContent = doc.link_url || 'https://mof.go.th';
        document.getElementById('modal-preview-link-btn').href = doc.link_url || '#';
        if (downloadBtn) downloadBtn.classList.add('hidden');
      } else if (doc.file_data_url || (doc.id && doc.doc_type !== 'link')) {
        // Real PDF from user upload or backend API
        const apiBase = window.VAYUPAK_API_BASE || '/api';
        const inlineUrl = doc.file_data_url || window.vayupakDocFileUrl(doc.id, true);
        const downloadUrl = doc.file_data_url || window.vayupakDocFileUrl(doc.id, false);

        if (fileTypeBadge) {
          fileTypeBadge.textContent = doc.file_data_url ? 'ไฟล์แนบ PDF/DOC' : 'ไฟล์เอกสาร PDF จริง';
          fileTypeBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300';
        }
        fileIconEl.className = 'w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl shadow-xs border border-rose-200 flex-shrink-0';
        fileIconEl.innerHTML = '<i class="fa-solid fa-file-pdf"></i>';

        officialPaper.classList.add('hidden');
        linkCard.classList.add('hidden');
        iframeWrapper.classList.remove('hidden');
        iframe.src = inlineUrl;

        if (downloadBtn) {
          downloadBtn.classList.remove('hidden');
          downloadBtn.href = downloadUrl;
          downloadBtn.setAttribute('download', doc.file_name || ((doc.doc_no ? doc.doc_no.replace(/[^a-zA-Z0-9ก-๙]/g, '_') : 'document') + '.pdf'));
        }
      } else {
        // Render official Royal Thai Government Memorandum Layout
        if (fileTypeBadge) {
          fileTypeBadge.textContent = 'ไฟล์ PDF แนบ';
          fileTypeBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300';
        }
        fileIconEl.className = 'w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl shadow-xs border border-rose-200 flex-shrink-0';
        fileIconEl.innerHTML = '<i class="fa-solid fa-file-pdf"></i>';

        iframeWrapper.classList.add('hidden');
        linkCard.classList.add('hidden');
        officialPaper.classList.remove('hidden');

        document.getElementById('paper-dept').textContent = (doc.department || 'สำนักงานปลัดกระทรวงการคลัง') + ' • กลุ่มงานสารบรรณ โทร. 0 2126 5800 ต่อ 1102';
        document.getElementById('paper-doc-no').textContent = doc.doc_no || 'ไม่ระบุเลขที่';
        document.getElementById('paper-date').textContent = doc.date_th || doc.date || '10 พ.ย. 2569';
        document.getElementById('paper-title').textContent = doc.title || '';
        document.getElementById('paper-desc').textContent = doc.description || 'ด้วยสำนักงานปลัดกระทรวงการคลัง ได้จัดทำหนังสือเวียนฉบับนี้เพื่อกำหนดแนวทางปฏิบัติราชการและแจ้งเวียนสาระสำคัญให้ส่วนราชการและหน่วยงานในสังกัดทราบและถือปฏิบัติตามขั้นตอนอย่างเคร่งครัด';

        const paperPeriodBox = document.getElementById('paper-period-container');
        if (doc.period) {
          paperPeriodBox.classList.remove('hidden');
          document.getElementById('paper-period-val').textContent = doc.period;
        } else {
          paperPeriodBox.classList.add('hidden');
        }

        const watermark = document.getElementById('paper-watermark');
        if (doc.approval_status === 'approved') {
          watermark.innerHTML = '<span class="text-4xl sm:text-5xl font-black border-4 sm:border-8 border-emerald-600 text-emerald-600 px-6 py-3 rounded-2xl">อนุมัติแล้ว</span>';
        } else {
          watermark.innerHTML = '<span class="text-4xl sm:text-5xl font-black border-4 sm:border-8 border-amber-600 text-amber-600 px-6 py-3 rounded-2xl">รอการลงนาม</span>';
        }

        if (downloadBtn) {
          downloadBtn.classList.remove('hidden');
          downloadBtn.href = doc.file_url || 'assets/data/sample.pdf';
          downloadBtn.setAttribute('download', (doc.file_name || (doc.doc_no ? doc.doc_no.replace(/[^a-zA-Z0-9ก-๙]/g, '_') : 'document') + '.pdf'));
        }
      }

      // Director note
      document.getElementById('modal-director-note').value = doc.director_note || '';

      document.getElementById('review-modal').classList.remove('hidden');
    }

    function closeReviewModal() {
      document.getElementById('review-modal').classList.add('hidden');
      currentReviewDocId = null;
    }

    function confirmApproveDoc() {
      if (!currentReviewDocId) return;
      const note = document.getElementById('modal-director-note').value.trim();
      approveDocument(currentReviewDocId, note || 'ตรวจสอบความถูกต้องเรียบร้อยแล้ว ลงนามอนุมัติและเผยแพร่');
      closeReviewModal();
    }

    function confirmRejectDoc() {
      if (!currentReviewDocId) return;
      const note = document.getElementById('modal-director-note').value.trim();
      if (!note) {
        alert('กรุณาระบุข้อเสนอแนะหรือเหตุผลในการส่งกลับแก้ไขในช่องข้อคิดเห็น เพื่อให้เจ้าหน้าที่ทราบจุดที่ต้องปรับปรุง');
        document.getElementById('modal-director-note').focus();
        return;
      }
      rejectDocument(currentReviewDocId, note);
      closeReviewModal();
    }

    function quickApprove(id) {
      const target = documents.find(d => d.id === id);
      const msg = (target && target.has_future_schedule && target.publish_start_th)
        ? `ยืนยันการลงนามอนุมัติหนังสือเวียนฉบับนี้หรือไม่?\n(ระบบจะนำขึ้นหน้าเว็บอัตโนมัติในวันที่ ${target.publish_start_th})`
        : 'ยืนยันการลงนามอนุมัติและเผยแพร่หนังสือเวียนฉบับนี้ทันทีหรือไม่?';
      if (confirm(msg)) {
        approveDocument(id, 'ลงนามอนุมัติและเผยแพร่หนังสือเวียน');
      }
    }

    async function approveDocument(id, note) {
      const idx = documents.findIndex(d => d.id === id);
      if (idx === -1) return;

      let updatedDoc = null;
      try {
        updatedDoc = await window.vayupakUpdateDocApi(id, { is_published: true, approval_status: 'approved', director_note: note || 'ลงนามอนุมัติและเผยแพร่หนังสือเวียน' });
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกการอนุมัติได้', 'error');
        return;
      }

      const now = new Date();
      const thaiMonths = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
      const timeStr = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')} น.`;
      const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543} เวลา ${timeStr}`;

      if (updatedDoc) {
        documents[idx] = { ...documents[idx], ...updatedDoc };
      }
      documents[idx].approval_status = 'approved';
      documents[idx].approved_at = dateStr;
      documents[idx].approved_by = 'ผอ.ส่วน';
      documents[idx].director_note = note || '';
      documents[idx].is_published = true;

      syncToPublicDocs(documents[idx]);

      saveApprovalData();
      updateCounts();
      renderPendingCards();
      renderApprovalTable();
      renderPublicDocsTable();
      addDirectorAuditLog('อนุมัติเอกสาร', `${documents[idx].title || '-'} (${documents[idx].doc_no || '-'})`);
      const schedMsg = (documents[idx].has_future_schedule && documents[idx].publish_start_th)
        ? `ลงนามอนุมัติแล้ว — ระบบจะนำขึ้นหน้าเว็บอัตโนมัติเวลา ${documents[idx].publish_start_th}`
        : `ลงนามอนุมัติหนังสือ "${documents[idx].doc_no}" สำเร็จแล้ว`;
      showToast(schedMsg);
    }

    async function rejectDocument(id, note) {
      const idx = documents.findIndex(d => d.id === id);
      if (idx === -1) return;

      try {
        await window.vayupakUpdateDocApi(id, { is_published: false, approval_status: 'revision', director_note: note });
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกการส่งกลับแก้ไขได้', 'error');
        return;
      }

      const now = new Date();
      const thaiMonths = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
      const timeStr = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')} น.`;
      const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543} เวลา ${timeStr}`;

      documents[idx].approval_status = 'revision';
      documents[idx].rejected_at = dateStr;
      documents[idx].rejected_by = 'ผอ.ส่วน';
      documents[idx].director_note = note;
      documents[idx].is_published = false;

      saveApprovalData();
      updateCounts();
      renderPendingCards();
      renderApprovalTable();
      renderPublicDocsTable();
      addDirectorAuditLog('ส่งกลับแก้ไข', `${documents[idx].title || '-'} (${documents[idx].doc_no || '-'})`);
      showToast(`ส่งกลับหนังสือ "${documents[idx].doc_no}" ให้เจ้าหน้าที่แก้ไขเรียบร้อยแล้ว`);
    }

    function syncToPublicDocs(doc) {
      try {
        let publicDocs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
        const pIdx = publicDocs.findIndex(d => d.id === doc.id);
        if (pIdx !== -1) {
          publicDocs[pIdx] = {
            ...publicDocs[pIdx],
            title: doc.title,
            doc_no: doc.doc_no,
            category: doc.category,
            department: doc.department,
            urgency: doc.urgency,
            doc_type: doc.doc_type || 'file',
            link_url: doc.link_url || '',
            file_name: doc.file_name || publicDocs[pIdx].file_name,
            file_size: doc.file_size || publicDocs[pIdx].file_size,
            file_data_url: doc.file_data_url || publicDocs[pIdx].file_data_url,
            file_url: doc.file_url || publicDocs[pIdx].file_url,
            period: doc.period,
            description: doc.description,
            is_published: doc.is_published,
            approval_status: doc.approval_status,
            director_note: doc.director_note
          };
        } else {
          publicDocs.unshift({
            ...doc,
            views: 1,
            downloads: 0
          });
        }
        localStorage.setItem('vayupak_admin_docs', JSON.stringify(publicDocs));
      } catch (e) {
        console.warn('Sync failed:', e);
      }
    }

    function escapeHtml(str) {
      if (!str) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function showToast(msg) {
      const toast = document.getElementById('toast');
      const text = document.getElementById('toast-msg');
      if (toast && text) {
        text.textContent = msg;
        toast.classList.remove('hidden');
        setTimeout(() => {
          toast.classList.add('hidden');
        }, 3200);
      }
    }

    // Init on page load
    document.addEventListener('DOMContentLoaded', () => {
      loadDirAccountProfile();
      initApprovalData();
      setTimeout(() => {
        if (typeof renderPendingCards === 'function') renderPendingCards();
      }, 800);
    });

    window.addEventListener('vayupak:auth-ready', (e) => {
      const u = e?.detail;
      loadDirAccountProfile();
      const nextDept = u && u.department ? String(u.department).trim() : (u && u.role === 'superadmin' ? 'สำนักบริหารทรัพยากรบุคคล' : '');
      if (nextDept !== String(directorCurrentDept || '').trim()) {
        initApprovalData(false);
      } else if (typeof renderPendingCards === 'function') {
        renderPendingCards();
      }
    });

    // =======================================================
    // DIRECTOR TAB SWITCHING & PUBLIC REPOSITORY
    // =======================================================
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

    function selectDirectorMenu(tabName) {
      switchDirectorTab(tabName);
      if (window.innerWidth < 1024) {
        closeSidebarDrawer();
      }
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeSidebarDrawer();
    });

    let pubSearch = '';
    let pubCategory = 'all';
    let pubDept = 'all';
    let pubPage = 1;
    const PUB_DOC_LIMIT = 20;
    let pubTotalItems = 0;
    let pubTotalPages = 1;
    let pubDocsCache = [];

    function switchDirectorTab(tabName) {
      lastDirectorTab = tabName;
      const createView = document.getElementById('view-create-document');
      if (createView) createView.classList.add('hidden');
      const tabs = { 'docs': 'dir-view-docs', 'public': 'dir-view-public', 'structure': 'dir-view-structure', 'trash': 'dir-view-trash', 'account': 'dir-view-account' };
      const btns = { 'docs': 'dir-tab-docs', 'public': 'dir-tab-public', 'structure': 'dir-tab-structure', 'trash': 'dir-tab-trash', 'account': 'dir-tab-account' };
      const menus = { 'docs': 'dir-menu-docs', 'public': 'dir-menu-public', 'structure': 'dir-menu-structure', 'trash': 'dir-menu-trash', 'account': 'dir-menu-account' };

      Object.entries(tabs).forEach(([key, viewId]) => {
        const view = document.getElementById(viewId);
        const btn = document.getElementById(btns[key]);
        const menuItem = document.getElementById(menus[key]);

        if (view) {
          if (key === tabName) {
            view.classList.remove('hidden');
          } else {
            view.classList.add('hidden');
          }
        }

        if (btn) {
          if (key === tabName) {
            btn.classList.add('border-amber-500', 'text-amber-800', 'bg-amber-50/50', 'font-semibold');
            btn.classList.remove('border-transparent', 'text-slate-500', 'font-medium');
          } else {
            btn.classList.remove('border-amber-500', 'text-amber-800', 'bg-amber-50/50', 'font-semibold');
            btn.classList.add('border-transparent', 'text-slate-500', 'font-medium');
          }
        }

        if (menuItem) {
          if (key === tabName) {
            menuItem.classList.add('active');
            menuItem.classList.remove('text-slate-700');
          } else {
            menuItem.classList.remove('active');
            menuItem.classList.add('text-slate-700');
          }
        }
      });

      if (tabName === 'public') {
        renderPublicDocsView();
      } else if (tabName === 'structure') {
        loadStructureData();
      } else if (tabName === 'trash') {
        renderDirTrashDocs();
      } else if (tabName === 'account') {
        loadDirAccountProfile();
        renderDirActivityHistory();
      }
    }

    function handlePublicDocsSearch(val) {
      pubSearch = (val || '').trim();
      pubPage = 1;
      renderPublicDocsTable();
    }

    function applyPublicDocsFilters() {
      const catEl = document.getElementById('pub-category-filter');
      const deptEl = document.getElementById('pub-dept-filter');
      const vayupakEl = document.getElementById('pub-vayupak-filter');
      if (catEl) pubCategory = catEl.value;
      if (deptEl) pubDept = deptEl.value;
      window.pubVayupakFilter = vayupakEl ? vayupakEl.value : 'all';
      pubPage = 1;
      renderPublicDocsTable();
    }

    async function changePubDocPage(page) {
      if (page < 1 || page > pubTotalPages || page === pubPage) return;
      pubPage = page;
      await renderPublicDocsTable();
      const tableEl = document.getElementById('pub-docs-table-body')?.closest('table');
      if (tableEl) tableEl.scrollIntoView({ behavior: 'instant', block: 'start' });
    }

    function renderPublicDocsView() {
      renderPublicDocsTable();
    }

    async function renderPublicDocsTable() {
      const tbody = document.getElementById('pub-docs-table-body');
      const emptyBox = document.getElementById('pub-docs-empty');
      const summaryText = document.getElementById('pub-table-summary');
      const paginationBox = document.getElementById('pub-docs-pagination');

      if (!tbody) return;
      if (summaryText) summaryText.textContent = 'กำลังโหลดเอกสารจากฐานข้อมูล...';

      const params = new URLSearchParams({
        page: String(pubPage),
        limit: String(PUB_DOC_LIMIT)
      });
      if (pubSearch) params.set('search', pubSearch);
      if (pubCategory && pubCategory !== 'all') params.set('category', pubCategory);
      if (pubDept && pubDept !== 'all') params.set('department', pubDept);
      if (window.pubVayupakFilter === 'true' || window.pubVayupakFilter === 'false') {
        params.set('vayupak_only', window.pubVayupakFilter);
      }

      let filtered = [];
      let serverStats = null;
      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/documents?${params}`, {
          headers: window.vayupakAuthHeaders()
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const json = await res.json();
        serverStats = json.stats || null;
        pubDocsCache = (json.data || []).map(doc => {
          const mapped = window.vayupakMapApiDoc(doc);
          return {
            ...mapped,
            approval_status: isValidApprovalStatus(mapped.approval_status) ? mapped.approval_status : inferApprovalStatus(mapped)
          };
        });
        pubTotalItems = json.pagination?.total_items ?? pubDocsCache.length;
        pubTotalPages = Math.max(1, json.pagination?.total_pages || 1);
        pubPage = json.pagination?.current_page || pubPage;
        filtered = pubDocsCache;

        // Keep shared documents cache updated for modal/edit/toggle actions on any page
        pubDocsCache.forEach(d => {
          const existingIdx = documents.findIndex(x => String(x.id) === String(d.id));
          if (existingIdx === -1) documents.push(d);
          else documents[existingIdx] = { ...documents[existingIdx], ...d };
        });
      } catch (err) {
        console.error('renderPublicDocsTable fetch error:', err);
        filtered = [];
        pubTotalItems = 0;
        pubTotalPages = 1;
      }

      const pubVayupakEl = document.getElementById('pub-vayupak-filter');
      if (pubVayupakEl && serverStats && typeof serverStats.vayupak_all === 'number') {
        const optAll = pubVayupakEl.querySelector('option[value="all"]');
        const optTrue = pubVayupakEl.querySelector('option[value="true"]');
        const optFalse = pubVayupakEl.querySelector('option[value="false"]');
        if (optAll) optAll.textContent = `ช่องทาง: ทั้งหมด (${serverStats.vayupak_all.toLocaleString()})`;
        if (optTrue) optTrue.textContent = `เผยแพร่บน vayupak.net ด้วย (${(serverStats.vayupak_on || 0).toLocaleString()})`;
        if (optFalse) optFalse.textContent = `เฉพาะหน้า สป.กค. เท่านั้น (${(serverStats.vayupak_off || 0).toLocaleString()})`;
      }

      const navCount = document.getElementById('nav-public-count');
      if (navCount && pubCategory === 'all' && pubDept === 'all' && !pubSearch && (!window.pubVayupakFilter || window.pubVayupakFilter === 'all')) {
        navCount.textContent = pubTotalItems.toLocaleString();
      }

      const statTotal = document.getElementById('pub-stat-total');
      const statOrders = document.getElementById('pub-stat-orders');
      const statTrainings = document.getElementById('pub-stat-trainings');
      const statGeneral = document.getElementById('pub-stat-general');

      if (statTotal) statTotal.textContent = pubTotalItems.toLocaleString();
      if (statOrders) statOrders.textContent = (serverStats ? serverStats.orders : filtered.filter(d => d.category === 'ประกาศ/คำสั่ง').length).toLocaleString();
      if (statTrainings) statTrainings.textContent = (serverStats ? serverStats.trainings : filtered.filter(d => d.category === 'ฝึกอบรม/สัมมนา').length).toLocaleString();
      if (statGeneral) statGeneral.textContent = (serverStats ? serverStats.general : filtered.filter(d => d.category !== 'ประกาศ/คำสั่ง' && d.category !== 'ฝึกอบรม/สัมมนา').length).toLocaleString();

      const startRow = pubTotalItems > 0 ? ((pubPage - 1) * PUB_DOC_LIMIT) + 1 : 0;
      const endRow = pubTotalItems > 0 ? Math.min(pubPage * PUB_DOC_LIMIT, pubTotalItems) : 0;
      if (summaryText) {
        summaryText.textContent = `แสดง ${startRow.toLocaleString()}–${endRow.toLocaleString()} จากทั้งหมด ${pubTotalItems.toLocaleString()} เรื่อง`;
      }

      if (paginationBox) {
        if (pubTotalPages <= 1) {
          paginationBox.innerHTML = `<span class="text-slate-500">ทั้งหมด ${pubTotalItems.toLocaleString()} รายการ</span>`;
        } else {
          paginationBox.innerHTML = `
            <span class="text-slate-500">หน้า <strong>${pubPage.toLocaleString()}</strong> / ${pubTotalPages.toLocaleString()} (ทั้งหมด ${pubTotalItems.toLocaleString()} รายการ)</span>
            <div class="flex items-center gap-1.5">
              <button type="button" onclick="changePubDocPage(1)" ${pubPage <= 1 ? 'disabled' : ''} class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed">หน้าแรก</button>
              <button type="button" onclick="changePubDocPage(${pubPage - 1})" ${pubPage <= 1 ? 'disabled' : ''} class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed">ก่อนหน้า</button>
              <button type="button" onclick="changePubDocPage(${pubPage + 1})" ${pubPage >= pubTotalPages ? 'disabled' : ''} class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed">ถัดไป</button>
              <button type="button" onclick="changePubDocPage(${pubTotalPages})" ${pubPage >= pubTotalPages ? 'disabled' : ''} class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed">หน้าสุดท้าย</button>
            </div>
          `;
        }
      }

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        if (emptyBox) emptyBox.classList.remove('hidden');
        return;
      }
      if (emptyBox) emptyBox.classList.add('hidden');

      let html = '';
      filtered.forEach((doc, idx) => {
        const rowNumber = startRow + idx;
        const docNo = doc.doc_no || doc.doc_number || '-';
        const docDate = doc.date_th || doc.date || '-';
        const isLink = doc.doc_type === 'link';
        const isPublished = doc.is_published !== false;
        const isScheduled = !!doc.is_scheduled;
        const isLive = doc.is_live !== undefined ? !!doc.is_live : (isPublished && !isScheduled);
        const isPinned = !!doc.is_pinned;
        const canEdit = window.vayupakCanEditDoc ? window.vayupakCanEditDoc(doc) : false;
        const fileTargetUrl = isLink ? (doc.link_url || '#') : window.vayupakDocFileUrl(doc.id, false);

        const rowCls = !isPublished
          ? 'bg-slate-200/75 hover:bg-slate-200 text-slate-500 transition'
          : (isScheduled ? 'bg-indigo-50/40 hover:bg-indigo-50/70 transition text-slate-700' : 'hover:bg-sky-50/40 transition text-slate-700');

        html += `
          <tr class="${rowCls}">
            <!-- # -->
            <td class="py-3 px-3 text-center text-slate-400 font-mono text-[11px]">${rowNumber}</td>

            <!-- ภาษา & ชนิด -->
            <td class="py-3 px-3 text-center">
              <div class="inline-flex flex-col items-center gap-1">
                <span class="text-xs font-bold text-slate-500">TH</span>
                ${isLink ? `
                  <span class="text-[10px] bg-emerald-50 text-emerald-700 font-bold px-1.5 py-0.5 rounded border border-emerald-200 inline-flex items-center gap-0.5"><i class="fa-solid fa-link text-[9px]"></i> ลิงก์</span>
                ` : `
                  <span class="text-[10px] bg-rose-50 text-rose-600 font-bold px-1.5 py-0.5 rounded border border-rose-200 inline-flex items-center gap-0.5"><i class="fa-solid fa-file-pdf text-[9px]"></i> PDF</span>
                `}
              </div>
            </td>

            <!-- ชื่อไฟล์ / ชื่อเอกสาร -->
            <td class="py-3 px-4 max-w-md">
              <div class="flex items-center gap-2 mb-1 flex-wrap">
                <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded-md bg-royal-50 text-royal-700 border border-royal-200">
                  ${escapeHtml(docNo)}
                </span>
                ${doc.urgency && doc.urgency !== 'ปกติ' ? `
                  <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full ${doc.urgency === 'ด่วนที่สุด' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800'}">
                    ${escapeHtml(doc.urgency)}
                  </span>
                ` : ''}
                ${doc.publish_vayupak ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200" title="เอกสารนี้เผยแพร่บนหน้าหนังสือเวียน (vayupak.net) ด้วย">
                    <i class="fa-solid fa-globe text-[9px]"></i>
                    <span>vayupak.net</span>
                  </span>
                ` : ''}
                ${isScheduled ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800 border border-indigo-300" title="เอกสารนี้ยังไม่ขึ้นหน้าเว็บ เห็นเฉพาะผู้อัปโหลดจนกว่าจะถึงเวลา">
                    <i class="fa-regular fa-clock text-[9px]"></i>
                    <span>ตั้งเวลาขึ้นเว็บ: ${escapeHtml(doc.publish_start_th)} (เห็นเฉพาะผู้อัปโหลด)</span>
                  </span>
                ` : ''}
                ${!isPublished ? `
                  <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 border border-slate-300">
                    <i class="fa-solid fa-eye-slash text-[9px]"></i>
                    <span>ยังไม่โชว์ในเว็บ (ฉบับร่าง • เห็นเฉพาะผู้อัปโหลด)</span>
                  </span>
                ` : ''}
              </div>

              <a href="#" onclick="openReviewModal(${doc.id}); return false;" class="text-xs sm:text-sm font-semibold ${isPublished ? 'text-slate-900 hover:text-royal-700' : 'text-slate-600'} transition font-doc line-clamp-2 leading-snug">
                ${escapeHtml(doc.title || '-')}
              </a>

              ${doc.period ? `
                <div class="mt-1.5">
                  <span class="inline-flex items-center gap-1.5 text-[11px] px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-300 font-medium">
                    <i class="fa-regular fa-calendar-days text-amber-600 text-[11px]"></i>
                    <span>กำหนดการ/ระยะเวลากิจกรรม: <strong>${escapeHtml(doc.period)}</strong></span>
                  </span>
                </div>
              ` : ''}

              <div class="text-[11px] text-slate-400 mt-1.5 flex items-center gap-3 flex-wrap">
                ${isLink ? `
                  <a href="${escapeHtml(doc.link_url || '#')}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 hover:underline font-mono truncate max-w-xs flex items-center gap-1">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-emerald-500"></i>
                    <span>${escapeHtml(doc.link_url || 'https://...')}</span>
                  </a>
                ` : `
                  <span class="text-slate-500 font-mono"><i class="fa-solid fa-paperclip text-[10px] mr-1 text-slate-400"></i>${escapeHtml(doc.file_name || 'เอกสาร.pdf')} (${escapeHtml(doc.file_size || 'PDF')})</span>
                `}
                <span class="text-slate-400">• ID: ${doc.id}</span>
              </div>
            </td>

            <!-- ชื่อหมวดหมู่ & ขอบเขตการแสดงผล -->
            <td class="py-3 px-3 whitespace-nowrap">
              <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-lg border text-royal-700 bg-sky-50 border-sky-200">
                ${escapeHtml(doc.category || 'ทั่วไป')}
              </span>
              <div class="mt-1">
                <span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-md bg-sky-50 text-royal-700 border border-sky-200 font-medium">
                  <i class="fa-solid fa-layer-group text-royal-600 text-[9px]"></i>
                  <span>หน้าทั้งหมด + หมวด</span>
                </span>
              </div>
            </td>

            <!-- ปักหมุด Toggle -->
            <td class="py-3 px-3 text-center">
              <label class="inline-flex items-center ${canEdit ? 'cursor-pointer' : 'cursor-not-allowed opacity-50'}" title="${canEdit ? 'สลับสถานะปักหมุด' : 'แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง'}">
                <input type="checkbox" ${canEdit ? `onchange="toggleDirDocPin(${doc.id}, this.checked)"` : 'disabled'} ${isPinned ? 'checked' : ''} class="sr-only peer">
                <div class="w-9 h-5 bg-slate-300 peer-checked:bg-emerald-500 rounded-full transition relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-4 shadow-2xs"></div>
              </label>
            </td>

            <!-- สถานะ Toggle -->
            <td class="py-3 px-3 text-center">
              <label class="inline-flex items-center ${canEdit ? 'cursor-pointer' : 'cursor-not-allowed opacity-50'}" title="${canEdit ? 'เปิด/ปิด การแสดงผลบนเว็บไซต์' : 'แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง'}">
                <input type="checkbox" ${canEdit ? `onchange="toggleDirDocPublish(${doc.id}, this.checked)"` : 'disabled'} ${isLive ? 'checked' : ''} class="sr-only peer">
                <div class="w-9 h-5 bg-slate-300 peer-checked:bg-emerald-500 rounded-full transition relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-4 shadow-2xs"></div>
              </label>
            </td>

            <!-- vayupak.net Toggle -->
            <td class="py-3 px-3 text-center">
              <label class="inline-flex items-center ${canEdit ? 'cursor-pointer' : 'cursor-not-allowed opacity-50'}" title="${canEdit ? 'เปิด/ปิด การเผยแพร่บนหน้าหนังสือเวียน (vayupak.net)' : 'แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง'}">
                <input type="checkbox" ${canEdit ? `onchange="toggleDirDocVayupak(${doc.id}, this.checked)"` : 'disabled'} ${doc.publish_vayupak ? 'checked' : ''} class="sr-only peer">
                <div class="w-9 h-5 bg-slate-300 peer-checked:bg-emerald-500 rounded-full transition relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-4 shadow-2xs"></div>
              </label>
            </td>

            <!-- วันที่สร้าง -->
            <td class="py-3 px-3 text-[11px] text-slate-600 whitespace-nowrap">
              ${escapeHtml(docDate)}
            </td>

            <!-- สร้างโดย -->
            <td class="py-3 px-3 text-[11px] text-slate-600 whitespace-nowrap">
              <span class="font-medium text-slate-700">${escapeHtml(doc.created_by || '-')}</span>
            </td>

            <!-- วันที่แก้ไข -->
            <td class="py-3 px-3 text-[11px] text-slate-500 whitespace-nowrap">
              ${escapeHtml(doc.updated_at || '-')}
            </td>

            <!-- จัดการ -->
            <td class="py-3 px-3 text-center">
              <div class="flex items-center justify-center gap-1.5">
                ${canEdit ? `
                  <button type="button" onclick="openDirectorEditModal(${doc.id})" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไข">
                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                  </button>
                ` : `
                  <button type="button" disabled class="w-7 h-7 rounded-lg bg-slate-100 text-slate-300 flex items-center justify-center cursor-not-allowed" title="แก้ไขได้เฉพาะเอกสารในส่วนงานของท่านหรือที่ท่านเพิ่มเอง">
                    <i class="fa-solid fa-lock text-[10px]"></i>
                  </button>
                `}
                <a href="${escapeHtml(fileTargetUrl)}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" title="ดูเอกสาร / ดาวน์โหลด">
                  <i class="fa-solid fa-file-pdf text-xs text-rose-600"></i>
                </a>
                ${canEdit ? `
                  <button type="button" onclick="deleteDirPublicDoc(${doc.id})" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบเอกสาร">
                    <i class="fa-regular fa-trash-can text-xs"></i>
                  </button>
                ` : ''}
              </div>
            </td>
          </tr>
        `;
      });

      tbody.innerHTML = html;
    }

    async function deleteDirPublicDoc(id) {
      const doc = documents.find(d => String(d.id) === String(id))
        || (Array.isArray(pubDocsCache) ? pubDocsCache.find(d => String(d.id) === String(id)) : null);
      if (!doc || !window.vayupakCanEditDoc(doc)) {
        showToast('ไม่มีสิทธิ์ลบเอกสารนอกส่วนงานของท่าน', 'error');
        return;
      }
      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการลบเอกสารดาวน์โหลด',
        messageHtml: `ยืนยันว่าจะลบเอกสารเลขที่ <strong>${escapeHtml(doc.doc_no || doc.doc_number || '-')}</strong>: <br><span class="text-slate-700 italic">"${escapeHtml(doc.title || '-')}"</span> ใช่หรือไม่?`,
        confirmText: 'ยืนยันการลบ'
      });
      if (!confirmed) return;
      try {
        await window.vayupakDeleteDocApi(id);
        documents = documents.filter(d => String(d.id) !== String(id));
        if (Array.isArray(pubDocsCache)) {
          pubDocsCache = pubDocsCache.filter(d => String(d.id) !== String(id));
        }
        updateCounts();
        renderPublicDocsTable();
        renderDirTrashDocs();
        addDirectorAuditLog('ลบเอกสาร', `${doc.title || '-'} (${doc.doc_no || '-'})`);
        showToast('ลบเอกสารเรียบร้อยแล้ว');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถลบเอกสารได้', 'error');
      }
    }

    async function toggleDirDocPin(id, isPinned) {
      const doc = documents.find(d => String(d.id) === String(id));
      if (!doc || !window.vayupakCanEditDoc(doc)) {
        showToast('ไม่มีสิทธิ์แก้ไขเอกสารนอกส่วนงานของท่าน', 'error');
        renderPublicDocsTable();
        return;
      }
      try {
        await window.vayupakUpdateDocApi(id, { is_pinned: isPinned });
        doc.is_pinned = isPinned;
        showToast(isPinned ? 'ปักหมุดเอกสารนี้แล้ว' : 'ยกเลิกการปักหมุดแล้ว');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกได้', 'error');
        renderPublicDocsTable();
      }
    }

    async function toggleDirDocPublish(id, isPublished) {
      const doc = documents.find(d => String(d.id) === String(id));
      if (!doc || !window.vayupakCanEditDoc(doc)) {
        showToast('ไม่มีสิทธิ์แก้ไขเอกสารนอกส่วนงานของท่าน', 'error');
        renderPublicDocsTable();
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
        renderPublicDocsTable();
        showToast(
          updateBody.publish_start === null
            ? 'เปิดการเผยแพร่เอกสารทันทีแล้ว (ยกเลิกการตั้งเวลาล่วงหน้า)'
            : (isPublished ? 'เปิดการเผยแพร่เอกสารแล้ว' : 'ปิดการแสดงผลแล้ว (ฉบับร่าง)')
        );
      } catch (err) {
        showToast(err.message || 'ไม่สามารถเปลี่ยนสถานะได้', 'error');
        renderPublicDocsTable();
      }
    }

    async function toggleDirDocVayupak(id, isVayupak) {
      const doc = documents.find(d => String(d.id) === String(id));
      if (!doc || !window.vayupakCanEditDoc(doc)) {
        showToast('ไม่มีสิทธิ์แก้ไขเอกสารนอกส่วนงานของท่าน', 'error');
        renderPublicDocsTable();
        return;
      }
      try {
        await window.vayupakUpdateDocApi(id, { publish_vayupak: isVayupak });
        doc.publish_vayupak = isVayupak;
        renderPublicDocsTable();
        showToast(isVayupak ? 'เปิดการเผยแพร่บนหน้า vayupak.net แล้ว' : 'ปิดการเผยแพร่บนหน้า vayupak.net แล้ว (แสดงเฉพาะหน้า สป.กค.)');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถเปลี่ยนสถานะ vayupak.net ได้', 'error');
        renderPublicDocsTable();
      }
    }

    // =======================================================
    // DIRECTOR ACCOUNT SETTINGS FUNCTIONS
    // =======================================================
    async function loadDirDepartmentOptions() {
      const dl = document.getElementById('dir-account-department-list');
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

    function loadDirAccountProfile() {
      loadDirDepartmentOptions();
      const authUser = window.vayupakAuthUser || (() => {
        try { return JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null'); } catch { return null; }
      })();
      const currentUser = authUser ? {
        name: authUser.name || authUser.full_name || authUser.username || 'ผอ.ส่วน',
        username: authUser.username || '',
        email: authUser.email || '',
        phone: authUser.phone || '',
        department: authUser.department || '',
        position: authUser.position || '',
        roleName: 'ผอ.สำนัก/กอง'
      } : {
        name: 'ผอ.ส่วน',
        username: '',
        email: '',
        phone: '',
        department: '',
        position: '',
        roleName: 'ผอ.สำนัก/กอง'
      };
      const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
      setVal('dir-account-fullname', currentUser.name);
      setVal('dir-account-username', currentUser.username);
      setVal('dir-account-email', currentUser.email);
      setVal('dir-account-phone', currentUser.phone);
      setVal('dir-account-department', currentUser.department);
      setVal('dir-account-position', currentUser.position);

      const avatarEl = document.getElementById('dir-account-avatar');
      const nameEl = document.getElementById('dir-account-display-name');
      const roleEl = document.getElementById('dir-account-display-role');
      const sideAvatarEl = document.getElementById('dir-sidebar-avatar');
      const sideNameEl = document.getElementById('dir-sidebar-name');
      const sideRoleEl = document.getElementById('dir-sidebar-role');
      const initialChar = (currentUser.name || 'ผ').charAt(0).toUpperCase();
      const roleText = currentUser.department ? `${currentUser.roleName} • ${currentUser.department}` : currentUser.roleName;
      if (avatarEl) avatarEl.textContent = initialChar;
      if (nameEl) nameEl.textContent = currentUser.name || '-';
      if (roleEl) roleEl.textContent = roleText;
      if (sideAvatarEl) sideAvatarEl.textContent = initialChar;
      if (sideNameEl) sideNameEl.textContent = currentUser.name || '-';
      if (sideRoleEl) sideRoleEl.textContent = roleText;

      const signStampEl = document.getElementById('paper-sign-stamp-name');
      const signFullEl = document.getElementById('paper-sign-full-name');
      const signDeptEl = document.getElementById('paper-sign-dept-title');
      if (signStampEl) signStampEl.textContent = `(${currentUser.name || '-'})`;
      if (signFullEl) signFullEl.textContent = `(${currentUser.name || '-'})`;
      if (signDeptEl) signDeptEl.textContent = currentUser.position || (currentUser.department ? `ผู้อำนวยการ${currentUser.department}` : 'ผู้อำนวยการส่วนงาน');

      if (currentUser.department) {
        directorCurrentDept = currentUser.department;
        const deptNameEl = document.getElementById('director-active-dept-name');
        if (deptNameEl) deptNameEl.textContent = currentUser.department;
      } else if (authUser && authUser.role !== 'superadmin') {
        directorCurrentDept = '';
        const deptNameEl = document.getElementById('director-active-dept-name');
        if (deptNameEl) deptNameEl.textContent = 'ยังไม่ได้ระบุส่วนงาน';
      }
    }

    async function saveDirAccountProfile() {
      const phone = document.getElementById('dir-account-phone').value.trim();
      const newDept = document.getElementById('dir-account-department').value.trim();
      const position = document.getElementById('dir-account-position').value.trim();
      const statusBanner = document.getElementById('dir-account-save-status');

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/auth/me`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`
          },
          body: JSON.stringify({ phone, position, department: newDept })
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
        const fullname = (window.vayupakAuthUser && (window.vayupakAuthUser.name || window.vayupakAuthUser.username)) || 'ผอ.ส่วน';

        if (newDept) {
          directorCurrentDept = newDept;
          const deptNameEl = document.getElementById('director-active-dept-name');
          if (deptNameEl) deptNameEl.textContent = newDept;
          const titleEl = document.getElementById('history-dept-title');
          if (titleEl) titleEl.textContent = newDept;
          await initApprovalData();
        }

        addDirectorAuditLog('แก้ไขโปรไฟล์', `แก้ไขข้อมูลบัญชี ผอ.: ${fullname} (ส่วนงาน: ${newDept || '-'})`);

        const avatarEl = document.getElementById('dir-account-avatar');
        const nameEl = document.getElementById('dir-account-display-name');
        const roleEl = document.getElementById('dir-account-display-role');
        const sideAvatarEl = document.getElementById('dir-sidebar-avatar');
        const sideNameEl = document.getElementById('dir-sidebar-name');
        const sideRoleEl = document.getElementById('dir-sidebar-role');
        const initialChar = fullname.charAt(0).toUpperCase();
        const roleText = newDept ? `ผอ.สำนัก/กอง • ${newDept}` : 'ผอ.สำนัก/กอง';
        if (avatarEl) avatarEl.textContent = initialChar;
        if (nameEl) nameEl.textContent = fullname;
        if (roleEl) roleEl.textContent = roleText;
        if (sideAvatarEl) sideAvatarEl.textContent = initialChar;
        if (sideNameEl) sideNameEl.textContent = fullname;
        if (sideRoleEl) sideRoleEl.textContent = roleText;
        const signStampEl = document.getElementById('paper-sign-stamp-name');
        const signFullEl = document.getElementById('paper-sign-full-name');
        const signDeptEl = document.getElementById('paper-sign-dept-title');
        if (signStampEl) signStampEl.textContent = `(${fullname})`;
        if (signFullEl) signFullEl.textContent = `(${fullname})`;
        if (signDeptEl) signDeptEl.textContent = position || (newDept ? `ผู้อำนวยการ${newDept}` : 'ผู้อำนวยการส่วนงาน');

        if (statusBanner) {
          statusBanner.classList.remove('hidden');
          setTimeout(() => statusBanner.classList.add('hidden'), 4000);
        }
        renderDirActivityHistory();
        showToast('บันทึกข้อมูลโปรไฟล์สำเร็จแล้ว');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกข้อมูลส่วนตัวได้');
      }
    }

    function addDirectorAuditLog(action, detail) {
      if (typeof window.vayupakAddUserActivityLog === 'function') {
        window.vayupakAddUserActivityLog(action, detail);
      }
    }

    async function renderDirActivityHistory() {
      const tbody = document.getElementById('dir-activity-history-tbody');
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
        'อนุมัติ': 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'ส่งกลับแก้ไข': 'bg-rose-100 text-rose-700 border-rose-200',
        'แก้ไข': 'bg-sky-100 text-sky-700 border-sky-200',
        'ลบ': 'bg-rose-100 text-rose-700 border-rose-200',
        'กู้คืน': 'bg-amber-100 text-amber-700 border-amber-200',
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

    let dirTrashCache = [];

    async function renderDirTrashDocs() {
      const container = document.getElementById('dir-trash-list-container');
      const badge = document.getElementById('dir-trash-count-badge');
      const navBadge = document.getElementById('nav-dir-trash-badge');
      if (!container) return;

      let trash = [];
      try {
        trash = await window.vayupakFetchTrashApi();
        dirTrashCache = trash;
      } catch (err) {
        console.warn('renderDirTrashDocs error:', err.message);
        trash = [];
      }

      if (navBadge) {
        navBadge.textContent = trash.length;
        if (trash.length > 0) navBadge.classList.remove('hidden');
        else navBadge.classList.add('hidden');
      }

      if (badge) {
        if (trash.length > 0) { badge.textContent = `${trash.length} รายการ`; badge.classList.remove('hidden'); }
        else { badge.classList.add('hidden'); }
      }

      if (trash.length === 0) {
        container.innerHTML = `<div class="text-center py-10 text-slate-400">
          <i class="fa-solid fa-trash-can text-3xl mb-3 block opacity-20"></i>
          <div class="text-sm font-medium text-slate-500">ไม่มีเอกสารในถังขยะของส่วนงาน ${escapeHtml(directorCurrentDept)}</div>
          <div class="text-xs text-slate-400 mt-1">เอกสารที่ถูกลบจะปรากฏที่นี่ และสามารถกู้คืนได้ทันที</div>
        </div>`;
        return;
      }

      const items = trash.map(doc => `
        <div class="flex items-center gap-3 p-3.5 bg-rose-50/40 border border-rose-100 rounded-xl hover:border-rose-200 transition">
          <div class="w-9 h-9 rounded-lg bg-rose-100 text-rose-500 flex items-center justify-center text-sm flex-shrink-0">
            <i class="fa-solid fa-file-lines"></i>
          </div>
          <div class="flex-1 min-w-0">
            <div class="font-semibold text-slate-800 text-xs truncate font-doc">${escapeHtml(doc.title || '-')}</div>
            <div class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-2">
              <span class="font-mono">${escapeHtml(doc.doc_no || doc.doc_number || '-')}</span>
              ${doc.deleted_at ? `<span class="text-rose-500"><i class="fa-solid fa-trash-can text-[9px]"></i> ${escapeHtml(doc.deleted_at)}</span>` : ''}
            </div>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0">
            <button onclick="dirRecoverDoc('${escapeHtml(String(doc.id))}')" class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-semibold rounded-lg shadow-xs transition">
              <i class="fa-solid fa-rotate-left"></i> กู้คืน
            </button>
            <button onclick="dirPermanentDelete('${escapeHtml(String(doc.id))}')" class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-[10px] font-semibold rounded-lg shadow-xs transition">
              <i class="fa-solid fa-trash"></i> ลบถาวร
            </button>
          </div>
        </div>`).join('');
      container.innerHTML = `<div class="space-y-2.5">${items}</div>`;
    }

    async function dirRecoverDoc(id) {
      const doc = dirTrashCache.find(d => String(d.id) === String(id));
      if (!doc) return;
      try {
        const restored = await window.vayupakRestoreDocApi(id);
        if (restored) {
          documents.unshift({
            ...restored,
            approval_status: isValidApprovalStatus(restored.approval_status) ? restored.approval_status : inferApprovalStatus(restored)
          });
        }
        addDirectorAuditLog('กู้คืนเอกสาร', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'})`);
        await renderDirTrashDocs();
        renderPublicDocsTable();
        showToast(`กู้คืนเอกสาร "${doc.title || ''}" สำเร็จแล้ว`);
      } catch (err) {
        showToast(err.message || 'ไม่สามารถกู้คืนเอกสารได้', 'error');
      }
    }

    async function dirPermanentDelete(id) {
      const doc = dirTrashCache.find(d => String(d.id) === String(id));
      if (!doc) return;
      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการลบเอกสารถาวร',
        messageHtml: `ยืนยันการลบเอกสารเลขที่ <strong>${escapeHtml(doc.doc_no || doc.doc_number || '-')}</strong>: <br><span class="text-slate-700 italic">"${escapeHtml(doc.title || '')}"</span> อย่างถาวร?<br><span class="text-rose-600 font-medium">การกระทำนี้ไม่สามารถย้อนกลับได้</span>`,
        confirmText: 'ยืนยันการลบถาวร'
      });
      if (!confirmed) return;
      try {
        await window.vayupakPermanentDeleteDocApi(id);
        addDirectorAuditLog('ลบถาวร', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'})`);
        await renderDirTrashDocs();
        showToast('ลบเอกสารอย่างถาวรเรียบร้อยแล้ว');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถลบเอกสารอย่างถาวรได้', 'error');
      }
    }
  </script>

    </div><!-- /#app-content -->
  </div><!-- /#app-layout -->

</body>
</html>