<?php
/* ============================================================
   Prayer Request Form Handler
   Security: sanitization, validation, honeypot
   ============================================================ */

// ---- CONFIG
$to_email  = "prayer@gracechurch.org";
$site_name = "Grace Community Church";

// Only POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Honeypot anti-spam
if (!empty($_POST["website"])) exit("Spam detected.");

function clean($v) {
    return htmlspecialchars(strip_tags(trim($v)), ENT_QUOTES, "UTF-8");
}

// ---- Inputs
$name    = clean($_POST["name"]    ?? "Anonymous");
$email   = clean($_POST["email"]   ?? "");
$request = clean($_POST["request"] ?? "");
$private = isset($_POST["private"]) ? "Yes" : "No";

// ---- Validation
$errors = [];
if ($request === "")                          $errors[] = "Please share your prayer request.";
if (strlen($request) > 5000)                  $errors[] = "Request is too long.";
if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors[] = "Please enter a valid email address.";

if (!empty($errors)) {
    exit(render_message("error", implode("<br>", $errors)));
}

// ---- Build email
$subject = "[$site_name] New Prayer Request";
$body    = "Name: $name\nEmail: $email\nPrivate: $private\n\nRequest:\n$request\n\n--\nSubmitted " . date("Y-m-d H:i:s");
$headers = "From: no-reply@gracechurch.org\r\n";
if ($email !== "") $headers .= "Reply-To: $email\r\n";

$sent = @mail($to_email, $subject, $body, $headers);

if ($sent) {
    echo render_message("success", "Thank you — our prayer team has received your request and will be praying for you.");
} else {
    echo render_message("error", "Sorry, your request could not be submitted right now. Please try again later.");
}

function render_message($type, $text) {
    $class = $type === "success" ? "alert-success" : "alert-error";
    return <<<HTML
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><title>Prayer Request — Grace Church</title>
<link rel="stylesheet" href="../css/style.css">
</head><body>
<main class="section" style="padding-top:8rem">
  <div class="container" style="max-width:600px">
    <div class="card glass">
      <div class="alert $class">$text</div>
      <a href="../contact.html" class="btn btn-primary">← Back to Contact</a>
    </div>
  </div>
</main>
</body></html>
HTML;
}
