<?php
include 'config.php';

$mensagem = '';
$tipo_mensagem = '';

// Processar o formulário de nova venda
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data_venda = $_POST['data_venda'];
    $hora_venda = $_POST['hora_venda'];
    $id_cliente = $_POST['id_cliente'];
    $id_vendedor = $_POST['id_vendedor'];
    $forma_pagamento = $_POST['forma_pagamento'];
    $itens = $_POST['itens'] ?? [];

    if (empty($itens) || count($itens) == 0) {
        $mensagem = 'Adicione pelo menos um item à venda!';
        $tipo_mensagem = 'erro';
    } else {
        // Calcular valor total
        $valor_total = 0;
        foreach ($itens as $item) {
            if ($item['quantidade'] > 0) {
                $valor_item = $item['quantidade'] * $item['valor_unitario'] * (1 - $item['desconto']);
                $valor_total += $valor_item;
            }
        }

        // Inserir venda
        $sql_venda = "INSERT INTO vendas (data_venda, hora_venda, id_cliente, id_vendedor, forma_pagamento, valor_total) 
                      VALUES ('$data_venda', '$hora_venda', $id_cliente, $id_vendedor, '$forma_pagamento', $valor_total)";

        if ($conn->query($sql_venda) === TRUE) {
            $id_venda = $conn->insert_id;

            // Inserir itens da venda
            $sucesso = true;
            foreach ($itens as $item) {
                if ($item['quantidade'] > 0) {
                    $sql_item = "INSERT INTO venda_itens (id_venda, id_produto, quantidade, valor_unitario_item, desconto_item) 
                                 VALUES ($id_venda, {$item['id_produto']}, {$item['quantidade']}, {$item['valor_unitario']}, {$item['desconto']})";
                    if ($conn->query($sql_item) !== TRUE) {
                        $sucesso = false;
                        break;
                    }
                }
            }

            if ($sucesso) {
                $mensagem = 'Venda registrada com sucesso!';
                $tipo_mensagem = 'sucesso';
            } else {
                $mensagem = 'Erro ao registrar itens da venda!';
                $tipo_mensagem = 'erro';
            }
        } else {
            $mensagem = 'Erro ao registrar venda: ' . $conn->error;
            $tipo_mensagem = 'erro';
        }
    }
}

// Buscar clientes, vendedores e produtos
$clientes = $conn->query("SELECT id, nome FROM clientes ORDER BY nome");
$vendedores = $conn->query("SELECT id, nome FROM vendedores ORDER BY nome");
$produtos = $conn->query("SELECT id, nome, valor_unitario FROM produtos ORDER BY nome");
$categorias = $conn->query("SELECT id, nome FROM categorias ORDER BY nome");

// Buscar produtos incluindo os removidos (NULL)
$produtos_com_removidos = $conn->query("SELECT id, COALESCE(nome, '[Produto Removido]') as nome, COALESCE(valor_unitario, 0) as valor_unitario FROM produtos WHERE id IS NOT NULL OR id IS NULL ORDER BY nome");

