@extends('layout')

@section('content')
<div class="row justify-content-center align-items-center min-vh-100 w-100">
    <div class="col-12 col-md-8 col-lg-6 col-xl-5 mx-auto">
        <div class="card border-0 rounded-4 shadow-lg modern-card">
            <div class="card-body p-4 p-md-5">

                <!-- Title -->
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-gradient">LaporSekolah</h3>
                    <p class="text-muted small">Silakan login untuk melanjutkan</p>
                </div>

                @if(session('status'))
                    <div class="alert alert-success rounded-3 text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- ROLE (CARD STYLE) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Login Sebagai</label>

                        <div class="row g-2">
                            <!-- SISWA -->
                            <div class="col-6">
                                <input type="radio" name="role" id="siswa" value="siswa"
                                    class="role-input"
                                    {{ old('role') == 'siswa' ? 'checked' : '' }} required>

                                <label for="siswa" class="role-card text-center">
                                    <div class="fs-3">🎓</div>
                                    <div class="fw-semibold mt-2">Siswa</div>
                                </label>
                            </div>

                            <!-- ADMIN -->
                            <div class="col-6">
                                <input type="radio" name="role" id="admin" value="admin"
                                    class="role-input"
                                    {{ old('role') == 'admin' ? 'checked' : '' }}>

                                <label for="admin" class="role-card text-center">
                                    <div class="fs-3">🛠️</div>
                                    <div class="fw-semibold mt-2">Admin</div>
                                </label>
                            </div>
                        </div>

                        @error('role')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">NISN</label>
                        <input type="text" id="username" name="username"
                            class="form-control modern-input @error('username') is-invalid @enderror"
                            value="{{ old('username') }}" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" id="password" name="password"
                            class="form-control modern-input @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember -->
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                        <label class="form-check-label text-muted" for="remember_me">Ingat saya</label>
                    </div>

                    <!-- Button -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-modern fw-bold">
                            Login
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #fce4ec, #f8bbd0);
    }

    .modern-card {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.9);
    }

    .text-gradient {
        background: linear-gradient(45deg, #e91e63, #ff4081);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* INPUT */
    .modern-input {
        border-radius: 12px;
        padding: 10px 14px;
        border: 1px solid #eee;
        transition: all 0.3s ease;
    }

    .modern-input:focus {
        border-color: #e91e63;
        box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.2);
    }

    /* ROLE CARD */
    .role-input {
        display: none;
    }

    .role-card {
        display: block;
        padding: 15px;
        border-radius: 16px;
        border: 2px solid #eee;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
    }

    .role-card:hover {
        border-color: #e91e63;
        transform: translateY(-2px);
    }

    .role-input:checked + .role-card {
        border-color: #e91e63;
        background: linear-gradient(45deg, #e91e63, #ff4081);
        color: white;
        box-shadow: 0 6px 15px rgba(233, 30, 99, 0.3);
    }

    /* BUTTON */
    .btn-modern {
        background: linear-gradient(45deg, #e91e63, #ff4081);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 50px;
        transition: 0.3s;
    }

    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(233, 30, 99, 0.3);
    }
</style>
@endsection
