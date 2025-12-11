<!DOCTYPE html>
<html>
<head>
    <title>Public Library Expansion Project</title>
    <style>
        body {
            font-family: 'Verdana', sans-serif;
            background: #fff0f5;
            padding: 30px;
        }
        h2 {
            text-align: center;
            font-weight: 700;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th {
            background: #ff69b4;
            color: white;
            padding: 12px;
        }
        td {
            border: 1px solid #ffb6c1;
            padding: 10px;
            text-align: right;
        }
        td:first-child {
            text-align: left;
            font-weight: 600;
            color: #d63384;
        }
        .total {
            background: #ffe4e1;
            font-weight: bold;
            color: #c71585;
        }
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 18px;
            font-weight: 700;
            color: #d63384;
        }
        tr:hover td {
            background: #fff0f5;
        }
    </style>
</head>
<body>

<h2>Public Library Expansion Project<br>Cost Estimates</h2>

<?php
$items = [
    ["Lumber", 150000],
    ["Concrete", 78000],
    ["Drywall", 69000],
    ["Paint", 12000],
    ["Miscellaneous", 20000]
];

$total_est = 0;
$total_10 = 0;
$total_15 = 0;
$total_20 = 0;

echo "<table>";
echo "<tr>
        <th>Expenditures</th>
        <th>Estimated Cost</th>
        <th>10% Increase</th>
        <th>15% Increase</th>
        <th>20% Increase</th>
      </tr>";

foreach ($items as $item) {
    $name = $item[0];
    $cost = $item[1];

    $inc10 = $cost * 1.10;
    $inc15 = $cost * 1.15;
    $inc20 = $cost * 1.20;

    $total_est += $cost;
    $total_10 += $inc10;
    $total_15 += $inc15;
    $total_20 += $inc20;

    echo "<tr>
            <td>$name</td>
            <td>$ ".number_format($cost, 2)."</td>
            <td>$ ".number_format($inc10, 2)."</td>
            <td>$ ".number_format($inc15, 2)."</td>
            <td>$ ".number_format($inc20, 2)."</td>
          </tr>";
}

echo "<tr class='total'>
        <td>Total Expenditures:</td>
        <td>$ ".number_format($total_est, 2)."</td>
        <td>$ ".number_format($total_10, 2)."</td>
        <td>$ ".number_format($total_15, 2)."</td>
        <td>$ ".number_format($total_20, 2)."</td>
      </tr>";

echo "</table>";
?>

<div class="footer">
    Created by: Quenzy May Gad
</div>

</body>
</html>
