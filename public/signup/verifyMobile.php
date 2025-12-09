<!-- Verification Modal -->
<div class="modal fade" id="verifyMobileModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="verifyMobileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">

      <h2 class="text-center mb-3" id="verifyMobileModalLabel">Enter Verification Code</h2>

      <p class="text-center small ms-3 me-3 mb-0" id="verificationMobileMessage">
        We have sent a verification code to your mobile number. Please enter the code below to verify.
      </p>

      <form id="verificationMobileForm" method="POST" class="m-3">
        <input type="text" class="form-control mb-4" placeholder="Verification code" name="verificationcode" id="verificationcodeMobile" required>
        
        <div class="d-flex justify-content-center gap-3">
          <button type="submit" class="btn btn-danger px-4">Verify</button>
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Back</button>
        </div>
      </form>


      <p class="text-center small m-0">
        Didn't receive the code? <a href="#" id="resendMobile">Resend</a>
      </p>

      <p class="text-center small text-danger" id="verificationMobileError"></p>


    </div>
  </div>
</div>
<script>
  document.getElementById('verificationMobileForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const codeInput = document.getElementById('verificationcodeMobile');
    const code = codeInput.value.trim();
    const mobileInput = document.getElementById('mobilenum');
    const verifyBtn = document.getElementById('verifyMobilebtn');
    const errorEl = document.getElementById('verificationMobileError');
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
          type: 'mobile',
          value: mobileInput.value.trim(),
          code: code
        })
      });

      const data = await response.json();

      if (data.success) {
        // Hide modal
        const modalEl = document.getElementById('verifyMobileModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();

        // Hide verify button and make email readonly
        verifyBtn.style.display = 'none';
        mobileInput.readOnly = true;

        notyfAlert("success", 'Mobile number verified successfully!');
      } else {
        errorEl.textContent = data.message || 'Verification failed. Please try again.';
      }
    } catch (error) {
        errorEl.textContent = 'Error verifying code. Please try again.';
        console.error(error);
    }
  });

</script>