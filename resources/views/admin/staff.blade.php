<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management - Cinema Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        .main-content {
            margin-left: 260px; /* Adjust for sidebar */
            padding: 60px;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .table-container {
            background: rgba(0, 0, 0, 0.9);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.6);
            position: relative;
            overflow: hidden;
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
            font-size: 4rem;
            color: #FFD700;
            text-shadow: 0 0 20px #FFD700, 0 0 30px #FFD700;
            letter-spacing: 3px;
            margin-bottom: 40px;
            text-align: center;
            animation: marqueeGlow 3s ease-in-out infinite;
        }

        @keyframes marqueeGlow {
            0%, 100% { text-shadow: 0 0 20px #FFD700; }
            50% { text-shadow: 0 0 40px #FFD700; }
        }

        .table {
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .table thead {
            background: linear-gradient(45deg, #FFD700, #DAA520);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            letter-spacing: 2px;
            color: #0a0a0a;
        }

        .table tbody tr {
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(255, 215, 0, 0.2);
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(255, 215, 0, 0.4);
        }

        .table td, .table th {
            border: 1px solid rgba(255, 215, 0, 0.4);
            padding: 18px;
            vertical-align: middle;
        }

        .btn-primary {
            background: #FFD700;
            border: none;
            color: #0a0a0a;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            padding: 12px 24px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #DAA520;
            box-shadow: 0 0 20px #FFD700;
            transform: scale(1.1);
        }

        .btn-success {
            background: #00cc99;
            color: #0a0a0a;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            border-radius: 10px;
        }

        .btn-success:hover {
            background: #009977;
            box-shadow: 0 0 20px #00cc99;
            transform: scale(1.1);
        }

        .modal-content {
            background: linear-gradient(135deg, #1a1a1a, #2c003e);
            color: #ffffff;
            border: 3px solid #FFD700;
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.7);
        }

        .modal-header {
            background: #FFD700;
            border-bottom: none;
            border-radius: 20px 20px 0 0;
            color: #0a0a0a;
        }

        .modal-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            color: #0a0a0a;
            text-shadow: 0 0 10px #ffffff;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid #FFD700;
          
            font-size: 1.2rem;
            font-weight: 600;
            padding: 14px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 15px #FFD700;
            border-color: #FFD700;
        }

        .form-label {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            color: #FFD700;
            text-shadow: 0 0 8px #FFD700;
            margin-bottom: 10px;
        }

        .cinema-ticket {
            position: absolute;
            top: 20px;
            right: 20px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
            color: #FFD700;
            opacity: 0.8;
            transform: rotate(15deg);
            text-shadow: 0 0 5px #FFD700;
        }

        .btn-close {
            filter: invert(0);
            background: none;
            font-size: 1.2rem;
        }

        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-footer {
            border-top: none;
            padding: 20px;
        }

        .fa-user-plus, .fa-edit {
            margin-right: 10px;
        }

        .modal-body {
            padding: 30px;
        }

        .form-control::placeholder {
            color:rgb(255, 255, 255);
            opacity: 0.7;
            font-weight: 500;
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

<!-- Main Content -->
<div class="main-content">
    <div class="table-container position-relative">
        <div class="cinema-ticket">Cinema Admin Pass</div>
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2>STAFF MANAGEMENT</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                <i class="fas fa-user-plus"></i> ADD STAFF
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>FIRST NAME</th>
                        <th>LAST NAME</th>
                        <th>EMAIL</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staff as $member)
                    <tr>
                        <td>{{ $member->staff_id }}</td>
                        <td>{{ $member->staff_firstname }}</td>
                        <td>{{ $member->staff_lastname }}</td>
                        <td>{{ $member->user->username }}</td>
                        <td>{{ $member->status }}</td>
                        <td>
                            <button class="btn btn-primary view-details-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#staffDetailsModal"
                                data-id="{{ $member->staff_id }}"
                                data-firstname="{{ $member->staff_firstname }}"
                                data-lastname="{{ $member->staff_lastname }}"
                                data-email="{{ $member->user->username }}"
                                data-status="{{ $member->status }}">
                                <i class="fas fa-edit"></i> VIEW DETAILS
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- View & Update Staff Modal -->
<div class="modal fade" id="staffDetailsModal" tabindex="-1" aria-labelledby="staffDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staffDetailsModalLabel">UPDATE STAFF DETAILS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.staff.update') }}">
                    @csrf
                    <input type="hidden" id="staff_id" name="staff_id">

                    <div class="mb-4">
                        <label for="staff_firstname" class="form-label">FIRST NAME</label>
                        <input type="text" class="form-control" id="staff_firstname" name="staff_firstname" required disabled>
                    </div>

                    <div class="mb-4">
                        <label for="staff_lastname" class="form-label">LAST NAME</label>
                        <input type="text" class="form-control" id="staff_lastname" name="staff_lastname" required disabled>
                    </div>

                    <div class="mb-4">
                        <label for="staff_email" class="form-label">EMAIL</label>
                    <input type="email" class="form-control" id="staff_email" name="staff_email" disabled>
                </div>

                <div class="mb-4">
                    <label for="staff_status" class="form-label">STATUS</label>
                    <select class="form-control" id="staff_status" name="staff_status">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CLOSE</button>
                    <button type="submit" class="btn btn-success">UPDATE</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ADD NEW STAFF</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.storeCreateStaff') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="first_name" class="form-label">FIRST NAME</label>
                        <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                    </div>
                    <div class="mb-4">
                        <label for="last_name" class="form-label">LAST NAME</label>
                        <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                    </div>
                    <div class="mb-4">
                        <label for="username" class="form-label">USERNAME</label>
                        <input type="email" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">PASSWORD</label>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">CREATE STAFF</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let viewButtons = document.querySelectorAll(".view-details-btn");

    viewButtons.forEach(button => {
        button.addEventListener("click", function () {
            document.getElementById("staff_id").value = this.getAttribute("data-id");
            document.getElementById("staff_firstname").value = this.getAttribute("data-firstname");
            document.getElementById("staff_lastname").value = this.getAttribute("data-lastname");
            document.getElementById("staff_email").value = this.getAttribute("data-email");
            document.getElementById("staff_status").value = this.getAttribute("data-status");
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>