
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo isset($pageTitle)
            ? $pageTitle
            : 'Sri Krishna Xerox'; ?>
    </title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

        <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    


    
    <?php
$baseUrl = "/SriKrishnaXerox/";
?>

<!-- PAGE CSS -->
<?php if(isset($pageCss)) : ?>

    <?php if(is_array($pageCss)) : ?>

        <?php foreach($pageCss as $css) : ?>

            <link rel="stylesheet"
                  href="<?= $baseUrl ?>assets/<?= $css; ?>">

        <?php endforeach; ?>

    <?php else : ?>

        <link rel="stylesheet"
              href="<?= $baseUrl ?>assets/<?= $pageCss; ?>">

    <?php endif; ?>

<?php endif; ?>

</head>



    <!-- CSS -->
    <style>
        /*=========================
ROOT COLORS
=========================*/
:root{
    --primary-red:#d92528;
    --primary-green:#18b52a;
    --primary-yellow:#f5da11;
    --white:#ffffff;
    --black:#222222;
}

/*=========================
TOPBAR
=========================*/
.skx-topbar{
    position: sticky;
    top: 0;
    z-index: 9999;
    background: var(--primary-red);
    border-bottom: 2px solid var(--primary-yellow);
    font-size: 13px;
    min-height: 42px;
    display: flex;
    align-items: center;
}

/* inner spacing */
.skx-topbar .container-fluid{
    padding-left: 20px;
    padding-right: 20px;
}

/* left section */
.skx-topbar-left{
    display: flex;
    align-items: center;
    gap: 18px;
    height: 42px;
}

.skx-contact-item{
    color: var(--white);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: .3s;
    font-size: 13px;
    font-weight: 500;
}

.skx-contact-item:hover{
    color: var(--primary-yellow);
}

.skx-contact-item i{
    color: var(--primary-yellow);
    font-size: 12px;
}

/* marquee section */
.skx-marquee{
    height: 42px;
    display: flex;
    align-items: center;
    color: white;
    overflow: hidden;
}

.skx-marquee marquee{
    font-size: 13px;
    font-weight: 500;
    color: #fff;
}

