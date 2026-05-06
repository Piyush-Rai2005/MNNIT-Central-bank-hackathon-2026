<?php
// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle form submission — Post/Redirect/Get pattern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $csrf   = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrf)) {
        $errors[] = 'Invalid form submission. Please try again.';
    } else {
        $name    = htmlspecialchars(trim($_POST['name']    ?? ''));
        $email   = htmlspecialchars(trim($_POST['email']   ?? ''));
        $subject = htmlspecialchars(trim($_POST['subject'] ?? 'Hackathon Enquiry'));
        $message = htmlspecialchars(trim($_POST['message'] ?? ''));

        if (!$name)  $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
        if (!$message) $errors[] = 'Message cannot be empty.';
    }

    if (empty($errors)) {
        // Production: mail('hackathon2026@MNNIT.ac.in', $subject, "$name wrote:\n\n$message", "From: $email");
        $_SESSION['contact_success'] = true;
    } else {
        $_SESSION['contact_errors'] = $errors;
    }
    header('Location: index.php?page=contact');
    exit;
}

$flash_success = $_SESSION['contact_success'] ?? false;
$flash_errors  = $_SESSION['contact_errors']  ?? [];
unset($_SESSION['contact_success'], $_SESSION['contact_errors']);
?>
<section class="section">
  <div class="container">
    <h2 class="section-title">Contact Us</h2>
    <div class="section-line"></div>
    <div class="contact-wrapper">

      <!-- Left: Contact Info -->
      <div class="contact-info">
        <h3>Get in Touch</h3>
        <p style="color:#8da8c4;margin-bottom:28px;font-size:.95rem;line-height:1.7;">
          Have questions about the hackathon? Reach out to the organizing team and we'll get back to you.
        </p>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <div>
            <strong style="color:#c8d8f0">Email</strong><br>
            [EMAIL_ADDRESS]
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            <strong style="color:#c8d8f0">Address</strong><br>
            Motilal Nehru National Institute of Technology<br>
            Allahabad, Uttar Pradesh — 211004.
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <div>
            <strong style="color:#c8d8f0">Phone</strong><br>
            +91 -98292xxxx
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-globe"></i>
          <div>
            <strong style="color:#c8d8f0">Website</strong><br>
            <a href="https://mnnit.ac.in" target="_blank" style="color:#4da6ff">www.mnnit.ac.in</a>
          </div>
        </div>
        <div style="margin-top:28px;">
          <a href="https://forms.gle/M984ipRRTh" target="_blank" class="btn-primary">
            <i class="fas fa-external-link-alt"></i> Open Registration Form
          </a>
        </div>
      </div>

      <!-- Right: Contact Form -->
      <div>
        <h3 style="color:#c8d8f0;font-size:1.2rem;margin-bottom:20px;">Send a Message</h3>

        <?php if ($flash_success): ?>
        <div style="background:rgba(0,200,100,.12);border:1px solid rgba(0,200,100,.35);border-radius:12px;padding:20px;color:#00e676;font-weight:600;margin-bottom:20px;">
          <i class="fas fa-check-circle"></i> Thank you! Your message has been sent. We'll respond within 24 hours.
        </div>
        <?php endif; ?>

        <?php if (!empty($flash_errors)): ?>
        <div style="background:rgba(230,57,70,.12);border:1px solid rgba(230,57,70,.35);border-radius:12px;padding:18px 20px;color:#ff6b7a;margin-bottom:20px;">
          <i class="fas fa-exclamation-circle"></i>
          <ul style="margin-top:8px;padding-left:20px;">
            <?php foreach ($flash_errors as $err): ?>
              <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <form class="contact-form" method="POST" action="index.php?page=contact">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
          <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" placeholder="Your full name" required autocomplete="name">
          </div>
          <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" placeholder="your@email.com" required autocomplete="email">
          </div>
          <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="What is this about?">
          </div>
          <div class="form-group">
            <label for="message">Message *</label>
            <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
          </div>
          <button type="submit" class="btn-submit" id="submit-btn">
            <i class="fas fa-paper-plane"></i> Send Message
          </button>
        </form>
      </div>

    </div>
  </div>
</section>
