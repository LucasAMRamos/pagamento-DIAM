<?php
require __DIR__ . "/conexao.php";

// Troque pelo endereço do grupo de Entrega
$URL_ENTREGA = "http://IP_DO_GRUPO_ENTREGA/entrega.php";

$pedido = $_POST["pedido"] ?? "";
$valor  = str_replace(",", ".", $_POST["valor"] ?? "");
$forma  = $_POST["forma_pagamento"] ?? "";

if ($pedido === "" || !is_numeric($valor) || !in_array($forma, ["PIX", "CREDITO", "DEBITO", "DINHEIRO"], true)) {
    http_response_code(400);
    die("Dados de pagamento inválidos.");
}

$stmt = $conn->prepare("INSERT INTO pagamentos (id_pedido, valor, forma_pagamento) VALUES (?, ?, ?)");
$stmt->bind_param("sds", $pedido, $valor, $forma);
$stmt->execute();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento confirmado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body onload="document.getElementById('envio').submit()">
    <div class="caixa">
    <h2>Pagamento confirmado!</h2>
    <p>Encaminhando para a Entrega...</p>

    <!-- Repassa os dados para o grupo de Entrega -->
    <form id="envio" action="<?php echo htmlspecialchars($URL_ENTREGA); ?>" method="post">
        <input type="hidden" name="pedido" value="<?php echo htmlspecialchars($pedido); ?>">
        <input type="hidden" name="valor" value="<?php echo htmlspecialchars($valor); ?>">
        <input type="hidden" name="forma_pagamento" value="<?php echo htmlspecialchars($forma); ?>">
        <noscript><input type="submit" value="Continuar"></noscript>
    </form>
    </div>
</body>
</html>
