<?php
header("Content-Type: application/json");
//$cache=[];
$file = 'cache.json';
$cache = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$method = $_SERVER['REQUEST_METHOD'];

//POST
if ($method === 'POST') {
    $dataJSON = json_decode(file_get_contents("php://input"), true);
    $key = $dataJSON['key'] ?? null;
    $value = $dataJSON['value'] ?? null;
    $ttl = $dataJSON['ttl'] ?? 60;

    if ($key && $value) {
        $cache[$key] = [
            'value' => $value,
            'ttl' => time() + $ttl
        ];
        file_put_contents($file, json_encode($cache));
        echo json_encode(["message" => "Key $key set with value $value"]);
    } else {
        echo json_encode(["error" => "Key and value required"]);
    }
}

// GET 
   if ($method === 'GET') {
    $key = $_GET['key'] ?? null;

    if ($key && isset($cache[$key])) {
        if (time() < $cache[$key]['ttl']) {
            echo json_encode([
                "key" => $key,
                "value" => $cache[$key]['value']
            ]);
        } else {
            unset($cache[$key]);
            file_put_contents($file, json_encode($cache));
            echo json_encode(["error" => "Key expired"]);
        }
    } else {
        echo json_encode(["error" => "Key not found"]);
    }
}
//put
if ($method === 'PUT') {
    $cache = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $dataJSON = json_decode(file_get_contents('php://input'), true);
    $key = $dataJSON['key'] ?? null;
    $value = $dataJSON['value'] ?? null;
    $ttl = $dataJSON['ttl'] ?? 60;

    if ($key && $value) {
        $cache[$key] = [
            'value' => $value,
            'ttl' => time() + $ttl
        ];
        file_put_contents($file, json_encode($cache));

        echo json_encode(["message" => "Key $key updated to $value"]);
    } else {
        echo json_encode(["error" => "Key and value required"]);
    }
}
//delete
if ($method === 'DELETE') {
    $cache = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

    $key = $_GET['key'] ?? null;

    if ($key && isset($cache[$key])) {
        unset($cache[$key]);
        file_put_contents($file, json_encode($cache));
        echo json_encode(["message" => "Key $key deleted"]);
    } else {
        echo json_encode(["error" => "Key not found"]);
    }
}
?>
