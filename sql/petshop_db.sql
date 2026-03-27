CREATE DATABASE IF NOT EXISTS petshop_vendas;
USE petshop_vendas;

-- Tabela de Categorias de Produtos
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE
);

-- Tabela de Produtos
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    id_categoria INT,
    valor_unitario DECIMAL(10, 2) NOT NULL,
    estoque INT DEFAULT 0,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id)
);

-- Tabela de Clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(255),
    endereco VARCHAR(255)
);

-- Tabela de Vendedores
CREATE TABLE IF NOT EXISTS vendedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL UNIQUE
);

-- Tabela de Vendas
CREATE TABLE IF NOT EXISTS vendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_venda DATE NOT NULL,
    hora_venda TIME NOT NULL,
    id_cliente INT,
    id_vendedor INT,
    forma_pagamento VARCHAR(50),
    valor_total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id),
    FOREIGN KEY (id_vendedor) REFERENCES vendedores(id)
);

-- Tabela de Itens da Venda (para detalhar cada produto em uma venda)
CREATE TABLE IF NOT EXISTS venda_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_venda INT,
    id_produto INT,
    quantidade INT NOT NULL,
    valor_unitario_item DECIMAL(10, 2) NOT NULL,
    desconto_item DECIMAL(5, 2) DEFAULT 0.00,
    FOREIGN KEY (id_venda) REFERENCES vendas(id),
    FOREIGN KEY (id_produto) REFERENCES produtos(id) ON DELETE SET NULL
);

-- Inserção de dados de exemplo

-- Categorias
INSERT IGNORE INTO categorias (id, nome) VALUES
(1, 'Alimentação'),
(2, 'Higiene'),
(3, 'Medicamentos'),
(4, 'Acessórios'),
(5, 'Brinquedos'),
(6, 'Outros');

-- Produtos
INSERT IGNORE INTO produtos (id, nome, id_categoria, valor_unitario, estoque) VALUES
(1, 'Ração Golden Adulto 15kg', 1, 189.90, 50),
(2, 'Shampoo Sanol Dog 500ml', 2, 32.50, 100),
(3, 'Antipulgas Frontline Plus', 3, 89.00, 75),
(4, 'Coleira Couro M', 4, 45.00, 80),
(5, 'Petisco Bifinho Frango 500g', 1, 25.00, 120),
(6, 'Condicionador Pet Clean 1L', 2, 40.00, 60),
(7, 'Cama Pet Tamanho G', 4, 120.00, 30),
(8, 'Vermífugo Drontal Plus', 3, 70.00, 50),
(9, 'Ração Whiskas Gato 3kg', 1, 55.00, 90),
(10, 'Escova Dental Pet', 2, 15.00, 110);

-- Clientes
INSERT IGNORE INTO clientes (id, nome, telefone, email, endereco) VALUES
(1, 'Maria Silva', '11987654321', 'maria.silva@email.com', 'Rua A, 123'),
(2, 'João Pereira', '11998765432', 'joao.pereira@email.com', 'Av. B, 456'),
(3, 'Ana Costa', '11976543210', 'ana.costa@email.com', 'Rua C, 789');

-- Vendedores
INSERT IGNORE INTO vendedores (id, nome) VALUES
(1, 'Ana Paula'),
(2, 'Carlos'),
(3, 'Marcos'),
(4, 'Juliana');

-- Vendas (3 registros com datas diferentes)
INSERT IGNORE INTO vendas (id, data_venda, hora_venda, id_cliente, id_vendedor, forma_pagamento, valor_total) VALUES
(1, '2026-03-20', '09:15:00', 1, 1, 'PIX', 360.81),
(2, '2026-03-21', '10:30:00', 2, 2, 'Dinheiro', 32.50),
(3, '2026-03-22', '11:00:00', 3, 1, 'Cartão de Crédito', 240.30);

-- Itens da Venda
INSERT IGNORE INTO venda_itens (id_venda, id_produto, quantidade, valor_unitario_item, desconto_item) VALUES
(1, 1, 2, 189.90, 0.05),
(2, 2, 1, 32.50, 0.00),
(3, 3, 3, 89.00, 0.10);
