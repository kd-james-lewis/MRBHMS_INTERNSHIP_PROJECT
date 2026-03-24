<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Patient Dashboard</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">


    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}">

    <link rel="stylesheet" href="{{ asset('css/custom-css/dashboard.css') }}">
    <script src="{{ asset('js/custom-js/dashboard.js') }}"></script>


</head>

<body>




    <div class="d-flex">
        <!-- Sidebar Backdrop for Mobile -->
        <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="p-3">


                <div class="logo-container mb-3 text-center">

                    <img src="{{ asset('images/logo1.png') }}" alt="Logo"
                        style="width: 80px; height: 80px; object-fit: contain; display: block; margin: 0 auto;" />

                    <h5 class="text-white mt-2 mb-0">MRBHMS</h5>
                </div>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" onclick="showSection('dashboard', event)">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('department', event)">
                            <i class="bi bi-hospital me-2"></i>Department
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('book-appointment', event)">
                            <i class="bi bi-calendar-check me-2"></i>Book Appointment
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('settings', event)">
                            <i class="bi bi-gear me-2"></i>Settings
                        </a>
                    </li>
                </ul>
            </div>
        </nav>














        <!-- Main Content -->
        <div class="main-content flex-grow-1">
            <!-- Top Bar -->
            <nav class="top-bar">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <!-- Hamburger Menu Button for Mobile -->
                        <button class="btn btn-outline-primary me-3 d-md-none" id="sidebarToggle"
                            onclick="toggleSidebar()">
                            <i class="bi bi-list"></i>
                        </button>
                        <h5>MRBHMS</h5>
                    </div>
                    <div class="d-flex align-items-center gap-5">

                        <a class="text-danger text-decoration-none fw-bold" href="#" data-bs-toggle="modal"
                            data-bs-target="#logoutModal"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
                        <button class="btn btn-outline-secondary ms-2" id="themeToggle">
                            <i class="bi bi-moon"></i>
                        </button>
                        <div class="d-flex align-items-center gap-2">
                            <div class="text-start">
                                <div class="fw-bold mb-0">{{ session('user')->first_name ?? 'Dr KUITCHOUO' }}</div>
                                <small class="text-muted">{{ session('user')->role ?? 'Admin' }}</small>
                            </div>
                            <img src="{{ session('user')->profile_image ? asset('storage/' . session('user')->profile_image) : asset('images/logo4.png') }}"
                                alt="profile"
                                style="width: 40px; height: 40px; object-fit: cover; border-radius: 100%;">
                        </div>
                    </div>
                </div>
            </nav>






























            <!-- Dashboard Content -->
            <div id="dashboard" class="content-section active">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Your Feedbacks</h2>
                        <small class="text-muted">{{ date('l, F j, Y') }}</small>
                    </div>

                    <!-- Buttons Row -->
                    <div class="mb-4 d-flex gap-2">
                        <a href="{{ route('medical-record-my') }}" class="btn btn-info">
                            <i class="bi bi-file-medical me-2"></i>View My Medical Record
                        </a>
                        <button class="btn btn-primary" onclick="toggleFeedbackForm()">
                            <i class="bi bi-plus-circle me-2"></i>Add a Feedback
                        </button>
                    </div>

                    <!-- Hidden Feedback Form -->
                    <div id="feedback-form" class="card mb-4" style="display: none;">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">Submit Feedback</h5>
                        </div>
                        <div class="card-body">
                            <form id="feedbackForm">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Department</label>
                                    <select class="form-select" name="department_id" required>
                                        <option value="">Select Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Comment</label>
                                    <textarea class="form-control" name="comment" rows="4" placeholder="Enter your feedback..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-success">Submit Feedback</button>
                                <button type="button" class="btn btn-secondary ms-2" onclick="toggleFeedbackForm()">Cancel</button>
                            </form>
                        </div>
                    </div>

                    <!-- Feedback Summary -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card patient-card">
                                <div class="card-header  text-white" style="background-color: var(--primary);">
                                    <h5 class="mb-0"><i class="bi bi-chat-dots me-2"></i>Feedback Summary</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group">
                                        @if($feedbacks->count() > 0)
                                            @foreach($feedbacks as $feedback)
                                                <li class="list-group-item">
                                                    <strong>{{ $feedback->patient->first_name }} {{ $feedback->patient->last_name }}:</strong> "{{ $feedback->comment }}"
                                                    <br><small class="text-muted">{{ $feedback->department->name }} - {{ $feedback->created_at->format('d/m/Y') }}</small>
                                                </li>
                                            @endforeach
                                        @else
                                            <li class="list-group-item text-muted">No feedbacks yet.</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>























            <!-- Department Content -->
            <div id="department" class="content-section">
                                
                <div class="container-fluid">
                    

                    <!-- Departments Grid -->
                    <div class="row">
                        @if(isset($departments) && count($departments) > 0)
                            @foreach($departments as $department)
                                <div class="col-md-4 mb-4">
                                    <div class="card department-card h-100">
                                        <div class="card-header text-dark" style="background-color: var(--primary);">
                                            <h5 class="mb-0">{{ $department->name }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center mb-3">
                                                <div class="col-12">
                                                    <div class="fw-bold fs-5" style="color: var(--secondary);">
                                                        <i class="bi bi-heart-pulse me-2"></i>
                                                        <br><small>{{ $department->doctors_count ?? 0 }} Doctors</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="card-text">{{ $department->description ?? 'No description available.' }}</p>
                                            <div class="d-flex justify-content-between">
                                                <!-- Edit Department Button -->
                                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editDepartmentModal-{{ $department->id }}">Edit</button>
                                                <!-- Delete Department Form -->
                                                <form action="{{ route('admin-departments-delete', $department->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this department?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               
                            @endforeach
                        @else
                            <div class="col-12 text-center text-muted">No departments found.</div>
                        @endif
                    </div>
                </div>
            </div>

















            <div id="book-appointment" class="content-section">
                <div class="container-fluid">
                    <h2><i class="bi bi-calendar-check me-2"></i>Book an Appointment</h2>
                    <div class="alert alert-info">
                        <h4>Appointments Section</h4>
                        <p>This section will contain appointment scheduling, management, and tracking features.</p>
                    </div>
                </div>
            </div>





           


























            <div id="settings" class="content-section">
                <div class="container-fluid">
                    <h2><i class="bi bi-gear me-2"></i>Settings</h2>

                    <!-- Profile Section -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card patient-card">
                                <div class="card-header text-white" style="background-color: var(--primary);">
                                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Profile Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-3 text-center">
                                            <img src="{{ session('user')->profile_image ? asset('storage/' . session('user')->profile_image) : asset('images/logo4.png') }}"
                                                alt="Profile Picture" class="rounded-circle"
                                                style="width: 120px; height: 120px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-6">
                                            <h4>{{ session('user')->first_name ?? 'First Name' }}
                                                {{ session('user')->last_name ?? 'Last Name' }}
                                            </h4>
                                            <p class="text-muted mb-2">{{ ucfirst(session('user')->role ?? 'Role') }}
                                            </p>
                                            <p class="mb-0"><strong>Email:</strong> {{ session('user')->email ??
                                                'email@example.com' }}</p>
                                            <p class="mb-0"><strong>Phone:</strong>
                                                {{ session('user')->phone_number ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <button class="btn" onclick="showUpdateForm()" style="border: none;">
                                                <i class="bi bi-pencil-square me-2"></i>Update Profile
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Update Profile Form (Hidden by default) -->
                    <div id="update-profile-form" class="row" style="display: none;">
                        <div class="col-md-12">
                            <div class="card patient-card">
                                <div class="card-header text-white" style="background-color: var(--primary);">
                                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Update Profile</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('user-profile-update') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">First Name</label>
                                                <input type="text" class="form-control" name="first_name"
                                                    value="{{ session('user')->first_name ?? '' }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Last Name</label>
                                                <input type="text" class="form-control" name="last_name"
                                                    value="{{ session('user')->last_name ?? '' }}" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email"
                                                    value="{{ session('user')->email ?? '' }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" class="form-control" name="phone_number"
                                                    value="{{ session('user')->phone_number ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Profile Picture</label>
                                            <input type="file" class="form-control" name="profile_image"
                                                accept="image/*">
                                            <small class="text-muted">Leave empty to keep current image.</small>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">New Password</label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="Enter new password">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Confirm New Password</label>
                                                <input type="password" class="form-control" name="password_confirmation"
                                                    placeholder="Confirm new password">
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-secondary"
                                                onclick="hideUpdateForm()">Cancel</button>
                                            <button type="submit" class="btn" style="border: none;">Update
                                                Profile</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>






    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Confirm Logout
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Are you sure you want to logout from the Hospital Management System?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <a href="{{ route('logout') }}" class="btn btn-danger"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                        <i class="bi bi-box-arrow-right me-2"></i>Yes, Logout
                    </a>
                </div>
            </div>
        </div>
    </div>





</body>



<!-- special javascript -->
<script>
    function toggleFeedbackForm() {
        const form = document.getElementById('feedback-form');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    document.getElementById('feedbackForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('{{ route("patient-feedback-store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.success, 'success');
                toggleFeedbackForm();
                location.reload(); // Refresh to show new feedback
            } else {
                showToast(data.error || 'Error submitting feedback', 'danger');
            }
        })
        .catch(error => {
            showToast('Error submitting feedback', 'danger');
        });
    });

    window.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            showToast("{{ session('success') }}", 'success');
        @endif
        @if(session('error'))
            showToast("{{ session('error') }}", 'danger');
        @endif
    });

</script>

<!-- Hidden Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="GET" style="display: none;">
    @csrf
</form>

</html>