/* right section */
.skx-working-time{
    background: var(--primary-green);
    color: white;
    height: 42px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.skx-working-time i{
    color: var(--primary-yellow);
}

/*=========================
TABLET
=========================*/
@media(max-width:991px){

    .skx-topbar{
        min-height: 38px;
    }

    .skx-topbar-left{
        gap: 10px;
        height: 38px;
    }

    .skx-contact-item{
        font-size: 12px;
    }

    .skx-marquee{
        height: 38px;
    }

    .skx-working-time{
        height: 38px;
        font-size: 12px;
        padding: 0 10px;
    }
}

/*=========================
MOBILE
=========================*/
@media(max-width:767px){

    .skx-topbar{
        min-height: 38px;
    }

    /* hide left contact */
    .skx-topbar-left{
        display: none;
    }

    .skx-marquee{
        padding-left: 10px;
        justify-content: flex-start;
        height: 38px;
    }

    .skx-marquee marquee{
        font-size: 12px;
    }

    .skx-working-time{
        font-size: 11px;
        text-align: center;
        padding: 0 8px;
        height: 38px;
    }

    .skx-working-time i{
        display: none;
    }
}

/* small mobile */
@media(max-width:480px){

    .skx-working-time{
        font-size: 10px;
    }

    .skx-marquee marquee{
        font-size: 11px;
    }
}


/*=========================================
ROOT COLORS
=========================================*/
:root{
    --primary-red:#d92528;
    --primary-green:#18b52a;
    --primary-yellow:#f5da11;
    --black:#1f1f1f;
    --white:#ffffff;
    --text:#555555;
}


/*=========================================
NAVBAR WRAPPER
=========================================*/
.skx-navbar-wrapper{
    position: sticky;
    top: 42px;
    z-index: 999;
    background: var(--white);
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}


/*=========================================
NAVBAR
=========================================*/
.skx-navbar{
    background: var(--white);
    min-height: 78px;
    padding: 0;
}


/*=========================================
LOGO
=========================================*/
.skx-logo img{
    height: 62px;
    width: auto;
}


/*=========================================
NAV LINKS
=========================================*/
.navbar-nav{
    gap: 5px;
}

.navbar-nav .nav-link{
    color: var(--black);
    font-size: 15px;
    font-weight: 600;
    padding: 28px 16px !important;
    position: relative;
    transition: .3s ease;
}

.navbar-nav .nav-link:hover{
    color: var(--primary-red);
}

.navbar-nav .nav-link.active{
    color: var(--primary-red);
}


/* underline hover */
.navbar-nav .nav-link::after{
    content:"";
    position:absolute;
    left:15px;
    bottom:20px;
    width:0;
    height:3px;
    background:var(--primary-yellow);
    border-radius:20px;
    transition:.3s;
}

.navbar-nav .nav-link:hover::after{
    width:55%;
}


/*=========================================
REMOVE SERVICES ARROW
=========================================*/
.dropdown-toggle::after{
    display:none !important;
}


/*=========================================
SERVICES DROPDOWN
=========================================*/
.skx-service-dropdown{
    border:none;
    border-top:4px solid var(--primary-red);
    border-radius:16px;
    padding:12px;
    min-width:280px;
    margin-top:0;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
}

/* desktop hover */
@media(min-width:1200px){

    .dropdown:hover .dropdown-menu{
        display:block;
    }
}

.skx-service-dropdown li{
    margin-bottom:6px;
}

.skx-service-dropdown li:last-child{
    margin-bottom:0;
}

.skx-service-dropdown .dropdown-item{
    font-size:15px;
    font-weight:600;
    color:var(--text);
    padding:14px 18px;
    border-radius:10px;
    transition:.3s ease;
}

.skx-service-dropdown .dropdown-item:hover{
    background:#fff4f4;
    color:var(--primary-red);
    padding-left:24px;
}


/*=========================================
ENQUIRY BUTTON
=========================================*/
.skx-enquiry-btn{
    background:var(--primary-red);
    color:var(--white);
    text-decoration:none;
    padding:14px 24px;
    border-radius:8px;
    font-size:15px;
    font-weight:700;
    transition:.3s ease;
}

.skx-enquiry-btn:hover{
    background:var(--primary-green);
    color:var(--white);
}


/*=========================================
MOBILE TOGGLER
=========================================*/
.navbar-toggler{
    padding:8px;
}

.navbar-toggler:focus{
    box-shadow:none;
}

.navbar-toggler-icon{
    background-image:none;
    position:relative;
    width:30px;
    height:22px;
}

.navbar-toggler-icon::before,
.navbar-toggler-icon::after{
    content:"";
    position:absolute;
    left:0;
    width:100%;
    height:3px;
    background:var(--primary-red);
    border-radius:20px;
}

.navbar-toggler-icon::before{
    top:0;
    box-shadow:0 9px 0 var(--primary-red);
}

.navbar-toggler-icon::after{
    bottom:0;
}


/*=========================================
TABLET
=========================================*/
@media(max-width:1199px){

    .skx-navbar{
        min-height:72px;
        padding:12px 0;
    }

    .skx-logo img{
        height:56px;
    }

    .navbar-collapse{
        background:#fff;
        margin-top:15px;
        border-radius:14px;
        padding:20px;
        box-shadow:0 5px 20px rgba(0,0,0,.08);
    }

    .navbar-nav{
        width:100%;
        align-items:flex-start !important;
        gap:0;
    }

    .navbar-nav .nav-item{
        width:100%;
        border-bottom:1px solid #eee;
    }

    .navbar-nav .nav-link{
        width:100%;
        padding:16px 0 !important;
    }

    .navbar-nav .nav-link::after{
        display:none;
    }

    .skx-service-dropdown{
        position:static !important;
        width:100%;
        min-width:100%;
        box-shadow:none;
        border:none;
        background:#fafafa;
        border-radius:12px;
        padding:10px;
        margin-top:10px;
    }

    .skx-service-dropdown .dropdown-item{
        padding:14px 15px;
        font-size:14px;
    }

    .skx-enquiry-btn{
        width:100%;
        text-align:center;
        margin-top:20px;
    }
}


/*=========================================
MOBILE
=========================================*/
@media(max-width:767px){

    .skx-navbar-wrapper{
        top:38px;
    }

    .skx-navbar{
        min-height:65px;
    }

    .skx-logo img{
        height:48px;
    }

    .navbar-nav .nav-link{
        font-size:15px;
    }

    .skx-service-dropdown .dropdown-item{
        font-size:14px;
    }
}


/*=========================================
SMALL MOBILE
=========================================*/
@media(max-width:480px){

    .skx-logo img{
        height:42px;
    }

    .navbar-nav .nav-link{
        font-size:14px;
    }

    .skx-service-dropdown .dropdown-item{
        font-size:13px;
    }
}






/*==================================
FOOTER
==================================*/

.skx-footer{
    background:#3b0d12;
    color:#fff;
    padding-top:80px;
    position:relative;
}

.skx-footer::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:6px;
    background:#d92528;
}

