// Variáveis globais
let saldoAtual = 0;
let historico = [];

// Elementos do DOM
const elementos = {
    saldo: document.getElementById('saldo'),
    historico: document.getElementById('historico'),
    btnPix: document.getElementById('btnPix'),
    formCartao: document.getElementById('formCartao'),
    btnTransferir: document.getElementById('btnTransferir'),
    toast: document.getElementById('toastNotificacao')
};

// Função para mostrar notificação
function mostrarToast(mensagem, tipo = 'success') {
    elementos.toast.querySelector('.toast-body').textContent = mensagem;
    elementos.toast.className = `toast align-items-center text-white bg-${tipo}`;
    new bootstrap.Toast(elementos.toast).show();
}

// Função para atualizar a interface
function atualizarInterface() {
    elementos.saldo.textContent = saldoAtual.toFixed(2);
    
    elementos.historico.innerHTML = historico.map(item => `
        <tr>
            <td>${item.data}</td>
            <td>${item.descricao}</td>
            <td class="${item.tipo === 'entrada' ? 'text-success' : 'text-danger'}">
                ${item.tipo === 'entrada' ? '+' : '-'}${item.valor.toFixed(2)}
            </td>
        </tr>
    `).join('');
}

// Função para formatar data
function formatarData() {
    const agora = new Date();
    return agora.toLocaleString('pt-BR');
}

// PIX
elementos.btnPix.addEventListener('click', () => {
    const valorInput = prompt("Digite o valor para recarga via PIX (R$):");
    const valor = parseFloat(valorInput?.replace(',', '.'));
    
    if (isNaN(valor) || valor <= 0) {
        mostrarToast("Valor inválido!", "danger");
        return;
    }

    // Atualiza saldo e histórico
    saldoAtual += valor;
    historico.unshift({
        data: formatarData(),
        descricao: "Recarga via PIX",
        valor: valor,
        tipo: "entrada"
    });

    mostrarToast(`PIX de R$ ${valor.toFixed(2)} recebido!`, "success");
    atualizarInterface();
});

// Cartão
elementos.formCartao.addEventListener('submit', (e) => {
    e.preventDefault();
    
    const valor = parseFloat(document.getElementById('valorCartao').value);
    if (isNaN(valor) || valor <= 0) {
        mostrarToast("Valor inválido!", "danger");
        return;
    }

    // Atualiza saldo e histórico
    saldoAtual += valor;
    historico.unshift({
        data: formatarData(),
        descricao: "Recarga via Cartão",
        valor: valor,
        tipo: "entrada"
    });

    mostrarToast(`Cartão processado! R$ ${valor.toFixed(2)} creditados.`, "success");
    atualizarInterface();
    
    // Fecha o modal
    bootstrap.Modal.getInstance(document.getElementById('modalCartao')).hide();
    
    // Limpa o formulário
    elementos.formCartao.reset();
});

// Transferência
elementos.btnTransferir.addEventListener('click', () => {
    const matricula = document.getElementById('matriculaDestino').value;
    const valor = parseFloat(document.getElementById('valorTransferencia').value);
    
    // Validações
    if (!/^\d{8}$/.test(matricula)) {
        mostrarToast("Matrícula deve ter 8 dígitos!", "danger");
        return;
    }
    
    if (isNaN(valor) || valor <= 0) {
        mostrarToast("Valor inválido!", "danger");
        return;
    }
    
    if (valor > saldoAtual) {
        mostrarToast("Saldo insuficiente!", "danger");
        return;
    }

    // Atualiza saldo e histórico
    saldoAtual -= valor;
    historico.unshift({
        data: formatarData(),
        descricao: `Transferência para ${matricula}`,
        valor: valor,
        tipo: "saida"
    });

    mostrarToast(`Transferência de R$ ${valor.toFixed(2)} realizada!`, "success");
    atualizarInterface();
    
    // Fecha o modal e limpa campos
    bootstrap.Modal.getInstance(document.getElementById('modalTransferir')).hide();
    document.getElementById('matriculaDestino').value = "";
    document.getElementById('valorTransferencia').value = "";
});

// Ticket (QR Code)
document.getElementById('modalTicket').addEventListener('shown.bs.modal', function() {
    const qrCodeDiv = document.getElementById('qrCode');
    qrCodeDiv.innerHTML = '';
    
    // Gera um código único para o ticket
    const codigoTicket = `TKT-${Date.now()}`;
    
    new QRCode(qrCodeDiv, {
        text: codigoTicket,
        width: 180,
        height: 180,
        colorDark: "#000000",
        colorLight: "#ffffff"
    });
    
    // Adiciona ao histórico
    if (saldoAtual >= 5.50) { // Valor fictício do ticket
        saldoAtual -= 5.50;
        historico.unshift({
            data: formatarData(),
            descricao: "Gerou ticket de refeição",
            valor: 5.50,
            tipo: "saida"
        });
        atualizarInterface();
    } else {
        mostrarToast("Saldo insuficiente para gerar ticket!", "danger");
    }
});

// Inicialização
document.addEventListener('DOMContentLoaded', () => {
    // Dados iniciais de exemplo
    saldoAtual = 50.00;
    historico = [
        {
            data: formatarData(),
            descricao: "Saldo inicial",
            valor: 50.00,
            tipo: "entrada"
        }
    ];
    
    atualizarInterface();
});