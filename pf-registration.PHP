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
        <h1 class="hero-title">EPFO Registration</h1>
        <p class="hero-subtitle">Employees' Provident Fund Organization (EPFO) is a statutory body administering EPF, EPS and EDLI schemes for employee social security.</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- Overview Section -->
        <div class="overview-section fade-in" id="overview">
            <h2 class="section-title">Employees' Provident Fund Organization (EPFO)</h2>
            <p class="section-description">
                Employees' Provident Fund Organization (EPFO) is a statutory body established under the Employees' Provident Fund and Miscellaneous Provisions Act, 1952. It is responsible for administering the Employees' Provident Fund (EPF), Employees' Pension Scheme (EPS), and Employees' Deposit Linked Insurance (EDLI) schemes.
            </p>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Benefits of PF Registration</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                    <h3 class="benefit-title">Provident Fund</h3>
                    <p class="benefit-description">The EPFO collects 12% of basic salary and dearness allowance from both employee and employer. The amount can be withdrawn after retirement or other eligible events.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-retirement"></i>
                    </div>
                    <h3 class="benefit-title">Pension Scheme</h3>
                    <p class="benefit-description">Provides pension after retirement or in case of death, calculated based on salary and years of service.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <h3 class="benefit-title">Interest Earnings</h3>
                    <p class="benefit-description">EPFO pays government-declared interest rates on provident fund and pension contributions annually.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <h3 class="benefit-title">Medical Benefits</h3>
                    <p class="benefit-description">Covers hospitalization, surgery and other medical expenses for members and their families.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <h3 class="benefit-title">Maternity Benefits</h3>
                    <p class="benefit-description">Provides leave, medical expenses and cash assistance to female employees.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-umbrella"></i>
                    </div>
                    <h3 class="benefit-title">Death Benefits</h3>
                    <p class="benefit-description">Provides lump sum amount and monthly pension to family members of deceased members.</p>
                </div>
            </div>
        </div>

        <!-- Steps Section -->
        <div class="steps-section fade-in">
            <h2 class="section-title">PF Online Filing Procedure</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Employer Registration</h3>
                    <p class="step-description">Mandatory for employers with 20+ employees. Can be completed online or offline.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Monthly Contribution</h3>
                    <p class="step-description">12% of basic salary + DA from both employer and employee. Can be filed online/offline.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3 class="step-title">Exit Claim</h3>
                    <p class="step-description">For employees who retire, resign or are terminated. Can be filed online/offline.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Death Claim</h3>
                    <p class="step-description">Nominee can apply for death claim when employee dies in service. Online/offline filing available.</p>
                </div>
            </div>
        </div>

        <!-- Additional Info Section -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">Why Choose Professional EPFO Services?</h2>
            <ul class="limitations-list">
                <li class="limitation-item">The EPFO is a valuable social security scheme for employees in India.</li>
                <li class="limitation-item">Ensures your company is properly registered and compliant with all EPFO regulations.</li>
                <li class="limitation-item">Professional assistance with timely filing of EPFO returns and claims processing.</li>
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