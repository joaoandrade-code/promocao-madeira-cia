<?php
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["txtNome"];
    $valorCompra = (float) $_POST["txtValorCompra"];
    $formaPagamento = $_POST["cmbPag"];
    $desconto = 0;

    if ($formaPagamento == "deposito") {
        $desconto = $valorCompra * 0.10;
        $forma = "depósito";
    } elseif ($formaPagamento == "boleto") {
        $desconto = $valorCompra * 0.08;
        $forma = "boleto";
    } elseif ($formaPagamento == "cartaoCredito") {
        $desconto = 0;
        $forma = "cartão de crédito";
    } else {
        $forma = "inválida";
    }

    if ($forma != "inválida") {
        $valorFinal = $valorCompra - $desconto;

        $valorCompra = number_format($valorCompra, 2, ",", ".");
        $desconto = number_format($desconto, 2, ",", ".");
        $valorFinal = number_format($valorFinal, 2, ",", ".");

        $mensagem = "Olá, $nome! Sua compra de R$ $valorCompra foi feita por $forma.<br>"
                  . "Desconto: R$ $desconto<br>"
                  . "Valor final: <strong>R$ $valorFinal</strong>";
    } else {
        $mensagem = "Forma de pagamento inválida.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madeira e Cia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="caixa">
        <h1>Madeira e Cia</h1>
        <p class="promocao">Promoção de aniversário</p>

        <div class="descontos">
            Depósito: 10% | Boleto: 8% | Cartão: sem desconto
        </div>

        <form method="post">
            <label>Nome do cliente:</label>
            <input type="text" name="txtNome" placeholder="Digite seu nome" required>

            <label>Valor da compra:</label>
            <input type="number" name="txtValorCompra" step="0.01" min="0.01" placeholder="Ex: 500,00" required>

            <label>Forma de pagamento:</label>
            <select name="cmbPag" required>
                <option value="">Selecione</option>
                <option value="deposito">Depósito</option>
                <option value="boleto">Boleto</option>
                <option value="cartaoCredito">Cartão de crédito</option>
            </select>

            <button type="submit">Calcular desconto</button>
        </form>

        <?php if ($mensagem != "") { ?>
            <div class="resultado">
                <?php echo $mensagem; ?>
            </div>
        <?php } ?>
    </div>

    <!--
    Comentário reflexivo:
    Primeiro eu comparei os descontos do enunciado com os que estavam no código e vi que
    os valores do boleto e do depósito estavam trocados. Corrigi o depósito para 10% e o
    boleto para 8%. Depois fiz o valor final subtraindo o desconto do valor da compra.
    Também usei o number_format para os valores aparecerem com duas casas decimais.
    Por último, criei o formulário e fiz um CSS simples usando cores que lembram madeira.
    Testei as três opções com o valor de R$ 1.000,00 para conferir os resultados.
    -->
</body>
</html>
