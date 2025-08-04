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
        <h1>Company Registration</h1>
        <!-- <ul class="bread-crumb clearfix">
            <li><a href="index.php">Home</a></li>
            <li>Company Registration</li>
        </ul> -->
    </div>
</section>

<!-- <section class="page-title">
    <div class="page-title_big-title">Contact</div>
    <div class="page-title_bg-image" style="background-image:url(assets/images/background/3.jpg)"></div>
    <div class="page-title_shape-one" style="background-image:url(assets/images/background/page-title-1.png)"></div>
    <div class="page-title_shape-two" style="background-image:url(assets/images/background/page-title-2.png)"></div>
    <div class="auto-container">
        <h1>Company Registration</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="index.php">Home</a></li>
            <li>Company Registration</li>
        </ul>
    </div>
</section> -->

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
                <a href="#company-types" class="nav-link">
                    Company Types
                </a>
            </div>
            <div class="nav-item">
                <a href="#benefits" class="nav-link">
                    Benefits
                </a>
            </div>
            <div class="nav-item">
                <a href="#documents" class="nav-link">
                    Required Documents
                </a>
            </div>
            <div class="nav-item">
                <a href="#registration" class="nav-link">
                    Where to Register
                </a>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Overview Section -->
            <section id="overview" class="section fade-in-up">
                <h2>Business Registration Overview</h2>
                <p>When you are starting a new business venture, then it is mandatory for registering the company through a simple process. If you have the relevant documents, then you can easily register your company online at the MCA – Ministry of Corporate Affairs portal.</p>
                <p>Our comprehensive registration service ensures your business is legally compliant and ready to operate in the competitive market.</p>
            </section>

            <!-- Company Types Section -->
            <section id="company-types" class="section fade-in-up">
                <h2>Types of Companies</h2>
                <p>Choose the right business structure for your needs. Each type has its own advantages and requirements.</p>

                <div class="company-types">
                    <div class="company-type" data-aos="fade-up" data-aos-delay="100">
                        <h3>Sole Proprietorship</h3>
                        <p>Sole proprietorship is a business structure in India that is owned and operated by a single individual. The proprietor is responsible for all aspects of the business, including management, financing, and liability.</p>
                    </div>

                    <div class="company-type" data-aos="fade-up" data-aos-delay="200">
                        <h3>One Person Company (OPC)</h3>
                        <p>OPC registration is the process of registering a one-person company with the Ministry of Corporate Affairs (MCA) in India. An OPC is a private limited company that can be formed by a single individual.</p>
                    </div>

                    <div class="company-type" data-aos="fade-up" data-aos-delay="300">
                        <h3>Private Limited Company</h3>
                        <p>Private limited registration is the process of registering a private limited company with the Ministry of Corporate Affairs (MCA) in India. A private limited company is a type of business entity that is owned by a limited number of shareholders.</p>
                    </div>

                    <div class="company-type" data-aos="fade-up" data-aos-delay="400">
                        <h3>Public Limited Company</h3>
                        <p>A public limited company in India is a type of business entity that is considered a separate legal entity from its owners. They are allowed to invite the public to subscribe to their shares or debentures.</p>
                    </div>

                    <div class="company-type" data-aos="fade-up" data-aos-delay="500">
                        <h3>Limited Liability Partnership (LLP)</h3>
                        <p>The Limited Liability Partnership (LLP) Act, 2008 governs the partnership form of business in India. LLP company registration in India is a popular option for businesses that want the benefits of limited liability.</p>
                    </div>
                </div>
            </section>

            <!-- Benefits Section -->
            <section id="benefits" class="section fade-in-up">
                <h2>Benefits of Company Registration</h2>
                <p>Getting by the process of new company registration helps you in more ways than one.</p>

                <div class="benefits-grid">
                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="benefit-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Legal Status</h3>
                        <p>A registered company has a legal status that is separate from its owners. This means that the company's assets are protected from the personal creditors of its owners.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="200">
                        <div class="benefit-icon">
                            <i class="fas fa-umbrella"></i>
                        </div>
                        <h3>Limited Liability</h3>
                        <p>The liability of the owners of a registered company is limited to the amount of their investment in the company. Owners are not personally liable for company debts.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="300">
                        <div class="benefit-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3>Credibility</h3>
                        <p>A registered company is more credible than an unregistered business. This is because it has been through a legal process and has been granted a company registration number.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="400">
                        <div class="benefit-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3>Access to Finance</h3>
                        <p>A registered company is more likely to be able to obtain finance from banks and other lenders. Banks are more likely to lend money to a business that has legal status.</p>
                    </div>
                </div>
            </section>

            <!-- Documents Section -->
            <section id="documents" class="section fade-in-up">
                <div class="documents-section ">
                    <h2>Required Documents</h2>
                    <p>What are the required documents for the online registration of a new company?</p>

                    <ol class="documents-list">
                        <li data-aos="fade-right" data-aos-delay="100">The name of the company</li>
                        <li data-aos="fade-right" data-aos-delay="200">The address of the company's registered office</li>
                        <li data-aos="fade-right" data-aos-delay="300">The names and addresses of the company's directors and shareholders</li>
                        <li data-aos="fade-right" data-aos-delay="400">Certificate of Incorporation (COI), Memorandum and Articles of association (MOA, AOA)</li>
                    </ol>
                </div>
            </section>

            <!-- Registration Section -->
            <section id="registration" class="section fade-in-up">
                <h2>Where to Register Company?</h2>
                <p>Once a company is registered, it is considered a legal entity and is able to conduct business. In India, company registration is done with the Ministry of Corporate Affairs (MCA). The MCA website provides a comprehensive guide to the company registration process, including the required documents and fees.</p>
                <p>Contact our expert team for further assistance in the formation of your new business in India. We provide end-to-end support throughout the registration process.</p>
            </section>
        </div>
    </div>
</div>

<!-- Scripts -->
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
        const interactiveElements = document.querySelectorAll(".company-type, .benefit-item, .nav-item");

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