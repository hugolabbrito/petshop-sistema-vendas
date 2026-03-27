<?php
include 'config.php';

$mensagem = '';
$tipo_mensagem = '';

// Processar adição de novo produto
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'adicionar') {
    $nome = $conn->real_escape_string($_POST['nome']);
    $id_categoria = intval($_POST['id_categoria']);
    $valor_unitario = floatval($_POST['valor_unitario']);
    $estoque = intval($_POST['estoque']);

    // Verificar se já existe
    $check = $conn->query("SELECT id FROM produtos WHERE nome = '$nome'");
    if ($check->num_rows > 0) {
        $mensagem = 'Este produto já está cadastrado!';
        $tipo_mensagem = 'erro';
    } else {
        $sql = "INSERT INTO produtos (nome, id_categoria, valor_unitario, estoque) VALUES ('$nome', $id_categoria, $valor_unitario, $estoque)";
        if ($conn->query($sql) === TRUE) {
            $mensagem = 'Produto adicionado com sucesso!';
            $tipo_mensagem = 'sucesso';
        } else {
            $mensagem = 'Erro ao adicionar produto: ' . $conn->error;
            $tipo_mensagem = 'erro';
        }
    }
}

// Processar edição de produto
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'editar') {
    $id = intval($_POST['id']);
    $nome = $conn->real_escape_string($_POST['nome']);
    $valor_unitario = floatval($_POST['valor_unitario']);
    $estoque = intval($_POST['estoque']);

    // Verificar se outro produto tem o mesmo nome
    $check = $conn->query("SELECT id FROM produtos WHERE nome = '$nome' AND id != $id");
    if ($check->num_rows > 0) {
        $mensagem = 'Já existe outro produto com este nome!';
        $tipo_mensagem = 'erro';
    } else {
        $sql = "UPDATE produtos SET nome = '$nome', valor_unitario = $valor_unitario, estoque = $estoque WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            $mensagem = 'Produto atualizado com sucesso!';
            $tipo_mensagem = 'sucesso';
        } else {
            $mensagem = 'Erro ao atualizar produto: ' . $conn->error;
            $tipo_mensagem = 'erro';
        }
    }
}

// Processar exclusão de produto
if (isset($_GET['deletar'])) {
    $id = intval($_GET['deletar']);
    $sql = "DELETE FROM produtos WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $mensagem = 'Produto removido com sucesso!';
        $tipo_mensagem = 'sucesso';
    } else {
        $mensagem = 'Erro ao remover produto: ' . $conn->error;
        $tipo_mensagem = 'erro';
    }
}

// Buscar produtos
$produtos = $conn->query("SELECT p.id, p.nome, c.nome as categoria, p.valor_unitario, p.estoque FROM produtos p LEFT JOIN categorias c ON p.id_categoria = c.id ORDER BY p.nome");

