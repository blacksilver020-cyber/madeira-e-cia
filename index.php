<?php
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["txtNome"];
    $valorCompra = (float) $_POST["txtValorCompra"];
    $formaPagamento = $_POST["cmbPag"];

    $desconto = 0;

    if ($formaPagamento == "deposito") {
        $desconto = $valorCompra * 0.10;
        $formaPagamentoTexto = "depósito";

    } elseif ($formaPagamento == "boleto") {
        $desconto = $valorCompra * 0.08;
        $formaPagamentoTexto = "boleto";

    } elseif ($formaPagamento == "cartaoCredito") {
        $desconto = 0;
        $formaPagamentoTexto = "cartão de crédito";

    } else {
        $mensagem = "Forma de pagamento inválida.";
    }

    if ($mensagem == "") {
        $valorFinal = $valorCompra - $desconto;

        $mensagem = "Olá, $nome!<br><br>
        Sua compra de <strong>R$ " . number_format($valorCompra, 2, ',', '.') . "</strong>
        foi realizada com <strong>$formaPagamentoTexto</strong>.<br>
        Seu desconto foi de <strong>R$ " . number_format($desconto, 2, ',', '.') . "</strong>.<br>
        Valor final da compra: <strong>R$ " . number_format($valorFinal, 2, ',', '.') . "</strong>.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madeira e Cia - Promoção de Aniversário</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Madeira e Cia</h1>

            <p class="subtitulo">Promoção de Aniversário</p>

            <form method="POST" action="">

                <label for="txtNome">Nome do cliente</label>
                <input type="text" id="txtNome" name="txtNome" placeholder="Digite seu nome" required>

                <label for="txtValorCompra">Valor da compra</label>
                <input type="number" id="txtValorCompra" name="txtValorCompra"
                       placeholder="Ex.: 250.00" min="0" step="0.01" required>

                <label for="cmbPag">Forma de pagamento</label>
                <select id="cmbPag" name="cmbPag" required>
                    <option value="">Selecione uma opção</option>
                    <option value="deposito">Depósito - 10% de desconto</option>
                    <option value="boleto">Boleto - 8% de desconto</option>
                    <option value="cartaoCredito">Cartão de crédito - sem desconto</option>
                </select>

                <button type="submit">Calcular desconto</button>

            </form>

            <?php if ($mensagem != ""): ?>
                <div class="resultado">
                    <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>

        </div>

    </div>

    <!--
    COMENTÁRIO REFLEXIVO:

    Para desenvolver esta atividade, primeiro analisei o código recebido e
    identifiquei que os percentuais de desconto estavam invertidos entre
    depósito e boleto. O depósito deveria receber 10% de desconto, enquanto
    o boleto deveria receber 8%. O cartão de crédito não possui desconto.

    Depois, criei um formulário para receber o nome do cliente, o valor da
    compra e a forma de pagamento. No processamento em PHP, utilizei
    estruturas condicionais para verificar a forma de pagamento escolhida
    e calcular corretamente o desconto.

    Após calcular o desconto, subtraí esse valor do preço original para
    encontrar o valor final da compra. Também utilizei a função
    number_format() para apresentar os valores com duas casas decimais.

    Por fim, foram realizados testes utilizando as três formas de pagamento
    para verificar se os descontos e os valores finais estavam sendo
    apresentados corretamente.
    -->

</body>

</html>