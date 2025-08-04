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
        <h1 class="hero-title">HR and Payroll Services</h1>
        <p class="hero-subtitle">Comprehensive human resource management and payroll solutions to streamline your workforce operations and ensure compliance.</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- Overview Section -->
        <div class="overview-section fade-in" id="overview">
            <h2 class="section-title">HR and Payroll Services</h2>
            <p class="section-description">
                HR services refer to a broad range of activities related to human resource management including recruiting, onboarding, training, performance management, and compliance. Payroll services encompass calculating and paying employee salaries, tracking time and attendance, and managing deductions.
            </p>
        </div>

        <!-- HR Activities Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Activities of HR Services</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3 class="benefit-title">Recruitment and Selection</h3>
                    <p class="benefit-description">Finding and hiring qualified employees through comprehensive screening and selection processes.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="benefit-title">Onboarding</h3>
                    <p class="benefit-description">Orienting new employees to company culture, policies, and their specific job responsibilities.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="benefit-title">Training and Development</h3>
                    <p class="benefit-description">Providing employees with skills training and professional development opportunities.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="benefit-title">Performance Management</h3>
                    <p class="benefit-description">Setting performance goals and tracking employee progress through regular evaluations.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3 class="benefit-title">Compensation and Benefits</h3>
                    <p class="benefit-description">Designing competitive salary structures and employee benefit packages.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="benefit-title">Employee Relations</h3>
                    <p class="benefit-description">Handling workplace disputes and maintaining positive employee relations.</p>
                </div>
            </div>
        </div>

        <!-- Payroll Activities Section -->
        <div class="steps-section fade-in">
            <h2 class="section-title">Payroll Activities Includes</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-clock"></i></div>
                    <h3 class="step-title">Time Tracking</h3>
                    <p class="step-description">Accurate recording of employee hours worked and attendance management.</p>
                </div>
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-calculator"></i></div>
                    <h3 class="step-title">Salary Calculation</h3>
                    <p class="step-description">Computing wages, overtime, bonuses and other compensation components.</p>
                </div>
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-file-invoice-dollar"></i></div>
                    <h3 class="step-title">Deductions Management</h3>
                    <p class="step-description">Processing tax withholdings, insurance premiums and other deductions.</p>
                </div>
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-money-check-alt"></i></div>
                    <h3 class="step-title">Payment Processing</h3>
                    <p class="step-description">Issuing paychecks or direct deposits to employees on schedule.</p>
                </div>
            </div>
        </div>

        <!-- Compliance Section -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">Compliance and Reporting</h2>
            <ul class="limitations-list">
                <li class="limitation-item"><i class="fas fa-shield-alt"></i> Ensuring workplace health and safety standards are met</li>
                <li class="limitation-item"><i class="fas fa-balance-scale"></i> Maintaining compliance with all labor laws and regulations</li>
                <li class="limitation-item"><i class="fas fa-file-alt"></i> Preparing and submitting required government reports and filings</li>
                <li class="limitation-item"><i class="fas fa-lock"></i> Maintaining confidential employee records securely</li>
            </ul>
        </div>

        <!-- CTA Section -->
        <div class="cta-section fade-in">
            <h2 class="section-title">Connect With Us!</h2>
            <p class="section-description">
                Our comprehensive HR and payroll services help businesses streamline workforce management, ensure compliance, and focus on core operations. Let us handle your human resource needs professionally and efficiently.
            </p>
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