// Shared Department & Category Structure Manager (used by admin.php & director.php)
(function () {
  const WEBSITE_MAIN_ORDER = ['ประกาศ/คำสั่ง', 'แต่งตั้งคณะกรรมการ', 'ฝึกอบรม/สัมมนา', 'หนังสือเวียนทั่วไป'];
  let deptsCache = [];
  let catsCache = [];

  function esc(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function notify(msg, type = 'success') {
    if (typeof window.showToast === 'function') {
      window.showToast(msg, type);
    } else {
      alert(msg);
    }
  }

  function syncFormSelects() {
    const formDept = document.getElementById('form-full-department');
    if (formDept && deptsCache.length > 0) {
      const prev = formDept.value;
      formDept.innerHTML = '';
      const addOpt = document.createElement('option');
      addOpt.value = '__ADD_NEW_DEPT__';
      addOpt.textContent = '+ เพิ่มหน่วยงานเจ้าของเรื่องใหม่...';
      formDept.appendChild(addOpt);
      const activeDepts = deptsCache.filter(d => d.publish !== false);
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
    if (formCat && catsCache.length > 0) {
      const prev = formCat.value;
      formCat.innerHTML = '<option value="">เลือกหมวดหมู่</option>';
      const activeMains = catsCache
        .filter(c => !c.parent_id && c.publish !== false && (
          WEBSITE_MAIN_ORDER.includes(c.name) ||
          catsCache.some(sub => Number(sub.parent_id) === Number(c.id)) ||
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
          catsCache
            .filter(sub => Number(sub.parent_id) === Number(c.id) && sub.publish !== false)
            .map(s => s.name)
        ));
        if (subs.length > 0 && typeof window.SUB_CATEGORIES_MAP === 'object' && window.SUB_CATEGORIES_MAP) {
          window.SUB_CATEGORIES_MAP[c.name] = subs;
        }
      });
      if (prev) formCat.value = prev;
    }
  }

  window.renderStructureDeptsList = function () {
    const container = document.getElementById('structure-depts-list');
    const countEl = document.getElementById('structure-depts-count');
    const q = (document.getElementById('structure-dept-search')?.value || '').trim().toLowerCase();
    const minFilter = (document.getElementById('structure-ministry-filter')?.value || '').trim();
    if (!container) return;

    const getMin = (name) => (typeof window.vayupakGetMinistryForDept === 'function'
      ? window.vayupakGetMinistryForDept(name)
      : 'หน่วยงานอิสระ / อื่นๆ');

    const list = deptsCache.filter(d => {
      if (q && !(d.name || '').toLowerCase().includes(q)) return false;
      if (minFilter && getMin(d.name) !== minFilter) return false;
      return true;
    });
    if (countEl) countEl.textContent = `${deptsCache.length} หน่วยงาน`;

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

    let globalIdx = 0;
    container.innerHTML = sortedMinistries.map((ministry, mIdx) => {
      const items = groups.get(ministry) || [];
      const isExpanded = Boolean(q || minFilter || ministry === 'กระทรวงการคลัง' || mIdx === 0);
      const groupId = `structure-min-group-${mIdx}`;
      const headerHtml = `
        <button type="button" onclick="const el=document.getElementById('${groupId}');const ic=this.querySelector('.min-chevron');if(el){el.classList.toggle('hidden');if(ic)ic.classList.toggle('rotate-180');}" class="w-full px-3.5 py-2.5 bg-slate-100/90 hover:bg-slate-200/70 border-y border-slate-200/80 flex items-center justify-between sticky top-0 z-10 transition text-left">
          <span class="font-bold text-slate-800 text-xs flex items-center gap-2">
            <i class="fa-solid fa-chevron-down min-chevron text-[10px] text-slate-500 transition-transform ${isExpanded ? '' : '-rotate-90'}"></i>
            <i class="fa-solid fa-building-columns text-royal-600 text-[11px]"></i>
            <span>${esc(ministry)}</span>
          </span>
          <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-white text-slate-600 border border-slate-200">${items.length} กรม/สำนัก</span>
        </button>`;
      const rowsHtml = items.map(d => {
        globalIdx += 1;
        const isActive = d.publish !== false;
        const docCnt = Number(d.doc_count) || 0;
        return `
          <div class="pl-7 pr-3.5 py-3 flex items-center justify-between gap-3 border-l-2 border-sky-200 ml-3 ${isActive ? 'hover:bg-slate-50' : 'bg-slate-50/80 opacity-70'} transition">
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-7 h-7 rounded-lg ${isActive ? 'bg-blue-50 text-blue-600' : 'bg-slate-200 text-slate-500'} flex items-center justify-center font-bold text-[11px] shrink-0">${String(globalIdx).padStart(2, '0')}</div>
              <div class="min-w-0">
                <div class="font-semibold text-slate-800 text-xs sm:text-sm truncate">${esc(d.name)}</div>
                <div class="text-[11px] text-slate-400">เอกสารในระบบ: ${docCnt.toLocaleString()} รายการ</div>
              </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <button type="button" onclick="toggleStructureDeptPublish(${d.id}, ${isActive})" class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold border transition ${isActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-300 hover:bg-slate-200'}" title="คลิกเพื่อสลับสถานะ">
                ${isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน'}
              </button>
              <button type="button" onclick="openStructureDeptModal(${d.id})" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไข">
                <i class="fa-solid fa-pen text-[11px]"></i>
              </button>
              <button type="button" onclick="deleteStructureDept(${d.id}, ${docCnt})" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบ">
                <i class="fa-solid fa-trash-can text-[11px]"></i>
              </button>
            </div>
          </div>
        `;
      }).join('');
      return `${headerHtml}<div id="${groupId}" class="divide-y divide-slate-100 ${isExpanded ? '' : 'hidden'}">${rowsHtml}</div>`;
    }).join('');
  };

  window.renderStructureCatsList = function () {
    const container = document.getElementById('structure-cats-list');
    const countEl = document.getElementById('structure-cats-count');
    const q = (document.getElementById('structure-cat-search')?.value || '').trim().toLowerCase();
    if (!container) return;

    const subsByParent = new Map();
    catsCache.filter(c => c.parent_id).forEach(sub => {
      const pid = Number(sub.parent_id);
      if (!subsByParent.has(pid)) subsByParent.set(pid, []);
      subsByParent.get(pid).push(sub);
    });

    const mains = catsCache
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
              ? `<span class="inline-flex items-center gap-1 text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium" title="รองรับแสดงบนหน้าหนังสือเวียน (vayupak.net)"><i class="fa-solid fa-globe text-[9px]"></i>vayupak.net: ${esc(circularTab)}</span>`
              : `<span class="inline-flex items-center gap-1 text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 border border-slate-200 font-medium" title="แสดงเฉพาะหน้า สป.กค. (index.php)">สป.กค. เท่านั้น</span>`;
            return `
              <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white border border-slate-200/80 ${subActive ? '' : 'opacity-65'} hover:border-indigo-200 transition">
                <div class="flex items-center gap-2.5 min-w-0">
                  <span class="text-indigo-400 text-xs font-bold">↳</span>
                  <div class="min-w-0">
                    <div class="flex items-center gap-1.5 flex-wrap">
                      <span class="font-medium text-slate-800 text-xs truncate">${esc(sub.name)}</span>
                      ${portalBadge}
                    </div>
                    <div class="text-[10.5px] text-slate-400">เอกสาร: ${subDocCnt.toLocaleString()} รายการ</div>
                  </div>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                  <button type="button" onclick="toggleStructureCatPublish(${sub.id}, ${subActive})" class="text-[10.5px] px-2 py-0.5 rounded-full font-semibold border transition ${subActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-300 hover:bg-slate-200'}">
                    ${subActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน'}
                  </button>
                  <button type="button" onclick="openStructureCatModal(${sub.id})" class="w-6 h-6 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไขหมวดหมู่ย่อย">
                    <i class="fa-solid fa-pen text-[10px]"></i>
                  </button>
                  <button type="button" onclick="deleteStructureCat(${sub.id}, ${subDocCnt}, false)" class="w-6 h-6 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบหมวดหมู่ย่อย">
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
                  <span class="font-bold text-slate-900 text-xs sm:text-sm truncate">${esc(c.name)}</span>
                  <span class="text-[10px] px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 font-semibold">${allSubs.length} หมวดย่อย</span>
                </div>
                <div class="text-[11px] text-slate-400 truncate">รหัส: ${esc(c.alias || '-')} • เอกสาร: ${docCnt.toLocaleString()} รายการ</div>
              </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <button type="button" onclick="openStructureCatModal(null, ${c.id})" class="px-2 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-semibold flex items-center gap-1 transition" title="เพิ่มหมวดหมู่ย่อยในหัวข้อนี้">
                <i class="fa-solid fa-plus text-[9px]"></i>
                <span>ย่อย</span>
              </button>
              <button type="button" onclick="toggleStructureCatPublish(${c.id}, ${isActive})" class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold border transition ${isActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-300 hover:bg-slate-200'}" title="คลิกเพื่อสลับสถานะ">
                ${isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน'}
              </button>
              <button type="button" onclick="openStructureCatModal(${c.id})" class="w-7 h-7 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 flex items-center justify-center transition" title="แก้ไขหมวดหมู่ใหญ่">
                <i class="fa-solid fa-pen text-[11px]"></i>
              </button>
              <button type="button" onclick="deleteStructureCat(${c.id}, ${docCnt}, true)" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="ลบหมวดหมู่ใหญ่">
                <i class="fa-solid fa-trash-can text-[11px]"></i>
              </button>
            </div>
          </div>
          ${subsHtml}
        </div>
      `;
    }).join('');
  };

  window.loadStructureData = async function () {
    try {
      const [deptRes, catRes] = await Promise.all([
        fetch(`${window.VAYUPAK_API_BASE}/departments?all=true`),
        fetch(`${window.VAYUPAK_API_BASE}/categories?all=true`)
      ]);
      if (deptRes.ok) {
        const dj = await deptRes.json();
        deptsCache = Array.isArray(dj.data) ? dj.data : [];
      }
      if (catRes.ok) {
        const cj = await catRes.json();
        catsCache = Array.isArray(cj.data) ? cj.data : [];
      }
      window.renderStructureDeptsList();
      window.renderStructureCatsList();
      syncFormSelects();
    } catch (err) {
      console.error('loadStructureData error:', err);
      notify('ไม่สามารถโหลดข้อมูลโครงสร้างสำนักและหมวดหมู่ได้', 'error');
    }
  };

  window.openStructureDeptModal = function (id = null) {
    const dept = id ? deptsCache.find(d => Number(d.id) === Number(id)) : null;
    document.getElementById('structure-dept-edit-id').value = dept ? dept.id : '';
    document.getElementById('structure-dept-modal-title').textContent = dept ? 'แก้ไขชื่อสำนัก / กอง' : 'เพิ่มสำนัก / กองใหม่';
    const nameInput = document.getElementById('structure-dept-name');
    const hintBox = document.getElementById('structure-dept-match-hint');
    if (nameInput) nameInput.value = dept ? (dept.name || '') : '';
    document.getElementById('structure-dept-publish').checked = dept ? (dept.publish !== false) : true;

    const updateMatchHint = () => {
      if (!hintBox || !nameInput) return;
      const val = nameInput.value.trim();
      const otherNames = deptsCache
        .filter(d => !dept || Number(d.id) !== Number(dept.id))
        .map(d => d.name)
        .filter(Boolean);
      const matched = val && typeof window.vayupakFindMatchedDepartmentName === 'function'
        ? window.vayupakFindMatchedDepartmentName(val, otherNames)
        : null;
      if (matched) {
        hintBox.innerHTML = `<i class="fa-solid fa-circle-info text-amber-600 mt-0.5 flex-shrink-0"></i><div>พบหน่วยงานที่ตรงกันอยู่แล้วในระบบ: <strong>${esc(matched)}</strong><br><span class="text-amber-800">${dept ? 'ไม่สามารถเปลี่ยนชื่อให้ซ้ำกับหน่วยงานอื่นได้' : 'ระบบจะเลือกใช้หน่วยงานเดิมแทนโดยไม่สร้างซ้ำ'}</span></div>`;
        hintBox.classList.remove('hidden');
      } else {
        hintBox.classList.add('hidden');
        hintBox.innerHTML = '';
      }
    };
    if (nameInput) nameInput.oninput = updateMatchHint;
    updateMatchHint();
    document.getElementById('modal-structure-dept').classList.remove('hidden');
  };

  window.closeStructureDeptModal = function () {
    document.getElementById('modal-structure-dept').classList.add('hidden');
  };

  window.saveStructureDept = async function () {
    const id = document.getElementById('structure-dept-edit-id').value.trim();
    const name = document.getElementById('structure-dept-name').value.trim();
    const publish = document.getElementById('structure-dept-publish').checked;
    if (!name) return;
    try {
      const token = sessionStorage.getItem('vayupak_auth_token');
      const url = id ? `${window.VAYUPAK_API_BASE}/departments/${id}` : `${window.VAYUPAK_API_BASE}/departments`;
      const res = await fetch(url, {
        method: id ? 'PUT' : 'POST',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
        body: JSON.stringify({ name, publish })
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถบันทึกสำนัก/กองได้');
      window.closeStructureDeptModal();
      notify(
        json.existed
          ? (json.message || `พบหน่วยงาน "${json.data?.name || name}" มีอยู่ในระบบแล้ว จึงใช้รายการเดิมแทน`)
          : (id ? 'แก้ไขสำนัก/กองเรียบร้อยแล้ว' : 'เพิ่มสำนัก/กองใหม่เรียบร้อยแล้ว'),
        'success'
      );
      await window.loadStructureData();
    } catch (err) {
      notify(err.message || 'เกิดข้อผิดพลาด', 'error');
    }
  };

  window.toggleStructureDeptPublish = async function (id, currentPublish) {
    try {
      const token = sessionStorage.getItem('vayupak_auth_token');
      const res = await fetch(`${window.VAYUPAK_API_BASE}/departments/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
        body: JSON.stringify({ publish: !currentPublish })
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถเปลี่ยนสถานะได้');
      notify('อัปเดตสถานะหน่วยงานเรียบร้อยแล้ว', 'success');
      await window.loadStructureData();
    } catch (err) {
      notify(err.message || 'เกิดข้อผิดพลาด', 'error');
    }
  };

  window.deleteStructureDept = async function (id, docCnt = 0) {
    const msgHtml = docCnt > 0
      ? `หน่วยงานนี้มีเอกสารผูกอยู่ <strong>${docCnt} รายการ</strong><br>หากลบ เอกสารจะยังคงอยู่โดยไม่สังกัดหน่วยงานนี้ ยืนยันการลบหรือไม่?`
      : 'ยืนยันการลบสำนัก/กองนี้ใช่หรือไม่?';
    const confirmed = typeof window.vayupakConfirmDelete === 'function'
      ? await window.vayupakConfirmDelete({ title: 'ยืนยันการลบสำนัก / กอง', messageHtml: msgHtml, confirmText: 'ยืนยันการลบ' })
      : confirm(msgHtml.replace(/<[^>]+>/g, ' '));
    if (!confirmed) return;
    try {
      const token = sessionStorage.getItem('vayupak_auth_token');
      const res = await fetch(`${window.VAYUPAK_API_BASE}/departments/${id}`, {
        method: 'DELETE',
        headers: { Authorization: `Bearer ${token}` }
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถลบสำนัก/กองได้');
      notify('ลบสำนัก/กองเรียบร้อยแล้ว', 'success');
      await window.loadStructureData();
    } catch (err) {
      notify(err.message || 'เกิดข้อผิดพลาด', 'error');
    }
  };

  window.onStructureCatParentChange = function (val) {
    const wrap = document.getElementById('structure-cat-custom-parent-wrap');
    const input = document.getElementById('structure-cat-custom-parent-name');
    if (!wrap) return;
    if (val === '__custom__') {
      wrap.classList.remove('hidden');
      if (input) input.focus();
    } else {
      wrap.classList.add('hidden');
      if (input) input.value = '';
    }
  };

  window.openStructureCatModal = function (id = null, defaultParentId = null) {
    const cat = id ? catsCache.find(c => Number(c.id) === Number(id)) : null;
    const parentSelect = document.getElementById('structure-cat-parent');
    if (parentSelect) {
      parentSelect.innerHTML = '<option value="">เป็นหมวดหมู่ใหญ่ (หัวข้อหลัก)</option>';
      catsCache
        .filter(c => !c.parent_id && (WEBSITE_MAIN_ORDER.includes(c.name) || Number(c.id) >= 80 || catsCache.some(sub => Number(sub.parent_id) === Number(c.id))) && (!cat || Number(c.id) !== Number(cat.id)))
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
      window.onStructureCatParentChange(parentSelect.value);
    }
    document.getElementById('structure-cat-edit-id').value = cat ? cat.id : '';
    document.getElementById('structure-cat-modal-title').textContent = cat
      ? (cat.parent_id ? 'แก้ไขหมวดหมู่ย่อย' : 'แก้ไขหมวดหมู่ใหญ่')
      : (defaultParentId ? 'เพิ่มหมวดหมู่ย่อยใหม่' : 'เพิ่มหมวดหมู่เอกสารใหม่');
    document.getElementById('structure-cat-name').value = cat ? (cat.name || '') : '';
    document.getElementById('structure-cat-alias').value = cat ? (cat.alias || '') : '';
    document.getElementById('structure-cat-text').value = cat ? (cat.text || '') : '';
    document.getElementById('structure-cat-show-sp').checked = cat ? (cat.show_sp !== false) : true;
    document.getElementById('structure-cat-show-vayupak').checked = cat ? (cat.show_vayupak !== false) : true;
    document.getElementById('structure-cat-publish').checked = cat ? (cat.publish !== false) : true;
    document.getElementById('modal-structure-cat').classList.remove('hidden');
  };

  window.closeStructureCatModal = function () {
    document.getElementById('modal-structure-cat').classList.add('hidden');
  };

  window.saveStructureCat = async function () {
    const id = document.getElementById('structure-cat-edit-id').value.trim();
    const parentVal = document.getElementById('structure-cat-parent')?.value || '';
    const customParentName = (document.getElementById('structure-cat-custom-parent-name')?.value || '').trim();
    const name = document.getElementById('structure-cat-name').value.trim();
    const alias = document.getElementById('structure-cat-alias').value.trim();
    const text = document.getElementById('structure-cat-text').value.trim();
    const publish = document.getElementById('structure-cat-publish').checked;
    const show_sp = document.getElementById('structure-cat-show-sp').checked;
    const show_vayupak = document.getElementById('structure-cat-show-vayupak').checked;
    if (!name) return;

    if (parentVal === '__custom__' && !customParentName) {
      notify('กรุณากรอกชื่อหมวดหมู่ใหญ่ใหม่', 'error');
      document.getElementById('structure-cat-custom-parent-name')?.focus();
      return;
    }

    try {
      const token = sessionStorage.getItem('vayupak_auth_token');
      let resolvedParentId = parentVal && parentVal !== '__custom__' ? Number(parentVal) : null;

      if (parentVal === '__custom__') {
        const existingMain = catsCache.find(c => !c.parent_id && (c.name || '').trim() === customParentName);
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
      window.closeStructureCatModal();
      notify(
        json.existed
          ? (json.message || `พบหมวดหมู่ "${json.data?.name || name}" มีอยู่ในระบบแล้ว`)
          : (id ? 'แก้ไขหมวดหมู่เรียบร้อยแล้ว' : 'เพิ่มหมวดหมู่ใหม่เรียบร้อยแล้ว'),
        'success'
      );
      await window.loadStructureData();
    } catch (err) {
      notify(err.message || 'เกิดข้อผิดพลาด', 'error');
    }
  };

  window.toggleStructureCatPublish = async function (id, currentPublish) {
    try {
      const token = sessionStorage.getItem('vayupak_auth_token');
      const res = await fetch(`${window.VAYUPAK_API_BASE}/categories/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
        body: JSON.stringify({ publish: !currentPublish })
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถเปลี่ยนสถานะได้');
      notify('อัปเดตสถานะหมวดหมู่เรียบร้อยแล้ว', 'success');
      await window.loadStructureData();
    } catch (err) {
      notify(err.message || 'เกิดข้อผิดพลาด', 'error');
    }
  };

  window.deleteStructureCat = async function (id, docCnt = 0, isMain = true) {
    const msgHtml = isMain
      ? `ยืนยันการลบหมวดหมู่ใหญ่นี้ใช่หรือไม่?<br><span class="text-slate-600">หมวดหมู่ย่อยภายใต้หัวข้อนี้จะถูกลบด้วย${docCnt > 0 ? ` และเอกสาร ${docCnt} รายการจะไม่สังกัดหมวดหมู่นี้` : ''}</span>`
      : `ยืนยันการลบหมวดหมู่ย่อยนี้ใช่หรือไม่?${docCnt > 0 ? `<br><span class="text-slate-600">เอกสาร ${docCnt} รายการจะยังคงอยู่</span>` : ''}`;
    const confirmed = typeof window.vayupakConfirmDelete === 'function'
      ? await window.vayupakConfirmDelete({ title: 'ยืนยันการลบหมวดหมู่', messageHtml: msgHtml, confirmText: 'ยืนยันการลบ' })
      : confirm(msgHtml.replace(/<[^>]+>/g, ' '));
    if (!confirmed) return;
    try {
      const token = sessionStorage.getItem('vayupak_auth_token');
      const res = await fetch(`${window.VAYUPAK_API_BASE}/categories/${id}`, {
        method: 'DELETE',
        headers: { Authorization: `Bearer ${token}` }
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'ไม่สามารถลบหมวดหมู่ได้');
      notify('ลบหมวดหมู่เรียบร้อยแล้ว', 'success');
      await window.loadStructureData();
    } catch (err) {
      notify(err.message || 'เกิดข้อผิดพลาด', 'error');
    }
  };
})();
