<?php
// index.php
session_start();

require_once 'db.php';
$imagePersist = isset($_SESSION['uploaded_image']) ? $_SESSION['uploaded_image'] : '';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Customer Entry</title>
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' https://unpkg.com; style-src 'self' 'unsafe-inline'">
  <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="form-container">

  <!-- Customer Entry -->
  <div class="form-box">
    <h2>Customer Entry Form</h2>
    <form id="custForm" method="post" enctype="multipart/form-data" action="upload_handler.php">
      <label>Last name
        <input name="lastname" type="text" required maxlength="255">
      </label>
      <label>First name
        <input name="firstname" type="text" required maxlength="255">
      </label>
      <label>Email
        <input id="email" name="email" type="email" required maxlength="255" placeholder="user@example.com">
      </label>
      <label>City
        <input name="city" type="text" maxlength="255">
      </label>
      <label>Country
        <select name="country" required>
          <option value="">--select--</option>
          <option>United States</option>
          <option>Canada</option>
          <option>Japan</option>
          <option>United Kingdom</option>
          <option>France</option>
          <option>Germany</option>
        </select>
      </label>

      <label>Picture (JPEG only)
        <input id="fileInput" type="file" name="image" accept=".jpg,.jpeg,image/jpeg">
      </label>

      <?php if ($imagePersist): ?>
        <div>
          <strong>Previously uploaded image (kept across reloads):</strong><br>
          <img class="preview" src="<?php echo htmlspecialchars('uploads/' . basename($imagePersist)); ?>" alt="uploaded">
        </div>
      <?php endif; ?>

      <div>
        <button type="submit">Save</button>
        <button type="button" id="cancelBtn">Cancel</button>
      </div>
    </form>
  </div>

  <!-- Customer Lookup -->
  <div class="form-box">
    <h2>Customer Lookup</h2>
    <form id="lookupForm" method="get" action="review.php">
      <label for="lookupEmail">Enter customer email:</label><br>
      <input type="email" id="lookupEmail" name="email" required>
      <button type="submit">Review Customer</button>
    </form>
  </div>

</div>

<script>
  // Cancel: reset fields except keep image preview
  document.getElementById('cancelBtn').addEventListener('click', function(){
    var form = document.getElementById('custForm');
    form.reset();
  });

  // Extra client-side email validation
  document.getElementById('custForm').addEventListener('submit', function(e){
    var email = document.getElementById('email');
    if (!email.checkValidity()){
      alert('Please enter a valid email address.');
      email.focus();
      e.preventDefault();
    }
  });
</script>
</body>
</html>
