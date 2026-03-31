<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>E-Librarya</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; margin:0; padding:0; }

body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    overflow-x: hidden;
    /* Background gradient animasi */
    background: linear-gradient(135deg, #ffe6f0, #ffccd9, #ffffff, #ffd6e8);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    color: #333;
    position: relative;
}

/* Tambahan ilustrasi buku floating */
body::before {
    content: "";
    position: absolute;
    top: -50px;
    left: -50px;
    width: 150%;
    height: 150%;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255,102,178,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255,182,193,0.1) 0%, transparent 50%);
    z-index: 0;
    pointer-events: none;
}

/* ===== HEADER ===== */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 60px;
    z-index: 10;
    position: relative;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 20px rgba(255,102,178,0.1);
}

.logo {
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #ff4da6, #ff007f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 2px 2px 4px rgba(255,77,166,0.2);
}

/* LOGIN / REGISTER */
.auth a,
.logout-btn {
    padding: 12px 28px;
    margin-left: 12px;
    border-radius: 30px;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: 2px solid #ff66b2;
    font-size: 15px;
}

.auth a { 
    background: transparent; 
    color: #ff4da6;
}

.auth .register { 
    background: linear-gradient(135deg, #ff66b2, #ff3385);
    color: #fff;
    border: none;
    box-shadow: 0 4px 15px rgba(255,102,178,0.3);
}

.logout-btn { 
    background: linear-gradient(135deg, #ff66b2, #ff3385);
    color: #fff;
    border: none;
    box-shadow: 0 4px 15px rgba(255,102,178,0.3);
}

.auth a:hover,
.logout-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255,102,178,0.4);
}

/* ===== HERO ===== */
.hero-wrapper {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    position: relative;
    z-index: 5;
}

.hero {
    max-width: 900px;
    text-align: center;
    padding: 80px 60px;
    border-radius: 30px;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(15px);
    box-shadow: 0 30px 60px rgba(255,182,193,0.3);
    position: relative;
    animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero h1 {
    font-size: 52px;
    font-weight: 700;
    background: linear-gradient(135deg, #ff4da6, #ff007f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 25px;
    animation: slideInLeft 1s ease-out;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.hero p {
    font-size: 18px;
    color: #555;
    line-height: 1.8;
    animation: slideInRight 1s ease-out 0.3s both;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Tambahan efek ikon buku animasi floating */
@keyframes floatBooks {
    0% { transform: translateY(0px) rotate(0deg);}
    50% { transform: translateY(-20px) rotate(5deg);}
    100% { transform: translateY(0px) rotate(0deg);}
}

.hero::after {
    content: "📚";
    position: absolute;
    font-size: 100px;
    top: -40px;
    right: -40px;
    animation: floatBooks 6s ease-in-out infinite;
    opacity: 0.3;
}

.hero::before {
    content: "📖";
    position: absolute;
    font-size: 80px;
    bottom: -30px;
    left: -30px;
    animation: floatBooks 5s ease-in-out infinite;
    animation-delay: 1s;
    opacity: 0.3;
}

footer {
    text-align: center;
    padding: 25px;
    font-size: 14px;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    color: #ff4da6;
    font-weight: 600;
}

/* ===== ANIMATION ===== */
@keyframes gradientBG {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* ===== RESPONSIVE ===== */
@media (max-width:768px) {
    header { padding: 20px; }
    .hero h1 { font-size: 36px; }
    .hero { padding: 60px 40px; }
}
</style>
</head>

<body>

<header>
    <div class="logo">📚 E-Librarya</div>

    <div class="auth">
        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="register">Register</a>
        @else
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        @endguest
    </div>
</header>

<div class="hero-wrapper">
    <section class="hero">
        <h1>Selamat Datang di E-Librarya</h1>
        <p>
            E-Librarya adalah perpustakaan digital canggih yang menggabungkan koleksi buku,
            jurnal, dan referensi terbaik dalam satu platform. Nikmati pengalaman membaca yang
            menarik, lucu, dan penuh warna!
        </p>
    </section>
</div>

<footer>
    © {{ date('Y') }} E-Librarya • Perpustakaan Digital
</footer>

</body>
</html>