<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - InSport</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ff6600, #000000);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      background: rgba(255,255,255,0.9);
      border-radius: 15px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.4);
      color: black;
    }
  </style>
</head>
<body>
  <div class="card p-4" style="width: 350px;">
    <h3 class="text-center mb-3">Iniciar Sesión</h3>

    <?php if(session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

  <form method="post" action="<?= base_url('inicioseccion/autenticar') ?>">
      <div class="mb-3">
        <label class="form-label">Usuario</label>
        <input type="text" name="nombrecapitan" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="contrasena" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>
  </div>
</body>
</html>
