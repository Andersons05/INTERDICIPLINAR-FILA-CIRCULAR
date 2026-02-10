<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estruturando Dados</title>
    <link rel="stylesheet" href="/aps/aps.css/vetor.css">
</head>
<body>

    <header class="navbar">
        <h1 class="logo">Estruturando Dados</h1>
        <div class="auth-links">
            <a href="login.php">login</a>
            <a href="cadastro.php">Cadastro</a>
        </div>
    </header>

    <main class="container">
        <aside class="sidebar">
            <h2 class="menu-title">MENU</h2>
            <nav class="nav-menu">
                <a href="?topico=vetor" class="<?= ($_GET['topico'] ?? 'vetor') == 'vetor' ? 'active' : '' ?>">vetor</a>
                <a href="?topico=fila" class="<?= ($_GET['topico'] ?? '') == 'fila' ? 'active' : '' ?>">fila</a>
                <a href="?topico=pilha" class="<?= ($_GET['topico'] ?? '') == 'pilha' ? 'active' : '' ?>">pilha</a>
                <a href="?topico=lista" class="<?= ($_GET['topico'] ?? '') == 'lista' ? 'active' : '' ?>">lista</a>
            </nav>
            <div class="sidebar-footer">
                <span>!</span> Sobre nós!
            </div>
        </aside>

        <section class="content-area">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">
                        <?php 
                            $topico = $_GET['topico'] ?? 'vetor';
                            echo ucfirst($topico) . ":"; 
                        ?>
                    </span>
                    <span class="info-badge">Informações</span>
                </div>
                <div class="white-box">
                    <?php
                        // Lógica para mudar o texto baseado no link clicado
                        switch($topico) {
                            case 'fila':
                                echo "<h3>O que é uma Fila?</h3><p>Uma estrutura FIFO (First In, First Out)...</p>";
                                break;
                            case 'pilha':
                                echo "<h3>O que é uma Pilha?</h3><p>Uma estrutura LIFO (Last In, First Out)...</p>";
                                break;
                            case 'lista':
                                echo "<h3>O que é uma Lista?</h3><p>Sequência de elementos onde cada um aponta para o próximo...</p>";
                                break;
                            default:
                                echo "<h3>O que é um Vetor?</h3><p>Um vetor (ou array) é uma estrutura de dados linear que armazena elementos do mesmo tipo em posições contíguas de memória.</p>";
                                break;
                        }
                    ?>
                </div>
            </div>
        </section>
    </main>

</body>
</html>