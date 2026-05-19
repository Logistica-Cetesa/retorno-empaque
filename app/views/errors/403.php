<?php
// app/views/errors/403.php
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 – Sin permisos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
</head>

<body
    style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f4f6f9;font-family:Arial,sans-serif">
    <div style="text-align:center;padding:40px">
        <i class="material-icons-round" style="font-size:5rem;color:#e53935">lock</i>
        <h3 style="color:#212121">403 – Sin permisos</h3>
        <p style="color:#616161">No tienes permisos para acceder a esta sección.</p>
        <a href="javascript:history.back()" class="btn waves-effect" style="background:#00897b;border-radius:24px">
            <i class="material-icons-round left">arrow_back</i>Volver
        </a>
    </div>
</body>

</html>
