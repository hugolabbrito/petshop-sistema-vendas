<?php
// ========================================
// CONFIGURAÇÃO DE FUSO HORÁRIO
// ========================================
// Definir o fuso horário padrão para Bahia, Brasil (UTC-03:00)
date_default_timezone_set('America/Bahia');

// ========================================
// CONFIGURAÇÕES DE CONEXÃO COM O BANCO DE DADOS
// ========================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP padrão é sem senha
define('DB_NAME', 'petshop_vendas');

// Criar conexão
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Definir charset para UTF-8
$conn->set_charset("utf8");

// Definir o fuso horário na sessão MySQL para garantir consistência
// Isso garante que as funções de data/hora do MySQL também usem o fuso horário correto
$conn->query("SET time_zone = '-03:00'");
?>
