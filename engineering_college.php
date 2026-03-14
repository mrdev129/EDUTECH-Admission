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
  <link rel="stylesheet" href="css/style.css">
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
  justify-content: space-between;
  padding: 10px 0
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
.header {
    position: sticky;
    top: 0;
    z-index: 50;
    background: rgba(255, 255, 255, .86);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(15, 23, 42, .08);
    transition: box-shadow .25s ease, background .25s ease;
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
.menu a {
  padding: 1px 8px;
  border-right:1px solid #0A1F36;
  border-radius: 0;
}
#img.scrolled {
    width: 76px;
    top: 1px;
}
  </style>
</head>

<body>

    <div class="topbar" role="region" aria-label="Contact bar">
    <div class="wrap topbar__inner">
      <div class="topbar__left">
        <!-- <span class="chip">📍 PS ABACUS, Newtown Kolkata 700156</span>
        <span class="sep">•</span> -->
      </div>
      <div class="topbar__right">
        <a class="toplink" href="tel:+919088210993">📞 +91 9088210993</a>
        <a class="toplink" href="mailto:enquiry@thecollegeadmission.com">✉️ enquiry@thecollegeadmission.com</a>
      </div>
    </div>
  </div>

  <header class="header" id="header">
    <div class="container srm_nav">
      <a href="index.html" class="brand">
        <span class="imgg">
