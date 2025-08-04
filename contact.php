<?php include './assets/layout/header.php' ?>


<!-- About Sidebar -->
<div class="about-sidebar">
    <div class="gradient-layer"></div>
    <!-- Close Button -->
    <div class="close-sidebar-widget close-button">
        <span class="fa-solid fa-xmark fa-fw"></span>
    </div>
    <div class="sidebar-inner">
        <div class="upper-box">
            <div class="image">
                <img src="assets/images/resource/about-1.jpg" alt="" />
            </div>
            <div class="content-box">
                <h3>About <span>ITHUB</span></h3>
                <div class="text">Partnering with ITHUB-iT Consulting ensures peace of mind, knowing that your books are accurately updated in real time, and taxes are filed and paid on schedule.</div>
                <ul class="about-sidebar_list">
                    <li>Discover the Project</li>
                    <li>Strategy Development</li>
                    <li>Implementation the solution</li>
                    <li>Monitoring Progress</li>
                </ul>
            </div>
        </div>
        <!-- Social Box -->
        <div class="social-box">
            <a href="https://facebook.com/"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://twitter.com/"><i class="fa-brands fa-twitter"></i></a>
            <a href="https://youtube.com/"><i class="fa-brands fa-youtube"></i></a>
            <a href="https://instagram.com/"><i class="fa-brands fa-instagram"></i></a>
        </div>
    </div>
</div>
<!-- End About Sidebar -->

<!-- Page Title -->
<section class="page-title">
    <!-- <div class="page-title_big-title">About Us</div> -->
    <div class="page-title_bg-image" style="background-image:url(assets/images/background/3.jpg)"></div>
    <div class="page-title_shape-one" style="background-image:url(assets/images/background/page-title-1.png)"></div>
    <div class="page-title_shape-two" style="background-image:url(assets/images/background/page-title-2.png)"></div>
    <div class="auto-container">
        <h1>Contact Us</h1>
        <!-- <ul class="bread-crumb clearfix">
            <li><a href="index.php">Home</a></li>
            <li>About Us</li>
        </ul> -->
    </div>
</section>
<!-- End Page Title -->

<!-- Contact Two -->
<section class="contact-two" id="contact">
    <div class="contact-two_shadow" style="background-image:url(assets/images/background/pattern-28.png)"></div>
    <div class="auto-container">
        <div class="inner-container">
            <!-- Sec Title -->
            <div class="sec-title centered">
                <div class="sec-title_title">
                    <div class="sec-title_dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    Keep In Touch
                    <div class="sec-title_dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <h2 class="sec-title_heading">Get in touch with our <br> lovely team</h2>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <form id="careerForm">
                    <div class="row clearfix">

                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <input type="text" name="username" placeholder="First Name" required>
                        </div>

                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <input type="text" name="lastname" placeholder="Last Name" required>
                        </div>

                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <input type="email" name="email" placeholder="Email address" required>
                        </div>

                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <input type="text" name="number" placeholder="Mobile number" required>
                        </div>

                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                            <textarea class="message" placeholder="Your Information Message"></textarea>
                        </div>

                        <div class="form-group text-center">
                            <!-- Button Box -->
                            <button type="submit" class="theme-btn btn-style-one">
                                <span class="btn-wrap">
                                    <span class="text-one">Submit now</span>
                                    <span class="text-two">Submit now</span>
                                </span>
                            </button>
                        </div>

                    </div>
                </form>

                <!-- SweetAlert CDN -->
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    document.getElementById("careerForm").addEventListener("submit", function(e) {
                        e.preventDefault();

                        const form = e.target;
                        const formData = new FormData(form);

                        // Show loading/progress message
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Please wait while we submit your message.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading(); // Show loading spinner
                            }
                        });

                        fetch("./assets/mails/contactMail.php", {
                                method: "POST",
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                Swal.close(); // Close the processing popup

                                if (data.success) {
                                    Swal.fire("Success!", data.message, "success");
                                    form.reset(); // Reset the form
                                } else {
                                    Swal.fire("Error!", data.message, "error");
                                }
                            })
                            .catch(error => {
                                console.error("Error:", error);
                                Swal.close(); // Close the processing popup
                                Swal.fire("Error!", "Something went wrong.", "error");
                            });
                    });
                </script>


            </div>

            <div class="contact-info_box">
                <div class="row clearfix">
                    <!-- Column -->
                    <div class="column col-lg-4 col-md-12 col-sm-12">
                        
                        <h3>Contact <br> Information</h3>
                        <div class="contact-info_text">ust one step away from
                            <br> connecting
                        </div>
                    </div>
                    <!-- Column -->
                    <div class="column col-lg-8 col-md-12 col-sm-12">
                        <div class="row clearfix">

                            <!-- Info Block -->
                            <div class="contact-info_block col-lg-6 col-md-6 col-sm-12">
                                <div class="contact-info_block-inner">
                                    <div class="contact-info_block-icon">
                                        <i class="fa-classic fa-solid fa-location-dot fa-fw"></i>
                                    </div>
                                    <h4>Location</h4>
                                    <p>4, Shop No: FFS -1, 2nd Floor<br> Menambedu Rd, Periyar Nagar, <br> Mannurpet, Ambattur Industrial Estate, <br> Chennai, Tamil Nadu 600058</p>

                                </div>
                            </div>

                            <!-- Info Block -->
                            <div class="contact-info_block col-lg-6 col-md-6 col-sm-12">
                                <div class="contact-info_block-inner">
                                    <div class="contact-info_block-icon">
                                        <i class="fa-classic fa-solid fa-phone fa-fw"></i>
                                    </div>
                                    <h4>Phone</h4>
                                    <p>+91 77088 18088 | +91 76039 22177<br> aakashassociates2024@gmail.com</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- End Contact Two -->

<!-- Map One -->
<section class="map-one">
    <div class="auto-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5930.110200449948!2d80.16286185390626!3d13.102827900000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a526324fbb504ad%3A0x3082c25b33db7e7c!2sAAKASH%20ASSOCIATES!5e1!3m2!1sen!2sin!4v1751607748211!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>
<!-- End Map One -->

<?php include './assets/layout/footer.php' ?>