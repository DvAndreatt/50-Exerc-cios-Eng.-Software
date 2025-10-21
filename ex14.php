<?php
do {
    $v = (int) readline("Digite um número (negativo para sair): ");
    
    if ($v >= 0) {
        echo "Você digitou: $v\n";
    }
} while ($v >= 0);

echo "Programa encerrado. Você digitou um número negativo.\n";
?>