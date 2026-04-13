<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Page - Book Movie</title>
    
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
            background: url('{{ asset("images/v.jpg") }}') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            min-height: 100vh;
            transition: all 0.5s ease;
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
            width: 240px;
            left: -240px;
            height: 100vh;
            top: 0;
            background: #1a1a1a;
            transition: all 0.5s ease;
            z-index: 1000;
            border-right: 2px solid #FFD700;
        }

        .sidebar header {
            font-size: 28px;
            color: #FFD700;
            line-height: 70px;
            text-align: center;
            background: #2c003e;
            font-family: 'Bebas Neue', sans-serif;
            text-shadow: 0 0 10px #FFD700;
        }

        .sidebar a, .sidebar button {
            display: block;
            height: 65px;
            width: 100%;
            color: #E6E6FA;
            line-height: 65px;
            padding-left: 30px;
            border-bottom: 1px solid rgba(255, 215, 0, 0.4);
            transition: all 0.3s ease;
            background: none;
            border: none;
            text-align: left;
            font-family: 'Montserrat', sans-serif;
        }

        .sidebar a:hover, .sidebar button:hover {
            background: rgba(255, 215, 0, 0.2);
            color: #FFD700;
            border-left: 5px solid #FFD700;
        }

        .sidebar a.active {
            border-left: 5px solid #FFD700;
            color: #FFD700;
            background: rgba(255, 215, 0, 0.3);
        }

        .sidebar a i, .sidebar button i {
            font-size: 23px;
            margin-right: 16px;
        }

        #check {
            display: none;
        }

        label #btn, label #cancel {
            position: fixed;
            cursor: pointer;
            color: #FFD700;
            border-radius: 5px;
            border: 2px solid #FFD700;
            margin: 15px;
            font-size: 29px;
            background: rgba(255, 215, 0, 0.1);
            height: 45px;
            width: 45px;
            text-align: center;
            line-height: 45px;
            transition: all 0.5s ease;
            z-index: 1100;
            box-shadow: 0 0 10px #FFD700;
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

        .main-content {
            min-height: 100vh;
            transition: margin-left 0.5s ease, width 0.5s ease;
            padding: 20px;
            margin-left: 0;
            padding-top: 80px;
        }

        #check:checked ~ .main-content {
            margin-left: 240px;
        }

        .header {
            background: linear-gradient(135deg, #1a1a1a, #2c003e);
            color: #FFD700;
            text-align: center;
            width: 100%;
            padding: 15px;
            font-size: 24px;
            font-family: 'Bebas Neue', sans-serif;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            border-bottom: 2px solid #FFD700;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
            text-shadow: 0 0 10px #FFD700;
        }

        .footer {
            background: linear-gradient(135deg, #1a1a1a, #2c003e);
            color: #FFD700;
            text-align: center;
            padding: 10px;
            position: fixed;
            width: 100%;
            bottom: 0;
            font-size: 16px;
            border-top: 2px solid #FFD700;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
            font-family: 'Montserrat', sans-serif;
        }

        .booking-form-container {
            background: #000000; /* Changed to solid black */
            border-radius: 15px;
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            position: relative;
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.6);
            border: 2px solid #FFD700;
            animation: glowBorder 2s ease-in-out infinite;
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            overflow: hidden;
        }

        @keyframes glowBorder {
            0%, 100% { box-shadow: 0 0 20px rgba(255, 215, 0, 0.6); }
            50% { box-shadow: 0 0 40px rgba(255, 215, 0, 0.9); }
        }

        .booking-form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/cinema-ticket.png');
            opacity: 0.12;
            z-index: -1;
        }

        .booking-form-container h2 {
            text-align: center;
            font-size: 2.5rem;
            font-family: 'Bebas Neue', sans-serif;
            color: #FFD700;
            text-shadow: 0 0 20px #FFD700, 0 0 30px #FFD700;
            letter-spacing: 3px;
            margin-bottom: 25px;
            animation: marqueeGlow 3s ease-in-out infinite;
        }

        @keyframes marqueeGlow {
            0%, 100% { text-shadow: 0 0 20px #FFD700; }
            50% { text-shadow: 0 0 40px #FFD700; }
        }

        .form-columns {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .form-column {
            flex: 1;
            min-width: 300px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
            color: #FFD700;
            text-shadow: 0 0 8px #FFD700;
            margin-bottom: 8px;
            display: block;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #FFD700;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #DAA520;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
            outline: none;
            background: rgba(255, 255, 255, 0.3);
        }

        .form-group input::placeholder,
        .form-group select::placeholder {
            color: #ffffff;
            opacity: 0.7;
            font-weight: 500;
        }

        .form-group button {
            background: #FFD700;
            color: #0a0a0a;
            padding: 15px;
            border: none;
            border-radius: 8px;
            width: 100%;
            font-size: 18px;
            font-family: 'Bebas Neue', sans-serif;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        }

        .form-group button:hover {
            background: #DAA520;
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(255, 215, 0, 0.6);
        }

        .ticket-stub {
            background: rgba(255, 215, 0, 0.2);
            color: #FFD700;
            padding: 10px;
            border-radius: 0 0 15px 15px;
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
            font-family: 'Montserrat', sans-serif;
        }

        .modal-content {
            background: linear-gradient(135deg, #1a1a1a, #2c003e);
            color: #ffffff;
            border: 3px solid #FFD700;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.7);
        }

        .modal-header {
            background: #FFD700;
            border-bottom: none;
            border-radius: 15px 15px 0 0;
            color: #0a0a0a;
        }

        .modal-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            color: #0a0a0a;
            text-shadow: 0 0 10px #ffffff;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            border-top: none;
            padding: 15px;
        }

        .btn-close {
            filter: invert(0);
            background: none;
            font-size: 1.2rem;
        }

        .seat {
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 2px;
            padding: 8px 12px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
        }

        .seat.available {
            background-color: #00cc99 !important;
            border: 2px solid #00cc99 !important;
            color: #0a0a0a !important;
        }

        .seat.available:hover {
            background-color: #009977 !important;
            box-shadow: 0 0 10px #00cc99;
            transform: scale(1.05);
        }

        .seat.selected {
            background-color: #FFD700 !important;
            border: 2px solid #FFD700 !important;
            color: #0a0a0a !important;
        }

        .seat.selected:hover {
            background-color: #DAA520 !important;
            box-shadow: 0 0 10px #FFD700;
        }

        .seat.occupied {
            background-color: #dc3545 !important;
            border: 2px solid #dc3545 !important;
            color: #ffffff !important;
            cursor: not-allowed;
        }

        .seat-status-legend {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            font-family: 'Montserrat', sans-serif;
        }

        .seat-status-legend span {
            display: flex;
            align-items: center;
            font-size: 14px;
        }

        .seat-status-legend .occupied::before,
        .seat-status-legend .available::before {
            content: '';
            width: 15px;
            height: 15px;
            display: inline-block;
            margin-right: 5px;
            border-radius: 3px;
        }

        .seat-status-legend .occupied::before {
            background-color: #dc3545;
            border: 2px solid #dc3545;
        }

        .seat-status-legend .available::before {
            background-color: #00cc99;
            border: 2px solid #00cc99;
        }

        @media (max-width: 768px) {
            .form-columns {
                flex-direction: column;
            }
            .booking-form-container {
                margin: 20px;
                padding: 20px;
            }
            .main-content {
                padding: 10px;
                padding-top: 70px;
            }
            .header {
                font-size: 20px;
            }
            .footer {
                font-size: 14px;
            }
        }
    </style>

    <!-- Embed Movie Data -->
    <script>
        const movieData = <?php echo json_encode($movies->mapWithKeys(function ($movie) {
            return [
                $movie->movie_name => [
                    'showing_times' => $movie->showing_times,
                    'start_showing_days' => $movie->start_showing_days,
                    'end_showing_days' => $movie->end_showing_days,
                    'price' => $movie->price,
                ]
            ];
        })->all()); ?>;
    </script>
</head>
<body>
    <div class="header">
        Book Your Movie Now!
    </div>

    <div class="sidebar-header">
        <h3>Welcome, 
            @if(Auth::guard('customer')->check()) 
                {{ Auth::guard('customer')->user()->username }}
            @else 
                Guest 
            @endif
        </h3>
    </div>

    <!-- Checkbox for Sidebar Toggle -->
    <input type="checkbox" id="check">
    <label for="check">
        <i class="fas fa-bars" id="btn"></i>
        <i class="fas fa-times" id="cancel"></i>
    </label>

    <!-- Sidebar -->
    <div class="sidebar">
        <header>Customer</header>
        <a href="{{ route('customer.dashboard') }}">
            <i class="fas fa-qrcode"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('landingpage') }}" class="active">
            <i class="fas fa-user-tie"></i> <span>Book</span>
        </a>
        <a href="{{ route('customer.bookedlist') }}">
            <i class="fas fa-film"></i> <span>Booked List</span>
        </a>
        <a href="{{ route('customer.history') }}">
            <i class="fas fa-file-alt"></i> <span>History</span>
        </a>
        <a href="{{ route('customer.profile') }}">
            <i class="fas fa-user"></i> <span>Profile</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> <span>Log Out</span>
            </button>
        </form>
    </div>

    <div class="main-content">
        <div class="booking-form-container">
            <h2>Grab Your Ticket!</h2>
            <form action="{{ route('customer.bookstore') }}" method="POST">
                @csrf
                <div class="form-columns">
                    <div class="form-column">
                        <div class="form-group">
                            <label for="movie">Movie Title</label>
                            <select name="movie" id="movie" class="form-control" required>
                                <option value="">Choose Your Movie</option>
                                @foreach ($movies as $movie)
                                    <option value="{{ $movie->movie_name }}">{{ $movie->movie_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="date">Date</label>
                            <input type="date" id="date" name="date" required>
                        </div>

                        <div class="form-group">
                            <label for="time">Show Time</label>
                            <select name="time" id="time" required>
                                <option value="">Select Show Time</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-column">
                        <div class="form-group">
                            <label for="quantity">No. of Tickets</label>
                            <input type="number" id="quantity" name="ticket_quantity" min="1" max="10" required>
                        </div>

                        <div class="form-group">
                            <label for="seat_number">Seat Number</label>
                            <button type="button" class="btn btn-warning mt-2" data-bs-toggle="modal" data-bs-target="#seatSelectionModal">Choose Seat</button>
                            <input type="hidden" id="seat_number" name="seat_number" required>
                            <input type="hidden" id="total_amount" name="total_amount" required>
                        </div>

                        <div class="form-group">
                            <button type="submit">Book My Seat!</button>
                        </div>
                    </div>
                </div>
                <div class="ticket-stub">
                    Enjoy the Show! - Cinema Magic
                </div>
            </form>
        </div>
    </div>

    <!-- Cinema Seat Selection Modal -->
    <div class="modal fade" id="seatSelectionModal" tabindex="-1" aria-labelledby="seatSelectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="seatSelectionModalLabel">🎟 Movie Seat Selection</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <!-- Movie Details -->
                    <div class="mb-3">
                        <h5 id="modalMovieTitle">Movie Title: <span></span></h5>
                        <p>Date: <strong id="modalDate"></strong></p>
                        <p>Time: <strong id="modalTime"></strong></p>
                        <p>Tickets: <strong id="modalTicketQuantity">0</strong></p>
                    </div>

                    <!-- Seat Status Legend -->
                    <div class="seat-status-legend">
                        <span class="occupied"><i class="fas fa-chair me-1"></i> Occupied</span>
                        <span class="available"><i class="fas fa-chair me-1"></i> Available</span>
                    </div>

                    <!-- Cinema Screen -->
                    <div class="text-center mb-3">
                        <img src="https://i.pinimg.com/736x/88/47/71/884771388e4762454425b2c16adfdbdd.jpg" alt="Cinema Screen" style="width: 150px; height: auto;">
                    </div>

                    <!-- Seats Layout -->
                    <div class="d-flex flex-column align-items-center">
                        <div class="mb-2">
                            <span class="me-2">A</span>
                            <button class="btn seat available" data-seat="A1">A1</button>
                            <button class="btn seat available" data-seat="A2">A2</button>
                            <button class="btn seat available" data-seat="A3">A3</button>
                            <button class="btn seat available" data-seat="A4">A4</button>
                            <button class="btn seat available" data-seat="A5">A5</button>
                            <button class="btn seat available" data-seat="A6">A6</button>
                            <button class="btn seat available" data-seat="A7">A7</button>
                            <button class="btn seat available" data-seat="A8">A8</button>
                            <button class="btn seat available" data-seat="A9">A9</button>
                            <button class="btn seat available" data-seat="A10">A10</button>
                        </div>
                        <div class="mb-2">
                            <span class="me-2">B</span>
                            <button class="btn seat available" data-seat="B1">B1</button>
                            <button class="btn seat available" data-seat="B2">B2</button>
                            <button class="btn seat available" data-seat="B3">B3</button>
                            <button class="btn seat available" data-seat="B4">B4</button>
                            <button class="btn seat available" data-seat="B5">B5</button>
                            <button class="btn seat available" data-seat="B6">B6</button>
                            <button class="btn seat available" data-seat="B7">B7</button>
                            <button class="btn seat available" data-seat="B8">B8</button>
                            <button class="btn seat available" data-seat="B9">B9</button>
                            <button class="btn seat available" data-seat="B10">B10</button>
                        </div>
                        <div class="mb-2">
                            <span class="me-2">C</span>
                            <button class="btn seat available" data-seat="C1">C1</button>
                            <button class="btn seat available" data-seat="C2">C2</button>
                            <button class="btn seat available" data-seat="C3">C3</button>
                            <button class="btn seat available" data-seat="C4">C4</button>
                            <button class="btn seat available" data-seat="C5">C5</button>
                            <button class="btn seat available" data-seat="C6">C6</button>
                            <button class="btn seat available" data-seat="C7">C7</button>
                            <button class="btn seat available" data-seat="C8">C8</button>
                            <button class="btn seat available" data-seat="C9">C9</button>
                            <button class="btn seat available" data-seat="C10">C10</button>
                        </div>
                    </div>

                    <!-- Selected Seats Summary -->
                    <div class="mt-4">
                        <h6>🪑 Selected Seats: <span id="selectedSeats" class="text-primary"></span></h6>
                        <h6>💰 Total Amount: ₱<span id="totalAmount">0</span></h6>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" id="confirmBooking">Confirm Booking</button>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        © 2025 Movie Booking Management System. All rights reserved.
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const movieSelect = document.getElementById('movie');
    const timeSelect = document.getElementById('time');
    const dateInput = document.getElementById('date');
    const ticketQuantity = document.getElementById('quantity');
    const seatNumberInput = document.getElementById('seat_number');
    const totalAmountInput = document.getElementById('total_amount');
    const seats = document.querySelectorAll('.seat');
    const selectedSeatsSpan = document.getElementById('selectedSeats');
    const totalAmountSpan = document.getElementById('totalAmount');
    const confirmBookingBtn = document.getElementById('confirmBooking');
    const modalMovieTitle = document.getElementById('modalMovieTitle').querySelector('span');
    const modalDate = document.getElementById('modalDate');
    const modalTime = document.getElementById('modalTime');
    const modalTicketQuantity = document.getElementById('modalTicketQuantity');

    let selectedSeats = [];
    let currentPricePerSeat = 0;

    // Format time with AM/PM for display
    function formatTime(time) {
        const [hours, minutes] = time.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const formattedHour = hour % 12 || 12;
        return `${formattedHour}:${minutes} ${ampm}`;
    }

    // Normalize time to 24-hour format for API
    function normalizeTime(time) {
        const [hourMinute, period] = time.split(' ');
        let [hours, minutes] = hourMinute.split(':');
        hours = parseInt(hours);
        if (period === 'PM' && hours !== 12) hours += 12;
        if (period === 'AM' && hours === 12) hours = 0;
        return `${hours.toString().padStart(2, '0')}:${minutes}`;
    }

    // Update time, date, and price when movie is selected
    movieSelect.addEventListener('change', function() {
        const selectedMovie = this.value;
        timeSelect.innerHTML = '<option value="">Select Show Time</option>';
        dateInput.value = '';
        dateInput.min = '';
        dateInput.max = '';
        currentPricePerSeat = 0;

        if (selectedMovie && movieData[selectedMovie]) {
            const showTimes = movieData[selectedMovie].showing_times;
            showTimes.forEach(function(time) {
                const option = document.createElement('option');
                option.value = time; // Store original 24-hour format
                option.textContent = formatTime(time); // Display in AM/PM
                timeSelect.appendChild(option);
            });

            dateInput.min = movieData[selectedMovie].start_showing_days;
            dateInput.max = movieData[selectedMovie].end_showing_days;
            currentPricePerSeat = movieData[selectedMovie].price;
        } else if (selectedMovie) {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'No show times available';
            timeSelect.appendChild(option);
        }
    });

    // Fetch booked seats from the server
    async function fetchBookedSeats(movie, date, time) {
        try {
            const normalizedTime = time; // Use original 24-hour format
            const response = await fetch(`/booked-seats?movie=${encodeURIComponent(movie)}&date=${date}&time=${encodeURIComponent(normalizedTime)}`);
            if (!response.ok) {
                throw new Error('Failed to fetch booked seats');
            }
            const data = await response.json();
            return data.booked_seats || [];
        } catch (error) {
            console.error('Error fetching booked seats:', error);
            alert('Unable to load booked seats. Please try again.');
            return [];
        }
    }

    // Open modal and populate details
    document.querySelector('[data-bs-target="#seatSelectionModal"]').addEventListener('click', async function() {
        if (!movieSelect.value || !dateInput.value || !timeSelect.value || !ticketQuantity.value) {
            alert('Please fill out all fields before selecting seats!');
            return;
        }

        modalMovieTitle.textContent = movieSelect.value;
        modalDate.textContent = dateInput.value;
        modalTime.textContent = formatTime(timeSelect.value);
        modalTicketQuantity.textContent = ticketQuantity.value;

        // Reset previous selections
        selectedSeats = [];
        selectedSeatsSpan.textContent = '';
        totalAmountSpan.textContent = '0';

        // Fetch booked seats
        const bookedSeats = await fetchBookedSeats(movieSelect.value, dateInput.value, timeSelect.value);

        // Update seat statuses
        seats.forEach(seat => {
            seat.classList.remove('selected', 'occupied', 'available');
            const seatId = seat.getAttribute('data-seat');
            if (bookedSeats.includes(seatId)) {
                seat.classList.add('occupied');
            } else {
                seat.classList.add('available');
            }
        });
    });

    // Seat selection logic
    seats.forEach(seat => {
        seat.addEventListener('click', function() {
            if (this.classList.contains('occupied')) return;

            const seatId = this.getAttribute('data-seat');
            const maxSeats = parseInt(ticketQuantity.value);

            if (selectedSeats.includes(seatId)) {
                selectedSeats = selectedSeats.filter(s => s !== seatId);
                this.classList.remove('selected');
                this.classList.add('available');
            } else if (selectedSeats.length < maxSeats) {
                selectedSeats.push(seatId);
                this.classList.add('selected');
                this.classList.remove('available');
            } else {
                alert(`You can only select ${maxSeats} seat(s) based on your ticket quantity!`);
                return;
            }

            selectedSeatsSpan.textContent = selectedSeats.join(', ');
            totalAmountSpan.textContent = selectedSeats.length * currentPricePerSeat;
        });
    });

    // Confirm booking and update form
    confirmBookingBtn.addEventListener('click', function() {
        if (selectedSeats.length === 0) {
            alert('Please select at least one seat!');
            return;
        }

        if (selectedSeats.length !== parseInt(ticketQuantity.value)) {
            alert(`Please select exactly ${ticketQuantity.value} seat(s) to match your ticket quantity!`);
            return;
        }

        seatNumberInput.value = selectedSeats.join(',');
        totalAmountInput.value = selectedSeats.length * currentPricePerSeat;
        bootstrap.Modal.getInstance(document.getElementById('seatSelectionModal')).hide();
    });
});
</script>
</body>
</html>