<!DOCTYPE html>
<html lang="en">

<head>
  <!-- ✅ Meta & Styles -->
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Appointment & Emergency Forms</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>

  <!-- =======================
       ✅ APPOINTMENT MODAL 
  =========================== -->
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
            <!-- Full Name -->
            <div class="mb-3">
              <label for="appointmentFullName" class="form-label"><i class="fas fa-user me-1"></i> Full Name</label>
              <input type="text" class="form-control" id="appointmentFullName" name="full_name" placeholder="Enter your full name" required />
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label for="appointmentEmail" class="form-label">
                <i class="fas fa-envelope me-1"></i> Email Address
              </label>
              <div class="input-group">
                <input type="email" class="form-control" id="appointmentEmail" name="email" placeholder="Enter your email" required />
                <button type="button" class="btn btn-outline-secondary" id="sendOtpBtn">Send OTP</button>
              </div>
              <div class="form-text text-success d-none" id="otpSentMsg">OTP sent to email.</div>
              <div class="form-text text-danger d-none" id="otpFailedMsg">Failed to send OTP. Try again.</div>
            </div>

            <!-- OTP Section (Initially hidden) -->
            <div class="mb-3 d-none" id="otpSection">
              <label for="enteredOtp" class="form-label"><i class="fas fa-key me-1"></i> Enter OTP</label>
              <div class="input-group">
                <input type="text" class="form-control" id="enteredOtp" maxlength="6" placeholder="Enter 6-digit OTP" />
                <button type="button" class="btn btn-outline-success" id="verifyOtpInlineBtn">Verify OTP</button>
              </div>
              <div class="form-text text-danger d-none" id="otpErrorInline">Invalid OTP. Please try again.</div>
              <div class="form-text text-success d-none" id="otpVerifiedMsg">✅ OTP verified successfully!</div>
            </div>

            <div class="mb-3">
              <label for="appointmentPhone" class="form-label"><i class="fas fa-phone me-1"></i> Phone Number</label>
              <input type="tel" class="form-control" id="appointmentPhone" name="phone" placeholder="Enter phone number" required />
            </div>


            <!-- Department -->
            <div class="mb-3">
              <label for="appointmentDepartment" class="form-label"><i class="fas fa-hospital me-1"></i> Department</label>
              <select class="form-select" id="appointmentDepartment" name="department" required>
                <option value="" disabled selected>Select Department</option>
                <option value="cardiology">Cardiology</option>
                <option value="neurology">Neurology</option>
                <option value="dermatology">Dermatology</option>
              </select>
            </div>

            <!-- Doctor -->
            <div class="mb-3">
              <label for="appointmentDoctor" class="form-label"><i class="fas fa-user-md me-1"></i> Doctor</label>
              <select class="form-select" id="appointmentDoctor" name="doctor" required>
                <option value="" disabled selected>Select Doctor</option>
                <option value="Dr. Ayesha Khan">Dr. Ayesha Khan</option>
                <option value="Dr. Omar Siddiqui">Dr. Omar Siddiqui</option>
                <option value="Dr. Meera Patel">Dr. Meera Patel</option>
              </select>
            </div>

            <!-- Date -->
            <div class="mb-3">
              <label for="appointmentDate" class="form-label"><i class="fas fa-calendar-alt me-1"></i> Preferred Date</label>
              <input type="date" class="form-control" id="appointmentDate" name="preferred_date" required />
            </div>

            <!-- Time -->
            <div class="mb-3">
              <label for="appointmentTime" class="form-label"><i class="fas fa-clock me-1"></i> Preferred Time</label>
              <input type="time" class="form-control" id="appointmentTime" name="preferred_time" required />
            </div>

            <!-- Message -->
            <div class="mb-3">
              <label for="appointmentMessage" class="form-label"><i class="fas fa-comment-alt me-1"></i> Message (optional)</label>
              <textarea class="form-control" id="appointmentMessage" name="message" rows="3" placeholder="Additional information (optional)"></textarea>
            </div>

            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary rounded-pill">Submit Appointment Request</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- =======================
       ✅ EMERGENCY MODAL 
  =========================== -->
  <div class="modal fade" id="emergencyModal" tabindex="-1" aria-labelledby="emergencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content emergency-modal-content p-4" id="emergencyModalFormWrapper">
        <div class="modal-header border-0 p-0">
          <h5 class="modal-title text-danger fw-bold" id="emergencyModalLabel">🚨 Emergency Medical Assistance</h5>
          <button type="button" class="btn-close no-focus-outline" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-4">Submit your details and our care expert will call you <strong>within 2 minutes</strong>.</p>
          <form id="emergencyForm" method="POST" action="submit_emergency.php">
            <div class="mb-3">
              <label for="popupFullName" class="form-label"><i class="fas fa-user me-1"></i> Full Name</label>
              <input type="text" class="form-control" id="popupFullName" name="full_name" placeholder="Enter your full name" required />
            </div>
            <div class="mb-3">
              <label for="popupMobile" class="form-label"><i class="fas fa-mobile-alt me-1"></i> Mobile Number</label>
              <input type="tel" class="form-control" id="popupMobile" name="phone_number" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" required />
            </div>
            <div class="mb-3">
              <label for="popupLocation" class="form-label"><i class="fas fa-map-marker-alt me-1"></i> Location</label>
              <input type="text" class="form-control" id="popupLocation" name="location" placeholder="Where is the emergency happening?" required />
            </div>
            <div class="mb-3">
              <label for="popupType" class="form-label"><i class="fas fa-exclamation-triangle me-1"></i> Emergency Type</label>
              <input type="text" class="form-control" id="popupType" name="emergency_type" placeholder="e.g., Heart attack, Injury, Burn" required />
            </div>
            <div class="mb-3">
              <label for="popupMessage" class="form-label"><i class="fas fa-comment-alt me-1"></i> Message</label>
              <textarea class="form-control" id="popupMessage" name="message" rows="3" placeholder="Describe the emergency..." required></textarea>
            </div>
            <div class="mb-3">
              <label for="popupOTP" class="form-label"><i class="fas fa-shield-alt me-1"></i> OTP</label>
              <input type="text" class="form-control" id="popupOTP" maxlength="6" placeholder="Enter OTP" readonly />
            </div>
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



  <!-- =======================
       ✅ SCRIPTS: Appointment + OTP
  =========================== -->
  <script>
    let otpVerified = false;

    document.getElementById("sendOtpBtn").addEventListener("click", function() {
      const email = document.getElementById("appointmentEmail").value.trim();
      const otpSentMsg = document.getElementById("otpSentMsg");
      const otpFailedMsg = document.getElementById("otpFailedMsg");
      const otpSection = document.getElementById("otpSection");

      otpSentMsg.classList.add("d-none");
      otpFailedMsg.classList.add("d-none");

      if (!email || !email.includes("@")) {
        alert("Please enter a valid email address.");
        return;
      }

      fetch("send-otp.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            email
          }),
        })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            otpSentMsg.classList.remove("d-none");
            otpSection.classList.remove("d-none");
          } else {
            otpFailedMsg.textContent = data.message || "Failed to send OTP.";
            otpFailedMsg.classList.remove("d-none");
          }
        })
        .catch((err) => {
          console.error(err);
          otpFailedMsg.classList.remove("d-none");
        });
    });

    document.getElementById("verifyOtpInlineBtn").addEventListener("click", function() {
      const otp = document.getElementById("enteredOtp").value.trim();
      const otpErrorInline = document.getElementById("otpErrorInline");
      const otpVerifiedMsg = document.getElementById("otpVerifiedMsg");

      otpErrorInline.classList.add("d-none");
      otpVerifiedMsg.classList.add("d-none");

      if (otp.length !== 6 || isNaN(otp)) {
        otpErrorInline.textContent = "Please enter a valid 6-digit OTP.";
        otpErrorInline.classList.remove("d-none");
        return;
      }

      fetch("verify-otp.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            otp
          }),
        })
        .then((res) => res.json())
        .then((data) => {
          if (data.valid) {
            otpVerified = true;

            document.getElementById("appointmentEmail").readOnly = true;
            document.getElementById("enteredOtp").readOnly = true;
            document.getElementById("sendOtpBtn").disabled = true;
            document.getElementById("verifyOtpInlineBtn").disabled = true;

            otpVerifiedMsg.classList.remove("d-none");
          } else {
            otpErrorInline.textContent = data.message || "Invalid OTP.";
            otpErrorInline.classList.remove("d-none");
          }

        })

        .catch((err) => {
          console.error(err);
          otpErrorInline.textContent = "Error verifying OTP.";
          otpErrorInline.classList.remove("d-none");
        });
    });

    document.getElementById("bookAppointmentForm").addEventListener("submit", function(e) {
      if (!otpVerified) {
        e.preventDefault();
        alert("Please verify your email with OTP before submitting.");
        return;
      }

      const formData = new FormData(e.target);

      fetch("insert_appointment.php", {
          method: "POST",
          body: formData,
        })
        .then((res) => res.text())
        .then((result) => {
          alert(result);
          if (result.toLowerCase().includes("success")) {
            document.getElementById("bookAppointmentForm").reset();
            location.reload();
          }
        })
        .catch((err) => {
          console.error(err);
          alert("An error occurred while submitting the form.");
        });

      e.preventDefault();
    });
  </script>

  <script>
    let phoneOtpVerified = false;

    // Send OTP to phone
    document.getElementById("sendPhoneOtpBtn").addEventListener("click", function() {
      const phone = document.getElementById("appointmentPhone").value.trim();
      const phoneOtpSentMsg = document.getElementById("phoneOtpSentMsg");
      const phoneOtpFailedMsg = document.getElementById("phoneOtpFailedMsg");
      const phoneOtpSection = document.getElementById("phoneOtpSection");

      phoneOtpSentMsg.classList.add("d-none");
      phoneOtpFailedMsg.classList.add("d-none");

      const phoneRegex = /^[0-9]{10,15}$/;
      if (!phoneRegex.test(phone)) {
        alert("Please enter a valid phone number.");
        return;
      }

      fetch("send-phone-otp.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            phone
          }),
        })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            phoneOtpSentMsg.classList.remove("d-none");
            phoneOtpSection.classList.remove("d-none");
          } else {
            phoneOtpFailedMsg.textContent = data.message || "Failed to send OTP.";
            phoneOtpFailedMsg.classList.remove("d-none");
          }
        })
        .catch((err) => {
          console.error(err);
          phoneOtpFailedMsg.classList.remove("d-none");
        });
    });

    // Verify phone OTP
    document.getElementById("verifyPhoneOtpBtn").addEventListener("click", function() {
      const otp = document.getElementById("enteredPhoneOtp").value.trim();
      const phoneOtpError = document.getElementById("phoneOtpError");
      const phoneOtpVerifiedMsg = document.getElementById("phoneOtpVerifiedMsg");

      phoneOtpError.classList.add("d-none");
      phoneOtpVerifiedMsg.classList.add("d-none");

      if (otp.length !== 6 || isNaN(otp)) {
        phoneOtpError.textContent = "Please enter a valid 6-digit OTP.";
        phoneOtpError.classList.remove("d-none");
        return;
      }

      fetch("verify-phone-otp.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            otp
          }),
        })
        .then((res) => res.json())
        .then((data) => {
          if (data.valid) {
            phoneOtpVerified = true;

            document.getElementById("appointmentPhone").readOnly = true;
            document.getElementById("enteredPhoneOtp").readOnly = true;
            document.getElementById("sendPhoneOtpBtn").disabled = true;
            document.getElementById("verifyPhoneOtpBtn").disabled = true;

            phoneOtpVerifiedMsg.classList.remove("d-none");
          } else {
            phoneOtpError.textContent = data.message || "Invalid OTP.";
            phoneOtpError.classList.remove("d-none");
          }
        })
        .catch((err) => {
          console.error(err);
          phoneOtpError.textContent = "Error verifying OTP.";
          phoneOtpError.classList.remove("d-none");
        });
    });

    // Prevent form submission if OTP not verified
    document.getElementById("bookAppointmentForm").addEventListener("submit", function(e) {
      if (!otpVerified || !phoneOtpVerified) {
        e.preventDefault();
        alert("Please verify both email and phone number with OTP before submitting.");
        return;
      }
    });
  </script>


  <!-- =======================
       ✅ SCRIPTS: Emergency Form (Unchanged)
  =========================== -->
  <script>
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
  </script>


</body>

</html>