<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InSport - Registro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      body {
        background: linear-gradient(135deg, #ff6600, #000000);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', sans-serif;
      }
      .card {
        border-radius: 15px;
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.4);
      }
      .btn-primary {
        background-color: #ff6600;
        border: none;
      }
      .btn-primary:hover {
        background-color: #e65c00;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card p-4">
            <div class="text-center mb-3">
              <img src="https://cdn-icons-png.flaticon.com/512/1165/1165187.png" alt="logo" width="80">
              <h3 class="mt-2 text-dark fw-bold">Registro In-Sport</h3>
              <p class="text-muted">Selecciona tu categoría y completa los datos</p>
            </div>

            <form action="<?= base_url('registrar') ?>" method="post">
              <div class="mb-3">
                <label class="form-label">Categoría</label>
                <select class="form-select" id="categoria" name="rol" onchange="mostrarCampos()">
                  <option selected disabled>Selecciona...</option>
                  <option value="profesor">Profesor</option>
                  <option value="capitan">Estudiante (Capitán)</option>
                </select>
              </div>

              <div id="campos-dinamicos"></div>

              <div class="d-grid mt-3">
                <button type="submit" class="btn btn-primary">Registrarme</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script>
      function mostrarCampos() {
        let categoria = document.getElementById("categoria").value;
        let contenedor = document.getElementById("campos-dinamicos");

        if (categoria === "profesor") {
            contenedor.innerHTML = `
            <div class="mb-3">
              <label class="form-label">Nombre completo</label>
              <input type="text" class="form-control" name="nombrecapitan" placeholder="Nombre completo del profesor">
            </div>
            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" class="form-control" name="contrasena" placeholder="Crea tu contraseña">
            </div>
            <div class="mb-3">
              <label class="form-label">Curso</label>
              <input type="text" class="form-control" name="curso" placeholder="Ej: Docente de Educación Física">
            </div>
          `;
        } else if (categoria === "capitan") {
          contenedor.innerHTML = `
            <div class="mb-3">
              <label class="form-label">Nombre del Capitán</label>
              <input type="text" class="form-control" name="nombrecapitan" placeholder="Nombre completo">
            </div>
            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" class="form-control" name="contrasena" placeholder="Crea tu contraseña">
            </div>
            <div class="mb-3">
              <label class="form-label">Curso</label>
              <input type="text" class="form-control" name="curso" placeholder="Ej: 901">
            </div>
          `;
        } else {
          contenedor.innerHTML = "";
        }
      }
    </script>
  </body>
</html>
