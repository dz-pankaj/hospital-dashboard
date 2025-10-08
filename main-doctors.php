<!DOCTYPE html>
<html lang="en">

<head>

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIRAI HOSPITAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet"
      integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
      crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
  </head>
</head>

<body>


  <?php include 'header.php'; ?>


  <!-- Hero -->
  <section class="main-doc pb-5 text-center">
    <div class="bread">
      <div class="container p-0 mt-0">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="index.php"><i class="fa-solid fa-home" style="color: #fff;"></i></a>
            </li>
            <li class="breadcrumb-item">
              <a href="main-about-us.php">About Us</a>
            </li>
            <li class="breadcrumb-item">
              <a href="main-departments.php">Departments</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
              Doctors
            </li>
          </ol>
        </nav>
      </div>
    </div>

    <div class="main-doc-head container text-center align-items-center py-5">
      <h1 class="display-5 fw-bold text-primary">Meet Our Doctors</h1>
      <p class="lead">Experienced and Compassionate Professionals Dedicated to Your Care</p>
    </div>


  </section>

  <div class="main-doctors-page">

    <!-- Doctors Hero Section -->
    <section class="doctors-hero-section text-light py-5" style="background: #236daaff;">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 text-start">
            <h1 class="display-4 fw-bold mb-3">Meet Our <strong>Expert Doctors</strong></h1>
            <p class="lead mb-4">Providing compassionate care and advanced medical expertise to you and your family.</p>
            <a href="#doctors-directory" class="btn btn-outline-light btn-lg">Explore Our Doctors</a>
          </div>
          <div class="col-lg-6 text-center mt-2">
            <img src="images/about-us.jpeg" alt="Doctors Group" class="img-fluid " style="max-height:400px; object-fit:cover;">
          </div>
        </div>
      </div>
    </section>

    <!-- Specialty Filter Section -->
    <section class="specialty-filter-section py-4">
      <div class="container text-center">
        <h2 class=" text-primary mb-3">Filter by Specialty</h2>
        <div class="d-flex flex-wrap justify-content-center  gap-sm-0 gap-md-2 gap-lg-3" role="list" aria-label="Doctors specialties filter">
          <button type="button" class="badge specialty-badge active border-0 m-1" data-specialty="all" aria-pressed="true">All</button>
          <button type="button" class="badge specialty-badge border-0 m-1" data-specialty="cardiology" aria-pressed="false">Cardiology</button>
          <button type="button" class="badge specialty-badge border-0 m-1" data-specialty="neurology" aria-pressed="false">Neurology</button>
          <button type="button" class="badge specialty-badge border-0 m-1" data-specialty="orthopedics" aria-pressed="false">Orthopedics</button>
          <button type="button" class="badge specialty-badge border-0 m-1" data-specialty="pediatrics" aria-pressed="false">Pediatrics</button>
          <button type="button" class="badge specialty-badge border-0 m-1" data-specialty="radiology" aria-pressed="false">Radiology</button>
          <button type="button" class="badge specialty-badge border-0 m-1" data-specialty="general" aria-pressed="false">General Medicine</button>
        </div>
      </div>
    </section>

    <!-- Merged Doctors Directory Section -->
    <section id="doctors-directory" class="doctors-directory-section py-1 bg-light">
      <div class="container">
        <div class="row g-4 justify-content-center">

          <!-- Doctor Card 1 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="cardiology">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-1.jpg" class="card-img-top rounded-top-4" alt="Dr. Emily Clarke">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Cardiology</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Emily Clarke</h5>
                <p class="text-muted mb-1">15 years experience</p>
                <p class="card-text small mb-3">Cardiologist specializing in heart health and advanced cardiac care.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 2 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="neurology">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-2.jpg" class="card-img-top rounded-top-4" alt="Dr. Robert Young">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Neurology</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Robert Young</h5>
                <p class="text-muted mb-1">12 years experience</p>
                <p class="card-text small mb-3">Expert neurologist focusing on patient-centered neurological care.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 3 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="orthopedics">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-3.jpg" class="card-img-top rounded-top-4" alt="Dr. Linda Roberts">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Orthopedics</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Linda Roberts</h5>
                <p class="text-muted mb-1">18 years experience</p>
                <p class="card-text small mb-3">Orthopedic surgeon skilled in minimally invasive procedures and rehabilitation.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 4 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="general">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-1.jpg" class="card-img-top rounded-top-4" alt="Dr. Sarah Ahmed">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Pediatrics</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Sarah Ahmed</h5>
                <p class="text-muted mb-1">10 years experience</p>
                <p class="card-text small mb-3">Dedicated pediatrician with a passion for children’s health and development.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 5 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="general">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-3.jpg" class="card-img-top rounded-top-4" alt="Dr. Kevin Liu">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Dermatology</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Kevin Liu</h5>
                <p class="text-muted mb-1">9 years experience</p>
                <p class="card-text small mb-3">Dermatologist focusing on skincare, acne treatment, and cosmetic dermatology.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 6 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="psychiatry">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-2.jpg" class="card-img-top rounded-top-4" alt="Dr. Maya Patel">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Psychiatry</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Maya Patel</h5>
                <p class="text-muted mb-1">14 years experience</p>
                <p class="card-text small mb-3">Psychiatrist specializing in mood disorders, anxiety, and holistic therapy.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 7 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="orthopedics">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-1.jpg" class="card-img-top rounded-top-4" alt="Dr. James Thompson">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Gastroenterology</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. James Thompson</h5>
                <p class="text-muted mb-1">16 years experience</p>
                <p class="card-text small mb-3">Gastroenterologist with expertise in digestive disorders and liver health.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 8 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="general">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-3.jpg" class="card-img-top rounded-top-4" alt="Dr. Helena Grant">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Oncology</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Helena Grant</h5>
                <p class="text-muted mb-1">20 years experience</p>
                <p class="card-text small mb-3">Renowned oncologist offering compassionate cancer care and cutting-edge treatments.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 9 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="urology">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-2.jpg" class="card-img-top rounded-top-4" alt="Dr. Arjun Mehta">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Urology</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Arjun Mehta</h5>
                <p class="text-muted mb-1">11 years experience</p>
                <p class="card-text small mb-3">Specialist in urological conditions with a focus on male reproductive health.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>

          <!-- Doctor Card 10 -->
          <div class="col-sm-6 col-md-4 col-lg-3 doctor-directory-card" data-specialty="endocrinology">
            <div class="card h-100 shadow-sm rounded-4 border-0 text-center">
              <img src="images/doc-1.jpg" class="card-img-top rounded-top-4" alt="Dr. Olivia Fernandez">
              <div class="specialty-badge badge bg-primary mt-3 mx-auto px-3 py-1" style="width: fit-content;">Endocrinology</div>
              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">Dr. Olivia Fernandez</h5>
                <p class="text-muted mb-1">13 years experience</p>
                <p class="card-text small mb-3">Endocrinologist helping patients manage diabetes, thyroid, and hormonal disorders.</p>
                <a href="#" class="btn btn-primary btn-sm">Book Appointment</a>
              </div>
            </div>
          </div>


          <div class="w-100 d-flex justify-content-center justify-content-lg-end mt-4">
            <button class="btn btn-primary px-4 py-2">
              Search More
            </button>
          </div>

        </div>

      </div>
    </section>



    <!-- Meet the Team Carousel -->
    <section class="meet-team-section p-5">
      <div class="container">
        <h2 class="mb-2 text-center text-primary fw-bold">Meet the Team</h2>
        <p class="text-center text-muted mb-4">
          Our team of highly qualified doctors is here to provide expert care across various specialties.
        </p>


        <div class="team-carousel d-flex overflow-auto gap-4" aria-label="Meet our doctors carousel">
          <article class="team-member-card flex-shrink-0" style="width: 220px;">
            <img src="images/doc-1.jpg" alt="Dr. Angela White" class="rounded-circle mb-3 shadow" style="width:150px; height:150px; object-fit:cover;">
            <h6 class="text-primary fw-semibold">Dr. Angela White</h6>
            <p class="text-muted small">Pediatrics</p>
          </article>
          <article class="team-member-card flex-shrink-0" style="width: 220px;">
            <img src="images/doc-2.jpg" alt="Dr. Jason Kim" class="rounded-circle mb-3 shadow" style="width:150px; height:150px; object-fit:cover;">
            <h6 class="text-primary fw-semibold">Dr. Jason Kim</h6>
            <p class="text-muted small">Radiology</p>
          </article>
          <article class="team-member-card flex-shrink-0" style="width: 220px;">
            <img src="images/doc-3.jpg" alt="Dr. Maria Sanchez" class="rounded-circle mb-3 shadow" style="width:150px; height:150px; object-fit:cover;">
            <h6 class="text-primary fw-semibold">Dr. Maria Sanchez</h6>
            <p class="text-muted small">General Medicine</p>
          </article>

        </div>
      </div>
    </section>


    <!-- Blog / Health Tips Section -->
    <section class="blog-section py-5">
      <div class="container">
        <h2 class="mb-2 text-center text-primary fw-bold">Health Tips & News</h2>
        <p class="text-center text-muted mb-4">
          Stay informed with helpful articles and the latest updates on health and wellness.
        </p>


        <div class="row g-4">
          <article class="col-md-4 shadow-sm rounded-4 p-4 border">
            <h5 class="fw-semibold">5 Ways to Keep Your Heart Healthy</h5>
            <p>Learn lifestyle changes to improve cardiovascular health and prevent disease.</p>
            <a href="#" class="text-primary fw-semibold">Read More &raquo;</a>
          </article>
          <article class="col-md-4 shadow-sm rounded-4 p-4 border">
            <h5 class="fw-semibold">Understanding Stroke Symptoms</h5>
            <p>Recognize early warning signs to seek timely medical care.</p>
            <a href="#" class="text-primary fw-semibold">Read More &raquo;</a>
          </article>
          <article class="col-md-4 shadow-sm rounded-4 p-4 border">
            <h5 class="fw-semibold">Tips for Pediatric Wellness</h5>
            <p>Keeping your children healthy through regular checkups and nutrition.</p>
            <a href="#" class="text-primary fw-semibold">Read More &raquo;</a>
          </article>
        </div>
      </div>
    </section>

    <?php include('contact-us.php'); ?>


    <!-- FOOTER -->
    <footer class="hospital-footer pt-5 pb-4" id="footerSection">
      <div class="container">
        <div class="row gy-4">

          <!-- About / Logo -->
          <div class="col-lg-4 col-md-6" id="footerAbout">
            <h5 class="footer-heading mb-3">About Our Clinic</h5>
            <p>
              We provide trusted healthcare services with the best doctors, latest equipment, and a
              patient-first approach. Book appointments online and access specialty care from anywhere.
            </p>
            <p class="mt-3"><strong>Address:</strong> 123 Health St, Wellness City, IN</p>
            <p><strong>Email:</strong> info@healthclinic.com</p>
            <p><strong>Phone:</strong> +1 800 123 4567</p>
          </div>

          <!-- Quick Links -->
          <div class="col-lg-2 col-md-6" id="footerQuickLinks">
            <h5 class="footer-heading mb-3">Quick Links</h5>
            <ul class="list-unstyled">
              <li><a href="#about">About Us</a></li>
              <li><a href="#departments">Departments</a></li>
              <li><a href="#doctors">Our Doctors</a></li>
              <li><a href="#appointment">Book Appointment</a></li>
              <li><a href="#contact">Contact Us</a></li>
            </ul>
          </div>

          <!-- Services -->
          <div class="col-lg-2 col-md-6" id="footerServices">
            <h5 class="footer-heading mb-3">Our Services</h5>
            <ul class="list-unstyled">
              <li><a href="#">General Consultation</a></li>
              <li><a href="#">Dental Care</a></li>
              <li><a href="#">Cardiology</a></li>
              <li><a href="#">Neurology</a></li>
              <li><a href="#">Emergency Services</a></li>
            </ul>
          </div>

          <!-- Newsletter -->
          <div class="col-lg-4 col-md-6" id="footerNewsletter">
            <div class="text-center text-md-start">
              <h5 class="footer-heading mb-3">Subscribe to Newsletter</h5>
              <p>Get health tips, doctor updates, and appointment offers directly in your inbox.</p>

              <form class="newsletter-form mb-3" id="newsletterForm">
                <div class="row justify-content-center g-2">
                  <div class="col-12 col-sm-8 col-md-8">
                    <input type="email" class="form-control" placeholder="Enter Email Address"
                      required />
                  </div>
                  <div class="col-6 col-sm-4 col-md-4">
                    <button class="btn btn-primary w-100" type="submit">
                      <i class="fas fa-paper-plane"></i> Send
                    </button>
                  </div>
                </div>
                <div id="newsletterSuccess" class="text-white text-success text-center mt-3"
                  style="display: none;">
                  <i class="fas fa-check-circle me-1"></i> Thank you! You've successfully subscribed.
                </div>
              </form>

              <h6 class="footer-heading mt-4">Follow Us</h6>
              <div class="footer-brd d-flex justify-content-center justify-content-md-start gap-2"
                id="footerSocials">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Bottom Footer -->
        <hr class="my-4">
        <div class="bottom-footer d-flex flex-column flex-md-row justify-content-between align-items-center mt-0"
          id="footerBottom">
          <p class="mb-0">© 2025 MIRAI HOSPITAL. All rights reserved.</p>
          <ul class="list-inline mb-0">
            <li class="list-inline-item"><a href="#">Privacy Policy</a></li>
            <li class="list-inline-item"><a href="#">Terms & Conditions</a></li>
            <li class="list-inline-item"><a href="#">Refund Policy</a></li>
          </ul>
        </div>
      </div>
    </footer>

    <?php
    include('appointment.php');
    ?>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"></script>

    <script>
      const emergencyForm = document.getElementById('emergencyForm');
      if (emergencyForm) {
        emergencyForm.addEventListener('submit', (e) => {
          e.preventDefault();
          alert("Thank you! A representative will call you shortly.");
          const modalInstance = bootstrap.Modal.getInstance(document.getElementById('emergencyModal'));
          if (modalInstance) modalInstance.hide();
          emergencyForm.reset();
          const otpField = document.getElementById('popupOTP');
          if (otpField) otpField.setAttribute('readonly', true);
        });
      }


      document.querySelectorAll('.specialty-badge').forEach(button => {
        button.addEventListener('click', () => {
          const specialty = button.dataset.specialty;
          const cards = document.querySelectorAll('.doctor-profile-card, .doctor-directory-card');

          // Update aria-pressed for accessibility and active class for styling
          document.querySelectorAll('.specialty-badge').forEach(btn => {
            btn.classList.remove('active');
            btn.setAttribute('aria-pressed', 'false');
          });
          button.classList.add('active');
          button.setAttribute('aria-pressed', 'true');

          cards.forEach(card => {
            if (specialty === 'all' || card.dataset.specialty === specialty) {
              card.style.display = '';
            } else {
              card.style.display = 'none';
            }
          });
        });
      });

      // Example Load More button functionality (can be hooked to real API or server-side pagination)
      document.getElementById('load-more-btn').addEventListener('click', () => {
        alert('Load more doctors functionality coming soon!');
      });
    </script>

</body>

</html>