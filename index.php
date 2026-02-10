<?php
// Inclui o arquivo que contém a função verificarSessao()
//include 'UserLoginSession.php'; 
//verificarSessao(); 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estruturando Dados</title>
    <link rel="stylesheet" href="aps.css/index.css">
</head>
<body>

    <header class="header-top">
        <h1>Estruturando Dados</h1>
        <div class="auth-links">
            <a href="aps.php/login1.php">login</a>
            <a href="forms.php">Cadastro</a>
        </div>
    </header>

    <div class="main-layout">
        <aside class="sidebar">
            <h2 class="menu-title">MENU</h2>
            <nav class="nav-menu">
                <ul>
                    <li><a href="/aps/aps.php/vetor.php">vetor</a></li>
                    <li><a href="/aps/aps.php/fila.php">fila</a></li>
                    <li><a href="detalhes.php?tipo=pilha">pilha</a></li>
                    <li><a href="detalhes.php?tipo=lista">lista</a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <span class="icon-info">!</span> Sobre nós!
            </div>
        </aside>

        <main class="content-grid">
            <a href="/aps/aps.php/fila.php" class="card">
                <span>Fila Circular</span>
            </a>
            <a href="/aps/aps.php/vetor.php" class="card">
                <span>Vetor</span>
            </a>
            <a href="detalhes.php?tipo=pilha" class="card">
                <span>Pilha</span>
            </a>
            <a href="detalhes.php?tipo=lista" class="card">
                <span>Lista de encadeados</span>
            </a>
        </main>
    </div>

</body>
</html>