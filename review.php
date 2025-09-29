<?php
// Generate a URL-safe nonce for CSP
$nonce = rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '=');

// Include database connection
require_once 'db.php';

// Get and validate email parameter
$email = isset($_GET['email']) ? trim($_GET['email']) : '';
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die("Provide a valid ?email=... parameter");
}

// Prepare and execute query
$stmt = $mysqli->prepare("SELECT lastname, firstname, city, country, image_path FROM customers WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->bind_result($lastname, $firstname, $city, $country, $img);

// Fetch result
if (!$stmt->fetch()) {
    echo "<p>No customer with that email.</p>";
    exit;
}
$stmt->close();

// Sanitize output
$lastname  = htmlspecialchars($lastname, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$firstname = htmlspecialchars($firstname, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$city      = htmlspecialchars($city, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$country   = htmlspecialchars($country, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$email     = htmlspecialchars($email, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$img       = $img ? htmlspecialchars($img, ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Security-Policy" content="
    default-src 'self' https://unpkg.com;
    script-src 'self' https://unpkg.com 'nonce-<?php echo $nonce; ?>';
    connect-src 'self' https://unpkg.com https://0.peerjs.com wss://0.peerjs.com;
    style-src 'self' 'unsafe-inline'">
  <title>Customer Review</title>
  <link rel="stylesheet" href="review.css">
</head>
<body>
  <h2>Customer Review for <?php echo $email; ?></h2>

  <div class="grid-container">

    <!-- Column 1: Customer Info -->
    <div class="col col-info">
      <h3>Customer Info</h3>
      <ul>
        <li><strong>Last name:</strong> <?php echo $lastname; ?></li>
        <li><strong>First name:</strong> <?php echo $firstname; ?></li>
        <li><strong>City:</strong> <?php echo $city; ?></li>
        <li><strong>Country:</strong> <?php echo $country; ?></li>
      </ul>
      <?php if ($img): ?>
        <div>
          <strong>Image:</strong><br>
          <img src="<?php echo $img; ?>" alt="customer">
        </div>
      <?php endif; ?>
    </div>

    <!-- Column 2: Calculator -->
    <div class="col col-calc">
  <h3>Mini Pocket Calculator</h3>
    <div class="calculator">
      <iframe id="displayFrame" src="calc_display.html"></iframe>
      <iframe id="buttonsFrame" src="calc_buttons.html"></iframe>
    </div>
  </div>
    <!-- Column 3: Screen Share -->
    <div class="col col-share">
      <h3>Screen Share</h3>
      <iframe src="share.php" style="width:100%;height:500px;"></iframe>
    </div>

    <p style="margin-top:20px;">
        <a href="index.php">← Back to Customer Entry</a>
    </p>

  </div>

  <script nonce="<?php echo $nonce; ?>">
    const allowedOrigin = window.location.origin;
    const displayFrame = document.getElementById('displayFrame');

    // Relay calculator button presses from buttonsFrame to displayFrame
    window.addEventListener('message', function(ev) {
      if (ev.origin !== allowedOrigin) return;
      displayFrame.contentWindow.postMessage(ev.data, allowedOrigin);
    });
  </script>
</body>
</html>
