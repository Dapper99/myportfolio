<?php
// Header fragment: shared CSS, stars, shooting stars and navigation
?>
        <style>
/* full CSS moved from index.php */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    overflow-x: hidden;
}

:root {
    --primary-color: #00d4ff;
    --secondary-color: #ff006e;
    --accent-color: #7c3aed;
    --bg-dark: #0b0b2b;
    --bg-darker: #090a0f;
    --text-light: #e8e8f0;
    --text-lighter: #a8a8b8;
    --card-bg: rgba(15, 15, 40, 0.8);
}

body {
    min-height: 100vh;
    background: linear-gradient(to bottom, #0b0b2b, #1b2735 70%, #090a0f);
    overflow-x: hidden;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: var(--text-light);
}

body.no-scroll {
    overflow: hidden;
}

/* Scrollbar styling */
::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: var(--bg-darker);
}

::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--secondary-color);
}

.stars {
    width: 1px;
    height: 1px;
    position: fixed;
    background: white;
    box-shadow: 2vw 5vh 2px white, 10vw 8vh 2px white, 15vw 15vh 1px white,
        22vw 22vh 1px white, 28vw 12vh 2px white, 32vw 32vh 1px white,
        38vw 18vh 2px white, 42vw 35vh 1px white, 48vw 25vh 2px white,
        53vw 42vh 1px white, 58vw 15vh 2px white, 63vw 38vh 1px white,
        68vw 28vh 2px white, 73vw 45vh 1px white, 78vw 32vh 2px white,
        83vw 48vh 1px white, 88vw 20vh 2px white, 93vw 52vh 1px white,
        98vw 35vh 2px white, 5vw 60vh 1px white, 12vw 65vh 2px white,
        18vw 72vh 1px white, 25vw 78vh 2px white, 30vw 85vh 1px white,
        35vw 68vh 2px white, 40vw 82vh 1px white, 45vw 92vh 2px white,
        50vw 75vh 1px white, 55vw 88vh 2px white, 60vw 95vh 1px white,
        65vw 72vh 2px white, 70vw 85vh 1px white, 75vw 78vh 2px white,
        80vw 92vh 1px white, 85vw 82vh 2px white, 90vw 88vh 1px white,
        95vw 75vh 2px white;
    animation: twinkle 8s infinite linear;
    z-index: 1;
}

.shooting-star {
    position: fixed;
    width: 100px;
    height: 2px;
    background: linear-gradient(90deg, white, transparent);
    animation: shoot 3s infinite ease-in;
    z-index: 1;
}

.shooting-star:nth-child(1) {
    top: 20%;
    left: -100px;
    animation-delay: 0s;
}

.shooting-star:nth-child(2) {
    top: 35%;
    left: -100px;
    animation-delay: 1s;
}

.shooting-star:nth-child(3) {
    top: 50%;
    left: -100px;
    animation-delay: 2s;
}

.shooting-star:nth-child(4) {
    top: 65%;
    left: -100px;
    animation-delay: 0.5s;
}

.shooting-star:nth-child(5) {
    top: 80%;
    left: -100px;
    animation-delay: 1.5s;
}

@keyframes twinkle {
    0%, 100% {
        opacity: 0.8;
    }
    50% {
        opacity: 0.4;
    }
}

@keyframes shoot {
    0% {
        transform: translateX(0) translateY(0) rotate(25deg);
        opacity: 1;
    }
    100% {
        transform: translateX(120vw) translateY(50vh) rotate(25deg);
        opacity: 0;
    }
}

.stars::after {
    content: "";
    position: absolute;
    width: 1px;
    height: 1px;
    background: white;
    box-shadow: 8vw 12vh 2px white, 16vw 18vh 1px white, 24vw 25vh 2px white,
        33vw 15vh 1px white, 41vw 28vh 2px white, 49vw 35vh 1px white,
        57vw 22vh 2px white, 65vw 42vh 1px white, 73vw 28vh 2px white,
        81vw 48vh 1px white, 89vw 32vh 2px white, 97vw 45vh 1px white,
        3vw 68vh 2px white, 11vw 75vh 1px white, 19vw 82vh 2px white,
        27vw 88vh 1px white, 35vw 72vh 2px white, 43vw 85vh 1px white,
        51vw 92vh 2px white, 59vw 78vh 1px white;
    animation: twinkle 6s infinite linear reverse;
}

/* Navigation */
nav {
    position: fixed;
    top: 0;
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 3rem;
    background: rgba(11, 11, 43, 0.95);
    backdrop-filter: blur(10px);
    z-index: 100;
    border-bottom: 1px solid var(--primary-color);
    box-shadow: 0 0 20px rgba(0, 212, 255, 0.1);
    position: relative;
    position: fixed;
}

.logo {
    font-size: 1.2rem;
    font-weight: 900;
    letter-spacing: 3px;
    color: var(--primary-color);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.7rem;
    transition: all 0.3s ease;
}

.logo:hover {
    text-shadow: 0 0 20px var(--primary-color);
}

.nav-links {
    display: flex;
    gap: 2rem;
    list-style: none;
}

.nav-links a {
    color: var(--text-light);
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
}

.nav-links a::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--primary-color);
    transition: width 0.3s ease;
}

.nav-links a:hover {
    color: var(--primary-color);
}

.nav-links a:hover::after {
    width: 100%;
}

.mobile-menu-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--primary-color);
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.mobile-menu-toggle.active {
    color: var(--secondary-color);
}

.nav-backdrop {
    display: none;
}

.nav-close-wrap {
    display: none;
}

.nav-close-button {
    display: none;
}

.nav-links {
    display: flex;
    gap: 2rem;
    list-style: none;
}

