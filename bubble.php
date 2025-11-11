<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bubble Sort Program</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 420px;
            text-align: left;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        input[type="text"] {
            width: 95%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 8px;
        }
        .order-options {
            margin: 15px 0;
            text-align: center;
        }
        .order-options label {
            margin-right: 10px;
        }
        input[type="submit"] {
            display: block;
            margin: 0 auto;
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background: #45a049;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background: #f7f9fc;
            border-radius: 8px;
            font-size: 16px;
            line-height: 1.8em;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Bubble Sort Program</h2>

    <form method="post">
        <label>Enter numbers (comma separated):</label><br>
        <input type="text" name="numbers" placeholder="e.g., 9,2,7,4,3" required><br>

        <div class="order-options">
            <label><input type="radio" name="order" value="asc" checked> Ascending</label>
            <label><input type="radio" name="order" value="desc"> Descending</label>
        </div>

        <input type="submit" value="Sort Array">
    </form>

    <?php
    // Bubble Sort Function
    function bubbleSort($arr, $order = "asc", &$swaps = 0) {
        $n = count($arr);
        $swaps = 0;
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $condition = ($order == "asc") ? ($arr[$j] > $arr[$j + 1]) : ($arr[$j] < $arr[$j + 1]);
                if ($condition) {
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                    $swaps++;
                }
            }
        }
        return $arr;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Clean input
        $numbersInput = str_replace(' ', '', $_POST['numbers']);
        $numbers = array_map('intval', explode(',', $numbersInput));
        $order = $_POST['order'];

       
        $original = $numbers;

       
        $sorted = bubbleSort($numbers, $order, $swaps);

        
        echo "<div class='result'>";
        echo "Original Array: [" . implode(", ", $original) . "]<br>";
        echo "Sorted ($order): [" . implode(", ", $sorted) . "]<br>";
        echo "Total Swaps: $swaps";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
