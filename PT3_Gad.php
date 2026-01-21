<?php

$weight = 70.5;       // User weight in kg
$lifestyle = 'A';     // 'A' for Active, 'S' for Sedentary

$lifestyle = strtoupper(trim($lifestyle));

if ($lifestyle === 'A') {
    $factor = 15;
    $status = "Active";
} elseif ($lifestyle === 'S') {
    $factor = 13;
    $status = "Sedentary";
} else {
    echo "Invalid lifestyle. Use 'A' for active or 'S' for sedentary.";
    exit;
}

$calories = $weight * $factor;

$width = 60;
$border = str_repeat("=", $width);

function centerText($text, $width) {
    $padding = floor(($width - strlen($text)) / 2);
    return str_repeat(" ", $padding) . $text;
}

echo "<pre>";
echo $border . "\n";
echo centerText("CALORIE INTAKE RECOMMENDER", $width) . "\n";
echo $border . "\n\n";

echo centerText("Weight: $weight kg", $width) . "\n";
echo centerText("Lifestyle: $status", $width) . "\n";
echo centerText("Activity Factor: $factor", $width) . "\n\n";

echo centerText("Recommended Daily Calories:", $width) . "\n";
echo centerText("$calories kcal/day", $width) . "\n\n";

echo $border . "\n";
echo "</pre>";

?>
