<?php
include 'config.php';

// Filtros
$data_inicio = $_GET['data_inicio'] ?? date('Y-m-01');
$data_fim = $_GET['data_fim'] ?? date('Y-m-d');
$vendedor_filtro = $_GET['vendedor'] ?? '';

// Construir query com filtros
$where = "WHERE v.data_venda BETWEEN '$data_inicio' AND '$data_fim'";
if ($vendedor_filtro) {
    $where .= " AND v.id_vendedor = $vendedor_filtro";
}

$sql_vendas = "SELECT v.id, v.data_venda, v.hora_venda, c.nome as cliente, vnd.nome as vendedor, v.forma_pagamento, v.valor_total
               FROM vendas v
               JOIN clientes c ON v.id_cliente = c.id
               JOIN vendedores vnd ON v.id_vendedor = vnd.id
               $where
               ORDER BY v.data_venda DESC, v.hora_venda DESC";

$result_vendas = $conn->query($sql_vendas);

// Buscar vendedores para o filtro
$vendedores = $conn->query("SELECT id, nome FROM vendedores ORDER BY nome");

// Calcular totais
$sql_totais = "SELECT COUNT(*) as total_vendas, SUM(valor_total) as faturamento_total
               FROM vendas v
               $where";
$result_totais = $conn->query($sql_totais);
$totais = $result_totais->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Vendas - PetShop</title>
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

        .filtros {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .filtros-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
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

        .btn-filtrar {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            font-weight: 600;
        }

        .btn-filtrar:hover {
            background: #764ba2;
        }

        .resumo {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .resumo-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .resumo-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .resumo-card .valor {
            color: #667eea;
            font-size: 28px;
            font-weight: bold;
        }

        .tabela-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

        .sem-dados {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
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
            <h1>🐾 PetShop - Relatório de Vendas</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="venda.php">Nova Venda</a>
                <a href="relatorio.php">Relatório</a>
                <a href="clientes.php">Clientes</a>
                <a href="vendedores.php">Vendedores</a>
                <a href="produtos.php">Produtos</a>
            </nav>
        </header>

        <div class="filtros">
            <form method="GET">
                <div class="filtros-row">
                    <div class="form-group">
                        <label for="data_inicio">Data Inicial:</label>
                        <input type="date" id="data_inicio" name="data_inicio" value="<?php echo $data_inicio; ?>">
                    </div>
                    <div class="form-group">
                        <label for="data_fim">Data Final:</label>
                        <input type="date" id="data_fim" name="data_fim" value="<?php echo $data_fim; ?>">
                    </div>
                    <div class="form-group">
                        <label for="vendedor">Vendedor:</label>
                        <select id="vendedor" name="vendedor">
                            <option value="">Todos os vendedores</option>
                            <?php while ($vendedor = $vendedores->fetch_assoc()): ?>
                                <option value="<?php echo $vendedor['id']; ?>" <?php echo $vendedor_filtro == $vendedor['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($vendedor['nome']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-filtrar">Filtrar</button>
                </div>
            </form>
        </div>

        <div class="resumo">
            <div class="resumo-card">
                <h3>Total de Vendas</h3>
                <div class="valor"><?php echo $totais['total_vendas'] ?? 0; ?></div>
            </div>
            <div class="resumo-card">
                <h3>Faturamento Total</h3>
                <div class="valor currency">R$ <?php echo number_format($totais['faturamento_total'] ?? 0, 2, ',', '.'); ?></div>
            </div>
        </div>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Forma de Pagamento</th>
                        <th>Valor Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_vendas->num_rows > 0): ?>
                        <?php while ($venda = $result_vendas->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($venda['data_venda'])); ?></td>
                                <td><?php echo $venda['hora_venda']; ?></td>
                                <td><?php echo htmlspecialchars($venda['cliente']); ?></td>
                                <td><?php echo htmlspecialchars($venda['vendedor']); ?></td>
                                <td><?php echo htmlspecialchars($venda['forma_pagamento']); ?></td>
                                <td class="currency">R$ <?php echo number_format($venda['valor_total'], 2, ',', '.'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="sem-dados">Nenhuma venda encontrada para o período selecionado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
