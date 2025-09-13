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

    <div class="layout-sidebar">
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

        <div class="layout-container">
            <aside class="sidebar">
                <nav class="nav-sidebar">
                    <h3>Navigation</h3>
                    <ul>
                        <li><a href="/">Dashboard</a></li>
                        <li><a href="/profile">My Profile</a></li>
                        <li><a href="/admin">Admin Panel</a></li>
                        <li><a href="/logout">Logout</a></li>
                    </ul>
                </nav>

                <div class="sidebar-content">
                    <h4>Quick Actions</h4>
                    <p>Additional sidebar content can go here.</p>
                </div>
            </aside>

            <main id="main-content" class="main-content" tabindex="-1">
                <?php include __DIR__ . '/partials/flash.php'; ?>
                <?php echo $content; ?>
            </main>
        </div>

        <footer class="footer">
            <p>&copy; 2025 My App - Sidebar Layout</p>
        </footer>
    </div>

    <style>
    .layout-sidebar {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .header {
        background: #2c3e50;
        color: white;
        padding: 1rem;
    }

    .nav-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }

    .nav-menu {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 1rem;
    }

    .nav-menu a {
        color: white;
        text-decoration: none;
        padding: 0.5rem;
        border-radius: 4px;
        transition: background 0.3s;
    }

    .nav-menu a:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .layout-container {
        display: flex;
        flex: 1;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
    }

    .sidebar {
        width: 250px;
        background: #f8f9fa;
        padding: 1rem;
        border-right: 1px solid #dee2e6;
    }

    .nav-sidebar h3 {
        margin-top: 0;
        color: #495057;
    }

    .nav-sidebar ul {
        list-style: none;
        padding: 0;
    }

    .nav-sidebar li {
        margin-bottom: 0.5rem;
    }

    .nav-sidebar a {
        color: #007bff;
        text-decoration: none;
        padding: 0.5rem;
        display: block;
        border-radius: 4px;
        transition: background 0.3s;
    }

    .nav-sidebar a:hover {
        background: #e9ecef;
    }

    .main-content {
        flex: 1;
        padding: 2rem;
        background: white;
    }

    .footer {
        background: #2c3e50;
        color: white;
        text-align: center;
        padding: 1rem;
        margin-top: auto;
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
    }

    .skip-link:focus {
        top: 6px;
    }

    @media (max-width: 768px) {
        .layout-container {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            order: 2;
        }

        .main-content {
            order: 1;
        }

        .nav-menu {
            display: none;
        }
    }
    </style>
</body>
</html>