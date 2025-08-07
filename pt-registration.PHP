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
        <h1 class="hero-title">Professional Tax Registration</h1>
        <p class="hero-subtitle">Register for professional tax online quickly and affordably. Ensure compliance with state government regulations for salaried individuals and professionals.</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- Overview Section -->
        <div class="overview-section fade-in" id="overview">
            <h2 class="section-title">Professional Tax Registration Online</h2>
            <p class="section-description">
                Professional tax is a tax levied by state governments in India on individuals who earn a salary and work in non-government or government entities, or who are professionals such as lawyers, doctors, and chartered accountants.
            </p>
        </div>

        <!-- Package Includes Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Our Professional Tax Registration Package Includes</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3 class="benefit-title">Documentation</h3>
                    <p class="benefit-description">Complete handling of all required paperwork and forms.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <h3 class="benefit-title">Government Fees</h3>
                    <p class="benefit-description">Inclusion of all official government charges.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="benefit-title">Tax Consultation</h3>
                    <p class="benefit-description">Expert advice on professional tax matters.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="benefit-title">Certificate & Receipts</h3>
                    <p class="benefit-description">Official registration certificate and payment receipts.</p>
                </div>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Benefits of Professional Tax Registration</h2>
            <div class="benefits-list">
                <div class="benefit-item">
                    <h3 class="benefit-title"><img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">Avoid Penalties</h3>
                    <p class="benefit-description">Prevent late payment penalties that can increase over time.</p>
                </div>
                <div class="benefit-item">
                    <h3 class="benefit-title"><img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;"  alt="">Tax Deductions</h3>
                    <p class="benefit-description">Claim professional tax payments as deductions on your income tax return.</p>
                </div>
                <div class="benefit-item">
                    <h3 class="benefit-title"><img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;"  alt="">Legal Compliance</h3>
                    <p class="benefit-description">Fulfill mandatory requirements in most Indian states for salaried individuals.</p>
                </div>
                <div class="benefit-item">
                    <h3 class="benefit-title"><img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;"  alt="">Easy Process</h3>
                    <p class="benefit-description">Simple registration and payment procedures.</p>
                </div>
            </div>
        </div>

        <!-- Documents Section -->
        <div class="steps-section fade-in">
            <h2 class="section-title">Required Documents</h2>
            <div class="documents-list">
                <div class="document-item">
                    <img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">
                    <span>PAN card of the company/LLP (attested by director)</span>
                </div>
                <div class="document-item">
                    <img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">
                    <span>Company bank details (cancelled cheque & statement)</span>
                </div>
                <div class="document-item">
                    <img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">
                    <span>Partners' consent statement (board resolutions)</span>
                </div>
                <div class="document-item">
                    <img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">
                    <span>Attendance and salary registers</span>
                </div>
                <div class="document-item">
                    <img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">
                    <span>Incorporation certificates (AoA, LLP, MoA copies)</span>
                </div>
                <div class="document-item">
                    <img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">
                    <span>Business place proof with NOC from owner</span>
                </div>
                <div class="document-item">
                    <img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">
                    <span>Directors' photos, ID & address proof</span>
                </div>
                <div class="document-item">
                    <img src="assets/images/icons/list_icon.png" style="width: 30px;height:auto; margin-right:10px;" alt="">
                    <span>Shop and establishment certificate</span>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">Ready for Professional Tax Registration?</h2>
            <p class="cta-description">
                We can help you register for professional tax online quickly, affordably, and within 10 days. Contact us now for professional tax registration in Tamil Nadu at competitive rates.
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