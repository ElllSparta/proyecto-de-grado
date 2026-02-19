<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>InSport - Lobby</title>

  <!-- Bootstrap (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --accent: #ff6600;
      --dark: #0b0b0b;
      --card-bg: rgba(255,255,255,0.95);
    }
    body {
      background: linear-gradient(135deg, var(--accent), #000000);
      background-size: 200% 200%;
      animation: moveBG 12s ease infinite;
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, sans-serif;
      color: #222;
      padding-top: 70px;
    }
    @keyframes moveBG {
      0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}
    }

    .navbar {
      background: rgba(0,0,0,0.7) !important;
    }
    .brand {
      color: #fff;
      font-weight:700;
      letter-spacing:1px;
    }

    .card-sport {
      background: var(--card-bg);
      border-radius: 14px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.35);
    }
    .planilla-card {
      cursor: pointer;
      transition: transform .15s ease, box-shadow .15s ease;
    }
    .planilla-card:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(0,0,0,0.45); }

    .player-photo { width:52px; height:52px; object-fit:cover; border-radius:50%; border:2px solid #fff;}
  .player-signature { max-width:160px; max-height:72px; object-fit:contain; border:1px solid #ddd; border-radius:6px; margin-left:10px; }
    canvas { border:1px dashed #ccc; background:#fff; border-radius:6px; cursor:crosshair; }

    .small-muted { font-size:0.85rem; color:#666; }

    /* calendar */
    .calendar-day { min-height:90px; border:1px solid rgba(0,0,0,0.06); padding:6px; background:rgba(255,255,255,0.92); border-radius:6px;}
  /* ensure day numbers and event pills are visible on the orange background */
  #calendarGrid { color: #222; }
  .event-pill { background: var(--accent); color:#fff; }

  /* New calendar grid styles */
  /* Horizontal list calendar for upcoming events */
  .calendar-list { display:flex; gap:12px; overflow-x:auto; padding-bottom:6px; }
  .calendar-item { min-width:260px; max-width:320px; background: rgba(255,255,255,0.95); border-radius:10px; padding:10px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); box-sizing:border-box; }
  .calendar-item .date { font-weight:700; color:#333; margin-bottom:8px; }
  .calendar-item .weekday { font-size:0.85rem; color:#666; margin-bottom:4px; }
  .calendar-item .events { display:flex; flex-direction:column; gap:8px; max-height:10rem; overflow:hidden; }
  .calendar-item.today { border:2px solid rgba(0,0,0,0.06); }
  .event-pill { display:block; padding:6px 8px; border-radius:10px; font-size:0.85rem; background: var(--accent); color:#fff; text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .more-pill { display:inline-block; padding:4px 8px; border-radius:8px; background:#eee; color:#333; font-size:0.8rem; }
  /* make horizontal list nicer on small screens */
  @media (max-width: 767px) { .calendar-item { min-width:200px; } }

    /* responsive */
    @media (max-width: 767px) {
      .player-photo { width:44px; height:44px }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar fixed-top navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand brand" href="#">⚽ In-Sport</a>
      <div class="d-flex align-items-center ms-auto">
        <div id="usuarioInfo" class="me-3 text-white small"></div>
        <button id="btnLogout" class="btn btn-outline-light btn-sm me-2">Cerrar sesión</button>
        <button id="btnOpenRegister" class="btn btn-warning btn-sm">Registro / Usuarios</button>
      </div>
    </div>
  </nav>

  <div class="container my-4">

    <!-- Dashboard header -->
    <div class="row mb-3">
      <div class="col-12">
        <div class="card-sport p-3 d-flex align-items-center justify-content-between flex-wrap">
          <div>
            <h2 class="mb-0" id="dashboardTitle">Inicio - In-Sport</h2>
            <div class="small-muted"></div>
          </div>
            <div class="d-flex gap-2 align-items-center mt-2 mt-md-0">
            <button id="btnNewPlanilla" class="btn btn-dark btn-sm d-none">➕ Nueva Planilla</button>
            <button id="btnCalendar" class="btn btn-outline-dark btn-sm">Calendario</button>
            <button id="btnMyPlanillas" class="btn btn-outline-dark btn-sm d-none">Mis Planillas</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content: planillas + calendar -->
    <div class="row g-3">

      <!-- Left: Planillas container -->
      <div class="col-lg-8">
        <div class="card-sport p-3 mb-3">
          <h5>Planillas Guardadas</h5>
          <div id="planillasContainer" class="row g-3 mt-2">
            <!-- cards inserted here -->
          </div>
        </div>
      </div>

      <!-- Right: Calendar & events -->
      <div class="col-lg-4">
        <div class="card-sport p-3 mb-3">
          <h5>Calendario (Eventos)</h5>
          <div id="calendarMini" class="mt-2">
            <!-- mini calendar -->
            <div id="calendarGrid"></div>
          </div>
          <hr>
          <h6>Eventos próximos</h6>
          <div id="upcomingEvents"></div>
          <div class="small-muted mt-2">Nota: Profesores y administradores pueden agregar/editar eventos.</div>
        </div>
      </div>

    </div>
  </div>

  <!-- ========== MODALS ========== -->

  <!-- Login / Role selector modal (initial) -->
  <div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div id="calendarModalContent" class="modal-content card-sport p-3 d-none">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title">Iniciar sesión / Simular usuario</h5>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">Usuario</label>
            <input id="loginUser" class="form-control" placeholder="ej: profesor">
          </div>
          <div class="mb-2">
            <label class="form-label">Contraseña</label>
            <input id="loginPass" type="password" class="form-control" placeholder="pass">
          </div>
          <div class="d-grid mt-2">
            <button id="btnDoLogin" class="btn btn-warning">Iniciar</button>
          </div>
          <hr>
          <div class="small-muted">Usuarios de ejemplo: <b>admin/admin</b>, <b>profesor/prof</b>, <b>estudiante/est</b></div>
        </div>
      </div>
    </div>
  </div>

        <!-- Planilla viewer modal (solo lectura) -->
        <div class="modal fade" id="planillaViewModal" tabindex="-1">
          <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content card-sport p-3">
              <div class="modal-header bg-dark text-white">
                <h5 id="planillaViewTitle" class="modal-title">Planilla</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body" id="planillaViewBody">
                <!-- contenido generado dinámicamente -->
              </div>
              <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button id="viewEditModeBtn" class="btn btn-outline-primary d-none">Modo edición</button>
                <button id="planillaViewEditBtn" class="btn btn-primary d-none">Editar</button>
              </div>
            </div>
          </div>
        </div>

  <!-- Planilla modal (create / edit / view) -->
  <div class="modal fade" id="planillaModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content card-sport p-3">
        <div class="modal-header bg-dark text-white">
          <h5 id="planillaModalTitle" class="modal-title">Planilla</h5>
          <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- Equipo info -->
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Nombre equipo</label>
              <input id="p_equipo" class="form-control">
            </div>
            <div class="col-md-2">
              <label class="form-label">Curso</label>
              <input id="p_curso" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Nombre Capitán (completo)</label>
              <input id="p_capitanNombre" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Documento Capitán</label>
              <input id="p_capitanDoc" class="form-control">
            </div>

            <div class="col-md-4">
              <label class="form-label">Foto Capitán</label>
              <input id="p_capitanFoto" type="file" class="form-control" accept="image/*">
              <img id="previewCap" class="player-photo mt-2 d-none">
            </div>
            <div class="col-md-8">
              <label class="form-label">Firma Capitán</label><br>
              <canvas id="capFirmaCanvas" width="600" height="120"></canvas><br>
              <button id="clearCapFirma" class="btn btn-warning btn-sm mt-2">Limpiar firma</button>
            </div>
          </div>

          <hr>

          <!-- Jugadores -->
          <div>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6>Jugadores (máx 6)</h6>
              <div>
                <button id="addPlayerBtn" class="btn btn-success btn-sm">➕ Agregar jugador</button>
                <button id="clearPlayersBtn" class="btn btn-outline-secondary btn-sm">Limpiar todos</button>
              </div>
            </div>

            <table class="table table-sm align-middle">
              <thead>
                <tr>
                  <th>Foto</th><th>Nombre</th><th>Curso</th><th>Documento</th><th>Firma</th><th>Acción</th>
                </tr>
              </thead>
              <tbody id="playersTbody"></tbody>
            </table>
          </div>

        </div>
        <div class="modal-footer">
          <button id="deletePlanillaBtn" class="btn btn-danger me-auto d-none">Eliminar planilla</button>
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button id="toggleFullEditBtn" class="btn btn-outline-primary d-none" title="Habilitar edición completa (incluye firmas)">Modo edición</button>
          <button id="savePlanillaBtn" class="btn btn-primary">Guardar planilla</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Calendar modal (full) -->
  <div class="modal fade" id="calendarModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content card-sport p-3">
        <div class="modal-header bg-dark text-white">
          <h5 class="modal-title">Calendario - Agendar partidos</h5>
          <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div id="calendarControls" class="d-none">
            <div class="d-flex gap-2 mb-3">
              <input id="eventDate" type="date" class="form-control w-auto">
              <input id="eventTime" type="time" class="form-control w-auto">
              <input id="eventTitle" placeholder="vs Equipo Rival / Descripción" class="form-control">
              <button id="addEventBtn" class="btn btn-warning">Agregar</button>
              <button id="cancelEventEditBtn" class="btn btn-outline-secondary d-none">Cancelar</button>
            </div>
            <div class="small-muted mb-2">Solo profesores y administradores pueden ver estas opciones para agregar/editar eventos.</div>
          </div>
          <div id="eventsList"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Users modal -->
  <div class="modal fade" id="usersModal" tabindex="-1">
    <div class="modal-dialog modal-md">
      <div class="modal-content card-sport p-3">
        <div class="modal-header">
          <h5 class="modal-title">Usuarios</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div id="usersList"></div>
          <hr>
          <h6>Crear / actualizar usuario</h6>
          <div class="mb-2"><input id="u_username" class="form-control" placeholder="usuario"></div>
          <div class="mb-2"><input id="u_pass" class="form-control" placeholder="contraseña"></div>
          <div class="mb-2">
            <select id="u_role" class="form-select">
              <option value="estudiante">Estudiante</option>
              <option value="profesor">Profesor</option>
              <option value="admin">Administrador</option>
            </select>
          </div>
          <div class="d-grid">
            <button id="saveUserBtn" class="btn btn-warning">Guardar usuario</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  /* ======= STORAGE KEYS & SAMPLE DATA ======= */
  const LS_USERS = 'insport_users_v1';
  const LS_PLANILLAS = 'insport_planillas_v1';
  const LS_EVENTS = 'insport_events_v1';
  let currentUser = null; // { username, role }
  // API base prefix ('' or 'index.php') — detect at runtime if rewrites not enabled
  let API_BASE = '';
  // Control whether signature canvases are editable (admins/professors may edit fields but not signatures on existing planillas)
  let SIGNATURE_EDITABLE = true;
  let FULL_EDIT_MODE = false; // when true, everything (including signatures) is editable
  let editingEventId = null; // null or event id when editing an existing event


  /* ======= UTIL: load/save ======= */
  function loadUsers() { return JSON.parse(localStorage.getItem(LS_USERS) || '[]'); }
  function saveUsers(list) { localStorage.setItem(LS_USERS, JSON.stringify(list)); }

  function loadPlanillas() { return JSON.parse(localStorage.getItem(LS_PLANILLAS) || '[]'); }
  function savePlanillas(list) { localStorage.setItem(LS_PLANILLAS, JSON.stringify(list)); }

  function loadEvents(){ return JSON.parse(localStorage.getItem(LS_EVENTS) || '[]'); }
  function saveEvents(list){ localStorage.setItem(LS_EVENTS, JSON.stringify(list)); }

  /* ======= UI refs ======= */
  const usuarioInfo = document.getElementById('usuarioInfo');
  const btnLogout = document.getElementById('btnLogout');
  const btnOpenRegister = document.getElementById('btnOpenRegister');
  const loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {backdrop:'static', keyboard:false});
  const planillaModal = new bootstrap.Modal(document.getElementById('planillaModal'));
  const calendarModal = new bootstrap.Modal(document.getElementById('calendarModal'));
  const usersModal = new bootstrap.Modal(document.getElementById('usersModal'));

  /* ======= AUTH UI ======= */
  function showLogin() {
    try {
      const lm = document.getElementById('loginModal');
      if (lm) {
        // ensure modal content is visible (defensive: in case some code added d-none)
        const mc = lm.querySelector('.modal-content'); if(mc) mc.classList.remove('d-none');
      }
    } catch(e) { /* ignore */ }
    document.getElementById('loginUser').value = '';
    document.getElementById('loginPass').value = '';
    console.debug('showLogin: showing login modal');
    try { loginModal.show(); } catch(e){ console.error('showLogin: modal show error', e); }
  }

  // Login via server (MySQL users)
  document.getElementById('btnDoLogin').addEventListener('click', async () => {
    const u = document.getElementById('loginUser').value.trim();
    const p = document.getElementById('loginPass').value;
    if (!u || !p) { alert('Completa usuario y contraseña'); return; }
    try {
  const form = new URLSearchParams(); form.append('nombrecapitan', u); form.append('contrasena', p);
  // use relative path so the request stays same-origin and avoids base_url mismatches
  const res = await fetch(API_BASE + 'api/login', { method: 'POST', body: form, credentials: 'same-origin' });
      const json = await res.json();
      if (!json.success) { alert(json.message || 'Login fallido'); return; }
      currentUser = { username: json.username, role: json.role };
      loginModal.hide();
      refreshUI();
  } catch (err) { console.error('Login fetch error:', err); alert('Error de conexión: comprueba que el servidor esté en ejecución y la URL /api/login sea accesible. Revisa la consola para más detalles.'); }
  });

  btnLogout.addEventListener('click', async () => {
    try {
  await fetch(API_BASE + 'api/logout', { method: 'POST', credentials: 'same-origin' });
    } catch (e) { /* ignore */ }
    currentUser = null;
    console.debug('btnLogout: user logged out, currentUser set to null -> showing login');
    showLogin();
  });

  btnOpenRegister.addEventListener('click', () => {
    usersModal.show();
    renderUsersList();
  });

  /* ======= initial login on load ======= */
  // Detect whether we need to prefix API calls with index.php (in case URL rewriting is off)
  async function detectApiBase() {
    const candidates = ['', 'index.php'];
    for (const c of candidates) {
      const prefix = c ? c + '/' : '';
      try {
        const res = await fetch(prefix + 'api/ping', { credentials: 'same-origin' });
        if (res.ok) { API_BASE = prefix; return; }
      } catch (e) {
        // try next
      }
    }
    // leave API_BASE empty if none worked
  }

  async function checkSession() {
    await detectApiBase();
    try {
      const res = await fetch(API_BASE + 'api/whoami', { credentials: 'same-origin' });
      const j = await res.json();
      if (j.logged) {
        currentUser = { username: j.username, role: j.role };
      }
    } catch (e) { /* ignore */ }
    if (!currentUser) showLogin(); else refreshUI();
    renderPlanillas();
    renderCalendarMini();
    renderUpcoming();
  }
  window.addEventListener('load', checkSession);

  function refreshUI() {
    usuarioInfo.innerHTML = `${currentUser.username} • <span class="small-muted">${currentUser.role}</span>`;
    renderPlanillas();
    renderCalendarMini();
    renderUpcoming();
    // show/hide calendar launcher and modal content for profesor/admin only
    const isPriv = currentUser && (currentUser.role === 'profesor' || currentUser.role === 'admin');
    const btnCal = document.getElementById('btnCalendar');
    const calContent = document.getElementById('calendarModalContent');
    if (btnCal) { if (isPriv) { btnCal.classList.remove('d-none'); btnCal.disabled = false; } else { btnCal.classList.add('d-none'); btnCal.disabled = true; } }
    if (calContent) { if (isPriv) calContent.classList.remove('d-none'); else calContent.classList.add('d-none'); }
  }

  /* ======= PLANILLAS (CRUD in localStorage) ======= */
  const planillasContainer = document.getElementById('planillasContainer');
  const _btnNewPlan = document.getElementById('btnNewPlanilla'); if (_btnNewPlan) _btnNewPlan.addEventListener('click', () => openPlanillaModal());
  const _btnMyPlan = document.getElementById('btnMyPlanillas'); if (_btnMyPlan) _btnMyPlan.addEventListener('click', () => filterMyPlanillas());

  function renderPlanillas(filterUser=null) {
    const list = loadPlanillas();
    planillasContainer.innerHTML = '';
    const filtered = filterUser ? list.filter(p => p.owner === filterUser) : list;
    if (filtered.length === 0) {
      planillasContainer.innerHTML = `<div class="col-12"><div class="card-sport p-3 text-center small-muted">No hay planillas guardadas.</div></div>`;
      return;
    }

    filtered.forEach(p => {
      const col = document.createElement('div');
      col.className = 'col-md-3';
      col.innerHTML = `
        <div class="card-sport p-2 planilla-thumb" data-id="${p.id}">
          <div class="thumb-preview d-flex align-items-center justify-content-center" style="height:120px; overflow:hidden; border-radius:8px;">
            ${p.capitanFoto ? `<img src="${p.capitanFoto}" class="player-photo" style="width:80px;height:80px;" onerror="this.style.display='none'">` : `<div style="font-size:0.9rem;color:#666;padding:10px;text-align:center;">${escapeHtml(p.equipo)}</div>`}
          </div>
          <div class="mt-2">
            <div class="fw-bold text-truncate">${escapeHtml(p.equipo)}</div>
            <div class="small-muted text-truncate">Capitán: ${escapeHtml(p.capitanNombre)}</div>
          </div>
        </div>`;

      const cardEl = col.querySelector('.planilla-thumb');
      // siempre permitimos ver la planilla (vista read-only)
      cardEl.addEventListener('click', () => showPlanillaViewer(p));

  // permisos: solo admin/profesor pueden editar y eliminar (owner no se usa)
  const canEdit = currentUser && (currentUser.role === 'admin' || currentUser.role === 'profesor');
  const canDelete = currentUser && (currentUser.role === 'admin' || currentUser.role === 'profesor');

      // botones de acción en la tarjeta
      const actionsWrap = document.createElement('div');
      actionsWrap.style.position = 'absolute';
      actionsWrap.style.top = '8px';
      actionsWrap.style.right = '8px';
      actionsWrap.style.display = 'flex';
      actionsWrap.style.gap = '6px';

      // show Edit button to users with edit permissions (admin/profesor) next to Delete
      if (canEdit) {
        const editBtn = document.createElement('button');
        editBtn.className = 'btn btn-sm btn-outline-dark';
        editBtn.innerText = 'Editar';
        editBtn.addEventListener('click', (e) => { e.stopPropagation(); openPlanillaModal(p.id); });
        actionsWrap.appendChild(editBtn);
      }

      if (canDelete) {
        const delBtn = document.createElement('button');
        delBtn.className = 'btn btn-sm btn-outline-danger';
        delBtn.innerText = 'Eliminar';
        delBtn.addEventListener('click', (e) => { e.stopPropagation(); if(confirm('Eliminar planilla?')){ deletePlanilla(p.id); } });
        actionsWrap.appendChild(delBtn);
      }

      if (actionsWrap.childElementCount > 0) {
        cardEl.style.position = 'relative';
        cardEl.appendChild(actionsWrap);
      } else {
        const note = document.createElement('div');
        note.className = 'small-muted mt-2';
        note.innerText = 'Solo visualización';
        cardEl.appendChild(note);
      }

      planillasContainer.appendChild(col);
    });
  }

  function filterMyPlanillas(){
    // owner no longer tracked; show all planillas regardless of role
    if(!currentUser) return;
    renderPlanillas();
  }

  // open modal: if id passed -> load and allow edit according to role; else new
  function openPlanillaModal(id=null) {
    if(!currentUser){ alert('Inicia sesión'); showLogin(); return; }

    resetPlanillaModal();
    // signatures should NOT be editable when opening an existing planilla
    SIGNATURE_EDITABLE = id ? false : true;
    const saveBtn = document.getElementById('savePlanillaBtn');
    const deleteBtn = document.getElementById('deletePlanillaBtn');

    if (id) {
      const p = loadPlanillas().find(x=>x.id===id);
      if (!p) return;
      document.getElementById('planillaModalTitle').innerText = `Planilla — ${p.equipo}`;
      loadPlanillaToModal(p);
  // ensure signature UI reflects whether signatures are editable
  updateSignatureUI();

        // toggle button visible for admin/profesor when editing existing planilla
        const toggleBtn = document.getElementById('toggleFullEditBtn');
        if (toggleBtn) {
          if (currentUser && (currentUser.role === 'admin' || currentUser.role === 'profesor')) {
            toggleBtn.classList.remove('d-none');
            FULL_EDIT_MODE = false;
            toggleBtn.innerText = 'Modo edición';
            toggleBtn.classList.remove('active');
          } else {
            toggleBtn.classList.add('d-none');
          }
        }

      // permisos: solo profesor/admin pueden editar; estudiantes solo lectura
      if (currentUser && (currentUser.role === 'profesor' || currentUser.role === 'admin')) {
        setModalReadOnly(false);
      } else {
        setModalReadOnly(true);
      }
      deleteBtn.classList.toggle('d-none', !(currentUser.role === 'admin' || (currentUser.role==='profesor')));
      deleteBtn.onclick = ()=>{ if(confirm('Eliminar planilla?')) { deletePlanilla(id); planillaModal.hide(); renderPlanillas(); } };
      saveBtn.onclick = ()=>{ savePlanilla(id); };
    } else {
      // new planilla
      document.getElementById('planillaModalTitle').innerText = 'Crear nueva planilla';
      setModalReadOnly(false);
      // new planilla allows editing signatures
      SIGNATURE_EDITABLE = true;
      updateSignatureUI();
      // hide full-edit toggle for new planilla (not needed)
      const toggleBtn = document.getElementById('toggleFullEditBtn'); if (toggleBtn) { toggleBtn.classList.add('d-none'); FULL_EDIT_MODE = false; }
      deleteBtn.classList.add('d-none');
      saveBtn.onclick = ()=>{ savePlanilla(null); };
      // if student, set owner automatically to their username
    }
    planillaModal.show();
  }

  // clear modal fields
  function resetPlanillaModal(){
    document.getElementById('p_equipo').value = '';
    document.getElementById('p_curso').value = '';
    document.getElementById('p_capitanNombre').value = '';
    document.getElementById('p_capitanDoc').value = '';
    document.getElementById('previewCap').src = '';
    document.getElementById('previewCap').classList.add('d-none');
    document.getElementById('playersTbody').innerHTML = '';
    // reset cap firma
    const capCanvas = document.getElementById('capFirmaCanvas');
    const capCtx = capCanvas.getContext('2d'); capCtx.clearRect(0,0,capCanvas.width,capCanvas.height);
    playersCount = 0;
  }

  function setModalReadOnly(flag){
    const inputs = document.querySelectorAll('#planillaModal input, #planillaModal button, #planillaModal textarea');
    inputs.forEach(i=>{
      // allow close buttons etc.
      if (i.id === 'addPlayerBtn' || i.id === 'savePlanillaBtn' || i.id === 'deletePlanillaBtn') return;
      if (i.type === 'file') i.disabled = flag;
      // disable text inputs
      if (i.tagName.toLowerCase() === 'input') i.readOnly = flag;
      if (i.tagName.toLowerCase() === 'button' && i.dataset.action !== 'always') i.disabled = flag;
    });

    // disable add player and save controls if flag true
    document.getElementById('addPlayerBtn').disabled = flag;
    document.getElementById('savePlanillaBtn').disabled = flag;
    document.getElementById('clearPlayersBtn').disabled = flag;
    // clear cap signature should reflect whether signatures are editable (SIGNATURE_EDITABLE may be independent of read-only state)
    document.getElementById('clearCapFirma').disabled = !SIGNATURE_EDITABLE;
  }

  // Toggle UI for signature controls (clear buttons and canvas interactivity)
  function updateSignatureUI(){
    // cap signature clear button
    const clearCap = document.getElementById('clearCapFirma');
    if (clearCap) clearCap.disabled = !SIGNATURE_EDITABLE;

    // players: enable/disable clear buttons and pointer events on canvases
    document.querySelectorAll('#playersTbody tr').forEach(tr=>{
      const btnClear = tr.querySelector('.btn-clear');
      const canvas = tr.querySelector('canvas');
      if (btnClear) btnClear.disabled = !SIGNATURE_EDITABLE;
      if (canvas) canvas.style.pointerEvents = SIGNATURE_EDITABLE ? 'auto' : 'none';
    });
  }

  // Full edit toggle: enable editing of signatures and all fields (admins/professors only)
  (function initFullEditToggle(){
    const btn = document.getElementById('toggleFullEditBtn');
    if (!btn) return;
    // Click toggles full edit mode
    btn.addEventListener('click', ()=>{
      if (!currentUser || !(currentUser.role === 'admin' || currentUser.role === 'profesor')) { alert('No tienes permiso para activar el modo edición completo'); return; }
      FULL_EDIT_MODE = !FULL_EDIT_MODE;
      if (FULL_EDIT_MODE) {
        SIGNATURE_EDITABLE = true;
        // allow all fields to be edited
        setModalReadOnly(false);
        btn.classList.add('active');
        btn.innerText = 'Salir modo edición';
      } else {
        // revert: admin/prof can still edit fields but signatures remain locked unless creating new
        SIGNATURE_EDITABLE = false;
        setModalReadOnly(false);
        btn.classList.remove('active');
        btn.innerText = 'Modo edición';
      }
      updateSignatureUI();
    });
  })();

  // load planilla into modal DOM
  function loadPlanillaToModal(p) {
    document.getElementById('p_equipo').value = p.equipo;
    document.getElementById('p_curso').value = p.curso;
    document.getElementById('p_capitanNombre').value = p.capitanNombre;
    document.getElementById('p_capitanDoc').value = p.capitanDoc || '';
    if (p.capitanFoto) {
      document.getElementById('previewCap').src = p.capitanFoto;
      document.getElementById('previewCap').classList.remove('d-none');
    }
    // load cap firma
    const capCanvas = document.getElementById('capFirmaCanvas');
    const ctx = capCanvas.getContext('2d'); ctx.clearRect(0,0,capCanvas.width,capCanvas.height);
    if (p.capitanFirma) {
      const img = new Image();
      img.onload = ()=> ctx.drawImage(img,0,0,capCanvas.width,capCanvas.height);
      img.src = p.capitanFirma;
    }
    // players
    document.getElementById('playersTbody').innerHTML = '';
    p.players.forEach(pl => addPlayerRowFromData(pl));
  }

  // delete planilla
  function deletePlanilla(id) {
    const all = loadPlanillas();
    const p = all.find(x=>x.id===id);
    if (!p) return;
    // permission: only admin/profesor can delete (owner not used)
    if (!currentUser || !(currentUser.role === 'admin' || currentUser.role === 'profesor')) {
      alert('No tienes permiso para eliminar esta planilla');
      return;
    }
    const remaining = all.filter(x=>x.id!==id);
    savePlanillas(remaining);
    renderPlanillas();
  }

  // save planilla - if id null create new
  function savePlanilla(id=null) {
    // validate basic
    const equipo = document.getElementById('p_equipo').value.trim();
    const curso = document.getElementById('p_curso').value.trim();
    const capNombre = document.getElementById('p_capitanNombre').value.trim();
    if (!equipo || !capNombre) { alert('Completa nombre de equipo y capitán'); return; }

    const capFotoEl = document.getElementById('previewCap');
    const capCanvas = document.getElementById('capFirmaCanvas');

    // gather players from rows
    const players = [];
    const rows = document.querySelectorAll('#playersTbody tr');
    for (const r of rows) {
      const foto = r.querySelector('.player-photo')?.src || '';
      const nombre = r.querySelector('.p-name').value || '';
      const cursoP = r.querySelector('.p-curso').value || '';
      const doc = r.querySelector('.p-doc').value || '';
      const canvas = r.querySelector('canvas');
      let firma = '';
      if (canvas) firma = canvas.toDataURL();
      players.push({ foto, nombre, curso:cursoP, doc, firma });
    }

  // cap firma data
  const capFirmaData = capCanvas.toDataURL();

    // cap foto: if previewCap src exists use it; else blank
    const capFoto = capFotoEl && !capFotoEl.classList.contains('d-none') ? capFotoEl.src : '';

    const all = loadPlanillas();
    if (id) {
      // update
      const idx = all.findIndex(x=>x.id===id);
      if (idx>=0) {
        // permission check: only profesor/admin or owner
        const p = all[idx];
        if (!(currentUser && (currentUser.role === 'profesor' || currentUser.role === 'admin'))) { alert('No tienes permiso para editar'); return; }
        // overwrite stored object without owner field (owner not used)
        all[idx] = { id: p.id, equipo, curso, capitanNombre:capNombre, capitanDoc:document.getElementById('p_capitanDoc').value, capitanFoto:capFoto, capitanFirma:capFirmaData, players };
      }
    } else {
      const newId = 'p_' + Date.now().toString(36);
      // create new planilla (no owner metadata)
      all.push({ id:newId, equipo, curso, capitanNombre:capNombre, capitanDoc:document.getElementById('p_capitanDoc').value, capitanFoto:capFoto, capitanFirma:capFirmaData, players });
    }

    savePlanillas(all);
    planillaModal.hide();
    renderPlanillas();
  }

  /* ======= Players row handling (modal) ======= */
  let playersCount = 0;
  const playersTbody = document.getElementById('playersTbody');
  document.getElementById('addPlayerBtn').addEventListener('click', addPlayerRow);
  document.getElementById('clearPlayersBtn').addEventListener('click', ()=>{ if(confirm('Eliminar todos los jugadores?')) { playersTbody.innerHTML=''; playersCount=0; } });

  function addPlayerRow() {
    if (playersCount >= 6) { alert('Máximo 6 jugadores'); return; }
    playersCount++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td style="width:90px">
        <input type="file" accept="image/*" class="form-control form-control-sm p-photo">
        <img class="player-photo mt-2 d-none">
      </td>
      <td><input class="form-control form-control-sm p-name"></td>
      <td><input class="form-control form-control-sm p-curso"></td>
      <td><input class="form-control form-control-sm p-doc"></td>
      <td>
        <canvas width="150" height="60"></canvas><br>
        <button class="btn btn-warning btn-sm mt-1 btn-clear">Limpiar</button>
      </td>
      <td><button class="btn btn-danger btn-sm btn-remove">Eliminar</button></td>
    `;
    playersTbody.appendChild(tr);

    // photo preview
    const inputFoto = tr.querySelector('.p-photo');
    const preview = tr.querySelector('img');
    inputFoto.addEventListener('change',(e)=>{
      const f = e.target.files[0];
      if(!f) return;
      const reader = new FileReader();
      reader.onload = ev=>{ preview.src = ev.target.result; preview.classList.remove('d-none'); };
      reader.readAsDataURL(f);
    });

    // canvas signature
    const canvas = tr.querySelector('canvas'); const ctx = canvas.getContext('2d'); let drawing=false;
    canvas.addEventListener('mousedown', e=>{ if(!SIGNATURE_EDITABLE) return; drawing=true; ctx.beginPath(); ctx.moveTo(e.offsetX,e.offsetY); });
    canvas.addEventListener('mousemove', e=>{ if(!drawing || !SIGNATURE_EDITABLE) return; ctx.lineTo(e.offsetX,e.offsetY); ctx.stroke(); });
    canvas.addEventListener('mouseup', ()=>drawing=false);
    canvas.addEventListener('mouseleave', ()=>drawing=false);

    tr.querySelector('.btn-clear').addEventListener('click', ()=>{ if(!SIGNATURE_EDITABLE) return; ctx.clearRect(0,0,canvas.width,canvas.height); });
    tr.querySelector('.btn-remove').addEventListener('click', ()=>{ tr.remove(); playersCount--; });

    // reflect signature editability immediately
    tr.querySelector('.btn-clear').disabled = !SIGNATURE_EDITABLE;
    canvas.style.pointerEvents = SIGNATURE_EDITABLE ? 'auto' : 'none';
  }

  // add row from stored data
  function addPlayerRowFromData(pl) {
    addPlayerRow();
    const tr = playersTbody.lastElementChild;
    tr.querySelector('.p-name').value = pl.nombre;
    tr.querySelector('.p-curso').value = pl.curso;
    tr.querySelector('.p-doc').value = pl.doc;
    if (pl.foto) {
      const img = tr.querySelector('img'); img.src = pl.foto; img.classList.remove('d-none');
    }
    if (pl.firma) {
      const canvas = tr.querySelector('canvas'); const ctx = canvas.getContext('2d');
      const img = new Image(); img.onload = ()=> ctx.drawImage(img,0,0,canvas.width,canvas.height);
      img.src = pl.firma;
    }
    // adjust signature controls according to SIGNATURE_EDITABLE
    updateSignatureUI();
  }

  // preview capitan foto and signature setup
  document.getElementById('p_capitanFoto').addEventListener('change', e=>{
    const f = e.target.files[0]; if(!f) return;
    const reader = new FileReader(); reader.onload=ev=>{ const img = document.getElementById('previewCap'); img.src = ev.target.result; img.classList.remove('d-none'); }; reader.readAsDataURL(f);
  });

  // cap signature canvas
  (function setupCapFirma(){
    const c = document.getElementById('capFirmaCanvas'); const ctx = c.getContext('2d'); let drawing=false;
    c.addEventListener('mousedown', e=>{ if(!SIGNATURE_EDITABLE) return; drawing=true; ctx.beginPath(); ctx.moveTo(e.offsetX,e.offsetY); });
    c.addEventListener('mousemove', e=>{ if(!drawing || !SIGNATURE_EDITABLE) return; ctx.lineTo(e.offsetX,e.offsetY); ctx.stroke(); });
    c.addEventListener('mouseup', ()=>drawing=false);
    c.addEventListener('mouseleave', ()=>drawing=false);
    document.getElementById('clearCapFirma').addEventListener('click', ()=>{ if(!SIGNATURE_EDITABLE) return; ctx.clearRect(0,0,c.width,c.height); });
  })();

  /* ======= CALENDAR / EVENTS ======= */
  // attach calendar opener safely (guard for missing button)
  const _btnCalendar = document.getElementById('btnCalendar');
  if (_btnCalendar) {
    _btnCalendar.addEventListener('click', ()=>{
      if (!(currentUser && (currentUser.role === 'profesor' || currentUser.role === 'admin'))) { alert('No tienes permiso para abrir el calendario'); return; }
      calendarModal.show();
    });
  }
  document.getElementById('addEventBtn').addEventListener('click', addEvent);

  function addEvent(){
    if(!currentUser) { alert('Inicia sesión'); return; }
    // permission: only profesor/admin can add or edit
    if(currentUser.role === 'estudiante') { alert('No tienes permiso para agregar/editar eventos'); return; }

    const dateEl = document.getElementById('eventDate');
    const timeEl = document.getElementById('eventTime');
    const titleEl = document.getElementById('eventTitle');
    const date = dateEl.value;
    const time = timeEl.value;
    const title = titleEl.value.trim();
    if(!date || !title) { alert('Seleccione fecha y escriba título'); return; }
    const all = loadEvents();
    if (editingEventId) {
      // update existing
      const idx = all.findIndex(x=>x.id===editingEventId);
      if (idx >= 0) {
        all[idx].date = date; all[idx].time = time; all[idx].title = title;
        saveEvents(all);
        editingEventId = null;
        document.getElementById('addEventBtn').innerText = 'Agregar';
        const cancelBtn = document.getElementById('cancelEventEditBtn'); if (cancelBtn) cancelBtn.classList.add('d-none');
      }
    } else {
      all.push({ id:'e_'+Date.now().toString(36), date, time, title, createdBy:currentUser.username });
      saveEvents(all);
    }
    titleEl.value='';
    renderEventsList();
    renderUpcoming();
    renderCalendarMini();
  }

  function renderEventsList(){
    const all = loadEvents();
    const container = document.getElementById('eventsList');
    container.innerHTML = '';
    if(all.length === 0){ container.innerHTML = '<div class="small-muted">Sin eventos</div>'; return; }
    all.sort((a,b)=> a.date.localeCompare(b.date) || (a.time||'').localeCompare(b.time||''));
    all.forEach(ev=>{
      const div = document.createElement('div');
      div.className='d-flex justify-content-between align-items-center mb-2';
      div.innerHTML = `<div><b>${ev.date} ${ev.time||''}</b> — ${ev.title} <div class="small-muted">Creado por: ${ev.createdBy}</div></div>`;
      // edit/delete if permission
      if (currentUser && (currentUser.role === 'profesor' || currentUser.role === 'admin')) {
        const actions = document.createElement('div');
        const edit = document.createElement('button'); edit.className='btn btn-sm btn-outline-primary'; edit.innerText='Editar';
        edit.onclick = ()=>{
          // populate form for editing
          document.getElementById('eventDate').value = ev.date;
          document.getElementById('eventTime').value = ev.time || '';
          document.getElementById('eventTitle').value = ev.title;
          editingEventId = ev.id;
          document.getElementById('addEventBtn').innerText = 'Guardar';
          const cancelBtn = document.getElementById('cancelEventEditBtn'); if (cancelBtn) cancelBtn.classList.remove('d-none');
        };
        const del = document.createElement('button'); del.className='btn btn-sm btn-outline-danger ms-2'; del.innerText='Eliminar';
        del.onclick = ()=>{ if(confirm('Eliminar evento?')){ const remaining = loadEvents().filter(x=>x.id!==ev.id); saveEvents(remaining); renderEventsList(); renderUpcoming(); renderCalendarMini(); } };
        actions.appendChild(edit);
        actions.appendChild(del);
        div.appendChild(actions);
      }
      container.appendChild(div);
    });
  }

  function renderUpcoming(){
    const all = loadEvents().sort((a,b)=> (a.date + (a.time||'')) .localeCompare(b.date + (b.time||'')) );
    const upcoming = all.filter(e=> e.date >= todayISO());
    const container = document.getElementById('upcomingEvents'); container.innerHTML='';
    if(upcoming.length===0){ container.innerHTML='<div class="small-muted">No hay eventos próximos</div>'; return; }

    // show each event as a horizontal full-width row (stacked vertically)
    const maxShow = 50; // safety cap
    upcoming.slice(0, maxShow).forEach((ev, idx)=>{
      const isNext = (idx===0);
      const row = document.createElement('div');
      row.className = 'event-row' + (isNext ? ' current' : '');
      const dayName = new Date(ev.date).toLocaleString('es-ES', { weekday: 'short' });
      const dateShort = new Date(ev.date).toLocaleDateString('es-ES');
      const time = ev.time || '';
      const title = escapeHtml(ev.title || 'Evento');

      row.innerHTML = `
        <div class="event-left">
          <div class="event-day">${escapeHtml(dayName)}</div>
          <div class="event-date">${escapeHtml(dateShort)}</div>
        </div>
        <div class="event-main">
          <div class="event-time">${escapeHtml(time)}</div>
          <div class="event-title" title="${escapeHtml(ev.title||'')}">${truncateText(ev.title||'', 80)}</div>
        </div>
        <div class="event-actions" data-id="${ev.id}"></div>
      `;

      // actions (edit/delete) only for profesor/admin
      const actions = row.querySelector('.event-actions');
      if(currentUser && (currentUser.role==='profesor' || currentUser.role==='admin')){
        const edit = document.createElement('button'); edit.className='btn btn-sm btn-outline-primary'; edit.innerText='Editar';
        edit.onclick = ()=>{ editingEventId = ev.id; document.getElementById('eventDate').value = ev.date; document.getElementById('eventTime').value = ev.time || ''; document.getElementById('eventTitle').value = ev.title; document.getElementById('addEventBtn').innerText='Guardar'; const cb = document.getElementById('cancelEventEditBtn'); if(cb) cb.classList.remove('d-none'); const modal = new bootstrap.Modal(document.getElementById('calendarModal')); modal.show(); };
        const del = document.createElement('button'); del.className='btn btn-sm btn-outline-danger ms-2'; del.innerText='Eliminar';
        del.onclick = ()=>{ if(confirm('Eliminar evento?')){ const remaining = loadEvents().filter(x=>x.id!==ev.id); saveEvents(remaining); renderEventsList(); renderUpcoming(); renderCalendarMini(); } };
        actions.appendChild(edit); actions.appendChild(del);
      }

      container.appendChild(row);
    });
  }

  function todayISO(){ const d=new Date(); return d.toISOString().slice(0,10); }

  // compact list view: show upcoming events as stacked horizontal rows
  function renderCalendarMini(){
    const grid = document.getElementById('calendarGrid');
    const events = loadEvents().sort((a,b)=> (a.date + (a.time||'')) .localeCompare(b.date + (b.time||'')) ).filter(e=> e.date >= todayISO());
    if(!grid) return;
    if(events.length===0){ grid.innerHTML = '<div class="small-muted">No hay eventos programados</div>'; return; }

    let html = `<div class="mb-2 small-muted">Próximos partidos</div>`;
    html += '<div class="calendar-list">';
    events.forEach((ev, idx)=>{
      const dt = new Date(ev.date);
      const day = dt.toLocaleString('es-ES',{weekday:'short'});
      const dateShort = dt.toLocaleDateString('es-ES');
      const isNext = (idx===0);
      html += `<div class="event-row${isNext ? ' current' : ''}" data-id="${ev.id}">
        <div class="event-left"><div class="event-day">${escapeHtml(day)}</div><div class="event-date">${escapeHtml(dateShort)}</div></div>
        <div class="event-main"><div class="event-time">${escapeHtml(ev.time||'')}</div><div class="event-title" title="${escapeHtml(ev.title||'')}">${truncateText(ev.title||'', 120)}</div></div>
        <div class="event-actions">${(currentUser && (currentUser.role==='profesor' || currentUser.role==='admin')) ? '<button class="btn btn-sm btn-outline-primary btn-edit">Editar</button><button class="btn btn-sm btn-outline-danger ms-2 btn-del">Eliminar</button>' : ''}</div>
      </div>`;
    });
    html += '</div>';
    grid.innerHTML = html;

    // attach handlers for edit/delete buttons
    grid.querySelectorAll('.btn-edit').forEach(b=> b.addEventListener('click', function(ev){ const id = this.closest('.event-row').dataset.id; const e = loadEvents().find(x=>x.id===id); if(!e) return; editingEventId = e.id; document.getElementById('eventDate').value=e.date; document.getElementById('eventTime').value=e.time||''; document.getElementById('eventTitle').value=e.title; document.getElementById('addEventBtn').innerText='Guardar'; const cb=document.getElementById('cancelEventEditBtn'); if(cb) cb.classList.remove('d-none'); const modal=new bootstrap.Modal(document.getElementById('calendarModal')); modal.show(); }));
    grid.querySelectorAll('.btn-del').forEach(b=> b.addEventListener('click', function(ev){ if(!confirm('Eliminar evento?')) return; const id = this.closest('.event-row').dataset.id; const remaining = loadEvents().filter(x=>x.id!==id); saveEvents(remaining); renderEventsList(); renderUpcoming(); renderCalendarMini(); }));

    // clicking a row opens modal for that date
    grid.querySelectorAll('.event-row').forEach(r=> r.addEventListener('click', function(e){ if(e.target.closest('.btn-edit') || e.target.closest('.btn-del')) return; const id=this.dataset.id; const evObj = loadEvents().find(x=>x.id===id); if(!evObj) return; const modal = new bootstrap.Modal(document.getElementById('calendarModal')); modal.show(); document.getElementById('eventDate').value = evObj.date; renderEventsList(); }));
  }

  function escapeHtml(s){ return s.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;'); }

  // truncate helper: returns s truncated to `n` chars with ellipsis
  function truncateText(s, n){
    if(!s) return '';
    return s.length > n ? s.slice(0,n-1) + '…' : s;
  }

  /* ======= USERS management (simple) ======= */
  function renderUsersList(){
    const container = document.getElementById('usersList');
    const users = loadUsers();
    container.innerHTML = '';
    users.forEach(u=>{
      const div = document.createElement('div');
      div.className = 'd-flex justify-content-between align-items-center mb-2';
      div.innerHTML = `<div><b>${u.username}</b> • <span class="small-muted">${u.role}</span></div>`;
      const btns = document.createElement('div');
      const edit = document.createElement('button'); edit.className='btn btn-sm btn-outline-primary'; edit.innerText='Editar';
      const del = document.createElement('button'); del.className='btn btn-sm btn-outline-danger ms-2'; del.innerText='Eliminar';
      edit.onclick = ()=>{ document.getElementById('u_username').value=u.username; document.getElementById('u_pass').value=u.pass; document.getElementById('u_role').value=u.role; };
      del.onclick = ()=>{ if(confirm('Eliminar usuario?')){ const remaining = loadUsers().filter(x=>x.username!==u.username); saveUsers(remaining); renderUsersList(); } };
      btns.appendChild(edit); btns.appendChild(del); div.appendChild(btns); container.appendChild(div);
    });
  }

  document.getElementById('saveUserBtn').addEventListener('click', ()=>{
    const username = document.getElementById('u_username').value.trim();
    const pass = document.getElementById('u_pass').value.trim();
    const role = document.getElementById('u_role').value;
    if(!username || !pass){ alert('Completa usuario y contraseña'); return; }
    const users = loadUsers();
    const idx = users.findIndex(u=>u.username===username);
    if(idx>=0) users[idx] = { username, pass, role }; else users.push({ username, pass, role });
    saveUsers(users); renderUsersList(); alert('Usuario guardado');
  });

  /* ======= helpers ======= */

  // on save planilla: if student creating new, set owner to their username
  function getOwnerForNew() { return currentUser ? currentUser.username : 'anon'; }

  // when modal opens for new planilla and the current user is a student, prefill some fields and set owner
  // we handled that by savePlanilla using currentUser.username as owner for new.

  // open users modal only for admin
  document.getElementById('btnOpenRegister').addEventListener('click', ()=>{
    if(!currentUser) { showLogin(); return; }
    if(currentUser.role !== 'admin' && currentUser.role !== 'profesor') {
      // show small register view for student creation (if needed)
      usersModal.show();
    } else {
      usersModal.show();
    }
  });

  // show planilla editing if clicking new planilla while student: allow creating only their planilla
  document.getElementById('btnNewPlanilla').addEventListener('click', ()=>{
    if(!currentUser){ showLogin(); return; }
    // Students allowed to create their planilla (single)
    if(currentUser.role === 'estudiante') {
      // check if they already have one
      const own = loadPlanillas().find(p=>p.owner===currentUser.username);
      if(own) { if(!confirm('Ya tienes una planilla. ¿Deseas editarla?')) return; openPlanillaModal(own.id); return; }
      openPlanillaModal(null);
    } else {
      openPlanillaModal(null);
    }
  });

  // render events list on calendar modal open
  document.getElementById('calendarModal').addEventListener('shown.bs.modal', ()=> {
    // render events and show/hide add controls depending on role
    renderEventsList();
    const controls = document.getElementById('calendarControls');
    if (controls) {
      if (currentUser && (currentUser.role === 'profesor' || currentUser.role === 'admin')) {
        controls.classList.remove('d-none');
      } else {
        controls.classList.add('d-none');
      }
    }
  // reset any edit state when opening modal (preserve inputs if caller prefilled them)
  editingEventId = null;
  const cancelBtn = document.getElementById('cancelEventEditBtn'); if (cancelBtn) cancelBtn.classList.add('d-none');
  const addBtn = document.getElementById('addEventBtn'); if (addBtn) addBtn.innerText = 'Agregar';
  });

  // cancel edit button handler
  const cancelBtn = document.getElementById('cancelEventEditBtn');
  if (cancelBtn) {
    cancelBtn.addEventListener('click', ()=>{
      editingEventId = null;
      document.getElementById('eventDate').value = '';
      document.getElementById('eventTime').value = '';
      document.getElementById('eventTitle').value = '';
      document.getElementById('addEventBtn').innerText = 'Agregar';
      cancelBtn.classList.add('d-none');
    });
  }

  // Mostrar planilla en modal de solo lectura
  function showPlanillaViewer(p) {
    const title = document.getElementById('planillaViewTitle');
    const body = document.getElementById('planillaViewBody');
    const editBtn = document.getElementById('planillaViewEditBtn');
    title.innerText = p.equipo || 'Planilla';
    // construir contenido
    let html = '';
    html += `<div class="mb-3 d-flex gap-3 align-items-start">
      <div style="min-width:120px">`;
    if (p.capitanFoto) html += `<img src="${p.capitanFoto}" class="player-photo">`;
    html += `</div>
      <div>
        <h4 class="mb-1">${escapeHtml(p.equipo)}</h4>
        <div class="small-muted">Capitán: ${escapeHtml(p.capitanNombre)} · Curso: ${escapeHtml(p.curso || '')}</div>
        <div class="small-muted">Documento: ${escapeHtml(p.capitanDoc || '')}</div>
      </div>
    </div>`;

  if (p.capitanFirma) html += `<div class="mb-3"><label class="form-label">Firma del capitán</label><br><img src="${p.capitanFirma}" style="max-width:100%;height:auto;border:1px solid #ddd;border-radius:6px"></div>`;
  // mostrar autoria
  if (p.owner) html += `<div class="small-muted mb-2">Autor: ${escapeHtml(p.owner)}</div>`;

    html += `<h5>Jugadores</h5>`;
    if (!p.players || p.players.length === 0) {
      html += `<div class="small-muted">No hay jugadores</div>`;
    } else {
      html += `<div class="row g-2">`;
      p.players.forEach(pl=>{
        html += `<div class="col-12 col-md-6">
          <div class="card-sport p-2 d-flex gap-2 align-items-center">
            ${pl.foto ? `<img src="${pl.foto}" class="player-photo">` : ''}
            <div class="flex-grow-1">
              <div class="fw-bold">${escapeHtml(pl.nombre || '')}</div>
              <div class="small-muted">Curso: ${escapeHtml(pl.curso || '')} · Doc: ${escapeHtml(pl.doc || '')}</div>
            </div>
            ${pl.firma ? `<div class="ms-2"><label class="small-muted">Firma</label><br><img src="${pl.firma}" class="player-signature"></div>` : ''}
          </div>
        </div>`;
      });
      html += `</div>`;
    }

    body.innerHTML = html;

    // editar (si permitido)
    if (p.editable !== false && p.source !== 'creacion') {
      editBtn.classList.remove('d-none');
      editBtn.onclick = () => { document.getElementById('planillaViewModal').querySelector('.btn-close').click(); openPlanillaModal(p.id); };
    } else {
      editBtn.classList.add('d-none');
    }

    // 'Modo edición' button in viewer footer: opens the edit modal but keeps signatures locked
    const viewEditBtn = document.getElementById('viewEditModeBtn');
    if (viewEditBtn) {
      if (currentUser && (currentUser.role === 'admin' || currentUser.role === 'profesor')) {
        viewEditBtn.classList.remove('d-none');
        viewEditBtn.onclick = () => {
          // ensure signatures stay non-editable when editing from viewer
          SIGNATURE_EDITABLE = false;
          FULL_EDIT_MODE = false;
          // close viewer and open edit modal
          const viewerClose = document.getElementById('planillaViewModal').querySelector('.btn-close');
          if (viewerClose) viewerClose.click();
          openPlanillaModal(p.id);
        };
      } else {
        viewEditBtn.classList.add('d-none');
      }
    }

    const modal = new bootstrap.Modal(document.getElementById('planillaViewModal'));
    modal.show();
  }

  // initial events render
  renderEventsList();

  // Ensure the login modal shows whenever there is no active session.
  // This covers edge cases where some logout flows (p.ej. capitán) may set currentUser=null
  // but the login modal was dismissed — we force it visible until a new session is created.
  try {
    setInterval(()=>{
      if (!currentUser) {
        // show login modal (bootstrap modal instance)
        try {
          const lm = document.getElementById('loginModal');
          if (lm) {
            const mc = lm.querySelector('.modal-content'); if (mc) mc.classList.remove('d-none');
          }
          console.debug('interval: no currentUser -> forcing loginModal.show()');
          loginModal.show();
        } catch(e) { console.error('interval: loginModal.show error', e); }
      }
    }, 1500);
  } catch(e) { /* ignore */ }

  </script>
</body>
</html>
