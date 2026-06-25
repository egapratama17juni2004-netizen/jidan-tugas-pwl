<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>MBG - Makanan Bergizi Gratis</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f8fafc;
}

html{
scroll-behavior:smooth;
}

/* Navbar */

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 8%;
background:white;
position:sticky;
top:0;
z-index:999;
box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.logo{
font-size:28px;
font-weight:bold;
color:#16a34a;
}

.nav-links a{
margin-left:25px;
text-decoration:none;
color:#333;
font-weight:600;
transition:.3s;
}

.nav-links a:hover{
color:#facc15;
}

/* Hero */

.hero{
min-height:90vh;
display:flex;
align-items:center;
justify-content:center;
padding:50px 8%;
background:linear-gradient(
rgba(22,163,74,.8),
rgba(22,163,74,.8)
),
url('https://images.unsplash.com/photo-1547592180-85f173990554');
background-size:cover;
background-position:center;
}

.hero-content{
text-align:center;
color:white;
animation:fadeUp 1.5s ease;
}

.hero-content h1{
font-size:60px;
margin-bottom:20px;
}

.hero-content p{
font-size:20px;
margin-bottom:30px;
}

.btn{
display:inline-block;
padding:15px 35px;
background:#facc15;
color:black;
text-decoration:none;
font-weight:bold;
border-radius:50px;
transition:.3s;
}

.btn:hover{
transform:translateY(-5px);
}

/* Section */

.section{
padding:80px 8%;
}

.section-title{
text-align:center;
font-size:40px;
color:#16a34a;
margin-bottom:50px;
}

/* Cards */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}

.card{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
transition:.4s;
}

.card:hover{
transform:translateY(-10px);
}

.card i{
font-size:40px;
color:#16a34a;
margin-bottom:20px;
}

/* Footer */

footer{
background:#166534;
color:white;
padding:40px;
text-align:center;
margin-top:80px;
}

footer p{
margin-top:10px;
}

/* Animation */

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(40px);
}
to{
opacity:1;
transform:translateY(0);
}
}

</style>

</head>
<body>

<nav class="navbar">
<div class="logo">MBG</div>

<div class="nav-links">
<a href="/">Beranda</a>
<a href="/program">Program MBG</a>
<a href="/galeri">Galeri</a>
<a href="/kontak">Kontak</a>
</div>
</nav>

@yield('content')

<footer>

<h3>Makanan Bergizi Gratis</h3>

<p>
Mendukung generasi sehat dan cerdas melalui program makan bergizi gratis.
</p>

<p>
© 2026 MBG Indonesia
</p>

</footer>

</body>
</html>