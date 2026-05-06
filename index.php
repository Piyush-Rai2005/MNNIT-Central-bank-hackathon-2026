<?php
session_start();
// Page routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed_pages = ['home', 'about', 'problem', 'timeline', 'prizes', 'team', 'contact'];
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}
// Page meta data
$page_titles = [
  'home'     => 'PSBs Hackathon Series | Inter-NIT Hackathon on Cyber Security 2026',
  'about'    => 'About | PSBs Hackathon Series 2026',
  'problem'  => 'Problem Statement | PSBs Hackathon Series 2026',
  'timeline' => 'Timeline | PSBs Hackathon Series 2026',
  'prizes'   => 'Prizes & Rewards | PSBs Hackathon Series 2026',
  'team'     => 'Organizing Team | PSBs Hackathon Series 2026',
  'contact'  => 'Contact Us | PSBs Hackathon Series 2026',
];
$page_descs = [
  'home'     => 'PSBs Hackathon Series — Inter-NIT Hackathon on Cyber Security 2026 at MNNIT Allahabad. Build AI-powered fraud detection systems for UPI transactions.',
  'about'    => 'Learn about the PSBs Hackathon Series organized by MNNIT Allahabad and sponsored by Central Bank of India.',
  'problem'  => 'Design an AI-Powered Fraud Detection System for UPI transactions. Full problem statement and evaluation criteria.',
  'timeline' => 'Key dates for PSBs Hackathon Series 2026 — from registration to the Grand Finale at MNNIT Allahabad.',
  'prizes'   => 'Prize pool of ₹1,90,000+ including cash prizes, trophies, certificates, and internship opportunities.',
  'team'     => 'Meet the organizing committee behind PSBs Hackathon Series 2026 at MNNIT Allahabad.',
  'contact'  => 'Contact the PSBs Hackathon organizing team. Email, address and send a message.',
];
$title = $page_titles[$page];
$desc  = $page_descs[$page];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($desc) ?>">
    <meta name="theme-color" content="#070b14">
    <!-- Open Graph -->
    <meta property="og:type"        content="website">
    <meta property="og:title"       content="<?= htmlspecialchars($title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($desc) ?>">
    <meta property="og:url"         content="https://hackathon.MNNIT.ac.in/index.php?page=<?= $page ?>">
    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary">
    <meta name="twitter:title"       content="<?= htmlspecialchars($title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($desc) ?>">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Arial:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <noscript><style>.reveal-hidden{opacity:1!important;transform:none!important}</style></noscript>
</head>
<body>