.nav-links.mobile-active {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    display: flex;
    flex-direction: column;
    background: rgba(11, 11, 43, 0.98);
    backdrop-filter: blur(10px);
    padding: 1.5rem;
    gap: 1rem;
    border-bottom: 1px solid var(--primary-color);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Hero Section */
.hero {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 4rem;
    margin-top: 80px;
    padding: 2rem 5rem;
    position: relative;
    z-index: 2;
}

.hero-content {
    text-align: center;
}

.hero-content h1 {
    font-size: 2rem;
    margin-bottom: 1rem;
    letter-spacing: 4px;
    font-weight: 900;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: fadeInDown 1s ease;
}

.hero-content h2 {
    font-size: 1.8rem;
    color: var(--text-lighter);
    margin-bottom: 2rem;
    animation: fadeInUp 1s ease 0.2s both;
}

.hero-content p {
    font-size: 1.1rem;
    max-width: 100%;
    margin: 0 0 3rem;
    color: var(--text-lighter);
    line-height: 1.6;
    animation: fadeInUp 1s ease 0.4s both;
}

.hero-video {
    position: relative;
    width: 100%;
    height: 400px;
    border-radius: 15px;
    overflow: hidden;
    animation: fadeInRight 1s ease 0.3s both;
}

.hero-video video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-video img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Mobile: show image first and increase its height so it's fully visible */
@media (max-width: 768px) {
    .hero {
        grid-template-columns: 1fr;
        padding: 1.5rem 2rem;
        gap: 1.5rem;
    }
    .hero-video {
        order: -1; /* place the image before the text */
        height: auto;
        min-height: 60vh; /* taller on mobile to show image */
        border-radius: 12px;
    }
    .hero-video img,
    .hero-video video {
        width: 100%;
        height: auto;
        max-height: 80vh;
        object-fit: contain; /* show full image without cropping */
    }
    .hero-content {
        text-align: center;
    }
}

.video-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(255, 0, 110, 0.1));
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    position: relative;
    overflow: hidden;
}

.video-placeholder::before {
    content: '';
    position: absolute;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(0, 212, 255, 0.1), transparent);
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% {
        transform: translateX(-100%) translateY(-100%) rotate(45deg);
    }
    100% {
        transform: translateX(100%) translateY(100%) rotate(45deg);
    }
}

.video-placeholder i {
    font-size: 6rem;
    color: var(--primary-color);
    opacity: 0.5;
    z-index: 1;
}

.video-placeholder .play-button {
    width: 80px;
    height: 80px;
    background: var(--primary-color);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 1;
}

.video-placeholder .play-button:hover {
    transform: scale(1.1);
    box-shadow: 0 0 30px rgba(0, 212, 255, 0.8);
}

.video-placeholder .play-button i {
    font-size: 2rem;
    color: var(--bg-dark);
    margin-left: 5px;
    opacity: 1;
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.cta-buttons {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    animation: fadeInUp 1s ease 0.6s both;
}

.btn {
    padding: 1rem 2rem;
    border: none;
    border-radius: 5px;
    .professional-section {
        /* make the section full width so it touches both edges */
        width: 100%;
        margin: 0;
        background: rgba(11,11,43,0.95);
        padding: 3rem 0;
        border-radius: 0;
        box-sizing: border-box;
    }
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-primary {
    background: var(--primary-color);
    color: var(--bg-dark);
    font-weight: bold;
}

.btn-primary:hover {
    box-shadow: 0 0 30px rgba(0, 212, 255, 0.6);
    transform: translateY(-3px);
}

.btn-secondary {
    background: transparent;
    border: 2px solid var(--secondary-color);
    color: var(--secondary-color);
    font-weight: bold;
}

.btn-secondary:hover {
    background: var(--secondary-color);
    color: white;
    box-shadow: 0 0 30px rgba(255, 0, 110, 0.6);
    transform: translateY(-3px);
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Sections */
section {
    padding: 5rem 3rem;
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

section h2 {
    font-size: 2.5rem;
    margin-bottom: 3rem;
    text-align: center;
    color: var(--primary-color);
    position: relative;
}

section h2::after {
    content: '';
    display: block;
    width: 100px;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
    margin: 1rem auto 0;
}

.projects-heading {
    font-size: 2.5rem;
    margin: 0 auto 1.75rem;
    text-align: center;
    color: var(--primary-color);
    position: relative;
    width: fit-content;
}

.projects-heading::after {
    content: '';
    display: block;
    width: 100px;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
    margin: 1rem auto 0;
}

/* Reduce vertical gap so Competencies sits directly under About */
section#about { padding-bottom: 2rem; }
section#competencies { padding-top: 2rem; margin-top: 0; }

/* About Section */
.about {
    display: grid;
    width: 100%;
    position: relative;
    overflow: visible;
    grid-template-columns: 0.6fr 1.2fr;
    gap: 2.5rem;
    align-items: center;
    padding: 2rem;
}

.about::before {
    content: '';
    position: absolute;
    inset: 0;
    left: -3rem;
    right: -3rem;
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.14), rgba(124, 58, 237, 0.12));
    border: 1px solid rgba(0, 212, 255, 0.15);
    border-radius: 24px;
    box-shadow: 0 35px 70px rgba(0, 0, 0, 0.18);
    z-index: -1;
}

#about {
    padding-top: 1rem;
}

/* Center brief About block on homepage when present */
.about.container .about-intro {
    max-width: 800px;
    margin: 0 auto;
    text-align: left;
    padding: 0 0 1rem;
}

.about.container .about-intro {
    grid-column: 1 / -1;
    justify-self: center;
}

.about-content {
    max-width: 100%;
}

.about.container .about-intro h2 {
    text-align: left;
    margin-bottom: 0.5rem;
}

/* Typed welcome line for About page */
.typed-wrap {
    font-size: 1.15rem;
    color: var(--primary-color);
    text-align: left;
    margin-bottom: 0.5rem;
    min-height: 1.4rem;
    font-weight: 700;
}

.typing-cursor {
    display: inline-block;
    margin-left: 0.25rem;
    color: var(--primary-color);
    opacity: 1;
    transition: opacity 0.25s ease;
}

@keyframes blinkCursor {
    0% { opacity: 1; }
    50% { opacity: 0; }
    100% { opacity: 1; }
}

.typing-cursor.blink {
    animation: blinkCursor 1s step-start infinite;
}

.about-content h3 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: var(--primary-color);
}

.about-content p {
    line-height: 1.8;
    margin-bottom: 1.5rem;
    color: var(--text-lighter);
}

.skills-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}

@media (max-width: 1000px) {
    .skills-list {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .skills-list {
        grid-template-columns: 1fr;
    }
}

.skill-item {
    background: rgba(0, 212, 255, 0.08);
    padding: 1.2rem;
    border-left: 4px solid var(--primary-color);
    border-radius: 8px;
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 212, 255, 0.15);
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

/* Flow-up animation for Core Competencies cards */
.detailed-competencies .skill-item {
    opacity: 0;
    transform: translateY(18px);
}

#competencies.in-view .detailed-competencies .skill-item {
    animation: coreFlowUp 0.65s ease forwards;
}

