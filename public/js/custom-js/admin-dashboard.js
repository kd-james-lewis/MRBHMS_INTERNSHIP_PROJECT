

document.addEventListener("DOMContentLoaded", function() {
    const toggleBtn = document.getElementById("themeToggle");
    const icon = toggleBtn.querySelector("i");
    const body = document.body;

    // Load saved theme
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        icon.classList.remove('bi-moon');
        icon.classList.add('bi-sun');
    }

    toggleBtn.addEventListener("click", function() {
        body.classList.toggle('dark-mode');

        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            // Change icon to sun
            icon.classList.remove('bi-moon');
            icon.classList.add('bi-sun');
        } else {
            localStorage.setItem('theme', 'light');
            // Change icon to moon
            icon.classList.remove('bi-sun');
            icon.classList.add('bi-moon');
        }
    });
});

// Toast notification function
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0 position-fixed start-50 translate-middle-x mt-5`;
    toast.style.top = '-3%'; // Center vertically
    toast.style.left = '50%'; // Center horizontally
    toast.style.transform = 'translate(-50%, -50%)';
    toast.style.zIndex = 9999;
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;
    document.body.appendChild(toast);
    const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
    bsToast.show();
    toast.addEventListener('hidden.bs.toast', () => toast.remove());
}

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
    










        