<!-- Ticker Bar -->
<div class="ticker-wrapper">
    <div class="ticker-label">
        <i class="fas fa-bullhorn"></i> UPDATES
    </div>
    <div class="ticker-track">
        <div class="ticker-content">
            <!-- <span>🎯 Grand Finale: 25-Jul-2026 (Physical Mode) at MNNIT Allahabad &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📋 Team Registration is OPEN — Register Now! &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>🏆 Prize Pool: ₹1 Lakh Grand Prize &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📢 Presentation Round: 15–20 June 2026 &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>🔒 Theme: AI-Powered Fraud Detection for UPI Transactions &nbsp;&nbsp;|&nbsp;&nbsp;</span> -->
            <span>📅 Registration Begins: 11 May 2026 &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📅 Registration Ends: 18 May 2026 &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📧 Contact: [EMAIL_ADDRESS] &nbsp;&nbsp;|&nbsp;&nbsp;</span>
        </div>
        <div class="ticker-content" aria-hidden="true">
            <!-- <span>🎯 Grand Finale: 25-Jul-2026 (Physical Mode) at MNNIT Allahabad &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📋 Team Registration is OPEN — Register Now! &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>🏆 Prize Pool: ₹1 Lakh Grand Prize &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📅 Final Submission Deadline: 15-Jul-2026 &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📢 Presentation Round: 15–20 June 2026 &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>🔒 Theme: AI-Powered Fraud Detection for UPI Transactions &nbsp;&nbsp;|&nbsp;&nbsp;</span> -->
            <span>� Registration Begins: 11 May 2026 &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📅 Registration Ends: 18 May 2026 &nbsp;&nbsp;|&nbsp;&nbsp;</span>
            <span>📧 Contact: [EMAIL_ADDRESS] &nbsp;&nbsp;|&nbsp;&nbsp;</span>    
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-logo">
            <img src="assets/images/MNNIT-logo.png" alt="MNNIT Logo" class="logo-img" onerror="this.style.display='none'">
            <div class="logo-text">
                <span class="logo-main">HACKATHON 2026</span>
                <span class="logo-sub">MNNIT Allahabad</span>
            </div>
        </a>
        <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
            <span></span><span></span><span></span>
        </button>
        <ul class="nav-links" id="nav-links">
            <li><a href="index.php?page=home" class="nav-link <?= $page==='home'?'active':'' ?>">Home</a></li>
            <li><a href="index.php?page=about" class="nav-link <?= $page==='about'?'active':'' ?>">About</a></li>
            <li><a href="index.php?page=problem" class="nav-link <?= $page==='problem'?'active':'' ?>">Problem Statement</a></li>
            <li><a href="index.php?page=timeline" class="nav-link <?= $page==='timeline'?'active':'' ?>">Timeline</a></li>
            <li><a href="index.php?page=prizes" class="nav-link <?= $page==='prizes'?'active':'' ?>">Prizes</a></li>
            <li><a href="index.php?page=team" class="nav-link <?= $page==='team'?'active':'' ?>">Team</a></li>
            <li><a href="index.php?page=contact" class="nav-link <?= $page==='contact'?'active':'' ?>">Contact</a></li>
            <li>
                <a href="https://forms.gle/M984ipRRT" target="_blank" class="btn-register">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- Page Content -->
<main class="main-content">
<?php
switch ($page) {
    case 'home':
        include 'pages/home.php';
        break;
    case 'about':
        include 'pages/about.php';
        break;
    case 'problem':
        // include 'pages/problem.php';
        break;
    case 'timeline':
        include 'pages/timeline.php';
        break;
    case 'prizes':
        include 'pages/prizes.php';
        break;
    case 'team':
        // include 'pages/team.php';
        break;
    case 'contact':
        // include 'pages/contact.php';
        break;
}
?>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3 class="footer-heading">PSBs Hackathon Series</h3>
                <p class="footer-text">Inter-NIT Hackathon on Cyber Security 2026 — Building AI-powered solutions for securing India's digital payment ecosystem.</p>
                <div class="footer-socials">
                    <a href="mailto:hackathon2026@MNNIT.ac.in" class="social-icon" title="Email"><i class="fas fa-envelope"></i></a>
                    <a href="https://MNNIT.ac.in" target="_blank" class="social-icon" title="Website"><i class="fas fa-globe"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3 class="footer-heading">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="index.php?page=home">Home</a></li>
                    <li><a href="index.php?page=about">About</a></li>
                    <li><a href="index.php?page=problem">Problem Statement</a></li>
                    <li><a href="index.php?page=timeline">Timeline</a></li>
                    <li><a href="index.php?page=prizes">Prizes &amp; Rewards</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3 class="footer-heading">Important Dates</h3>
                <ul class="footer-dates">
                    <li><span class="date-label">Registration Begins:</span> 11 May 2026</li>
                    <li><span class="date-label">Registration Ends:</span> 18 May 2026</li>   
                </ul>
            </div>
            <div class="footer-col">
                <h3 class="footer-heading">Contact Us</h3>
                <p class="footer-text"><i class="fas fa-envelope"></i> [EMAIL_ADDRESS]</p>
                <p class="footer-text"><i class="fas fa-map-marker-alt"></i> MNNIT Allahabad, Uttar Pradesh - 211004</p>
                <a href="https://forms.gle/M984ipRRThhBa1tz9" target="_blank" class="btn-register-footer">
                    <i class="fas fa-external-link-alt"></i> Register Now
                </a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> MNNIT Allahabad — PSBs Hackathon Series. All Rights Reserved.</p>
            <p>Sponsored by <strong>Central Bank of India</strong></p>
        </div>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
