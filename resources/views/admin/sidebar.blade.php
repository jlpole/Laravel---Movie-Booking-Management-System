<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar</title>
    <style>
        @import url('https://fonts.googleapis.com/css?family=Montserrat:600|Open+Sans:600&display=swap');

        * {
            margin: 0;
            padding: 0;
            text-decoration: none;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            transition: all 0.5s ease;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            width: 240px;
            left: -240px;
            height: 100%;
            background: #24243a;
            transition: all 0.5s ease;
            z-index: 1000;
        }

        .sidebar header {
            font-size: 28px;
            color: #E6E6FA;
            line-height: 70px;
            text-align: center;
            background: #1a192c;
            font-family: 'Montserrat', sans-serif;
        }

        .sidebar a {
            display: block;
            height: 65px;
            width: 100%;
            color: #E6E6FA;
            line-height: 65px;
            padding-left: 30px;
            border-bottom: 1px solid #4A4A6A;
            transition: all 0.5s ease;
        }

        a.active, a:hover {
            border-left: 5px solid #FFD700;
            color: #FFD700;
        }

        .sidebar a i {
            font-size: 23px;
            margin-right: 16px;
        }

        #check {
            display: none;
        }

        label #btn, label #cancel {
            position: absolute;
            cursor: pointer;
            color: #E6E6FA;
            border-radius: 5px;
            border: 1px solid #5A5A7A;
            margin: 15px;
            font-size: 29px;
            background: #2F2E4A;
            height: 45px;
            width: 45px;
            text-align: center;
            line-height: 45px;
            transition: all 0.5s ease;
            z-index: 1100;
        }

        label #cancel {
            opacity: 0;
            visibility: hidden;
        }

        #check:checked ~ .sidebar {
            left: 0;
        }

        #check:checked ~ label #btn {
            margin-left: 245px;
            opacity: 0;
            visibility: hidden;
        }

        #check:checked ~ label #cancel {
            margin-left: 245px;
            opacity: 1;
            visibility: visible;
        }

        /* Main Content */
        .main-content {
            min-height: 100vh;
            transition: margin-left 0.5s ease, width 0.5s ease;
            padding: 20px;
            margin-left: 0;
        }

        #check:checked ~ .main-content {
            margin-left: 240px;
        }

        /* Align Table to the Top */
        .table-container {
            max-width: 900px;
            margin: 50px auto 0 auto; /* Top margin added */
            text-align: center;
        }

        .table-responsive {
            display: flex;
            justify-content: center;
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
        <a href="{{ route('admin.dashboard') }}">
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
</body>
</html>