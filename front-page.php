<?php get_header(); ?>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <div class="subtitle">Creative Digital Solutions</div>
                <h1 class="typing-text">Transforming Ideas Into Digital Reality</h1>
                <p>We specialize in creating innovative digital experiences that captivate audiences and drive results for businesses of all sizes.</p>
                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary">View Our Work</a>
                    <a href="#contact" class="btn btn-outline">Get In Touch</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://picsum.photos/seed/awario-hero/600/400.jpg" alt="Digital Solutions">
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="skills" id="skills">
    <div class="container">
        <h2 class="section-title">Our Expertise</h2>
        <div class="skills-grid">
            <div class="skill-card">
                <div class="skill-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h3>Web Development</h3>
                <p>Creating responsive, high-performance websites using cutting-edge technologies and best practices.</p>
            </div>
            <div class="skill-card">
                <div class="skill-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Mobile Apps</h3>
                <p>Designing and developing intuitive mobile applications that provide seamless user experiences.</p>
            </div>
            <div class="skill-card">
                <div class="skill-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3>UI/UX Design</h3>
                <p>Crafting beautiful, user-centered interfaces that delight users and drive engagement.</p>
            </div>
            <div class="skill-card">
                <div class="skill-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Digital Marketing</h3>
                <p>Implementing data-driven strategies to increase brand visibility and conversion rates.</p>
            </div>
            <div class="skill-card">
                <div class="skill-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3>Brand Strategy</h3>
                <p>Developing comprehensive brand identities that resonate with target audiences.</p>
            </div>
            <div class="skill-card">
                <div class="skill-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>SEO Optimization</h3>
                <p>Improving search engine rankings to increase organic traffic and online visibility.</p>
            </div>
        </div>
    </div>
</section>

<!-- Experience Section -->
<section class="experience" id="experience">
    <div class="container">
        <h2 class="section-title">Our Journey</h2>
        <div class="timeline" id="timeline">
            <div class="timeline-item">
                <div class="timeline-date">2023 - Present</div>
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h3>Awario Digital</h3>
                    <h4>Creative Director</h4>
                    <p>Leading a team of talented designers and developers to create innovative digital solutions for clients across various industries.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-date">2020 - 2023</div>
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h3>TechStart Inc.</h3>
                    <h4>Senior Web Developer</h4>
                    <p>Developed and maintained multiple high-traffic web applications, improving performance by 40% and user engagement by 25%.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-date">2018 - 2020</div>
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h3>Digital Innovations</h3>
                    <h4>UI/UX Designer</h4>
                    <p>Designed user interfaces for mobile and web applications, focusing on creating intuitive and visually appealing experiences.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-date">2016 - 2018</div>
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h3>Creative Agency</h3>
                    <h4>Junior Developer</h4>
                    <p>Started my journey in digital creation, learning the fundamentals of web development and design principles.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section class="projects" id="projects">
    <div class="container">
        <h2 class="section-title">Our Projects</h2>
        <div class="projects-grid">
            <!-- Row 1 -->
            <div class="project-card" data-project-id="1">
                <div class="project-image">
                    <img src="https://picsum.photos/seed/ecommerce/400/300.jpg" alt="E-Commerce Platform">
                    <div class="project-overlay">
                        <h3>E-Commerce Platform</h3>
                        <p>Modern e-commerce solution with advanced features</p>
                        <div class="project-tags">
                            <span class="tag">React</span>
                            <span class="tag">Node.js</span>
                            <span class="div">MongoDB</span>
                        </div>
                        <button class="view-project-btn" data-project="1">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Row 2 -->
            <div class="project-card" data-project-id="2">
                <div class="project-image">
                    <img src="https://picsum.photos/seed/healthcare/400/300.jpg" alt="Healthcare App">
                    <div class="project-overlay">
                        <h3>Healthcare App</h3>
                        <p>Comprehensive healthcare management system</p>
                        <div class="project-tags">
                            <span class="tag">React Native</span>
                            <span class="tag">Firebase</span>
                            <span class="div">WebRTC</span>
                        </div>
                        <button class="view-project-btn" data-project="2">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
            </div>
            
            <!-- Row 3 -->
            <div class="project-card" data-project-id="3">
                <div class="project-image">
                    <img src="https://picsum.photos/seed/finance/400/300.jpg" alt="Financial Dashboard">
                    <div class="project-overlay">
                        <h3>Financial Dashboard</h3>
                        <p>Real-time data visualization platform</p>
                        <div class="project-tags">
                            <span class="tag">Vue.js</span>
                            <span class="div">D3.js</span>
                            <span class="div">Python</span>
                        </div>
                        <button class="view-project-btn" data-project="3">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
            </div>
            
            <!-- Row 4 -->
            <div class="project-card" data-project-id="4">
                <div class="project-image">
                    <img src="https://picsum.photos/seed/social/400/300.jpg" alt="Social Media Platform">
                    <div class="project-overlay">
                        <h3>Social Media Platform</h3>
                        <p>Community building platform</p>
                        <div class="project-tags">
                            <span class="tag">Next.js</span>
                            <span class="div">GraphQL</span>
                            <span class="div">PostgreSQL</span>
                        </div>
                        <button class="view-project-btn" data-project="4">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
            </div>
            
            <!-- Row 5 -->
            <div class="project-card" data-project-id="5">
                <div class="project-image">
                    <img src="https://picsum.photos/seed/education/400/300.jpg" alt="Education Platform">
                    <div class="project-overlay">
                        <h3>Education Platform</h3>
                        <p>Online learning management system</p>
                        <div class="project-tags">
                            <span class="tag">Angular</span>
                            <span class="div">TypeScript</span>
                            <span class="div">PostgreSQL</span>
                        </div>
                        <button class="view-project-btn" data-project="5">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
            </div>
            
            <!-- Row 6 -->
            <div class="project-card" data-project-id="6">
                <div class="project-image">
                    <img src="https://particles/seed/real-estate/400/300.jpg" alt="Real Estate Platform">
                    <div class="property-overlay">
                        <h3>Real Estate Platform</h3>
                        <p>Property listing and management</p>
                        <div class="project-tags">
                            <span class="tag">Vue.js</span>
                            <span class="div">Node.js</span>
                            <span class="div">MySQL</span>
                        </div>
                        <button class="view-project-btn" data-project="6">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Project Modal -->
