<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}">

    <link rel="stylesheet" href="{{ asset('css/custom-css/admin-dashboard.css') }}">
    <script src="{{ asset('js/custom-js/admin-dashboard.js') }}"></script>


</head>
<body>
   



 <div class="d-flex">
        <!-- Sidebar Backdrop for Mobile -->
        <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="p-3">


                <div class="logo-container mb-3 text-center">
                   
                        <img src="{{ asset('images/logo1.png') }}" alt="Logo" style="width: 80px; height: 80px; object-fit: contain; display: block; margin: 0 auto;" />
                
                    <h5 class="text-white mt-2 mb-0">MRBHMS</h5>
                </div>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" onclick="showSection('dashboard', event)">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('register-user', event)">
                            <i class="bi bi-person-plus me-2"></i>Register User
                        </a>
                    </li>
                    <li class="nav-item">
                            <a class="nav-link" href="#" onclick="showSection('department', event)">
                                <i class="bi bi-hospital me-2"></i>Department
                            </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('doctors', event)">
                            <i class="bi bi-heart-pulse me-2"></i>Doctors
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('appointments', event)">
                            <i class="bi bi-calendar-check me-2"></i>Appointments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('patients', event)">
                            <i class="bi bi-people me-2"></i>Patients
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
                        <button class="btn btn-outline-primary me-3 d-md-none" id="sidebarToggle" onclick="toggleSidebar()">
                            <i class="bi bi-list"></i>
                        </button>
                       <h5>MRBHMS</h5>
                    </div>
                    <div class="d-flex align-items-center gap-5">

                        <a class="text-danger text-decoration-none fw-bold" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
                        <button class="btn btn-outline-secondary ms-2" id="themeToggle">
                            <i class="bi bi-moon"></i>
                        </button>
                        <div class="d-flex align-items-center gap-2">
                                <div class="text-start">
                                    <div class="fw-bold mb-0">{{ session('user')->first_name ?? 'Dr KUITCHOUO' }}</div>
                                    <small class="text-muted">{{ session('user')->role ?? 'Admin' }}</small>
                                </div>
                                <img src="{{ auth()->user()->profile_image ?? asset('images/logo4.png') }}" alt="profile" style="width: 40px; height: 40px; object-fit: contain; border-radius: 50%;" >
                        </div>
                    </div>
                </div>
            </nav>






























            <!-- Dashboard Content -->
            <div id="dashboard" class="content-section active">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Hospital Overview</h2>
                        <small class="text-muted">{{ date('l, F j, Y') }}</small>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="icon"><i class="bi bi-people"></i></div>
                                        <h3>347</h3>
                                        <p class="mb-0">Total Patients</p>
                                        <small><i class="bi bi-arrow-up"></i> +12.5%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="icon"><i class="bi bi-heart-pulse me-2"></i></div>
                                        <h3>6</h3>
                                        <p class="mb-0">Active Doctors</p>
                                        <small><i class="bi bi-arrow-up"></i> +5.2%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="icon"><i class="bi bi-calendar-check"></i></div>
                                        <h3>23</h3>
                                        <p class="mb-0">Today's Appointments</p>
                                        <small><i class="bi bi-arrow-up"></i> +8.1%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="icon"><i class="bi bi-clipboard-data"></i></div>
                                        <h3>28</h3>
                                        <p class="mb-0">Laboratory Tests Pending</p>
                                        <small><i class="bi bi-arrow-up"></i> +4.2%</small>
                                    </div>
                                </div>
                            </div>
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
                                                                <li class="list-group-item">
                                                                    <strong>Noumsi Brayan:</strong> "The nurses were very kind and helpful."
                                                                    <br><small class="text-muted">Cardiology - 15/03/2026</small>
                                                                </li>
                                                                <li class="list-group-item">
                                                                    <strong>Nzokou Daren:</strong> "The waiting time was short and the doctor explained everything clearly."
                                                                    <br><small class="text-muted">Dental - 13/03/2026</small>
                                                                </li>
                                                                <li class="list-group-item">
                                                                    <strong>Kegne darrile:</strong> "Clean environment and friendly staff."
                                                                    <br><small class="text-muted">Pediatrics - 28/02/2026</small>
                                                                </li>
                                                                <li class="list-group-item">
                                                                    <strong>Kamto othniel:</strong> "I appreciate the quick response during my emergency."
                                                                    <br><small class="text-muted">Emergency - 20/02/2026</small>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                             </div>
                                         </div>

                                    </div>


























            <!-- Register user Content -->
            <div id="register-user" class="content-section">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="bi bi-person-plus me-2"></i>Register New User</h2>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card patient-card">
                                <div class="card-header text-white"  style="background-color: var(--primary);">
                                    <h5 class="mb-0">User Information</h5>
                                </div>
                                <div class="card-body">


                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    @if(session('success'))
                                        <div class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                                


                                    <form action="{{ route('admin-users-create') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">First Name *</label>
                                                <input type="text" class="form-control" placeholder="Enter first name" id="first_name" name="first_name" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Last Name *</label>
                                                <input type="text" class="form-control" placeholder="Enter last name" id="last_name" name="last_name" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Date of Birth *</label>
                                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Gender *</label>
                                                <select class="form-select" id="gender" name="gender" required>
                                                    <option value="">Select gender</option>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number *</label>
                                                <input type="tel" class="form-control" placeholder="+237674958168" id="phone_number" name="phone_number" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" placeholder="patient@email.com" id="email" name="email">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Password</label>
                                                <input type="password" class="form-control" placeholder="Enter password" id="password" name="password" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Confirm Password</label>
                                                <input type="password" class="form-control" placeholder="Confirm password" id="password_confirmation" name="password_confirmation" required>
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Role *</label>
                                                <select class="form-select" id="role" name="role" required>
                                                    <option value="">Select role</option>
                                                    <option value="patient">Patient</option>
                                                    <option value="doctor">Doctor</option>
                                                    <option value="nurse">Nurse</option>
                                                    <option value="admin">Admin</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <button type="submit" class="btn save-user"><i class="bi bi-check-circle me-2"></i>Register User</button>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>






























            <!-- Department Content -->
            <div id="department" class="content-section">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="bi bi-hospital me-2"></i>Department Management</h2>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                            <i class="bi bi-plus me-2"></i>Add Department
                        </button>
                    </div>

                
                    <!-- Departments Grid -->
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card department-card h-100" >
                                <div class="card-header text-dark" style="background-color: var(--primary);">
                                    <h5 class="mb-0">Emergency</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-12">
                                            <div class="fw-bold fs-5" style="color: var(--secondary);">
                                                 <i class="bi bi-heart-pulse me-2"></i>
                                                <br><small>5 Doctors</small>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <p class="card-text">24/7 emergency care services with specialized trauma and critical care units.</p>
                                    <div class="d-flex justify-content-between">
                                        <button class="btn btn-outline-primary btn-sm">View Details</button>
                                        <button class="btn btn-outline-success btn-sm">Manage Staff</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card department-card h-100">
                                <div class="card-header text-dark" style="background-color: var(--primary);">
                                    <h5 class="mb-0">Cardiology</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-12">
                                            <div class="fw-bold fs-5" style="color: var(--secondary);">
                                                 <i class="bi bi-heart-pulse me-2"></i>
                                                <br><small>5 Doctors</small>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <p class="card-text">Comprehensive heart care including cardiology, cardiac surgery, and rehabilitation.</p>
                                    <div class="d-flex justify-content-between">
                                        <button class="btn btn-outline-primary btn-sm">View Details</button>
                                        <button class="btn btn-outline-success btn-sm">Manage Staff</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card department-card h-100">
                                <div class="card-header text-dark" style="background-color: var(--primary);">
                                    <h5 class="mb-0">Neurology</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-12">
                                            <div class="fw-bold fs-5" style="color: var(--secondary);">
                                                 <i class="bi bi-heart-pulse me-2"></i>
                                                <br><small>5 Doctors</small>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <p class="card-text">Specialized care for neurological disorders, stroke treatment, and brain surgery.</p>
                                    <div class="d-flex justify-content-between">
                                        <button class="btn btn-outline-primary btn-sm">View Details</button>
                                        <button class="btn btn-outline-success btn-sm">Manage Staff</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card department-card h-100">
                                <div class="card-header text-dark" style="background-color: var(--primary);">
                                    <h5 class="mb-0">Pediatrics</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-12">
                                            <div class="fw-bold fs-5" style="color: var(--secondary);">
                                                 <i class="bi bi-heart-pulse me-2"></i>
                                                <br><small>5 Doctors</small>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <p class="card-text">Complete pediatric care from newborn to adolescent health services.</p>
                                    <div class="d-flex justify-content-between">
                                        <button class="btn btn-outline-primary btn-sm">View Details</button>
                                        <button class="btn btn-outline-success btn-sm">Manage Staff</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card department-card h-100">
                                <div class="card-header text-dark" style="background-color: var(--primary);">
                                    <h5 class="mb-0">Orthopedics</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-12">
                                            <div class="fw-bold fs-5" style="color: var(--secondary);">
                                                 <i class="bi bi-heart-pulse me-2"></i>
                                                <br><small>5 Doctors</small>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <p class="card-text">Bone and joint care including surgery, rehabilitation, and sports medicine.</p>
                                    <div class="d-flex justify-content-between">
                                        <button class="btn btn-outline-primary btn-sm">View Details</button>
                                        <button class="btn btn-outline-success btn-sm">Manage Staff</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card department-card h-100">
                                <div class="card-header text-dark" style="background-color: var(--primary);">
                                    <h5 class="mb-0">Dental</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-12">
                                            <div class="fw-bold fs-5" style="color: var(--secondary);">
                                                 <i class="bi bi-heart-pulse me-2"></i>
                                                <br><small>5 Doctors</small>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <p class="card-text">Complete dental care including oral surgery, orthodontics, and cosmetic dentistry.</p>
                                    <div class="d-flex justify-content-between">
                                        <button class="btn btn-outline-primary btn-sm">View Details</button>
                                        <button class="btn btn-outline-success btn-sm">Manage Staff</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




























            <!-- Placeholder for other sections -->





            <div id="doctors" class="content-section">
                <div class="container-fluid">
                    <h2><i class="bi bi-heart-pulse me-2"></i>Doctors Management</h2>
                    <div class="alert alert-info">
                        <h4>Doctors Section</h4>
                        <p>This section will contain doctor management features including doctor profiles, schedules, and assignments.</p>
                    </div>
                </div>
            </div>







            <div id="appointments" class="content-section">
                <div class="container-fluid">
                    <h2><i class="bi bi-calendar-check me-2"></i>Appointments</h2>
                    <div class="alert alert-info">
                        <h4>Appointments Section</h4>
                        <p>This section will contain appointment scheduling, management, and tracking features.</p>
                    </div>
                </div>
            </div>












            <div id="patients" class="content-section">
                <div class="container-fluid">
                    <h2><i class="bi bi-people me-2"></i>Patients</h2>
                    <div class="alert alert-info">
                        <h4>Patients Section</h4>
                        <p>This section will contain patient records, search, and management features.</p>
                    </div>
                </div>
            </div>
















            <div id="reports" class="content-section">
                <div class="container-fluid">
                    <h2><i class="bi bi-bar-chart me-2"></i>Reports</h2>
                    <div class="alert alert-info">
                        <h4>Reports Section</h4>
                        <p>This section will contain various hospital reports, analytics, and statistics.</p>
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
                                            <img src="{{ session('user')->profile_image ?? asset('images/logo4.png') }}" alt="Profile Picture" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-6">
                                            <h4>{{ session('user')->first_name ?? 'First Name' }} {{ session('user')->last_name ?? 'Last Name' }}</h4>
                                            <p class="text-muted mb-2">{{ ucfirst(session('user')->role ?? 'Role') }}</p>
                                            <p class="mb-0"><strong>Email:</strong> {{ session('user')->email ?? 'email@example.com' }}</p>
                                            <p class="mb-0"><strong>Phone:</strong> {{ session('user')->phone_number ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <button class="btn btn-primary" onclick="showUpdateForm()">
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
                                    <form action="#" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">First Name</label>
                                                <input type="text" class="form-control" name="first_name" value="{{ session('user')->first_name ?? '' }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Last Name</label>
                                                <input type="text" class="form-control" name="last_name" value="{{ session('user')->last_name ?? '' }}" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email" value="{{ session('user')->email ?? '' }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" class="form-control" name="phone" value="{{ session('user')->phone_number ?? '' }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Profile Picture</label>
                                            <input type="file" class="form-control" name="profile_image" accept="image/*">
                                            <small class="text-muted">Leave empty to keep current image.</small>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">New Password</label>
                                                <input type="password" class="form-control" name="password" placeholder="Enter new password">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Confirm New Password</label>
                                                <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm new password">
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-secondary" onclick="hideUpdateForm()">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Update Profile</button>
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
                    <a href="{{ route('logout') }}" class="btn btn-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                       
                        <i class="bi bi-box-arrow-right me-2"></i>Yes, Logout
                    </a>
                </div>
            </div>
        </div>
    </div>





 
</body>

<!-- Hidden Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="GET" style="display: none;">
    @csrf
</form>
</html>


<!-- 

php artisan tinker




use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'first_name' => 'KUITCHOUO',
    'last_name' => 'JAMES',
    'date_of_birth' => '2007-10-02',
    'gender' => 'male',
    'phone_number' => '674958168',
    'email' => 'james@mrbhms.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);




james@mrbhms.com
password


 -->