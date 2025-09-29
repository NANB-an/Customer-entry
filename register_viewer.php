<?php
$filename = __DIR__ . '/current_viewers.json'; // safer on Windows

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peerId = $_POST['peerId'] ?? '';
    if ($peerId) {
        $viewers = [];
        if (file_exists($filename)) {
            $viewers = json_decode(file_get_contents($filename), true) ?? [];
        }
        if (!in_array($peerId, $viewers)) {
            $viewers[] = $peerId;
        }
        file_put_contents($filename, json_encode($viewers));
        echo json_encode(['status' => 'ok']);
        exit;
    }
}
echo json_encode(['status' => 'error', 'message' => 'No peerId provided']);
