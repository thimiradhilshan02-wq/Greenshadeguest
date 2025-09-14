<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dissanayake Bungalow</title>
   <link rel="icon" href="images/logo.png" type="image/png" />

  <!-- Google Fonts: Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      scroll-behavior: smooth;
      background: #f9fafb;
      color: #333;
    }
    nav {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1050;
      background: rgba(255, 255, 255, 0.97);
      box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
      transition: background 0.3s ease;
    }
    .navbar-brand {
      font-weight: 700;
      font-size: 1.6rem;
      letter-spacing: 1.5px;
      color: #007b5e;
      transition: color 0.3s ease;
    }
    .navbar-brand:hover {
      color: #004d40;
    }
    .nav-link {
      font-weight: 500;
      color: #555;
      transition: color 0.3s ease;
    }
    .nav-link:hover,
    .nav-link.active {
      color: #007b5e;
    }
    .btn-success {
      background-color: #007b5e;
      border-color: #007b5e;
      font-weight: 600;
      letter-spacing: 0.05em;
      transition: background-color 0.3s ease, border-color 0.3s ease;
    }
    .btn-success:hover {
      background-color: #004d40;
      border-color: #004d40;
    }
    .hero {
      height: 100vh;
      overflow: hidden;
    }
    .carousel-item {
      height: 100vh;
      background-size: cover;
      background-position: center;
      position: relative;
    }
    .carousel-item .overlay {
      position: absolute;
      inset: 0;
      background-color: rgba(0, 0, 0, 0.45);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 0 20px;
    }
    .carousel-item h1 {
      font-weight: 900;
      font-size: 3.5rem;
      color: #fff;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
      margin-bottom: 0.5rem;
    }
    .carousel-item p.lead {
      font-size: 1.3rem;
      color: #e0e0e0;
      text-shadow: 1px 1px 5px rgba(0,0,0,0.6);
    }
    section {
      padding: 90px 0 70px;
      margin-top: 70px;
    }
    .section-title {
      font-weight: 700;
      font-size: 2.5rem;
      color: #007b5e;
      margin-bottom: 50px;
      position: relative;
      text-align: center;
    }
    .section-title::after {
      content: "";
      width: 70px;
      height: 4px;
      background: #007b5e;
      display: block;
      margin: 10px auto 0;
      border-radius: 2px;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgb(0 0 0 / 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgb(0 0 0 / 0.15);
    }
    .card h4 {
      color: #007b5e;
      font-weight: 700;
    }
    .card p {
      color: #555;
      font-weight: 500;
    }
    #rooms img {
      border-radius: 12px;
      object-fit: cover;
      height: 300px;
      width: 100%;
      box-shadow: 0 6px 18px rgb(0 0 0 / 0.15);
      transition: transform 0.4s ease;
    }
    #rooms img:hover {
      transform: scale(1.05);
    }
    #gallery img {
      border-radius: 12px;
      box-shadow: 0 6px 20px rgb(0 0 0 / 0.1);
      transition: transform 0.3s ease;
      cursor: pointer;
    }
    #gallery img:hover {
      transform: scale(1.07);
      box-shadow: 0 12px 25px rgb(0 0 0 / 0.2);
    }
    #attractions ul {
      max-width: 600px;
      margin: 0 auto;
      padding-left: 0;
      list-style: none;
    }
    #attractions li {
      font-size: 1.2rem;
      padding: 12px 20px;
      background: #fff;
      margin-bottom: 15px;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgb(0 0 0 / 0.08);
      transition: background 0.3s ease;
    }
    #attractions li:hover {
      background: #e6f2f1;
    }
    #attractions a {
      color: #007b5e;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    #attractions a:hover {
      text-decoration: underline;
      color: #004d40;
    }
    #contact p a {
      color: #007b5e;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    #contact p a:hover {
      color: #004d40;
      text-decoration: underline;
    }
    #contact iframe {
      border-radius: 12px;
      box-shadow: 0 6px 15px rgb(0 0 0 / 0.15);
    }
    footer {
      background: #004d40;
      color: #c8e6c9;
      padding: 30px 20px;
      text-align: center;
      font-weight: 500;
      letter-spacing: 0.05em;
      font-size: 0.95rem;
      margin-top: 40px;
    }
    @media (max-width: 767px) {
      .carousel-item h1 {
        font-size: 2.2rem;
      }
      .carousel-item p.lead {
        font-size: 1rem;
      }
      .section-title {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm" data-aos="fade-down" id="navbar">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#hero">
  <img src="images/logo.png" alt="Logo" width="40" height="40" class="me-2" />
  Green shade guest house
</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="#rooms">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#attractions">Attractions</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item ms-3">
          <a href="https://wa.me/94729995440" class="btn btn-success px-4">Book Now</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Carousel -->
<div id="hero" class="hero" data-aos="fade-in">
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000" data-bs-pause="hover">
    <div class="carousel-inner">
      <div class="carousel-item active" style="background-image: url('images/guesthouse.jpg');">
        <div class="overlay">
          <div>
            <h1>Welcome to Green shade guesthouse</h1>
            <p class="lead">Cozy 5‑bed guesthouse in scenic Pattipola</p>
          </div>
        </div>
      </div>
      <div class="carousel-item" style="background-image: url('images/guesthouse01.jpg');"></div>
      <div class="carousel-item" style="background-image: url('images/guesthouse02.jpg');"></div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous slide">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next slide">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</div>

<!-- About -->
<section id="about" class="container" data-aos="fade-up">
  <h2 class="section-title">About Us</h2>
  <p class="text-center fs-5 mx-auto" style="max-width: 720px;">Green shade guest house offers four bedrooms with attached bathrooms, parking for 4 vehicles, situated in beautiful Pattipola near Horton Plains, Ambewela Farm, and Pattipola Station. Enjoy your peaceful stay in the heart of nature.</p>


</section>

<!-- Features -->
<section id="features" class="container my-5" data-aos="fade-up">
  <h2 class="section-title">Why Choose Us?</h2>
  <div class="row text-center g-4">
    <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
      <div class="card p-4 h-100">
        <h4 class="mb-3">Peaceful Setting</h4>
        <p>Away from the city’s hustle, surrounded by pure nature.</p>
      </div>
    </div>
    <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
      <div class="card p-4 h-100">
        <h4>Comfort &amp; Charm</h4>
        <p>Cozy rooms with comfortable conveniences.</p>
      </div>
    </div>
    <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
      <div class="card p-4 h-100">
        <h4>Friendly Hospitality</h4>
        <p>Personalized service to make you feel at home.</p>
      </div>
    </div>
    <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
      <div class="card p-4 h-100">
        <h4>Prime Location</h4>
        <p>Just a short drive to Horton Plains and scenic hiking trails.</p>
      </div>
    </div>
  </div>
</section>

<!-- Rooms & Rates -->
<section id="rooms" class="container" data-aos="fade-up">
  <h2 class="section-title">Our Rooms & Rates</h2>
  <div class="row g-4 justify-content-center">
    <div class="col-md-5" data-aos="flip-left" data-aos-delay="100">
      <div class="card">
        <img src='images/standardroom.jpg' class="img-fluid rounded-top" alt="Standard Room" />
        <div class="p-4">
          <h4>Standard Room</h4>
          <p>Attached bathroom, hot water, cozy atmosphere.<br>💵 Rs. 5000 per night</p>
        </div>
      </div>
    </div>
    <div class="col-md-5" data-aos="flip-left" data-aos-delay="200">
      <div class="card">
        <img src='images/familyroom.jpg' class="img-fluid rounded-top" alt="Family Room" />
        <div class="p-4">
          <h4>Family Room</h4>
          <p>Spacious and ideal for families.<br>💵 Rs. 8,000 per night</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Booking Calendar Placeholder -->
<section class="container text-center my-5" data-aos="fade-up">
  <h2 class="section-title">Booking Calendar</h2>
  <p class="fs-5 mb-4 mx-auto" style="max-width: 600px;">To check availability and book your stay, please contact us via WhatsApp or email.</p>
  <a href="https://wa.me/94729995440" class="btn btn-success btn-lg px-5 shadow-lg">📱 Book via WhatsApp</a>
</section>

<!-- Gallery -->
<section id="gallery" class="container" data-aos="fade-up">
  <h2 class="section-title">Gallery</h2>
  <div class="row g-3">
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
      <img src='images/gallery01.jpg' class="img-fluid rounded" alt="Gallery Image 1" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
      <img src='images/gallery02.jpg' class="img-fluid rounded" alt="Gallery Image 2" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
      <img src='images/gallery03.jpg' class="img-fluid rounded" alt="Gallery Image 3" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
      <img src='images/gallery04.jpg' class="img-fluid rounded" alt="Gallery Image 4" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="500">
      <img src='images/gallery05.jpg' class="img-fluid rounded" alt="Gallery Image 5" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
      <img src='images/gallery06.jpg' class="img-fluid rounded" alt="Gallery Image 6" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
      <img src='images/gallery07.jpg' class="img-fluid rounded" alt="Gallery Image 6" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
      <img src='images/gallery08.jpg' class="img-fluid rounded" alt="Gallery Image 6" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
      <img src='images/gallery09.jpg' class="img-fluid rounded" alt="Gallery Image 6" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
      <img src='images/gallery10.jpg' class="img-fluid rounded" alt="Gallery Image 6" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
      <img src='images/gallery11.jpg' class="img-fluid rounded" alt="Gallery Image 6" />
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
      <img src='images/gallery12.jpg' class="img-fluid rounded" alt="Gallery Image 6" />
    </div>
  </div>
</section>

<!-- Attractions -->
<!-- Attractions -->
<section id="attractions" class="container my-5 py-5 bg-light rounded-4 shadow-sm" data-aos="fade-up" style="max-width: 1100px;">
  <h2 class="section-title mb-5">Nearby Attractions</h2>
  <div class="row g-4">
    <div class="col-md-4" data-aos="fade-right" data-aos-delay="100">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        <img src="https://upload.wikimedia.org/wikipedia/commons/8/8f/Pattipola_railway_station_2017.jpg" alt="Pattipola Railway Station" class="card-img-top" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-success fw-bold">🚂 Pattipola Railway Station</h5>
          <p class="card-text text-secondary">A charming mountain railway station with breathtaking views and peaceful ambiance. A must-visit for train enthusiasts and nature lovers alike.</p>
        </div>
        <div class="card-footer bg-transparent border-0">
          <small class="text-muted">Only 5 mins drive from the guesthouse</small>
        </div>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        <img src="https://duqjpivknq39s.cloudfront.net/2019/03/800x750-33.jpg" alt="Horton Plains National Park" class="card-img-top" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-success fw-bold">🌄 Horton Plains National Park</h5>
          <p class="card-text text-secondary">UNESCO World Heritage site with unique biodiversity, scenic hiking trails, and the famous World's End cliff offering stunning panoramic views.</p>
        </div>
        <div class="card-footer bg-transparent border-0">
          <small class="text-muted">About 15 mins drive away</small>
        </div>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-left" data-aos-delay="300">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        <img src="https://i0.wp.com/amazinglanka.com/wp/wp-content/uploads/2017/01/DSCF4921.jpg?ssl=1" alt="Ambewela Farm" class="card-img-top" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-success fw-bold">🐄 Ambewela Farm</h5>
          <p class="card-text text-secondary">Known as "Little New Zealand," Ambewela Farm boasts lush green pastures and dairy farming with beautiful mountain scenery.</p>
        </div>
        <div class="card-footer bg-transparent border-0">
          <small class="text-muted">Just 10 mins drive from the guesthouse</small>
        </div>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-left" data-aos-delay="400">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        <img src="https://media.licdn.com/dms/image/v2/D5622AQHJ9ca4pXqf7g/feedshare-shrink_800/feedshare-shrink_800/0/1684422469910?e=2147483647&v=beta&t=UBQEZFcpqCMXjvcbcJzgrsbXiDvzaK7LrasUXqSrX1Y" alt="Milco Factory" class="card-img-top" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-success fw-bold">🏭 Milco Factory</h5>
          <p class="card-text text-secondary">A modern dairy factory where you can learn about milk processing and local dairy product production.</p>
        </div>
        <div class="card-footer bg-transparent border-0">
          <small class="text-muted">Near Ambewela Farm, easy access from the guesthouse</small>
        </div>
      </div>
    </div>

    <!-- Hakgala Botanical Garden -->
    <div class="col-md-4" data-aos="fade-right" data-aos-delay="500">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        <img src="https://travelsetu.com/apps/uploads/new_destinations_photos/destination/2024/06/27/79b22d51b2faeecfef68c3d635562e27_1000x1000.jpg" alt="Hakgala Botanical Garden" class="card-img-top" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-success fw-bold">🌺 Hakgala Botanical Garden</h5>
          <p class="card-text text-secondary">Nestled amidst misty hills, this enchanting garden is home to exotic flora, vibrant blooms, and serene walking paths. A perfect escape for nature lovers and photographers.</p>
        </div>
        <div class="card-footer bg-transparent border-0">
          <small class="text-muted">Around 20 mins drive from the guesthouse</small>
        </div>
      </div>
    </div>

    <!-- Jagro Strawberry Farm -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        <img src="https://lh3.googleusercontent.com/proxy/fQQtWWHnu2mYsqMIWEdGomli-2ZKqjb45_1H28rVJg1dvwXCTNCEzRB-KFoc6oc1ih2gzjoG2XCB4YHLh7evWsU17q9pQHGhuOB3qCA9VX_0MsRLKMRDrw" alt="Jagro Strawberry Farm" class="card-img-top" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-success fw-bold">🍓 Jagro Strawberry Farm</h5>
          <p class="card-text text-secondary">A delightful countryside stop where you can pick fresh strawberries, enjoy delicious treats, and soak in the cool mountain breeze. Perfect for families and foodies alike.</p>
        </div>
        <div class="card-footer bg-transparent border-0">
          <small class="text-muted">About 15 mins drive from the guesthouse</small>
        </div>
      </div>
    </div>

  </div>
</section>




<!-- Contact -->
<section id="contact" class="container my-5" data-aos="fade-up">
  <h2 class="section-title">Contact Us</h2>
  <p class="text-center fs-5" data-aos="fade-right">
    📍 No 30, Nawajanapadaya, Pattipola<br />
    📞 <a href="tel:+94729995440">072 999 5440</a> &nbsp; • &nbsp; 📧 <a href="mailto:Greenshadeguesthouse@gmail.com">Greenshadeguesthouse@gmail.com</a>
  </p>
  <div style="max-width: 800px; margin: 0 auto;" data-aos="fade-left">
    <iframe
      src="https://maps.google.com/maps?q=6.859719649769703, 80.83360994785063&output=embed"
      width="100%"
      height="300"
      style="border:0;"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      title="Green shade guesthouse Location">
    </iframe>
  </div>
</section>

<footer data-aos="fade-up">
  <p>&copy; 2025 Green shade guesthouse. All rights reserved.</p>
</footer>

<!-- Bootstrap JS bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 900,
    easing: 'ease-in-out',
    once: true,
  });
</script>

</body>
</html>
