<?php
header('Content-Type: application/json');
include 'db.php';

$action = $_GET['action'] ?? '';

if ($action == 'weather') {
    // Basic mock weather (You can replace this with a real OpenWeatherMap URL)
    echo json_encode(["city" => "Guntur", "temp" => 32, "desc" => "Sunny"]);
}

if ($action == 'recommend') {
    $soil = $_GET['soil'];
    // In a real app, you would: SELECT crop FROM crops WHERE soil_type = '$soil'
    $suggestions = [
        "Alluvial" => "Paddy, Sugarcane",
        "Black" => "Cotton, Chilies",
        "Red" => "Groundnuts, Pulses"
    ];
    
    $result = $suggestions[$soil] ?? "General Crops";
    echo json_encode(["crop" => $result]);
}
?>