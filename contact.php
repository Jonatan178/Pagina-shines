<?php
function sanitize($value) {
  return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.html');
  exit;
}

// Configura aquí tu servidor SMTP real.
// Si usas Gmail, necesitas contraseña de aplicación y TLS en el puerto 587.
$smtp_host = 'smtp.gmail.com';
$smtp_port = 587;
$smtp_secure = 'tls';
$smtp_user = 'jonatanagus1@gmail.com';
$smtp_pass = 'Dragones178';

$to = 'jonatanagus1@gmail.com';
$subject = 'Solicitud de evaluación - ALBKAR';
$name = sanitize($_POST['Nombre'] ?? '');
$phone = sanitize($_POST['Teléfono'] ?? '');
$message = sanitize($_POST['Mensaje'] ?? '');

$body = "Nueva solicitud de evaluación:\n\n";
$body .= "Nombre: $name\n";
$body .= "Teléfono: $phone\n";
$body .= "Mensaje:\n$message\n";

$from = $smtp_user;
$fromName = 'ALBKAR';
$debug = '';

function smtp_send($smtp_host, $smtp_port, $smtp_secure, $smtp_user, $smtp_pass, $from, $fromName, $to, $subject, $body, &$debug) {
  $transport = 'tcp://' . $smtp_host . ':' . $smtp_port;
  $timeout = 30;
  $socket = stream_socket_client($transport, $errno, $errstr, $timeout);
  if (!$socket) {
    $debug .= "Socket error: [$errno] $errstr\n";
    return false;
  }

  $getResponse = function() use ($socket, &$debug) {
    $response = '';
    while ($line = fgets($socket, 515)) {
      $response .= $line;
      $debug .= "S: $line";
      if (isset($line[3]) && $line[3] === ' ') {
        break;
      }
    }
    return $response;
  };

  $sendCommand = function($command) use ($socket, &$debug) {
    fwrite($socket, $command . "\r\n");
    $debug .= "C: $command\n";
  };

  $response = $getResponse();
  if (strpos($response, '220') !== 0) {
    fclose($socket);
    return false;
  }

  $hostname = gethostname() ?: 'localhost';
  $sendCommand("EHLO $hostname");
  $response = $getResponse();
  if (strpos($response, '250') !== 0) {
    fclose($socket);
    return false;
  }

  if ($smtp_secure === 'tls') {
    $sendCommand('STARTTLS');
    $response = $getResponse();
    if (strpos($response, '220') !== 0) {
      fclose($socket);
      return false;
    }
    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
      fclose($socket);
      return false;
    }
    $sendCommand("EHLO $hostname");
    $response = $getResponse();
    if (strpos($response, '250') !== 0) {
      fclose($socket);
      return false;
    }
  }

  $sendCommand('AUTH LOGIN');
  $getResponse();
  $sendCommand(base64_encode($smtp_user));
  $getResponse();
  $sendCommand(base64_encode($smtp_pass));
  $response = $getResponse();
  if (strpos($response, '235') !== 0) {
    fclose($socket);
    return false;
  }

  $sendCommand('MAIL FROM: <' . $from . '>');
  $response = $getResponse();
  if (strpos($response, '250') !== 0) {
    fclose($socket);
    return false;
  }

  $sendCommand('RCPT TO: <' . $to . '>');
  $response = $getResponse();
  if (strpos($response, '250') !== 0 && strpos($response, '251') !== 0) {
    fclose($socket);
    return false;
  }

  $sendCommand('DATA');
  $response = $getResponse();
  if (strpos($response, '354') !== 0) {
    fclose($socket);
    return false;
  }

  $headers = [];
  $headers[] = 'From: ' . $fromName . ' <' . $from . '>';
  $headers[] = 'Reply-To: ' . $from;
  $headers[] = 'MIME-Version: 1.0';
  $headers[] = 'Content-Type: text/plain; charset=UTF-8';
  $headers[] = 'Content-Transfer-Encoding: 8bit';
  $headers[] = 'Subject: ' . $subject;
  $headers[] = 'To: ' . $to;
  $headers[] = 'Date: ' . date('r');

  $message = implode("\r\n", $headers) . "\r\n\r\n" . $body . "\r\n.\r\n";
  $sendCommand($message);
  $response = $getResponse();
  if (strpos($response, '250') !== 0) {
    fclose($socket);
    return false;
  }

  $sendCommand('QUIT');
  fclose($socket);
  return true;
}

$sent = smtp_send($smtp_host, $smtp_port, $smtp_secure, $smtp_user, $smtp_pass, $from, $fromName, $to, $subject, $body, $debug);

if ($sent) {
  header('Location: index.html?status=success#contacto');
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Error de envío | ALBKAR</title>
  <style>
    body { margin: 0; font-family: Inter, system-ui, sans-serif; background: #f8fafc; color: #0f172a; }
    .page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
    .message-card { max-width: 700px; width: 100%; background: #ffffff; border-radius: 24px; padding: 2rem; box-shadow: 0 24px 80px rgba(15,23,42,0.12); border: 1px solid rgba(15,23,42,0.08); }
    h1 { margin-top: 0; font-size: 2rem; }
    p { color: #475569; line-height: 1.7; }
    pre { background: #f3f4f6; border-radius: 16px; padding: 1rem; overflow-x: auto; color: #0f172a; }
    a { display: inline-flex; margin-top: 1.5rem; color: #ffffff; background: #0f172a; padding: 0.95rem 1.5rem; border-radius: 999px; text-decoration: none; }
  </style>
</head>
<body>
  <main class="page">
    <section class="message-card">
      <h1>No se pudo enviar la solicitud</h1>
      <p>El envío automático falló. Revisa tu configuración SMTP y los datos de acceso.</p>
      <p>Tu mensaje no ha sido enviado. Copia los datos y revisa tus credenciales SMTP.</p>
      <pre><?php echo htmlspecialchars($debug, ENT_QUOTES, 'UTF-8'); ?></pre>
      <a href="index.html">Volver a la página</a>
    </section>
  </main>
</body>
</html>


