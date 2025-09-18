<?php

$saldo = 0;

$menu = "
1. Consultar saldo atual
2. Sacar valor
3. Depositar valor
4. Sair
";

while (True) {
    echo $menu . PHP_EOL;
    $entrada_usuario = readline("Digite uma das opções: ");

    switch ($entrada_usuario) {
        case 1:
            echo "Seu saldo atual é: R$ $saldo" . PHP_EOL;
            break;

        case 2:
            $valor = (float) readline("Digite o valor para sacar");
            if ($valor > $saldo) {
                echo "Saldo insuficiente." . PHP_EOL;
            } else {
                $saldo -= $valor;
                echo "Saldo sacado com sucesso!" . PHP_EOL;
                echo "Saldo atual: R$ $saldo" . PHP_EOL;
            }
            break;
        case 3:
            $valor_depositar = (float) readline("Digite o valor para depositar: ");
            $saldo += $valor_depositar;
            echo "Valor depositado com sucesso!" . PHP_EOL;
            echo "Saldo atual: R$ $saldo" . PHP_EOL;
            break;
        case 4:
            echo "Saindo..." . PHP_EOL;
            exit;
    }

    echo PHP_EOL;
}