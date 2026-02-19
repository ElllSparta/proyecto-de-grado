<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>InSport - Iniciar Sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>

  <body class="bg-dark d-flex align-items-center justify-content-center vh-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-5">
          <div class="card shadow p-4">
            <div class="text-center mb-3">
              <img src="https://cdn-icons-png.flaticon.com/512/1165/1165187.png" alt="logo" width="80">
              <h3 class="mt-2 fw-bold text-dark">Iniciar Sesión</h3>
              <p class="text-muted">Accede con tus credenciales</p>
            </div>

            <!-- 🔽 AQUÍ ESTÁ EL FORMULARIO QUE ENVÍA A inicioseccion/autenticar -->
            <form action="<?= base_url('inicioseccion/autenticar') ?>" method="post">
              <div class="mb-3">
                <label class="form-label">Usuario Capitán</label>
                <input type="text" name="nombrecapitan" class="form-control" placeholder="Escribe tu nombre" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="contrasena" class="form-control" placeholder="Escribe tu contrasena" required>
              </div>

              <div class="d-grid mt-3">
                <button type="submit" class="btn btn-warning">Ingresar</button>
              </div>
            </form>

            <div class="text-center mt-3">
              <small>¿No tienes cuenta? <a href="<?= base_url('registro') ?>" class="text-decoration-none">Regístrate aquí</a></small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

