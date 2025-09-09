<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Delícias da Vovó</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background-color: #fceae8;
            color: #7a4b3a;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            color: #92400e;
            margin-bottom: 30px;
            font-size: 2.5rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #92400e;
        }

        .stat-label {
            color: #7a4b3a;
            margin-top: 5px;
        }

        .pedidos-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .pedidos-header {
            background: #92400e;
            color: white;
            padding: 20px;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .pedido {
            border-bottom: 1px solid #f0f0f0;
            padding: 20px;
        }

        .pedido:last-child {
            border-bottom: none;
        }

        .pedido-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .pedido-id {
            font-weight: bold;
            color: #92400e;
        }

        .pedido-data {
            color: #666;
            font-size: 0.9rem;
        }

        .pedido-items {
            margin-bottom: 10px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px dotted #ddd;
        }

        .pedido-total {
            text-align: right;
            font-weight: bold;
            color: #92400e;
            font-size: 1.1rem;
            margin-top: 10px;
        }

        .btn {
            background: #92400e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin: 10px 0;
        }

        .btn:hover {
            background: #78350f;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        @media (max-width: 768px) {
            .pedido-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .item {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Painel Administrativo - Delícias da Vovó</h1>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number" id="total-pedidos">0</div>
                <div class="stat-label">Total de Pedidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="faturamento-total">R$ 0,00</div>
                <div class="stat-label">Faturamento Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="pedidos-hoje">0</div>
                <div class="stat-label">Pedidos Hoje</div>
            </div>
        </div>

        <div class="pedidos-container">
            <div class="pedidos-header">
                Pedidos Recebidos
                <button class="btn" onclick="carregarPedidos()">Atualizar</button>
            </div>
            <div id="lista-pedidos">
                <div class="empty-message">Carregando pedidos...</div>
            </div>
        </div>
    </div>

    <script>
        let pedidos = [];

        function carregarPedidos() {
            fetch('processar-pedido.php?action=listar')
                .then(response => response.json())
                .then(data => {
                    pedidos = data.reverse(); // Mostrar mais recentes primeiro
                    renderizarPedidos();
                    atualizarEstatisticas();
                })
                .catch(error => {
                    console.error('Erro ao carregar pedidos:', error);
                    document.getElementById('lista-pedidos').innerHTML = 
                        '<div class="empty-message">Erro ao carregar pedidos</div>';
                });
        }

        function renderizarPedidos() {
            const container = document.getElementById('lista-pedidos');
            
            if (pedidos.length === 0) {
                container.innerHTML = '<div class="empty-message">Nenhum pedido encontrado</div>';
                return;
            }

            container.innerHTML = pedidos.map(pedido => `
                <div class="pedido">
                    <div class="pedido-header">
                        <div class="pedido-id">Pedido #${pedido.id}</div>
                        <div class="pedido-data">${formatarData(pedido.timestamp)}</div>
                    </div>
                    <div class="pedido-items">
                        ${pedido.items.map(item => `
                            <div class="item">
                                <span>${item.name} (${item.quantity}x)</span>
                                <span>R$ ${formatarMoeda(item.price * item.quantity)}</span>
                            </div>
                        `).join('')}
                    </div>
                    <div class="pedido-total">
                        Total: R$ ${formatarMoeda(pedido.total)}
                    </div>
                </div>
            `).join('');
        }

        function atualizarEstatisticas() {
            const totalPedidos = pedidos.length;
            const faturamentoTotal = pedidos.reduce((total, pedido) => total + pedido.total, 0);
            
            // Pedidos de hoje
            const hoje = new Date().toDateString();
            const pedidosHoje = pedidos.filter(pedido => {
                const dataPedido = new Date(pedido.timestamp).toDateString();
                return dataPedido === hoje;
            }).length;

            document.getElementById('total-pedidos').textContent = totalPedidos;
            document.getElementById('faturamento-total').textContent = 'R$ ' + formatarMoeda(faturamentoTotal);
            document.getElementById('pedidos-hoje').textContent = pedidosHoje;
        }

        function formatarData(timestamp) {
            const data = new Date(timestamp);
            return data.toLocaleString('pt-BR');
        }

        function formatarMoeda(valor) {
            return valor.toFixed(2).replace('.', ',');
        }

        // Carregar pedidos automaticamente
        document.addEventListener('DOMContentLoaded', function() {
            carregarPedidos();
            
            // Atualizar automaticamente a cada 30 segundos
            setInterval(carregarPedidos, 30000);
        });
    </script>
</body>
</html>