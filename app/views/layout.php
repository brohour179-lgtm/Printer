<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        $pageTitle = $title ?? APP_NAME;
        $fullTitle = $pageTitle === APP_NAME ? APP_NAME : $pageTitle . ' | ' . APP_NAME;
        $metaDescription = $description ?? 'Printer management dashboard for monitoring branches, printer status, and activity.';
        $logoUrl = APP_URL . '/images/printer-logo.svg';
        $canonicalUrl = APP_URL . Security::currentInternalPath();
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => APP_NAME,
            'applicationCategory' => 'BusinessApplication',
            'url' => APP_URL,
            'logo' => $logoUrl,
            'description' => $metaDescription,
        ];
    ?>
    <meta name="csrf-token" content="<?php echo Security::escapeHTML(Security::generateCSRFToken()); ?>">
    <meta name="description" content="<?php echo Security::escapeHTML($metaDescription); ?>">
    <meta name="theme-color" content="#0067b1">
    <link rel="canonical" href="<?php echo Security::escapeHTML($canonicalUrl); ?>">
    <link rel="icon" type="image/svg+xml" href="<?php echo $logoUrl; ?>">
    <link rel="shortcut icon" type="image/svg+xml" href="<?php echo $logoUrl; ?>">
    <link rel="apple-touch-icon" href="<?php echo $logoUrl; ?>">
    <link rel="manifest" href="<?php echo APP_URL; ?>/site.webmanifest">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo Security::escapeHTML(APP_NAME); ?>">
    <meta property="og:title" content="<?php echo Security::escapeHTML($fullTitle); ?>">
    <meta property="og:description" content="<?php echo Security::escapeHTML($metaDescription); ?>">
    <meta property="og:url" content="<?php echo Security::escapeHTML($canonicalUrl); ?>">
    <meta property="og:image" content="<?php echo $logoUrl; ?>">
    <meta property="og:image:type" content="image/svg+xml">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?php echo Security::escapeHTML($fullTitle); ?>">
    <meta name="twitter:description" content="<?php echo Security::escapeHTML($metaDescription); ?>">
    <meta name="twitter:image" content="<?php echo $logoUrl; ?>">
    <script type="application/ld+json"><?php echo json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <title><?php echo Security::escapeHTML($fullTitle); ?></title>
    <?php
        $appUtilitiesVersion = @filemtime(__DIR__ . '/../../public/css/app-utilities.css') ?: time();
        $styleVersion = @filemtime(__DIR__ . '/../../public/css/style.css') ?: time();
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800;900&display=swap">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/icon/icons.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/css/app-utilities.css?v=<?php echo $appUtilitiesVersion; ?>">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/css/style.css?v=<?php echo $styleVersion; ?>">
</head>
<body class="<?php echo Security::isLoggedIn() ? 'has-sidebar' : ''; ?>">
    <?php include __DIR__ . '/components/navbar.php'; ?>
    <?php if (Security::isLoggedIn()): ?>
        <?php $topUser = $_SESSION['user_data'] ?? []; ?>
        <header class="app-topbar">
            <div class="topbar-account">
                <button type="button" class="topbar-user-button" data-account-menu-toggle aria-expanded="false" aria-label="Open account menu">
                <span class="topbar-avatar" aria-hidden="true">
                    <i class="fas fa-user"></i>
                </span>
                <span class="topbar-user-text">
                    <strong><?php echo Security::escapeHTML($topUser['name'] ?? 'User'); ?></strong>
                    <small><?php echo Security::escapeHTML($topUser['role'] ?? 'User'); ?></small>
                </span>
                <i class="fas fa-chevron-down topbar-caret" aria-hidden="true"></i>
                </button>
                <nav class="topbar-menu" data-account-menu aria-label="Account actions">
                    <a href="<?php echo APP_URL; ?>/profile" data-profile-popup-open>
                        <i class="fas fa-user-gear"></i>
                        <span>Profile</span>
                    </a>
                    <form method="POST" action="<?php echo APP_URL; ?>/logout">
                        <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::escapeHTML(Security::generateCSRFToken()); ?>">
                        <button type="submit" class="logout">
                            <i class="fas fa-right-from-bracket"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </nav>
            </div>
        </header>
        <div class="modal-backdrop profile-popup" id="profile-popup" aria-hidden="true">
            <div class="modal-panel profile-popup-panel" role="dialog" aria-modal="true" aria-labelledby="profile-popup-title">
                <div class="modal-header">
                    <div>
                        <h2 id="profile-popup-title">Profile</h2>
                        <p>Account information and quick actions.</p>
                    </div>
                    <button type="button" class="modal-close" data-profile-popup-close aria-label="Close profile popup">
                        <i class="fas fa-xmark"></i>
                    </button>
                </div>
                <div class="profile-popup-body">
                    <div class="profile-popup-hero">
                        <div class="profile-popup-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h3><?php echo Security::escapeHTML($topUser['name'] ?? 'User'); ?></h3>
                            <p><?php echo Security::escapeHTML($topUser['email'] ?? ''); ?></p>
                            <span><?php echo Security::escapeHTML($topUser['role'] ?? 'User'); ?></span>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo APP_URL; ?>/profile/update" class="profile-popup-form">
                        <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                        <input type="hidden" name="return_url" value="<?php echo Security::escapeHTML($_SERVER['REQUEST_URI'] ?? '/dashboard'); ?>">

                        <label>
                            <span><i class="fas fa-user"></i> Full Name</span>
                            <input type="text" name="name" value="<?php echo Security::escapeHTML($topUser['name'] ?? ''); ?>" required>
                        </label>

                        <label>
                            <span><i class="fas fa-envelope"></i> Email Address</span>
                            <input type="email" name="email" value="<?php echo Security::escapeHTML($topUser['email'] ?? ''); ?>" required>
                        </label>

                        <div class="profile-popup-note">
                            <i class="fas fa-lock"></i>
                            <span>Your password is securely encrypted. Password settings can be added next.</span>
                        </div>

                        <div class="profile-popup-actions">
                            <button type="submit" class="clean-button">
                                <i class="fas fa-save"></i>
                                <span>Save Changes</span>
                            </button>
                            <button type="submit" form="profile-logout-form" class="secondary-button danger-button">
                                <i class="fas fa-right-from-bracket"></i>
                                <span>Logout</span>
                            </button>
                        </div>
                    </form>
                    <form method="POST" action="<?php echo APP_URL; ?>/logout" id="profile-logout-form">
                        <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::escapeHTML(Security::generateCSRFToken()); ?>">
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['success']) || !empty($_SESSION['errors'])): ?>
        <div class="flash-container">
            <?php if (!empty($_SESSION['success'])): ?>
            <div class="flash-message flash-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Success</strong>
                    <p><?php echo Security::escapeHTML($_SESSION['success']); ?></p>
                </div>
                <?php unset($_SESSION['success']); ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['errors'])): ?>
            <div class="flash-message flash-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Please Check</strong>
                    <ul>
                        <?php foreach ($_SESSION['errors'] as $error): ?>
                            <li><?php echo Security::escapeHTML($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php unset($_SESSION['errors']); ?>
            </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php echo $content ?? ''; ?>
    
    <script>
        window.APP_URL = <?php echo json_encode(APP_URL); ?>;
        window.CSRF_TOKEN = <?php echo json_encode(Security::generateCSRFToken()); ?>;
    </script>
    <script src="<?php echo APP_URL; ?>/js/main.js"></script>
</body>
</html>
