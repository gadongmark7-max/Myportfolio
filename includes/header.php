<?php
// Loads your personal information (name, email, etc.)
require_once __DIR__ . '/config.php';

// The base path points back to the portfolio root folder.
// It is set before this file is included on every page.
// index.php uses $basePath = '' and project pages use $basePath = '../'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Basic SEO -->
    <title><?php echo $site['name']; ?> | <?php echo $site['role']; ?></title>
    <meta name="description" content="Personal portfolio of <?php echo $site['name']; ?>, a beginner web developer learning HTML, CSS, JavaScript, Bootstrap, PHP, and MySQL.">
    <meta name="author" content="<?php echo $site['name']; ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?php echo $basePath; ?>assets/images/favicon.svg">

    <!-- Open Graph (used when the link is shared on social media) -->
    <meta property="og:title" content="<?php echo $site['name']; ?> | <?php echo $site['role']; ?>">
    <meta property="og:description" content="A beginner web developer portfolio showing my skills, learning journey, and first real project.">
    <meta property="og:type" content="website">

    <!-- Google Fonts: Poppins for headings, Inter for body text -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom styles -->
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $basePath; ?>index.php#home">
                <span class="brand-dot">&lt;/&gt;</span> <?php echo $site['name']; ?>
            </a>

            <!-- Hamburger button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="<?php echo $basePath; ?>index.php#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>index.php#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>index.php#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>index.php#learning">Learning</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>index.php#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>index.php#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>