<?php
// director.php - Director & Executive Approval Portal (สำหรับ ผอ. สำนัก/กอง)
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
        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-amber-500 to-amber-300 text-royal-950 flex items-center justify-center flex-shrink-0 shadow-sm text-base font-bold border border-amber-200">
          <i class="fa-solid fa-user-tie"></i>
        </div>
        <div class="min-w-0 flex-1">
          <div class="font-bold text-slate-800 text-sm font-doc leading-tight truncate">นายปริญญา ศิริวัฒน์</div>
          <div class="text-[11px] text-amber-900 font-doc truncate">ผู้อำนวยการสำนักบริหารทรัพยากรบุคคล</div>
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

        <a href="index.php" target="_blank" class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            <span class="font-doc text-[13px]">เปิดหน้าเว็บหลัก (Portal)</span>
          </div>
          <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        </a>

      </nav>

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
          <button href="admin.php" class="px-4 py-2 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow-md transition flex items-center gap-2">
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
            <span class="w-2.5 h-6 bg-sky-600 rounded-full inline-block"></span>
            <span>คลังหนังสือเวียนหน้าหลักเว็บไซต์ (เอกสารทั้งหมด)</span>
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">
            ตรวจดูรายการหนังสือเวียนทั้งหมดที่เผยแพร่บนหน้าหลักเว็บไซต์กระทรวงการคลัง ทั้งของทุกสำนักและหน่วยงาน
          </p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
          <button href="admin.php" class="px-4 py-2 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow-md transition flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>เพิ่ม</span>
          </button>
          <button onclick="renderPublicDocsView()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-2xs transition">
            <i class="fa-solid fa-rotate-right text-slate-400"></i>
            <span>รีเฟรชข้อมูล</span>
          </button>
          <a href="index.php" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-royal-700 hover:bg-royal-800 text-white text-xs font-semibold rounded-xl shadow-md transition">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>ไปที่หน้าหลักเว็บไซต์ (Portal)</span>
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
            <thead>
              <tr class="bg-slate-100/75 border-b border-slate-200 text-slate-600 font-semibold">
                <th class="py-3 px-3 text-center w-12 text-slate-400">#</th>
                <th class="py-3 px-4 min-w-[300px]">ชื่อเรื่อง / เอกสารหนังสือเวียน</th>
                <th class="py-3 px-3 min-w-[150px]">หน่วยงานเจ้าของเรื่อง</th>
                <th class="py-3 px-3 min-w-[130px]">หมวดหมู่</th>
                <th class="py-3 px-3 text-center w-24">ความเร่งด่วน</th>
                <th class="py-3 px-3 text-center w-28">สถานะหน้าเว็บ</th>
                <th class="py-3 px-4 text-center min-w-[160px]">ตรวจดูเอกสาร</th>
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
            <span class="w-2.5 h-6 bg-amber-500 rounded-full inline-block"></span>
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
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-amber-500 to-amber-300 text-white flex items-center justify-center text-3xl font-bold mx-auto shadow-md" id="dir-account-avatar">ป</div>
            <div>
              <div class="font-bold text-slate-900 text-sm font-doc" id="dir-account-display-name">นายปริญญา ศิริวัฒน์</div>
              <div class="text-xs text-slate-500 mt-0.5" id="dir-account-display-role">ผู้อำนวยการสำนักบริหารทรัพยากรบุคคล</div>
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
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ชื่อ–นามสกุล <span class="text-rose-500">*</span></label>
                <input type="text" id="dir-account-fullname" placeholder="ชื่อ นามสกุล" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ชื่อผู้ใช้งาน (Username)</label>
                <input type="text" id="dir-account-username" placeholder="username" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-600 text-xs focus:outline-none focus:border-amber-400 transition font-mono">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">อีเมล</label>
                <input type="email" id="dir-account-email" placeholder="example@mof.go.th" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">เบอร์โทรศัพท์</label>
                <input type="text" id="dir-account-phone" placeholder="0XX-XXX-XXXX" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">หน่วยงาน / กอง / สำนัก</label>
                <select id="dir-account-department" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition cursor-pointer">
                  <option value="">เลือกหน่วยงาน</option>
                  <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
                  <option value="สำนักงานปลัดกระทรวงการคลัง">สำนักงานปลัดกระทรวงการคลัง</option>
                  <option value="สำนักนโยบายการคลัง">สำนักนโยบายการคลัง</option>
                  <option value="สำนักงาน ป.ป.ช.">สำนักงาน ป.ป.ช.</option>
                  <option value="กรมธนารักษ์">กรมธนารักษ์</option>
                  <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
                </select>
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ตำแหน่ง</label>
                <input type="text" id="dir-account-position" placeholder="ตำแหน่งงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition">
              </div>
            </div>
            <button onclick="saveDirAccountProfile()" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูล
            </button>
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
                    <th class="text-left px-4 py-2.5 font-semibold text-slate-600">การกระทำ</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-slate-600">รายละเอียด</th>
                  </tr>
                </thead>
                <tbody id="dir-activity-history-tbody">
                  <tr><td colspan="3" class="text-center py-10 text-slate-400"><i class="fa-solid fa-spinner fa-spin text-xl mb-2 block"></i>กำลังโหลดประวัติ...</td></tr>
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
            <span class="w-2.5 h-6 bg-rose-600 rounded-full inline-block"></span>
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



  </main>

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
                      <span class="font-serif italic text-base text-royal-800 font-semibold">(ปริญญา ศิริวัฒน์)</span>
                    </div>
                    <div class="font-bold text-slate-900">(นายปริญญา ศิริวัฒน์)</div>
                    <div class="text-slate-600 text-xs">ผู้อำนวยการสำนักบริหารทรัพยากรบุคคล</div>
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
            <label class="block font-semibold text-slate-700 mb-1">เลขที่หนังสือ <span class="text-rose-500">*</span></label>
            <input type="text" id="edit-doc-no" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 font-mono text-xs focus:outline-none focus:border-royal-600 focus:bg-white transition">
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

    function getPendingDocs() {
      return documents.filter(d => {
        if (d.approval_status !== 'pending') return false;
        return (d.department || '').trim() === directorCurrentDept.trim();
      });
    }

    function changeDirectorActiveDept(dept) {
      directorCurrentDept = dept;
      const deptNameEl = document.getElementById('director-active-dept-name');
      if (deptNameEl) deptNameEl.textContent = dept;
      const titleEl = document.getElementById('history-dept-title');
      if (titleEl) titleEl.textContent = dept;

      updateCounts();
      renderPendingCards();
      renderApprovalTable();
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
      if (doc.rejected_at || doc.rejected_by) return 'revision';
      if (doc.approved_at || doc.is_published === true) return 'approved';
      // เอกสารเก่าที่ยังไม่มีประวัติการอนุมัติ ให้เข้าคิวรอพิจารณา
      return 'pending';
    }

    function initApprovalData() {
      try {
        const directorRaw = JSON.parse(localStorage.getItem('vayupak_director_docs') || '[]');
        const adminRaw = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');

        const directorDocs = Array.isArray(directorRaw) ? directorRaw : [];
        const adminDocs = Array.isArray(adminRaw) ? adminRaw : [];
        const merged = new Map();

        // เริ่มจากคลังเดิม เพื่อให้เอกสารที่มีอยู่แล้วไม่หายไป
        adminDocs.forEach(rawDoc => {
          if (!rawDoc || typeof rawDoc !== 'object') return;
          const doc = { ...rawDoc };
          if (!isValidApprovalStatus(doc.approval_status)) {
            doc.approval_status = inferApprovalStatus(doc);
          }
          merged.set(getDocumentKey(doc), doc);
        });

        // ข้อมูลจากหน้าผู้อำนวยการมีความสำคัญกว่า แต่ไม่ทับสถานะเดิม
        // หากรายการจากหน้าผู้อำนวยการไม่มี approval_status ที่ถูกต้อง
        directorDocs.forEach(rawDoc => {
          if (!rawDoc || typeof rawDoc !== 'object') return;
          const doc = { ...rawDoc };
          const key = getDocumentKey(doc);
          const existing = merged.get(key) || {};
          const directorHasStatus = isValidApprovalStatus(doc.approval_status);
          const adminHasStatus = isValidApprovalStatus(existing.approval_status);

          const combined = { ...existing, ...doc };
          if (directorHasStatus) {
            combined.approval_status = doc.approval_status;
          } else if (adminHasStatus) {
            combined.approval_status = existing.approval_status;
          } else {
            combined.approval_status = inferApprovalStatus(combined);
          }
          merged.set(key, combined);
        });

        // ใช้ข้อมูลตัวอย่างเฉพาะกรณีที่ยังไม่มีข้อมูลจริงจากทั้งสองแหล่ง
        if (merged.size === 0) {
          DEFAULT_APPROVAL_DOCS.forEach(rawDoc => {
            const doc = { ...rawDoc };
            if (!isValidApprovalStatus(doc.approval_status)) {
              doc.approval_status = inferApprovalStatus(doc);
            }
            merged.set(getDocumentKey(doc), doc);
          });
        }

        documents = Array.from(merged.values());
        saveApprovalData();
      } catch (e) {
        console.error('โหลดข้อมูลเอกสารไม่สำเร็จ:', e);
        documents = DEFAULT_APPROVAL_DOCS.map(doc => ({ ...doc }));
      }

      try {
        const users = JSON.parse(localStorage.getItem('vayupak_users') || '[]');
        const dirUser = users.find(u => u.role === 'director');
        if (dirUser && dirUser.department) {
          directorCurrentDept = dirUser.department;
          const deptNameEl = document.getElementById('director-active-dept-name');
          if (deptNameEl) deptNameEl.textContent = dirUser.department;
        }
      } catch(e) {}

      const titleEl = document.getElementById('history-dept-title');
      if (titleEl) titleEl.textContent = directorCurrentDept;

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
          const deptNotice = directorScope === 'dept' ? `ในส่วน "${directorCurrentDept}"` : 'ในระบบทั้งหมด';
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
                  ${escapeHtml(doc.doc_no)}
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
                <!-- 1. Edit Button -->
                <button onclick="openDirectorEditModal(${doc.id})" class="px-2.5 py-1 rounded-lg bg-white hover:bg-sky-50 text-royal-700 border border-sky-200 hover:border-royal-300 font-semibold text-[11px] transition flex items-center gap-1 shadow-2xs" title="แก้ไขข้อมูลเอกสารนี้">
                  <i class="fa-solid fa-pen-to-square text-sky-600 text-[10px]"></i>
                  <span>แก้ไข</span>
                </button>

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
    // Modal Handling for Director Document Editing
    let selectedDirectorNewFile = null;
    let selectedDirectorNewFileDataUrl = null;

    function openDirectorEditModal(id) {
      const doc = documents.find(d => d.id === id);
      if (!doc) return;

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

    function saveDirectorEdit(action = 'save') {
      const id = Number(document.getElementById('edit-doc-id').value);
      const idx = documents.findIndex(d => d.id === id);
      if (idx === -1) return;

      const title = document.getElementById('edit-doc-title').value.trim();
      const docNo = document.getElementById('edit-doc-no').value.trim();
      const category = document.getElementById('edit-doc-category').value;
      const dept = document.getElementById('edit-doc-department').value.trim();
      const urgency = document.getElementById('edit-doc-urgency').value;
      const period = document.getElementById('edit-doc-period').value.trim();
      const desc = document.getElementById('edit-doc-desc').value.trim();
      const directorNote = document.getElementById('edit-doc-director-note').value.trim();

      const docTypeEl = document.getElementById('edit-doc-type');
      const docType = docTypeEl ? docTypeEl.value : (documents[idx].doc_type || 'file');
      const linkUrlEl = document.getElementById('edit-doc-link-url');
      const linkUrl = linkUrlEl ? linkUrlEl.value.trim() : (documents[idx].link_url || '');

      if (!title || !docNo) {
        alert('กรุณากรอกเลขที่หนังสือและชื่อเอกสารให้ครบถ้วน');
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
        documents[idx].approval_status = 'revision';
        documents[idx].rejected_at = dateStr;
        documents[idx].rejected_by = 'นายปริญญา ศิริวัฒน์ (ผอ.สำนักบริหารทรัพยากรบุคคล)';
        documents[idx].director_note = directorNote || 'ผอ. ได้แก้ไขข้อมูลเบื้องต้นและส่งกลับให้เจ้าหน้าที่ตรวจสอบปรับปรุงเพิ่มเติม';
        documents[idx].is_published = false;
      } else if (action === true || action === 'approve') {
        // กรณีอนุมัติ
        documents[idx].approval_status = 'approved';
        documents[idx].approved_at = dateStr;
        documents[idx].approved_by = 'นายปริญญา ศิริวัฒน์ (ผอ.สำนักบริหารทรัพยากรบุคคล)';
        documents[idx].is_published = true;
      }

      syncToPublicDocs(documents[idx]);
      saveApprovalData();
      updateCounts();
      renderPendingCards();
      renderApprovalTable();
      closeDirectorEditModal();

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
      const deptDocs = documents.filter(d => (d.department || '').trim() === directorCurrentDept.trim());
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
        // บังคับแสดงเฉพาะเอกสารและประวัติของส่วนงานของ ผอ. เท่านั้น
        if ((doc.department || '').trim() !== directorCurrentDept.trim()) {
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
      const deptTotalDocs = documents.filter(d => (d.department || '').trim() === directorCurrentDept.trim() && d.approval_status !== 'pending').length;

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
          statusBadge = `<span class="inline-flex items-center gap-1 text-[10.5px] px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-300 font-bold"><i class="fa-solid fa-circle-check text-[10px] text-emerald-600"></i> อนุมัติแล้ว</span>`;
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
                  ${escapeHtml(doc.doc_no)}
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
      } else if (doc.file_data_url) {
        // Has actual Data URL from user upload in browser
        if (fileTypeBadge) {
          fileTypeBadge.textContent = 'ไฟล์แนบ PDF/DOC';
          fileTypeBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300';
        }
        fileIconEl.className = 'w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl shadow-xs border border-rose-200 flex-shrink-0';
        fileIconEl.innerHTML = '<i class="fa-solid fa-file-pdf"></i>';

        officialPaper.classList.add('hidden');
        linkCard.classList.add('hidden');
        iframeWrapper.classList.remove('hidden');
        iframe.src = doc.file_data_url;

        if (downloadBtn) {
          downloadBtn.classList.remove('hidden');
          downloadBtn.href = doc.file_data_url;
          downloadBtn.setAttribute('download', doc.file_name || 'document.pdf');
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
      if (confirm('ยืนยันการลงนามอนุมัติและเผยแพร่หนังสือเวียนฉบับนี้ทันทีหรือไม่?')) {
        approveDocument(id, 'ลงนามอนุมัติและเผยแพร่หนังสือเวียน');
      }
    }

    function approveDocument(id, note) {
      const idx = documents.findIndex(d => d.id === id);
      if (idx === -1) return;

      const now = new Date();
      const thaiMonths = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
      const timeStr = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')} น.`;
      const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543} เวลา ${timeStr}`;

      documents[idx].approval_status = 'approved';
      documents[idx].approved_at = dateStr;
      documents[idx].approved_by = 'นายปริญญา ศิริวัฒน์ (ผอ.สำนักบริหารทรัพยากรบุคคล)';
      documents[idx].director_note = note;
      documents[idx].is_published = true;

      // Also sync to public admin documents storage if matching id
      syncToPublicDocs(documents[idx]);

      saveApprovalData();
      updateCounts();
      renderPendingCards();
      renderApprovalTable();
      showToast(`ลงนามอนุมัติหนังสือ "${documents[idx].doc_no}" สำเร็จแล้ว`);
    }

    function rejectDocument(id, note) {
      const idx = documents.findIndex(d => d.id === id);
      if (idx === -1) return;

      const now = new Date();
      const thaiMonths = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
      const timeStr = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')} น.`;
      const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543} เวลา ${timeStr}`;

      documents[idx].approval_status = 'revision';
      documents[idx].rejected_at = dateStr;
      documents[idx].rejected_by = 'นายปริญญา ศิริวัฒน์ (ผอ.สำนักบริหารทรัพยากรบุคคล)';
      documents[idx].director_note = note;
      documents[idx].is_published = false;

      saveApprovalData();
      updateCounts();
      renderPendingCards();
      renderApprovalTable();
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
      initApprovalData();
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

    function switchDirectorTab(tabName) {
      const tabs = { 'docs': 'dir-view-docs', 'public': 'dir-view-public', 'trash': 'dir-view-trash', 'account': 'dir-view-account' };
      const btns = { 'docs': 'dir-tab-docs', 'public': 'dir-tab-public', 'trash': 'dir-tab-trash', 'account': 'dir-tab-account' };
      const menus = { 'docs': 'dir-menu-docs', 'public': 'dir-menu-public', 'trash': 'dir-menu-trash', 'account': 'dir-menu-account' };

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
      } else if (tabName === 'trash') {
        renderDirTrashDocs();
      } else if (tabName === 'account') {
        loadDirAccountProfile();
        renderDirActivityHistory();
      }
    }

    function handlePublicDocsSearch(val) {
      pubSearch = (val || '').trim().toLowerCase();
      renderPublicDocsTable();
    }

    function applyPublicDocsFilters() {
      const catEl = document.getElementById('pub-category-filter');
      const deptEl = document.getElementById('pub-dept-filter');
      if (catEl) pubCategory = catEl.value;
      if (deptEl) pubDept = deptEl.value;
      renderPublicDocsTable();
    }

    function renderPublicDocsView() {
      renderPublicDocsTable();
    }

    function renderPublicDocsTable() {
      let publicDocs = [];
      try {
        publicDocs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
      } catch(e) {
        publicDocs = [];
      }

      // Update Nav Count
      const navCount = document.getElementById('nav-public-count');
      if (navCount) navCount.textContent = publicDocs.length;

      // Update 4 Stats
      const statTotal = document.getElementById('pub-stat-total');
      const statOrders = document.getElementById('pub-stat-orders');
      const statTrainings = document.getElementById('pub-stat-trainings');
      const statGeneral = document.getElementById('pub-stat-general');

      if (statTotal) statTotal.textContent = publicDocs.length;
      if (statOrders) statOrders.textContent = publicDocs.filter(d => d.category === 'ประกาศ/คำสั่ง').length;
      if (statTrainings) statTrainings.textContent = publicDocs.filter(d => d.category === 'ฝึกอบรม/สัมมนา').length;
      if (statGeneral) statGeneral.textContent = publicDocs.filter(d => d.category !== 'ประกาศ/คำสั่ง' && d.category !== 'ฝึกอบรม/สัมมนา').length;

      // Filter docs
      const filtered = publicDocs.filter(doc => {
        if (pubCategory !== 'all' && doc.category !== pubCategory) return false;
        if (pubDept !== 'all' && (doc.department || '') !== pubDept) return false;
        if (pubSearch) {
          const matchTitle = (doc.title || '').toLowerCase().includes(pubSearch);
          const matchNo = (doc.doc_no || doc.doc_number || '').toLowerCase().includes(pubSearch);
          const matchDept = (doc.department || '').toLowerCase().includes(pubSearch);
          if (!matchTitle && !matchNo && !matchDept) return false;
        }
        return true;
      });

      const tbody = document.getElementById('pub-docs-table-body');
      const emptyBox = document.getElementById('pub-docs-empty');
      const summaryText = document.getElementById('pub-table-summary');

      if (!tbody) return;

      if (summaryText) summaryText.textContent = `แสดง ${filtered.length} รายการ (จากทั้งหมด ${publicDocs.length} เรื่อง)`;

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        if (emptyBox) emptyBox.classList.remove('hidden');
        return;
      }
      if (emptyBox) emptyBox.classList.add('hidden');

      let html = '';
      filtered.forEach((doc, idx) => {
        const docNo = doc.doc_no || doc.doc_number || '-';
        const docDate = doc.date_th || doc.date || '-';
        const isLink = doc.doc_type === 'link';
        const fileTargetUrl = isLink ? (doc.link_url || '#') : (doc.file_url || 'assets/data/sample.pdf');

        // Urgency badge
        let urgencyBadge = '<span class="text-[10px] text-slate-500 font-medium px-2 py-0.5 rounded-md bg-slate-100">ปกติ</span>';
        if (doc.urgency === 'ด่วนที่สุด') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 border border-rose-200"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> ด่วนที่สุด</span>`;
        } else if (doc.urgency === 'ด่วนมาก') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">ด่วนมาก</span>`;
        } else if (doc.urgency === 'ด่วน') {
          urgencyBadge = `<span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">ด่วน</span>`;
        }

        html += `
          <tr class="hover:bg-slate-50/80 transition">
            <td class="py-3.5 px-3 text-center text-slate-400 font-mono text-[11px]">${idx + 1}</td>
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-2 mb-1 flex-wrap">
                <span class="font-mono font-bold text-royal-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200 text-[11px]">
                  ${escapeHtml(docNo)}
                </span>
                <span class="text-slate-400 text-[10px]">เผยแพร่: ${escapeHtml(docDate)}</span>
              </div>
              <div class="font-bold text-slate-900 hover:text-royal-700 text-xs sm:text-sm font-doc line-clamp-2 cursor-pointer leading-snug" onclick="openReviewModal(${doc.id})">
                ${escapeHtml(doc.title || '-')}
              </div>
              ${doc.file_name ? `
                <div class="mt-1 flex items-center gap-2 text-[10.5px] text-slate-500">
                  <i class="fa-solid fa-paperclip text-slate-400 text-[9px]"></i>
                  <span class="truncate max-w-[240px]">${escapeHtml(doc.file_name)}</span>
                  ${doc.file_size ? `<span class="text-slate-400 text-[10px]">(${escapeHtml(doc.file_size)})</span>` : ''}
                </div>
              ` : ''}
            </td>
            <td class="py-3.5 px-3">
              <div class="font-semibold text-slate-800 text-xs">${escapeHtml(doc.department || '-')}</div>
            </td>
            <td class="py-3.5 px-3">
              <span class="inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-md bg-sky-50 text-royal-800 border border-sky-200">
                ${escapeHtml(doc.category || '-')}
              </span>
            </td>
            <td class="py-3.5 px-3 text-center whitespace-nowrap">
              ${urgencyBadge}
            </td>
            <td class="py-3.5 px-3 text-center whitespace-nowrap">
              <span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">
                <i class="fa-solid fa-circle-check text-emerald-500 text-[9px]"></i> เผยแพร่แล้ว
              </span>
            </td>
            <td class="py-3.5 px-4 text-center whitespace-nowrap">
              <div class="flex items-center justify-center gap-1.5">
                <button type="button" onclick="openReviewModal(${doc.id})" class="px-2.5 py-1.5 bg-royal-50 hover:bg-royal-100 text-royal-700 border border-royal-200 rounded-xl font-bold text-xs transition flex items-center gap-1 shadow-2xs" title="ตรวจดูเนื้อหาและไฟล์แนบ">
                  <i class="fa-solid fa-eye text-royal-600"></i>
                  <span>ตรวจดู</span>
                </button>
                <a href="${escapeHtml(fileTargetUrl)}" target="_blank" download class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition" title="ดาวน์โหลดไฟล์">
                  <i class="fa-solid fa-download text-xs"></i>
                </a>
              </div>
            </td>
          </tr>
        `;
      });

      tbody.innerHTML = html;
    }

    // =======================================================
    // DIRECTOR ACCOUNT SETTINGS FUNCTIONS
    // =======================================================
    function loadDirAccountProfile() {
      const users = JSON.parse(localStorage.getItem('vayupak_users') || '[]');
      const currentUser = users.find(u => u.role === 'director') || {
        name: 'นายปริญญา ศิริวัฒน์',
        username: 'parinya.s',
        email: 'parinya@mof.go.th',
        phone: '02-273-9100',
        department: 'สำนักบริหารทรัพยากรบุคคล',
        position: 'ผู้อำนวยการสำนักบริหารทรัพยากรบุคคล',
        roleName: 'ผอ.สำนัก/กอง'
      };
      const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
      setVal('dir-account-fullname', currentUser.name);
      setVal('dir-account-username', currentUser.username || 'director');
      setVal('dir-account-email', currentUser.email);
      setVal('dir-account-phone', currentUser.phone);
      setVal('dir-account-department', currentUser.department);
      setVal('dir-account-position', currentUser.position);

      const avatarEl = document.getElementById('dir-account-avatar');
      const nameEl = document.getElementById('dir-account-display-name');
      const roleEl = document.getElementById('dir-account-display-role');
      if (avatarEl) avatarEl.textContent = (currentUser.name || 'ผ').charAt(0).toUpperCase();
      if (nameEl) nameEl.textContent = currentUser.name || '-';
      if (roleEl) roleEl.textContent = currentUser.roleName || currentUser.position || '-';

      if (currentUser.department) {
        directorCurrentDept = currentUser.department;
        const deptNameEl = document.getElementById('director-active-dept-name');
        if (deptNameEl) deptNameEl.textContent = currentUser.department;
      }
    }

    function saveDirAccountProfile() {
      const fullname = document.getElementById('dir-account-fullname').value.trim();
      if (!fullname) { showToast('กรุณาระบุชื่อ–นามสกุล'); return; }

      const newDept = document.getElementById('dir-account-department').value;

      let users = JSON.parse(localStorage.getItem('vayupak_users') || '[]');
      const idx = users.findIndex(u => u.role === 'director');
      const updatedUser = {
        id: idx >= 0 ? users[idx].id : Date.now(),
        name: fullname,
        username: document.getElementById('dir-account-username').value.trim(),
        email: document.getElementById('dir-account-email').value.trim(),
        phone: document.getElementById('dir-account-phone').value.trim(),
        department: newDept,
        position: document.getElementById('dir-account-position').value.trim(),
        role: 'director',
        roleName: 'ผอ.สำนัก/กอง',
        status: 'active'
      };
      if (idx >= 0) users[idx] = { ...users[idx], ...updatedUser };
      else users.push(updatedUser);
      localStorage.setItem('vayupak_users', JSON.stringify(users));

      if (newDept) {
        directorCurrentDept = newDept;
        const deptNameEl = document.getElementById('director-active-dept-name');
        if (deptNameEl) deptNameEl.textContent = newDept;
        const titleEl = document.getElementById('history-dept-title');
        if (titleEl) titleEl.textContent = newDept;
        updateCounts();
        renderPendingCards();
        renderApprovalTable();
      }

      addDirectorAuditLog('แก้ไขโปรไฟล์', `แก้ไขข้อมูลบัญชี ผอ.: ${fullname}`);

      const avatarEl = document.getElementById('dir-account-avatar');
      const nameEl = document.getElementById('dir-account-display-name');
      if (avatarEl) avatarEl.textContent = fullname.charAt(0).toUpperCase();
      if (nameEl) nameEl.textContent = fullname;

      showToast('บันทึกข้อมูลโปรไฟล์สำเร็จแล้ว');
    }

    function addDirectorAuditLog(action, detail) {
      const now = new Date();
      const thaiMonths = ["ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
      const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543}`;
      let logs = JSON.parse(localStorage.getItem('vayupak_audit_logs') || '[]');
      logs.unshift({ id: Date.now(), action, detail, user: 'ผอ.', timestamp: now.toISOString(), date_th: dateStr });
      if (logs.length > 200) logs = logs.slice(0, 200);
      localStorage.setItem('vayupak_audit_logs', JSON.stringify(logs));
    }

    function renderDirActivityHistory() {
      const tbody = document.getElementById('dir-activity-history-tbody');
      if (!tbody) return;
      const logs = JSON.parse(localStorage.getItem('vayupak_audit_logs') || '[]');

      if (logs.length === 0) {
        tbody.innerHTML = `<tr><td colspan="3" class="text-center py-10 text-slate-400 text-xs">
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

    function renderDirTrashDocs() {
      const container = document.getElementById('dir-trash-list-container');
      const badge = document.getElementById('dir-trash-count-badge');
      const navBadge = document.getElementById('nav-dir-trash-badge');
      if (!container) return;

      const allTrash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      const trash = allTrash.filter(d => (d.department || '').trim() === directorCurrentDept.trim());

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

    function dirRecoverDoc(id) {
      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      const idx = trash.findIndex(d => String(d.id) === String(id));
      if (idx < 0) return;
      const doc = { ...trash[idx] };
      delete doc.deleted_at; delete doc.deleted_by;
      let docs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
      docs.unshift(doc);
      localStorage.setItem('vayupak_admin_docs', JSON.stringify(docs));
      trash.splice(idx, 1);
      localStorage.setItem('vayupak_trash_docs', JSON.stringify(trash));
      addDirectorAuditLog('กู้คืนเอกสาร', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'})`);
      renderDirTrashDocs();
      showToast(`กู้คืนเอกสาร "${doc.title || ''}" สำเร็จแล้ว`);
    }

    function dirPermanentDelete(id) {
      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      const idx = trash.findIndex(d => String(d.id) === String(id));
      if (idx < 0) return;
      const doc = trash[idx];
      if (!confirm(`ยืนยันการลบ "${doc.title || ''}" อย่างถาวร?`)) return;
      trash.splice(idx, 1);
      localStorage.setItem('vayupak_trash_docs', JSON.stringify(trash));
      addDirectorAuditLog('ลบถาวร', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'})`);
      renderDirTrashDocs();
      showToast('ลบเอกสารอย่างถาวรเรียบร้อยแล้ว');
    }
  </script>

    </div><!-- /#app-content -->
  </div><!-- /#app-layout -->

</body>
</html>