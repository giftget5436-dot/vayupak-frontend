<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>หนังสือเวียนสำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี</title>
  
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
  <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="bg-clean-canvas min-h-screen flex flex-col text-slate-800 antialiased selection:bg-sky-100 selection:text-sky-900">

  <!-- 1. TOP OFFICIAL GOVERNMENT BAR (แถบมาตรฐานภาครัฐ) -->
  <header class="bg-[#0b1f48] border-b border-royal-700/70 text-xs py-1.5 px-4 sm:px-6 text-white shadow-xs">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
      
      <!-- Left: Government Entity Hierarchy -->
      <div class="flex items-center gap-2.5 text-xs">
        <span class="font-bold text-white flex items-center gap-2 tracking-wide">
          <i class="fa-solid fa-landmark text-amber-300 text-xs"></i>
          <span>สำนักงานปลัดกระทรวงการคลัง</span>
        </span>
        <span class="text-blue-300/40 hidden md:inline">|</span>
        <span class="text-blue-100 hidden md:inline text-[11px] font-normal">
          กระทรวงการคลัง (Ministry of Finance)
        </span>
      </div>

      <!-- Right: Official Portal Tools & Accessibility -->
      <div class="flex items-center gap-3">
        <!-- Internal Systems Portal Quick Nav -->
        <div class="flex items-center gap-1 bg-white/10 px-1.5 py-0.5 rounded-lg border border-white/15 text-[11px]">
          <span class="text-blue-300/80 px-1 hidden lg:inline">ระบบภายใน:</span>
          <a href="admin.php" class="px-2 py-0.5 rounded text-blue-100 hover:text-white hover:bg-white/15 transition flex items-center gap-1" title="เข้าสู่ระบบเจ้าหน้าที่สารบรรณ">
            <i class="fa-solid fa-pen-to-square text-[10px]"></i>
            <span class="hidden sm:inline">เจ้าหน้าที่</span>
          </a>
          <a href="director.php" class="px-2 py-0.5 rounded text-amber-200 hover:text-amber-100 hover:bg-amber-500/20 transition flex items-center gap-1" title="เข้าสู่ระบบ ผอ.สำนัก (พิจารณาอนุมัติ)">
            <i class="fa-solid fa-user-tie text-[10px]"></i>
            <span class="hidden sm:inline">ผอ.สำนัก</span>
          </a>
          <a href="superadmin.php" class="px-2 py-0.5 rounded text-purple-200 hover:text-purple-100 hover:bg-purple-500/20 transition flex items-center gap-1" title="เข้าสู่ระบบซุปเปอร์แอดมิน">
            <i class="fa-solid fa-shield-halved text-[10px]"></i>
            <span class="hidden sm:inline">Super Admin</span>
          </a>
        </div>

        <span class="text-blue-300/40 hidden sm:inline">|</span>

        <!-- Direct Link to MOF main site -->
        <a href="https://www.mof.go.th" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 text-[11px] text-blue-200 hover:text-white transition px-2 py-0.5 rounded hover:bg-white/10" title="ไปยังเว็บไซต์หลักกระทรวงการคลัง">
          <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-amber-300"></i>
          <span>mof.go.th</span>
        </a>

        <span class="text-blue-300/40 hidden sm:inline">|</span>

        <!-- Text resize controls (มาตรฐานการเข้าถึงข้อมูลภาครัฐ: ปกติ 16px, ใหญ่ 20px, ใหญ่มาก 24px) -->
        <div class="flex items-center bg-white/10 rounded-lg p-0.5 text-blue-100 text-[11px] border border-white/15">
          <span class="text-blue-200/80 mr-1 px-1.5 hidden sm:inline">ขนาดอักษร:</span>
          <button id="font-btn-sm" onclick="setFontSize('sm')" class="font-size-btn px-2 py-0.5 rounded-md text-blue-100 hover:text-white transition active" title="ขนาดปกติ (16px)">ก</button>
          <button id="font-btn-lg" onclick="setFontSize('lg')" class="font-size-btn px-2 py-0.5 rounded-md text-blue-100 hover:text-white transition" title="ขนาดใหญ่ (20px)">ก+</button>
          <button id="font-btn-xl" onclick="setFontSize('xl')" class="font-size-btn px-2 py-0.5 rounded-md text-blue-100 hover:text-white transition" title="ขนาดใหญ่มาก (24px)">ก++</button>
        </div>
      </div>

    </div>
  </header>

  <!-- 2. MAIN HEADER (ORGANIZATION BRAND & SLEEK SEARCH) -->
  <div class="glass-header shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-5">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
        
        <!-- Organization Brand & Logo -->
        <div class="flex items-center gap-4">
          <div class="w-16 h-16 rounded-2xl bg-white flex items-center justify-center shadow-md shadow-sky-500/10 border-2 border-sky-100 flex-shrink-0 overflow-hidden p-1.5">
            <img src="img/Ministry.webp" alt="ตราสัญลักษณ์สำนักงานปลัดกระทรวงการคลัง" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='assets/images/logo.svg';">
          </div>
          <div>
            <h1 class="text-lg sm:text-2xl font-bold tracking-tight text-slate-900 font-doc">
              หนังสือเวียนสำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี
            </h1>
          </div>
        </div>

        <!-- Clean, Modern Search Input with Sky-Blue Glow -->
        <div class="w-full md:w-80 lg:w-96">
          <div class="relative flex items-center bg-white rounded-xl border border-sky-200 focus-within:border-sky-500 focus-within:ring-4 focus-within:ring-sky-100 transition shadow-2xs">
            <span class="pl-3.5 text-sky-600">
              <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </span>
            <input 
              type="text" 
              id="search-input" 
              placeholder="ค้นหาชื่อเรื่อง, เลขที่หนังสือ..." 
              class="w-full py-2.5 pl-2.5 pr-8 bg-transparent text-slate-800 placeholder-slate-400 text-xs sm:text-sm focus:outline-none"
              autocomplete="off"
            >
            <button id="clear-search-btn" class="hidden pr-3 text-slate-400 hover:text-slate-600" title="ล้างการค้นหา">
              <i class="fa-solid fa-xmark text-xs"></i>
            </button>
          </div>
        </div>

      </div>
    </div>

    <!-- 3. CATEGORY TABS (เรียงตามลำดับความสำคัญ - สีฟ้าอ่อนพาสเทล) -->
    <div class="border-t border-sky-200/80 bg-gradient-to-r from-sky-50 via-blue-50/60 to-sky-50 shadow-2xs">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2">
        <div class="flex items-center gap-2 overflow-x-auto scrollbar-none">
          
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

  <!-- 4. MAIN CONTENT AREA (สีเทาอ่อน) -->
  <div class="bg-slate-100/80 border-t border-slate-200/80 flex-1 w-full">
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
      
      <!-- SINGLE CLEAN FILTER & STATUS STRIP (WHITE & BLUE ACCENTS) -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4 bg-white p-3.5 rounded-2xl border border-sky-100 shadow-xs">
        
        <!-- Left Info -->
        <div class="flex items-center gap-2 text-xs">
          <span id="results-count" class="font-bold text-royal-900 bg-sky-50 border border-sky-200 px-3 py-1 rounded-xl">
            พบ 14 รายการ
          </span>
          <span id="active-category-label" class="text-slate-600 font-medium">
            ในหมวด: หนังสือเวียนทั้งหมด
          </span>
        </div>

        <!-- Right Filter Dropdowns -->
        <div class="flex items-center gap-2 flex-wrap self-end sm:self-auto text-xs">
          
          <!-- Department Filter -->
          <select id="dept-filter" class="px-3 py-1.5 bg-slate-50 hover:bg-white text-slate-700 rounded-xl border border-sky-200 focus:outline-none focus:border-sky-500 cursor-pointer font-medium transition">
            <option value="all">ทุกหน่วยงาน</option>
            <option value="สำนักงานปลัด">สำนักงานปลัดกระทรวงการคลัง</option>
            <option value="กองคลัง">กองคลัง สป.กค.</option>
            <option value="สำนักบริหารทรัพยากรบุคคล">สำนักบริหารทรัพยากรบุคคล</option>
            <option value="กรมสรรพสามิต">กรมสรรพสามิต</option>
            <option value="กรมบัญชีกลาง">กรมบัญชีกลาง</option>
            <option value="สำนักงานเศรษฐกิจการคลัง">สำนักงานเศรษฐกิจการคลัง</option>
            <option value="สำนักงาน ป.ป.ช.">สำนักงาน ป.ป.ช.</option>
            <option value="สำนักงานการตรวจเงินแผ่นดิน">สตง.</option>
          </select>

          <!-- Urgency Filter -->
          <select id="urgency-filter" class="px-3 py-1.5 bg-slate-50 hover:bg-white text-slate-700 rounded-xl border border-sky-200 focus:outline-none focus:border-sky-500 cursor-pointer font-medium transition">
            <option value="all">ความเร่งด่วน: ทั้งหมด</option>
            <option value="ด่วนที่สุด">⚡ ด่วนที่สุด</option>
            <option value="ด่วนมาก">⚠️ ด่วนมาก</option>
            <option value="ด่วน">⏱️ ด่วน</option>
            <option value="ปกติ">ปกติ</option>
          </select>

          <!-- Sort Select -->
          <select id="sort-select" class="px-3 py-1.5 bg-slate-50 hover:bg-white text-slate-700 rounded-xl border border-sky-200 focus:outline-none cursor-pointer font-medium transition">
            <option value="date-desc">วันที่ (ล่าสุด)</option>
            <option value="date-asc">วันที่ (เก่าสุด)</option>
            <option value="views">เปิดอ่านมากสุด</option>
            <option value="downloads">ดาวน์โหลดมากสุด</option>
          </select>

          <!-- Star Filter Button -->
          <button onclick="filterStarredOnly()" id="star-filter-btn" class="px-3 py-1.5 bg-slate-50 hover:bg-amber-50 text-slate-700 hover:text-amber-800 border border-slate-200 rounded-xl transition flex items-center gap-1.5" title="ดูเฉพาะรายการโปรด">
            <i class="fa-solid fa-star text-amber-500 text-xs"></i>
            <span class="hidden sm:inline">รายการโปรด</span>
            <span id="star-count-chip" class="text-[10px] px-1.5 rounded-full bg-slate-200 font-bold">0</span>
          </button>

          <!-- Reset Button -->
          <button onclick="resetFilters()" id="reset-filter-btn" class="hidden text-royal-600 hover:text-royal-800 text-xs px-2 py-1 font-medium hover:underline">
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
    <div class="bg-white rounded-3xl shadow-2xl border-2 border-sky-200 max-w-2xl w-full max-h-[90vh] flex flex-col overflow-hidden animate-fade-in text-slate-800">
      
      <!-- Modal Header -->
      <div class="px-6 py-5 border-b border-sky-100 flex items-center justify-between bg-sky-50/50">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-royal-600 to-sky-600 text-white flex items-center justify-center text-base shadow-sm">
            <i class="fa-solid fa-file-shield"></i>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-900">รายละเอียดหนังสือเวียนราชการ</h3>
            <span id="modal-doc-no" class="text-xs text-royal-700 font-mono font-medium">กค 0201.2/ว 1092</span>
          </div>
        </div>
        <button data-close-modal class="w-8 h-8 rounded-full bg-white hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center text-xs transition border border-slate-200">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 overflow-y-auto space-y-4">
        <div class="flex flex-wrap items-center gap-2">
          <span id="modal-urgency-badge"></span>
          <span id="modal-category-badge"></span>
          <span id="modal-period-badge" class="hidden text-xs text-amber-900 bg-amber-50 border border-amber-300 px-3 py-1 rounded-lg flex items-center gap-1.5 font-medium shadow-2xs">
            <i class="fa-regular fa-calendar-days text-amber-600 text-sm"></i> <span>กำหนดการ/ระยะเวลากิจกรรม: <strong id="modal-period" class="text-amber-950 font-bold"></strong></span>
          </span>
          <span class="text-xs text-slate-600 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg flex items-center gap-1.5">
            <i class="fa-regular fa-calendar text-sky-600"></i> <span id="modal-date"></span>
          </span>
          <span class="text-xs text-slate-600 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg flex items-center gap-1.5">
            <i class="fa-regular fa-building text-slate-500"></i> <span id="modal-dept"></span>
          </span>
        </div>

        <div>
          <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">ชื่อเรื่อง / รายการสารบรรณ</label>
          <h2 id="modal-title" class="text-base sm:text-lg font-bold text-slate-900 leading-snug font-doc"></h2>
        </div>

        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80">
          <label class="text-[11px] font-semibold text-royal-700 uppercase tracking-wider block mb-1.5">สาระสำคัญโดยสังเขป</label>
          <p id="modal-desc" class="text-sm text-slate-700 leading-relaxed font-doc"></p>
        </div>

        <div class="bg-sky-50/60 border border-sky-200 rounded-2xl p-4 flex items-center justify-between gap-3">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 border border-red-200 flex items-center justify-center text-xl shadow-2xs">
              <i class="fa-solid fa-file-pdf"></i>
            </div>
            <div>
              <div id="modal-file-name" class="text-xs sm:text-sm font-semibold text-slate-900">เอกสารหนังสือเวียน.pdf</div>
              <div class="text-[11px] text-slate-500 flex items-center gap-2 mt-0.5">
                <span id="modal-file-size" class="text-sky-700 font-medium">2.4 MB</span>
                <span>•</span>
                <span>เปิดอ่านแล้ว <span id="modal-views">0</span> ครั้ง</span>
                <span>•</span>
                <span>ดาวน์โหลด <span id="modal-downloads">0</span> ครั้ง</span>
              </div>
            </div>
          </div>
          <button id="modal-download-btn" class="px-4 py-2.5 bg-gradient-to-r from-royal-600 to-sky-600 hover:from-royal-700 hover:to-sky-700 text-white rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm whitespace-nowrap">
            <i class="fa-solid fa-download"></i> ดาวน์โหลด PDF
          </button>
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

  <!-- 8. OFFICIAL GOVERNMENT FOOTER (ท้ายเว็บไซต์มาตรฐานภาครัฐ) -->
  <footer class="mt-auto border-t-2 border-amber-400/80 bg-gradient-to-b from-[#0f2759] via-[#0b1f48] to-[#071533] text-blue-100 text-xs shadow-xl">
    <!-- Main Footer Information Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 pb-6 border-b border-royal-700/60">
        
        <!-- Col 1: Organization & Identity (5 cols) -->
        <div class="md:col-span-5 space-y-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white p-1 flex items-center justify-center flex-shrink-0 shadow-sm border border-sky-200">
              <img src="img/Ministry.webp" alt="ตราสัญลักษณ์กระทรวงการคลัง" class="w-full h-full object-contain">
            </div>
            <div>
              <div class="text-white font-bold text-sm leading-tight font-doc">
                สำนักงานปลัดกระทรวงการคลัง
              </div>
              <div class="text-amber-300 text-[11px] font-medium leading-tight">
                และสำนักงานรัฐมนตรี • กระทรวงการคลัง
              </div>
            </div>
          </div>
          <p class="text-blue-200/80 text-[11px] leading-relaxed">
            ระบบสารสนเทศหนังสือเวียนอิเล็กทรอนิกส์ (e-Circular Portal) เพื่อการสื่อสาร ถ่ายทอดนโยบาย ระเบียบ และคำสั่งทางราชการอย่างถูกต้อง สะดวกรวดเร็ว และมีประสิทธิภาพ
          </p>
        </div>

        <!-- Col 2: Official Contact Information (4 cols) -->
        <div class="md:col-span-4 space-y-2 text-[11.5px]">
          <div class="text-white font-semibold text-xs flex items-center gap-1.5 mb-2 border-b border-royal-700/50 pb-1.5">
            <i class="fa-solid fa-building text-amber-300"></i>
            <span>ข้อมูลติดต่อราชการ</span>
          </div>
          <div class="flex items-start gap-2 text-blue-200/90">
            <i class="fa-solid fa-location-dot mt-0.5 text-sky-300 text-xs flex-shrink-0"></i>
            <span>ถนนพระรามที่ 6 แขวงพญาไท เขตพญาไท กรุงเทพมหานคร 10400</span>
          </div>
          <div class="flex items-center gap-2 text-blue-200/90">
            <i class="fa-solid fa-phone text-sky-300 text-xs flex-shrink-0"></i>
            <span>โทรศัพท์: 0 2126 5800</span>
          </div>
          <div class="flex items-center gap-2 text-blue-200/90">
            <i class="fa-solid fa-envelope text-sky-300 text-xs flex-shrink-0"></i>
            <span>อีเมลสารบรรณกลาง: saraban@mof.go.th</span>
          </div>
        </div>

        <!-- Col 3: Government Policies & Standards (3 cols) -->
        <div class="md:col-span-3 space-y-2 text-[11.5px]">
          <div class="text-white font-semibold text-xs flex items-center gap-1.5 mb-2 border-b border-royal-700/50 pb-1.5">
            <i class="fa-solid fa-shield-halved text-amber-300"></i>
            <span>นโยบายและมาตรฐานภาครัฐ</span>
          </div>
          <ul class="space-y-1.5 text-blue-200/80">
            <li>
              <a href="https://www.mof.go.th" target="_blank" rel="noopener noreferrer" class="hover:text-amber-300 transition flex items-center gap-1.5">
                <i class="fa-solid fa-chevron-right text-[9px] text-sky-400"></i>
                <span>นโยบายเว็บไซต์ (Website Policy)</span>
              </a>
            </li>
            <li>
              <a href="https://www.mof.go.th" target="_blank" rel="noopener noreferrer" class="hover:text-amber-300 transition flex items-center gap-1.5">
                <i class="fa-solid fa-chevron-right text-[9px] text-sky-400"></i>
                <span>นโยบายคุ้มครองข้อมูลส่วนบุคคล (PDPA)</span>
              </a>
            </li>
            <li>
              <a href="https://www.mof.go.th" target="_blank" rel="noopener noreferrer" class="hover:text-amber-300 transition flex items-center gap-1.5">
                <i class="fa-solid fa-chevron-right text-[9px] text-sky-400"></i>
                <span>นโยบายความมั่นคงปลอดภัยเว็บไซต์</span>
              </a>
            </li>
            <li>
              <a href="https://www.mof.go.th" target="_blank" rel="noopener noreferrer" class="hover:text-amber-300 transition flex items-center gap-1.5">
                <i class="fa-solid fa-chevron-right text-[9px] text-sky-400"></i>
                <span>การปฏิเสธความรับผิดชอบ (Disclaimer)</span>
              </a>
            </li>
          </ul>
        </div>

      </div>

      <!-- Bottom Sub-Footer Bar: Copyright & Compliance -->
      <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left text-[11px] text-blue-300/80">
        <div class="flex items-center gap-2 flex-wrap justify-center sm:justify-start">
          <span>สงวนลิขสิทธิ์ © 2567-2569 สำนักงานปลัดกระทรวงการคลัง • พัฒนาขึ้นเพื่อการบริหารจัดการภาครัฐ</span>
          <span class="text-royal-500 hidden sm:inline">|</span>
          <a href="admin.php" class="text-amber-300/90 hover:text-amber-200 transition flex items-center gap-1 font-medium" title="เข้าสู่ระบบจัดการหนังสือเวียน">
            <i class="fa-solid fa-lock text-[10px]"></i>
            <span>ระบบจัดการหนังสือเวียน (สำหรับเจ้าหน้าที่)</span>
          </a>
        </div>
        <div class="flex items-center gap-3">
          <span>รองรับการทำงานตามมาตรฐาน e-Government</span>
          <span class="text-royal-500">|</span>
          <span class="flex items-center gap-1.5 text-slate-300">
            <i class="fa-brands fa-chrome text-xs text-sky-400" title="Google Chrome"></i>
            <i class="fa-brands fa-edge text-xs text-sky-400" title="Microsoft Edge"></i>
            <i class="fa-brands fa-firefox-browser text-xs text-amber-400" title="Mozilla Firefox"></i>
            <i class="fa-brands fa-safari text-xs text-sky-300" title="Apple Safari"></i>
          </span>
        </div>
      </div>

    </div>
  </footer>

  <!-- App Script -->
  <script src="assets/js/app.js"></script>
</body>
</html>
