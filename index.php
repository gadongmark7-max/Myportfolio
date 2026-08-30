<?php
// Set $basePath to '' because index.php is in the portfolio root folder.
$basePath = '';

// Load your personal information (name, email, etc.)
require_once __DIR__ . '/includes/config.php';

// Choose the profile photo.
// Until you save your own photo as assets/images/profile.jpg,
// the placeholder image is used automatically.
$profileImage = $basePath . 'assets/images/profile.jpg';
$profileFile  = $site['root'] . '/assets/images/profile.jpg';
if (!file_exists($profileFile)) {
    $profileImage = $basePath . 'assets/images/profile-placeholder.svg';
}

// Include the HTML head and navigation bar
require __DIR__ . '/includes/header.php';
?>

    <!-- ==============================================
         HERO SECTION
    ============================================== -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <!-- LEFT: Text -->
                <div class="col-12 col-lg-6 order-1 order-lg-1 text-center text-lg-start">
                    <p class="hero-small reveal">Hi, I'm</p>
                    <h1 class="hero-name reveal"><?php echo $site['name']; ?></h1>
                    <p class="hero-role reveal"><?php echo $site['role']; ?></p>
                    <p class="hero-intro reveal"><?php echo $site['intro']; ?></p>

                    <div class="hero-buttons reveal">
                        <a href="#projects" class="btn btn-accent"><?php echo $site['btn_work']; ?> <i class="bi bi-arrow-right"></i></a>
                        <a href="<?php echo $basePath; ?>index.php#contact" class="btn btn-outline-accent"><?php echo $site['btn_contact']; ?></a>
                    </div>
                </div>

                <!-- RIGHT: Profile photo -->
                <div class="col-12 col-lg-6 order-2 order-lg-2 text-center">
                    <div class="hero-photo-wrap reveal">
                        <div class="hero-photo-frame">
                            <img src="<?php echo $profileImage; ?>" alt="Profile photo of <?php echo $site['name']; ?>" class="img-fluid hero-photo">
                        </div>

                        <!-- Floating technology badges -->
                        <span class="tech-badge badge-1">HTML</span>
                        <span class="tech-badge badge-2">CSS</span>
                        <span class="tech-badge badge-3">JS</span>
                        <span class="tech-badge badge-4">PHP</span>
                        <span class="tech-badge badge-5">MySQL</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         ABOUT ME SECTION
    ============================================== -->
    <section id="about" class="section">
        <div class="container">
            <p class="section-label reveal">About Me</p>

            <div class="row align-items-center g-5">
                <!-- LEFT: Photo -->
                <div class="col-12 col-lg-5 text-center reveal">
                    <div class="about-photo-frame">
                        <img src="<?php echo $profileImage; ?>" alt="Photo of <?php echo $site['name']; ?>" class="img-fluid about-photo">
                    </div>
                </div>

                <!-- RIGHT: Text -->
                <div class="col-12 col-lg-7 reveal">
                    <h2 class="section-title">A beginner who loves building things for the web</h2>
                    <p>
                        I'm starting my journey as a web developer. I enjoy turning ideas into simple,
                        working web applications and learning something new with every project I build.
                    </p>
                    <p>
                        Right now I'm learning <strong>PHP</strong> and <strong>MySQL</strong> so I can build
                        websites that store and manage real data.
                    </p>
                    <p>
                        My first real project is a <strong>Barangay Document Request System with Chatbot</strong> —
                        a web application that helps people request documents online and lets the barangay manage
                        those requests.
                    </p>

                    <ul class="about-goals list-unstyled mt-3">
                        <li><i class="bi bi-check-circle"></i> Practicing web development every day</li>
                        <li><i class="bi bi-check-circle"></i> Learning to build complete web applications</li>
                        <li><i class="bi bi-check-circle"></i> Working toward becoming a full-stack developer</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         SKILLS SECTION
    ============================================== -->
    <section id="skills" class="section section-alt">
        <div class="container">
            <p class="section-label reveal">My Skills</p>
            <h2 class="section-title text-center mb-2 reveal">Technologies I'm learning</h2>
            <p class="section-sub reveal">The tools I use to build simple, working web applications.</p>

            <div class="row g-4 mt-2">
                <!-- Frontend -->
                <div class="col-12 col-md-6 col-xl-3 reveal">
                    <div class="skill-card h-100">
                        <div class="skill-card-head">
                            <i class="bi bi-window-sidebar"></i>
                            <h3>Frontend</h3>
                        </div>
                        <ul class="skill-list list-unstyled mb-0">
                            <li><i class="bi bi-filetype-html"></i> HTML5</li>
                            <li><i class="bi bi-filetype-css"></i> CSS3</li>
                            <li><i class="bi bi-filetype-js"></i> JavaScript</li>
                            <li><i class="bi bi-bootstrap"></i> Bootstrap 5</li>
                        </ul>
                    </div>
                </div>

                <!-- Backend -->
                <div class="col-12 col-md-6 col-xl-3 reveal">
                    <div class="skill-card h-100">
                        <div class="skill-card-head">
                            <i class="bi bi-hdd-stack"></i>
                            <h3>Backend</h3>
                        </div>
                        <ul class="skill-list list-unstyled mb-0">
                            <li><i class="bi bi-filetype-php"></i> PHP</li>
                        </ul>
                    </div>
                </div>

                <!-- Database -->
                <div class="col-12 col-md-6 col-xl-3 reveal">
                    <div class="skill-card h-100">
                        <div class="skill-card-head">
                            <i class="bi bi-database"></i>
                            <h3>Database</h3>
                        </div>
                        <ul class="skill-list list-unstyled mb-0">
                            <li><i class="bi bi-database-fill-check"></i> MySQL</li>
                        </ul>
                    </div>
                </div>

                <!-- Concepts -->
                <div class="col-12 col-md-6 col-xl-3 reveal">
                    <div class="skill-card h-100">
                        <div class="skill-card-head">
                            <i class="bi bi-lightbulb"></i>
                            <h3>Concepts</h3>
                        </div>
                        <ul class="skill-list list-unstyled mb-0">
                            <li><i class="bi bi-check-square"></i> CRUD</li>
                            <li><i class="bi bi-plug"></i> Database connectivity</li>
                            <li><i class="bi bi-phone"></i> Responsive web design</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         LEARNING JOURNEY SECTION
    ============================================== -->
    <section id="learning" class="section">
        <div class="container">
            <p class="section-label reveal">My Learning Journey</p>
            <h2 class="section-title text-center mb-2 reveal">How I'm growing as a developer</h2>
            <p class="section-sub reveal">I'm still early in my journey, and this is where I've been.</p>

            <div class="journey">
                <div class="journey-item reveal">
                    <div class="journey-dot"></div>
                    <div class="journey-content">
                        <h3>HTML + CSS</h3>
                        <p>Started with the basics of building and styling web pages.</p>
                    </div>
                </div>

                <div class="journey-item reveal">
                    <div class="journey-dot"></div>
                    <div class="journey-content">
                        <h3>JavaScript</h3>
                        <p>Learned to make pages interactive and respond to user actions.</p>
                    </div>
                </div>

                <div class="journey-item reveal">
                    <div class="journey-dot"></div>
                    <div class="journey-content">
                        <h3>Bootstrap</h3>
                        <p>Learned to build responsive layouts faster with a CSS framework.</p>
                    </div>
                </div>

                <div class="journey-item reveal">
                    <div class="journey-dot"></div>
                    <div class="journey-content">
                        <h3>PHP</h3>
                        <p>Started learning how web pages can run code on a server.</p>
                    </div>
                </div>

                <div class="journey-item reveal">
                    <div class="journey-dot"></div>
                    <div class="journey-content">
                        <h3>MySQL</h3>
                        <p>Learned how to store, read, and manage data in a database.</p>
                    </div>
                </div>

                <div class="journey-item reveal">
                    <div class="journey-dot"></div>
                    <div class="journey-content">
                        <h3>CRUD Systems</h3>
                        <p>Connected PHP and MySQL to Create, Read, Update, and Delete records.</p>
                    </div>
                </div>

                <div class="journey-item reveal">
                    <div class="journey-dot"></div>
                    <div class="journey-content">
                        <h3>Real Projects</h3>
                        <p>Built my first complete web application: the Barangay Document Request System.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         WHAT I CAN BUILD SECTION
    ============================================== -->
    <section id="build" class="section section-alt">
        <div class="container">
            <p class="section-label reveal">Capabilities</p>
            <h2 class="section-title text-center mb-2 reveal">What I Can Build</h2>
            <p class="section-sub reveal">Honest, beginner-level capabilities — and I'm learning more every day.</p>

            <div class="row g-4 mt-2">
                <div class="col-6 col-lg-4 reveal">
                    <div class="build-card h-100">
                        <i class="bi bi-display"></i>
                        <h3>Responsive Websites</h3>
                        <p>Websites that look good on phones, tablets, and computers.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 reveal">
                    <div class="build-card h-100">
                        <i class="bi bi-briefcase"></i>
                        <h3>Basic Business Websites</h3>
                        <p>Simple sites for small businesses or organizations.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 reveal">
                    <div class="build-card h-100">
                        <i class="bi bi-journal-check"></i>
                        <h3>CRUD Systems</h3>
                        <p>Apps that add, edit, delete, and display data from a database.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 reveal">
                    <div class="build-card h-100">
                        <i class="bi bi-filetype-php"></i>
                        <h3>PHP / MySQL Applications</h3>
                        <p>Server-side web applications backed by a MySQL database.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 reveal">
                    <div class="build-card h-100">
                        <i class="bi bi-database-gear"></i>
                        <h3>Database-Driven Websites</h3>
                        <p>Websites that store and retrieve real data.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 reveal">
                    <div class="build-card h-100">
                        <i class="bi bi-speedometer2"></i>
                        <h3>Basic Admin Dashboards</h3>
                        <p>Simple dashboards for managing records and settings.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         PROJECTS SECTION
    ============================================== -->
    <section id="projects" class="section">
        <div class="container">
            <p class="section-label reveal">My Projects</p>
            <h2 class="section-title text-center mb-2 reveal">What I've Built</h2>
            <p class="section-sub reveal">My first real project. More are on the way.</p>

            <!--
                PROJECT CARD
                To add another project later, copy this whole card block,
                change the title, description, tags, and image.
            -->
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9">
                    <div class="project-card reveal">
                        <div class="project-image">
                            <img src="<?php echo $basePath; ?>assets/images/projects/request-1.png"
                                 alt="Screenshot of the Barangay Document Request System with Chatbot" class="img-fluid">
                        </div>

                        <div class="project-body">
                            <h3 class="project-title">Barangay Document Request System with Chatbot</h3>

                            <!-- Technology tags -->
                            <div class="project-tags">
                                <span class="tag">HTML</span>
                                <span class="tag">CSS</span>
                                <span class="tag">JavaScript</span>
                                <span class="tag">Bootstrap</span>
                                <span class="tag">PHP</span>
                                <span class="tag">MySQL</span>
                            </div>

                            <p class="project-desc">
                                A web-based system designed to help manage and process barangay document requests,
                                with an integrated chatbot to assist users.
                            </p>

                            <!-- Main features -->
                            <ul class="project-features list-unstyled">
                                <li><i class="bi bi-check-circle"></i> Online document request form</li>
                                <li><i class="bi bi-check-circle"></i> Request management for admins</li>
                                <li><i class="bi bi-check-circle"></i> Database records with CRUD</li>
                                <li><i class="bi bi-check-circle"></i> Chatbot that helps answer user questions</li>
                            </ul>

                            <a href="<?php echo $basePath; ?>projects/barangay-document-request.php"
                               class="btn btn-accent">View Project <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         CONTACT SECTION
    ============================================== -->
    <section id="contact" class="section section-alt">
        <div class="container">
            <p class="section-label reveal">Contact</p>
            <h2 class="section-title text-center mb-2 reveal">Let's Build Something Together</h2>
            <p class="section-sub reveal">Have a question or a small project idea? Send me a message.</p>

            <!-- Show the result of sending a message (success / error) -->
            <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show contact-alert" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> Your message has been sent. Thank you!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show contact-alert" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Something went wrong. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row g-5 mt-2">
                <!-- LEFT: Contact information -->
                <div class="col-12 col-lg-5 text-center text-lg-start reveal">
                    <h3 class="contact-heading">Let's talk</h3>
                    <p class="contact-text">
                        I'm always happy to connect, answer questions, or hear about your project ideas.
                        I try to reply as soon as I can.
                    </p>

                    <div class="contact-info">
                        <a href="mailto:<?php echo $site['email']; ?>" class="contact-item">
                            <i class="bi bi-envelope-at"></i>
                            <span><?php echo $site['email']; ?></span>
                        </a>
                        <a href="<?php echo $site['github']; ?>" class="contact-item" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-github"></i>
                            <span>GitHub</span>
                        </a>
                    </div>
                </div>

                <!-- RIGHT: Contact form -->
                <div class="col-12 col-lg-7 reveal">
                    <form class="contact-form" action="<?php echo $basePath; ?>contact.php" method="post">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="e.g. Juan Dela Cruz" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="email" class="form-label">Your Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Tell me about your project or ask me anything..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-accent">Send Message <i class="bi bi-send"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php
// Include the footer (closes the page)
require __DIR__ . '/includes/footer.php';
?>