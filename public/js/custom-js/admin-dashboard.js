

document.addEventListener("DOMContentLoaded", function() {
    const toggle = document.getElementById("themeToggle");
    if (toggle) {
        toggle.addEventListener("click", function() {
            const currentTheme = document.documentElement.getAttribute("data-theme");
            const newTheme = currentTheme === "dark" ? "light" : "dark";
            document.documentElement.setAttribute("data-theme", newTheme);

            // Change icon
            const icon = toggle.querySelector("i");
            if (icon) {
                icon.className = newTheme === "dark" ? "bi bi-brightness-high" : "bi bi-moon";
            }
        });
    }
});














function showSection(sectionId, event) {
            if (event) {
                event.preventDefault();
            }

            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });

            // Remove active class from all nav links
            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.classList.remove('active');
            });

            // Show selected section
            const targetSection = document.getElementById(sectionId);
            if (targetSection) {
                targetSection.classList.add('active');
            }

            // Add active class to clicked link
            if (event && event.target) {
                event.target.closest('.nav-link').classList.add('active');
            }

            // Close sidebar on mobile after navigation
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                sidebar.classList.add('show');
                backdrop.classList.add('show');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            }
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
            document.body.style.overflow = ''; // Restore scrolling
        }

        // Close sidebar when clicking on nav links (for mobile)
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        // Close sidebar on window resize if desktop size
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // Initialize dashboard on page load
        document.addEventListener('DOMContentLoaded', function() {
            showSection('dashboard');
        });

        function showUpdateForm() {
            document.getElementById('update-profile-form').style.display = 'block';
        }

        function hideUpdateForm() {
            document.getElementById('update-profile-form').style.display = 'none';
        }















