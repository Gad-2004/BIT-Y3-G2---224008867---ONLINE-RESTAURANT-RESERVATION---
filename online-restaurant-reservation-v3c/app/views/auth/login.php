<?php
include dirname(__DIR__, 3) . '/includes/header.php';
?>
<main class="container auth-page">
        <section class="auth-panel" aria-labelledby="login-title">
            <p class="eyebrow">Welcome to FoodReserve</p>
            <h1 id="login-title">Sign in to continue</h1>
            <p class="lede">Log in to manage your restaurant reservations.</p>

            <form id="login-form" class="auth-form" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-group">
                    <label for="login-email">Email Address</label>
                    <input type="email" id="login-email" name="email" value="<?= htmlspecialchars($loginEmail, ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter your email" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                </div>
                <button type="submit" name="login_submit" value="1" class="button auth-submit">Log In</button>
                <p id="login-message" class="form-message<?= $loginError !== '' ? ' error' : '' ?>" aria-live="polite"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?></p>
            </form>

            <p class="create-account-prompt">New to FoodReserve?
                <button type="button" class="text-button" id="create-account-button">Create an account</button>
            </p>
            <?php if ($registrationMessage !== '' && $registrationMessageType === 'success'): ?>
                <p class="form-message success" aria-live="polite"><?= htmlspecialchars((string) $registrationMessage, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </section>
    </main>

    <div class="auth-modal" id="registration-modal" hidden>
        <section class="auth-dialog" role="dialog" aria-modal="true" aria-labelledby="register-title">
            <button type="button" class="modal-close" data-close aria-label="Close registration">&times;</button>
            <p class="eyebrow">Join FoodReserve</p>
            <h2 id="register-title">Create your account</h2>
            <p class="section-description">Register to use FoodReserve reservation services.</p>

            <form id="register-form" class="auth-form" method="post" action="<?= htmlspecialchars($paths['base'] . 'process-registration.php', ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-group">
                    <label for="register-username">Username</label>
                    <input type="text" id="register-username" name="username" placeholder="Choose a username" autocomplete="username" maxlength="80" required>
                </div>
                <div class="form-group">
                    <label for="register-email">Email Address</label>
                    <input type="email" id="register-email" name="email" placeholder="Enter your email" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="register-password">Password</label>
                    <input type="password" id="register-password" name="password" placeholder="Create a password (at least 8 characters)" minlength="8" autocomplete="new-password" required>
                </div>
                <div class="form-group">
                    <label for="register-confirm-password">Confirm Password</label>
                    <input type="password" id="register-confirm-password" name="confirm_password" placeholder="Enter your password again" minlength="8" autocomplete="new-password" required>
                </div>
                <button type="submit" class="button auth-submit">Register</button>
                <p id="form-message" class="form-message<?= $registrationMessage !== '' ? ' ' . htmlspecialchars($registrationMessageType, ENT_QUOTES, 'UTF-8') : '' ?>" aria-live="polite"><?= htmlspecialchars((string) $registrationMessage, ENT_QUOTES, 'UTF-8') ?></p>
            </form>
        </section>
    </div>
<?php include dirname(__DIR__, 3) . '/includes/footer.php'; ?>
<script type="module" src="<?= htmlspecialchars($paths['js'], ENT_QUOTES, 'UTF-8') ?>modal.js"></script>
<?php if ($registrationModalOpen): ?>
<script type="module">
    import { openModal } from <?= json_encode($paths['js'] . 'modal.js', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const modal = document.querySelector('#registration-modal');
    if (modal) openModal(modal);
</script>
<?php endif; ?>
</body>
</html>










