USE petshop_vendas;

-- Desativar verificações de chave estrangeira temporariamente
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Remover a chave estrangeira existente em venda_itens que referencia produtos
ALTER TABLE venda_itens
DROP FOREIGN KEY IF EXISTS venda_itens_ibfk_2; -- Ou o nome da sua FK, que pode ser diferente dependendo da versão do MySQL

-- 2. Adicionar a chave estrangeira novamente com ON DELETE SET NULL
ALTER TABLE venda_itens
ADD CONSTRAINT fk_id_produto
FOREIGN KEY (id_produto)
REFERENCES produtos(id)
ON DELETE SET NULL;

-- Reativar verificações de chave estrangeira
SET FOREIGN_KEY_CHECKS = 1;

-- Mensagem para o usuário após a execução
SELECT 'Chave estrangeira fk_id_produto em venda_itens atualizada com ON DELETE SET NULL.' AS Status;
