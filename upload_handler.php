<?php
// upload_handler.php
session_start();
require_once 'db.php';

function respond($msg, $ok = false){
    // basic response and exit
    if ($ok) {
        header("Location: index.php"); exit;
    } else {
        echo "<p>$msg</p><p><a href='index.php'>Back</a></p>";
        exit;
    }
}

// Validate POST required fields
$required = ['lastname','firstname','email','country'];
foreach($required as $r){
    if (empty($_POST[$r])) respond("Missing $r");
}

// server-side email validation
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    respond('Invalid email format');
}

$lastname = $_POST['lastname'];
$firstname = $_POST['firstname'];
$email = $_POST['email'];
$city = $_POST['city'] ?? null;
$country = $_POST['country'];

// Image handling
$storedImagePath = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $f = $_FILES['image'];
    if ($f['error'] !== UPLOAD_ERR_OK) respond('File upload error code: ' . $f['error']);
    // check size (example limit 4MB)
    if ($f['size'] > 4 * 1024 * 1024) respond('File too large (max 4MB)');

    // Use finfo to check mime type (don't trust client)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $f['tmp_name']);
    finfo_close($finfo);
    if ($mime !== 'image/jpeg' && $mime !== 'image/pjpeg') {
        respond('Only JPEG images are allowed');
    }

    // sanitize filename and create unique name
    $orig = basename($f['name']);
    $ext = '.jpg';
    $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $orig);
    $targetDir = __DIR__ . '/uploads';
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

    $unique = uniqid('img_', true) . $ext;
    $targetPath = $targetDir . '/' . $unique;

    if (!move_uploaded_file($f['tmp_name'], $targetPath)) {
        respond('Failed to save uploaded file (server).');
    }

    // Optional: chmod to safe
    @chmod($targetPath, 0644);
    $storedImagePath = 'uploads/' . $unique;
    // persist across reloads
    $_SESSION['uploaded_image'] = $unique;
}

// Insert or update DB (upsert by email)
$stmt = $mysqli->prepare("SELECT id FROM customers WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    // update
    $stmt->bind_result($existingId);
    $stmt->fetch();
    $stmt->close();

    if ($storedImagePath) {
        $upd = $mysqli->prepare("UPDATE customers SET lastname=?, firstname=?, city=?, country=?, image_path=?, updated_at=NOW() WHERE id=?");
        $upd->bind_param('sssssi', $lastname, $firstname, $city, $country, $storedImagePath, $existingId);
    } else {
        $upd = $mysqli->prepare("UPDATE customers SET lastname=?, firstname=?, city=?, country=?, updated_at=NOW() WHERE id=?");
        $upd->bind_param('ssssi', $lastname, $firstname, $city, $country, $existingId);
    }
    $upd->execute();
    $upd->close();
} else {
    $stmt->close();
    $ins = $mysqli->prepare("INSERT INTO customers (lastname, firstname, email, city, country, image_path) VALUES (?, ?, ?, ?, ?, ?)");
    $ins->bind_param('ssssss', $lastname, $firstname, $email, $city, $country, $storedImagePath);
    $ins->execute();
    $ins->close();
}

header("Location: index.php");
exit;
?>
