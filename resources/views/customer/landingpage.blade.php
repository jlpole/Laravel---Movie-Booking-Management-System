<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Magic - Movie Ticket Booking System</title>
    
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

        .hero {
            padding: 120px 0 80px;
            text-align: center;
        }

        .hero h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 5rem;
            color: #FFD700;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
            letter-spacing: 5px;
            margin-bottom: 20px;
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 10px #FFD700, 0 0 20px rgba(255, 215, 0, 0.5);
            }
            to {
                text-shadow: 0 0 20px #FFD700, 0 0 30px rgba(255, 215, 0, 0.8), 0 0 40px rgba(255, 215, 0, 0.6);
            }
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
            color: #E6E6FA;
        }

        .movie-card {
            background: rgba(26, 26, 26, 0.8);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 215, 0, 0.3);
            margin-bottom: 30px;
        }

        .movie-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5);
            border-color: #FFD700;
        }

        .movie-card img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .movie-card .card-body {
            padding: 20px;
        }

        .movie-card h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            color: #FFD700;
            margin-bottom: 10px;
        }

        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            color: #FFD700;
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 3px;
            background: #FFD700;
            margin: 15px auto;
        }

        .feature-box {
            text-align: center;
            padding: 30px 20px;
            background: rgba(26, 26, 26, 0.7);
            border-radius: 10px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .feature-box:hover {
            transform: translateY(-10px);
            border-color: #FFD700;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .feature-box i {
            font-size: 3rem;
            color: #FFD700;
            margin-bottom: 20px;
        }

        .feature-box h3 {
            font-family: 'Bebas Neue', sans-serif;
            color: #FFD700;
            margin-bottom: 15px;
        }

        .testimonial {
            background: rgba(26, 26, 26, 0.7);
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #FFD700;
        }

        .testimonial .quote {
            font-style: italic;
            margin-bottom: 20px;
        }

        .testimonial .author {
            font-weight: 700;
            color: #FFD700;
        }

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

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: #FFD700;
            color: #0a0a0a !important;
            transform: translateY(-5px);
        }

        .copyright {
            border-top: 1px solid rgba(255, 215, 0, 0.3);
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
        }

        .countdown {
            background: rgba(26, 26, 26, 0.8);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 40px;
            border: 1px solid #FFD700;
        }

        .countdown h3 {
            font-family: 'Bebas Neue', sans-serif;
            color: #FFD700;
            margin-bottom: 15px;
        }

        .countdown-timer {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .countdown-item {
            background: rgba(255, 215, 0, 0.1);
            padding: 10px 15px;
            border-radius: 5px;
            min-width: 70px;
        }

        .countdown-number {
            font-size: 2rem;
            font-weight: 700;
            color: #FFD700;
        }

        .countdown-label {
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .modal-content {
            background: rgba(26, 26, 26, 0.95);
            border: 3px solid #FFD700;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.7);
        }

        .modal-header {
            background: #FFD700;
            border-bottom: none;
            border-radius: 12px 12px 0 0;
            color: #0a0a0a;
        }

        .modal-title {
            font-family: 'Bebas Neue', sans-serif;
            color: #0a0a0a;
            text-shadow: 0 0 10px #ffffff;
        }

        .modal-footer {
            border-top: none;
        }

        .form-control {
            background: rgba(255, 215, 0, 0.1);
            border: 2px solid #FFD700;
            color: #E6E6FA;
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
        }

        .seat-grid {
            display: grid;
            grid-template-columns: repeat(10, 40px);
            gap: 5px;
            justify-content: center;
        }

        .seat {
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .seat.available {
            background: #00cc99;
            border: 2px solid #00cc99;
            color: #0a0a0a;
        }

        .seat.available:hover {
            background: #009977;
            box-shadow: 0 0 10px #00cc99;
        }

        .seat.selected {
            background: #FFD700;
            border: 2px solid #FFD700;
            color: #0a0a0a;
        }

        .seat.selected:hover {
            background: #DAA520;
            box-shadow: 0 0 10px #FFD700;
        }

        .seat.occupied {
            background: #dc3545;
            border: 2px solid #dc3545;
            color: #ffffff;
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
            color: #E6E6FA;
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
            .hero h1 {
                font-size: 3rem;
            }
            
            .hero p {
                font-size: 1rem;
                padding: 0 15px;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .countdown-timer {
                flex-wrap: wrap;
            }

            .seat-grid {
                grid-template-columns: repeat(5, 40px);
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
            <a class="navbar-brand" href="#">CINEMA MAGIC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#movies">Movies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <div class="ms-lg-3 mt-3 mt-lg-0">
                    @if(auth()->check())
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-gold">Dashboard</a>
                    @else
                        <a href="{{ route('auth.login') }}" class="btn btn-gold">Login / Register</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h1>YOUR TICKET TO MAGIC</h1>
            <p>Book tickets for the latest blockbusters in stunning clarity with our premium cinema experience. Choose your favorite movie, select seats, and enjoy the show!</p>
            <button class="btn btn-gold btn-lg" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Now</button>
            
            <!-- Countdown to next show -->
            <div class="countdown mt-5">
                <h3>Next Show Starts In:</h3>
                <div class="countdown-timer">
                    <div class="countdown-item">
                        <div class="countdown-number" id="days">00</div>
                        <div class="countdown-label">Days</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="hours">00</div>
                        <div class="countdown-label">Hours</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="minutes">00</div>
                        <div class="countdown-label">Minutes</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="seconds">00</div>
                        <div class="countdown-label">Seconds</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Now Showing Section -->
    <section class="py-5 bg-dark bg-opacity-50" id="movies">
        <div class="container">
            <h2 class="section-title">NOW SHOWING</h2>
            <div class="row">
                @if($movies->isEmpty())
                    <div class="col-12 text-center">
                        <p class="text-muted">No movies are currently showing. Check back soon!</p>
                    </div>
                @else
                    @foreach($movies as $movie)
                        <div class="col-md-4">
                            <div class="movie-card">
                                <img src="{{ $movie->movie_image ? asset('storage/' . $movie->movie_image) : 'https://via.placeholder.com/300x400?text=No+Image' }}" alt="{{ $movie->movie_name }} Poster" class="img-fluid">
                                <div class="card-body">
                                    <h3>{{ strtoupper($movie->movie_name) }}</h3>
                                    <p class="text-muted">
                                        {{ $movie->genre }} | 
                                        {{ floor($movie->duration / 60) }}h {{ $movie->duration % 60 }}m | 
                                        PG-13
                                    </p>
                                    <p><strong>Description:</strong> {{ Str::limit($movie->movie_description, 100) }}</p>
                                    <p><strong>Price:</strong> ₱{{ number_format($movie->price, 2) }}</p>
                                    <p><strong>Showing Times:</strong>
                                        @if($movie->showing_times && is_array($movie->showing_times))
                                            @foreach($movie->showing_times as $time)
                                                @php
                                                    $timeParts = explode(':', $time);
                                                    $hours = intval($timeParts[0]);
                                                    $minutes = $timeParts[1];
                                                    $period = $hours >= 12 ? 'PM' : 'AM';
                                                    $hours = $hours % 12;
                                                    $hours = $hours ? $hours : 12;
                                                    $formattedTime = sprintf('%d:%02d %s', $hours, intval($minutes), $period);
                                                @endphp
                                                <span class="badge bg-warning text-dark me-1 mb-1">{{ $formattedTime }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">No times available</span>
                                        @endif
                                    </p>
                                    <p><strong>Showing From:</strong> {{ \Carbon\Carbon::parse($movie->start_showing_days)->format('M d, Y') }}</p>
                                    <p><strong>Showing Until:</strong> {{ \Carbon\Carbon::parse($movie->end_showing_days)->format('M d, Y') }}</p>
                                    @if($movie->trailer_video)
                                        <p><strong>Trailer:</strong></p>
                                        <video width="100%" height="150" controls class="mb-3">
                                            <source src="{{ asset('storage/' . $movie->trailer_video) }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    @else
                                        <p><strong>Trailer:</strong> <span class="text-muted">No trailer available</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('auth.login') }}" class="btn btn-gold">View All Movies</a>
            </div>
        </div>
    </section>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingModalLabel">🎟 Book Your Tickets</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
    <form id="bookingForm" action="{{ route('customer.bookstore') }}" method="POST">
        @csrf
        <input type="hidden" name="user_id" value="{{ auth()->check() ? auth()->user()->user_id : '' }}">
        <input type="hidden" name="seat_number" id="selected-seats">
        <input type="hidden" name="total_amount" id="total-amount">
        <div class="mb-3">
            <label for="movie_id" class="form-label">Select Movie</label>
            <select class="form-control" id="movie_id" name="movie" required>
                <option value="">Choose a movie</option>
                @foreach($movies as $movie)
                    <option value="{{ $movie->movie_name }}"
                            data-price="{{ $movie->price }}"
                            data-showing-times="{{ json_encode($movie->showing_times) }}"
                            data-image="{{ $movie->movie_image ? asset('storage/' . $movie->movie_image) : 'https://via.placeholder.com/300x400?text=No+Image' }}">
                        {{ $movie->movie_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="showtime" class="form-label">Select Showtime</label>
            <select class="form-control" id="showtime" name="time" required>
                <option value="">Choose a time</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" required>
        </div>
        <div class="mb-3">
            <label for="ticket_quantity" class="form-label">No. of Tickets</label>
            <input type="number" class="form-control" id="ticket_quantity" name="ticket_quantity" min="1" max="10" value="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Select Seats</label>
            <div class="seat-status-legend">
                <span class="occupied"><i class="fas fa-chair me-1"></i> Occupied</span>
                <span class="available"><i class="fas fa-chair me-1"></i> Available</span>
            </div>
            <div class="seat-grid" id="seat-grid">
                @foreach(['A', 'B', 'C'] as $row)
                    @for($i = 1; $i <= 10; $i++)
                        <div class="seat available" data-seat="{{ $row }}{{ $i }}">{{ $row }}{{ $i }}</div>
                    @endfor
                @endforeach
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Selected Seats</label>
            <p id="selected-seats-display" class="text-warning">None</p>
        </div>
        <div class="mb-3">
            <label class="form-label">Total Price</label>
            <p id="total-price" class="text-warning">₱0.00</p>
        </div>
    </form>
</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-gold" id="confirm-booking">Confirm Booking</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="py-5" id="features">
        <div class="container">
            <h2 class="section-title">WHY CHOOSE US</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-ticket-alt"></i>
                        <h3>Easy Booking</h3>
                        <p>Book your tickets in just a few clicks. Select your preferred seats and get instant confirmation.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-couch"></i>
                        <h3>Premium Seats</h3>
                        <p>Enjoy our luxurious recliner seats with extra legroom and the best views in the house.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-film"></i>
                        <h3>4K Projection</h3>
                        <p>Experience crystal-clear images with our state-of-the-art 4K laser projection systems.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-utensils"></i>
                        <h3>Gourmet Snacks</h3>
                        <p>Enjoy a wide selection of gourmet snacks and beverages delivered to your seat.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-gift"></i>
                        <h3>Loyalty Rewards</h3>
                        <p>Earn points with every purchase and redeem them for free tickets and concessions.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-money-bill-wave"></i>
                        <h3>Best Prices</h3>
                        <p>We offer competitive pricing with special discounts for students and seniors.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5 bg-dark bg-opacity-50" id="testimonials">
        <div class="container">
            <h2 class="section-title">WHAT OUR CUSTOMERS SAY</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial">
                        <div class="quote">
                            "The seat selection feature is amazing! I love being able to choose exactly where I want to sit before arriving at the theater."
                        </div>
                        <div class="author">- Sarah J.</div>
                        <div class="stars">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial">
                        <div class="quote">
                            "Booking through this system saved me so much time. No more waiting in long lines at the box office!"
                        </div>
                        <div class="author">- Michael T.</div>
                        <div class="stars">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial">
                        <div class="quote">
                            "The mobile tickets are so convenient. Just scan and go! Plus the theater itself is always immaculate."
                        </div>
                        <div class="author">- Emily R.</div>
                        <div class="stars">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5" id="contact">
        <div class="container">
            <h2 class="section-title">GET IN TOUCH</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <h4 class="text-gold">CINEMA MAGIC</h4>
                        <p>123 Movie Lane, Entertainment District<br>
                        Cityville, CV 12345</p>
                        <p><i class="fas fa-phone me-2"></i> (123) 456-7890</p>
                        <p><i class="fas fa-envelope me-2"></i> info@cinemamagic.com</p>
                    </div>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-6">
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control bg-transparent text-white" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control bg-transparent text-white" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control bg-transparent text-white" placeholder="Subject">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control bg-transparent text-white" rows="4" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold">Send Message</button>
                    </form>
                </div>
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
                        <li><a href="#home">Home</a></li>
                        <li><a href="#movies">Movies</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#testimonials">Reviews</a></li>
                        <li><a href="#contact">Contact</a></li>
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
    // Countdown timer for next show
    function updateCountdown() {
        const now = new Date();
        const nextFriday = new Date();
        nextFriday.setDate(now.getDate() + (5 + 7 - now.getDay()) % 7);
        nextFriday.setHours(19, 0, 0, 0);
        if (now > nextFriday) {
            nextFriday.setDate(nextFriday.getDate() + 7);
        }
        const diff = nextFriday - now;
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        document.getElementById('days').textContent = days.toString().padStart(2, '0');
        document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
        document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
        document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
    }
    setInterval(updateCountdown, 1000);
    updateCountdown();

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Booking modal logic
    const movieSelect = document.getElementById('movie_id');
    const showtimeSelect = document.getElementById('showtime');
    const dateInput = document.getElementById('date');
    const ticketQuantity = document.getElementById('ticket_quantity');
    const seatGrid = document.getElementById('seat-grid');
    const selectedSeatsDisplay = document.getElementById('selected-seats-display');
    const selectedSeatsInput = document.getElementById('selected-seats');
    const totalPriceDisplay = document.getElementById('total-price');
    const confirmBookingBtn = document.getElementById('confirm-booking');
    let selectedSeats = [];

    // Populate showtimes when movie is selected
    movieSelect.addEventListener('change', function() {
        showtimeSelect.innerHTML = '<option value="">Choose a time</option>';
        const selectedOption = this.options[this.selectedIndex];
        const showingTimes = selectedOption.dataset.showingTimes ? JSON.parse(selectedOption.dataset.showingTimes) : [];
        showingTimes.forEach(time => {
            const [hours, minutes] = time.split(':');
            const period = parseInt(hours) >= 12 ? 'PM' : 'AM';
            const displayHours = parseInt(hours) % 12 || 12;
            const formattedTime = `${displayHours}:${minutes} ${period}`;
            const option = document.createElement('option');
            option.value = time;
            option.textContent = formattedTime;
            showtimeSelect.appendChild(option);
        });
        resetSeats();
        updateSeats();
    });

    // Update seats when showtime, date, or ticket quantity changes
    showtimeSelect.addEventListener('change', () => { resetSeats(); updateSeats(); });
    dateInput.addEventListener('change', () => { resetSeats(); updateSeats(); });
    ticketQuantity.addEventListener('change', () => { resetSeats(); updateSeats(); });

    function resetSeats() {
        selectedSeats = [];
        selectedSeatsDisplay.textContent = 'None';
        selectedSeatsInput.value = '';
        document.querySelectorAll('.seat').forEach(seat => {
            seat.classList.remove('selected');
            if (!seat.classList.contains('occupied')) {
                seat.classList.add('available');
            }
        });
        updateTotalPrice();
    }

    function updateSeats() {
        const movieName = movieSelect.value;
        const showtime = showtimeSelect.value;
        const date = dateInput.value;

        if (movieName && showtime && date) {
            const url = `{{ route("booked.seats") }}?movie=${encodeURIComponent(movieName)}&date=${date}&time=${encodeURIComponent(showtime)}`;
            fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                const occupiedSeats = data.booked_seats || [];
                document.querySelectorAll('.seat').forEach(seat => {
                    seat.classList.remove('occupied', 'selected', 'available');
                    if (occupiedSeats.includes(seat.dataset.seat)) {
                        seat.classList.add('occupied');
                    } else {
                        seat.classList.add('available');
                    }
                });
                selectedSeats = [];
                selectedSeatsDisplay.textContent = 'None';
                selectedSeatsInput.value = '';
                updateTotalPrice();
            })
            .catch(error => {
                console.error('Error fetching seats:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Unable to load seat availability. Please try again.',
                    icon: 'error',
                    background: 'rgba(26, 26, 26, 0.95)',
                    color: '#E6E6FA',
                    confirmButtonColor: '#FFD700'
                });
            });
        }
    }

    // Seat selection logic
    seatGrid.addEventListener('click', function(e) {
        const seat = e.target.closest('.seat');
        if (!seat || seat.classList.contains('occupied')) return;

        const seatId = seat.dataset.seat;
        const maxSeats = parseInt(ticketQuantity.value);

        if (selectedSeats.includes(seatId)) {
            selectedSeats = selectedSeats.filter(s => s !== seatId);
            seat.classList.remove('selected');
            seat.classList.add('available');
        } else if (selectedSeats.length < maxSeats) {
            selectedSeats.push(seatId);
            seat.classList.add('selected');
            seat.classList.remove('available');
        } else {
            Swal.fire({
                title: 'Seat Limit',
                text: `You can only select ${maxSeats} seat(s) based on your ticket quantity!`,
                icon: 'warning',
                background: 'rgba(26, 26, 26, 0.95)',
                color: '#E6E6FA',
                confirmButtonColor: '#FFD700',
                customClass: {
                    title: 'font-family-bebas text-warning',
                    content: 'font-family-montserrat'
                }
            });
            return;
        }

        selectedSeatsDisplay.textContent = selectedSeats.length ? selectedSeats.join(', ') : 'None';
        selectedSeatsInput.value = selectedSeats.join(',');
        updateTotalPrice();
    });

    // Update total price
    function updateTotalPrice() {
        const selectedOption = movieSelect.options[movieSelect.selectedIndex];
        const price = selectedOption ? parseFloat(selectedOption.dataset.price || 0) : 0;
        const total = price * selectedSeats.length;
        totalPriceDisplay.textContent = '₱' + total.toFixed(2);
        document.getElementById('total-amount').value = total.toFixed(2);
    }

    // Confirm booking
    confirmBookingBtn.addEventListener('click', function() {
        const maxSeats = parseInt(ticketQuantity.value);
        @if(auth()->check())
            if (selectedSeats.length === 0) {
                Swal.fire({
                    title: 'No Seats Selected',
                    text: 'Please select at least one seat to proceed.',
                    icon: 'warning',
                    background: 'rgba(26, 26, 26, 0.95)',
                    color: '#E6E6FA',
                    confirmButtonColor: '#FFD700',
                    customClass: {
                        title: 'font-family-bebas text-warning',
                        content: 'font-family-montserrat'
                    }
                });
                return;
            }
            if (selectedSeats.length !== maxSeats) {
                Swal.fire({
                    title: 'Incorrect Seat Count',
                    text: `Please select exactly ${maxSeats} seat(s) to match your ticket quantity!`,
                    icon: 'warning',
                    background: 'rgba(26, 26, 26, 0.95)',
                    color: '#E6E6FA',
                    confirmButtonColor: '#FFD700',
                    customClass: {
                        title: 'font-family-bebas text-warning',
                        content: 'font-family-montserrat'
                    }
                });
                return;
            }
            Swal.fire({
                title: 'Confirm Booking',
                text: `Book ${selectedSeats.length} seat(s) for ${movieSelect.value} on ${dateInput.value} at ${showtimeSelect.options[showtimeSelect.selectedIndex].text}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Book!',
                background: 'rgba(26, 26, 26, 0.95)',
                color: '#E6E6FA',
                confirmButtonColor: '#FFD700',
                cancelButtonColor: '#DAA520',
                customClass: {
                    title: 'font-family-bebas text-warning',
                    content: 'font-family-montserrat'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('bookingForm').submit();
                }
            });
        @else
            Swal.fire({
                title: 'Account Required',
                text: 'You need an account to book a movie. Please login or register.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Login',
                cancelButtonText: 'Register',
                background: 'rgba(26, 26, 26, 0.95)',
                color: '#E6E6FA',
                confirmButtonColor: '#FFD700',
                cancelButtonColor: '#DAA520',
                customClass: {
                    title: 'font-family-bebas text-warning',
                    content: 'font-family-montserrat'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("auth.login") }}';
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.location.href = '{{ route("customer.register") }}';
                }
            });
        @endif
    });

    // Reopen modal if there are validation errors
    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            var bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
            bookingModal.show();
        });
    @endif
</script>
</body>
</html>