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
    <section class="main-ach pb-5 text-center">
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
                        <li class="breadcrumb-item">
                            <a href="main-doctors.php">Doctors</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Achievements
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="main-ach-head container text-center align-items-center py-5">
            <h1 class="display-5 fw-bold text-primary">Celebrating Our Achievements</h1>
            <p class="lead">Excellence in Healthcare, Innovation, and Patient Care</p>
        </div>

    </section>


    <!-- Certifications Section -->
    <section class="certifications-section py-5 bg-light">
        <div class="container text-center">
            <h2 class="certifications-title">Recognized <span class="text-primary">Globally</span></h2>
            <p class="certifications-subtext mb-4">Our certifications and awards show our commitment to excellence.</p>

            <!-- Responsive Row with Bootstrap classes -->
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-sm-6 col-md-4">
                    <i class="bi bi-award fs-1 text-primary"></i>
                    <h5 class="mt-3">JCI Accredited</h5>
                    <p>Gold seal of approval for quality and patient safety.</p>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <i class="bi bi-patch-check fs-1 text-primary"></i>
                    <h5 class="mt-3">ISO 9001:2015</h5>
                    <p>Certified for excellence in management systems.</p>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <i class="bi bi-shield-plus fs-1 text-primary"></i>
                    <h5 class="mt-3">NABH Accreditation</h5>
                    <p>Ensures highest standards in hospital care delivery.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Achievements Section -->
    <section class="achievements-section py-5" id="achievements">
        <div class="container px-3 px-md-5 px-lg-5 px-xxl-7">

            <!-- Section Header -->
            <div class="text-center mb-2" id="achievementsHeader">
                <h2 class="section-title text-black">
                    Our <strong style="color: #007bff;"> Achievements </strong>
                </h2>
                <p class="section-subtext mx-auto text-black">Driven by excellence and recognized globally.</p>
            </div>

            <!-- Achievements List -->
            <div class="row" id="achievementItems">

                <!-- Achievement 1 -->
                <div class="col-12 col-md-6 col-lg-12 px-4 py-3 px-sm-0 py-sm-1 py-lg-4" id="achievementAward">
                    <div class="achievement-item d-flex flex-column flex-lg-row align-items-center flex-wrap">
                        <div class="achievement-image-o col-12 col-lg-6 p-3 p-lg-1">
                            <img src="images/aw1.jpg" alt="Award-Winning Healthcare"
                                class="img-fluid w-100 object-fit-cover">
                        </div>
                        <div class="achievement-content col-12 col-lg-6 p-3 pt-sm-3 pt-md-4 ps-lg-5 text-black">
                            <h4 class="fw-bold mb-3">Award-Winning Healthcare</h4>
                            <p>Recognized for innovation and patient satisfaction through a multi-year commitment to
                                clinical excellence.</p>
                            <ul class="key-list mt-sm-0 mt-md-0">
                                <li><strong>Top 5 for Patient Satisfaction:</strong> Voted among the highest-rated
                                    hospitals for patient experience.</li>
                                <li><strong>Minimally Invasive Surgical Leadership:</strong> Pioneered techniques in
                                    robotic and endoscopic surgery.</li>
                                <li><strong>Globally Accredited:</strong> Received prestigious international
                                    accreditation for safety and quality.</li>
                            </ul>

                        </div>
                    </div>
                </div>

                <!-- Achievement 2 -->
                <div class="col-12 col-md-6 col-lg-12 px-4 py-3 px-sm-0 py-sm-1 py-lg-4" id="achievementCertifications">
                    <div class="achievement-item d-flex flex-column flex-lg-row-reverse align-items-center flex-wrap">
                        <div class="achievement-image-e col-12 col-lg-6 p-3 p-lg-1">
                            <img src="images/aw2.jpg" alt="Global Certifications"
                                class="img-fluid w-100 object-fit-cover">
                        </div>
                        <div class="achievement-content col-12 col-lg-6 p-3 pt-sm-3 pt-md-4 pe-lg-5 text-black">
                            <h4 class="fw-bold mb-3">Global Certifications</h4>
                            <p>Our dedication to safety and quality is recognized by leading international healthcare
                                bodies, ensuring world-class care.</p>
                            <ul class="key-list mt-sm-0 mt-md-0">
                                <li><strong>Joint Commission International (JCI):</strong> Gold Seal of Approval for
                                    patient safety and care.</li>
                                <li><strong>ISO 9001:2015 Certified:</strong> Demonstrated excellence in our Quality
                                    Management System.</li>
                                <li><strong>NABH Accredited:</strong> Certified by NABH for high-quality hospital care.
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

                <!-- Achievement 3 -->
                <div class="col-12 col-md-6 col-lg-12 px-4 py-3 px-sm-0 py-sm-1 py-lg-4" id="achievementSatisfaction">
                    <div class="achievement-item d-flex flex-column flex-lg-row align-items-center flex-wrap">
                        <div class="achievement-image-o col-12 col-lg-6 p-3 p-lg-1">
                            <img src="images/aw3.jpg" alt="Patient Satisfaction"
                                class="img-fluid w-100 object-fit-cover">
                        </div>
                        <div class="achievement-content col-12 col-lg-6 p-3 pt-sm-3 pt-md-4 ps-lg-5 text-black">
                            <h4 class="fw-bold mb-3">Patient Satisfaction</h4>
                            <p>Patient experience is our top priority, with outstanding feedback for our empathetic
                                approach and communication.</p>
                            <ul class="key-list mt-sm-0 mt-md-0">
                                <li><strong>98% Recommendation Rate:</strong> High post-treatment satisfaction scores.
                                </li>
                                <li><strong>Top 1% for Communication:</strong> Ranked among the best for patient
                                    interaction.</li>
                                <li><strong>Personalized Care Plans:</strong> Tailored treatment for better results.
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

                <!-- Achievement 4 -->
                <div class="col-12 col-md-6 col-lg-12 px-4 py-3 px-sm-0 py-sm-1 py-lg-4" id="achievementTechnology">
                    <div class="achievement-item d-flex flex-column flex-lg-row-reverse align-items-center flex-wrap">
                        <div class="achievement-image-e col-12 col-lg-6 p-3 p-lg-1">
                            <img src="images/aw4.jpg" alt="Technology"
                                class="img-fluid w-100 object-fit-cover">
                        </div>
                        <div class="achievement-content col-12 col-lg-6 p-3 pt-sm-3 pt-md-4 pe-lg-5 text-black">
                            <h4 class="fw-bold mb-3">Cutting-edge Technology</h4>
                            <p>We invest heavily in the latest medical technology for advanced and accurate diagnoses
                                and treatments.</p>
                            <ul class="key-list mt-sm-0 mt-md-0">
                                <li><strong>Robotic Surgery:</strong> Advanced systems for precision operations.</li>
                                <li><strong>AI-Powered Diagnostics:</strong> Smarter diagnosis using machine learning.
                                </li>
                                <li><strong>Next-Gen Imaging:</strong> Crystal-clear, high-resolution imaging systems.
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

                <!-- Achievement 5 -->
                <div class="col-12 col-md-6 col-lg-12 px-4 py-3 px-sm-0 py-sm-1 py-lg-4" id="achievementExpansion">
                    <div class="achievement-item d-flex flex-column flex-lg-row align-items-center flex-wrap">
                        <div class="achievement-image-o col-12 col-lg-6 p-3 p-lg-1">
                            <img src="images/aw5.jpg" alt="Expansion"
                                class="img-fluid w-100 object-fit-cover">
                        </div>
                        <div class="achievement-content col-12 col-lg-6 p-3 pt-sm-3 pt-md-4 ps-lg-5 text-black">
                            <h4 class="fw-bold mb-3">Rapid Expansion</h4>
                            <p>To meet growing needs, we expanded services and facilities to serve more patients,
                                faster.</p>
                            <ul class="key-list mt-sm-0 mt-md-0">
                                <li><strong>5 New Branches:</strong> Launched modern hospitals in key areas.</li>
                                <li><strong>Expanded Departments:</strong> Cardiology, Oncology, Neurology added.</li>
                                <li><strong>Improved Accessibility:</strong> Better reach for underserved populations.
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- Timeline -->
    <section class="timeline-section bg-white py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="timeline-title">Hospital <span class="text-primary">Milestones</span></h2>
                <p class="timeline-subtext">Our journey over the years.</p>
            </div>
            <div class="row align-items-center">
                <!-- Left side: Timeline events -->
                <div class="col-lg-6 position-relative">
                    <div class="timeline-line d-none d-lg-block"></div>
                    <div class="timeline">
                        <div class="timeline-event mb-5 d-flex align-items-start">
                            <div class="timeline-marker bg-primary rounded-circle flex-shrink-0"></div>
                            <div class="timeline-content ps-3">
                                <h5 class="fw-bold text-primary">2010 - Hospital Founded</h5>
                                <p class="mb-0 text-muted">Established with 50 beds and a vision of delivering quality care.</p>
                            </div>
                        </div>
                        <div class="timeline-event mb-5 d-flex align-items-start">
                            <div class="timeline-marker bg-primary rounded-circle flex-shrink-0"></div>
                            <div class="timeline-content ps-3">
                                <h5 class="fw-bold text-primary">2015 - Expansion to 200 Beds</h5>
                                <p class="mb-0 text-muted">Added critical care units and specialty departments.</p>
                            </div>
                        </div>
                        <div class="timeline-event mb-5 d-flex align-items-start">
                            <div class="timeline-marker bg-primary rounded-circle flex-shrink-0"></div>
                            <div class="timeline-content ps-3">
                                <h5 class="fw-bold text-primary">2020 - International Accreditation</h5>
                                <p class="mb-0 text-muted">Earned JCI and NABH certifications.</p>
                            </div>
                        </div>
                        <div class="timeline-event d-flex align-items-start">
                            <div class="timeline-marker bg-primary rounded-circle flex-shrink-0"></div>
                            <div class="timeline-content ps-3">
                                <h5 class="fw-bold text-primary">2023 - AI & Robotic Surgery</h5>
                                <p class="mb-0 text-muted">Launched cutting-edge tech in diagnostics and surgery.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right side: Full height image -->
                <div class="col-lg-6">
                    <img src="images/department-4.jpg" alt="Hospital Milestones" class="img-fluid rounded shadow timeline-image" />
                </div>
            </div>
        </div>
    </section>



    <!-- Staff Behind the Success -->
    <section class="staff-success-section py-5 bg-light" id="staff">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="staff-title">The <span class="text-primary">Staff Behind</span> Our Success</h2>
                <p class="staff-subtext">Meet the brilliant professionals driving world-class care.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center pt-3">
                        <img src="images/doc-1.jpg" class="card-img-top rounded-circle" alt="Doctor 1">
                        <div class="card-body">
                            <h5 class="card-title">Dr. Anita Sharma</h5>
                            <p class="card-text text-muted">Chief Surgeon - 20+ years of experience in robotic surgeries.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center pt-3">
                        <img src="images/doc-3.jpg" class="card-img-top rounded-circle" alt="Nurse">
                        <div class="card-body">
                            <h5 class="card-title">Nurse Priya Das</h5>
                            <p class="card-text text-muted">Head Nurse - Known for empathetic patient care and ICU leadership.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center pt-3">
                        <img src="images/doc-2.jpg" class="card-img-top rounded-circle" alt="Technician">
                        <div class="card-body">
                            <h5 class="card-title">Raj Malhotra</h5>
                            <p class="card-text text-muted">Chief Lab Technologist - Pioneer in AI diagnostics and imaging.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section class="py-5 bg-white success-stories-section" id="stories">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="success-title">Patient <span class="text-primary">Success Stories</span></h2>
                <p class="success-subtext mx-auto" style="max-width:600px;">
                    Real stories of recovery, resilience, and trust.
                </p>
            </div>
            <div class="row g-4">
                <!-- Story 1 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="testimonial-card p-4 rounded border-start border-primary">
                        <h6 class="fw-bold mb-3">Ravi’s Heart Surgery Journey</h6>
                        <p class="text-muted small mb-4">
                            “After years of heart issues, Mirai Hospital gave me a new life. Their minimally invasive approach reduced my recovery time drastically.”
                        </p>
                        <p class="mb-0 text-primary small">
                            <i class="bi bi-person-circle me-2"></i><strong>Ravi Kumar</strong>, Age 62
                        </p>
                    </div>
                </div>

                <!-- Story 2 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="testimonial-card p-4 rounded border-start border-primary">
                        <h6 class="fw-bold mb-3">Zoya's Cancer Recovery</h6>
                        <p class="text-muted small mb-4">
                            “Zoya was diagnosed with leukemia at 5. Thanks to the pediatric oncology team, she is now 8 and thriving!”
                        </p>
                        <p class="mb-0 text-primary small">
                            <i class="bi bi-person-circle me-2"></i><strong>Zoya's Mother</strong>
                        </p>
                    </div>
                </div>

                <!-- Story 3 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="testimonial-card p-4 rounded border-start border-primary">
                        <h6 class="fw-bold mb-3">Kavita’s Maternity Experience</h6>
                        <p class="text-muted small mb-4">
                            “From prenatal to postnatal care, the hospital ensured a smooth and joyful delivery experience.”
                        </p>
                        <p class="mb-0 text-primary small">
                            <i class="bi bi-person-circle me-2"></i><strong>Kavita Joshi</strong>
                        </p>
                    </div>
                </div>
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
    </script>

</body>

</html>