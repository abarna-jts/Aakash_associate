<?php include './assets/layout/header.php'; ?>

<link rel="stylesheet" href="./assets/css/servise-2.css">

<style>
    .profile-info h2 {
        line-height: 28px;
        font-size: 1.4rem;
        color: #1a1a2e;
        margin-bottom: 0.5rem;
    }
</style>

<!-- Hero Banner -->
<div class="hero-banner">
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>
    <div class="hero-content">
        <h1 class="hero-title">CLRA License in Chennai</h1>
        <p class="hero-subtitle">The Indian Legislature has incorporated the Contract labour or Regulation and Abolition act from 1970. The law enables to forbid the employment of labour contract in specific circumstances and to control the working conditions of the labour contract during the profession.</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <div class="container mb-5 pb-5">
            <h2 class="section-title">The Labour Contract License Applicability</h2>
            <div class="row">
                <div class="card profile-card">
                    <div class="profile-background"></div>
                    <div class="profile-content">
                        <div class="profile-avatar">
                            <img src="assets/images/main-slider/icon_1.png" alt="Profile">
                            <!-- <div class="status-ring"></div> -->
                        </div>
                        <div class="profile-info">
                            <h2 class="text-center">Contractor Requirements</h2>
                            <span class="label">Applies to any contractor who employed or employed twenty or more workers on any day of the year of accounting.</span>

                        </div>
                    </div>
                </div>
                <div class="card profile-card">
                    <div class="profile-background"></div>
                    <div class="profile-content">
                        <div class="profile-avatar">
                            <img src="assets/images/main-slider/icon_2.png" alt="Profile">
                            <!-- <div class="status-ring"></div> -->
                        </div>
                        <div class="profile-info">
                            <h2 class="text-center">Establishment Size</h2>
                            <span class="label">Applies to any establishment where more than twenty workmen are employed as contract labour.</span>

                        </div>
                    </div>
                </div>
                <div class="card profile-card">
                    <div class="profile-background"></div>
                    <div class="profile-content">
                        <div class="profile-avatar">
                            <img src="assets/images/main-slider/icon_3.png" alt="Profile">
                            <!-- <div class="status-ring"></div> -->
                        </div>
                        <div class="profile-info">
                            <h2 class="text-center">Exemptions</h2>
                            <span class="label">Does not apply to establishments with intermittent work or those in Special Economic Zones (SEZ).</span>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Applicability Section -->


        <!-- Contractor Definition -->
        <div class="overview-section fade-in">
            <h2 class="section-title">Contractor under Section (2) of the Act</h2>
            <p class="section-description">
                A contractor is a person who takes over the chance to form a provided result for the reason of establishment, when compared to the supply of services or goods of manufacturers to such establishments, through the person or contract labour who offers contract labour for any establishment work and also holds a subcontractor.
            </p>
        </div>

        <!-- Advisory Boards -->
        <div class="steps-section fade-in">
            <h2 class="section-title">Advisory Boards</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-landmark"></i></div>
                    <h3 class="step-title">Central Advisory Board</h3>
                    <p class="step-description">Comprises 11-17 members including Chief Labour Commissioner and representatives from various sectors.</p>
                </div>
                <div class="step-card">
                    <div class="step-number"><i class="fas fa-city"></i></div>
                    <h3 class="step-title">State Advisory Board</h3>
                    <p class="step-description">Comprises 9-11 members including Labour Commissioner and industry representatives.</p>
                </div>
            </div>
        </div>

        <!-- Documents Required -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">Documents Needed for Labour Contract Registration</h2>
            <ul class="limitations-list">
                <li class="limitation-item">Photograph showing company's legal status</li>
                <li class="limitation-item">Challans copy showing security deposit remittances</li>
                <li class="limitation-item">Report copy showing company legal status</li>
                <li class="limitation-item">Insurance policy documents</li>
                <li class="limitation-item">License fee payment receipt</li>
            </ul>
        </div>

        <!-- Registration Process -->
        <div class="overview-section fade-in">
            <h2 class="section-title">Labour Contract Registration Process</h2>
            <p class="section-description">
                Every registration of establishments that proposes to employ various workers as well as contract workers for several works to acquire a registration certificate from the central or state government. The employer should contain the registration application in Form no 1 and also the payment receipt of the specified fee when approaching the registering office.
            </p>
        </div>

        <!-- Certificate Requirements -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">Registration Certificate Requirements</h2>
            <ul class="limitations-list">
                <li class="limitation-item">Maximum number of workers to be contracted</li>
                <li class="limitation-item">Address and name of the establishment</li>
                <li class="limitation-item">Business types</li>
                <li class="limitation-item">Any other relevant particulars</li>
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