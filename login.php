<?php

$proxy = "proxy.php?endpoint=";
$endpoint = "http://20.118.187.89:14820/login/";
$proxyUrl = $proxy . urlencode($endpoint);
$type = "error";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario = $_POST['correo'] ?? '';
  $password = $_POST['password'] ?? '';

  $curl = curl_init();

  curl_setopt_array($curl, [
    CURLOPT_PORT => "14820",
    CURLOPT_URL => "http://20.118.187.89:14820/login/",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "post",
    CURLOPT_POSTFIELDS => json_encode([
      'usuario' => $usuario,
      'password' => $password
    ]),
    CURLOPT_HTTPHEADER => [
      "Accept: */*",
      "Accept-Encoding: gzip, deflate",
      "Cache-Control: no-cache",
      "Connection: keep-alive",
      "Content-Type: application/json",
      "User-Agent: Fetch Client"
    ],
  ]);

  $response = curl_exec($curl);
  $err = curl_error($curl);

  curl_close($curl);

  $res_js = json_decode($response, true);
  $ok = $res_js["ok"] ?? "";

  if ($ok) {
    $_SESSION["user_id"] = $res_js["id_usuario"] ?? "";
    $_SESSION["correo"] = $usuario;

    header("HTTP/1.1 302 Moved Temporarily");
    header("Location: index.php");
    exit;
  } else {
    $msg = $res_js["msg"] ?? "";
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso al Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;600;700&family=Barlow+Condensed:wght@700;800&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --gold: #F5A800;
      --gold-dk: #C8880A;
      --dark: #1A1A1A;
      --gray: #2E2E2E;
      --gray-lt: #4A4A4A;
      --light: #F4F4F4;
      --white: #FFFFFF;
      --error: #E05252;
      --success: #4CAF50;
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Barlow', sans-serif;
      background: var(--dark);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }

    /* Fondo con patrón geométrico sutil */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        repeating-linear-gradient(45deg,
          transparent,
          transparent 40px,
          rgba(245, 168, 0, 0.03) 40px,
          rgba(245, 168, 0, 0.03) 41px),
        repeating-linear-gradient(-45deg,
          transparent,
          transparent 40px,
          rgba(245, 168, 0, 0.03) 40px,
          rgba(245, 168, 0, 0.03) 41px);
      pointer-events: none;
      z-index: 0;
    }

    /* Barra superior decorativa */
    .top-bar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--gold-dk), var(--gold), var(--gold-dk));
      z-index: 100;
    }

    /* Contenedor principal */
    .login-wrapper {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 440px;
      padding: 24px;
      animation: fadeUp 0.6s ease both;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(28px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Card */
    .card {
      background: #222222;
      border: 1px solid #333;
      border-radius: 16px;
      overflow: hidden;
      box-shadow:
        0 24px 64px rgba(0, 0, 0, 0.6),
        0 0 0 1px rgba(245, 168, 0, 0.08) inset;
    }

    /* Cabecera de la card */
    .card-header {
      background: linear-gradient(135deg, #2A2A2A 0%, #1E1E1E 100%);
      padding: 36px 40px 28px;
      text-align: center;
      border-bottom: 1px solid #2D2D2D;
      position: relative;
    }

    .card-header::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background: var(--gold);
      border-radius: 2px 2px 0 0;
    }

    .logo-circle {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: linear-gradient(145deg, var(--gold), var(--gold-dk));
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 16px;
      font-size: 28px;
      font-family: 'Barlow Condensed', sans-serif;
      font-weight: 800;
      color: var(--dark);
      letter-spacing: -1px;
    }

    .card-title {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 28px;
      font-weight: 800;
      color: var(--white);
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .card-subtitle {
      font-size: 13px;
      font-weight: 300;
      color: #888;
      margin-top: 6px;
      letter-spacing: 0.3px;
    }

    /* Cuerpo */
    .card-body {
      padding: 36px 40px;
    }

    /* Grupos de campo */
    .field-group {
      margin-bottom: 20px;
    }

    .field-label {
      display: block;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: #888;
      margin-bottom: 8px;
    }

    .field-wrap {
      position: relative;
    }

    .field-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #555;
      pointer-events: none;
      transition: color 0.2s;
    }

    .field-wrap:focus-within .field-icon {
      color: var(--gold);
    }

    input[type="email"],
    input[type="password"],
    input[type="text"] {
      width: 100%;
      background: #1A1A1A;
      border: 1.5px solid #333;
      border-radius: 10px;
      padding: 13px 14px 13px 44px;
      font-family: 'Barlow', sans-serif;
      font-size: 15px;
      color: var(--white);
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      -webkit-appearance: none;
    }

    input:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(245, 168, 0, 0.12);
    }

    input::placeholder {
      color: #555;
    }

    /* Toggle contraseña */
    .toggle-pass {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #555;
      cursor: pointer;
      padding: 4px;
      transition: color 0.2s;
      line-height: 1;
    }

    .toggle-pass:hover {
      color: var(--gold);
    }

    /* Botón submit */
    .btn-login {
      width: 100%;
      padding: 15px;
      background: linear-gradient(135deg, var(--gold), var(--gold-dk));
      border: none;
      border-radius: 10px;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 17px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--dark);
      cursor: pointer;
      margin-top: 8px;
      transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
      position: relative;
      overflow: hidden;
    }

    .btn-login::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(255, 255, 255, 0);
      transition: background 0.2s;
    }

    .btn-login:hover:not(:disabled) {
      transform: translateY(-2px);
    }

    .btn-login:active:not(:disabled) {
      transform: translateY(0);
    }

    .btn-login:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    /* Spinner dentro del botón */
    .spinner {
      display: none;
      width: 18px;
      height: 18px;
      border: 2.5px solid rgba(26, 26, 26, 0.3);
      border-top-color: var(--dark);
      border-radius: 50%;
      animation: spin 0.7s linear infinite;
      margin: 0 auto;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    /* Alerta de error / éxito */
    .alert {
      border-radius: 10px;
      padding: 12px 16px;
      font-size: 14px;
      font-weight: 400;
      margin-bottom: 20px;
      display: none;
      align-items: flex-start;
      gap: 10px;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-6px);
      }

      to {
        opacity: 1;
        transform: none;
      }
    }

    .alert.error {
      background: rgba(224, 82, 82, 0.12);
      border: 1px solid rgba(224, 82, 82, 0.3);
      color: #F08080;
    }

    .alert.success {
      background: rgba(76, 175, 80, 0.12);
      border: 1px solid rgba(76, 175, 80, 0.3);
      color: #81C784;
    }

    .alert.show {
      display: flex;
    }

    .alert-icon {
      font-size: 16px;
      flex-shrink: 0;
      margin-top: 1px;
    }

    /* Footer */
    .card-footer {
      padding: 16px 40px 24px;
      text-align: center;
      border-top: 1px solid #2A2A2A;
    }

    .footer-text {
      font-size: 12px;
      color: #555;
      letter-spacing: 0.3px;
    }

    /* Responsive */
    @media (max-width: 480px) {

      .card-header,
      .card-body {
        padding-left: 28px;
        padding-right: 28px;
      }

      .card-footer {
        padding-left: 28px;
        padding-right: 28px;
      }
    }
  </style>
