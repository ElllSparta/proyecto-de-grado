<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>InSport - Panel</title>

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
    canvas { border:1px dashed #ccc; background:#fff; border-radius:6px; cursor:crosshair; }

    .small-muted { font-size:0.85rem; color:#666; }

    /* calendar */
    .calendar-day { min-height:90px; border:1px solid rgba(0,0,0,0.06); padding:6px; background:rgba(255,255,255,0.92); border-radius:6px;}
    .event-pill { display:block; padding:3px 6px; border-radius:10px; font-size:0.78rem; margin-top:4px; background: var(--accent); color:#fff; text-decoration:none; }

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
            <h2 class="mb-0" id="dashboardTitle">Panel In-Sport</h2>
            <div class="small-muted">Sistema de jerarquías: Estudiante · Profesor · Administrador</div>
          </div>
          <div class="d-flex gap-2 align-items-center mt-2 mt-md-0">
            <button id="btnNewPlanilla" class="btn btn-dark btn-sm">➕ Nueva Planilla</button>
            <button id="btnCalendar" class="btn btn-outline-light btn-sm">Calendario</button>
            <button id="btnMyPlanillas" class="btn btn-outline-light btn-sm">Mis Planillas</button>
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
      <div class="modal-content card-sport p-3">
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
          <div class="d-flex gap-2 mb-3">
            <input id="eventDate" type="date" class="form-control w-auto">
            <input id="eventTime" type="time" class="form-control w-auto">
            <input id="eventTitle" placeholder="vs Equipo Rival / Descripción" class="form-control">
            <button id="addEventBtn" class="btn btn-warning">Agregar</button>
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

  // seed sample users if none
  function seedUsers() {
    if (!localStorage.getItem(LS_USERS)) {
      const users = [
        { username:'admin', pass:'admin', role:'admin' },
        { username:'profesor', pass:'prof', role:'profesor' },
        { username:'estudiante', pass:'est', role:'estudiante' }
      ];
      localStorage.setItem(LS_USERS, JSON.stringify(users));
    }
  }
  seedUsers();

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
    document.getElementById('loginUser').value = '';
    document.getElementById('loginPass').value = '';
    loginModal.show();
  }

  document.getElementById('btnDoLogin').addEventListener('click', () => {
    const u = document.getElementById('loginUser').value.trim();
    const p = document.getElementById('loginPass').value;
    const user = loadUsers().find(x => x.username === u && x.pass === p);
    if (!user) { alert('Usuario o contraseña incorrecta'); return; }
    currentUser = { username: user.username, role: user.role };
    loginModal.hide();
    refreshUI();
  });

  btnLogout.addEventListener('click', () => {
    currentUser = null;
    showLogin();
  });

  btnOpenRegister.addEventListener('click', () => {
    usersModal.show();
    renderUsersList();
  });

  /* ======= initial login on load ======= */
  window.addEventListener('load', () => {
    showLogin();
    renderPlanillas();
    renderCalendarMini();
    renderUpcoming();
  });

  function refreshUI() {
    usuarioInfo.innerHTML = `${currentUser.username} • <span class="small-muted">${currentUser.role}</span>`;
    renderPlanillas();
    renderCalendarMini();
    renderUpcoming();
  }

  /* ======= PLANILLAS (CRUD in localStorage) ======= */
  const planillasContainer = document.getElementById('planillasContainer');
  document.getElementById('btnNewPlanilla').addEventListener('click', () => openPlanillaModal());
  document.getElementById('btnMyPlanillas').addEventListener('click', () => filterMyPlanillas());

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
      col.className = 'col-md-4';
      col.innerHTML = `
        <div class="card-sport p-3 planilla-card" data-id="${p.id}">
          <div class="d-flex gap-2 align-items-center">
            <img src="${p.capitanFoto || ''}" onerror="this.style.display='none'" class="player-photo">
            <div>
              <div class="fw-bold">${p.equipo}</div>
              <div class="small-muted">Capitán: ${p.capitanNombre} · Curso: ${p.curso}</div>
              <div class="small-muted">Creada por: ${p.owner}</div>
            </div>
          </div>
        </div>`;
      col.querySelector('.planilla-card').addEventListener('click', () => openPlanillaModal(p.id));
      planillasContainer.appendChild(col);
    });
  }

  function filterMyPlanillas(){
    if(!currentUser) return;
    if(currentUser.role === 'estudiante') renderPlanillas(currentUser.username);
    else renderPlanillas();
  }

  // open modal: if id passed -> load and allow edit according to role; else new
  function openPlanillaModal(id=null) {
    if(!currentUser){ alert('Inicia sesión'); showLogin(); return; }

    resetPlanillaModal();
    const saveBtn = document.getElementById('savePlanillaBtn');
    const deleteBtn = document.getElementById('deletePlanillaBtn');

    if (id) {
      const p = loadPlanillas().find(x=>x.id===id);
      if (!p) return;
      document.getElementById('planillaModalTitle').innerText = `Planilla — ${p.equipo}`;
      loadPlanillaToModal(p);

      // permissions: students can view only if they are owner; else no edit
      if (currentUser.role === 'estudiante' && p.owner !== currentUser.username) {
        setModalReadOnly(true);
      } else if (currentUser.role === 'profesor' || currentUser.role === 'admin') {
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
    document.getElementById('clearCapFirma').disabled = flag;
  }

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
    const all = loadPlanillas().filter(x=>x.id!==id);
    savePlanillas(all);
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
        if (currentUser.role === 'estudiante' && p.owner !== currentUser.username) { alert('No tienes permiso para editar'); return; }
        all[idx] = { ...p, equipo, curso, capitanNombre:capNombre, capitanDoc:document.getElementById('p_capitanDoc').value, capitanFoto:capFoto, capitanFirma:capFirmaData, players };
      }
    } else {
      const newId = 'p_' + Date.now().toString(36);
      const owner = currentUser ? currentUser.username : 'anon';
      all.push({ id:newId, equipo, curso, owner, capitanNombre:capNombre, capitanDoc:document.getElementById('p_capitanDoc').value, capitanFoto:capFoto, capitanFirma:capFirmaData, players });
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
    canvas.addEventListener('mousedown', e=>{ drawing=true; ctx.beginPath(); ctx.moveTo(e.offsetX,e.offsetY); });
    canvas.addEventListener('mousemove', e=>{ if(!drawing) return; ctx.lineTo(e.offsetX,e.offsetY); ctx.stroke(); });
    canvas.addEventListener('mouseup', ()=>drawing=false);
    canvas.addEventListener('mouseleave', ()=>drawing=false);

    tr.querySelector('.btn-clear').addEventListener('click', ()=> ctx.clearRect(0,0,canvas.width,canvas.height));
    tr.querySelector('.btn-remove').addEventListener('click', ()=>{ tr.remove(); playersCount--; });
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
  }

  // preview capitan foto and signature setup
  document.getElementById('p_capitanFoto').addEventListener('change', e=>{
    const f = e.target.files[0]; if(!f) return;
    const reader = new FileReader(); reader.onload=ev=>{ const img = document.getElementById('previewCap'); img.src = ev.target.result; img.classList.remove('d-none'); }; reader.readAsDataURL(f);
  });

  // cap signature canvas
  (function setupCapFirma(){
    const c = document.getElementById('capFirmaCanvas'); const ctx = c.getContext('2d'); let drawing=false;
    c.addEventListener('mousedown', e=>{ drawing=true; ctx.beginPath(); ctx.moveTo(e.offsetX,e.offsetY); });
    c.addEventListener('mousemove', e=>{ if(!drawing) return; ctx.lineTo(e.offsetX,e.offsetY); ctx.stroke(); });
    c.addEventListener('mouseup', ()=>drawing=false);
    c.addEventListener('mouseleave', ()=>drawing=false);
    document.getElementById('clearCapFirma').addEventListener('click', ()=>ctx.clearRect(0,0,c.width,c.height));
  })();

  /* ======= CALENDAR / EVENTS ======= */
  document.getElementById('btnCalendar').addEventListener('click', ()=> calendarModal.show());
  document.getElementById('addEventBtn').addEventListener('click', addEvent);

  function addEvent(){
    if(!currentUser) { alert('Inicia sesión'); return; }
    // permission: only profesor/admin can add
    if(currentUser.role === 'estudiante') { alert('No tienes permiso para agregar eventos'); return; }

    const date = document.getElementById('eventDate').value;
    const time = document.getElementById('eventTime').value;
    const title = document.getElementById('eventTitle').value.trim();
    if(!date || !title) { alert('Seleccione fecha y escriba título'); return; }
    const all = loadEvents();
    all.push({ id:'e_'+Date.now().toString(36), date, time, title, createdBy:currentUser.username });
    saveEvents(all);
    document.getElementById('eventTitle').value='';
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
        const del = document.createElement('button'); del.className='btn btn-sm btn-outline-danger ms-2'; del.innerText='Eliminar';
        del.onclick = ()=>{ if(confirm('Eliminar evento?')){ const remaining = loadEvents().filter(x=>x.id!==ev.id); saveEvents(remaining); renderEventsList(); renderUpcoming(); renderCalendarMini(); } };
        actions.appendChild(del);
        div.appendChild(actions);
      }
      container.appendChild(div);
    });
  }

  function renderUpcoming(){
    const all = loadEvents();
    const up = all.filter(e=> e.date >= todayISO()).sort((a,b)=> a.date.localeCompare(b.date)).slice(0,5);
    const container = document.getElementById('upcomingEvents'); container.innerHTML='';
    if(up.length===0){ container.innerHTML='<div class="small-muted">No hay eventos próximos</div>'; return; }
    up.forEach(ev=>{
      const a = document.createElement('div');
      a.innerHTML = `<div class="event-pill">${ev.date} ${ev.time||''} — ${ev.title}</div>`;
      container.appendChild(a);
    });
  }

  function todayISO(){ const d=new Date(); return d.toISOString().slice(0,10); }

  // small calendar: show current month with events marked
  function renderCalendarMini(){
    const grid = document.getElementById('calendarGrid');
    const now = new Date();
    const year = now.getFullYear(), month = now.getMonth();
    const firstDay = new Date(year,month,1).getDay(); // 0-6 (Sun-Sat)
    const daysInMonth = new Date(year,month+1,0).getDate();
    const events = loadEvents().reduce((acc,e)=>{ acc[e.date]=(acc[e.date]||[]).concat(e); return acc; },{});

    let html = '<div class="mb-2 small-muted">Mes: ' + now.toLocaleString('es-ES',{month:'long', year:'numeric'}) + '</div>';
    html += '<div class="row row-cols-7 g-2">';
    const weekNames = ['D','L','M','M','J','V','S'];
    for(const w of weekNames) html += `<div class="text-center small text-white">${w}</div>`;

    // blanks
    for(let i=0;i<firstDay;i++) html += '<div></div>';

    for(let d=1; d<=daysInMonth; d++){
      const iso = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
      const evs = events[iso] || [];
      html += `<div class="calendar-day">
                <div><b>${d}</b></div>
                ${evs.slice(0,2).map(e=>`<div class="event-pill">${e.time||''} ${escapeHtml(e.title)}</div>`).join('')}
               </div>`;
    }
    html += '</div>';
    grid.innerHTML = html;
  }

  function escapeHtml(s){ return s.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;'); }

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
  document.getElementById('calendarModal').addEventListener('shown.bs.modal', ()=> renderEventsList());

  // initial events render
  renderEventsList();

  </script>
</body>
</html>