#competencies.in-view .detailed-competencies .skill-item:nth-child(2) { animation-delay: 0.06s; }
#competencies.in-view .detailed-competencies .skill-item:nth-child(3) { animation-delay: 0.12s; }
#competencies.in-view .detailed-competencies .skill-item:nth-child(4) { animation-delay: 0.18s; }
#competencies.in-view .detailed-competencies .skill-item:nth-child(5) { animation-delay: 0.24s; }
#competencies.in-view .detailed-competencies .skill-item:nth-child(6) { animation-delay: 0.30s; }
#competencies.in-view .detailed-competencies .skill-item:nth-child(7) { animation-delay: 0.36s; }
#competencies.in-view .detailed-competencies .skill-item:nth-child(8) { animation-delay: 0.42s; }
#competencies.in-view .detailed-competencies .skill-item:nth-child(9) { animation-delay: 0.48s; }
#competencies.in-view .detailed-competencies .skill-item:nth-child(10) { animation-delay: 0.54s; }

@keyframes coreFlowUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes aboutImageFlowUp {
    from {
        opacity: 0;
        transform: translateY(22px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.skill-item:hover {
    background: rgba(0, 212, 255, 0.2);
    transform: translateX(10px);
}

@media (prefers-reduced-motion: reduce) {
    .detailed-competencies .skill-item {
        animation: none;
        opacity: 1;
        transform: none;
    }
}

.skill-item.active {
    background: rgba(0, 212, 255, 0.15);
}

.skill-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.skill-item strong {
    color: var(--primary-color);
}

.skill-toggle {
    color: var(--primary-color);
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.skill-item.active .skill-toggle {
    transform: rotate(180deg);
}

.skill-description {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease, margin-top 0.3s ease, opacity 0.3s ease;
    opacity: 0;
    color: var(--text-lighter);
    line-height: 1.6;
    font-size: 0.95rem;
}

.skill-item.active .skill-description {
    max-height: 300px;
    margin-top: 1rem;
    opacity: 1;
}

.about-image {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    margin-top: -2rem;
}

.about-image img {
    width: 100%;
    max-width: 350px;
    height: 400px;
    margin: 0;
    border-radius: 15px;
    border: 2px solid var(--primary-color);
    box-shadow: 0 0 40px rgba(0, 212, 255, 0.3);
    transition: all 0.3s ease;
    object-fit: cover;
}

.about-image img:hover {
    box-shadow: 0 0 60px rgba(0, 212, 255, 0.6);
    transform: scale(1.05);
}

.about-cv-button {
    margin-top: 0.5rem;
    align-self: center;
    display: inline-flex;
    justify-content: center;
}

.contact-block {
    margin-top: 0;
    background: rgba(11,11,43,0.6);
    padding: 1rem 1.25rem;
    border-radius: 10px;
    border: 1px solid rgba(0,212,255,0.08);
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.contact-item {
    display: flex;
    gap: 0.75rem;
    align-items: center;
}

.contact-label {
    color: var(--primary-color);
    font-weight: 800;
    letter-spacing: 0.5px;
}

.contact-value {
    color: var(--text-light);
    font-weight: 600;
}

.about-contact-block {
    grid-column: 1 / -1;
    justify-self: center;
    width: min(100%, 900px);
    margin-top: 0.5rem;
}

.image-placeholder {
    display: none;
}

/* Experience Section */
.experience-item {
    background: var(--card-bg);
    border: 1px solid rgba(0, 212, 255, 0.15);
    padding: 1.75rem;
    margin-bottom: 1.75rem;
    border-radius: 12px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.experience-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.experience-item:hover {
    border-color: var(--primary-color);
    box-shadow: 0 0 30px rgba(0, 212, 255, 0.2);
}

.experience-item:hover::before {
    opacity: 1;
}

/* Work experience scroll entrance animation */
.timeline-item {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

#work-experience.in-view .timeline-item {
    opacity: 1;
    transform: translateY(0);
}

#work-experience.in-view .timeline-item:nth-child(1) {
    transition-delay: 0.1s;
}

#work-experience.in-view .timeline-item:nth-child(2) {
    transition-delay: 0.2s;
}

.experience-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 0.75rem;
}

.experience-title {
    font-size: 1.2rem;
    color: var(--primary-color);
    font-weight: bold;
}

.experience-date {
        color: var(--secondary-color);
        font-size: 0.9rem;
}

/* Stats Section */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    text-align: center;
}

.stat-item {
    background: var(--card-bg);
    padding: 2.5rem;
    border-radius: 12px;
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 212, 255, 0.15);
}

.stat-item:hover {
    background: rgba(0, 212, 255, 0.2);
    transform: scale(1.05);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.stat-label {
    color: var(--text-lighter);
    font-size: 1.1rem;
}

.counter {
    opacity: 0;
    transform: translateY(10px);
    transition: opacity 0.45s ease, transform 0.45s ease;
}

#stats.in-view .counter,
#hire-cta.in-view .counter {
    opacity: 1;
    transform: translateY(0);
}

.hire-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 1rem;
    margin-top: 1.5rem;
}

.hire-stat {
    text-align: left;
}

.hire-stat-number {
    font-size: 2rem;
    font-weight: 800;
    color: var(--bg-dark);
}

/* Contact Section */
.contact-content {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.contact-content p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
    color: var(--text-lighter);
}

.social-links {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.social-links a {
    color: var(--text-light);
    font-size: 1.6rem;
    background: rgba(255,255,255,0.02);
    padding: 0.6rem;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.social-links a:hover {
    color: var(--primary-color);
    transform: translateY(-3px);
}

/* Contact form */
.contact-form {
    display: grid;
    gap: 1.5rem;
    margin: 2rem 0;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 0.5rem;
    color: var(--primary-color);
    font-weight: bold;
}

.form-group input,
.form-group textarea {
    padding: 1rem;
    border: 1px solid rgba(0, 212, 255, 0.2);
    background: rgba(0, 212, 255, 0.05);
    color: var(--text-light);
    border-radius: 5px;
    font-family: inherit;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 15px rgba(0, 212, 255, 0.3);
}

.form-group textarea {
    resize: vertical;
    min-height: 150px;
}

/* Professional Skills (skill bars) */
.professional-section {
    background: rgba(11,11,43,0.95);
    padding: 3rem 2rem;
    
        margin: 2rem 0;
        /* make the block wider and align it to the right edge */
        width: 100%;
        max-width: none;
        margin: 2rem 0 2rem auto;
}
.professional-section h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 2rem;
}
.professional-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.75rem 3rem;
    max-width: 1100px;
    margin: 0 auto;
}
    .professional-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.75rem 3rem;
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0;
    }
