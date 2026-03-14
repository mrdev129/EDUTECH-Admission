<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The College Admission — Premium Homepage</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.css">
    <!-- <link rel="stylesheet" href="css/owl.carousel.css"> -->
    <!-- <link rel="stylesheet" href="css/owl.theme.default.css"> -->
    <!-- <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"> -->
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel="stylesheet" href="css/stylenew.css">
    <link rel="stylesheet" href="css/responsive.css">


    <style>
        :root {
            --blue: #123A63;
            --navy: #0A1F36;
            --red: #B32024;
            --gold: #D4AF37;
            --bg: #F4F7FB;
            --text: #121826;
            --muted: #6B7280;
            --radius: 18px;
            --shadow: 0 22px 70px rgba(0, 0, 0, .18);
            --shadowSoft: 0 12px 30px rgba(0, 0, 0, .10);
            --container: 1200px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            color: var(--text);
            background: #fff;
            overflow-x: hidden;
        }

        /* Top bar  */
        .topbar {
            background: #0c1d3b;
            color: #dbe7ff;
            font-size: 13px
        }

        .wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 18px;
        }

        .topbar__inner {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: right;
            padding: 10px 0
        }

        .topbar__inner p {
            margin: 0;
        }

        .topbar__left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap
        }

        .chip {
            background: rgba(255, 255, 255, .08);
            padding: 6px 10px;
            border-radius: 999px
        }

        .sep {
            opacity: .6
        }

        .topbar__right {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap
        }

        .toplink {
            opacity: .95;
            color: #dbe7ff;
            text-decoration: none;
        }

        .toplink:hover {
            opacity: 1;
            text-decoration: underline
        }


        /* Header */
        .header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, .86);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(15, 26, 46, .08)
        }

        .header__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 0
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 260px;
            text-decoration: none;
        }

        /* .brand__logo {
            width: 50px;
            height: 50px;
            object-fit: contain
        } */

        .brand__name {
            font-weight: 900;
            color: #0A1F36;
            text-decoration: none !important;
        }

        .brand__tag {
            font-size: 12px;
            color: var(--muted)
        }

        .nav {
            display: flex;
            gap: 14px;
            align-items: center
        }

        .nav__link {
            font-weight: 900;
            color: #24324a;
            font-size: 14px;
            padding: 10px 10px;
            border-radius: 10px;
            text-decoration: none;
        }

        .nav__link:hover {
            background: rgba(18, 58, 120, .08)
        }

        .header__cta {
            display: flex;
            gap: 10px;
            align-items: center
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 16px;
            border-radius: 14px;
            font-weight: 900;
            font-size: 14px;
            border: 1px solid transparent;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease
        }

        .btn:active {
            transform: translateY(1px)
        }

        .btn--primary {
            background: linear-gradient(180deg, #B32024, #b40f19);
            color: #fff;
            box-shadow: 0 12px 24px rgba(208, 24, 34, .22)
        }

        .btn--primary:hover {
            box-shadow: 0 14px 30px rgba(208, 24, 34, .26)
        }

        .btn--ghost {
            background: #fff;
            border-color: rgba(18, 58, 120, .2);
            color: #123a78
        }

        .btn--ghost:hover {
            background: rgba(18, 58, 120, .06)
        }

        .btn--full {
            width: 100%
        }

        .btn--sm {
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 13px
        }

        /* Burger */
        .burger {
            display: none;
            appearance: none;
            border: none;
            background: transparent;
            padding: 10px;
            border-radius: 12px
        }

        .burger span {
            display: block;
            width: 22px;
            height: 2px;
            background: #13233f;
            margin: 5px 0;
            border-radius: 2px
        }

        .burger:hover {
            background: rgba(18, 58, 120, .06)
        }

        /* Mobile */
        .mobile {
            border-top: 1px solid rgba(15, 26, 46, .08);
            background: rgba(255, 255, 255, .96)
        }

        .mobile__inner {
            padding: 14px 0
        }

        .mobile__cta {
            width: 100%
        }

        .mobile__links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 12px
        }

        .mobile__link {
            padding: 12px 12px;
            border: 1px solid rgba(18, 58, 120, .16);
            border-radius: 14px;
            font-weight: 800;
            color: #1f2f4b;
            background: #fff
        }

        .mobile__link:hover {
            background: rgba(18, 58, 120, .06)
        }


        /* Responsive */
        @media (max-width: 1020px) {
            .nav {
                display: none
            }

            .burger {
                display: block
            }

            .hero__inner {
                grid-template-columns: 1fr;
                padding: 40px 0
            }

            .grid--3 {
                grid-template-columns: 1fr
            }

            .steps {
                grid-template-columns: repeat(2, 1fr)
            }

            .cta__inner {
                flex-direction: column;
                align-items: flex-start
            }
        }

        .hero {
            position: relative;
            overflow: hidden
        }

        .hero__bg {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(11, 18, 32, .78) 0%, rgba(11, 18, 32, .45) 55%, rgba(11, 18, 32, .12) 100%),
                url('assets/banner.png');
            background-size: cover;
            background-position: center;
        }

        .hero__inner {
            position: relative;
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 22px;
            align-items: center;
            padding: 54px 0
        }

        .hero__copy {
            color: #fff
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 900;
            font-size: 12px
        }

        .hero h1 {
            font-size: 44px;
            line-height: 1.08;
            margin: 14px 0 15px;
        }

        .sub {
            font-size: 16px;
            opacity: .95;
            margin: 14px 0 18px
        }

        .ticks {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 10px
        }

        .ticks li {
            position: relative;
            padding-left: 26px;
            opacity: .96
        }

        .ticks li:before {
            content: '✓';
            position: absolute;
            left: 0;
            top: 0;
            color: #78f0a6;
            font-weight: 900
        }

        .hero__actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px
        }

        .trust {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px
        }

        .trust__item {
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .16);
            padding: 9px 12px;
            border-radius: 999px;
            font-size: 13px
        }

        /* Form + cards */
        .card {
            background: #fff;
            border: 1px solid rgba(15, 26, 46, .10);
            border-radius: var(--radius);
            box-shadow: var(--shadow2)
        }

        .form {
            padding: 18px
        }

        .form__title {
            font-size: 18px;
            font-weight: 900
        }

        .form__note {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px
        }

        label {
            display: block;
            margin-top: 12px
        }

        label span {
            display: block;
            font-size: 12px;
            color: #33425e;
            font-weight: 900;
            margin-bottom: 6px
        }

        input,
        select {
            width: 100%;
            padding: 12px 12px;
            border: 1px solid rgba(15, 26, 46, .18);
            border-radius: 14px;
            font-size: 14px;
            outline: none
        }

        input:focus,
        select:focus {
            border-color: rgba(208, 24, 34, .55);
            box-shadow: 0 0 0 4px rgba(208, 24, 34, .12)
        }

        .form__foot {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 12px
        }

        .mini {
            font-size: 12px;
            color: var(--muted)
        }

        .mini a {
            text-decoration: underline
        }

        .toast {
            margin-top: 12px;
            padding: 10px 12px;
            border-radius: 14px;
            font-weight: 900
        }

        .toast.ok {
            background: rgba(120, 240, 166, .18);
            border: 1px solid rgba(120, 240, 166, .35);
            color: #0b5a32
        }

        .toast.err {
            background: rgba(208, 24, 34, .10);
            border: 1px solid rgba(208, 24, 34, .22);
            color: #7a0a10
        }

        .pad {
            padding: 18px
        }


        @media (max-width: 520px) {
            .brand__text {
                /* display: none */
            }

            .hero h1 {
                font-size: 36px
            }

            .topbar__right {
                display: none
            }

            .mobile__links {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:991px) {
            .ap_btn {
                display: none;
            }

            .header__inner {
                padding: 0px 15px;
            }

            .hero__copy {
                padding: 0 15px;
            }

            .form {
                margin: 0px 15px;
            }
        }

        @media(max-width:767px) {
            .hero__inner {
                display: unset;
                padding: 50px 0;
            }

            .hero__copy {
                margin-bottom: 20px;
            }

            .form {
                margin: 0px 15px;
            }
        }

        .brand span {
            width: 130px;
        }

        .brand span img {
            width: 120px;
            position: absolute;
            top: -14px;
        }

        .brand__name {
            /* font-weight: 900; */
            color: #0A1F36;
            text-decoration: none !important;
            font-family: "Playfair Display", serif;
            font-size: 20px;
            font-weight: 800;
        }

        .brand__tag {
            font-size: 14px;
            color: var(--muted);
            position: relative;
            letter-spacing: 2px;
        }

        .brand__tag::before {
            position: absolute;
            content: "";
            width: 50px;
            height: 1px;
            background-color: #0A1F36;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
        }

        .brand__tag::after {
            position: absolute;
            content: "";
            width: 50px;
            height: 1px;
            background-color: #0A1F36;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
        }
        #img.scrolled {
    width: 76px;
    top: 0px;
}
    </style>
