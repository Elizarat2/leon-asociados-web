<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Captura de datos
    $nombre = strip_tags(trim($_POST['nombre']));
    $tel = strip_tags(trim($_POST['tel']));
    $email_cliente = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $asunto_web = strip_tags(trim($_POST['asunto']));
    $mensaje_web = strip_tags(trim($_POST['mensaje']));

    // 2. Configuración de Destinatarios (Añade los correos que necesites)
    $destinatarios = "leonasociados777@gmail.com"; 
    
    $asunto_email = "✨ Nuevo Prospecto: " . $nombre . " - " . $asunto_web;

    // 3. Cuerpo del Correo en HTML (Estilo Agencia)
    $cuerpo_html = "
    <html>
    <head>
        <style>
            .card { font-family: sans-serif; max-width: 600px; border: 1px solid #eee; border-radius: 15px; padding: 30px; }
            .header { border-bottom: 3px solid #4f46e5; padding-bottom: 15px; }
            .label { font-weight: bold; color: #4f46e5; text-transform: uppercase; font-size: 12px; }
            .data { margin-bottom: 20px; font-size: 16px; color: #333; }
        </style>
    </head>
    <body>
        <div class='card'>
            <div class='header'>
                <h2>LEÓN & ASOCIADOS</h2>
                <p>Notificación de contacto desde el sitio web</p>
            </div>
            <br>
            <p class='label'>Cliente:</p>
            <p class='data'>$nombre</p>
            
            <p class='label'>Servicio de Interés:</p>
            <p class='data'>$asunto_web</p>

            <p class='label'>WhatsApp / Tel:</p>
            <p class='data'>$tel</p>

            <p class='label'>Mensaje:</p>
            <p class='data'>$mensaje_web</p>
            
            <hr>
            <p style='font-size: 11px; color: #999;'>Este mensaje fue generado automáticamente el " . date('d/m/Y H:i') . "</p>
        </div>
    </body>
    </html>";

    // Headers para correo HTML
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Web León & Asociados <noreply@leonyasociados.sc>" . "\r\n";

    // Enviar Correo
    mail($destinatarios, $asunto_email, $cuerpo_html, $headers);

    // 4. Redirección a tu WhatsApp (wa.link/qlfaab)
    // Para que WhatsApp reciba el texto automáticamente, usamos la URL base con el mensaje
    $texto_final = "Hola León %26 Asociados, soy $nombre. Me interesa el servicio de *$asunto_web*. %0A%0A*Mensaje:* $mensaje_web %0A%0A*Mi contacto:* $tel";
    
    // Tu enlace de WhatsApp configurado para abrir el chat directamente
    $url_wa = "https://wa.link/qlfaab?text=" . $texto_final;

    // Redirigir al usuario
    header("Location: $url_wa");
    exit;
}
?>