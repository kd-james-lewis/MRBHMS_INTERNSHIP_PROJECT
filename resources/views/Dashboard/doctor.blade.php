<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Doctor Dashboard</title>
	<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('css/custom-css/admin-dashboard.css') }}">
	<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</head>
<body>
	<div class="container mt-4">
		<div class="d-flex justify-content-between align-items-center mb-4">
			<h2><i class="bi bi-person-circle me-2"></i>Doctor Dashboard</h2>
			<a href="/logout" class="btn btn-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
		</div>
		<div class="card mb-4">
			<div class="card-header bg-primary text-white">
				<h5 class="mb-0">Profile Information</h5>
			</div>
			<div class="card-body">
				<div class="row align-items-center">
					<div class="col-md-3 text-center">
						{{ session('user')->profile_image ? asset('storage/' . session('user')->profile_image) : asset('images/logo4.png') }}
					</div>
					<div class="col-md-6">
						<h4>{{ session('user')->first_name ?? 'Dr KUITCHOUO' }} {{ session('user')->last_name ?? 'KUITCHOUO' }}</h4>
						<p class="text-muted mb-2">Doctor</p>
						<p class="mb-0"><strong>Email:</strong> {{ session('user')->email }}</p>
						<p class="mb-0"><strong>Phone:</strong> {{ session('user')->phone_number ?? 'N/A' }}</p>
						<p class="mb-0"><strong>Department:</strong> {{ session('user')->department ? session('user')->department->name : 'Not assigned' }}</p>
					</div>
					<div class="col-md-3 text-center">
						<button class="btn btn-outline-primary" style="border: none;">Update Profile</button>
					</div>
				</div>
			</div>
		</div>
		<div class="card mb-4">
			<div class="card-header bg-secondary text-white">
				<h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Appointments</h5>
			</div>
			<div class="card-body">
				<div class="alert alert-info">Appointment management coming soon.</div>
			</div>
		</div>
	</div>
</body>
</html>
