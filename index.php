  <?php 
  require "config.php";

  if($_POST){
    if(empty($_POST['name']) || empty ($_POST['email']) || empty($_POST['acc']) || empty($_POST['message']) ){
        if(empty($_POST['name'])){
            $nameErr = "Please enter your name";
        };
        
        if(empty($_POST['email'])){
            $emailErr = "Please enter your email";
        };
        if(empty($_POST['acc'])){
            $accErr = "Please enter your acc";
        };
        
        if(empty($_POST['message'])){
            $messageErr = "Please enter your message";
        };
        echo "<script>alert('အကြေင်း အရာတွေ ကို သေချာ ထည့်ပေးပါ ၊၊');window.location.href='index.php';</script>";

    }else{
        $stmt = $pdo->prepare("INSERT INTO message (name,email,acc,message) Values (:name,:email,:acc,:message)");
       $message =  $stmt->execute(
            [
                ':name'=>$_POST['name'],
                ':email'=> $_POST['email'],
                ':acc' => $_POST['acc'],
                ':message' => $_POST['message']
                ]
                );
                if($message){
                    echo "<script>alert('message ပို့ခြင်းအောင်မြင်ပါသည်၊၊ ');window.location.href='index.php';</script>";
                    header("location : index.php");
                    exit();
                    
                    }else{
                echo "<script>alert('message ပို့ခြင်း မအောင်မြင်ပါ တစ်ခုခု လွဲနေပါတယ်၊၊ ပြန်လည် ကြိုးစားကြည့်ပါ ၊၊');</script>";
                
        }
    }
  }
  ?>
  <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Alex Chen - Backend Developer Portfolio</title>
        
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
        
        <!-- AOS Animation Library -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link rel="stylesheet" href="style.css">

    </head>
    <style>
        body {
    
        font-family: 'Courier New', Courier, monospace;
    }

    .typewriter-container {
        display: flex;
        align-items: center;
    }

    #typewriter {
        font-size: 3rem;
        color: #ecf0f1;
        white-space: nowrap; /* Prevents text from wrapping */
        overflow: hidden; /* Hides the text that hasn't been "typed" yet */
        border-right: 3px solid #ecf0f1; /* Creates the initial cursor */
        animation: typing 4s steps(30) 1s 1 normal both, /* Typing animation */
                blink 1s infinite; /* Cursor blinking animation */
    }

    /* The blinking cursor */
    .cursor {
        display: inline-block;
        font-size: 3rem;
        color: #ecf0f1;
        animation: blink 1s infinite;
        /* Hide the default cursor from the h1 after typing is done */
        #typewriter.done + & {
            display: inline-block; /* Ensure it's visible */
        }
    }


    @keyframes typing {
        from { width: 0; }
        to { width: 100%; }
    }

    @keyframes blink {
        50% { opacity: 0; }
    }
        #particle-canvas {
        position: fixed; /* Stays in place when scrolling */
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1; /* Puts it behind all other content */
    }
    </style>
    <body>


        <!-- Loader -->
        <canvas id="particle-canvas"></canvas>
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="navbar">
            <div class="container">
                <a class="navbar-brand" href="#">Htoo Htet Kyaw </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#skills">Skills</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#projects">Projects</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-section" id="home">
            <div class="particles" id="particles">
                <div class="person-container">
                    <img src="ChatGPT Image Jan 7, 2026, 01_32_18 PM.png" alt="">
                    <div class="logo-orbit">
                        <div class="logo head" title="HTML5">
                            <i class="fab fa-html5"></i>
                        </div>
                        <div class="logo body" title="CSS3">
                            <i class="fab fa-css3-alt"></i>
                        </div>
                        <div class="logo left-arm" title="JavaScript">
                            <i class="fab fa-js"></i>
                        </div>
                        <div class="logo right-arm" title="PHP">
                            <i class="fab fa-php"></i>
                        </div>
                        <div class="logo left-leg" title="MySQL">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="logo right-leg" title="Laravel">
                            <i class="fab fa-laravel"></i>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="hero-content">
                <h1  class="shining-text">FULLStACK <br> WEB_DEVELOPER</h1>
                <div class="hero-buttons">
                    <a href="#projects" class="btn-custom btn-primary-custom">View My Work</a>
                    <a href="#contact" class="btn-custom btn-outline-custom">Contact Me</a>
                </div>
            </div>
        </section>
        <script src="script.js"></script>

        <!-- About Section -->
        <section class="about-section" id="about">
            <div class="container">
                <h2 class="section-title" data-aos="fade-up">About Me</h2>
                <div class="row align-items-center">
                    <div class="col-lg-5" data-aos="fade-right">
                        <div class="about-image">
                            <img src="mypro.jpg" alt="Alex Chen">
                        </div>
                    </div>
                    <div class="col-lg-7" data-aos="fade-left">
                        <div class="about-text">
                            <h3 class="mb-4">I am a fullstack web-developer</h3>
                            <p class="mb-4">I begin the learning in 2025 apirl 30  in MCY (MYANMAR CYPER YOUTH) HTML  +  CSS  +  BOOTSTRAP (front end development class)</p>
                            <p class="mb-4">My teacher is SAYER AUNG MYAT MOE(CHIEF TEACH OFFICIER IN MCY).My dream is to built the website with very nice performance , 3d design and  </p>
                            <div class="row mt-4">
                                <div class="col-md-6 mb-3">
                                    <p><i class="fas fa-envelope me-2 text-primary"></i>hthttkyaw@gmail.com</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> Yangon,boc</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p><i class="fas fa-phone me-2 text-primary"></i> 09 753717611</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p><i class="fas fa-graduation-cap me-2 text-primary"></i> B.S. Computer Science</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section class="skills-section" id="skills">
            <div class="container">
                <h2 class="section-title" data-aos="fade-up">My Skills</h2>
                <div class="row">
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="skill-card">
                            <div class="skill-name">
                                <span>HTML/CSS</span>
                                <span>90%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-skill="90"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="skill-card">
                            <div class="skill-name">
                                <span>JavaScript</span>
                                <span>55%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-skill="55"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="skill-card">
                            <div class="skill-name">
                                <span>Bootstrap</span>
                                <span>88%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-skill="88"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="skill-card">
                            <div class="skill-name">
                                <span>PHP</span>
                                <span>75%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-skill="75"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
                        <div class="skill-card">
                            <div class="skill-name">
                                <span>Laravel</span>
                                <span>22%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-skill="22"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="600">
                        <div class="skill-card">
                            <div class="skill-name">
                                <span>MySQL</span>
                                <span>80%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-skill="80"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section class="projects-section" id="projects">
            <div class="container">
                <h2 class="section-title" data-aos="fade-up">My Projects</h2>
                <div class="row">
                    <!-- E-commerce Website -->
                    <div class="col-lg-4 col-md-6" data-aos="flip-left" data-aos-delay="100">
                        <div class="project-card">
                            <div class="project-image">
                                <img src="image.png" alt="E-commerce Website">
                                <div class="project-overlay">
                                    <div class="project-info text-white">
                                        <h4>View Project</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="project-content">
                                <h3 class="project-title">E-commerce Platform</h3>
                                <p class="project-description">A full-featured e-commerce platform with product management, shopping cart, payment integration, and order tracking system.</p>
                                <div class="project-tech">
                                    <span class="tech-badge">PHP</span>
                                    <span class="tech-badge">MySQL</span>
                                    <span class="tech-badge">JavaScript</span>
                                    <span class="tech-badge">Bootstrap</span>
                                </div>
                                <div class="d-flex gap-2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Chat Website -->
                    <div class="col-lg-4 col-md-6" data-aos="flip-left" data-aos-delay="200">
                        <div class="project-card">
                            <div class="project-image">
                                <img src="photo_2026-01-06_07-01-38.jpg" alt="Mobile Chat Website">
                                <div class="project-overlay">
                                    <div class="project-info text-white">
                                        <h4>View Project</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="project-content">
                                <h3 class="project-title">Real-time Chat Application</h3>
                                <p class="project-description">A mobile-responsive chat application with real-time messaging, online status, file sharing, and group chat functionality.</p>
                                <div class="project-tech">
                                    <span class="tech-badge">PHP</span>
                                    <span class="tech-badge">JavaScript</span>
                                    <span class="tech-badge">MySQL</span>
                                    <span class="tech-badge">WebSockets</span>
                                    <span class="tech-badge">Bootstrap</span>
                                </div>
                            
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6" data-aos="flip-left" data-aos-delay="300">
                        <div class="project-card">
                            <div class="project-image">
                                <img src="data.jpg" alt="Data Management System">
                                <div class="project-overlay">
                                    <div class="project-info text-white">
                                        <h4>View Project</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="project-content">
                                <h3 class="project-title">Data Management System</h3>
                                <p class="project-description">A comprehensive data management system with advanced filtering, reporting, analytics, and data visualization capabilities.</p>
                                <div class="project-tech">
                                    <span class="tech-badge">PHP</span>
                                    <span class="tech-badge">Laravel</span>
                                    <span class="tech-badge">MySQL</span>
                                    <span class="tech-badge">Chart.js</span>
                                    <span class="tech-badge">Bootstrap</span>
                                </div>
                                
                            </div>
                        </div>
                    </div>

                    
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact-section" id="contact">
            <div class="container">
                <h2 class="section-title" data-aos="fade-up">ဆက်သွယ်ရန်</h2>
                <form action="index.php" method="post" class="row justify-content-center">
                    <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                        <div class="contact-form">
                            <form id="contactForm">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Your Name</label>
                                            <input name="name" <?php if(!empty($nameErr)){ echo "style = 'border-color : red ;'";} ?>  type="text" class="form-control" id="name" placeholder="Your Name" >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Your Email</label>
                                            <input type="email"  <?php if(!empty($emailErr)){ echo "style = 'border-color : red ;'";} ?>  name="email" class="form-control" id="email" placeholder="youremail@email.com" >
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Socail acc Name</label>
                                    <input type="text" <?php if(!empty($accErr)){ echo "style = 'border-color : red ;'";} ?>  name="acc" class="form-control" id="subject"placeholder ="Enter ur acc name (facebook or telegram or tiktok)" >
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" name="message" id="message" rows="5" <?php if(!empty($messageErr)){ echo "style = 'border-color : red ;'";} ?> placeholder="Tell me about your..." ></textarea>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn-custom btn-primary-custom">Send Message</button>
                                </div>
                            </form>
                            <div class="social-links">
                                <a href="https://www.facebook.com/htoo.htet.kyaw.963758?mibextid=ZbWKwL" class="social-link"><i class="fab fa-facebook"></i></a>
                                <a href="https://tiktok.com/@hthttkyaw2026" class="social-link"><i class="fab fa-tiktok"></i></a>
                                <a href="https://t.me/htoohtetkyaw0212" class="social-link"><i class="fab fa-telegram"></i></a>
                                <a href="https://github.com/htoohtethtet331-cpu" class="social-link"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <div class="container">
                <p>&copy; 2025 Htoo Htet Kyaw. All Rights Reserved.</p>
            </div>
        </footer>

        <!-- Scroll to Top Button -->
        <div class="scroll-top" id="scrollTop">
            <i class="fas fa-arrow-up"></i>
        </div>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            // Initialize AOS
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100
            });

            // Hide loader when page is loaded
        
            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            // 3D effect on hero title
            const heroTitle = document.getElementById('heroTitle');
            document.addEventListener('mousemove', function(e) {
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;
                
                const rotateY = (x - 0.5) * 20;
                const rotateX = (y - 0.5) * -20;
                
                heroTitle.style.transform = `rotateY(${rotateY}deg) rotateX(${rotateX}deg)`;
            });

            // Animate skill bars when they come into view
            const skillBars = document.querySelectorAll('.skill-progress');
            const animateSkillBars = () => {
                skillBars.forEach(bar => {
                    const skill = bar.getAttribute('data-skill');
                    const rect = bar.getBoundingClientRect();
                    
                    if (rect.top < window.innerHeight && rect.bottom > 0) {
                        bar.style.width = `${skill}%`;
                    }
                });
            };

            // Initial check and then on scroll
            animateSkillBars();
            window.addEventListener('scroll', animateSkillBars);

            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 70,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Scroll to top button
            const scrollTopBtn = document.getElementById('scrollTop');
            
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    scrollTopBtn.classList.add('active');
                } else {
                    scrollTopBtn.classList.remove('active');
                }
            });
            
            scrollTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Form submission
        
            // Parallax effect for sections
            window.addEventListener('scroll', function() {
                const scrolled = window.scrollY;
                
                // Apply parallax to different sections
                const sections = document.querySelectorAll('.about-section, .skills-section, .projects-section, .contact-section');
                
                sections.forEach(section => {
                    const speed = 0.5;
                    const yPos = -(scrolled * speed);
                    section.style.backgroundPosition = `center ${yPos}px`;
                });
            });
            document.addEventListener('DOMContentLoaded', () => {

        // --- Configuration ---
        const config = {
            particleCount: 100,      // Number of particles
            particleColor: '#3a86ff', // Color of particles
            lineColor: '#3a86ff',    // Color of connection lines
            particleSize: 2,         // Base size of particles
            lineLength: 150,         // Max distance between particles to draw a line
            mouseRadius: 200,        // Radius of mouse interaction
            speed: 0.5               // Speed of particles
        };

        // --- Canvas Setup ---
        const canvas = document.getElementById('particle-canvas');
        const ctx = canvas.getContext('2d');
        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;

        // --- Mouse Position ---
        let mouse = {
            x: null,
            y: null
        };

        window.addEventListener('mousemove', (event) => {
            mouse.x = event.x;
            mouse.y = event.y;
        });

        window.addEventListener('mouseout', () => {
            mouse.x = null;
            mouse.y = null;
        });

        // --- Particle Class ---
        class Particle {
            constructor() {
                // 3D coordinates
                this.x = Math.random() * width - width / 2;
                this.y = Math.random() * height - height / 2;
                this.z = Math.random() * 1000; // Depth
                
                // Velocity
                this.vx = (Math.random() - 0.5) * config.speed;
                this.vy = (Math.random() - 0.5) * config.speed;
                this.vz = (Math.random() - 0.5) * config.speed;
            }

            update() {
                // Move particle
                this.x += this.vx;
                this.y += this.vy;
                this.z += this.vz;

                // Wrap around edges (for x and y)
                if (this.x > width / 2) this.x = -width / 2;
                if (this.x < -width / 2) this.x = width / 2;
                if (this.y > height / 2) this.y = -height / 2;
                if (this.y < -height / 2) this.y = height / 2;

                // Loop depth
                if (this.z > 1000) this.z = 0;
                if (this.z < 0) this.z = 1000;

                // Mouse interaction
                if (mouse.x != null && mouse.y != null) {
                    const dx = mouse.x - (this.x + width / 2);
                    const dy = mouse.y - (this.y + height / 2);
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    
                    if (distance < config.mouseRadius) {
                        const force = (config.mouseRadius - distance) / config.mouseRadius;
                        const forceX = (dx / distance) * force * 3;
                        const forceY = (dy / distance) * force * 3;
                        this.vx -= forceX;
                        this.vy -= forceY;
                    }
                }
            }

            draw() {
                // 3D to 2D projection
                const perspective = 800;
                const scale = perspective / (perspective + this.z);
                const x2d = this.x * scale + width / 2;
                const y2d = this.y * scale + height / 2;
                const size = config.particleSize * scale;
                const opacity = scale; // Further particles are more transparent

                ctx.save();
                ctx.globalAlpha = opacity;
                ctx.fillStyle = config.particleColor;
                ctx.beginPath();
                ctx.arc(x2d, y2d, size, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }
        }

        // --- Create Particles ---
        const particles = [];
        for (let i = 0; i < config.particleCount; i++) {
            particles.push(new Particle());
        }

        // --- Connect Particles ---
        function connectParticles() {
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const p1 = particles[i];
                    const p2 = particles[j];
                    
                    // Calculate 3D distance
                    const dx = p1.x - p2.x;
                    const dy = p1.y - p2.y;
                    const dz = p1.z - p2.z;
                    const distance = Math.sqrt(dx * dx + dy * dy + dz * dz);

                    if (distance < config.lineLength) {
                        // Project both particles to 2D for drawing the line
                        const perspective = 800;
                        const scale1 = perspective / (perspective + p1.z);
                        const scale2 = perspective / (perspective + p2.z);
                        
                        const x1 = p1.x * scale1 + width / 2;
                        const y1 = p1.y * scale1 + height / 2;
                        const x2 = p2.x * scale2 + width / 2;
                        const y2 = p2.y * scale2 + height / 2;
                        
                        const opacity = (1 - distance / config.lineLength) * 0.5 * scale1; // Fade based on distance and depth

                        ctx.save();
                        ctx.globalAlpha = opacity;
                        ctx.strokeStyle = config.lineColor;
                        ctx.lineWidth = 0.5;
                        ctx.beginPath();
                        ctx.moveTo(x1, y1);
                        ctx.lineTo(x2, y2);
                        ctx.stroke();
                        ctx.restore();
                    }
                }
            }
        }

        // --- Animation Loop ---
        function animate() {
            ctx.clearRect(0, 0, width, height);
            
            // Update and draw particles
            particles.forEach(particle => {
                particle.update();
                particle.draw();
            });

            // Draw connections
            connectParticles();
            
            requestAnimationFrame(animate);
        }

        // --- Handle Window Resize ---
        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        // --- Start Animation ---
        animate();

    });
        </script>
    </body>
    </html>