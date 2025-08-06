<?php include './assets/layout/header.php' ?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="assets/css/services.css" rel="stylesheet">

<!-- <section class="page-title">
    <div class="page-title_bg-image" style="background-image:url(assets/images/background/3.jpg)"></div>
    <div class="page-title_shape-one" style="background-image:url(assets/images/background/page-title-1.png)"></div>
    <div class="page-title_shape-two" style="background-image:url(assets/images/background/page-title-2.png)"></div>
    <div class="auto-container">
        <h1>One Person Company Registration</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="index.php">Home</a></li>
            <li>OPC Registration</li>
        </ul>
    </div>
</section> -->

<section class="page-title">
    <!-- <div class="page-title_big-title">About Us</div> -->
    <div class="page-title_bg-image" style="background-image:url(assets/images/background/3.jpg)"></div>
    <div class="page-title_shape-one" style="background-image:url(assets/images/background/page-title-1.png)"></div>
    <div class="page-title_shape-two" style="background-image:url(assets/images/background/page-title-2.png)"></div>
    <div class="auto-container">
        <h1>One Person Company Registration</h1>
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
                <a href="#includes" class="nav-link">
                    Includes
                </a>
            </div>
            <div class="nav-item">
                <a href="#benefits" class="nav-link">
                    Benefits
                </a>
            </div>
            <div class="nav-item">
                <a href="#concerns" class="nav-link">
                    Registration Concerns
                </a>
            </div>
            <div class="nav-item">
                <a href="#documents" class="nav-link">
                    Required Documents
                </a>
            </div>
            <div class="nav-item">
                <a href="#registration-steps" class="nav-link">
                    Registration Steps
                </a>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Overview Section -->
            <section id="overview" class="section fade-in-up">
                <h2>One Person Business</h2>
                <p>OPC registration is the process of registering a one-person company (OPC) with the Ministry of Corporate Affairs (MCA) in India. An OPC is a private limited company that can be formed by a single individual. The individual is the sole owner, director, and shareholder of the company.</p>
            </section>
            <style>
                .points .include-item.aos-init.aos-animate {
                    margin-top: 3px;
                }

                .points .include-item {
                    display: flex;
                    align-items: center;
                    gap: 5px;

                }

                .points .include-item i {
                    font-size: 2rem;
                }

                .steps-container .step-item {
                    display: flex;
                    align-items: start;
                    gap: 5px;
                }
                .step-number {
                    font-size: 1.8rem;
                    font-weight: 900;
                    color: #a714ef;
                }
            </style>
            <!-- Includes Section -->
            <section id="includes" class="section fade-in-up">
                <h2>OPC Registration Includes</h2>
                <div class="includes-grid points">
                    <div class="include-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Name approval</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="150">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Digital Signature Certificate (DSC) token for director/promoter</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="200">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Director Identification Number (DIN)</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="250">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Certificate of Incorporation</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="300">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Memorandum and Articles of Association</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="350">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Company e-PAN and TAN</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="400">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>GST Registration</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="450">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Establishment ESI & EPF</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="500">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Bank Account Opening</p>
                    </div>
                </div>
            </section>

            <!-- Benefits Section -->
            <section id="benefits" class="section fade-in-up">
                <h2>Benefits of OPC Registration Online</h2>
                <div class="benefits-grid">
                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="benefit-icon">
                            <i class="fas fa-thumbs-up"></i>
                        </div>
                        <h3>Ease of formation</h3>
                        <p>OPCs are relatively easy to form and require less paperwork than other types of companies.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="200">
                        <div class="benefit-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Limited liability</h3>
                        <p>The individual owner of an OPC is only liable for the debts of the company up to the amount of their investment.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="300">
                        <div class="benefit-icon">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <h3>Tax benefits</h3>
                        <p>OPCs can avail of certain tax benefits that are not available to other types of companies.</p>
                    </div>

                    <div class="benefit-item" data-aos="fade-up" data-aos-delay="400">
                        <div class="benefit-icon">
                            <i class="fas fa-random"></i>
                        </div>
                        <h3>Flexibility</h3>
                        <p>OPCs have more flexibility than other types of companies in terms of their management and operations.</p>
                    </div>
                </div>
            </section>

            <!-- Concerns Section -->
            <!-- <section id="concerns" class="section fade-in-up">
                <h2>OPC Registration Concerns</h2>
                <ul class="concerns-list">
                    <li data-aos="fade-right" data-aos-delay="100">Only Indian citizens and non-resident Indians residing in India at least 120 days in the preceding financial year can be a member or nominee of an OPC.</li>
                    <li data-aos="fade-right" data-aos-delay="200">Foreign individuals cannot set up an OPC.</li>
                    <li data-aos="fade-right" data-aos-delay="300">An authorized capital of INR 1 lakh is required, but there is no mandatory requirement for paid-up capital.</li>
                    <li data-aos="fade-right" data-aos-delay="400">The owner has full responsibility and cannot raise funds by inducting promoters into the business.</li>
                </ul>
            </section> -->
            <section id="concerns" class="section fade-in-up">
                <h2>OPC Registration Concerns</h2>
                <div class="includes-grid">
                    <div class="include-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Only Indian citizens and non-resident Indians residing in India at least 120 days in the preceding financial year can be a member or nominee of an OPC.</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="150">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>Foreign individuals cannot set up an OPC.</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="200">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>An authorized capital of INR 1 lakh is required, but there is no mandatory requirement for paid-up capital.</p>
                    </div>

                    <div class="include-item" data-aos="fade-up" data-aos-delay="250">
                        <div class="include-icon">
                            <img src="assets/images/icons/list_icon.png" alt="">
                        </div>
                        <p>The owner has full responsibility and cannot raise funds by inducting promoters into the business.</p>
                    </div>
                </div>

            <!-- Documents Section -->
            <section id="documents" class="section fade-in-up">
                <div class="documents-section">
                    <h2>Documents Required for OPC Company Registration:</h2>
                    <ol class="documents-list">
                        <li data-aos="fade-right" data-aos-delay="50">PAN and Aadhaar copies of the director/shareholder/nominee</li>
                        <li data-aos="fade-right" data-aos-delay="100">Passport-size photo</li>
                        <li data-aos="fade-right" data-aos-delay="150">ID proof: voter ID/passport/Aadhaar card/driving license</li>
                        <li data-aos="fade-right" data-aos-delay="200">Address proof: electricity bill/telephone bill/phone bill/gas bill/bank statement (within 2 months)</li>
                        <li data-aos="fade-right" data-aos-delay="250">Contact number and email ID</li>
                        <li data-aos="fade-right" data-aos-delay="300">Office address Google location</li>
                        <li data-aos="fade-right" data-aos-delay="350">Registered office address proof: electricity bill/telephone bill/phone bill/gas bill (latest one within 2 months)</li>
                        <li data-aos="fade-right" data-aos-delay="400">DIN and DSC (if any)</li>
                    </ol>
                </div>
            </section>

            <!-- Registration Steps Section -->
            <section id="registration-steps" class="section fade-in-up">
                <h2>OPC Registration Online Process</h2>
                <div class="steps-container">
                    <div class="step-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="step-content">
                            <h3>1. Choosing a OPC company name</h3>
                            <p>The OPC company name should be unique and already not to be registered with the MCA.</p>
                        </div>
                    </div>

                    <div class="step-item" data-aos="fade-up" data-aos-delay="150">
                        <!-- <div class="step-number">2</div> -->
                        <div class="step-content">
                            <h3>2. Spice Part A</h3>
                            <p>Check the name availability & Apply for name reservation and get name approval</p>
                        </div>
                    </div>

                    <div class="step-item" data-aos="fade-up" data-aos-delay="200">
                        <!-- <div class="step-number">3</div> -->
                        <div class="step-content">
                            <h3>3. Spice Part B</h3>
                            <p>Preparation of Form No. INC-32 which includes capital structure of the company, Registration of permanent address of the company. Form filling for obtaining DIN (Director Identification Number), Application for PAN and TAN</p>
                            <p>Draft document DIR-2 (Consent of Directors), NOC from Owner and Form No. INC-3 – Nominee Consent Form. Form No. INC-9 Declaration by Subscribers and First Directors for OPC company formation</p>
                            <p>Preparation of Form No. INC-35 includes application for GSTIN, EPFO & ESIC Profession tax Registration, Opening of bank account and Shops and Establishment Registration</p>
                            <p>Filing of Form No. INC-35 - E-AOA (e-Articles of Association) & Form No. INC-33 e-MOA (e-Memorandum of Association)</p>
                        </div>
                    </div>

                    <div class="step-item" data-aos="fade-up" data-aos-delay="250">
                        <!-- <div class="step-number">4</div> -->
                        <div class="step-content">
                            <h3>4. Filing & Approval</h3>
                            <p>Filing the necessary incorporation forms with the MCA portal. Once the one person company registration process is complete, the OPC company will be issued a certificate of incorporation by the MCA. This certificate is proof that the OPC company is legally registered in India.</p>
                        </div>
                    </div>

                    <div class="step-item" data-aos="fade-up" data-aos-delay="300">
                        <!-- <div class="step-number">5</div> -->
                        <div class="step-content">
                            <h3>5. Start your OPC here!</h3>
                            <p>Create a business user for the first director and subscriber/nominee and associate the DSC in the MCA portal. Do you need of assistance to incorporate OPC connect with our team to go ahead!</p>
                            <p>If you are an individual entrepreneur who is looking to start a business, OPC registration may be a good option for you. OPCs offer several advantages that can make it easier for you to start and grow your business.</p>
                        </div>
                    </div>
                </div>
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

        // Initial calls
        updateActiveSection();
        updateProgressBar();
    });
</script>
<?php include './assets/layout/footer.php' ?>