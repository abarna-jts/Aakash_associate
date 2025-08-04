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
        <h1 class="hero-title">TAN Registration</h1>
        <p class="hero-subtitle">Get your Tax Deduction and Collection Account Number (TAN) for TDS/TCS compliance. Essential for businesses deducting tax at source.</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- Overview Section -->
        <div class="overview-section fade-in" id="overview">
            <h2 class="section-title">What is TAN Registration?</h2>
            <p class="section-description">
                TAN stands for Tax Deduction and Collection Account Number. It is a 10-digit alpha-numeric number issued by the Income Tax Department of India to individuals or entities that are required to deduct tax at source (TDS) or collect tax at source (TCS).
            </p>
            <p class="section-description">
                TDS is a system by which the government collects tax from individuals or entities before they actually receive the income. This is done by requiring the payer to deduct a certain percentage of the amount payable to the recipient and remit it to the government. TCS is similar to TDS, but it is used to collect tax on certain specified services.
            </p>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Benefits of having a TAN</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="benefit-title">Tax Compliance</h3>
                    <p class="benefit-description">Ensures that taxes are deducted and collected properly as per government regulations.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3 class="benefit-title">Simplified Filing</h3>
                    <p class="benefit-description">Makes it easier to file TDS and TCS returns with the Income Tax Department.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="benefit-title">Fraud Prevention</h3>
                    <p class="benefit-description">Helps prevent tax fraud and ensures proper documentation of tax deductions.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="benefit-title">Faster Processing</h3>
                    <p class="benefit-description">Speeds up the processing of refunds and tax adjustments.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="benefit-title">Document Generation</h3>
                    <p class="benefit-description">Required for generating TDS/TCS certificates and payment challans.</p>
                </div>
            </div>
        </div>

        <!-- TAN Correction Section -->
        <div class="steps-section fade-in">
            <h2 class="section-title">TAN Correction Process</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Identify Errors</h3>
                    <p class="step-description">Recognize inaccuracies in name, address, PAN or other TAN details.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Submit Form</h3>
                    <p class="step-description">File Form 49B for corrections with NSDL TIN website.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3 class="step-title">Documentation</h3>
                    <p class="step-description">Provide supporting documents for the requested changes.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Verification</h3>
                    <p class="step-description">Wait for verification and approval from Income Tax Department.</p>
                </div>
            </div>
        </div>

        <!-- Important Factors Section -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">Key Facts About TAN Registration</h2>
            <ul class="limitations-list">
                <li class="limitation-item">
                    <strong>Concept:</strong> Unique alphanumeric code mandatory for entities deducting TDS/TCS.
                </li>
                <li class="limitation-item">
                    <strong>Issuing Authority:</strong> NSDL issues TAN on behalf of Income Tax Department (CBDT).
                </li>
                <li class="limitation-item">
                    <strong>Requirement:</strong> Mandatory for businesses/individuals deducting TDS and filing returns.
                </li>
                <li class="limitation-item">
                    <strong>Validity:</strong> Lifetime validity - one-time registration process.
                </li>
                <li class="limitation-item">
                    <strong>Application:</strong> Form 49B must be filed to obtain TAN number.
                </li>
                <li class="limitation-item">
                    <strong>Penalty:</strong> ₹10,000 penalty for non-compliance with TAN requirements.
                </li>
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