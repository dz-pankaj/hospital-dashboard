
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
                        new bootstrap.Collapse(targetCollapse, { toggle: true });
                        setTimeout(() => {
                            targetCollapse.scrollIntoView({ behavior: "smooth", block: "start" });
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