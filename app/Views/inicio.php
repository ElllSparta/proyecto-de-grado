<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>InSport - Inicio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #ff6600, #000000);
      background-size: 200% 200%;
      animation: moveBG 10s ease infinite;
      height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    @keyframes moveBG {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    .card-sport {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.4);
      transition: transform 0.3s ease;
    }

    .card-sport:hover {
      transform: translateY(-8px);
    }

    h1 {
      font-weight: 800;
      color: #ff6600;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    .btn-sport {
      background: #ff6600;
      color: #fff;
      font-weight: bold;
      padding: 12px 28px;
      border-radius: 30px;
      box-shadow: 0px 5px 15px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
    }

    .btn-sport:hover {
      background: #e65c00;
      transform: scale(1.1);
    }

    .icon-sport {
      font-size: 65px;
      color: #000000;
      margin-bottom: 15px;
    }

    footer {
      position: absolute;
      bottom: 10px;
      width: 100%;
      text-align: center;
      color: #fff;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#"><i class="fa-solid fa-futbol"></i> In-Sport</a>
    </div>
  </nav>

  <!-- Contenido -->
  <div class="d-flex justify-content-center align-items-center" style="height: 85vh;">
    <div class="card-sport text-center">
      <i class="fa-solid fa-futbol icon-sport"></i>
      <h1>Inicio</h1>
      <p class="text-muted">Bienvenido a <b>In-Sport</b>, ⚽</p>
      <button class="btn btn-sport" onclick="window.location.href='registro'">Ingresar</button>

    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>© 2025 InSport - Pasión por el deporte</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



