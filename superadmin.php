<?php
// superadmin.php - ศูนย์ควบคุมระบบและการจัดการสิทธิ์ผู้ใช้งานระดับซุปเปอร์แอดมิน
// กระทรวงการคลัง (Ministry of Finance, Thailand)
?>
<!DOCTYPE html>
<html lang="th" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ผู้ดูแลระบบ | ระบบจัดการหนังสือเวียน สป.กค.</title>
  <link rel="icon" type="image/webp" href="img/Ministry.webp">
  <script src="assets/js/auth-guard.js?v=20261225r" data-portal="superadmin"></script>
  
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
    async function loadPinDurationSetting() {
      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/settings/pin-duration`);
        if (res.ok) {
          const json = await res.json();
          const input = document.getElementById('super-pin-duration-days');
          if (input && json.pin_duration_days !== undefined) {
            input.value = json.pin_duration_days;
          }
        }
      } catch (e) {}
    }

    async function savePinDurationSetting() {
      const input = document.getElementById('super-pin-duration-days');
      const days = parseInt(input?.value, 10);
      if (!Number.isFinite(days) || days < 0 || days > 3650) {
        showToast('กรุณาระบุจำนวนวันระหว่าง 0 - 3650', 'error');
        return;
      }
      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/settings/pin-duration`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
          body: JSON.stringify({ pin_duration_days: days })
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถบันทึกการตั้งค่าได้');
        showToast(days === 0 ? 'ตั้งค่าปักหมุดเป็นแบบไม่หมดอายุแล้ว' : `บันทึกระยะเวลาปักหมุดเป็น ${days} วันเรียบร้อยแล้ว`, 'success');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกการตั้งค่าได้', 'error');
      }
    }

    document.addEventListener('DOMContentLoaded', loadPinDurationSetting);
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
        <div id="super-sidebar-avatar" class="w-10 h-10 rounded-full bg-gradient-to-tr from-purple-600 to-indigo-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm text-base font-bold border border-indigo-300">
          <i class="fa-solid fa-crown text-amber-400"></i>
        </div>
        <div class="min-w-0 flex-1">
          <div id="super-sidebar-name" class="font-bold text-slate-800 text-sm font-doc leading-tight truncate">-</div>
          <div id="super-sidebar-role" class="text-[11px] text-purple-700 font-doc truncate">ผู้ดูแลระบบสูงสุด (Super Admin)</div>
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
  <main class="flex-1 max-w-[1600px] w-full mx-auto px-4 sm:px-6 py-6 space-y-6">



    <!-- ========================================== -->
    <!-- SECTION 1: USERS & PERMISSIONS MANAGEMENT  -->
    <!-- ========================================== -->
    <section id="section-users" class="space-y-4">
      
      <!-- Pending User Approvals Notification Banner -->
      <div id="pending-users-alert" class="hidden bg-amber-50 border-2 border-amber-300 rounded-2xl p-4 shadow-sm space-y-3">
        <div class="flex items-center justify-between gap-2">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-xs">
              <i class="fa-solid fa-bell animate-pulse"></i>
            </div>
            <div>
              <h3 class="text-sm font-bold text-amber-950">
                มีผู้ใช้งานใหม่รอการยืนยัน (<span id="pending-users-count">0</span> รายการ)
              </h3>
              <p class="text-xs text-amber-800">ผู้ที่สมัครจากหน้าเข้าสู่ระบบจะยังไม่สามารถใช้งานได้จนกว่าซุปเปอร์แอดมินจะกดอนุมัติ</p>
            </div>
          </div>
        </div>
        <div id="pending-users-list" class="space-y-2"></div>
      </div>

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
          </select>

          <!-- Status Filter -->
          <select id="user-status-filter" onchange="filterUsers()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-royal-500">
            <option value="all">ทุกสถานะ</option>
            <option value="pending">รออนุมัติ (Pending)</option>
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
            <thead class="sticky top-0 z-10">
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
      <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        
        <div class="flex flex-wrap lg:flex-nowrap items-center gap-2 flex-1 min-w-0">
          <div class="relative flex-1 min-w-[160px]">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" id="doc-master-search" oninput="onMasterDocsFilterChange()" placeholder="ค้นหาเลขที่หนังสือ, ชื่อเอกสาร, หรือสำนัก..." class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-royal-500 focus:bg-white transition">
          </div>

          <select id="doc-master-category-filter" onchange="onMasterDocsFilterChange()" class="px-2.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-royal-500 max-w-[160px]">
            <option value="all">ทุกหมวดหมู่เอกสาร</option>
          </select>

          <select id="doc-master-dept-filter" onchange="onMasterDocsFilterChange()" class="px-2.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-royal-500 max-w-[160px]">
            <option value="all">ทุกสำนัก/กอง</option>
          </select>

          <select id="doc-master-vayupak-filter" onchange="onMasterDocsFilterChange()" class="px-2.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-emerald-500 max-w-[170px]">
            <option value="all">ช่องทาง: ทั้งหมด</option>
            <option value="true">เผยแพร่บน vayupak.net ด้วย</option>
            <option value="false">เฉพาะหน้า สป.กค. เท่านั้น</option>
          </select>
        </div>

        <div class="flex items-center gap-2 shrink-0 flex-wrap lg:flex-nowrap">
          <div class="flex items-center gap-1.5 bg-amber-50/80 border border-amber-200 rounded-xl px-2.5 py-1.5 text-xs" title="ตั้งค่าระยะเวลาปักหมุดเอกสาร (0 = ไม่หมดอายุ, ค่าเริ่มต้น 30 วัน / 1 เดือน)">
            <i class="fa-solid fa-thumbtack text-amber-600 text-[11px]"></i>
            <span class="text-amber-900 font-medium whitespace-nowrap">ปักหมุด:</span>
            <input type="number" id="super-pin-duration-days" min="0" max="3650" value="30" class="w-12 px-1 py-0.5 bg-white border border-amber-300 rounded-lg text-center font-mono font-semibold text-slate-800 text-xs focus:outline-none focus:border-amber-500">
            <span class="text-amber-800 text-[11px]">วัน</span>
            <button type="button" onclick="savePinDurationSetting()" class="px-2 py-0.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-[11px] font-semibold transition">บันทึก</button>
          </div>
          <button onclick="openCreateDocView()" class="px-4 py-2 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow-md transition flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>เพิ่มเอกสาร</span>
          </button>
        </div>

      </div>

      <!-- Master Documents Table -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead class="sticky top-0 z-10">
              <tr class="bg-[#162033] text-white font-semibold whitespace-nowrap text-xs">
                <th class="py-3.5 px-2 w-10 text-center">#</th>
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
            <tbody id="master-docs-tbody" class="divide-y divide-slate-100">
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>
        <!-- Pagination Bar -->
        <div id="master-docs-pagination" class="px-4 py-3 bg-slate-50/70 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-600">
          <span id="master-docs-page-info">กำลังโหลด...</span>
          <div class="flex items-center gap-1.5">
            <button type="button" id="master-prev-btn" onclick="changeSuperDocsPage(-1)" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed font-medium transition">ก่อนหน้า</button>
            <span id="master-docs-page-num" class="px-2.5 py-1 font-semibold text-slate-700">1 / 1</span>
            <button type="button" id="master-next-btn" onclick="changeSuperDocsPage(1)" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed font-medium transition">ถัดไป</button>
          </div>
        </div>
      </div>

    </section>

    <!-- ========================================== -->
    <!-- SECTION 3: DEPARTMENTS & CATEGORIES        -->
    <!-- ========================================== -->
    <section id="section-departments" class="space-y-6 hidden">
      
      <!-- 2 Columns Grid: Left = Departments, Right = Categories -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Box 1: Departments Structure (ข้อมูลจริงจากฐานข้อมูล) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="font-bold text-slate-800 text-base font-doc flex items-center gap-2">
                <i class="fa-solid fa-landmark text-royal-600"></i>
                <span>โครงสร้างสำนัก / กอง ในระบบจริง</span>
                <span id="super-depts-count" class="px-2 py-0.5 text-[11px] rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-bold">0</span>
              </h3>
              <p class="text-xs text-slate-400 mt-0.5">แสดงหน่วยงานจริงจากฐานข้อมูล พร้อมจำนวนเอกสารและสถานะการเผยแพร่</p>
            </div>
            <button type="button" onclick="openSuperDeptModal()" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white text-xs font-semibold flex items-center gap-1.5 shadow-xs transition shrink-0">
              <i class="fa-solid fa-plus text-[10px]"></i>
              <span>เพิ่มสำนัก/กอง</span>
            </button>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <div class="relative sm:col-span-2">
              <input type="text" id="super-dept-search" oninput="renderSuperDepartmentsList()" placeholder="ค้นหาชื่อสำนัก / กอง..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-sky-500">
              <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
            </div>
            <select id="super-ministry-filter" onchange="onSuperMinistryFilterChange()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-sky-500 cursor-pointer">
              <option value="">1. ทุกกระทรวง / สังกัดหลัก</option>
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
            <select id="super-dept-level-filter" onchange="onSuperDeptLevelFilterChange()" class="hidden w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-sky-500 cursor-pointer">
              <option value="">2. ทุกกรม / หน่วยงานหลัก</option>
            </select>
            <select id="super-div-level-filter" onchange="renderSuperDepartmentsList()" class="hidden sm:col-span-2 w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-sky-500 cursor-pointer">
              <option value="">3. ทุกกอง / ศูนย์ / สำนัก</option>
            </select>
          </div>

          <div id="super-depts-list" class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden max-h-[540px] overflow-y-auto custom-scrollbar">
            <div class="p-6 text-center text-xs text-slate-400">กำลังโหลดข้อมูลสำนัก/กอง...</div>
          </div>
        </div>

        <!-- Box 2: Document Categories (ข้อมูลจริงจากฐานข้อมูล) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="font-bold text-slate-800 text-base font-doc flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-indigo-600"></i>
                <span>โครงสร้างหมวดหมู่เอกสารหน้าเว็บจริง</span>
                <span id="super-cats-count" class="px-2 py-0.5 text-[11px] rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold">0</span>
              </h3>
              <p class="text-xs text-slate-400 mt-0.5">แสดงหมวดหมู่จริงจากฐานข้อมูล พร้อมจำนวนเอกสารที่เผยแพร่</p>
            </div>
            <button type="button" onclick="openSuperCatModal()" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-xs font-semibold flex items-center gap-1.5 shadow-xs transition shrink-0">
              <i class="fa-solid fa-plus text-[10px]"></i>
              <span>เพิ่มหมวดหมู่</span>
            </button>
          </div>

          <div class="relative">
            <input type="text" id="super-cat-search" oninput="renderSuperCategoriesList()" placeholder="ค้นหาชื่อหมวดหมู่..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-indigo-500">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
          </div>

          <div id="super-cats-list" class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden max-h-[540px] overflow-y-auto custom-scrollbar">
            <div class="p-6 text-center text-xs text-slate-400">กำลังโหลดข้อมูลหมวดหมู่...</div>
          </div>
        </div>

      </div>

    </section>

    <!-- ========================================== -->
    <!-- SECTION 4: SYSTEM AUDIT TRAIL              -->
    <!-- ========================================== -->
    <section id="section-audit" class="space-y-4 hidden">
      
      <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
          <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg border border-emerald-200">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <div>
            <h3 class="font-bold text-slate-800 text-sm sm:text-base font-doc">บันทึกประวัติความปลอดภัยและการปฏิบัติงาน (Security &amp; Audit Trail)</h3>
            <p class="text-[11px] text-slate-400">เก็บบันทึกข้อมูลแบบ Append-only ใน PostgreSQL (ห้ามแก้ไข/ลบ Log)</p>
          </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
          <div class="inline-flex bg-slate-100 p-1 rounded-xl border border-slate-200">
            <button type="button" id="audit-subtab-login" onclick="switchAuditSubTab('login')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-white text-royal-700 shadow-2xs transition flex items-center gap-1.5">
              <i class="fa-solid fa-right-to-bracket text-[11px]"></i>
              <span>ประวัติการเข้าสู่ระบบ</span>
            </button>
            <button type="button" id="audit-subtab-actions" onclick="switchAuditSubTab('actions')" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1.5">
              <i class="fa-solid fa-list-check text-[11px]"></i>
              <span>ประวัติการทำรายการ</span>
            </button>
          </div>
          <button type="button" onclick="loadAuditSecurityView()" class="px-3 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-semibold text-xs flex items-center gap-1.5 transition">
            <i class="fa-solid fa-rotate-right text-slate-400"></i>
            <span>รีเฟรช</span>
          </button>
          <button type="button" onclick="exportAuditLog()" class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-semibold text-xs flex items-center gap-1.5 transition">
            <i class="fa-solid fa-file-excel text-emerald-600"></i>
            <span>ส่งออก Excel</span>
          </button>
        </div>
      </div>

      <!-- Search & Filter Bar -->
      <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-3">
        <div class="flex flex-col lg:flex-row gap-3">
          <div class="relative flex-1">
            <input type="text" id="audit-search-input" oninput="loadAuditSecurityView(1)" placeholder="ค้นหาชื่อผู้ใช้, กิจกรรม, เป้าหมาย หรือ IP Address..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
          </div>
          <select id="audit-status-filter" onchange="loadAuditSecurityView(1)" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:border-emerald-500">
            <option value="all">ทุกสถานะ</option>
            <option value="success">สำเร็จ</option>
            <option value="failed">ไม่สำเร็จ</option>
            <option value="pending">รออนุมัติ</option>
          </select>
          <select id="audit-period-mode" onchange="onAuditPeriodModeChange()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-emerald-500 cursor-pointer">
            <option value="all">ช่วงเวลา: ทั้งหมด</option>
            <option value="week">รายสัปดาห์</option>
            <option value="month">รายเดือน</option>
            <option value="year">รายปี</option>
            <option value="custom">เลือกจากปฏิทิน (กำหนดวัน)</option>
          </select>
        </div>

        <!-- Period & Calendar Picker Controls -->
        <div id="audit-period-controls" class="hidden flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100 text-xs">
          <div class="flex flex-wrap items-center gap-2.5">
            <!-- Week Picker -->
            <div id="audit-week-wrap" class="hidden flex items-center gap-2">
              <label class="text-slate-600 font-semibold">เลือกสัปดาห์:</label>
              <input type="week" id="audit-week-picker" onchange="loadAuditSecurityView(1)" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-emerald-500">
            </div>

            <!-- Month Picker -->
            <div id="audit-month-wrap" class="hidden flex items-center gap-2">
              <label class="text-slate-600 font-semibold">เลือกเดือน:</label>
              <input type="month" id="audit-month-picker" onchange="loadAuditSecurityView(1)" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-emerald-500">
            </div>

            <!-- Year Picker -->
            <div id="audit-year-wrap" class="hidden flex items-center gap-2">
              <label class="text-slate-600 font-semibold">เลือกปี:</label>
              <select id="audit-year-picker" onchange="loadAuditSecurityView(1)" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-emerald-500 cursor-pointer">
              </select>
            </div>

            <!-- Calendar Date Range Picker -->
            <div id="audit-custom-wrap" class="hidden flex flex-wrap items-center gap-2">
              <label class="text-slate-600 font-semibold flex items-center gap-1">
                <i class="fa-regular fa-calendar text-emerald-600"></i>
                <span>ตั้งแต่วันที่:</span>
              </label>
              <input type="date" id="audit-start-date" onchange="loadAuditSecurityView(1)" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-emerald-500">
              <span class="text-slate-400">ถึง</span>
              <input type="date" id="audit-end-date" onchange="loadAuditSecurityView(1)" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-emerald-500">
            </div>

            <span id="audit-date-range-label" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-medium"></span>
          </div>

          <button type="button" onclick="resetAuditDateFilter()" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-[11px] flex items-center gap-1 transition">
            <i class="fa-solid fa-xmark"></i>
            <span>ล้างตัวกรองเวลา</span>
          </button>
        </div>
      </div>

      <!-- Audit / Login Log Table -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 font-semibold">
                <th class="py-3 px-4">วัน-เวลา</th>
                <th class="py-3 px-4">ผู้ดำเนินการ</th>
                <th class="py-3 px-4">กิจกรรม</th>
                <th class="py-3 px-4">รายละเอียด / เป้าหมาย</th>
                <th class="py-3 px-4">IP Address</th>
                <th class="py-3 px-4 text-center">สถานะ</th>
                <th class="py-3 px-4 text-center">ดูรายละเอียด</th>
              </tr>
            </thead>
            <tbody id="audit-table-body" class="divide-y divide-slate-100">
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>
        <div id="audit-pagination-bar" class="px-4 py-3 bg-slate-50/80 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600">
          <span>กำลังโหลด...</span>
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
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>ชื่อ–นามสกุล</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="text" id="super-account-fullname" readonly placeholder="ชื่อ นามสกุล" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>ชื่อผู้ใช้งาน (Username)</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="text" id="super-account-username" readonly placeholder="superadmin" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed font-mono">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 flex items-center justify-between">
                  <span>อีเมล</span>
                  <span class="text-[10px] font-normal text-slate-400"><i class="fa-solid fa-lock text-[9px] mr-0.5"></i>ข้อมูลจากระบบ LDAP</span>
                </label>
                <input type="email" id="super-account-email" readonly placeholder="-" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs focus:outline-none cursor-not-allowed">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">เบอร์โทรศัพท์</label>
                <input type="text" id="super-account-phone" placeholder="0XX-XXX-XXXX" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-100 transition">
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ส่วนงาน / หน่วยงาน / กอง / สำนัก (ใช้กำหนดสิทธิ์จัดการเอกสาร)</label>
                <input type="text" id="super-account-department" list="super-account-department-list" placeholder="กรอกหรือเลือกส่วนงาน / หน่วยงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-100 transition">
                <datalist id="super-account-department-list">
                  <option value="สำนักงานปลัดกระทรวงการคลัง"></option>
                  <option value="สำนักบริหารทรัพยากรบุคคล"></option>
                  <option value="สำนักบริหารกลาง"></option>
                  <option value="สำนักนโยบายการคลัง"></option>
                  <option value="กรมบัญชีกลาง"></option>
                  <option value="กรมธนารักษ์"></option>
                  <option value="สำนักงานเศรษฐกิจการคลัง"></option>
                </datalist>
              </div>
              <div>
                <label class="text-[11px] font-semibold text-slate-600 mb-1 block">ตำแหน่ง</label>
                <input type="text" id="super-account-position" placeholder="ตำแหน่งงาน" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-100 transition">
              </div>
            </div>
            <button type="button" onclick="saveSuperAccountProfile()" class="w-full py-2.5 bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold rounded-xl shadow transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูล
            </button>
            <div id="super-account-save-status" class="hidden text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3.5 py-2 flex items-center gap-2">
              <i class="fa-solid fa-circle-check text-emerald-600"></i>
              <span>บันทึกข้อมูลโปรไฟล์สำเร็จแล้ว</span>
            </div>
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
              <span>จัดการเอกสารทั้งหมด</span>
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

  </main>

  <!-- MODAL: AUDIT DETAIL CARD (รายละเอียดประวัติการทำรายการ) -->
  <div id="modal-audit-detail" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-xl w-full overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-800 text-sm sm:text-base font-doc">รายละเอียดประวัติการทำรายการ</h3>
        <div class="flex items-center gap-2">
          <span id="audit-detail-status-badge" class="px-3 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">สำเร็จ</span>
          <button type="button" onclick="closeAuditDetailModal()" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>
      <div id="audit-detail-body" class="p-6 space-y-4 text-xs sm:text-sm max-h-[75vh] overflow-y-auto custom-scrollbar">
        <!-- Populated by JS -->
      </div>
    </div>
  </div>

  <!-- MODAL: ADD / EDIT DEPARTMENT -->
  <div id="modal-super-dept" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden">
      <div class="px-5 py-4 bg-gradient-to-r from-royal-700 to-sky-700 text-white flex items-center justify-between">
        <h3 id="super-dept-modal-title" class="font-bold text-sm font-doc">เพิ่มสำนัก / กองใหม่</h3>
        <button type="button" onclick="closeSuperDeptModal()" class="text-white/80 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form onsubmit="event.preventDefault(); saveSuperDept();" class="p-5 space-y-4 text-xs">
        <input type="hidden" id="super-dept-edit-id" value="">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">สังกัดกระทรวง <span class="text-slate-400 font-normal">(เลือกหรือพิมพ์เพิ่มใหม่)</span></label>
          <input type="text" id="super-dept-ministry" list="super-dept-ministry-list" placeholder="เช่น กระทรวงการคลัง" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-sky-500">
          <datalist id="super-dept-ministry-list"></datalist>
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">ชื่อสำนัก / กอง <span class="text-rose-500">*</span></label>
          <input type="text" id="super-dept-name" required placeholder="เช่น สำนักบริหารกลาง" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-sky-500">
          <div id="super-dept-match-hint" class="hidden mt-2 p-2.5 rounded-xl bg-amber-50 border border-amber-300 text-[11px] text-amber-950 flex items-start gap-2"></div>
        </div>
        <label class="flex items-center gap-2.5 cursor-pointer">
          <input type="checkbox" id="super-dept-publish" checked class="w-4 h-4 rounded text-emerald-600">
          <span class="font-medium text-slate-700">เปิดใช้งานหน่วยงานนี้</span>
        </label>
        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
          <button type="button" onclick="closeSuperDeptModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium">ยกเลิก</button>
          <button type="submit" class="px-5 py-2 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold shadow-xs">บันทึก</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: ADD / EDIT CATEGORY -->
  <div id="modal-super-cat" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden">
      <div class="px-5 py-4 bg-gradient-to-r from-indigo-700 to-purple-700 text-white flex items-center justify-between">
        <h3 id="super-cat-modal-title" class="font-bold text-sm font-doc">เพิ่มหมวดหมู่เอกสารใหม่</h3>
        <button type="button" onclick="closeSuperCatModal()" class="text-white/80 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form onsubmit="event.preventDefault(); saveSuperCat();" class="p-5 space-y-4 text-xs">
        <input type="hidden" id="super-cat-edit-id" value="">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">ประเภท / สังกัดหมวดหมู่ใหญ่</label>
          <select id="super-cat-parent" onchange="onSuperCatParentChange(this.value)" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
            <option value="">เป็นหมวดหมู่ใหญ่ (หัวข้อหลัก)</option>
          </select>
          <div id="super-cat-custom-parent-wrap" class="hidden mt-2">
            <input type="text" id="super-cat-custom-parent-name" placeholder="ระบุชื่อหมวดหมู่ใหญ่ใหม่ที่ต้องการสร้าง..." class="w-full px-3.5 py-2 bg-indigo-50/40 border border-indigo-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
          </div>
          <p class="text-[11px] text-slate-400 mt-1">เลือกหมวดหมู่ใหญ่ที่มีอยู่ หรือเลือกกรอกชื่อหมวดหมู่ใหญ่ใหม่เอง</p>
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">ชื่อหมวดหมู่ <span class="text-rose-500">*</span></label>
          <input type="text" id="super-cat-name" required placeholder="เช่น ประกาศ/คำสั่ง หรือ คำสั่งแต่งตั้ง" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">รหัสอ้างอิง (Alias)</label>
          <input type="text" id="super-cat-alias" placeholder="เช่น announcement-order (ไม่ระบุก็ได้)" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">คำอธิบาย</label>
          <input type="text" id="super-cat-text" placeholder="คำอธิบายหมวดหมู่" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:border-indigo-500">
        </div>
        <div class="p-3 rounded-xl bg-sky-50/60 border border-sky-200 space-y-2">
          <label class="block font-semibold text-slate-700 text-[11px]">แสดงผลบนหน้าเว็บไซต์</label>
          <div class="flex flex-wrap items-center gap-4">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" id="super-cat-show-sp" checked class="w-4 h-4 rounded text-royal-600">
              <span class="font-medium text-slate-700">หน้า สป.กค. (index)</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" id="super-cat-show-vayupak" checked class="w-4 h-4 rounded text-emerald-600">
              <span class="font-medium text-slate-700">หน้า vayupak.net (หนังสือเวียน)</span>
            </label>
          </div>
        </div>
        <label class="flex items-center gap-2.5 cursor-pointer">
          <input type="checkbox" id="super-cat-publish" checked class="w-4 h-4 rounded text-emerald-600">
          <span class="font-medium text-slate-700">เปิดใช้งานหมวดหมู่นี้</span>
        </label>
        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
          <button type="button" onclick="closeSuperCatModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium">ยกเลิก</button>
          <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-xs">บันทึก</button>
        </div>
      </form>
    </div>
  </div>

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
              <label class="block font-semibold text-slate-700 mb-1">สังกัดสำนัก / กอง / หน่วยงาน <span class="text-rose-500">*</span></label>
              <input type="text" id="form-user-dept" list="super-user-dept-list" placeholder="กรอกหรือเลือกส่วนงาน / หน่วยงาน" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-royal-500 transition">
              <datalist id="super-user-dept-list">
                <option value="สำนักงานปลัดกระทรวงการคลัง"></option>
                <option value="สำนักบริหารกลาง"></option>
                <option value="สำนักบริหารทรัพยากรบุคคล"></option>
                <option value="สำนักพัฒนาองค์กรและบริหารงานบุคคล"></option>
                <option value="สำนักนโยบายการคลัง"></option>
                <option value="ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร"></option>
                <option value="สำนักกฎหมาย"></option>
                <option value="กองการพัสดุภาครัฐ"></option>
                <option value="กองบริหารการคลัง"></option>
                <option value="กลุ่มงานคุ้มครองจริยธรรม"></option>
                <option value="สำนักงานรัฐมนตรี"></option>
                <option value="กรมบัญชีกลาง"></option>
                <option value="กรมธนารักษ์"></option>
                <option value="สำนักงานเศรษฐกิจการคลัง"></option>
              </datalist>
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
            <label class="block font-semibold text-slate-700 mb-1">เลขที่หนังสือ</label>
            <input type="text" id="super-edit-doc-no" placeholder="เช่น กค 0201.2/ว 1150" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-800 font-mono text-xs focus:bg-white focus:outline-none focus:border-royal-600 transition">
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
            <label id="super-edit-doc-published-wrap" class="inline-flex items-center gap-2 cursor-pointer text-xs transition">
              <input type="checkbox" id="super-edit-doc-published" checked class="w-4 h-4 text-purple-600 rounded">
              <span class="font-semibold text-slate-800">เปิดเผยแพร่บนหน้าเว็บไซต์ (Published)</span>
            </label>
            <label class="inline-flex items-center gap-2 cursor-pointer text-xs">
              <input type="checkbox" id="super-edit-doc-pinned" class="w-4 h-4 text-purple-600 rounded">
              <span class="font-semibold text-slate-800">ปักหมุดเด่น (Pin to Top)</span>
            </label>
            <label class="inline-flex items-center gap-2 cursor-pointer text-xs">
              <input type="checkbox" id="super-edit-doc-publish-vayupak" class="w-4 h-4 text-emerald-600 rounded">
              <span class="font-semibold text-emerald-800">เผยแพร่บน vayupak.net ด้วย</span>
            </label>
          </div>
          <div class="pt-3 border-t border-purple-200/70 space-y-2.5">
            <input type="hidden" id="super-edit-doc-publish-start" value="">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
              <span class="text-[11.5px] font-bold text-indigo-950 flex items-center gap-1.5">
                <i class="fa-regular fa-clock text-indigo-600"></i>
                <span>เวลาเผยแพร่ขึ้นหน้าเว็บ</span>
              </span>
              <div class="inline-flex items-center bg-slate-200/80 p-0.5 rounded-xl gap-1">
                <button type="button" id="super-edit-doc-publish-mode-now" onclick="vayupakSetPublishScheduleMode('now', 'super-edit-doc')" class="flex-1 sm:flex-none px-3 py-1.5 rounded-lg text-[11px] font-bold transition flex items-center justify-center gap-1 bg-emerald-600 text-white shadow-xs">
                  <i class="fa-solid fa-bolt text-[10px]"></i>
                  <span>ขึ้นทันที</span>
                </button>
                <button type="button" id="super-edit-doc-publish-mode-schedule" onclick="vayupakSetPublishScheduleMode('schedule', 'super-edit-doc')" class="flex-1 sm:flex-none px-3 py-1.5 rounded-lg text-[11px] font-semibold transition flex items-center justify-center gap-1 text-slate-600 hover:text-slate-900">
                  <i class="fa-regular fa-calendar-days text-[10px]"></i>
                  <span>ตั้งเวลาล่วงหน้า</span>
                </button>
              </div>
            </div>
            <div id="super-edit-doc-publish-schedule-panel" class="hidden space-y-2 bg-white/80 p-3 rounded-xl border border-indigo-200/80">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                  <label for="super-edit-doc-publish-date" class="block text-[11px] font-semibold text-indigo-950 mb-1">วันที่ขึ้นหน้าเว็บ</label>
                  <input type="date" id="super-edit-doc-publish-date" onchange="vayupakSyncPublishSchedule('super-edit-doc')" class="w-full px-3 py-1.5 bg-white border border-indigo-300 rounded-xl text-slate-800 text-xs font-medium focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                  <label class="block text-[11px] font-semibold text-indigo-950 mb-1">เวลา (24 ชม.)</label>
                  <div class="flex items-center gap-1.5">
                    <select id="super-edit-doc-publish-hour" onchange="vayupakSyncPublishSchedule('super-edit-doc')" class="flex-1 px-2.5 py-1.5 bg-white border border-indigo-300 rounded-xl text-slate-800 text-xs font-bold font-mono text-center focus:outline-none focus:border-indigo-500"></select>
                    <span class="font-bold text-indigo-400">:</span>
                    <select id="super-edit-doc-publish-minute" onchange="vayupakSyncPublishSchedule('super-edit-doc')" class="flex-1 px-2.5 py-1.5 bg-white border border-indigo-300 rounded-xl text-slate-800 text-xs font-bold font-mono text-center focus:outline-none focus:border-indigo-500"></select>
                    <span class="text-xs font-semibold text-indigo-900">น.</span>
                  </div>
                </div>
              </div>
              <div id="super-edit-doc-publish-summary" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-indigo-50 border border-indigo-200 text-[11px] text-indigo-950 font-medium"></div>
            </div>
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
          <button type="button" id="super-delete-doc-btn" onclick="deleteCurrentSuperDoc()" class="px-4 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-300 font-semibold text-xs transition flex items-center gap-1.5">
            <i class="fa-solid fa-trash-can"></i>
            <span>ลบเอกสาร</span>
          </button>

          <button type="button" onclick="saveSuperAdminEditDoc()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-purple-700 via-indigo-600 to-royal-700 hover:from-purple-800 hover:to-royal-800 text-white font-bold text-xs sm:text-sm shadow-md transition flex items-center gap-1.5">
            <i class="fa-solid fa-floppy-disk text-amber-300"></i>
            <span id="super-save-doc-btn-text">บันทึกการแก้ไข (Super Admin)</span>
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
    document.addEventListener('DOMContentLoaded', async () => {
      loadSuperAccountProfile();
      await loadUsersData();
      loadAuditLogs();
      renderUsersTable();
      renderPendingUsersAlert();
      renderMasterDocsTable();
      renderAuditLogsTable();
      updateKPICounters();
      updateSuperRecoveryBadge();
    });

    window.addEventListener('vayupak:auth-ready', () => {
      loadSuperAccountProfile();
    });

    async function loadUsersData() {
      const token = sessionStorage.getItem('vayupak_auth_token');
      if (token) {
        try {
          const res = await fetch(`${window.VAYUPAK_API_BASE}/auth/users`, {
            headers: { Authorization: `Bearer ${token}` }
          });
          if (res.ok) {
            const json = await res.json();
            if (json.success && Array.isArray(json.data)) {
              usersData = json.data.map(u => ({
                id: u.id,
                username: u.username,
                name: u.name || u.username,
                email: u.email || '-',
                department: u.department || '-',
                role: u.role || 'admin',
                status: u.status || 'active',
                permissions: u.role === 'superadmin'
                  ? ['create_doc', 'approve_doc', 'publish_direct', 'delete_doc', 'manage_users', 'view_audit']
                  : (u.role === 'director' ? ['create_doc', 'approve_doc', 'publish_direct'] : ['create_doc']),
                lastLogin: u.last_login ? new Date(u.last_login).toLocaleString('th-TH') : 'ยังไม่เคยเข้าสู่ระบบ',
                createdAt: u.created_at ? new Date(u.created_at).toLocaleString('th-TH') : '-'
              }));
              return;
            }
          }
        } catch (err) {
          console.error('loadUsersData API error:', err);
        }
      }
      usersData = DEFAULT_USERS;
    }

    function renderPendingUsersAlert() {
      const box = document.getElementById('pending-users-alert');
      const countEl = document.getElementById('pending-users-count');
      const listEl = document.getElementById('pending-users-list');
      if (!box || !listEl) return;

      const pending = usersData.filter(u => u.status === 'pending');
      if (countEl) countEl.textContent = pending.length;

      const badgeUsers = document.getElementById('badge-users-count');
      if (badgeUsers) {
        badgeUsers.textContent = pending.length > 0 ? `รอ ${pending.length}` : usersData.length;
        if (pending.length > 0) {
          badgeUsers.className = 'bg-amber-500 text-white text-[10px] px-2 py-0.5 rounded-full font-bold animate-pulse';
        }
      }

      if (pending.length === 0) {
        box.classList.add('hidden');
        listEl.innerHTML = '';
        return;
      }

      box.classList.remove('hidden');
      listEl.innerHTML = pending.map(u => `
        <div class="bg-white border border-amber-200 rounded-xl p-3 flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
          <div class="text-xs flex-1 min-w-0">
            <div class="font-bold text-slate-900 flex items-center gap-2">
              <i class="fa-regular fa-user text-amber-600"></i>
              <span>${u.username}</span>
              <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-semibold">รออนุมัติ</span>
            </div>
            <div class="text-slate-600 mt-0.5">
              สำนักงาน/หน่วยงาน: <strong class="text-slate-800">${u.department || '-'}</strong>
              <span class="text-slate-400 ml-2">• สมัครเมื่อ ${u.createdAt || '-'}</span>
            </div>
          </div>
          <div class="flex items-center gap-1.5 flex-wrap shrink-0">
            <button type="button" onclick="approvePendingUser('${u.id}', 'admin')" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition flex items-center gap-1">
              <i class="fa-solid fa-check"></i>
              <span>อนุมัติ</span>
            </button>
            <button type="button" onclick="rejectPendingUser('${u.id}')" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition flex items-center gap-1">
              <i class="fa-solid fa-xmark"></i>
              <span>ไม่อนุมัติ</span>
            </button>
          </div>
        </div>
      `).join('');
    }

    function approvePendingUser(userId, role = 'admin') {
      const user = usersData.find(u => u.id === userId);
      if (!user) return;

      editUser(userId);
      document.getElementById('user-modal-title').textContent = `อนุมัติผู้ใช้งานใหม่: ${user.username || user.name}`;
      document.getElementById('user-modal-icon').className = "fa-solid fa-user-check text-emerald-300";
      document.getElementById('form-user-status').value = 'active';
      const radioRole = (role === 'admin' || role === 'staff') ? 'officer' : role;
      const radio = document.querySelector(`input[name="user_role"][value="${radioRole}"]`);
      if (radio) {
        radio.checked = true;
        applyRolePreset(radioRole);
      }
      if (!document.getElementById('form-user-dept').value.trim()) {
        setTimeout(() => document.getElementById('form-user-dept').focus(), 100);
      }
    }

    async function rejectPendingUser(userId) {
      if (!confirm('ยืนยันไม่อนุมัติผู้ใช้งานรายนี้?')) return;
      const token = sessionStorage.getItem('vayupak_auth_token');
      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/auth/users/${encodeURIComponent(userId)}/reject`, {
          method: 'POST',
          headers: { Authorization: `Bearer ${token}` }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถดำเนินการได้');
        await loadUsersData();
        renderPendingUsersAlert();
        renderUsersTable();
        updateKPICounters();
        showToast('ปฏิเสธคำขอผู้ใช้งานแล้ว', 'info');
        addAuditLog('ไม่อนุมัติผู้ใช้งานใหม่', userId);
      } catch (err) {
        showToast(err.message || 'เกิดข้อผิดพลาด', 'error');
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
      const authUser = window.vayupakAuthUser || (() => {
        try { return JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null'); } catch { return null; }
      })();
      const actorName = (authUser && (authUser.full_name || authUser.name || authUser.username)) || 'Super Admin';
      const newLog = {
        time: new Date().toLocaleString('th-TH', { dateStyle: 'medium', timeStyle: 'medium' }),
        user: actorName,
        action: action,
        target: target,
        ip: "10.240.12.88 (ภายใน)",
        status: "success"
      };
      auditLogs.unshift(newLog);
      localStorage.setItem('vayupak_audit_logs', JSON.stringify(auditLogs));
      if (typeof window.vayupakAddUserActivityLog === 'function') {
        window.vayupakAddUserActivityLog(action, target);
      }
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
    let lastSuperTab = 'users';
    function switchSuperTab(tabId) {
      lastSuperTab = tabId;
      const createView = document.getElementById('view-create-document');
      if (createView) createView.classList.add('hidden');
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
      } else if (tabId === 'departments') {
        loadSuperStructure();
      } else if (tabId === 'audit') {
        loadAuditSecurityView();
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
        } else if (u.role === 'officer' || u.role === 'admin') {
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

        // Status Switch Toggle / Pending Badge
        const isActive = u.status === 'active';
        const isPending = u.status === 'pending';
        const statusHtml = isPending ? `
          <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-300">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            <span>รออนุมัติ</span>
          </span>
        ` : `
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

        const matchRole = roleFilter === 'all'
          || (roleFilter === 'officer' ? ['officer', 'admin', 'staff'].includes(u.role) : u.role === roleFilter);
        const st = String(u.status || '').toLowerCase();
        const matchStatus = statusFilter === 'all'
          || (statusFilter === 'active' ? ['active', 'approved'].includes(st)
            : statusFilter === 'suspended' ? ['suspended', 'disabled', 'inactive'].includes(st)
            : st === statusFilter);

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
      document.getElementById('form-user-name').value = user.name || "";
      document.getElementById('form-user-position').value = user.position || "";
      document.getElementById('form-user-email').value = (user.email && user.email !== '-') ? user.email : "";
      document.getElementById('form-user-phone').value = user.phone || "";
      document.getElementById('form-user-dept').value = (user.department && user.department !== '-') ? user.department : "";
      document.getElementById('form-user-status').value = user.status === 'active' ? 'active' : 'suspended';

      // Select role (map backend 'admin'/'staff' to radio 'officer')
      const radioRole = (user.role === 'admin' || user.role === 'staff') ? 'officer' : user.role;
      const radio = document.querySelector(`input[name="user_role"][value="${radioRole}"]`);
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

    async function saveUserForm() {
      const id = document.getElementById('form-user-id').value;
      const name = document.getElementById('form-user-name').value.trim();
      const position = document.getElementById('form-user-position').value.trim();
      const email = document.getElementById('form-user-email').value.trim();
      const phone = document.getElementById('form-user-phone').value.trim();
      const dept = document.getElementById('form-user-dept').value.trim();
      const status = document.getElementById('form-user-status').value;
      const role = document.querySelector('input[name="user_role"]:checked')?.value || 'officer';

      if (!name) {
        showToast('กรุณากรอกชื่อ-สกุลให้ครบถ้วน', 'error');
        document.getElementById('form-user-name').focus();
        return;
      }
      if (!dept) {
        showToast('กรุณาระบุสังกัดสำนัก / กอง / หน่วยงาน', 'error');
        document.getElementById('form-user-dept').focus();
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
      const apiRole = (role === 'officer' || role === 'viewer') ? 'admin' : role;

      if (id) {
        const token = sessionStorage.getItem('vayupak_auth_token');
        if (token) {
          try {
            const res = await fetch(`${window.VAYUPAK_API_BASE}/auth/users/${encodeURIComponent(id)}`, {
              method: 'PUT',
              headers: {
                'Content-Type': 'application/json',
                Authorization: `Bearer ${token}`
              },
              body: JSON.stringify({
                name,
                email,
                department: dept,
                role: apiRole,
                status
              })
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json.success) {
              showToast(json.message || 'ไม่สามารถบันทึกข้อมูลผู้ใช้งานได้', 'error');
              return;
            }
            await loadUsersData();
            renderPendingUsersAlert();
            renderUsersTable();
            updateKPICounters();
            closeUserModal();
            showToast(`บันทึกการแก้ไขข้อมูลของ "${name}" สำเร็จ`, 'success');
            return;
          } catch (err) {
            showToast('ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์เพื่อบันทึกข้อมูลได้', 'error');
            return;
          }
        }

        // Fallback local update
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
            role: apiRole,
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
    async function toggleUserStatus(userId) {
      const idx = usersData.findIndex(u => u.id === userId);
      if (idx === -1) return;
      const user = usersData[idx];
      const newStatus = user.status === 'active' ? 'suspended' : 'active';
      const token = sessionStorage.getItem('vayupak_auth_token');
      if (!token) {
        showToast('ไม่พบสิทธิ์ผู้ดูแลระบบ กรุณาเข้าสู่ระบบใหม่', 'error');
        return;
      }

      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/auth/users/${encodeURIComponent(userId)}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`
          },
          body: JSON.stringify({ status: newStatus })
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok || !json.success) {
          showToast(json.message || 'ไม่สามารถเปลี่ยนสถานะบัญชีได้', 'error');
          return;
        }

        user.status = newStatus;
        saveUsersToStorage();
        renderUsersTable();
        updateKPICounters();

        const actionText = newStatus === 'active' ? 'เปิดใช้งานบัญชี' : 'ระงับการใช้งานชั่วคราว';
        showToast(`${actionText} ของ "${user.name}" สำเร็จ`, newStatus === 'active' ? 'success' : 'warning');
      } catch (err) {
        showToast('ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์เพื่อเปลี่ยนสถานะบัญชีได้', 'error');
      }
    }

    async function deleteUser(userId) {
      const user = usersData.find(u => u.id === userId);
      if (!user) return;
      if (user.role === 'superadmin' && usersData.filter(u => u.role === 'superadmin').length <= 1) {
        showToast('ไม่สามารถลบ Super Admin บัญชีสุดท้ายของระบบได้', 'error');
        return;
      }

      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการลบบัญชีผู้ใช้งาน',
        messageHtml: `คุณแน่ใจหรือไม่ว่าต้องการลบบัญชีผู้ใช้งาน <strong>${escapeHtml(user.name || user.username || '-')}</strong> ออกจากระบบ?<br><span class="text-rose-600 font-medium">บัญชีที่ถูกลบจะไม่สามารถเข้าสู่ระบบได้อีก</span>`,
        confirmText: 'ยืนยันการลบ'
      });
      if (!confirmed) {
        return;
      }

      const token = sessionStorage.getItem('vayupak_auth_token');
      if (!token) {
        showToast('ไม่พบสิทธิ์ผู้ดูแลระบบ กรุณาเข้าสู่ระบบใหม่', 'error');
        return;
      }

      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/auth/users/${encodeURIComponent(userId)}`, {
          method: 'DELETE',
          headers: { Authorization: `Bearer ${token}` }
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok || !json.success) {
          showToast(json.message || 'ไม่สามารถลบบัญชีผู้ใช้งานได้', 'error');
          return;
        }

        usersData = usersData.filter(u => u.id !== userId);
        saveUsersToStorage();
        renderPendingUsersAlert();
        renderUsersTable();
        updateKPICounters();
        showToast(`ลบบัญชีผู้ใช้งาน "${user.name}" เรียบร้อยแล้ว`, 'info');
      } catch (err) {
        showToast('ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์เพื่อลบบัญชีผู้ใช้งานได้', 'error');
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

    // --- 9. MASTER DOCUMENTS TABLE (ดึงข้อมูลจริงจาก PostgreSQL Backend API + Pagination) ---
    let superAdminDocsCache = [];
    let superDocPage = 1;
    let superDocTotalPages = 1;
    let superDocTotalItems = 0;
    const SUPER_DOC_LIMIT = 20;
    let superDocFiltersLoaded = false;

    let superDeptsCache = [];
    let superCatsCache = [];

    function escapeHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    async function loadSuperStructure() {
      try {
        const [deptRes, catRes] = await Promise.all([
          fetch(`${window.VAYUPAK_API_BASE}/departments?all=true`),
          fetch(`${window.VAYUPAK_API_BASE}/categories?all=true`)
        ]);
        if (deptRes.ok) {
          const deptJson = await deptRes.json();
          superDeptsCache = Array.isArray(deptJson.data) ? deptJson.data : [];
        }
        if (catRes.ok) {
          const catJson = await catRes.json();
          superCatsCache = Array.isArray(catJson.data) ? catJson.data : [];
        }
        renderSuperDepartmentsList();
        renderSuperCategoriesList();
        syncCreateFormStructureSelects();
      } catch (err) {
        console.error('loadSuperStructure error:', err);
        showToast('ไม่สามารถโหลดข้อมูลโครงสร้างสำนักและหมวดหมู่ได้', 'error');
      }
    }

    function syncCreateFormStructureSelects() {
      const formDept = document.getElementById('form-full-department');
      if (formDept && superDeptsCache.length > 0) {
        const prev = formDept.value;
        formDept.innerHTML = '';
        const addOpt = document.createElement('option');
        addOpt.value = '__ADD_NEW_DEPT__';
        addOpt.textContent = '+ เพิ่มหน่วยงานเจ้าของเรื่องใหม่...';
        formDept.appendChild(addOpt);
        const activeDepts = superDeptsCache.filter(d => d.publish !== false);
        activeDepts.forEach(d => {
          const opt = document.createElement('option');
          opt.value = d.name;
          opt.textContent = d.name;
          formDept.appendChild(opt);
        });
        if (prev && prev !== '__ADD_NEW_DEPT__' && activeDepts.some(d => d.name === prev)) {
          formDept.value = prev;
        } else if (activeDepts.length > 0) {
          formDept.value = activeDepts[0].name;
        }
        formDept.dataset.prevValue = formDept.value;
      }

      const formCat = document.getElementById('form-full-category');
      if (formCat && superCatsCache.length > 0) {
        const WEBSITE_MAIN_ORDER = ['ประกาศ/คำสั่ง', 'แต่งตั้งคณะกรรมการ', 'ฝึกอบรม/สัมมนา', 'หนังสือเวียนทั่วไป'];
        const prev = formCat.value;
        formCat.innerHTML = '<option value="">เลือกหมวดหมู่</option>';
        const activeMains = superCatsCache
          .filter(c => !c.parent_id && c.publish !== false && (
            WEBSITE_MAIN_ORDER.includes(c.name) ||
            superCatsCache.some(sub => Number(sub.parent_id) === Number(c.id)) ||
            Number(c.id) >= 80
          ))
          .sort((a, b) => {
            const ia = WEBSITE_MAIN_ORDER.indexOf(a.name);
            const ib = WEBSITE_MAIN_ORDER.indexOf(b.name);
            if (ia !== -1 && ib !== -1) return ia - ib;
            if (ia !== -1) return -1;
            if (ib !== -1) return 1;
            return (Number(a.id) || 0) - (Number(b.id) || 0);
          });
        activeMains.forEach(c => {
          const opt = document.createElement('option');
          opt.value = c.name;
          opt.textContent = c.name;
          formCat.appendChild(opt);
          const subs = Array.from(new Set(
            superCatsCache
              .filter(sub => Number(sub.parent_id) === Number(c.id) && sub.publish !== false)
              .map(s => s.name)
          ));
          if (subs.length > 0 && typeof SUB_CATEGORIES_MAP === 'object') {
            SUB_CATEGORIES_MAP[c.name] = subs;
          }
        });
        if (prev) formCat.value = prev;
      }
      superDocFiltersLoaded = false;
    }

    const SUPER_DIVISIONS_SET = new Set([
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
    ]);

    function onSuperMinistryFilterChange() {
      const minFilter = (document.getElementById('super-ministry-filter')?.value || '').trim();
      const deptSel = document.getElementById('super-dept-level-filter');
      const divSel = document.getElementById('super-div-level-filter');
      if (divSel) {
        divSel.innerHTML = '<option value="">3. ทุกกอง / ศูนย์ / สำนัก</option>';
        divSel.classList.add('hidden');
      }
      if (deptSel) {
        if (!minFilter) {
          deptSel.innerHTML = '<option value="">2. ทุกกรม / หน่วยงานหลัก</option>';
          deptSel.classList.add('hidden');
        } else {
          const getMin = (name) => (typeof window.vayupakGetMinistryForDept === 'function'
            ? window.vayupakGetMinistryForDept(name)
            : 'หน่วยงานอิสระ / อื่นๆ');
          const topDepts = superDeptsCache.filter(d => getMin(d.name) === minFilter && !SUPER_DIVISIONS_SET.has((d.name || '').trim()));
          deptSel.innerHTML = '<option value="">2. ทุกกรม / หน่วยงานหลัก</option>';
          topDepts.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.name;
            opt.textContent = d.name;
            deptSel.appendChild(opt);
          });
          deptSel.classList.remove('hidden');
        }
      }
      renderSuperDepartmentsList();
    }

    function onSuperDeptLevelFilterChange() {
      const deptVal = (document.getElementById('super-dept-level-filter')?.value || '').trim();
      const divSel = document.getElementById('super-div-level-filter');
      if (divSel) {
        if (deptVal === 'สำนักงานปลัดกระทรวงการคลัง') {
          const divs = superDeptsCache.filter(d => SUPER_DIVISIONS_SET.has((d.name || '').trim()));
          divSel.innerHTML = '<option value="">3. ทุกกอง / ศูนย์ / สำนัก</option>';
          divs.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.name;
            opt.textContent = d.name;
            divSel.appendChild(opt);
          });
          divSel.classList.toggle('hidden', divs.length === 0);
        } else {
          divSel.innerHTML = '<option value="">3. ทุกกอง / ศูนย์ / สำนัก</option>';
          divSel.classList.add('hidden');
        }
      }
      renderSuperDepartmentsList();
    }

    function renderSuperDepartmentsList() {
      const container = document.getElementById('super-depts-list');
      const countEl = document.getElementById('super-depts-count');
      const q = (document.getElementById('super-dept-search')?.value || '').trim().toLowerCase();
      const minFilter = (document.getElementById('super-ministry-filter')?.value || '').trim();
      const deptFilter = (document.getElementById('super-dept-level-filter')?.value || '').trim();
      const divFilter = (document.getElementById('super-div-level-filter')?.value || '').trim();
      if (!container) return;

      const getMin = (name) => (typeof window.vayupakGetMinistryForDept === 'function'
        ? window.vayupakGetMinistryForDept(name)
        : 'หน่วยงานอิสระ / อื่นๆ');

      const list = superDeptsCache.filter(d => {
        const dName = (d.name || '').trim();
        if (q && !dName.toLowerCase().includes(q)) return false;
        if (minFilter && getMin(dName) !== minFilter) return false;
        if (divFilter) return dName === divFilter;
        if (deptFilter) {
          if (deptFilter === 'สำนักงานปลัดกระทรวงการคลัง') {
            return dName === deptFilter || SUPER_DIVISIONS_SET.has(dName);
          }
          return dName === deptFilter;
        }
        return true;
      });
      if (countEl) countEl.textContent = `${superDeptsCache.length} หน่วยงาน`;

      if (list.length === 0) {
        container.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">ไม่พบข้อมูลสำนัก / กอง</div>';
        return;
      }

      const groups = new Map();
      list.forEach(d => {
        const m = getMin(d.name);
        if (!groups.has(m)) groups.set(m, []);
        groups.get(m).push(d);
      });

      const sortedMinistries = Array.from(groups.keys()).sort((a, b) => {
        if (a === 'กระทรวงการคลัง') return -1;
        if (b === 'กระทรวงการคลัง') return 1;
        if (a === 'สำนักนายกรัฐมนตรี') return -1;
        if (b === 'สำนักนายกรัฐมนตรี') return 1;
        if (a === 'หน่วยงานอิสระ / อื่นๆ') return 1;
        if (b === 'หน่วยงานอิสระ / อื่นๆ') return -1;
        return a.localeCompare(b, 'th');
      });

      const SUPER_DIVISIONS = new Set([
        'ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร',
        'ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร สป.กค.',
        'สำนักบริหารทรัพยากรบุคคล',
        'สำนักบริหารทรัพยากรบุคคล สำนักงานปลัดกระทรวงการคลัง',
        'สำนักงานปลัดกระทรวงการคลัง สำนักบริหารทรัพยากรบุคคล',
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
        'สตก.',
        'สบค.'
      ]);

      const renderDeptRow = (d, idxNum, extraClass = 'pl-7 pr-3.5 py-3 border-l-2 border-sky-200 ml-3') => {
        const isActive = d.publish !== false;
        const docCnt = Number(d.doc_count) || 0;
        return `
          <div class="${extraClass} flex items-center justify-between gap-3 ${isActive ? 'hover:bg-slate-50' : 'bg-slate-50/80 opacity-70'} transition">
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-7 h-7 rounded-lg ${isActive ? 'bg-blue-50 text-blue-600' : 'bg-slate-200 text-slate-500'} flex items-center justify-center font-bold text-[11px] shrink-0">${String(idxNum).padStart(2, '0')}</div>
              <div class="min-w-0">
                <div class="font-semibold text-slate-800 text-xs sm:text-sm truncate">${escapeHtml(d.name)}</div>
                <div class="text-[11px] text-slate-400">เอกสารในระบบ: ${docCnt.toLocaleString()} รายการ</div>
              </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <button type="button" onclick="toggleSuperDeptPublish(${d.id}, ${isActive})" class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold border transition ${isActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-300 hover:bg-slate-200'}" title="คลิกเพื่อสลับสถานะ">
                ${isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน'}
              </button>
              <button type="button" onclick="openSuperDeptModal(${d.id})" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไข">
                <i class="fa-solid fa-pen text-[11px]"></i>
              </button>
              <button type="button" onclick="deleteSuperDept(${d.id}, ${docCnt})" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบ">
                <i class="fa-solid fa-trash-can text-[11px]"></i>
              </button>
            </div>
          </div>`;
      };

      let globalIdx = 0;
      container.innerHTML = sortedMinistries.map((ministry, mIdx) => {
        const items = groups.get(ministry) || [];
        const isExpanded = Boolean(q || minFilter || ministry === 'กระทรวงการคลัง' || mIdx === 0);
        const groupId = `super-min-group-${mIdx}`;
        const headerHtml = `
          <button type="button" onclick="const el=document.getElementById('${groupId}');const ic=this.querySelector('.min-chevron');if(el){el.classList.toggle('hidden');if(ic)ic.classList.toggle('rotate-180');}" class="w-full px-3.5 py-2.5 bg-slate-100/90 hover:bg-slate-200/70 border-y border-slate-200/80 flex items-center justify-between sticky top-0 z-10 transition text-left">
            <span class="font-bold text-slate-800 text-xs flex items-center gap-2">
              <i class="fa-solid fa-chevron-down min-chevron text-[10px] text-slate-500 transition-transform ${isExpanded ? '' : '-rotate-90'}"></i>
              <i class="fa-solid fa-building-columns text-royal-600 text-[11px]"></i>
              <span>${escapeHtml(ministry)}</span>
            </span>
            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-white text-slate-600 border border-slate-200">${items.length} กรม/สำนัก</span>
          </button>`;

        let rowsHtml = '';
        if (ministry === 'กระทรวงการคลัง') {
          const divisions = items.filter(d => SUPER_DIVISIONS.has((d.name || '').trim()));
          const topDepts = items.filter(d => !SUPER_DIVISIONS.has((d.name || '').trim()));
          rowsHtml = topDepts.map(d => {
            globalIdx += 1;
            let html = renderDeptRow(d, globalIdx);
            if ((d.name || '').trim() === 'สำนักงานปลัดกระทรวงการคลัง' && divisions.length > 0) {
              const divGroupId = `super-div-group-${mIdx}`;
              const divExpanded = Boolean(q);
              html += `
                <button type="button" onclick="const el=document.getElementById('${divGroupId}');const ic=this.querySelector('.div-chevron');if(el){el.classList.toggle('hidden');if(ic)ic.classList.toggle('rotate-180');}" class="w-full pl-10 pr-3.5 py-1.5 bg-sky-50/70 hover:bg-sky-100/60 border-l-2 border-sky-300 ml-3 flex items-center justify-between text-left transition">
                  <span class="text-[11px] font-semibold text-sky-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-chevron-down div-chevron text-[9px] transition-transform ${divExpanded ? '' : '-rotate-90'}"></i>
                    <span>กอง / ศูนย์ / สำนัก ภายใต้ สป.กค. (${divisions.length})</span>
                  </span>
                </button>
                <div id="${divGroupId}" class="divide-y divide-slate-100 ${divExpanded ? '' : 'hidden'}">
                  ${divisions.map(dv => { globalIdx += 1; return renderDeptRow(dv, globalIdx, 'pl-12 pr-3.5 py-2.5 border-l-2 border-indigo-200 ml-6'); }).join('')}
                </div>`;
            }
            return html;
          }).join('');
          if (!topDepts.some(d => (d.name || '').trim() === 'สำนักงานปลัดกระทรวงการคลัง') && divisions.length > 0) {
            rowsHtml += divisions.map(dv => { globalIdx += 1; return renderDeptRow(dv, globalIdx); }).join('');
          }
        } else {
          rowsHtml = items.map(d => {
            globalIdx += 1;
            return renderDeptRow(d, globalIdx);
          }).join('');
        }
        return `${headerHtml}<div id="${groupId}" class="divide-y divide-slate-100 ${isExpanded ? '' : 'hidden'}">${rowsHtml}</div>`;
      }).join('');
    }

    function renderSuperCategoriesList() {
      const container = document.getElementById('super-cats-list');
      const countEl = document.getElementById('super-cats-count');
      const q = (document.getElementById('super-cat-search')?.value || '').trim().toLowerCase();
      if (!container) return;

      const WEBSITE_MAIN_ORDER = ['ประกาศ/คำสั่ง', 'แต่งตั้งคณะกรรมการ', 'ฝึกอบรม/สัมมนา', 'หนังสือเวียนทั่วไป'];
      const subsByParent = new Map();
      superCatsCache.filter(c => c.parent_id).forEach(sub => {
        const pid = Number(sub.parent_id);
        if (!subsByParent.has(pid)) subsByParent.set(pid, []);
        subsByParent.get(pid).push(sub);
      });

      const mains = superCatsCache
        .filter(c => !c.parent_id && (
          WEBSITE_MAIN_ORDER.includes(c.name) ||
          (subsByParent.get(Number(c.id)) || []).length > 0 ||
          Number(c.id) >= 80
        ))
        .sort((a, b) => {
          const ia = WEBSITE_MAIN_ORDER.indexOf(a.name);
          const ib = WEBSITE_MAIN_ORDER.indexOf(b.name);
          if (ia !== -1 && ib !== -1) return ia - ib;
          if (ia !== -1) return -1;
          if (ib !== -1) return 1;
          return (Number(a.id) || 0) - (Number(b.id) || 0);
        });

      const filteredMains = mains.filter(m => {
        if (!q) return true;
        const mMatch = (m.name || '').toLowerCase().includes(q) || (m.alias || '').toLowerCase().includes(q);
        const childMatch = (subsByParent.get(Number(m.id)) || []).some(s => (s.name || '').toLowerCase().includes(q));
        return mMatch || childMatch;
      });

      const totalSubCount = mains.reduce((sum, m) => sum + (subsByParent.get(Number(m.id)) || []).length, 0);
      if (countEl) countEl.textContent = `${mains.length} หมวดใหญ่ / ${totalSubCount} หมวดย่อย`;

      if (filteredMains.length === 0) {
        container.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">ไม่พบข้อมูลหมวดหมู่เอกสาร</div>';
        return;
      }

      container.innerHTML = filteredMains.map((c, idx) => {
        const isActive = c.publish !== false;
        const allSubs = subsByParent.get(Number(c.id)) || [];
        const docCnt = (Number(c.doc_count) || 0) + allSubs.reduce((sum, s) => sum + (Number(s.doc_count) || 0), 0);
        const visibleSubs = q
          ? allSubs.filter(s => (s.name || '').toLowerCase().includes(q) || (c.name || '').toLowerCase().includes(q))
          : allSubs;

        const subsHtml = visibleSubs.length > 0 ? `
          <div class="bg-slate-50/70 border-t border-slate-100 pl-6 pr-3 py-2 space-y-1.5">
            ${visibleSubs.map(sub => {
              const subActive = sub.publish !== false;
              const subDocCnt = Number(sub.doc_count) || 0;
              const circularTab = window.VAYUPAK_CIRCULAR_DEST_MAP ? window.VAYUPAK_CIRCULAR_DEST_MAP[sub.name] : null;
              const portalBadge = circularTab
                ? `<span class="inline-flex items-center gap-1 text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium" title="รองรับแสดงบนหน้าหนังสือเวียน (vayupak.net)"><i class="fa-solid fa-globe text-[9px]"></i>vayupak.net: ${escapeHtml(circularTab)}</span>`
                : `<span class="inline-flex items-center gap-1 text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 border border-slate-200 font-medium" title="แสดงเฉพาะหน้า สป.กค. (index.php)">สป.กค. เท่านั้น</span>`;
              return `
                <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white border border-slate-200/80 ${subActive ? '' : 'opacity-65'} hover:border-indigo-200 transition">
                  <div class="flex items-center gap-2.5 min-w-0">
                    <span class="text-indigo-400 text-xs font-bold">↳</span>
                    <div class="min-w-0">
                      <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="font-medium text-slate-800 text-xs truncate">${escapeHtml(sub.name)}</span>
                        ${portalBadge}
                      </div>
                      <div class="text-[10.5px] text-slate-400">เอกสาร: ${subDocCnt.toLocaleString()} รายการ</div>
                    </div>
                  </div>
                  <div class="flex items-center gap-1 shrink-0">
                    <button type="button" onclick="toggleSuperCatPublish(${sub.id}, ${subActive})" class="text-[10.5px] px-2 py-0.5 rounded-full font-semibold border transition ${subActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-300 hover:bg-slate-200'}">
                      ${subActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน'}
                    </button>
                    <button type="button" onclick="openSuperCatModal(${sub.id})" class="w-6 h-6 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไขหมวดหมู่ย่อย">
                      <i class="fa-solid fa-pen text-[10px]"></i>
                    </button>
                    <button type="button" onclick="deleteSuperCat(${sub.id}, ${subDocCnt}, false)" class="w-6 h-6 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบหมวดหมู่ย่อย">
                      <i class="fa-solid fa-trash-can text-[10px]"></i>
                    </button>
                  </div>
                </div>
              `;
            }).join('')}
          </div>
        ` : '';

        return `
          <div class="${isActive ? '' : 'opacity-75'}">
            <div class="p-3.5 flex items-center justify-between gap-3 ${isActive ? 'hover:bg-slate-50' : 'bg-slate-50/80'} transition">
              <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl ${isActive ? 'bg-indigo-600 text-white shadow-2xs' : 'bg-slate-300 text-slate-600'} flex items-center justify-center font-bold text-xs shrink-0">${String(idx + 1).padStart(2, '0')}</div>
                <div class="min-w-0">
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-bold text-slate-900 text-xs sm:text-sm truncate">${escapeHtml(c.name)}</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 font-semibold">${allSubs.length} หมวดย่อย</span>
                  </div>
                  <div class="text-[11px] text-slate-400 truncate">รหัส: ${escapeHtml(c.alias || '-')} • เอกสาร: ${docCnt.toLocaleString()} รายการ</div>
                </div>
              </div>
              <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" onclick="openSuperCatModal(null, ${c.id})" class="px-2 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-semibold flex items-center gap-1 transition" title="เพิ่มหมวดหมู่ย่อยในหัวข้อนี้">
                  <i class="fa-solid fa-plus text-[9px]"></i>
                  <span>ย่อย</span>
                </button>
                <button type="button" onclick="toggleSuperCatPublish(${c.id}, ${isActive})" class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold border transition ${isActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-300 hover:bg-slate-200'}" title="คลิกเพื่อสลับสถานะ">
                  ${isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน'}
                </button>
                <button type="button" onclick="openSuperCatModal(${c.id})" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไขหมวดหมู่ใหญ่">
                  <i class="fa-solid fa-pen text-[11px]"></i>
                </button>
                <button type="button" onclick="deleteSuperCat(${c.id}, ${docCnt}, true)" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบหมวดหมู่ใหญ่">
                  <i class="fa-solid fa-trash-can text-[11px]"></i>
                </button>
              </div>
            </div>
            ${subsHtml}
          </div>
        `;
      }).join('');
    }

    function openSuperDeptModal(id = null) {
      const dept = id ? superDeptsCache.find(d => Number(d.id) === Number(id)) : null;
      document.getElementById('super-dept-edit-id').value = dept ? dept.id : '';
      document.getElementById('super-dept-modal-title').textContent = dept ? 'แก้ไขชื่อสำนัก / กอง' : 'เพิ่มสำนัก / กองใหม่';
      const nameInput = document.getElementById('super-dept-name');
      const ministryInput = document.getElementById('super-dept-ministry');
      const ministryList = document.getElementById('super-dept-ministry-list');
      const hintBox = document.getElementById('super-dept-match-hint');
      if (ministryList) {
        const defaultMinistries = ['กระทรวงการคลัง', 'สำนักนายกรัฐมนตรี', 'กระทรวงกลาโหม', 'กระทรวงการต่างประเทศ', 'กระทรวงการท่องเที่ยวและกีฬา', 'กระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์', 'กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม', 'กระทรวงเกษตรและสหกรณ์', 'กระทรวงคมนาคม', 'กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม', 'กระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม', 'กระทรวงพลังงาน', 'กระทรวงพาณิชย์', 'กระทรวงมหาดไทย', 'กระทรวงยุติธรรม', 'กระทรวงแรงงาน', 'กระทรวงวัฒนธรรม', 'กระทรวงศึกษาธิการ', 'กระทรวงสาธารณสุข', 'กระทรวงอุตสาหกรรม'];
        const existingMinistries = superDeptsCache.map(d => (d.ministry || '').trim()).filter(Boolean);
        const allMinistries = Array.from(new Set([...defaultMinistries, ...existingMinistries]));
        ministryList.innerHTML = allMinistries.map(m => `<option value="${escapeHtml(m)}"></option>`).join('');
      }
      if (ministryInput) ministryInput.value = dept ? (dept.ministry || '') : '';
      if (nameInput) nameInput.value = dept ? (dept.name || '') : '';
      document.getElementById('super-dept-publish').checked = dept ? (dept.publish !== false) : true;

      const updateMatchHint = () => {
        if (!hintBox || !nameInput) return;
        const val = nameInput.value.trim();
        const otherNames = superDeptsCache
          .filter(d => !dept || Number(d.id) !== Number(dept.id))
          .map(d => d.name)
          .filter(Boolean);
        const matched = val && typeof window.vayupakFindMatchedDepartmentName === 'function'
          ? window.vayupakFindMatchedDepartmentName(val, otherNames)
          : null;
        if (matched) {
          hintBox.innerHTML = `<i class="fa-solid fa-circle-info text-amber-600 mt-0.5 flex-shrink-0"></i><div>พบหน่วยงานที่ตรงกันอยู่แล้วในระบบ: <strong>${escapeHtml(matched)}</strong><br><span class="text-amber-800">${dept ? 'ไม่สามารถเปลี่ยนชื่อให้ซ้ำกับหน่วยงานอื่นได้' : 'ระบบจะเลือกใช้หน่วยงานเดิมแทนโดยไม่สร้างซ้ำ'}</span></div>`;
          hintBox.classList.remove('hidden');
        } else {
          hintBox.classList.add('hidden');
          hintBox.innerHTML = '';
        }
      };
      if (nameInput) nameInput.oninput = updateMatchHint;
      updateMatchHint();
      document.getElementById('modal-super-dept').classList.remove('hidden');
    }

    function closeSuperDeptModal() {
      document.getElementById('modal-super-dept').classList.add('hidden');
    }

    async function saveSuperDept() {
      const id = document.getElementById('super-dept-edit-id').value.trim();
      const name = document.getElementById('super-dept-name').value.trim();
      const ministry = (document.getElementById('super-dept-ministry')?.value || '').trim();
      const publish = document.getElementById('super-dept-publish').checked;
      if (!name) return;

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const url = id ? `${window.VAYUPAK_API_BASE}/departments/${id}` : `${window.VAYUPAK_API_BASE}/departments`;
        const res = await fetch(url, {
          method: id ? 'PUT' : 'POST',
          headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
          body: JSON.stringify({ name, ministry: ministry || null, publish })
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถบันทึกสำนัก/กองได้');
        closeSuperDeptModal();
        showToast(
          json.existed
            ? (json.message || `พบหน่วยงาน "${json.data?.name || name}" มีอยู่ในระบบแล้ว จึงใช้รายการเดิมแทน`)
            : (id ? 'แก้ไขสำนัก/กองเรียบร้อยแล้ว' : 'เพิ่มสำนัก/กองใหม่เรียบร้อยแล้ว'),
          'success'
        );
        if (!json.existed) {
          addAuditLog(id ? 'แก้ไขสำนัก/กอง' : 'เพิ่มสำนัก/กอง', name);
        }
        await loadSuperStructure();
      } catch (err) {
        showToast(err.message || 'เกิดข้อผิดพลาด', 'error');
      }
    }

    async function toggleSuperDeptPublish(id, currentPublish) {
      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/departments/${id}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
          body: JSON.stringify({ publish: !currentPublish })
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถเปลี่ยนสถานะได้');
        showToast('อัปเดตสถานะหน่วยงานเรียบร้อยแล้ว', 'success');
        await loadSuperStructure();
      } catch (err) {
        showToast(err.message || 'เกิดข้อผิดพลาด', 'error');
      }
    }

    async function deleteSuperDept(id, docCnt = 0) {
      const msgHtml = docCnt > 0
        ? `หน่วยงานนี้มีเอกสารผูกอยู่ <strong>${docCnt} รายการ</strong><br>หากลบ เอกสารจะยังคงอยู่โดยไม่สังกัดหน่วยงานนี้ ยืนยันการลบหรือไม่?`
        : 'ยืนยันการลบสำนัก/กองนี้ใช่หรือไม่?';
      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการลบสำนัก / กอง',
        messageHtml: msgHtml,
        confirmText: 'ยืนยันการลบ'
      });
      if (!confirmed) return;
      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/departments/${id}`, {
          method: 'DELETE',
          headers: { Authorization: `Bearer ${token}` }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถลบสำนัก/กองได้');
        showToast('ลบสำนัก/กองเรียบร้อยแล้ว', 'success');
        addAuditLog('ลบสำนัก/กอง', `ID:${id}`);
        await loadSuperStructure();
      } catch (err) {
        showToast(err.message || 'เกิดข้อผิดพลาด', 'error');
      }
    }

    function onSuperCatParentChange(val) {
      const wrap = document.getElementById('super-cat-custom-parent-wrap');
      const input = document.getElementById('super-cat-custom-parent-name');
      if (!wrap) return;
      if (val === '__custom__') {
        wrap.classList.remove('hidden');
        if (input) input.focus();
      } else {
        wrap.classList.add('hidden');
        if (input) input.value = '';
      }
    }

    function openSuperCatModal(id = null, defaultParentId = null) {
      const cat = id ? superCatsCache.find(c => Number(c.id) === Number(id)) : null;
      const parentSelect = document.getElementById('super-cat-parent');
      const WEBSITE_MAIN_ORDER = ['ประกาศ/คำสั่ง', 'แต่งตั้งคณะกรรมการ', 'ฝึกอบรม/สัมมนา', 'หนังสือเวียนทั่วไป'];
      if (parentSelect) {
        parentSelect.innerHTML = '<option value="">เป็นหมวดหมู่ใหญ่ (หัวข้อหลัก)</option>';
        superCatsCache
          .filter(c => !c.parent_id && (WEBSITE_MAIN_ORDER.includes(c.name) || Number(c.id) >= 80 || superCatsCache.some(sub => Number(sub.parent_id) === Number(c.id))) && (!cat || Number(c.id) !== Number(cat.id)))
          .forEach(m => {
            const opt = document.createElement('option');
            opt.value = m.id;
            opt.textContent = `หมวดหมู่ย่อยของ: ${m.name}`;
            parentSelect.appendChild(opt);
          });
        const customOpt = document.createElement('option');
        customOpt.value = '__custom__';
        customOpt.textContent = '+ กรอกชื่อหมวดหมู่ใหญ่ใหม่เอง...';
        parentSelect.appendChild(customOpt);
        parentSelect.value = cat ? (cat.parent_id || '') : (defaultParentId || '');
        onSuperCatParentChange(parentSelect.value);
      }
      document.getElementById('super-cat-edit-id').value = cat ? cat.id : '';
      document.getElementById('super-cat-modal-title').textContent = cat
        ? (cat.parent_id ? 'แก้ไขหมวดหมู่ย่อย' : 'แก้ไขหมวดหมู่ใหญ่')
        : (defaultParentId ? 'เพิ่มหมวดหมู่ย่อยใหม่' : 'เพิ่มหมวดหมู่เอกสารใหม่');
      document.getElementById('super-cat-name').value = cat ? (cat.name || '') : '';
      document.getElementById('super-cat-alias').value = cat ? (cat.alias || '') : '';
      document.getElementById('super-cat-text').value = cat ? (cat.text || '') : '';
      document.getElementById('super-cat-show-sp').checked = cat ? (cat.show_sp !== false) : true;
      document.getElementById('super-cat-show-vayupak').checked = cat ? (cat.show_vayupak !== false) : true;
      document.getElementById('super-cat-publish').checked = cat ? (cat.publish !== false) : true;
      document.getElementById('modal-super-cat').classList.remove('hidden');
    }

    function closeSuperCatModal() {
      document.getElementById('modal-super-cat').classList.add('hidden');
    }

    async function saveSuperCat() {
      const id = document.getElementById('super-cat-edit-id').value.trim();
      const parentVal = document.getElementById('super-cat-parent')?.value || '';
      const customParentName = (document.getElementById('super-cat-custom-parent-name')?.value || '').trim();
      const name = document.getElementById('super-cat-name').value.trim();
      const alias = document.getElementById('super-cat-alias').value.trim();
      const text = document.getElementById('super-cat-text').value.trim();
      const publish = document.getElementById('super-cat-publish').checked;
      const show_sp = document.getElementById('super-cat-show-sp').checked;
      const show_vayupak = document.getElementById('super-cat-show-vayupak').checked;
      if (!name) return;

      if (parentVal === '__custom__' && !customParentName) {
        showToast('กรุณากรอกชื่อหมวดหมู่ใหญ่ใหม่', 'error');
        document.getElementById('super-cat-custom-parent-name')?.focus();
        return;
      }

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        let resolvedParentId = parentVal && parentVal !== '__custom__' ? Number(parentVal) : null;

        if (parentVal === '__custom__') {
          const existingMain = superCatsCache.find(c => !c.parent_id && (c.name || '').trim() === customParentName);
          if (existingMain) {
            resolvedParentId = Number(existingMain.id);
          } else {
            const pRes = await fetch(`${window.VAYUPAK_API_BASE}/categories`, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
              body: JSON.stringify({ name: customParentName, alias: customParentName, text: customParentName, publish: true, parent_id: null })
            });
            const pJson = await pRes.json();
            if (!pRes.ok || !pJson.success) throw new Error(pJson.message || 'ไม่สามารถสร้างหมวดหมู่ใหญ่ใหม่ได้');
            resolvedParentId = Number(pJson.data.id);
          }
        }

        const url = id ? `${window.VAYUPAK_API_BASE}/categories/${id}` : `${window.VAYUPAK_API_BASE}/categories`;
        const res = await fetch(url, {
          method: id ? 'PUT' : 'POST',
          headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
          body: JSON.stringify({
            name,
            alias,
            text,
            publish,
            show_sp,
            show_vayupak,
            parent_id: resolvedParentId
          })
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถบันทึกหมวดหมู่ได้');
        closeSuperCatModal();
        showToast(
          json.existed
            ? (json.message || `พบหมวดหมู่ "${json.data?.name || name}" มีอยู่ในระบบแล้ว`)
            : (id ? 'แก้ไขหมวดหมู่เรียบร้อยแล้ว' : 'เพิ่มหมวดหมู่ใหม่เรียบร้อยแล้ว'),
          'success'
        );
        if (!json.existed) {
          addAuditLog(id ? 'แก้ไขหมวดหมู่เอกสาร' : 'เพิ่มหมวดหมู่เอกสาร', name);
        }
        await loadSuperStructure();
      } catch (err) {
        showToast(err.message || 'เกิดข้อผิดพลาด', 'error');
      }
    }

    async function toggleSuperCatPublish(id, currentPublish) {
      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/categories/${id}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
          body: JSON.stringify({ publish: !currentPublish })
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถเปลี่ยนสถานะได้');
        showToast('อัปเดตสถานะหมวดหมู่เรียบร้อยแล้ว', 'success');
        await loadSuperStructure();
      } catch (err) {
        showToast(err.message || 'เกิดข้อผิดพลาด', 'error');
      }
    }

    async function deleteSuperCat(id, docCnt = 0, isMain = true) {
      const msgHtml = isMain
        ? `ยืนยันการลบหมวดหมู่ใหญ่นี้ใช่หรือไม่?<br><span class="text-slate-600">หมวดหมู่ย่อยภายใต้หัวข้อนี้จะถูกลบด้วย${docCnt > 0 ? ` และเอกสาร ${docCnt} รายการจะไม่สังกัดหมวดหมู่นี้` : ''}</span>`
        : `ยืนยันการลบหมวดหมู่ย่อยนี้ใช่หรือไม่?${docCnt > 0 ? `<br><span class="text-slate-600">เอกสาร ${docCnt} รายการจะยังคงอยู่</span>` : ''}`;
      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการลบหมวดหมู่',
        messageHtml: msgHtml,
        confirmText: 'ยืนยันการลบ'
      });
      if (!confirmed) return;
      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/categories/${id}`, {
          method: 'DELETE',
          headers: { Authorization: `Bearer ${token}` }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถลบหมวดหมู่ได้');
        showToast('ลบหมวดหมู่เรียบร้อยแล้ว', 'success');
        addAuditLog('ลบหมวดหมู่เอกสาร', `ID:${id}`);
        await loadSuperStructure();
      } catch (err) {
        showToast(err.message || 'เกิดข้อผิดพลาด', 'error');
      }
    }

    async function loadMasterDocFilters() {
      if (superDocFiltersLoaded) return;
      superDocFiltersLoaded = true;
      try {
        const [catRes, deptRes] = await Promise.all([
          fetch(`${window.VAYUPAK_API_BASE}/categories`),
          fetch(`${window.VAYUPAK_API_BASE}/departments`)
        ]);
        if (catRes.ok) {
          const catJson = await catRes.json();
          const catSelect = document.getElementById('doc-master-category-filter');
          const modalCatSelect = document.getElementById('super-edit-doc-category');
          if (catSelect && Array.isArray(catJson.data)) {
            catSelect.innerHTML = '<option value="all">ทุกหมวดหมู่เอกสาร</option>';
            if (modalCatSelect) modalCatSelect.innerHTML = '';
            catJson.data.forEach(c => {
              const opt = document.createElement('option');
              opt.value = c.name;
              opt.textContent = `${c.name} (${(Number(c.doc_count) || 0).toLocaleString()})`;
              catSelect.appendChild(opt);
              if (modalCatSelect) {
                const mOpt = document.createElement('option');
                mOpt.value = c.name;
                mOpt.textContent = c.name;
                modalCatSelect.appendChild(mOpt);
              }
            });
          }
        }
        if (deptRes.ok) {
          const deptJson = await deptRes.json();
          const deptSelect = document.getElementById('doc-master-dept-filter');
          const modalDeptSelect = document.getElementById('super-edit-doc-dept');
          if (deptSelect && Array.isArray(deptJson.data)) {
            deptSelect.innerHTML = '<option value="all">ทุกสำนัก/กอง</option>';
            if (modalDeptSelect) modalDeptSelect.innerHTML = '<option value="">-- ไม่ระบุหน่วยงาน --</option>';
            const merged = new Map();
            deptJson.data.forEach(d => {
              const n = (d.name || '').trim();
              if (n) merged.set(n, (merged.get(n) || 0) + (Number(d.doc_count) || 0));
            });
            Array.from(merged.entries()).forEach(([name, count]) => {
              const opt = document.createElement('option');
              opt.value = name;
              opt.textContent = `${name} (${count.toLocaleString()})`;
              deptSelect.appendChild(opt);
              if (modalDeptSelect) {
                const mOpt = document.createElement('option');
                mOpt.value = name;
                mOpt.textContent = name;
                modalDeptSelect.appendChild(mOpt);
              }
            });
          }
        }
      } catch (e) {}
    }

    function onMasterDocsFilterChange() {
      superDocPage = 1;
      renderMasterDocsTable();
    }

    async function changeSuperDocsPage(delta) {
      const next = superDocPage + delta;
      if (next < 1 || next > superDocTotalPages) return;
      superDocPage = next;
      await renderMasterDocsTable();
      const tableEl = document.getElementById('master-docs-tbody')?.closest('table');
      if (tableEl) tableEl.scrollIntoView({ behavior: 'instant', block: 'start' });
    }

    async function renderMasterDocsTable(filtered = null) {
      loadMasterDocFilters();
      if (filtered !== null) {
        populateDocsTbody(filtered, superDocTotalItems);
        return;
      }
      const q = (document.getElementById('doc-master-search')?.value || '').trim();
      const cat = document.getElementById('doc-master-category-filter')?.value || 'all';
      const dept = document.getElementById('doc-master-dept-filter')?.value || 'all';
      const vayupakVal = document.getElementById('doc-master-vayupak-filter')?.value || 'all';

      const params = new URLSearchParams({
        page: String(superDocPage),
        limit: String(SUPER_DOC_LIMIT)
      });
      if (q) params.set('search', q);
      if (cat && cat !== 'all') params.set('category', cat);
      if (dept && dept !== 'all') params.set('department', dept);
      if (vayupakVal === 'true' || vayupakVal === 'false') params.set('vayupak_only', vayupakVal);

      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/documents?${params}`, {
          headers: window.vayupakAuthHeaders()
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const json = await res.json();
        superAdminDocsCache = (json.data || []).map(window.vayupakMapApiDoc);
        superDocTotalItems = json.pagination?.total_items ?? superAdminDocsCache.length;
        superDocTotalPages = json.pagination?.total_pages || 1;
        const vFilterEl = document.getElementById('doc-master-vayupak-filter');
        if (vFilterEl && json.stats && typeof json.stats.vayupak_all === 'number') {
          const optAll = vFilterEl.querySelector('option[value="all"]');
          const optTrue = vFilterEl.querySelector('option[value="true"]');
          const optFalse = vFilterEl.querySelector('option[value="false"]');
          if (optAll) optAll.textContent = `ช่องทาง: ทั้งหมด (${json.stats.vayupak_all.toLocaleString()})`;
          if (optTrue) optTrue.textContent = `เผยแพร่บน vayupak.net ด้วย (${(json.stats.vayupak_on || 0).toLocaleString()})`;
          if (optFalse) optFalse.textContent = `เฉพาะหน้า สป.กค. เท่านั้น (${(json.stats.vayupak_off || 0).toLocaleString()})`;
        }
        populateDocsTbody(superAdminDocsCache, superDocTotalItems);
      } catch (err) {
        console.error('SuperAdmin fetch docs error:', err);
        populateDocsTbody([], 0);
      }
    }

    function populateDocsTbody(docs, totalInDb = null) {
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
        const isPublished = doc.is_published !== false;
        const isScheduled = !!doc.is_scheduled;
        const isLive = doc.is_live !== undefined ? !!doc.is_live : (isPublished && !isScheduled);
        const isPinned = !!doc.is_pinned;
        tr.className = !isPublished
          ? "bg-slate-200/75 hover:bg-slate-200 text-slate-500 transition"
          : (isScheduled ? "bg-indigo-50/40 hover:bg-indigo-50/70 transition text-slate-700" : "hover:bg-sky-50/40 transition text-slate-700");
        const catInfo = catNames[doc.category] || { name: doc.category || 'ทั่วไป', color: "text-royal-700 bg-sky-50 border-sky-200" };

        const isLink = doc.doc_type === 'link';
        const docNo = doc.doc_no_display || doc.doc_number || doc.doc_no || '-';
        const docDate = doc.upload_date_th || doc.date_th || doc.date || '-';
        const targetId = doc.id !== undefined ? doc.id : idx;
        const itemNumber = (superDocPage - 1) * SUPER_DOC_LIMIT + idx + 1;

        tr.innerHTML = `
          <!-- # -->
          <td class="py-3 px-3 text-center text-slate-400 font-mono text-[11px]">${itemNumber}</td>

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
                ${docNo}
              </span>
              ${doc.urgency && doc.urgency !== 'ปกติ' ? `
                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full ${doc.urgency === 'ด่วนที่สุด' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800'}">
                  ${doc.urgency}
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
                  <span>ตั้งเวลาขึ้นเว็บ: ${doc.publish_start_th} (เห็นเฉพาะผู้อัปโหลด)</span>
                </span>
              ` : ''}
              ${!isPublished ? `
                <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 border border-slate-300">
                  <i class="fa-solid fa-eye-slash text-[9px]"></i>
                  <span>ยังไม่โชว์ในเว็บ (ฉบับร่าง • เห็นเฉพาะผู้อัปโหลด)</span>
                </span>
              ` : ''}
            </div>

            <a href="#" onclick="openSuperAdminEditDoc('${targetId}'); return false;" class="text-xs sm:text-sm font-semibold ${isPublished ? 'text-slate-900 hover:text-royal-700' : 'text-slate-600'} transition font-doc line-clamp-2 leading-snug" title="${doc.title}">
              ${doc.title}
            </a>

            ${doc.period ? `
              <div class="mt-1.5">
                <span class="inline-flex items-center gap-1.5 text-[11px] px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-300 font-medium">
                  <i class="fa-regular fa-calendar-days text-amber-600 text-[11px]"></i>
                  <span>กำหนดการ/ระยะเวลากิจกรรม: <strong>${doc.period}</strong></span>
                </span>
              </div>
            ` : ''}

            <div class="text-[11px] text-slate-400 mt-1.5 flex items-center gap-3 flex-wrap">
              ${isLink ? `
                <a href="${doc.link_url || '#'}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 hover:underline font-mono truncate max-w-xs flex items-center gap-1">
                  <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-emerald-500"></i>
                  <span>${doc.link_url || 'https://...'}</span>
                </a>
              ` : `
                <span class="text-slate-500 font-mono"><i class="fa-solid fa-paperclip text-[10px] mr-1 text-slate-400"></i>${doc.file_name || 'เอกสาร.pdf'} (${doc.file_size || 'PDF'})</span>
              `}
              <span class="text-slate-400">• ID: ${doc.id}</span>
            </div>
          </td>

          <!-- ชื่อหมวดหมู่ & ขอบเขตการแสดงผล -->
          <td class="py-3 px-3 whitespace-nowrap">
            <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-lg border ${catInfo.color}">
              ${catInfo.name}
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
            <label class="inline-flex items-center cursor-pointer" title="สลับสถานะปักหมุด">
              <input type="checkbox" onchange="toggleDocPin('${targetId}')" ${isPinned ? 'checked' : ''} class="sr-only peer">
              <div class="w-9 h-5 bg-slate-300 peer-checked:bg-emerald-500 rounded-full transition relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-4 shadow-2xs"></div>
            </label>
          </td>

          <!-- สถานะ Toggle -->
          <td class="py-3 px-3 text-center">
            <label class="inline-flex items-center cursor-pointer" title="เปิด/ปิด การแสดงผลบนเว็บไซต์">
              <input type="checkbox" onchange="toggleSuperDocPublish('${targetId}', this.checked)" ${isLive ? 'checked' : ''} class="sr-only peer">
              <div class="w-9 h-5 bg-slate-300 peer-checked:bg-emerald-500 rounded-full transition relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-4 shadow-2xs"></div>
            </label>
          </td>

          <!-- vayupak.net Toggle -->
          <td class="py-3 px-3 text-center">
            <label class="inline-flex items-center cursor-pointer" title="เปิด/ปิด การเผยแพร่บนหน้าหนังสือเวียน (vayupak.net)">
              <input type="checkbox" onchange="toggleSuperDocVayupak('${targetId}', this.checked)" ${doc.publish_vayupak ? 'checked' : ''} class="sr-only peer">
              <div class="w-9 h-5 bg-slate-300 peer-checked:bg-emerald-500 rounded-full transition relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-4 shadow-2xs"></div>
            </label>
          </td>

          <!-- วันที่สร้าง -->
          <td class="py-3 px-3 text-[11px] text-slate-600 whitespace-nowrap">
            ${docDate}
          </td>

          <!-- สร้างโดย -->
          <td class="py-3 px-3 text-[11px] text-slate-600 whitespace-nowrap">
            <span class="font-medium text-slate-700">${doc.created_by || '-'}</span>
          </td>

          <!-- วันที่แก้ไข -->
          <td class="py-3 px-3 text-[11px] text-slate-500 whitespace-nowrap">
            ${doc.updated_at || '-'}
          </td>

          <!-- จัดการ -->
          <td class="py-3 px-3 text-center">
            <div class="flex items-center justify-center gap-1.5">
              <button onclick="openSuperAdminEditDoc('${targetId}')" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไขเอกสาร (Super Admin)">
                <i class="fa-solid fa-pen-to-square text-xs"></i>
              </button>

              ${isLink ? `
                <a href="${doc.link_url || '#'}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 flex items-center justify-center transition" title="เปิดลิงก์ภายนอก">
                  <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                </a>
              ` : `
                <button type="button" onclick="previewSuperAdminDocById('${targetId}')" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition cursor-pointer" title="ดูเอกสาร">
                  <i class="fa-solid fa-file-pdf text-xs text-rose-600"></i>
                </button>
              `}

              <button onclick="confirmDeleteMasterDoc('${targetId}')" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบเอกสาร">
                <i class="fa-regular fa-trash-can text-xs"></i>
              </button>
            </div>
          </td>
        `;
        tbody.appendChild(tr);
      });

      const displayTotal = totalInDb !== null ? totalInDb : docs.length;
      document.getElementById('badge-docs-count').textContent = displayTotal.toLocaleString();
      document.getElementById('stat-total-docs').textContent = displayTotal.toLocaleString();

      const pageInfo = document.getElementById('master-docs-page-info');
      const pageNum = document.getElementById('master-docs-page-num');
      const prevBtn = document.getElementById('master-prev-btn');
      const nextBtn = document.getElementById('master-next-btn');
      if (pageInfo) {
        const start = displayTotal === 0 ? 0 : (superDocPage - 1) * SUPER_DOC_LIMIT + 1;
        const end = Math.min(superDocPage * SUPER_DOC_LIMIT, displayTotal);
        pageInfo.textContent = `แสดง ${start.toLocaleString()}–${end.toLocaleString()} จากทั้งหมด ${displayTotal.toLocaleString()} รายการ`;
      }
      if (pageNum) pageNum.textContent = `${superDocPage} / ${superDocTotalPages}`;
      if (prevBtn) prevBtn.disabled = superDocPage <= 1;
      if (nextBtn) nextBtn.disabled = superDocPage >= superDocTotalPages;
    }

    // --- SUPER ADMIN DOCUMENT EDIT LOGIC & FILE MANAGEMENT ---
    let currentSuperEditDoc = null;
    let selectedSuperNewFile = null;
    let selectedSuperNewFileDataUrl = null;

    const THAI_MONTHS_SHORT = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
    let currentPeriodMode = 'range';
    let selectedFullFile = null;
    let selectedFullFileDataUrl = null;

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
        if (btnEnable) btnEnable.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition border border-amber-400 bg-amber-500 text-white shadow-2xs flex items-center gap-1.5';
        if (btnNone) btnNone.className = 'px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 shadow-2xs flex items-center gap-1.5';
        if (!document.getElementById('form-period-start')?.value && !document.getElementById('form-period-single')?.value) {
          setPeriodMode(currentPeriodMode || 'range');
        }
      } else {
        wrapper.classList.add('hidden');
        if (btnNone) btnNone.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition border border-slate-700 bg-slate-800 text-white shadow-2xs flex items-center gap-1.5';
        if (btnEnable) btnEnable.className = 'px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border border-amber-300 bg-white hover:bg-amber-50 text-amber-900 shadow-2xs flex items-center gap-1.5';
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

    async function openCreateDocView(id = null) {
      await loadMasterDocFilters();
      ['section-users', 'section-docs', 'section-departments', 'section-audit', 'section-recovery', 'section-account'].forEach(secId => {
        const el = document.getElementById(secId);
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
        const doc = superAdminDocsCache.find(d => String(d.id) === String(id));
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

        document.getElementById('form-full-department').value = doc.department || 'สำนักงานปลัดกระทรวงการคลัง';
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
        document.getElementById('form-full-link-url').value = '';
        setPeriodHasTime(false);
        setPeriodMode('range');
        handleDocTypeChange('file');
        handleScopeChange('both');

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
      switchSuperTab(lastSuperTab || 'docs');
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
          showToast('นำชื่อไฟล์มาใช้เป็นชื่อเอกสารอัตโนมัติแล้ว', 'info');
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

      const existingDoc = editId ? superAdminDocsCache.find(d => String(d.id) === String(editId)) : null;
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
      const dateTh = (document.getElementById('form-full-date')?.value || '').trim() || (docDateYmd ? formatThaiDateFromYMD(docDateYmd) : '');
      const department = document.getElementById('form-full-department').value;
      const urgency = document.getElementById('form-full-urgency').value;
      const publishStartRaw = (document.getElementById('form-full-publish-start')?.value || '').trim();
      const publishStartIso = publishStartRaw ? new Date(publishStartRaw).toISOString() : null;
      const isFutureScheduled = Boolean(publishStartIso && new Date(publishStartIso).getTime() > Date.now());
      const isPublished = isFutureScheduled ? true : document.getElementById('form-full-is-published').checked;
      const isPinned = document.getElementById('form-full-is-pinned').checked;
      const publishVayupak = Boolean(document.getElementById('form-full-publish-vayupak')?.checked);
      const fileName = docType === 'link' ? (title + ' (ลิงก์)') : (selectedFullFile ? selectedFullFile.name : (docNo ? 'ว_' + docNo.replace(/[^a-zA-Z0-9ก-๙]/g, '_') + '.pdf' : 'เอกสาร.pdf'));

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const payload = {
          title,
          doc_no: docNo,
          doc_date: docDateYmd || null,
          date_th: dateTh || null,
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
          period_start: periodStart || null,
          period_end: periodEnd || null,
          period_mode: periodMode,
          requires_approval: false,
          approval_status: 'approved',
          is_published: isPublished,
          is_pinned: isPinned,
          publish_vayupak: publishVayupak,
          publish_start: publishStartIso,
          filename: fileName
        };

        if (editId) {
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
            selectedFullFile = null;
            selectedFullFileDataUrl = null;
          } else {
            await window.vayupakUpdateDocApi(Number(editId), payload);
          }
          showToast('บันทึกการแก้ไขเอกสารเรียบร้อยแล้ว', 'success');
          addAuditLog('แก้ไขเอกสาร (Super Admin)', title);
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
          const json = await res.json().catch(() => ({}));
          if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถเพิ่มเอกสารได้');
          selectedFullFile = null;
          selectedFullFileDataUrl = null;
          showToast(isFutureScheduled ? 'ตั้งเวลาเผยแพร่เอกสารแล้ว (แสดงเฉพาะหน้าของท่านจนกว่าจะถึงเวลา)' : 'เพิ่มเอกสารใหม่เข้าสู่ระบบเรียบร้อยแล้ว', 'success');
          addAuditLog('เพิ่มเอกสารใหม่ (Super Admin)', title);
        }

        superDocPage = 1;
        await renderMasterDocsTable();
        closeCreateDocView();
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกเอกสารได้', 'error');
      }
    }

    function openSuperAdminEditDoc(docId) {
      const doc = superAdminDocsCache.find(d => String(d.id) === String(docId));
      if (!doc) {
        showToast('ไม่พบข้อมูลเอกสารในระบบ', 'error');
        return;
      }
      const delBtn = document.getElementById('super-delete-doc-btn');
      if (delBtn) delBtn.classList.remove('hidden');
      const saveBtnText = document.getElementById('super-save-doc-btn-text');
      if (saveBtnText) saveBtnText.textContent = 'บันทึกการแก้ไข (Super Admin)';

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

      const deptEl = document.getElementById('super-edit-doc-dept');
      if (deptEl) {
        if (doc.department && !Array.from(deptEl.options).some(o => o.value === doc.department)) {
          const extraOpt = document.createElement('option');
          extraOpt.value = doc.department;
          extraOpt.textContent = doc.department;
          deptEl.appendChild(extraOpt);
        }
        deptEl.value = doc.department || '';
      }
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
      document.getElementById('super-edit-doc-pinned').checked = !!doc.is_pinned;
      const superVayupakEl = document.getElementById('super-edit-doc-publish-vayupak');
      if (superVayupakEl) superVayupakEl.checked = doc.publish_vayupak === true;
      if (typeof window.vayupakLoadPublishSchedule === 'function') {
        window.vayupakLoadPublishSchedule(doc.publish_start_local || '', 'super-edit-doc', doc.is_live);
      } else {
        document.getElementById('super-edit-doc-published').checked = doc.is_live !== false;
      }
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
      let doc = Array.isArray(superAdminDocsCache)
        ? superAdminDocsCache.find(d => String(d.id) === String(docId))
        : null;
      if (!doc) {
        let docs = [];
        try {
          docs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
        } catch(e) {}
        doc = docs.find(d => String(d.id) === String(docId));
      }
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

      // Check if uploaded file DataURL or real backend PDF exists
      if (doc.file_data_url) {
        typeBadge.textContent = 'PDF Document Attachment';
        iframeWrapper.classList.remove('hidden');
        paper.classList.add('hidden');
        iframe.src = doc.file_data_url;
        dlBtn.href = doc.file_data_url;
        dlBtn.setAttribute('download', doc.file_name || 'document.pdf');
      } else if (doc.id && doc.doc_type !== 'link') {
        const apiBase = window.VAYUPAK_API_BASE || '/api';
        const inlineUrl = window.vayupakDocFileUrl(doc.id, true);
        const downloadUrl = window.vayupakDocFileUrl(doc.id, false);
        typeBadge.textContent = 'ไฟล์เอกสาร PDF จริง';
        iframeWrapper.classList.remove('hidden');
        paper.classList.add('hidden');
        iframe.src = inlineUrl;
        dlBtn.href = downloadUrl;
        dlBtn.setAttribute('download', doc.file_name || ((doc.doc_no || 'doc') + '.pdf'));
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

    async function saveSuperAdminEditDoc() {
      const docId = document.getElementById('super-edit-doc-id').value;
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
      const superPubStartRaw = (document.getElementById('super-edit-doc-publish-start')?.value || '').trim();
      const superPubStartIso = superPubStartRaw ? new Date(superPubStartRaw).toISOString() : null;
      const isSuperFutureScheduled = Boolean(superPubStartIso && new Date(superPubStartIso).getTime() > Date.now());
      const isPublished = isSuperFutureScheduled ? true : document.getElementById('super-edit-doc-published').checked;
      const isPinned = document.getElementById('super-edit-doc-pinned').checked;
      const superPublishVayupak = Boolean(document.getElementById('super-edit-doc-publish-vayupak')?.checked);

      if (!title) {
        showToast('กรุณากรอกชื่อเรื่องเอกสาร', 'error');
        return;
      }

      // Create Mode (when docId is empty)
      if (!docId) {
        try {
          const token = sessionStorage.getItem('vayupak_auth_token');
          const fd = new FormData();
          fd.append('title', title);
          fd.append('doc_no', docNo);
          fd.append('date_th', dateVal);
          fd.append('description', desc);
          fd.append('urgency', urgency);
          fd.append('doc_type', docType);
          fd.append('link_url', linkUrl);
          if (period) fd.append('period', period);
          fd.append('is_published', String(isPublished));
          fd.append('is_pinned', String(isPinned));
          fd.append('publish_vayupak', String(superPublishVayupak));
          fd.append('publish_start', superPubStartIso || '');
          fd.append('category', category);
          fd.append('department', dept);
          if (selectedSuperNewFile) {
            fd.append('file', selectedSuperNewFile);
          }

          const res = await fetch(`${window.VAYUPAK_API_BASE}/documents`, {
            method: 'POST',
            headers: {
              Authorization: `Bearer ${token}`
            },
            body: fd
          });
          const json = await res.json();
          if (!res.ok || !json.success) {
            throw new Error(json.message || 'ไม่สามารถเพิ่มเอกสารได้');
          }
          selectedSuperNewFile = null;
          selectedSuperNewFileDataUrl = null;
          closeSuperAdminEditDocModal();
          superDocPage = 1;
          await renderMasterDocsTable();
          showToast('เพิ่มเอกสารใหม่เข้าสู่ระบบเรียบร้อยแล้ว', 'success');
          addAuditLog('เพิ่มเอกสารใหม่ (Super Admin)', title);
          return;
        } catch (err) {
          showToast(err.message || 'ไม่สามารถเพิ่มเอกสารได้', 'error');
          return;
        }
      }

      const idx = superAdminDocsCache.findIndex(d => String(d.id) === String(docId));
      if (idx === -1) {
        showToast('ไม่พบเอกสารที่ต้องการแก้ไข', 'error');
        return;
      }

      const docs = superAdminDocsCache;

      const scope = document.getElementById('super-edit-doc-scope').value;
      const approvalStatus = document.getElementById('super-edit-doc-approval').value;
      const auditNote = document.getElementById('super-edit-audit-note').value.trim();

      try {
        let updatedDoc = null;
        if (selectedSuperNewFile) {
          const token = sessionStorage.getItem('vayupak_auth_token');
          const fd = new FormData();
          fd.append('title', title);
          fd.append('doc_no', docNo);
          if (dateVal) fd.append('date_th', dateVal);
          fd.append('description', desc);
          fd.append('urgency', urgency);
          fd.append('doc_type', docType);
          fd.append('link_url', linkUrl);
          fd.append('period', period || '');
          fd.append('is_published', String(isPublished));
          fd.append('is_pinned', String(isPinned));
          fd.append('publish_vayupak', String(superPublishVayupak));
          fd.append('publish_start', superPubStartIso || '');
          fd.append('category', category);
          fd.append('department', dept);
          fd.append('file', selectedSuperNewFile);

          const res = await fetch(`${window.VAYUPAK_API_BASE}/documents/${docId}`, {
            method: 'PUT',
            headers: { Authorization: `Bearer ${token}` },
            body: fd
          });
          const json = await res.json().catch(() => ({}));
          if (!res.ok || !json.success) {
            throw new Error(json.message || 'ไม่สามารถบันทึกการแก้ไขได้');
          }
          updatedDoc = json.data ? window.vayupakMapApiDoc(json.data) : null;
          selectedSuperNewFile = null;
          selectedSuperNewFileDataUrl = null;
        } else {
          updatedDoc = await window.vayupakUpdateDocApi(docId, {
            title,
            doc_no: docNo,
            description: desc,
            urgency,
            doc_type: docType,
            link_url: linkUrl,
            period: period || null,
            is_published: isPublished,
            is_pinned: isPinned,
            publish_vayupak: superPublishVayupak,
            publish_start: superPubStartIso,
            category,
            department: dept
          });
        }
        if (updatedDoc) {
          superAdminDocsCache[idx] = { ...superAdminDocsCache[idx], ...updatedDoc };
        }
        closeSuperAdminEditDocModal();
        renderMasterDocsTable(superAdminDocsCache);
        showToast('บันทึกการแก้ไขลงฐานข้อมูลเรียบร้อยแล้ว');
        return;
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกการแก้ไขได้', 'error');
        return;
      }

      if (!title) {
        showToast('กรุณาระบุชื่อเอกสารให้ครบถ้วน', 'error');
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

    async function confirmDeleteMasterDoc(docId) {
      let doc = Array.isArray(superAdminDocsCache)
        ? superAdminDocsCache.find(d => String(d.id) === String(docId))
        : null;
      if (!doc) {
        try {
          const localDocs = JSON.parse(localStorage.getItem('vayupak_admin_docs') || '[]');
          doc = localDocs.find(d => String(d.id) === String(docId)) || null;
        } catch(e) {}
      }
      if (!doc) {
        showToast('ไม่พบข้อมูลเอกสารที่ต้องการลบ', 'error');
        return;
      }

      const docNo = doc.doc_no || doc.doc_number || docId;
      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการลบเอกสารดาวน์โหลด',
        messageHtml: `ยืนยันว่าจะลบเอกสารเลขที่ <strong>${escapeHtml(String(docNo))}</strong>: <br><span class="text-slate-700 italic">"${escapeHtml(doc.title || '-')}"</span> ใช่หรือไม่?`,
        confirmText: 'ยืนยันการลบ'
      });
      if (!confirmed) return;

      try {
        await window.vayupakDeleteDocApi(doc.id);
        superAdminDocsCache = superAdminDocsCache.filter(d => String(d.id) !== String(doc.id));
        addAuditLog('ลบเอกสารระบบ (Super Admin Master Delete)', `${doc.title || '-'} (${docNo})`);
        await renderMasterDocsTable();
        updateSuperRecoveryBadge();
        showToast('ลบเอกสารเรียบร้อยแล้ว', 'success');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถลบเอกสารได้', 'error');
      }
    }

    function deleteCurrentSuperDoc() {
      const docId = document.getElementById('super-edit-doc-id').value;
      if (!docId) return;
      closeSuperAdminEditDocModal();
      confirmDeleteMasterDoc(docId);
    }

    function filterMasterDocs() {
      onMasterDocsFilterChange();
    }

    async function toggleSuperDocPublish(docId, isPublished) {
      const idx = superAdminDocsCache.findIndex(d => String(d.id) === String(docId));
      const existing = idx !== -1 ? superAdminDocsCache[idx] : null;
      try {
        const updateBody = (isPublished && existing && existing.is_scheduled)
          ? { is_published: true, publish_start: null }
          : { is_published: isPublished };
        const updated = await window.vayupakUpdateDocApi(docId, updateBody);
        if (idx !== -1) {
          superAdminDocsCache[idx] = updated ? { ...superAdminDocsCache[idx], ...updated } : { ...superAdminDocsCache[idx], is_published: isPublished };
        }
        populateDocsTbody(superAdminDocsCache);
        showToast(
          updateBody.publish_start === null
            ? 'เปิดการเผยแพร่เอกสารทันทีแล้ว (ยกเลิกการตั้งเวลาล่วงหน้า)'
            : (isPublished ? 'เปิดการเผยแพร่เอกสารบนหน้าเว็บแล้ว' : 'ปิดการเผยแพร่เอกสารแล้ว (ซ่อนจากหน้าเว็บ)'),
          'success'
        );
        addAuditLog(isPublished ? 'เผยแพร่เอกสาร' : 'ซ่อนเอกสาร', `เอกสาร ID: ${docId}`);
      } catch (err) {
        showToast(err.message || 'ไม่สามารถเปลี่ยนสถานะการเผยแพร่ได้', 'error');
        populateDocsTbody(superAdminDocsCache);
      }
    }

    async function toggleSuperDocVayupak(docId, isVayupak) {
      const idx = superAdminDocsCache.findIndex(d => String(d.id) === String(docId));
      try {
        const updated = await window.vayupakUpdateDocApi(docId, { publish_vayupak: isVayupak });
        if (idx !== -1) {
          superAdminDocsCache[idx] = updated ? { ...superAdminDocsCache[idx], ...updated } : { ...superAdminDocsCache[idx], publish_vayupak: isVayupak };
        }
        showToast(isVayupak ? 'เปิดการเผยแพร่บนหน้า vayupak.net แล้ว' : 'ปิดการเผยแพร่บนหน้า vayupak.net แล้ว (แสดงเฉพาะหน้า สป.กค.)', 'success');
        addAuditLog(isVayupak ? 'เปิดเผยแพร่ vayupak.net' : 'ปิดเผยแพร่ vayupak.net', `เอกสาร ID: ${docId}`);
        await renderMasterDocsTable();
      } catch (err) {
        showToast(err.message || 'ไม่สามารถเปลี่ยนสถานะ vayupak.net ได้', 'error');
        populateDocsTbody(superAdminDocsCache, superDocTotalItems);
      }
    }

    async function toggleDocPin(docId) {
      const idx = superAdminDocsCache.findIndex(d => String(d.id) === String(docId));
      const nextPinned = idx !== -1 ? !superAdminDocsCache[idx].is_pinned : true;
      try {
        await window.vayupakUpdateDocApi(docId, { is_pinned: nextPinned });
        if (idx !== -1) {
          superAdminDocsCache[idx].is_pinned = nextPinned;
        }
        populateDocsTbody(superAdminDocsCache);
        showToast(nextPinned ? 'ปักหมุดเอกสารเด่นเรียบร้อยแล้ว' : 'ยกเลิกการปักหมุดแล้ว', 'success');
        addAuditLog('ปักหมุดเอกสารเด่น', `เอกสาร ID: ${docId}`);
      } catch (err) {
        showToast(err.message || 'ไม่สามารถเปลี่ยนสถานะปักหมุดได้', 'error');
      }
    }

    // --- 10. AUDIT TRAIL LOGS ---
    let currentAuditSubTab = 'login'; // 'login' | 'actions'
    let currentAuditRows = [];

    function switchAuditSubTab(subTab) {
      currentAuditSubTab = subTab;
      const btnLogin = document.getElementById('audit-subtab-login');
      const btnActions = document.getElementById('audit-subtab-actions');
      if (btnLogin && btnActions) {
        if (subTab === 'login') {
          btnLogin.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-white text-royal-700 shadow-2xs transition flex items-center gap-1.5';
          btnActions.className = 'px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1.5';
        } else {
          btnActions.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-white text-royal-700 shadow-2xs transition flex items-center gap-1.5';
          btnLogin.className = 'px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1.5';
        }
      }
      loadAuditSecurityView(1);
    }

    function formatThaiDateTimeFull(isoStr) {
      if (!isoStr) return '-';
      const d = new Date(isoStr);
      if (Number.isNaN(d.getTime())) return String(isoStr);
      const months = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
      const day = d.getDate();
      const month = months[d.getMonth()];
      const year = d.getFullYear() + 543;
      const hh = String(d.getHours()).padStart(2, '0');
      const mm = String(d.getMinutes()).padStart(2, '0');
      const ss = String(d.getSeconds()).padStart(2, '0');
      return `${day} ${month} ${year} เวลา ${hh}:${mm}:${ss} น.`;
    }

    function getRoleLabelThai(role) {
      const map = { superadmin: 'ซุปเปอร์แอดมิน', director: 'ผู้อำนวยการส่วน', admin: 'ผู้ดูแลระบบ / เจ้าหน้าที่', staff: 'เจ้าหน้าที่' };
      return map[role] || role || 'ผู้ใช้งาน';
    }

    function getLoginEventLabel(ev) {
      const map = {
        login_success: 'เข้าสู่ระบบสำเร็จ',
        login_failed: 'เข้าสู่ระบบไม่สำเร็จ',
        logout: 'ออกจากระบบ',
        pending_approval: 'เข้าสู่ระบบครั้งแรก (รออนุมัติ)'
      };
      return map[ev] || ev || '-';
    }

    function initAuditDateDefaults() {
      const now = new Date();
      const yyyy = now.getFullYear();
      const mm = String(now.getMonth() + 1).padStart(2, '0');
      const dd = String(now.getDate()).padStart(2, '0');
      const todayStr = `${yyyy}-${mm}-${dd}`;

      const startEl = document.getElementById('audit-start-date');
      const endEl = document.getElementById('audit-end-date');
      if (startEl && !startEl.value) startEl.value = todayStr;
      if (endEl && !endEl.value) endEl.value = todayStr;

      const monthEl = document.getElementById('audit-month-picker');
      if (monthEl && !monthEl.value) monthEl.value = `${yyyy}-${mm}`;

      const weekEl = document.getElementById('audit-week-picker');
      if (weekEl && !weekEl.value) {
        const tmp = new Date(Date.UTC(yyyy, now.getMonth(), now.getDate()));
        const dayNum = tmp.getUTCDay() || 7;
        tmp.setUTCDate(tmp.getUTCDate() + 4 - dayNum);
        const yearStart = new Date(Date.UTC(tmp.getUTCFullYear(), 0, 1));
        const weekNo = Math.ceil((((tmp - yearStart) / 86400000) + 1) / 7);
        weekEl.value = `${tmp.getUTCFullYear()}-W${String(weekNo).padStart(2, '0')}`;
      }

      const yearEl = document.getElementById('audit-year-picker');
      if (yearEl && yearEl.options.length === 0) {
        for (let y = yyyy + 1; y >= yyyy - 5; y--) {
          const opt = document.createElement('option');
          opt.value = String(y);
          opt.textContent = `ปี พ.ศ. ${y + 543} (${y})`;
          if (y === yyyy) opt.selected = true;
          yearEl.appendChild(opt);
        }
      }
    }

    function onAuditPeriodModeChange() {
      initAuditDateDefaults();
      const mode = document.getElementById('audit-period-mode')?.value || 'all';
      const panel = document.getElementById('audit-period-controls');
      const wraps = {
        week: document.getElementById('audit-week-wrap'),
        month: document.getElementById('audit-month-wrap'),
        year: document.getElementById('audit-year-wrap'),
        custom: document.getElementById('audit-custom-wrap')
      };

      Object.entries(wraps).forEach(([k, el]) => {
        if (!el) return;
        el.classList.toggle('hidden', k !== mode);
        el.classList.toggle('flex', k === mode);
      });

      if (panel) {
        panel.classList.toggle('hidden', mode === 'all');
        panel.classList.toggle('flex', mode !== 'all');
      }

      loadAuditSecurityView(1);
    }

    function resetAuditDateFilter() {
      const modeEl = document.getElementById('audit-period-mode');
      if (modeEl) modeEl.value = 'all';
      onAuditPeriodModeChange();
    }

    function getAuditDateRange() {
      const mode = document.getElementById('audit-period-mode')?.value || 'all';
      const labelEl = document.getElementById('audit-date-range-label');
      const pad = (n) => String(n).padStart(2, '0');
      const fmtYmd = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
      const thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
      const fmtTh = (ymd) => {
        if (!ymd) return '';
        const [y, m, d] = ymd.split('-').map(Number);
        return `${d} ${thaiMonths[m - 1]} ${y + 543}`;
      };

      let startDate = '';
      let endDate = '';

      if (mode === 'week') {
        const wVal = document.getElementById('audit-week-picker')?.value || '';
        const m = wVal.match(/^(\d{4})-W(\d{2})$/);
        if (m) {
          const yr = Number(m[1]);
          const wk = Number(m[2]);
          const jan4 = new Date(yr, 0, 4);
          const jan4Day = jan4.getDay() || 7;
          const monday = new Date(yr, 0, 4 - jan4Day + 1 + (wk - 1) * 7);
          const sunday = new Date(monday);
          sunday.setDate(monday.getDate() + 6);
          startDate = fmtYmd(monday);
          endDate = fmtYmd(sunday);
        }
      } else if (mode === 'month') {
        const mVal = document.getElementById('audit-month-picker')?.value || '';
        const m = mVal.match(/^(\d{4})-(\d{2})$/);
        if (m) {
          const yr = Number(m[1]);
          const mo = Number(m[2]);
          const lastDay = new Date(yr, mo, 0).getDate();
          startDate = `${yr}-${pad(mo)}-01`;
          endDate = `${yr}-${pad(mo)}-${pad(lastDay)}`;
        }
      } else if (mode === 'year') {
        const yVal = document.getElementById('audit-year-picker')?.value || '';
        if (/^\d{4}$/.test(yVal)) {
          startDate = `${yVal}-01-01`;
          endDate = `${yVal}-12-31`;
        }
      } else if (mode === 'custom') {
        startDate = document.getElementById('audit-start-date')?.value || '';
        endDate = document.getElementById('audit-end-date')?.value || '';
      }

      if (labelEl) {
        if (startDate && endDate) {
          labelEl.textContent = startDate === endDate
            ? `วันที่ ${fmtTh(startDate)}`
            : `ช่วงวันที่ ${fmtTh(startDate)} – ${fmtTh(endDate)}`;
        } else if (startDate) {
          labelEl.textContent = `ตั้งแต่ ${fmtTh(startDate)}`;
        } else if (endDate) {
          labelEl.textContent = `ถึง ${fmtTh(endDate)}`;
        } else {
          labelEl.textContent = '';
        }
      }

      return { startDate, endDate };
    }

    async function loadAuditSecurityView(page = 1) {
      const tbody = document.getElementById('audit-table-body');
      if (!tbody) return;
      tbody.innerHTML = '<tr><td colspan="7" class="py-8 text-center text-slate-400 text-xs"><i class="fa-solid fa-spinner fa-spin mr-1.5"></i>กำลังโหลดข้อมูลประวัติความปลอดภัย...</td></tr>';

      const q = (document.getElementById('audit-search-input')?.value || '').trim();
      const status = document.getElementById('audit-status-filter')?.value || 'all';
      const { startDate, endDate } = getAuditDateRange();
      const params = new URLSearchParams({ page: String(page), limit: '10' });
      if (q) params.set('search', q);
      if (status && status !== 'all') params.set('status', status);
      if (startDate) params.set('start_date', startDate);
      if (endDate) params.set('end_date', endDate);

      const endpoint = currentAuditSubTab === 'login'
        ? `${window.VAYUPAK_API_BASE}/audit/login-logs?${params}`
        : `${window.VAYUPAK_API_BASE}/audit/logs?${params}`;

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(endpoint, { headers: { Authorization: `Bearer ${token}` } });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถโหลดข้อมูล Log ได้');
        currentAuditRows = Array.isArray(json.data) ? json.data : [];
        renderAuditLogsTable();

        const tableEl = tbody.closest('table');
        const tableWrap = tableEl ? tableEl.parentElement : null;
        if (tableWrap && tableWrap.parentElement) {
          let pagBar = document.getElementById('audit-pagination-bar');
          if (!pagBar) {
            pagBar = document.createElement('div');
            pagBar.id = 'audit-pagination-bar';
            pagBar.className = 'px-4 py-3 bg-slate-50/80 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600';
            tableWrap.parentElement.appendChild(pagBar);
          }
          const pg = json.pagination || {};
          const curPage = Number(pg.page || page || 1);
          const totalItems = Number(pg.total ?? currentAuditRows.length);
          const totalPages = Math.max(1, Number(pg.totalPages || pg.total_pages || Math.ceil(totalItems / 10) || 1));
          pagBar.innerHTML = `
            <div>หน้า <strong class="text-slate-800">${curPage}</strong> / ${totalPages} (ทั้งหมด ${totalItems.toLocaleString()} รายการ)</div>
            <div class="flex items-center gap-2">
              <button type="button" ${curPage <= 1 ? 'disabled' : ''} onclick="loadAuditSecurityView(${curPage - 1})" class="px-3 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed font-medium transition">ก่อนหน้า</button>
              <button type="button" ${curPage >= totalPages ? 'disabled' : ''} onclick="loadAuditSecurityView(${curPage + 1})" class="px-3 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed font-medium transition">ถัดไป</button>
            </div>
          `;
        }
      } catch (err) {
        tbody.innerHTML = `<tr><td colspan="7" class="py-8 text-center text-rose-500 text-xs">${escapeHtml(err.message || 'ไม่สามารถโหลดข้อมูลได้')}</td></tr>`;
      }
    }

    function renderAuditLogsTable() {
      const tbody = document.getElementById('audit-table-body');
      if (!tbody) return;
      tbody.innerHTML = '';

      if (currentAuditRows.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="py-8 text-center text-slate-400 text-xs">ไม่พบรายการบันทึกประวัติความปลอดภัย</td></tr>';
        return;
      }

      currentAuditRows.forEach((log, idx) => {
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-slate-50 transition cursor-pointer';
        tr.onclick = () => openAuditDetailModal(idx);

        const timeText = formatThaiDateTimeFull(log.created_at);
        const actorDisplay = `${escapeHtml(log.username || log.actor_name || '-')} — ${escapeHtml(getRoleLabelThai(log.actor_role || log.role))}`;
        const activity = currentAuditSubTab === 'login' ? getLoginEventLabel(log.event_type) : (log.action || '-');
        const detailSummary = currentAuditSubTab === 'login'
          ? (log.reason || (log.portal ? `Portal: ${log.portal}` : '-'))
          : (log.target_name || '-');
        const st = log.status || 'success';
        const stBadge = st === 'success'
          ? '<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">สำเร็จ</span>'
          : st === 'pending'
            ? '<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">รออนุมัติ</span>'
            : '<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">ไม่สำเร็จ</span>';

        tr.innerHTML = `
          <td class="py-2.5 px-4 font-mono text-[11px] text-slate-500 whitespace-nowrap">${escapeHtml(timeText)}</td>
          <td class="py-2.5 px-4 font-semibold text-slate-800">${actorDisplay}</td>
          <td class="py-2.5 px-4 font-medium text-slate-700">${escapeHtml(activity)}</td>
          <td class="py-2.5 px-4 text-slate-600 text-[11px] max-w-xs truncate">${escapeHtml(detailSummary)}</td>
          <td class="py-2.5 px-4 font-mono text-slate-500 text-[11px]">${escapeHtml(log.ip_address || '-')}</td>
          <td class="py-2.5 px-4 text-center">${stBadge}</td>
          <td class="py-2.5 px-4 text-center">
            <button type="button" onclick="event.stopPropagation(); openAuditDetailModal(${idx})" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition">ดูรายละเอียด</button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    function renderJsonFields(obj, colorClass) {
      if (!obj || typeof obj !== 'object' || Object.keys(obj).length === 0) {
        return `<div class="${colorClass} text-xs">- ไม่มีข้อมูล -</div>`;
      }
      return Object.entries(obj).map(([k, v]) => `
        <div class="${colorClass} text-xs sm:text-sm">${escapeHtml(k)}: ${escapeHtml(v ?? '-')}</div>
      `).join('');
    }

    function openAuditDetailModal(idx) {
      const log = currentAuditRows[idx];
      if (!log) return;
      const badge = document.getElementById('audit-detail-status-badge');
      const body = document.getElementById('audit-detail-body');
      const st = log.status || 'success';
      if (badge) {
        badge.className = st === 'success'
          ? 'px-3 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700'
          : st === 'pending'
            ? 'px-3 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800'
            : 'px-3 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700';
        badge.textContent = st === 'success' ? 'สำเร็จ' : st === 'pending' ? 'รออนุมัติ' : 'ไม่สำเร็จ';
      }

      const actorText = `${log.username || log.actor_name || '-'} — ${getRoleLabelThai(log.actor_role || log.role)}`;
      const activityText = currentAuditSubTab === 'login' ? getLoginEventLabel(log.event_type) : (log.action || '-');
      const timeText = formatThaiDateTimeFull(log.created_at);
      const ipText = log.ip_address || '-';

      let diffHtml = '';
      if (currentAuditSubTab === 'login') {
        diffHtml = `
          <div class="pt-4 border-t border-slate-100 space-y-2">
            <div class="text-xs font-semibold text-slate-500">รายละเอียดการเข้าสู่ระบบ</div>
            <div class="text-sm text-slate-800">Portal: ${escapeHtml(log.portal || '-')}</div>
            <div class="text-sm ${st === 'success' ? 'text-emerald-700' : 'text-rose-600'}">เหตุผล / หมายเหตุ: ${escapeHtml(log.reason || '-')}</div>
          </div>
        `;
      } else {
        diffHtml = `
          <div class="pt-4 border-t border-slate-100 space-y-4">
            <div>
              <div class="font-bold text-slate-800 text-sm mb-1.5">ข้อมูลก่อนแก้ไข</div>
              <div class="space-y-1">${renderJsonFields(log.before_data, 'text-slate-500')}</div>
            </div>
            <div>
              <div class="font-bold text-slate-800 text-sm mb-1.5">ข้อมูลหลังแก้ไข</div>
              <div class="space-y-1">${renderJsonFields(log.after_data, 'text-emerald-700 font-medium')}</div>
            </div>
          </div>
        `;
      }

      body.innerHTML = `
        <div class="space-y-3">
          <div>
            <div class="text-xs text-slate-400">ผู้ดำเนินการ</div>
            <div class="font-bold text-slate-900 text-sm sm:text-base">${escapeHtml(actorText)}</div>
          </div>
          <div>
            <div class="text-xs text-slate-400">กิจกรรม</div>
            <div class="font-bold text-slate-900 text-sm sm:text-base">${escapeHtml(activityText)}</div>
          </div>
          <div>
            <div class="text-xs text-slate-400">วันที่และเวลา</div>
            <div class="font-bold text-slate-900 text-sm sm:text-base">${escapeHtml(timeText)}</div>
          </div>
          <div>
            <div class="text-xs text-slate-400">IP Address</div>
            <div class="font-bold text-slate-900 text-sm sm:text-base font-mono">${escapeHtml(ipText)}</div>
          </div>
        </div>
        ${diffHtml}
      `;
      document.getElementById('modal-audit-detail').classList.remove('hidden');
    }

    function closeAuditDetailModal() {
      document.getElementById('modal-audit-detail').classList.add('hidden');
    }

    async function exportAuditLog() {
      const q = (document.getElementById('audit-search-input')?.value || '').trim();
      const status = document.getElementById('audit-status-filter')?.value || 'all';
      const { startDate, endDate } = getAuditDateRange();
      const params = new URLSearchParams({
        type: currentAuditSubTab === 'login' ? 'login' : 'actions',
        status
      });
      if (q) params.set('search', q);
      if (startDate) params.set('start_date', startDate);
      if (endDate) params.set('end_date', endDate);

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/audit/export?${params}`, {
          headers: { Authorization: `Bearer ${token}` }
        });
        if (!res.ok) {
          const errJson = await res.json().catch(() => ({}));
          throw new Error(errJson.message || 'ไม่สามารถส่งออกไฟล์ Excel ได้');
        }
        const ct = (res.headers.get('content-type') || '').toLowerCase();
        if (!ct.includes('spreadsheetml')) {
          throw new Error('รูปแบบไฟล์ที่ตอบกลับไม่ใช่ Excel (.xlsx)');
        }
        const rawBuf = await res.arrayBuffer();
        const blob = new Blob([rawBuf], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        const rangeTag = startDate && endDate
          ? (startDate === endDate ? startDate : `${startDate}_to_${endDate}`)
          : (startDate || endDate || 'all');
        link.download = `vayupak_${currentAuditSubTab === 'login' ? 'login_history' : 'audit_trail'}_${rangeTag}.xlsx`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        showToast('ส่งออกไฟล์ Excel (.xlsx) สำเร็จ', 'success');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถส่งออกไฟล์ Excel ได้', 'error');
      }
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
    async function loadSuperDepartmentOptions() {
      const dl = document.getElementById('super-account-department-list');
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

    function loadSuperAccountProfile() {
      loadSuperDepartmentOptions();
      const authUser = window.vayupakAuthUser || (() => {
        try { return JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null'); } catch { return null; }
      })();
      const currentUser = authUser ? {
        name: authUser.name || authUser.full_name || authUser.username || 'Super Admin',
        username: authUser.username || '',
        email: authUser.email || '',
        phone: authUser.phone || '',
        department: authUser.department || '',
        position: authUser.position || '',
        roleName: 'ผู้ดูแลระบบสูงสุด'
      } : {
        name: 'Super Admin',
        username: '',
        email: '',
        phone: '',
        department: '',
        position: '',
        roleName: 'ผู้ดูแลระบบสูงสุด'
      };
      const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
      setVal('super-account-fullname', currentUser.name);
      setVal('super-account-username', currentUser.username);
      setVal('super-account-email', currentUser.email);
      setVal('super-account-phone', currentUser.phone);
      setVal('super-account-department', currentUser.department);
      setVal('super-account-position', currentUser.position);

      const avatarEl = document.getElementById('super-account-avatar');
      const nameEl = document.getElementById('super-account-display-name');
      const roleEl = document.getElementById('super-account-display-role');
      const sideAvatarEl = document.getElementById('super-sidebar-avatar');
      const sideNameEl = document.getElementById('super-sidebar-name');
      const sideRoleEl = document.getElementById('super-sidebar-role');
      const initialChar = (currentUser.name || 'S').charAt(0).toUpperCase();
      const roleText = currentUser.department ? `${currentUser.roleName} • ${currentUser.department}` : currentUser.roleName;
      if (avatarEl) avatarEl.textContent = initialChar;
      if (nameEl) nameEl.textContent = currentUser.name || '-';
      if (roleEl) roleEl.textContent = roleText;
      if (sideAvatarEl) sideAvatarEl.textContent = initialChar;
      if (sideNameEl) sideNameEl.textContent = currentUser.name || '-';
      if (sideRoleEl) sideRoleEl.textContent = roleText;
    }

    async function saveSuperAccountProfile() {
      const phone = document.getElementById('super-account-phone').value.trim();
      const department = document.getElementById('super-account-department').value.trim();
      const position = document.getElementById('super-account-position').value.trim();
      const statusBanner = document.getElementById('super-account-save-status');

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
        const fullname = (window.vayupakAuthUser && (window.vayupakAuthUser.name || window.vayupakAuthUser.username)) || 'Super Admin';

        addAuditLog('แก้ไขโปรไฟล์', `แก้ไขข้อมูลบัญชี Super Admin: ${fullname} (ส่วนงาน: ${department || '-'})`);

        const avatarEl = document.getElementById('super-account-avatar');
        const nameEl = document.getElementById('super-account-display-name');
        const roleEl = document.getElementById('super-account-display-role');
        const sideAvatarEl = document.getElementById('super-sidebar-avatar');
        const sideNameEl = document.getElementById('super-sidebar-name');
        const sideRoleEl = document.getElementById('super-sidebar-role');
        const initialChar = fullname.charAt(0).toUpperCase();
        const roleText = department ? `ผู้ดูแลระบบสูงสุด • ${department}` : 'ผู้ดูแลระบบสูงสุด';
        if (avatarEl) avatarEl.textContent = initialChar;
        if (nameEl) nameEl.textContent = fullname;
        if (roleEl) roleEl.textContent = roleText;
        if (sideAvatarEl) sideAvatarEl.textContent = initialChar;
        if (sideNameEl) sideNameEl.textContent = fullname;
        if (sideRoleEl) sideRoleEl.textContent = roleText;

        if (statusBanner) {
          statusBanner.classList.remove('hidden');
          setTimeout(() => statusBanner.classList.add('hidden'), 4000);
        }
        renderSuperActivityHistory();
        showNotification('บันทึกข้อมูลโปรไฟล์ Super Admin สำเร็จแล้ว', 'success');
      } catch (err) {
        showNotification(err.message || 'ไม่สามารถบันทึกข้อมูลส่วนตัวได้', 'error');
      }
    }

    async function renderSuperActivityHistory() {
      const tbody = document.getElementById('super-activity-history-tbody');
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

    let superTrashCache = [];

    async function updateSuperRecoveryBadge() {
      try {
        superTrashCache = await window.vayupakFetchTrashApi();
      } catch (e) {
        superTrashCache = [];
      }
      const navBadge = document.getElementById('badge-super-recovery-count');
      if (navBadge) {
        navBadge.textContent = superTrashCache.length;
        if (superTrashCache.length > 0) {
          navBadge.className = 'bg-rose-500 text-white text-[11px] px-2 py-0.5 rounded-full font-bold animate-pulse';
        } else {
          navBadge.className = 'bg-slate-100 text-slate-600 text-[11px] px-2 py-0.5 rounded-full font-bold';
        }
      }
    }

    async function renderSuperRecoveryView() {
      const tbody = document.getElementById('super-trash-table-body');
      const emptyBox = document.getElementById('super-trash-empty');
      const summaryText = document.getElementById('super-trash-table-summary');
      if (!tbody) return;

      await updateSuperRecoveryBadge();
      const trash = superTrashCache;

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

    async function superRecoverDoc(id) {
      const doc = superTrashCache.find(d => String(d.id) === String(id));
      if (!doc) return;
      try {
        await window.vayupakRestoreDocApi(id);
        addAuditLog('กู้คืนเอกสารระบบ (Super Admin)', `กู้คืนเอกสาร: ${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'}) ของหน่วยงาน ${doc.department || '-'}`);
        await renderSuperRecoveryView();
        await renderMasterDocsTable();
        showNotification(`กู้คืนเอกสาร "${doc.title || ''}" (${doc.department || ''}) กลับเข้าสู่ระบบสำเร็จแล้ว`, 'success');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถกู้คืนเอกสารได้', 'error');
      }
    }

    async function superPermanentDelete(id) {
      const doc = superTrashCache.find(d => String(d.id) === String(id));
      if (!doc) return;
      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการลบเอกสารถาวร',
        messageHtml: `ยืนยันการลบเอกสารเลขที่ <strong>${escapeHtml(doc.doc_no || doc.doc_number || '-')}</strong>: <br><span class="text-slate-700 italic">"${escapeHtml(doc.title || '')}"</span> ออกจากระบบอย่างถาวร?<br><span class="text-rose-600 font-medium">การกระทำนี้ไม่สามารถย้อนกลับได้</span>`,
        confirmText: 'ยืนยันการลบถาวร'
      });
      if (!confirmed) return;
      try {
        await window.vayupakPermanentDeleteDocApi(id);
        addAuditLog('ลบเอกสารถาวร (Super Admin)', `${doc.title || '-'} (${doc.doc_no || doc.doc_number || '-'}) ของหน่วยงาน ${doc.department || '-'}`);
        await renderSuperRecoveryView();
        showNotification('ลบเอกสารอย่างถาวรเรียบร้อยแล้ว', 'info');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถลบเอกสารอย่างถาวรได้', 'error');
      }
    }

    async function superRecoverAllDocs() {
      if (superTrashCache.length === 0) {
        showNotification('ไม่มีเอกสารในถังขยะให้กู้คืน', 'warning');
        return;
      }

      if (!confirm(`คุณต้องการกู้คืนเอกสารทั้งหมดจำนวน ${superTrashCache.length} รายการจากทุกหน่วยงานกลับสู่ระบบใช่หรือไม่?`)) return;

      const count = superTrashCache.length;
      try {
        for (const doc of superTrashCache) {
          await window.vayupakRestoreDocApi(doc.id);
        }
        addAuditLog('กู้คืนเอกสารทั้งหมด (Super Admin Bulk Recovery)', `กู้คืนเอกสารทั้งหมดจำนวน ${count} เรื่องจากทุกหน่วยงาน`);
        await renderSuperRecoveryView();
        await renderMasterDocsTable();
        showNotification(`กู้คืนเอกสารทั้งหมด ${count} เรื่องกลับเข้าสู่ระบบเรียบร้อยแล้ว`, 'success');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถกู้คืนเอกสารทั้งหมดได้', 'error');
      }
    }

    async function superEmptyTrashConfirm() {
      if (superTrashCache.length === 0) {
        showNotification('ถังขยะว่างเปล่าอยู่แล้ว', 'info');
        return;
      }

      const confirmed = await window.vayupakConfirmDelete({
        title: 'ยืนยันการล้างถังขยะถาวร',
        messageHtml: `คุณต้องการลบเอกสารทั้งหมด <strong>${superTrashCache.length} รายการ</strong> ในถังขยะอย่างถาวรใช่หรือไม่?<br><span class="text-rose-600 font-medium">การกระทำนี้จะไม่สามารถกู้คืนได้อีก</span>`,
        confirmText: 'ยืนยันล้างถังขยะ'
      });
      if (!confirmed) return;

      const count = superTrashCache.length;
      try {
        for (const doc of superTrashCache) {
          await window.vayupakPermanentDeleteDocApi(doc.id);
        }
        addAuditLog('ล้างถังขยะถาวร (Super Admin Empty Trash)', `ลบเอกสารออกจากถังขยะถาวรจำนวน ${count} เรื่อง`);
        await renderSuperRecoveryView();
        showNotification(`ล้างถังขยะถาวรเรียบร้อยแล้ว (${count} รายการ)`, 'info');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถล้างถังขยะได้', 'error');
      }
    }
    async function loadPinDurationSetting() {
      try {
        const res = await fetch(`${window.VAYUPAK_API_BASE}/settings/pin-duration`);
        if (res.ok) {
          const json = await res.json();
          const input = document.getElementById('super-pin-duration-days');
          if (input && json.pin_duration_days !== undefined) {
            input.value = json.pin_duration_days;
          }
        }
      } catch (e) {}
    }

    async function savePinDurationSetting() {
      const input = document.getElementById('super-pin-duration-days');
      const days = parseInt(input?.value, 10);
      if (!Number.isFinite(days) || days < 0 || days > 3650) {
        showToast('กรุณาระบุจำนวนวันระหว่าง 0 - 3650', 'error');
        return;
      }
      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${window.VAYUPAK_API_BASE}/settings/pin-duration`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
          body: JSON.stringify({ pin_duration_days: days })
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถบันทึกการตั้งค่าได้');
        showToast(days === 0 ? 'ตั้งค่าปักหมุดเป็นแบบไม่หมดอายุแล้ว' : `บันทึกระยะเวลาปักหมุดเป็น ${days} วันเรียบร้อยแล้ว`, 'success');
      } catch (err) {
        showToast(err.message || 'ไม่สามารถบันทึกการตั้งค่าได้', 'error');
      }
    }

    document.addEventListener('DOMContentLoaded', loadPinDurationSetting);
  </script>

    </div><!-- /#app-content -->
  </div><!-- /#app-layout -->

</body>
</html>

