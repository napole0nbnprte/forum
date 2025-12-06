<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Diskusi - Diskusi Online Terbuka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
        .navbar { 
            background: white;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 20px; 
        }
        .navbar-brand {
            color: #b92b27 !important;
            font-weight: bold;
            font-size: 24px;
        }
        .nav-link {
            color: #666 !important;
            font-weight: 500;
        }
        .nav-link:hover {
            color: #b92b27 !important;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }
        .guest-actions {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .btn-join {
            background: white;
            color: #667eea;
            font-weight: bold;
            padding: 10px 30px;
        }
        .btn-join:hover {
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-comments"></i> ForumDiskusi
            </a>
            
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/?view=ask">
                            <i class="fas fa-plus-circle"></i> Tanya
                        </a>
                    </li>
                    @if(Auth::check())
                    <li class="nav-item">
                        <a class="nav-link" href="/?view=profile&user_id={{ Auth::id() }}">
                            <i class="fas fa-user"></i> Profil
                        </a>
                    </li>
                    @endif
                </ul>
                
                <ul class="navbar-nav">
                    @if(Auth::check())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" 
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar me-2">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span>{{ Auth::user()->username }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    <a class="dropdown-item" href="/?view=profile&user_id={{ Auth::id() }}">
                                        <i class="fas fa-user"></i> Profil Saya
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                                Login
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal">
                                Daftar
                            </button>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Notifications -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Guest Welcome Section -->
        @if(!Auth::check() && ($view ?? 'questions') == 'questions')
            <div class="guest-actions text-center mb-4">
                <h3 class="mb-3">Bergabung dengan Forum Diskusi</h3>
                <p class="mb-4">Ajukan pertanyaan, berikan jawaban, dan berkolaborasi dengan komunitas</p>
                <div class="d-flex justify-content-center gap-3">
                    <button class="btn btn-join" data-bs-toggle="modal" data-bs-target="#registerModal">
                        Daftar Gratis
                    </button>
                    <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#loginModal">
                        Sudah Punya Akun? Login
                    </button>
                </div>
            </div>
        @endif

        <!-- Main Content -->
        @switch($view ?? 'questions')
            @case('questions')
                @include('forum.questions-list')
                @break
            @case('ask')
                @if(Auth::check())
                    @include('forum.ask-question')
                @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> Silakan <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">login</a> untuk mengajukan pertanyaan
                    </div>
                @endif
                @break
            @case('profile')
                @if(isset($profileUser))
                    @include('forum.profile')
                @else
                    <div class="alert alert-danger">User tidak ditemukan</div>
                @endif
                @break
            @case('question')
                @if(isset($question))
                    @include('forum.single-question')
                @else
                    <div class="alert alert-danger">Pertanyaan tidak ditemukan</div>
                @endif
                @break
        @endswitch
    </div>

    <!-- Login Modal (for guests) -->
    @if(!Auth::check())
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login ke Forum</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Email atau Username</label>
                            <input type="text" class="form-control" id="loginEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="loginPassword" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <small>Belum punya akun? <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal" data-bs-dismiss="modal">Daftar di sini</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">Daftar Akun Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('register') }}" method="POST" id="registerForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="reg_name" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="reg_name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reg_email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="reg_email" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reg_username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="reg_username" name="username" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reg_location" class="form-label">Lokasi *</label>
                                <select class="form-control" id="reg_location" name="location" required>
                                    <option value="">Pilih Kabupaten/Kota</option>
                                    <option value="Jakarta">Jakarta</option>
                                    <option value="Surabaya">Surabaya</option>
                                    <option value="Bandung">Bandung</option>
                                    <option value="Medan">Medan</option>
                                    <option value="Makassar">Makassar</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reg_password" class="form-label">Password *</label>
                                <input type="password" class="form-control" id="reg_password" name="password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password *</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Daftar Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Jika ada error validasi, buka modal yang sesuai
        @if($errors->any())
            @if(session('showRegisterModal'))
                var registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
                registerModal.show();
            @else
                var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
            @endif
        @endif
    </script>
</body>
</html>