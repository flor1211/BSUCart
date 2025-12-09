<!-- Verification Modal -->
<div class="modal fade" id="verifyEmailModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="verifyEmailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">

      <h2 class="text-center mb-3" id="verifyEmailModalLabel">Enter Verification Code</h2>

      <p class="text-center small ms-3 me-3 mb-0" id="verificationEmailMessage">
        We have sent a verification code to your email address. Please enter the code below to verify.
      </p>

      <form id="verificationEmailForm" method="POST" class="m-3" action="../../api/auth/signUp/verifyEmailCode.php">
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
    const verifyBtn = document.getElementById('verifyEmailbtn');
    const errorEl = document.getElementById('verificationEmailError');
    errorEl.textContent = '';

    if (!code) {
      errorEl.textContent = 'Please enter the verification code.';
      return;
    }

    try {
      const response = await fetch('../api/auth/signUp/verifyCode.php', {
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

        // Hide verify button and make email readonly
        verifyBtn.style.display = 'none';
        emailInput.readOnly = true;

        notyf.success('Email verified successfully!');
      } else {
        errorEl.textContent = data.message || 'Verification failed. Please try again.';
      }
    } catch (error) {
      errorEl.textContent = 'Error verifying code. Please try again.';
      console.error(error);
    }
  });

</script>