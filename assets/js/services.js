  // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 50
    });

    // Enhanced Navigation
    document.addEventListener("DOMContentLoaded", function() {
        const navItems = document.querySelectorAll(".nav-item");
        const navLinks = document.querySelectorAll(".nav-link");
        const sections = document.querySelectorAll(".section");
        const progressBar = document.getElementById("progressBar");

        // Navigation click handlers
        navLinks.forEach(link => {
            link.addEventListener("click", function(e) {
                e.preventDefault();

                // Remove active class from all nav items
                navItems.forEach(item => item.classList.remove("active"));

                // Add active class to clicked nav item
                this.parentElement.classList.add("active");

                // Smooth scroll to section
                const targetId = this.getAttribute("href").substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    const offsetTop = targetElement.offsetTop - 100;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: "smooth"
                    });
                }
            });
        });

        // Scroll spy functionality
        function updateActiveSection() {
            if (scrollSpyLocked) return; // Skip if locked

            const scrollPos = window.scrollY + 150;

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;
                const sectionId = section.getAttribute("id");

                if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                    navItems.forEach(item => item.classList.remove("active"));

                    const activeLink = document.querySelector(`.nav-link[href="#${sectionId}"]`);
                    if (activeLink) {
                        activeLink.parentElement.classList.add("active");
                    }
                }
            });
        }



        // Progress bar update
        function updateProgressBar() {
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight - windowHeight;
            const scrolled = window.scrollY;
            const progress = (scrolled / documentHeight) * 100;

            progressBar.style.height = Math.min(progress, 100) + "%";
        }

        // Scroll event listener
        window.addEventListener("scroll", function() {
            updateActiveSection();
            updateProgressBar();
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px"
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("fade-in-up");
                }
            });
        }, observerOptions);

        sections.forEach(section => {
            observer.observe(section);
        });

        // Initial calls
        updateActiveSection();
        updateProgressBar();
    });

    // Scroll to top function
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }

    // Add loading animation to sections
    function addLoadingEffect(element) {
        element.classList.add("loading");
        setTimeout(() => {
            element.classList.remove("loading");
        }, 1000);
    }

    // Enhanced hover effects
    document.addEventListener("DOMContentLoaded", function() {
        const interactiveElements = document.querySelectorAll(".company-type, .benefit-item, .nav-item");

        interactiveElements.forEach(element => {
            element.addEventListener("mouseenter", function() {
                this.style.transform = "translateY(-5px) scale(1.02)";
            });

            element.addEventListener("mouseleave", function() {
                this.style.transform = "translateY(0) scale(1)";
            });
        });
    });

    // Keyboard navigation
    document.addEventListener("keydown", function(e) {
        if (e.key === "ArrowUp" || e.key === "ArrowDown") {
            e.preventDefault();
            const activeNav = document.querySelector(".nav-item.active");
            const navItems = Array.from(document.querySelectorAll(".nav-item"));
            const currentIndex = navItems.indexOf(activeNav);

            let newIndex;
            if (e.key === "ArrowUp") {
                newIndex = currentIndex > 0 ? currentIndex - 1 : navItems.length - 1;
            } else {
                newIndex = currentIndex < navItems.length - 1 ? currentIndex + 1 : 0;
            }

            navItems[newIndex].querySelector(".nav-link").click();
        }
    });