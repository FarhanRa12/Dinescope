<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - DINE Scope</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #2b1d15;
            color: white;
            min-height: 100vh;
        }

        .navbar {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .logo img {
            width: 100px;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
            font-size: 12px;
        }

        .nav-menu a {
            color: #c49a3a;
            text-decoration: none;
        }

        .profile-icon {
            color: #fff;
            font-size: 22px;
        }

        .container {
            width: 88%;
            max-width: 1100px;
            margin: 35px auto;
        }

        .profile-card,
        .history-card {
            border: 1px solid #a99b8e;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .profile-card {
            min-height: 120px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .contribution {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            width: 65px;
            height: 65px;
            border: 3px solid #a77b00;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #49372c;
            color: #d6a500;
            flex-shrink: 0;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar span {
            font-size: 30px;
        }

        .user-info small {
            color: #d8b46a;
            font-size: 11px;
        }

        .user-info h2 {
            font-size: 19px;
            font-weight: normal;
            margin-top: 4px;
        }

        .user-info p {
            font-size: 12px;
            color: #bba997;
            margin-top: 5px;
        }

        .contribution-count {
            margin-left: 25px;
            border-left: 1px solid #806d5d;
            padding-left: 20px;
        }

        .contribution-count small {
            color: #d8b46a;
            font-size: 11px;
        }

        .contribution-count h2 {
            font-size: 25px;
            font-weight: normal;
            margin-top: 4px;
        }

        .edit-button {
            background: transparent;
            border: none;
            color: #c49a3a;
            cursor: pointer;
            font-size: 13px;
        }

        .history-title {
            padding: 12px;
            color: #c49a3a;
            font-size: 12px;
            border-bottom: 1px solid #a99b8e;
        }

        .review-item {
            background: #49372c;
            margin: 10px;
            padding: 18px;
            border-radius: 10px;
        }

        .review-item h3 {
            font-size: 15px;
            font-weight: normal;
            margin-bottom: 5px;
        }

        .review-item small {
            color: #bba997;
            font-size: 10px;
        }

        .stars {
            color: #d6a500;
            margin: 8px 0;
            font-size: 15px;
        }

        .review-item p {
            font-size: 12px;
            color: #eee0d0;
            line-height: 1.6;
        }

        .review-detail {
            margin-top: 10px;
            color: #d8b46a;
            font-size: 11px;
        }

        .empty-history {
            padding: 35px 15px;
            text-align: center;
            color: #bba997;
        }

        .empty-history .symbol {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .empty-history h3 {
            font-size: 15px;
            font-weight: normal;
        }

        .empty-history p {
            font-size: 12px;
            margin-top: 8px;
        }

        /* POPUP EDIT PROFIL */

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.65);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 780px;
            max-height: 90vh;
            overflow-y: auto;
            background: #49372c;
            border: 1px solid #806d5d;
            border-radius: 12px;
            padding: 35px 40px;
        }

        .profile-edit-form {
            display: flex;
            align-items: center;
            gap: 55px;
            width: 100%;
        }

        .modal-avatar {
            width: 110px;
            text-align: center;
            flex-shrink: 0;
        }

        .modal-avatar .avatar {
            width: 90px;
            height: 90px;
            margin: auto;
            border: 2px solid white;
        }

        .modal-avatar small {
            display: block;
            font-size: 10px;
            margin-top: 10px;
        }

        .upload-label {
            display: inline-block;
            margin-top: 10px;
            background: #aa8000;
            color: white;
            border-radius: 5px;
            padding: 8px 12px;
            font-size: 10px;
            cursor: pointer;
        }

        .upload-input {
            display: none;
        }

        .modal-form {
            flex: 1;
        }

        .field {
            margin-bottom: 13px;
        }

        .field label {
            display: block;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            height: 38px;
            border: none;
            border-radius: 4px;
            padding: 0 10px;
            outline: none;
            background: white;
            color: #333;
        }

        .field input:focus {
            outline: 2px solid #c49a3a;
        }

        .password-section {
            margin-top: 20px;
        }

        .password-button {
            background: #aa8000;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 22px;
            font-size: 11px;
            cursor: pointer;
        }

        .password-fields {
            display: none;
            margin-top: 15px;
        }

        .password-fields.active {
            display: block;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            font-size: 11px;
            cursor: pointer;
        }

        .btn-cancel {
            background: #78634e;
            color: white;
        }

        .btn-save {
            background: #b88b00;
            color: white;
        }

        .error {
            color: #ffaaaa;
            font-size: 11px;
            margin-top: 5px;
        }

        .alert {
            background: #294b32;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-size: 13px;
        }

        @media(max-width: 650px) {
            .navbar {
                padding: 0 15px;
            }

            .nav-menu {
                gap: 10px;
                font-size: 10px;
            }

            .container {
                width: 94%;
            }

            .profile-card {
                gap: 10px;
            }

            .contribution {
                gap: 8px;
            }

            .contribution-count {
                margin-left: 10px;
                padding-left: 10px;
            }

            .profile-edit-form {
                flex-direction: column;
                gap: 20px;
            }

            .modal {
                padding: 25px;
            }

            .modal-form {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">
            <img src="{{ asset('images/dine-scope.png') }}" alt="DINE Scope">
        </div>

        <div class="nav-menu">
            <a href="#">Jelajahi Restoran</a>
            <a href="#">Ulasan Saya</a>
            <a href="#">About Us</a>
        </div>

        <div class="profile-icon">◉</div>
    </nav>

    <main class="container">

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <section class="profile-card">

            <div class="contribution">

                <div class="avatar">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}"
                             alt="Foto Profil">
                    @else
                        <span>◉</span>
                    @endif
                </div>

                <div class="user-info">
                    <small>Profil Pengguna</small>
                    <h2>{{ $user->name }}</h2>
                    <p>
                        {{ $user->username ? '@' . $user->username : 'Username belum diatur' }}
                    </p>
                </div>

                <div class="contribution-count">
                    <small>Kontribusi</small>
                    <h2>{{ $contributionsCount }}</h2>
                </div>

            </div>

            <button class="edit-button" onclick="openModal()">
                Edit Profil ✎
            </button>

        </section>

        <section class="history-card">

            <div class="history-title">
                Riwayat Ulasan
            </div>

            @forelse($reviews as $review)

                <div class="review-item">

                    <h3>
                        {{ $review->menu->name ?? 'Menu tidak tersedia' }}
                    </h3>

                    <small>
                        {{ $review->created_at->format('d M Y, H:i') }}
                    </small>

                    <div class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $review->rating ? '★' : '☆' }}
                        @endfor

                        <span style="font-size: 11px; color: #eee0d0;">
                            {{ $review->rating }}/5
                        </span>
                    </div>

                    @if($review->comment)
                        <p>{{ $review->comment }}</p>
                    @else
                        <p style="color: #bba997;">
                            Tidak ada komentar.
                        </p>
                    @endif

                    <div class="review-detail">
                        Rasa: {{ $review->taste_rating }}/5
                        &nbsp; | &nbsp;
                        Penyajian: {{ $review->presentation_rating }}/5
                    </div>

                </div>

            @empty

                <div class="empty-history">
                    <div class="symbol">☆</div>

                    <h3>Belum Ada Ulasan</h3>

                    <p>
                        Anda belum memberikan ulasan restoran maupun menu.
                    </p>
                </div>

            @endforelse

        </section>

    </main>

    <!-- POPUP EDIT PROFIL -->

    <div class="modal-overlay" id="editModal">

        <div class="modal">

            <!-- FORM EDIT PROFIL -->

            <form id="profileForm"
                  class="profile-edit-form"
                  action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="modal-avatar">

                    <div class="avatar">
                        <img
                            id="avatarPreview"
                            src="{{ $user->avatar
                                ? asset('storage/' . $user->avatar)
                                : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Ctext x=%2250%25%22 y=%2265%25%22 font-size=%2260%22 text-anchor=%22middle%22 fill=%22%23d6a500%22%3E%E2%97%89%3C/text%3E%3C/svg%3E' }}"
                            alt="Preview Foto Profil">
                    </div>

                    <small>Foto Profil</small>

                    <label for="avatarInput" class="upload-label">
                        Pilih Foto
                    </label>

                    <input
                        type="file"
                        name="avatar"
                        id="avatarInput"
                        class="upload-input"
                        accept="image/jpeg,image/png,image/webp">

                    @error('avatar')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="modal-form">

                    <div class="field">
                        <label>Nama</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required>

                        @error('name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Username</label>

                        <input
                            type="text"
                            name="username"
                            value="{{ old('username', $user->username) }}"
                            placeholder="Masukkan username"
                            maxlength="30"
                            required>

                        @error('username')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required>

                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="modal-actions">

                        <button
                            type="button"
                            class="btn btn-cancel"
                            onclick="closeModal()">
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="btn btn-save">
                            Simpan
                        </button>

                    </div>

                </div>

            </form>

            <!-- FORM GANTI PASSWORD -->

            <div class="password-section">

                <button
                    type="button"
                    class="password-button"
                    onclick="togglePassword()">
                    Ganti Password
                </button>

                <form
                    action="{{ route('profile.password') }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="password-fields" id="passwordFields">

                        <div class="field">
                            <label>Password Baru</label>

                            <input
                                type="password"
                                name="password"
                                placeholder="Masukkan password baru">

                            @error('password')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label>Konfirmasi Password</label>

                            <input
                                type="password"
                                name="password_confirmation"
                                placeholder="Ulangi password baru">
                        </div>

                        <div class="modal-actions">
                            <button
                                type="submit"
                                class="btn btn-save">
                                Simpan Password
                            </button>
                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script>
        function openModal() {
            document.getElementById('editModal')
                .classList.add('active');
        }

        function closeModal() {
            document.getElementById('editModal')
                .classList.remove('active');
        }

        function togglePassword() {
            document.getElementById('passwordFields')
                .classList.toggle('active');
        }

        // Preview foto sebelum diunggah
        document.getElementById('avatarInput')
            .addEventListener('change', function(event) {

                const file = event.target.files[0];

                if (file) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        document.getElementById('avatarPreview').src =
                            e.target.result;
                    };

                    reader.readAsDataURL(file);
                }
            });

        // Menutup popup ketika area luar diklik
        document.getElementById('editModal')
            .addEventListener('click', function(event) {

                if (event.target === this) {
                    closeModal();
                }
            });

        // Membuka popup kembali jika validasi gagal
        @if($errors->any())

            document.getElementById('editModal')
                .classList.add('active');

            @if($errors->has('password'))
                document.getElementById('passwordFields')
                    .classList.add('active');
            @endif

        @endif
    </script>

</body>
</html>