.skill-row {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.skill-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--text-lighter);
        font-weight: 400;
    letter-spacing: 0.4px;
}
    .skill-track {
        height: 6px;
        background: rgba(255,255,255,0.05);
        border-radius: 6px;
        position: relative;
        overflow: visible;
        opacity: 0;
        transform: translateY(5px);
    }
.skill-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    border-radius: 8px;
    position: relative;
    transition: width 0.8s ease-in-out;
    transform-origin: left center;
    transform: scaleX(0);
}

#professional-skills.in-view .skill-track {
    animation: skillTrackReveal 0.55s ease forwards;
}

#professional-skills.in-view .skill-fill {
    animation: skillFillGrow 1s cubic-bezier(0.2, 0.75, 0.25, 1) forwards;
}
.skill-fill::after {
    content: '';
    position: absolute;
    top: 50%;
    right: 0;
    transform: translate(50%, -50%);
        width: 8px;
        height: 8px;
        background: var(--primary-color);
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(0,212,255,0.35);
}
.skill-percent {
    color: var(--text-light);
        font-weight: 400;
}

/* Stagger professional bars for flow-up effect */
#professional-skills.in-view .professional-grid .skill-row:nth-child(1) .skill-track,
#professional-skills.in-view .professional-grid .skill-row:nth-child(1) .skill-fill { animation-delay: 0.05s; }
#professional-skills.in-view .professional-grid .skill-row:nth-child(2) .skill-track,
#professional-skills.in-view .professional-grid .skill-row:nth-child(2) .skill-fill { animation-delay: 0.14s; }
#professional-skills.in-view .professional-grid .skill-row:nth-child(3) .skill-track,
#professional-skills.in-view .professional-grid .skill-row:nth-child(3) .skill-fill { animation-delay: 0.23s; }
#professional-skills.in-view .professional-grid .skill-row:nth-child(4) .skill-track,
#professional-skills.in-view .professional-grid .skill-row:nth-child(4) .skill-fill { animation-delay: 0.32s; }
#professional-skills.in-view .professional-grid .skill-row:nth-child(5) .skill-track,
#professional-skills.in-view .professional-grid .skill-row:nth-child(5) .skill-fill { animation-delay: 0.41s; }
#professional-skills.in-view .professional-grid .skill-row:nth-child(6) .skill-track,
#professional-skills.in-view .professional-grid .skill-row:nth-child(6) .skill-fill { animation-delay: 0.50s; }

@keyframes skillTrackReveal {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes skillFillGrow {
    to {
        transform: scaleX(1);
    }
}

@media (prefers-reduced-motion: reduce) {
    .skill-track,
    .skill-fill {
        animation: none;
        opacity: 1;
        transform: none;
    }
}

@media (max-width: 900px) {
    .professional-grid {
        grid-template-columns: 1fr;
    }
}

/* Projects Section */
.projects-section {
    background: rgba(10, 12, 30, 0.8);
    border: 1px solid rgba(0, 212, 255, 0.2);
    border-radius: 14px;
    padding: 2.5rem;
    margin-top: 2rem;
    opacity: 0;
    transform: translateY(12px);
}

#projects.in-view {
    animation: projectsFadeIn 0.8s ease both;
}

.projects-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.5rem;
}

.project-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(0, 212, 255, 0.16);
    border-radius: 12px;
    overflow: hidden;
    transform: translateY(18px);
    opacity: 0;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}

#projects.in-view .project-card {
    animation: projectCardIn 0.7s ease forwards;
}

#projects.in-view .projects-row .project-card:nth-child(2) {
    animation-delay: 0.15s;
}

.project-card:hover {
    transform: translateY(-6px);
    border-color: rgba(0, 212, 255, 0.45);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.28), 0 0 20px rgba(0, 212, 255, 0.18);
}

.project-preview {
    height: 320px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(130deg, rgba(0, 212, 255, 0.22), rgba(124, 58, 237, 0.24));
}

.project-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.25s ease;
}

.project-preview i {
    font-size: 2.1rem;
    color: var(--text-light);
    opacity: 0.95;
    transition: transform 0.25s ease;
}

.project-card:hover .project-preview i {
    transform: scale(1.08) rotate(-3deg);
}

.project-card:hover .project-preview img {
    transform: scale(1.04);
}

.project-info {
    padding: 1rem 1.1rem 1.2rem;
}

.project-info h3 {
    margin-bottom: 0.55rem;
    font-size: 0.9rem;
    color: var(--primary-color);
}

.project-info p {
    margin: 0;
    color: var(--text-lighter);
    line-height: 1.5;
    font-size: 0.82rem;
}

.project-info ul li {
    font-size: 0.82rem;
    margin-bottom: 0.45rem;
}

.project-info h4 {
    font-size: 0.95rem;
}

.projects-actions {
    margin-top: 1.4rem;
    text-align: center;
    opacity: 0;
    transform: translateY(12px);
}

#projects.in-view .projects-actions {
    animation: projectsFadeIn 1s ease both;
    animation-delay: 0.2s;
}

@keyframes projectsFadeIn {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes projectCardIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .projects-section,
    .project-card,
    .projects-actions {
        animation: none;
    }

    .project-card,
    .project-card:hover,
    .project-card:hover .project-preview i {
        transform: none;
    }
}

/* Work Experience Section */
.work-experience {
    background: transparent;
    border-radius: 14px;
    padding: 0;
    margin-top: 2rem;
    position: relative;
    overflow: hidden;
}

.work-experience h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 3rem;
}

.experience-shell {
    background: transparent;
    border-radius: 0;
    padding: 3rem 2rem 2.5rem;
}

.experience-timeline {
    position: relative;
    max-width: 1180px;
    margin: 0 auto;
    padding: 1rem 0;
}

.timeline-line {
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 4px;
    transform: translateX(-50%);
    background: linear-gradient(to bottom, var(--primary-color), rgba(0, 212, 255, 0.5));
    box-shadow: 0 0 18px rgba(0, 212, 255, 0.3);
}

