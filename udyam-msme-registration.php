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
                    <p class="benefit-description">Udyam registration is a prerequisite for availing many government schemes and programs for MSMEs, such as the Credit Guarantee Scheme, public procurement policy, and additional edge in government tenders.</p>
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
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3 class="benefit-title">Compliance with Regulations</h3>
                    <p class="benefit-description">Udyam registration is a requirement for compliance with certain government regulations, such as the Factories Act and the Shops and Establishments Act.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <h3 class="benefit-title">Tax Benefits</h3>
                    <p class="benefit-description">MSMEs that are registered with the government may be eligible for certain tax benefits, such as a lower rate of income tax.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="benefit-title">Export Promotion</h3>
                    <p class="benefit-description">The government offers a number of export promotion schemes for MSMEs, such as the Market Access Initiative and the Export Credit Guarantee Scheme.</p>
                </div>
            </div>
        </div>

        <!-- Steps Section -->
        <div class="steps-section fade-in">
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
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Approval Certificate</h3>
                    <p class="step-description">Use your Udyam number to generate your Udyam certificate.</p>
                </div>
            </div>
        </div>
        <!-- Limitations Section -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">Individual Aadhaar Holder Limitations</h2>
            <ul class="limitations-list">
                <li class="limitation-item">Only one Udyam certification is allowed per individual Aadhaar holder.</li>
                <li class="limitation-item">Proprietorships with an annual income of less than Rs. 2 lakhs are not required to pay income tax.</li>
                <li class="limitation-item">If you are a business owner in India, we encourage you to register for Udyam. It is a free and easy process that offers a number of benefits to your business.</li>
            </ul>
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