</head>

<body>


   <div class="topbar" role="region" aria-label="Contact bar">
    <div class="wrap topbar__inner">
      <div class="topbar__left">
        <i class="fa fa-map-marker"></i>
        <p>PS ABACUS, Newtown Kolkata 700156</p>
      </div>
      <div class="topbar__right">
        <a class="toplink" href="tel:+919088210993">📞 +91 9088210993</a>
        <a class="toplink" href="mailto:enquiry@thecollegeadmission.com">✉️ enquiry@thecollegeadmission.com</a>
      </div>
    </div>
  </div>



  <header class="header" id="header">
    <div class="container sub_container srm_nav">
      <div class="brand">
        <span class="imgg">
          <img src='assets/footer.png' id="img" alt='The College Admission logo'>
        </span>

        <div class="brand__text">
          <div class="brand__name">
            THE COLLEGE ADMISSION
          </div>
          <div class="brand__tag" style="text-align: center;">EDUTECH SERVICES</div>
        </div>
      </div>

      <nav class="menu" aria-label="Primary navigation">
        <a href="#academics">
          Programs We Guide

        </a>
        <a href="srmjee.html">
         SRMJEEE Guidance

        </a>
        <a href="guide.html">Admission Guidance</a>
        <!-- <a href="#campus">Campuses</a> -->
        <!-- <a href="#fee">Fee Structure</a> -->

        <!-- <a href="#contact">Contact</a> -->


      </nav>

      <div class="navActions">
        <button class="navToggle" id="navToggle" aria-label="Open menu">☰</button>
        <a class="btn btn-primary " id="get_admission" href="index.html" style="background-color: #B32024; color: #fff;">Apply Now</a>
      </div>
    </div>

    <div id="mobileMenu" style="display:none;border-top:1px solid rgba(15,23,42,.08);background:rgba(255,255,255,.94);backdrop-filter:blur(10px);">
      <div class="container" style="padding:10px 0 14px; display:flex; flex-wrap:wrap; gap:10px;">
        <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;" href="#academics">Programs We Guide</a>
        <!-- <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;"
          href="#campus">Campuses</a> -->
          <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;" href="srmjee.html">SRMJEEE Guidance</a>
          <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;" href="guide.html">Admission Guidance</a>
       
        <!-- <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;"
          href="#contact">Contact</a> -->

      </div>
    </div>
  </header>



    <section>
        <div class="banner srm_jee">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="academic_banner_content">
                            <h1>SRM JEEE Criteria 2026-2027</h1>
                            <p>Home / Admissions / SRMJEEE Criteria 2026-2027</p>
                            <ul>
                                <li>
                                    <a href="##" class="srm_jee_ap">Apply Now</a>
                                </li>
                                <!-- <li>
                                    <a href="##" class="srm_jee_log">Login</a>
                                </li> -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="srm_jeee_section">
            <div class="container sub_container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="srm_jeee_section_heading">
                            <h1>SRMJEEE Entrance Exam – Guidance & Counselling Support</h1>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="srm_jeee_box">
                            <p>The <b>SRM Joint Engineering Entrance Examination (SRMJEEE)</b>is an entrance examination
                                conducted by SRM Institute of Science and Technology for admission into undergraduate
                                engineering programs across its campuses.</p>
                            <p>This page is created to help students understand the exam structure, eligibility, and
                                admission process through <b>independent counselling guidance.</b></p>
                            <p>We provide information support and admission guidance only. We are not the conducting
                                authority of the examination.</p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="srm_jeee_box">
                            <h3>What is SRMJEEE?</h3>
                            <p>SRMJEEE is a university-level online entrance exam used for admission into B.Tech and
                                related engineering programs offered by SRM campuses.</p>
                                <ul>
                                    <li>Exam Mode: Remote Proctored Online Test</li>
                                    <li>Duration: Approx. 2 hours 30 minutes</li>
                                    <li>Question Type: Multiple Choice Questions (MCQs)</li>
                                    <li>Subjects Covered:
                                        <ul>
                                            <li>Physics</li>
                                            <li>Chemistry</li>
                                            <li>Mathematics / Biology</li>
                                            <li>Aptitude</li>
                                            <li>English</li>
                                        </ul>
                                    </li>
                                </ul>
                                <p>Each correct answer carries marks and there is generally <b>no negative marking</b></p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="srm_jeee_box">
                          <h3>SRMJEEE Exam Process (Student Guidance)</h3>
                          <p>Our counsellors guide students through understanding the following stages:</p>
                          <ul>
                            <li style="list-style: none;">1.	Understanding eligibility requirements</li>
                            <li style="list-style: none;">2.	Registration process overview</li>
                            <li style="list-style: none;">3.	Slot booking awareness</li>
                            <li style="list-style: none;">4.	Exam preparation direction</li>
                            <li style="list-style: none;">5.	Result understanding and rank interpretation</li>
                            <li style="list-style: none;">6.	Counselling & branch selection guidance</li>
                          </ul>
                          <p>Students must complete official registration only through the university’s official portal.</p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="srm_jeee_box">
                            <h3>Eligibility Overview (General Information)</h3>
                            <p>Students typically should:</p>
                            <ul>
                                <li>Complete 10+2 or equivalent examination</li>
                                <li>Study Physics and Mathematics as compulsory subjects</li>
                                <li>Have an additional subject such as Chemistry / Biology / Computer Science</li>
                                <li>Meet minimum aggregate percentage requirements as specified by the university</li>
                            </ul>
                            <p>Eligibility rules may change each year; students should verify details from official sources</p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="srm_jeee_box">
                           <h3>SRMJEEE Phases (General Pattern)</h3>
                           <p>The entrance exam is usually conducted in multiple phases during the admission cycle, allowing students more than one opportunity to appear for the test. </p>
                           <p>Students may choose preferred campuses and branches during counselling after results are declared.</p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="srm_jeee_box" style="border-bottom: unset;">
                          <h3>How Our Guidance Helps Students</h3>
                            <p>The College Admission Edutech Services assists students by:</p>
                            <ul>
                                <li>✔ Explaining exam pattern and preparation direction</li>
                                <li>✔ Helping students understand campus and branch options</li>
                                <li>✔ Clarifying admission procedures</li>
                                <li>✔ Providing counselling support during decision making</li>
                                <li>✔ Assisting with documentation understanding</li>
                            </ul>
                            <p>We help students make informed decisions based on eligibility and career goals.</p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- <section>
        <div class="exam_engineering">
            <div class="container sub_container my-5">
                <div class="exam-box">

                    
                    <div class="exam-title border-bottom mb-3">
                        Exams for Engineering Programs [SRMJEEE]:
                    </div>

                   
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:30%;">Number of SRMJEEE Phases-3</th>
                                    <th colspan="3">Timeline of SRMJEEE Phases</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>Phase 1*</th>
                                    <th>Phase 2*</th>
                                    <th>Phase 3*</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>SRMJEEE [Remote Proctored Online Mode]**</td>
                                    <td>23.04.2026 to 28.04.2026</td>
                                    <td>10.06.2026 to 15.06.2026</td>
                                    <td>04.07.2026 to 05.07.2026</td>
                                </tr>
                                <tr>
                                    <td>Application Deadline for Each Phase</td>
                                    <td>16.04.2026</td>
                                    <td>04.06.2026</td>
                                    <td>30.06.2026</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                   
                    <div class="note-text mt-3">
                        <p>* The mentioned dates are tentative and might be subject to change</p>
                        <p>** The applicant can take up the examination from their home using their Desktop/Laptop.</p>
                        <p>## The allotment of seats in Phase-3 may subject to change depending on the availability of
                            seats across the campuses</p>
                    </div>

                    
                    <div class="details-link mt-3">
                        <i class="bi bi-file-earmark-text"></i>
                        <a href="#" class="text-decoration-none">
                            More details about SRMJEEE 2026 Eligibility Criteria
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section> -->

    <section id="offices" class="office-section">

        <h2>Visit Our Counselling Offices</h2>
        <p class="office-sub">
            Offline counselling available by appointment.
        </p>

        <div class="office-grid">

            <div class="office-card">
                <h3>📍 Kolkata Head Office</h3>
                <p>
                    PS ABACUS, Newtown<br>
                    Kolkata, West Bengal – 700156
                </p>
                <!-- <a href="tel:+919088210993" class="office-btn">Call Office</a> -->
            </div>

            <div class="office-card">
                <h3>📍 Bangalore Office</h3>
                <p>
                    No.546, Ramakrishna Hedge Nagar.Thanisandra Main Road, Bangaluru-560077
                </p>
                <!-- <a href="tel:+919088210993" class="office-btn">Call Office</a> -->
            </div>

            <div class="office-card">
                <h3>📍 Chennai Office</h3>
                <p>
                    Manickamn Lane ,Mount Road, Guindy Chennai TN -600032
                </p>
                <!-- <a href="tel:+919088210993" class="office-btn">Call Office</a> -->
            </div>

        </div>

    </section>

     <footer id="contact">
    <div class="container footerGrid reveal">
       <div class="footer_box footer_box_mobile">
        <img src="assets/footer.png" alt="" class="fotrer_logo">
        <div class="footer_logo_text">
        <h4>THE COLLEGE ADMISSION</h4>
        <p class="edutext" style="margin:0;line-height:1.7;color:rgba(255,255,255,.78);max-width:420px;">
          EDUTECH SERVICES
        </p>
        </div>
      </div>
      <div class="footer_box ">
        <h4>Quick Links</h4>
        <a href="#home">Home</a>
        <!-- <a href="#paths">Engineering</a> -->
        <!-- <a href="#universities">Universities</a> -->
         <a href="about.html">About Us</a>
        <a href="#process">Process</a>
        <a href="privacy-policy.html">Privacy Policy</a>
        <a href="term.html">Terms & Conditions</a>
      </div>
      <div class="footer_box">
        <h4>Programs</h4>
        <a href="#paths">MBBS</a>
        <a href="#paths">B.Sc Nursing</a>
        <a href="#paths">Engineering</a>
        <a href="#paths">Management</a>
      </div>
      <div class="footer_box">
        <h4>Contact</h4>
        <a href="tel:+919088210993">📞 +91 9088210993</a>
        <a href="mailto:enquiry@thecollegeadmission.com">✉ enquiry@thecollegeadmission.com</a>
        <a href="#home">📍 PS ABACUS, Newtown Kolkata 700156</a>
      </div>
    </div>

    <div class="container">
      <div class="hr"></div>
      <div class="copyright">
        <div>© 2026 The College Admission. All rights reserved.</div>
        <div>Developed & Manage By <a href="https://gssoftware.in/" target="_blank" style="color: #B32024;">GS
            Software</a></div>
      </div>
    </div>
  </footer>

  <div class="stickyBar" aria-label="Quick contact">
    <a class="callBtn" href="tel:+919088210993">📞 Call</a>
    <!-- <a class="midBtn" href="#banner">📝 Enquire</a> -->
    <a class="waBtn" id="waQuick" href="https://wa.me/919088210993" target="_blank">💬 WhatsApp</a>
  </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="aos%402.3.1/dist/aos.js"></script>
    <script src="js/custom.js"></script>
    <!-- <script src="js/admission_portal.js"></script> -->
    <!-- Google tag (gtag.js) -->
    <script async="" src="gtag/js?id=AW-17962509757"></script>
    <script> window.dataLayer = window.dataLayer || []; function gtag() { dataLayer.push(arguments); } gtag('js', new Date()); gtag('config', 'AW-17962509757'); </script>

    <script>
        // Sticky header shadow
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 8) header.classList.add('scrolled');
            else header.classList.remove('scrolled');
        });

        // Mobile menu toggle
        const toggle = document.getElementById('navToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        toggle.addEventListener('click', () => {
            const open = mobileMenu.style.display === 'block';
            mobileMenu.style.display = open ? 'none' : 'block';
            toggle.textContent = open ? '☰' : '✕';
        });

        // Scroll reveal
        const els = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('in'); });
        }, { threshold: 0.12 });
        els.forEach(el => io.observe(el));

        // WhatsApp + Email integration
        const WA_NUMBER = "919088210993";
        const emailAddr = "enquiry@thecollegeadmission.com";

        function buildMessage() {
            const name = document.getElementById('fName').value.trim();
            const phone = document.getElementById('fPhone').value.trim();
            const course = document.getElementById('fCourse').value.trim();
            const loc = document.getElementById('fLoc').value.trim();
            const parts = [
                "Hello The College Admission Team,",
                "",
                "I want admission guidance.",
                name ? ("Name: " + name) : "",
                phone ? ("Phone: " + phone) : "",
                course ? ("Course: " + course) : "",
                loc ? ("Preferred Location: " + loc) : "",
                "",
                "Please call/WhatsApp me with details."
            ].filter(Boolean);
            return parts.join("\n");
        }

        document.getElementById('submitBtn').addEventListener('click', () => {
            const msg = encodeURIComponent(buildMessage());
            const waUrl = "https://wa.me/" + WA_NUMBER + "?text=" + msg;
            window.open(waUrl, "_blank");
        });

        document.getElementById('waQuick').addEventListener('click', (e) => {
            e.preventDefault();
            const msg = encodeURIComponent("Hello! I want admission guidance. Please connect.");
            window.open("https://wa.me/" + WA_NUMBER + "?text=" + msg, "_blank");
        });

        // Testimonials slider buttons
        const track = document.getElementById('track');
        document.getElementById('prevBtn').addEventListener('click', () => {
            track.scrollBy({ left: -380, behavior: "smooth" });
        });
        document.getElementById('nextBtn').addEventListener('click', () => {
            track.scrollBy({ left: 380, behavior: "smooth" });
        });

        // FAQ accordion
        document.querySelectorAll('.qa').forEach(box => {
            const q = box.querySelector('.q');
            const a = box.querySelector('.a');
            const sign = q.querySelector('b');
            q.addEventListener('click', () => {
                const open = a.style.display === 'block';
                document.querySelectorAll('.qa .a').forEach(x => x.style.display = 'none');
                document.querySelectorAll('.qa .q b').forEach(x => x.textContent = '+');
                a.style.display = open ? 'none' : 'block';
                sign.textContent = open ? '+' : '–';
            });
        });
    </script>
    <!-- <script>
    $(document).ready(function(){
        $("#dropdown").click(function(){
            $(".dropdown_menu").slideToggle;
        });
    });
