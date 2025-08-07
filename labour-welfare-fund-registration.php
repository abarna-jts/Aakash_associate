<?php include './assets/layout/header.php'; ?>

<link rel="stylesheet" href="./assets/css/servise-2.css">

<!-- Hero Banner -->
<div class="hero-banner">
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>
    <div class="hero-content">
        <h1 class="hero-title">MSME Registration</h1>
        <p class="hero-subtitle">Get your Udyam Registration Certificate online in just a few simple steps. Unlock government benefits, easier financing, and business credibility.</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- Overview Section -->
        <div class="overview-section fade-in" id="overview">
            <h2 class="section-title">MSME Registration Online</h2>
            <p class="section-description">
                To register for Udyam, businesses need to provide some basic information about their company, such as their name, address, contact details, and the nature of their business. They also need to upload a copy of their PAN card and Aadhaar card. The registration process is completed within a few minutes and businesses are issued a unique Udyam registration number.
            </p>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Benefits of MSME Registration</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3 class="benefit-title">Access to Government Schemes</h3>
                    <p class="benefit-description">Udyam registration is a prerequisite for availing many government schemes and programs for MSMEs.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3 class="benefit-title">Easier Access to Finance</h3>
                    <p class="benefit-description">Banks and financial institutions are more likely to lend to businesses that are registered with Udyam.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="benefit-title">Increased Credibility</h3>
                    <p class="benefit-description">Udyam registration gives businesses a more credible and professional image.</p>
                </div>
            </div>
        </div>

        <div class="overview-section fade-in" id="overview">
            <h2 class="section-title">LWF Registration in Chennai</h2>
            <p class="section-description">
                The Labour Welfare Fund Act is an important social security measure that provides financial assistance to workers and their dependents in times of need. The Act helps to improve the lives of workers and their families and contributes to the overall well-being of society.
            </p>
        </div>

        <div class="benefits-section fade-in services_benefit visible">
            <h2 class="section-title">Labour Welfare Fund (LWF) benefits</h2>
            <div class="includes-grid food_license">
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                        <div class="include-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <h3>Medical benefits</h3>
                    </div>
                    <p>AuLWF provides financial assistance for medical expenses, such as hospitalization, surgery, and medicines.</p>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                        <div class="include-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h3>Education benefits</h3>
                    </div>
                    <p>LWF provides financial assistance for education expenses, such as tuition fees, books, and stationery.</p>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                        <div class="include-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3>Housing benefits</h3>
                    </div>
                    <p>LWF provides financial assistance for housing expenses, such as rent, mortgage payments, and home improvement.</p>
                </div>
            </div>
        </div>


        <!-- Steps Section -->
        <div class="steps-section fade-in mb-0">
            <h2 class="section-title">MSME/Udyam Registration Online Process</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Applicant KYC Details</h3>
                    <p class="step-description">Use your individual Aadhaar number to initiate the process.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Verify PAN & Aadhaar</h3>
                    <p class="step-description">Both of your Aadhaar number is verified, your Income tax PAN number will be validated.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3 class="step-title">File Application</h3>
                    <p class="step-description">Fill out the online application form and submitting the same, you will be assigned an Udyam number.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Fade in animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in').forEach(el => {
        observer.observe(el);
    });
</script>

<?php include './assets/layout/footer.php'; ?>