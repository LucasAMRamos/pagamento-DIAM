<?php
require __DIR__ . "/conexao.php";

// Troque pelo endereço do grupo de Entrega
$URL_ENTREGA = "http://IP_DO_GRUPO_ENTREGA/entrega.php";

$pedido = $_POST["pedido"] ?? "";
$valor  = str_replace(",", ".", $_POST["valor"] ?? "");
$forma  = $_POST["forma_pagamento"] ?? "";

if (!ctype_digit($pedido) || !is_numeric($valor) || !in_array($forma, ["PIX", "CREDITO", "DEBITO", "DINHEIRO"], true)) {
    http_response_code(400);
    die("Dados de pagamento inválidos.");
}

$stmt = $conn->prepare("INSERT INTO pagamento (pedido, valor, forma_pagamento) VALUES (?, ?, ?)");
$stmt->bind_param("ids", $pedido, $valor, $forma);
$stmt->execute();

// Id do pagamento recém-criado, para a Entrega saber qual pagamento é
$id_pagamento = $conn->insert_id;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento confirmado</title>
    <link rel="stylesheet" href="../css/pagamento_realizado.css">
</head>
<body>
    <div class="caixa">
        <div class="check-circulo">
            <svg viewBox="0 0 52 52" aria-hidden="true">
                <circle cx="26" cy="26" r="24" />
                <path d="M15 27 l7 7 l15 -15" />
            </svg>
        </div>

        <h2>Pagamento realizado!</h2>
        <p>Pedido nº <?php echo htmlspecialchars($pedido); ?><br>
           R$ <?php echo number_format((float)$valor, 2, ",", "."); ?> via <?php echo htmlspecialchars($forma); ?></p>

        <!-- O pagamento já foi salvo ao confirmar; o botão só repassa os dados para o grupo de Entrega -->
        <form action="<?php echo htmlspecialchars($URL_ENTREGA); ?>" method="post">
            <!-- Manda os mesmos dados com nomes alternativos, para a Entrega receber mesmo usando outro nome de campo -->
            <?php
            $campos = [
                "pagamento" => $id_pagamento, "id_pagamento" => $id_pagamento, "idpagamento" => $id_pagamento, "id" => $id_pagamento,
                "pedido" => $pedido, "id_pedido" => $pedido,
                "valor" => $valor,
                "forma_pagamento" => $forma, "forma" => $forma,
            ];
            foreach ($campos as $nome => $v) {
                echo '<input type="hidden" name="' . $nome . '" value="' . htmlspecialchars((string)$v) . '">' . "\n            ";
            }
            ?>
            <input type="submit" value="Próximo">
        </form>
    </div>
</body>
</html>