.timeline-item {
    position: relative;
    display: grid;
    grid-template-columns: 1fr 120px 1fr;
    align-items: center;
    margin-bottom: 4rem;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-item.left .timeline-content {
    grid-column: 1;
    justify-self: end;
    text-align: right;
}

.timeline-item.right .timeline-content {
    grid-column: 3;
    justify-self: start;
    text-align: left;
}

.timeline-side {
    width: min(100%, 470px);
    opacity: 0;
    transform: translateY(18px);
    animation: experienceRise 0.7s ease forwards;
}

.timeline-side-right {
    grid-column: 3;
    justify-self: start;
    text-align: justify;
    animation-delay: 0.16s;
    font-family: 'Trebuchet MS', 'Segoe UI', sans-serif;
}

.timeline-content {
    width: min(100%, 470px);
    padding: 0.2rem 0.25rem;
    opacity: 0;
    transform: translateY(18px);
    animation: experienceRise 0.7s ease forwards;
    background: transparent;
}

.timeline-item:nth-child(2) .timeline-content { animation-delay: 0.05s; }
.timeline-item:nth-child(3) .timeline-content { animation-delay: 0.18s; }

.timeline-content h3 {
    margin-bottom: 0.5rem;
    color: var(--primary-color);
    font-size: 1.2rem;
    letter-spacing: 0.5px;
}

.timeline-subtitle,
.timeline-duration {
    font-size: 0.82rem;
    color: var(--text-lighter);
    margin-bottom: 0.35rem;
}

.timeline-duration {
    font-weight: 700;
}

.timeline-content p {
    color: var(--text-light);
    line-height: 1.55;
    margin: 0.9rem 0 0;
    font-size: 0.82rem;
    text-align: justify;
}

.timeline-side-right p {
    margin: 0;
}

.timeline-side-right p + p {
    margin-top: 0;
}

.timeline-dot {
    grid-column: 2;
    justify-self: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #22252d;
    border: 4px solid var(--primary-color);
    box-shadow: 0 0 0 6px rgba(0, 212, 255, 0.18);
    position: relative;
}

.timeline-dot::after {
    content: '';
    position: absolute;
    inset: 50% auto auto 50%;
    width: 12px;
    height: 12px;
    transform: translate(-50%, -50%);
    background: var(--primary-color);
    border-radius: 50%;
}

@keyframes experienceRise {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 900px) {
    .timeline-line {
        left: 24px;
        transform: none;
    }

    .timeline-item {
        grid-template-columns: 60px 1fr;
        gap: 1rem;
    }

    .timeline-item.left .timeline-content,
    .timeline-item.right .timeline-content {
        grid-column: 2;
        justify-self: stretch;
        text-align: left;
        width: 100%;
    }

    .timeline-side,
    .timeline-side-right {
        grid-column: 2;
        justify-self: stretch;
        text-align: left;
        width: 100%;
        display: block;
    }

    .timeline-dot {
        grid-column: 1;
    }
}

@media (prefers-reduced-motion: reduce) {
    .timeline-content {
        animation: none;
        opacity: 1;
        transform: none;
    }

    .timeline-side,
    .timeline-side-right {
        animation: none;
        opacity: 1;
        transform: none;
    }
}

@media (max-width: 700px) {
    .projects-section {
        padding: 1.4rem;
    }

    .projects-row {
        grid-template-columns: 1fr;
    }
}

/* Footer */
footer {
    background: rgba(11, 11, 43, 0.95);
    text-align: center;
    padding: 2rem;
    border-top: 1px solid var(--primary-color);
    color: var(--text-lighter);
    position: relative;
    z-index: 2;
}

/* ========================================
   MOBILE RESPONSIVE MEDIA QUERIES
   ======================================== */

/* Tablet & Medium Screens (max-width: 768px) */
@media (max-width: 768px) {
    /* Navigation */
    nav {
        padding: 1rem 1.5rem;
    }

    .logo {
        font-size: 1rem;
        letter-spacing: 1px;
    }

    .mobile-menu-toggle {
        display: block;
    }

    .nav-links {
        display: flex;
        position: fixed;
        top: 0;
        right: 0;
        width: min(82vw, 320px);
        height: 100vh;
        flex-direction: column;
        gap: 1rem;
        padding: 5.5rem 1.5rem 1.5rem;
        background: rgba(11, 11, 43, 0.98);
        backdrop-filter: blur(14px);
        border-left: 1px solid rgba(0, 212, 255, 0.35);
        box-shadow: -18px 0 40px rgba(0, 0, 0, 0.45);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        z-index: 101;
        position: fixed;
    }

    .nav-links.active {
        transform: translateX(0);
    }

    .nav-close-wrap {
        display: block;
    }

    .nav-close-button {
        position: absolute;
        top: 1rem;
        right: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border: 1px solid rgba(0, 212, 255, 0.35);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        color: var(--text-light);
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .nav-close-button:hover {
        color: var(--secondary-color);
        border-color: var(--secondary-color);
        transform: scale(1.05);
    }

    .nav-links li {
        width: 100%;
    }

    .nav-links a {
        display: block;
        width: 100%;
        padding: 0.75rem 0;
    }

    .nav-backdrop {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(3, 6, 18, 0.55);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
        z-index: 100;
    }

    .nav-backdrop.active {
        opacity: 1;
        pointer-events: auto;
    }

    /* Hero Section */
    .hero {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 2rem 2rem;
        margin-top: 70px;
    }

    .hero-content {
        text-align: center;
    }

    .hero-content h1 {
        font-size: 1.6rem;
    }

    .hero-content h2 {
        font-size: 1.3rem;
    }

    .hero-content p {
        font-size: 0.95rem;
    }

    .hero-video {
        height: 300px;
    }

    .cta-buttons {
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* General Sections */
    section {
        padding: 3rem 1.5rem;
    }

    section h2 {
        font-size: 2rem;
    }

    /* About Section */
    .about {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        overflow: hidden;
    }

    .about::before {
        left: 0;
        right: 0;
    }

    .about-image {
        margin-top: 0;
        align-items: center;
        order: 2;
    }

    .about-content {
        text-align: center;
        order: 1;
    }

    .about-contact-block {
        order: 3;
        width: 100%;
    }

    .about-image img {
        max-width: 100%;
        height: 520px;
        opacity: 0;
        transform: translateY(22px);
    }

    .about-image img.about-image-reveal {
        animation: aboutImageFlowUp 0.75s ease 0.15s both;
    }

    .typed-wrap {
        text-align: center;
    }

    .about-cv-button {
        width: fit-content;
        margin: 0.5rem auto 0;
        padding: 0.55rem 0.85rem;
        font-size: 0.85rem;
    }

    .contact-block {
        flex-direction: column;
        gap: 1rem;
    }

    /* Skills Grid */
    .skills-list {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .skill-item {
        padding: 1rem;
    }

    /* Professional Skills */
    .professional-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }

    /* Stats */
    .stats-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .stat-item {
        padding: 1.5rem;
    }

    .stat-number {
        font-size: 2rem;
    }

    .stat-label {
        font-size: 0.95rem;
    }

    /* Projects */
    .projects-section {
        padding: 1.5rem;
    }

    .projects-row {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }

    .project-preview {
        height: 300px;
    }

    .project-info {
        padding: 1rem;
    }

    .project-info h3 {
        font-size: 0.85rem;
    }

    .project-info p {
        font-size: 0.75rem;
    }

    /* Contact Form */
    .contact-form {
        gap: 1rem;
    }

    .form-group input,
    .form-group textarea {
        padding: 0.75rem;
        font-size: 1rem;
    }

    .contact-content {
        padding: 0;
    }

    /* Hire CTA */
    #hire-cta {
        flex-direction: column;
        text-align: center;
    }

    #hire-cta > div {
        flex-direction: column;
        gap: 1rem;
    }

    /* Footer */
    footer {
        padding: 1.5rem 1rem;
        font-size: 0.9rem;
    }
}

/* Mobile Screens (max-width: 600px) */
@media (max-width: 600px) {
    /* Navigation */
    nav {
        padding: 0.75rem 1rem;
    }

    .logo {
        font-size: 0.9rem;
        letter-spacing: 1px;
    }

    .nav-links {
        width: min(86vw, 300px);
        padding: 5rem 1.25rem 1.25rem;
        gap: 0.75rem;
    }

    /* Hero Section */
    .hero {
        padding: 1.5rem 1rem;
        gap: 1.5rem;
        margin-top: 65px;
    }

    .hero-content h1 {
        font-size: 1.3rem;
        margin-bottom: 0.75rem;
    }

    .hero-content h2 {
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
    }

    .hero-content p {
        font-size: 0.85rem;
        margin-bottom: 2rem;
        line-height: 1.5;
    }

    .hero-video {
        height: 250px;
    }

    .cta-buttons {
        flex-direction: column;
        gap: 0.75rem;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        font-size: 0.9rem;
        width: 100%;
    }

    /* General Sections */
    section {
        padding: 2rem 1rem;
    }

    section h2 {
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
    }

    section h2::after {
        width: 80px;
    }

    /* About Section */
    .about-content h3 {
        font-size: 1.3rem;
    }

    .about-content p {
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .typed-wrap {
        font-size: 1rem;
    }

    /* Contact Info */
    .contact-block {
        padding: 0.75rem 1rem;
    }

    .contact-item {
        gap: 0.5rem;
        font-size: 0.85rem;
        flex-wrap: wrap;
    }

    .contact-label {
        font-size: 0.8rem;
    }

    .contact-value {
        font-size: 0.8rem;
    }

    /* Skills */
    .skill-item {
        padding: 0.75rem;
    }

    .skill-item strong {
        font-size: 0.9rem;
    }

    .skill-description {
        font-size: 0.85rem;
    }

    /* Professional Skills */
    .professional-section {
        padding: 2rem 1rem;
    }

    .professional-section h2 {
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }

    .professional-grid {
        gap: 1rem 1.5rem;
    }

    .skill-row {
        gap: 0.35rem;
    }

    .skill-meta {
        font-size: 0.85rem;
    }

    .skill-percent {
        font-size: 0.8rem;
    }

    .skill-track {
        height: 5px;
    }

    /* Stats */
    .stats-container {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .stat-item {
        padding: 1rem;
    }

    .stat-number {
        font-size: 1.75rem;
    }

    .stat-label {
        font-size: 0.85rem;
        line-height: 1.4;
    }

    /* Projects */
    .projects-section {
        padding: 1rem;
        margin-top: 1.5rem;
    }

    .projects-heading {
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .project-card {
        transform: translateY(10px);
    }

    .project-preview {
        height: 250px;
    }

    .project-info {
        padding: 0.75rem;
    }

    .project-info h3 {
        font-size: 0.8rem;
        margin-bottom: 0.35rem;
    }

    .project-info p {
        font-size: 0.7rem;
        margin-bottom: 0.5rem;
    }

    .project-info h4 {
        font-size: 0.8rem;
        margin-top: 0.75rem;
    }

    .project-info ul li {
        font-size: 0.7rem;
        margin-bottom: 0.3rem;
    }

    .btn {
        padding: 0.6rem 1.2rem;
        font-size: 0.85rem;
    }

    /* Work Experience */
    .work-experience {
        padding: 2rem 0;
    }

    .experience-shell {
        padding: 1.5rem 1rem;
    }

    .timeline-content h3 {
        font-size: 1rem;
        margin-bottom: 0.35rem;
    }

    .timeline-subtitle,
    .timeline-duration {
        font-size: 0.75rem;
        margin-bottom: 0.25rem;
    }

    .timeline-content p {
        font-size: 0.75rem;
        margin-top: 0.75rem;
        line-height: 1.5;
        text-align: left;
        text-justify: auto;
        hyphens: none;
        width: 100%;
    }

    .timeline-side-right p {
        margin: 0;
    }

    .timeline-side-right p + p {
        margin-top: 0;
    }

    .timeline-dot {
        width: 30px;
        height: 30px;
        border-width: 3px;
    }

    /* Contact Form */
    .contact-content p {
        font-size: 0.95rem;
    }

    .form-group label {
        font-size: 0.9rem;
        margin-bottom: 0.35rem;
    }

    .form-group input,
    .form-group textarea {
        padding: 0.65rem;
        font-size: 0.9rem;
    }

    .form-group textarea {
        min-height: 120px;
    }

    /* Hire CTA */
    #hire-cta {
        padding: 1.5rem 0.75rem;
    }

    #hire-cta h2 {
        font-size: 1.1rem;
        line-height: 1.3;
    }

    #hire-cta p {
        font-size: 0.8rem;
    }

    #hire-cta > div > div > div:first-child {
        width: 54px;
        height: 54px;
        font-size: 1.35rem;
        border-radius: 14px;
    }

    #hire-cta a[href="#contact"] {
        padding: 0.8rem 1.2rem;
        font-size: 0.85rem;
        border-radius: 10px;
    }

    .hire-stats {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }

    /* Social Links */
    .social-links {
        gap: 0.75rem;
    }

    .social-links a {
        font-size: 1.3rem;
        padding: 0.5rem;
    }

    /* Footer */
    footer {
        padding: 1.25rem 1rem;
        font-size: 0.85rem;
    }

    /* Container */
    .container {
        padding: 1.5rem;
    }
}

