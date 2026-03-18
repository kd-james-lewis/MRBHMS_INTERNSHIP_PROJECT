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
                        <button class="btn btn-outline-secondary ms-2" id="themeToggle" onclick="toggleTheme()">
                            <i class="bi bi-moon"></i>
                        </button>
                        <div class="d-flex align-items-center gap-2">
                                <div class="text-start">
                                    <div class="fw-bold mb-0">{{ auth()->user()->name ?? 'Dr KUITCHOUO' }}</div>
                                    <small class="text-muted">{{ auth()->user()->role ?? 'Admin' }}</small>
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

                    <!-- Recent Activities and Quick Stats -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card patient-card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-clock me-2"></i>Recent Activities</h5>
                                </div>
                                <div class="card-body">
                                    <div class="activity-item mb-3 pb-3 border-bottom">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>Patient Check-in:</strong> John Smith (ID: P001)
                                                <br><small class="text-muted">Cardiology Department</small>
                                            </div>
                                            <small class="text-muted">2 min ago</small>
                                        </div>
                                    </div>
                                    <div class="activity-item mb-3 pb-3 border-bottom">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>Appointment Scheduled:</strong> Dr. Emily Davis
                                                <br><small class="text-muted">Dental Department - 3:00 PM</small>
                                            </div>
                                            <small class="text-muted">15 min ago</small>
                                        </div>
                                    </div>
                                    <div class="activity-item mb-3 pb-3 border-bottom">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>Lab Results Ready:</strong> Sarah Johnson (ID: P045)
                                                <br><small class="text-muted">Blood Test - Normal Results</small>
                                            </div>
                                            <small class="text-muted">1 hour ago</small>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>Emergency Admission:</strong> Robert Brown (ID: P089)
                                                <br><small class="text-muted">Emergency Department - Room 203</small>
                                            </div>
                                            <small class="text-muted">2 hours ago</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card patient-card">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Department Status</h5>
                                </div>
                                <div class="card-body">
                                    <div class="department-status mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>Emergency</span>
                                            <span class="badge bg-danger">Busy</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-danger" style="width: 85%"></div>
                                        </div>
                                    </div>
                                    <div class="department-status mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>Cardiology</span>
                                            <span class="badge bg-warning">Moderate</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 60%"></div>
                                        </div>
                                    </div>
                                    <div class="department-status mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>Pediatrics</span>
                                            <span class="badge bg-success">Available</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: 30%"></div>
                                        </div>
                                    </div>
                                    <div class="department-status">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>Orthopedics</span>
                                            <span class="badge bg-info">Light</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-info" style="width: 45%"></div>
                                        </div>
                                    </div>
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
                        <button class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Save User
                        </button>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card patient-card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">User Information</h5>
                                </div>
                                <div class="card-body">
                                    <form>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">First Name *</label>
                                                <input type="text" class="form-control" placeholder="Enter first name">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Last Name *</label>
                                                <input type="text" class="form-control" placeholder="Enter last name">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Date of Birth *</label>
                                                <input type="date" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Gender *</label>
                                                <select class="form-select">
                                                    <option>Select gender</option>
                                                    <option>Male</option>
                                                    <option>Female</option>
                                                    <option>Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number *</label>
                                                <input type="tel" class="form-control" placeholder="+1 (555) 123-4567">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" placeholder="patient@email.com">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Address *</label>
                                            <textarea class="form-control" rows="3" placeholder="Enter full address"></textarea>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Emergency Contact Name</label>
                                                <input type="text" class="form-control" placeholder="Contact person name">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Emergency Contact Phone</label>
                                                <input type="tel" class="form-control" placeholder="Emergency contact number">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Blood Type</label>
                                                <select class="form-select">
                                                    <option>Select blood type</option>
                                                    <option>A+</option>
                                                    <option>A-</option>
                                                    <option>B+</option>
                                                    <option>B-</option>
                                                    <option>AB+</option>
                                                    <option>AB-</option>
                                                    <option>O+</option>
                                                    <option>O-</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Insurance Provider</label>
                                                <input type="text" class="form-control" placeholder="Insurance company name">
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
                            <div class="card department-card h-100">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0"><i class="bi bi-ambulance me-2"></i>Emergency</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-4">
                                            <div class="text-primary">
                                                <i class="bi bi-person-badge fa-2x"></i>
                                                <br><small>12 Doctors</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-success">
                                                <i class="bi bi-hospital fa-2x"></i>
                                                <br><small>25 Beds</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-warning">
                                                <i class="bi bi-people fa-2x"></i>
                                                <br><small>18 Patients</small>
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
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-heartbeat me-2"></i>Cardiology</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-4">
                                            <div class="text-primary">
                                                <i class="bi bi-person-badge fa-2x"></i>
                                                <br><small>8 Doctors</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-success">
                                                <i class="bi bi-hospital fa-2x"></i>
                                                <br><small>20 Beds</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-warning">
                                                <i class="bi bi-people fa-2x"></i>
                                                <br><small>15 Patients</small>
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
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="bi bi-brain me-2"></i>Neurology</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-4">
                                            <div class="text-primary">
                                                <i class="bi bi-person-badge fa-2x"></i>
                                                <br><small>6 Doctors</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-success">
                                                <i class="bi bi-hospital fa-2x"></i>
                                                <br><small>15 Beds</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-warning">
                                                <i class="bi bi-people fa-2x"></i>
                                                <br><small>8 Patients</small>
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
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0"><i class="bi bi-baby me-2"></i>Pediatrics</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-4">
                                            <div class="text-primary">
                                                <i class="bi bi-person-badge fa-2x"></i>
                                                <br><small>10 Doctors</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-success">
                                                <i class="bi bi-hospital fa-2x"></i>
                                                <br><small>30 Beds</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-warning">
                                                <i class="bi bi-people fa-2x"></i>
                                                <br><small>22 Patients</small>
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
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0"><i class="bi bi-bone me-2"></i>Orthopedics</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-4">
                                            <div class="text-primary">
                                                <i class="bi bi-person-badge fa-2x"></i>
                                                <br><small>7 Doctors</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-success">
                                                <i class="bi bi-hospital fa-2x"></i>
                                                <br><small>18 Beds</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-warning">
                                                <i class="bi bi-people fa-2x"></i>
                                                <br><small>12 Patients</small>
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
                                <div class="card-header bg-secondary text-white">
                                    <h5 class="mb-0"><i class="bi bi-tooth me-2"></i>Dental</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-4">
                                            <div class="text-primary">
                                                <i class="bi bi-person-badge fa-2x"></i>
                                                <br><small>5 Doctors</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-success">
                                                <i class="bi bi-hospital fa-2x"></i>
                                                <br><small>8 Beds</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-warning">
                                                <i class="bi bi-people fa-2x"></i>
                                                <br><small>6 Patients</small>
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
                    <div class="alert alert-info">
                        <h4>Settings Section</h4>
                        <p>This section will contain system settings, user preferences, and configuration options.</p>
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
                    <a href="#" class="btn btn-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                       
                        <i class="bi bi-box-arrow-right me-2"></i>Yes, Logout
                    </a>
                </div>
            </div>
        </div>
    </div>












 
</body>
</html>


<!-- 

php artisan tinker




use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
'name' => 'Admin',
'email' => 'admin@mrbhms.com',
'password' => Hash::make('password'),
'role' => 'admin'
]);




admin@mrbhms.com
password


 -->