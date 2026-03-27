<?php
include 'config.php';

$mensagem = '';
$tipo_mensagem = '';

// Processar adição de novo vendedor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'adicionar') {
    $nome = $conn->real_escape_string($_POST['nome']);

    $sql = "INSERT INTO vendedores (nome) VALUES ('$nome')";
    if ($conn->query($sql) === TRUE) {
        $mensagem = 'Vendedor adicionado com sucesso!';
        $tipo_mensagem = 'sucesso';
    } else {
        $mensagem = 'Erro ao adicionar vendedor: ' . $conn->error;
        $tipo_mensagem = 'erro';
    }
}

// Processar exclusão de vendedor
if (isset($_GET['deletar'])) {
    $id = intval($_GET['deletar']);
    $sql = "DELETE FROM vendedores WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $mensagem = 'Vendedor removido com sucesso!';
        $tipo_mensagem = 'sucesso';
    } else {
        $mensagem = 'Erro ao remover vendedor: ' . $conn->error;
        $tipo_mensagem = 'erro';
    }
}

// Buscar vendedores
$vendedores = $conn->query("SELECT id, nome FROM vendedores ORDER BY nome");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendedores - PetShop</title>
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
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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

        .btn-delete {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 12px;
        }

        .btn-delete:hover {
            background: #c0392b;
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
            <h1>🐾 PetShop - Gerenciamento de Vendedores</h1>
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
            <h2>Adicionar Novo Vendedor</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="adicionar">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nome">Nome do Vendedor:</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                </div>
                <button type="submit" class="btn-submit">Adicionar Vendedor</button>
            </form>
        </div>

        <div class="tabela-container">
            <h2>Vendedores Cadastrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($vendedor = $vendedores->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($vendedor['nome']); ?></td>
                            <td>
                                <a href="?deletar=<?php echo $vendedor['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja remover este vendedor?')">Remover</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
