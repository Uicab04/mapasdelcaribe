<?php
// Enviar mensaje del asistente virtual por correo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message = htmlspecialchars(trim($_POST['message']));
    $user_ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';
    $timestamp = date('Y-m-d H:i:s');
    
    if (!empty($message)) {
        $to = 'cruzjuanjose871@gmail.com';
        $subject = 'Nuevo Mensaje del Asistente Virtual - Mapas del Caribe';
        
        $email_body = "Nuevo mensaje recibido a través del asistente virtual:\n\n";
        $email_body .= "Mensaje: " . $message . "\n\n";
        $email_body .= "Información adicional:\n";
        $email_body .= "Fecha y hora: " . $timestamp . "\n";
        $email_body .= "IP del usuario: " . $user_ip . "\n";
        $email_body .= "Navegador: " . $user_agent . "\n";
        
        $headers = "From: asistente@mapasdelcaribe.com\r\n";
        $headers .= "Reply-To: cruzjuanjose871@gmail.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        // Enviar correo
        if (mail($to, $subject, $email_body, $headers)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al enviar el correo']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Mensaje vacío']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}
?>



