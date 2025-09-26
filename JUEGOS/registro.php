<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'juegos';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
// Depuracion de errores -> Debugging
//Var_dump($conn);exit;
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    $sql= "INSERT INTO usuarios (email, password_hash) VALUES ('$email', '$password')";
     //Var_dump($sql);exit;

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registro exitoso. Ahora puedes iniciar sesion.');window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error en el registro: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuario</title>
    <link ="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <style>
        .mt-5 {
            margin-top: 5rem;
        }
        .mb-3 {
            margin-bottom: 1rem;
        }
        .mb-8 {
            margin-bottom: 2rem;
        }
        .mt-3 {
            margin-top: 1rem;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .form-label {
            font-weight: bold;
        }
        .form-control {
            width: 100%;
            padding: 0.5rem;
            margin-top: 0.25rem;
            margin-bottom: 0.5rem;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }
        .container {
            max-width: 500px;
            margin: auto;
        }

    </style>
    <div class="container mt-5">
        <h2>Registro de usuario</h2>
        <form action="registro.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">correo electronico</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-8">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Registrar</button>
        </form>
        <p class="mt-3">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
    </div>
            
</body>
</html>
