<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$correo = htmlspecialchars($_SESSION['correo']);
?>

<?php
// index.php con efectos avanzados en logo y contorno animado
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>STX GROUP - Portal de Aplicaciones</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('app_fondo_02.png') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      text-align: center;
      padding: 60px 20px 20px;
      background-color: rgba(0, 0, 0, 0.4);
    }

    header h1 {
      font-size: 2.5em;
      margin-bottom: 10px;
    }

    header p {
      font-size: 1.2em;
      color: #ddd;
    }

    .apps-container {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      padding: 40px 20px;
      gap: 30px;
    }

    .app-card {
      position: relative;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border-radius: 16px;
      padding: 30px 20px;
      width: 300px;
      text-align: center;
      color: #000;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
      animation: fadeInUp 0.6s ease both;
      overflow: hidden;
      z-index: 1;
    }

    .app-card::before {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: 16px;
      padding: 2px;
      background: linear-gradient(130deg, transparent, #000, transparent);
      background-size: 200% 200%;
      animation: borderMove 2.5s linear infinite;
      z-index: 0;
      mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
      -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
      mask-composite: exclude;
      -webkit-mask-composite: destination-out;
    }

    .app-card:hover {
      transform: translateY(-8px);
      background-color: rgba(255, 255, 255, 0.12);
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
    }

    .app-card img {
      width: 80px;
      height: 80px;
      margin-bottom: 15px;
      transition: transform 0.3s ease;
      z-index: 2;
      position: relative;
    }

    .app-card:hover img {
      animation: pulse 1.8s ease-in-out infinite;
    }

    .app-card h2 {
      margin-bottom: 10px;
      font-size: 1.6em;
      color: #000;
      z-index: 2;
      position: relative;
    }

    .app-card p {
      font-size: 0.95em;
      margin-bottom: 20px;
      color: #222;
      z-index: 2;
      position: relative;
    }

    .app-card a {
      display: inline-block;
      padding: 10px 20px;
      background: url('app_fondo_01.png') no-repeat center center;
      background-size: cover;
      color: #000;
      font-weight: bold;
      border-radius: 8px;
      text-decoration: none;
      border: 1px solid #fff;
      transition: filter 0.3s ease, transform 0.2s, box-shadow 0.3s ease;
      margin-top: 15px;
      z-index: 2;
      position: relative;
    }

    .app-card a:hover {
      filter: brightness(1.1);
      transform: scale(1.03);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    footer {
      margin-top: auto;
      padding: 20px;
      text-align: center;
      color: #ccc;
      font-size: 0.9em;
      background-color: rgba(0, 0, 0, 0.3);
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes pulse {
      0% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.1);
      }

      100% {
        transform: scale(1);
      }
    }

    @keyframes borderMove {
      0% {
        background-position: 0% 50%;
      }

      100% {
        background-position: 200% 50%;
      }
    }

    @media (max-width: 768px) {
      .apps-container {
        flex-direction: column;
        align-items: center;
      }

      .app-card {
        width: 90%;
      }
    }
  </style>
</head>

<body>

  <header>
    <h1>Portal de Aplicaciones</h1>
    <p>Sistema exclusivo para colaboradores de las empresas de STX GROUP</p>
  </header>

  <?php if ($_SESSION['permisos']['tickets'] === 1): ?>
    <div class="apps-container">
      <div class="app-card">
        <img src="app_tickets.png" alt="Logo Tickets">
        <h2>Tickets</h2>
        <p>Gestión y seguimiento de solicitudes internas.</p>
        <a href="https://tickets.app-setramex.com/">Ingresar</a>
      </div>
    <?php endif; ?>

    <?php if ($_SESSION['permisos']['Argos'] === 1): ?>
      <div class="app-card">
        <img src="app_argos.png" alt="Logo Argos">
        <h2>Proyecto Argos</h2>
        <p>Sistema de gestión de tractocamiones: rendimiento, relenti y más.</p>
        <a href="https://argos.app-setramex.com/">Ingresar</a>
      </div>
    <?php endif; ?>

    <?php if ($_SESSION['permisos']['Balance'] === 1): ?>
      <div class="app-card">
        <img src="app_balances.png" alt="Logo Balance Directivo">
        <h2>Balance Directivo</h2>
        <p>Control total en cada nivel. Análisis claro para decisiones estratégicas.</p>
        <a href="https://balance-directivo.app-setramex.com/">Ingresar</a>
      </div>
    <?php endif; ?>
  </div>

  <a href="logout.php" class="btn-logout">Cerrar sesión</a>

  <footer>
    &copy; <?php echo date("Y"); ?> STX GROUP | Todos los derechos reservados
  </footer>

</body>

</html>