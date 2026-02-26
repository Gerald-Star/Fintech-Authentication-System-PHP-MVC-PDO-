<!-- LOGIN MODAL -->
<div class="modal fade" id="loginModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">

      <h4 class="text-center mb-3">Login</h4>

      <form method="POST" action="/routes/web.php?action=login">
        <input type="email" class="form-control mb-3" name="email" placeholder="Email" required>
        <input type="password" class="form-control mb-3" name="password" placeholder="Password" required>
        <button class="btn btn-primary w-100">Login</button>
      </form>

      <hr>

      <a href="/auth/google" class="btn btn-outline-danger w-100 mb-2">
        Continue with Google <i class="fab fa-google"></i>
      </a>

      <a href="/auth/facebook" class="btn btn-outline-primary w-100">
        Continue with Facebook <i class="fab fa-facebook"></i>
      </a>

    </div>
  </div>
</div>


<!-- REGISTER MODAL -->
<div class="modal fade" id="registerModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">

      <h4 class="text-center mb-3">Register</h4>

      <form method="POST" action="/routes/web.php?action=register">
        <input type="text" class=" form-control mb-2" name="fName" placeholder="First Name" required>
        <input type="text" class="form-control mb-2" name="lName" placeholder="Last Name" required>
        <input type="email" class="form-control mb-2" name="email" placeholder="Email Address">
        <input type="password" class="form-control mb-3" name="password" id="password" placeholder="Password" required>
        <input type="password" class="form-control mb-3" name="confirm_password" id="confirm_password"
          placeholder="Confirm Password" required>
        <button class="btn btn-success w-100">Create account</button>
      </form>

      <hr>
      <a href="/auth/google" class="btn btn-outline-danger w-100 mb-2">
        Continue with Google <i class="fab fa-google"></i>
      </a>

      <a href="/auth/facebook" class="btn btn-outline-primary w-100">
        Continue with Facebook <i class="fab fa-facebook"></i>
      </a>

    </div>
  </div>
</div>