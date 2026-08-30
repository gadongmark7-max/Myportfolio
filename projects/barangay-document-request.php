<?php
// Set $basePath to '../' because this page is inside the projects/ folder.
$basePath = '../';

// Include the HTML head and navigation bar
require __DIR__ . '/../includes/header.php';
?>

    <!-- PROJECT DETAILS -->
    <section class="project-page">
        <div class="container">
            <!-- Back to portfolio -->
            <a href="<?php echo $basePath; ?>index.php#projects" class="project-back reveal">
                <i class="bi bi-arrow-left"></i> Back to Projects
            </a>

            <!-- Large screenshot -->
            <div class="project-page-image reveal">
                <img src="<?php echo $basePath; ?>assets/images/projects/request-1.png"
                     alt="Screenshot of the Barangay Document Request System with Chatbot" class="img-fluid">
            </div>

            <!-- Screenshots gallery -->
            <div class="project-gallery reveal">
                <h2 class="pp-subtitle">Screenshots</h2>
                <div class="row g-3">
                    <?php for ($i = 1; $i <= 16; $i++): ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="<?php echo $basePath; ?>assets/images/projects/request-<?php echo $i; ?>.png"
                               class="gallery-item" data-caption="Screenshot <?php echo $i; ?>">
                                <img src="<?php echo $basePath; ?>assets/images/projects/request-<?php echo $i; ?>.png"
                                     alt="Barangay Document Request screenshot <?php echo $i; ?>" class="img-fluid">
                            </a>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Title -->
            <h1 class="project-page-title reveal">Barangay Document Request System with Chatbot</h1>

            <!-- Technologies -->
            <div class="project-tags reveal">
                <span class="tag">HTML</span>
                <span class="tag">CSS</span>
                <span class="tag">JavaScript</span>
                <span class="tag">Bootstrap</span>
                <span class="tag">PHP</span>
                <span class="tag">MySQL</span>
            </div>

            <div class="row project-page-row">
                <!-- Overview -->
                <div class="col-12 col-lg-6 reveal">
                    <h2 class="pp-subtitle">Overview</h2>
                    <p>
                        This is my first complete web application. It is a web-based system designed to help
                        manage and process barangay document requests. Instead of going to the barangay hall in
                        person, residents can submit their document requests online.
                    </p>
                    <p>
                        The system includes an integrated chatbot that helps answer common questions,
                        making it easier for first-time users to understand how to request a document.
                    </p>
                </div>

                <!-- Features -->
                <div class="col-12 col-lg-6 reveal">
                    <h2 class="pp-subtitle">Features</h2>
                    <ul class="project-features list-unstyled">
                        <li><i class="bi bi-check-circle"></i> Online document request form</li>
                        <li><i class="bi bi-check-circle"></i> Request management for admin staff</li>
                        <li><i class="bi bi-check-circle"></i> Database records with full CRUD</li>
                        <li><i class="bi bi-check-circle"></i> Integrated chatbot for user assistance</li>
                        <li><i class="bi bi-check-circle"></i> User-friendly and responsive interface</li>
                    </ul>
                </div>

                <!-- Technologies -->
                <div class="col-12 reveal">
                    <h2 class="pp-subtitle">Technologies Used</h2>
                    <p>
                        The frontend is built with <strong>HTML</strong>, <strong>CSS</strong>,
                        <strong>JavaScript</strong>, and <strong>Bootstrap</strong>. The backend runs on
                        <strong>PHP</strong>, and all request records are stored in a <strong>MySQL</strong>
                        database. The chatbot is powered by JavaScript on the frontend.
                    </p>
                </div>

                <!-- What I learned -->
                <div class="col-12 reveal">
                    <h2 class="pp-subtitle">What I Learned</h2>
                    <p>
                        Building this project taught me how to plan a web application from start to finish. I
                        learned how to connect PHP to a MySQL database, how to build CRUD functions, and how to
                        make a website that is easy to use. I also learned how important it is to test and fix
                        problems patiently, one step at a time.
                    </p>
                </div>
            </div>

            <!-- Back to portfolio -->
            <div class="text-center mt-4 reveal">
                <a href="<?php echo $basePath; ?>index.php#contact" class="btn btn-accent">
                    Want to Build Something? <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

<?php
// Include the footer (closes the page)
require __DIR__ . '/../includes/footer.php';
?>