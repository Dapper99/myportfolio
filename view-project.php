<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Projects — Dappar Web Solution</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<main class="site-main" id="main">
    <section class="projects-section container in-view" id="projects">
        <h2 class="projects-heading">Project Showcase</h2>
        <p style="max-width: 780px; margin: 1rem auto 2rem; color: var(--text-lighter); line-height: 1.8; text-align: center;">Explore two of my featured projects with a short description of each and a quick link to visit the live website or local demo.</p>

        <div class="projects-row">
            <article class="project-card">
                <div class="project-preview">
                    <img src="img/screencapture-localhost-clearance-index-php-2026-05-22-03_44_46.png" alt="Online Graduation Clearance System preview">
                </div>
                <div class="project-info">
                    <h3>Online Graduation Clearance System</h3>
                    <p>This project delivers a complete digital graduation clearance platform, allowing students to submit clearance requests and departments to approve them online.</p>
                    <h4 style="margin: 1rem 0 0.35rem; color: var(--primary-color);">What it includes</h4>
                    <ul style="margin: 0.5rem 0 1rem 1.25rem; color: var(--text-lighter); line-height: 1.8;">
                        <li>Student dashboard with real-time clearance progress and status updates</li>
                        <li>Department approval flow for library, finance, academics, and administration</li>
                        <li>Secure login and role-based access control</li>
                        <li>Email-style notifications and verification summaries</li>
                    </ul>
                    <h4 style="margin: 1rem 0 0.35rem; color: var(--primary-color);">Technology</h4>
                    <p style="margin: 0 0 1rem; color: var(--text-lighter);">Built with PHP, MySQL, HTML, CSS and JavaScript to ensure a responsive experience across desktop and mobile.</p>
                    <div style="margin-top:1rem; display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                        <a class="btn btn-primary" href="http://localhost/clearance" target="_blank" rel="noopener">Visit Website</a>
                    </div>
                </div>
            </article>

            <article class="project-card">
                <div class="project-preview">
                    <img src="img/screencapture-localhost-Campushub-index-php-2026-05-22-17_25_23.png" alt="CampusHub Portal preview">
                </div>
                <div class="project-info">
                    <h3>CampusHub Portal</h3>
                    <p>CampusHub is an institutional portal that centralizes campus communication, service requests, and student resources in a single responsive platform.</p>
                    <h4 style="margin: 1rem 0 0.35rem; color: var(--primary-color);">What it includes</h4>
                    <ul style="margin: 0.5rem 0 1rem 1.25rem; color: var(--text-lighter); line-height: 1.8;">
                        <li>Announcements feed for campus news and events</li>
                        <li>Online service request forms for finance, hostels, and admin queries</li>
                        <li>Student-friendly navigation with mobile-first layout</li>
                        <li>Dashboard summaries for quick access to pending tasks</li>
                    </ul>
                    <h4 style="margin: 1rem 0 0.35rem; color: var(--primary-color);">Technology</h4>
                    <p style="margin: 0 0 1rem; color: var(--text-lighter);">Created with PHP, MySQL, HTML, CSS and JavaScript to support fast interactions and reliable campus workflows.</p>
                    <div style="margin-top:1rem; display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                        <a class="btn btn-primary" href="http://localhost/campushub" target="_blank" rel="noopener">Visit Website</a>
                    </div>
                </div>
            </article>

            <article class="project-card">
                <div class="project-preview">
                    <img src="img/Screenshot 2026-05-22 174125.png" alt="Real Estate Website preview">
                </div>
                <div class="project-info">
                    <h3>Real Estate Website</h3>
                    <p>A modern property listing site designed to showcase homes, apartments, and commercial spaces with clean search and property details.</p>
                    <h4 style="margin: 1rem 0 0.35rem; color: var(--primary-color);">What it includes</h4>
                    <ul style="margin: 0.5rem 0 1rem 1.25rem; color: var(--text-lighter); line-height: 1.8;">
                        <li>Property gallery and featured listings</li>
                        <li>Search and filter options for location and price</li>
                        <li>Responsive layout for desktop and mobile</li>
                        <li>Contact form for inquiries and agent connections</li>
                    </ul>
                    <h4 style="margin: 1rem 0 0.35rem; color: var(--primary-color);">Technology</h4>
                    <p style="margin: 0 0 1rem; color: var(--text-lighter);">Built with HTML, CSS, JavaScript and PHP for fast browsing and smooth property presentation.</p>
                    <div style="margin-top:1rem; display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                        <a class="btn btn-primary" href="https://www.lasgidiproperty.ng" target="_blank" rel="noopener">View Demo</a>
                    </div>
                </div>
            </article>
        </div>

        <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(0, 212, 255, 0.15); border-radius: 16px; padding: 1.75rem; margin-top: 2rem; text-align: center;">
            <h3 style="margin-bottom: 0.75rem; color: var(--primary-color);">Working on some other projects currently which are</h3>
            <p style="margin: 0; color: var(--text-lighter);"><strong>Upcoming projects:</strong> a clothing website and a real estate website.</p>
        </div>

        <div class="projects-actions" style="margin-top:2rem; text-align:center;">
            <a href="index.php#projects" class="btn btn-secondary">Back to Portfolio</a>
        </div>
    </section>

    <section id="contact" class="container" style="padding: 4rem 0 6rem;">
        <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(0,212,255,0.15); border-radius: 16px; padding: 2.5rem; text-align: center;">
            <h2 style="color: var(--primary-color); margin-bottom: 1rem;">Want to discuss a project?</h2>
            <p style="max-width: 760px; margin: 0 auto 1.5rem; color: var(--text-lighter); line-height: 1.75;">If you want to build a similar system or improve your website, I’m available to help with planning, design, and development.</p>
            <a href="mailto:dappardavid82@gmail.com" class="btn btn-primary">Email Me</a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
