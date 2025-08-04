<?php include './assets/layout/header.php' ?>

<section class="page-title">
    <!-- <div class="page-title_big-title">About Us</div> -->
    <div class="page-title_bg-image" style="background-image:url(assets/images/background/3.jpg)"></div>
    <div class="page-title_shape-one" style="background-image:url(assets/images/background/page-title-1.png)"></div>
    <div class="page-title_shape-two" style="background-image:url(assets/images/background/page-title-2.png)"></div>
    <div class="auto-container">
        <h1>Career</h1>
        <!-- <ul class="bread-crumb clearfix">
            <li><a href="index.php">Home</a></li>
            <li>About Us</li>
        </ul> -->
    </div>
</section>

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
                    Your future with us
                    <div class="sec-title_dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <h2 class="sec-title_heading">Career</h2>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <form id="contactForm">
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

                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <input type="text" name="course" placeholder="Course" required>
                        </div>

                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <input type="text" name="experience" placeholder="Experience" required>
                        </div>

                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                            <input type="text" name="address" placeholder="Communication Address" required>
                        </div>

                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                            <input type="file" name="resume" placeholder="Upload File" required>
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
                    document.getElementById("contactForm").addEventListener("submit", function(e) {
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


        </div>
    </div>
</section>

<?php include './assets/layout/footer.php' ?>