/* GRID */

.footer-grid{
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1.3fr;
    gap:50px;
}

/* LOGO */

.footer-logo{
    max-width:180px;
    margin-bottom:20px;
}

.footer-about p{
    color:#d8d8d8;
    line-height:1.9;
    margin-bottom:25px;
}

/* TITLES */

.footer-column h3{
    color:#fff;
    font-size:22px;
    margin-bottom:25px;
    position:relative;
}

.footer-column h3::after{
    content:"";
    width:50px;
    height:3px;
    background:#d92528;
    position:absolute;
    left:0;
    bottom:-10px;
}

/* LINKS */

.footer-column ul{
    list-style:none;
    padding:0;
    margin:0;
}

.footer-column ul li{
    margin-bottom:14px;
}

.footer-column ul li a{
    color:#d8d8d8;
    text-decoration:none;
    transition:.3s;
}

.footer-column ul li a:hover{
    color:#fff;
    padding-left:6px;
}

/* CONTACT */

.footer-column p{
    color:#d8d8d8;
    line-height:1.9;
}

/* SOCIAL */

.footer-social{
    display:flex;
    gap:12px;
}

.footer-social a{
    width:42px;
    height:42px;
    border-radius:50%;
    background:#d92528;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    transition:.3s;
}

.footer-social a:hover{
    transform:translateY(-5px);
    background:#fff;
    color:#d92528;
}

/* BOTTOM */

.footer-bottom{
    margin-top:60px;
    border-top:1px solid rgba(255,255,255,.1);
    padding:22px 0;
    text-align:center;
}

.footer-bottom p{
    margin:0;
    color:#cfcfcf;
    font-size:15px;
}

/*==================================
TABLET
==================================*/

@media(max-width:991px){

    .footer-grid{
        grid-template-columns:repeat(2,1fr);
        gap:40px;
    }

}

/*==================================
MOBILE
==================================*/

@media(max-width:767px){

    .skx-footer{
        padding-top:60px;
    }

    .footer-grid{
        grid-template-columns:1fr;
        gap:35px;
    }

    .footer-column h3{
        font-size:20px;
    }

    .footer-logo{
        max-width:150px;
    }
}
.footer-bottom{
    margin-top:60px;
    border-top:1px solid rgba(255,255,255,.1);
    padding:22px 0;
    text-align:center;
}

.footer-bottom-links{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
}

.footer-bottom-links a{
    color:#d8d8d8;
    text-decoration:none;
    font-size:15px;
    transition:.3s;
}

.footer-bottom-links a:hover{
    color:#ffffff;
}

.footer-bottom-links span{
    color:rgba(255,255,255,.4);
}

@media(max-width:767px){

    .footer-bottom-links{
        gap:10px;
    }

    .footer-bottom-links a{
        font-size:14px;
    }

}



/* =========================
BREADCRUMB
========================= */

.skx-breadcrumb-wrap{
    background:#f8f8f8;
    border-bottom:1px solid #e5e5e5;
    padding:15px 0;
}

.skx-breadcrumb{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
    font-size:15px;
    font-weight:500;
}

.skx-breadcrumb a{
    color:#555;
    text-decoration:none;
    transition:0.3s ease;
}

.skx-breadcrumb a:hover{
    color:var(--primary-red);
}

.skx-breadcrumb span{
    color:#999;
}

