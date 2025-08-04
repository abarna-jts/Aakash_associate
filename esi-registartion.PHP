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
        <h1 class="hero-title">ESIC Registration</h1>
        <p class="hero-subtitle">Employee State Insurance (ESI) is a social security scheme that provides comprehensive medical care and financial protection to employees and their families.</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- Overview Section -->
        <div class="overview-section fade-in" id="overview">
            <h2 class="section-title">ESIC Online Registration</h2>
            <p class="section-description">
                Employee State Insurance (ESI) is a social security scheme introduced by the Government of India in 1948. It is compulsory for all private limited companies in India with 10 or more employees and a minimum monthly salary of Rs. 21,000 to register with ESIC, the statutory body that administers the scheme.
            </p>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Benefits of ESIC Registration</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <h3 class="benefit-title">Medical Benefits</h3>
                    <p class="benefit-description">ESI covers the cost of hospitalization, surgery, and other medical expenses for employees and their family members.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-procedures"></i>
                    </div>
                    <h3 class="benefit-title">Old Age Care</h3>
                    <p class="benefit-description">ESI provides financial assistance to employees who are unable to work due to old age or disability.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    <h3 class="benefit-title">Sickness Benefits</h3>
                    <p class="benefit-description">ESI pays a daily allowance to employees who are unable to work due to illness.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <h3 class="benefit-title">Maternity Benefits</h3>
                    <p class="benefit-description">ESI provides financial assistance to pregnant women and new mothers.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="benefit-title">Funeral Expenses</h3>
                    <p class="benefit-description">ESI pays the cost of a funeral for employees who die.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-wheelchair"></i>
                    </div>
                    <h3 class="benefit-title">Disablement Benefits</h3>
                    <p class="benefit-description">ESI provides financial assistance to employees who are disabled due to an accident or illness.</p>
                </div>
            </div>
        </div>

        <!-- Documents Section -->
        <div class="steps-section fade-in">
            <h2 class="section-title">Documents Required for ESIC Registration</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-file-contract"></i></div>
                    <h3 class="step-title">Business Documents</h3>
                    <p class="step-description">Partnership deed or registration certificate, MoA and AoA of the company</p>
                </div>
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-users"></i></div>
                    <h3 class="step-title">Employee Details</h3>
                    <p class="step-description">List of employees, compensation details, and attendance register</p>
                </div>
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-certificate"></i></div>
                    <h3 class="step-title">Registration Certificates</h3>
                    <p class="step-description">Shop and establishment act, factories act registration</p>
                </div>
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-id-card"></i></div>
                    <h3 class="step-title">Identification</h3>
                    <p class="step-description">PAN card of the business entity, list of directors and shareholders</p>
                </div>
            </div>
        </div>

        <!-- Monthly Filing Section -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">ESIC Monthly Filing</h2>
            <p class="section-description">
                ESIC monthly filing is the process of submitting the monthly contributions to the Employees State Insurance Corporation (ESIC) by employers. The filing can be done online or offline through the ESIC portal.
            </p>
            <ul class="limitations-list">
                <li class="limitation-item">The filing deadline is the 15th of the following month (e.g., January contributions by February 15th)</li>
                <li class="limitation-item">Late filings incur penalties as per ESIC regulations</li>
                <li class="limitation-item">Timely filing ensures employees remain eligible for all ESIC benefits</li>
                <li class="limitation-item">Online filing requires registration on the ESIC portal with valid credentials</li>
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