// Obter data e hora atual no fuso horário de Bahia (UTC-03:00)
$data_atual = date('Y-m-d');
$hora_atual = date('H:i');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Venda - PetShop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            color: #333;
            font-size: 28px;
        }

        nav {
            display: flex;
            gap: 15px;
        }

        nav a {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }

        nav a:hover {
            background: #764ba2;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 600;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-row.full {
            grid-template-columns: 1fr;
        }

        .form-row-with-btn {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: end;
        }

        .mensagem {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .mensagem.sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .mensagem.erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .items-container {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .item-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr auto;
            gap: 10px;
            margin-bottom: 15px;
            align-items: end;
            background: white;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .valor-input {
            background: #fff3cd;
            border-color: #ffc107 !important;
        }

        .item-row input {
            margin: 0;
        }

        .btn-remove {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-remove:hover {
            background: #c0392b;
        }

        .btn-add {
            background: #27ae60;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            margin-bottom: 20px;
        }

        .btn-add:hover {
            background: #229954;
        }

        .btn-quick-add {
            background: #f39c12;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 12px;
            white-space: nowrap;
        }

        .btn-quick-add:hover {
            background: #e67e22;
        }

        .btn-submit {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s;
            width: 100%;
        }

        .btn-submit:hover {
            background: #764ba2;
        }

        .total-venda {
            background: #667eea;
            color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: right;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }

        .modal-header h2 {
            color: #333;
            font-size: 20px;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #666;
        }

        .close-btn:hover {
            color: #333;
        }

        .modal-form-group {
            margin-bottom: 15px;
        }

        .modal-form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .modal-form-group input,
        .modal-form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .modal-form-group input:focus,
        .modal-form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .modal-btn-submit {
            background: #27ae60;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            transition: background 0.3s;
        }

        .modal-btn-submit:hover {
            background: #229954;
        }

        .modal-mensagem {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-weight: 600;
            font-size: 14px;
        }

        .modal-mensagem.sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .modal-mensagem.erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .item-row {
                grid-template-columns: 1fr;
            }

            header {
                flex-direction: column;
                gap: 15px;
            }

            nav {
                width: 100%;
                flex-wrap: wrap;
            }

            nav a {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🐾 PetShop - Nova Venda</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="venda.php">Nova Venda</a>
                <a href="relatorio.php">Relatório</a>
                <a href="clientes.php">Clientes</a>
                <a href="vendedores.php">Vendedores</a>
                <a href="produtos.php">Produtos</a>
            </nav>
        </header>

        <div class="form-container">
            <?php if ($mensagem): ?>
                <div class="mensagem <?php echo $tipo_mensagem; ?>">
                    <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="data_venda">Data da Venda:</label>
                        <input type="date" id="data_venda" name="data_venda" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="hora_venda">Hora da Venda:</label>
                        <input type="time" id="hora_venda" name="hora_venda" value="<?php echo $hora_atual; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="id_cliente">Cliente:</label>
                        <div class="form-row-with-btn">
                            <select id="id_cliente" name="id_cliente" required>
                                <option value="">Selecione um cliente</option>
                                <?php 
                                $clientes_result = $conn->query("SELECT id, nome FROM clientes ORDER BY nome");
                                while ($cliente = $clientes_result->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $cliente['id']; ?>"><?php echo htmlspecialchars($cliente['nome']); ?></option>
                                <?php endwhile; ?>
                            </select>
                            <button type="button" class="btn-quick-add" onclick="abrirModalCliente()">+ Novo</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="id_vendedor">Vendedor:</label>
                        <div class="form-row-with-btn">
                            <select id="id_vendedor" name="id_vendedor" required>
                                <option value="">Selecione um vendedor</option>
                                <?php while ($vendedor = $vendedores->fetch_assoc()): ?>
                                    <option value="<?php echo $vendedor['id']; ?>"><?php echo htmlspecialchars($vendedor['nome']); ?></option>
                                <?php endwhile; ?>
                            </select>
                            <button type="button" class="btn-quick-add" onclick="abrirModalVendedor()">+ Novo</button>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="forma_pagamento">Forma de Pagamento:</label>
                    <select id="forma_pagamento" name="forma_pagamento" required>
                        <option value="">Selecione a forma de pagamento</option>
                        <option value="Dinheiro">Dinheiro</option>
                        <option value="Cartão de Débito">Cartão de Débito</option>
                        <option value="Cartão de Crédito">Cartão de Crédito</option>
                        <option value="PIX">PIX</option>
                        <option value="Boleto">Boleto</option>
                    </select>
                </div>

                <h3>Itens da Venda</h3>
                <div class="items-container">
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px; font-weight: 600; color: #666; font-size: 12px;">
                        <div>Produto</div>
                        <div>Qtd</div>
                        <div>Valor Unit.</div>
                        <div>Desc %</div>
                        <div>Total</div>
                        <div></div>
                        <div></div>
                    </div>
                    <div id="items-list"></div>
                    <button type="button" class="btn-add" onclick="adicionarItem()">+ Adicionar Item</button>
                </div>

                <div class="total-venda">
                    Total: R$ <span id="total-venda">0.00</span>
                </div>

                <button type="submit" class="btn-submit">Finalizar Venda</button>
            </form>
        </div>
    </div>

    <!-- Modal para Adicionar Cliente -->
    <div id="modalCliente" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Adicionar Novo Cliente</h2>
                <button type="button" class="close-btn" onclick="fecharModalCliente()">&times;</button>
            </div>
            <div id="modalClienteMensagem"></div>
            <form id="formNovoCliente" onsubmit="salvarNovoCliente(event)">
                <div class="modal-form-group">
                    <label for="clienteNome">Nome do Cliente:</label>
                    <input type="text" id="clienteNome" name="nome" required>
                </div>
                <div class="modal-form-group">
                    <label for="clienteTelefone">Telefone:</label>
                    <input type="tel" id="clienteTelefone" name="telefone">
                </div>
                <div class="modal-form-group">
                    <label for="clienteEmail">Email:</label>
                    <input type="email" id="clienteEmail" name="email">
                </div>
                <div class="modal-form-group">
                    <label for="clienteEndereco">Endereço:</label>
                    <input type="text" id="clienteEndereco" name="endereco">
                </div>
                <button type="submit" class="modal-btn-submit">Salvar Cliente</button>
            </form>
        </div>
    </div>

    <!-- Modal para Adicionar Produto -->
    <div id="modalProduto" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Adicionar Novo Produto</h2>
                <button type="button" class="close-btn" onclick="fecharModalProduto()">&times;</button>
            </div>
            <div id="modalProdutoMensagem"></div>
            <form id="formNovoProduto" onsubmit="salvarNovoProduto(event)">
                <div class="modal-form-group">
                    <label for="produtoNome">Nome do Produto:</label>
                    <input type="text" id="produtoNome" name="nome" required>
                </div>
                <div class="modal-form-group">
                    <label for="produtoCategoria">Categoria:</label>
                    <select id="produtoCategoria" name="id_categoria" required>
                        <option value="">Selecione uma categoria</option>
                        <?php 
                        $categorias = $conn->query("SELECT id, nome FROM categorias ORDER BY nome");
                        while ($categoria = $categorias->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $categoria['id']; ?>"><?php echo htmlspecialchars($categoria['nome']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="modal-form-group">
                    <label for="produtoValor">Valor Unitário (R$):</label>
                    <input type="number" id="produtoValor" name="valor_unitario" step="0.01" min="0" required>
                </div>
                <div class="modal-form-group">
                    <label for="produtoEstoque">Estoque:</label>
                    <input type="number" id="produtoEstoque" name="estoque" min="0" required>
                </div>
                <button type="submit" class="modal-btn-submit">Salvar Produto</button>
            </form>
        </div>
    </div>

    <!-- Modal para Adicionar Vendedor -->
    <div id="modalVendedor" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Adicionar Novo Vendedor</h2>
                <button type="button" class="close-btn" onclick="fecharModalVendedor()">&times;</button>
            </div>
            <div id="modalVendedorMensagem"></div>
            <form id="formNovoVendedor" onsubmit="salvarNovoVendedor(event)">
                <div class="modal-form-group">
                    <label for="vendedorNome">Nome do Vendedor:</label>
                    <input type="text" id="vendedorNome" name="nome" required>
                </div>
                <button type="submit" class="modal-btn-submit">Salvar Vendedor</button>
            </form>
        </div>
    </div>

    <script>
        const produtos = <?php echo json_encode($produtos->fetch_all(MYSQLI_ASSOC)); ?>;
        let itemCount = 0;

        function adicionarItem() {
            itemCount++;
            const itemHtml = `
                <div class="item-row" id="item-${itemCount}">
                    <div class="form-row-with-btn">
                        <select name="itens[${itemCount}][id_produto]" class="produto-select" onchange="atualizarValor(${itemCount})">
                            <option value="">Selecione um produto</option>
                            ${produtos.map(p => `<option value="${p.id}" data-valor="${p.valor_unitario}">${p.nome}</option>`).join('')}
                        </select>
                        <button type="button" class="btn-quick-add" onclick="abrirModalProduto()">+ Novo</button>
                    </div>
                    <input type="number" name="itens[${itemCount}][quantidade]" placeholder="Qtd" min="0" onchange="atualizarValor(${itemCount})" class="quantidade-input">
                    <input type="number" name="itens[${itemCount}][valor_unitario]" placeholder="Valor" step="0.01" min="0" class="valor-input" onchange="atualizarValor(${itemCount})">
                    <input type="number" name="itens[${itemCount}][desconto]" placeholder="Desc %" min="0" max="1" step="0.01" value="0" onchange="atualizarValor(${itemCount})" class="desconto-input">
                    <input type="text" readonly class="valor-total-input" placeholder="Total">
                    <button type="button" class="btn-remove" onclick="removerItem(${itemCount})">Remover</button>
                </div>
            `;
            document.getElementById('items-list').insertAdjacentHTML('beforeend', itemHtml);
        }

        function atualizarValor(itemNumber) {
            const select = document.querySelector(`#item-${itemNumber} .produto-select`);
            const quantidade = parseFloat(document.querySelector(`#item-${itemNumber} .quantidade-input`).value) || 0;
            const desconto = parseFloat(document.querySelector(`#item-${itemNumber} .desconto-input`).value) || 0;
            const valorInput = document.querySelector(`#item-${itemNumber} .valor-input`);
            const valorTotalInput = document.querySelector(`#item-${itemNumber} .valor-total-input`);

            // Se o campo de valor está vazio e um produto foi selecionado, carrega o preço do cadastro
            if (select.value && !valorInput.value) {
                const produto = produtos.find(p => p.id == select.value);
                if (produto) {
                    const valor = parseFloat(produto.valor_unitario);
                    valorInput.value = valor.toFixed(2);
                }
            }

            // Usa o valor que está no campo de input (editado ou não)
            const valor = parseFloat(valorInput.value) || 0;
            if (valor > 0) {
                const valorTotal = quantidade * valor * (1 - desconto);
                valorTotalInput.value = 'R$ ' + valorTotal.toFixed(2);
            } else {
                valorTotalInput.value = 'R$ 0.00';
            }

            atualizarTotalVenda();
        }

        function removerItem(itemNumber) {
            document.getElementById(`item-${itemNumber}`).remove();
            atualizarTotalVenda();
        }

        function atualizarTotalVenda() {
            let total = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const quantidade = parseFloat(row.querySelector('.quantidade-input').value) || 0;
                const valor = parseFloat(row.querySelector('.valor-input').value) || 0;
                const desconto = parseFloat(row.querySelector('.desconto-input').value) || 0;
                if (quantidade > 0 && valor > 0) {
                    total += quantidade * valor * (1 - desconto);
                }
            });
            document.getElementById('total-venda').textContent = total.toFixed(2);
        }

        // Funções do Modal de Cliente
        function abrirModalCliente() {
            document.getElementById('modalCliente').classList.add('show');
        }

        function fecharModalCliente() {
            document.getElementById('modalCliente').classList.remove('show');
            document.getElementById('formNovoCliente').reset();
            document.getElementById('modalClienteMensagem').innerHTML = '';
        }

        function salvarNovoCliente(event) {
            event.preventDefault();
            const formData = new FormData(document.getElementById('formNovoCliente'));
            formData.append('acao', 'add_cliente');

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const mensagemDiv = document.getElementById('modalClienteMensagem');
                if (data.sucesso) {
                    mensagemDiv.innerHTML = `<div class="modal-mensagem sucesso">${data.mensagem}</div>`;
                    
                    // Adicionar o novo cliente ao select
                    const select = document.getElementById('id_cliente');
                    const option = document.createElement('option');
                    option.value = data.cliente.id;
                    option.textContent = data.cliente.nome;
                    select.appendChild(option);
                    select.value = data.cliente.id;

                    // Limpar formulário e fechar após 2 segundos
                    setTimeout(() => {
                        fecharModalCliente();
                    }, 1500);
                } else {
                    mensagemDiv.innerHTML = `<div class="modal-mensagem erro">${data.mensagem}</div>`;
                }
            })
            .catch(error => {
                document.getElementById('modalClienteMensagem').innerHTML = `<div class="modal-mensagem erro">Erro ao salvar cliente</div>`;
            });
        }

        // Funções do Modal de Produto
        function abrirModalProduto() {
            document.getElementById('modalProduto').classList.add('show');
        }

        function fecharModalProduto() {
            document.getElementById('modalProduto').classList.remove('show');
            document.getElementById('formNovoProduto').reset();
            document.getElementById('modalProdutoMensagem').innerHTML = '';
        }

        function salvarNovoProduto(event) {
            event.preventDefault();
            const formData = new FormData(document.getElementById('formNovoProduto'));
            formData.append('acao', 'add_produto');

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const mensagemDiv = document.getElementById('modalProdutoMensagem');
                if (data.sucesso) {
                    mensagemDiv.innerHTML = `<div class="modal-mensagem sucesso">${data.mensagem}</div>`;
                    
                    // Adicionar o novo produto à lista
                    produtos.push(data.produto);

                    // Atualizar todos os selects de produtos
                    document.querySelectorAll('.produto-select').forEach(select => {
                        const option = document.createElement('option');
                        option.value = data.produto.id;
                        option.textContent = data.produto.nome;
                        option.setAttribute('data-valor', data.produto.valor_unitario);
                        select.appendChild(option);
                    });

                    // Limpar formulário e fechar após 2 segundos
                    setTimeout(() => {
                        fecharModalProduto();
                    }, 1500);
                } else {
                    mensagemDiv.innerHTML = `<div class="modal-mensagem erro">${data.mensagem}</div>`;
                }
            })
            .catch(error => {
                document.getElementById('modalProdutoMensagem').innerHTML = `<div class="modal-mensagem erro">Erro ao salvar produto</div>`;
            });
        }

        // Funcoes do Modal de Vendedor
        function abrirModalVendedor() {
            document.getElementById('modalVendedor').classList.add('show');
        }

        function fecharModalVendedor() {
            document.getElementById('modalVendedor').classList.remove('show');
            document.getElementById('formNovoVendedor').reset();
            document.getElementById('modalVendedorMensagem').innerHTML = '';
        }

        function salvarNovoVendedor(event) {
            event.preventDefault();
            const formData = new FormData(document.getElementById('formNovoVendedor'));
            formData.append('acao', 'add_vendedor');

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const mensagemDiv = document.getElementById('modalVendedorMensagem');
                if (data.sucesso) {
                    mensagemDiv.innerHTML = `<div class="modal-mensagem sucesso">${data.mensagem}</div>`;
                    
                    // Adicionar o novo vendedor ao select
                    const select = document.getElementById('id_vendedor');
                    const option = document.createElement('option');
                    option.value = data.vendedor.id;
                    option.textContent = data.vendedor.nome;
                    select.appendChild(option);
                    select.value = data.vendedor.id;

                    // Limpar formulario e fechar apos 2 segundos
                    setTimeout(() => {
                        fecharModalVendedor();
                    }, 1500);
                } else {
                    mensagemDiv.innerHTML = `<div class="modal-mensagem erro">${data.mensagem}</div>`;
                }
            })
            .catch(error => {
                document.getElementById('modalVendedorMensagem').innerHTML = `<div class="modal-mensagem erro">Erro ao salvar vendedor</div>`;
            });
        }

        // Fechar modal ao clicar fora dele
        window.onclick = function(event) {
            const modalCliente = document.getElementById('modalCliente');
            const modalProduto = document.getElementById('modalProduto');
            const modalVendedor = document.getElementById('modalVendedor');
            
            if (event.target === modalCliente) {
                fecharModalCliente();
            }
            if (event.target === modalProduto) {
                fecharModalProduto();
            }
            if (event.target === modalVendedor) {
                fecharModalVendedor();
            }
        }

        // Adicionar um item inicial
        adicionarItem();
    </script>
</body>
</html>
