// Custom JS for smooth scrolling

        // Select all anchor links starting with "#"
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault(); // Prevent default instant jump
                document.querySelector(this.getAttribute('href'))
                    .scrollIntoView({ behavior: 'smooth' }); // Smoothly scroll to target
            });
        });

