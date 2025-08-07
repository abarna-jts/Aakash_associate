<?php include './assets/layout/header.php'; ?>

<style>
    /* Documents Section Styles */
    .documents-section {
        margin: 60px 0;
        padding: 30px;
        background: #f9f9f9;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .documents-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 20px;
    }

    .document-item {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
    }

    .document-item:hover {
        transform: translateY(-3px);
    }

    /* .document-icon {
        margin-right: 15px;
        color: #4a6bff;
        font-size: 18px;
    } */

    .document-icon {
        font-size: 25px;
        background: linear-gradient(45deg, #170efd, #bc14ec);
        margin-right: 10px;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Documents Grid Styles */
    .documents-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .document-card {
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .document-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .document-number {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 40px;
        font-weight: bold;
        color: rgba(74, 107, 255, 0.1);
    }

    .document-title {
        font-size: 16px;
        color: #333;
        margin-top: 15px;
    }
</style>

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

        <!-- Documents Required Section -->
        <div class="documents-section fade-in">
            <h2 class="section-title">Documents Required for MSME Registration</h2>
            <div class="documents-list">
                <div class="document-item">
                    <i class="fas fa-file-alt document-icon"></i>
                    <span>Identity Proof of Applicant (Aadhaar Card)</span>
                </div>
                <div class="document-item">
                    <i class="fas fa-file-alt document-icon"></i>
                    <span>PAN Card of the Business/Applicant</span>
                </div>
                <div class="document-item">
                    <i class="fas fa-file-alt document-icon"></i>
                    <span>Business Address Proof</span>
                </div>
                <div class="document-item">
                    <i class="fas fa-file-alt document-icon"></i>
                    <span>Bank Account Details</span>
                </div>
                <div class="document-item">
                    <i class="fas fa-file-alt document-icon"></i>
                    <span>Business Classification Details</span>
                </div>
                <div class="document-item">
                    <i class="fas fa-file-alt document-icon"></i>
                    <span>Investment Details in Plant & Machinery/Equipment</span>
                </div>
            </div>
        </div>

        <div class="benefits-section fade-in services_benefit visible mb-0">
            <h2 class="section-title">Documents Required for Shop & Establishment Registration</h2>
            <div class="includes-grid food_license">
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                        <h3>1. Identity Proof of Applicant</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>2. PAN Card of Applicant</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>3. Commercial Address Proof</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>4. Other Business Licenses</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>5. Fee Payment Challans</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>6. Establishment Postal Address</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>7. Employee Count Details</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>8. Business/Employer Name</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>9. Business Category</h3>
                    </div>
                </div>
                <div class="company-type aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="include_heading">
                    <h3>10. Business Commencement Date</h3>
                    </div>
                </div>

            </div>
        </div>

        <!-- Rest of your existing content (Benefits, Steps, Limitations sections) -->
        <!-- <div class="benefits-section fade-in">
            <h2 class="section-title">Benefits of MSME Registration</h2>
            <div class="benefits-grid">
            </div>
        </div>

        <div class="steps-section fade-in">
            <h2 class="section-title">MSME/Udyam Registration Online Process</h2>
            <div class="steps-container">
            </div>
        </div>

        <div class="limitations-section fade-in">
            <h2 class="section-title">Individual Aadhaar Holder Limitations</h2>
            <ul class="limitations-list">
            </ul>
        </div> -->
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