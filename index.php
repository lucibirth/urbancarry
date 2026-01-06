<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>UrbanCarry USA – Premium Bag Packs</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --primary:#0B1C2D;     /* Deep Navy */
    --secondary:#F5F1EB;   /* Sand */
    --accent:#FF7A00;     /* Orange */
    --text-dark:#1e1e1e;
    --text-light:#ffffff;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:#ffffff;
    color:var(--text-dark);
}

.topbar{
    background:var(--primary);
    color:#fff;
    padding:8px 20px;
    font-size:14px;
}

.topbar-inner{
    max-width:1200px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.topbar span{
    opacity:0.9;
}

.header{
    background:#ffffff;
    border-bottom:1px solid #eee;
    position:sticky;
    top:0;
    z-index:999;
}

.header-inner{
    max-width:1200px;
    margin:auto;
    padding:16px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
}

.logo{
    font-size:26px;
    font-weight:700;
    color:var(--primary);
}

.logo span{
    color:var(--accent);
}

.nav-menu{
    display:flex;
    gap:28px;
}

.nav-menu a{
    text-decoration:none;
    color:var(--text-dark);
    font-size:15px;
    font-weight:500;
    position:relative;
}

.nav-menu a::after{
    content:'';
    position:absolute;
    left:0;
    bottom:-6px;
    width:0;
    height:2px;
    background:var(--accent);
    transition:0.3s;
}

.nav-menu a:hover::after{
    width:100%;
}

.header-actions{
    display:flex;
    gap:18px;
    align-items:center;
}

.header-actions a{
    text-decoration:none;
    color:var(--primary);
    font-size:15px;
    font-weight:500;
}

.shop-btn{
    background:var(--accent);
    color:#fff !important;
    padding:10px 18px;
    border-radius:6px;
    font-weight:600;
}

.hamburger{
    display:none;
    flex-direction:column;
    cursor:pointer;
}

.hamburger span{
    width:26px;
    height:3px;
    background:var(--primary);
    margin:4px 0;
    transition:0.3s;
}

.mobile-menu{
    display:none;
    flex-direction:column;
    background:#ffffff;
    border-top:1px solid #eee;
}

.mobile-menu a{
    padding:16px 20px;
    border-bottom:1px solid #f1f1f1;
    text-decoration:none;
    color:var(--text-dark);
    font-weight:500;
}

@media(max-width:992px){
    .nav-menu,
    .header-actions{
        display:none;
    }

    .hamburger{
        display:flex;
    }

    .mobile-menu.show{
        display:flex;
    }
}

.hero-banner{
    min-height:90vh;
    display:flex;
    align-items:center;
    background:
        radial-gradient(circle at top right, rgba(255,122,0,0.25), transparent 40%),
        linear-gradient(135deg, #0B1C2D, #111111);
    color:#ffffff;
    padding:60px 20px;
}

.hero-container{
    max-width:1200px;
    margin:auto;
    width:100%;
}

.hero-content{
    max-width:620px;
}

.hero-tagline{
    display:inline-block;
    background:rgba(255,255,255,0.12);
    padding:8px 16px;
    border-radius:30px;
    font-size:14px;
    letter-spacing:0.5px;
    margin-bottom:20px;
}

.hero-content h1{
    font-size:54px;
    line-height:1.2;
    margin-bottom:20px;
    font-weight:700;
}

.hero-content h1 span{
    color:#FF7A00;
}

.hero-content p{
    font-size:17px;
    line-height:1.7;
    color:#e2e2e2;
    margin-bottom:36px;
}

.hero-buttons{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
}

.btn-primary{
    background:#FF7A00;
    color:#fff;
    padding:14px 32px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s ease;
}

.btn-primary:hover{
    background:#e66e00;
}

.btn-secondary{
    border:2px solid #ffffff;
    color:#ffffff;
    padding:12px 30px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s ease;
}

.btn-secondary:hover{
    background:#ffffff;
    color:#000;
}

@media(max-width:768px){
    .hero-content h1{
        font-size:40px;
    }
}

@media(max-width:480px){
    .hero-banner{
        min-height:85vh;
    }

    .hero-content h1{
        font-size:32px;
    }

    .hero-content p{
        font-size:15px;
    }
}


/* ===== CATEGORY SECTION ===== */
.category-section{
    padding:100px 20px;
    background:#F5F1EB;
}

.category-header{
    text-align:center;
    max-width:700px;
    margin:0 auto 60px;
}

.category-header h2{
    font-size:40px;
    color:#0B1C2D;
    margin-bottom:14px;
}

.category-header p{
    font-size:16px;
    color:#555;
    line-height:1.6;
}

.category-grid{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:36px;
}

.category-card{
    background:#ffffff;
    border-radius:14px;
    padding:46px 32px;
    text-align:center;
    box-shadow:0 20px 40px rgba(0,0,0,0.08);
    transition:0.35s ease;
    position:relative;
    overflow:hidden;
}

.category-card::before{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(135deg, rgba(255,122,0,0.15), transparent);
    opacity:0;
    transition:0.35s;
}

.category-card:hover::before{
    opacity:1;
}

.category-card:hover{
    transform:translateY(-12px);
}

.category-icon{
    font-size:52px;
    margin-bottom:22px;
}

.category-card h3{
    font-size:22px;
    color:#0B1C2D;
    margin-bottom:14px;
}

.category-card p{
    font-size:15px;
    color:#666;
    line-height:1.7;
    margin-bottom:28px;
}

.category-btn{
    display:inline-block;
    padding:12px 28px;
    background:#FF7A00;
    color:#ffffff;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.category-btn:hover{
    background:#e66e00;
}

@media(max-width:992px){
    .category-grid{
        grid-template-columns:repeat(2, 1fr);
    }
}

@media(max-width:600px){
    .category-grid{
        grid-template-columns:1fr;
    }

    .category-header h2{
        font-size:32px;
    }
}


/* ===== PRODUCTS SECTION ===== */
.products-section{
    padding:100px 20px;
    background:#ffffff;
}

.products-header{
    text-align:center;
    max-width:700px;
    margin:0 auto 60px;
}

.products-header h2{
    font-size:40px;
    color:#0B1C2D;
    margin-bottom:14px;
}

.products-header p{
    font-size:16px;
    color:#555;
    line-height:1.6;
}

.products-grid{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:30px;
}

.product-card{
    background:#F9F9F9;
    border-radius:14px;
    overflow:hidden;
    display:flex;
    flex-direction:column;
    height:100%;
    box-shadow:0 16px 30px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.product-card:hover{
    transform:translateY(-10px);
}

.product-image{
    height:220px;
    background:
        linear-gradient(135deg, #0B1C2D, #111111);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#ffffff;
    font-weight:600;
    letter-spacing:0.5px;
}

.product-content{
    padding:26px;
    display:flex;
    flex-direction:column;
    flex:1;
}

.product-content h3{
    font-size:18px;
    color:#0B1C2D;
    margin-bottom:14px;
    min-height:44px; 
}

.product-content p{
    font-size:14px;
    color:#666;
    line-height:1.7;
    margin-bottom:24px;
    min-height:72px; /* equal description height */
}

.product-bottom{
    margin-top:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
}

.price{
    font-size:18px;
    font-weight:700;
    color:#0B1C2D;
}

.cart-btn{
    background:#FF7A00;
    color:#ffffff;
    padding:10px 20px;
    border-radius:6px;
    text-decoration:none;
    font-weight:600;
    font-size:14px;
    transition:0.3s;
}

.cart-btn:hover{
    background:#e66e00;
}

@media(max-width:1100px){
    .products-grid{
        grid-template-columns:repeat(3, 1fr);
    }
}

@media(max-width:768px){
    .products-grid{
        grid-template-columns:repeat(2, 1fr);
    }
}

@media(max-width:480px){
    .products-grid{
        grid-template-columns:1fr;
    }

    .products-header h2{
        font-size:32px;
    }
}


/* ===== ABOUT SECTION ===== */
.about-section{
    padding:110px 20px;
    background:#F5F1EB;
}

.about-container{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:1.2fr 0.8fr;
    gap:60px;
    align-items:center;
}

.about-tag{
    display:inline-block;
    background:#0B1C2D;
    color:#ffffff;
    padding:8px 16px;
    border-radius:30px;
    font-size:14px;
    margin-bottom:20px;
}

.about-content h2{
    font-size:38px;
    line-height:1.3;
    color:#0B1C2D;
    margin-bottom:24px;
}

.about-content h2 span{
    color:#FF7A00;
}

.about-content p{
    font-size:16px;
    color:#555;
    line-height:1.8;
    margin-bottom:18px;
}

.about-points{
    margin:26px 0 36px;
}

.point{
    font-size:15px;
    color:#0B1C2D;
    margin-bottom:10px;
    font-weight:500;
}

.about-btn{
    display:inline-block;
    background:#FF7A00;
    color:#ffffff;
    padding:14px 32px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.about-btn:hover{
    background:#e66e00;
}

.about-box{
    background:#ffffff;
    border-radius:16px;
    padding:40px 30px;
    box-shadow:0 20px 40px rgba(0,0,0,0.08);
    display:grid;
    grid-template-columns:1fr;
    gap:30px;
}

.box-item{
    text-align:center;
}

.box-item h3{
    font-size:36px;
    color:#FF7A00;
    margin-bottom:6px;
}

.box-item span{
    font-size:14px;
    color:#666;
}

@media(max-width:992px){
    .about-container{
        grid-template-columns:1fr;
        gap:50px;
    }

    .about-content h2{
        font-size:32px;
    }
}

@media(max-width:480px){
    .about-content h2{
        font-size:28px;
    }
}


/* ===== TESTIMONIAL SECTION ===== */
.testimonial-section{
    padding:100px 20px;
    background:#ffffff;
}

.testimonial-header{
    text-align:center;
    max-width:720px;
    margin:0 auto 60px;
}

.testimonial-header h2{
    font-size:40px;
    color:#0B1C2D;
    margin-bottom:14px;
}

.testimonial-header p{
    font-size:16px;
    color:#555;
    line-height:1.6;
}

.testimonial-grid{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:32px;
}

.testimonial-card{
    background:#F9F9F9;
    border-radius:14px;
    padding:40px 32px;
    box-shadow:0 18px 36px rgba(0,0,0,0.08);
    display:flex;
    flex-direction:column;
    height:100%;
    transition:0.3s ease;
}

.testimonial-card:hover{
    transform:translateY(-10px);
}

.testimonial-text{
    font-size:15px;
    color:#555;
    line-height:1.8;
    margin-bottom:28px;
    min-height:120px; /* equal height */
}

.testimonial-author{
    margin-top:auto;
}

.testimonial-author h4{
    font-size:17px;
    color:#0B1C2D;
    margin-bottom:4px;
}

.testimonial-author span{
    font-size:14px;
    color:#888;
}

@media(max-width:992px){
    .testimonial-grid{
        grid-template-columns:repeat(2, 1fr);
    }
}

@media(max-width:600px){
    .testimonial-grid{
        grid-template-columns:1fr;
    }

    .testimonial-header h2{
        font-size:32px;
    }
}


/* ===== CALL TO ACTION SECTION ===== */
.cta-section{
    padding:100px 20px;
    background:
        linear-gradient(135deg, #0B1C2D, #111111);
    color:#ffffff;
    text-align:center;
}

.cta-container{
    max-width:900px;
    margin:auto;
}

.cta-container h2{
    font-size:42px;
    margin-bottom:20px;
    line-height:1.3;
}

.cta-container p{
    font-size:17px;
    color:#e0e0e0;
    margin-bottom:36px;
    line-height:1.7;
}

.cta-btn{
    display:inline-block;
    background:#FF7A00;
    color:#ffffff;
    padding:16px 40px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    font-size:16px;
    transition:0.3s ease;
}

.cta-btn:hover{
    background:#e66e00;
}

@media(max-width:768px){
    .cta-container h2{
        font-size:34px;
    }
}

@media(max-width:480px){
    .cta-container h2{
        font-size:28px;
    }

    .cta-container p{
        font-size:15px;
    }
}


/* ===== CONTACT SECTION ===== */
.contact-section{
    padding:110px 20px;
    background:#F5F1EB;
}

.contact-container{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
}

/* LEFT */
.contact-tag{
    display:inline-block;
    background:#0B1C2D;
    color:#fff;
    padding:8px 18px;
    border-radius:30px;
    font-size:14px;
    margin-bottom:18px;
}

.contact-info h2{
    font-size:38px;
    color:#0B1C2D;
    margin-bottom:22px;
}

.contact-info h2 span{
    color:#FF7A00;
}

.contact-info p{
    font-size:16px;
    color:#555;
    margin-bottom:34px;
    line-height:1.7;
}

.detail{
    margin-bottom:18px;
}

.detail strong{
    display:block;
    color:#0B1C2D;
    font-size:15px;
}

.detail span{
    font-size:14px;
    color:#666;
}

/* FORM */
.contact-form{
    background:#ffffff;
    padding:40px;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,0.08);
}

.form-group{
    margin-bottom:18px;
}

.form-group input,
.form-group textarea{
    width:100%;
    padding:14px 16px;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:14px;
}

.form-group input:focus,
.form-group textarea:focus{
    border-color:#FF7A00;
    outline:none;
}

.contact-btn{
    width:100%;
    background:#FF7A00;
    color:#fff;
    padding:14px;
    border:none;
    border-radius:8px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
}

.contact-btn:hover{
    background:#e66e00;
}

/* THANK YOU MESSAGE */
.thank-you-message{
    display:none;
    text-align:center;
    padding:40px 20px;
}

.thank-you-message h3{
    font-size:26px;
    color:#0B1C2D;
    margin-bottom:12px;
}

.thank-you-message p{
    font-size:15px;
    color:#555;
}

/* RESPONSIVE */
@media(max-width:992px){
    .contact-container{
        grid-template-columns:1fr;
    }

    .contact-info h2{
        font-size:32px;
    }
}

@media(max-width:480px){
    .contact-info h2{
        font-size:28px;
    }
}


/* ===== NEW FOOTER UI ===== */
.new-footer{
  background:#081520;
  color:#ffffff;
  padding:80px 25px 20px;
  font-family: 'Poppins', sans-serif;
}

/* GRID WRAPPER */
.footer-wrapper{
  max-width:1200px;
  margin:auto;
  display:grid;
  grid-template-columns:2fr 2fr 1.7fr;
  gap:50px;
  align-items:flex-start;
}

/* LOGO */
.footer-logo{
  font-size:30px;
  font-weight:800;
  letter-spacing:.5px;
}

.footer-logo span{
  color:#FF8A1F;
}

.brand-text{
  margin-top:12px;
  color:#cfd3da;
  line-height:1.8;
  font-size:14px;
}

/* TITLE */
.footer-title{
  font-size:18px;
  margin-bottom:12px;
}

/* NEWSLETTER */
.newsletter-text{
  color:#d0d4dc;
  font-size:14px;
  margin-bottom:10px;
}

.newsletter-form{
  display:flex;
  gap:10px;
  margin-top:8px;
}

.newsletter-form input{
  flex:1;
  padding:12px 14px;
  border-radius:8px;
  border:none;
  outline:none;
  background:#0f2235;
  color:#fff;
}

.newsletter-form button{
  padding:12px 18px;
  border-radius:8px;
  border:none;
  background:#FF8A1F;
  color:#111;
  font-weight:600;
  cursor:pointer;
  transition:.3s;
}

.newsletter-form button:hover{
  background:#ff9f47;
}

.privacy-note{
  margin-top:8px;
  font-size:12px;
  color:#aeb4c0;
}

/* ADDRESS */
.address{
  color:#d3d7e0;
  line-height:1.9;
  font-size:14px;
  margin-bottom:10px;
}

/* COPYRIGHT */
.footer-copy{
  margin-top:60px;
  text-align:center;
  font-size:13px;
  color:#9aa1ad;
  border-top:1px solid rgba(255,255,255,.1);
  padding-top:16px;
}

/* THANKS POPUP */
.thanks-box{
  position:fixed;
  bottom:25px;
  right:-250px;
  background:#FF8A1F;
  color:#111;
  padding:12px 18px;
  border-radius:10px;
  font-weight:600;
  transition:.4s;
}

.thanks-box.show{
  right:25px;
}

/* ===== RESPONSIVE ===== */
@media(max-width:992px){
  .footer-wrapper{
    grid-template-columns:1fr 1fr;
  }
}

@media(max-width:700px){
  .footer-wrapper{
    grid-template-columns:1fr;
    text-align:center;
  }

  .newsletter-form{
    flex-direction:column;
  }

  .thanks-box{
    left:50%;
    right:auto;
    transform:translateX(-50%);
  }
}


/* ===== COOKIE CONSENT ===== */
.cookie-consent{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:#0B1C2D;
    color:#ffffff;
    padding:20px;
    z-index:9999;
    box-shadow:0 -10px 30px rgba(0,0,0,0.2);
}

.cookie-content{
    max-width:1200px;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    flex-wrap:wrap;
}

.cookie-content p{
    font-size:14px;
    color:#e0e0e0;
    line-height:1.6;
    margin:0;
    flex:1;
}

.cookie-content a{
    color:#FF7A00;
    text-decoration:underline;
}

/* BUTTONS */
.cookie-buttons{
    display:flex;
    gap:14px;
}

.cookie-buttons button{
    padding:10px 22px;
    border:none;
    border-radius:6px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
}

/* ACCEPT */
.cookie-accept{
    background:#FF7A00;
    color:#ffffff;
}

.cookie-accept:hover{
    background:#e66e00;
}

/* DECLINE */
.cookie-decline{
    background:transparent;
    border:2px solid #ffffff;
    color:#ffffff;
}

.cookie-decline:hover{
    background:#ffffff;
    color:#000000;
}

/* RESPONSIVE */
@media(max-width:768px){
    .cookie-content{
        flex-direction:column;
        align-items:flex-start;
    }

    .cookie-buttons{
        width:100%;
    }

    .cookie-buttons button{
        width:100%;
    }
}


/* ===== PRODUCTS SECTION ===== */
.products-section{
    padding:100px 20px;
    background:#ffffff;
}

/* HEADER */
.products-header{
    text-align:center;
    max-width:700px;
    margin:0 auto 60px;
}

.products-header h2{
    font-size:40px;
    color:#0B1C2D;
    margin-bottom:14px;
}

.products-header p{
    font-size:16px;
    color:#555;
    line-height:1.6;
}

/* GRID */
.products-grid{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:30px;
}

/* CARD */
.product-card{
    background:#F9F9F9;
    border-radius:14px;
    overflow:hidden;
    display:flex;
    flex-direction:column;
    height:100%;
    box-shadow:0 16px 30px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.product-card:hover{
    transform:translateY(-10px);
}

/* IMAGE */
.product-image{
    height:220px;
    background:#f1f1f1;
    overflow:hidden;
}

.product-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.3s ease;
}

.product-card:hover .product-image img{
    transform:scale(1.05);
}

/* CONTENT */
.product-content{
    padding:26px;
    display:flex;
    flex-direction:column;
    flex:1;
}

.product-content h3{
    font-size:18px;
    color:#0B1C2D;
    margin-bottom:14px;
    min-height:44px;
}

.product-content p{
    font-size:14px;
    color:#666;
    line-height:1.7;
    margin-bottom:24px;
    min-height:72px;
}

/* BOTTOM */
.product-bottom{
    margin-top:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
}

.price{
    font-size:18px;
    font-weight:700;
    color:#0B1C2D;
}

/* BUTTON */
.cart-btn{
    background:#FF7A00;
    color:#ffffff;
    padding:10px 20px;
    border-radius:6px;
    text-decoration:none;
    font-weight:600;
    font-size:14px;
    transition:0.3s;
}

.cart-btn:hover{
    background:#e66e00;
}

/* RESPONSIVE */
@media(max-width:1100px){
    .products-grid{
        grid-template-columns:repeat(3, 1fr);
    }
}

@media(max-width:768px){
    .products-grid{
        grid-template-columns:repeat(2, 1fr);
    }
}

@media(max-width:480px){
    .products-grid{
        grid-template-columns:1fr;
    }

    .products-header h2{
        font-size:32px;
    }
}



</style>
</head>

<body>

<!-- ===== COOKIE CONSENT START ===== -->
<div class="cookie-consent" id="cookieConsent">
    <div class="cookie-content">
        <p>
            We use cookies to improve your browsing experience,
            analyze site traffic, and personalize content.
            By clicking “Accept”, you agree to our
            <a href="#contact">Cookie Policy</a>.
        </p>

        <div class="cookie-buttons">
            <button class="cookie-accept" onclick="acceptCookies()">
                Accept
            </button>
            <button class="cookie-decline" onclick="declineCookies()">
                Decline
            </button>
        </div>
    </div>
</div>
<!-- ===== COOKIE CONSENT END ===== -->


<div class="topbar"id="home">
    <div class="topbar-inner">
        <span>🚚 Free Shipping Across USA on Orders $99+</span>
        <span>📞 Support: +1 (800) 555-0199</span>
    </div>
</div>

<header class="header">
    <div class="header-inner">

        <div class="logo">
            Urban<span>Carry</span>
        </div>

        <nav class="nav-menu">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
            <a href="#shop">Shop</a>
            <a href="#category">Category</a>
        </nav>

        <div class="header-actions">
            <a href="#contact">Account</a>
            <a href="#contact">Cart (0)</a>
            <a href="#contact" class="shop-btn">Shop Now</a>
        </div>

        <div class="hamburger" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>

    <!-- MOBILE MENU -->
    <div class="mobile-menu" id="mobileMenu">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
            <a href="#shop">Shop</a>
            <a href="#category">Category</a>
    </div>
</header>


<section class="hero-banner" >
    <div class="hero-container">

        <div class="hero-content">
            <span class="hero-tagline">Premium Bag Packs • USA Brand</span>

            <h1>
                Built for Work, Travel  
                <br>
                <span>Designed for Everyday Carry</span>
            </h1>

            <p>
                Discover premium office backpacks, travel bags, and luggage
                crafted for durability, comfort, and modern lifestyle.
                Trusted by travelers and professionals across the USA.
            </p>

            <div class="hero-buttons">
                <a href="#shop" class="btn-primary">Shop Now</a>
                <a href="#contact" class="btn-secondary">Click Here to Continue</a>
            </div>
        </div>

    </div>
</section>


<section class="category-section" id="category">

    <div class="category-header">
        <h2>Shop by Category</h2>
        <p>
            Explore our premium range of office backpacks, travel bags,
            and durable luggage designed for every journey.
        </p>
    </div>

    <div class="category-grid">

        <div class="category-card office">
            <div class="category-icon">🎒</div>
            <h3>Office Backpacks</h3>
            <p>
                Smart, lightweight, and professional backpacks
                designed for laptops, documents, and daily office use.
            </p>
            <a href="#contact" class="category-btn">Shop Office Bags</a>
        </div>

        <div class="category-card travel">
            <div class="category-icon">✈️</div>
            <h3>Travel Bags</h3>
            <p>
                Comfortable and spacious travel backpacks
                perfect for weekend trips and frequent flyers.
            </p>
            <a href="#contact" class="category-btn">Shop Travel Bags</a>
        </div>

        <div class="category-card luggage">
            <div class="category-icon">🧳</div>
            <h3>Luggage Collection</h3>
            <p>
                Strong, secure, and stylish luggage options
                built to handle long journeys with ease.
            </p>
            <a href="#contact" class="category-btn">Shop Luggage</a>
        </div>

    </div>

</section>


<!-- ===== FEATURED PRODUCTS SECTION START ===== -->
<section class="products-section" id="shop">

    <div class="products-header">
        <h2>Featured Products</h2>
        <p>
            Premium backpacks and luggage designed for office,
            travel, and everyday use across the USA.
        </p>
    </div>

    <div class="products-grid">

        <!-- PRODUCT 1 -->
        <div class="product-card">
            <div class="product-image">
                <img src="p1.jpg" alt="Executive Office Backpack" loading="lazy">
            </div>

            <div class="product-content">
                <h3>Executive Office Backpack</h3>

                <p>
                    Professional backpack with padded laptop sleeve,
                    premium fabric, and smart internal compartments.
                </p>

                <div class="product-bottom">
                    <span class="price">$89.00</span>
                    <a href="#contact" class="cart-btn">Add to Cart</a>
                </div>
            </div>
        </div>

        <!-- PRODUCT 2 -->
        <div class="product-card">
            <div class="product-image">
                <img src="p2.jpg" alt="Compact Travel Backpack" loading="lazy">
            </div>

            <div class="product-content">
                <h3>Compact Travel Backpack</h3>

                <p>
                    Lightweight travel backpack designed for short trips,
                    airline carry-on use, and daily commuting.
                </p>

                <div class="product-bottom">
                    <span class="price">$99.00</span>
                    <a href="#contact" class="cart-btn">Add to Cart</a>
                </div>
            </div>
        </div>

        <!-- PRODUCT 3 -->
        <div class="product-card">
            <div class="product-image">
                <img src="p3.jpg" alt="Hard Shell Cabin Luggage" loading="lazy">
            </div>

            <div class="product-content">
                <h3>Hard Shell Cabin Luggage</h3>

                <p>
                    Durable hard-shell luggage with secure lock,
                    smooth wheels, and organized interior space.
                </p>

                <div class="product-bottom">
                    <span class="price">$149.00</span>
                    <a href="#contact" class="cart-btn">Add to Cart</a>
                </div>
            </div>
        </div>

        <!-- PRODUCT 4 -->
        <div class="product-card">
            <div class="product-image">
                <img src="p4.jpg" alt="Urban Daily Backpack" loading="lazy">
            </div>

            <div class="product-content">
                <h3>Urban Daily Backpack</h3>

                <p>
                    Minimal everyday backpack with water-resistant
                    fabric, comfort padding, and clean design.
                </p>

                <div class="product-bottom">
                    <span class="price">$79.00</span>
                    <a href="#contact" class="cart-btn">Add to Cart</a>
                </div>
            </div>
        </div>

    </div>

</section>

<section class="about-section" id="about">

    <div class="about-container">

        <div class="about-content">
            <span class="about-tag">About Our Brand</span>

            <h2>
                Designed for Modern Life,  
                <span>Built to Move With You</span>
            </h2>

            <p>
                At UrbanCarry, we design premium backpacks, travel bags,
                and luggage for people who live fast-paced, mobile lives.
                Our products are crafted to balance durability, comfort,
                and clean design—whether you're commuting to the office,
                boarding a flight, or exploring new cities.
            </p>

            <p>
                Inspired by modern American lifestyles, every bag is
                tested for real-world use. From reinforced stitching
                to smart compartments, we focus on details that make
                everyday carry easier, safer, and more organized.
            </p>

            <div class="about-points">
                <div class="point">✔ Premium Quality Materials</div>
                <div class="point">✔ Designed for Work & Travel</div>
                <div class="point">✔ Trusted Across the USA</div>
            </div>

            <a href="#shop" class="about-btn">Explore Our Collection</a>
        </div>

        <div class="about-box">
            <div class="box-item">
                <h3>10k+</h3>
                <span>Happy Customers</span>
            </div>

            <div class="box-item">
                <h3>50+</h3>
                <span>Bag Designs</span>
            </div>

            <div class="box-item">
                <h3>5★</h3>
                <span>Customer Rating</span>
            </div>
        </div>

    </div>

</section>


<section class="testimonial-section" id="testimonials">

    <div class="testimonial-header">
        <h2>What Our Customers Say</h2>
        <p>
            Thousands of professionals and travelers across the USA
            trust UrbanCarry for their everyday and travel needs.
        </p>
    </div>

    <div class="testimonial-grid">

        <div class="testimonial-card">
            <p class="testimonial-text">
                “The office backpack quality exceeded my expectations.
                Plenty of space for my laptop and accessories, and it
                looks professional for daily work use.”
            </p>

            <div class="testimonial-author">
                <h4>Michael Carter</h4>
                <span>Product Manager • New York</span>
            </div>
        </div>

        <div class="testimonial-card">
            <p class="testimonial-text">
                “I travel frequently for work, and this backpack has
                been a game changer. Lightweight, durable, and very
                comfortable even on long trips.”
            </p>

            <div class="testimonial-author">
                <h4>Jessica Williams</h4>
                <span>Marketing Consultant • California</span>
            </div>
        </div>

        <div class="testimonial-card">
            <p class="testimonial-text">
                “The luggage quality is outstanding. Smooth wheels,
                solid build, and modern design. Perfect for both short
                and long-distance travel.”
            </p>

            <div class="testimonial-author">
                <h4>Daniel Thompson</h4>
                <span>Business Traveler • Texas</span>
            </div>
        </div>

    </div>

</section>


<section class="cta-section" id="cta">

    <div class="cta-container">

        <h2>
            Ready to Upgrade Your Everyday Carry?
        </h2>

        <p>
            Explore premium backpacks and luggage designed for
            professionals and travelers across the USA.
        </p>

        <a href="#contact" class="cta-btn">
            Click Here to Continue
        </a>

    </div>

</section>


<!-- ===== CONTACT SECTION START ===== -->
<section class="contact-section" id="contact">

    <div class="contact-container">

        <!-- LEFT INFO -->
        <div class="contact-info">
            <span class="contact-tag">Contact Us</span>

            <h2>
                We’d Love to Hear  
                <span>From You</span>
            </h2>

            <p>
                Have questions about our backpacks, travel bags,
                or luggage? Our team is always ready to help.
            </p>

            <div class="contact-details">
                <div class="detail">
                    <strong>📍 Address</strong>
                    <span>425 Market Street, San Francisco, CA 94105, USA</span>
                </div>

                <div class="detail">
                    <strong>📞 Phone</strong>
                    <span>+1 (800) 555-0199</span>
                </div>

                <div class="detail">
                    <strong>✉️ Email</strong>
                    <span>support@urbancarry.com</span>
                </div>
            </div>
        </div>

        <!-- RIGHT FORM -->
        <div class="contact-form">

            <!-- FORM -->
            <form id="contactForm">

                <div class="form-group">
                    <input type="text" placeholder="Your Name" required>
                </div>

                <div class="form-group">
                    <input type="email" placeholder="Your Email Address" required>
                </div>

                <div class="form-group">
                    <input type="text" placeholder="Subject">
                </div>

                <div class="form-group">
                    <textarea placeholder="Your Message" rows="5" required></textarea>
                </div>

                <button type="submit" class="contact-btn">
                    Send Message
                </button>

            </form>

            <!-- THANK YOU MESSAGE -->
            <div class="thank-you-message" id="thankYouMessage">
                <h3>Thank You for Submitting!</h3>
                <p>
                    Your message has been successfully received.  
                    Our team will get back to you shortly.
                </p>
            </div>

        </div>

    </div>

</section>
<!-- ===== CONTACT SECTION END ===== -->


<!-- ========= MODERN FOOTER SECTION ========= -->
<footer class="new-footer">

  <div class="footer-wrapper">

    <!-- BRAND / LOGO -->
    <div class="footer-box">
      <h2 class="footer-logo">
        Urban<span>Carry</span>
      </h2>

      <p class="brand-text">
        Premium USA-based backpack & luggage brand delivering
        stylish, durable and functional bags for modern lifestyle.
      </p>
    </div>


    <!-- NEWSLETTER -->
    <div class="footer-box">
      <h3 class="footer-title">Subscribe to Newsletter</h3>

      <p class="newsletter-text">
        Get updates on new arrivals & exclusive offers.
      </p>

      <form class="newsletter-form" onsubmit="showThanks(event)">
        <input type="email" placeholder="Enter your email" required>
        <button type="submit">Subscribe</button>
      </form>

      <p class="privacy-note">
        We respect your privacy. No spam ever.
      </p>
    </div>


    <!-- ADDRESS / CONTACT -->
    <div class="footer-box">
      <h3 class="footer-title">Our Office</h3>

      <p class="address">
        425 Market Street<br>
        San Francisco, CA 94105<br>
        United States
      </p>

      <p class="address">
        📞 +1 (800) 555-0199<br>
        ✉️ support@urbancarry.com
      </p>
    </div>

  </div>


  <!-- COPYRIGHT -->
  <div class="footer-copy">
    © <?php echo date("Y"); ?> UrbanCarry — All Rights Reserved.
  </div>

</footer>


<!-- Thanks Popup (Front-End Only) -->
<div class="thanks-box" id="thanksBox">
  Thanks for subscribing! 🎉
</div>


<script>
function showThanks(e){
  e.preventDefault();
  const box = document.getElementById("thanksBox");
  box.classList.add("show");

  setTimeout(()=> box.classList.remove("show"), 2500);
}
</script>







<script>
function acceptCookies(){
    localStorage.setItem("cookieConsent", "accepted");
    document.getElementById("cookieConsent").style.display = "none";
}

function declineCookies(){
    localStorage.setItem("cookieConsent", "declined");
    document.getElementById("cookieConsent").style.display = "none";
}

// Check on page load
window.onload = function(){
    if(localStorage.getItem("cookieConsent")){
        document.getElementById("cookieConsent").style.display = "none";
    }
};
</script>


<script>
document.getElementById("contactForm").addEventListener("submit", function(e){
    e.preventDefault(); // stop reload

    // hide form
    this.style.display = "none";

    // show thank you message
    document.getElementById("thankYouMessage").style.display = "block";
});
</script>

<!-- ===== JS ===== -->
<script>
function toggleMenu(){
    document.getElementById("mobileMenu").classList.toggle("show");
}
</script>

</body>
</html>
