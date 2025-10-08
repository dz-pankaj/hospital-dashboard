<!DOCTYPE html>
<html lang="en">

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

    <!-- Your external CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container p-0">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <img src="images/light-logo.png" alt="Mirai Hospital" width="40" class="me-2">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="main-about-us.php">About</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link " href="main-departments.php" id="departmentsDropdown" role="button"
                            aria-expanded="false">
                            Departments
                        </a>
                        <!-- <ul class="dropdown-menu" aria-labelledby="departmentsDropdown">
                            <li><a class="dropdown-item" href="#departments">Cardiology</a></li>
                            <li><a class="dropdown-item" href="#departments">Psychiatric</a></li>
                            <li><a class="dropdown-item" href="#departments">General Surgery</a></li>
                            <li><a class="dropdown-item" href="#departments"> Pediatric Care</a></li>
                            <li><a class="dropdown-item" href="#departments"> Laboratory Services</a></li>

                        </ul> -->
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link" href="main-doctors.php" id="doctorsDropdown" role="button"
                            aria-expanded="false">
                            Doctors
                        </a>
                        <!-- <ul class="dropdown-menu" aria-labelledby="doctorsDropdown">
                            <li><a class="dropdown-item" href="#doctors">Dr. Trauma</a></li>
                            <li><a class="dropdown-item" href="#doctors">Dr. Johnson</a></li>
                            <li><a class="dropdown-item" href="#doctors">Dr. Sarah Lee</a></li>
                        </ul> -->
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="main-achievement.php">Achievement</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="#bookAppointmentModal" class="btn btn-primary px-3" data-bs-toggle="modal">Book
                            Appointment</a>
                    </li>

                </ul>
            </div>
        </div>
    </header>


    <!-- HOME -->
    <section id="hero" class="hero-section py-5">
        <div class="container p-0">
            <div class="row align-items-center">
                <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                    <h1 class="hero-title">Find the <strong> Best Hospitals </strong> and <strong>Doctors</strong> Near
                        You</h1>
                    <p class="hero-subtitle">Book appointments with top specialists and get the care you deserve.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                        <a href="#bookAppointmentModal" class="btn btn-primary btn-lg px-4" data-bs-toggle="modal">Book
                            Appointment</a>

                        <a href="#emergencyModal" class="btn btn-outline-danger btn-lg px-4" data-bs-toggle="modal"
                            data-bs-target="#emergencyModal">Emergency Call</a>

                    </div>
                </div>
            </div>

            <!-- Search Filters -->
            <div class="search-bar d-flex align-items-center gap-2 flex-wrap flex-md-nowrap mt-0 mt-md-3 mt-lg-5">

                <!-- Filter: Department -->
                <div class="flex-grow-1 w-100 position-relative">
                    <label for="departmentDropdown" class="visually-hidden">Department</label>
                    <div class="select-wrapper bg-Isabelline rounded-5 d-flex align-items-center dropdown">
                        <i class="fa-solid fa-hospital-user me-2"></i>
                        <button
                            class="btn dropdown-toggle form-select fw-semibold bg-transparent border-0 text-start flex-grow-1"
                            type="button" id="departmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Department
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="departmentDropdown">
                            <li><a class="dropdown-item fw-semibold" href="#">Emergency Care</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Cardiology Department</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Psychiatric Care</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">General Surgery</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Pediatric Care</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Laboratory Services</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Filter: Doctor -->
                <div class="flex-grow-1 position-relative w-100">
                    <label for="doctorDropdown" class="visually-hidden">Doctor</label>
                    <div class="select-wrapper bg-Isabelline rounded-5 d-flex align-items-center dropdown">
                        <i class="fa-solid fa-user-doctor me-2"></i>
                        <button
                            class="btn dropdown-toggle form-select fw-semibold bg-transparent border-0 text-start flex-grow-1"
                            type="button" id="doctorDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Doctor
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="doctorDropdown">
                            <li><a class="dropdown-item fw-semibold" href="#">Dr. Trauma</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Dr. Johnson</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Dr. Sarah Lee</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Dr. David Wilson</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Dr. Michael Brown</a></li>
                            <li><a class="dropdown-item fw-semibold" href="#">Dr. John Smith</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="search-btn">
                    <button type="submit" class="btn btn-primary d-flex align-items-center fw-semibold">
                        Search <i class="fa-solid fa-magnifying-glass ms-2"></i>
                    </button>
                </div>

            </div>




        </div>
    </section>


    <!-- ABOUT US -->
    <section class="about-section py-5" id="about">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title mb-3"><strong>MIRAI Hospital</strong></h2>
                <p class="lead text-muted">Compassionate Care. Advanced Medicine. Trusted for Over 45 Years.</p>
            </div>

            <div class="container py-2">
                <div class="row align-items-center g-3 g-lg-4">
                    <div class="col-lg-6">
                        <div class="about-section-img p-3 text-center overflow-hidden d-none d-lg-block">
                            <img src="images/about-us1.jpg" alt="About MIRAI Hospital"
                                class="img-fluid" style="max-height: 650px; object-fit: cover;" />
                        </div>
                        <div class="about-section-img p-3 d-block d-lg-none text-center">
                            <img src="images/about-us2.jpg" alt="About MIRAI Hospital"
                                class="img-fluid" />
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <h3 class="right-title fw-bold mb-3">A Tradition Of Trust</h3>
                        <p class="text-muted">
                            At MIRAI Hospital, we believe that healthcare is more than a service — it’s a calling.
                            Our dedicated team of over 150+ medical professionals delivers cutting-edge treatments while
                            preserving the personal, compassionate approach we've been known for since 1980.
                        </p>

                        <div class="row text-center g-4">
                            <div class="col-6">
                                <div class="stat-box rounded p-1 p-lg-4 h-100">
                                    <div class="stat-icon mb-2">
                                        <i class="fas fa-users text-primary fs-2" aria-hidden="true"></i>
                                    </div>
                                    <h4 class="stat-number">8k+</h4>
                                    <p class="text-muted mb-0">Patient Visits / Month</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box rounded p-1 p-lg-4 h-100">
                                    <div class="stat-icon mb-2">
                                        <i class="fas fa-smile text-success fs-2" aria-hidden="true"></i>
                                    </div>
                                    <h4 class="stat-number">98%</h4>
                                    <p class="text-muted mb-0">Patient Satisfaction</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box rounded p-1 p-lg-4 h-100">
                                    <div class="stat-icon mb-2">
                                        <i class="fas fa-user-md text-info fs-2" aria-hidden="true"></i>
                                    </div>
                                    <h4 class="stat-number">150+</h4>
                                    <p class="text-muted mb-0">Expert Doctors</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box rounded p-1 p-lg-4 h-100">
                                    <div class="stat-icon mb-2">
                                        <i class="fas fa-building text-warning fs-2" aria-hidden="true"></i>
                                    </div>
                                    <h4 class="stat-number">60+</h4>
                                    <p class="text-muted mb-0">Departments</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="#about" class="btn btn-primary">
                                Know More <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- DEPARTMENTS -->
    <section class="departments-section py-5" id="departments">
        <div class="container">
            <div class="department-head text-center mb-5">
                <h2 class="section-title">OUR <strong>DEPARTMENTS</strong></h2>
                <p class="text-muted">For Your Health</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 d-flex">
                    <div id="emergency-care" class="card department-card w-100 shadow-sm">
                        <div class="tilt position-relative">
                            <div class="img">
                                <img src="images/department-1.jpg" alt="Emergency Department"
                                    class="card-img-top" />
                            </div>
                            <div class="innertext">
                                <div class="date-time">
                                    <div>24/7 Service</div>
                                    <div>Open All Hours</div>
                                </div>
                            </div>
                        </div>
                        <div class="info d-flex flex-column flex-grow-1">
                            <div class="title">Emergency Care</div>
                            <p class="desc text-muted mb-3">Our Emergency Department is equipped to provide immediate
                                and life-saving care 24/7, handled by highly trained trauma specialists.</p>
                            <div class="feats">
                                <span class="feat-badge"><i class="fa fa-ambulance me-1"></i> 24/7 Ambulance</span>
                                <span class="feat-badge"><i class="fa fa-plus-square me-1"></i> Trauma Response</span>
                                <span class="feat-badge"><i class="fa fa-user-md me-1"></i> On-call Doctors</span>
                            </div>
                            <div class="btn-book">
                                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                                    <span>Contact Department</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                                <a href="#" class="view-link w-fit-content mt-sm-0 mt-md-0">View <span
                                        class="ms-2">&rarr;</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 d-flex">
                    <div id="cardiology-department" class="card department-card w-100 shadow-sm">
                        <div class="tilt position-relative">
                            <div class="img">
                                <img src="images/department-2.jpg" alt="Cardiac Department"
                                    class="card-img-top" />
                            </div>
                            <div class="innertext">
                                <div class="date-time">
                                    <div>Mon - Fri</div>
                                    <div>9AM - 5PM</div>
                                </div>
                            </div>
                        </div>
                        <div class="info d-flex flex-column flex-grow-1 p-3">
                            <div class="title">Cardiology Department</div>
                            <p class="desc text-muted mb-3">Providing advanced heart care including prevention,
                                diagnosis, treatment, and rehabilitation by a team of expert cardiologists.</p>
                            <div class="feats">
                                <span class="feat-badge"><i class="fa fa-heartbeat me-1"></i> Heart Surgery</span>
                                <span class="feat-badge"><i class="fa fa-stethoscope me-1"></i> Echocardiogram</span>
                                <span class="feat-badge"><i class="fa fa-user-md me-1"></i> Patient Education</span>
                            </div>
                            <div class="btn-book">
                                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                                    <span>Contact Department</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                                <a href="#" class="view-link w-fit-content mt-sm-0 mt-md-0">View <span
                                        class="ms-2">&rarr;</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 d-flex">
                    <div id="psychiatric-care" class="card department-card w-100 shadow-sm">
                        <div class="tilt position-relative">
                            <div class="img">
                                <img src="images/department-3.jpg" alt="Psychiatric Department"
                                    class="card-img-top" />
                            </div>
                            <div class="innertext">
                                <div class="date-time">
                                    <div>Mon - Sat</div>
                                    <div>10AM - 6PM</div>
                                </div>
                            </div>
                        </div>
                        <div class="info d-flex flex-column flex-grow-1 p-3">
                            <div class="title">Psychiatric Care</div>
                            <p class="desc text-muted mb-3">Comprehensive mental health services offering counseling,
                                therapy, medication management, and crisis intervention by licensed professionals.</p>
                            <div class="feats">
                                <span class="feat-badge"><i class="fa fa-brain me-1"></i> Therapy Sessions</span>
                                <span class="feat-badge"><i class="fa fa-pills me-1"></i> Medication Management</span>
                                <span class="feat-badge"><i class="fa fa-comments me-1"></i> Counseling Support</span>
                            </div>
                            <div class="btn-book">
                                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                                    <span>Contact Department</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                                <a href="#" class="view-link w-fit-content mt-sm-0 mt-md-0">View <span
                                        class="ms-2">&rarr;</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 d-flex">
                    <div id="general-surgery" class="card department-card w-100 shadow-sm">
                        <div class="tilt position-relative">
                            <div class="img">
                                <img src="images/department-4.jpg" alt="General Surgery Department"
                                    class="card-img-top" />
                            </div>
                            <div class="innertext">
                                <div class="date-time">
                                    <div>Mon - Fri</div>
                                    <div>8AM - 4PM</div>
                                </div>
                            </div>
                        </div>
                        <div class="info d-flex flex-column flex-grow-1 p-3">
                            <div class="title">General Surgery</div>
                            <p class="desc text-muted mb-3">Expert surgical care including outpatient, inpatient, and
                                emergency procedures using modern techniques and equipment.</p>
                            <div class="feats">
                                <span class="feat-badge"><i class="fa fa-syringe me-1"></i> Laparoscopic Surgery</span>
                                <span class="feat-badge"><i class="fa fa-hospital me-1"></i> Inpatient Care</span>
                                <span class="feat-badge"><i class="fa fa-ambulance me-1"></i> Emergency
                                    Procedures</span>
                            </div>
                            <div class="btn-book">
                                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                                    <span>Contact Department</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                                <a href="#" class="view-link w-fit-content mt-sm-0 mt-md-0">View <span
                                        class="ms-2">&rarr;</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 d-flex">
                    <div id="pediatric-care" class="card department-card w-100 shadow-sm">
                        <div class="tilt position-relative">
                            <div class="img">
                                <img src="images/department-5.jpg" alt="Pediatric Care Department"
                                    class="card-img-top" />
                            </div>
                            <div class="innertext">
                                <div class="date-time">
                                    <div>Mon - Fri</div>
                                    <div>8AM - 6PM</div>
                                </div>
                            </div>
                        </div>
                        <div class="info d-flex flex-column flex-grow-1 p-3">
                            <div class="title">Pediatric Care</div>
                            <p class="desc text-muted mb-3">Comprehensive healthcare for infants, children, and
                                adolescents with a focus on preventive care and treatment.</p>
                            <div class="feats">
                                <span class="feat-badge"><i class="fa fa-baby me-1"></i> Child Wellness</span>
                                <span class="feat-badge"><i class="fa fa-syringe me-1"></i> Vaccinations</span>
                                <span class="feat-badge"><i class="fa fa-stethoscope me-1"></i> Pediatric
                                    Consultations</span>
                            </div>
                            <div class="btn-book">
                                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                                    <span>Contact Department</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                                <a href="#" class="view-link w-fit-content mt-sm-0 mt-md-0">View <span
                                        class="ms-2">&rarr;</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 d-flex">
                    <div id="laboratory-services" class="card department-card w-100 shadow-sm">
                        <div class="tilt position-relative">
                            <div class="img">
                                <img src="images/department-6.jpg" alt="Laboratory Services"
                                    class="card-img-top" />
                            </div>
                            <div class="innertext">
                                <div class="date-time">
                                    <div>Mon - Sat</div>
                                    <div>7AM - 7PM</div>
                                </div>
                            </div>
                        </div>
                        <div class="info d-flex flex-column flex-grow-1 p-3">
                            <div class="title">Laboratory Services</div>
                            <p class="desc text-muted mb-3">State-of-the-art diagnostic testing including blood tests,
                                pathology, microbiology, and more.</p>
                            <div class="feats">
                                <span class="feat-badge"><i class="fa fa-vials me-1"></i> Blood Tests</span>
                                <span class="feat-badge"><i class="fa fa-microscope me-1"></i> Microbiology</span>
                                <span class="feat-badge"><i class="fa fa-flask me-1"></i> Pathology</span>
                            </div>
                            <div class="btn-book">
                                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                                    <span>Contact Department</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                                <a href="#" class="view-link w-fit-content mt-sm-0 mt-md-0">View <span
                                        class="ms-2">&rarr;</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- DOCTORS -->
    <section class="doctor-section py-5" id="doctors">
        <div class="container">
            <div class="text-center mb-5" id="doctors-header">
                <h2 class="section-title">Meet Our <strong>Experts</strong></h2>
                <p class="text-muted">Skilled and experienced medical professionals at your service</p>
            </div>

            <div class="row justify-content-center gy-4" id="doctor-cards">
                <div class="col-md-6 col-lg-4 d-flex" id="doctor-trauma-specialist">
                    <div class="card doctor-card w-100">
                        <div class="badge" id="badge-trauma-specialist">Top Rated</div>
                        <div class="fav" id="fav-trauma-specialist"><i class="fa fa-star" style="color: orange;"></i>
                        </div>
                        <div class="tilt" id="tilt-trauma-specialist">
                            <div class="img">
                                <img src="images/doc-1.jpg" alt="Doctor Profile">
                            </div>
                        </div>
                        <div class="info" id="info-trauma-specialist">
                            <div class="row">
                                <div class="col-8">
                                    <div class="cat" id="category-trauma-specialist">Emergency Care Specialist</div>
                                    <h2 class="title" id="name-trauma-specialist">Dr. Trauma </h2>
                                    <div class="experience" id="experience-trauma-specialist">12+ years of experience
                                    </div>
                                </div>
                                <div class="avail-box col-4" id="availability-trauma-specialist">
                                    <div class="avail-day">Mon - Fri</div>
                                    <div class="avail-time">10AM - 5PM</div>
                                </div>
                            </div>
                            <p class="desc" id="desc-trauma-specialist">
                                Specialized in emergency trauma care and critical response with extensive clinical
                                experience.
                            </p>
                            <div class="feats" id="feats-trauma-specialist">
                                <span class="feat">Trauma Surgery</span>
                                <span class="feat">Critical Care</span>
                                <span class="feat">Patient Stabilization</span>
                            </div>
                            <div class="bottom" id="bottom-trauma-specialist">
                                <button class="btn" id="btn-trauma-specialist">
                                    <span>Book Appointment</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                            </div>
                            <div class="meta" id="meta-trauma-specialist">
                                <div class="flex-column">
                                    <div class="rating" id="rating-trauma-specialist">
                                        <i class="fa fa-star"></i><i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i><i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div><span class="rcount">4.9 (4k+ Reviews)</span></div>
                                </div>
                                <div class="stock">Available Today</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 d-flex" id="doctor-cardiologist-emily-johnson">
                    <div class="card doctor-card w-100">
                        <div class="badge" id="badge-cardiologist-emily-johnson">Top Rated</div>
                        <div class="fav" id="fav-cardiologist-emily-johnson"><i class="fa fa-star"
                                style="color: orange;"></i></div>
                        <div class="tilt" id="tilt-cardiologist-emily-johnson">
                            <div class="img">
                                <img src="images/doc-2.jpg" alt="Doctor Profile">
                            </div>
                        </div>
                        <div class="info" id="info-cardiologist-emily-johnson">
                            <div class="row">
                                <div class="col-8">
                                    <div class="cat" id="category-cardiologist-emily-johnson">Cardiologist</div>
                                    <h2 class="title" id="name-cardiologist-emily-johnson">Dr.
                                        Johnson</h2>
                                    <div class="experience" id="experience-cardiologist-emily-johnson">9+ years of
                                        experience</div>
                                </div>
                                <div class="avail-box col-4 ps-0" id="availability-cardiologist-emily-johnson">
                                    <div class="avail-day">Tue - Sat</div>
                                    <div class="avail-time">11AM - 6:30PM</div>
                                </div>
                            </div>
                            <p class="desc" id="desc-cardiologist-emily-johnson">
                                Expert in heart health, preventive cardiology, and advanced diagnostics with
                                patient-centered care.
                            </p>
                            <div class="feats" id="feats-cardiologist-emily-johnson">
                                <span class="feat">Heart Surgery</span>
                                <span class="feat">Echocardiogram</span>
                                <span class="feat">Patient Education</span>
                            </div>
                            <div class="bottom d-flex align-items-center mt-3 w-100 justify-content-between"
                                id="bottom-cardiologist-emily-johnson">
                                <button class="btn" id="btn-cardiologist-emily-johnson">
                                    <span>Book Appointment</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                            </div>
                            <div class="meta" id="meta-cardiologist-emily-johnson">
                                <div class="flex-column">
                                    <div class="rating" id="rating-cardiologist-emily-johnson">
                                        <i class="fa fa-star"></i><i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i><i class="fa fa-star"></i>
                                        <i class="fa fa-star-half-alt"></i>
                                    </div>
                                    <div><span class="rcount">4.7 (2k+ Reviews)</span></div>
                                </div>
                                <div class="stock">Available Tomorrow</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 d-flex" id="doctor-psychiatrist-sarah-lee">
                    <div class="card doctor-card w-100">
                        <div class="badge" id="badge-psychiatrist-sarah-lee">Top Rated</div>
                        <div class="fav" id="fav-psychiatrist-sarah-lee"><i class="fa fa-star"
                                style="color: orange;"></i></div>
                        <div class="tilt" id="tilt-psychiatrist-sarah-lee">
                            <div class="img">
                                <img src="images/doc-3.jpg" alt="Doctor Profile">
                            </div>
                        </div>
                        <div class="info" id="info-psychiatrist-sarah-lee">
                            <div class="row">
                                <div class="col-8">
                                    <div class="cat" id="category-psychiatrist-sarah-lee">Psychiatrist</div>
                                    <h2 class="title" id="name-psychiatrist-sarah-lee">Dr. Sarah Lee</h2>
                                    <div class="experience" id="experience-psychiatrist-sarah-lee">7+ years of
                                        experience</div>
                                </div>
                                <div class="avail-box col-4" id="availability-psychiatrist-sarah-lee">
                                    <div class="avail-day">Wed - Sun</div>
                                    <div class="avail-time">9AM - 4PM</div>
                                </div>
                            </div>
                            <p class="desc" id="desc-psychiatrist-sarah-lee">
                                Skilled in mental health care, counseling, and personalized psychiatric treatments.
                            </p>
                            <div class="feats" id="feats-psychiatrist-sarah-lee">
                                <span class="feat">Therapy Sessions</span>
                                <span class="feat">Medication Management</span>
                                <span class="feat">Crisis Intervention</span>
                            </div>
                            <div class="bottom d-flex align-items-center mt-3 w-100 justify-content-between"
                                id="bottom-psychiatrist-sarah-lee">
                                <button class="btn" id="btn-psychiatrist-sarah-lee">
                                    <span>Book Appointment</span>
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                            </div>
                            <div class="meta" id="meta-psychiatrist-sarah-lee">
                                <div class="flex-column">
                                    <div class="rating" id="rating-psychiatrist-sarah-lee">
                                        <i class="fa fa-star"></i><i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i><i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div><span class="rcount">5.0 (1k+ Reviews)</span></div>
                                </div>
                                <div class="stock">Available Now</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ACHIEVEMENT -->
    <section class="achievements-section py-5" id="achievements">
        <div class="container px-3 px-md-5 px-lg-5 px-xxl-7">

            <!-- Section Header -->
            <div class="text-center mb-2" id="achievementsHeader">
                <h2 class="section-title text-black">
                    Our <strong style="color: #007bff;"> Achievements </strong>
                </h2>
                <p class="section-subtext mx-auto text-black">Driven by excellence and recognized globally.</p>
            </div>

            <!-- Achievements List with Fade Overlay -->
            <div class="position-relative" style="overflow: hidden;">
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
                                <a href="#" class="btn-blur-outline w-fit-content mt-sm-0 mt-md-0">Read More <span
                                        class="ms-2">&rarr;</span></a>
                            </div>
                        </div>
                    </div>

                    <!-- Achievement 2 -->
                    <div class="accc col-12 col-md-6 col-lg-12 px-4 py-3 px-sm-0 py-sm-1 py-lg-4" id="achievementCertifications">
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
                                <a href="#" class="btn-blur-outline w-fit-content mt-sm-0 mt-md-0">Read More <span
                                        class="ms-2">&rarr;</span></a>
                            </div>
                        </div>
                    </div>

                    <!-- You can uncomment more achievements as needed -->

                </div>

                <!-- Fade Overlay Positioned at the Bottom -->
                <div class="fade-overlay-bottom"></div>
            </div>

            <!-- More Button Outside the Fade Area -->
            <div class="text-center mt-4" id="achievementsMoreBtn">
                <a href="#"
                    class="btn btn-outline-primary see-more-btn px-4 py-2 rounded-pill fw-bold d-inline-flex align-items-center gap-2">
                    See More Achievements
                    <i class="bi bi-arrow-right arrow-icon"></i>
                </a>
            </div>

        </div>
    </section>


    <!-- CHOOSE US -->
    <section class="choose-section py-5" id="whyChooseUs">
        <div class="container">

            <!-- Heading -->
            <div class="text-white text-center mb-5" id="chooseUsHeader">
                <h2 class="section-title">Why Choose Us</h2>
                <p class="section-subtext">
                    Trusted by thousands for quality care, advanced technology, and personalized attention.
                </p>
            </div>

            <!-- First Row -->
            <div class="row gy-4" id="chooseUsRow1">

                <!-- Patient First -->
                <div class="col-12 col-md-6 col-lg-4" id="choosePatientFirst">
                    <div class="why-box h-100 p-4">
                        <h5><i class="bi bi-heart-fill me-2 text-accent"></i>Patient First</h5>
                        <p>Our guiding philosophy is to place your health goals and emotional well-being at the heart of
                            every decision.</p>
                        <ul class="key-list mt-3">
                            <li>24/7 Patient Support</li>
                            <li>One-on-One Counseling</li>
                            <li>Personalized Health Plans</li>
                            <li>Empathy-led Service</li>
                        </ul>
                        <div class="badge-container mt-3">
                            <span class="badge rounded-pill px-3 py-2">Personal Care</span>
                            <span class="badge rounded-pill px-3 py-2">Listening First</span>
                        </div>
                    </div>
                </div>

                <!-- Top Doctors -->
                <div class="col-12 col-md-6 col-lg-5" id="chooseTopDoctors">
                    <div class="why-box h-100 p-4">
                        <h5><i class="bi bi-person-badge-fill me-2 text-accent"></i>Top Doctors</h5>
                        <p>Our certified medical team blends cutting-edge expertise with genuine compassion for your
                            peace of mind.</p>
                        <ul class="key-list mt-3">
                            <li>Board Certified Team</li>
                            <li>Multidisciplinary Collaboration</li>
                            <li>Specialized Departments</li>
                            <li>Global Experience</li>
                        </ul>
                        <div class="badge-container mt-3">
                            <span class="badge rounded-pill px-3 py-2">Expertise</span>
                            <span class="badge rounded-pill px-3 py-2">Care Experience</span>
                        </div>
                    </div>
                </div>

                <!-- Trusted Reputation -->
                <div class="col-12 col-md-12 col-lg-3" id="chooseReputation">
                    <div class="why-box h-100 p-4">
                        <h5><i class="bi bi-shield-check me-2 text-accent"></i>Trusted Reputation</h5>
                        <p>A decade of excellence backed by certifications and patient satisfaction.</p>
                        <ul class="key-list mt-3">
                            <li>Accredited Facility</li>
                            <li>Global Certifications</li>
                            <li>10+ Years of Service</li>
                            <li>Top Patient Ratings</li>
                        </ul>
                        <div class="badge-container mt-3">
                            <span class="badge rounded-pill px-3 py-2">Accredited</span>
                            <span class="badge rounded-pill px-3 py-2">Community Trusted</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Row -->
            <div class="row gy-4 mt-1" id="chooseUsRow2">

                <!-- Modern Facilities -->
                <div class="col-12 col-md-6 col-lg-3" id="chooseFacilities">
                    <div class="why-box h-100 p-4">
                        <h5><i class="bi bi-hospital-fill me-2 text-accent"></i>Modern Facilities</h5>
                        <p>High-tech infrastructure with smart wards and precision diagnostics.</p>
                        <ul class="key-list mt-3">
                            <li>AI-Powered Labs</li>
                            <li>Advanced Equipment</li>
                            <li>Smart Beds</li>
                            <li>Digital Reports</li>
                        </ul>
                        <div class="badge-container mt-3">
                            <span class="badge rounded-pill px-3 py-2">Innovation</span>
                            <span class="badge rounded-pill px-3 py-2">Comfort</span>
                        </div>
                    </div>
                </div>

                <!-- Emergency Support -->
                <div class="col-12 col-md-6 col-lg-3" id="chooseEmergency">
                    <div class="why-box h-100 p-4">
                        <h5><i class="bi bi-alarm-fill me-2 text-accent"></i>Emergency Support</h5>
                        <p>Always-on rapid care services with trained trauma and critical care teams.</p>
                        <ul class="key-list mt-3">
                            <li>24/7 Emergency</li>
                            <li>Ambulance Network</li>
                            <li>Trauma Specialists</li>
                            <li>Fast Response Units</li>
                        </ul>
                        <div class="badge-container mt-3">
                            <span class="badge rounded-pill px-3 py-2">Rapid Care</span>
                            <span class="badge rounded-pill px-3 py-2">Always On</span>
                        </div>
                    </div>
                </div>

                <!-- Faster Recovery -->
                <div class="col-12 col-md-12 col-lg-6" id="chooseRecovery">
                    <div class="why-box h-100 p-4">
                        <h5><i class="bi bi-activity me-2 text-accent"></i>Faster Recovery</h5>
                        <p>We integrate physical therapy, nutrition, and emotional support for a holistic healing
                            experience.</p>
                        <ul class="key-list mt-3">
                            <li>Custom Recovery Plans</li>
                            <li>Daily Progress Monitoring</li>
                            <li>In-house Rehab</li>
                            <li>Post-Discharge Follow-up</li>
                        </ul>
                        <div class="badge-container mt-3">
                            <span class="badge rounded-pill px-3 py-2">Quick Healing</span>
                            <span class="badge rounded-pill px-3 py-2">Follow-up Care</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- TESTIMONIAL -->
    <section class="testimonial-section py-5" id="testimonials">
        <div class="container">
            <div class="test-sub text-center mb-3" id="testimonialHeader">
                <h2 class="section-title">What Our <strong>Patients</strong> Say</h2>
                <p class="text-muted">Real experiences from real patients</p>
            </div>

            <div class="testimonial-slider-wrapper py-2" id="testimonialSlider1">
                <div class="testimonial-slider">
                    <div class="testimonial-group" id="testimonialGroup1">
                        <div class="testimonial-card" id="testimonial-ramesh">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"The doctors here genuinely care about your recovery. I
                                        felt supported throughout."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/1.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Ramesh Verma</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-amit">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"Great coordination between departments. I was diagnosed
                                        and treated efficiently."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/2.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Amit Kaul</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-kunal">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"Facilities were spotless and modern. The nurses were
                                        incredibly helpful too."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/3.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Kunal Desai</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-farhan">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"I was afraid of surgery, but they explained everything
                                        clearly and reassured me."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/6.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Farhan Mirza</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-deepak">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"Every staff member treated me with kindness. The care
                                        felt personal and warm."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/7.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Deepak Nayak</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-rohit">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"Best post-op care I’ve ever received. I was back on my
                                        feet in no time!"</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/9.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Rohit Saini</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-group" id="testimonialGroup1-dup">
                        <div class="testimonial-card ms-4" id="testimonial-yash">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"Check-in was fast and smooth. I didn’t have to wait at
                                        all!"</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/10.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Yash Malhotra</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="testimonial-slider-wrapper py-2" id="testimonialSlider2">
                <div class="testimonial-slider2">
                    <div class="testimonial-group" id="testimonialGroup2">
                        <div class="testimonial-card" id="testimonial-suresh">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"My family was updated at every stage of my treatment.
                                        Highly appreciated."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/11.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Suresh Tiwari</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-sanjay">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"They use the latest technology. I was impressed with
                                        the diagnostics."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/12.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Sanjay Chauhan</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-varun">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"Nurses were attentive even at night. I felt cared for
                                        at all times."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/13.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Varun Reddy</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-ajay">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"I had zero complications. The recovery team was
                                        brilliant."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/16.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Ajay Shetty</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-naveen">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"My physiotherapy sessions were perfectly tailored to my
                                        pace."</p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/17.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Naveen Joshi</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card" id="testimonial-harsh">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <p class="testimonial-text">"From emergency to discharge, the service was seamless."
                                    </p>
                                    <div class="d-flex align-items-center mt-4">
                                        <img src="https://randomuser.me/api/portraits/men/19.jpg"
                                            class="rounded-circle me-3 patient-img" alt="Patient" />
                                        <div>
                                            <h6 class="mb-0">Harsh Mehra</h6>
                                            <small class="text-muted">Recovered Patient</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-group" id="testimonialGroup2-dup"></div>
                </div>
            </div>
        </div>
    </section>


    <!-- FAQ -->
    <section class="mirai-faq-section py-5">
        <div class="container">

            <div class="text-center mb-4">
                <h2 class="faq-title">Frequently Asked <strong>Questions</strong></h2>
                <p class="faq-subtitle">Answers to common questions about Mirai's services and support.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10 p-0">
                    <div class="accordion mirai-faq-accordion" id="miraiFaqAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeadingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapseOne" aria-expanded="false"
                                    aria-controls="faqCollapseOne">
                                    What services does Mirai provide?
                                </button>
                            </h2>
                            <div id="faqCollapseOne" class="accordion-collapse collapse" aria-labelledby="faqHeadingOne"
                                data-bs-parent="#miraiFaqAccordion">
                                <div class="accordion-body">
                                    Mirai offers AI healthcare diagnostics, patient monitoring, and predictive treatment
                                    planning.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item ">
                            <h2 class="accordion-header" id="faqHeadingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapseTwo" aria-expanded="false"
                                    aria-controls="faqCollapseTwo">
                                    How secure is patient data with Mirai?
                                </button>
                            </h2>
                            <div id="faqCollapseTwo" class="accordion-collapse collapse" aria-labelledby="faqHeadingTwo"
                                data-bs-parent="#miraiFaqAccordion">
                                <div class="accordion-body">
                                    Patient data is encrypted and stored with HIPAA & GDPR compliance.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeadingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapseThree" aria-expanded="false"
                                    aria-controls="faqCollapseThree">
                                    Is Mirai easy to integrate with hospitals?
                                </button>
                            </h2>
                            <div id="faqCollapseThree" class="accordion-collapse collapse"
                                aria-labelledby="faqHeadingThree" data-bs-parent="#miraiFaqAccordion">
                                <div class="accordion-body">
                                    Yes, Mirai supports integration with existing systems via API and HL7 standards.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item ">
                            <h2 class="accordion-header" id="faqHeadingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapseFour" aria-expanded="false"
                                    aria-controls="faqCollapseFour">
                                    Is any special hardware required?
                                </button>
                            </h2>
                            <div id="faqCollapseFour" class="accordion-collapse collapse"
                                aria-labelledby="faqHeadingFour" data-bs-parent="#miraiFaqAccordion">
                                <div class="accordion-body">
                                    No special hardware is needed. Mirai is cloud-based and works with standard
                                    equipment.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeadingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapseFive" aria-expanded="false"
                                    aria-controls="faqCollapseFive">
                                    What kind of support do you offer?
                                </button>
                            </h2>
                            <div id="faqCollapseFive" class="accordion-collapse collapse"
                                aria-labelledby="faqHeadingFive" data-bs-parent="#miraiFaqAccordion">
                                <div class="accordion-body">
                                    We provide 24/7 support, training sessions, and a dedicated account manager.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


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
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (header) {
                header.classList.toggle('scrolled', window.scrollY > 2);
            }
        });

        document.addEventListener("DOMContentLoaded", () => {

            const dateInput = document.getElementById("appointmentDate");
            if (dateInput) {
                const today = new Date().toISOString().split("T")[0];
                dateInput.setAttribute("min", today);
                dateInput.value = today;
            }


            const emergencyModalEl = document.getElementById('emergencyModal');
            if (emergencyModalEl) {
                setTimeout(() => {
                    const emergencyPopup = new bootstrap.Modal(emergencyModalEl);
                    emergencyPopup.show();
                }, 100);
            }


            const accordion = document.getElementById("miraiFaqAccordion");
            if (accordion) {

                const openFaqId = localStorage.getItem("openFaqId");
                if (openFaqId) {
                    const targetCollapse = document.getElementById(openFaqId);
                    if (targetCollapse) {
                        new bootstrap.Collapse(targetCollapse, {
                            toggle: true
                        });
                        setTimeout(() => {
                            targetCollapse.scrollIntoView({
                                behavior: "smooth",
                                block: "start"
                            });
                        }, 300);
                    }
                }


                accordion.addEventListener("show.bs.collapse", (event) => {
                    localStorage.setItem("openFaqId", event.target.id);
                });


                accordion.addEventListener("hide.bs.collapse", (event) => {
                    if (localStorage.getItem("openFaqId") === event.target.id) {
                        localStorage.removeItem("openFaqId");
                    }
                });

                document.addEventListener("click", (event) => {
                    if (!accordion.contains(event.target)) {
                        const openItems = accordion.querySelectorAll(".accordion-collapse.show");
                        openItems.forEach(collapseEl => {
                            const bsCollapse = bootstrap.Collapse.getInstance(collapseEl);
                            if (bsCollapse) bsCollapse.hide();
                        });
                        localStorage.removeItem("openFaqId");
                    }
                });
            }

            const sendOTPBtn = document.getElementById('sendOTPBtn');
            if (sendOTPBtn) {
                sendOTPBtn.addEventListener('click', () => {
                    alert("OTP has been sent to your mobile.");
                    const otpField = document.getElementById('popupOTP');
                    if (otpField) {
                        otpField.removeAttribute('readonly');
                        otpField.focus();
                    }
                });
            }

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

            const newsletterForm = document.getElementById("newsletterForm");
            const successMessage = document.getElementById("newsletterSuccess");
            if (newsletterForm && successMessage) {
                newsletterForm.addEventListener("submit", (e) => {
                    e.preventDefault();

                    newsletterForm.reset();
                    successMessage.style.display = "block";
                    successMessage.style.opacity = 0;

                    // Fade in success message
                    setTimeout(() => {
                        successMessage.style.transition = "opacity 0.6s ease-in-out";
                        successMessage.style.opacity = 1;
                    }, 100);

                    // Auto-hide after 5 seconds
                    setTimeout(() => {
                        successMessage.style.opacity = 0;
                        setTimeout(() => {
                            successMessage.style.display = "none";
                        }, 600);
                    }, 5000);
                });
            }
        });
    </script>


</body>

</html>