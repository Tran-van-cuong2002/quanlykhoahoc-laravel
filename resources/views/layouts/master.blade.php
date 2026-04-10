<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Khóa học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block bg-dark text-white sidebar vh-100 p-3">
                <h4 class="text-center mb-4">📘 ADMIN PANEL</h4>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'bg-primary rounded' : '' }}" href="{{ route('dashboard') }}">
                            📊 Bảng điều khiển
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link text-white {{ request()->routeIs('courses.*') ? 'bg-primary rounded' : '' }}" href="{{ route('courses.index') }}">
                            📚 Quản lý Khóa học
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link text-white {{ request()->routeIs('lessons.*') ? 'bg-primary rounded' : '' }}" href="{{ route('lessons.index') }}">
                            📝 Quản lý Bài học
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link text-white {{ request()->routeIs('enrollments.*') ? 'bg-primary rounded' : '' }}" href="{{ route('enrollments.index') }}">
                            👨‍🎓 Quản lý Đăng ký
                        </a>
                    </li>
                </ul>
            </nav>

            <main class="col-md-10 ms-sm-auto px-md-4 mt-4">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>