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

    <div class="layout-centered">
        <header class="header">
            <nav class="nav-main">
                <div class="nav-brand">
                    <a href="/">My App</a>
                </div>
                <ul class="nav-menu">
                    <li><a href="/">Home</a></li>
                    <li><a href="/login">Login</a></li>
                    <li><a href="/register">Register</a></li>
                    <li><a href="/profile">Profile</a></li>
                </ul>
            </nav>
        </header>

        <main id="main-content" class="main-content" tabindex="-1">
            <div class="content-wrapper">
                <?php include __DIR__ . '/partials/flash.php'; ?>
                <?php echo $content; ?>
            </div>
        </main>

        <footer class="footer">
            <p>&copy; 2025 My App - Centered Layout</p>
        </footer>
    </div>

    <style>
    .layout-centered {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        padding: 1rem 0;
    }

    .nav-main {
        max-width: 800px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 2rem;
    }

    .nav-brand a {
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
        text-decoration: none;
    }

    .nav-menu {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 2rem;
    }

    .nav-menu a {
        color: #666;
        text-decoration: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        transition: all 0.3s ease;
    }

    .nav-menu a:hover {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }

    .main-content {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .content-wrapper {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        padding: 3rem;
        max-width: 800px;
        width: 100%;
        margin: 2rem 0;
    }

    .footer {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        text-align: center;
        padding: 1.5rem;
        color: #666;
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

    /* Flash message styling for centered layout */
    .flash {
        background: #e8f5e8;
        color: #2e7d32;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        border-left: 4px solid #4caf50;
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
            padding: 0 1rem;
        }

        .nav-menu {
            gap: 1rem;
        }

        .content-wrapper {
            padding: 2rem;
            margin: 1rem;
        }

        .main-content {
            padding: 1rem;
        }
    }
    </style>
</body>
</html>