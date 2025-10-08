<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Appointment & Emergency Forms</title>
  <!-- Bootstrap CSS (make sure to include this or your own CSS) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>

  <!-- Appointment Modal -->
  <div class="modal fade" id="bookAppointmentModal" tabindex="-1" aria-labelledby="bookAppointmentLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content p-4" id="bookAppointmentFormWrapper">
        <div class="modal-header border-0">
          <h5 class="modal-title text-primary fw-bold" id="bookAppointmentLabel">📅 Book an Appointment</h5>
          <button type="button" class="btn-close no-focus-outline" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-4">Please fill in your details below and we will get back to you shortly to confirm your appointment.</p>
          <form id="bookAppointmentForm" method="POST">
            <div class="mb-3">
              <label for="appointmentFullName" class="form-label"><i class="fas fa-user me-1"></i> Full Name</label>
              <input type="text" class="form-control" id="appointmentFullName" name="full_name" placeholder="Enter your full name" required />
            </div>
            <div class="mb-3">
              <label for="appointmentEmail" class="form-label"><i class="fas fa-envelope me-1"></i> Email Address</label>
              <input type="email" class="form-control" id="appointmentEmail" name="email" placeholder="Enter your email" required />
            </div>
            <div class="mb-3">
              <label for="appointmentMobile" class="form-label"><i class="fas fa-mobile-alt me-1"></i> Mobile Number</label>
              <input type="tel" class="form-control" id="appointmentMobile" name="phone_number" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" required />
            </div>
            <div class="mb-3">
              <label for="appointmentDepartment" class="form-label"><i class="fas fa-hospital me-1"></i> Department</label>
              <select class="form-select" id="appointmentDepartment" name="department" required>
                <option value="" disabled selected>Select Department</option>
                <option value="cardiology">Cardiology</option>
                <option value="neurology">Neurology</option>
                <option value="dermatology">Dermatology</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="appointmentDoctor" class="form-label"><i class="fas fa-user-md me-1"></i> Doctor</label>
              <select class="form-select" id="appointmentDoctor" name="doctor" required>
                <option value="" disabled selected>Select Doctor</option>
                <option value="Dr. Ayesha Khan">Dr. Ayesha Khan</option>
                <option value="Dr. Omar Siddiqui">Dr. Omar Siddiqui</option>
                <option value="Dr. Meera Patel">Dr. Meera Patel</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="appointmentDate" class="form-label"><i class="fas fa-calendar-alt me-1"></i> Preferred Date</label>
              <input type="date" class="form-control" id="appointmentDate" name="preferred_date" required />
            </div>
            <div class="mb-3">
              <label for="appointmentTime" class="form-label"><i class="fas fa-clock me-1"></i> Preferred Time</label>
              <input type="time" class="form-control" id="appointmentTime" name="preferred_time" required />
            </div>
            <div class="mb-3">
              <label for="appointmentMessage" class="form-label"><i class="fas fa-comment-alt me-1"></i> Message (optional)</label>
              <textarea class="form-control" id="appointmentMessage" name="message" rows="3" placeholder="Additional information (optional)"></textarea>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary rounded-pill">Submit Appointment Request</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Emergency Modal -->
  <div class="modal fade" id="emergencyModal" tabindex="-1" aria-labelledby="emergencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content emergency-modal-content p-4" id="emergencyModalFormWrapper">
        <div class="modal-header border-0">
          <h5 class="modal-title text-danger fw-bold" id="emergencyModalLabel">🚨 Emergency Medical Assistance</h5>
          <button type="button" class="btn-close no-focus-outline" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <p class="mb-4">Submit your details and our care expert will call you <strong>within 2 minutes</strong>.</p>

          <form id="emergencyForm" method="POST" action="submit_emergency.php">
            <!-- Full Name -->
            <div class="mb-3">
              <label for="popupFullName" class="form-label"><i class="fas fa-user me-1"></i> Full Name</label>
              <input type="text" class="form-control" id="popupFullName" name="full_name" placeholder="Enter your full name" required />
            </div>

            <!-- Phone Number -->
            <div class="mb-3">
              <label for="popupMobile" class="form-label"><i class="fas fa-mobile-alt me-1"></i> Mobile Number</label>
              <input type="tel" class="form-control" id="popupMobile" name="phone_number" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" required />
            </div>

            <!-- Location -->
            <div class="mb-3">
              <label for="popupLocation" class="form-label"><i class="fas fa-map-marker-alt me-1"></i> Location</label>
              <input type="text" class="form-control" id="popupLocation" name="location" placeholder="Where is the emergency happening?" required />
            </div>

            <!-- Emergency Type -->
            <div class="mb-3">
              <label for="popupType" class="form-label"><i class="fas fa-exclamation-triangle me-1"></i> Emergency Type</label>
              <input type="text" class="form-control" id="popupType" name="emergency_type" placeholder="e.g., Heart attack, Injury, Burn" required />
            </div>

            <!-- Message -->
            <div class="mb-3">
              <label for="popupMessage" class="form-label"><i class="fas fa-comment-alt me-1"></i> Message</label>
              <textarea class="form-control" id="popupMessage" name="message" rows="3" placeholder="Describe the emergency..." required></textarea>
            </div>

            <!-- OTP Section (Optional, Read-only) -->
            <div class="mb-3">
              <label for="popupOTP" class="form-label"><i class="fas fa-shield-alt me-1"></i> OTP</label>
              <input type="text" class="form-control" id="popupOTP" maxlength="6" placeholder="Enter OTP" readonly />
            </div>

            <!-- Buttons -->
            <div class="row g-2">
              <div class="col-12 col-md-6">
                <button type="button" class="btn btn-outline-primary rounded-pill w-100" id="sendOTPBtn">
                  <i class="fas fa-paper-plane me-1"></i> Send OTP
                </button>
              </div>
              <div class="col-12 col-md-6">
                <button type="submit" class="btn btn-primary rounded-pill w-100">
                  <i class="fas fa-check-circle me-1"></i> Submit Request
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      // === Appointment Date Initialization ===
      const dateInput = document.getElementById("appointmentDate");
      if (dateInput) {
        const today = new Date().toISOString().split("T")[0];
        dateInput.setAttribute("min", today);
        dateInput.value = today;
      }

      // === Appointment Form Submission ===
      const appointmentForm = document.getElementById("bookAppointmentForm");
      if (appointmentForm) {
        appointmentForm.addEventListener("submit", function(e) {
          e.preventDefault();

          const formData = new FormData(appointmentForm);

          fetch("insert_appointment.php", {
              method: "POST",
              body: formData,
            })
            .then((response) => response.text())
            .then((result) => {
              alert(result);
              if (result.toLowerCase().includes("success")) {
                appointmentForm.reset();
                if (dateInput) {
                  const today = new Date().toISOString().split("T")[0];
                  dateInput.value = today;
                }
                const modalEl = document.getElementById("bookAppointmentModal");
                const bsModal = bootstrap.Modal.getInstance(modalEl);
                if (bsModal) bsModal.hide();
              }
            })
            .catch(() => {
              alert("An error occurred while submitting the appointment. Please try again.");
            });
        });
      }

      // === Emergency Form Submission ===
      const emergencyForm = document.getElementById("emergencyForm");
      if (emergencyForm) {
        emergencyForm.addEventListener("submit", function(e) {
          e.preventDefault();

          const fullName = document.getElementById("popupFullName").value.trim();
          const mobile = document.getElementById("popupMobile").value.trim();

          if (!fullName || !mobile) {
            alert("Please fill in all required fields.");
            return;
          }

          if (!/^\d{10}$/.test(mobile)) {
            alert("Please enter a valid 10-digit mobile number.");
            return;
          }

          const formData = new FormData(emergencyForm);

          fetch("insert_data_emergency.php", {
              method: "POST",
              body: formData,
            })
            .then((response) => response.text())
            .then((result) => {
              alert(result);
              if (result.toLowerCase().includes("success")) {
                emergencyForm.reset();

                const otpField = document.getElementById("popupOTP");
                otpField.setAttribute("readonly", true);
                otpField.value = "";

                const modalEl = document.getElementById("emergencyModal");
                const bsModal = bootstrap.Modal.getInstance(modalEl);
                if (bsModal) bsModal.hide();
              }
            })
            .catch(() => {
              alert("An error occurred while submitting the emergency request. Please try again.");
            });
        });
      }

      // === OTP Button Handling (Only Once) ===
      const sendOTPBtn = document.getElementById("sendOTPBtn");
      const otpField = document.getElementById("popupOTP");
      let otpAlreadySent = false;

      if (sendOTPBtn && otpField) {
        sendOTPBtn.addEventListener("click", () => {
          if (!otpAlreadySent) {
            alert("OTP has been sent to your mobile.");
            otpField.removeAttribute("readonly");
            otpField.focus();
            otpAlreadySent = true;
          }
        });
      }

      // === Reset OTP on Modal Show/Hide ===
      const emergencyModal = document.getElementById("emergencyModal");
      if (emergencyModal) {
        emergencyModal.addEventListener("hidden.bs.modal", () => {
          otpAlreadySent = false;
          if (otpField) {
            otpField.setAttribute("readonly", true);
            otpField.value = "";
          }
        });

        emergencyModal.addEventListener("show.bs.modal", () => {
          otpAlreadySent = false;
          if (otpField) {
            otpField.setAttribute("readonly", true);
            otpField.value = "";
          }
        });
      }
    });
  </script>

</body>

</html>