<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="/aps/aps.css/login1.css">
</head>

<body id="bodyLogin">

<div class="login-box">

    <h2>Realize seu cadastro!</h2>

    <form action="php/login.php" method="POST">

        <label>Endereço de e-mail</label>
        <input type="email" name="nome" placeholder="nome@dominio.com" required>

        <p class="info">Utiliza antes o número de telefone.</p>

        <button type="submit" class="btn-login">Seguinte</button>

        <p class="ou">ou</p>

        <button type="button" class="btn-google">Registrar-se com Google</button>
        <button type="button" class="btn-apple">Registrar-se com Apple</button>

        <p class="conta">Já tens uma conta? <a href="#">Iniciar sessão</a></p>

    </form>

</div>

</body>
</html>
