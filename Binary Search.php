<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Binary Search PHP</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #ffffffcc;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
        }

        h1 {
            margin-bottom: 25px;
            color: #333;
        }

        .resultado {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        .array-display {
            margin-top: 10px;
            font-style: italic;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Binary Search en PHP</h1>
        <?php
        function binarySearch($arr, $target) {
            $left = 0;
            $right = count($arr) - 1;

            while ($left <= $right) {
                $mid = floor(($left + $right) / 2);
                if ($arr[$mid] === $target) {
                    return $mid;
                } elseif ($arr[$mid] < $target) {
                    $left = $mid + 1;
                } else {
                    $right = $mid - 1;
                }
            }

            return -1;
        }

        $sortedArray = [2, 5, 8, 12, 16, 23, 38, 56, 72, 91];
        $targetValue = 5;
        $targetValueNotFound = 42;

        echo "<div class='array-display'>Arreglo: [" . implode(", ", $sortedArray) . "]</div>";
        $resultIndex = binarySearch($sortedArray, $targetValue);
        if ($resultIndex === -1) {
            echo "<div class='resultado error'> El valor $targetValue no se encontró en la matriz.</div>";
        } else {
            echo "<div class='resultado success'> El valor $targetValue se encontró en el índice: $resultIndex</div>";
        }

        $resultIndexNotFound = binarySearch($sortedArray, $targetValueNotFound);
        if ($resultIndexNotFound === -1) {
            echo "<div class='resultado error'> El valor $targetValueNotFound no se encontró en la matriz.</div>";
        } else {
            echo "<div class='resultado success'> El valor $targetValueNotFound se encontró en el índice: $resultIndexNotFound</div>";
        }
        ?>
    </div>
</body>
</html>
