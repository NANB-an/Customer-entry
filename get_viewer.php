<?php
$filename = __DIR__ . '/current_viewers.json';
$viewers = [];

if (file_exists($filename)) {
    $viewers = json_decode(file_get_contents($filename), true) ?? [];
}

echo json_encode(['viewers' => $viewers]);