.skx-breadcrumb .active{
    color:var(--primary-red);
    font-weight:700;
}
@media(max-width:768px){

    .skx-breadcrumb-wrap{
        padding:12px 0;
    }

    .skx-breadcrumb{
        font-size:14px;
        gap:6px;
    }
}

    </style>
</head>

<body>

    <!-- TOP BAR START -->
<div class="skx-topbar">
    <div class="container-fluid">
        <div class="row align-items-center g-0">

            <!-- LEFT -->
            <div class="col-lg-4 col-md-5 d-none d-md-flex">
                <div class="skx-topbar-left">

                    <a href="tel:+919876543210" class="skx-contact-item">
                        <i class="fas fa-phone-alt"></i>
                        +91 93458 58940
                    </a>

                    <a href="mailto:srikrishnacopiersolutions@gmail.com" class="skx-contact-item">
                        <i class="fas fa-envelope"></i>
                        srikrishnacopiersolutions@gmail.com
                    </a>

                </div>
            </div>

            <!-- CENTER -->
            <div class="col-lg-5 col-md-4 col-8">
                <div class="skx-marquee">
                    <marquee behavior="scroll" direction="left" scrollamount="4">
                        Welcome to Sri Krishna Xerox |
                        Digital Printing • Offset Printing • A4 to A0 Size Printing Available |
                        Premium Binding • Sticker Printing • UV Printing
                    </marquee>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="col-lg-3 col-md-3 col-4">
                <div class="skx-working-time">
                    <i class="fas fa-clock"></i>
                    Mon - Sat : 8:00 AM - 9:00 PM
                </div>
            </div>

        </div>
    </div>
</div>
<!-- TOP BAR END -->


<!-- ===========================
NAVBAR START
Bootstrap 5 Required
=========================== -->

<!-- ==========================
NAVBAR START
========================== -->

<header class="skx-navbar-wrapper sticky-top">

    <nav class="navbar navbar-expand-xl skx-navbar">

        <div class="container-fluid">

            <!-- LOGO -->
            <a class="navbar-brand skx-logo" href="index.html">
                <img src="assets/images/SKX LOGO.png"
                    alt="Sri Krishna Xerox">
            </a>

            <!-- MOBILE BUTTON -->
            <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#skxNavbar">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- NAVBAR -->
            <div class="collapse navbar-collapse"
                id="skxNavbar">

                <ul class="navbar-nav mx-auto align-items-xl-center">

                    <!-- HOME -->
                    <li class="nav-item">
                        <a class="nav-link active"
                            href="index.php">
                            Home
                        </a>
                    </li>

                    <!-- ABOUT -->
                    <li class="nav-item">
                        <a class="nav-link"
                            href="about.php">
                            About Us
                        </a>
                    </li>


                    <!-- SERVICES DROPDOWN -->
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle"
                            href="#"
                            id="servicesDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            Services

                        </a>

                        <ul class="dropdown-menu skx-service-dropdown">

                            <li>
                                <a class="dropdown-item"
                                    href="binding.php">
                                    Binding Services
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="printing.php">
                                    Printing Services
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="lamination.php">
                                    Lamination Services
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="pvc-foil.php">
                                    PVC Card & Foil Printing
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="acrylic-works.php">
                                    Acrylic Works
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="flex.php">
                                    Signage & Flex Printing
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="vinyl.php">
                                    Vinyl Printing
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="photo.php">
                                    Photo Printing
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="frame.php">
                                    Photo Frames
                                </a>
                            </li>

                        </ul>

                    </li>


                    <!-- BLOG -->
                    <li class="nav-item">
                        <a class="nav-link"
                            href="blog.php">
                            Blog
                        </a>
                    </li>

                    <!-- GALLERY -->
                    <li class="nav-item">
                        <a class="nav-link"
                            href="gallery.php">
                            Gallery
                        </a>
                    </li>

                    <!-- CONTACT -->
                    <li class="nav-item">
                        <a class="nav-link"
                            href="contact.php">
                            Contact Us
                        </a>
                    </li>

                </ul>


                <!-- CTA BUTTON -->
                <div class="d-flex">

                    <a href="enquiry.php"
                        class="skx-enquiry-btn">

                        Enquiry Now

                    </a>

                </div>

            </div>

        </div>

    </nav>

</header>

<!-- ==========================
NAVBAR END
========================== -->
