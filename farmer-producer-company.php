<?php include './assets/layout/header.php' ?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="assets/css/services.css" rel="stylesheet">

<section class="page-title">
    <!-- <div class="page-title_big-title">About Us</div> -->
    <div class="page-title_bg-image" style="background-image:url(assets/images/background/3.jpg)"></div>
    <div class="page-title_shape-one" style="background-image:url(assets/images/background/page-title-1.png)"></div>
    <div class="page-title_shape-two" style="background-image:url(assets/images/background/page-title-2.png)"></div>
    <div class="auto-container">
        <h1>Farmer Producer Company</h1>
        <!-- <ul class="bread-crumb clearfix">
            <li><a href="index.php">Home</a></li>
            <li>Company Registration</li>
        </ul> -->
    </div>
</section>

<!-- Progress Indicator -->
<div class="progress-indicator">
    <div class="progress-bar" id="progressBar"></div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="content-wrapper">
        <!-- Enhanced Side Navigation -->
        <nav class="side-nav">
            <div class="nav-item active">
                <a href="#overview" class="nav-link">
                    Overview
                </a>
            </div>
            <div class="nav-item">
                <a href="#objectives" class="nav-link">
                    Objectives
                </a>
            </div>
            <div class="nav-item">
                <a href="#benefits" class="nav-link">
                    Benefits
                </a>
            </div>
            <div class="nav-item">
                <a href="#factors" class="nav-link">
                    Other Factors
                </a>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Overview Section -->
            <section id="overview" class="section fade-in-up">
                <h2>Farmer Producer Company</h2>
                <p>A Farmer Producer Company is a legal entity formed by a group of farmers or primary producers to market their produce collectively and improve their bargaining power. It is a hybrid of a cooperative society and a private limited company, and is registered under the Companies Act, 2013.</p>
                <p>A producer company can be formed by any 10 or farmers or by two or more producer institutions, or by a combination of both. The members of company have equal voting rights, regardless of the number of shares they hold.</p>
            </section>

            <!-- Objectives Section -->
            <section id="objectives" class="section fade-in-up">
                <h2>The main objectives of Producer Company</h2>
                <ul class="objectives-list">
                    <li>
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        Improve the income and livelihood of farmers by aggregating their produce and marketing it collectively.
                    </li>
                    <li> 
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        Provide farmers with access to inputs, credit, and other services.
                    </li>
                    <li> 
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        Promote value addition to agricultural produce.
                    </li>
                    <li> 
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        Improve the bargaining power of farmers in the market.
                    </li>
                </ul>
            </section>

            <!-- Benefits Section -->
            <section id="benefits" class="section fade-in-up">
                <h2>Benefits of Farmer Company</h2>
                <p>Producer companies have been playing an important role in the agricultural sector in India. They have helped farmers to improve their incomes, access to inputs and credit, and market their produce at better prices. These companies have also helped to promote value addition to agricultural produce and improve the bargaining power of farmers in the market.</p>

                <div class="benefits-grid">
                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="benefit-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>Increased bargaining power</h3>
                        <p>By aggregating their produce, farmers can bargain for better prices from buyers.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="200">
                        <div class="benefit-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3>Reduced transaction costs</h3>
                        <p>It can help farmers to reduce the transaction costs involved in marketing their produce, such as transportation and storage costs.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="300">
                        <div class="benefit-icon">
                            <i class="fas fa-tractor"></i>
                        </div>
                        <h3>Access to inputs and credit</h3>
                        <p>It can help farmers to access inputs and credit at better rates.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="400">
                        <div class="benefit-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h3>Value addition</h3>
                        <p>It can help farmers to add value to their produce by processing, packaging, and branding it.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="500">
                        <div class="benefit-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Improved market knowledge</h3>
                        <p>It can help farmers to gain better knowledge of the market, which can help them to make better decisions about their produce.</p>
                    </div>
                </div>
            </section>

            <!-- Factors Section -->
            <section id="factors" class="section fade-in-up">
                <h2>Other factors of Producer Company</h2>
                <p>The government of India has been promoting the formation of producer companies in India. The National Bank for Agriculture and Rural Development (NABARD) has been providing financial assistance and other support to this companies.</p>
                <p>If you are a farmer, you should consider forming a Company with other farmers in your area. This can help you to improve your income and livelihood and make your farming business more profitable.</p>
            </section>
        </div>
    </div>
