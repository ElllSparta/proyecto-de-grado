<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InSport - Iniciar sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ff6600, #000000);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      background: rgba(255, 255, 255, 0.95);
      color: #000;
      border-radius: 15px;
      box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.4);
      padding: 25px;
    }
    .btn-login {
      background-color: #ff6600;
      border: none;
    }
    .btn-login:hover {
      background-color: #e65c00;
    }
  </style>
</head>
<body>
  <div class="card text-center" style="width: 22rem;">
    <h3 class="fw-bold mb-3">Inicia sesión</h3>

    <?php if(session()->getFlashdata('error')): ?>
      <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('planillas/login') ?>" method="post">
      <div class="mb-3">
        <label for="nombrecapitan" class="form-label">Usuario (Capitán o Profesor)</label>
        <input type="text" class="form-control" name="nombrecapitan" required>
      </div>
      <div class="mb-3">
        <label for="contraseña" class="form-label">Contraseña</label>
        <input type="password" class="form-control" name="contraseña" required>
      </div>
      <button type="submit" class="btn btn-login w-100">Entrar</button>
    </form>

    <div class="mt-3">
      <a href="<?= base_url('registro') ?>" class="text-decoration-none">¿No tienes cuenta? Regístrate aquí</a>
    </div>
  </div>
</body>
</html>
