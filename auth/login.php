<!-- LOGIN MODAL -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="false">
    <div class="container modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content" style="box-shadow: 1px 1px 2px lightgrey;">
            <div class="modal-header">
                <h4 class="modal-title fw-bold" id="title">Log In</h4>
                <button type="button" class="btn-close" id="login-close-btn" onclick="closeLogIn()"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row d-flex align-items-center">

                        <form action="" method="POST" id="loginForm">
                            <div class="col">

                                <div class="row">
                                    <label for="login-phone">Phone Number: </label>
                                    <input type="tel" id="login-phone" name="login-phone" placeholder="ex: 03123456">
                                </div>

                                <div class="row">
                                    <label for="login-password">Password: </label>
                                    <input type="password" id="login-password" name="login-password">
                                </div>

                                <div class="row">
                                    <p class="mb-0">Don't have an account?<button type="button" class="btn"
                                            style="background-color: transparent; color: var(--red);"
                                            onclick="openSignUp()">Sign Up.</button></p>
                                    <button type="submit" class="btn" id="login-btn"
                                        style="background-color: var(--red); color: white; width: 100px; height: 40px;"
                                        >Log In</button>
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