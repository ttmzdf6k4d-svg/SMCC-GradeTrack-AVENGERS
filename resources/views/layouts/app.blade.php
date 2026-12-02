
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') · SMCC GradeTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #17105d;
            --yellow: #f5e900;
            --green: #79b92d;
            --sky: #91d5e8;
        }

        body {
            background: #f4f6fb;
            color: #182033;
        }

        .sidebar {
            background: var(--navy);
            min-height: 100vh;
            color: white;
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            object-fit: contain;
            background: #fff;
            border-radius: 50%;
            padding: 3px;
        }

        .nav-link {
            color: #e8e9ff;
            border-radius: 9px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #ffffff20;
            color: #fff;
        }

        .btn-primary {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-warning {
            background: var(--yellow);
            border-color: var(--yellow);
            color: #17105d;
            font-weight: 700;
        }

        .stat-card {
            border: 0;
            border-radius: 15px;
            box-shadow: 0 5px 20px #1b22500c;
        }

        .muted {
            color: #778097;
        }

        @media(max-width:767px) {
            .sidebar {
                min-height: auto;
            }

            .sidebar .nav {
                flex-direction: row;
                overflow: auto;
            }

            .sidebar .nav-link {
                white-space: nowrap;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar p-3">

            <div class="d-flex align-items-center gap-2 mb-4">
                <img
                    class="brand-mark"
                    src="{{ asset('images/smcc-logo.png') }}"
                    alt="SMCC logo"
                >

                <div>
                    <strong>SMCC GradeTrack</strong>
                    <div class="small text-white-50">Senior High School</div>
                </div>
            </div>

            <nav class="nav flex-column gap-1">

                <a class="nav-link active" href="{{ route('dashboard') }}">
                    Dashboard
                </a>

                @if(auth()->user()->role === 'subject_teacher')
                    <span class="nav-link disabled">
                        My Grade Sheets · Coming Soon
                    </span>
                @endif

                @if(auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('users.index') }}">
                        User Management
                    </a>
                @endif
@if(auth()->user()->role === 'admin')
    <a class="nav-link" href="{{ route('school-years.index') }}">
        School Year Management
    </a>
@endif
                <span class="nav-link disabled">
                    Academic Management · Coming Soon
                </span>

                <span class="nav-link disabled">
                    Notifications · Coming Soon
                </span>

            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf

                <button class="btn btn-outline-light btn-sm w-100">
                    Sign out
                </button>
            </form>

        </aside>

        <main class="col-md-10 p-3 p-lg-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <div class="small muted">
                        SAINT MICHAEL COLLEGE OF CARAGA
                    </div>

                    <h3 class="mb-0">
                        @yield('heading', 'Dashboard')
                    </h3>
                </div>

                <div class="text-end">
                    <strong>{{ auth()->user()->name }}</strong>

                    <div class="small muted text-capitalize">
                        {{ str_replace('_', ' ', auth()->user()->role) }}
                    </div>
                </div>

            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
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

        </main>

    </div>
</div>

</body>
</html>