<img src='assets/footer.png' id="img" alt='The College Admission logo'>
        </span>
        
        <div class="brand__text">
          <div class="brand__name">
           THE COLLEGE ADMISSION
          </div>
          <div class="brand__tag" style="text-align: center;">EDUTECH SERVICES</div>
        </div>
      </a>

      <nav class="menu" aria-label="Primary navigation">
        <a href="index.html" style="font-size: 15px;">
          Overview
          <!-- <i class="fa fa-home" style="font-size: 30px;"></i> -->
        </a>
        <a href="engineering_college.html" style="font-size: 14px;">Engineering</a>
        <a id="dropdown" href="medical_college.html" style="font-size: 15px;">
          Medical  
        </a>
        <a href="nursing_college.html" style="font-size: 15px;">Nursing</a>
        <a href="management_college.html" style="font-size: 15px;">Management</a>
      </nav>

      <div class="navActions">
        <button class="navToggle" id="navToggle" aria-label="Open menu">☰</button>
        <a class="btn btn-primary " id="get_admission" href="index.html" style=" color: #fff; background-color: #B32024;">Apply Now</a>
      </div>
    </div>

    <div id="mobileMenu" style="display:none;border-top:1px solid rgba(15,23,42,.08);background:rgba(255,255,255,.94);backdrop-filter:blur(10px);">
      <div class="container" style="padding:10px 0 14px; display:flex; flex-wrap:wrap; gap:10px;">
        <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;" href="index.html">Overview</a>
        <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;" href="engineering_college.html">Engineering</a>
        <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;" href="medical_college.html">
          Medical
        
        </a>
        <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;" href="nursing_college.html">Nursing</a>
        <a class="btn" style="border:1px solid rgba(15,23,42,.12); color:var(--blue); background:#fff; width: 100%;" href="management_college.html">Management</a>
      </div>
    </div>
  </header>

  <main id="home">
    <section class="hero" id="heroo" style="padding: 50px 0; background: url('images/ezgif-3-f7b626d2e2-1536x698.png') center/cover no-repeat,
    radial-gradient(900px 400px at 15% 15%, rgba(212, 175, 55, .20), transparent 60%),
    radial-gradient(700px 380px at 85% 25%, rgba(179, 32, 36, .16), transparent 55%),
    linear-gradient(135deg,#0A1F36, #123A63); color: #fff;">
      

      <div class="container">
        
        <h1 style="text-align: center;">Best Engineering College</h1>
        
      </div>
    </section>

    <div class="floatingStripWrap">
      <div class="container floatingStrip reveal">
        <div class="mini">
          <div class="miniIcon">A</div>
          <div><b>Entrance Guidance</b><span>Course & eligibility support</span></div>
        </div>
        <div class="mini">
          <div class="miniIcon">D</div>
          <div><b>Documentation</b><span>End-to-end paperwork help</span></div>
        </div>
        <div class="mini">
          <div class="miniIcon">S</div>
          <div><b>Scholarship Help</b><span>Fees & loan assistance</span></div>
        </div>
        <div class="mini">
          <div class="miniIcon">H</div>
          <div><b>Hostel Selection</b><span>Campus & stay guidance</span></div>
        </div>
      </div>
    </div>

    <section class="block bg" id="paths">
      <div class="container">
        <div class="center reveal">
          <h2 class="sectionTitle">Choose Your Career Path</h2>
          <p class="sectionSub">Quick entry points for parents & students — select your program and we’ll guide you on
            eligibility, colleges & fee structure.</p>
        </div>

        <div class="grid5">
          <div class="pathCard reveal">
            <!-- <img class="pathImg" src="assets/mbbs.svg" alt="MBBS Admission"/> -->
             <h1>
              <a href="srmnew.html">
              <img src="images/srm.png" alt="" style="width:120px;">
              </a>
            </h1>
             
            <b style="text-align: center;"><a href="index.html" style="color: #0A1F36;">SRM UNIVERSITY</a></b><span style="text-align: center;"></span>
          </div>
           <div class="pathCard reveal">
            <!-- <img class="pathImg" src="assets/mbbs.svg" alt="MBBS Admission"/> -->
             <h1>
              <a href="##">
              <img src="images/college_logo.png" alt="" style="width:120px;">
              </a>
            </h1>
             
            <b style="text-align: center;"><a href="index.html" style="color: #0A1F36;">SATYABHAMA INSTITUTE </a></b><span style="text-align: center;"></span>
          </div>
          <div class="pathCard reveal">
            <!-- <img class="pathImg" src="assets/mbbs.svg" alt="MBBS Admission"/> -->
             <h1>
              <a href="##">
              <img src="images/college_logo2.png" alt="" style="width:120px;">
              </a>
            </h1>
             
            <b style="text-align: center;"><a href="index.html" style="color: #0A1F36;">HINDUSTAN UNIVERSITY </a></b><span style="text-align: center;"></span>
          </div>
            <div class="pathCard reveal">
            <!-- <img class="pathImg" src="assets/mbbs.svg" alt="MBBS Admission"/> -->
             <h1>
              <a href="##">
              <img src="images/college_logo3.png" alt="" style="width:120px;">
              </a>
            </h1>
             
            <b style="text-align: center;"><a href="index.html" style="color: #0A1F36;">DR. MGR UNIVERSITY</a></b><span style="text-align: center;"></span>
          </div>
           <div class="pathCard reveal">
            <!-- <img class="pathImg" src="assets/mbbs.svg" alt="MBBS Admission"/> -->
             <h1>
              <a href="##">
              <img src="images/college_logo4.png" alt="" style="width:120px;">
              </a>
            </h1>
             
            <b style="text-align: center;"><a href="index.html" style="color: #0A1F36;">JIS UNIVERSITY</a></b><span style="text-align: center;"></span>
          </div>
        </div>
       
      </div>
    </section>

    

  </main>

  <footer>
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
      <div class="footer_box">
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
         <div>Developed & Manage By <a href="https://gssoftware.in/" target="_blank" style="color: #B32024;">GS Software</a></div>
      </div>
    </div>
  </footer>

  <div class="stickyBar" aria-label="Quick contact">
    <a class="callBtn" href="tel:+919088210993">📞 Call</a>
    <!-- <a class="midBtn" href="#contact">📝 Enquire</a> -->
    <a class="waBtn" id="waQuick" href="#">💬 WhatsApp</a>
  </div>

   <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="aos%402.3.1/dist/aos.js"></script>
  <script src="js/custom.js"></script>

  <script>

  (function(){
  const $ = (q, el=document)=>el.querySelector(q);
  const $$ = (q, el=document)=>Array.from(el.querySelectorAll(q));

  const y = $('#year'); if(y) y.textContent = new Date().getFullYear();

  const burger = $('#burger');
  const menu = $('#mobileMenu');
  if(burger && menu){
    burger.addEventListener('click', ()=>{
      const open = burger.getAttribute('aria-expanded') === 'true';
      burger.setAttribute('aria-expanded', String(!open));
      menu.hidden = open;
    });
    $$('.mobile__link', menu).forEach(a=>{
      a.addEventListener('click', ()=>{
        burger.setAttribute('aria-expanded','false');
        menu.hidden = true;
      });
    });
  };

  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting){
        e.target.classList.add('in');
        io.unobserve(e.target);
      }
    });
  }, {threshold:0.12});
  $$('.reveal').forEach(el=>io.observe(el));

  const form = $('#leadForm');
  const toast = $('#toast');

  function showToast(msg, ok=true){
    if(!toast) return;
    toast.hidden = false;
    toast.className = 'toast ' + (ok ? 'ok' : 'err');
    toast.textContent = msg;
    setTimeout(()=>{ toast.hidden = true; }, 4500);
  }
  const cleanDigits = (s)=>(s||'').replace(/\D+/g,'');

  if(form){
    form.addEventListener('submit', (ev)=>{
      ev.preventDefault();
      const fd = new FormData(form);
      const name = (fd.get('name')||'').toString().trim();
      const phone = cleanDigits((fd.get('phone')||'').toString());
      const state = (fd.get('state')||'').toString().trim();

      if(!name || name.length < 2){ showToast('Please enter student name.', false); return; }
      if(phone.length !== 10){ showToast('Please enter a valid 10-digit mobile number.', false); return; }
      if(!state){ showToast('Please select a state preference.', false); return; }

      showToast('✅ Thanks! Our counsellor will contact you shortly.', true);
      form.reset();
    });
  }
})();


</script>
  
</body>

</html>