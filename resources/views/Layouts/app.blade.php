<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --sb-yellow: #FFDE21;
        --sb-yellow-light: #FFF3B0;
        --sb-brown: #7B4B1A;
        --sb-brown-dark: #4A2E10;
        --sb-blue-deep: #0B5D8C;
        --sb-blue-light: #6EC6E6;
        --sb-coral: #FF6F61;
        --sb-coral-dark: #E5493B;
    }

    body {
        background: linear-gradient(to bottom, var(--sb-blue-light) 0%, var(--sb-blue-deep) 100%);
        background-attachment: fixed;
        font-family: 'Comic Sans MS', cursive, sans-serif;
        color: var(--sb-brown-dark);
        min-height: 100vh;
    }

    .navbar {
        background-color: var(--sb-yellow) !important;
        border-bottom: 4px solid var(--sb-brown);
        box-shadow: 0 4px 8px rgba(0,0,0,0.25);
    }

    .navbar-brand {
        color: var(--sb-brown-dark) !important;
        font-weight: bold;
        font-size: 1.5rem;
        text-shadow: 1px 1px 0 #fff;
    }

    .nav-link {
        color: var(--sb-brown-dark) !important;
        font-weight: bold;
    }
    .nav-link:hover {
        color: var(--sb-coral-dark) !important;
    }

    h1, h2, h3 {
        color: var(--sb-yellow);
        text-shadow: 2px 2px 0 var(--sb-brown-dark);
        font-weight: bold;
    }

    .btn-primary, .btn-success, .btn-info {
        background-color: var(--sb-coral);
        border-color: var(--sb-coral-dark);
        color: #fff;
        font-weight: bold;
    }
    .btn-primary:hover, .btn-success:hover, .btn-info:hover {
        background-color: var(--sb-coral-dark);
        border-color: var(--sb-coral-dark);
        color: #fff;
    }

    .card {
        background-color: var(--sb-yellow-light);
        border: 3px solid var(--sb-brown);
        border-radius: 12px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.35);
        color: var(--sb-brown-dark);
    }

    .card-header {
        background-color: var(--sb-yellow);
        border-bottom: 3px solid var(--sb-brown);
        font-weight: bold;
        color: var(--sb-brown-dark);
    }

    .table {
        --bs-table-bg: var(--sb-yellow-light);
        --bs-table-striped-bg: #ffe98a;
        --bs-table-hover-bg: #ffe266;
        --bs-table-border-color: var(--sb-brown);
        color: var(--sb-brown-dark);
    }

    .table thead {
        --bs-table-bg: var(--sb-yellow);
        color: var(--sb-brown-dark);
    }

    footer {
        background-color: var(--sb-brown-dark);
        color: var(--sb-yellow);
        text-align: center;
        padding: 1rem;
        margin-top: 2rem;
        font-weight: bold;
        border-top: 4px solid var(--sb-yellow);
    }
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">🧽 SpongeBob Academy</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('students.index') }}">Students</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('courses.index') }}">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('enrollments.index') }}">Enrollments</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container">
    @yield('content')
</main>

<footer>
    <p>&copy; 2026 SpongeBob Academy</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-form').forEach(function(form){
        form.addEventListener('submit', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this record!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result)=>{
                if(result.isConfirmed){
                    form.submit();
                }
            });
        });
    });
});
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '{{ session("success") }}',
    timer: 1800,
    showConfirmButton: false
});
</script>
@endif

</body>
</html>
