<?php
/* ============================================================
   Contact Form Handler
   Handles: contact messages + newsletter signups
   Security: sanitization, validation, honeypot anti-spam
   ============================================================ */

// ---- CONFIG: change these to your real values
$to_email   = "hello@gracechurch.org";
$site_name  = "Grace Community Church";

// Only accept POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// ---- Honeypot anti-spam (hidden "website" field must be empty)
if (!empty($_POST["website"])) {
    exit("Spam detected.");
}

// ---- Helper: clean user input
function clean($value) {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, "UTF-8");
}

// ---- Detect form type (default = contact; "newsletter" for email signup)
$form_type = isset($_POST["form_type"]) ? clean($_POST["form_type"]) : "contact";

// ============================================================
// NEWSLETTER SIGNUP
// ============================================================
if ($form_type === "newsletter") {
    $email = clean($_POST["email"] ?? "");
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit(render_message("error", "Please enter a valid email address."));
    }

    $subject = "[$site_name] New newsletter signup";
    $body    = "New subscriber: $email\nDate: " . date("Y-m-d H:i:s");
    $headers = "From: no-reply@gracechurch.org\r\nReply-To: $email\r\n";

    @mail($to_email, $subject, $body, $headers);
    exit(render_message("success", "Thanks for subscribing! Check your inbox soon."));
}

// ============================================================
// CONTACT FORM
// ============================================================
$name    = clean($_POST["name"]    ?? "");
$email   = clean($_POST["email"]   ?? "");
$subject = clean($_POST["subject"] ?? "Website contact");
$message = clean($_POST["message"] ?? "");

// ---- Validation
$errors = [];
if ($name === "")                                    $errors[] = "Name is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errors[] = "Valid email is required.";
if ($message === "")                                 $errors[] = "Message is required.";
if (strlen($message) > 5000)                         $errors[] = "Message is too long.";

if (!empty($errors)) {
    exit(render_message("error", implode("<br>", $errors)));
}

// ---- Build & send email
$email_subject = "[$site_name] $subject";
$email_body    = "Name: $name\nEmail: $email\n\nMessage:\n$message\n\n--\nSent " . date("Y-m-d H:i:s");
$headers       = "From: no-reply@gracechurch.org\r\nReply-To: $email\r\n";

$sent = @mail($to_email, $email_subject, $email_body, $headers);

if ($sent) {
    echo render_message("success", "Thank you, $name! Your message has been sent — we'll get back to you soon.");
} else {
    echo render_message("error", "Sorry, your message could not be sent. Please try again later.");
}

// ============================================================
// HELPER: render styled response page
// ============================================================
function render_message($type, $text) {
    $class = $type === "success" ? "alert-success" : "alert-error";
    return <<<HTML
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><title>Message — Grace Church</title>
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
