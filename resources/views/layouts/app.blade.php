
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') - SMCC GradeTrack</title>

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
            padding: 10px 12px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #ffffff20;
            color: #fff;
        }

        .nav-section {
            color: #aeb1d4;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 18px 10px 6px;
            text-transform: uppercase;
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

            .nav-section {
                display: none;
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

                <a
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}"
                >
                    Dashboard
                </a>

                @if(auth()->user()->role === 'admin')

                    <div class="nav-section">Administration</div>

                    <a
                        class="nav-link {{ request()->routeIs('admin.section-submissions.*') ? 'active' : '' }}"
                        href="{{ route('admin.section-submissions.index') }}"
                    >
                        Section Grade Review
                    </a>

                    <a
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                        href="{{ route('users.index') }}"
                    >
                        User Management
                    </a>

                    <a
                        class="nav-link {{ request()->routeIs('teacher-assignments.*') ? 'active' : '' }}"
                        href="{{ route('teacher-assignments.index') }}"
                    >
                        Teacher Assignment Management
                    </a>

                    <a
                        class="nav-link {{ request()->routeIs('adviser-assignments.*') ? 'active' : '' }}"
                        href="{{ route('adviser-assignments.index') }}"
                    >
                        Adviser Assignment Management
                    </a>

                    <div class="nav-section">Academic Management</div>

                    <a
                        class="nav-link {{ request()->routeIs('school-years.*') ? 'active' : '' }}"
                        href="{{ route('school-years.index') }}"
                    >
                        School Year Management
                    </a>

                    <a
                        class="nav-link {{ request()->routeIs('grading-periods.*') ? 'active' : '' }}"
                        href="{{ route('grading-periods.index') }}"
                    >
                        Grading Period Management
                    </a>

                    <a
                        class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}"
                        href="{{ route('subjects.index') }}"
                    >
                        Subject Management
                    </a>

                    <a
                        class="nav-link {{ request()->routeIs('sections.*') ? 'active' : '' }}"
                        href="{{ route('sections.index') }}"
                    >
                        Section Management
                    </a>

                    <a
                        class="nav-link {{ request()->routeIs('deadlines.*') ? 'active' : '' }}"
                        href="{{ route('deadlines.index') }}"
                    >
                        Deadline Management
                    </a>

                @endif

                @if(auth()->user()->role === 'admin')

                    <div class="nav-section">Student Records</div>

                    <a
                        class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
                        href="{{ route('students.index') }}"
                    >
                        Student Management
                    </a>

                @elseif(auth()->user()->role === 'adviser')

                    <div class="nav-section">My Advisory Section</div>

                    <a
                        class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
                        href="{{ route('students.index') }}"
                    >
                        My Section Students
                    </a>

                @endif

                @if(in_array(auth()->user()->role, ['subject_teacher', 'adviser']))

                    <div class="nav-section">Teaching</div>

                    <a
                        class="nav-link {{ request()->routeIs('grades.*') ? 'active' : '' }}"
                        href="{{ route('grades.index') }}"
                    >
                        My Grade Sheets
                    </a>

                @endif

                @if(auth()->user()->role === 'adviser')

                    <div class="nav-section">Advisory</div>

                    <a
                        class="nav-link {{ request()->routeIs('adviser.sections.*') ? 'active' : '' }}"
                        href="{{ route('adviser.sections.index') }}"
                    >
                        My Advisory Sections
                    </a>

                @endif

                <div class="nav-section">Monitoring</div>

                <a
                    class="nav-link {{ request()->routeIs('audit-trail.*') ? 'active' : '' }}"
                    href="{{ route('audit-trail.index') }}"
                >
                    Submission History
                </a>

                @if(in_array(auth()->user()->role, ['admin', 'adviser']))
                    <a
                        class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                        href="{{ route('reports.index') }}"
                    >
                        Grade Reports
                    </a>
                @endif

                <div class="nav-section">Other</div>

                <a
                    class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('notifications.*') ? 'active' : '' }}"
                    href="{{ route('notifications.index') }}"
                >
                    <span>Notifications</span>

                    @php
                        $unreadNotificationsCount = \App\Models\Notification::where('user_id', auth()->id())
                            ->whereNull('read_at')
                            ->count();
                    @endphp

                    @if($unreadNotificationsCount > 0)
                        <span class="badge bg-danger">
                            {{ $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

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

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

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
