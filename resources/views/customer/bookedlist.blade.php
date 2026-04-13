<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking List - Cinema Magic</title>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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

        /* DataTable Styling */
        .table-container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(26, 26, 26, 0.8);
            border-radius: 10px;
            padding: 20px;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .dataTable {
            width: 100%;
            color: #E6E6FA;
        }

        .dataTable th, .dataTable td {
            border: none;
            padding: 12px;
            font-family: 'Montserrat', sans-serif;
        }

        .dataTable thead {
            background: #FFD700;
            color: #0a0a0a;
        }

        .dataTable tbody tr {
            background: rgba(255, 215, 0, 0.1);
            transition: all 0.3s ease;
        }

        .dataTable tbody tr:hover {
            background: rgba(255, 215, 0, 0.3);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #FFD700 !important;
            background: rgba(26, 26, 26, 0.8);
            border: 1px solid #FFD700;
            border-radius: 5px;
            margin: 0 5px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #FFD700;
            color: #0a0a0a !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #DAA520;
            color: #0a0a0a !important;
        }

        .dataTables_wrapper .dataTables_filter input {
            background: rgba(255, 215, 0, 0.1);
            border: 2px solid #FFD700;
            color: #E6E6FA;
            border-radius: 5px;
            padding: 5px;
        }

        .dataTables_wrapper .dataTables_filter label {
            color: #FFD700;
            font-family: 'Montserrat', sans-serif;
        }

        /* Footer */
        .footer {
            background: rgba(26, 26, 26, 0.95);
            padding: 20px 0;
            border-top: 2px solid #FFD700;
            text-align: center;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .footer p {
            color: #E6E6FA;
            margin: 0;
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

            .table-container {
                padding: 15px;
            }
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
        <header>
            Welcome, 
            @if(Auth::guard('customer')->check()) 
                {{ Auth::guard('customer')->user()->username }}
            @else 
                Guest 
            @endif
        </header>
        <a href="{{ route('customer.dashboard') }}">
            <i class="fas fa-qrcode"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('customer.book') }}" class="active">
            <i class="fas fa-user"></i> <span>Book</span>
        </a>
        <a href="{{ route('customer.history') }}">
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
        <h2 class="section-title">Your Booking List</h2>
        <div class="table-container">
            <table id="bookingTable" class="table dataTable">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Movie</th>
                        <th>Watching Date</th>
                        <th>Watching Time</th>
                        <th>Seat Number</th>
                        <th>Ticket Quantity</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($bookings) && $bookings->isNotEmpty())
                        @foreach($bookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_id }}</td>
                                <td>{{ $booking->movie ? $booking->movie->movie_name : 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($booking->watching_date)->format('M d, Y') }}</td>
                                <td>{{ $booking->watching_time }}</td>
                                <td>{{ $booking->seat_number }}</td>
                                <td>{{ $booking->ticket_quantity }}</td>
                                <td>₱{{ number_format($booking->total_amount, 2) }}</td>
                                <td>{{ ucfirst($booking->booking_status) }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8" class="text-center">No bookings found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 Cinema Magic. All Rights Reserved.</p>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#bookingTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                pageLength: 10,
                language: {
                    search: "Search Bookings:",
                    emptyTable: "No bookings available."
                }
            });

          
        });
    </script>
</body>
</html>