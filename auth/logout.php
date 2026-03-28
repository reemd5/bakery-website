<!-- LOGOUT MODAL -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="false">
    <div class="container modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content" style="box-shadow: 1px 1px 2px lightgrey;">
            <div class="modal-header">
                <h4 class="modal-title fw-bold" id="title">Log Out</h4>
                <button type="button" class="btn-close" id="login-close-btn" onclick="closeLogOut()"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row d-flex align-items-center">

                       <form action="auth/logout-action.php" method="POST" id="logoutForm">
                            <div class="col text-center">

                                <div class="row">
                                    <h4>Are you sure you want to log out?</h4>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <button type="submit" class="btn" onclick="closeLogOut()" style="background-color: var(--red); color: white; width: 100px; height: 40px;">YES</button>
                                    </div>

                                    <div class="col">
                                        <button type="button" class="btn" onclick="closeLogOut()" style="background-color: transparent; border-color: var(--red); padding: 5px; border-radius: 5px; width: 100px; height: 40px;">NO</button>
                                    </div>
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