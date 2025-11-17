<?php
$N1 = $_POST['Num1'];
$N2 = $_POST['Num2'];

$adicao = $N1 + $N2;
$sub = $N1 - $N2;
$mult = $N1 / $N2;
$div = $N1 * $N2;

$data = [
    'adição' => $adicao,
    'subtração' => $sub,
    'multiplicação' => $mult,
    'divisão' => $div
];

echo json_encode($data);

