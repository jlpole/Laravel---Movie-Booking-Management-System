<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,700|Raleway:300,400,500,700">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
    <title>Staff History</title>
    <style>
        @import url('https://fonts.googleapis.com/css?family=Montserrat:600|Open+Sans:600&display=swap');

        * {
            margin: 0;
            padding: 0;
            text-decoration: none;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Open Sans', sans-serif;
            transition: all 0.5s ease;
            background: url('{{ asset("images/v.jpg") }}') no-repeat center center fixed;
            background-size: cover;
        }

        h1, h2, h3 {
            font-family: 'Raleway', Helvetica, sans-serif;
        }

        h2 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
            margin-top: 0;
            color: #E6E6FA;
        }

        .padded {
            padding: 100px 0;
        }

        /* Header */
        .header {
            background: rgb(120, 134, 199);
            color: white;
            text-align: center;
            width: 100%;
            padding: 15px;
            font-size: 24px;
            font-family: 'Montserrat', sans-serif;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            width: 240px;
            left: -240px;
            height: 100vh;
            top: 0;
            background: #24243a;
            transition: all 0.5s ease;
            z-index: 1100;
        }

        .sidebar-header {
            background: #1a192c;
            padding: 15px;
            text-align: center;
            color: white;
            font-size: 18px;
            font-family: 'Montserrat', sans-serif;
        }

        .sidebar a, .sidebar button {
            display: flex;
            align-items: center; /* Vertically aligns icon and text */
            justify-content: flex-start; /* Changed to left-align for better control */
            height: 65px;
            width: 100%;
            color: #E6E6FA;
            border-bottom: 1px solid #4A4A6A;
            transition: all 0.5s ease;
            background: none;
            border: none;
            cursor: pointer;
            padding-left: 20px; /* Consistent padding from the left */
        }

        .sidebar a.active, .sidebar a:hover, .sidebar button:hover {
            border-left: 5px solid #FFD700;
            color: #FFD700;
        }

        .sidebar a i, .sidebar button i {
            font-size: 23px;
            margin-right: 15px; /* Increased spacing for clarity */
            line-height: 1; /* Ensures icon aligns with text */
        }

        .sidebar a span, .sidebar button span {
            font-size: 16px; /* Consistent text size */
            line-height: 1; /* Matches icon line height */
        }

        /* Sidebar Toggle */
        #check {
            display: none;
        }

        label #btn, label #cancel {
            position: fixed;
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
            z-index: 1200;
        }

        label #cancel {
            opacity: 0;
            visibility: hidden;
        }

        #check:checked ~ .sidebar {
            left: 0;
        }

        #check:checked ~ label #btn {
            left: 245px;
            opacity: 0;
            visibility: hidden;
        }

        #check:checked ~ label #cancel {
            left: 245px;
            opacity: 1;
            visibility: visible;
        }

        /* Main Content */
        .main-content {
            min-height: 100vh;
            transition: margin-left 0.5s ease;
            padding: 20px;
            margin-left: 0;
            margin-top: 60px;
        }

        #check:checked ~ .main-content {
            margin-left: 240px;
        }

        /* Card Styling */
        .card {
            height: 250px;
            text-shadow: 0 1px 3px rgba(0,0,0,0.6);
            background-size: cover !important;
            color: white;
            position: relative;
            border-radius: 5px;
            margin-bottom: 20px;
            
        }

        .card-user {
            position: absolute;
            right: 10px;
            top: 10px;
            
        }

        .card-category {
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 20px;
          
        }

        .card-description {
            position: absolute;
            bottom: 10px;
            left: 10px;
        }

        .card-description h2 {
            font-size: 22px;
        }

        .card-description p {
            font-size: 15px;
        }

        .card-link {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 100%;
            z-index: 2;
            background: black;
            opacity: 0;
        }

        .card-link:hover {
            opacity: 0.1;
        }

        .avatar {
            width: 30px;
            border-radius: 50%;
        }

        .avatar-large {
            width: 50px;
        }

        /* Footer */
        .footer {
            background: rgb(120, 134, 199);
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            width: 100%;
            bottom: 0;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        Staff History
    </div>

    <!-- Sidebar Toggle -->
    <input type="checkbox" id="check">
    <label for="check">
        <i class="fa fa-bars" id="btn"></i>
        <i class="fa fa-times" id="cancel"></i>
    </label>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Welcome, 
                @if(Auth::guard('staff')->check()) 
                    {{ Auth::guard('staff')->user()->username }}
                @else 
                    Guest 
                @endif
            </h3>
        </div>
        <a href="{{ route('staff.dashboard') }}" class="active">
            <i class="fa fa-qrcode"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('staff.Book') }}">
            <i class="fa fa-user"></i> <span>Book</span>
        </a>
       
        <a href="{{ route('staff.History') }}">
            <i class="fa fa-file"></i> <span>History</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa fa-sign-out"></i> <span>Log out</span>
            </button>
        </form>
    </div>
     <!-- Bootstrap JS and jQuery -->
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
</body>
</html>