<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cinema Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1c003b 100%);
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
            margin: 0;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/dark-mosaic.png');
            opacity: 0.15;
            z-index: -1;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(180deg, #1a1a1a, #2c003e);
            padding: 20px;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
            border-right: 2px solid #FFD700;
        }

        .sidebar header {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            color: #FFD700;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 0 0 10px #FFD700;
        }

        .sidebar a, .sidebar .logout-btn {
            display: flex;
            align-items: center;
            color: #ffffff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            text-decoration: none;
        }

        .sidebar a:hover, .sidebar .logout-btn:hover {
            background: rgba(255, 215, 0, 0.2);
            color: #FFD700;
            transform: translateX(10px);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
        }

        .sidebar a.active {
            background: #FFD700;
            color: #0a0a0a;
        }

        .sidebar i {
            margin-right: 15px;
            font-size: 1.3rem;
        }

        .sidebar .logout-btn {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        #check {
            display: none;
        }

        #check:checked ~ .sidebar {
            left: -260px;
        }

        #check:checked ~ .main-content {
            margin-left: 0;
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

        #check:checked ~ label[for="check"] {
            left: 20px;
        }

        #cancel {
            display: none;
        }

        #check:checked ~ label[for="check"] #btn {
            display: none;
        }

        #check:checked ~ label[for="check"] #cancel {
            display: inline;
        }

        .main-content {
            margin-left: 260px;
            padding: 60px;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .cards-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 40px;
        }

        .card {
            width: 350px;
            flex: 1 1 300px;
            background: linear-gradient(135deg, #1a1a1a, #2c003e);
            border: 2px solid #FFD700;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: 'Cinema Pass';
            position: absolute;
            top: 10px;
            right: 10px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1rem;
            color: #FFD700;
            opacity: 0.6;
            transform: rotate(15deg);
            text-shadow: 0 0 5px #FFD700;
        }

        .card:hover {
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.8);
            background: linear-gradient(135deg, #2c003e, #1a1a1a);
        }

        .card-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            color: #FFD700;
            text-shadow: 0 0 10px #FFD700;
            margin-bottom: 20px;
        }

        .card-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            color: #ffffff;
            font-weight: 600;
        }

        h2 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4rem;
            color: #FFD700;
            text-shadow: 0 0 20px #FFD700, 0 0 30px #FFD700;
            letter-spacing: 3px;
            margin-bottom: 50px;
            text-align: center;
            animation: marqueeGlow 3s ease-in-out infinite;
        }

        @keyframes marqueeGlow {
            0%, 100% { text-shadow: 0 0 20px #FFD700; }
            50% { text-shadow: 0 0 40px #FFD700; }
        }
    </style>
</head>
<body>
    <!-- Checkbox for Sidebar Toggle -->
    <input type="checkbox" id="check">
    <label for="check">
        <i class="fas fa-bars" id="btn"></i>
        <i class="fas fa-times" id="cancel"></i>
    </label>

    <!-- Sidebar -->
    <div class="sidebar">
        <header>Admin</header>
        <a href="{{ route('admin.dashboard') }}" class="active">
            <i class="fas fa-qrcode"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.staff') }}">
            <i class="fas fa-user-tie"></i> <span>Staff</span>
        </a>
        <a href="{{ route('admin.movies') }}">
            <i class="fas fa-film"></i> <span>Movie</span>
        </a>
        <a href="{{ route('admin.reports') }}">
            <i class="fas fa-file-alt"></i> <span>Reports</span>
        </a>
        <a href="{{ route('admin.profile') }}">
            <i class="fas fa-user"></i> <span>Profile</span>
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
        <h2>CINEMA ADMIN DASHBOARD</h2>
        <div class="cards-container">
            <!-- Card 1 -->
            <div class="card" onclick="location.href='{{ route('admin.staff') }}'">
                <h5 class="card-title">TOTAL STAFF</h5>
                <p class="card-text">View Staff Details</p>
            </div>

            <!-- Card 2 -->
            <div class="card" onclick="location.href='{{ route('admin.movies') }}'">
                <h5 class="card-title">TOTAL MOVIES</h5>
                <p class="card-text">Manage Movies</p>
            </div>

            <!-- Card 3 -->
            <div class="card" onclick="location.href='{{ route('admin.reports') }}'">
                <h5 class="card-title">REPORTS</h5>
                <p class="card-text">View Reports</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>