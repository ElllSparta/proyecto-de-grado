<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>InSport -Creacion-planillas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ff6600, #000000);
      background-size: 200% 200%;
      animation: moveBG 10s ease infinite;
      min-height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      flex-direction: column;
    }

    @keyframes moveBG {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    h1 {
      font-weight: 700;
      color: #fff;
      text-transform: uppercase;
      letter-spacing: 2px;
      text-align: center;
      margin: 100px 0 30px;
    }

    .card-sport {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.4);
      margin-bottom: 20px;
    }

    .planilla-card {
      cursor: pointer;
      transition: transform 0.2s;
    }
    .planilla-card:hover {
      transform: scale(1.05);
    }

    footer {
      margin-top: auto;
      text-align: center;
      color: #fff;
      font-size: 14px;
      padding: 15px 0;
    }

    .player-photo {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 50%;
    }

    canvas {
      border: 1px solid #ccc;
      border-radius: 5px;
      cursor: crosshair;
      background: #fff;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-dark bg-dark shadow-sm fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">
        ⚽ In-Sport
      </a>
    </div>
  </nav>

  <h1>Planillas Deportivas</h1>

  <div class="container">
    <button class="btn btn-warning mb-4" data-bs-toggle="modal" data-bs-target="#planillaModal">
      ➕ Nueva Planilla
    </button>
    <div id="planillasContainer" class="row g-3">
      <!-- Aquí se mostrarán las planillas guardadas -->
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="planillaModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header bg-dark text-white">
          <h5 class="modal-title">Crear Planilla</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          <!-- Datos del Capitán -->
          <div class="card-sport">
            <h5>Datos del Capitán</h5>
            <div class="row g-3">
              <div class="col-12">
                <label>Nombre del Equipo</label>
                <input type="text" id="nombreEquipo" class="form-control">
              </div>
              <div class="col-md-6">
                <label>Nombre Completo</label>
                <input type="text" id="capitanNombre" class="form-control">
              </div>
              <div class="col-md-3">
                <label>Curso</label>
                <input type="text" id="capitanCurso" class="form-control">
              </div>
              <div class="col-md-3">
                <label>Documento</label>
                <input type="text" id="capitanDocumento" class="form-control">
              </div>
              <div class="col-md-6">
                <label>Foto</label>
                <input type="file" id="capitanFoto" class="form-control" accept="image/*">
                <img id="previewCapitan" class="player-photo mt-2 d-none">
              </div>
              <div class="col-md-6">
                <label>Firma</label><br>
                <canvas id="capitanFirma" width="300" height="100"></canvas><br>
                <button class="btn btn-warning btn-sm mt-2" id="limpiarFirmaCapitan">Limpiar</button>
              </div>
            </div>
          </div>

          <!-- Jugadores -->
          <div class="card-sport">
            <h5>Jugadores (máximo 6)</h5>
            <table class="table table-bordered align-middle">
              <thead>
                <tr>
                  <th>Foto</th>
                  <th>Nombre</th>
                  <th>Curso</th>
                  <th>Documento</th>
                  <th>Firma</th>
                  <th>Acción</th>
                </tr>
              </thead>
              <tbody id="jugadoresTable"></tbody>
            </table>
            <button id="addJugador" class="btn btn-success btn-sm">➕ Agregar Jugador</button>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-primary" id="guardarPlanilla">Guardar Planilla</button>
        </div>
      </div>
    </div>
  </div>

  <footer>
    © 2025 InSport - Pasión por el deporte ⚽
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const jugadoresTable = document.getElementById("jugadoresTable");
    const addJugadorBtn = document.getElementById("addJugador");
    let jugadoresCount = 0;

    function crearCanvasFirma(canvas, limpiarBtn) {
      const ctx = canvas.getContext("2d");
      let dibujando = false;

      const startDraw = (e) => { dibujando = true; ctx.beginPath(); ctx.moveTo(e.offsetX, e.offsetY); };
      const draw = (e) => { if (!dibujando) return; ctx.lineTo(e.offsetX, e.offsetY); ctx.stroke(); };
      const stopDraw = () => { dibujando = false; };

      canvas.addEventListener("mousedown", startDraw);
      canvas.addEventListener("mousemove", draw);
      canvas.addEventListener("mouseup", stopDraw);
      canvas.addEventListener("mouseleave", stopDraw);

      limpiarBtn.addEventListener("click", () => ctx.clearRect(0, 0, canvas.width, canvas.height));
    }

    // Firma del capitán
    crearCanvasFirma(document.getElementById("capitanFirma"), document.getElementById("limpiarFirmaCapitan"));

    // Preview foto capitán
    document.getElementById("capitanFoto").addEventListener("change", (e) => {
      const file = e.target.files[0];
      const preview = document.getElementById("previewCapitan");
      if (file) {
        const reader = new FileReader();
        reader.onload = (ev) => {
          preview.src = ev.target.result;
          preview.classList.remove("d-none");
        };
        reader.readAsDataURL(file);
      }
    });

    // Agregar jugador
    addJugadorBtn.addEventListener("click", () => {
      if (jugadoresCount >= 6) {
        alert("Máximo 6 jugadores.");
        return;
      }
      jugadoresCount++;
      const row = document.createElement("tr");
      const playerId = "firmaJugador" + jugadoresCount;

      row.innerHTML = `
        <td>
          <input type="file" accept="image/*" class="form-control form-control-sm jugadorFoto">
          <img class="player-photo mt-1 d-none">
        </td>
        <td><input type="text" class="form-control form-control-sm" placeholder="Nombre"></td>
        <td><input type="text" class="form-control form-control-sm" placeholder="Curso"></td>
        <td><input type="text" class="form-control form-control-sm" placeholder="Documento"></td>
        <td>
          <canvas id="${playerId}" width="150" height="60"></canvas><br>
          <button class="btn btn-warning btn-sm limpiar">Limpiar</button>
        </td>
        <td><button class="btn btn-danger btn-sm eliminar">❌</button></td>
      `;

      jugadoresTable.appendChild(row);

      // Preview foto jugador
      const inputFoto = row.querySelector(".jugadorFoto");
      const preview = row.querySelector("img");
      inputFoto.addEventListener("change", (e) => {
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = (ev) => {
            preview.src = ev.target.result;
            preview.classList.remove("d-none");
          };
          reader.readAsDataURL(file);
        }
      });

      // Firma jugador
      crearCanvasFirma(row.querySelector("canvas"), row.querySelector(".limpiar"));

      // Eliminar jugador
      row.querySelector(".eliminar").addEventListener("click", () => {
        row.remove();
        jugadoresCount--;
      });
    });

    // Helpers para localStorage (misma key que usa interfaz)
    const LS_PLANILLAS = 'insport_planillas_v1';
    function loadPlanillas() { return JSON.parse(localStorage.getItem(LS_PLANILLAS) || '[]'); }
    function savePlanillas(list) { localStorage.setItem(LS_PLANILLAS, JSON.stringify(list)); }

    // Guardar planilla y persistir en localStorage para que aparezca en interfaz
    document.getElementById("guardarPlanilla").addEventListener("click", () => {
      const equipo = document.getElementById("nombreEquipo").value || '';
      const nombre = document.getElementById("capitanNombre").value;
      const curso = document.getElementById("capitanCurso").value;
      if (!nombre || !curso) {
        alert("Completa al menos los datos del capitán");
        return;
      }

      // capitan foto
      const previewCap = document.getElementById('previewCapitan');
      const capFoto = (previewCap && !previewCap.classList.contains('d-none')) ? previewCap.src : '';
      // cap firma
      const capCanvas = document.getElementById('capitanFirma');
      const capFirma = capCanvas ? capCanvas.toDataURL() : '';

      // players
      const players = [];
      const rows = document.querySelectorAll('#jugadoresTable tr');
      rows.forEach(r => {
        const foto = r.querySelector('img') && !r.querySelector('img').classList.contains('d-none') ? r.querySelector('img').src : '';
        const nombreP = r.querySelector('input[type="text"]') ? r.querySelector('input[type="text"]').value : '';
        const cursoP = r.querySelectorAll('input[type="text"]')[1] ? r.querySelectorAll('input[type="text"]')[1].value : '';
        const docP = r.querySelectorAll('input[type="text"]')[2] ? r.querySelectorAll('input[type="text"]')[2].value : '';
        const canvas = r.querySelector('canvas');
        const firma = canvas ? canvas.toDataURL() : '';
        players.push({ foto, nombre: nombreP, curso: cursoP, doc: docP, firma });
      });

      const all = loadPlanillas();
      const newId = 'p_' + Date.now().toString(36);
      const planilla = {
        id: newId,
        equipo: equipo || nombre,
        curso,
        owner: 'creacion',
        capitanNombre: nombre,
        capitanDoc: document.getElementById('capitanDocumento').value || '',
        capitanFoto: capFoto,
        capitanFirma: capFirma,
        players: players,
        editable: false, // marcar como no editable desde interfaz
        source: 'creacion'
      };
      all.push(planilla);
      savePlanillas(all);

      // mostrar en la vista actual (opcional)
      const container = document.getElementById("planillasContainer");
      const col = document.createElement("div");
      col.classList.add("col-md-3");
      col.innerHTML = `
        <div class="card-sport">
          <h5>${planilla.equipo}</h5>
          <p>Curso: ${planilla.curso}</p>
        </div>
      `;
      container.appendChild(col);

      // Cerrar modal
      const modal = bootstrap.Modal.getInstance(document.getElementById("planillaModal"));
      modal.hide();
    });
  </script>
</body>
</html>

