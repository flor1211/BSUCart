<!-- Verification Modal -->
<div class="modal fade" id="verifyEmailModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="verifyEmailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">

      <h2 class="text-center mb-3" id="verifyEmailModalLabel">Enter Verification Code</h2>

      <p class="text-center small ms-3 me-3 mb-0" id="verificationEmailMessage">
        We have sent a verification code to your email address. Please enter the code below to verify.
      </p>
      <p class="text-center small text-danger mt-2">
        Code expires in <span id="countdownTimer">05:00</span>
      </p>
      <form id="verificationEmailForm" method="POST" class="m-3">
        <input type="text" class="form-control mb-4" placeholder="Verification code" name="verificationcode" id="verificationcodeEmail" required>
        
        <div class="d-flex justify-content-center gap-3">
          <button type="submit" class="btn btn-danger px-4">Verify</button>
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Back</button>
        </div>
      </form>

      <p class="text-center small m-0">
        Didn't receive the code? <a href="#" id="resendEmail">Resend</a>
      </p>

      <p class="text-center small text-danger" id="verificationEmailError"></p>


    </div>
  </div>
</div>

<script>
  document.getElementById('verificationEmailForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const codeInput = document.getElementById('verificationcodeEmail');
    const code = codeInput.value.trim();
    const emailInput = document.getElementById('email');
    const errorEl = document.getElementById('verificationEmailError');
    errorEl.textContent = '';

    if (!code) {
      errorEl.textContent = 'Please enter the verification code.';
      return;
    }

    try {
      const response = await fetch('../../api/auth/forgotPass/verifyCode.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
          type: 'email',
          value: emailInput.value.trim(),
          code: code
        })
      });

      const data = await response.json();

      if (data.success) {
        // Hide modal
        const modalEl = document.getElementById('verifyEmailModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();

        Swal.fire({
            icon: 'success',
            title: 'Email Verified',
            text: 'Your email has been successfully verified!',
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            allowOutsideClick: false
        }).then(() => {
            window.location.href = 'resetPass.php';
        });

      } else {
        errorEl.textContent = data.message || 'Verification failed. Please try again.';
      }
    } catch (error) {
      errorEl.textContent = 'Error verifying code. Please try again.';
      console.error(error);
    }
  });

</script>

<script>
  let countdownInterval;
  let timeLeft = 300;

  const timerEl = document.getElementById('countdownTimer');
  const verifyBtn = document.querySelector('#verificationEmailForm button[type="submit"]');
  const errorEl = document.getElementById('verificationEmailError');
  const resendLink = document.getElementById('resendEmail');

  function disableResend() {
    resendLink.style.pointerEvents = 'none';
    resendLink.style.opacity = '0.5';
    resendLink.textContent = 'Resend (wait...)';
  }

  function enableResend() {
    resendLink.style.pointerEvents = 'auto';
    resendLink.style.opacity = '1';
    resendLink.textContent = 'Resend';
  }

  function startCountdown() {
    clearInterval(countdownInterval);
    timeLeft = 300;
    verifyBtn.disabled = false;
    errorEl.textContent = '';

    disableResend();

    countdownInterval = setInterval(() => {
      const minutes = Math.floor(timeLeft / 60);
      const seconds = timeLeft % 60;

      timerEl.textContent =
        String(minutes).padStart(2, '0') + ':' +
        String(seconds).padStart(2, '0');

      if (timeLeft <= 0) {
        clearInterval(countdownInterval);
        verifyBtn.disabled = true;
        errorEl.textContent = 'Verification code expired. Please resend the code.';
        enableResend(); // ✅ unlock when expired
      }

      timeLeft--;
    }, 1000);
  }

  // Prevent clicking resend before timer ends
  resendLink.addEventListener('click', function(e){
    if (timeLeft > 0) {
      e.preventDefault();
    }
  });

  const verifyModal = document.getElementById('verifyEmailModal');

  verifyModal.addEventListener('shown.bs.modal', startCountdown);

  verifyModal.addEventListener('hidden.bs.modal', () => {
    clearInterval(countdownInterval);
  });
</script>
