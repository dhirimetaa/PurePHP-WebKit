<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($title ?? 'My App'); ?></title>
    <link rel="stylesheet" href="/assets/all.min.css?v=<?= time() ?>">
    <script src="/assets/all.min.js?v=<?= time() ?>" defer></script>
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <div class="layout-fullwidth">
        <header class="header">
            <nav class="nav-main">
                <div class="nav-brand">
                    <a href="/">My App</a>
                </div>
                <div class="nav-actions">
                    <a href="/login" class="btn-secondary">Login</a>
                    <a href="/register" class="btn-primary">Get Started</a>
                </div>
            </nav>
        </header>

        <main id="main-content" class="main-content" tabindex="-1">
            <?php include __DIR__ . '/partials/flash.php'; ?>
            <?php echo $content; ?>
        </main>

        <footer class="footer">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>My App</h4>
                    <p>Build something amazing with our PurePHP WebKit.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/login">Login</a></li>
                        <li><a href="/register">Register</a></li>
                        <li><a href="/profile">Profile</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="/admin">Admin Panel</a></li>
                        <li><a href="/api/docs">API Docs</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 My App - Full Width Layout</p>
            </div>
        </footer>
    </div>

    <style>
    .layout-fullwidth {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1rem 0;
        position: relative;
        overflow: hidden;
    }

    .header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><pattern id="grain" width="100" height="20" patternUnits="userSpaceOnUse"><circle cx="25" cy="10" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="20" fill="url(%23grain)"/></svg>');
        opacity: 0.1;
    }

    .nav-main {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 2rem;
    }

    .nav-brand a {
        font-size: 1.8rem;
        font-weight: bold;
        color: white;
        text-decoration: none;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .nav-actions {
        display: flex;
        gap: 1rem;
    }

    .btn-primary, .btn-secondary {
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .btn-primary {
        background: white;
        color: #667eea;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .main-content {
        flex: 1;
        width: 100%;
    }

    .footer {
        background: #2c3e50;
        color: white;
        margin-top: 4rem;
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 3rem 2rem 1rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .footer-section h4 {
        color: #ecf0f1;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }

    .footer-section p {
        color: #bdc3c7;
        line-height: 1.6;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
    }

    .footer-section li {
        margin-bottom: 0.5rem;
    }

    .footer-section a {
        color: #bdc3c7;
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-section a:hover {
        color: #ecf0f1;
    }

    .footer-bottom {
        border-top: 1px solid #34495e;
        text-align: center;
        padding: 1.5rem;
        color: #95a5a6;
    }

    .skip-link {
        position: absolute;
        top: -40px;
        left: 6px;
        background: #000;
        color: #fff;
        padding: 8px;
        text-decoration: none;
        z-index: 100;
        border-radius: 4px;
    }

    .skip-link:focus {
        top: 6px;
    }

    /* Flash message styling for full-width layout */
    .flash {
        background: #e8f5e8;
        color: #2e7d32;
        padding: 1rem 2rem;
        border-left: 4px solid #4caf50;
        margin-bottom: 2rem;
    }

    .flash.error {
        background: #ffebee;
        color: #c62828;
        border-left-color: #f44336;
    }

    @media (max-width: 768px) {
        .nav-main {
            flex-direction: column;
            gap: 1rem;
        }

        .nav-actions {
            width: 100%;
            justify-content: center;
        }

        .footer-content {
            grid-template-columns: 1fr;
            text-align: center;
        }
    }
    </style>
</body>
</html>