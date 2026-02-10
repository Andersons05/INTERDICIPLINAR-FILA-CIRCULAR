<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fila Circular - APS</title>
    <link rel="stylesheet" href="../aps.css/fila.css">
    <script src="../aps.js/filla.js"></script>
</head>
<body>
    <header class="main-header">
        <h1>Estruturando Dados</h1>
        <div class="user-auth">login Cadastrar</div>
    </header>

    <div class="container">
        <aside class="sidebar">
            <h2 class="menu-title">MENU</h2>
            <ul>
                <li onclick="location.href='vetor.php'">vetor</li>
                <li class="active">fila</li>
                <li>pilha</li>
                <li>lista</li>
            </ul>
            <div class="footer-sidebar">! Sobre nós!</div>
        </aside>

        <main class="main-content">
            <div class="simulation-container">
                <h2 class="title-section">Fila Circular</h2>

                <div id="screen-setup" class="panel-control">
                    <div class="setup-group">
                        <label>Tamanho</label>
                        <input type="number" id="queue-size-input" class="dark-input">
                        <button class="btn-create" onclick="initQueue()">Criar</button>
                    </div>
                </div>

                <div id="screen-simulation" style="display: none;">
                    <div class="action-bar">
                        <button class="btn btn-blue" onclick="resetQueue()">REINICIAR</button>
                        <button class="btn btn-blue" onclick="showAll()">MOSTRAR TODOS</button>
                    </div>

                    <div class="input-actions">
                        <div class="input-row">
                            <label>INSERIR CONTEÚDO:</label>
                            <input type="text" id="val-insert" placeholder="valor">
                            <button class="btn btn-cyan" onclick="performInsert()">INSERIR</button>
                        </div>
                        <div class="input-row">
                            <label>MOSTRAR POSIÇÃO:</label>
                            <select id="select-peek"></select>
                           <button class="btn btn-green" onclick="handlePeek()">MOSTRAR</button>
                        </div>
                        <div class="input-row">
                            <label>REMOVER POSIÇÃO:</label>
                            <select id="select-remove"></select>
                            <button class="btn btn-red" onclick="performRemove()">REMOVER</button>
                        </div>
                    </div>

                    <div class="visual-area">
                        <h3>Simulação</h3>
                        <div id="canvas-holder">
                            <canvas id="queueCanvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="memory-aside">
                <div class="mem-header">Memória</div>
                <table class="mem-table">
                    <thead>
                        <tr>
                            <th>Posição</th>
                            <th>Memória</th>
                            <th>Conteúdo</th>
                        </tr>
                    </thead>
                    <tbody id="memory-table-body">
                        </tbody>
                </table>
            </aside>
        </main>
    </div>

</body>
</html>