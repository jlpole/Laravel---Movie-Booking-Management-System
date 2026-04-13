<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Management - Cinema Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: url('{{ asset("images/v.jpg") }}') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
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

        .main-content {
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 20px;
        }

        .table-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.6);
            position: relative;
            border: 2px solid #FFD700;
            animation: glowBorder 2s ease-in-out infinite;
        }

        @keyframes glowBorder {
            0%, 100% { box-shadow: 0 0 20px rgba(255, 215, 0, 0.6); }
            50% { box-shadow: 0 0 40px rgba(255, 215, 0, 0.9); }
        }

        .table-container::before {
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

        h2 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            color: #FFD700;
            text-shadow: 0 0 20px #FFD700, 0 0 30px #FFD700;
            letter-spacing: 3px;
            margin-bottom: 20px;
            text-align: center;
            animation: marqueeGlow 3s ease-in-out infinite;
        }

        @keyframes marqueeGlow {
            0%, 100% { text-shadow: 0 0 20px #FFD700; }
            50% { text-shadow: 0 0 40px #FFD700; }
        }

        .table-scroll-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            width: 100%;
            display: block; /* Changed from flex to block for better centering */
        }

        .table {
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            min-width: 1600px; /* Forces horizontal scroll */
            max-width: 1300px; /* Matches container width */
            margin: 0 auto; /* Centers the table */
            width: 100%;
        }

        .table thead {
            background: linear-gradient(45deg, #FFD700, #DAA520);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 12px;
            letter-spacing: 1px;
            color: #0a0a0a;
        }

        .table tbody tr {
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(255, 215, 0, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.5);
        }

        .table th, .table td {
            font-size: 12px;
            padding: 5px;
            vertical-align: middle;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            border: 1px solid rgba(255, 215, 0, 0.4);
        }

        .movie-poster {
            width: 50px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }

        .showing-times .badge {
            background: #FFD700;
            color: #0a0a0a;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            margin-right: 4px;
            margin-bottom: 2px;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 10px;
        }

        .btn-primary {
            background: #FFD700;
            border: none;
            color: #0a0a0a;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1rem;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #DAA520;
            box-shadow: 0 0 15px #FFD700;
            transform: scale(1.05);
        }

        .btn-success {
            background: #00cc99;
            color: #0a0a0a;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1rem;
            border-radius: 8px;
        }

        .btn-success:hover {
            background: #009977;
            box-shadow: 0 0 15px #00cc99;
            transform: scale(1.05);
        }

        .btn-danger {
            background: #dc3545;
            color: #ffffff;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1rem;
            border-radius: 8px;
        }

        .btn-danger:hover {
            background: #b02a37;
            box-shadow: 0 0 15px #dc3545;
            transform: scale(1.05);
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

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid #FFD700;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 15px #FFD700;
            border-color: #FFD700;
        }

        .form-label {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
            color: #FFD700;
            text-shadow: 0 0 8px #FFD700;
            margin-bottom: 8px;
        }

        .form-control::placeholder {
            color: #ffffff;
            opacity: 0.7;
            font-weight: 500;
        }

        .btn-close {
            filter: invert(0);
            background: none;
            font-size: 1rem;
        }

        .modal-footer {
            border-top: none;
            padding: 15px;
        }

        .fa-plus, .fa-edit {
            margin-right: 5px;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-dialog {
            max-width: 900px;
        }

        .modal-body .row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .modal-body .col-md-6 {
            flex: 1;
            min-width: 300px;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.9);
            color: #ffffff;
            border: 1px solid #dc3545;
            border-radius: 8px;
        }

        .input-group .btn {
            padding: 8px;
        }

        .showing-times {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        @media (max-width: 768px) {
            .main-content {
                width: 95%;
                padding: 10px;
            }
            
            .table th, .table td {
                font-size: 10px;
                padding: 3px;
            }

            .movie-poster {
                width: 40px;
                height: 50px;
            }

            .showing-times .badge {
                margin-bottom: 2px;
                font-size: 8px;
                padding: 3px 6px;
            }

            .modal-dialog {
                max-width: 90%;
            }
        }
    </style>
</head>
<body>
@include('admin.sidebar')

@if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            Swal.fire({
                title: "{{ session('success') }}",
                icon: "success",
                draggable: true,
                background: '#1a1a1a',
                color: '#ffffff',
                confirmButtonColor: '#FFD700',
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif

<div class="main-content" id="mainContent">
    <div class="table-container">
        <div class="table-header d-flex justify-content-between align-items-center mb-3">
            <h2>MOVIE MANAGEMENT</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMovieModal">
                <i class="fas fa-plus"></i> ADD MOVIE
            </button>
        </div>

        <div class="table-scroll-wrapper">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>MOVIE ID</th>
                        <th>POSTER</th>
                        <th>MOVIE TITLE</th>
                        <th>DESCRIPTION</th>
                        <th>DURATION</th>
                        <th>START SHOWING</th>
                        <th>END SHOWING</th>
                        <th>SHOWING TIMES</th>
                        <th>MOVIE PRICE</th>
                        <th>MOVIE STATUS</th>
                        <th>TRAILER VIDEO</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($movies as $movie)
                    <tr>
                        <td>{{ $movie->movie_id }}</td>
                        <td>
                            @if($movie->movie_image)
                                <img src="{{ asset('storage/' . $movie->movie_image) }}" class="movie-poster">
                            @else
                                No Image
                            @endif
                        </td>
                        <td>{{ $movie->movie_name }}</td>
                        <td>{{ $movie->movie_description }}</td>
                        <td>{{ $movie->duration }} mins</td>
                        <td>{{ date('Y-m-d', strtotime($movie->start_showing_days)) }}</td>
                        <td>{{ date('Y-m-d', strtotime($movie->end_showing_days)) }}</td>
                        <td>
                            @if($movie->showing_times && is_array($movie->showing_times))
                                <div class="showing-times">
                                    @php
                                        $formattedTimes = array_map(function($time) {
                                            $timeParts = explode(':', $time);
                                            $hours = intval($timeParts[0]);
                                            $minutes = $timeParts[1];
                                            $period = $hours >= 12 ? 'PM' : 'AM';
                                            $hours = $hours % 12;
                                            $hours = $hours ? $hours : 12;
                                            return sprintf('%d:%02d %s', $hours, intval($minutes), $period);
                                        }, $movie->showing_times);
                                    @endphp
                                    @foreach($formattedTimes as $time)
                                        <span class="badge">{{ $time }}</span>
                                    @endforeach
                                </div>
                            @else
                                No Times
                            @endif
                        </td>
                        <td>{{ $movie->price }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($movie->status)) }}</td>
                        <td>
                            @if($movie->trailer_video)
                                <video width="140" height="80" controls>
                                    <source src="{{ asset('storage/' . $movie->trailer_video) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @else
                                No Trailer
                            @endif
                        </td>
                        <td class="actions-column">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-primary btn-sm edit-movie-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editMovieModal{{ $movie->movie_id }}"
                                    data-id="{{ $movie->movie_id }}"
                                    data-name="{{ $movie->movie_name }}"
                                    data-description="{{ $movie->movie_description }}"
                                    data-start="{{ $movie->start_showing_days }}"
                                    data-end="{{ $movie->end_showing_days }}"
                                    data-duration="{{ $movie->duration }}"
                                    data-price="{{ $movie->price }}"
                                    data-status="{{ $movie->status }}"
                                    data-image="{{ $movie->movie_image }}"
                                    data-trailer="{{ $movie->trailer_video }}"
                                    data-showing-times="{{ json_encode($movie->showing_times) }}">
                                    <i class="fas fa-edit"></i> UPDATE
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Movie Modal -->
<div class="modal fade" id="addMovieModal" tabindex="-1" aria-labelledby="addMovieModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ADD NEW MOVIE</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.movies.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="movie_name" class="form-label">MOVIE NAME</label>
                                <input type="text" class="form-control" name="movie_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="movie_description" class="form-label">DESCRIPTION</label>
                                <textarea class="form-control" name="movie_description" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">MOVIE PRICE</label>
                                <input type="number" class="form-control" name="price" min="0" max="600" required>
                            </div>
                            <div class="mb-3">
                                <label for="genre" class="form-label">GENRE</label>
                                <input type="text" class="form-control" name="genre" required>
                            </div>
                            <div class="mb-3">
                                <label for="duration" class="form-label">DURATION (MINUTES)</label>
                                <input type="number" class="form-control" name="duration" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_showing_days" class="form-label">START SHOWING</label>
                                <input type="date" class="form-control" id="start_showing_days" name="start_showing_days" required>
                            </div>
                            <div class="mb-3">
                                <label for="end_showing_days" class="form-label">END SHOWING</label>
                                <input type="date" class="form-control" id="end_showing_days" name="end_showing_days" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">SHOWING TIMES</label>
                                <div id="showingTimesContainer">
                                    <div class="input-group mb-2">
                                        <input type="time" class="form-control showing-time-input" name="showing_times[]" required>
                                        <button type="button" class="btn btn-success add-time-btn">+</button>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="movie_image" class="form-label">MOVIE POSTER</label>
                                <input type="file" class="form-control" name="movie_image" accept="image/*" required>
                            </div>
                            <div class="mb-3">
                                <label for="trailer_video" class="form-label">TRAILER VIDEO</label>
                                <input type="file" class="form-control" name="trailer_video" accept="video/*" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCEL</button>
                        <button type="submit" class="btn btn-success">ADD MOVIE</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Movie Modal -->
@foreach ($movies as $movie)
<div class="modal fade" id="editMovieModal{{ $movie->movie_id }}" tabindex="-1" aria-labelledby="editMovieModalLabel{{ $movie->movie_id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">EDIT MOVIE STATUS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.movies.update', $movie->movie_id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="movie_id" value="{{ $movie->movie_id }}">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">MOVIE TITLE</label>
                                <input type="text" class="form-control" value="{{ $movie->movie_name }}" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">DESCRIPTION</label>
                                <textarea class="form-control" disabled>{{ $movie->movie_description }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">START SHOWING</label>
                                <input type="text" class="form-control" value="{{ $movie->start_showing_days ? date('Y-m-d', strtotime($movie->start_showing_days)) : 'N/A' }}" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">END SHOWING</label>
                                <input type="text" class="form-control" value="{{ $movie->end_showing_days ? date('Y-m-d', strtotime($movie->end_showing_days)) : 'N/A' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">DURATION</label>
                                <input type="text" class="form-control" value="{{ $movie->duration }} mins" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">MOVIE PRICE</label>
                                <input type="text" class="form-control" name="price" value="{{ $movie->price }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">SHOWING TIMES</label>
                                <div id="showingTimesContainer{{ $movie->movie_id }}">
                                    @php
                                        $times = $movie->showing_times ?? [];
                                    @endphp
                                    @foreach($times as $index => $time)
                                        <div class="input-group mb-2">
                                            <input type="time" class="form-control showing-time-input" name="showing_times[]" value="{{ $time }}" required>
                                            @if($index === 0)
                                                <button type="button" class="btn btn-success add-time-btn">+</button>
                                            @else
                                                <button type="button" class="btn btn-danger remove-time-btn">-</button>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">MOVIE STATUS</label>
                                <select class="form-control" name="movie_status">
                                    <option value="showing" {{ $movie->status == 'showing' ? 'selected' : '' }}>Showing</option>
                                    <option value="not_showing" {{ $movie->status == 'not_showing' ? 'selected' : '' }}>Not Showing</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CLOSE</button>
                        <button type="submit" class="btn btn-success">UPDATE STATUS</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to add a new showing time input
    function addTimeInput(container) {
        const newInputGroup = document.createElement('div');
        newInputGroup.className = 'input-group mb-2';
        newInputGroup.innerHTML = `
            <input type="time" class="form-control showing-time-input" name="showing_times[]" required>
            <button type="button" class="btn btn-danger remove-time-btn">-</button>
        `;
        container.appendChild(newInputGroup);
        
        newInputGroup.querySelector('.remove-time-btn').addEventListener('click', function() {
            if (container.querySelectorAll('.input-group').length > 1) {
                newInputGroup.remove();
            }
        });
    }

    // Handle add/remove showing times
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-time-btn')) {
            const container = e.target.closest('[id*="showingTimesContainer"]');
            addTimeInput(container);
        }
        
        if (e.target.classList.contains('remove-time-btn')) {
            const container = e.target.closest('[id*="showingTimesContainer"]');
            const inputGroups = container.querySelectorAll('.input-group');
            if (inputGroups.length > 1) {
                e.target.closest('.input-group').remove();
            }
        }
    });

    // Prevent duplicate showing times
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('showing-time-input')) {
            const container = e.target.closest('[id*="showingTimesContainer"]');
            const timeInputs = container.querySelectorAll('.showing-time-input');
            const times = Array.from(timeInputs).map(input => input.value).filter(val => val);
            
            const uniqueTimes = new Set(times);
            if (uniqueTimes.size !== times.length) {
                Swal.fire({
                    icon: 'error',
                    title: 'Duplicate Time',
                    text: 'You cannot add the same showing time multiple times.',
                    background: '#1a1a1a',
                    color: '#ffffff',
                    confirmButtonColor: '#FFD700'
                });
                e.target.value = '';
            }
        }
    });

    // Sidebar toggle functionality
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.getElementById('mainContent');
    const toggleButton = document.querySelector('.toggle-sidebar-btn');

    if (toggleButton) {
        toggleButton.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
        });
    }

    // Restrict past dates for start_showing_days and end_showing_days
    const addMovieModal = document.getElementById('addMovieModal');
    addMovieModal.addEventListener('show.bs.modal', function () {
        const startShowingInput = document.getElementById('start_showing_days');
        const endShowingInput = document.getElementById('end_showing_days');
        const today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format

        // Set min date for start_showing_days to today
        startShowingInput.setAttribute('min', today);

        // Initially set min date for end_showing_days to today
        endShowingInput.setAttribute('min', today);

        // Update end_showing_days min when start_showing_days changes
        startShowingInput.addEventListener('change', function () {
            endShowingInput.setAttribute('min', startShowingInput.value);
            if (endShowingInput.value && endShowingInput.value < startShowingInput.value) {
                endShowingInput.value = startShowingInput.value; // Reset if invalid
            }
        });
    });
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>