<?php if(get_frontend_settings('recaptcha_status')): ?>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>

<section class="login-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="login-card">
                    <div class="login-header text-center mb-4">
                        <h2 class="login-title"><?php echo site_phrase('welcome_back'); ?></h2>
                        <p class="login-subtitle"><?php echo site_phrase('login_to_continue_learning'); ?></p>
                    </div>

                    <div class="login-form-container">
                        <form action="<?php echo site_url('login/validate_login/user'); ?>" method="post" id="login">
                            <div class="form-group mb-4">
                                <label for="login-email" class="form-label"><?php echo site_phrase('email'); ?></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="email" id="login-email" placeholder="<?php echo site_phrase('enter_your_email'); ?>" required>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="login-password" class="form-label"><?php echo site_phrase('password'); ?></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" name="password" id="login-password" placeholder="<?php echo site_phrase('enter_your_password'); ?>" required>
                                    <span class="input-group-text toggle-password" style="cursor: pointer;">
                                        <i class="fas fa-eye-slash" id="togglePassword"></i>
                                    </span>
                                </div>
                            </div>

                            <?php if(get_frontend_settings('recaptcha_status')): ?>
                                <div class="form-group mb-4">
                                    <div class="g-recaptcha" data-sitekey="<?php echo get_frontend_settings('recaptcha_sitekey'); ?>"></div>
                                </div>
                            <?php endif; ?>

                            <div class="form-group mb-4">
                                <button type="submit" class="btn btn-primary w-100 py-3">
                                    <?php echo site_phrase('login'); ?>
                                </button>
                            </div>

                            <!-- <div class="text-center">
                                <a href="javascript:void(0)" onclick="toggoleForm('forgot_password')" class="forgot-password-link">
                                    <?php echo site_phrase('forgot_password'); ?>?
                                </a>
                            </div> -->
                        </form>

                        <!-- <div class="login-divider my-4">
                            <span><?php echo site_phrase('or'); ?></span>
                        </div> -->

                        <!-- <div class="text-center">
                            <p class="mb-0"><?php echo site_phrase('dont_have_an_account'); ?>?</p>
                            <a href="javascript:void(0)" onclick="toggoleForm('registration')" class="register-link">
                                <?php echo site_phrase('create_account'); ?>
                            </a>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.login-section {
    padding: 80px 0;
    background: #f8f9fa;
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.login-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    padding: 40px;
}

.login-title {
    font-size: 28px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
}

.login-subtitle {
    color: #6c757d;
    font-size: 16px;
}

.form-label {
    font-weight: 500;
    color: #2c3e50;
    margin-bottom: 8px;
}

.input-group-text {
    background-color: #f8f9fa;
    border-right: none;
}

.form-control {
    border-left: none;
    padding: 12px;
}

.form-control:focus {
    box-shadow: none;
    border-color: #ced4da;
}

.btn-primary {
    background-color: #4e73df;
    border: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #2e59d9;
    transform: translateY(-1px);
}

.forgot-password-link {
    color: #4e73df;
    text-decoration: none;
    font-weight: 500;
}

.forgot-password-link:hover {
    color: #2e59d9;
    text-decoration: underline;
}

.login-divider {
    position: relative;
    text-align: center;
}

.login-divider:before {
    content: "";
    position: absolute;
    left: 0;
    top: 50%;
    width: 100%;
    height: 1px;
    background: #e9ecef;
    z-index: 1;
}

.login-divider span {
    position: relative;
    z-index: 2;
    background: #ffffff;
    padding: 0 15px;
    color: #6c757d;
}

.register-link {
    color: #4e73df;
    font-weight: 500;
    text-decoration: none;
}

.register-link:hover {
    color: #2e59d9;
    text-decoration: underline;
}

.toggle-password {
    cursor: pointer;
    color: #6c757d;
}

.toggle-password:hover {
    color: #4e73df;
}
</style>

<script type="text/javascript">
function toggoleForm(form_type) {
    if (form_type === 'login') {
        $('.login-form').show();
        $('.forgot-password-form').hide();
        $('.register-form').hide();
    } else if (form_type === 'registration') {
        $('.login-form').hide();
        $('.forgot-password-form').hide();
        $('.register-form').show();
    } else if (form_type === 'forgot_password') {
        $('.login-form').hide();
        $('.forgot-password-form').show();
        $('.register-form').hide();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('login-password');

    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        if (type === 'text') {
            this.classList.remove('fa-eye-slash');
            this.classList.add('fa-eye');
        } else {
            this.classList.remove('fa-eye');
            this.classList.add('fa-eye-slash');
        }
    });
});
</script>


