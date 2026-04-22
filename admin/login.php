<?php
session_start();
require_once "../config/config.php";

if($_POST){

    $user = $_POST['user'];
    $pass = $_POST['pass'];

    if($user === 'admin' && $pass === '123456'){
        $_SESSION['admin'] = true;
        header("Location: " . BASE_URL . "/admin/dashboard.php");
        exit;
    }else{
        $error = "Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color:white;
}

.login-card{
    background:white;
    color:#1e293b;
    padding:30px;
    border-radius:12px;
    width:100%;
    max-width:400px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.login-card h2{
    text-align:center;
    margin-bottom:20px;
}

.btn-primary{
    background:#2563eb;
    border:none;
}

.btn-primary:hover{
    background:#1d4ed8;
}
</style>

</head>

<body>

<div class="login-card">

<h2>Panel Administrativo</h2>

<form method="POST">

<div class="mb-3">
<input type="text" name="user" class="form-control" placeholder="Usuario" required>
</div>

<div class="mb-3">
<input type="password" name="pass" class="form-control" placeholder="Contraseña" required>
</div>

<?php if(isset($error)){ ?>
<div class="alert alert-danger py-2">
<?php echo $error; ?>
</div>
<?php } ?>

<button class="btn btn-primary w-100">
Entrar
</button>

</form>

</div>

</body>
</html>