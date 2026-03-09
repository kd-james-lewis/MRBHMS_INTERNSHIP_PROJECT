<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LandinPage</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
   <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
   <link rel="stylesheet" href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}">

    <link rel="stylesheet" href="{{ asset('css/custom-css/landingP.css') }}">
    <script src="{{ asset('js/custom-js/landingP.js') }}"></script>

</head>
<body>
   


    

    <!-- Hero Carousel Section -->
    <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/slide1.webp') }}" class="d-block w-100" alt="Slide 1">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/slide2.avif') }}" class="d-block w-100" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/slide3.webp') }}" class="d-block w-100" alt="Slide 3">
            </div>
        </div>

        <!-- Overlay text -->
        <div class="carousel-caption">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="mb-3" style="width: 180px;">
            <h1>Welcome to Our Medical System</h1>
            <p>Manage patients medical records, appointments and billing efficiently</p>
            <a href="../Auth/Login.blade.php" class="btn btn-primary btn-lg mt-3">Login to the System</a>
        </div>
    </div>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <i class="bi bi-clipboard2-pulse-fill fs-1"></i>
                    <h3 class="mt-3">Patient Medical Record</h3>
                    <p>Easily manage patient medical record.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="bi bi-calendar-check fs-1"></i>
                    <h3 class="mt-3">Appointments</h3>
                    <p>Schedule and track appointments seamlessly.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="bi bi-receipt fs-1"></i>
                    <h3 class="mt-3">Reports</h3>
                    <p>Generate invoice, and manage payments.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section id="about" class=" text-white text-center">
        <div class="container">
            <h2>More information needed?</h2>
            <a href="#" class="btn btn-primary btn-lg mt-3">About Us</a>
        </div>
    </section>

    

    



</body>
</html>