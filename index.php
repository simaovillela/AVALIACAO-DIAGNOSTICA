<?php

// QUESTÃO 01
echo "<h2>QUESTÃO 01</h2>";

$temp1 = 32;
$temp2 = 12;
$temp3 = 25;
$temp4 = 18;
$temp5 = 35;

$temperaturas = [$temp1, $temp2, $temp3, $temp4, $temp5];
$somaTemperaturas = 0;

foreach ($temperaturas as $temperatura) {
    echo "Temperatura: {$temperatura}°C - ";
    if ($temperatura > 30) {
        echo "Alerta: temperatura alta!<br>";
    } elseif ($temperatura < 15) {
        echo "Alerta: temperatura baixa!<br>";
    } else {
        echo "Temperatura normal.<br>";
    }
    $somaTemperaturas += $temperatura;
}

$media = $somaTemperaturas / count($temperaturas);
echo "Média das temperaturas: " . number_format($media, 2) . "°C.<br>";

echo "<br>";

// QUESTÃO 02
echo "<h2>QUESTÃO 02</h2>";

$numeroTabuada = 7;

for ($i = 1; $i <= 10; $i++) {
    $resultado = $numeroTabuada * $i;
    $parOuImpar = ($resultado % 2 == 0) ? "par" : "ímpar";
    echo "{$numeroTabuada} x {$i} = {$resultado} - ({$parOuImpar})<br>";
}

echo "<br>";

// QUESTÃO 03
echo "<h2>QUESTÃO 03</h2>";

$produto1 = 50;
$produto2 = 75.50;
$produto3 = 30;
$produto4 = 45.25;
$produto5 = 80.75;

$totalCompra = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;

echo "Total da compra: R$ " . number_format($totalCompra, 2, ',', '.') . "<br>";

if ($totalCompra > 200) {
    $desconto = $totalCompra * 0.10;
    $totalComDesconto = $totalCompra - $desconto;
    echo "Parabéns! Você ganhou 10% de desconto.<br>";
    echo "Valor com desconto: R$ " . number_format($totalComDesconto, 2, ',', '.') . "<br>";
} else {
    echo "O valor da compra não atingiu o mínimo para desconto.<br>";
}

echo "<br>";

// QUESTÃO 04 
echo "<h2>QUESTÃO 04</h2>";

$idade1 = 10;
$idade2 = 16;
$idade3 = 35;
$idade4 = 72;
$idade5 = 25;

$idades = [$idade1, $idade2, $idade3, $idade4, $idade5];

$criancas = 0;
$adolescentes = 0;
$adultos = 0;
$idosos = 0;

foreach ($idades as $idade) {
  echo "Idade: {$idade} - ";
  if ($idade < 13) {
    echo "Classificação: Criança.<br>";
    $criancas++;
  } elseif ($idade >= 13 && $idade <= 19) {
    echo "Classificação: Adolescente.<br>";
    $adolescentes++;
  } elseif ($idade >= 20 && $idade <= 59) {
    echo "Classificação: Adulto.<br>";
    $adultos++;
  } else {
    echo "Classificação: Idoso.<br>";
    $idosos++;
  }
}

echo "<br>";
echo "Crianças: {$criancas}<br>";
echo "Adolescentes: {$adolescentes}<br>";
echo "Adultos: {$adultos}<br>";
echo "Idosos: {$idosos}<br>";

echo "<br>";

?>
