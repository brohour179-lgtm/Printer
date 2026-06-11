<main class="auth-login-page">
    <section class="auth-login-shell" aria-labelledby="login-title">
        <div class="auth-visual-panel">
            <img src="<?php echo APP_URL; ?>/images/login-printer-visual.png" alt="Modern printer management workstation">
            <div class="auth-visual-caption">
                <span><i class="fas fa-shield-halved"></i> Secure access</span>
                <strong>Printer Management</strong>
            </div>
        </div>

        <div class="auth-form-panel">
            <div class="auth-form-heading">
                <span class="auth-icon"><img src="<?php echo APP_URL; ?>/images/printer-logo.svg" alt="" aria-hidden="true"></span>
                <div>
                    <p>Welcome Back</p>
                    <h1 id="login-title">Sign in to continue</h1>
                </div>
            </div>

            <form method="POST" action="<?php echo APP_URL; ?>/login" class="auth-login-form" id="loginForm">
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::escapeHTML($csrf_token); ?>">

                <label class="auth-field" for="email">
                    <span><i class="fas fa-envelope"></i> Email Address</span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        autocomplete="username"
                        placeholder="you@example.com"
                    >
                </label>

                <label class="auth-field" for="password">
                    <span><i class="fas fa-lock"></i> Password</span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                    >
                </label>

                <div class="auth-form-row">
                    <label class="auth-check" for="remember">
                        <input type="checkbox" id="remember" name="remember">
                        <span>Keep me signed in</span>
                    </label>
                </div>

                <?php if (!empty($captcha_required)): ?>
                    <label class="auth-field" for="login-challenge-answer">
                        <span><i class="fas fa-shield-halved"></i> Security Challenge: <?php echo Security::escapeHTML($captcha_question); ?></span>
                        <input
                            type="text"
                            id="login-challenge-answer"
                            name="login_challenge_answer"
                            required
                            inputmode="numeric"
                            autocomplete="off"
                            placeholder="Answer"
                        >
                    </label>
                <?php endif; ?>

                <button type="submit" class="auth-submit">
                    <i class="fas fa-right-to-bracket"></i>
                    <span>Sign In</span>
                </button>
            </form>
        </div>
    </section>
</main>
