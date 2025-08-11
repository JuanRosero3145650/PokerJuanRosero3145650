<?php

function repartirCartas() {

    $palos = ["Corazones", "Diamantes", "Tréboles", "Picas"];
    $valores = ["As", "2", "3", "4", "5", "6", "7", "8", "9", "10", "Jota", "Reina", "Rey"];
    
    $mazoCartas = [];
    foreach ($palos as $palo) {
        foreach ($valores as $valor) {
            $mazoCartas[] = "$valor de $palo";
        }
    }

    shuffle($mazoCartas);
    return array_slice($mazoCartas, 0, 5);

}

function mostrarCartas($cartas) {
    foreach ($cartas as $indice1 => $carta) {
        echo ($indice1 + 1) . ". " . $carta . PHP_EOL;
    }

}

function evaluarMano($cartas) {
    $valores = [];
    $palos = [];
    $ordenValores = ["As" => 14, "Rey" => 13, "Reina" => 12, "Jota" => 11, "10" => 10, "9" => 9, "8" => 8, "7" => 7, "6" => 6, "5" => 5, "4" => 4, "3" => 3, "2" => 2];

     foreach ($cartas as $carta) {
        list($valor, , $palo) = explode(" ", $carta);
        $valores[] = $valor;
        $palos[] = $palo;
    }

}

$palos = ["Corazones", "Diamantes", "Tréboles", "Picas"];
$valores = ["As", "2", "3", "4", "5", "6", "7", "8", "9", "10", "Jota", "Reina", "Rey"];
$mazoCartas = [];
foreach ($palos as $palo) {
    foreach ($valores as $valor) {
        $mazoCartas[] = "$valor de $palo";
    }
}

shuffle($mazoCartas);

$manoCartas = array_splice($mazoCartas, 0, 5);
echo "Tus cartas iniciales:\n";
mostrarCartas($manoCartas);
