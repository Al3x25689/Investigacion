<?php
function quickSort($array) {
    if (count($array) < 2) {
        return $array;
    }

    $pivote = $array[0];
    $menores = [];
    $mayores = [];

    for ($i = 1; $i < count($array); $i++) {
        if ($array[$i] <= $pivote) {
            $menores[] = $array[$i];
        } else {
            $mayores[] = $array[$i];
        }
    }

    return array_merge(
        quickSort($menores),
        [$pivote],
        quickSort($mayores)
    );
}

$numeros = [33, 10, 55, 71, 29, 5, 18];
$ordenados = quickSort($numeros);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>QuickSort en PHP</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #0f1724;
      color: #f1f5f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .card {
      background: #1e293b;
      padding: 20px 30px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.4);
      max-width: 500px;
      text-align: center;
    }
    h1 {
      margin-top: 0;
      color: #38bdf8;
    }
    .list {
      background: #0f172a;
      padding: 10px;
      border-radius: 8px;
      margin: 10px 0;
      font-weight: bold;
      color: #fcd34d;
    }
    .footer {
      font-size: 12px;
      margin-top: 10px;
      color: #94a3b8;
    }
    .firma {
      margin-top: 5px;
      font-size: 13px;
      font-weight: bold;
      color: #38bdf8;
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>Algoritmo QuickSort</h1>
    <p><strong>Arreglo original:</strong></p>
    <div class="list"><?php echo implode(", ", $numeros); ?></div>

    <p><strong>Arreglo ordenado:</strong></p>
    <div class="list"><?php echo implode(", ", $ordenados); ?></div>

    <div class="footer">Implementado en PHP • QuickSort (Divide y vencerás)</div>
    <div class="firma">by Al3x256</div>
  </div>
</body>
</html>
