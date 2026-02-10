class FilaCircular {
    constructor(tamanho) {
        this.tamanho = tamanho;
        this.dados = new Array(tamanho).fill(null);
        this.inicio = 0;
        this.fim = 0;
        this.quantidade = 0;
    }

    inserir(valor) {
        if (this.quantidade === this.tamanho) return false;
        this.dados[this.fim] = valor;
        this.fim = (this.fim + 1) % this.tamanho;
        this.quantidade++;
        return true;
    }

    remover() {
        if (this.quantidade === 0) return null;
        let v = this.dados[this.inicio];
        this.dados[this.inicio] = null;
        this.inicio = (this.inicio + 1) % this.tamanho;
        this.quantidade--;
        return v;
    }
}

let fila;

function initQueue() {
    const t = parseInt(document.getElementById('queue-size-input').value);
    if (!t || t <= 0) return alert("Insira um tamanho!");
    
    fila = new FilaCircular(t);
    document.getElementById('screen-setup').style.display = 'none';
    document.getElementById('screen-simulation').style.display = 'block';
    
    // Configura os selects de posição
    const s1 = document.getElementById('select-peek');
    const s2 = document.getElementById('select-remove');
    s1.innerHTML = s2.innerHTML = "";
    for(let i=0; i<t; i++) {
        s1.innerHTML += `<option value="${i}">${i}</option>`;
        s2.innerHTML += `<option value="${i}">${i}</option>`;
    }
    
    draw();
}

function performInsert() {
    const input = document.getElementById('val-insert');
    if(fila.inserir(input.value)) {
        input.value = "";
        draw();
    } else {
        alert("Erro: Fila Cheia!");
    }
}

function performRemove() {
    if(fila.remover() === null) alert("Erro: Fila Vazia!");
    else draw();
}

function draw() {
    const canvas = document.getElementById('queueCanvas');
    const ctx = canvas.getContext('2d');
    const body = document.getElementById('memory-table-body');
    
    // Limpeza inicial
    canvas.width = 350; 
    canvas.height = 350;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    body.innerHTML = "";
    
    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;
    const radius = 120;
    const sliceAngle = (Math.PI * 2) / fila.tamanho;

    // 1. Atualiza a Tabela de Memória
    fila.dados.forEach((valor, i) => {
        body.innerHTML += `
            <tr>
                <td>fila [${i}]</td>
                <td>0x${(2500 + i).toString(16)}</td>
                <td>${valor !== null ? valor : ""}</td>
            </tr>`;
    });

    // 2. Desenha o Gráfico Circular
    for (let i = 0; i < fila.tamanho; i++) {
        const startAng = i * sliceAngle - Math.PI / 2;
        const endAng = (i + 1) * sliceAngle - Math.PI / 2;
        const midAng = startAng + sliceAngle / 2;

        // Desenha a fatia (pizza)
        ctx.beginPath();
        ctx.moveTo(centerX, centerY);
        ctx.arc(centerX, centerY, radius, startAng, endAng);
        ctx.closePath();
        
        // Cor da fatia: roxa se tiver conteúdo, cinza se vazia
        ctx.fillStyle = fila.dados[i] !== null ? "#9b59b6" : "#444";
        ctx.fill();
        ctx.strokeStyle = "white";
        ctx.lineWidth = 2;
        ctx.stroke();

        // ADICIONA O NÚMERO (CONTEÚDO) DENTRO DA FATIA
        if (fila.dados[i] !== null) {
            ctx.fillStyle = "white";
            ctx.font = "bold 20px Arial";
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            
            // Posiciona o texto a 60% da distância do centro para a borda
            const textX = centerX + (radius * 0.6) * Math.cos(midAng);
            const textY = centerY + (radius * 0.6) * Math.sin(midAng);
            ctx.fillText(fila.dados[i], textX, textY);
        }

        // DESENHA OS ÍNDICES (0, 1, 2...) NA BORDA EXTERNA
        ctx.fillStyle = "#2ecc71";
        ctx.font = "14px Arial";
        const labelX = centerX + (radius + 20) * Math.cos(midAng);
        const labelY = centerY + (radius + 20) * Math.sin(midAng);
        ctx.fillText(i, labelX, labelY);

        // PONTEIROS INÍCIO E FIM (conforme vídeo)
        if (i === fila.inicio) {
            ctx.fillStyle = "#2ecc71";
            ctx.fillText("inicio →", labelX - 45, labelY - 10);
        }
        // O fim aponta para a próxima posição livre (lógica circular)
        if (i === fila.fim) {
            ctx.fillStyle = "#e74c3c";
            ctx.fillText("← fim", labelX + 35, labelY + 10);
        }
    }
}

function resetQueue() {
    // 1. Verifica se a fila existe
    if (!fila) {
        alert("A fila ainda não foi criada!");
        return;
    }

    // 2. Limpa os dados internos (Lógica do C: f->quantidade = 0, etc)
    fila.dados.fill(null);
    fila.inicio = 0;
    fila.fim = 0;
    fila.quantidade = 0;

    // 3. Limpa os campos de entrada na interface
    document.getElementById('val-insert').value = "";
    
    // 4. ATUALIZA A INTERFACE (Essencial para o botão "funcionar" visualmente)
    draw(); 
    
    console.log("Fila reiniciada com sucesso!");
}

function handlePeek() {
    // 1. Pega o valor selecionado no <select>
    const selectElement = document.getElementById('select-peek');
    const posicao = parseInt(selectElement.value);

    // 2. Verifica se a fila existe e se há algo na posição
    if (!fila) {
        alert("A fila não foi inicializada.");
        return;
    }

    const valor = fila.dados[posicao];

    if (valor !== null && valor !== undefined && valor !== "") {
        // 3. Feedback visual: Vamos destacar a linha na tabela de memória
        highlightTableLine(posicao);
        alert(`Posição ${posicao}: O conteúdo é "${valor}"`);
    } else {
        alert(`A posição ${posicao} está vazia.`);
    }
}

// Função auxiliar para dar um brilho na linha da tabela
function highlightTableLine(index) {
    const rows = document.querySelectorAll('#memory-table-body tr');
    // Remove destaques anteriores
    rows.forEach(row => row.style.backgroundColor = "transparent");
    
    // Destaca a linha selecionada
    if (rows[index]) {
        rows[index].style.backgroundColor = "#2ecc7133"; // Verde claro transparente
        rows[index].scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function showAll() {
    if (!fila || fila.quantidade === 0) {
        alert("A fila está vazia!");
        return;
    }

    let elementos = [];
    let atual = fila.inicio;

    // Percorre a fila baseada na quantidade de elementos inseridos
    for (let i = 0; i < fila.quantidade; i++) {
        elementos.push(`[${atual}] : ${fila.dados[atual]}`);
        // Lógica circular para o próximo índice
        atual = (atual + 1) % fila.tamanho;
    }

    // Exibe o resultado amigável
    alert("Conteúdo da Fila (em ordem):\n" + elementos.join("\n"));
    
    // Opcional: Destacar todos na tabela de memória
    highlightAllInTable();
}

function highlightAllInTable() {
    const rows = document.querySelectorAll('#memory-table-body tr');
    rows.forEach(row => row.style.backgroundColor = "transparent");
    
    let atual = fila.inicio;
    for (let i = 0; i < fila.quantidade; i++) {
        if (rows[atual]) {
            rows[atual].style.backgroundColor = "#2ecc7133";
        }
        atual = (atual + 1) % fila.tamanho;
    }
}