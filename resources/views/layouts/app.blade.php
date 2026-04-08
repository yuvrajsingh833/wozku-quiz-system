<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quiz System') — Wozku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .badge-type { font-size: .7rem; text-transform: uppercase; letter-spacing: .5px; }
        .question-card { border-left: 4px solid #0d6efd; }
        .option-row { background: #f8f9fa; border-radius: 6px; padding: 8px 12px; margin-bottom: 6px; }
        .correct-badge { background: #198754; color: #fff; border-radius: 4px; padding: 2px 8px; font-size: .75rem; }
        pre { white-space: pre-wrap; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('quizzes.index') }}">
            <i class="bi bi-question-circle-fill me-2"></i>Quiz System
        </a>
        <div class="ms-auto">
            <a href="{{ route('quizzes.create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-lg me-1"></i>New Quiz
            </a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
