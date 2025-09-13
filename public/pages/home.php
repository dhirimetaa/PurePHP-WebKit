<?php
$title = 'Welcome';
ob_start();
?>
<h1>Welcome to Your PurePHP WebKit</h1>
<p>This is the home page. Add more pages in <code>public/pages/</code> and they will be auto-routed!</p>

<div class="quick-actions">
    <h2>🚀 Quick Actions</h2>
    <div class="action-grid">
        <?php if (function_exists('is_admin') && is_admin()): ?>
        <a href="/layout-selector" class="action-card">
            <div class="action-icon">🎨</div>
            <div class="action-content">
                <h3>Choose Layout</h3>
                <p>Customize your site's appearance</p>
            </div>
        </a>
        <?php endif; ?>
        <a href="/profile" class="action-card">
            <div class="action-icon">👤</div>
            <div class="action-content">
                <h3>Profile Settings</h3>
                <p>Manage your account</p>
            </div>
        </a>
        <?php if (function_exists('is_admin') && is_admin()): ?>
        <a href="/admin" class="action-card">
            <div class="action-icon">⚙️</div>
            <div class="action-content">
                <h3>Admin Panel</h3>
                <p>System administration</p>
            </div>
        </a>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../app/templates/layout.php';
?>

<style>
.quick-actions {
    margin-top: 3rem;
    padding: 2rem;
    background: #f8fafc;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
}

.quick-actions h2 {
    margin: 0 0 2rem 0;
    color: #1e293b;
    font-size: 1.5rem;
    font-weight: 700;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.action-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: white;
    border-radius: 12px;
    text-decoration: none;
    color: inherit;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.action-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    border-color: #667eea;
}

.action-icon {
    font-size: 2rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    flex-shrink: 0;
}

.action-content h3 {
    margin: 0 0 0.5rem 0;
    color: #1e293b;
    font-size: 1.1rem;
    font-weight: 600;
}

.action-content p {
    margin: 0;
    color: #64748b;
    font-size: 0.9rem;
    line-height: 1.4;
}

@media (max-width: 768px) {
    .action-grid {
        grid-template-columns: 1fr;
    }

    .quick-actions {
        margin-top: 2rem;
        padding: 1.5rem;
    }
}
</style>