</script> -->

    <script>

        (function () {
            const $ = (q, el = document) => el.querySelector(q);
            const $$ = (q, el = document) => Array.from(el.querySelectorAll(q));

            const y = $('#year'); if (y) y.textContent = new Date().getFullYear();

            const burger = $('#burger');
            const menu = $('#mobileMenu');
            if (burger && menu) {
                burger.addEventListener('click', () => {
                    const open = burger.getAttribute('aria-expanded') === 'true';
                    burger.setAttribute('aria-expanded', String(!open));
                    menu.hidden = open;
                });
                $$('.mobile__link', menu).forEach(a => {
                    a.addEventListener('click', () => {
                        burger.setAttribute('aria-expanded', 'false');
                        menu.hidden = true;
                    });
                });
            }

            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('in');
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12 });
            $$('.reveal').forEach(el => io.observe(el));

            const form = $('#leadForm');
            const toast = $('#toast');

            function showToast(msg, ok = true) {
                if (!toast) return;
                toast.hidden = false;
                toast.className = 'toast ' + (ok ? 'ok' : 'err');
                toast.textContent = msg;
                setTimeout(() => { toast.hidden = true; }, 4500);
            }
            const cleanDigits = (s) => (s || '').replace(/\D+/g, '');

            if (form) {
                form.addEventListener('submit', (ev) => {
                    ev.preventDefault();
                    const fd = new FormData(form);
                    const name = (fd.get('name') || '').toString().trim();
                    const phone = cleanDigits((fd.get('phone') || '').toString());
                    const state = (fd.get('state') || '').toString().trim();

                    if (!name || name.length < 2) { showToast('Please enter student name.', false); return; }
                    if (phone.length !== 10) { showToast('Please enter a valid 10-digit mobile number.', false); return; }
                    if (!state) { showToast('Please select a state preference.', false); return; }

                    showToast('✅ Thanks! Our counsellor will contact you shortly.', true);
                    form.reset();
                });
            };
        })();


    </script>
</body>

</html>