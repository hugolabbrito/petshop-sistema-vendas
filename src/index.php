<?php
include 'config.php';

// Buscar dados para o dashboard
$sql_vendas_hoje = "SELECT COUNT(*) as total_vendas, SUM(valor_total) as faturamento FROM vendas WHERE data_venda = CURDATE()";
$result_vendas_hoje = $conn->query($sql_vendas_hoje);
$dados_hoje = $result_vendas_hoje->fetch_assoc();

$sql_vendas_mes = "SELECT COUNT(*) as total_vendas, SUM(valor_total) as faturamento FROM vendas WHERE MONTH(data_venda) = MONTH(CURDATE()) AND YEAR(data_venda) = YEAR(CURDATE())";
$result_vendas_mes = $conn->query($sql_vendas_mes);
$dados_mes = $result_vendas_mes->fetch_assoc();

$sql_produtos_top = "SELECT p.nome, SUM(vi.quantidade) as qtd_vendida, SUM(vi.quantidade * vi.valor_unitario_item * (1 - vi.desconto_item)) as faturamento
                     FROM venda_itens vi
                     JOIN produtos p ON vi.id_produto = p.id
                     GROUP BY p.id
                     ORDER BY faturamento DESC
                     LIMIT 5";
$result_produtos_top = $conn->query($sql_produtos_top);

$sql_vendedores_top = "SELECT v.nome, COUNT(vnd.id) as total_vendas, SUM(vnd.valor_total) as faturamento
                       FROM vendas vnd
                       JOIN vendedores v ON vnd.id_vendedor = v.id
                       GROUP BY v.id
                       ORDER BY faturamento DESC";
$result_vendedores_top = $conn->query($sql_vendedores_top);

$sql_faturamento_categoria = "SELECT c.nome, SUM(vi.quantidade * vi.valor_unitario_item * (1 - vi.desconto_item)) as faturamento
                              FROM venda_itens vi
                              JOIN produtos p ON vi.id_produto = p.id
                              JOIN categorias c ON p.id_categoria = c.id
                              GROUP BY c.id
                              ORDER BY faturamento DESC";
$result_faturamento_categoria = $conn->query($sql_faturamento_categoria);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetShop - Sistema de Vendas</title>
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
            max-width: 1400px;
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

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .card-value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .card-label {
            color: #666;
            font-size: 14px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow-x: auto;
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

        .currency {
            color: #27ae60;
            font-weight: bold;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
        }

        @media (max-width: 768px) {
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
            <h1>🐾 PetShop - Sistema de Vendas</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="venda.php">Nova Venda</a>
                <a href="relatorio.php">Relatório</a>
                <a href="clientes.php">Clientes</a>
                <a href="vendedores.php">Vendedores</a>
                <a href="produtos.php">Produtos</a>
            </nav>
        </header>

        <div class="dashboard">
            <div class="card">
                <h2>Vendas Hoje</h2>
                <div class="card-value"><?php echo $dados_hoje['total_vendas'] ?? 0; ?></div>
                <div class="card-label">Faturamento: <span class="currency">R$ <?php echo number_format($dados_hoje['faturamento'] ?? 0, 2, ',', '.'); ?></span></div>
            </div>

            <div class="card">
                <h2>Vendas Este Mês</h2>
                <div class="card-value"><?php echo $dados_mes['total_vendas'] ?? 0; ?></div>
                <div class="card-label">Faturamento: <span class="currency">R$ <?php echo number_format($dados_mes['faturamento'] ?? 0, 2, ',', '.'); ?></span></div>
            </div>

            <div class="card">
                <h2>Total de Produtos</h2>
                <div class="card-value"><?php echo $conn->query("SELECT COUNT(*) as total FROM produtos")->fetch_assoc()['total']; ?></div>
                <div class="card-label">Cadastrados no sistema</div>
            </div>
        </div>

        <div class="grid-2">
            <div class="table-container">
                <h2>🏆 Top 5 Produtos Mais Vendidos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Quantidade</th>
                            <th>Faturamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result_produtos_top->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nome']); ?></td>
                                <td><?php echo $row['qtd_vendida']; ?></td>
                                <td class="currency">R$ <?php echo number_format($row['faturamento'], 2, ',', '.'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-container">
                <h2>👥 Desempenho dos Vendedores</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Vendedor</th>
                            <th>Vendas</th>
                            <th>Faturamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result_vendedores_top->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nome']); ?></td>
                                <td><?php echo $row['total_vendas']; ?></td>
                                <td class="currency">R$ <?php echo number_format($row['faturamento'], 2, ',', '.'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-container" style="margin-top: 20px;">
            <h2>📦 Faturamento por Categoria</h2>
            <table>
                <thead>
                    <tr>
                        <th>Categoria</th>
                        <th>Faturamento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result_faturamento_categoria->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td class="currency">R$ <?php echo number_format($row['faturamento'], 2, ',', '.'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
