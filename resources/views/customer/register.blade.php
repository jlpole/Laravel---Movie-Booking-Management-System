<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Magic - Customer Register</title>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            text-decoration: none;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            min-height: 100vh;
            color: #fff;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            z-index: -1;
        }

        .navbar {
            background: rgba(26, 26, 26, 0.9);
            border-bottom: 2px solid #FFD700;
            padding: 15px 0;
        }

        .navbar-brand {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: #FFD700 !important;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.7);
            letter-spacing: 2px;
        }

        .nav-link {
            color: #E6E6FA !important;
            font-weight: 600;
            margin: 0 10px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: #FFD700 !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #FFD700;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .btn-gold {
            background-color: #FFD700;
            color: #0a0a0a;
            font-weight: 700;
            padding: 10px 25px;
            border-radius: 30px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-gold:hover {
            background-color: #DAA520;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 215, 0, 0.3);
        }

        .register-section {
            padding: 80px 0;
            text-align: center;
        }

        .register-section h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem;
            color: #FFD700;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
            letter-spacing: 3px;
            margin-bottom: 30px;
        }

        .register-form-container {
            background: rgba(26, 26, 26, 0.9);
            border-radius: 15px;
            padding: 40px;
            max-width: 500px;
            margin: 0 auto;
            border: 2px solid #FFD700;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.3);
        }

        .form-control {
            background: rgba(255, 215, 0, 0.1);
            border: 2px solid #FFD700;
            color: #E6E6FA;
            border-radius: 5px;
            padding: 10px;
        }

        .form-control:focus {
            background: rgba(255, 215, 0, 0.2);
            border-color: #DAA520;
            color: #E6E6FA;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }

        .form-label {
            color: #FFD700;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .success-message {
            background: rgba(0, 128, 0, 0.8);
            color: #E6E6FA;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .register-link {
            color: #FFD700;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .register-link:hover {
            color: #DAA520;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .register-section h1 {
                font-size: 2.5rem;
            }

            .register-form-container {
                padding: 20px;
                margin: 0 15px;
            }
        }

        .font-family-bebas {
            font-family: 'Bebas Neue', sans-serif !important;
        }
        .font-family-montserrat {
            font-family: 'Montserrat', sans-serif !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landingpage') }}">CINEMA MAGIC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landingpage') }}#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landingpage') }}#movies">Movies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landingpage') }}#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landingpage') }}#testimonials">Reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landingpage') }}#contact">Contact</a>
                    </li>
                </ul>
                <div class="ms-lg-3 mt-3 mt-lg-0">
                    @if(auth()->check())
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-gold">Dashboard</a>
                    @else
                        <a href="{{ route('auth.login') }}" class="btn btn-gold">Login</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Register Section -->
    <section class="register-section">
        <div class="container">
            <h1>JOIN CINEMA MAGIC</h1>
            <div class="register-form-container">
                @if(session('success'))
                    <div class="success-message">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="error-message">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.register') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" name="customer_firstname" id="first_name" class="form-control" placeholder="First Name" value="{{ old('customer_firstname') }}" required>
                        @error('customer_firstname')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" name="customer_lastname" id="last_name" class="form-control" placeholder="Last Name" value="{{ old('customer_lastname') }}" required>
                        @error('customer_lastname')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="PhoneNumber" class="form-label">Phone Number</label>
                        <input type="number" name="phone_number" id="PhoneNumber" class="form-control" placeholder="Phone Number" value="{{ old('phone_number') }}" required>
                        @error('phone_number')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required>
                        @error('username')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="pass" class="form-label">Password</label>
                        <input type="password" name="password" id="pass" class="form-control" placeholder="Password" required>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="re-pass" class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="re-pass" class="form-control" placeholder="Confirm Password" required>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-gold w-100">Register</button>
                    </div>
                    <div class="text-center">
                        <p class="text-light">Already have an account? <a href="{{ route('auth.login') }}" class="register-link">Login here</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h4>About Us</h4>
                    <p>Cinema Magic brings you the ultimate movie-going experience with state-of-the-art technology and luxurious comfort.</p>
                </div>
                <div class="col-md-3">
                    <h4>Quick Links</h4>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('landingpage') }}#home">Home</a></li>
                        <li><a href="{{ route('landingpage') }}#movies">Movies</a></li>
                        <li><a href="{{ route('landingpage') }}#features">Features</a></li>
                        <li><a href="{{ route('landingpage') }}#testimonials">Reviews</a></li>
                        <li><a href="{{ route('landingpage') }}#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h4>Information</h4>
                    <ul class="list-unstyled">
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h4>Newsletter</h4>
                    <p>Subscribe to get updates on new releases and special offers.</p>
                    <div class="input-group mb-3">
                        <input type="email" class="form-control bg-transparent text-white" placeholder="Your Email">
                        <button class="btn btn-gold" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>© 2025 Cinema Magic. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // SweetAlert for success or error messages
        @if(session('success'))
            Swal.fire({
                title: 'Success',
                text: '{{ session('success') }}',
                icon: 'success',
                background: 'rgba(26, 26, 26, 0.95)',
                color: '#E6E6FA',
                confirmButtonColor: '#FFD700',
                customClass: {
                    title: 'font-family-bebas text-warning',
                    content: 'font-family-montserrat'
                }
            });
        @endif

        @if($errors->any())
            Swal.fire({
                title: 'Error',
                html: `@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach`,
                icon: 'error',
                background: 'rgba(26, 26, 26, 0.95)',
                color: '#E6E6FA',
                confirmButtonColor: '#FFD700',
                customClass: {
                    title: 'font-family-bebas text-warning',
                    content: 'font-family-montserrat'
                }
            });
        @endif
    </script>
</body>
</html>