/* Small Mobile Screens (max-width: 480px) */
@media (max-width: 480px) {
    /* Navigation */
    nav {
        padding: 0.5rem 0.75rem;
    }

    .logo {
        font-size: 0.85rem;
    }

    .logo i {
        font-size: 1rem;
    }

    .mobile-menu-toggle {
        font-size: 1.25rem;
    }

    .nav-links {
        width: min(88vw, 280px);
        padding: 4.75rem 1rem 1rem;
        gap: 0.65rem;
    }

    /* Hero Section */
    .hero {
        padding: 1rem;
        gap: 1rem;
        margin-top: 60px;
    }

    .hero-content h1 {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    .hero-content h2 {
        font-size: 0.95rem;
        margin-bottom: 1rem;
    }

    .hero-content p {
        font-size: 0.8rem;
        margin-bottom: 1.5rem;
    }

    .hero-video {
        height: 200px;
    }

    .btn {
        padding: 0.6rem 1rem;
        font-size: 0.8rem;
    }

    /* General Sections */
    section {
        padding: 1.5rem 0.75rem;
    }

    section h2 {
        font-size: 1.3rem;
        margin-bottom: 1.25rem;
    }

    section h2::after {
        width: 60px;
        height: 2px;
    }

    /* About */
    .about-image img {
        width: 100%;
        max-width: 100%;
        height: 350px;
        opacity: 0;
        transform: translateY(22px);
    }

    .about-image img.about-image-reveal {
        animation: aboutImageFlowUp 0.75s ease 0.15s both;
    }

    .about-content h3 {
        font-size: 1.1rem;
    }

    .about-content p {
        font-size: 0.85rem;
    }

    .typed-wrap {
        font-size: 0.9rem;
        text-align: center;
    }

    .about-cv-button {
        margin: 0.5rem auto 0;
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
        width: 150px;
    }

    /* Contact Info */
    .contact-block {
        padding: 0.65rem 0.75rem;
    }

    .contact-item {
        gap: 0.4rem;
        font-size: 0.75rem;
    }

    /* Skills */
    .skill-item {
        padding: 0.65rem;
    }

    .skill-header {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 0.35rem;
    }

    .skill-item strong {
        font-size: 0.8rem;
        line-height: 1.2;
    }

    .skill-toggle {
        align-self: auto;
        flex-shrink: 0;
    }

    /* Professional Skills */
    .professional-section h2 {
        font-size: 1.3rem;
    }

    .skill-meta {
        font-size: 0.8rem;
        flex-direction: column;
        gap: 0.25rem;
    }

    .skill-percent {
        font-size: 0.75rem;
    }

    .skill-track {
        height: 4px;
    }

    /* Stats */
    .stat-number {
        font-size: 1.5rem;
    }

    .stat-label {
        font-size: 0.8rem;
        line-height: 1.3;
    }

    /* Projects */
    .projects-section {
        padding: 0.75rem;
        margin-top: 1rem;
    }

    .projects-heading {
        font-size: 1.3rem;
    }

    .projects-row + p {
        font-size: 0.8rem;
    }

    .project-preview {
        height: 220px;
    }

    .project-info h3 {
        font-size: 0.75rem;
    }

    .project-info p {
        font-size: 0.65rem;
        line-height: 1.4;
    }

    .project-info h4 {
        font-size: 0.75rem;
        margin-top: 0.5rem;
    }

    .project-info ul {
        margin: 0.3rem 0 0.75rem 1rem;
    }

    .project-info ul li {
        font-size: 0.65rem;
        margin-bottom: 0.2rem;
    }

    /* Work Experience */
    .experience-shell {
        padding: 1rem 0.75rem;
    }

    .timeline-content h3 {
        font-size: 0.95rem;
    }

    .timeline-subtitle,
    .timeline-duration {
        font-size: 0.7rem;
    }

    .timeline-content p {
        font-size: 0.7rem;
        text-align: left;
        text-justify: auto;
        hyphens: none;
        width: 100%;
    }

    .timeline-side-right p {
        margin: 0;
    }

    .timeline-side-right p + p {
        margin-top: 0;
    }

    .timeline-line {
        left: 18px;
    }

    .timeline-item {
        grid-template-columns: 50px 1fr;
        gap: 0.75rem;
    }

    .timeline-dot {
        width: 28px;
        height: 28px;
        border-width: 2.5px;
    }

    /* Contact Form */
    .contact-content {
        padding: 0 0.5rem;
    }

    .contact-content p {
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .form-group label {
        font-size: 0.85rem;
    }

    .form-group input,
    .form-group textarea {
        padding: 0.6rem;
        font-size: 0.85rem;
    }

    .form-group textarea {
        min-height: 100px;
    }

    /* Hire CTA */
    #hire-cta {
        padding: 1.25rem 0.6rem;
    }

    #hire-cta h2 {
        font-size: 1rem;
    }

    #hire-cta p {
        font-size: 0.78rem;
    }

    #hire-cta > div > div > div:first-child {
        width: 46px;
        height: 46px;
        font-size: 1.1rem;
        border-radius: 12px;
    }

    #hire-cta a[href="#contact"] {
        padding: 0.7rem 1rem;
        font-size: 0.8rem;
    }

    .hire-stats {
        grid-template-columns: 1fr;
    }

    /* Social Links */
    .social-links {
        gap: 0.5rem;
    }

    .social-links a {
        font-size: 1.2rem;
        padding: 0.4rem;
    }

    /* Footer */
    footer {
        padding: 1rem 0.75rem;
        font-size: 0.8rem;
    }

    /* Container */
    .container {
        padding: 1rem 0.5rem;
    }
}

