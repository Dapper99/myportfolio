<?php
$emailSent = false;
$emailError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $message) {
        $to = 'dappardavid82@gmail.com';
        $headers = "From: {$name} <{$email}>\r\n";
        $headers .= "Reply-To: {$email}\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $body = "Name: {$name}\nEmail: {$email}\nSubject: {$subject}\n\nMessage:\n{$message}\n";

        if (mail($to, $subject, $body, $headers)) {
            $emailSent = true;
        } else {
            $emailError = 'Unable to send your message right now. Please try again later.';
        }
    } else {
        $emailError = 'Please complete all fields and use a valid email address.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Manager & Moderator Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Dappar Web Solution</h1>
            <h2>Full-Stack Web Developer</h2>
            <p>Building responsive, scalable, and user-focused web applications using HTML, CSS, JavaScript, PHP, and MySQL. Passionate about creating digital solutions that improve user experience and solve real-world problems.</p>
            <div class="cta-buttons">
                <a href="#achievements" class="btn btn-primary">View Portfolio</a>
                <a href="#contact" class="btn btn-secondary">Schedule Consultation</a>
            </div>
        </div>
        <div class="hero-video">
            <img src="img/photo_2026-05-22_00-52-51.jpg" alt="Portfolio hero image" />
        </div>
    </section>

    <!-- About Section -->
    <section class="about container" id="about" aria-labelledby="about-summary">
        <div class="about-intro">
            <h2 id="about-summary">About Me</h2>
        </div>
        <aside class="about-image">
            <img src="img/photo_2026-05-22_01-23-37.jpg" alt="Profile photo">
            <a href="cv.pdf" class="btn btn-primary about-cv-button" download>Download CV</a>
        </aside>
        <div class="about-content">
            <div class="typed-wrap">
                <span id="typed-text" aria-hidden="true"></span><span class="typing-cursor" aria-hidden="true">|</span>
            </div>
            <p>I'm Dappar David (Dapson Web Solution). I am a passionate and solution-driven web developer with hands-on experience building responsive websites and functional web applications that improve user experience and workflow efficiency. Skilled in HTML, CSS, JavaScript, PHP, and MySQL, I have experience in frontend and backend development, database management, system design, and responsive web development. I combine strong problem-solving abilities with technical expertise to develop scalable and user-focused digital solutions tailored to real-world needs.</p>
                   <p>I have worked on projects including e-commerce platforms, landing pages, and institutional systems, with notable solutions such as CampusHub and an Online Graduation Clearance System designed to simplify and digitize academic processes. I am adaptable, quick to learn new technologies, and able to work effectively both independently and within a team. My focus is on innovation, efficiency, and delivering practical solutions that solve real-world problems and improve existing systems.</p>
        </div>
        <div class="contact-block about-contact-block">
            <div class="contact-item"><span class="contact-label">PHONE:</span><span class="contact-value">(+234) 904-3242-637</span></div>
            <div class="contact-item"><span class="contact-label">E-MAIL:</span><span class="contact-value">dappardavid82@gmail.com</span></div>
                <div class="contact-item"><span class="contact-label">EDUCATION:</span><span class="contact-value">B.Sc. in Computer Science, Adeleke University 2022-2026</span></div>
        </div>
    </section>

    <section class="container" id="competencies">
        <h2>Core Competencies</h2>
        <div class="skills-list detailed-competencies">
            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-code"></i> Frontend & Backend Web Development</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I develop full web applications by handling both the client-side interface and server-side logic, ensuring complete and functional systems.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-laptop-code"></i> HTML, CSS, JavaScript, PHP & MySQL</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">My core technical stack used in building responsive websites, dynamic web applications, and database-driven systems.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-mobile-alt"></i> Responsive Web Design</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I create websites that adapt seamlessly across all screen sizes, ensuring a smooth user experience on mobile, tablet, and desktop.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-database"></i> Database Management</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I design and manage structured databases using MySQL to ensure efficient data storage, retrieval, and system performance.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-project-diagram"></i> Problem Solving & System Design</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I analyze real-world problems and design practical digital solutions that improve workflow and system efficiency.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-server"></i> Web Application Development</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I build functional web-based applications that solve specific user or institutional needs, from concept to deployment.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-plug"></i> API & System Integration Basics</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I understand how to connect systems and services to extend functionality and improve application performance.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-users"></i> Team Collaboration</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I work effectively in team environments, communicate ideas clearly, and contribute to shared project goals.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-bolt"></i> Fast Learning & Adaptability</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I quickly adapt to new tools, technologies, and development environments while continuously improving my skills.</div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <strong><i class="fas fa-rocket"></i> Project Development & Implementation</strong>
                    <i class="fas fa-chevron-down skill-toggle"></i>
                </div>
                <div class="skill-description">I take projects from idea stage to working solution, focusing on functionality, usability, and real-world application.</div>
            </div>

        </div>
    </section>

    <!-- Professional Skills -->
    <section id="professional-skills" class="professional-section">
        <h2>Professional Skills</h2>
        <div class="professional-grid">
            <div class="skill-row">
                <div class="skill-meta"><div>HTML, CSS & JavaScript</div><div class="skill-percent">90%</div></div>
                <div class="skill-track"><div class="skill-fill" style="width:90%;"></div></div>
            </div>
            <div class="skill-row">
                <div class="skill-meta"><div>PHP & MySQL Development</div><div class="skill-percent">85%</div></div>
                <div class="skill-track"><div class="skill-fill" style="width:85%;"></div></div>
            </div>
            <div class="skill-row">
                <div class="skill-meta"><div>Responsive Web Design</div><div class="skill-percent">95%</div></div>
                <div class="skill-track"><div class="skill-fill" style="width:95%;"></div></div>
            </div>
            <div class="skill-row">
                <div class="skill-meta"><div>Frontend & Backend Web Development</div><div class="skill-percent">95%</div></div>
                <div class="skill-track"><div class="skill-fill" style="width:95%;"></div></div>
            </div>
            <div class="skill-row">
                <div class="skill-meta"><div>Database Design & Management</div><div class="skill-percent">85%</div></div>
                <div class="skill-track"><div class="skill-fill" style="width:85%;"></div></div>
            </div>
            <div class="skill-row">
                <div class="skill-meta"><div>Web Application Development</div><div class="skill-percent">90%</div></div>
                <div class="skill-track"><div class="skill-fill" style="width:90%;"></div></div>
            </div>
        </div>
    </section>

    <!-- My Projects Section -->
    <h2 id="projects-title" class="projects-heading">My Projects</h2>
    <section id="projects" class="projects-section" aria-labelledby="projects-title">
        <div class="projects-row">
            <article class="project-card">
                <div class="project-preview">
                    <img src="img/screencapture-localhost-clearance-index-php-2026-05-22-03_44_46.png" alt="Online Graduation Clearance System preview">
                </div>
                <div class="project-info">
                    <h3>Online Graduation Clearance System</h3>
                    <p>A web-based system that digitizes the graduation clearance process for students, reducing manual paperwork and improving approval flow across departments.</p>
                </div>
            </article>

            <article class="project-card">
                <div class="project-preview">
                    <img src="img/screencapture-localhost-Campushub-index-php-2026-05-22-17_25_23.png" alt="CampusHub Portal preview">
                </div>
                <div class="project-info">
                    <h3>CampusHub Portal</h3>
                    <p>An institutional portal designed to centralize student resources, announcements, and service requests in one responsive and user-friendly platform.</p>
                </div>
            </article>
        </div>

        <div class="projects-actions">
            <a href="view-project.php" class="btn btn-primary">View All Projects</a>
        </div>
    </section>

    <!-- Work Experience Section -->
    <section id="work-experience" class="work-experience" aria-labelledby="work-experience-title">
        <h2 id="work-experience-title">Work Experience</h2>

        <div class="experience-shell">
            <div class="experience-timeline">
                <div class="timeline-line"></div>

                <article class="timeline-item left">
                    <div class="timeline-content">
                        <h3>Web Development Intern</h3>
                        <div class="timeline-subtitle">IT Program, Ibadan</div>
                        <div class="timeline-duration">Duration: 3–4 months</div>
                    </div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-side timeline-side-right">
                        <p>During my IT training, I gained hands-on experience in web development using HTML, CSS, JavaScript, PHP, and MySQL. <br> I contributed to real-world projects including website redesigns, landing pages, and web application development. <br><br> I also participated in building and improving functional systems such as a Jiji website rebuild, an eMobile landing page, and a hosting-related web platform.</p>
                        <p>This experience helped me understand real project workflows, teamwork in development environments, and how to translate ideas into functional web solutions.</p>
                    </div>
                </article>
                <article class="timeline-item left">
                    <div class="timeline-content">
                        <h3>Freelance / Independent Web Developer</h3>
                        <div class="timeline-duration">Duration: Ongoing</div>
                    </div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-side timeline-side-right">
                        <p>After my IT program, I continued developing my skills through independent learning and personal projects. I built and tested multiple web applications including e-commerce systems and a crypto-based web application prototype. <br> <br>I also developed full-stack institutional solutions such as CampusHub and an Online Graduation Clearance System, designed to improve academic workflows and digitize administrative processes.</p>
                        <p>This phase strengthened my problem-solving ability, system design thinking, and backend/frontend development skills while allowing me to work independently on complete project lifecycles.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

</main>

    <!-- Stats Section -->
    <section id="stats" class="stats-container">
        <div class="stat-item">
            <div class="stat-number counter" data-target="10" data-suffix="+">0</div>
            <div class="stat-label">Successful Websites & Digital Projects Delivered</div>
        </div>
        <div class="stat-item">
            <div class="stat-number counter" data-target="2" data-suffix="+">0</div>
            <div class="stat-label">Years of Professional Web Development Experience</div>
        </div>
        <div class="stat-item">
            <div class="stat-number counter" data-target="3" data-suffix="+">0</div>
            <div class="stat-label">Industries Served Across Global Business Markets</div>
        </div>
        <div class="stat-item">
            <div class="stat-number counter" data-target="100" data-suffix="%">0</div>
            <div class="stat-label">Long Term Client Trust and Satisfaction</div>
        </div>
    </section>

    <!-- References Section -->
    <section id="references" style="padding: 5rem 3rem;">
        <h2>References & Testimonials</h2>
        <div style="max-width: 1000px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="background: rgba(0, 212, 255, 0.08); padding: 2rem; border-radius: 12px; border: 1px solid rgba(0, 212, 255, 0.2); transition: all 0.3s ease;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 50px; height: 50px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--bg-dark); font-size: 1.5rem;">
                            <i class="fas fa-code"></i>
                        </div>
                        <div>
                            <h3 style="color: var(--primary-color); margin: 0; font-size: 1.1rem;">Felix Odukanmi</h3>
                            <p style="color: var(--text-lighter); margin: 0; font-size: 0.9rem;">Comfort Developer and IT Solution</p>
                        </div>
                    </div>
                    <p style="color: var(--text-lighter); line-height: 1.6; margin: 0;">
                        David demonstrated strong commitment during his IT training, showing solid understanding of web development fundamentals including HTML, CSS, JavaScript, PHP, and MySQL. He contributed effectively to real project tasks and showed a strong ability to learn quickly and adapt to development environments.
                    </p>
                    <p style="color: var(--primary-color); margin-top: 1rem; margin-bottom: 0; font-size: 0.9rem;">@comfortdevelopers</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Hire CTA Section -->
    <section id="hire-cta" style="background: var(--primary-color); padding: 4rem 2rem; color: var(--bg-dark);">
        <div style="max-width: 1100px; margin: 0 auto; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 64px; height: 64px; background: var(--bg-dark); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-size: 1.75rem;">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <div>
                    <h2 style="margin: 0; font-size: clamp(2rem, 2.5vw, 3rem); letter-spacing: 0.05em; color: var(--bg-dark);">HIRE ME FOR YOUR AWESOME PROJECT</h2>
                    <p style="margin: 0.75rem 0 0; font-size: 1rem; line-height: 1.6; color: var(--bg-dark);">I am available for freelance projects that depends on your project value. Hire me and get your project done!</p>
                    <div class="hire-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
                        
                    </div>
                </div>
            </div>
            <a href="#contact" style="background: var(--bg-dark); color: var(--primary-color); padding: 1rem 2rem; border-radius: 12px; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">HIRE ME</a>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="contact-content">
            <h2>Let's Connect</h2>
            <p>Interested in discussing community strategy, partnership opportunities, or consulting services? I'm available for consultations, speaking engagements, and strategic collaborations.</p>
            
            <div class="social-links">
                <a href="https://www.tiktok.com/@dappar_vibe" target="_blank" title="TikTok">
                    <i class="fab fa-tiktok"></i>
                </a>
                <a href="https://www.instagram.com/dappar_vibe" target="_blank" title="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="mailto:dappardavid82@gmail.com" title="Email">
                    <i class="fas fa-envelope"></i>
                </a>
            </div>

            <?php if ($emailSent): ?>
                <div class="form-status success">Thank you! Your message has been sent successfully.</div>
            <?php elseif ($emailError): ?>
                <div class="form-status error"><?= htmlspecialchars($emailError) ?></div>
            <?php endif; ?>

            <form class="contact-form" method="post" action="#contact">
                <input type="hidden" name="contact_submit" value="1">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var animatedSections = document.querySelectorAll('#competencies, #professional-skills, #projects, #work-experience, #stats, #hire-cta');

    function animateCounters(container) {
        container.querySelectorAll('.counter').forEach(function (counter) {
            if (counter.dataset.animated) return;
            counter.dataset.animated = 'true';
            var target = parseInt(counter.dataset.target, 10) || 0;
            var suffix = counter.dataset.suffix || '';
            var duration = 1200;
            var start = 0;
            var startTime = null;

            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                var progress = Math.min((timestamp - startTime) / duration, 1);
                var current = Math.floor(progress * target);
                counter.textContent = current + suffix;
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    counter.textContent = target + suffix;
                }
            }

            window.requestAnimationFrame(step);
        });
    }

    if (!('IntersectionObserver' in window)) {
        animatedSections.forEach(function (section) {
            section.classList.add('in-view');
            animateCounters(section);
        });
        return;
    }

    var observer = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                animateCounters(entry.target);
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.2,
        rootMargin: '0px 0px -10% 0px'
    });

    animatedSections.forEach(function (section) {
        observer.observe(section);
    });
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>