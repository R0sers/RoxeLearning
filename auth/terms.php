<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE Learning — Kebijakan Privasi & Ketentuan Pengguna</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ───────────────── RESET ───────────────── */
*,*::before,*::after{
    box-sizing:border-box;
    margin:0;
    padding:0;
}

:root{
    --bg:#1a1a1a;
    --bg2:#252525;
    --bg3:#2e2e2e;
    --accent:#f5c518;
    --accent2:#e0b010;
    --text:#f0f0f0;
    --muted:#aaa;
    --border:#333;
    --radius:14px;
    --tr:.3s ease;
}

body{
    background:var(--bg);
    color:var(--text);
    font-family:'Segoe UI',sans-serif;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

a{
    text-decoration:none;
    color:inherit;
}

/* ───────────────── NAVBAR ───────────────── */
.topbar{
    background:#111;
    padding:.55rem 1.5rem;
    font-size:.78rem;
    color:var(--muted);
    border-bottom:1px solid var(--border);
}

.navbar{
    background:#111;
    border-bottom:1px solid var(--border);
    padding:1rem 1.5rem;
    display:flex;
    justify-content:center;
    align-items:center;
}

.nav-logo{
    font-size:2rem;
    font-weight:900;
    letter-spacing:-2px;
    color:#fff;
    font-style:italic;
}

.nav-logo span{
    color:var(--accent);
}

/* ───────────────── MAIN ───────────────── */
main{
    flex:1;
    padding:3rem 1rem;
    display:flex;
    justify-content:center;
}

.policy-wrap{
    width:100%;
    max-width:950px;
    display:flex;
    flex-direction:column;
    gap:2rem;
}

/* ───────────────── HERO ───────────────── */
.hero-card{
    background:linear-gradient(135deg,#2a2a2a,#1d1d1d);
    border:1px solid var(--border);
    border-radius:22px;
    padding:2.5rem;
    text-align:center;
    position:relative;
    overflow:hidden;
}

.hero-card::before{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(to right,
    rgba(255,255,255,.04),
    transparent);
}

.hero-icon{
    width:82px;
    height:82px;
    border-radius:50%;
    background:rgba(245,197,24,.12);
    border:1px solid rgba(245,197,24,.2);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 1.3rem;
    color:var(--accent);
    font-size:2rem;
}

.hero-card h1{
    font-size:2.2rem;
    margin-bottom:.7rem;
    font-weight:900;
}

.hero-card p{
    color:var(--muted);
    font-size:.95rem;
    max-width:650px;
    margin:auto;
    line-height:1.7;
}

/* ───────────────── CONTENT ───────────────── */
.policy-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:1.5rem;
}

.policy-card{
    background:var(--bg2);
    border:1px solid var(--border);
    border-radius:20px;
    padding:1.7rem;
    transition:var(--tr);
}

.policy-card:hover{
    transform:translateY(-4px);
    border-color:#444;
}

.policy-title{
    display:flex;
    align-items:center;
    gap:.8rem;
    margin-bottom:1rem;
}

.policy-title i{
    width:42px;
    height:42px;
    border-radius:12px;
    background:rgba(245,197,24,.1);
    color:var(--accent);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1rem;
}

.policy-title h2{
    font-size:1.15rem;
    font-weight:800;
}

.policy-card ul{
    display:flex;
    flex-direction:column;
    gap:.9rem;
    padding-left:1rem;
}

.policy-card li{
    color:var(--muted);
    line-height:1.7;
    font-size:.9rem;
}

/* ───────────────── FULL SECTION ───────────────── */
.full-card{
    background:var(--bg2);
    border:1px solid var(--border);
    border-radius:20px;
    padding:2rem;
}

.full-card h2{
    font-size:1.4rem;
    margin-bottom:1rem;
    color:#fff;
}

.full-card p{
    color:var(--muted);
    line-height:1.8;
    margin-bottom:1rem;
    font-size:.92rem;
}

.full-card ul{
    display:flex;
    flex-direction:column;
    gap:.8rem;
    padding-left:1.2rem;
}

.full-card li{
    color:var(--muted);
    line-height:1.7;
}

/* ───────────────── CONTACT ───────────────── */
.contact-box{
    background:linear-gradient(135deg,#1f1f1f,#161616);
    border:1px solid var(--border);
    border-radius:20px;
    padding:2rem;
    text-align:center;
}

.contact-box h2{
    font-size:1.4rem;
    margin-bottom:.7rem;
}

.contact-box p{
    color:var(--muted);
    margin-bottom:1.5rem;
}

.contact-btn{
    display:inline-flex;
    align-items:center;
    gap:.6rem;
    background:var(--accent);
    color:#111;
    padding:.9rem 1.3rem;
    border-radius:12px;
    font-weight:800;
    transition:var(--tr);
}

.contact-btn:hover{
    background:var(--accent2);
    transform:translateY(-2px);
}

/* ───────────────── FOOTER ───────────────── */
footer{
    background:#111;
    border-top:1px solid var(--border);
    padding:2rem 1.5rem 1rem;
}

.footer-grid{
    max-width:1200px;
    margin:0 auto;
    display:grid;
    grid-template-columns:2fr 1fr 1fr;
    gap:2rem;
    padding-bottom:1.5rem;
    border-bottom:1px solid #222;
}

.f-logo{
    font-size:1.4rem;
    font-weight:900;
    font-style:italic;
    color:#fff;
    margin-bottom:.4rem;
}

.f-logo span{
    color:var(--accent);
}

.f-brand p{
    color:var(--muted);
    font-size:.82rem;
    line-height:1.5;
}

.f-col h4{
    font-size:.85rem;
    font-weight:700;
    margin-bottom:.75rem;
    color:#ccc;
}

.f-col ul{
    display:flex;
    flex-direction:column;
    gap:.45rem;
    list-style:none;
}

.f-col a{
    color:var(--muted);
    font-size:.82rem;
    transition:color var(--tr);
}

.f-col a:hover{
    color:var(--accent);
}

.footer-bottom{
    text-align:center;
    padding-top:1rem;
    color:#555;
    font-size:.75rem;
}

/* ───────────────── MOBILE ───────────────── */
@media(max-width:768px){

    .policy-grid{
        grid-template-columns:1fr;
    }

    .hero-card{
        padding:2rem 1.4rem;
    }

    .hero-card h1{
        font-size:1.7rem;
    }

    .footer-grid{
        grid-template-columns:1fr;
    }

}

</style>
</head>
<body>


<nav class="navbar"><a href="login.php" class="nav-logo"><img src="../assets/img/ROXE.png" alt="ROXE"></a></nav>

<main>

<div class="policy-wrap">

    <!-- HERO -->
    <div class="hero-card">

        <div class="hero-icon">
            <i class="fa fa-shield-halved"></i>
        </div>

        <h1>Kebijakan Privasi & Ketentuan Pengguna</h1>

        <p>
            Dengan menggunakan ROXE Learning, pengguna dianggap telah membaca,
            memahami, dan menyetujui seluruh kebijakan serta ketentuan penggunaan
            platform pembelajaran ini.
        </p>

    </div>

    <!-- GRID -->
    <div class="policy-grid">

        <!-- TERMS -->
        <div class="policy-card">

            <div class="policy-title">
                <i class="fa fa-file-contract"></i>
                <h2>Ketentuan Pengguna</h2>
            </div>

            <ul>
                <li>Pengguna wajib menggunakan akun secara bertanggung jawab.</li>
                <li>Dilarang membagikan akun premium kepada pihak lain.</li>
                <li>Konten pembelajaran hanya digunakan untuk kebutuhan edukasi pribadi.</li>
                <li>ROXE berhak menangguhkan akun yang melanggar aturan.</li>
                <li>Pengguna wajib menjaga keamanan password akun masing-masing.</li>
            </ul>

        </div>

        <!-- PRIVACY -->
        <div class="policy-card">

            <div class="policy-title">
                <i class="fa fa-user-lock"></i>
                <h2>Kebijakan Privasi</h2>
            </div>

            <ul>
                <li>ROXE menyimpan data pengguna secara aman dan terenkripsi.</li>
                <li>Data pengguna tidak diperjualbelikan kepada pihak ketiga.</li>
                <li>Informasi akun digunakan untuk meningkatkan layanan pembelajaran.</li>
                <li>Pengguna dapat meminta penghapusan akun kapan saja.</li>
                <li>Kami menggunakan cookie untuk pengalaman pengguna yang lebih baik.</li>
            </ul>

        </div>

    </div>

    <!-- FULL TERMS -->
    <div class="full-card">

        <h2>Penggunaan Platform</h2>

        <p>
            ROXE Learning menyediakan layanan pembelajaran digital berupa latihan soal,
            materi pembelajaran, simulasi UTBK, dan fitur premium lainnya untuk membantu
            pengguna meningkatkan kemampuan akademik.
        </p>

        <p>
            Seluruh materi, desain, video, soal, dan aset visual yang tersedia di platform
            ini dilindungi hak cipta dan tidak boleh disalin, diperjualbelikan, atau disebarkan
            tanpa izin resmi dari ROXE Learning.
        </p>

        <ul>
            <li>Dilarang menggunakan bot atau sistem otomatis pada platform.</li>
            <li>Dilarang melakukan tindakan yang merusak sistem ROXE.</li>
            <li>Pengguna bertanggung jawab atas aktivitas pada akun masing-masing.</li>
            <li>ROXE dapat memperbarui kebijakan sewaktu-waktu.</li>
        </ul>

    </div>

    <!-- CONTACT -->
    <div class="contact-box">

        <h2>Butuh Bantuan?</h2>

        <p>
            Jika memiliki pertanyaan mengenai kebijakan privasi atau ketentuan pengguna,
            silakan hubungi tim ROXE Learning.
        </p>

        <a href="#" class="contact-btn">
            <i class="fa fa-envelope"></i>
            Hubungi Kami
        </a>

    </div>

</div>

</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>