<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Page - Cinema Magic</title>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.1/css/dataTables.dateTime.min.css">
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

        /* Table Styling */
        .table-container {
            padding: 50px;
        }

        .table {
            background-color: rgba(252, 251, 251, 0.1);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
        }

        .table thead th {
            background-color: #FFD700 !important;
            color: #0a0a0a !important;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 2px solid #DAA520;
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }

        .table-bordered td, .table-bordered th {
            border: 1px solid rgba(255, 215, 0, 0.3);
            text-align: center;
            vertical-align: middle;
            color:rgb(0, 0, 0); /* Gold text for better contrast */
        }

        .table tbody tr td.text-center {
            color: #FFD700; /* Gold for "No bookings found" */
            font-weight: 600;
        }

        tbody tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05);
        }

        tbody tr:hover {
            background-color: rgba(255, 215, 0, 0.2); /* Slightly darker hover effect */
            color: #fff; /* White text on hover for contrast */
        }

        .view-details-btn {
            background-color: #FFD700;
            color: #0a0a0a;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 30px;
            transition: all 0.3s ease;
            border: none;
        }

        .view-details-btn:hover {
            background-color: #DAA520;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 215, 0, 0.3);
            color: #0a0a0a;
        }

        /* DataTables Styling */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            color:rgb(0, 0, 0); /* Gold text */
            margin-bottom: 20px;
        }

        .dataTables_wrapper .dataTables_info {
            color:rgb(0, 0, 0); /* Gold text for info */
        }

        .dataTables_wrapper .dataTables_filter input {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid #FFD700;
            border-radius: 5px;
            padding: 5px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: rgba(255, 215, 0, 0.1);
            color: #FFD700 !important;
            border: 1px solid #FFD700;
            margin: 5px;
            border-radius: 5px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #FFD700 !important;
            color: #0a0a0a !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #FFD700 !important;
            color: #0a0a0a !important;
        }

        #date-filter {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid #FFD700;
            border-radius: 5px;
            padding: 5px;
            margin-left: 10px;
        }

        /* Footer */
        .footer {
            background: rgba(26, 26, 26, 0.95);
            padding: 50px 0 20px;
            border-top: 2px solid #FFD700;
            position: relative;
            width: 100%;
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
                padding: 20px;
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
        <a href="{{ route('staff.Profile') }}">
            <i class="fas fa-user-circle"></i> <span>Profile</span>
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
        <div class="table-container">
            <h2 class="section-title">Customer Bookings</h2>
            <div class="mb-3">
                <label for="date-filter" class="form-label text-white">Filter by Booking Date:</label>
                <input type="date" id="date-filter" class="form-control w-auto d-inline-block">
            </div>
            <table id="bookingsTable" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer Name</th>
                        <th>Movie</th>
                        <th>Booking Date</th>
                        <th>Watching Date</th>
                        <th>Watching Time</th>
                        <th>Seat Number</th>
                        <th>Ticket Quantity</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->booking_id }}</td>
                            <td>{{ $booking->customer->customer_firstname }} {{ $booking->customer->customer_lastname }}</td>
                            <td>{{ $booking->movie->movie_name }}</td>
                            <td data-order="{{ $booking->booking_date->format('Y-m-d H:i') }}">{{ $booking->booking_date->format('Y-m-d H:i') }}</td>
                            <td>{{ $booking->watching_date->format('Y-m-d') }}</td>
                            <td>{{ $booking->watching_time }}</td>
                            <td>{{ $booking->seat_number }}</td>
                            <td>{{ $booking->ticket_quantity }}</td>
                            <td>₱{{ number_format($booking->total_amount, 2) }}</td>
                            <td>{{ $booking->booking_status }}</td>
                            <td>
                                <a href="{{ route('staff.Book', $booking->booking_id) }}" class="btn view-details-btn btn-sm">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            const table = $('#bookingsTable').DataTable({
                "paging": true,
                "pageLength": 10,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "language": {
                    "search": "Search bookings:",
                    "lengthMenu": "Show _MENU_ entries"
                },
                "order": [[3, 'desc']], // Default sort by Booking Date
                "columnDefs": [
                    { "orderable": false, "targets": 10 } // Disable sorting on Actions column
                ]
            });

            // Date filter
            $('#date-filter').on('change', function() {
                const date = $(this).val();
                if (date && date !== 'dd/mm/yyyy') { // Ensure a valid date is selected
                    table.column(3).search('^' + date, true, false).draw();
                } else {
                    table.column(3).search('').draw(); // Clear filter if no date is selected
                }
            });
        });
    </script>
</body>
</html>