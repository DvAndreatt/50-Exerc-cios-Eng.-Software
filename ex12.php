<?php
do {
    echo "===== MENU =====\n";
    echo "1. Iniciar\n";
    echo "2. Parar\n";
    echo "3. Sair\n";
    
    $opcao = (int) readline("Escolha uma opção: ");
    
    switch ($opcao) {
        case 1:
            echo "Você escolheu INICIAR.\n";
            break;
        case 2:
            echo "Você escolheu PARAR.\n";
            break;
        case 3:
            echo "Saindo do programa...\n";
            break;
        default:
            echo "Opção inválida! Tente novamente.\n";
    }
    echo "\n";
    
} while ($opcao != 3);
