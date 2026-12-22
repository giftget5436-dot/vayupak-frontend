<?php
// login.php - หน้าเข้าสู่ระบบกลางอย่างเป็นทางการ (สำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี)
?>
<!DOCTYPE html>
<html lang="th" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>เข้าสู่ระบบ | ระบบจัดการหนังสือเวียน สำนักงานปลัดกระทรวงการคลัง</title>
  <link rel="icon" type="image/webp" href="img/Ministry.webp">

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
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&family=Sarabun:wght@300;400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="min-h-screen bg-slate-100 flex flex-col justify-between text-slate-800 antialiased selection:bg-sky-100 selection:text-sky-900">

  <!-- 1. Official Government Top Bar -->
  <header class="bg-[#0b1f48] border-b-2 border-amber-400/80 text-xs py-2 px-4 sm:px-6 text-white shadow-sm">
    <div class="max-w-6xl mx-auto flex items-center justify-between gap-4">
      <div class="flex items-center gap-2.5">
        <i class="fa-solid fa-landmark text-amber-300"></i>
        <span class="font-bold tracking-wide">สำนักงานปลัดกระทรวงการคลัง</span>
        <span class="text-blue-300/40 hidden sm:inline">|</span>
        <span class="text-blue-100 hidden sm:inline text-[11px]">กระทรวงการคลัง (Ministry of Finance)</span>
      </div>
      <div class="flex items-center gap-3">
        <a href="https://www.mof.go.th" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 text-[11px] text-blue-200 hover:text-white transition px-2 py-1 rounded hover:bg-white/10">
          <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-amber-300"></i>
          <span>mof.go.th</span>
        </a>
        <a href="index.php" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 text-blue-50 hover:text-white transition flex items-center gap-1.5 text-[11px] font-medium">
          <i class="fa-solid fa-arrow-left text-[10px]"></i>
          <span>กลับหน้าหนังสือเวียน</span>
        </a>
      </div>
    </div>
  </header>

  <!-- 2. Main Formal Split-Panel Login Container -->
  <main class="flex-1 flex items-center justify-center p-4 sm:p-8">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl shadow-slate-300/60 border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-12">

      <!-- Left Panel: Official Identity & Emblem -->
      <div class="md:col-span-5 bg-gradient-to-b from-[#0b1f48] via-[#0f2759] to-[#163675] text-white p-8 flex flex-col justify-between relative overflow-hidden">
        <!-- Subtle decorative emblem watermark -->
        <div class="absolute -bottom-16 -right-16 w-56 h-56 rounded-full bg-white/[0.03] border border-white/[0.06] pointer-events-none"></div>
        <div class="absolute -top-12 -left-12 w-40 h-40 rounded-full bg-amber-400/[0.05] pointer-events-none"></div>

        <div class="relative z-10">
          <div class="w-20 h-20 rounded-2xl bg-white p-2 shadow-lg border-2 border-amber-300/70 mb-5 flex items-center justify-center">
            <img src="img/Ministry.webp" alt="ตราสัญลักษณ์กระทรวงการคลัง" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='assets/images/logo.svg';">
          </div>

          <p class="text-[11px] font-semibold uppercase tracking-widest text-amber-300 mb-1">
            Ministry of Finance • Thailand
          </p>
          <h2 class="text-xl font-bold leading-snug tracking-tight">
            ระบบจัดการหนังสือเวียนอิเล็กทรอนิกส์
          </h2>
          <p class="text-xs text-blue-100/90 mt-2 leading-relaxed">
            สำนักงานปลัดกระทรวงการคลัง และสำนักงานรัฐมนตรี
          </p>

          <div class="w-12 h-0.5 bg-amber-400/80 my-5 rounded-full"></div>

          <p class="text-xs text-blue-100/80 leading-relaxed">
            ศูนย์กลางการบริหารจัดการหนังสือเวียน ประกาศ คำสั่ง และเอกสารราชการสำหรับบุคลากรภายในสังกัด
          </p>
        </div>

        <div class="relative z-10 pt-6 mt-6 border-t border-white/15 space-y-2 text-[11px] text-blue-100/85">
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-shield-halved text-amber-300 w-4 text-center"></i>
            <span>ยืนยันตัวตนตามสิทธิ์ผู้ใช้งาน LDAP</span>
          </div>
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-user-check text-sky-300 w-4 text-center"></i>
            <span>รองรับเจ้าหน้าที่ ผอ.ส่วน และผู้ดูแลระบบ</span>
          </div>
        </div>
      </div>

      <!-- Right Panel: Login Form -->
      <div class="md:col-span-7 p-7 sm:p-10 flex flex-col justify-center bg-white">

        <div class="mb-6">
          <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md bg-royal-50 border border-royal-100 text-royal-800 text-[11px] font-semibold mb-3">
            <i class="fa-solid fa-lock text-royal-600 text-[10px]"></i>
            <span>ระบบงานภายใน (Internal Portal)</span>
          </div>
          <h1 id="auth-title" class="text-2xl font-bold text-slate-900 tracking-tight">ลงชื่อเข้าใช้งานระบบ</h1>
          <p id="auth-subtitle" class="text-xs text-slate-500 mt-1">
            กรุณากรอกชื่อผู้ใช้งานและรหัสผ่าน ระบบจะนำท่านเข้าสู่หน้างานตามสิทธิ์โดยอัตโนมัติ
          </p>
          <div class="mt-3 bg-sky-50 border border-sky-200 text-royal-900 text-xs rounded-xl px-3.5 py-2.5 flex items-center gap-2 font-medium">
            <i class="fa-solid fa-circle-info text-sky-600 shrink-0"></i>
            <span>โปรดกรอกชื่อผู้ใช้งานและรหัสผ่านเดียวกับระบบสารบรรณ (eoffice)</span>
          </div>
        </div>

        <!-- Pending Approval Box -->
        <div id="login-pending" class="hidden mb-5 bg-amber-50 border border-amber-300 text-amber-900 text-xs rounded-xl px-4 py-3 flex items-center gap-2.5">
          <i class="fa-solid fa-clock text-amber-600 text-sm shrink-0"></i>
          <span id="login-pending-text"></span>
        </div>

        <!-- Error Box -->
        <div id="login-error" class="hidden mb-5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl px-4 py-3 flex items-center gap-2.5">
          <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm shrink-0"></i>
          <span id="login-error-text">ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง</span>
        </div>

        <!-- Login Form -->
        <form id="login-form" class="space-y-4">
          <div>
            <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">
              ชื่อผู้ใช้งาน (Username หรือ Email)
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs">
                <i class="fa-regular fa-user"></i>
              </span>
              <input type="text" id="username" name="username" required autocomplete="username"
                placeholder="username"
                class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:bg-white focus:border-royal-600 focus:ring-2 focus:ring-royal-100 transition">
            </div>
          </div>

          <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
              รหัสผ่าน (Password)
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs">
                <i class="fa-solid fa-key"></i>
              </span>
              <input type="password" id="password" name="password" required autocomplete="current-password"
                placeholder="password"
                class="w-full pl-10 pr-10 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:bg-white focus:border-royal-600 focus:ring-2 focus:ring-royal-100 transition">
              <button type="button" id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs p-1" title="แสดง/ซ่อนรหัสผ่าน">
                <i class="fa-regular fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="pt-2">
            <button type="submit" id="login-submit-btn"
              class="w-full py-3 px-4 bg-[#0f2759] hover:bg-[#163675] active:bg-[#0b1f48] text-white text-sm font-semibold rounded-xl shadow-md shadow-royal-900/15 transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-right-to-bracket text-amber-300"></i>
              <span id="login-submit-text">เข้าสู่ระบบ</span>
            </button>
          </div>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
          <span class="flex items-center gap-1.5">
            <i class="fa-solid fa-circle-info text-sky-600"></i>
            <span>หากลืมรหัสผ่าน กรุณาติดต่อผู้ดูแลระบบสารบรรณ</span>
          </span>
        </div>

      </div>
    </div>
  </main>

  <!-- 3. Official Footer -->
  <footer class="bg-white border-t border-slate-200 text-slate-500 text-[11px] py-3 px-4 sm:px-6">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
      <span>สงวนลิขสิทธิ์ © 2569 สำนักงานปลัดกระทรวงการคลัง • กระทรวงการคลัง</span>
      <span>มาตรฐานความมั่นคงปลอดภัยสารสนเทศภาครัฐ (e-Government)</span>
    </div>
  </footer>

  <script>
    const API_BASE_URL = new URL('api', window.location.href).pathname.replace(/\/$/, '');
    const ROLE_TARGET = {
      superadmin: 'superadmin.php',
      director: 'director.php',
      admin: 'admin.php',
      staff: 'admin.php'
    };

    const urlParams = new URLSearchParams(window.location.search);

    document.getElementById('toggle-password').addEventListener('click', () => {
      const pwInput = document.getElementById('password');
      const icon = document.querySelector('#toggle-password i');
      if (pwInput.type === 'password') {
        pwInput.type = 'text';
        icon.className = 'fa-regular fa-eye-slash';
      } else {
        pwInput.type = 'password';
        icon.className = 'fa-regular fa-eye';
      }
    });

    function showError(msg) {
      const box = document.getElementById('login-error');
      document.getElementById('login-error-text').textContent = msg;
      box.classList.remove('hidden');
    }

    document.getElementById('login-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      document.getElementById('login-error').classList.add('hidden');
      document.getElementById('login-pending').classList.add('hidden');

      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      const submitBtn = document.getElementById('login-submit-btn');
      const submitText = document.getElementById('login-submit-text');

      submitBtn.disabled = true;
      submitText.textContent = 'กำลังตรวจสอบสิทธิ์...';

      try {
        const res = await fetch(`${API_BASE_URL}/auth/login`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username, password })
        });
        const data = await res.json();

        if (!res.ok || !data.success) {
          if (data.pending) {
            const pBox = document.getElementById('login-pending');
            document.getElementById('login-pending-text').textContent = data.message;
            pBox.classList.remove('hidden');
          } else {
            showError(data.message || 'เข้าสู่ระบบไม่สำเร็จ');
          }
          return;
        }

        // Store auth session per-tab in sessionStorage so multiple tabs can log in as different users independently
        ['vayupak_auth_token', 'vayupak_auth_user'].forEach(k => localStorage.removeItem(k));
        ['vayupak_admin_docs', 'vayupak_director_docs', 'vayupak_trash_docs', 'vayupak_audit_logs'].forEach(k => localStorage.removeItem(k));
        sessionStorage.setItem('vayupak_auth_token', data.token);
        sessionStorage.setItem('vayupak_auth_user', JSON.stringify(data.user));

        const defaultTarget = ROLE_TARGET[data.user.role] || 'admin.php';
        window.location.href = defaultTarget;
      } catch (err) {
        showError('ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้ กรุณาลองใหม่อีกครั้ง');
      } finally {
        submitBtn.disabled = false;
        submitText.textContent = 'เข้าสู่ระบบ';
      }
    });
  </script>
</body>
</html>
