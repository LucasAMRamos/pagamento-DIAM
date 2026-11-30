<?php
    // Recebe os dados enviados pelo grupo de Pedidos (Parte 2)
    $id    = $_POST["id"] ?? "";
    $valor = $_POST["valor"] ?? "";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 3 - Pagamento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="caixa">
        <h2>Pagamento do Pedido</h2>

        <!-- Salva no banco pagamentolab e depois encaminha para o grupo de Entrega (veja salvar_pagamento.php) -->
        <form action="salvar_pagamento.php" method="post">

            <label for="pedido">ID do Pedido:</label>
            <input type="text" id="pedido" name="pedido" readonly value="<?php echo htmlspecialchars($id); ?>">

            <label for="valor">Valor (R$):</label>
            <input type="text" id="valor" name="valor" readonly value="<?php echo htmlspecialchars($valor); ?>">

            <label for="forma_pagamento">Forma de Pagamento:</label>
            <select id="forma_pagamento" name="forma_pagamento" required>
                <option value="PIX">PIX</option>
                <option value="CREDITO">Crédito</option>
                <option value="DEBITO">Débito</option>
                <option value="DINHEIRO">Dinheiro</option>
            </select>

            <input type="submit" value="Confirmar Pagamento">
        </form>
    </div>
</body>
</html>
