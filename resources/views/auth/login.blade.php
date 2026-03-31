<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login • E-Librarya</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#ff7eb3,#ffd1e8,#ffe6f0);
    background-size: 400% 400%;
    animation: gradientMove 15s ease infinite;
    overflow: hidden;
    position: relative;
}

@keyframes gradientMove {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* ===== EMOJI BUKU BERGERAK CEPAT ===== */
.emoji {
    position: absolute;
    font-size: 50px;
    opacity: 0.25;
    animation: float 10s linear infinite;
}

.emoji:nth-child(1){top:10%; left:5%; animation-duration:12s;}
.emoji:nth-child(2){top:30%; left:70%; animation-duration:11s; animation-direction: reverse;}
.emoji:nth-child(3){top:60%; left:20%; animation-duration:13s;}
.emoji:nth-child(4){top:80%; left:50%; animation-duration:12s; animation-direction: reverse;}
.emoji:nth-child(5){top:40%; left:80%; animation-duration:14s;}
.emoji:nth-child(6){top:15%; left:60%; animation-duration:13s;}
.emoji:nth-child(7){top:50%; left:10%; animation-duration:12s; animation-direction: reverse;}
.emoji:nth-child(8){top:70%; left:75%; animation-duration:11s;}
.emoji:nth-child(9){top:20%; left:35%; animation-duration:13s; animation-direction: reverse;}
.emoji:nth-child(10){top:85%; left:25%; animation-duration:12s;}

@keyframes float {
    0% {transform: translate(0px,0px) rotate(0deg);}
    25% {transform: translate(30px,-30px) rotate(15deg);}
    50% {transform: translate(-25px,25px) rotate(-10deg);}
    75% {transform: translate(20px,-20px) rotate(10deg);}
    100% {transform: translate(0px,0px) rotate(0deg);}
}

/* ===== LOGIN CARD ===== */
.login-card {
    width:450px;
    background: linear-gradient(135deg, #ffd6e9, #ffe6f0);
    border-radius:30px;
    padding:50px 45px;
    box-shadow:0 30px 60px rgba(0,0,0,.3);
    text-align:center;
    position: relative;
    z-index: 10;
    animation: slideIn 0.6s ease-out;
    border: 2px solid rgba(255,255,255,0.5);
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-card::before {
    content: '📚';
    position: absolute;
    top: -30px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 60px;
    animation: bounce 2s ease-in-out infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(-10px); }
}

.login-card h1{
    font-size:36px;
    font-weight:700;
    background: linear-gradient(135deg, #ff4da6, #ff007f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom:15px;
    margin-top: 20px;
}

.login-card p{
    font-size:15px;
    color:#555;
    margin-bottom:35px;
    line-height:1.7;
}

.form-group{
    margin-bottom:22px;
    text-align:left;
}

.form-group label{
    font-size:14px;
    font-weight:600;
    color:#333;
    display: block;
    margin-bottom: 8px;
}

.form-group input{
    width:100%;
    padding:14px 18px;
    border-radius:30px;
    border:2px solid #ff66b2;
    outline:none;
    font-size:15px;
    transition: all 0.3s ease;
    background: white;
}

.form-group input:focus{
    border-color:#ff2f92;
    box-shadow: 0 0 0 4px rgba(255,47,146,0.1);
    transform: translateY(-2px);
}

.btn-login{
    width:100%;
    padding:14px;
    border-radius:30px;
    border:none;
    background: linear-gradient(135deg, #ff4da6, #ff007f);
    color:white;
    font-weight:700;
    font-size:16px;
    cursor:pointer;
    transition:all 0.3s ease;
    margin-top:15px;
    box-shadow: 0 4px 15px rgba(255,77,166,0.4);
}

.btn-login:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(255,77,166,0.5);
}

.bottom-text{
    margin-top:25px;
    font-size:14px;
    color: #555;
}

.bottom-text a{
    color:#ff007f;
    font-weight:700;
    text-decoration:none;
    transition: color 0.3s ease;
}

.bottom-text a:hover{
    color:#ff4da6;
    text-decoration: underline;
}

.alert-error {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b;
    padding: 12px 18px;
    border-radius: 15px;
    margin-bottom: 20px;
    border-left: 4px solid #ef4444;
    font-weight: 600;
    font-size: 13px;
}

.alert-success {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
    padding: 12px 18px;
    border-radius: 15px;
    margin-bottom: 20px;
    border-left: 4px solid #22c55e;
    font-weight: 600;
    font-size: 13px;
}
</style>
</head>
<body>

<!-- EMOJI BUKU CEPAT -->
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

<!-- LOGIN FORM -->
<div class="login-card">
    <h1>Login</h1>
    <p>Masuk ke akun E-Librarya Anda</p>

    @if (session('success'))
        <p style="color:green;font-size:13px;margin-bottom:15px;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p style="color:red;font-size:13px;margin-bottom:15px;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="bottom-text">
        Belum punya akun? <a href="{{ route('register') }}">Register</a>
    </div>
</div>

</body>
</html>