<?php
// ============================================================
// app/core/Mailer.php  –  PHPMailer wrapper
// ============================================================

class Mailer
{
  /**
   * Envía notificación de programación al cliente.
   * Requiere PHPMailer en /vendor/phpmailer/phpmailer/src/
   */
  public static function sendProgramacion(
    string $toEmail,
    string $toName,
    array $solicitud,
    array $programacion,
    array $obra,
    array $vehiculo
  ): bool {
    $phpmailerSrc = ROOT_PATH . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
    if (!file_exists($phpmailerSrc)) {
      error_log('[Mailer] PHPMailer no encontrado en ' . $phpmailerSrc);
      return false;
    }

    require_once $phpmailerSrc;
    require_once ROOT_PATH . '/vendor/phpmailer/phpmailer/src/SMTP.php';
    require_once ROOT_PATH . '/vendor/phpmailer/phpmailer/src/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
      $mail->isSMTP();
      $mail->Host = SMTP_HOST;
      $mail->SMTPAuth = true;
      $mail->Username = SMTP_USER;
      $mail->Password = SMTP_PASS;
      $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port = SMTP_PORT;
      $mail->CharSet = 'UTF-8';

      $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
      $mail->addAddress($toEmail, $toName);

      $mail->isHTML(true);
      $mail->Subject = 'Su solicitud #' . $solicitud['id'] . ' ha sido programada';

      $fechaFmt = date('d/m/Y', strtotime($programacion['fecha_programada']));
      $mail->Body = self::buildHtmlBody($toName, $solicitud, $programacion, $obra, $vehiculo, $fechaFmt);
      $mail->AltBody = "Estimado/a $toName, su solicitud #{$solicitud['id']} fue programada para el $fechaFmt con el vehiculo {$vehiculo['placa']}.";

      $mail->send();
      return true;
    } catch (\Exception $e) {
      error_log('[Mailer] Error al enviar: ' . $mail->ErrorInfo);
      return false;
    }
  }

  // ── WhatsApp/SMS hook (implementar con Twilio u otro proveedor) ──
  public static function sendWhatsapp(string $telefono, string $mensaje): bool
  {
    error_log("[WhatsApp hook] Para: $telefono | Msg: $mensaje");
    return false;
  }

  private static function buildHtmlBody(
    string $nombre,
    array $sol,
    array $prog,
    array $obra,
    array $veh,
    string $fecha
  ): string {
    // Pre-compute variables that cannot be inside heredoc
    $obsBlock = '';
    if (!empty($prog['observaciones'])) {
      $obsBlock = '<p><strong>Observaciones:</strong> ' . htmlspecialchars((string) $prog['observaciones']) . '</p>';
    }
    $smtpFrom = defined('SMTP_FROM') ? SMTP_FROM : 'no-reply@retorno.co';
    $solId = (int) ($sol['id'] ?? 0);
    $obraNombre = htmlspecialchars((string) ($obra['nombre'] ?? ''));
    $obraDireccion = htmlspecialchars((string) ($obra['direccion'] ?? ''));
    $obraCiudad = htmlspecialchars((string) ($obra['ciudad'] ?? ''));
    $solSacos = (int) ($sol['cantidad_sacos'] ?? 0);
    $vehTipo = htmlspecialchars((string) ($veh['tipo'] ?? ''));
    $vehPlaca = htmlspecialchars((string) ($veh['placa'] ?? ''));

    return <<<HTML
<!DOCTYPE html>
<html lang="es">
<body style="font-family:Arial,sans-serif;background:#f5f5f5;padding:20px">
  <div style="max-width:600px;margin:auto;background:#fff;border-radius:8px;overflow:hidden">
    <div style="background:#00897b;color:#fff;padding:24px;text-align:center">
      <h2 style="margin:0">Retorno de Material de Empaque</h2>
      <p style="margin:4px 0 0">Cementos Tequendama</p>
    </div>
    <div style="padding:24px">
      <p>Estimado/a <strong>$nombre</strong>,</p>
      <p>Su solicitud de recoleccion ha sido <strong>programada</strong>.</p>
      <table style="width:100%;border-collapse:collapse;margin-top:16px">
        <tr style="background:#e0f2f1"><td style="padding:8px;font-weight:bold">N Solicitud</td><td style="padding:8px">#$solId</td></tr>
        <tr><td style="padding:8px;font-weight:bold">Obra</td><td style="padding:8px">$obraNombre</td></tr>
        <tr style="background:#e0f2f1"><td style="padding:8px;font-weight:bold">Direccion</td><td style="padding:8px">$obraDireccion, $obraCiudad</td></tr>
        <tr><td style="padding:8px;font-weight:bold">Cantidad de sacos</td><td style="padding:8px">$solSacos</td></tr>
        <tr style="background:#e0f2f1"><td style="padding:8px;font-weight:bold">Fecha programada</td><td style="padding:8px">$fecha</td></tr>
        <tr><td style="padding:8px;font-weight:bold">Vehiculo / Placa</td><td style="padding:8px">$vehTipo - $vehPlaca</td></tr>
      </table>
      $obsBlock
      <p style="margin-top:24px;color:#666;font-size:13px">
        Si tiene dudas contactenos al correo $smtpFrom.
      </p>
    </div>
    <div style="background:#e0f2f1;text-align:center;padding:12px;font-size:12px;color:#555">
      Cementos Tequendama S.A.S - Sistema de Retorno de Empaque
    </div>
  </div>
</body>
</html>
HTML;
  }
}