</head>

<body>

  <div class="top-bar"></div>

  <div class="login-wrapper">
    <div class="card">

      <!-- Cabecera -->
      <div class="card-header">
        <div class="logo-circle"> Stx </div>
        <div class="card-title"> </div> <!--Portal de Aplicaciones -->
        <div class="card-subtitle"> </div> <!-- Sistema exclusivo para colaboradores de STX GROUP -->
      </div>

      <!-- Cuerpo del formulario -->
      <div class="card-body">

        <!-- Alerta dinámica -->
        <?php if (!$ok): ?>
          <div class="alert <?= htmlspecialchars($type ?? 'error') ?> show" id="alertBox" role="alert">
            <span class="alert-icon" id="alertIcon"><?= ($type ?? 'error') === 'error' ? '⚠' : '✓' ?></span>
            <span id="alertMsg"><?= htmlspecialchars($msg ?? '') ?></span>
          </div>
        <?php endif; ?>

        <form action="" method="POST">
          <!-- Correo -->
          <div class="field-group">
            <label class="field-label" for="correo">Correo</label>
            <div class="field-wrap">
              <svg class="field-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                <polyline points="22,6 12,13 2,6" />
              </svg>
              <input type="email" id="correo" name="correo" placeholder="" autocomplete="email" required>
            </div>
          </div>

          <!-- Contraseña -->
          <div class="field-group">
            <label class="field-label" for="">Contraseña</label>
            <div class="field-wrap">
              <svg class="field-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
              </svg>
              <input type="password" id="password" name="password" placeholder="" autocomplete="current-password"
                required>
            </div>
          </div>

          <!-- Botón -->
          <button class="btn-login submit" id="btnLogin" onclick="doLogin()">
            <span id="btnText">Ingresar</span>
            <div class="spinner" id="btnSpinner"></div>
          </button>
        </form>
      </div><!-- /card-body -->

      <div class="card-footer">
        <p class="footer-text"> </p> <!--stx group -->
      </div>

    </div><!-- /card -->
  </div><!-- /login-wrapper -->

  <script>
    document.addEventListener('keydown', e => {
      if (e.key === 'Enter') doLogin();
    });
  </script>

</body>

</html>