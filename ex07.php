<?php
$i = 4;
$p = null;
    while ($p != $i) { // enquanto $p for diferente de $i, continue tentando
        $p = readline ("Digite um número: ");
    if ($p != $i) {
        echo "Errado! Tente novamente";
    } // if para colocar uma condicional, e o echo fora para se a questão não se aplicar a essa condicional
    }
echo "Parabéns! vc acertou oo número $i.<br>";
?>