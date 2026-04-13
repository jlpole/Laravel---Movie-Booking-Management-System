<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Cinema Magic</title>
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

        /* Navbar */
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

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: rgba(26, 26, 26, 0.9);
            border-right: 2px solid #FFD700;
            padding: 20px;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
        }

        .sidebar header {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            color: #FFD700;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.7);
        }

        .sidebar a, .sidebar .logout-btn {
            display: flex;
            align-items: center;
            color: #E6E6FA;
            padding: 15px;
            margin: 10px 0;
            border-radius: 10px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            position: relative;
            text-decoration: none;
        }

        .sidebar a:hover, .sidebar .logout-btn:hover {
            color: #FFD700;
            background: rgba(255, 215, 0, 0.1);
            transform: translateX(10px);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
        }

        .sidebar a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #FFD700;
            transition: width 0.3s ease;
        }

        .sidebar a:hover::after {
            width: 100%;
        }

        .sidebar a.active {
            background: #FFD700;
            color: #0a0a0a;
        }

        .sidebar a i, .sidebar .logout-btn i {
            margin-right: 15px;
            font-size: 1.3rem;
        }

        .sidebar .logout-btn {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            color: #E6E6FA;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
        }

        #check {
            display: none;
        }

        label[for="check"] {
            position: fixed;
            top: 20px;
            left: 280px;
            font-size: 2rem;
            color: #FFD700;
            cursor: pointer;
            z-index: 1100;
            transition: all 0.3s ease;
        }

        #check:checked ~ .sidebar {
            left: -260px;
        }

        #check:checked ~ .main-content {
            margin-left: 0;
        }

        #check:checked ~ label[for="check"] {
            left: 20px;
        }

        #check:checked ~ label[for="check"] #btn {
            display: none;
        }

        #check:checked ~ label[for="check"] #cancel {
            display: inline;
        }

        #cancel {
            display: none;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 80px 20px 60px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4rem;
            color: #FFD700;
            text-align: center;
            margin-bottom: 50px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 10px #FFD700, 0 0 20px rgba(255, 215, 0, 0.5);
            }
            to {
                text-shadow: 0 0 20px #FFD700, 0 0 30px rgba(255, 215, 0, 0.8);
            }
        }

        .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 3px;
            background: #FFD700;
            margin: 15px auto;
        }

        /* Card Styling */
        .card {
            height: 250px;
            background-size: cover !important;
            color: #E6E6FA;
            position: relative;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 2px solid #FFD700;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.5);
        }

        .card-description {
            position: absolute;
            bottom: 20px;
            left: 20px;
        }

        .card-description h2 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: #FFD700;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.7);
        }

        .card-user {
            position: absolute;
            right: 20px;
            top: 20px;
        }

        .avatar-large {
            width: 50px;
            border-radius: 50%;
            border: 2px solid #FFD700;
        }

        .card-link {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 100%;
            z-index: 2;
            background: black;
            opacity: 0;
            border-radius: 15px;
        }

        .card-link:hover {
            opacity: 0.1;
        }

        /* Footer */
        .footer {
            background: rgba(26, 26, 26, 0.95);
            padding: 50px 0 20px;
            border-top: 2px solid #FFD700;
        }

        .footer h4 {
            font-family: 'Bebas Neue', sans-serif;
            color: #FFD700;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }

        .footer p, .footer a {
            color: #E6E6FA;
        }

        .footer a:hover {
            color: #FFD700;
            text-decoration: none;
        }

        .copyright {
            border-top: 1px solid rgba(255, 215, 0, 0.3);
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                padding: 80px 15px 40px;
            }

            #check:checked ~ .sidebar {
                left: -200px;
            }

            label[for="check"] {
                left: 220px;
            }

            .section-title {
                font-size: 2.5rem;
            }

            .card {
                height: 200px;
            }

            .card-description h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <input type="checkbox" id="check">
    <label for="check">
        <i class="fas fa-bars" id="btn"></i>
        <i class="fas fa-times" id="cancel"></i>
    </label>

    <div class="sidebar">
        <header>
            Welcome, 
            @if(Auth::guard('staff')->check()) 
                {{ Auth::guard('staff')->user()->username }}
            @else 
                Guest 
            @endif
        </header>
        <a href="{{ route('staff.dashboard') }}" class="active">
            <i class="fas fa-qrcode"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('staff.Book') }}">
            <i class="fas fa-user"></i> <span>Book</span>
        </a>
        <a href="{{ route('staff.History') }}">
            <i class="fas fa-file-alt"></i> <span>History</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> <span>Log out</span>
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2 class="section-title">Staff Dashboard</h2>
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="card" style="background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.2)), url('https://i.pinimg.com/736x/bb/bf/93/bbbf9311dd5ae7b94a3e6d2b93637cb2.jpg');">
                        <div class="card-description">
                            <h2>Available Movies</h2>
                        </div>
                        <img class="card-user avatar-large" src="https://i.pinimg.com/736x/2e/87/4f/2e874fba838de37f38e4742a1a88a40d.jpg">
                        <a class="card-link" href="{{ route('staff.Book') }}"></a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card" style="background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.2)), url('https://i.pinimg.com/736x/89/78/a3/8978a3ef74dfd6c5de1eeafae7bb2e61.jpg');">
                        <div class="card-description">
                            <h2>Total Bookings</h2>
                        </div>
                        <img class="card-user avatar-large" src="https://i.pinimg.com/736x/2e/87/4f/2e874fba838de37f38e4742a1a88a40d.jpg">
                        <a class="card-link" href="{{ route('staff.History') }}"></a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card" style="background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.2)), url('https://i.pinimg.com/736x/93/36/d9/9336d939138f8cb62715a4f90ba345bf.jpg');">
                        <div class="card-description">
                            <h2>Total Reports</h2>
                        </div>
                        <img class="card-user avatar-large" src="https://i.pinimg.com/736x/2e/87/4f/2e874fba838de37f38e4742a1a88a40d.jpg">
                        <a class="card-link" href="{{ route('staff.History') }}"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                        <li><a href="{{ route('staff.dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('staff.Book') }}">Book</a></li>
                        <li><a href="{{ route('staff.History') }}">History</a></li>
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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>