// Buscar categorias
$categorias = $conn->query("SELECT id, nome FROM categorias ORDER BY nome");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - PetShop</title>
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
            max-width: 1200px;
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
            flex-wrap: wrap;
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

        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .form-container h2 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        input, select {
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

        .btn-submit {
            background: #27ae60;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            font-weight: 600;
        }

        .btn-submit:hover {
            background: #229954;
        }

        .tabela-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .tabela-container h2 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        table tr:hover {
            background: #f5f5f5;
        }

        .btn-edit, .btn-delete {
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 12px;
            margin-right: 5px;
        }

        .btn-edit {
            background: #3498db;
            color: white;
        }

        .btn-edit:hover {
            background: #2980b9;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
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
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav {
                width: 100%;
            }

            nav a {
                flex: 1;
                text-align: center;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🐾 PetShop - Gerenciamento de Produtos</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="venda.php">Nova Venda</a>
                <a href="relatorio.php">Relatório</a>
                <a href="clientes.php">Clientes</a>
                <a href="vendedores.php">Vendedores</a>
                <a href="produtos.php">Produtos</a>
            </nav>
        </header>

        <?php if ($mensagem): ?>
            <div class="mensagem <?php echo $tipo_mensagem; ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <h2>Adicionar Novo Produto</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="adicionar">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nome">Nome do Produto:</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    <div class="form-group">
                        <label for="id_categoria">Categoria:</label>
                        <select id="id_categoria" name="id_categoria" required>
                            <option value="">Selecione</option>
                            <?php 
                            $categorias = $conn->query("SELECT id, nome FROM categorias ORDER BY nome");
                            while ($cat = $categorias->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nome']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="valor_unitario">Valor Unitário (R$):</label>
                        <input type="number" id="valor_unitario" name="valor_unitario" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="estoque">Estoque:</label>
                        <input type="number" id="estoque" name="estoque" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn-submit">Adicionar Produto</button>
            </form>
        </div>

        <div class="tabela-container">
            <h2>Produtos Cadastrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Valor Unitário</th>
                        <th>Estoque</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($produto = $produtos->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                            <td><?php echo htmlspecialchars($produto['categoria']); ?></td>
                            <td>R$ <?php echo number_format($produto['valor_unitario'], 2, ',', '.'); ?></td>
                            <td><?php echo $produto['estoque']; ?></td>
                            <td>
                                <button type="button" class="btn-edit" onclick="abrirModalEdicao(<?php echo $produto['id']; ?>, '<?php echo htmlspecialchars($produto['nome']); ?>', <?php echo $produto['valor_unitario']; ?>, <?php echo $produto['estoque']; ?>)">Editar</button>
                                <a href="?deletar=<?php echo $produto['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja remover este produto? O histórico de vendas será mantido.')">Remover</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal para Editar Produto -->
    <div id="modalEdicao" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Editar Produto</h2>
                <button type="button" class="close-btn" onclick="fecharModalEdicao()">&times;</button>
            </div>
            <div id="modalMensagem"></div>
            <form id="formEdicao" onsubmit="salvarEdicao(event)">
                <input type="hidden" id="produtoId" name="id">
                <div class="modal-form-group">
                    <label for="produtoNome">Nome do Produto:</label>
                    <input type="text" id="produtoNome" name="nome" required>
                </div>
                <div class="modal-form-group">
                    <label for="produtoValor">Valor Unitário (R$):</label>
                    <input type="number" id="produtoValor" name="valor_unitario" step="0.01" min="0" required>
                </div>
                <div class="modal-form-group">
                    <label for="produtoEstoque">Estoque:</label>
                    <input type="number" id="produtoEstoque" name="estoque" min="0" required>
                </div>
                <button type="submit" class="modal-btn-submit">Salvar Alterações</button>
            </form>
        </div>
    </div>

    <script>
        function abrirModalEdicao(id, nome, valor, estoque) {
            document.getElementById('produtoId').value = id;
            document.getElementById('produtoNome').value = nome;
            document.getElementById('produtoValor').value = valor;
            document.getElementById('produtoEstoque').value = estoque;
            document.getElementById('modalEdicao').classList.add('show');
        }

        function fecharModalEdicao() {
            document.getElementById('modalEdicao').classList.remove('show');
            document.getElementById('modalMensagem').innerHTML = '';
        }

        function salvarEdicao(event) {
            event.preventDefault();
            const formData = new FormData(document.getElementById('formEdicao'));
            formData.append('acao', 'edit_produto');

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const mensagemDiv = document.getElementById('modalMensagem');
                if (data.sucesso) {
                    mensagemDiv.innerHTML = `<div class="modal-mensagem sucesso">${data.mensagem}</div>`;
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    mensagemDiv.innerHTML = `<div class="modal-mensagem erro">${data.mensagem}</div>`;
                }
            })
            .catch(error => {
                document.getElementById('modalMensagem').innerHTML = `<div class="modal-mensagem erro">Erro ao salvar alterações: ${error}</div>`;
            });
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalEdicao');
            if (event.target === modal) {
                fecharModalEdicao();
            }
        }
    </script>
</body>
</html>
