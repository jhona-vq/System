<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>E-Certtificate Management System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap + Animate CSS + Icons + AOS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />

  <style>
    :root{
      --echague-green:#1E3A8A;
      --echague-g2:#3B82F6;
      --echague-gold:#DBEAFE;

      /* THEMEABLE PALETTE */
      --ink:#111;               /* body text (LIGHT = black) */
      --soft:#f7f8fb;           /* page bg */
      --card:#ffffff;           /* card bg */
      --muted:#6b7280;          /* secondary text */
      --ring:rgba(0,100,0,.12);
      --shadow:0 10px 30px rgba(0,0,0,.08);
      --radius:18px;
    }

    /* Dark mode variables (DARK = white text) */
    .theme-dark{
      --ink:#fff;               /* flip all text to white */
      --soft:#0f1115;
      --card:#151922;
      --muted:#c7c9ce;
      --ring:rgba(255,215,0,.18);
      --shadow:0 10px 30px rgba(0,0,0,.5);
    }

    html,body{scroll-behavior:smooth;}
    body{
      font-family: "Inter", system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
      color: var(--ink);
      background: var(--soft);
    }

    /* HELPERS to keep Bootstrap in sync with theme */
    .theme-dark .text-dark{ color:var(--ink)!important; }         /* dark class becomes white in dark mode */
    .theme-dark .text-body{ color:var(--ink)!important; }
    .theme-dark .bg-body{ background:var(--soft)!important; }
    .theme-dark .bg-body-tertiary{ background:#0c0f14!important; }
    .theme-dark .border,
    .theme-dark .accordion-item,
    .theme-dark .card,
    .theme-dark .card-lite{ border-color:rgba(255,255,255,.12)!important; }

    /* Buttons that need explicit fixes */
    .theme-dark .btn-light{
      color:#fff !important;
      background:rgba(255,255,255,.15)!important;
      border-color:rgba(255,255,255,.25)!important;
    }
    .theme-dark .btn-outline-light{
      color:#fff !important;
      border-color:rgba(255,255,255,.6)!important;
    }
    .theme-dark .btn-warning{ color:#fff !important; } /* keep all text white in dark mode per request */

    /* Navbar */
    .navbar{
      background: linear-gradient(90deg, var(--echague-green), var(--echague-g2));
      box-shadow: 0 6px 24px rgba(0,0,0,.15);
      transition: padding .25s ease, background .25s ease;
      padding: .9rem 0;
    }
    .navbar.scrolled{ padding: .5rem 0; }
    .navbar .navbar-brand, .navbar .nav-link{ color:#fff !important; font-weight:600; }
    .nav-link.active{ position:relative; }
    .nav-link.active::after{
      content:""; position:absolute; left:0; right:0; bottom:-8px; height:3px; background:#fff; border-radius:999px;
    }
    .btn-auth{border-radius:999px; font-weight:700; padding:.5rem 1.15rem;}
    .btn-login{background:#111; color:#fff;}
    .btn-login:hover{opacity:.9;}
    .btn-register{background:var(--echague-gold); color:#111;}
    .btn-register:hover{filter:brightness(.95); color:#111;}
    .btn-mode{
      border-radius:999px; border:1px solid rgba(255,255,255,.5); color:#fff; background:transparent; padding:.45rem .8rem;
    }
    .btn-mode:hover{ background:rgba(255,255,255,.15); }

    /* Hero */
    .hero{
      position:relative; overflow:hidden; color:#fff;
      background:
        radial-gradient(1000px 600px at -10% -10%, rgba(255,255,255,.08), transparent 60%),
        radial-gradient(900px 600px at 110% -20%, rgba(255,255,255,.06), transparent 60%),
        linear-gradient(135deg, var(--echague-green), var(--echague-g2) 60%, var(--echague-gold));
      padding: 120px 0 0;
    }
    .hero-glass{
      background: rgba(255,255,255,.08);
      border:1px solid rgba(255,255,255,.25);
      backdrop-filter: blur(10px);
      border-radius: var(--radius);
      padding: 28px 22px;
      display: inline-flex;
      align-items:center;
      gap:12px;
    }
    .hero .logo{
      width:132px; height:132px; object-fit:contain;
      filter: drop-shadow(0 8px 18px rgba(0,0,0,.35));
      animation: pulse 2.8s infinite;
    }
    @keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.04)}}
    .hero h1{ font-weight:900; letter-spacing:.3px; text-shadow:0 2px 12px rgba(0,0,0,.25); }
    .hero p.lead{ font-size:1.12rem; opacity:.97; }

    /* Decorative wave */
    .wave{
      display:block; width:100%; height:auto; transform:translateY(8px);
      filter: drop-shadow(0 -10px 20px rgba(0,0,0,.2));
    }

    /* Sections */
    section{ padding:90px 0; position:relative; }
    .section-title{
      font-weight:900; text-transform:uppercase; letter-spacing:1px; color:var(--echague-green);
      text-align:center; margin-bottom:42px;
    }
    /* In dark mode, make titles pop using gold */
    .theme-dark .section-title{ color:var(--echague-gold); }

    /* Cards */
    .card-lite{
      background: var(--card);
      border:none; border-radius: var(--radius); padding:28px; height:100%;
      box-shadow: var(--shadow); transition:transform .25s ease, box-shadow .25s ease, border-color .2s;
      border:1px solid rgba(0,0,0,.06);
      color: var(--ink);
    }
    .card-lite:hover{ transform: translateY(-6px); box-shadow:0 16px 38px rgba(0,0,0,.18); }

    /* Request Cards */
    .icon-wrap{
      width:72px; height:72px; border-radius:16px; display:grid; place-items:center; margin:0 auto 14px;
      background:linear-gradient(135deg, rgba(0,100,0,.08), rgba(255,215,0,.25));
    }
    .icon-wrap i{ font-size:2rem; }

    .btn-req{ border-radius:999px; font-weight:700; padding:.55rem 1.2rem; }

    /* About alignment */
    .about-card p{ color:var(--muted); font-size:1.05rem; }

    /* Stats */
    .stats{
      display:grid; grid-template-columns:repeat(4,1fr); gap:16px;
    }
    @media (max-width: 991px){ .stats{grid-template-columns:repeat(2,1fr);} }
    .stat{
      background: var(--card); border-radius:16px; box-shadow: var(--shadow); padding:22px; text-align:center;
      border:1px solid rgba(0,0,0,.06); color:var(--ink);
    }
    .stat h3{ margin:0; font-weight:800; }
    .stat span{ color:var(--muted); font-size:.95rem; }

    /* Steps */
    .steps .step{
      display:flex; gap:14px; align-items:flex-start; margin-bottom:16px;
    }
    .steps .badge-step{
      min-width:34px; height:34px; border-radius:50%; display:grid; place-items:center;
      background: var(--echague-gold); color:#111; font-weight:800;
      box-shadow: 0 8px 16px rgba(0,0,0,.15);
    }

    /* FAQ */
    .faq .accordion-button:focus{ box-shadow:0 0 0 .2rem var(--ring); }
    .theme-dark .accordion-button{
      background: var(--card); color: var(--ink);
    }
    .theme-dark .accordion-body{
      background: var(--card); color: var(--ink);
    }
    .theme-dark .accordion-button:not(.collapsed){
      color: var(--ink); background: var(--card);
    }

    /* Contact */
    .form-label{ color:var(--ink); }
    .form-control{ border-radius:12px; background:transparent; color:var(--ink); }
    .form-control::placeholder{ color: rgba(127,127,127,.8); }
    .theme-dark .form-control::placeholder{ color: rgba(235,235,235,.6); }
    .form-control:focus{
      border-color: var(--echague-green);
      box-shadow: 0 0 0 .2rem var(--ring);
    }

    /* Footer */
    footer{
      background: var(--echague-green);
      color:#fff; padding:26px 0; margin-top:20px;
      box-shadow: 0 -8px 30px rgba(0,0,0,.15);
    }

    /* Back-to-top */
    .to-top{
      position:fixed; right:18px; bottom:18px; z-index:999;
      width:46px; height:46px; display:grid; place-items:center; border-radius:50%;
      background: var(--echague-gold); color:#111; border:none; box-shadow:0 10px 22px rgba(0,0,0,.25);
      opacity:0; pointer-events:none; transition:opacity .2s ease, transform .2s ease;
    }
    .to-top.show{ opacity:1; pointer-events:auto; }
    .to-top:hover{ transform:translateY(-2px); }

    /* Utility */
    .text-muted-2{ color:var(--muted)!important; }
  </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav" data-bs-smooth-scroll="true" tabindex="0">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
        <i class="bi bi-shield-check"></i>
        <span>E-Certificate Management System</span>
      </a>

      <div class="d-flex gap-2 order-lg-2">
        <button class="btn btn-mode" id="themeToggle" aria-label="Toggle theme">
          <i class="bi bi-moon-stars" id="modeIcon"></i>
        </button>
        <a class="btn btn-auth btn-login d-none d-lg-inline-flex" href="login.php">Login</a>
        <a class="btn btn-auth btn-register d-none d-lg-inline-flex" href="resident-register.php">Register</a>

        <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#request">Certificates</a></li>
          <li class="nav-item"><a class="nav-link" href="#how">How it Works</a></li>
          <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

          <li class="nav-item d-lg-none mt-3">
            <a class="btn btn-auth w-100 btn-login mb-2" href="login.php"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
            <a class="btn btn-auth w-100 btn-register" href="resident-register.php"><i class="bi bi-person-plus me-1"></i> Register</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <header id="home" class="hero">
    <div class="container position-relative pb-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-6 text-center text-lg-start">
          <div class="hero-glass animate__animated animate__fadeInDown">
            <img src="logo.png" alt="Barangay Logo" class="logo" />
            <div>
              <div class="small text-white-50">Republic of the Philippines • City of Baguio</div>
              <h1 class="display-6 mb-0">BARANGAY PALMA-URBANO</h1>
            </div>
          </div>

          <p class="lead mt-3 animate__animated animate__fadeInUp">
            Fast, transparent, and secure access to Barangay services—anytime, anywhere.
          </p>
          <div class="d-flex flex-wrap gap-2 mt-2">
            <a href="login.php" class="btn btn-light fw-bold px-4"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
            <a href="resident-register.php" class="btn btn-outline-light fw-bold px-4"><i class="bi bi-person-plus me-1"></i> Register</a>
          </div>

          <div class="row g-3 mt-4 stats">
            <div class="col">
              <div class="stat" data-aos="fade-up">
                <h3>6+</h3><span>Online Certificates</span>
              </div>
            </div>
            <div class="col">
              <div class="stat" data-aos="fade-up" data-aos-delay="80">
                <h3>24/7</h3><span>Request Window</span>
              </div>
            </div>
            <div class="col">
              <div class="stat" data-aos="fade-up" data-aos-delay="160">
                <h3>2x</h3><span>Faster Processing</span>
              </div>
            </div>
            <div class="col">
              <div class="stat" data-aos="fade-up" data-aos-delay="240">
                <h3>100%</h3><span>Data Security</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 text-center">
          <!-- Preview mock (kept light to stay fast) -->
          <div class="card-lite" data-aos="zoom-in">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h5 class="mb-0 fw-bold">Quick Request</h5>
              <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-shield-lock me-1"></i>Secure</span>
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <div class="icon-wrap mb-2"><i class="bi bi-file-earmark-text text-success"></i></div>
                <h6 class="fw-semibold">Barangay Clearance</h6>
                <p class="text-muted-2 small">Official clearance for legal & personal use.</p>
                <a href="login.php" class="btn btn-success btn-sm rounded-pill px-3">Request</a>
              </div>
              <div class="col-md-6">
                <div class="icon-wrap mb-2"><i class="bi bi-person-badge text-primary"></i></div>
                <h6 class="fw-semibold">Residency Certificate</h6>
                <p class="text-muted-2 small">Proof of residency for school/work/travel.</p>
                <a href="login.php" class="btn btn-primary btn-sm rounded-pill px-3">Request</a>
              </div>
              <div class="col-12">
                <div class="icon-wrap mb-2"><i class="bi bi-people-fill text-warning"></i></div>
                <h6 class="fw-semibold">Certificate of Indigency</h6>
                <p class="text-muted-2 small">Access benefits requiring indigency proof.</p>
                <!-- removed text-dark; themed in CSS (white in dark mode) -->
                <a href="login.php" class="btn btn-warning btn-sm rounded-pill px-3">Request</a>
              </div>
              <div class="col-md-6">
                  <div class="icon-wrap mb-2"><i class="bi bi-cash-coin text-info"></i></div>
                    <h6 class="fw-semibold">Certificate of Low Income</h6>
                      <p class="text-muted-2 small">Proof of low income for financial assistance.</p>
                        <a href="login.php" class="btn btn-info btn-sm rounded-pill px-3">Request</a>
              </div>

               <div class="col-md-6">
                  <div class="icon-wrap mb-2"><i class="bi bi-pencil-square text-danger"></i></div>
                    <h6 class="fw-semibold">Oath of Undertaking (First-time Job Seeker)</h6>
                      <p class="text-muted-2 small">Required document for first-time job applicants.</p>
                        <a href="login.php" class="btn btn-danger btn-sm rounded-pill px-3">Request</a>
              </div>

                <div class="col-12">
                  <div class="icon-wrap mb-2"><i class="bi bi-building text-secondary"></i></div>
                    <h6 class="fw-semibold">Business Permit</h6>
                      <p class="text-muted-2 small">Permit required to legally operate a business.</p>
                        <a href="login.php" class="btn btn-secondary btn-sm rounded-pill px-3">Request</a>
                </div>

            </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Decorative wave -->
      <svg class="wave" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path fill="#ffffff" d="M0,64L80,74.7C160,85,320,107,480,112C640,117,800,107,960,96C1120,85,1280,75,1360,69.3L1440,64L1440,0L1360,0C1280,0,1120,0,960,0C800,0,640,0,480,0C320,0,160,0,80,0L0,0Z"/>
      </svg>
    </div>
  </header>

  <!-- About -->
  <section id="about">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up">About Us</h2>
      <div class="card-lite about-card mx-auto" style="max-width:960px" data-aos="fade-up" data-aos-delay="120">
        <p class="mb-0 text-center">
          The Barangay  Management System modernizes access to barangay services. Residents can conveniently request
          <strong>Barangay Clearance</strong>, <strong>Certificate of Residency</strong>, <strong>Certificate of Indigency</strong>, <strong>Certificate of Low Income</strong>, <strong>Oath of Undertaking</strong>, and <strong>Business Permit</strong> online.
          Our platform ensures efficiency, transparency, and better service delivery to the community.
        </p>
      </div>
    </div>
  </section>

  <!-- Request -->
  <section id="request" class="bg-body-tertiary">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up">Request Certificate</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="fade-right">
          <div class="card-lite text-center h-100">
            <div class="icon-wrap"><i class="bi bi-file-earmark-text text-success"></i></div>
            <h5 class="fw-bold">Barangay Clearance</h5>
            <p class="mb-3 text-muted-2">Get your official Barangay Clearance for legal and personal transactions.</p>
            <a href="login.php" class="btn btn-success btn-req">Request Now</a>
          </div>
        </div>

        <div class="col-md-4" data-aos="zoom-in">
          <div class="card-lite text-center h-100">
            <div class="icon-wrap"><i class="bi bi-person-badge text-primary"></i></div>
            <h5 class="fw-bold">Certificate of Residency</h5>
            <p class="mb-3 text-muted-2">Obtain proof of residency for school, work, travel and more.</p>
            <a href="login.php" class="btn btn-primary btn-req">Request Now</a>
          </div>
        </div>

        <div class="col-md-4" data-aos="fade-left">
          <div class="card-lite text-center h-100">
            <div class="icon-wrap"><i class="bi bi-people-fill text-warning"></i></div>
            <h5 class="fw-bold">Certificate of Indigency</h5>
            <p class="mb-3 text-muted-2">Avail services and benefits that require proof of indigency.</p>
            <a href="login.php" class="btn btn-warning btn-req">Request Now</a>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="card-lite text-center h-100">
            <div class="icon-wrap"><i class="bi bi-cash-coin text-success"></i></div>
              <h5 class="fw-bold">Certificate of Low Income</h5>
                <p class="mb-3 text-muted-2">Secure proof of low income for assistance and support programs.</p>
                  <a href="login.php" class="btn btn-success btn-req">Request Now</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-lite text-center h-100">
            <div class="icon-wrap"><i class="bi bi-pencil-square text-primary"></i></div>
              <h5 class="fw-bold">Oath of Undertaking (First-time Job Seeker)</h5>
                <p class="mb-3 text-muted-2">Required document for first-time job applicants.</p>
                  <a href="login.php" class="btn btn-primary btn-req">Request Now</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-lite text-center h-100">
            <div class="icon-wrap"><i class="bi bi-building text-warning"></i></div>
              <h5 class="fw-bold">Business Permit</h5>
                <p class="mb-3 text-muted-2">Permit required to legally operate a business.</p>
                  <a href="login.php" class="btn btn-warning btn-req">Request Now</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How it works -->
  <section id="how">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up">How It Works</h2>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card-lite h-100 steps" data-aos="fade-right">
            <div class="step">
              <div class="badge-step">1</div>
              <div>
                <h6 class="fw-bold mb-1">Create an account / Login</h6>
                <p class="text-muted-2 mb-0">Register or sign in securely to access online certificate requests.</p>
              </div>
            </div>
            <div class="step">
              <div class="badge-step">2</div>
              <div>
                <h6 class="fw-bold mb-1">Select Certificate</h6>
                <p class="text-muted-2 mb-0">Choose the specific certificate and provide accurate details.</p>
              </div>
            </div>
            <div class="step">
              <div class="badge-step">3</div>
              <div>
                <h6 class="fw-bold mb-1">Submit & Track</h6>
                <p class="text-muted-2 mb-0">Submit your request and monitor status updates from your dashboard.</p>
              </div>
            </div>
            <div class="step">
              <div class="badge-step">4</div>
              <div>
                <h6 class="fw-bold mb-1">Receive Certificate</h6>
                <p class="text-muted-2 mb-0">Pick up or download per barangay policy once approved.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <div class="card-lite h-100">
            <h5 class="fw-bold mb-3">Why Residents Love It</h5>
            <ul class="list-unstyled mb-0">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Simple and fast online submission</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Real-time request status</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Secure handling of personal data</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Mobile-friendly and accessible</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="bg-body-tertiary">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up">FAQ</h2>
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="accordion faq" id="faqAccordion" data-aos="fade-up" data-aos-delay="120">
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">
                  What documents do I need to request a certificate?
                </button>
              </h2>
              <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Requirements vary by certificate. After login, the request form will list the specific requirements for each certificate type.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
                  How long does approval take?
                </button>
              </h2>
              <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Processing times depend on barangay workload and verification. You can track status in your dashboard 24/7.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3">
                  Is my data safe?
                </button>
              </h2>
              <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes. The system enforces secure data handling, access control, and audit logs to protect resident information.
                </div>
              </div>
            </div>
          </div>
          <div class="text-center mt-3">
            <a href="resident-register.php" class="btn btn-success rounded-pill px-4"><i class="bi bi-person-plus me-1"></i> Create an Account</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up">Contact Us</h2>
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card-lite" data-aos="fade-up" data-aos-delay="120">
          <form id="contactForm" novalidate>
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" id="cName" placeholder="Juan Dela Cruz" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" id="cEmail" placeholder="you@example.com" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea class="form-control" id="cMsg" rows="4" placeholder="Your message here" required></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100">
              <i class="bi bi-send me-1"></i> Send Message
            </button>
            <div class="form-text mt-2 text-muted-2">
              For urgent concerns, please visit the barangay hall during office hours.
            </div>
          </form>
        </div>
      </div>
    </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container text-center small">
      &copy; 2026 Barangay Palma-Urbano • E-Certificate Management System
    </div>
  </footer>

  <!-- Back-to-top -->
  <button class="to-top" id="toTop" aria-label="Back to top">
    <i class="bi bi-arrow-up"></i>
  </button>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    // AOS init
    AOS.init({ duration: 800, once: true });

    // Navbar shrink on scroll + back-to-top
    const nav = document.querySelector('.navbar');
    const toTop = document.getElementById('toTop');
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 10);
      toTop.classList.toggle('show', window.scrollY > 350);
    });
    toTop.addEventListener('click', () => window.scrollTo({ top:0, behavior:'smooth' }));

    // Theme toggle with localStorage
    const body = document.body;
    const themeToggle = document.getElementById('themeToggle');
    const modeIcon = document.getElementById('modeIcon');

    const setMode = (dark) => {
      body.classList.toggle('theme-dark', dark);
      modeIcon.className = dark ? 'bi bi-brightness-high' : 'bi bi-moon-stars';
      localStorage.setItem('bsms_theme', dark ? 'dark' : 'light');
    };
    // init from storage / prefers-color-scheme
    const stored = localStorage.getItem('bsms_theme');
    if(stored){ setMode(stored === 'dark'); }
    else{
      const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      setMode(prefersDark);
    }
    themeToggle.addEventListener('click', () => setMode(!body.classList.contains('theme-dark')));

    // Simple contact form front-end feedback (placeholder only)
    const form = document.getElementById('contactForm');
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      if(!form.checkValidity()){
        form.classList.add('was-validated');
        return;
      }
      const toast = document.createElement('div');
      toast.className = 'toast align-items-center text-bg-success border-0 position-fixed bottom-0 end-0 m-3';
      toast.setAttribute('role','alert');
      toast.innerHTML = `
        <div class="d-flex">
          <div class="toast-body"><i class="bi bi-check-circle me-1"></i> Message sent! We will get back to you soon.</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
      document.body.appendChild(toast);
      const t = new bootstrap.Toast(toast, { delay: 2500 });
      t.show();
      t._element.addEventListener('hidden.bs.toast', ()=> toast.remove());
      form.reset();
    });
  </script>
</body>
</html>
