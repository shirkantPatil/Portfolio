<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shrikant Galdhar | Portfolio Hub</title>
    <link rel="stylesheet" href="style.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        /* 📩 BIG EMAIL STYLES (WHITE FONT) */
        .giant-email {
            display: block;
            font-size: clamp(24px, 4vw, 48px);
            font-weight: 900;
            letter-spacing: -1px;
            color: #ffffff;
            text-decoration: none;
            margin: 20px 0 40px 0;
            transition: opacity 0.3s ease;
        }

        .giant-email:hover {
            opacity: 0.7;
        }

        /* 📨 CONTACT FORM STYLES */
        .contact-form-container {
            max-width: 600px;
            margin: 40px auto 0 auto;
            padding: 20px;
            text-align: left;
            font-family: 'Montserrat', sans-serif;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 8px;
            color: #ffffff;
        }

        .form-control {
            width: 100%;
            padding: 15px;
            font-size: 14px;
            border: 2px solid #ffffff;
            background: transparent;
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-control:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.1);
        }

        textarea.form-control {
            height: 120px;
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #ffffff;
            color: #000000;
            border: 2px solid #ffffff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            background: transparent;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div id="devPortfolio">
        
        <section class="v-slide hero-slide">
            <div class="meta-left">ALL RIGHT RESERVED ©2026</div>
            <div class="meta-right">BASED IN INDIA</div>
            
            <div class="center-content">
                <h1 class="main-title">SHRIKANT<br>GALDHAR</h1>
                <p class="sub-caption">Full Stack Web Developer & Designer</p>
                
                <a href="shree resume.pdf" download="Shrikant_Galdhar_Dev_Resume.pdf" class="resume-btn">
                    DOWNLOAD RESUME <i class="fa-solid fa-arrow-down"></i>
                </a>
            </div>
            <div class="hero-img-box">
                <img src="profile.jpg" alt="Shrikant Galdhar">
            </div>
            <div class="scroll-indicator">SCROLL DOWN ↓</div>
        </section>

        <section class="v-slide about-slide">
            <div class="slide-num">01 / ABOUT</div>
            <div class="dual-layout">
                <div class="text-block">
                    <h2>CRAFTING DIGITAL EXPERIENCES.</h2>
                    <p>I build modern, scalable web applications using Python, Django, JavaScript, and AI APIs. Focused on high-end typography and smooth human interactions.</p>
                </div>
            </div>
        </section>

        <section class="v-slide skillset-slide">
            <div class="slide-num">02 / EXPERTISE</div>
            <div class="skills-layout">
                <div class="skills-title-box">
                    <h2 class="skills-main-title">WHAT<br>I DO</h2>
                </div>
                <div class="skills-info-box">
                    <div class="skill-block">
                        <h3>FRONTEND DEVELOPMENT</h3>
                        <p class="skill-desc">Crafting performant, responsive interfaces with modern frameworks. From SPAs to micro-frontends, I deliver pixel-perfect experiences.</p>
                        <div class="tags-container">
                            <span class="skill-tag">HTML5</span><span class="skill-tag">CSS3</span><span class="skill-tag">JavaScript</span><span class="skill-tag">React.js</span>
                        </div>
                    </div>
                    <div class="skill-block">
                        <h3>BACKEND & SYSTEMS</h3>
                        <p class="skill-desc">Designing robust, secure, and highly scalable server architecture alongside structural logic modeling using enterprise languages.</p>
                        <div class="tags-container">
                            <span class="skill-tag">Python</span><span class="skill-tag">Django</span><span class="skill-tag">Node.js</span><span class="skill-tag">Java</span><span class="skill-tag">C++</span><span class="skill-tag">C#</span>
                        </div>
                    </div>
                    <div class="skill-block">
                        <h3>DATABASES & WORKFLOW</h3>
                        <p class="skill-desc">Relational and non-relational data manipulation, query optimization, and architectural workflows.</p>
                        <div class="tags-container">
                            <span class="skill-tag">MySQL</span><span class="skill-tag">MongoDB</span><span class="skill-tag">Git & GitHub</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="v-slide languages-slide">
            <div class="slide-num">03 / TECH STACK</div>
            <div class="tech-container">
                <h2 class="section-heading">DEVELOPER LANGUAGES & TOOLKIT</h2>
                <div class="tech-grid">
                    <div class="tech-card"><span class="tech-num">01</span><h3>PYTHON</h3><p>Core development & automation scripting</p></div>
                    <div class="tech-card"><span class="tech-num">02</span><h3>JAVA</h3><p>Object-oriented platform architecture</p></div>
                    <div class="tech-card"><span class="tech-num">03</span><h3>C & C++</h3><p>Low-level structural programming</p></div>
                    <div class="tech-card"><span class="tech-num">04</span><h3>C#</h3><p>Component-oriented application structures</p></div>
                    <div class="tech-card"><span class="tech-num">05</span><h3>JAVASCRIPT</h3><p>Dynamic interactivity & fullstack logic</p></div>
                    <div class="tech-card"><span class="tech-num">06</span><h3>PHP</h3><p>Server-side scripting & dynamic web engines</p></div>
                    <div class="tech-card"><span class="tech-num">07</span><h3>HTML5 & CSS3</h3><p>Semantic layouts & smooth typography</p></div>
                    <div class="tech-card"><span class="tech-num">08</span><h3>REACT.JS</h3><p>Component-based declarative UI runtimes</p></div>
                    <div class="tech-card"><span class="tech-num">09</span><h3>NODE.JS</h3><p>Asynchronous event-driven server environments</p></div>
                    <div class="tech-card"><span class="tech-num">10</span><h3>MYSQL</h3><p>Relational data modeling & schema planning</p></div>
                    <div class="tech-card"><span class="tech-num">11</span><h3>MONGODB</h3><p>NoSQL document structures & high-throughput data</p></div>
                    <div class="tech-card"><span class="tech-num">12</span><h3>GIT & GITHUB</h3><p>Version tracking & strategic branching workflows</p></div>
                </div>
            </div>
        </section>

        <section class="v-slide work-slide">
            <div class="slide-num">04 / SELECTED WORK</div>
            <div class="work-container">
                <div class="work-row">
                    <span class="work-index">01</span>
                    <div class="work-title-wrapper"><span class="work-title">Smart Gallery</span><span class="work-tech">DJANGO / PYTHON</span></div>
                    <div class="work-links">
                        <a href="https://github.com/shirkantPatil/Smart-Gallery" target="_blank"><i class="fa-brands fa-github"></i></a>
                        <a href="#" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>
                <div class="work-row">
                    <span class="work-index">02</span>
                    <div class="work-title-wrapper"><span class="work-title">Plant Disease Prediction</span><span class="work-tech">APIs / MYSQL / JS</span></div>
                    <div class="work-links">
                        <a href="https://github.com/shirkantPatil/Plant-Disease-Prediction" target="_blank"><i class="fa-brands fa-github"></i></a>
                        <a href="#" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="v-slide contact-slide">
            <div class="slide-num">05 / CONTACT</div>
            <div class="center-content">
                <h2 class="contact-trigger" style="color: #ffffff;">LET'S BUILD SOMETHING</h2>
                
                <a href="mailto:shrikantgaldhar21@email.com" class="giant-email">SHRIKANTGALDHAR21@GMAIL.COM</a>
                
                <div class="contact-form-container">
                    <form action="submit.php" method="POST">
                        <div class="form-group">
                            <label>Your Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label>Your Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label>Message</label>
                            <textarea name="message" class="form-control" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>

            </div>
            <div class="footer-minimal">
                <a href="https://github.com/shirkantPatil">GITHUB</a>
                <a href="https://www.linkedin.com/in/shrikant-galdhar-8329993b8">LINKEDIN</a>
                <a href="https://www.instagram.com/shirkya___?igsh=MnNzNXU2bHJpNDYx">INSTAGRAM</a>
            </div>
        </section>
    </div>

</body>
</html>
