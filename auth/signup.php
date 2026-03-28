<!--SIGNUP MODAL -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-hidden="false">
    <div class="container modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content" style="box-shadow: 1px 1px 2px lightgrey;">

            <div class="modal-header">
                <h4 class="modal-title fw-bold" id="title">Sign Up</h4>
                <button type="button" class="btn-close" id="signup-close-btn" onclick="closeSignUp()"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="container">
                    <div class="row d-flex align-items-center">
                     <form method="post" action="" id="signupForm">
                        <div class="col">

                            <div class="row">
                                <label for="signup-fullName">Full Name: </label>
                                <input type="text" id="signup-fullName" name="signup-fullName">
                            </div>

                            <div class="row">
                                <label for="signup-phone">Phone Number: </label>
                                <input type="tel" id="signup-phone" name="signup-phone" placeholder="ex: 03123456">
                            </div>

                            <div class="row">
                                <label for="signup-password">Password: </label>
                                <input type="password" name="signup-password" id="signup-password">
                            </div>

                            <div class="row">
                                <p class="mb-0">Already have an account?<button type="button" class="btn"
                                        style="background-color: transparent; color: var(--red);"
                                        onclick="openLogIn()">Log In.</button></p>
                                <button type="submit" class="btn" id="register-btn"
                                    style="background-color: var(--red); color: white; width: 100px; height: 40px;"
                                    >Sign Up</button>
                            </div>

                        </div>

                        </form>
                    </div>
                   
                </div>
            </div>
        </div>
    </div>
</div>
</div>

