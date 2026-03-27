USE petshop_vendas;

-- Desativar verificações de chave estrangeira temporariamente
SET FOREIGN_KEY_CHECKS = 0;

-- Limpar tabelas na ordem correta (filhos antes dos pais)
DELETE FROM venda_itens;
DELETE FROM vendas;
DELETE FROM produtos;
DELETE FROM clientes;
DELETE FROM vendedores;
DELETE FROM categorias;

-- Resetar auto-incrementos (opcional, mas boa prática)
ALTER TABLE categorias AUTO_INCREMENT = 1;
ALTER TABLE produtos AUTO_INCREMENT = 1;
ALTER TABLE clientes AUTO_INCREMENT = 1;
ALTER TABLE vendedores AUTO_INCREMENT = 1;
ALTER TABLE vendas AUTO_INCREMENT = 1;
ALTER TABLE venda_itens AUTO_INCREMENT = 1;

-- Re-inserir categorias padrão
INSERT INTO categorias (id, nome) VALUES
(1, 'Alimentação'),
(2, 'Higiene'),
(3, 'Medicamentos'),
(4, 'Acessórios'),
(5, 'Brinquedos'),
(6, 'Outros');

-- Re-inserir produtos padrão
INSERT INTO produtos (id, nome, id_categoria, valor_unitario, estoque) VALUES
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

-- Inserir o vendedor Hugo Leonardo
INSERT INTO vendedores (id, nome) VALUES (1, 'Hugo Leonardo');

-- Reativar verificações de chave estrangeira
SET FOREIGN_KEY_CHECKS = 1;
