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
        <h1 class="hero-title">MSME & GST Registration Services</h1>
        <p class="hero-subtitle">Get your Udyam Registration Certificate and GST Registration online in simple steps. Unlock government benefits, tax advantages, and business credibility.</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- MSME Overview Section -->
        <div class="overview-section fade-in" id="overview">
            <h2 class="section-title">MSME Registration Online</h2>
            <p class="section-description">
                To register for Udyam, businesses need to provide some basic information about their company, such as their name, address, contact details, and the nature of their business. They also need to upload a copy of their PAN card and Aadhaar card. The registration process is completed within a few minutes and businesses are issued a unique Udyam registration number.
            </p>
        </div>

        <!-- GST Overview Section -->
        <div class="overview-section fade-in" id="gst-overview">
            <h2 class="section-title">GST Registration Online</h2>
            <p class="section-description">
                GST registration is mandatory for businesses whose annual turnover exceeds the prescribed threshold limit. Once registered, your business will be assigned a unique 15-digit identification number called GSTIN which is used to track all GST transactions.
            </p>
        </div>

        <!-- MSME Benefits Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Benefits of MSME Registration</h2>
            <div class="benefits-grid">
                <!-- Original MSME benefit cards remain unchanged -->
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3 class="benefit-title">Access to Government Schemes</h3>
                    <p class="benefit-description">Udyam registration is a prerequisite for availing many government schemes and programs for MSMEs.</p>
                </div>
                <!-- Other MSME benefit cards... -->
            </div>
        </div>

        <!-- GST Benefits Section -->
        <div class="benefits-section fade-in">
            <h2 class="section-title">Benefits of GST Registration</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-search-dollar"></i>
                    </div>
                    <h3 class="benefit-title">Input Tax Credit</h3>
                    <p class="benefit-description">Claim credit for taxes paid on purchases to reduce your overall tax liability.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-globe-asia"></i>
                    </div>
                    <h3 class="benefit-title">National Market Access</h3>
                    <p class="benefit-description">Operate seamlessly across state borders without tax barriers.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3 class="benefit-title">Improved Compliance</h3>
                    <p class="benefit-description">Simplified tax structure with unified returns and payments.</p>
                </div>
            </div>
        </div>

        <!-- GST Types Section -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">Types of GST in India</h2>
            <ul class="limitations-list">
                <li class="limitation-item"><strong>CGST:</strong> Central GST levied by central government on intra-state supplies</li>
                <li class="limitation-item"><strong>SGST:</strong> State GST levied by state government on intra-state supplies</li>
                <li class="limitation-item"><strong>IGST:</strong> Integrated GST on inter-state supplies and imports</li>
                <li class="limitation-item"><strong>UTGST:</strong> Union Territory GST for supplies in UTs</li>
            </ul>
        </div>

        <!-- MSME Steps Section (original remains unchanged) -->
        <div class="steps-section fade-in">
            <h2 class="section-title">MSME/Udyam Registration Online Process</h2>
            <!-- Original MSME steps content... -->
        </div>

        <!-- GST Registration Steps -->
        <div class="steps-section fade-in">
            <h2 class="section-title">GST Registration Process</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Application & Login</h3>
                    <p class="step-description">Apply on GSTN portal with required documents and information.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Documents & Verification</h3>
                    <p class="step-description">Verify email/mobile and complete Aadhaar authentication or physical verification.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3 class="step-title">Submission for GST</h3>
                    <p class="step-description">Submit application to receive ARN number.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Approval GSTN</h3>
                    <p class="step-description">Receive GSTIN and begin filing returns.</p>
                </div>
            </div>
        </div>

        <!-- GST Amendment Section -->
        <div class="limitations-section fade-in">
            <h2 class="section-title">GST Amendment Process</h2>
            <ul class="limitations-list">
                <li class="limitation-item">File Form GST REG-14 for any changes to your GST registration</li>
                <li class="limitation-item">Common amendments include business name, address, constitution or turnover changes</li>
                <li class="limitation-item">GST authorities will verify and approve amendments</li>
                <li class="limitation-item">Amended certificate will be generated after approval</li>
            </ul>
        </div>
    </div>
</div>

<script>
    // Original JavaScript remains unchanged
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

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