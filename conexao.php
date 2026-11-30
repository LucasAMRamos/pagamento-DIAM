<?php
// Conexão com o banco pagamentolab (MariaDB do XAMPP, porta 3307)
$host  = "127.0.0.1";
$porta = 3307;
$user  = "root";
$senha = "";
$banco = "pagamentolab";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $senha, $banco, $porta);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro ao conectar no banco: " . $e->getMessage());
}