<div class="project-modal" id="projectModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Project Title</h2>
            <button class="modal-close" id="modalClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="modal-gallery">
                <div class="gallery-main">
                    <img id="galleryMain" src="" alt="Project Image">
                </div>
                <div class="gallery-controls">
                    <button class="gallery-btn" id="galleryPrev">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                <button class="gallery-btn" id="gallery-nav-prev">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="gallery-btn" id="gallery-next">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <button class="gallery-btn" id="gallery-nav-next">
                    <i class="fas fa-chevron-right"></i>
                </button>
                </div>
                <div class="gallery-nav" id="galleryNav">
                    <!-- Gallery thumbnails will be dynamically added -->
                </div>
            </div>
            <div class="modal-info">
                <h3>Project Overview</h3>
                <p id="modalDescription">Project description will appear here.</p>
                <div class="project-details">
                    <div class="detail-item">
                        <span class="detail-label">Technologies:</span>
                        <div class="modal-tags" id="modalTags">
                            <!-- Tags will be dynamically added -->
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Project URL:</span>
                        <a href="#" id="modalUrl" target="_blank" class="project-link">View Live Project</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<section class="testimonials" id="testimonials">
    <div class="container">
        <h2 class="section-title">What Our Clients Say</h2>
        <div class="testimonials-slider">
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "Working with Awario Digital was an absolute pleasure. They transformed our outdated website into a modern, user-friendly platform that has significantly increased our online engagement and sales."
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="https://picsum.photos/seed/author1/60/60.jpg" alt="Author 1">
                    </div>
                    <div class="author-info">
                        <h4>Sarah Johnson</h4>
                        <p>CEO, TechStart Inc.</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "The team at Awario Digital delivered beyond our expectations. Their attention to detail, creative approach, and technical expertise resulted in a mobile app that our customers love."
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="https://picsum.photos/seed/author2/60/60.jpg" alt="author 2">
                    </div>
                    <div class="author-info">
                        <h4>Michael Chen</h4>
                        <p>Product Manager, HealthPlus</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "Awario Digital helped us establish a strong online presence with a comprehensive digital marketing strategy. Their data-driven approach has yielded impressive results for our business."
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="https://picsum.photos/seed/author3/60/60.jpg" alt="author 3">
                    </div>
                    <div class="author-info">
                        <h4>Emily Rodriguez</h4>
                        <p>Marketing Director, RetailCo</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq" id="faq">
    <div class="container">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    <span>What services does Awario Digital offer?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Awario Digital offers a comprehensive range of digital services including web development, mobile app development, UI/UX design, digital marketing, brand strategy, and SEO optimization. We tailor our solutions to meet the specific needs of each client.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>How long does a typical project take?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Project timelines vary depending on the scope and complexity of the work. A simple website might take 4-6 weeks, while a complex web application could take 3-6 months. We provide detailed timelines during the basic planning phase and keep our clients updated throughout the development process.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>What is your pricing structure?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>We offer flexible pricing models based on project requirements. This includes fixed-price projects for well-defined scopes, hourly rates for ongoing work, and retainer packages for long-term partnerships. Contact us for a personalized quote based on your specific needs.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you provide ongoing support and maintenance?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes, we offer comprehensive support and maintenance packages to ensure your digital assets continue to perform optimally. This includes regular updates, security monitoring, performance optimization, and technical support whenever you need it.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact" id="contact">
    <div class="container">
        <h2 class="section-title">Get In Touch</h2>
        <div class="contact-container">
            <div class="contact-info">
                <h3>Let's Create Something Amazing Together</h3>
                <p>Ready to start your next digital project? We're here to help bring your ideas to life with innovative solutions that drive results.</p>
                <div class="contact-details">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>hello@awariodigital.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+1 (555) 123-4567</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>San Francisco, CA 94102</span>
                    </div>
                </div>
            </div>
            <form class="contact-form" id="contactForm">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</section>

<!-- Toast Notification -->
<div class="toast" id="toast"></div>

<?php get_footer(); ?>