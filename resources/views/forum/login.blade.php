<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum App - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }
        .btn-purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        .btn-purple:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            color: white;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header text-center">
            <h2>Forum App</h2>
            <p class="mb-0">Bergabung dalam diskusi menarik</p>
        </div>
        
        <div class="card-body p-4">
            <!-- Pesan Sukses Registrasi -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <!-- Pesan Error -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <!-- Form Login -->
            <h4 class="text-center mb-4">Login ke Akun Anda</h4>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email atau Username</label>
                    <div class="input-group">
                        <span class="input-group-text">📧</span>
                        <input type="text" class="form-control" id="email" name="email" 
                               value="{{ session('registered_email') ?? old('email') }}" 
                               placeholder="Masukkan email atau username" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">🔒</span>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Masukkan password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-purple w-100 mb-3">
                    <strong>Login</strong>
                </button>
                
                <!-- Info Akun Testing -->
                <div class="alert alert-info text-center mb-3">
                    <small>
                        <strong>Akun Testing:</strong><br>
                        Email: admin@forum.com<br>
                        Username: admin<br>
                        Password: 123456
                    </small>
                </div>
                
                <div class="text-center">
                    <p class="mb-2">Belum punya akun?</p>
                    <button type="button" class="btn btn-outline-primary w-100 mb-3" 
                            data-bs-toggle="modal" data-bs-target="#registerModal">
                        <strong>Daftar Akun Baru</strong>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal Register -->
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
                                <input type="text" class="form-control" id="reg_name" name="name" 
                                       value="{{ old('name') }}" required>
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="reg_email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="reg_email" name="email" 
                                       value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="reg_username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="reg_username" name="username" 
                                       value="{{ old('username') }}" required>
                                @error('username')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="reg_location" class="form-label">Lokasi (Kabupaten) *</label>
                                <select class="form-control" id="reg_location" name="location" required>
                                    <option value="">Pilih Kabupaten/Kota</option>
                                    @php
                                        $kabupaten = [
                                            "Jakarta Selatan", "Jakarta Timur", "Jakarta Pusat", 
                                            "Jakarta Barat", "Jakarta Utara", "Surabaya", "Bandung", 
                                            "Medan", "Semarang", "Makassar", "Depok", "Tangerang", 
                                            "Bekasi", "Bogor", "Malang", "Denpasar", "Palembang"
                                        ];
                                    @endphp
                                    @foreach($kabupaten as $kab)
                                        <option value="{{ $kab }}" {{ old('location') == $kab ? 'selected' : '' }}>
                                            {{ $kab }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="reg_password" class="form-label">Password *</label>
                                <input type="password" class="form-control" id="reg_password" name="password" required>
                                <small class="text-muted">Minimal 8 karakter</small>
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password *</label>
                                <input type="password" class="form-control" id="password_confirmation" 
                                       name="password_confirmation" required>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">
                                <strong>Daftar Sekarang</strong>
                            </button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus ke input email
        document.getElementById('email').focus();
        
        // Jika ada session error dari registrasi, buka modal register
        @if($errors->any() || session('showRegisterModal'))
            var registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
            registerModal.show();
        @endif
        
        // Jika registrasi berhasil, focus ke input email login
        @if(session('registered_email'))
            document.getElementById('email').focus();
            document.getElementById('email').select();
        @endif
        
        // Tambah kabupaten ke select
        function populateKabupaten() {
            const kabupaten = [
                "Aceh Barat", "Aceh Besar", "Aceh Jaya", "Aceh Selatan", "Aceh Tengah",
                "Bali", "Bangka", "Bangka Barat", "Bangka Selatan", "Bangka Tengah",
                "Banjarmasin", "Bantaeng", "Bantul", "Banyumas", "Banyuwangi",
                "Barito Kuala", "Barito Selatan", "Barito Timur", "Barito Utara",
                "Batang", "Batanghari", "Bau-Bau", "Bekasi", "Belitung",
                "Bengkalis", "Bengkayang", "Bengkulu", "Bengkulu Selatan", "Bengkulu Tengah",
                "Bengkulu Utara", "Berau", "Biak Numfor", "Bima", "Binjai",
                "Bintan", "Blitar", "Blora", "Boalemo", "Bogor",
                "Bojonegoro", "Bolaang Mongondow", "Bolaang Mongondow Selatan", "Bolaang Mongondow Timur",
                "Bolaang Mongondow Utara", "Bombana", "Bondowoso", "Bone", "Bone Bolango",
                "Bontang", "Boyolali", "Brebes", "Bukittinggi", "Buleleng",
                "Bulukumba", "Bulungan", "Bungo", "Buol", "Buru",
                "Buru Selatan", "Buton", "Buton Selatan", "Buton Tengah", "Buton Utara"
            ];
            
            const select = document.getElementById('reg_location');
            kabupaten.sort().forEach(kab => {
                if (!Array.from(select.options).some(opt => opt.value === kab)) {
                    const option = document.createElement('option');
                    option.value = kab;
                    option.textContent = kab;
                    select.appendChild(option);
                }
            });
        }
        
        // Panggil fungsi saat modal dibuka
        document.getElementById('registerModal').addEventListener('shown.bs.modal', populateKabupaten);
        
        // Validasi form register sebelum submit
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('reg_password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak sama!');
                return false;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Password minimal 8 karakter!');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>