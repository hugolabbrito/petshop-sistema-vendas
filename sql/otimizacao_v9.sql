-- Script de Otimização do Banco de Dados PetShop v9
-- Este script adiciona índices e restrições para melhorar performance e integridade dos dados
-- Pode ser executado com segurança sem afetar os dados existentes

USE petshop_vendas;

-- ========================================
-- 1. ADICIONAR ÍNDICES PARA PERFORMANCE
-- ========================================

-- Índice para busca rápida de produtos por nome
ALTER TABLE `produtos` ADD INDEX `idx_nome_produto` (`nome`);

-- Índice para busca rápida de clientes por nome
ALTER TABLE `clientes` ADD INDEX `idx_nome_cliente` (`nome`);

-- Índice para filtros de relatório por data de venda
ALTER TABLE `vendas` ADD INDEX `idx_data_venda` (`data_venda`);

-- Índice para filtros de relatório por vendedor
ALTER TABLE `vendas` ADD INDEX `idx_id_vendedor` (`id_vendedor`);

-- Índice para filtros de relatório por cliente
ALTER TABLE `vendas` ADD INDEX `idx_id_cliente` (`id_cliente`);

-- Índice para busca rápida de itens por venda
ALTER TABLE `venda_itens` ADD INDEX `idx_id_venda` (`id_venda`);

-- ========================================
-- 2. ADICIONAR RESTRIÇÃO UNIQUE PARA PRODUTOS
-- ========================================

-- Adiciona restrição UNIQUE na coluna nome da tabela produtos
-- Isso garante que não haverá dois produtos com o mesmo nome no banco de dados
ALTER TABLE `produtos` ADD CONSTRAINT `unique_nome_produto` UNIQUE (`nome`);

-- ========================================
-- 3. VERIFICAÇÃO DE INTEGRIDADE
-- ========================================

-- Verificar se há produtos órfãos (sem categoria válida)
-- Este SELECT retornará produtos cujo id_categoria não existe em categorias
SELECT p.id, p.nome, p.id_categoria 
FROM produtos p 
LEFT JOIN categorias c ON p.id_categoria = c.id 
WHERE p.id_categoria IS NOT NULL AND c.id IS NULL;

-- Verificar se há vendas órfãs (sem cliente ou vendedor válido)
SELECT v.id, v.data_venda, v.id_cliente, v.id_vendedor 
FROM vendas v 
LEFT JOIN clientes c ON v.id_cliente = c.id 
LEFT JOIN vendedores vnd ON v.id_vendedor = vnd.id 
WHERE (v.id_cliente IS NOT NULL AND c.id IS NULL) 
   OR (v.id_vendedor IS NOT NULL AND vnd.id IS NULL);

-- ========================================
-- 4. ESTATÍSTICAS DO BANCO DE DADOS
-- ========================================

-- Contar total de registros por tabela
SELECT 'categorias' as tabela, COUNT(*) as total FROM categorias
UNION ALL
SELECT 'clientes', COUNT(*) FROM clientes
UNION ALL
SELECT 'produtos', COUNT(*) FROM produtos
UNION ALL
SELECT 'vendedores', COUNT(*) FROM vendedores
UNION ALL
SELECT 'vendas', COUNT(*) FROM vendas
UNION ALL
SELECT 'venda_itens', COUNT(*) FROM venda_itens;

-- ========================================
-- 5. ANÁLISE DE FATURAMENTO
-- ========================================

-- Faturamento total do período
SELECT 
    SUM(valor_total) as faturamento_total,
    COUNT(*) as total_vendas,
    AVG(valor_total) as ticket_medio,
    MIN(valor_total) as menor_venda,
    MAX(valor_total) as maior_venda
FROM vendas;

-- Faturamento por vendedor
SELECT 
    vnd.nome as vendedor,
    COUNT(v.id) as total_vendas,
    SUM(v.valor_total) as faturamento,
    AVG(v.valor_total) as ticket_medio
FROM vendas v
JOIN vendedores vnd ON v.id_vendedor = vnd.id
GROUP BY v.id_vendedor, vnd.nome
ORDER BY faturamento DESC;

-- Produtos mais vendidos
SELECT 
    p.nome as produto,
    c.nome as categoria,
    SUM(vi.quantidade) as quantidade_vendida,
    SUM(vi.quantidade * vi.valor_unitario_item * (1 - vi.desconto_item)) as faturamento
FROM venda_itens vi
JOIN produtos p ON vi.id_produto = p.id
JOIN categorias c ON p.id_categoria = c.id
WHERE vi.id_produto IS NOT NULL
GROUP BY vi.id_produto, p.nome, c.nome
ORDER BY quantidade_vendida DESC;

-- ========================================
-- FIM DO SCRIPT DE OTIMIZAÇÃO
-- ========================================
-- Mensagem de sucesso
SELECT 'Otimização do banco de dados concluída com sucesso!' as Status;
