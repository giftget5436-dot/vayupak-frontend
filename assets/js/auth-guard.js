// auth-guard.js — ตรวจสอบสิทธิ์การเข้าใช้งานหน้าเจ้าหน้าที่ / ผอ.ส่วน / ซุปเปอร์แอดมิน และ helper เชื่อมต่อ API
(function () {
  const API_BASE_URL = new URL('api', window.location.href).pathname.replace(/\/$/, '');
  const currentScript = document.currentScript;
  const portal = (currentScript && currentScript.getAttribute('data-portal')) || 'admin';

  const ROLE_PORTAL = {
    superadmin: 'superadmin',
    director: 'director',
    admin: 'admin',
    staff: 'admin'
  };

  const ROLE_PAGE = {
    superadmin: 'superadmin.php',
    director: 'director.php',
    admin: 'admin.php',
    staff: 'admin.php'
  };

  window.VAYUPAK_API_BASE = API_BASE_URL;

  window.vayupakAuthHeaders = function (extra = {}) {
    const token = sessionStorage.getItem('vayupak_auth_token');
    return token ? { ...extra, Authorization: `Bearer ${token}` } : { ...extra };
  };

  window.vayupakDocFileUrl = function (docId, inline = false) {
    const params = new URLSearchParams();
    if (inline) params.set('inline', '1');
    const token = sessionStorage.getItem('vayupak_auth_token');
    if (token) params.set('token', token);
    const qs = params.toString();
    return `${API_BASE_URL}/documents/${docId}/download${qs ? `?${qs}` : ''}`;
  };

  try {
    const cachedUser = sessionStorage.getItem('vayupak_auth_user');
    if (cachedUser) window.vayupakAuthUser = JSON.parse(cachedUser);
  } catch (e) { }

  function redirectToLogin() {
    ['vayupak_auth_token', 'vayupak_auth_user'].forEach(k => sessionStorage.removeItem(k));
    window.vayupakAuthUser = null;
    const pageName = window.location.pathname.split('/').pop() || `${portal}.php`;
    window.location.replace(`login.php?portal=${encodeURIComponent(portal)}&redirect=${encodeURIComponent(pageName)}`);
  }

  window.vayupakSummarizeSelectedFile = async function (file) {
    if (!file) throw new Error('กรุณาเลือกไฟล์เอกสารก่อน');
    const token = sessionStorage.getItem('vayupak_auth_token');
    const fd = new FormData();
    fd.append('file', file);
    const res = await fetch(`${API_BASE_URL}/documents/summarize`, {
      method: 'POST',
      headers: { Authorization: `Bearer ${token}` },
      body: fd
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) {
      throw new Error(json.message || 'ไม่สามารถอ่านและสรุปใจความเอกสารได้');
    }
    return json.data || {};
  };

  window.vayupakApplyAutoSummaryToForm = async function (file, force = false) {
    const notify = (msg, type = 'success') => {
      if (typeof window.showToast === 'function') window.showToast(msg, type);
    };
    if (!file) {
      if (force) notify('กรุณาเลือกไฟล์ PDF หรือ DOCX ก่อนสรุปใจความ', 'error');
      return;
    }

    const descEl = document.getElementById('form-full-desc');
    if (!force && descEl && descEl.value.trim()) return;

    let statusEl = document.getElementById('form-summarize-status');
    if (!statusEl && descEl && descEl.parentElement) {
      statusEl = document.createElement('div');
      statusEl.id = 'form-summarize-status';
      statusEl.className = 'hidden mt-1.5 text-[11px] rounded-lg px-2.5 py-1.5 flex items-center gap-1.5';
      descEl.parentElement.appendChild(statusEl);
    }

    try {
      if (descEl && !descEl.value.trim()) {
        descEl.placeholder = 'กำลังสกัดข้อความและสรุปใจความจากเอกสาร (ประมวลผลภายในเครื่อง 100%)...';
      }
      if (statusEl) {
        statusEl.className = 'mt-1.5 text-[11px] rounded-lg px-2.5 py-1.5 flex items-center gap-1.5 bg-sky-50 text-sky-800 border border-sky-200';
        statusEl.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-sky-600"></i><span>กำลังอ่านและวิเคราะห์ไฟล์ภายในเซิร์ฟเวอร์ (ข้อมูลไม่ถูกส่งออกนอกระบบ)...</span>';
      }

      const data = await window.vayupakSummarizeSelectedFile(file);
      if (data.is_scanned) {
        if (statusEl) {
          statusEl.className = 'mt-1.5 text-[11px] rounded-lg px-2.5 py-1.5 flex items-center gap-1.5 bg-amber-50 text-amber-900 border border-amber-200';
          statusEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-amber-600"></i><span>ไฟล์นี้เป็นภาพสแกนที่ไม่พบข้อความ กรุณากรอกสาระสำคัญด้วยตนเอง</span>';
        }
        if (force) notify('ไฟล์นี้เป็นภาพสแกน (ไม่มีข้อความดิจิทัล) กรุณากรอกรายละเอียดเอง');
        return;
      }

      if (data.summary && descEl && (force || !descEl.value.trim())) {
        descEl.value = data.summary;
      }

      const docNoEl = document.getElementById('form-full-doc-no');
      if (data.doc_no && docNoEl && (force && !docNoEl.value.trim() || !docNoEl.value.trim())) {
        docNoEl.value = data.doc_no;
      }

      const datePickerEl = document.getElementById('form-full-date-picker');
      if (data.doc_date && datePickerEl && !datePickerEl.value) {
        datePickerEl.value = data.doc_date;
        if (typeof window.onDocDatePicked === 'function') window.onDocDatePicked(data.doc_date);
      } else if (typeof window.updateDocNoDatePreview === 'function') {
        window.updateDocNoDatePreview();
      }

      if (statusEl) {
        const isAi = String(data.extraction_method || '').startsWith('private_ai');
        const modeLabel = isAi ? 'AI ภายในองค์กร' : 'สกัดข้อความภายในเครื่อง 100%';
        if (data.used_ocr) {
          statusEl.className = 'mt-1.5 text-[11px] rounded-lg px-2.5 py-1.5 flex items-start gap-1.5 bg-amber-50 text-amber-900 border border-amber-200';
          statusEl.innerHTML = `<i class="fa-solid fa-shield-halved text-amber-600 mt-0.5"></i><span><strong>${modeLabel} + OCR</strong> (ไม่ส่งข้อมูลออกนอกเครื่อง) — แนะนำให้ตรวจทานเลขที่หนังสือและตัวเลขวันที่จากภาพสแกนอีกครั้งก่อนบันทึก</span>`;
        } else {
          statusEl.className = 'mt-1.5 text-[11px] rounded-lg px-2.5 py-1.5 flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200';
          statusEl.innerHTML = `<i class="fa-solid fa-shield-halved text-emerald-600"></i><span><strong>${modeLabel}</strong> — ข้อมูลปลอดภัยภายในเซิร์ฟเวอร์ ไม่ถูกส่งออกภายนอก</span>`;
        }
      }

      notify(data.used_ocr ? 'สรุปด้วย OCR ภายในเครื่องแล้ว กรุณาตรวจสอบตัวเลข/วันที่อีกครั้ง' : 'สรุปสาระสำคัญจากเนื้อหาเอกสารอัตโนมัติแล้ว', 'success');
    } catch (err) {
      if (statusEl) statusEl.classList.add('hidden');
      if (force) notify(err.message || 'ไม่สามารถสรุปใจความเอกสารได้', 'error');
    } finally {
      if (descEl) descEl.placeholder = 'กรุณาระบุรายละเอียดเอกสาร';
    }
  };

  // Unified Delete Confirmation Modal (รูปแบบเดียวกันทุกหน้า: admin.php, director.php, superadmin.php)
  window.vayupakConfirmDelete = function ({
    title = 'ยืนยันการลบเอกสารดาวน์โหลด',
    messageHtml = 'คุณต้องการลบรายการนี้ใช่หรือไม่?',
    confirmText = 'ยืนยันการลบ'
  } = {}) {
    return new Promise((resolve) => {
      let modal = document.getElementById('vayupak-unified-delete-modal');
      if (!modal) {
        modal = document.createElement('div');
        modal.id = 'vayupak-unified-delete-modal';
        modal.className = 'hidden fixed inset-0 z-[9999] overflow-y-auto';
        modal.innerHTML = `
          <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" data-vayupak-del-cancel></div>
          <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-100 p-6 text-center space-y-4">
              <div class="w-14 h-14 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-2xl mx-auto shadow-inner">
                <i class="fa-solid fa-triangle-exclamation"></i>
              </div>
              <div>
                <h3 id="vayupak-unified-delete-title" class="text-base font-bold text-slate-900 font-doc">ยืนยันการลบเอกสารดาวน์โหลด</h3>
                <p id="vayupak-unified-delete-msg" class="text-xs text-slate-500 mt-1"></p>
              </div>
              <div class="flex items-center justify-center gap-3 pt-2">
                <button type="button" data-vayupak-del-cancel class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-medium transition">
                  ยกเลิก
                </button>
                <button type="button" id="vayupak-unified-delete-confirm-btn" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-md transition">
                  ยืนยันการลบ
                </button>
              </div>
            </div>
          </div>
        `;
        document.body.appendChild(modal);
      }

      const titleEl = document.getElementById('vayupak-unified-delete-title');
      const msgEl = document.getElementById('vayupak-unified-delete-msg');
      const confirmBtn = document.getElementById('vayupak-unified-delete-confirm-btn');
      const cancelEls = modal.querySelectorAll('[data-vayupak-del-cancel]');

      if (titleEl) titleEl.textContent = title;
      if (msgEl) msgEl.innerHTML = messageHtml;
      if (confirmBtn) confirmBtn.textContent = confirmText;

      const cleanup = (result) => {
        modal.classList.add('hidden');
        document.removeEventListener('keydown', onKeyDown);
        if (confirmBtn) confirmBtn.onclick = null;
        cancelEls.forEach(el => { el.onclick = null; });
        resolve(result);
      };

      const onKeyDown = (e) => {
        if (e.key === 'Escape') cleanup(false);
      };

      if (confirmBtn) confirmBtn.onclick = () => cleanup(true);
      cancelEls.forEach(el => { el.onclick = () => cleanup(false); });
      document.addEventListener('keydown', onKeyDown);
      modal.classList.remove('hidden');
    });
  };

  window.vayupakEnsureAddDeptOption = function (selectEl) {
    if (!selectEl) return;
    let addOpt = Array.from(selectEl.options).find(o => o.value === '__ADD_NEW_DEPT__');
    if (!addOpt) {
      addOpt = document.createElement('option');
      addOpt.value = '__ADD_NEW_DEPT__';
      addOpt.textContent = '+ เพิ่มหน่วยงานเจ้าของเรื่องใหม่...';
      selectEl.insertBefore(addOpt, selectEl.firstChild);
    }
    if (selectEl.id === 'form-full-department' && typeof window.vayupakEnhanceDeptSelect === 'function') {
      window.vayupakEnhanceDeptSelect(selectEl);
    }
  };

  window.vayupakHandleDeptSelectChange = function (selectEl) {
    if (!selectEl) return;
    if (selectEl.value === '__ADD_NEW_DEPT__') {
      const fallback = (selectEl.dataset.prevValue && selectEl.dataset.prevValue !== '__ADD_NEW_DEPT__')
        ? selectEl.dataset.prevValue
        : (Array.from(selectEl.options).find(o => o.value !== '__ADD_NEW_DEPT__')?.value || '');
      selectEl.value = fallback;
      window.vayupakOpenAddDepartmentModal(selectEl.id || 'form-full-department');
      return;
    }
    selectEl.dataset.prevValue = selectEl.value;
  };

  window.vayupakEnhanceDeptSelect = function (selectEl) {
    if (!selectEl || selectEl.dataset.vayupakComboboxReady === '1') return;
    selectEl.dataset.vayupakComboboxReady = '1';
    selectEl.classList.add('hidden');

    const wrapper = document.createElement('div');
    wrapper.className = 'relative vayupak-dept-combobox';
    wrapper.innerHTML = `
      <div class="flex items-center gap-1.5">
        <div class="relative flex items-center flex-1 min-w-0">
          <input type="text" autocomplete="off" placeholder="พิมพ์ค้นหา หรือพิมพ์เพิ่มหน่วยงานใหม่..." class="vayupak-dept-input w-full pl-3 pr-8 py-2 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
          <button type="button" tabindex="-1" class="vayupak-dept-toggle absolute right-2 text-slate-400 hover:text-slate-600 p-1" title="แสดงรายการหน่วยงาน">
            <i class="fa-solid fa-chevron-down text-[10px]"></i>
          </button>
        </div>
        <button type="button" class="vayupak-dept-add-btn px-2.5 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition shrink-0" title="เพิ่มหน่วยงานเจ้าของเรื่องใหม่">
          <i class="fa-solid fa-plus"></i>
        </button>
      </div>
      <div class="vayupak-dept-list hidden absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-white border border-slate-200 rounded-xl shadow-xl z-[9999] py-1 text-xs"></div>
    `;
    selectEl.parentNode.insertBefore(wrapper, selectEl.nextSibling);

    const inputEl = wrapper.querySelector('.vayupak-dept-input');
    const toggleBtn = wrapper.querySelector('.vayupak-dept-toggle');
    const addBtnInline = wrapper.querySelector('.vayupak-dept-add-btn');
    const minInpEl = document.getElementById('form-full-ministry');
    if (minInpEl && minInpEl.closest('.space-y-2\\.5, .space-y-2, div')?.parentNode && !document.getElementById('vayupak-ai-lookup-box')) {
      const box = document.createElement('div');
      box.id = 'vayupak-ai-lookup-box';
      box.className = 'p-2.5 bg-violet-50/70 border border-violet-200 rounded-xl space-y-1.5 mb-2';
      box.innerHTML = `
        <label class="block text-[11px] font-semibold text-violet-800 flex items-center gap-1">
          <i class="fa-solid fa-wand-magic-sparkles"></i>
          <span>ค้นหาสังกัด (กระทรวง / กรม) ด้วย AI</span>
        </label>
        <div class="flex items-center gap-1.5">
          <input type="text" id="vayupak-ai-query-input" placeholder="พิมพ์ชื่อหน่วยงาน เช่น มหาจุฬาลงกรณราชวิทยาลัย..." class="flex-1 min-w-0 px-2.5 py-1.5 bg-white border border-violet-200 rounded-lg text-xs text-slate-800 focus:outline-none focus:border-violet-500">
          <button type="button" id="vayupak-ai-query-btn" class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-700 text-white text-xs font-semibold transition shrink-0 cursor-pointer">ค้นหา</button>
        </div>
        <div id="vayupak-ai-query-result" class="hidden text-[11px] text-violet-900 bg-white border border-violet-200 rounded-lg px-2.5 py-1.5"></div>
      `;
      const minBlock = minInpEl.closest('div')?.parentNode?.parentNode;
      if (minBlock && minBlock.parentNode) {
        minBlock.parentNode.insertBefore(box, minBlock);
      }
      const qInp = box.querySelector('#vayupak-ai-query-input');
      const qBtn = box.querySelector('#vayupak-ai-query-btn');
      const qRes = box.querySelector('#vayupak-ai-query-result');
      const SP_DIVISIONS = new Set([
        'ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร', 'สำนักบริหารทรัพยากรบุคคล',
        'สำนักบริหารกลาง', 'สำนักนโยบายและยุทธศาสตร์', 'สำนักตรวจสอบและประเมินผล',
        'กลุ่มกฎหมาย', 'กลุ่มตรวจสอบภายใน', 'กลุ่มพัฒนาระบบบริหาร', 'กลุ่มสารนิเทศการคลัง',
        'ศูนย์ปฏิบัติการต่อต้านการทุจริต', 'ส่วนตรวจสอบภายในระดับกระทรวง',
        'กลุ่มพัฒนาบุคคล สป. กค.', 'สตก.'
      ]);
      const applyDeptToCombobox = (deptVal) => {
        if (!deptVal) return;
        const cleanDept = String(deptVal).trim();
        if (!Array.from(selectEl.options).some(o => o.value === cleanDept)) {
          const opt = document.createElement('option');
          opt.value = cleanDept;
          opt.textContent = cleanDept;
          selectEl.appendChild(opt);
        }
        selectEl.value = cleanDept;
        selectEl.dataset.prevValue = cleanDept;
        inputEl.value = cleanDept;
        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
      };

      const findBestLocalDept = (query) => {
        if (!window.VAYUPAK_MINISTRY_DEPT_MAP) return null;
        const qClean = String(query || '').replace(/\s+/g, '').trim();
        if (qClean.length < 4) return null;
        let best = null;
        let bestScore = 0;
        const bigrams = (s) => {
          const set = new Set();
          for (let i = 0; i < s.length - 1; i++) set.add(s.slice(i, i + 2));
          return set;
        };
        const qBi = bigrams(qClean);
        for (const [ministry, deptSet] of Object.entries(window.VAYUPAK_MINISTRY_DEPT_MAP)) {
          for (const dept of deptSet) {
            const dClean = dept.replace(/\s+/g, '');
            if (dClean.includes(qClean) || qClean.includes(dClean)) {
              return { ministry, dept };
            }
            const dBi = bigrams(dClean);
            let inter = 0;
            qBi.forEach(b => { if (dBi.has(b)) inter++; });
            const dice = (2 * inter) / (qBi.size + dBi.size || 1);
            const contain = inter / (qBi.size || 1);
            const score = Math.max(dice, contain * 0.9);
            if (score > bestScore) {
              bestScore = score;
              best = { ministry, dept };
            }
          }
        }
        return bestScore >= 0.55 ? best : null;
      };

      qBtn.addEventListener('click', async () => {
        const q = String(qInp.value || '').trim();
        if (!q) return qInp.focus();
        const sysMin = window.vayupakGetMinistryForDept ? window.vayupakGetMinistryForDept(q) : 'หน่วยงานอิสระ / อื่นๆ';
        if (sysMin && sysMin !== 'หน่วยงานอิสระ / อื่นๆ') {
          minInpEl.value = sysMin;
          applyDeptToCombobox(q);
          const sysDept = SP_DIVISIONS.has(q) ? `สำนักงานปลัดกระทรวงการคลัง › ${q}` : q;
          qRes.innerHTML = `<strong>กระทรวง:</strong> ${sysMin} &nbsp;|&nbsp; <strong>กรม:</strong> ${sysDept} <span class="text-[10px] text-emerald-700">(จากข้อมูลในระบบ)</span>`;
          qRes.classList.remove('hidden');
          return;
        }
        const fuzzyMatch = findBestLocalDept(q);
        if (fuzzyMatch) {
          minInpEl.value = fuzzyMatch.ministry;
          applyDeptToCombobox(fuzzyMatch.dept);
          const sysDept = SP_DIVISIONS.has(fuzzyMatch.dept) ? `สำนักงานปลัดกระทรวงการคลัง › ${fuzzyMatch.dept}` : fuzzyMatch.dept;
          qRes.innerHTML = `<strong>กระทรวง:</strong> ${fuzzyMatch.ministry} &nbsp;|&nbsp; <strong>กรม:</strong> ${sysDept} <span class="text-[10px] text-emerald-700">(จากข้อมูลในระบบ)</span>`;
          qRes.classList.remove('hidden');
          return;
        }
        const orig = qBtn.textContent;
        qBtn.disabled = true;
        qBtn.textContent = 'กำลังค้น...';
        try {
          const res = await fetch(`${API_BASE_URL}/ai/resolve-ministry`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ query: q })
          });
          const json = await res.json().catch(() => ({}));
          const minName = String(json?.data?.ministry || '').trim();
          const deptName = String(json?.data?.department || '').trim();
          if (minName) {
            minInpEl.value = minName;
            if (deptName) applyDeptToCombobox(deptName);
            qRes.innerHTML = `<strong>กระทรวง:</strong> ${minName}${deptName ? ` &nbsp;|&nbsp; <strong>กรม:</strong> ${deptName}` : ''}`;
            qRes.classList.remove('hidden');
          } else {
            qRes.textContent = 'ไม่พบข้อมูลสังกัดจาก AI';
            qRes.classList.remove('hidden');
          }
        } catch (_) {
          qRes.textContent = 'เชื่อมต่อ AI ไม่สำเร็จ';
          qRes.classList.remove('hidden');
        } finally {
          qBtn.disabled = false;
          qBtn.textContent = orig;
        }
      });
    }
    const listEl = wrapper.querySelector('.vayupak-dept-list');

    const MINISTRY_DEPT_MAP = {
      'กระทรวงการคลัง': new Set([
        'กระทรวงการคลัง', 'สำนักงานปลัดกระทรวงการคลัง', 'สำนักงานรัฐมนตรี',
        'กรมธนารักษ์', 'กรมบัญชีกลาง', 'กรมบัญชีกลาง กระทรวงการคลัง',
        'กรมศุลกากร', 'กรมสรรพสามิต', 'กรมสรรพากร',
        'สำนักงานคณะกรรมการนโยบายรัฐวิสาหกิจ', 'สำนักงานบริหารหนี้สาธารณะ', 'สำนักงานเศรษฐกิจการคลัง',
        'กลุ่มกฎหมาย', 'กลุ่มตรวจสอบภายใน', 'กลุ่มพัฒนาระบบบริหาร', 'กลุ่มสารนิเทศการคลัง',
        'ศูนย์ปฏิบัติการต่อต้านการทุจริต', 'ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร',
        'สำนักตรวจสอบและประเมินผล', 'สำนักนโยบายและยุทธศาสตร์', 'สำนักบริหารกลาง',
        'สำนักบริหารทรัพยากรบุคคล', 'ส่วนตรวจสอบภายในระดับกระทรวง',
        'กลุ่มพัฒนาบุคคล สป. กค.', 'สตก.', 'กองทุนเงินให้กู้ยืมเพื่อการศึกษา (กยศ.)',
        'ธนาคารกรุงไทย', 'ธนาคารออมสิน', 'ธนาคารเพื่อการเกษตรและสหกรณ์การเกษตร', 'ธนาคารอาคารสงเคราะห์',
        'ธนาคารเพื่อการส่งออกและนำเข้า', 'ธนาคารพัฒนาวิสาหกิจขนาดกลางและขนาดย่อมแห่งประเทศไทย',
        'ธนาคารอิสลามแห่งประเทศไทย', 'บรรษัทประกันสินเชื่ออุตสาหกรรมขนาดย่อม (บสย.)',
        'สำนักงานสลากกินแบ่งรัฐบาล', 'บริษัท ธนารักษ์พัฒนาสินทรัพย์ จำกัด',
        'องค์การสุรา', 'การยาสูบแห่งประเทศไทย', 'โรงงานไพ่',
        'ธนาคารแห่งประเทศไทย', 'สำนักงานคณะกรรมการกำกับหลักทรัพย์และตลาดหลักทรัพย์',
        'สำนักงานคณะกรรมการกำกับและส่งเสริมการประกอบธุรกิจประกันภัย',
        'สถาบันคุ้มครองเงินฝาก', 'มูลนิธิสถาบันวิจัยนโยบายเศรษฐกิจการคลัง',
        'กองทุนบำเหน็จบำนาญข้าราชการ', 'สำนักงานความร่วมมือพัฒนาเศรษฐกิจกับประเทศเพื่อนบ้าน (องค์การมหาชน)',
        'กองทุนการออมแห่งชาติ'
      ]),
      'สำนักนายกรัฐมนตรี': new Set([
        'สำนักนายกรัฐมนตรี', 'สำนักงานปลัดสำนักนายกรัฐมนตรี', 'สำนักเลขาธิการนายกรัฐมนตรี',
        'สำนักเลขาธิการคณะรัฐมนตรี', 'สำนักงานเลขาธิการคณะรัฐมนตรี', 'สำนักงบประมาณ',
        'สำนักงานสภาความมั่นคงแห่งชาติ', 'สำนักงานคณะกรรมการกฤษฎีกา',
        'สำนักงาน ก.พ', 'สำนักงาน ก.พ.', 'สำนักงาน ก.พ.ร.',
        'สำนักงานสภาพัฒนาการเศรษฐกิจและสังคมแห่งชาติ', 'สำนักงานคณะกรรมการส่งเสริมการลงทุน',
        'สำนักงานทรัพยากรน้ำแห่งชาติ', 'สำนักงานขับเคลื่อนการปฏิรูปประเทศ ยุทธศาสตร์ชาติ และการสร้างความสามัคคีปรองดอง',
        'กรมประชาสัมพันธ์', 'กรมสรรพาวุธทหารบก', 'สำนักงานคณะกรรมการคุ้มครองผู้บริโภค', 'คสช(คตร)'
      ]),
      'กระทรวงกลาโหม': new Set([
        'กระทรวงกลาโหม', 'สำนักงานรัฐมนตรี กระทรวงกลาโหม', 'สำนักงานปลัดกระทรวงกลาโหม',
        'กรมราชองครักษ์', 'กองทัพไทย', 'กองบัญชาการกองทัพไทย',
        'กองทัพบก', 'กองทัพเรือ', 'กองทัพอากาศ', 'สถาบันเทคโนโลยีป้องกันประเทศ'
      ]),
      'กระทรวงการต่างประเทศ': new Set([
        'กระทรวงการต่างประเทศ', 'สำนักงานรัฐมนตรี กระทรวงการต่างประเทศ', 'สำนักงานปลัดกระทรวงการต่างประเทศ',
        'กรมการกงสุล', 'กรมพิธีการทูต', 'กรมยุโรป', 'กรมเศรษฐกิจระหว่างประเทศ',
        'กรมสนธิสัญญาและกฎหมาย', 'กรมสารนิเทศ', 'กรมองค์การระหว่างประเทศ',
        'กรมเอเชียตะวันออก', 'กรมเอเชียใต้ ตะวันออกกลางและแอฟริกา',
        'กรมอเมริกาและแปซิฟิกใต้', 'กรมอาเซียน', 'กรมความร่วมมือระหว่างประเทศ'
      ]),
      'กระทรวงการท่องเที่ยวและกีฬา': new Set([
        'กระทรวงการท่องเที่ยวและกีฬา', 'สำนักงานรัฐมนตรี กระทรวงการท่องเที่ยวและกีฬา',
        'สำนักงานปลัดกระทรวงการท่องเที่ยวและกีฬา', 'กรมพลศึกษา', 'กรมการท่องเที่ยว'
      ]),
      'กระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์': new Set([
        'กระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์', 'สำนักงานรัฐมนตรี กระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์',
        'สำนักงานปลัดกระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์',
        'กรมกิจการเด็กและเยาวชน', 'กรมกิจการผู้สูงอายุ', 'กรมกิจการสตรีและสถาบันครอบครัว',
        'กรมพัฒนาสังคมและสวัสดิการ', 'กรมส่งเสริมและพัฒนาคุณภาพชีวิตคนพิการ'
      ]),
      'กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม': new Set([
        'กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม',
        'สำนักงานรัฐมนตรี กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม',
        'สำนักงานปลัดกระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม',
        'กรมวิทยาศาสตร์บริการ', 'สำนักงานการวิจัยแห่งชาติ', 'สำนักงานปรมาณูเพื่อสันติ',
        'สำนักงานสภานโยบายการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรมแห่งชาติ'
      ]),
      'กระทรวงเกษตรและสหกรณ์': new Set([
        'กระทรวงเกษตรและสหกรณ์', 'สำนักงานรัฐมนตรี กระทรวงเกษตรและสหกรณ์',
        'สำนักงานปลัดกระทรวงเกษตรและสหกรณ์', 'กรมชลประทาน', 'กรมตรวจบัญชีสหกรณ์',
        'กรมประมง', 'กรมปศุสัตว์', 'กรมพัฒนาที่ดิน', 'กรมวิชาการเกษตร',
        'กรมส่งเสริมการเกษตร', 'กรมส่งเสริมสหกรณ์', 'กรมหม่อนไหม', 'กรมการข้าว',
        'กรมฝนหลวงและการบินเกษตร', 'สำนักงานการปฏิรูปที่ดินเพื่อเกษตรกรรม',
        'สำนักงานมาตรฐานสินค้าเกษตรและอาหารแห่งชาติ', 'สำนักงานเศรษฐกิจการเกษตร'
      ]),
      'กระทรวงคมนาคม': new Set([
        'กระทรวงคมนาคม', 'สำนักงานรัฐมนตรี กระทรวงคมนาคม', 'สำนักงานปลัดกระทรวงคมนาคม',
        'กรมเจ้าท่า', 'กรมการขนส่งทางบก', 'กรมท่าอากาศยาน',
        'กรมทางหลวง', 'กรมทางหลวงชนบท', 'กรมการขนส่งทางราง',
        'สำนักงานนโยบายและแผนการขนส่งและจราจร'
      ]),
      'กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม': new Set([
        'กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม', 'สำนักงานรัฐมนตรี กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม',
        'สำนักงานปลัดกระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม',
        'กรมอุตุนิยมวิทยา', 'สำนักงานสถิติแห่งชาติ', 'สำนักงานคณะกรรมการดิจิทัลเพื่อเศรษฐกิจและสังคมแห่งชาติ'
      ]),
      'กระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม': new Set([
        'กระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม', 'สำนักงานรัฐมนตรี กระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม',
        'สำนักงานปลัดกระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม',
        'กรมควบคุมมลพิษ', 'กรมทรัพยากรทางทะเลและชายฝั่ง', 'กรมทรัพยากรธรณี',
        'กรมทรัพยากรน้ำ', 'กรมทรัพยากรน้ำบาดาล', 'กรมป่าไม้',
        'กรมอุทยานแห่งชาติ สัตว์ป่า และพันธุ์พืช', 'กรมการเปลี่ยนแปลงสภาพภูมิอากาศและสิ่งแวดล้อม',
        'สำนักงานนโยบายและแผนทรัพยากรธรรมชาติและสิ่งแวดล้อม'
      ]),
      'กระทรวงพลังงาน': new Set([
        'กระทรวงพลังงาน', 'สำนักงานรัฐมนตรี กระทรวงพลังงาน', 'สำนักงานปลัดกระทรวงพลังงาน',
        'กรมเชื้อเพลิงธรรมชาติ', 'กรมธุรกิจพลังงาน', 'กรมพัฒนาพลังงานทดแทนและอนุรักษ์พลังงาน',
        'สำนักงานนโยบายและแผนพลังงาน'
      ]),
      'กระทรวงพาณิชย์': new Set([
        'กระทรวงพาณิชย์', 'สำนักงานรัฐมนตรี กระทรวงพาณิชย์', 'สำนักงานปลัดกระทรวงพาณิชย์',
        'กรมการค้าต่างประเทศ', 'กรมการค้าภายใน', 'กรมเจรจาการค้าระหว่างประเทศ',
        'กรมทรัพย์สินทางปัญญา', 'กรมพัฒนาธุรกิจการค้า', 'กรมส่งเสริมการค้าระหว่างประเทศ',
        'สำนักงานนโยบายและยุทธศาสตร์การค้า'
      ]),
      'กระทรวงมหาดไทย': new Set([
        'กระทรวงมหาดไทย', 'สำนักงานรัฐมนตรี กระทรวงมหาดไทย', 'สำนักงานปลัดกระทรวงมหาดไทย',
        'กรมการปกครอง', 'กรมการพัฒนาชุมชน', 'กรมที่ดิน',
        'กรมป้องกันและบรรเทาสาธารณภัย', 'กรมโยธาธิการและผังเมือง', 'กรมส่งเสริมการปกครองท้องถิ่น'
      ]),
      'กระทรวงยุติธรรม': new Set([
        'กระทรวงยุติธรรม', 'สำนักงานรัฐมนตรี กระทรวงยุติธรรม', 'สำนักงานปลัดกระทรวงยุติธรรม',
        'กรมคุมประพฤติ', 'กรมคุ้มครองสิทธิและเสรีภาพ', 'กรมบังคับคดี',
        'กรมพินิจและคุ้มครองเด็กและเยาวชน', 'กรมราชทัณฑ์', 'กรมสอบสวนคดีพิเศษ',
        'สำนักงานกิจการยุติธรรม', 'สถาบันนิติวิทยาศาสตร์', 'สำนักงานคณะกรรมการป้องกันและปราบปรามยาเสพติด'
      ]),
      'กระทรวงแรงงาน': new Set([
        'กระทรวงแรงงาน', 'สำนักงานรัฐมนตรี กระทรวงแรงงาน', 'สำนักงานปลัดกระทรวงแรงงาน',
        'กรมการจัดหางาน', 'กรมพัฒนาฝีมือแรงงาน', 'กรมสวัสดิการและคุ้มครองแรงงาน',
        'สำนักงานประกันสังคม'
      ]),
      'กระทรวงวัฒนธรรม': new Set([
        'กระทรวงวัฒนธรรม', 'สำนักงานรัฐมนตรี กระทรวงวัฒนธรรม', 'สำนักงานปลัดกระทรวงวัฒนธรรม',
        'กรมการศาสนา', 'กรมศิลปากร', 'กรมส่งเสริมวัฒนธรรม',
        'สำนักงานศิลปวัฒนธรรมร่วมสมัย'
      ]),
      'กระทรวงศึกษาธิการ': new Set([
        'กระทรวงศึกษาธิการ', 'สำนักงานรัฐมนตรี กระทรวงศึกษาธิการ', 'สำนักงานปลัดกระทรวงศึกษาธิการ',
        'สำนักงานเลขาธิการสภาการศึกษา', 'สำนักงานคณะกรรมการการศึกษาขั้นพื้นฐาน',
        'สำนักงานคณะกรรมการการอาชีวศึกษา', 'กรมส่งเสริมการเรียนรู้'
      ]),
      'กระทรวงสาธารณสุข': new Set([
        'กระทรวงสาธารณสุข', 'สำนักงานรัฐมนตรี กระทรวงสาธารณสุข', 'สำนักงานปลัดกระทรวงสาธารณสุข',
        'กรมการแพทย์', 'กรมควบคุมโรค', 'กรมการแพทย์แผนไทยและการแพทย์ทางเลือก',
        'กรมวิทยาศาสตร์การแพทย์', 'กรมสนับสนุนบริการสุขภาพ', 'กรมสุขภาพจิต',
        'กรมอนามัย', 'สำนักงานคณะกรรมการอาหารและยา'
      ]),
      'กระทรวงอุตสาหกรรม': new Set([
        'กระทรวงอุตสาหกรรม', 'สำนักงานรัฐมนตรี กระทรวงอุตสาหกรรม', 'สำนักงานปลัดกระทรวงอุตสาหกรรม',
        'กรมโรงงานอุตสาหกรรม', 'กรมส่งเสริมอุตสาหกรรม', 'กรมอุตสาหกรรมพื้นฐานและการเหมืองแร่',
        'สำนักงานคณะกรรมการอ้อยและน้ำตาลทราย', 'สำนักงานมาตรฐานผลิตภัณฑ์อุตสาหกรรม',
        'สำนักงานเศรษฐกิจอุตสาหกรรม'
      ]),
      'หน่วยงานอิสระ / อื่นๆ': new Set([
        'สำนักงาน ป.ป.ช.', 'สำนักงานผู้ตรวจการแผ่นดิน', 'สำนักงานคณะกรรมการการเลือกตั้ง',
        'สำนักงานคณะกรรมการสิทธิมนุษยชนแห่งชาติ', 'สำนักงานการตรวจเงินแผ่นดิน',
        'ศาลรัฐธรรมนูญ', 'ศาลยุติธรรม', 'ศาลปกครอง', 'สำนักงานอัยการสูงสุด',
        'สำนักงานเลขาธิการวุฒิสภา', 'สำนักงานเลขาธิการสภาผู้แทนราษฎร',
        'สถาบันพระปกเกล้า', 'สภากาชาดไทย', 'สำนักงานพระพุทธศาสนาแห่งชาติ',
        'สำนักงานราชบัณฑิตยสภา', 'สำนักงาน กสทช.'
      ])
    };

    window.VAYUPAK_MINISTRY_DEPT_MAP = MINISTRY_DEPT_MAP;
    window.vayupakGetMinistryForDept = function (deptName) {
      const name = String(deptName || '').trim();
      if (!name) return 'หน่วยงานอิสระ / อื่นๆ';
      for (const [ministry, set] of Object.entries(MINISTRY_DEPT_MAP)) {
        if (set.has(name)) return ministry;
      }
      for (const ministry of Object.keys(MINISTRY_DEPT_MAP)) {
        const kw = ministry.replace(/^กระทรวง/, '').trim();
        if (name.includes(ministry) || (kw && name.includes(kw))) return ministry;
      }
      return 'หน่วยงานอิสระ / อื่นๆ';
    };

    const getOptions = () => {
      const allOpts = Array.from(selectEl.options)
        .filter(o => o.value && o.value !== '__ADD_NEW_DEPT__')
        .map(o => ({ value: o.value, label: (o.textContent || o.value).trim() }));
      const selectedMin = (document.getElementById('form-full-ministry')?.value || '').trim();
      if (!selectedMin) return allOpts;
      if (selectedMin === 'หน่วยงานอิสระ / อื่นๆ') {
        const mappedSet = MINISTRY_DEPT_MAP[selectedMin];
        const independentOpts = allOpts.filter(o =>
          mappedSet.has(o.value) || window.vayupakGetMinistryForDept(o.value) === 'หน่วยงานอิสระ / อื่นๆ'
        );
        const existingVals = new Set(independentOpts.map(o => o.value));
        mappedSet.forEach(name => {
          if (!existingVals.has(name)) {
            independentOpts.push({ value: name, label: name });
          }
        });
        return independentOpts;
      }
      const mappedSet = MINISTRY_DEPT_MAP[selectedMin];
      if (mappedSet) {
        const matched = allOpts.filter(o => mappedSet.has(o.value));
        const existingVals = new Set(matched.map(o => o.value));
        mappedSet.forEach(name => {
          if (!existingVals.has(name)) {
            matched.push({ value: name, label: name });
          }
        });
        return matched.length > 0 ? matched : allOpts;
      }
      const keyword = selectedMin.replace(/^กระทรวง/, '').trim();
      const byKeyword = allOpts.filter(o => o.value.includes(selectedMin) || (keyword && o.value.includes(keyword)));
      return byKeyword.length > 0 ? byKeyword : allOpts;
    };

    const syncFromSelect = () => {
      const val = selectEl.value;
      if (val && val !== '__ADD_NEW_DEPT__') {
        const opt = Array.from(selectEl.options).find(o => o.value === val);
        inputEl.value = opt ? (opt.textContent || opt.value).trim() : val;
      } else {
        inputEl.value = '';
      }
    };

    const addNewDepartment = async (rawName) => {
      const name = String(rawName || '').trim();
      if (!name) return;
      inputEl.disabled = true;
      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${API_BASE_URL}/departments`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`
          },
          body: JSON.stringify({ name, publish: true })
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok || !json.success) {
          throw new Error(json.message || 'ไม่สามารถเพิ่มหน่วยงานได้');
        }
        const savedName = (json.data && json.data.name) ? String(json.data.name).trim() : name;
        const alreadyExisted = Boolean(json.existed || (json.data && json.data.existed));

        if (typeof window.loadStructureData === 'function') await window.loadStructureData();
        if (typeof window.loadSuperStructure === 'function') await window.loadSuperStructure();

        const normSaved = normalizeDeptKey(savedName);
        const existingOpt = Array.from(selectEl.options).find(
          o => o.value !== '__ADD_NEW_DEPT__' && (o.value === savedName || normalizeDeptKey(o.value) === normSaved)
        );
        if (existingOpt) {
          selectEl.value = existingOpt.value;
        } else {
          const opt = document.createElement('option');
          opt.value = savedName;
          opt.textContent = savedName;
          selectEl.appendChild(opt);
          selectEl.value = savedName;
        }
        selectEl.dataset.prevValue = selectEl.value;
        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
        syncFromSelect();
        listEl.classList.add('hidden');

        if (typeof window.showToast === 'function') {
          window.showToast(
            alreadyExisted
              ? `พบหน่วยงาน "${savedName}" มีอยู่ในระบบแล้ว จึงเลือกใช้หน่วยงานเดิมแทน`
              : `เพิ่มหน่วยงาน "${savedName}" และบันทึกลงโครงสร้างสำนักเรียบร้อยแล้ว`,
            'success'
          );
        }
      } catch (err) {
        if (typeof window.showToast === 'function') {
          window.showToast(err.message || 'ไม่สามารถเพิ่มหน่วยงานได้', 'error');
        }
      } finally {
        inputEl.disabled = false;
      }
    };

    const renderList = (filterText = '') => {
      const trimmed = String(filterText || '').trim();
      const q = trimmed.toLowerCase();
      const opts = getOptions();
      const optValues = opts.map(o => o.value);
      const aliasMatched = trimmed && typeof findMatchedDepartmentName === 'function'
        ? findMatchedDepartmentName(trimmed, optValues)
        : null;

      const filtered = q
        ? opts.filter(o =>
          o.label.toLowerCase().includes(q) ||
          o.value.toLowerCase().includes(q) ||
          (aliasMatched && o.value === aliasMatched)
        )
        : opts;

      listEl.innerHTML = '';
      filtered.forEach((o) => {
        const item = document.createElement('button');
        item.type = 'button';
        item.className = `w-full text-left px-3 py-2 hover:bg-sky-50 hover:text-sky-800 transition flex items-center justify-between ${selectEl.value === o.value ? 'bg-sky-50/80 text-sky-700 font-semibold' : 'text-slate-700'}`;
        item.textContent = o.label;
        item.onmousedown = (e) => {
          e.preventDefault();
          if (!Array.from(selectEl.options).some(opt => opt.value === o.value)) {
            const newOpt = document.createElement('option');
            newOpt.value = o.value;
            newOpt.textContent = o.label || o.value;
            selectEl.appendChild(newOpt);
          }
          selectEl.value = o.value;
          selectEl.dataset.prevValue = o.value;
          selectEl.dispatchEvent(new Event('change', { bubbles: true }));
          syncFromSelect();
          listEl.classList.add('hidden');
        };
        listEl.appendChild(item);
      });

      const hasExact = opts.some(o => o.value.toLowerCase() === q || o.label.toLowerCase() === q);
      if (trimmed && aliasMatched && !hasExact) {
        const matchBtn = document.createElement('button');
        matchBtn.type = 'button';
        matchBtn.className = 'w-full text-left px-3 py-2 bg-amber-50 hover:bg-amber-100 text-amber-900 font-semibold border-t border-amber-200 flex items-center gap-1.5 transition';
        matchBtn.innerHTML = `<i class="fa-solid fa-circle-info text-amber-600 text-[11px]"></i><span>ตรงกับหน่วยงานที่มีอยู่แล้ว: "${aliasMatched.replace(/</g, '&lt;')}" (คลิกเพื่อเลือก)</span>`;
        matchBtn.onmousedown = (e) => {
          e.preventDefault();
          selectEl.value = aliasMatched;
          selectEl.dataset.prevValue = aliasMatched;
          selectEl.dispatchEvent(new Event('change', { bubbles: true }));
          syncFromSelect();
          listEl.classList.add('hidden');
        };
        listEl.appendChild(matchBtn);
      } else if (trimmed && !hasExact && !aliasMatched) {
        const addBtn = document.createElement('button');
        addBtn.type = 'button';
        addBtn.className = 'w-full text-left px-3 py-2 bg-sky-50 hover:bg-sky-100 text-sky-700 font-semibold border-t border-sky-100 flex items-center gap-1.5 transition';
        addBtn.innerHTML = `<i class="fa-solid fa-plus text-[10px]"></i><span>เพิ่มหน่วยงานใหม่: "${trimmed.replace(/</g, '&lt;')}"</span>`;
        addBtn.onmousedown = (e) => {
          e.preventDefault();
          addNewDepartment(trimmed);
        };
        listEl.appendChild(addBtn);
      } else if (filtered.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'px-3 py-2 text-slate-400 text-center';
        empty.textContent = 'ไม่พบหน่วยงานที่ค้นหา';
        listEl.appendChild(empty);
      }
      listEl.classList.remove('hidden');
    };

    inputEl.addEventListener('focus', () => {
      inputEl.select();
      renderList('');
    });
    let aiResolveTimer = null;
    let lastAiQuery = '';
    const triggerAiMinistryLookup = (rawQuery) => {
      const q = String(rawQuery || '').trim();
      if (q.length < 4 || q === lastAiQuery) return;
      if (window.vayupakGetMinistryForDept && window.vayupakGetMinistryForDept(q) !== 'หน่วยงานอิสระ / อื่นๆ') return;
      clearTimeout(aiResolveTimer);
      aiResolveTimer = setTimeout(async () => {
        lastAiQuery = q;
        try {
          const res = await fetch(`${API_BASE_URL}/ai/resolve-ministry`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ query: q })
          });
          const json = await res.json().catch(() => ({}));
          const minName = String(json?.data?.ministry || '').trim();
          const minInp = document.getElementById('form-full-ministry');
          if (minName && minInp && !minInp.value.trim()) {
            minInp.value = minName;
            if (typeof showToast === 'function') {
              showToast(`AI แนะนำสังกัด: ${minName}`, 'info');
            }
          }
        } catch (_) { }
      }, 700);
    };

    inputEl.addEventListener('input', () => {
      renderList(inputEl.value);
      triggerAiMinistryLookup(inputEl.value);
    });
    inputEl.addEventListener('blur', () => {
      setTimeout(() => {
        listEl.classList.add('hidden');
        syncFromSelect();
      }, 150);
    });
    inputEl.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        listEl.classList.add('hidden');
        syncFromSelect();
        inputEl.blur();
      }
    });
    toggleBtn.addEventListener('mousedown', (e) => {
      e.preventDefault();
      if (listEl.classList.contains('hidden')) {
        inputEl.focus();
        renderList('');
      } else {
        listEl.classList.add('hidden');
      }
    });
    if (addBtnInline) {
      let inlineAddBox = null;
      addBtnInline.addEventListener('mousedown', (e) => {
        e.preventDefault();
        listEl.classList.add('hidden');
        if (!inlineAddBox) {
          inlineAddBox = document.createElement('div');
          inlineAddBox.className = 'mt-1.5 p-2 rounded-xl bg-emerald-50 border border-emerald-300 flex items-center gap-1.5';
          inlineAddBox.innerHTML = `
            <input type="text" placeholder="พิมพ์ชื่อหน่วยงานใหม่..." class="vayupak-inline-dept-new flex-1 min-w-0 px-2.5 py-1.5 bg-white border border-emerald-300 rounded-lg text-xs text-slate-800 focus:outline-none focus:border-emerald-500">
            <button type="button" class="vayupak-inline-dept-save px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold shrink-0 transition">บันทึก</button>
            <button type="button" class="vayupak-inline-dept-cancel px-2 py-1.5 rounded-lg text-slate-500 hover:text-slate-700 text-xs shrink-0"><i class="fa-solid fa-xmark"></i></button>
          `;
          wrapper.appendChild(inlineAddBox);
          const newInp = inlineAddBox.querySelector('.vayupak-inline-dept-new');
          const saveBtn = inlineAddBox.querySelector('.vayupak-inline-dept-save');
          const cancelBtn = inlineAddBox.querySelector('.vayupak-inline-dept-cancel');
          const doSave = async () => {
            const v = (newInp.value || '').trim();
            if (!v) { newInp.focus(); return; }
            saveBtn.disabled = true;
            await addNewDepartment(v);
            saveBtn.disabled = false;
            newInp.value = '';
            inlineAddBox.classList.add('hidden');
          };
          saveBtn.onclick = doSave;
          cancelBtn.onclick = () => inlineAddBox.classList.add('hidden');
          newInp.onkeydown = (ev) => {
            if (ev.key === 'Enter') { ev.preventDefault(); doSave(); }
            if (ev.key === 'Escape') inlineAddBox.classList.add('hidden');
          };
        } else {
          inlineAddBox.classList.toggle('hidden');
        }
        if (!inlineAddBox.classList.contains('hidden')) {
          setTimeout(() => inlineAddBox.querySelector('.vayupak-inline-dept-new')?.focus(), 30);
        }
      });
    }

    selectEl.addEventListener('change', syncFromSelect);
    const observer = new MutationObserver(syncFromSelect);
    observer.observe(selectEl, { childList: true, attributes: true, attributeFilter: ['value'] });

    syncFromSelect();
  };

  document.addEventListener('DOMContentLoaded', () => {
    const deptSelect = document.getElementById('form-full-department');
    if (deptSelect && typeof window.vayupakEnhanceDeptSelect === 'function') {
      window.vayupakEnhanceDeptSelect(deptSelect);
    }

    // Enhance #form-full-ministry with the exact same custom combobox dropdown
    const minInput = document.getElementById('form-full-ministry');
    const minDatalist = document.getElementById('ministry-options-list');
    const syncDeptVisibility = () => {
      if (!deptSelect || !deptSelect.parentNode || !minInput) return;
      if (minInput.value.trim()) {
        deptSelect.parentNode.classList.remove('hidden');
      } else {
        deptSelect.parentNode.classList.add('hidden');
      }
    };
    syncDeptVisibility();
    if (minInput && minDatalist && minInput.dataset.vayupakMinReady !== '1') {
      minInput.dataset.vayupakMinReady = '1';
      minInput.removeAttribute('list');
      const relWrap = minInput.parentElement;
      const outerWrap = relWrap?.parentElement;
      if (relWrap && outerWrap) {
        outerWrap.classList.add('relative');
        const listEl = document.createElement('div');
        listEl.className = 'hidden absolute left-0 right-0 top-full mt-1 max-h-56 overflow-y-auto bg-white border border-slate-200 rounded-xl shadow-xl z-[9999] py-1 text-xs';
        outerWrap.appendChild(listEl);

        const renderMinList = (q = '') => {
          const query = String(q || '').trim().toLowerCase();
          const opts = Array.from(minDatalist.options).map(o => o.value).filter(Boolean);
          const filtered = query ? opts.filter(v => v.toLowerCase().includes(query)) : opts;
          listEl.innerHTML = '';
          filtered.forEach(val => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = `w-full text-left px-3 py-2 hover:bg-sky-50 hover:text-sky-800 transition flex items-center justify-between ${minInput.value === val ? 'bg-sky-50/80 text-sky-700 font-semibold' : 'text-slate-700'}`;
            item.textContent = val;
            item.onmousedown = (e) => {
              e.preventDefault();
              if (minInput.value !== val) {
                const deptSel = document.getElementById('form-full-department');
                if (deptSel) {
                  deptSel.value = '';
                  deptSel.dataset.prevValue = '';
                  const deptInp = deptSel.parentNode?.querySelector('.vayupak-dept-input');
                  if (deptInp) deptInp.value = '';
                }
              }
              minInput.value = val;
              listEl.classList.add('hidden');
              syncDeptVisibility();
            };
            listEl.appendChild(item);
          });
          const trimmed = String(q || '').trim();
          const hasExact = opts.some(v => v.toLowerCase() === trimmed.toLowerCase());
          if (trimmed && !hasExact) {
            const addBtn = document.createElement('button');
            addBtn.type = 'button';
            addBtn.className = 'w-full text-left px-3 py-2 bg-sky-50 hover:bg-sky-100 text-sky-700 font-semibold border-t border-sky-100 flex items-center gap-1.5 transition';
            addBtn.innerHTML = `<i class="fa-solid fa-plus text-[10px]"></i><span>เพิ่มกระทรวงใหม่: "${trimmed.replace(/</g, '&lt;')}"</span>`;
            addBtn.onmousedown = (e) => {
              e.preventDefault();
              const opt = document.createElement('option');
              opt.value = trimmed;
              minDatalist.appendChild(opt);
              minInput.value = trimmed;
              listEl.classList.add('hidden');
              if (typeof window.showToast === 'function') window.showToast(`เพิ่มกระทรวง "${trimmed}" แล้ว`, 'success');
            };
            listEl.appendChild(addBtn);
          }
          listEl.classList.remove('hidden');
        };

        minInput.addEventListener('focus', () => renderMinList(''));
        minInput.addEventListener('input', () => {
          const deptSel = document.getElementById('form-full-department');
          if (deptSel) {
            deptSel.value = '';
            deptSel.dataset.prevValue = '';
            const deptInp = deptSel.parentNode?.querySelector('.vayupak-dept-input');
            if (deptInp) deptInp.value = '';
          }
          renderMinList(minInput.value);
          syncDeptVisibility();
        });
        minInput.addEventListener('blur', () => setTimeout(() => listEl.classList.add('hidden'), 150));
        const chevBtn = relWrap.querySelector('button');
        if (chevBtn) {
          chevBtn.onclick = null;
          chevBtn.addEventListener('mousedown', (e) => {
            e.preventDefault();
            if (listEl.classList.contains('hidden')) {
              minInput.focus();
              renderMinList('');
            } else {
              listEl.classList.add('hidden');
            }
          });
        }
        const plusBtn = outerWrap.querySelector('button[title="เพิ่มกระทรวงใหม่"]');
        if (plusBtn) {
          plusBtn.onclick = null;
          let minInlineBox = null;
          plusBtn.addEventListener('mousedown', (e) => {
            e.preventDefault();
            listEl.classList.add('hidden');
            if (!minInlineBox) {
              minInlineBox = document.createElement('div');
              minInlineBox.className = 'mt-1.5 p-2 rounded-xl bg-emerald-50 border border-emerald-300 flex items-center gap-1.5';
              minInlineBox.innerHTML = `
                <input type="text" placeholder="พิมพ์ชื่อกระทรวงใหม่..." class="vayupak-inline-min-new flex-1 min-w-0 px-2.5 py-1.5 bg-white border border-emerald-300 rounded-lg text-xs text-slate-800 focus:outline-none focus:border-emerald-500">
                <button type="button" class="vayupak-inline-min-save px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold shrink-0 transition">บันทึก</button>
                <button type="button" class="vayupak-inline-min-cancel px-2 py-1.5 rounded-lg text-slate-500 hover:text-slate-700 text-xs shrink-0"><i class="fa-solid fa-xmark"></i></button>
              `;
              outerWrap.parentElement?.appendChild(minInlineBox);
              const newInp = minInlineBox.querySelector('.vayupak-inline-min-new');
              const saveBtn = minInlineBox.querySelector('.vayupak-inline-min-save');
              const cancelBtn = minInlineBox.querySelector('.vayupak-inline-min-cancel');
              const doSave = () => {
                const v = (newInp.value || '').trim();
                if (!v) { newInp.focus(); return; }
                if (!Array.from(minDatalist.options).some(o => o.value === v)) {
                  const opt = document.createElement('option');
                  opt.value = v;
                  minDatalist.appendChild(opt);
                }
                minInput.value = v;
                newInp.value = '';
                minInlineBox.classList.add('hidden');
                if (typeof window.showToast === 'function') window.showToast(`เพิ่มกระทรวง "${v}" แล้ว`, 'success');
              };
              saveBtn.onclick = doSave;
              cancelBtn.onclick = () => minInlineBox.classList.add('hidden');
              newInp.onkeydown = (ev) => {
                if (ev.key === 'Enter') { ev.preventDefault(); doSave(); }
                if (ev.key === 'Escape') minInlineBox.classList.add('hidden');
              };
            } else {
              minInlineBox.classList.toggle('hidden');
            }
            if (!minInlineBox.classList.contains('hidden')) {
              setTimeout(() => minInlineBox.querySelector('.vayupak-inline-min-new')?.focus(), 30);
            }
          });
        }
      }
    }
  });

  // =======================================================
  // DEPARTMENT DEDUPLICATION & THAI ABBREVIATION MATCHING
  // =======================================================
  const THAI_DEPT_ALIAS_GROUPS = [
    ['สำนักงานปลัดกระทรวงการคลัง', 'สป.กค.', 'สป. กค.'],
    ['กระทรวงการคลัง', 'กค.', 'กค'],
    ['กองคลัง สำนักงานปลัดกระทรวงการคลัง', 'กองคลัง สป.กค.', 'กองคลัง สป. กค.'],
    ['สำนักบริหารทรัพยากรบุคคล', 'สบร.', 'สบท.', 'สำนักบริหารทรัพยากรบุคคล สำนักงานปลัดกระทรวงการคลัง', 'สำนักบริหารทรัพยากรบุคคล สป.กค.'],
    ['สำนักบริหารกลาง', 'สบค.', 'บริหารกลาง', 'สำนักบริหารกลาง สป.กค.'],
    ['ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร สป.กค.', 'ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร', 'ศูนย์เทคโนโลยีสารสนเทศ', 'ศทส.', 'ศทส. สป.กค.'],
    ['สำนักงานเศรษฐกิจการคลัง', 'สศค.'],
    ['สำนักงานบริหารหนี้สาธารณะ', 'สบน.'],
    ['สำนักงานคณะกรรมการนโยบายรัฐวิสาหกิจ', 'สคร.'],
    ['กรมบัญชีกลาง', 'บก.'],
    ['กรมธนารักษ์', 'ธน.'],
    ['กรมสรรพากร', 'สภ.'],
    ['กรมสรรพสามิต', 'สพ.'],
    ['กรมศุลกากร', 'ศก.'],
    ['สำนักงาน ก.พ.', 'สำนักงาน ก.พ', 'ก.พ.'],
    ['สำนักงาน ก.พ.ร.', 'สำนักงาน ก.พ.ร', 'ก.พ.ร.'],
    ['สำนักงาน ป.ป.ช.', 'สำนักงาน ป.ป.ช', 'ป.ป.ช.', 'สำนักงานคณะกรรมการป้องกันและปราบปรามการทุจริตแห่งชาติ'],
    ['สำนักงานการตรวจเงินแผ่นดิน', 'สตง.', 'สำนักงาน สตง.'],
    ['สำนักเลขาธิการคณะรัฐมนตรี', 'สำนักงานเลขาธิการคณะรัฐมนตรี', 'สลค.'],
    ['สำนักงานปลัดสำนักนายกรัฐมนตรี', 'สปน.'],
    ['สำนักงบประมาณ', 'สงป.'],
    ['สำนักนายกรัฐมนตรี', 'นร.'],
    ['สำนักงานคณะกรรมการคุ้มครองผู้บริโภค', 'สคบ.'],
    ['สำนักงานป้องกันและปราบปรามการฟอกเงิน', 'สำนักงาน ปปง.', 'ปปง.'],
    ['สำนักงานคณะกรรมการการเลือกตั้ง', 'กกต.', 'สำนักงาน กกต.'],
    ['สำนักงาน กสทช.', 'กสทช.'],
    ['กรุงเทพมหานคร', 'กทม.'],
    ['กระทรวงศึกษาธิการ', 'ศธ.'],
    ['กระทรวงสาธารณสุข', 'สธ.'],
    ['กระทรวงมหาดไทย', 'มท.'],
    ['กระทรวงวัฒนธรรม', 'วธ.'],
    ['กระทรวงการพัฒนาสังคมและความมั่นคงของมนุษย์', 'พม.'],
    ['กระทรวงการต่างประเทศ', 'กต.'],
    ['กระทรวงคมนาคม', 'คค.'],
    ['กระทรวงพาณิชย์', 'พณ.'],
    ['กระทรวงเกษตรและสหกรณ์', 'กษ.'],
    ['กระทรวงพลังงาน', 'พน.'],
    ['กระทรวงอุตสาหกรรม', 'อก.'],
    ['กระทรวงยุติธรรม', 'ยธ.'],
    ['กระทรวงแรงงาน', 'รง.'],
    ['กระทรวงทรัพยากรธรรมชาติและสิ่งแวดล้อม', 'ทส.'],
    ['กระทรวงดิจิทัลเพื่อเศรษฐกิจและสังคม', 'ดศ.', 'ดีอี', 'กระทรวงดีอี'],
    ['กระทรวงการอุดมศึกษา วิทยาศาสตร์ วิจัยและนวัตกรรม', 'อว.'],
    ['กระทรวงกลาโหม', 'กห.'],
    ['ส่วนตรวจสอบภายในระดับกระทรวง', 'สตก.', 'สำนักตรวจสอบภายใน']
  ];

  function normalizeDeptKey(str) {
    return String(str || '')
      .normalize('NFC')
      .replace(/[\s.\-_/\\()[\]'"\u200B-\u200D\uFEFF]+/g, '')
      .toLowerCase();
  }

  function expandDeptAbbrKey(str) {
    let s = String(str || '').trim();
    s = s.replace(/สป\.?\s*กค\.?/g, 'สำนักงานปลัดกระทรวงการคลัง');
    s = s.replace(/ศทส\.?/g, 'ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร');
    return normalizeDeptKey(s);
  }

  const DEPT_ALIAS_TO_GROUP = new Map();
  THAI_DEPT_ALIAS_GROUPS.forEach((group, idx) => {
    group.forEach((alias) => {
      const k = normalizeDeptKey(alias);
      if (k) DEPT_ALIAS_TO_GROUP.set(k, idx);
    });
  });

  function findMatchedDepartmentName(rawInput, candidateNames) {
    const clean = String(rawInput || '').trim();
    if (!clean || !Array.isArray(candidateNames) || candidateNames.length === 0) return null;
    const normIn = normalizeDeptKey(clean);
    const expIn = expandDeptAbbrKey(clean);
    const groupIn = DEPT_ALIAS_TO_GROUP.has(normIn)
      ? DEPT_ALIAS_TO_GROUP.get(normIn)
      : (DEPT_ALIAS_TO_GROUP.has(expIn) ? DEPT_ALIAS_TO_GROUP.get(expIn) : undefined);

    for (const cand of candidateNames) {
      const cn = String(cand || '').trim();
      if (!cn) continue;
      if (normalizeDeptKey(cn) === normIn || (expIn && expandDeptAbbrKey(cn) === expIn)) {
        return cn;
      }
    }
    if (groupIn !== undefined) {
      for (const cand of candidateNames) {
        const cn = String(cand || '').trim();
        if (!cn) continue;
        if (DEPT_ALIAS_TO_GROUP.get(normalizeDeptKey(cn)) === groupIn || DEPT_ALIAS_TO_GROUP.get(expandDeptAbbrKey(cn)) === groupIn) {
          return cn;
        }
      }
    }
    return null;
  }

  window.vayupakFindMatchedDepartmentName = findMatchedDepartmentName;

  window.vayupakSyncDeptDropdownFromApi = async function (selectId = 'form-full-department') {
    const selectEl = document.getElementById(selectId);
    if (!selectEl) return;
    try {
      const res = await fetch(`${API_BASE_URL}/departments`, { headers: window.vayupakAuthHeaders() });
      if (!res.ok) return;
      const json = await res.json().catch(() => ({}));
      const apiNames = (json.data || []).map(d => String(d.name || '').trim()).filter(Boolean);
      if (apiNames.length === 0) return;

      const currentVal = selectEl.value && selectEl.value !== '__ADD_NEW_DEPT__' ? selectEl.value : '';
      const seenKeys = new Set();
      const deduped = [];
      apiNames.forEach((n) => {
        const k = normalizeDeptKey(n);
        if (!k || seenKeys.has(k)) return;
        seenKeys.add(k);
        deduped.push(n);
      });

      selectEl.innerHTML = '';
      window.vayupakEnsureAddDeptOption(selectEl);
      deduped.forEach((n) => {
        const opt = document.createElement('option');
        opt.value = n;
        opt.textContent = n;
        selectEl.appendChild(opt);
      });

      const matchedCurrent = currentVal ? findMatchedDepartmentName(currentVal, deduped) : null;
      if (matchedCurrent) {
        selectEl.value = matchedCurrent;
        selectEl.dataset.prevValue = matchedCurrent;
      } else if (deduped.length > 0) {
        const defaultOpt = deduped.find(n => n === 'สำนักงานปลัดกระทรวงการคลัง') || deduped[0];
        selectEl.value = defaultOpt;
        selectEl.dataset.prevValue = defaultOpt;
      }
    } catch (e) { }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      window.vayupakSyncDeptDropdownFromApi('form-full-department');
    });
  } else {
    window.vayupakSyncDeptDropdownFromApi('form-full-department');
  }

  // Quick Add Department Modal (+ ใน Dropdown หน่วยงานเจ้าของเรื่อง -> ตรวจซ้ำ + อักษรย่อ -> บันทึกลง DB และอัปเดตเมนูโครงสร้างสำนักทันที)
  window.vayupakOpenAddDepartmentModal = function (selectId = 'form-full-department') {
    let modal = document.getElementById('vayupak-add-dept-modal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'vayupak-add-dept-modal';
      modal.className = 'hidden fixed inset-0 z-[9999] overflow-y-auto';
      modal.innerHTML = `
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" data-vayupak-add-dept-cancel></div>
        <div class="relative z-10 flex min-h-full items-center justify-center p-4 pointer-events-none">
          <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-100 p-6 space-y-4 pointer-events-auto">
            <div class="flex items-center gap-3">
              <div class="w-11 h-11 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-lg flex-shrink-0 shadow-inner">
                <i class="fa-solid fa-building"></i>
              </div>
              <div>
                <h3 class="text-base font-bold text-slate-900 font-doc">เพิ่มหน่วยงานเจ้าของเรื่องใหม่</h3>
                <p class="text-[11px] text-slate-500">ตรวจสอบชื่อซ้ำและอักษรย่ออัตโนมัติ ไม่สร้างรายการซ้ำซ้อน</p>
              </div>
            </div>
            <div>
              <label for="vayupak-add-dept-input" class="block text-xs font-semibold text-slate-700 mb-1.5">ชื่อหน่วยงาน / สำนัก / กอง <span class="text-rose-500">*</span></label>
              <input type="text" id="vayupak-add-dept-input" placeholder="เช่น กรมธนารักษ์, สำนักบริหารกลาง..." class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 text-xs sm:text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
              <div id="vayupak-add-dept-match" class="hidden mt-2 p-2.5 rounded-xl bg-amber-50 border border-amber-300 text-[11.5px] text-amber-950 flex items-start gap-2">
                <i class="fa-solid fa-circle-info text-amber-600 mt-0.5 flex-shrink-0"></i>
                <div id="vayupak-add-dept-match-text"></div>
              </div>
              <p id="vayupak-add-dept-error" class="hidden text-[11px] text-rose-600 font-medium mt-1.5"></p>
            </div>
            <div class="flex items-center justify-end gap-2.5 pt-2">
              <button type="button" data-vayupak-add-dept-cancel class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-medium transition">
                ยกเลิก
              </button>
              <button type="button" id="vayupak-add-dept-submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold shadow-md transition flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i>
                <span id="vayupak-add-dept-submit-label">เพิ่มและเลือกใช้งาน</span>
              </button>
            </div>
          </div>
        </div>
      `;
      document.body.appendChild(modal);
    }

    const inputEl = document.getElementById('vayupak-add-dept-input');
    const errEl = document.getElementById('vayupak-add-dept-error');
    const matchBox = document.getElementById('vayupak-add-dept-match');
    const matchText = document.getElementById('vayupak-add-dept-match-text');
    const submitBtn = document.getElementById('vayupak-add-dept-submit');
    const submitLabel = document.getElementById('vayupak-add-dept-submit-label');
    const cancelEls = modal.querySelectorAll('[data-vayupak-add-dept-cancel]');

    if (inputEl) inputEl.value = '';
    if (errEl) { errEl.textContent = ''; errEl.classList.add('hidden'); }
    if (matchBox) matchBox.classList.add('hidden');
    if (submitBtn) submitBtn.disabled = false;
    if (submitLabel) submitLabel.textContent = 'เพิ่มและเลือกใช้งาน';

    // โหลดรายชื่อหน่วยงานทั้งหมดจาก DB เพื่อตรวจซ้ำ/อักษรย่อแบบเรียลไทม์ขณะพิมพ์
    let knownDeptNames = Array.from(document.getElementById(selectId)?.options || [])
      .map(o => o.value)
      .filter(v => v && v !== '__ADD_NEW_DEPT__');

    fetch(`${API_BASE_URL}/departments?all=true`, { headers: window.vayupakAuthHeaders() })
      .then(r => (r.ok ? r.json() : null))
      .then(json => {
        if (json && Array.isArray(json.data)) {
          knownDeptNames = json.data.map(d => String(d.name || '').trim()).filter(Boolean);
          checkLiveMatch();
        }
      })
      .catch(() => { });

    const checkLiveMatch = () => {
      const val = (inputEl?.value || '').trim();
      const matched = val ? findMatchedDepartmentName(val, knownDeptNames) : null;
      if (matched && matchBox && matchText) {
        matchText.innerHTML = `พบหน่วยงานที่มีอยู่แล้วในระบบ: <strong>${matched}</strong><br><span class="text-amber-800">กดปุ่มด้านล่างเพื่อเลือกใช้หน่วยงานเดิมโดยไม่สร้างซ้ำ</span>`;
        matchBox.classList.remove('hidden');
        if (submitLabel) submitLabel.textContent = 'ใช้หน่วยงานที่มีอยู่แล้ว';
      } else {
        if (matchBox) matchBox.classList.add('hidden');
        if (submitLabel) submitLabel.textContent = 'เพิ่มและเลือกใช้งาน';
      }
    };

    if (inputEl) inputEl.oninput = checkLiveMatch;

    const closeModal = () => {
      modal.classList.add('hidden');
      document.removeEventListener('keydown', onKeyDown);
    };

    const showErr = (msg) => {
      if (errEl) {
        errEl.textContent = msg;
        errEl.classList.remove('hidden');
      }
    };

    const handleSubmit = async () => {
      const name = (inputEl?.value || '').trim();
      if (!name) {
        showErr('กรุณากรอกชื่อหน่วยงานเจ้าของเรื่อง');
        inputEl?.focus();
        return;
      }
      if (errEl) errEl.classList.add('hidden');
      if (submitBtn) submitBtn.disabled = true;

      try {
        const token = sessionStorage.getItem('vayupak_auth_token');
        const res = await fetch(`${API_BASE_URL}/departments`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`
          },
          body: JSON.stringify({ name, publish: true })
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok || !json.success) {
          throw new Error(json.message || 'ไม่สามารถเพิ่มหน่วยงานได้');
        }
        const savedName = (json.data && json.data.name) ? String(json.data.name).trim() : name;
        const alreadyExisted = Boolean(json.existed || (json.data && json.data.existed));

        if (typeof window.loadStructureData === 'function') {
          await window.loadStructureData();
        }
        if (typeof window.loadSuperStructure === 'function') {
          await window.loadSuperStructure();
        }

        const targetSelect = document.getElementById(selectId);
        if (targetSelect) {
          window.vayupakEnsureAddDeptOption(targetSelect);
          const normSaved = normalizeDeptKey(savedName);
          const existingOpt = Array.from(targetSelect.options).find(
            o => o.value !== '__ADD_NEW_DEPT__' && (o.value === savedName || normalizeDeptKey(o.value) === normSaved)
          );
          if (existingOpt) {
            targetSelect.value = existingOpt.value;
            targetSelect.dataset.prevValue = existingOpt.value;
          } else {
            const opt = document.createElement('option');
            opt.value = savedName;
            opt.textContent = savedName;
            targetSelect.appendChild(opt);
            targetSelect.value = savedName;
            targetSelect.dataset.prevValue = savedName;
          }
        }

        const filterDept = document.getElementById('filter-department');
        if (filterDept) {
          const normSaved = normalizeDeptKey(savedName);
          const existsInFilter = Array.from(filterDept.options).some(o => normalizeDeptKey(o.value) === normSaved);
          if (!existsInFilter) {
            const opt = document.createElement('option');
            opt.value = savedName;
            opt.textContent = savedName;
            filterDept.appendChild(opt);
          }
        }

        closeModal();
        if (typeof window.showToast === 'function') {
          window.showToast(
            alreadyExisted
              ? `พบหน่วยงาน "${savedName}" มีอยู่ในระบบแล้ว จึงเลือกใช้หน่วยงานเดิมแทน`
              : `เพิ่มหน่วยงาน "${savedName}" และบันทึกลงโครงสร้างสำนักเรียบร้อยแล้ว`,
            'success'
          );
        }
      } catch (err) {
        showErr(err.message || 'ไม่สามารถเพิ่มหน่วยงานได้');
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    };

    const onKeyDown = (e) => {
      if (e.key === 'Escape') closeModal();
      if (e.key === 'Enter' && document.activeElement === inputEl) {
        e.preventDefault();
        handleSubmit();
      }
    };

    if (submitBtn) submitBtn.onclick = handleSubmit;
    cancelEls.forEach(el => { el.onclick = closeModal; });
    document.addEventListener('keydown', onKeyDown);
    modal.classList.remove('hidden');
    setTimeout(() => inputEl?.focus(), 50);
  };

  window.vayupakLogout = function () {
    const token = sessionStorage.getItem('vayupak_auth_token');
    if (token) {
      fetch(`${API_BASE_URL}/auth/logout`, {
        method: 'POST',
        headers: { Authorization: `Bearer ${token}` }
      }).catch(() => { });
    }
    redirectToLogin();
  };

  window.vayupakCanEditDoc = function (doc) {
    const user = window.vayupakAuthUser || (() => {
      try { return JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null'); } catch { return null; }
    })();
    if (!user || !doc) return false;
    if (user.role === 'superadmin') return true;
    const creatorId = doc.created_by_id !== undefined ? doc.created_by_id : doc.created_by;
    const isOwnerById = user.legacy_id != null && creatorId != null && Number(creatorId) === Number(user.legacy_id);
    const isOwnerByName = Boolean(
      doc.uploader_name &&
      (((user.name || user.full_name) && String(doc.uploader_name).trim() === String(user.name || user.full_name).trim()) ||
        (user.username && String(doc.uploader_name).trim() === String(user.username).trim()))
    );
    const ownerDept = (doc.uploader_department && String(doc.uploader_department).trim())
      || (!creatorId && doc.department ? String(doc.department).trim() : '');
    const isSameDept = Boolean(user.department && ownerDept && String(user.department).trim() === ownerDept);
    return isOwnerById || isOwnerByName || isSameDept;
  };

  const THAI_MONTHS = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
  function formatThaiDate(val) {
    if (!val) return '-';
    const d = new Date(val);
    if (Number.isNaN(d.getTime())) return '-';
    return `${d.getDate()} ${THAI_MONTHS[d.getMonth()]} ${d.getFullYear() + 543}`;
  }

  function formatBytes(bytes) {
    if (!bytes) return 'PDF';
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  }

  function formatThaiDateShort2(val, fallbackStr = '') {
    if (val) {
      const d = new Date(val);
      if (!Number.isNaN(d.getTime())) {
        return `${d.getDate()} ${THAI_MONTHS[d.getMonth()]} ${String(d.getFullYear() + 543).slice(-2)}`;
      }
    }
    if (fallbackStr && String(fallbackStr).trim()) {
      return String(fallbackStr).trim().replace(/\b25(\d{2})\b/, '$1');
    }
    return '';
  }

  function formatLocalYmd(val) {
    if (!val) return '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(String(val).trim())) return String(val).trim();
    const d = new Date(val);
    if (Number.isNaN(d.getTime())) return '';
    return d.toLocaleDateString('en-CA');
  }

  function formatLocalDateTimeInput(val) {
    if (!val) return '';
    const d = new Date(val);
    if (Number.isNaN(d.getTime())) return '';
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
  }

  function formatThaiDateTime(val) {
    if (!val) return '';
    const d = new Date(val);
    if (Number.isNaN(d.getTime())) return '';
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getDate()} ${THAI_MONTHS[d.getMonth()]} ${d.getFullYear() + 543} ${pad(d.getHours())}:${pad(d.getMinutes())} น.`;
  }

  window.vayupakMapApiDoc = function (doc) {
    const cleanDocNo = (doc.doc_no && doc.doc_no.trim() !== '' && doc.doc_no.trim() !== '-')
      ? doc.doc_no.trim()
      : ((doc.number_new && doc.number_new.trim()) || (doc.number_file && doc.number_file.trim() !== '-' && doc.number_file.trim()) || '-');

    const letterRaw = doc.doc_date || doc.date_file || null;
    const letterDateShort = formatThaiDateShort2(letterRaw, doc.date_th || '');
    const docNoDisplay = (cleanDocNo !== '-' && letterDateShort && !/ลว\.?/.test(cleanDocNo))
      ? `${cleanDocNo} ลว. ${letterDateShort}`
      : (cleanDocNo === '-' && letterDateShort ? `ลว. ${letterDateShort}` : cleanDocNo);

    const uploadDateTh = formatThaiDate(doc.publish_start || doc.created_at);
    const letterDateTh = doc.date_th || (letterRaw ? formatThaiDate(letterRaw) : '');
    const publishStartMs = doc.publish_start ? new Date(doc.publish_start).getTime() : NaN;
    const hasFutureSchedule = Boolean(!Number.isNaN(publishStartMs) && publishStartMs > Date.now());
    const effectiveApproval = doc.approval_status || (doc.is_published !== false ? 'approved' : 'pending');
    const isScheduled = Boolean(hasFutureSchedule && (doc.is_published !== false || effectiveApproval === 'pending'));
    const isLive = Boolean(doc.is_published !== false && effectiveApproval === 'approved' && !hasFutureSchedule);
    return {
      ...doc,
      doc_no: cleanDocNo,
      doc_no_display: docNoDisplay,
      date: formatLocalYmd(letterRaw),
      date_th: letterDateTh,
      upload_date_th: uploadDateTh,
      publish_start: doc.publish_start || null,
      publish_start_local: formatLocalDateTimeInput(doc.publish_start),
      publish_start_th: formatThaiDateTime(doc.publish_start),
      has_future_schedule: hasFutureSchedule,
      is_scheduled: isScheduled,
      is_live: isLive,
      file_name: doc.filename || 'เอกสาร.pdf',
      file_size: formatBytes(doc.size),
      created_by_id: doc.created_by,
      created_by: doc.uploader_name || (doc.created_by ? `ID:${doc.created_by}` : '-'),
      uploader_department: doc.uploader_department || '',
      updated_by: doc.uploader_name || '-',
      updated_at: formatThaiDate(doc.updated_at || doc.created_at),
      note: doc.note || '',
      director_note: doc.director_note || '',
      description: doc.description || doc.text || '',
      is_published: doc.is_published !== false,
      is_pinned: Boolean(doc.is_pinned),
      publish_vayupak: doc.publish_vayupak === true,
      approval_status: effectiveApproval
    };
  };

  window.vayupakFetchDocsFromApi = async function (limit = 100, search = '') {
    const params = new URLSearchParams({ page: 1, limit: String(limit) });
    if (search) params.set('search', search);
    const res = await fetch(`${API_BASE_URL}/documents?${params}`, {
      headers: window.vayupakAuthHeaders()
    });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const json = await res.json();
    return {
      docs: (json.data || []).map(window.vayupakMapApiDoc),
      total: json.pagination?.total_items || (json.data ? json.data.length : 0)
    };
  };

  window.vayupakUpdateDocApi = async function (id, fields) {
    const token = sessionStorage.getItem('vayupak_auth_token');
    const res = await fetch(`${API_BASE_URL}/documents/${id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token}`
      },
      body: JSON.stringify(fields)
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) {
      throw new Error(json.message || `HTTP ${res.status}`);
    }
    return json.data ? window.vayupakMapApiDoc(json.data) : null;
  };

  window.vayupakDeleteDocApi = async function (id) {
    const token = sessionStorage.getItem('vayupak_auth_token');
    const res = await fetch(`${API_BASE_URL}/documents/${id}`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token}` }
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) {
      throw new Error(json.message || `HTTP ${res.status}`);
    }
    return true;
  };

  window.vayupakFetchTrashApi = async function () {
    const token = sessionStorage.getItem('vayupak_auth_token');
    const res = await fetch(`${API_BASE_URL}/documents/trash`, {
      headers: { Authorization: `Bearer ${token}` }
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) {
      throw new Error(json.message || `HTTP ${res.status}`);
    }
    return (json.data || []).map(doc => ({
      ...window.vayupakMapApiDoc(doc),
      deleted_at: formatThaiDate(doc.deleted_at),
      deleted_by: doc.deleted_by_name || (doc.deleted_by ? `ID:${doc.deleted_by}` : 'ผู้ดูแลระบบ')
    }));
  };

  window.vayupakRestoreDocApi = async function (id) {
    const token = sessionStorage.getItem('vayupak_auth_token');
    const res = await fetch(`${API_BASE_URL}/documents/${id}/restore`, {
      method: 'POST',
      headers: { Authorization: `Bearer ${token}` }
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) {
      throw new Error(json.message || `HTTP ${res.status}`);
    }
    return json.data ? window.vayupakMapApiDoc(json.data) : null;
  };

  window.vayupakPermanentDeleteDocApi = async function (id) {
    const token = sessionStorage.getItem('vayupak_auth_token');
    const res = await fetch(`${API_BASE_URL}/documents/${id}/permanent`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token}` }
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.success) {
      throw new Error(json.message || `HTTP ${res.status}`);
    }
    return true;
  };

  window.vayupakAddUserActivityLog = function (action, detail) {
    try {
      const user = window.vayupakAuthUser || JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null');
      const userKey = (user && (user.id || user.username)) ? String(user.id || user.username) : 'guest';
      const actorName = (user && (user.full_name || user.name || user.username)) || 'ผู้ใช้งาน';
      const now = new Date();
      const dateStr = `${now.getDate()} ${THAI_MONTHS[now.getMonth()]} ${now.getFullYear() + 543}`;
      const timeStr = now.toLocaleString('th-TH', { dateStyle: 'medium', timeStyle: 'medium' });
      const entry = {
        id: Date.now(),
        user_id: userKey,
        username: user ? (user.username || '') : '',
        user: actorName,
        action: action || '-',
        detail: detail || '-',
        target: detail || '-',
        timestamp: now.toISOString(),
        date_th: dateStr,
        time: timeStr
      };
      const storageKey = `vayupak_user_logs_${userKey}`;
      let userLogs = [];
      try { userLogs = JSON.parse(localStorage.getItem(storageKey) || '[]'); } catch { userLogs = []; }
      userLogs.unshift(entry);
      if (userLogs.length > 200) userLogs = userLogs.slice(0, 200);
      localStorage.setItem(storageKey, JSON.stringify(userLogs));
    } catch (e) { }
  };

  window.vayupakGetUserActivityLogs = function () {
    try {
      const user = window.vayupakAuthUser || JSON.parse(sessionStorage.getItem('vayupak_auth_user') || 'null');
      const userKey = (user && (user.id || user.username)) ? String(user.id || user.username) : 'guest';
      return JSON.parse(localStorage.getItem(`vayupak_user_logs_${userKey}`) || '[]');
    } catch (e) {
      return [];
    }
  };

  window.vayupakFetchUserActivityLogsApi = async function () {
    const localLogs = window.vayupakGetUserActivityLogs();
    const token = sessionStorage.getItem('vayupak_auth_token');
    if (!token) return localLogs;
    try {
      const res = await fetch(`${API_BASE_URL}/audit/my-logs`, {
        headers: { Authorization: `Bearer ${token}` }
      });
      if (!res.ok) return localLogs;
      const json = await res.json().catch(() => ({}));
      const apiLogs = (json.data || []).map(row => ({
        id: row.id,
        user: row.actor_name || row.username || 'ผู้ใช้งาน',
        action: row.action || '-',
        detail: row.target_name || '-',
        target: row.target_name || '-',
        timestamp: row.created_at,
        date_th: row.created_at ? new Date(row.created_at).toLocaleString('th-TH', { dateStyle: 'medium', timeStyle: 'short' }) : '-'
      }));
      const merged = [...apiLogs, ...localLogs];
      merged.sort((a, b) => new Date(b.timestamp || 0) - new Date(a.timestamp || 0));
      return merged.slice(0, 100);
    } catch (e) {
      return localLogs;
    }
  };

  let lastAuthCheckAt = 0;
  function refreshAuthMe(force = false) {
    const currentToken = sessionStorage.getItem('vayupak_auth_token');
    if (!currentToken) {
      redirectToLogin();
      return;
    }
    const now = Date.now();
    if (!force && now - lastAuthCheckAt < 5000) return;
    lastAuthCheckAt = now;

    fetch(`${API_BASE_URL}/auth/me`, {
      headers: { Authorization: `Bearer ${currentToken}` }
    })
      .then(res => {
        if (!res.ok) throw new Error('unauthorized');
        return res.json();
      })
      .then(data => {
        if (!data.success || !data.user) throw new Error('invalid');
        window.vayupakAuthUser = data.user;
        sessionStorage.setItem('vayupak_auth_user', JSON.stringify(data.user));

        const expectedPortal = ROLE_PORTAL[data.user.role] || 'admin';
        if (portal !== expectedPortal) {
          const targetPage = ROLE_PAGE[data.user.role] || 'admin.php';
          window.location.replace(targetPage);
          return;
        }

        window.dispatchEvent(new CustomEvent('vayupak:auth-ready', { detail: data.user }));
      })
      .catch(() => {
        redirectToLogin();
      });
  }

  // =======================================================
  // SCHEDULED PUBLISH PICKER (24-Hour Thai UI + Quick Presets)
  // =======================================================
  const THAI_WEEKDAYS = ['วันอาทิตย์', 'วันจันทร์', 'วันอังคาร', 'วันพุธ', 'วันพฤหัสบดี', 'วันศุกร์', 'วันเสาร์'];

  function ensurePublishTimeOptions(prefix = 'form-full') {
    const hourEl = document.getElementById(`${prefix}-publish-hour`);
    const minEl = document.getElementById(`${prefix}-publish-minute`);
    if (hourEl && hourEl.options.length === 0) {
      for (let h = 0; h < 24; h++) {
        const val = String(h).padStart(2, '0');
        const opt = document.createElement('option');
        opt.value = val;
        opt.textContent = val;
        hourEl.appendChild(opt);
      }
      hourEl.value = '09';
    }
    if (minEl && minEl.options.length === 0) {
      for (let m = 0; m < 60; m++) {
        const val = String(m).padStart(2, '0');
        const opt = document.createElement('option');
        opt.value = val;
        opt.textContent = val;
        minEl.appendChild(opt);
      }
      minEl.value = '00';
    }
  }

  function formatLocalYmdFromDate(d) {
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
  }

  function formatThaiFullDateTime(d) {
    const pad = (n) => String(n).padStart(2, '0');
    return `${THAI_WEEKDAYS[d.getDay()]}ที่ ${d.getDate()} ${THAI_MONTHS[d.getMonth()]} ${d.getFullYear() + 543} เวลา ${pad(d.getHours())}:${pad(d.getMinutes())} น.`;
  }

  function getPublishCheckboxEls(prefix = 'form-full') {
    const isSuperModal = prefix === 'super-edit-doc';
    return {
      checkbox: document.getElementById(isSuperModal ? 'super-edit-doc-published' : 'form-full-is-published'),
      wrap: document.getElementById(isSuperModal ? 'super-edit-doc-published-wrap' : 'form-full-is-published-wrap'),
      hint: document.getElementById(isSuperModal ? 'super-edit-doc-published-hint' : 'form-full-is-published-hint'),
      reqApproval: isSuperModal ? false : (document.getElementById('form-requires-approval')?.value === 'yes')
    };
  }

  window.vayupakRefreshPublishLockState = function (prefix = 'form-full', preferCheckedWhenUnlocked = null) {
    const panelEl = document.getElementById(`${prefix}-publish-schedule-panel`);
    const isScheduledMode = Boolean(panelEl && !panelEl.classList.contains('hidden'));
    const { checkbox, wrap, hint, reqApproval } = getPublishCheckboxEls(prefix);
    if (!checkbox) return;

    if (isScheduledMode || reqApproval) {
      checkbox.checked = false;
      checkbox.disabled = true;
      if (wrap) {
        wrap.classList.add('opacity-60', 'cursor-not-allowed');
        wrap.classList.remove('cursor-pointer');
      }
      if (hint) {
        if (reqApproval && isScheduledMode) {
          hint.textContent = 'ปิดอยู่ — รอ ผอ.ส่วน อนุมัติ และจะเปิดเผยแพร่อัตโนมัติตามเวลาที่ตั้งไว้';
          hint.className = 'text-[11px] text-amber-700 font-medium';
        } else if (reqApproval) {
          hint.textContent = 'ปิดอยู่ — รอ ผอ.ส่วน พิจารณาอนุมัติก่อนเผยแพร่บนเว็บไซต์';
          hint.className = 'text-[11px] text-amber-700 font-medium';
        } else {
          hint.textContent = 'ปิดอยู่ — จะเปิดเผยแพร่อัตโนมัติเมื่อถึงวัน-เวลาที่กำหนดเท่านั้น';
          hint.className = 'text-[11px] text-indigo-700 font-medium';
        }
      }
    } else {
      checkbox.disabled = false;
      if (typeof preferCheckedWhenUnlocked === 'boolean') {
        checkbox.checked = preferCheckedWhenUnlocked;
      }
      if (wrap) {
        wrap.classList.remove('opacity-60', 'cursor-not-allowed');
        wrap.classList.add('cursor-pointer');
      }
      if (hint) {
        hint.textContent = 'เผยแพร่เอกสารให้ดาวน์โหลดบนเว็บไซต์ทันที';
        hint.className = 'text-[11px] text-slate-400';
      }
    }
  };

  window.vayupakSyncPublishSchedule = function (prefix = 'form-full') {
    ensurePublishTimeOptions(prefix);
    const hiddenEl = document.getElementById(`${prefix}-publish-start`);
    const panelEl = document.getElementById(`${prefix}-publish-schedule-panel`);
    const dateEl = document.getElementById(`${prefix}-publish-date`);
    const hourEl = document.getElementById(`${prefix}-publish-hour`);
    const minEl = document.getElementById(`${prefix}-publish-minute`);
    const summaryEl = document.getElementById(`${prefix}-publish-summary`);
    if (!hiddenEl) return;

    const { reqApproval } = getPublishCheckboxEls(prefix);
    const isScheduledMode = panelEl ? !panelEl.classList.contains('hidden') : Boolean(dateEl && dateEl.value);
    if (!isScheduledMode || !dateEl || !dateEl.value) {
      hiddenEl.value = '';
      if (summaryEl) {
        summaryEl.className = 'flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-[11.5px] text-slate-600';
        summaryEl.innerHTML = '<i class="fa-solid fa-circle-info text-slate-400"></i><span>กรุณาเลือกวันที่และเวลาที่ต้องการให้เอกสารขึ้นหน้าเว็บ</span>';
      }
      window.vayupakRefreshPublishLockState(prefix, null);
      return;
    }

    const hh = (hourEl && hourEl.value) ? hourEl.value : '09';
    const mm = (minEl && minEl.value) ? minEl.value : '00';
    const localStr = `${dateEl.value}T${hh}:${mm}`;
    hiddenEl.value = localStr;

    const dt = new Date(localStr);
    if (summaryEl && !Number.isNaN(dt.getTime())) {
      const isPast = dt.getTime() <= Date.now();
      if (reqApproval) {
        summaryEl.className = 'flex items-center gap-2 px-3 py-2 rounded-lg bg-amber-50 border border-amber-300 text-[11.5px] text-amber-950 font-medium';
        summaryEl.innerHTML = `<i class="fa-solid fa-user-shield text-amber-600"></i><span>จะส่งให้ <strong>ผอ.ส่วน อนุมัติก่อน</strong> และนำขึ้นหน้าเว็บอัตโนมัติ: <strong>${formatThaiFullDateTime(dt)}</strong></span>`;
      } else if (isPast) {
        summaryEl.className = 'flex items-center gap-2 px-3 py-2 rounded-lg bg-amber-50 border border-amber-300 text-[11.5px] text-amber-900 font-medium';
        summaryEl.innerHTML = `<i class="fa-solid fa-triangle-exclamation text-amber-600"></i><span>เวลาที่เลือกผ่านมาแล้ว (${formatThaiFullDateTime(dt)}) — เอกสารจะขึ้นหน้าเว็บทันทีเมื่อบันทึก</span>`;
      } else {
        summaryEl.className = 'flex items-center gap-2 px-3 py-2 rounded-lg bg-indigo-50 border border-indigo-200 text-[11.5px] text-indigo-950 font-medium';
        summaryEl.innerHTML = `<i class="fa-solid fa-calendar-check text-indigo-600"></i><span>สถานะเปิดใช้งานจะปิดไว้ และขึ้นหน้าเว็บอัตโนมัติ: <strong>${formatThaiFullDateTime(dt)}</strong></span>`;
      }
    }
    window.vayupakRefreshPublishLockState(prefix, null);
  };

  window.vayupakSetPublishScheduleMode = function (mode, prefix = 'form-full', preferCheckedWhenNow = true) {
    ensurePublishTimeOptions(prefix);
    const btnNow = document.getElementById(`${prefix}-publish-mode-now`);
    const btnSched = document.getElementById(`${prefix}-publish-mode-schedule`);
    const panelEl = document.getElementById(`${prefix}-publish-schedule-panel`);
    const dateEl = document.getElementById(`${prefix}-publish-date`);
    const hourEl = document.getElementById(`${prefix}-publish-hour`);
    const minEl = document.getElementById(`${prefix}-publish-minute`);
    const hiddenEl = document.getElementById(`${prefix}-publish-start`);

    const activeNowCls = 'flex-1 sm:flex-none px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-emerald-600 text-white shadow-xs';
    const inactiveCls = 'flex-1 sm:flex-none px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900 hover:bg-white/80';
    const activeSchedCls = 'flex-1 sm:flex-none px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-indigo-600 text-white shadow-xs';

    if (mode === 'schedule') {
      if (btnNow) btnNow.className = inactiveCls;
      if (btnSched) btnSched.className = activeSchedCls;
      if (panelEl) panelEl.classList.remove('hidden');
      if (dateEl && !dateEl.value) {
        const nextHour = new Date(Date.now() + 60 * 60 * 1000);
        dateEl.value = formatLocalYmdFromDate(nextHour);
        if (hourEl) hourEl.value = String(nextHour.getHours()).padStart(2, '0');
        if (minEl) minEl.value = '00';
      }
      window.vayupakSyncPublishSchedule(prefix);
    } else {
      if (btnNow) btnNow.className = activeNowCls;
      if (btnSched) btnSched.className = inactiveCls;
      if (panelEl) panelEl.classList.add('hidden');
      if (dateEl) dateEl.value = '';
      if (hiddenEl) hiddenEl.value = '';
      window.vayupakRefreshPublishLockState(prefix, preferCheckedWhenNow);
    }
  };

  window.vayupakApplyPublishPreset = function (presetKey, prefix = 'form-full') {
    ensurePublishTimeOptions(prefix);
    const now = new Date();
    let target = new Date(now);
    if (presetKey === 'plus1h') {
      target = new Date(now.getTime() + 60 * 60 * 1000);
    } else if (presetKey === 'today1200') {
      target.setHours(12, 0, 0, 0);
    } else if (presetKey === 'today1630') {
      target.setHours(16, 30, 0, 0);
    } else if (presetKey === 'tomorrow0830') {
      target.setDate(target.getDate() + 1);
      target.setHours(8, 30, 0, 0);
    } else if (presetKey === 'tomorrow0900') {
      target.setDate(target.getDate() + 1);
      target.setHours(9, 0, 0, 0);
    }
    const pad = (n) => String(n).padStart(2, '0');
    const dateEl = document.getElementById(`${prefix}-publish-date`);
    const hourEl = document.getElementById(`${prefix}-publish-hour`);
    const minEl = document.getElementById(`${prefix}-publish-minute`);
    if (dateEl) dateEl.value = formatLocalYmdFromDate(target);
    if (hourEl) hourEl.value = pad(target.getHours());
    if (minEl) minEl.value = pad(target.getMinutes());
    window.vayupakSetPublishScheduleMode('schedule', prefix);
  };

  window.vayupakLoadPublishSchedule = function (localDateTimeStr, prefix = 'form-full', isPublishedNow = true) {
    ensurePublishTimeOptions(prefix);
    const str = (localDateTimeStr || '').trim();
    const dt = str ? new Date(str) : null;
    const isFuture = Boolean(dt && !Number.isNaN(dt.getTime()) && dt.getTime() > Date.now());
    if (!isFuture) {
      window.vayupakSetPublishScheduleMode('now', prefix, isPublishedNow);
      return;
    }
    const [datePart, timePart] = str.split('T');
    const [hh, mm] = timePart.split(':');
    const dateEl = document.getElementById(`${prefix}-publish-date`);
    const hourEl = document.getElementById(`${prefix}-publish-hour`);
    const minEl = document.getElementById(`${prefix}-publish-minute`);
    if (dateEl) dateEl.value = datePart;
    if (hourEl) hourEl.value = hh.padStart(2, '0');
    if (minEl) minEl.value = mm.padStart(2, '0');
    window.vayupakSetPublishScheduleMode('schedule', prefix);
  };

  window.vayupakSyncVayupakCard = function (inputId = 'form-full-publish-vayupak', cardId = 'scope-card-vayupak', badgeId = 'scope-badge-vayupak') {
    const inputEl = document.getElementById(inputId);
    const cardEl = document.getElementById(cardId);
    const badgeEl = document.getElementById(badgeId);
    const checked = Boolean(inputEl && inputEl.checked);
    if (cardEl) {
      if (checked) {
        cardEl.classList.add('border-emerald-500', 'bg-emerald-50/50');
        cardEl.classList.remove('border-slate-200', 'bg-white');
      } else {
        cardEl.classList.remove('border-emerald-500', 'bg-emerald-50/50');
        cardEl.classList.add('border-slate-200', 'bg-white');
      }
    }
    if (badgeEl) {
      if (checked) {
        badgeEl.className = 'inline-flex items-center gap-1 text-[10px] text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-md font-semibold border border-emerald-300';
        badgeEl.innerHTML = '<i class="fa-solid fa-globe text-[9px]"></i> เผยแพร่บน vayupak.net ด้วย';
      } else {
        badgeEl.className = 'inline-flex items-center gap-1 text-[10px] text-slate-600 bg-slate-100 px-2 py-0.5 rounded-md font-medium border border-slate-200';
        badgeEl.innerHTML = '<i class="fa-solid fa-building text-[9px]"></i> เฉพาะหน้า สป.กค. เท่านั้น';
      }
    }
    if (typeof window.vayupakUpdateCategoryDestinationHint === 'function') {
      window.vayupakUpdateCategoryDestinationHint();
    }
  };

  // =======================================================
  // CATEGORY RESOLVER & CROSS-PORTAL DESTINATION HINT
  // =======================================================
  const VAYUPAK_CIRCULAR_DEST_MAP = {
    'แต่งตั้ง/โยกย้าย': 'ประกาศ/คำสั่ง › แต่งตั้ง/โยกย้าย',
    'เลื่อนตำแหน่ง/เงินเดือน': 'ประกาศ/คำสั่ง › เลื่อนตำแหน่ง/เงินเดือน',
    'คำสั่ง/ประกาศ/หนังสือเวียน': 'ประกาศ/คำสั่ง › คำสั่ง/ประกาศ/หนังสือเวียน',
    'คำสั่งมอบหมายและมอบอำนาจ': 'ประกาศ/คำสั่ง › คำสั่งมอบหมายและมอบอำนาจ',
    'ประกาศ/คำสั่ง': 'ประกาศ/คำสั่ง',
    'มติคณะรัฐมนตรี': 'มติคณะรัฐมนตรี',
    'ข่าวการประชุมคณะรัฐมนตรี': 'มติคณะรัฐมนตรี › ข่าวการประชุมคณะรัฐมนตรี',
    'ระเบียบ : กระทรวงการคลัง': 'ระเบียบ › กระทรวงการคลัง',
    'ระเบียบ : สำนักนายกรัฐมนตรี': 'ระเบียบ › สำนักนายกรัฐมนตรี',
    'ระเบียบ  : หน่วยงานอื่น': 'ระเบียบ › หน่วยงานอื่น',
    'ระเบียบ': 'ระเบียบ',
    'ทั่วไป': 'ทั่วไป',
    'หนังสือเวียนทั่วไป': 'ทั่วไป',
    'หนังสือเวียน': 'ทั่วไป',
    'แถลงข่าว': 'ทั่วไป › แถลงข่าว',
    'ข่าวเศรษฐกิจประจำวัน': 'ทั่วไป › ข่าวเศรษฐกิจประจำวัน',
    'ฝึกอบรม/สัมมนา': 'ฝึกอบรม',
    'หลักสูตรฝึกอบรมทั่วไป': 'ฝึกอบรม › หลักสูตรฝึกอบรมทั่วไป',
    'ภาพอบรม/สัมมนา/เอกสารประกอบ': 'ฝึกอบรม › ภาพอบรม/สัมมนา/เอกสารประกอบ',
    'ฝึกอบรมด้าน ICT': 'ฝึกอบรม › ฝึกอบรมด้าน ICT',
    'ระเบียบและข้อบังคับต่างๆ': 'ฝึกอบรม › ระเบียบและข้อบังคับต่างๆ',
    'หลักสูตรฝึกอบรม/ทุน สพร.': 'ฝึกอบรม › หลักสูตรฝึกอบรม/ทุน สพร.'
  };

  const VAYUPAK_ONLY_CATS = new Set([
    'มติคณะรัฐมนตรี',
    'ข่าวการประชุมคณะรัฐมนตรี',
    'ระเบียบ',
    'ระเบียบ : กระทรวงการคลัง',
    'ระเบียบ : สำนักนายกรัฐมนตรี',
    'ระเบียบ  : หน่วยงานอื่น',
    'แถลงข่าว',
    'ข่าวเศรษฐกิจประจำวัน',
    'ภาพอบรม/สัมมนา/เอกสารประกอบ',
    'หลักสูตรฝึกอบรม/ทุน สพร.'
  ]);

  window.VAYUPAK_CIRCULAR_DEST_MAP = VAYUPAK_CIRCULAR_DEST_MAP;

  window.vayupakResolveMainAndSubCategory = function (rawCat, rawSubCat, subMap) {
    const cat = String(rawCat || '').trim();
    const sub = String(rawSubCat || '').trim();
    const map = (subMap && typeof subMap === 'object') ? subMap : {};
    if (!cat) return { mainCategory: '', subCategory: sub };
    if (Object.prototype.hasOwnProperty.call(map, cat)) {
      return { mainCategory: cat, subCategory: sub };
    }
    for (const [mainKey, subs] of Object.entries(map)) {
      if (Array.isArray(subs) && subs.includes(cat)) {
        return { mainCategory: mainKey, subCategory: sub || cat };
      }
    }
    return { mainCategory: cat, subCategory: sub };
  };

  window.vayupakUpdateCategoryDestinationHint = function () {
    const hintEl = document.getElementById('category-destination-hint');
    if (!hintEl) return;
    const mainCat = String(document.getElementById('form-full-category')?.value || '').trim();
    const subCat = String(document.getElementById('form-full-sub-category')?.value || '').trim();
    const publishVayupak = Boolean(document.getElementById('form-full-publish-vayupak')?.checked);

    if (!mainCat) {
      hintEl.classList.add('hidden');
      hintEl.innerHTML = '';
      return;
    }

    const esc = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const effectiveCat = subCat || mainCat;
    const indexDest = (subCat && subCat !== mainCat) ? `${mainCat} › ${subCat}` : mainCat;
    const circularDest = VAYUPAK_CIRCULAR_DEST_MAP[effectiveCat] || null;
    const isVayupakOnly = VAYUPAK_ONLY_CATS.has(effectiveCat) || VAYUPAK_ONLY_CATS.has(mainCat);

    const indexHtml = isVayupakOnly
      ? `
        <div class="flex items-center gap-1.5 text-[11px] text-slate-500 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5">
          <i class="fa-solid fa-globe text-slate-400 text-[10px] flex-shrink-0"></i>
          <span>หมวดนี้แสดงเฉพาะหน้า <strong>vayupak.net (circular.php)</strong> เท่านั้น (ไม่มีแท็บนี้ในหน้า สป.กค.)</span>
        </div>`
      : `
        <div class="flex items-center gap-1.5 text-[11px] text-sky-900 bg-sky-50 border border-sky-200 rounded-lg px-2.5 py-1.5">
          <i class="fa-solid fa-display text-sky-600 text-[10px] flex-shrink-0"></i>
          <span>หน้า <strong>สป.กค. (index.php)</strong>: แท็บ <strong class="underline decoration-sky-400">${esc(indexDest)}</strong></span>
        </div>`;

    let circularHtml = '';
    if (publishVayupak && circularDest) {
      circularHtml = `
        <div class="flex items-center gap-1.5 text-[11px] text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg px-2.5 py-1.5">
          <i class="fa-solid fa-globe text-emerald-600 text-[10px] flex-shrink-0"></i>
          <span>หน้า <strong>หนังสือเวียน (vayupak.net)</strong>: แท็บ <strong class="underline decoration-emerald-400">${esc(circularDest)}</strong></span>
        </div>`;
    } else if (publishVayupak && !circularDest) {
      circularHtml = `
        <div class="flex items-start gap-1.5 text-[11px] text-amber-900 bg-amber-50 border border-amber-300 rounded-lg px-2.5 py-1.5">
          <i class="fa-solid fa-triangle-exclamation text-amber-600 text-[10px] mt-0.5 flex-shrink-0"></i>
          <span>หน้า <strong>หนังสือเวียน (vayupak.net)</strong> ไม่มีแท็บสำหรับหมวด <strong>"${esc(effectiveCat)}"</strong> — เอกสารจะไม่แสดงบนหน้า circular.php (รองรับเฉพาะ ประกาศ/คำสั่ง, แต่งตั้ง/โยกย้าย, เลื่อนตำแหน่ง/เงินเดือน, มติคณะรัฐมนตรี, ระเบียบ, ทั่วไป, ฝึกอบรม)</span>
        </div>`;
    } else if (circularDest) {
      circularHtml = `
        <div class="flex items-center gap-1.5 text-[11px] text-slate-600 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5">
          <i class="fa-solid fa-globe text-slate-400 text-[10px] flex-shrink-0"></i>
          <span>หากเปิดเผยแพร่หน้า <strong>vayupak.net</strong> จะขึ้นที่แท็บ: <strong class="text-slate-800">${esc(circularDest)}</strong></span>
        </div>`;
    } else {
      circularHtml = `
        <div class="flex items-center gap-1.5 text-[11px] text-slate-500 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5">
          <i class="fa-solid fa-building text-slate-400 text-[10px] flex-shrink-0"></i>
          <span>หมวดนี้แสดงเฉพาะหน้า <strong>สป.กค. (index.php)</strong> เท่านั้น (ไม่มีแท็บนี้ในหน้า vayupak.net)</span>
        </div>`;
    }

    hintEl.innerHTML = `
      <div class="space-y-1.5 pt-1">
        ${indexHtml}
        ${circularHtml}
      </div>`;
    hintEl.classList.remove('hidden');
  };

  function initQuickCategoryChips() {
    const catSelect = document.getElementById('form-full-category');
    const subSelect = document.getElementById('form-full-sub-category');
    if (!catSelect) return;

    const ensureChipBar = (selectEl, id) => {
      let bar = document.getElementById(id);
      if (!bar && selectEl.parentNode) {
        bar = document.createElement('div');
        bar.id = id;
        bar.className = 'flex flex-wrap gap-1.5 pt-1.5';
        selectEl.parentNode.appendChild(bar);
      }
      return bar;
    };

    const syncAll = () => {
      const bar = ensureChipBar(catSelect, 'quick-cat-chips');
      if (!bar) return;
      const curCat = catSelect.value;
      const curSub = subSelect ? subSelect.value : '';
      bar.innerHTML = '';

      const makeBtn = (label, isActive, onClick) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = isActive
          ? 'px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-royal-600 text-white border border-royal-600 shadow-2xs transition cursor-pointer'
          : 'px-2.5 py-1 rounded-lg text-[11px] font-medium bg-white hover:bg-sky-50 text-slate-700 hover:text-royal-700 border border-slate-200 hover:border-sky-300 transition cursor-pointer';
        btn.textContent = label;
        btn.addEventListener('click', onClick);
        return btn;
      };

      if (Array.from(catSelect.options).some(o => o.value === 'ประกาศ/คำสั่ง')) {
        bar.appendChild(makeBtn('ประกาศ/คำสั่ง › มติคณะรัฐมนตรี', curCat === 'ประกาศ/คำสั่ง' && curSub === 'มติคณะรัฐมนตรี', () => {
          catSelect.value = 'ประกาศ/คำสั่ง';
          catSelect.dispatchEvent(new Event('change', { bubbles: true }));
          if (subSelect) {
            setTimeout(() => {
              if (Array.from(subSelect.options).some(o => o.value === 'มติคณะรัฐมนตรี')) {
                subSelect.value = 'มติคณะรัฐมนตรี';
                subSelect.dispatchEvent(new Event('change', { bubbles: true }));
              }
            }, 0);
          }
        }));
      }
    };

    catSelect.addEventListener('change', () => setTimeout(syncAll, 0));
    if (subSelect) {
      subSelect.addEventListener('change', () => setTimeout(syncAll, 0));
      const obs = new MutationObserver(() => setTimeout(syncAll, 0));
      obs.observe(subSelect, { childList: true });
    }
    const catObs = new MutationObserver(() => setTimeout(syncAll, 0));
    catObs.observe(catSelect, { childList: true });
    syncAll();
  }

  function initNoDateButton() {
    const dp = document.getElementById('form-full-date-picker');
    if (!dp || !dp.parentNode || document.getElementById('vayupak-no-date-btn')) return;
    const wrap = dp.parentNode;
    const row = document.createElement('div');
    row.className = 'flex items-center gap-1.5';
    wrap.parentNode.insertBefore(row, wrap);
    row.appendChild(wrap);
    wrap.classList.add('flex-1', 'min-w-0');
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.id = 'vayupak-no-date-btn';
    btn.className = 'px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 text-xs font-bold transition shrink-0 cursor-pointer';
    btn.textContent = '- ไม่มี ลว.';
    btn.title = 'ล้างวันที่ (ไม่มี ลว.)';
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const isHidden = wrap.classList.toggle('hidden');
      if (isHidden) {
        dp.value = '';
        try { if (typeof window.onDocDatePicked === 'function') window.onDocDatePicked(''); } catch (_) { }
        const thInp = document.getElementById('form-full-date-th');
        if (thInp) thInp.value = '-';
        const badge = document.getElementById('form-full-date-th-badge');
        if (badge) badge.textContent = '-';
        btn.textContent = '+ ระบุวันที่ (ลว.)';
        btn.className = 'px-3 py-2.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition shrink-0 cursor-pointer';
      } else {
        btn.textContent = '- ไม่มี ลว.';
        btn.className = 'px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 text-xs font-bold transition shrink-0 cursor-pointer';
        dp.focus();
      }
    });
    row.appendChild(btn);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      ensurePublishTimeOptions('form-full');
      ensurePublishTimeOptions('super-edit-doc');
      initQuickCategoryChips();
      initNoDateButton();
    });
  } else {
    ensurePublishTimeOptions('form-full');
    ensurePublishTimeOptions('super-edit-doc');
    initQuickCategoryChips();
    initNoDateButton();
  }

  refreshAuthMe(true);
  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
      refreshAuthMe(false);
    }
  });
  window.addEventListener('focus', () => {
    refreshAuthMe(false);
  });
  setInterval(() => {
    if (document.visibilityState === 'visible') {
      refreshAuthMe(false);
    }
  }, 10000);
})();
