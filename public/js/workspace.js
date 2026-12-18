(() => {
    'use strict';
    const $ = (q, root = document) => root.querySelector(q);
    const $$ = (q, root = document) => [...root.querySelectorAll(q)];
    let toastTimer;
    const toast = (message) => {
        const el = $('#toast'); el.textContent = message; el.classList.add('visible');
        clearTimeout(toastTimer); toastTimer = setTimeout(() => el.classList.remove('visible'), 4200);
    };
    const syncTheme = () => {
        const dark = document.documentElement.dataset.theme === 'dark';
        $$('[data-theme-toggle]').forEach(btn => {
            $('span', btn).textContent = dark ? 'الوضع الفاتح' : 'الوضع الداكن';
            $('use', btn).setAttribute('href', dark ? '#i-sun' : '#i-moon');
            btn.setAttribute('aria-pressed', String(dark));
        });
    };
    syncTheme();
    $$('[data-theme-toggle]').forEach(btn => btn.addEventListener('click', () => {
        const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = next;
        try { localStorage.setItem('momayaz-theme', next); } catch (_) {}
        syncTheme();
    }));
    const closeSidebar = () => { document.body.classList.remove('sidebar-open'); $('[data-sidebar-toggle]')?.setAttribute('aria-expanded', 'false'); };
    $('[data-sidebar-toggle]')?.addEventListener('click', () => {
        const open = document.body.classList.toggle('sidebar-open'); $('[data-sidebar-toggle]').setAttribute('aria-expanded', String(open));
    });
    $('[data-close-sidebar]')?.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeSidebar();
        if (e.target.matches('input,textarea,select') || e.target.isContentEditable || $('dialog[open]')) return;
        if (e.key === '/') { e.preventDefault(); ($('#project-search') || $('#task-search'))?.focus(); }
        if ((e.metaKey || e.ctrlKey) && e.key === '1') { const link = $('nav .nav-link'); if (link) { e.preventDefault(); location.href = link.href; } }
    });
    $$('[data-open]').forEach(btn => btn.addEventListener('click', () => document.getElementById(btn.dataset.open)?.showModal()));
    $$('[data-close-dialog]').forEach(btn => btn.addEventListener('click', () => btn.closest('dialog').close()));
    $$('dialog').forEach(dialog => {
        dialog.addEventListener('click', e => { if (e.target === dialog) { const r = dialog.getBoundingClientRect(); if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dialog.close(); } });
    });
    const normalize = text => text.toLocaleLowerCase('ar').normalize('NFKC').replace(/[\u064B-\u065F\u0670\u0640]/g, '').replace(/[أإآ]/g, 'ا').trim();
    function filterProjects() {
        const term = normalize($('#project-search')?.value || ''); const priority = $('#project-filter')?.value || 'all';
        let visible = 0;
        $$('[data-project-card]').forEach(card => {
            const match = normalize(card.dataset.name).includes(term) && (priority === 'all' || (priority === 'completed' ? card.dataset.completed === 'true' : card.dataset.priority === priority));
            card.hidden = !match; if (match) visible++;
        });
        if ($('#project-empty')) $('#project-empty').hidden = visible > 0 || (!term && priority === 'all' && !$$('[data-project-card]').length);
    }
    $('#project-search')?.addEventListener('input', filterProjects);
    $('#project-filter')?.addEventListener('change', filterProjects);
    const token = $('meta[name="csrf-token"]').content;
    async function request(url, method, body) {
        const response = await fetch(url, { method, credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json' }, ...(body !== undefined ? {body: JSON.stringify(body)} : {}) });
        if (!response.ok || response.redirected) throw new Error(response.status === 419 || response.status === 401 ? 'انتهت الجلسة. حدّث الصفحة وسجّل دخولك.' : 'تعذّر حفظ التغيير. جرّب مرة تانية.');
        return response;
    }
    const confirmDelete = message => new Promise(resolve => {
        const dialog = $('#confirm-dialog'); $('#confirm-message').textContent = message;
        let confirmed = false;
        $('#confirm-yes').onclick = () => { confirmed = true; dialog.close(); };
        dialog.addEventListener('close', () => resolve(confirmed), { once: true }); dialog.showModal();
    });
    let busy = false;
    document.addEventListener('click', async e => {
        const btn = e.target.closest('[data-delete]'); if (!btn || busy) return;
        const project = btn.dataset.deleteKind === 'project';
        if (!await confirmDelete(project ? 'هيتم حذف المشروع وكل مهامه نهائيًا. متأكد إنك عايز تكمل؟' : 'هيتم حذف المهمة نهائيًا. متأكد إنك عايز تكمل؟')) return;
        busy = true; btn.disabled = true;
        try {
            await request(btn.dataset.delete, 'DELETE');
            if (project) location.reload();
            else { btn.closest('.task-card').remove(); updateCounts(); filterTasks(); toast('تم حذف المهمة'); }
        } catch (err) { toast(err.message); }
        finally { busy = false; btn.disabled = false; }
    });
    const board = $('#task-board');
    function filterTasks() {
        if (!board) return;
        const term = normalize($('#task-search').value); const stage = $('#task-filter').value;
        let visible = 0;
        $$('[data-column]', board).forEach(col => {
            const matchStage = stage === 'all' || col.dataset.column === stage;
            col.hidden = !matchStage;
            $$('.task-card', col).forEach(card => { const match = normalize(card.dataset.title).includes(term); card.hidden = !match; if (match && matchStage) visible++; });
            $('.column-empty', col).hidden = $$('.task-card:not([hidden])', col).length > 0;
        });
        $('#task-empty').hidden = visible > 0 || (!term && stage === 'all');
    }
    function updateCounts() {
        if (!board) return;
        $$('[data-column]', board).forEach(col => {
            const cards = $$('.task-card', col); $('.column-count', col).textContent = cards.length;
            $('.column-empty', col).hidden = cards.length > 0;
            cards.forEach(card => $('.stage-select', card).value = col.dataset.column);
        });
        const total = $$('.task-card', board).length; const done = $$('[data-stage="done"] .task-card', board).length;
        const percent = total ? Math.round(done / total * 100) : 0;
        $('[data-done-count]').textContent = done; $('[data-total-count]').textContent = total;
        $('[data-progress-percent]').textContent = percent + '%'; $('[data-board-progress]').style.width = percent + '%';
    }
    $('#task-search')?.addEventListener('input', filterTasks); $('#task-filter')?.addEventListener('change', filterTasks);
    $$('[data-view]').forEach(btn => btn.addEventListener('click', () => setView(btn.dataset.view)));
    function setView(view) {
        board?.classList.toggle('list-view', view === 'list');
        $$('[data-view]').forEach(btn => { const active = btn.dataset.view === view; btn.classList.toggle('active', active); btn.setAttribute('aria-pressed', String(active)); });
        try { localStorage.setItem('momayaz-view', view); } catch (_) {}
    }
    if (board) { try { setView(localStorage.getItem('momayaz-view') || 'board'); } catch (_) {} }
    const taskDialog = $('#task-dialog');
    let detailCard = null;
    document.addEventListener('click', e => {
        const add = e.target.closest('[data-new-task]');
        if (add && taskDialog) {
            const form = $('#task-form'); form.reset(); form.action = form.dataset.createUrl; $('[name="_method"]', form).value = 'POST'; $('[name="_edit_task"]', form).value = '';
            $('#task-notes').value = ''; $('#task-stage').value = add.dataset.newTask; $('#task-dialog-title').textContent = 'إيه الخطوة الجاية؟'; $('#task-submit').textContent = 'إضافة المهمة'; $('#image-field').hidden = false; taskDialog.showModal(); $('#task-title').focus();
        }
        const edit = e.target.closest('[data-edit-task]');
        if (edit && taskDialog) {
            const card = edit.closest('.task-card'); const form = $('#task-form'); form.reset(); form.action = card.dataset.updateUrl;
            $('[name="_method"]', form).value = 'PATCH'; $('[name="_edit_task"]', form).value = card.dataset.id; $('#task-title').value = card.dataset.title; $('#task-stage').value = card.closest('[data-stage]').dataset.stage;
            $('#task-notes').value = card.dataset.notes || '';
            $('#task-dialog-title').textContent = 'تفاصيل تصنع الفرق.'; $('#task-submit').textContent = 'حفظ التغييرات'; $('#image-field').hidden = true; taskDialog.showModal(); $('#task-title').focus();
        }
        const details = e.target.closest('[data-task-details]');
        if (details) {
            detailCard = details.closest('.task-card');
            $('#detail-title').textContent = detailCard.dataset.title;
            $('#detail-notes').textContent = detailCard.dataset.notes || 'لسه مفيش ملاحظات للمهمة دي. تقدر تضيفها من تعديل المهمة.';
            $('#detail-stage').textContent = $('.stage-select option:checked', detailCard).textContent;
            $('#task-details-dialog').showModal();
        }
        if (e.target.closest('[data-edit-details]') && detailCard) {
            $('#task-details-dialog').close();
            $('[data-edit-task]', detailCard).click();
        }
        const image = e.target.closest('[data-image]');
        if (image) { $('#preview-image').src = image.dataset.image; $('#preview-image').alt = image.dataset.caption; $('#preview-caption').textContent = image.dataset.caption; $('#image-dialog').showModal(); }
    });
    $$('form').forEach(form => form.addEventListener('submit', e => {
        const file = $('input[type="file"]', form)?.files[0];
        if (file && file.size > 2 * 1024 * 1024) { e.preventDefault(); toast('حجم الصورة أكبر من 2 MB. اختار صورة أصغر.'); return; }
        if (form.dataset.submitting === 'true') { e.preventDefault(); return; }
        const button = e.submitter || $('button[type="submit"], button:not([type])', form);
        if (button) { button.dataset.originalLabel = button.innerHTML; button.disabled = true; button.textContent = 'جارٍ الحفظ…'; }
        if (form.matches('[data-refresh-csrf]')) {
            e.preventDefault(); form.dataset.submitting = 'true';
            fetch(form.dataset.refreshCsrf, {credentials:'same-origin', cache:'no-store', headers:{'Accept':'application/json'}})
                .then(async response => {
                    if (!response.ok || response.redirected) throw new Error('تعذّر تجديد الجلسة. حاول مرة تانية.');
                    const data = await response.json();
                    if (typeof data.token !== 'string' || !data.token) throw new Error('تعذّر تجديد الجلسة.');
                    $('[name="_token"]', form).value = data.token;
                    HTMLFormElement.prototype.submit.call(form);
                }).catch(error => {
                    delete form.dataset.submitting;
                    if (button) { button.disabled = false; button.innerHTML = button.dataset.originalLabel; }
                    toast(error.message || 'تعذّر الاتصال. حاول مرة تانية.');
                });
        }
    }));
    // Persist the destination in one request. The source task order remains valid.
    // Restore the exact original position on any network/server error.
    async function moveTask(card, target, before = null) {
        const source = card.parentElement; const next = card.nextElementSibling; const from = source.dataset.stage;
        if (busy) { $('.stage-select', card).value = from; return; }
        busy = true; board.setAttribute('aria-busy', 'true');
        target.insertBefore(card, before); updateCounts();
        try {
            await request(board.dataset.reorderUrl, 'POST', { stage: target.dataset.stage, task_ids: $$('.task-card', target).map(c => Number(c.dataset.id)) });
            if (target.dataset.stage === 'done' && from !== 'done') {
                card.classList.add('celebrate'); setTimeout(() => card.classList.remove('celebrate'), 600); toast('خطوة كمان خلصت. شغل مميّز! ✨');
            } else toast('تم حفظ التغيير');
        } catch (err) { source.insertBefore(card, next?.parentElement === source ? next : null); updateCounts(); toast(err.message); }
        finally { busy = false; board.removeAttribute('aria-busy'); filterTasks(); }
    }
    board?.addEventListener('change', e => {
        if (!e.target.matches('.stage-select')) return;
        const card = e.target.closest('.task-card'); const target = $(`[data-stage="${e.target.value}"]`, board);
        if (target) moveTask(card, target);
    });
    let dragged = null;
    board?.addEventListener('dragstart', e => {
        const card = e.target.closest('.task-card');
        if (!card || busy || e.target.closest('button,select,a,input') || $('#task-search').value) { e.preventDefault(); return; }
        dragged = card; e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', card.dataset.id); card.classList.add('dragging');
    });
    board?.addEventListener('dragover', e => {
        const col = e.target.closest('[data-column]'); if (!col || !dragged || busy) return;
        e.preventDefault(); e.dataTransfer.dropEffect = 'move'; $$('[data-stage]', board).forEach(list => list.classList.remove('drag-over')); $('[data-stage]', col).classList.add('drag-over');
    });
    board?.addEventListener('drop', e => {
        const col = e.target.closest('[data-column]'); if (!col || !dragged || busy) return;
        e.preventDefault(); const target = $('[data-stage]', col); const hover = e.target.closest('.task-card');
        let before = hover && hover !== dragged ? hover : null;
        if (before && e.clientY > before.getBoundingClientRect().top + before.offsetHeight / 2) before = before.nextElementSibling;
        if (before === dragged) before = dragged.nextElementSibling;
        const card = dragged; card.classList.remove('dragging'); dragged = null; $$('[data-stage]', board).forEach(list => list.classList.remove('drag-over')); moveTask(card, target, before);
    });
    board?.addEventListener('dragend', () => { dragged?.classList.remove('dragging'); dragged = null; $$('[data-stage]', board).forEach(list => list.classList.remove('drag-over')); });
    const projectSorts = $$('[data-project-sort]');
    const projectItems = container => $$('[data-project-id]', container);
    const projectIds = container => projectItems(container).map(item => item.dataset.projectId);
    const orderFiltered = container => container.dataset.projectSort === 'dashboard' && (($('#project-search')?.value || '').trim() || $('#project-filter')?.value !== 'all');
    function projectOrderButtons() {
        projectSorts.forEach(container => {
            const items = projectItems(container);
            items.forEach((item, i) => {
                $('[data-project-move="up"]', item).disabled = i === 0;
                $('[data-project-move="down"]', item).disabled = i === items.length - 1;
            });
        });
    }
    function syncProjectOrder(ids) {
        projectSorts.forEach(container => {
            const items = new Map(projectItems(container).map(item => [item.dataset.projectId, item]));
            const addButton = $('.new-project-card', container);
            ids.forEach(id => { if (items.has(id)) container.insertBefore(items.get(id), addButton); });
        });
        projectOrderButtons();
    }
    async function saveProjectOrder(container, ids) {
        if (busy) return;
        if (orderFiltered(container)) { toast('اعرض كل المشاريع وامسح البحث الأول عشان ترتّبها.'); return; }
        const previous = projectIds(container); if (previous.join() === ids.join()) return;
        busy = true; projectSorts.forEach(c => c.setAttribute('aria-busy', 'true'));
        syncProjectOrder(ids);
        try { await request(container.dataset.reorderUrl, 'POST', { project_ids: ids.map(Number) }); toast('تم حفظ ترتيب المشاريع'); }
        catch (err) { syncProjectOrder(previous); toast(err.message); }
        finally { busy = false; projectSorts.forEach(c => c.removeAttribute('aria-busy')); }
    }
    let draggedProject = null;
    projectSorts.forEach(container => {
        container.addEventListener('click', e => {
            const button = e.target.closest('[data-project-move]'); if (!button) return;
            const item = button.closest('[data-project-id]'); const ids = projectIds(container); const from = ids.indexOf(item.dataset.projectId);
            const to = from + (button.dataset.projectMove === 'up' ? -1 : 1); if (to < 0 || to >= ids.length) return;
            [ids[from], ids[to]] = [ids[to], ids[from]]; saveProjectOrder(container, ids);
        });
        container.addEventListener('dragstart', e => {
            const handle = e.target.closest('[data-project-drag]');
            if (!handle || busy || orderFiltered(container)) { e.preventDefault(); return; }
            draggedProject = handle.closest('[data-project-id]'); draggedProject.classList.add('project-dragging');
            e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', draggedProject.dataset.projectId);
        });
        container.addEventListener('dragover', e => {
            if (!draggedProject || draggedProject.closest('[data-project-sort]') !== container || busy) return;
            e.preventDefault(); e.dataTransfer.dropEffect = 'move';
            projectItems(container).forEach(item => item.classList.remove('project-drop-target'));
            e.target.closest('[data-project-id]')?.classList.add('project-drop-target');
        });
        container.addEventListener('drop', e => {
            if (!draggedProject || draggedProject.closest('[data-project-sort]') !== container) return;
            e.preventDefault(); const target = e.target.closest('[data-project-id]');
            if (target && target !== draggedProject) {
                const ids = projectIds(container).filter(id => id !== draggedProject.dataset.projectId);
                const rect = target.getBoundingClientRect(); const index = ids.indexOf(target.dataset.projectId) + (e.clientY > rect.top + rect.height / 2 ? 1 : 0);
                ids.splice(index, 0, draggedProject.dataset.projectId); saveProjectOrder(container, ids);
            }
            projectItems(container).forEach(item => item.classList.remove('project-dragging', 'project-drop-target')); draggedProject = null;
        });
        container.addEventListener('dragend', () => {
            projectItems(container).forEach(item => item.classList.remove('project-dragging', 'project-drop-target')); draggedProject = null;
        });
    });
    projectOrderButtons();
    $$('dialog[data-reopen]').forEach(dialog => dialog.showModal());
    window.addEventListener('pageshow', event => {
        if (event.persisted) { location.reload(); return; }
        $$('form[data-submitting]').forEach(form => delete form.dataset.submitting);
        $$('button:disabled').forEach(btn => { btn.disabled = false; if (btn.dataset.originalLabel) btn.innerHTML = btn.dataset.originalLabel; });
        projectOrderButtons();
    });
})();
