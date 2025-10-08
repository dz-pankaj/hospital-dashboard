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
  <section class="main-dept pb-5 text-center">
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
            <li class="breadcrumb-item active" aria-current="page">
              Departments
            </li>
          </ol>
        </nav>
      </div>
    </div>

    <div class="main-dept-head container text-center align-items-center py-5">
      <h1 class="display-5 fw-bold text-primary">Our Departments</h1>
      <p class="lead">Specialized Care Across a Range of Medical Fields</p>
    </div>

  </section>

  <div class="main-departments-page">

    <!-- Hero Section -->
    <section class="departments-hero-section text-light py-5" style="background: #236daaff;">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-3">Explore Our <strong>Hospital Departments</strong></h1>
            <p class="lead mb-4">Comprehensive care across specialized units with modern technology and expert teams.</p>
            <a href="#departments-directory" class="btn btn-outline-light btn-lg">View All Departments</a>
          </div>
          <div class="col-lg-6 text-center mt-2">
            <img src="images/about-us2.jpg" alt="Departments" class="img-fluid rounded" style="max-height:400px; object-fit:cover;" />
          </div>
        </div>
      </div>
    </section>

    <!-- Filter Section -->
    <section class="department-filter-section py-4">
      <div class="container text-center">
        <h2 class="text-primary mb-3">Filter by Category</h2>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <button class="btn btn-outline-primary active" data-filter="all">All</button>
          <button class="btn btn-outline-primary" data-filter="surgical">Surgical</button>
          <button class="btn btn-outline-primary" data-filter="diagnostic">Diagnostic</button>
          <button class="btn btn-outline-primary" data-filter="medical">Medical</button>
          <button class="btn btn-outline-primary" data-filter="support">Support Services</button>
        </div>
      </div>
    </section>

    <!-- Departments Directory -->
    <section id="departments-directory" class="departments-directory-section pb-5 pt-1">
      <div class="container">
        <div class="row g-4 justify-content-center">

          <!-- Department 1 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="medical">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-2.jpg" class="w-100" alt="Cardiology Department" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Cardiology</h5>
                <p class="text-muted small mb-0">Specializing in diagnosis and treatment of heart conditions.</p>
              </div>
            </div>
          </div>

          <!-- Department 2 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="diagnostic">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-4.jpg" class="w-100" alt="Radiology Department" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Radiology</h5>
                <p class="text-muted small mb-0">Advanced imaging services for accurate diagnoses.</p>
              </div>
            </div>
          </div>

          <!-- Department 3 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="medical">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-6.jpg" class="w-100" alt="Neurology Department" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Neurology</h5>
                <p class="text-muted small mb-0">Treating disorders of the nervous system and brain.</p>
              </div>
            </div>
          </div>

          <!-- Department 4 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="surgical">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-3.jpg" class="w-100" alt="Orthopedics Department" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Orthopedics</h5>
                <p class="text-muted small mb-0">Specialized in bone, joint, and muscle care.</p>
              </div>
            </div>
          </div>

          <!-- Department 5 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="support">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-6.jpg" class="w-100" alt="Pharmacy Department" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Pharmacy</h5>
                <p class="text-muted small mb-0">Dispensing prescribed medicines with expert guidance.</p>
              </div>
            </div>
          </div>

          <!-- Department 6 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="surgical">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-4.jpg" class="w-100" alt="General Surgery" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">General Surgery</h5>
                <p class="text-muted small mb-0">Performing major and minor surgical procedures.</p>
              </div>
            </div>
          </div>

          <!-- Department 7 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="medical">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-5.jpg" class="w-100" alt="Pediatrics Department" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Pediatrics</h5>
                <p class="text-muted small mb-0">Focused on the health and wellness of children.</p>
              </div>
            </div>
          </div>

          <!-- Department 8 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="diagnostic">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-6.jpg" class="w-100" alt="Pathology Lab" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Pathology Lab</h5>
                <p class="text-muted small mb-0">On-site diagnostic lab for timely test results.</p>
              </div>
            </div>
          </div>

          <!-- Department 9 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="support">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-3.jpg" class="w-100" alt="Physiotherapy Department" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Physiotherapy</h5>
                <p class="text-muted small mb-0">Rehabilitation and physical therapy for all ages.</p>
              </div>
            </div>
          </div>

          <!-- Department 10 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="support">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-5.jpg" class="w-100" alt="Nutrition & Dietetics" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Nutrition & Dietetics</h5>
                <p class="text-muted small mb-0">Guiding healthy eating habits and recovery diets.</p>
              </div>
            </div>
          </div>

          <!-- Department 11 -->
          <div class="col-md-6 col-lg-4 hospital-dept-card-wrapper" data-category="support">
            <div class="hospital-dept-card rounded-4 overflow-hidden">
              <img src="images/department-1.jpg" class="w-100" alt="Emergency & Trauma" style="height:200px; object-fit:cover;">
              <div class="p-4 text-center">
                <h5 class="fw-bold text-primary">Emergency & Trauma</h5>
                <p class="text-muted small mb-0">24/7 emergency care for critical patients and trauma cases.</p>
              </div>
            </div>
          </div>

        </div>

        <!-- Explore More Button -->
        <div class="w-100 d-flex justify-content-center justify-content-lg-end mt-4">
          <button class="btn btn-primary px-4 py-2">Explore More</button>
        </div>
      </div>
    </section>

    <!-- Location Map Section -->
    <section class="location-map-section py-5">
      <div class="container-fluid px-0">
        <h2 class="text-center text-primary fw-bold mb-3">Our Location</h2>
        <p class="text-center text-muted mb-4">Find us easily using the interactive map below.</p>
        <div class="map-wrapper">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.019015689877!2d-122.41941508468062!3d37.7749297797599!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80858158f3c949e9%3A0x4a0dcd8ed1df1f3b!2sSan+Francisco%2C+CA!5e0!3m2!1sen!2sus!4v1614922399085!5m2!1sen!2sus"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </section>

  </div>


  <?php include('contact-us.php'); ?>


  <!-- Bootstrap & JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Filter departments
    document.querySelectorAll('[data-filter]').forEach(button => {
      button.addEventListener('click', () => {
        const filter = button.dataset.filter;
        document.querySelectorAll('.department-card').forEach(card => {
          if (filter === 'all' || card.dataset.category === filter) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });

        // Active button styling
        document.querySelectorAll('[data-filter]').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
      });
    });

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
  </script>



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


</body>

</html>