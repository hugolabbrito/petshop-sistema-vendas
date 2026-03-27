<?php
include 'config.php';

header('Content-Type: application/json');

$acao = $_GET['acao'] ?? $_POST['acao'] ?? '';

// Retornar lista de produtos em JSON
if ($acao == 'get_produtos') {
    $result = $conn->query("SELECT id, nome, valor_unitario FROM produtos ORDER BY nome");
    $produtos = [];
    while ($row = $result->fetch_assoc()) {
        $produtos[] = $row;
    }
    echo json_encode($produtos);
    exit;
}

// Retornar lista de clientes em JSON
if ($acao == 'get_clientes') {
    $result = $conn->query("SELECT id, nome FROM clientes ORDER BY nome");
    $clientes = [];
    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
    }
    echo json_encode($clientes);
    exit;
}

// Retornar lista de categorias em JSON
if ($acao == 'get_categorias') {
    $result = $conn->query("SELECT id, nome FROM categorias ORDER BY nome");
    $categorias = [];
    while ($row = $result->fetch_assoc()) {
        $categorias[] = $row;
    }
    echo json_encode($categorias);
    exit;
}

// Retornar lista de vendedores em JSON
if ($acao == 'get_vendedores') {
    $result = $conn->query("SELECT id, nome FROM vendedores ORDER BY nome");
    $vendedores = [];
    while ($row = $result->fetch_assoc()) {
        $vendedores[] = $row;
    }
    echo json_encode($vendedores);
    exit;
}

// Adicionar novo cliente
if ($acao == 'add_cliente' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $conn->real_escape_string($_POST['nome']);
    $telefone = $conn->real_escape_string($_POST['telefone'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $endereco = $conn->real_escape_string($_POST['endereco'] ?? '');

    $sql = "INSERT INTO clientes (nome, telefone, email, endereco) VALUES ('$nome', '$telefone', '$email', '$endereco')";
    
    if ($conn->query($sql) === TRUE) {
        $novo_cliente = [
            'id' => $conn->insert_id,
            'nome' => $nome
        ];
        echo json_encode(['sucesso' => true, 'cliente' => $novo_cliente, 'mensagem' => 'Cliente adicionado com sucesso!']);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao adicionar cliente: ' . $conn->error]);
    }
    exit;
}

// Verificar se produto já existe
if ($acao == 'verificar_produto' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $conn->real_escape_string($_POST['nome']);
    $id_produto = intval($_POST['id_produto'] ?? 0);
    
    if ($id_produto > 0) {
        // Se é edição, verificar se existe outro com o mesmo nome
        $sql = "SELECT id FROM produtos WHERE nome = '$nome' AND id != $id_produto";
    } else {
        // Se é novo, verificar se existe qualquer um com esse nome
        $sql = "SELECT id FROM produtos WHERE nome = '$nome'";
    }
    
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo json_encode(['existe' => true, 'mensagem' => 'Este produto já está cadastrado!']);
    } else {
        echo json_encode(['existe' => false]);
    }
    exit;
}

// Adicionar novo produto
if ($acao == 'add_produto' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $conn->real_escape_string($_POST['nome']);
    $id_categoria = intval($_POST['id_categoria']);
    $valor_unitario = floatval($_POST['valor_unitario']);
    $estoque = intval($_POST['estoque']);

    // Verificar se já existe
    $check = $conn->query("SELECT id FROM produtos WHERE nome = '$nome'");
    if ($check->num_rows > 0) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Este produto já está cadastrado!']);
        exit;
    }

    $sql = "INSERT INTO produtos (nome, id_categoria, valor_unitario, estoque) VALUES ('$nome', $id_categoria, $valor_unitario, $estoque)";
    
    if ($conn->query($sql) === TRUE) {
        $novo_produto = [
            'id' => $conn->insert_id,
            'nome' => $nome,
            'valor_unitario' => $valor_unitario
        ];
        echo json_encode(['sucesso' => true, 'produto' => $novo_produto, 'mensagem' => 'Produto adicionado com sucesso!']);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao adicionar produto: ' . $conn->error]);
    }
    exit;
}

// Editar produto
if ($acao == 'edit_produto' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $nome = $conn->real_escape_string($_POST['nome']);
    $valor_unitario = floatval($_POST['valor_unitario']);
    $estoque = intval($_POST['estoque']);

    // Verificar se outro produto tem o mesmo nome
    $check = $conn->query("SELECT id FROM produtos WHERE nome = '$nome' AND id != $id");
    if ($check->num_rows > 0) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Já existe outro produto com este nome!']);
        exit;
    }

    $sql = "UPDATE produtos SET nome = '$nome', valor_unitario = $valor_unitario, estoque = $estoque WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['sucesso' => true, 'mensagem' => 'Produto atualizado com sucesso!']);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao atualizar produto: ' . $conn->error]);
    }
    exit;
}

// Adicionar novo vendedor
if ($acao == 'add_vendedor' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $conn->real_escape_string($_POST['nome']);

    $sql = "INSERT INTO vendedores (nome) VALUES ('$nome')";
    
    if ($conn->query($sql) === TRUE) {
        $novo_vendedor = [
            'id' => $conn->insert_id,
            'nome' => $nome
        ];
        echo json_encode(['sucesso' => true, 'vendedor' => $novo_vendedor, 'mensagem' => 'Vendedor adicionado com sucesso!']);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao adicionar vendedor: ' . $conn->error]);
    }
    exit;
}

echo json_encode(['sucesso' => false, 'mensagem' => 'Ação não reconhecida']);
?>