/* Very Small Mobile Screens (max-width: 375px) */
@media (max-width: 375px) {
    /* Navigation */
    nav {
        padding: 0.5rem;
    }

    .logo {
        font-size: 0.75rem;
        gap: 0.35rem;
    }

    .logo i {
        font-size: 0.9rem;
    }

    /* Hero Section */
    .hero {
        padding: 0.75rem;
        gap: 0.75rem;
        margin-top: 55px;
    }

    .hero-content h1 {
        font-size: 1rem;
        margin-bottom: 0.35rem;
    }

    .hero-content h2 {
        font-size: 0.85rem;
        margin-bottom: 0.75rem;
    }

    .hero-content p {
        font-size: 0.75rem;
        margin-bottom: 1.25rem;
    }

    .hero-video {
        height: 160px;
    }

    .cta-buttons {
        gap: 0.5rem;
    }

    .btn {
        padding: 0.5rem 0.9rem;
        font-size: 0.75rem;
    }

    /* General Sections */
    section {
        padding: 1.25rem 0.5rem;
    }

    section h2 {
        font-size: 1.15rem;
        margin-bottom: 1rem;
    }

    section h2::after {
        width: 50px;
        height: 2px;
        margin: 0.75rem auto 0;
    }

    /* Hire CTA */
    #hire-cta {
        padding: 0.75rem 0.5rem;
    }

    #hire-cta > div {
        gap: 0.5rem;
    }

    #hire-cta > div > div > div:first-child {
        width: 36px;
        height: 36px;
        font-size: 0.85rem;
        border-radius: 9px;
    }

    #hire-cta h2 {
        font-size: 0.84rem;
    }

    #hire-cta p {
        font-size: 0.65rem;
        line-height: 1.3;
    }

    #hire-cta a[href="#contact"] {
        padding: 0.5rem 0.75rem;
        font-size: 0.68rem;
        border-radius: 9px;
    }

    /* About */
    .about-content h3 {
        font-size: 1rem;
    }

    .about-content p {
        font-size: 0.8rem;
        line-height: 1.5;
    }

    .typed-wrap {
        font-size: 0.85rem;
        text-align: center;
    }

    .about-cv-button {
        margin: 0.45rem auto 0;
        padding: 0.45rem 0.65rem;
        font-size: 0.75rem;
    }

    /* About */
    .about-image img {
        width: 100%;
        max-width: 100%;
        height: 260px;
        opacity: 0;
        transform: translateY(22px);
    }

    .about-image img.about-image-reveal {
        animation: aboutImageFlowUp 0.75s ease 0.15s both;
    }

    .contact-block {
        padding: 0.5rem;
    }

    .contact-item {
        font-size: 0.7rem;
        gap: 0.35rem;
    }

    /* Skills */
    .skill-item {
        padding: 0.5rem;
    }

    .skill-item strong {
        font-size: 0.7rem;
        line-height: 1.15;
    }

    .skill-toggle {
        font-size: 1rem;
        flex-shrink: 0;
    }

    .skill-description {
        font-size: 0.8rem;
    }

    /* Professional Skills */
    .professional-section h2 {
        font-size: 1.15rem;
    }

    .skill-meta {
        font-size: 0.75rem;
    }

    .skill-track {
        height: 3px;
    }

    /* Stats */
    .stat-number {
        font-size: 1.3rem;
        margin-bottom: 0.35rem;
    }

    .stat-label {
        font-size: 0.75rem;
        line-height: 1.2;
    }

    /* Projects */
    .projects-section {
        padding: 0.5rem;
        margin-top: 0.75rem;
    }

    .projects-heading {
        font-size: 1.15rem;
    }

    .project-preview {
        height: 200px;
    }

    .project-info {
        padding: 0.5rem;
    }

    .project-info h3 {
        font-size: 0.7rem;
        margin-bottom: 0.25rem;
    }

    .project-info p {
        font-size: 0.62rem;
    }

    .project-info h4 {
        font-size: 0.7rem;
    }

    .project-info ul li {
        font-size: 0.6rem;
    }

    /* Work Experience */
    .timeline-content h3 {
        font-size: 0.9rem;
    }

    .timeline-subtitle,
    .timeline-duration {
        font-size: 0.65rem;
    }

    .timeline-content p {
        font-size: 0.65rem;
        line-height: 1.4;
        text-align: left;
        text-justify: auto;
        hyphens: none;
        width: 100%;
    }

    .timeline-side-right p {
        margin: 0;
    }

    .timeline-side-right p + p {
        margin-top: 0;
    }

    .timeline-dot {
        width: 25px;
        height: 25px;
        border-width: 2px;
    }

    .timeline-line {
        left: 15px;
    }

    /* Contact Form */
    .contact-content p {
        font-size: 0.85rem;
    }

    .form-group label {
        font-size: 0.8rem;
    }

    .form-group input,
    .form-group textarea {
        padding: 0.5rem;
        font-size: 0.8rem;
    }

    .form-group textarea {
        min-height: 90px;
    }

    /* Hire CTA */
    #hire-cta {
        padding: 1.25rem 0.5rem;
        padding: 0.6rem 0.5rem;

    #hire-cta h2 {
        font-size: 1rem;
        gap: 0.35rem;

    #hire-cta p {
        font-size: 0.8rem;
        width: 32px;
        height: 32px;
        font-size: 0.78rem;
        border-radius: 8px;
        padding: 0.75rem 0.5rem;
        font-size: 0.75rem;
    }
        font-size: 0.8rem;
    /* Container */
    .container {
        padding: 0.75rem 0.3rem;
        font-size: 0.6rem;
        line-height: 1.25;

@media (prefers-reduced-motion: reduce) {
    .about-image img {
        padding: 0.45rem 0.65rem;
        font-size: 0.62rem;
        border-radius: 8px;
    }

    .about-image img.about-image-reveal {
        animation: none;
    }
}

/* truncated for brevity */
        </style>
        <div class="stars"></div>
    <div class="shooting-star"></div>
    <div class="shooting-star"></div>
    <div class="shooting-star"></div>
    <div class="shooting-star"></div>
    <div class="shooting-star"></div>

    <!-- Navigation -->
    <nav>
        <a href="index.php" class="logo">
            <i class="fas fa-crown"></i> Dappar Web Solution
        </a>
        <ul class="nav-links" id="mobile-navigation">
            <li class="nav-close-wrap">
                <button class="nav-close-button" type="button" aria-label="Close navigation menu">
                    <i class="fas fa-times"></i>
                </button>
            </li>
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#competencies">Expertise</a></li>
            <li><a href="#professional-skills">Skills</a></li>
            <!--<li><a href="#achievements">Achievements</a></li>-->
            <li><a href="#contact">Contact</a></li>
        </ul>
        <button class="mobile-menu-toggle" aria-controls="mobile-navigation" aria-expanded="false" type="button">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
    <div class="nav-backdrop" aria-hidden="true"></div>
