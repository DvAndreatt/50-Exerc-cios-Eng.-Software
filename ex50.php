<?php
/******************************************************************************
Curso: Engenharia de Software
Disciplina: Linguagem e Técnicas de Programacão
Professor: Flores
Turma: ESOFT-2A
Componentes:
 25247902-2 - Davi da Silva Andreatt

Data: 21 de Outubro de 2025
Descritivo:
*******************************************************************************/
function inverterString($texto) {
    $invertida = "";
    for ($i = strlen($texto) - 1; $i >= 0; $i--) {
        $invertida .= $texto[$i];
    }
    return $invertida;
}

echo inverterString("PHP é top!");
?>
