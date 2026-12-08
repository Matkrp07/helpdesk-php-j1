<?php

$echecs = 0;

function check(string $nom, bool $condition): void
{
    global $echecs;

    if (!$condition) {
        $echecs++;
    }

    echo ($condition ? '[OK]    ' : '[ECHEC] ') . $nom . PHP_EOL;
}

// Affiche le bilan à la fin des tests
function summary(): void
{
    global $echecs;

    echo PHP_EOL . "Tests échoués : {$echecs}" . PHP_EOL;
}