</div>

<!-- Scripts (Keep the same as original) -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 50
    });

    // Enhanced Navigation
    document.addEventListener("DOMContentLoaded", function() {
        const navItems = document.querySelectorAll(".nav-item");
        const navLinks = document.querySelectorAll(".nav-link");
        const sections = document.querySelectorAll(".section");
        const progressBar = document.getElementById("progressBar");

        // Navigation click handlers
        navLinks.forEach(link => {
            link.addEventListener("click", function(e) {
                e.preventDefault();

                // Remove active class from all nav items
                navItems.forEach(item => item.classList.remove("active"));

                // Add active class to clicked nav item
                this.parentElement.classList.add("active");

                // Smooth scroll to section
                const targetId = this.getAttribute("href").substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    const offsetTop = targetElement.offsetTop - 100;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: "smooth"
                    });
                }
            });
        });

        // Scroll spy functionality
        function updateActiveSection() {
            if (scrollSpyLocked) return; // Skip if locked

            const scrollPos = window.scrollY + 150;

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;
                const sectionId = section.getAttribute("id");

                if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                    navItems.forEach(item => item.classList.remove("active"));

                    const activeLink = document.querySelector(`.nav-link[href="#${sectionId}"]`);
                    if (activeLink) {
                        activeLink.parentElement.classList.add("active");
                    }
                }
            });
        }

        // Progress bar update
        function updateProgressBar() {
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight - windowHeight;
            const scrolled = window.scrollY;
            const progress = (scrolled / documentHeight) * 100;

            progressBar.style.height = Math.min(progress, 100) + "%";
        }

        // Scroll event listener
        window.addEventListener("scroll", function() {
            updateActiveSection();
            updateProgressBar();
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px"
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("fade-in-up");
                }
            });
        }, observerOptions);

        sections.forEach(section => {
            observer.observe(section);
        });

        // Initial calls
        updateActiveSection();
        updateProgressBar();
    });

    // Scroll to top function
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }

    // Add loading animation to sections
    function addLoadingEffect(element) {
        element.classList.add("loading");
        setTimeout(() => {
            element.classList.remove("loading");
        }, 1000);
    }

    // Enhanced hover effects
    document.addEventListener("DOMContentLoaded", function() {
        const interactiveElements = document.querySelectorAll(".benefit-item, .nav-item");

        interactiveElements.forEach(element => {
            element.addEventListener("mouseenter", function() {
                this.style.transform = "translateY(-5px) scale(1.02)";
            });

            element.addEventListener("mouseleave", function() {
                this.style.transform = "translateY(0) scale(1)";
            });
        });
    });

    // Keyboard navigation
    document.addEventListener("keydown", function(e) {
        if (e.key === "ArrowUp" || e.key === "ArrowDown") {
            e.preventDefault();
            const activeNav = document.querySelector(".nav-item.active");
            const navItems = Array.from(document.querySelectorAll(".nav-item"));
            const currentIndex = navItems.indexOf(activeNav);

            let newIndex;
            if (e.key === "ArrowUp") {
                newIndex = currentIndex > 0 ? currentIndex - 1 : navItems.length - 1;
            } else {
                newIndex = currentIndex < navItems.length - 1 ? currentIndex + 1 : 0;
            }

            navItems[newIndex].querySelector(".nav-link").click();
        }
    });
</script>
<?php include './assets/layout/footer.php' ?>