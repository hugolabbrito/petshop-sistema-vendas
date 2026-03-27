# 🐾 Sistema de Vendas PetShop

Este é um sistema de gerenciamento de vendas simples e eficiente, desenvolvido em PHP e MySQL, ideal para pequenos e médios PetShops. Ele permite o registro de vendas, gerenciamento de produtos, clientes e vendedores, além de fornecer relatórios básicos para acompanhamento.

## ✨ Funcionalidades

*   **Dashboard:** Visão geral das vendas diárias e mensais.
*   **Nova Venda:** Registro intuitivo de vendas com adição de múltiplos itens, cálculo automático de totais, desconto e seleção de cliente/vendedor.
    *   **Cadastro Rápido:** Adicione novos clientes e produtos diretamente na tela de vendas via modais.
    *   **Preço Editável:** Permite ajustar o valor unitário de produtos a granel ou com preços promocionais no momento da venda.
*   **Gerenciamento de Produtos:** Cadastro, edição (nome, preço, estoque) e remoção de produtos. Alerta para produtos duplicados.
*   **Gerenciamento de Clientes:** Cadastro e listagem de clientes.
*   **Gerenciamento de Vendedores:** Cadastro e listagem de vendedores.
*   **Relatórios:** Visualização de vendas por período e vendedor.
*   **Exclusão Segura:** Remoção de produtos sem afetar o histórico de vendas (registros antigos mantêm o valor e indicam "Produto Removido").
*   **Fuso Horário:** Configurado para UTC-03:00 (Bahia, Brasil) para registros de data e hora precisos.

## 🚀 Tecnologias Utilizadas

*   **Backend:** PHP
*   **Banco de Dados:** MySQL/MariaDB
*   **Frontend:** HTML, CSS, JavaScript
*   **Ambiente de Desenvolvimento:** XAMPP (Apache, MySQL)

## ⚙️ Instalação (XAMPP)

Siga os passos abaixo para configurar o sistema no seu ambiente XAMPP:

### 1. Pré-requisitos

*   **XAMPP:** Certifique-se de ter o XAMPP instalado e funcionando (Apache e MySQL). Baixe em [https://www.apachefriends.org/pt_br/index.html](https://www.apachefriends.org/pt_br/index.html).

### 2. Configuração do Banco de Dados

a.  **Crie o Banco de Dados:**
    1.  Abra o seu navegador e acesse: `http://localhost/phpmyadmin/`
    2.  No menu lateral esquerdo, clique em **"Novo"** ou **"Bancos de dados"**.
    3.  Crie um novo banco de dados com o nome `petshop_vendas` e `collation` `utf8mb4_general_ci`.

b.  **Importe a Estrutura e Dados Iniciais:**
    1.  Com o banco `petshop_vendas` selecionado no phpMyAdmin, clique na aba **"Importar"**.
    2.  Clique em **"Escolher arquivo"** e selecione o arquivo `petshop_db.sql` (encontrado na pasta `sql/` deste projeto).
    3.  Clique em **"Executar"**.

c.  **(Opcional) Aplique Otimizações e Correções:**
    1.  Após importar `petshop_db.sql`, importe também o arquivo `otimizacao_v9.sql` (também na pasta `sql/`). Este script adiciona índices para melhor performance e garante a exclusão segura de produtos.
    2.  Se você teve problemas com a exclusão de produtos anteriormente, execute o `fix_constraints.sql` (na pasta `sql/`) para garantir que a chave estrangeira `id_produto` na tabela `venda_itens` esteja configurada com `ON DELETE SET NULL`.

### 3. Configuração do Sistema Web

a.  **Copie os Arquivos:**
    1.  Descompacte o arquivo ZIP do sistema.
    2.  Copie todo o conteúdo da pasta `src/` (todos os arquivos PHP, CSS, JS) para uma nova pasta dentro do `htdocs` do seu XAMPP. Por exemplo: `C:\xampp\htdocs\petshop_vendas\`.

b.  **Verifique a Conexão:**
    1.  O arquivo `config.php` já está configurado para o padrão do XAMPP (`root` sem senha).
    2.  Se você configurou uma senha para o seu usuário `root` do MySQL, edite o arquivo `config.php` e altere a linha `define('DB_PASS', '');` para `define('DB_PASS', 'sua_senha');`.

### 4. Acesso ao Sistema

*   Abra seu navegador e acesse: `http://localhost/petshop_vendas/`

## 📄 Licença

Este projeto está licenciado sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

## 🤝 Contribuição

Contribuições são bem-vindas! Sinta-se à vontade para abrir issues ou pull requests.

---
