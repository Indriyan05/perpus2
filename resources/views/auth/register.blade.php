<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register • E-Librarya</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #ff66b2 0%, #ff3385 50%, #ff007f 100%);
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
    overflow: hidden;
    position: relative;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* ===== EMOJI BUKU BERGERAK ===== */
.emoji {
    position: absolute;
    font-size: 50px;
    opacity: 0.15;
    animation: float 12s ease-in-out infinite;
    pointer-events: none;
}

.emoji:nth-child(1) { top: 10%; left: 5%; animation-duration: 14s; }
.emoji:nth-child(2) { top: 30%; left: 70%; animation-duration: 13s; animation-direction: reverse; }
.emoji:nth-child(3) { top: 60%; left: 20%; animation-duration: 15s; }
.emoji:nth-child(4) { top: 80%; left: 50%; animation-duration: 14s; animation-direction: reverse; }
.emoji:nth-child(5) { top: 40%; left: 80%; animation-duration: 16s; }
.emoji:nth-child(6) { top: 15%; left: 60%; animation-duration: 15s; }
.emoji:nth-child(7) { top: 50%; left: 10%; animation-duration: 14s; animation-direction: reverse; }
.emoji:nth-child(8) { top: 70%; left: 75%; animation-duration: 13s; }
.emoji:nth-child(9) { top: 20%; left: 35%; animation-duration: 15s; animation-direction: reverse; }
.emoji:nth-child(10) { top: 85%; left: 25%; animation-duration: 14s; }

@keyframes float {
    0%, 100% { transform: translate(0px, 0px) rotate(0deg); }
    25% { transform: translate(30px, -30px) rotate(15deg); }
    50% { transform: translate(-25px, 25px) rotate(-10deg); }
    75% { transform: translate(20px, -20px) rotate(10deg); }
}

/* ===== REGISTER CARD ===== */
.register-card {
    width: 440px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 240, 250, 0.95));
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 50px 45px;
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
    text-align: center;
    position: relative;
    z-index: 10;
    animation: cardEntrance 0.6s ease-out;
}

@keyframes cardEntrance {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* ===== ANIMATED BOOK ICON ===== */
.book-icon {
    font-size: 70px;
    margin-bottom: 20px;
    display: inline-block;
    animation: bookBounce 2s ease-in-out infinite;
    filter: drop-shadow(0 5px 15px rgba(255, 51, 133, 0.4));
}

@keyframes bookBounce {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    25% { transform: translateY(-10px) rotate(-5deg); }
    50% { transform: translateY(0) rotate(0deg); }
    75% { transform: translateY(-5px) rotate(5deg); }
}

.register-card h1 {
    font-size: 36px;
    font-weight: 700;
    background: linear-gradient(135deg, #ff3385, #ff007f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
    letter-spacing: -0.5px;
}

.register-card .subtitle {
    font-size: 14px;
    color: #666;
    margin-bottom: 30px;
    line-height: 1.6;
}

/* ===== FORM STYLING ===== */
.form-group {
    margin-bottom: 20px;
    text-align: left;
}

.form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #333;
    display: block;
    margin-bottom: 8px;
    padding-left: 5px;
}

.form-group input {
    width: 100%;
    padding: 14px 20px;
    border-radius: 15px;
    border: 2px solid #ffe0f0;
    outline: none;
    font-size: 14px;
    font-family: 'Poppins', sans-serif;
    background: white;
    transition: all 0.3s ease;
}

.form-group input:focus {
    border-color: #ff3385;
    box-shadow: 0 0 0 4px rgba(255, 51, 133, 0.1);
    transform: translateY(-2px);
}

.form-group input::placeholder {
    color: #ccc;
}

/* ===== ERROR ALERT ===== */
.error-alert {
    background: linear-gradient(135deg, #ff6b6b, #ff5252);
    color: white;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 13px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(255, 82, 82, 0.3);
    animation: shake 0.5s ease;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

/* ===== SUBMIT BUTTON ===== */
.btn-register {
    width: 100%;
    padding: 14px;
    border-radius: 15px;
    border: none;
    background: linear-gradient(135deg, #ff3385, #ff007f);
    color: white;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
    box-shadow: 0 8px 20px rgba(255, 51, 133, 0.4);
    position: relative;
    overflow: hidden;
}

.btn-register::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.btn-register:hover::before {
    left: 100%;
}

.btn-register:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(255, 51, 133, 0.5);
}

.btn-register:active {
    transform: translateY(-1px);
}

/* ===== BOTTOM TEXT ===== */
.bottom-text {
    margin-top: 25px;
    font-size: 14px;
    color: #666;
}

.bottom-text a {
    color: #ff3385;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
}

.bottom-text a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #ff3385, #ff007f);
    transition: width 0.3s ease;
}

.bottom-text a:hover::after {
    width: 100%;
}

.bottom-text a:hover {
    color: #ff007f;
}
</style>
</head>
<body>

<!-- EMOJI BUKU BERGERAK -->
<div class="emoji">📚</div>
<div class="emoji">📖</div>
<div class="emoji">📚</div>
<div class="emoji">📖</div>
<div class="emoji">📚</div>
<div class="emoji">📖</div>
<div class="emoji">📚</div>
<div class="emoji">📖</div>
<div class="emoji">📚</div>
<div class="emoji">📖</div>

<!-- REGISTER FORM -->
<div class="register-card">
    <div class="book-icon">📚</div>
    <h1>Daftar Akun</h1>
    <p class="subtitle">Bergabunglah dengan E-Librarya dan mulai petualangan membaca Anda!</p>

    @if ($errors->any())
        <div class="error-alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn-register">Daftar Sekarang</button>
    </form>

    <div class="bottom-text">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
</div>

</body>
</html>