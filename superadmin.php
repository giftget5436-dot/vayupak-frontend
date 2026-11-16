<?php
// superadmin.php - ศูนย์ควบคุมระบบและการจัดการสิทธิ์ผู้ใช้งานระดับซุปเปอร์แอดมิน
// กระทรวงการคลัง (Ministry of Finance, Thailand)
?>
<!DOCTYPE html>
<html lang="th" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ระบบจัดการหนังสือเวียนสำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="assets/images/logo.svg">

  <!-- Google Fonts: Sarabun (Official Thai Government Font) & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Sarabun:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            royal: {
              50: '#f0f5ff',
              100: '#e0ecff',
              200: '#c7dcfe',
              300: '#a1c4fd',
              400: '#73a2fc',
              500: '#477ef8',
              600: '#2b5ef0',
              700: '#1e46dc',
              800: '#1d3ab3',
              900: '#1d348d',
              950: '#142157',
            },
            admin: {
              dark: '#0f172a',
              card: '#1e293b',
              sidebar: '#090d16'
            }
          },
          fontFamily: {
            sans: ['Inter', 'Sarabun', 'sans-serif'],
            doc: ['Sarabun', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <!-- Font Awesome Pro / Free Icons 6.5.1 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body {
      font-family: 'Sarabun', 'Inter', sans-serif;
    }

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
      background: #f3e8ff;
      color: #6b21a8;
      font-weight: 700;
    }
    .sidebar-nav-btn:not(.active):hover {
      background: #f8fafc;
    }

    /* Scrollbar styling */
    #app-sidebar nav::-webkit-scrollbar { width: 4px; }
    #app-sidebar nav::-webkit-scrollbar-track { background: transparent; }
    #app-sidebar nav::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
  </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-full font-doc antialiased">

  <!-- Mobile Backdrop Overlay -->
  <div id="sidebar-backdrop" onclick="closeSidebarDrawer()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-30 hidden"></div>

  <!-- ========= APP LAYOUT WRAPPER ========= -->
  <div id="app-layout">

    <!-- ===================== FIXED LEFT SIDEBAR ===================== -->
    <aside id="app-sidebar">

      <!-- Sidebar Header (User Info) -->
      <div class="px-4 py-4 border-b border-slate-100 flex items-center gap-3 bg-purple-50/60 flex-shrink-0">
        <!-- Avatar -->
        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-purple-600 to-indigo-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm text-base font-bold border border-indigo-300">
          <i class="fa-solid fa-crown text-amber-400"></i>
        </div>
        <div class="min-w-0 flex-1">
          <div class="font-bold text-slate-800 text-sm font-doc leading-tight truncate">ดร.วิทวัส พัฒนพงศ์</div>
          <div class="text-[11px] text-purple-700 font-doc truncate">ผู้ดูแลระบบสูงสุด (Super Admin)</div>
        </div>
        <!-- Mobile close button -->
        <button type="button" onclick="closeSidebarDrawer()" class="ml-auto lg:hidden w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition flex items-center justify-center flex-shrink-0">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Navigation List -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">

        <button type="button" onclick="selectSuperMenu('users')" id="super-menu-users"
          class="sidebar-nav-btn active w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-purple-700 text-base"><i class="fa-solid fa-users-gear"></i></span>
            <span class="font-doc text-[13px]">จัดการสิทธิผู้ใช้งาน</span>
          </div>
          <span id="badge-users-count" class="bg-purple-100 text-purple-800 text-[10px] px-2 py-0.5 rounded-full font-bold">8</span>
        </button>

        <button type="button" onclick="selectSuperMenu('docs')" id="super-menu-docs"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-folder-tree"></i></span>
            <span class="font-doc text-[13px]">จัดการเอกสารทั้งหมด</span>
          </div>
          <span id="badge-docs-count" class="bg-slate-100 text-slate-600 text-[10px] px-2 py-0.5 rounded-full font-bold">14</span>
        </button>

        <button type="button" onclick="selectSuperMenu('departments')" id="super-menu-departments"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-landmark"></i></span>
            <span class="font-doc text-[13px]">โครงสร้างสำนัก & หมวดหมู่</span>
          </div>
        </button>

        <button type="button" onclick="selectSuperMenu('audit')" id="super-menu-audit"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-clipboard-list"></i></span>
            <span class="font-doc text-[13px]">ประวัติความปลอดภัย (Audit)</span>
          </div>
          <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5"></span>
        </button>

        <button type="button" onclick="selectSuperMenu('recovery')" id="super-menu-recovery"
          class="sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition text-left group text-slate-700">
          <div class="flex items-center gap-3">
            <span class="w-5 flex items-center justify-center text-slate-500 text-base"><i class="fa-solid fa-trash-can-arrow-up"></i></span>
            <span class="font-doc text-[13px]">กู้คืนเอกสารระบบ (ทุกส่วน)</span>
          </div>
          <span id="badge-super-recovery-count" class="bg-rose-100 text-rose-700 text-[10px] px-2 py-0.5 rounded-full font-bold">0</span>
        </button>

        <button type="button" onclick="selectSuperMenu('account')" id="super-menu-account"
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

    </aside>
    <!-- =================== END SIDEBAR =================== -->

    <!-- ============ RIGHT: KPI STRIP & MAIN CONTENT ============ -->
    <div id="app-content">

  <!-- 1. KPI DASHBOARD STRIP (สีน้ำเงินราชการ #02449B ตาม admin.php) -->
  <div style="background-color: #02449b;" class="text-white border-b border-[#01357a] shadow-md sticky top-0 z-30">
    <div class="px-4 sm:px-6 py-4">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        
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
              จัดการบัญชีผู้ใช้งาน กำหนดสิทธิ์ระดับฟังก์ชัน ควบคุมเอกสารภาพรวมระบบ และตรวจสอบประวัติการปฏิบัติงาน (Audit Log)
            </p>
          </div>
        </div>

        <!-- 4 Super Admin KPI Cards in Contrast Solid Style -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
          
          <!-- KPI 1: Total Users -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-royal-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-users text-royal-600 text-[11px]"></i>
              <span>ผู้ใช้งานทั้งหมด</span>
            </div>
            <div id="stat-total-users" class="text-xl font-extrabold text-slate-800 mt-0.5">8</div>
            <div class="text-[10px] text-slate-500">ใช้งาน 7 • ระงับ 1</div>
          </div>

          <!-- KPI 2: Total Documents -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-emerald-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-file-invoice text-emerald-600 text-[11px]"></i>
              <span>เอกสารในระบบ</span>
            </div>
            <div id="stat-total-docs" class="text-xl font-extrabold text-emerald-600 mt-0.5">14</div>
            <div class="text-[10px] text-slate-500">ทุกสำนัก/กอง</div>
          </div>

          <!-- KPI 3: Total Roles & Depts -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-purple-900 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-sitemap text-purple-600 text-[11px]"></i>
              <span>โครงสร้าง/สิทธิ์</span>
            </div>
            <div class="text-xl font-extrabold text-purple-700 mt-0.5">6/3</div>
            <div class="text-[10px] text-slate-500">หน่วยงาน / ระดับสิทธิ์</div>
          </div>

          <!-- KPI 4: Security Events Today -->
          <div class="bg-white rounded-xl p-2.5 shadow-sm text-center min-w-[110px] border border-white/20">
            <div class="text-[11px] text-slate-600 font-semibold flex items-center justify-center gap-1.5">
              <i class="fa-solid fa-shield-check text-emerald-600 text-[11px]"></i>
              <span>สถานะระบบ</span>
            </div>
            <div class="text-xl font-extrabold text-emerald-600 mt-0.5">ปกติ</div>
            <div class="text-[10px] text-slate-500">Audit Active</div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- 3. MAIN WORKSPACE CONTAINER -->
  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 space-y-6">



    <!-- ========================================== -->
    <!-- SECTION 1: USERS & PERMISSIONS MANAGEMENT  -->
    <!-- ========================================== -->
    <section id="section-users" class="space-y-4">
      
      <!-- Toolbar & Action Bar -->
      <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-3">
        
        <!-- Search & Filter Controls -->
        <div class="flex flex-wrap items-center gap-2.5 flex-1">
          
          <!-- Search Box -->
          <div class="relative flex-1 min-w-[220px]">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" id="user-search-input" oninput="filterUsers()" placeholder="ค้นหาชื่อผู้ใช้งาน, อีเมล, สังกัด หรือบทบาท..." class="w-full pl-9 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-royal-500 focus:bg-white transition">
          </div>

          <!-- Role Filter -->
          <select id="user-role-filter" onchange="filterUsers()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-royal-500">
            <option value="all">ทุกระดับบทบาท</option>
            <option value="superadmin">ซุปเปอร์แอดมิน (Super Admin)</option>
            <option value="director">ผอ.สำนัก/ผู้อนุมัติ (Approver)</option>
            <option value="officer">เจ้าหน้าที่สารบรรณ (Editor)</option>
            <option value="viewer">ผู้ตรวจดูข้อมูล (Viewer)</option>
          </select>

          <!-- Status Filter -->
          <select id="user-status-filter" onchange="filterUsers()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-royal-500">
            <option value="all">ทุกสถานะ</option>
            <option value="active">เปิดใช้งาน (Active)</option>
            <option value="suspended">ระงับชั่วคราว (Suspended)</option>
          </select>

        </div>

        <!-- Add User Action Button -->
        <div class="flex items-center gap-2">
          <button onclick="openCreateUserModal()" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-royal-700 via-royal-600 to-indigo-600 hover:from-royal-800 hover:to-indigo-700 text-white font-semibold text-xs sm:text-sm shadow-md transition flex items-center gap-2">
            <i class="fa-solid fa-user-plus text-xs text-amber-300"></i>
            <span>เพิ่มผู้ใช้งานใหม่</span>
          </button>
        </div>

      </div>

      <!-- Users Table Card -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
              <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 font-semibold">
                <th class="py-3.5 px-4 w-12 text-center">#</th>
                <th class="py-3.5 px-4">ผู้ใช้งาน / ข้อมูลติดต่อ</th>
                <th class="py-3.5 px-4">สำนัก / กองสังกัด</th>
                <th class="py-3.5 px-4">บทบาทในระบบ</th>
                <th class="py-3.5 px-4">สิทธิ์การใช้งาน (Permissions)</th>
                <th class="py-3.5 px-4 text-center">สถานะ</th>
                <th class="py-3.5 px-4">เข้าใช้งานล่าสุด</th>
                <th class="py-3.5 px-4 text-center w-36">การจัดการ</th>
              </tr>
            </thead>
            <tbody id="user-table-body" class="divide-y divide-slate-100">
              <!-- Dynamically populated via JavaScript -->
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div id="users-empty-state" class="hidden py-12 text-center">
          <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl mb-3">
            <i class="fa-solid fa-user-slash"></i>
          </div>
          <div class="font-bold text-slate-700 text-sm">ไม่พบข้อมูลผู้ใช้งานที่ตรงกับเงื่อนไข</div>
          <p class="text-xs text-slate-400 mt-1">ลองเปลี่ยนคำค้นหาหรือตัวกรองบทบาท</p>
        </div>

        <!-- Table Footer / Summary -->
        <div class="bg-slate-50/80 border-t border-slate-200 px-4 py-3 flex items-center justify-between text-xs text-slate-500">
          <div>
            แสดงผลผู้ใช้งาน <span id="users-shown-count" class="font-bold text-slate-800">8</span> รายการ
          </div>
          <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
            <i class="fa-solid fa-shield-halved text-emerald-500"></i>
            <span>ระบบควบคุมการเข้าถึงตามบทบาท (Role-Based Access Control: RBAC)</span>
          </div>
        </div>
      </div>

    </section>

    <!-- ========================================== -->
    <!-- SECTION 2: MASTER DOCUMENTS MANAGEMENT     -->
    <!-- ========================================== -->
    <section id="section-docs" class="space-y-4 hidden">
      
      <!-- Toolbar & Action Bar -->
      <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-3">
        
        <div class="flex flex-wrap items-center gap-2.5 flex-1">
          <div class="relative flex-1 min-w-[240px]">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" id="doc-master-search" oninput="filterMasterDocs()" placeholder="ค้นหาเลขที่หนังสือ, ชื่อเอกสาร, หรือสำนัก..." class="w-full pl-9 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-royal-500 focus:bg-white transition">
          </div>

          <select id="doc-master-category-filter" onchange="filterMasterDocs()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-royal-500">
            <option value="all">ทุกหมวดหมู่เอกสาร</option>
            <option value="regulation">ระเบียบ / ข้อบังคับ</option>
            <option value="order">คำสั่งกระทรวงการคลัง</option>
            <option value="announcement">ประกาศกระทรวงการคลัง</option>
            <option value="circular">หนังสือเวียนทั่วไป</option>
          </select>

          <select id="doc-master-dept-filter" onchange="filterMasterDocs()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-royal-500">
            <option value="all">ทุกสำนัก/กอง</option>
            <option value="สำนักบริหารกลาง">สำนักบริหารกลาง</option>
            <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
            <option value="ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร">ศูนย์เทคโนโลยีสารสนเทศฯ</option>
            <option value="สำนักกฎหมาย">สำนักกฎหมาย</option>
            <option value="กองการพัสดุภาครัฐ">กองการพัสดุภาครัฐ</option>
          </select>
        </div>

        <div class="flex items-center gap-2">
          <button onclick="openCreateDocView()" class="px-4 py-2 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow-md transition flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>เพิ่ม</span>
          </button>
        </div>

      </div>

      <!-- Master Documents Table -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
              <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 font-semibold">
                <th class="py-3.5 px-4 w-12 text-center">#</th>
                <th class="py-3.5 px-4">เลขที่หนังสือ / วันที่</th>
                <th class="py-3.5 px-4">ชื่อเอกสาร / รายละเอียด</th>
                <th class="py-3.5 px-4">หมวดหมู่</th>
                <th class="py-3.5 px-4">หน่วยงานเจ้าของเรื่อง</th>
                <th class="py-3.5 px-4 text-center">ประเภท</th>
                <th class="py-3.5 px-4 text-center">สถานะ</th>
                <th class="py-3.5 px-4 text-center w-28">จัดการ</th>
              </tr>
            </thead>
            <tbody id="master-docs-tbody" class="divide-y divide-slate-100">
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>
      </div>

    </section>

    <!-- ========================================== -->
    <!-- SECTION 3: DEPARTMENTS & CATEGORIES        -->
    <!-- ========================================== -->
    <section id="section-departments" class="space-y-6 hidden">
      
      <!-- 2 Columns Grid: Left = Departments, Right = Official Categories -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Box 1: Departments Structure -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-bold text-slate-800 text-base font-doc flex items-center gap-2">
                <i class="fa-solid fa-landmark text-royal-600"></i>
                <span>โครงสร้างสำนัก / กอง ในสังกัด สป.กค.</span>
              </h3>
              <p class="text-xs text-slate-400 mt-0.5">จัดการหน่วยงานเจ้าของเรื่องในการออกหนังสือเวียน</p>
            </div>
            <button onclick="alert('ระบบเปิดให้เพิ่มโครงสร้างหน่วยงานใหม่ตามมติ ก.พ.ร.')" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition">
              <i class="fa-solid fa-plus text-[10px]"></i>
              <span>เพิ่มสำนัก/กอง</span>
            </button>
          </div>

          <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
            <div class="p-3.5 flex items-center justify-between hover:bg-slate-50 transition">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">01</div>
                <div>
                  <div class="font-semibold text-slate-800 text-xs sm:text-sm">สำนักบริหารกลาง (สบก.)</div>
                  <div class="text-[11px] text-slate-400">กลุ่มงานสารบรรณและประสานราชการ</div>
                </div>
              </div>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">เปิดใช้งาน</span>
            </div>

            <div class="p-3.5 flex items-center justify-between hover:bg-slate-50 transition">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">02</div>
                <div>
                  <div class="font-semibold text-slate-800 text-xs sm:text-sm">สำนักบริหารทรัพยากรบุคคล (สบข.)</div>
                  <div class="text-[11px] text-slate-400">กลุ่มงานพัฒนาและสรรหากำลังคน</div>
                </div>
              </div>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">เปิดใช้งาน</span>
            </div>

            <div class="p-3.5 flex items-center justify-between hover:bg-slate-50 transition">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">03</div>
                <div>
                  <div class="font-semibold text-slate-800 text-xs sm:text-sm">ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร (ศทส.)</div>
                  <div class="text-[11px] text-slate-400">กลุ่มงานพัฒนาระบบและโครงสร้างพื้นฐาน</div>
                </div>
              </div>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">เปิดใช้งาน</span>
            </div>

            <div class="p-3.5 flex items-center justify-between hover:bg-slate-50 transition">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">04</div>
                <div>
                  <div class="font-semibold text-slate-800 text-xs sm:text-sm">สำนักกฎหมาย (สกม.)</div>
                  <div class="text-[11px] text-slate-400">กลุ่มงานวินิจฉัยและข้อบังคับ</div>
                </div>
              </div>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">เปิดใช้งาน</span>
            </div>

            <div class="p-3.5 flex items-center justify-between hover:bg-slate-50 transition">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">05</div>
                <div>
                  <div class="font-semibold text-slate-800 text-xs sm:text-sm">กองการพัสดุภาครัฐ (กพภ.)</div>
                  <div class="text-[11px] text-slate-400">กลุ่มงานมาตรฐานการจัดซื้อจัดจ้าง</div>
                </div>
              </div>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">เปิดใช้งาน</span>
            </div>
          </div>
        </div>

        <!-- Box 2: Official Document Categories -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-bold text-slate-800 text-base font-doc flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-indigo-600"></i>
                <span>หมวดหมู่เอกสารหลัก 4 หมวด (Official Categories)</span>
              </h3>
              <p class="text-xs text-slate-400 mt-0.5">หมวดหมู่มาตรฐานตามระเบียบงานสารบรรณ พ.ศ. 2526</p>
            </div>
          </div>

          <div class="space-y-2.5">
            
            <div class="p-3.5 rounded-xl border border-blue-200 bg-blue-50/40 flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500 text-white flex items-center justify-center text-lg shadow-2xs">
                  <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <div>
                  <div class="font-bold text-blue-900 text-xs sm:text-sm">ระเบียบ / ข้อบังคับ</div>
                  <div class="text-[11px] text-blue-700/80">รหัสหมวด: regulation • แสดงผล 2 หน้า</div>
                </div>
              </div>
              <span class="text-xs font-semibold text-blue-700 bg-blue-100/80 px-2.5 py-1 rounded-lg">มาตรฐาน</span>
            </div>

            <div class="p-3.5 rounded-xl border border-amber-200 bg-amber-50/40 flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center text-lg shadow-2xs">
                  <i class="fa-solid fa-gavel"></i>
                </div>
                <div>
                  <div class="font-bold text-amber-900 text-xs sm:text-sm">คำสั่งกระทรวงการคลัง</div>
                  <div class="text-[11px] text-amber-700/80">รหัสหมวด: order • บังคับใช้และแต่งตั้ง</div>
                </div>
              </div>
              <span class="text-xs font-semibold text-amber-700 bg-amber-100/80 px-2.5 py-1 rounded-lg">มาตรฐาน</span>
            </div>

            <div class="p-3.5 rounded-xl border border-emerald-200 bg-emerald-50/40 flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-lg shadow-2xs">
                  <i class="fa-solid fa-bullhorn"></i>
                </div>
                <div>
                  <div class="font-bold text-emerald-900 text-xs sm:text-sm">ประกาศกระทรวงการคลัง</div>
                  <div class="text-[11px] text-emerald-700/80">รหัสหมวด: announcement • แจ้งให้ทราบทั่วไป</div>
                </div>
              </div>
              <span class="text-xs font-semibold text-emerald-700 bg-emerald-100/80 px-2.5 py-1 rounded-lg">มาตรฐาน</span>
            </div>

            <div class="p-3.5 rounded-xl border border-sky-200 bg-sky-50/40 flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-sky-500 text-white flex items-center justify-center text-lg shadow-2xs">
                  <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                  <div class="font-bold text-sky-900 text-xs sm:text-sm">หนังสือเวียนทั่วไป</div>
                  <div class="text-[11px] text-sky-700/80">รหัสหมวด: circular • หนังสือเวียนแนวทางปฏิบัติ</div>
                </div>
              </div>
              <span class="text-xs font-semibold text-sky-700 bg-sky-100/80 px-2.5 py-1 rounded-lg">มาตรฐาน</span>
            </div>

          </div>
        </div>

      </div>

    </section>

    <!-- ========================================== -->
    <!-- SECTION 4: SYSTEM AUDIT TRAIL              -->
    <!-- ========================================== -->
    <section id="section-audit" class="space-y-4 hidden">
      
      <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <div>
            <h3 class="font-bold text-slate-800 text-sm font-doc">บันทึกประวัติความปลอดภัยและการปฏิบัติงาน (Security Audit Trail)</h3>
            <p class="text-[11px] text-slate-400">เก็บบันทึกข้อมูลตามมาตรฐาน พ.ร.บ. ว่าด้วยการกระทำความผิดเกี่ยวกับคอมพิวเตอร์</p>
          </div>
        </div>

        <button onclick="exportAuditLog()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs flex items-center gap-1.5 transition">
          <i class="fa-solid fa-file-export text-slate-500"></i>
          <span>ส่งออกรายงาน (CSV)</span>
        </button>
      </div>

      <!-- Audit Log Table -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 font-semibold">
                <th class="py-3 px-4">วัน-เวลา</th>
                <th class="py-3 px-4">ผู้ดำเนินการ (User)</th>
                <th class="py-3 px-4">การกระทำ (Action)</th>
                <th class="py-3 px-4">เป้าหมาย / ข้อมูลที่เกี่ยวข้อง</th>
                <th class="py-3 px-4">หมายเลข IP</th>
                <th class="py-3 px-4 text-center">ผลลัพธ์</th>
              </tr>
            </thead>
            <tbody id="audit-table-body" class="divide-y divide-slate-100">
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>
      </div>

    </section>

    <!-- ========================================== -->
    <!-- SECTION 5: SUPER ADMIN ACCOUNT SETTINGS    -->
    <!-- ========================================== -->
    <section id="section-account" class="hidden space-y-6">

      <!-- Page Title -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 font-doc flex items-center gap-2.5">
            <span class="w-2.5 h-6 bg-purple-600 rounded-full inline-block"></span>
            <span>ตั้งค่าบัญชีผู้ใช้งาน</span>
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">จัดการข้อมูลส่วนตัวของ Super Admin และประวัติการใช้งานระบบ</p>
        </div>
        <button onclick="saveSuperAccountProfile()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold rounded-xl shadow-md transition">
          <i class="fa-solid fa-floppy-disk"></i>
          <span>บันทึกข้อมูลโปรไฟล์</span>
        </button>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT: Profile Form -->
        <div class="lg:col-span-1 space-y-5">

          <!-- Avatar Card -->
          <div class="bg-white rounded-2xl border border-purple-200 shadow-2xs p-6 text-center space-y-3">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-purple-700 to-indigo-500 text-white flex items-center justify-center text-3xl font-bold mx-auto shadow-md" id="super-account-avatar">S</div>
            <div>
              <div class="font-bold text-slate-900 text-sm font-doc" id="super-account-display-name">Super Admin</div>
              <div class="text-xs text-slate-500 mt-0.5" id="super-account-display-role">ผู้ดูแลระบบสูงสุด</div>
            </div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-50 text-purple-700 text-[11px] font-semibold border border-purple-200">
              <i class="fa-solid fa-shield-halved text-purple-500 text-[10px]"></i> Super Admin
            </div>
          </div>

          <!-- Profile Edit Form -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-6 space-y-4">
            <h3 class="text-sm font-bold text-slate-800 font-doc flex items-center gap-2 pb-2 border-b border-slate-100">
              <i class="fa-solid fa-user-pen text-purple-600 text-xs"></i> ข้อมูลส่วนตัว
            </h3>
            <div class="space-y-3">
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ชื่อ–นามสกุล <span class="text-rose-500">*</span></label>
                <input type="text" id="super-account-fullname" placeholder="ชื่อ นามสกุล" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ชื่อผู้ใช้งาน (Username)</label>
                <input type="text" id="super-account-username" placeholder="superadmin" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-600 text-xs focus:outline-none focus:border-purple-400 transition font-mono">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">อีเมล</label>
                <input type="email" id="super-account-email" placeholder="superadmin@mof.go.th" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">เบอร์โทรศัพท์</label>
                <input type="text" id="super-account-phone" placeholder="0XX-XXX-XXXX" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">หน่วยงาน / กอง / สำนัก</label>
                <select id="super-account-department" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-100 transition cursor-pointer">
                  <option value="">เลือกหน่วยงาน</option>
                  <option value="สำนักงานปลัดกระทรวงการคลัง">สำนักงานปลัดกระทรวงการคลัง</option>
                  <option value="สำนักเทคโนโลยีสารสนเทศ">สำนักเทคโนโลยีสารสนเทศ</option>
                  <option value="สำนักนโยบายการคลัง">สำนักนโยบายการคลัง</option>
                  <option value="กรมธนารักษ์">กรมธนารักษ์</option>
                  <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
                </select>
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ตำแหน่ง</label>
                <input type="text" id="super-account-position" placeholder="ตำแหน่งงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-100 transition">
              </div>
            </div>
            <button onclick="saveSuperAccountProfile()" class="w-full py-2.5 bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold rounded-xl shadow transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูล
            </button>
          </div>

        </div>

        <!-- RIGHT: History + Trash -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Activity History Card -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="bg-gradient-to-r from-purple-50 to-white px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
              <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-sm shadow-2xs">
                  <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                  <div class="font-bold text-slate-800 text-sm font-doc">ประวัติการใช้งานระบบ (Audit Log)</div>
                  <div class="text-[11px] text-slate-500">บันทึกกิจกรรมทั้งหมดในระบบ</div>
                </div>
              </div>
              <button onclick="renderSuperActivityHistory()" class="text-[11px] text-purple-600 hover:text-purple-800 font-semibold flex items-center gap-1 transition">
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
                <tbody id="super-activity-history-tbody">
                  <tr><td colspan="4" class="text-center py-10 text-slate-400"><i class="fa-solid fa-spinner fa-spin text-xl mb-2 block"></i>กำลังโหลดประวัติ...</td></tr>
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </div>

    </section>

    <!-- ========================================================= -->
    <!-- SECTION 6: MASTER DOCUMENT RECOVERY (ศูนย์กู้คืนเอกสารระบบ)  -->
    <!-- ========================================================= -->
    <section id="section-recovery" class="hidden space-y-6">

      <!-- Page Title & Header Actions -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 flex-wrap">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 font-doc flex items-center gap-2.5">
              <span class="w-2.5 h-6 bg-rose-600 rounded-full inline-block"></span>
              <span>ศูนย์กู้คืนเอกสารระบบ (Master Document Recovery)</span>
            </h1>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200 flex items-center gap-1">
              <i class="fa-solid fa-shield-halved text-[10px]"></i> สิทธิ์กู้คืนทุกหน่วยงานและทุกคน
            </span>
          </div>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Super Admin มีอำนาจสูงสุดในการกู้คืนเอกสารที่ถูกลบโดยผู้ใช้งานทุกคน และจากทุกหน่วยงานทั่วทั้งกระทรวง
          </p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
          <button onclick="renderSuperRecoveryView()" class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold shadow-2xs transition flex items-center gap-1.5">
            <i class="fa-solid fa-rotate-right text-slate-400"></i>
            <span>รีเฟรช</span>
          </button>
          <button onclick="superRecoverAllDocs()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-md transition flex items-center gap-1.5">
            <i class="fa-solid fa-rotate-left"></i>
            <span>กู้คืนเอกสารทั้งหมดสู่ระบบ</span>
          </button>
          <button onclick="superEmptyTrashConfirm()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-md transition flex items-center gap-1.5">
            <i class="fa-solid fa-trash-can"></i>
            <span>ล้างถังขยะถาวร</span>
          </button>
        </div>
      </div>

      <!-- Quick KPI Stats Bar -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
          <div class="text-[11px] text-slate-500 font-medium">เอกสารในถังขยะทั้งหมด</div>
          <div id="stat-super-trash-total" class="text-2xl font-bold text-rose-600 mt-0.5">0</div>
          <div class="text-[10px] text-slate-400 mt-0.5">ทุกหน่วยงานในระบบ</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
          <div class="text-[11px] text-slate-500 font-medium">ลบโดยเจ้าหน้าที่สารบรรณ</div>
          <div id="stat-super-trash-officer" class="text-2xl font-bold text-slate-800 mt-0.5">0</div>
          <div class="text-[10px] text-slate-400 mt-0.5">ระดับผู้ปฏิบัติงาน</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
          <div class="text-[11px] text-slate-500 font-medium">ลบโดย ผอ.สำนัก/กอง</div>
          <div id="stat-super-trash-director" class="text-2xl font-bold text-amber-600 mt-0.5">0</div>
          <div class="text-[10px] text-slate-400 mt-0.5">ระดับผู้อำนวยการ</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
          <div class="text-[11px] text-slate-500 font-medium">ลบโดย Super Admin</div>
          <div id="stat-super-trash-admin" class="text-2xl font-bold text-purple-600 mt-0.5">0</div>
          <div class="text-[10px] text-slate-400 mt-0.5">ระดับผู้ดูแลระบบ</div>
        </div>
      </div>

      <!-- Search & Filters Toolbar -->
      <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
          
          <!-- Search input -->
          <div class="relative flex-1">
            <input type="text" id="super-trash-search" oninput="applySuperTrashFilters()" placeholder="ค้นหาชื่อเอกสาร, เลขที่หนังสือ, ผู้ลบ, หน่วยงาน..." class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 hover:bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-rose-500 focus:bg-white transition">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400 text-xs"></i>
          </div>

          <!-- Dropdowns -->
          <div class="flex items-center gap-2 flex-wrap text-xs">
            <!-- Department filter -->
            <select id="super-trash-dept-filter" onchange="applySuperTrashFilters()" class="px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 text-xs focus:outline-none focus:border-rose-500 cursor-pointer font-medium max-w-[220px]">
              <option value="all">หน่วยงาน: ทุกหน่วยงาน</option>
              <option value="สำนักงานปลัดกระทรวงการคลัง">สำนักงานปลัดกระทรวงการคลัง</option>
              <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
              <option value="กองคลัง สำนักงานปลัดกระทรวงการคลัง">กองคลัง สป.กค.</option>
              <option value="สำนักนโยบายการคลัง">สำนักนโยบายการคลัง</option>
              <option value="สำนักงาน ป.ป.ช.">สำนักงาน ป.ป.ช.</option>
              <option value="สำนักงานเศรษฐกิจการคลัง">สำนักงานเศรษฐกิจการคลัง</option>
              <option value="กรมธนารักษ์">กรมธนารักษ์</option>
              <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
              <option value="ศูนย์เทคโนโลยีสารสนเทศ">ศูนย์เทคโนโลยีสารสนเทศ</option>
            </select>

            <!-- Deleted By filter -->
            <select id="super-trash-role-filter" onchange="applySuperTrashFilters()" class="px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 text-xs focus:outline-none focus:border-rose-500 cursor-pointer font-medium">
              <option value="all">ผู้ลบ: ทุกคนในระบบ</option>
              <option value="เจ้าหน้าที่">เจ้าหน้าที่สารบรรณ</option>
              <option value="ผอ">ผอ.สำนัก/กอง</option>
              <option value="Super Admin">Super Admin</option>
            </select>
          </div>

        </div>
      </div>

      <!-- Master Trash Table Card -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between text-xs">
          <div class="font-semibold text-slate-700 flex items-center gap-2">
            <i class="fa-solid fa-trash-can text-rose-500"></i>
            <span id="super-trash-table-summary">กำลังโหลดเอกสารในถังขยะ...</span>
          </div>
          <span class="text-[11px] text-slate-500">Super Admin สามารถกู้คืนเอกสารของทุกคนกลับไปยังระบบ หรือลบถาวรได้ทันที</span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse">
            <thead>
              <tr class="bg-slate-100/75 border-b border-slate-200 text-slate-600 font-semibold">
                <th class="py-3 px-3 text-center w-12 text-slate-400">#</th>
                <th class="py-3 px-4 min-w-[280px]">ชื่อเรื่อง / เอกสารที่ถูกลบ</th>
                <th class="py-3 px-3 min-w-[150px]">หน่วยงานเจ้าของเรื่อง</th>
                <th class="py-3 px-3 min-w-[140px]">ผู้ดำเนินการลบ</th>
                <th class="py-3 px-3 text-center w-28">วันที่ลบ</th>
                <th class="py-3 px-4 text-center min-w-[180px]">การจัดการของ Super Admin</th>
              </tr>
            </thead>
            <tbody id="super-trash-table-body" class="divide-y divide-slate-100">
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>

        <!-- Empty state -->
        <div id="super-trash-empty" class="hidden p-12 text-center space-y-3">
          <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-2xl border border-emerald-200">
            <i class="fa-solid fa-circle-check"></i>
          </div>
          <div class="font-bold text-slate-700 text-sm">ไม่มีเอกสารที่ถูกลบในถังขยะ</div>
          <p class="text-xs text-slate-500 max-w-sm mx-auto">
            เอกสารทุกเรื่องในระบบอยู่ในสถานะปกติและปลอดภัย
          </p>
        </div>
      </div>

    </section>

  </main>

  <!-- ==================================================== -->
  <!-- MODAL: ADD / EDIT USER & PERMISSIONS                 -->
  <!-- ==================================================== -->
  <div id="modal-user-form" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-2xl w-full max-h-[90vh] flex flex-col overflow-hidden animate-in fade-in zoom-in duration-150">
      
      <!-- Modal Header -->
      <div class="px-6 py-4.5 bg-gradient-to-r from-royal-900 via-royal-800 to-indigo-900 text-white flex items-center justify-between flex-shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-lg border border-white/20">
            <i id="user-modal-icon" class="fa-solid fa-user-plus text-amber-300"></i>
          </div>
          <div>
            <h3 id="user-modal-title" class="font-bold text-base font-doc">เพิ่มผู้ใช้งานใหม่ในระบบ</h3>
            <p class="text-[11px] text-blue-200">กำหนดข้อมูลบัญชีผู้ใช้งาน บทบาท และสิทธิ์การเข้าถึงระดับฟังก์ชัน</p>
          </div>
        </div>
        <button onclick="closeUserModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition">
          <i class="fa-solid fa-xmark text-sm"></i>
        </button>
      </div>

      <!-- Modal Body (Scrollable) -->
      <div class="p-6 overflow-y-auto space-y-5 custom-scrollbar flex-1 text-xs sm:text-sm">
        
        <input type="hidden" id="form-user-id" value="">

        <!-- Basic Info Section -->
        <div class="space-y-3">
          <div class="font-bold text-slate-800 text-xs uppercase tracking-wider text-royal-700 flex items-center gap-1.5 border-b border-slate-100 pb-1.5">
            <i class="fa-solid fa-id-badge"></i>
            <span>1. ข้อมูลพื้นฐานผู้ใช้งาน</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">ชื่อ-นามสกุล <span class="text-rose-500">*</span></label>
              <input type="text" id="form-user-name" placeholder="เช่น นายสมคิด จิตมุ่งมั่น" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-royal-500 transition">
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">ตำแหน่งทางราชการ <span class="text-rose-500">*</span></label>
              <input type="text" id="form-user-position" placeholder="เช่น นักจัดการงานทั่วไปชำนาญการ" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-royal-500 transition">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">อีเมลราชการ (@mof.go.th) <span class="text-rose-500">*</span></label>
              <input type="email" id="form-user-email" placeholder="suchart.p@mof.go.th" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-royal-500 transition">
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">เบอร์โทรศัพท์ภายใน</label>
              <input type="text" id="form-user-phone" placeholder="เช่น 02-126-5800 ต่อ 1234" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-royal-500 transition">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">สังกัดสำนัก / กอง <span class="text-rose-500">*</span></label>
              <select id="form-user-dept" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-royal-500 transition">
                <option value="สำนักบริหารกลาง">สำนักบริหารกลาง</option>
                <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
                <option value="ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร">ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร</option>
                <option value="สำนักกฎหมาย">สำนักกฎหมาย</option>
                <option value="กองการพัสดุภาครัฐ">กองการพัสดุภาครัฐ</option>
                <option value="กองบริหารการคลัง">กองบริหารการคลัง</option>
                <option value="กลุ่มงานคุ้มครองจริยธรรม">กลุ่มงานคุ้มครองจริยธรรม</option>
                <option value="สำนักงานรัฐมนตรี">สำนักงานรัฐมนตรี</option>
              </select>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">สถานะบัญชี</label>
              <select id="form-user-status" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-royal-500 transition">
                <option value="active">เปิดใช้งานตามปกติ (Active)</option>
                <option value="suspended">ระงับการใช้งานชั่วคราว (Suspended)</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Role & Permissions Section -->
        <div class="space-y-3 pt-2">
          <div class="font-bold text-slate-800 text-xs uppercase tracking-wider text-royal-700 flex items-center gap-1.5 border-b border-slate-100 pb-1.5">
            <i class="fa-solid fa-user-shield"></i>
            <span>2. กำหนดบทบาทและระดับสิทธิ์ (Role & Permissions)</span>
          </div>

          <div>
            <label class="block font-semibold text-slate-700 mb-1.5">บทบาทหลัก (Primary Role) <span class="text-rose-500">*</span></label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              
              <!-- Option: Super Admin -->
              <label class="p-3 rounded-xl border-2 border-slate-200 hover:border-purple-500 cursor-pointer transition flex items-start gap-2.5 bg-purple-50/20">
                <input type="radio" name="user_role" value="superadmin" onchange="applyRolePreset('superadmin')" class="mt-0.5 text-purple-600 focus:ring-purple-500">
                <div>
                  <div class="font-bold text-slate-800 text-xs flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    <span>ซุปเปอร์แอดมิน (Super Admin)</span>
                  </div>
                  <div class="text-[11px] text-slate-500 mt-0.5">ควบคุมระบบทั้งหมด จัดการผู้ใช้งาน และกำหนดสิทธิ์</div>
                </div>
              </label>

              <!-- Option: Director / Approver -->
              <label class="p-3 rounded-xl border-2 border-slate-200 hover:border-amber-500 cursor-pointer transition flex items-start gap-2.5 bg-amber-50/20">
                <input type="radio" name="user_role" value="director" onchange="applyRolePreset('director')" class="mt-0.5 text-amber-600 focus:ring-amber-500">
                <div>
                  <div class="font-bold text-slate-800 text-xs flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>ผอ.สำนัก / ผู้อนุมัติ (Approver)</span>
                  </div>
                  <div class="text-[11px] text-slate-500 mt-0.5">ตรวจพิจารณา อนุมัติการเผยแพร่ และลงนาม</div>
                </div>
              </label>

              <!-- Option: Officer / Editor -->
              <label class="p-3 rounded-xl border-2 border-slate-200 hover:border-royal-500 cursor-pointer transition flex items-start gap-2.5 bg-blue-50/20">
                <input type="radio" name="user_role" value="officer" checked onchange="applyRolePreset('officer')" class="mt-0.5 text-royal-600 focus:ring-royal-500">
                <div>
                  <div class="font-bold text-slate-800 text-xs flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span>เจ้าหน้าที่สารบรรณ (Officer/Editor)</span>
                  </div>
                  <div class="text-[11px] text-slate-500 mt-0.5">สร้าง แก้ไข อัปโหลดไฟล์ และเสนอขออนุมัติ</div>
                </div>
              </label>

              <!-- Option: Viewer -->
              <label class="p-3 rounded-xl border-2 border-slate-200 hover:border-slate-400 cursor-pointer transition flex items-start gap-2.5 bg-slate-50">
                <input type="radio" name="user_role" value="viewer" onchange="applyRolePreset('viewer')" class="mt-0.5 text-slate-600 focus:ring-slate-500">
                <div>
                  <div class="font-bold text-slate-800 text-xs flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    <span>ผู้ตรวจดูข้อมูล (Viewer)</span>
                  </div>
                  <div class="text-[11px] text-slate-500 mt-0.5">สิทธิ์อ่านและดาวน์โหลดเอกสารภายในเท่านั้น</div>
                </div>
              </label>

            </div>
          </div>

          <!-- Granular Permissions Matrix -->
          <div>
            <label class="block font-semibold text-slate-700 mb-1.5">กำหนดสิทธิ์รายฟังก์ชัน (Granular Permissions)</label>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-2">
              
              <label class="flex items-center gap-2.5 cursor-pointer text-xs">
                <input type="checkbox" id="perm-create-doc" class="w-4 h-4 text-royal-600 rounded border-slate-300 focus:ring-royal-500">
                <span class="text-slate-700 font-medium">สร้างและแก้ไขเอกสารของสำนักตนเอง</span>
              </label>

              <label class="flex items-center gap-2.5 cursor-pointer text-xs">
                <input type="checkbox" id="perm-approve-doc" class="w-4 h-4 text-royal-600 rounded border-slate-300 focus:ring-royal-500">
                <span class="text-slate-700 font-medium">ตรวจสอบและลงนามอนุมัติเอกสาร (ผอ.สำนัก)</span>
              </label>

              <label class="flex items-center gap-2.5 cursor-pointer text-xs">
                <input type="checkbox" id="perm-publish-direct" class="w-4 h-4 text-royal-600 rounded border-slate-300 focus:ring-royal-500">
                <span class="text-slate-700 font-medium">เผยแพร่เอกสารขึ้นหน้าเว็บได้โดยไม่ต้องรออนุมัติ</span>
              </label>

              <label class="flex items-center gap-2.5 cursor-pointer text-xs">
                <input type="checkbox" id="perm-delete-doc" class="w-4 h-4 text-royal-600 rounded border-slate-300 focus:ring-royal-500">
                <span class="text-slate-700 font-medium">ลบหรือยกเลิกการเผยแพร่เอกสาร</span>
              </label>

              <label class="flex items-center gap-2.5 cursor-pointer text-xs">
                <input type="checkbox" id="perm-manage-users" class="w-4 h-4 text-royal-600 rounded border-slate-300 focus:ring-royal-500">
                <span class="text-slate-700 font-medium">จัดการผู้ใช้งานและกำหนดสิทธิ์ (Super Admin)</span>
              </label>

              <label class="flex items-center gap-2.5 cursor-pointer text-xs">
                <input type="checkbox" id="perm-view-audit" class="w-4 h-4 text-royal-600 rounded border-slate-300 focus:ring-royal-500">
                <span class="text-slate-700 font-medium">ดูประวัติความปลอดภัยและการปฏิบัติงาน (Audit Trail)</span>
              </label>

            </div>
          </div>

        </div>

      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between flex-shrink-0">
        <button type="button" onclick="closeUserModal()" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-medium text-xs transition">
          ยกเลิก
        </button>

        <button type="button" onclick="saveUserForm()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-royal-700 to-indigo-600 hover:from-royal-800 hover:to-indigo-700 text-white font-semibold text-xs sm:text-sm shadow-md transition flex items-center gap-1.5">
          <i class="fa-solid fa-floppy-disk"></i>
          <span>บันทึกข้อมูลผู้ใช้งาน</span>
        </button>
      </div>

    </div>
  </div>

  <!-- ==================================================== -->
  <!-- MODAL: RESET PASSWORD                                -->
  <!-- ==================================================== -->
  <div id="modal-reset-pwd" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden animate-in fade-in zoom-in duration-150">
      
      <div class="px-6 py-4 bg-gradient-to-r from-amber-600 to-amber-700 text-white flex items-center justify-between">
        <div class="flex items-center gap-2.5">
          <i class="fa-solid fa-key text-amber-200 text-lg"></i>
          <h3 class="font-bold text-sm sm:text-base font-doc">รีเซ็ตรหัสผ่านผู้ใช้งาน</h3>
        </div>
        <button onclick="closeResetPwdModal()" class="w-7 h-7 rounded-full bg-white/20 text-white flex items-center justify-center">
          <i class="fa-solid fa-xmark text-xs"></i>
        </button>
      </div>

      <div class="p-6 space-y-4 text-xs sm:text-sm">
        <p class="text-slate-600">
          คุณกำลังจะรีเซ็ตรหัสผ่านสำหรับ: <strong id="reset-pwd-user-name" class="text-slate-900 block mt-1"></strong>
        </p>

        <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl space-y-1.5">
          <div class="text-[11px] text-amber-800 font-semibold">รหัสผ่านชั่วคราวใหม่ที่ระบบสร้างขึ้น:</div>
          <div class="flex items-center gap-2">
            <input type="text" id="reset-temp-password" readonly class="flex-1 font-mono font-bold text-center text-sm py-2 bg-white border border-amber-300 rounded-lg text-amber-900 select-all">
            <button onclick="copyTempPassword()" class="px-3 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-semibold text-xs transition">
              <i class="fa-solid fa-copy"></i>
            </button>
          </div>
          <div class="text-[10px] text-amber-700">ผู้ใช้งานจะต้องเปลี่ยนรหัสผ่านทันทีเมื่อเข้าสู่ระบบครั้งถัดไป</div>
        </div>

        <label class="flex items-center gap-2 cursor-pointer text-xs">
          <input type="checkbox" id="send-pwd-email" checked class="w-4 h-4 text-amber-600 rounded">
          <span class="text-slate-700">ส่งรหัสผ่านใหม่ไปยังอีเมลของผู้ใช้งานโดยอัตโนมัติ</span>
        </label>
      </div>

      <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
        <button onclick="closeResetPwdModal()" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 text-xs font-medium">
          ปิดหน้าต่าง
        </button>
        <button onclick="confirmResetPassword()" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-xs">
          ยืนยันการรีเซ็ต
        </button>
      </div>

    </div>
  </div>

  <!-- ==================================================== -->
  <!-- MODAL: SUPER ADMIN EDIT MASTER DOCUMENT              -->
  <!-- ==================================================== -->
  <div id="modal-superadmin-edit-doc" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-3xl w-full max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in zoom-in duration-150 text-slate-800">
      
      <!-- Modal Header -->
      <div class="px-6 py-4 bg-gradient-to-r from-slate-950 via-royal-950 to-indigo-950 text-white flex items-center justify-between flex-shrink-0 border-b border-indigo-900">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 text-white flex items-center justify-center text-lg font-bold shadow-xs border border-purple-400">
            <i class="fa-solid fa-file-pen text-amber-300"></i>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h3 class="text-sm sm:text-base font-bold font-doc">แก้ไขและควบคุมข้อมูลเอกสาร (Master Document Control)</h3>
              <span class="bg-purple-500/30 text-purple-200 border border-purple-400/40 text-[10px] px-2 py-0.5 rounded-full font-bold">
                Super Admin
              </span>
            </div>
            <p class="text-xs text-indigo-200">สิทธิ์ผู้ดูแลระบบสูงสุดในการปรับปรุง แก้ไข และควบคุมสถานะเอกสารทุกหน่วยงาน</p>
          </div>
        </div>
        <button onclick="closeSuperAdminEditDocModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition">
          <i class="fa-solid fa-xmark text-sm"></i>
        </button>
      </div>

      <!-- Modal Body (Form) -->
      <form id="form-super-edit-doc" onsubmit="event.preventDefault(); saveSuperAdminEditDoc();" class="p-6 overflow-y-auto space-y-4 text-xs sm:text-sm custom-scrollbar flex-1">
        <input type="hidden" id="super-edit-doc-id" value="">

        <!-- Basic Document Numbers & Dates -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">เลขที่หนังสือ <span class="text-rose-500">*</span></label>
            <input type="text" id="super-edit-doc-no" required placeholder="เช่น กค 0201.2/ว 1150" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 font-mono text-xs focus:bg-white focus:outline-none focus:border-royal-600 transition">
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">วันที่ลงหนังสือ / วันที่ประกาศ</label>
            <input type="text" id="super-edit-doc-date" placeholder="เช่น 10 พ.ย. 2569" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:bg-white focus:outline-none focus:border-royal-600 transition">
          </div>
        </div>

        <!-- Document Official Title -->
        <div>
          <label class="block font-semibold text-slate-700 mb-1">ชื่อเอกสาร / ชื่อเรื่องอย่างเป็นทางการ <span class="text-rose-500">*</span></label>
          <input type="text" id="super-edit-doc-title" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 font-doc text-xs sm:text-sm focus:bg-white focus:outline-none focus:border-royal-600 transition font-medium">
        </div>

        <!-- Category & Department -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">หมวดหมู่เอกสาร <span class="text-rose-500">*</span></label>
            <select id="super-edit-doc-category" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:bg-white focus:outline-none focus:border-royal-600 transition cursor-pointer">
              <option value="ประกาศ/คำสั่ง">ประกาศ / คำสั่ง</option>
              <option value="แต่งตั้งคณะกรรมการ">แต่งตั้งคณะกรรมการ</option>
              <option value="ฝึกอบรม/สัมมนา">ฝึกอบรม / สัมมนา</option>
              <option value="หนังสือเวียนทั่วไป">หนังสือเวียนทั่วไป</option>
              <option value="ระเบียบ/ข้อบังคับ">ระเบียบ / ข้อบังคับ</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">หน่วยงานเจ้าของเรื่อง <span class="text-rose-500">*</span></label>
            <select id="super-edit-doc-dept" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:bg-white focus:outline-none focus:border-royal-600 transition cursor-pointer">
              <option value="สำนักงานปลัดกระทรวงการคลัง">สำนักงานปลัดกระทรวงการคลัง</option>
              <option value="สำนักบริหารกลาง">สำนักบริหารกลาง</option>
              <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
              <option value="ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร">ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร</option>
              <option value="สำนักกฎหมาย">สำนักกฎหมาย</option>
              <option value="กองการพัสดุภาครัฐ">กองการพัสดุภาครัฐ</option>
              <option value="กองคลัง สำนักงานปลัดกระทรวงการคลัง">กองคลัง สป.กค.</option>
              <option value="สำนักงานเศรษฐกิจการคลัง">สำนักงานเศรษฐกิจการคลัง</option>
              <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
              <option value="กรมสรรพสามิต">กรมสรรพสามิต</option>
              <option value="สำนักงาน ป.ป.ช.">สำนักงาน ป.ป.ช.</option>
            </select>
          </div>
        </div>

        <!-- Urgency & Type -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">ชั้นความเร่งด่วน</label>
            <select id="super-edit-doc-urgency" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:bg-white focus:outline-none focus:border-royal-600 transition cursor-pointer">
              <option value="ด่วนที่สุด">ด่วนที่สุด (สีแดง)</option>
              <option value="ด่วนมาก">ด่วนมาก (สีส้ม)</option>
              <option value="ด่วน">ด่วน (สีเหลือง)</option>
              <option value="ปกติ">ปกติ (สีเทา)</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">ประเภทเอกสาร</label>
            <select id="super-edit-doc-type" onchange="toggleSuperEditType(this.value)" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:bg-white focus:outline-none focus:border-royal-600 transition cursor-pointer">
              <option value="file">ไฟล์ดาวน์โหลด (PDF/DOC)</option>
              <option value="link">ลิงก์ภายนอก / เว็บไซต์ (URL)</option>
            </select>
          </div>
        </div>

        <!-- Conditional Link URL -->
        <div id="super-edit-link-row" class="hidden">
          <label class="block font-semibold text-slate-700 mb-1">ลิงก์เอกสาร / URL ปลายทาง</label>
          <input type="url" id="super-edit-link-url" placeholder="https://..." class="w-full px-3.5 py-2 bg-slate-50 border border-emerald-300 rounded-xl text-slate-800 text-xs focus:bg-white focus:outline-none focus:border-emerald-600 transition">
        </div>

        <!-- Conditional Attached File Management Section (เมื่อเลือกประเภทเป็นไฟล์ดาวน์โหลด) -->
        <div id="super-edit-file-section" class="p-4 bg-slate-50/90 rounded-2xl border border-slate-200/90 space-y-3">
          <div class="flex items-center justify-between">
            <label class="block font-semibold text-slate-800 text-xs sm:text-sm flex items-center gap-1.5">
              <i class="fa-solid fa-paperclip text-rose-500"></i>
              <span>ไฟล์เอกสารดาวน์โหลดแนบในระบบ</span>
            </label>
            <span id="super-edit-file-status-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
              <span>มีไฟล์เอกสารแนบในระบบ</span>
            </span>
          </div>

          <!-- Existing File Display Card -->
          <div id="super-edit-current-file-box" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3.5 rounded-xl border border-slate-200 shadow-2xs">
            <div class="flex items-center gap-3 min-w-0">
              <div id="super-edit-file-icon" class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-file-pdf"></i>
              </div>
              <div class="min-w-0">
                <div id="super-edit-file-name" class="font-bold text-slate-800 text-xs sm:text-sm truncate">เอกสารหนังสือเวียน.pdf</div>
                <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                  <span id="super-edit-file-size">2.4 MB</span>
                  <span>•</span>
                  <span id="super-edit-file-uploader" class="text-slate-500">แนบโดย: เจ้าหน้าที่สารบรรณ</span>
                </div>
              </div>
            </div>

            <!-- Action buttons: View Preview, Download, Replace -->
            <div class="flex items-center gap-1.5 self-end sm:self-auto flex-shrink-0">
              <button type="button" onclick="previewSuperEditCurrentDoc()" class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 font-bold text-xs transition flex items-center gap-1.5 border border-sky-200 shadow-2xs cursor-pointer" title="เปิดดูเอกสารตัวอย่าง">
                <i class="fa-solid fa-eye text-xs"></i>
                <span>เปิดดูเอกสาร</span>
              </button>
              <a id="super-edit-file-download-btn" href="#" download class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-1.5 border border-slate-300 shadow-2xs cursor-pointer" title="ดาวน์โหลดไฟล์">
                <i class="fa-solid fa-download text-xs"></i>
                <span>ดาวน์โหลด</span>
              </a>
              <button type="button" onclick="toggleSuperFileReplaceZone()" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs transition flex items-center gap-1.5 border border-amber-300 shadow-2xs cursor-pointer" title="เปลี่ยนไฟล์เอกสารใหม่แทนที่">
                <i class="fa-solid fa-arrow-up-from-bracket text-xs"></i>
                <span>เปลี่ยนไฟล์ใหม่</span>
              </button>
            </div>
          </div>

          <!-- Replace File Zone (hidden by default) -->
          <div id="super-edit-replace-zone" class="hidden border-2 border-dashed border-amber-300 bg-amber-50/50 rounded-xl p-4 text-center space-y-2 transition">
            <input type="file" id="super-edit-file-input" accept=".pdf,.doc,.docx" class="hidden" onchange="handleSuperFileSelect(event)">
            
            <div class="w-10 h-10 rounded-full bg-white shadow-xs flex items-center justify-center mx-auto text-amber-600 border border-amber-200">
              <i class="fa-solid fa-cloud-arrow-up text-lg"></i>
            </div>
            <div>
              <button type="button" onclick="document.getElementById('super-edit-file-input').click()" class="px-4 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-xs transition cursor-pointer">
                คลิกเลือกไฟล์ใหม่
              </button>
              <span class="text-xs text-slate-600 ml-2">หรือลากไฟล์มาวางที่นี่</span>
            </div>
            <p class="text-[11px] text-slate-400">รองรับ PDF, DOC, DOCX (สูงสุด 50 MB) หากเลือกแล้วจะแทนที่ไฟล์เดิมเมื่อกดบันทึก</p>

            <!-- Selected New File Preview Box -->
            <div id="super-edit-new-file-info" class="hidden mt-2 p-3 bg-white rounded-xl border border-emerald-300 shadow-2xs flex items-center justify-between">
              <div class="flex items-center gap-2.5 text-left">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                  <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                  <div id="super-edit-new-file-name" class="font-bold text-slate-800 text-xs">document-new.pdf</div>
                  <div id="super-edit-new-file-size" class="text-[10px] text-emerald-600 font-semibold">1.8 MB (เตรียมแทนที่ไฟล์เดิมเมื่อกดบันทึก)</div>
                </div>
              </div>
              <button type="button" onclick="cancelSuperFileReplace()" class="text-rose-600 hover:text-rose-800 text-xs font-bold px-2.5 py-1 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                <i class="fa-solid fa-xmark mr-1"></i>ยกเลิก
              </button>
            </div>
          </div>
        </div>

        <!-- Period -->
        <div>
          <label class="block font-semibold text-slate-700 mb-1">กำหนดการ / ระยะเวลากิจกรรม (ถ้ามี)</label>
          <input type="text" id="super-edit-doc-period" placeholder="เช่น 10 พ.ย. 2569 - 15 ธ.ค. 2569" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:bg-white focus:outline-none focus:border-royal-600 transition">
        </div>

        <!-- Description -->
        <div>
          <label class="block font-semibold text-slate-700 mb-1">สาระสำคัญ / คำอธิบายเอกสาร</label>
          <textarea id="super-edit-doc-desc" rows="3" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 font-doc text-xs leading-relaxed focus:bg-white focus:outline-none focus:border-royal-600 transition"></textarea>
        </div>

        <!-- Super Admin Status & Scope Controls -->
        <div class="p-4 bg-purple-50/50 rounded-2xl border border-purple-200 space-y-3">
          <div class="text-xs font-bold text-purple-900 uppercase tracking-wider flex items-center gap-1.5 border-b border-purple-200/80 pb-1.5">
            <i class="fa-solid fa-sliders text-purple-600"></i>
            <span>การควบคุมสถานะและขอบเขตการแสดงผล (Super Admin Overrides)</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">ขอบเขตการแสดงผล</label>
              <select id="super-edit-doc-scope" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-600">
                <option value="both">แสดงทั้ง 2 หน้า (หน้าทั้งหมด + หน้าหมวด)</option>
                <option value="category_only">แสดงเฉพาะในหมวดหมู่ที่เลือกเท่านั้น</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold text-slate-700 mb-1">สถานะการอนุมัติ (Workflow State)</label>
              <select id="super-edit-doc-approval" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-600">
                <option value="approved">อนุมัติแล้ว (Approved & Published)</option>
                <option value="pending">รอการอนุมัติ (Pending Review)</option>
                <option value="revision">ส่งกลับแก้ไข (Needs Revision)</option>
              </select>
            </div>
          </div>

          <div class="flex items-center gap-6 pt-1">
            <label class="inline-flex items-center gap-2 cursor-pointer text-xs">
              <input type="checkbox" id="super-edit-doc-published" checked class="w-4 h-4 text-purple-600 rounded">
              <span class="font-semibold text-slate-800">เปิดเผยแพร่บนหน้าเว็บไซต์ (Published)</span>
            </label>
            <label class="inline-flex items-center gap-2 cursor-pointer text-xs">
              <input type="checkbox" id="super-edit-doc-pinned" class="w-4 h-4 text-purple-600 rounded">
              <span class="font-semibold text-slate-800">ปักหมุดเด่น (Pin to Top)</span>
            </label>
          </div>
        </div>

        <!-- Audit Remark -->
        <div>
          <label class="block font-semibold text-slate-700 mb-1">บันทึกเหตุผลการแก้ไข (Audit Trail Remark)</label>
          <input type="text" id="super-edit-audit-note" placeholder="เช่น ปรับปรุงสาระสำคัญและเลขที่หนังสือตามคำสั่งผู้บริหาร" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 text-xs focus:bg-white focus:outline-none focus:border-purple-600 transition">
        </div>

      </form>

      <!-- Modal Footer -->
      <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
        <button type="button" onclick="closeSuperAdminEditDocModal()" class="w-full sm:w-auto px-4 py-2 bg-white hover:bg-slate-100 text-slate-600 border border-slate-300 rounded-xl font-medium text-xs transition">
          ยกเลิก
        </button>

        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
          <button type="button" onclick="deleteCurrentSuperDoc()" class="px-4 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-300 font-semibold text-xs transition flex items-center gap-1.5">
            <i class="fa-solid fa-trash-can"></i>
            <span>ลบเอกสาร</span>
          </button>

          <button type="button" onclick="saveSuperAdminEditDoc()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-purple-700 via-indigo-600 to-royal-700 hover:from-purple-800 hover:to-royal-800 text-white font-bold text-xs sm:text-sm shadow-md transition flex items-center gap-1.5">
            <i class="fa-solid fa-floppy-disk text-amber-300"></i>
            <span>บันทึกการแก้ไข (Super Admin)</span>
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- ==================================================== -->
  <!-- MODAL: DOCUMENT VIEWER PREVIEW (SUPER ADMIN)         -->
  <!-- ==================================================== -->
  <div id="modal-super-preview-doc" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-4xl w-full max-h-[94vh] flex flex-col overflow-hidden animate-in fade-in zoom-in duration-150 text-slate-800">
      
      <!-- Header -->
      <div class="px-6 py-4 bg-gradient-to-r from-slate-950 via-royal-950 to-indigo-950 text-white flex items-center justify-between flex-shrink-0 border-b border-indigo-900">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-500 to-amber-600 text-white flex items-center justify-center text-lg font-bold shadow-xs">
            <i class="fa-solid fa-file-lines text-amber-200"></i>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h3 class="text-sm sm:text-base font-bold font-doc">เปิดดูเอกสารตัวอย่าง (Document Preview)</h3>
              <span id="super-preview-type-badge" class="bg-rose-500/30 text-rose-200 border border-rose-400/40 text-[10px] px-2 py-0.5 rounded-full font-bold">
                PDF Document
              </span>
            </div>
            <p id="super-preview-subtitle" class="text-xs text-indigo-200">ตรวจสอบสาระสำคัญและไฟล์แนบของเอกสาร</p>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <a id="super-preview-download-btn" href="#" download class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center gap-1.5 transition">
            <i class="fa-solid fa-download text-xs"></i>
            <span>ดาวน์โหลด</span>
          </a>
          <button type="button" onclick="window.print()" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer">
            <i class="fa-solid fa-print text-xs"></i>
            <span>พิมพ์</span>
          </button>
          <button type="button" onclick="closeSuperPreviewModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
          </button>
        </div>
      </div>

      <!-- Preview Body -->
      <div class="p-6 overflow-y-auto custom-scrollbar flex-1 bg-slate-100/90">
        
        <!-- Case 1: Uploaded File Data URL (PDF iframe) -->
        <div id="super-preview-iframe-wrapper" class="hidden w-full h-[580px]">
          <iframe id="super-preview-iframe" class="w-full h-full rounded-2xl border border-slate-300 bg-white shadow-xs" src=""></iframe>
        </div>

        <!-- Case 2: Royal Thai Government Memorandum Layout -->
        <div id="super-preview-paper" class="bg-white rounded-2xl shadow-md border border-slate-300/80 p-6 sm:p-10 max-w-3xl mx-auto space-y-6 text-slate-800 font-doc relative">
          
          <!-- Watermark -->
          <div class="pointer-events-none absolute inset-0 flex items-center justify-center select-none rotate-[-20deg] z-10 opacity-10">
            <span class="text-4xl sm:text-6xl font-black border-4 sm:border-8 border-royal-700 text-royal-700 px-8 py-4 rounded-3xl">กระทรวงการคลัง</span>
          </div>

          <!-- Top Official Garuda Seal & Header -->
          <div class="text-center relative">
            <div class="w-16 h-16 mx-auto mb-2 flex items-center justify-center">
              <img src="img/Ministry.webp" alt="ตราครุฑ" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='assets/images/logo.svg';">
            </div>
            <h1 class="text-xl sm:text-2xl font-black tracking-widest text-slate-900 font-doc">บันทึกข้อความ</h1>
          </div>

          <!-- Memo Metadata -->
          <div class="space-y-2 text-xs sm:text-sm border-b-2 border-slate-900 pb-4 font-doc">
            <div>
              <span class="font-bold text-slate-900">ส่วนราชการ:</span> 
              <span id="super-paper-dept" class="font-medium text-slate-800">สำนักงานปลัดกระทรวงการคลัง</span>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <div>
                <span class="font-bold text-slate-900">ที่:</span> 
                <span id="super-paper-doc-no" class="font-mono font-bold text-royal-800">กค 0201.2/ว 1092</span>
              </div>
              <div class="sm:text-right">
                <span class="font-bold text-slate-900">วันที่:</span> 
                <span id="super-paper-date" class="font-medium text-slate-800">4 พฤศจิกายน 2569</span>
              </div>
            </div>

            <div>
              <span class="font-bold text-slate-900">เรื่อง:</span> 
              <span id="super-paper-title" class="font-bold text-slate-950 font-doc">ขอความอนุเคราะห์ประชาสัมพันธ์...</span>
            </div>
          </div>

          <!-- Salutation -->
          <div class="text-xs sm:text-sm font-bold text-slate-900 pt-1 font-doc">
            เรียน <span id="super-paper-salutation">ปลัดกระทรวงการคลัง / อธิบดี / ผู้อำนวยการสำนัก / เจ้าหน้าที่ที่เกี่ยวข้อง</span>
          </div>

          <!-- Main Content -->
          <div class="space-y-4 text-xs sm:text-sm leading-relaxed text-slate-800 font-doc text-justify">
            <p id="super-paper-desc" class="indent-8 leading-loose text-slate-800">
              ข้อความรายละเอียดเนื้อหาเอกสาร...
            </p>

            <div id="super-paper-period-container" class="hidden p-3.5 bg-amber-50 rounded-xl border border-amber-300 text-xs text-amber-950">
              <div class="font-bold flex items-center gap-1.5 mb-1 text-amber-900">
                <i class="fa-solid fa-calendar-days text-amber-600"></i>
                <span>กำหนดการ / ระยะเวลาที่เกี่ยวข้อง:</span>
              </div>
              <div id="super-paper-period-text" class="font-medium pl-5"></div>
            </div>

            <p class="indent-8 text-slate-700">
              จึงเรียนมาเพื่อโปรดทราบและพิจารณาดำเนินการในส่วนที่เกี่ยวข้องต่อไป
            </p>
          </div>

          <!-- Signature Section -->
          <div class="pt-8 sm:pt-10 flex justify-end font-doc">
            <div class="text-center space-y-1.5 w-64">
              <div class="h-10 border-b border-dotted border-slate-400 mx-8"></div>
              <div id="super-paper-signer-name" class="font-bold text-slate-900 text-xs sm:text-sm mt-1">(นายวิสิทธิ์ สดใส)</div>
              <div id="super-paper-signer-role" class="text-slate-600 text-[11px] sm:text-xs">ผู้อำนวยการสำนักบริหารกลาง</div>
              <div class="text-slate-500 text-[10px]">ปฏิบัติราชการแทน ปลัดกระทรวงการคลัง</div>
            </div>
          </div>

        </div>

      </div>

      <!-- Footer -->
      <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
        <div id="super-preview-file-footer-info" class="flex items-center gap-2">
          <i class="fa-solid fa-file-shield text-emerald-600"></i>
          <span>เอกสารฉบับนี้ผ่านการตรวจสอบและเข้ารหัสรักษาความปลอดภัย e-Document</span>
        </div>
        <button type="button" onclick="closeSuperPreviewModal()" class="px-4 py-1.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium transition cursor-pointer">
          ปิดหน้าต่าง
        </button>
      </div>

    </div>
  </div>

  <!-- TOAST NOTIFICATION CONTAINER -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

  <!-- ==================================================== -->
  <!-- JAVASCRIPT LOGIC FOR SUPER ADMIN                     -->
  <!-- ==================================================== -->
  <script>
    // --- 1. DEFAULT MOCK DATA FOR USERS (Stored in localStorage) ---
    const DEFAULT_USERS = [
      {
        id: "USR-001",
        name: "ดร.วิทวัส พัฒนพงศ์",
        position: "ผู้อำนวยการศูนย์เทคโนโลยีสารสนเทศฯ",
        email: "wittawat.p@mof.go.th",
        phone: "02-126-5800 ต่อ 9001",
        department: "ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร",
        role: "superadmin",
        roleName: "ซุปเปอร์แอดมิน (Super Admin)",
        permissions: ["create_doc", "approve_doc", "publish_direct", "delete_doc", "manage_users", "view_audit"],
        status: "active",
        lastLogin: "วันนี้ 13:28 น."
      },
      {
        id: "USR-002",
        name: "นายปริญญา ศิริวัฒน์",
        position: "ผู้อำนวยการสำนักบริหารทรัพยากรบุคคล",
        email: "parinya.s@mof.go.th",
        phone: "02-126-5800 ต่อ 2101",
        department: "สำนักบริหารทรัพยากรบุคคล",
        role: "director",
        roleName: "ผอ.สำนัก / ผู้อนุมัติ",
        permissions: ["create_doc", "approve_doc", "view_audit"],
        status: "active",
        lastLogin: "วันนี้ 11:42 น."
      },
      {
        id: "USR-003",
        name: "น.ส. วิวรรธนี ประเสริฐสุข",
        position: "นักจัดการงานทั่วไปชำนาญการ",
        email: "wiwanthanee.p@mof.go.th",
        phone: "02-126-5800 ต่อ 1105",
        department: "สำนักบริหารกลาง",
        role: "officer",
        roleName: "เจ้าหน้าที่สารบรรณ",
        permissions: ["create_doc"],
        status: "active",
        lastLogin: "วันนี้ 13:15 น."
      },
      {
        id: "USR-004",
        name: "นายหัชนก ภัทรพล",
        position: "นิติกรชำนาญการพิเศษ",
        email: "hatchanok.p@mof.go.th",
        phone: "02-126-5800 ต่อ 4020",
        department: "สำนักกฎหมาย",
        role: "officer",
        roleName: "เจ้าหน้าที่สารบรรณ",
        permissions: ["create_doc"],
        status: "active",
        lastLogin: "เมื่อวาน 16:50 น."
      },
      {
        id: "USR-005",
        name: "นางกนกพร สุวรรณฉัตร",
        position: "ผู้อำนวยการสำนักบริหารกลาง",
        email: "kanokporn.s@mof.go.th",
        phone: "02-126-5800 ต่อ 1001",
        department: "สำนักบริหารกลาง",
        role: "director",
        roleName: "ผอ.สำนัก / ผู้อนุมัติ",
        permissions: ["create_doc", "approve_doc", "view_audit"],
        status: "active",
        lastLogin: "9 พ.ย. 2569 14:10 น."
      },
      {
        id: "USR-006",
        name: "นายชวลิต ธนกิจอนันต์",
        position: "นักวิชาการคอมพิวเตอร์ชำนาญการ",
        email: "chawalit.t@mof.go.th",
        phone: "02-126-5800 ต่อ 9042",
        department: "ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร",
        role: "superadmin",
        roleName: "ซุปเปอร์แอดมิน (Super Admin)",
        permissions: ["create_doc", "approve_doc", "publish_direct", "delete_doc", "manage_users", "view_audit"],
        status: "active",
        lastLogin: "วันนี้ 09:12 น."
      },
      {
        id: "USR-007",
        name: "นายธีระศักดิ์ วงศ์มณี",
        position: "นักวิชาการพัสดุปฏิบัติการ",
        email: "theerasak.w@mof.go.th",
        phone: "02-126-5800 ต่อ 5012",
        department: "กองการพัสดุภาครัฐ",
        role: "officer",
        roleName: "เจ้าหน้าที่สารบรรณ",
        permissions: ["create_doc"],
        status: "active",
        lastLogin: "8 พ.ย. 2569 10:20 น."
      },
      {
        id: "USR-008",
        name: "นายธนวัฒน์ รุ่งโรจน์ (ลาศึกษาต่อ)",
        position: "เจ้าพนักงานธุรการปฏิบัติงาน",
        email: "thanawat.r@mof.go.th",
        phone: "02-126-5800 ต่อ 1108",
        department: "สำนักบริหารกลาง",
        role: "viewer",
        roleName: "ผู้ตรวจดูข้อมูล",
        permissions: [],
        status: "suspended",
        lastLogin: "15 ต.ค. 2569 09:00 น."
      }
    ];

    // Audit logs mock seed
    const DEFAULT_AUDIT_LOGS = [
      {
        time: "10 พ.ย. 2569 13:28:45",
        user: "ดร.วิทวัส พัฒนพงศ์",
        action: "เข้าสู่ระบบ (Login)",
        target: "Super Admin Console (2FA ผ่านสำเร็จ)",
        ip: "10.240.12.88",
        status: "success"
      },
      {
        time: "10 พ.ย. 2569 11:45:12",
        user: "นายปริญญา ศิริวัฒน์ (ผอ.สำนัก)",
        action: "อนุมัติและลงนามเอกสาร",
        target: "กค 0208.3/ว 112 (โครงการฝึกอบรม)",
        ip: "10.240.15.14",
        status: "success"
      },
      {
        time: "10 พ.ย. 2569 10:15:30",
        user: "น.ส. วิวรรธนี ประเสริฐสุข",
        action: "ส่งเอกสารขออนุมัติ",
        target: "กค 0201.2/ว 98 (แนวทางการจัดประชุม)",
        ip: "10.240.11.23",
        status: "success"
      },
      {
        time: "09 พ.ย. 2569 16:30:00",
        user: "ดร.วิทวัส พัฒนพงศ์",
        action: "ปรับเปลี่ยนสิทธิ์ผู้ใช้งาน",
        target: "นายชวลิต ธนกิจอนันต์ -> Super Admin",
        ip: "10.240.12.88",
        status: "success"
      },
      {
        time: "09 พ.ย. 2569 14:15:22",
        user: "System Security Monitor",
        action: "ตรวจจับการเข้ารหัสไฟล์",
        target: "เอกสารทุกฉบับผ่าน SHA-256 Checksum",
        ip: "127.0.0.1",
        status: "success"
      }
    ];

    let usersData = [];
    let auditLogs = [];

    // --- 2. INITIALIZATION ---
    document.addEventListener('DOMContentLoaded', () => {
      loadUsersData();
      loadAuditLogs();
      renderUsersTable();
      renderMasterDocsTable();
      renderAuditLogsTable();
      updateKPICounters();
      updateSuperRecoveryBadge();
    });

    function loadUsersData() {
      const stored = localStorage.getItem('vayupak_users');
      if (stored) {
        try {
          usersData = JSON.parse(stored);
        } catch (e) {
          usersData = DEFAULT_USERS;
        }
      } else {
        usersData = DEFAULT_USERS;
        saveUsersToStorage();
      }
    }

    function saveUsersToStorage() {
      localStorage.setItem('vayupak_users', JSON.stringify(usersData));
    }

    function loadAuditLogs() {
      const stored = localStorage.getItem('vayupak_audit_logs');
      if (stored) {
        try {
          auditLogs = JSON.parse(stored);
        } catch (e) {
          auditLogs = DEFAULT_AUDIT_LOGS;
        }
      } else {
        auditLogs = DEFAULT_AUDIT_LOGS;
        localStorage.setItem('vayupak_audit_logs', JSON.stringify(auditLogs));
      }
    }

    function addAuditLog(action, target) {
      const newLog = {
        time: new Date().toLocaleString('th-TH', { dateStyle: 'medium', timeStyle: 'medium' }),
        user: "ดร.วิทวัส พัฒนพงศ์",
        action: action,
        target: target,
        ip: "10.240.12.88 (ภายใน)",
        status: "success"
      };
      auditLogs.unshift(newLog);
      localStorage.setItem('vayupak_audit_logs', JSON.stringify(auditLogs));
      renderAuditLogsTable();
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

    function selectSuperMenu(tabId) {
      switchSuperTab(tabId);
      if (window.innerWidth < 1024) {
        closeSidebarDrawer();
      }
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeSidebarDrawer();
    });

    // --- 3. TAB SWITCHING ---
    function switchSuperTab(tabId) {
      const tabs = ['users', 'docs', 'departments', 'audit', 'recovery', 'account'];
      tabs.forEach(t => {
        const section = document.getElementById(`section-${t}`);
        const btn = document.getElementById(`btn-tab-${t}`);
        const menuItem = document.getElementById(`super-menu-${t}`);

        if (section) {
          if (t === tabId) {
            section.classList.remove('hidden');
          } else {
            section.classList.add('hidden');
          }
        }

        if (btn) {
          if (t === tabId) {
            btn.className = "tab-btn flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold text-xs sm:text-sm transition bg-royal-700 text-white shadow-xs";
          } else {
            btn.className = "tab-btn flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium text-xs sm:text-sm text-slate-600 hover:text-royal-800 hover:bg-slate-100 transition";
          }
        }

        if (menuItem) {
          if (t === tabId) {
            menuItem.classList.add('active');
            menuItem.classList.remove('text-slate-700');
          } else {
            menuItem.classList.remove('active');
            menuItem.classList.add('text-slate-700');
          }
        }
      });

      if (tabId === 'recovery') {
        renderSuperRecoveryView();
      } else if (tabId === 'account') {
        loadSuperAccountProfile();
        renderSuperActivityHistory();
      }
    }

    // --- 4. RENDER USERS TABLE ---
    function renderUsersTable(filteredList = null) {
      const list = filteredList !== null ? filteredList : usersData;
      const tbody = document.getElementById('user-table-body');
      const emptyState = document.getElementById('users-empty-state');
      const shownCount = document.getElementById('users-shown-count');

      tbody.innerHTML = '';
      shownCount.textContent = list.length;

      if (list.length === 0) {
        emptyState.classList.remove('hidden');
        return;
      }
      emptyState.classList.add('hidden');

      list.forEach((u, index) => {
        const tr = document.createElement('tr');
        tr.className = "hover:bg-slate-50/80 transition group";

        // Role Badge Style
        let roleBadge = '';
        if (u.role === 'superadmin') {
          roleBadge = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-100 text-purple-800 border border-purple-200">
            <i class="fa-solid fa-crown text-[10px] text-purple-600"></i>
            <span>Super Admin</span>
          </span>`;
        } else if (u.role === 'director') {
          roleBadge = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
            <i class="fa-solid fa-user-tie text-[10px] text-amber-600"></i>
            <span>ผอ.สำนัก/ผู้อนุมัติ</span>
          </span>`;
        } else if (u.role === 'officer') {
          roleBadge = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-800 border border-blue-200">
            <i class="fa-solid fa-pen-nib text-[10px] text-blue-600"></i>
            <span>เจ้าหน้าที่สารบรรณ</span>
          </span>`;
        } else {
          roleBadge = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
            <i class="fa-solid fa-eye text-[10px] text-slate-500"></i>
            <span>ผู้ตรวจดูข้อมูล</span>
          </span>`;
        }

        // Permissions Chips
        const permLabels = {
          create_doc: "สร้างเอกสาร",
          approve_doc: "อนุมัติเอกสาร",
          publish_direct: "เผยแพร่ทันที",
          delete_doc: "ลบเอกสาร",
          manage_users: "จัดการสิทธิ์",
          view_audit: "ดู Audit"
        };
        const permsHtml = (u.permissions || []).map(p => 
          `<span class="inline-block px-1.5 py-0.5 rounded text-[10px] bg-slate-100 text-slate-700 font-medium">${permLabels[p] || p}</span>`
        ).join(' ') || '<span class="text-[11px] text-slate-400">อ่านเท่านั้น</span>';

        // Status Switch Toggle
        const isActive = u.status === 'active';
        const statusHtml = `
          <button onclick="toggleUserStatus('${u.id}')" title="คลิกเพื่อสลับสถานะ (เปิด/ระงับ)" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold transition ${
            isActive ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100'
          }">
            <span class="w-2 h-2 rounded-full ${isActive ? 'bg-emerald-500' : 'bg-rose-500'}"></span>
            <span>${isActive ? 'เปิดใช้งาน' : 'ถูกระงับ'}</span>
          </button>
        `;

        tr.innerHTML = `
          <td class="py-3 px-4 text-center font-bold text-slate-400">${index + 1}</td>
          
          <td class="py-3 px-4">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-slate-200 to-slate-100 border border-slate-300 text-slate-700 font-bold text-xs flex items-center justify-center flex-shrink-0">
                ${u.name.substring(0, 2)}
              </div>
              <div>
                <div class="font-bold text-slate-800 text-xs sm:text-sm hover:text-royal-700 cursor-pointer" onclick="editUser('${u.id}')">${u.name}</div>
                <div class="text-[11px] text-slate-500">${u.position}</div>
                <div class="text-[11px] text-royal-600 font-mono flex items-center gap-1 mt-0.5">
                  <i class="fa-solid fa-envelope text-[9px]"></i>
                  <span>${u.email}</span>
                  ${u.phone ? `<span class="text-slate-400 text-[10px] ml-1">(${u.phone})</span>` : ''}
                </div>
              </div>
            </div>
          </td>

          <td class="py-3 px-4">
            <span class="font-medium text-slate-800">${u.department}</span>
          </td>

          <td class="py-3 px-4">
            ${roleBadge}
          </td>

          <td class="py-3 px-4">
            <div class="flex flex-wrap gap-1 max-w-xs">
              ${permsHtml}
            </div>
          </td>

          <td class="py-3 px-4 text-center">
            ${statusHtml}
          </td>

          <td class="py-3 px-4 text-slate-500 text-[11px]">
            ${u.lastLogin || '-'}
          </td>

          <td class="py-3 px-4 text-center">
            <div class="flex items-center justify-center gap-1">
              <button onclick="editUser('${u.id}')" title="แก้ไขข้อมูลและสิทธิ์" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-royal-50 hover:text-royal-600 text-slate-600 flex items-center justify-center transition">
                <i class="fa-solid fa-pen-to-square text-xs"></i>
              </button>
              <button onclick="openResetPasswordModal('${u.id}')" title="รีเซ็ตรหัสผ่าน" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-amber-50 hover:text-amber-600 text-slate-600 flex items-center justify-center transition">
                <i class="fa-solid fa-key text-xs"></i>
              </button>
              <button onclick="deleteUser('${u.id}')" title="ลบผู้ใช้งาน" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-600 flex items-center justify-center transition">
                <i class="fa-solid fa-trash-can text-xs"></i>
              </button>
            </div>
          </td>
        `;

        tbody.appendChild(tr);
      });
    }

    // --- 5. FILTER USERS ---
    function filterUsers() {
      const q = document.getElementById('user-search-input').value.trim().toLowerCase();
      const roleFilter = document.getElementById('user-role-filter').value;
      const statusFilter = document.getElementById('user-status-filter').value;

      const filtered = usersData.filter(u => {
        const matchQ = !q || 
          u.name.toLowerCase().includes(q) || 
          u.email.toLowerCase().includes(q) || 
          u.department.toLowerCase().includes(q) || 
          u.position.toLowerCase().includes(q);

        const matchRole = roleFilter === 'all' || u.role === roleFilter;
        const matchStatus = statusFilter === 'all' || u.status === statusFilter;

        return matchQ && matchRole && matchStatus;
      });

      renderUsersTable(filtered);
    }

    // --- 6. USER MODAL: CREATE / EDIT ---
    function openCreateUserModal() {
      document.getElementById('user-modal-title').textContent = "เพิ่มผู้ใช้งานใหม่ในระบบ";
      document.getElementById('user-modal-icon').className = "fa-solid fa-user-plus text-amber-300";
      document.getElementById('form-user-id').value = "";
      document.getElementById('form-user-name').value = "";
      document.getElementById('form-user-position').value = "";
      document.getElementById('form-user-email').value = "";
      document.getElementById('form-user-phone').value = "";
      document.getElementById('form-user-dept').value = "สำนักบริหารกลาง";
      document.getElementById('form-user-status').value = "active";

      // Select Officer by default
      const officerRadio = document.querySelector('input[name="user_role"][value="officer"]');
      if (officerRadio) officerRadio.checked = true;
      applyRolePreset('officer');

      document.getElementById('modal-user-form').classList.remove('hidden');
    }

    function editUser(userId) {
      const user = usersData.find(u => u.id === userId);
      if (!user) return;

      document.getElementById('user-modal-title').textContent = `แก้ไขผู้ใช้งาน: ${user.name}`;
      document.getElementById('user-modal-icon').className = "fa-solid fa-user-pen text-amber-300";
      document.getElementById('form-user-id').value = user.id;
      document.getElementById('form-user-name').value = user.name;
      document.getElementById('form-user-position').value = user.position;
      document.getElementById('form-user-email').value = user.email;
      document.getElementById('form-user-phone').value = user.phone || "";
      document.getElementById('form-user-dept').value = user.department;
      document.getElementById('form-user-status').value = user.status;

      // Select role
      const radio = document.querySelector(`input[name="user_role"][value="${user.role}"]`);
      if (radio) radio.checked = true;

      // Set granular permissions
      const perms = user.permissions || [];
      document.getElementById('perm-create-doc').checked = perms.includes('create_doc');
      document.getElementById('perm-approve-doc').checked = perms.includes('approve_doc');
      document.getElementById('perm-publish-direct').checked = perms.includes('publish_direct');
      document.getElementById('perm-delete-doc').checked = perms.includes('delete_doc');
      document.getElementById('perm-manage-users').checked = perms.includes('manage_users');
      document.getElementById('perm-view-audit').checked = perms.includes('view_audit');

      document.getElementById('modal-user-form').classList.remove('hidden');
    }

    function closeUserModal() {
      document.getElementById('modal-user-form').classList.add('hidden');
    }

    function applyRolePreset(role) {
      const isSuper = role === 'superadmin';
      const isDirector = role === 'director';
      const isOfficer = role === 'officer';

      document.getElementById('perm-create-doc').checked = isSuper || isDirector || isOfficer;
      document.getElementById('perm-approve-doc').checked = isSuper || isDirector;
      document.getElementById('perm-publish-direct').checked = isSuper;
      document.getElementById('perm-delete-doc').checked = isSuper;
      document.getElementById('perm-manage-users').checked = isSuper;
      document.getElementById('perm-view-audit').checked = isSuper || isDirector;
    }

    function saveUserForm() {
      const id = document.getElementById('form-user-id').value;
      const name = document.getElementById('form-user-name').value.trim();
      const position = document.getElementById('form-user-position').value.trim();
      const email = document.getElementById('form-user-email').value.trim();
      const phone = document.getElementById('form-user-phone').value.trim();
      const dept = document.getElementById('form-user-dept').value;
      const status = document.getElementById('form-user-status').value;
      const role = document.querySelector('input[name="user_role"]:checked')?.value || 'officer';

      if (!name || !email || !position) {
        showToast('กรุณากรอกชื่อ-สกุล ตำแหน่ง และอีเมลให้ครบถ้วน', 'error');
        return;
      }

      // Collect permissions
      const perms = [];
      if (document.getElementById('perm-create-doc').checked) perms.push('create_doc');
      if (document.getElementById('perm-approve-doc').checked) perms.push('approve_doc');
      if (document.getElementById('perm-publish-direct').checked) perms.push('publish_direct');
      if (document.getElementById('perm-delete-doc').checked) perms.push('delete_doc');
      if (document.getElementById('perm-manage-users').checked) perms.push('manage_users');
      if (document.getElementById('perm-view-audit').checked) perms.push('view_audit');

      const roleNames = {
        superadmin: "ซุปเปอร์แอดมิน (Super Admin)",
        director: "ผอ.สำนัก / ผู้อนุมัติ",
        officer: "เจ้าหน้าที่สารบรรณ",
        viewer: "ผู้ตรวจดูข้อมูล"
      };

      if (id) {
        // Edit existing
        const idx = usersData.findIndex(u => u.id === id);
        if (idx !== -1) {
          usersData[idx] = {
            ...usersData[idx],
            name,
            position,
            email,
            phone,
            department: dept,
            status,
            role,
            roleName: roleNames[role],
            permissions: perms
          };
          addAuditLog('แก้ไขข้อมูลและสิทธิ์ผู้ใช้งาน', `${name} (${roleNames[role]})`);
          showToast(`บันทึกการแก้ไขข้อมูลของ "${name}" สำเร็จ`, 'success');
        }
      } else {
        // Create new
        const newId = "USR-" + String(usersData.length + 1).padStart(3, '0');
        const newUser = {
          id: newId,
          name,
          position,
          email,
          phone,
          department: dept,
          role,
          roleName: roleNames[role],
          permissions: perms,
          status,
          lastLogin: "ยังไม่เคยเข้าสู่ระบบ"
        };
        usersData.push(newUser);
        addAuditLog('สร้างบัญชีผู้ใช้งานใหม่', `${name} (${roleNames[role]})`);
        showToast(`เพิ่มผู้ใช้งาน "${name}" เข้าสู่ระบบเรียบร้อยแล้ว`, 'success');
      }

      saveUsersToStorage();
      renderUsersTable();
      updateKPICounters();
      closeUserModal();
    }

    // --- 7. TOGGLE USER STATUS & DELETE ---
    function toggleUserStatus(userId) {
      const idx = usersData.findIndex(u => u.id === userId);
      if (idx === -1) return;
      const user = usersData[idx];
      const newStatus = user.status === 'active' ? 'suspended' : 'active';
      user.status = newStatus;
      saveUsersToStorage();
      renderUsersTable();
      updateKPICounters();

      const actionText = newStatus === 'active' ? 'เปิดใช้งานบัญชี' : 'ระงับการใช้งานชั่วคราว';
      addAuditLog(actionText, `${user.name} (${user.id})`);
      showToast(`${actionText} ของ "${user.name}" สำเร็จ`, newStatus === 'active' ? 'success' : 'warning');
    }

    function deleteUser(userId) {
      const user = usersData.find(u => u.id === userId);
      if (!user) return;
      if (user.role === 'superadmin' && usersData.filter(u => u.role === 'superadmin').length <= 1) {
        showToast('ไม่สามารถลบ Super Admin บัญชีสุดท้ายของระบบได้', 'error');
        return;
      }

      if (confirm(`คุณแน่ใจหรือไม่ว่าต้องการลบบัญชีผู้ใช้งาน "${user.name}" ออกจากระบบอย่างถาวร?`)) {
        usersData = usersData.filter(u => u.id !== userId);
        saveUsersToStorage();
        renderUsersTable();
        updateKPICounters();
        addAuditLog('ลบบัญชีผู้ใช้งาน', `${user.name} (${userId})`);
        showToast(`ลบบัญชีผู้ใช้งาน "${user.name}" เรียบร้อยแล้ว`, 'info');
      }
    }

    // --- 8. RESET PASSWORD MODAL ---
    let targetResetUser = null;
    function openResetPasswordModal(userId) {
      targetResetUser = usersData.find(u => u.id === userId);
      if (!targetResetUser) return;

      document.getElementById('reset-pwd-user-name').textContent = `${targetResetUser.name} (${targetResetUser.email})`;
      // Generate random temporary password
      const randStr = Math.random().toString(36).slice(-6).toUpperCase();
      document.getElementById('reset-temp-password').value = `MOF#${randStr}!`;
      document.getElementById('modal-reset-pwd').classList.remove('hidden');
    }

    function closeResetPwdModal() {
      document.getElementById('modal-reset-pwd').classList.add('hidden');
    }

    function copyTempPassword() {
      const pwd = document.getElementById('reset-temp-password');
      pwd.select();
      navigator.clipboard.writeText(pwd.value);
      showToast('คัดลอกรหัสผ่านชั่วคราวแล้ว', 'success');
    }

    function confirmResetPassword() {
      if (!targetResetUser) return;
      const pwd = document.getElementById('reset-temp-password').value;
      addAuditLog('รีเซ็ตรหัสผ่านผู้ใช้งาน', `${targetResetUser.name} (รหัสผ่านชั่วคราวถูกสร้าง)`);
      showToast(`รีเซ็ตรหัสผ่านของ "${targetResetUser.name}" เรียบร้อยแล้ว ระบบได้ส่งข้อมูลไปยังอีเมล`, 'success');
      closeResetPwdModal();
    }

    // --- 9. MASTER DOCUMENTS TABLE ---
    function renderMasterDocsTable(filtered = null) {
      let docs = [];
      const stored = localStorage.getItem('vayupak_admin_docs');
      if (stored) {
        try { docs = JSON.parse(stored); } catch(e) {}
      }

      // If empty, fetch from documents.json and save to localStorage
      if (!docs || docs.length === 0) {
        fetch('assets/data/documents.json')
          .then(res => res.json())
          .then(data => {
            docs = data;
            localStorage.setItem('vayupak_admin_docs', JSON.stringify(docs));
            populateDocsTbody(filtered !== null ? filtered : docs);
          })
          .catch(() => populateDocsTbody([]));
      } else {
        populateDocsTbody(filtered !== null ? filtered : docs);
      }
    }

    function populateDocsTbody(docs) {
      const tbody = document.getElementById('master-docs-tbody');
      tbody.innerHTML = '';

      const catNames = {
        regulation: { name: "ระเบียบ/ข้อบังคับ", color: "text-blue-700 bg-blue-50 border-blue-200" },
        order: { name: "คำสั่งกระทรวงการคลัง", color: "text-amber-700 bg-amber-50 border-amber-200" },
        announcement: { name: "ประกาศกระทรวงการคลัง", color: "text-emerald-700 bg-emerald-50 border-emerald-200" },
        circular: { name: "หนังสือเวียนทั่วไป", color: "text-sky-700 bg-sky-50 border-sky-200" },
        "ประกาศ/คำสั่ง": { name: "ประกาศ/คำสั่ง", color: "text-amber-700 bg-amber-50 border-amber-200" },
        "แต่งตั้งคณะกรรมการ": { name: "แต่งตั้งคณะกรรมการ", color: "text-purple-700 bg-purple-50 border-purple-200" },
        "ฝึกอบรม/สัมมนา": { name: "ฝึกอบรม/สัมมนา", color: "text-rose-700 bg-rose-50 border-rose-200" },
        "หนังสือเวียนทั่วไป": { name: "หนังสือเวียนทั่วไป", color: "text-sky-700 bg-sky-50 border-sky-200" },
        "ระเบียบ/ข้อบังคับ": { name: "ระเบียบ/ข้อบังคับ", color: "text-blue-700 bg-blue-50 border-blue-200" }
      };

      docs.forEach((doc, idx) => {
        const tr = document.createElement('tr');
        tr.className = "hover:bg-slate-50 transition";
        const catInfo = catNames[doc.category] || { name: doc.category, color: "text-slate-700 bg-slate-50 border-slate-200" };

        const isLink = doc.doc_type === 'link';
        const docNo = doc.doc_number || doc.doc_no || '-';
        const docDate = doc.date_th || doc.date || '-';
        const targetId = doc.id !== undefined ? doc.id : idx;

        tr.innerHTML = `
          <td class="py-3 px-4 text-center font-bold text-slate-400">${idx + 1}</td>
          
          <td class="py-3 px-4 whitespace-nowrap">
            <div class="font-bold text-slate-800 font-mono">${docNo}</div>
            <div class="text-[11px] text-slate-400">${docDate}</div>
          </td>

          <td class="py-3 px-4">
            <div class="font-semibold text-slate-800 line-clamp-1 hover:text-royal-700 cursor-pointer" onclick="openSuperAdminEditDoc('${targetId}')" title="คลิกเพื่อแก้ไขข้อมูลเอกสาร">${doc.title}</div>
            <div class="text-[11px] text-slate-400 line-clamp-1">${doc.description || '-'}</div>
          </td>

          <td class="py-3 px-4">
            <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold border ${catInfo.color}">
              ${catInfo.name}
            </span>
          </td>

          <td class="py-3 px-4 text-slate-600 text-[11px]">
            ${doc.department || 'สำนักงานปลัดกระทรวงการคลัง'}
          </td>

          <td class="py-3 px-4 text-center">
            ${isLink ? 
              `<span class="inline-flex items-center gap-1 text-[11px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-md"><i class="fa-solid fa-link"></i> ลิงก์</span>` : 
              `<span class="inline-flex items-center gap-1 text-[11px] text-rose-700 font-semibold bg-rose-50 px-2 py-0.5 rounded-md"><i class="fa-solid fa-file-pdf"></i> ไฟล์</span>`
            }
          </td>

          <td class="py-3 px-4 text-center">
            <span class="inline-flex items-center gap-1 text-[11px] ${doc.is_published !== false ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-slate-500 bg-slate-100 border-slate-200'} font-semibold border px-2 py-0.5 rounded-full">
              <span class="w-1.5 h-1.5 rounded-full ${doc.is_published !== false ? 'bg-emerald-500' : 'bg-slate-400'}"></span>
              <span>${doc.is_published !== false ? 'เผยแพร่แล้ว' : 'ฉบับร่าง'}</span>
            </span>
          </td>

          <td class="py-3 px-4 text-center">
            <div class="flex items-center justify-center gap-1">
              <!-- Edit Document Button -->
              <button onclick="openSuperAdminEditDoc('${targetId}')" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไขเอกสาร (Super Admin)">
                <i class="fa-solid fa-pen-to-square text-[11px]"></i>
              </button>

              <!-- View File / Link Button -->
              ${isLink ? `
                <a href="${doc.link_url || '#'}" target="_blank" class="w-7 h-7 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 flex items-center justify-center transition" title="เปิดลิงก์ภายนอก">
                  <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
              ` : `
                <button type="button" onclick="previewSuperAdminDocById('${targetId}')" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-royal-50 hover:text-royal-600 text-slate-600 flex items-center justify-center transition cursor-pointer" title="เปิดดูเอกสารตัวอย่าง">
                  <i class="fa-solid fa-eye text-[11px]"></i>
                </button>
              `}

              <!-- Pin Button -->
              <button onclick="toggleDocPin('${targetId}')" class="w-7 h-7 rounded-lg ${doc.is_pinned ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600'} hover:bg-amber-50 hover:text-amber-600 flex items-center justify-center transition" title="ปักหมุดเอกสารเด่น">
                <i class="fa-solid fa-thumbtack text-[10px]"></i>
              </button>

              <!-- Delete Button -->
              <button onclick="confirmDeleteMasterDoc('${targetId}')" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบเอกสาร">
                <i class="fa-solid fa-trash-can text-[10px]"></i>
              </button>
            </div>
          </td>
        `;
        tbody.appendChild(tr);
      });

      document.getElementById('badge-docs-count').textContent = docs.length;
      document.getElementById('stat-total-docs').textContent = docs.length;
    }

    // --- SUPER ADMIN DOCUMENT EDIT LOGIC & FILE MANAGEMENT ---
    let currentSuperEditDoc = null;
    let selectedSuperNewFile = null;
    let selectedSuperNewFileDataUrl = null;

    function openCreateDocView() {
      window.location.href = 'admin.php?action=create';
    }

    function openSuperAdminEditDoc(docId) {
      let docs = [];
      try {
        docs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
      } catch(e) {}

      const doc = docs.find(d => String(d.id) === String(docId));
      if (!doc) {
        showToast('ไม่พบข้อมูลเอกสารในระบบ', 'error');
        return;
      }

      currentSuperEditDoc = doc;
      selectedSuperNewFile = null;
      selectedSuperNewFileDataUrl = null;

      // Populate Inputs
      document.getElementById('super-edit-doc-id').value = doc.id;
      document.getElementById('super-edit-doc-no').value = doc.doc_no || doc.doc_number || '';
      document.getElementById('super-edit-doc-date').value = doc.date_th || doc.date || '';
      document.getElementById('super-edit-doc-title').value = doc.title || '';

      // Normalize category
      const catMap = {
        'regulation': 'ระเบียบ/ข้อบังคับ',
        'order': 'ประกาศ/คำสั่ง',
        'announcement': 'ประกาศ/คำสั่ง',
        'circular': 'หนังสือเวียนทั่วไป'
      };
      const catVal = catMap[doc.category] || doc.category || 'หนังสือเวียนทั่วไป';
      document.getElementById('super-edit-doc-category').value = catVal;

      document.getElementById('super-edit-doc-dept').value = doc.department || 'สำนักงานปลัดกระทรวงการคลัง';
      document.getElementById('super-edit-doc-urgency').value = doc.urgency || 'ปกติ';
      
      const docType = doc.doc_type || 'file';
      document.getElementById('super-edit-doc-type').value = docType;
      document.getElementById('super-edit-link-url').value = doc.link_url || '';
      toggleSuperEditType(docType);

      // Reset replacement file upload zone
      const replaceZone = document.getElementById('super-edit-replace-zone');
      if (replaceZone) replaceZone.classList.add('hidden');
      const newFileInfo = document.getElementById('super-edit-new-file-info');
      if (newFileInfo) newFileInfo.classList.add('hidden');
      const fileInput = document.getElementById('super-edit-file-input');
      if (fileInput) fileInput.value = '';

      // Populate file details into Edit Modal
      const fileName = doc.file_name || (doc.title ? (doc.title.substring(0, 45) + '.pdf') : 'เอกสารหนังสือเวียน.pdf');
      const fileSize = doc.file_size || '2.4 MB';
      const fileUploader = doc.created_by || 'เจ้าหน้าที่สารบรรณ';
      
      const fileNameEl = document.getElementById('super-edit-file-name');
      if (fileNameEl) fileNameEl.textContent = fileName;
      const fileSizeEl = document.getElementById('super-edit-file-size');
      if (fileSizeEl) fileSizeEl.textContent = fileSize;
      const fileUploaderEl = document.getElementById('super-edit-file-uploader');
      if (fileUploaderEl) fileUploaderEl.textContent = `แนบโดย: ${fileUploader}`;

      const downloadBtn = document.getElementById('super-edit-file-download-btn');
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
          downloadBtn.onclick = () => previewSuperEditCurrentDoc();
        }
      }

      document.getElementById('super-edit-doc-period').value = doc.period || '';
      document.getElementById('super-edit-doc-desc').value = doc.description || '';
      document.getElementById('super-edit-doc-scope').value = doc.display_scope || 'both';
      document.getElementById('super-edit-doc-approval').value = doc.approval_status || 'approved';
      document.getElementById('super-edit-doc-published').checked = doc.is_published !== false;
      document.getElementById('super-edit-doc-pinned').checked = !!doc.is_pinned;
      document.getElementById('super-edit-audit-note').value = '';

      document.getElementById('modal-superadmin-edit-doc').classList.remove('hidden');
    }

    function closeSuperAdminEditDocModal() {
      document.getElementById('modal-superadmin-edit-doc').classList.add('hidden');
    }

    function toggleSuperEditType(type) {
      const linkRow = document.getElementById('super-edit-link-row');
      const fileSec = document.getElementById('super-edit-file-section');
      if (type === 'link') {
        if (linkRow) linkRow.classList.remove('hidden');
        if (fileSec) fileSec.classList.add('hidden');
      } else {
        if (linkRow) linkRow.classList.add('hidden');
        if (fileSec) fileSec.classList.remove('hidden');
      }
    }

    // --- FILE REPLACEMENT IN SUPER ADMIN ---
    function toggleSuperFileReplaceZone() {
      const zone = document.getElementById('super-edit-replace-zone');
      if (zone) zone.classList.toggle('hidden');
    }

    function handleSuperFileSelect(e) {
      const file = e.target.files && e.target.files[0];
      if (file) {
        selectedSuperNewFile = file;
        const nameEl = document.getElementById('super-edit-new-file-name');
        const sizeEl = document.getElementById('super-edit-new-file-size');
        const box = document.getElementById('super-edit-new-file-info');

        if (nameEl) nameEl.textContent = file.name;
        if (sizeEl) sizeEl.textContent = `${(file.size / (1024 * 1024)).toFixed(1)} MB (เตรียมแทนที่ไฟล์เดิมเมื่อกดบันทึก)`;
        if (box) box.classList.remove('hidden');

        const reader = new FileReader();
        reader.onload = function(evt) {
          selectedSuperNewFileDataUrl = evt.target.result;
        };
        reader.readAsDataURL(file);
      }
    }

    function cancelSuperFileReplace() {
      selectedSuperNewFile = null;
      selectedSuperNewFileDataUrl = null;
      const input = document.getElementById('super-edit-file-input');
      if (input) input.value = '';
      const box = document.getElementById('super-edit-new-file-info');
      if (box) box.classList.add('hidden');
    }

    // --- DOCUMENT VIEWER PREVIEW MODAL ---
    function previewSuperEditCurrentDoc() {
      if (currentSuperEditDoc) {
        renderSuperPreviewDoc(currentSuperEditDoc);
      }
    }

    function previewSuperAdminDocById(docId) {
      let docs = [];
      try {
        docs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
      } catch(e) {}
      const doc = docs.find(d => String(d.id) === String(docId));
      if (doc) {
        renderSuperPreviewDoc(doc);
      } else {
        showToast('ไม่พบข้อมูลเอกสารในระบบ', 'error');
      }
    }

    function renderSuperPreviewDoc(doc) {
      const modal = document.getElementById('modal-super-preview-doc');
      const iframeWrapper = document.getElementById('super-preview-iframe-wrapper');
      const iframe = document.getElementById('super-preview-iframe');
      const paper = document.getElementById('super-preview-paper');
      const dlBtn = document.getElementById('super-preview-download-btn');
      const typeBadge = document.getElementById('super-preview-type-badge');

      document.getElementById('super-paper-dept').textContent = doc.department || 'สำนักงานปลัดกระทรวงการคลัง';
      document.getElementById('super-paper-doc-no').textContent = doc.doc_no || doc.doc_number || '-';
      document.getElementById('super-paper-date').textContent = doc.date_th || doc.date || '4 พ.ย. 2569';
      document.getElementById('super-paper-title').textContent = doc.title || 'เอกสารราชการ';
      document.getElementById('super-paper-desc').textContent = doc.description || 'ข้อความและรายละเอียดตามเอกสารที่แนบ';
      
      const periodBox = document.getElementById('super-paper-period-container');
      const periodText = document.getElementById('super-paper-period-text');
      if (doc.period) {
        periodText.textContent = doc.period;
        periodBox.classList.remove('hidden');
      } else {
        periodBox.classList.add('hidden');
      }

      // Check if uploaded file DataURL exists
      if (doc.file_data_url) {
        typeBadge.textContent = 'PDF Document Attachment';
        iframeWrapper.classList.remove('hidden');
        paper.classList.add('hidden');
        iframe.src = doc.file_data_url;
        dlBtn.href = doc.file_data_url;
        dlBtn.setAttribute('download', doc.file_name || 'document.pdf');
      } else {
        typeBadge.textContent = 'บันทึกข้อความราชการ (ตราครุฑ)';
        iframeWrapper.classList.add('hidden');
        paper.classList.remove('hidden');
        dlBtn.href = doc.file_url || '#';
        dlBtn.setAttribute('download', (doc.doc_no || 'doc') + '.pdf');
      }

      modal.classList.remove('hidden');
    }

    function closeSuperPreviewModal() {
      document.getElementById('modal-super-preview-doc').classList.add('hidden');
      const iframe = document.getElementById('super-preview-iframe');
      if (iframe) iframe.src = '';
    }

    function saveSuperAdminEditDoc() {
      const docId = document.getElementById('super-edit-doc-id').value;
      if (!docId) return;

      let docs = [];
      try {
        docs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
      } catch(e) {}

      const idx = docs.findIndex(d => String(d.id) === String(docId));
      if (idx === -1) {
        showToast('ไม่พบเอกสารที่ต้องการแก้ไข', 'error');
        return;
      }

      const docNo = document.getElementById('super-edit-doc-no').value.trim();
      const dateVal = document.getElementById('super-edit-doc-date').value.trim();
      const title = document.getElementById('super-edit-doc-title').value.trim();
      const category = document.getElementById('super-edit-doc-category').value;
      const dept = document.getElementById('super-edit-doc-dept').value;
      const urgency = document.getElementById('super-edit-doc-urgency').value;
      const docType = document.getElementById('super-edit-doc-type').value;
      const linkUrl = document.getElementById('super-edit-link-url').value.trim();
      const period = document.getElementById('super-edit-doc-period').value.trim();
      const desc = document.getElementById('super-edit-doc-desc').value.trim();
      const scope = document.getElementById('super-edit-doc-scope').value;
      const approvalStatus = document.getElementById('super-edit-doc-approval').value;
      const isPublished = document.getElementById('super-edit-doc-published').checked;
      const isPinned = document.getElementById('super-edit-doc-pinned').checked;
      const auditNote = document.getElementById('super-edit-audit-note').value.trim();

      if (!docNo || !title) {
        showToast('กรุณาระบุเลขที่หนังสือและชื่อเอกสารให้ครบถ้วน', 'error');
        return;
      }

      // If new file was selected, update file fields
      let updatedFileName = docs[idx].file_name;
      let updatedFileSize = docs[idx].file_size;
      let updatedFileDataUrl = docs[idx].file_data_url;
      let updatedFileUrl = docs[idx].file_url;

      if (selectedSuperNewFile && selectedSuperNewFileDataUrl) {
        updatedFileName = selectedSuperNewFile.name;
        updatedFileSize = `${(selectedSuperNewFile.size / (1024 * 1024)).toFixed(1)} MB`;
        updatedFileDataUrl = selectedSuperNewFileDataUrl;
        updatedFileUrl = selectedSuperNewFileDataUrl;
      }

      docs[idx] = {
        ...docs[idx],
        doc_no: docNo,
        doc_number: docNo,
        title: title,
        category: category,
        category_label: category,
        department: dept,
        urgency: urgency,
        doc_type: docType,
        link_url: linkUrl,
        file_name: updatedFileName,
        file_size: updatedFileSize,
        file_data_url: updatedFileDataUrl,
        file_url: updatedFileUrl,
        period: period,
        description: desc,
        date: dateVal || docs[idx].date,
        date_th: dateVal || docs[idx].date_th,
        display_scope: scope,
        approval_status: approvalStatus,
        is_published: isPublished,
        is_pinned: isPinned,
        updated_at: dateVal || '10 พ.ย. 2569',
        updated_by: 'ดร.วิทวัส พัฒนพงศ์ (Super Admin)'
      };

      localStorage.setItem('vayupak_admin_docs', JSON.stringify(docs));

      // Also sync to Director docs
      try {
        let dirDocs = JSON.parse(localStorage.getItem('vayupak_director_docs') || '[]');
        const dIdx = dirDocs.findIndex(d => String(d.id) === String(docId));
        if (dIdx !== -1) {
          dirDocs[dIdx] = {
            ...dirDocs[dIdx],
            doc_no: docNo,
            title: title,
            category: category,
            category_label: category,
            department: dept,
            urgency: urgency,
            doc_type: docType,
            link_url: linkUrl,
            file_name: updatedFileName,
            file_size: updatedFileSize,
            file_data_url: updatedFileDataUrl,
            file_url: updatedFileUrl,
            period: period,
            description: desc,
            approval_status: approvalStatus,
            is_published: isPublished
          };
          localStorage.setItem('vayupak_director_docs', JSON.stringify(dirDocs));
        }
      } catch(e) {}

      addAuditLog('แก้ไขข้อมูลเอกสาร (Super Admin Master Edit)', `${title} (${docNo}) - ${auditNote || 'บันทึกการแก้ไขโดยผู้ดูแลระบบ'}`);
      closeSuperAdminEditDocModal();
      renderMasterDocsTable();
      showToast(`บันทึกการแก้ไขเอกสาร "${docNo}" เรียบร้อยแล้ว`, 'success');
    }

    function confirmDeleteMasterDoc(docId) {
      let docs = [];
      try {
        docs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
      } catch(e) {}

      const doc = docs.find(d => String(d.id) === String(docId));
      if (!doc) return;

      const docNo = doc.doc_no || doc.doc_number || docId;
      if (confirm(`คุณแน่ใจหรือไม่ว่าต้องการลบเอกสาร "${doc.title}" (${docNo}) ย้ายไปยังถังขยะ?`)) {
        // Move to trash
        try {
          const now = new Date();
          const thaiMonths = ["ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
          const dateStr = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${now.getFullYear() + 543}`;
          let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
          trash.unshift({ ...doc, deleted_at: dateStr, deleted_by: 'Super Admin' });
          localStorage.setItem('vayupak_trash_docs', JSON.stringify(trash));
        } catch(e) {}

        docs = docs.filter(d => String(d.id) !== String(docId));
        localStorage.setItem('vayupak_admin_docs', JSON.stringify(docs));

        try {
          let dirDocs = JSON.parse(localStorage.getItem('vayupak_director_docs') || '[]');
          dirDocs = dirDocs.filter(d => String(d.id) !== String(docId));
          localStorage.setItem('vayupak_director_docs', JSON.stringify(dirDocs));
        } catch(e) {}

        addAuditLog('ลบเอกสารระบบ (Super Admin Master Delete)', `${doc.title} (${docNo})`);
        renderMasterDocsTable();
        showToast(`ย้ายเอกสารไปยังถังขยะเรียบร้อยแล้ว สามารถกู้คืนได้ที่เมนูตั้งค่าบัญชี`, 'info');
      }
    }

    function deleteCurrentSuperDoc() {
      const docId = document.getElementById('super-edit-doc-id').value;
      if (!docId) return;
      closeSuperAdminEditDocModal();
      confirmDeleteMasterDoc(docId);
    }

    function filterMasterDocs() {
      const q = document.getElementById('doc-master-search').value.trim().toLowerCase();
      const cat = document.getElementById('doc-master-category-filter').value;
      const dept = document.getElementById('doc-master-dept-filter').value;

      let docs = [];
      const stored = localStorage.getItem('vayupak_admin_docs');
      if (stored) {
        try { docs = JSON.parse(stored); } catch(e) {}
      }

      const filtered = docs.filter(d => {
        const matchQ = !q || (d.title && d.title.toLowerCase().includes(q)) || (d.doc_number && d.doc_number.toLowerCase().includes(q));
        const matchCat = cat === 'all' || d.category === cat;
        const matchDept = dept === 'all' || (d.department && d.department.includes(dept));
        return matchQ && matchCat && matchDept;
      });

      populateDocsTbody(filtered);
    }

    function toggleDocPin(docId) {
      showToast('ปรับสถานะการปักหมุดเอกสารเด่นเรียบร้อยแล้ว', 'success');
      addAuditLog('ปักหมุดเอกสารเด่น', `เอกสาร ID: ${docId}`);
    }

    // --- 10. AUDIT TRAIL LOGS ---
    function renderAuditLogsTable() {
      const tbody = document.getElementById('audit-table-body');
      tbody.innerHTML = '';

      auditLogs.forEach(log => {
        const tr = document.createElement('tr');
        tr.className = "hover:bg-slate-50 transition";
        tr.innerHTML = `
          <td class="py-2.5 px-4 font-mono text-[11px] text-slate-500">${log.time}</td>
          <td class="py-2.5 px-4 font-semibold text-slate-800">${log.user}</td>
          <td class="py-2.5 px-4 font-medium text-slate-700">${log.action}</td>
          <td class="py-2.5 px-4 text-slate-600 font-mono text-[11px]">${log.target}</td>
          <td class="py-2.5 px-4 font-mono text-slate-400 text-[11px]">${log.ip}</td>
          <td class="py-2.5 px-4 text-center">
            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
              สำเร็จ (200 OK)
            </span>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    function exportAuditLog() {
      let csvContent = "data:text/csv;charset=utf-8,Time,User,Action,Target,IP,Status\n";
      auditLogs.forEach(l => {
        csvContent += `"${l.time}","${l.user}","${l.action}","${l.target}","${l.ip}","${l.status}"\n`;
      });
      const encodedUri = encodeURI(csvContent);
      const link = document.createElement("a");
      link.setAttribute("href", encodedUri);
      link.setAttribute("download", `mof_security_audit_${Date.now()}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      showToast('ดาวน์โหลดรายงานประวัติความปลอดภัย CSV สำเร็จ', 'success');
    }

    // --- 11. KPI COUNTERS ---
    function updateKPICounters() {
      const totalUsers = usersData.length;
      const activeUsers = usersData.filter(u => u.status === 'active').length;
      const suspendedUsers = usersData.filter(u => u.status === 'suspended').length;

      document.getElementById('stat-total-users').textContent = totalUsers;
      document.getElementById('badge-users-count').textContent = totalUsers;
    }

    // --- 12. TOAST NOTIFICATION UTILITY ---
    function showToast(message, type = 'info') {
      const container = document.getElementById('toast-container');
      const toast = document.createElement('div');
      
      let bgStyle = 'bg-slate-800 text-white';
      let icon = 'fa-info-circle text-sky-400';
      if (type === 'success') {
        bgStyle = 'bg-emerald-900 border border-emerald-500/40 text-emerald-50';
        icon = 'fa-check-circle text-emerald-400';
      } else if (type === 'error') {
        bgStyle = 'bg-rose-900 border border-rose-500/40 text-rose-50';
        icon = 'fa-triangle-exclamation text-rose-400';
      } else if (type === 'warning') {
        bgStyle = 'bg-amber-900 border border-amber-500/40 text-amber-50';
        icon = 'fa-circle-exclamation text-amber-400';
      }

      toast.className = `${bgStyle} px-4 py-3 rounded-2xl shadow-xl flex items-center gap-3 text-xs sm:text-sm font-medium animate-in fade-in slide-in-from-bottom duration-200 pointer-events-auto`;
      toast.innerHTML = `
        <i class="fa-solid ${icon} text-base flex-shrink-0"></i>
        <span>${message}</span>
      `;

      container.appendChild(toast);
      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
      }, 3500);
    }

    // =======================================================
    // SUPER ADMIN ACCOUNT SETTINGS FUNCTIONS
    // =======================================================
    function loadSuperAccountProfile() {
      const users = JSON.parse(localStorage.getItem('vayupak_users') || '[]');
      const currentUser = users.find(u => u.role === 'superadmin') || {
        name: 'ดร.สมชาย วงศ์สุวรรณ',
        username: 'superadmin',
        email: 'superadmin@mof.go.th',
        phone: '02-273-9000 ต่อ 101',
        department: 'สำนักงานปลัดกระทรวงการคลัง',
        position: 'ผู้ดูแลระบบสารสนเทศสูงสุด (Super Admin)',
        roleName: 'ผู้ดูแลระบบสูงสุด'
      };
      const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
      setVal('super-account-fullname', currentUser.name);
      setVal('super-account-username', currentUser.username || 'superadmin');
      setVal('super-account-email', currentUser.email);
      setVal('super-account-phone', currentUser.phone);
      setVal('super-account-department', currentUser.department);
      setVal('super-account-position', currentUser.position);

      const avatarEl = document.getElementById('super-account-avatar');
      const nameEl = document.getElementById('super-account-display-name');
      const roleEl = document.getElementById('super-account-display-role');
      if (avatarEl) avatarEl.textContent = (currentUser.name || 'S').charAt(0).toUpperCase();
      if (nameEl) nameEl.textContent = currentUser.name || '-';
      if (roleEl) roleEl.textContent = currentUser.roleName || currentUser.position || '-';
    }

    function saveSuperAccountProfile() {
      const fullname = document.getElementById('super-account-fullname').value.trim();
      if (!fullname) { showNotification('กรุณาระบุชื่อ–นามสกุล', 'warning'); return; }

      let users = JSON.parse(localStorage.getItem('vayupak_users') || '[]');
      const idx = users.findIndex(u => u.role === 'superadmin');
      const updatedUser = {
        id: idx >= 0 ? users[idx].id : Date.now(),
        name: fullname,
        username: document.getElementById('super-account-username').value.trim(),
        email: document.getElementById('super-account-email').value.trim(),
        phone: document.getElementById('super-account-phone').value.trim(),
        department: document.getElementById('super-account-department').value,
        position: document.getElementById('super-account-position').value.trim(),
        role: 'superadmin',
        roleName: 'ผู้ดูแลระบบสูงสุด',
        status: 'active'
      };
      if (idx >= 0) users[idx] = { ...users[idx], ...updatedUser };
      else users.push(updatedUser);
      localStorage.setItem('vayupak_users', JSON.stringify(users));

      addAuditLog('แก้ไขโปรไฟล์', `แก้ไขข้อมูลบัญชี Super Admin: ${fullname}`);

      const avatarEl = document.getElementById('super-account-avatar');
      const nameEl = document.getElementById('super-account-display-name');
      if (avatarEl) avatarEl.textContent = fullname.charAt(0).toUpperCase();
      if (nameEl) nameEl.textContent = fullname;

      showNotification('บันทึกข้อมูลโปรไฟล์ Super Admin สำเร็จแล้ว', 'success');
    }

    function renderSuperActivityHistory() {
      const tbody = document.getElementById('super-activity-history-tbody');
      if (!tbody) return;
      const logs = JSON.parse(localStorage.getItem('vayupak_audit_logs') || '[]');

      if (logs.length === 0) {
        tbody.innerHTML = `<tr><td colspan="4" class="text-center py-10 text-slate-400 text-xs">
          <i class="fa-solid fa-clock-rotate-left text-2xl mb-2 block opacity-30"></i>ยังไม่มีประวัติการใช้งาน</td></tr>`;
        return;
      }

      const actionColor = {
        'เพิ่ม': 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'สร้าง': 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'อนุมัติ': 'bg-emerald-100 text-emerald-700 border-emerald-200',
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
          <td class="px-4 py-3 text-xs font-semibold text-slate-700">${escapeHtml(log.user || 'ระบบ')}</td>
          <td class="px-4 py-3">
            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-semibold border ${cls}">${escapeHtml(log.action || '-')}</span>
          </td>
          <td class="px-4 py-3 text-xs text-slate-700 font-doc max-w-xs truncate" title="${escapeHtml(log.detail || '')}">${escapeHtml(log.detail || '-')}</td>
        </tr>`;
      }).join('');
      tbody.innerHTML = rows;
    }

    // =======================================================
    // MASTER DOCUMENT RECOVERY FUNCTIONS (SUPER ADMIN)
    // สามารถกู้คืนเอกสารของทุกคนในระบบ ทุกสำนักและทุกหน่วยงาน
    // =======================================================
    let superTrashSearch = '';
    let superTrashDept = 'all';
    let superTrashRole = 'all';

    function applySuperTrashFilters() {
      const searchEl = document.getElementById('super-trash-search');
      const deptEl = document.getElementById('super-trash-dept-filter');
      const roleEl = document.getElementById('super-trash-role-filter');

      superTrashSearch = searchEl ? searchEl.value.trim().toLowerCase() : '';
      superTrashDept = deptEl ? deptEl.value : 'all';
      superTrashRole = roleEl ? roleEl.value : 'all';

      renderSuperRecoveryView();
    }

    function updateSuperRecoveryBadge() {
      const trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      const navBadge = document.getElementById('badge-super-recovery-count');
      if (navBadge) {
        navBadge.textContent = trash.length;
        if (trash.length > 0) {
          navBadge.className = 'bg-rose-500 text-white text-[11px] px-2 py-0.5 rounded-full font-bold animate-pulse';
        } else {
          navBadge.className = 'bg-slate-100 text-slate-600 text-[11px] px-2 py-0.5 rounded-full font-bold';
        }
      }
    }

    function renderSuperRecoveryView() {
      const tbody = document.getElementById('super-trash-table-body');
      const emptyBox = document.getElementById('super-trash-empty');
      const summaryText = document.getElementById('super-trash-table-summary');
      if (!tbody) return;

      const trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      updateSuperRecoveryBadge();

      // Update 4 KPI stats
      const statTotal = document.getElementById('stat-super-trash-total');
      const statOfficer = document.getElementById('stat-super-trash-officer');
      const statDirector = document.getElementById('stat-super-trash-director');
      const statAdmin = document.getElementById('stat-super-trash-admin');

      if (statTotal) statTotal.textContent = trash.length;
      if (statOfficer) statOfficer.textContent = trash.filter(d => (d.deleted_by || '').includes('เจ้าหน้าที่') || (d.created_by || '').includes('Wiwanthanee') || (d.deleted_by || '').includes('Wiwanthanee')).length;
      if (statDirector) statDirector.textContent = trash.filter(d => (d.deleted_by || '').includes('ผอ') || (d.deleted_by || '').includes('ปริญญา')).length;
      if (statAdmin) statAdmin.textContent = trash.filter(d => (d.deleted_by || '').includes('Super Admin')).length;

      // Filter trash documents
      const filtered = trash.filter(doc => {
        if (superTrashDept !== 'all' && (doc.department || '') !== superTrashDept) return false;
        if (superTrashRole !== 'all') {
          const by = (doc.deleted_by || '') + ' ' + (doc.created_by || '');
          if (!by.toLowerCase().includes(superTrashRole.toLowerCase())) return false;
        }
        if (superTrashSearch) {
          const matchTitle = (doc.title || '').toLowerCase().includes(superTrashSearch);
          const matchNo = (doc.doc_no || doc.doc_number || '').toLowerCase().includes(superTrashSearch);
          const matchDept = (doc.department || '').toLowerCase().includes(superTrashSearch);
          const matchBy = (doc.deleted_by || '').toLowerCase().includes(superTrashSearch);
          if (!matchTitle && !matchNo && !matchDept && !matchBy) return false;
        }
        return true;
      });

      if (summaryText) summaryText.textContent = `พบเอกสารในถังขยะ ${filtered.length} รายการ (จากทั้งหมด ${trash.length} รายการในระบบ)`;

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        if (emptyBox) emptyBox.classList.remove('hidden');
        return;
      }
      if (emptyBox) emptyBox.classList.add('hidden');

      let html = '';
      filtered.forEach((doc, idx) => {
        const docNo = doc.doc_no || doc.doc_number || '-';
        const docDate = doc.deleted_at || doc.date_th || doc.date || '-';
        const deletedBy = doc.deleted_by || doc.created_by || 'ผู้ใช้งานในระบบ';

        // Deleted by badge style
        let roleBadge = '<span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">ผู้ใช้งาน</span>';
        if (deletedBy.includes('Super Admin')) {
          roleBadge = '<span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-full bg-purple-100 text-purple-700 border border-purple-200 font-bold"><i class="fa-solid fa-shield-halved text-[9px]"></i> Super Admin</span>';
        } else if (deletedBy.includes('ผอ')) {
          roleBadge = '<span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200 font-bold"><i class="fa-solid fa-user-tie text-[9px]"></i> ผอ.สำนัก</span>';
        } else if (deletedBy.includes('เจ้าหน้าที่') || deletedBy.includes('Wiwanthanee')) {
          roleBadge = '<span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-full bg-sky-100 text-sky-800 border border-sky-200 font-bold"><i class="fa-solid fa-user-pen text-[9px]"></i> เจ้าหน้าที่สารบรรณ</span>';
        }

        html += `
          <tr class="hover:bg-slate-50/80 transition">
            <td class="py-3 px-3 text-center text-slate-400 font-mono text-[11px]">${idx + 1}</td>
            <td class="py-3 px-4">
              <div class="flex items-center gap-2 mb-1 flex-wrap">
                <span class="font-mono font-bold text-royal-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200 text-[11px]">
                  ${escapeHtml(docNo)}
                </span>
                <span class="text-slate-400 text-[10px]">หมวด: ${escapeHtml(doc.category || 'ทั่วไป')}</span>
              </div>
              <div class="font-bold text-slate-900 text-xs sm:text-sm font-doc line-clamp-2 leading-snug">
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
            <td class="py-3 px-3">
              <span class="inline-block text-xs font-semibold text-slate-800 bg-slate-50 px-2 py-1 rounded-lg border border-slate-200">
                ${escapeHtml(doc.department || 'ไม่ระบุหน่วยงาน')}
              </span>
            </td>
            <td class="py-3 px-3">
              <div class="font-medium text-slate-800 text-xs">${escapeHtml(deletedBy)}</div>
              <div class="mt-0.5">${roleBadge}</div>
            </td>
            <td class="py-3 px-3 text-center whitespace-nowrap">
              <span class="text-[11px] text-rose-600 font-semibold flex items-center justify-center gap-1">
                <i class="fa-regular fa-calendar-xmark text-[10px]"></i>
                <span>${escapeHtml(docDate)}</span>
              </span>
            </td>
            <td class="py-3 px-4 text-center whitespace-nowrap">
              <div class="flex items-center justify-center gap-2">
                <button type="button" onclick="superRecoverDoc('${escapeHtml(String(doc.id))}')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-xs transition flex items-center gap-1.5" title="กู้คืนเอกสารนี้กลับสู่ระบบ">
                  <i class="fa-solid fa-rotate-left"></i>
                  <span>กู้คืนสู่ระบบ</span>
                </button>
                <button type="button" onclick="superPermanentDelete('${escapeHtml(String(doc.id))}')" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold transition flex items-center gap-1" title="ลบถาวร">
                  <i class="fa-solid fa-trash"></i>
                  <span>ลบถาวร</span>
                </button>
              </div>
            </td>
          </tr>
        `;
      });

      tbody.innerHTML = html;
    }

    function superRecoverDoc(id) {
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
      addAuditLog('กู้คืนเอกสารระบบ (Super Admin)', `กู้คืนเอกสาร: ${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'}) ของหน่วยงาน ${doc.department || '-'}`);
      renderSuperRecoveryView();
      loadDocsData();
      showNotification(`กู้คืนเอกสาร "${doc.title || ''}" (${doc.department || ''}) กลับเข้าสู่ระบบสำเร็จแล้ว`, 'success');
    }

    function superPermanentDelete(id) {
      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      const idx = trash.findIndex(d => String(d.id) === String(id));
      if (idx < 0) return;
      const doc = trash[idx];
      if (!confirm(`ยืนยันการลบเอกสาร "${doc.title || ''}" ออกจากระบบอย่างถาวร? การกระทำนี้ไม่สามารถย้อนกลับได้`)) return;
      trash.splice(idx, 1);
      localStorage.setItem('vayupak_trash_docs', JSON.stringify(trash));
      addAuditLog('ลบเอกสารถาวร (Super Admin)', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'}) ของหน่วยงาน ${doc.department || '-'}`);
      renderSuperRecoveryView();
      showNotification('ลบเอกสารอย่างถาวรเรียบร้อยแล้ว', 'info');
    }

    function superRecoverAllDocs() {
      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      if (trash.length === 0) {
        showNotification('ไม่มีเอกสารในถังขยะให้กู้คืน', 'warning');
        return;
      }

      if (!confirm(`คุณต้องการกู้คืนเอกสารทั้งหมดจำนวน ${trash.length} รายการจากทุกหน่วยงานกลับสู่ระบบใช่หรือไม่?`)) return;

      let docs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
      const count = trash.length;
      trash.forEach(doc => {
        const recovered = { ...doc };
        delete recovered.deleted_at;
        delete recovered.deleted_by;
        docs.unshift(recovered);
      });

      localStorage.setItem('vayupak_admin_docs', JSON.stringify(docs));
      localStorage.setItem('vayupak_trash_docs', JSON.stringify([]));

      addAuditLog('กู้คืนเอกสารทั้งหมด (Super Admin Bulk Recovery)', `กู้คืนเอกสารทั้งหมดจำนวน ${count} เรื่องจากทุกหน่วยงาน`);
      renderSuperRecoveryView();
      loadDocsData();
      showNotification(`กู้คืนเอกสารทั้งหมด ${count} เรื่องกลับเข้าสู่ระบบเรียบร้อยแล้ว`, 'success');
    }

    function superEmptyTrashConfirm() {
      let trash = JSON.parse(localStorage.getItem('vayupak_trash_docs') || '[]');
      if (trash.length === 0) {
        showNotification('ถังขยะว่างเปล่าอยู่แล้ว', 'info');
        return;
      }

      if (!confirm(`คำเตือน: คุณต้องการลบเอกสารทั้งหมด ${trash.length} รายการในถังขยะอย่างถาวรใช่หรือไม่? การกระทำนี้จะไม่สามารถกู้คืนได้อีก`)) return;

      const count = trash.length;
      localStorage.setItem('vayupak_trash_docs', JSON.stringify([]));
      addAuditLog('ล้างถังขยะถาวร (Super Admin Empty Trash)', `ลบเอกสารออกจากถังขยะถาวรจำนวน ${count} เรื่อง`);
      renderSuperRecoveryView();
      showNotification(`ล้างถังขยะถาวรเรียบร้อยแล้ว (${count} รายการ)`, 'info');
    }
  </script>

    </div><!-- /#app-content -->
  </div><!-- /#app-layout -->

</body>
</html>

