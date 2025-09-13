<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

App\System\init_session();
App\System\bootstrap_system();
require_login();
require_admin();

$title = 'Choose Your Layout';
ob_start();
?>

<div class="layout-hero">
    <h1>🎨 Choose Your Layout</h1>
    <p>Select a layout template that best fits your application's needs. You can change this anytime.</p>
</div>

<div class="layout-stats">
    <div class="stat-item">
        <span class="stat-number">4</span>
        <span class="stat-label">Layout Options</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">∞</span>
        <span class="stat-label">Customizable</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">📱</span>
        <span class="stat-label">Responsive</span>
    </div>
</div>

<div class="layout-grid">
    <?php
    $layouts = App\System\LayoutManager::getAvailableLayouts();
    $current_layout = App\System\LayoutManager::getCurrentLayout();

    $layout_icons = [
        'default' => '📄',
        'sidebar' => '📱',
        'centered' => '🎯',
        'fullwidth' => '🌅'
    ];

    $layout_features = [
        'default' => ['Clean Design', 'Fast Loading', 'SEO Optimized'],
        'sidebar' => ['Navigation Menu', 'Content Focused', 'Professional'],
        'centered' => ['Minimalist', 'Reader Friendly', 'Modern'],
        'fullwidth' => ['Immersive', 'Media Rich', 'Bold']
    ];

    foreach ($layouts as $key => $layout):
        $is_active = $key === $current_layout;
    ?>
    <div class="layout-card <?php echo $is_active ? 'active' : ''; ?>" data-layout="<?php echo $key; ?>">
        <div class="layout-header">
            <div class="layout-icon"><?php echo $layout_icons[$key] ?? '📄'; ?></div>
            <?php if ($is_active): ?>
                <div class="current-indicator">
                    <span class="pulse-dot"></span>
                    <span class="current-text">Active</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="layout-preview">
            <div class="preview-<?php echo $key; ?>">
                <?php if ($key === 'sidebar'): ?>
                    <div class="preview-header">
                        <div class="header-dots">
                            <span></span><span></span><span></span>
                        </div>
                        <span class="header-title">Navigation</span>
                    </div>
                    <div class="preview-content">
                        <div class="preview-sidebar">
                            <div class="sidebar-menu">
                                <div class="menu-item active"></div>
                                <div class="menu-item"></div>
                                <div class="menu-item"></div>
                            </div>
                        </div>
                        <div class="preview-main">
                            <div class="content-placeholder">
                                <div class="placeholder-line"></div>
                                <div class="placeholder-line short"></div>
                                <div class="placeholder-block"></div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($key === 'centered'): ?>
                    <div class="preview-header">
                        <div class="header-dots">
                            <span></span><span></span><span></span>
                        </div>
                        <span class="header-title">Header</span>
                    </div>
                    <div class="preview-centered">
                        <div class="centered-content">
                            <div class="content-placeholder">
                                <div class="placeholder-line"></div>
                                <div class="placeholder-line short"></div>
                                <div class="placeholder-block"></div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($key === 'fullwidth'): ?>
                    <div class="preview-header">
                        <div class="header-dots">
                            <span></span><span></span><span></span>
                        </div>
                        <span class="header-title">Full Width</span>
                    </div>
                    <div class="preview-fullwidth">
                        <div class="content-placeholder">
                            <div class="placeholder-line"></div>
                            <div class="placeholder-line short"></div>
                            <div class="placeholder-block"></div>
                        </div>
                    </div>
                    <div class="preview-footer">
                        <span>Footer</span>
                    </div>
                <?php else: ?>
                    <div class="preview-header">
                        <div class="header-dots">
                            <span></span><span></span><span></span>
                        </div>
                        <span class="header-title">Header</span>
                    </div>
                    <div class="preview-main">
                        <div class="content-placeholder">
                            <div class="placeholder-line"></div>
                            <div class="placeholder-line short"></div>
                            <div class="placeholder-block"></div>
                        </div>
                    </div>
                    <div class="preview-footer">
                        <span>Footer</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="layout-info">
            <h3><?php echo htmlspecialchars($layout['name']); ?></h3>
            <p><?php echo htmlspecialchars($layout['description']); ?></p>

            <div class="layout-features">
                <?php foreach ($layout_features[$key] ?? [] as $feature): ?>
                    <span class="feature-tag"><?php echo htmlspecialchars($feature); ?></span>
                <?php endforeach; ?>
            </div>

            <div class="layout-actions">
                <?php if ($is_active): ?>
                    <div class="active-status">
                        <span class="checkmark">✓</span>
                        <span>Currently Active</span>
                    </div>
                <?php else: ?>
                    <form method="post" class="layout-form">
                        <input type="hidden" name="layout" value="<?php echo $key; ?>">
                        <button type="submit" class="btn-primary">
                            <span class="btn-icon">🎨</span>
                            <span>Select Layout</span>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="layout-tips">
    <h3>💡 Pro Tips</h3>
    <ul>
        <li><strong>Default:</strong> Perfect for blogs and content-heavy sites</li>
        <li><strong>Sidebar:</strong> Great for apps with complex navigation</li>
        <li><strong>Centered:</strong> Ideal for focused reading experiences</li>
        <li><strong>Full-width:</strong> Best for portfolios and media-rich content</li>
    </ul>
</div>

<?php
$content = ob_get_clean();

// Handle layout selection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['layout'])) {
    try {
        App\System\LayoutManager::setLayout($_POST['layout']);
        set_flash('Layout updated successfully!');
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    } catch (Exception $e) {
        set_flash('Error updating layout: ' . $e->getMessage());
    }
}

include __DIR__ . '/../../app/templates/layout.php';
?>

<style>
/* Hero Section */
.layout-hero {
    text-align: center;
    margin-bottom: 3rem;
    padding: 2rem 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(102, 126, 234, 0.2);
}

.layout-hero h1 {
    margin: 0 0 1rem 0;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.layout-hero p {
    margin: 0;
    font-size: 1.2rem;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

/* Stats Section */
.layout-stats {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-bottom: 3rem;
}

.stat-item {
    text-align: center;
    padding: 1.5rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    border: 1px solid #e0e6ed;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: #667eea;
    margin-bottom: 0.5rem;
}

.stat-label {
    color: #64748b;
    font-weight: 500;
}

/* Layout Grid */
.layout-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 2rem;
    margin: 3rem 0;
}

/* Layout Cards */
.layout-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 2px solid #e0e6ed;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.layout-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    border-color: #667eea;
}

.layout-card.active {
    border-color: #10b981;
    box-shadow: 0 8px 32px rgba(16, 185, 129, 0.2);
}

.layout-card.active::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #10b981, #34d399);
}

/* Layout Header */
.layout-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 1.5rem 0 1.5rem;
}

.layout-icon {
    font-size: 2rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.current-indicator {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: #10b981;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
}

.pulse-dot {
    width: 8px;
    height: 8px;
    background: #fff;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Layout Preview */
.layout-preview {
    height: 220px;
    background: #f8fafc;
    position: relative;
    border-bottom: 1px solid #e2e8f0;
}

/* Preview Components */
.preview-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    height: 35px;
    display: flex;
    align-items: center;
    padding: 0 12px;
    color: white;
    font-size: 11px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
}

.header-dots {
    display: flex;
    gap: 4px;
    margin-right: 8px;
}

.header-dots span {
    width: 6px;
    height: 6px;
    background: rgba(255,255,255,0.6);
    border-radius: 50%;
}

.header-title {
    font-size: 10px;
    opacity: 0.9;
}

/* Sidebar Preview */
.preview-sidebar .preview-content {
    display: flex;
    height: 185px;
}

.preview-sidebar .preview-sidebar {
    background: #f1f5f9;
    width: 70px;
    border-right: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.menu-item {
    width: 32px;
    height: 6px;
    background: #cbd5e1;
    border-radius: 3px;
    transition: background 0.3s ease;
}

.menu-item.active {
    background: #667eea;
}

.preview-sidebar .preview-main {
    flex: 1;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Centered Preview */
.preview-centered .preview-centered {
    height: 185px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    margin: 0 20px;
    border-radius: 8px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

.centered-content {
    width: 80%;
    max-width: 300px;
}

/* Full Width Preview */
.preview-fullwidth .preview-fullwidth {
    height: 140px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.preview-fullwidth .preview-footer {
    background: #1e293b;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 10px;
    font-weight: 600;
}

/* Default Preview */
.preview-default .preview-main {
    height: 140px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.preview-default .preview-footer {
    background: #1e293b;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 10px;
    font-weight: 600;
}

/* Content Placeholders */
.content-placeholder {
    width: 80%;
    max-width: 250px;
}

.placeholder-line {
    height: 8px;
    background: #e2e8f0;
    border-radius: 4px;
    margin-bottom: 8px;
}

.placeholder-line.short {
    width: 60%;
}

.placeholder-block {
    height: 40px;
    background: #f1f5f9;
    border-radius: 6px;
    margin-top: 12px;
}

/* Layout Info */
.layout-info {
    padding: 1.5rem;
}

.layout-info h3 {
    margin: 0 0 0.5rem 0;
    color: #1e293b;
    font-size: 1.25rem;
    font-weight: 700;
}

.layout-info p {
    color: #64748b;
    margin: 0 0 1rem 0;
    line-height: 1.6;
    font-size: 0.95rem;
}

/* Features */
.layout-features {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
}

.feature-tag {
    background: #f1f5f9;
    color: #475569;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
    border: 1px solid #e2e8f0;
}

/* Actions */
.layout-actions {
    margin-top: 1rem;
}

.active-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #10b981;
    font-weight: 600;
    font-size: 0.95rem;
}

.checkmark {
    font-size: 1.2rem;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 0.875rem 1.5rem;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    width: 100%;
    justify-content: center;
    box-shadow: 0 4px 16px rgba(102, 126, 234, 0.2);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a67d8, #6b46c1);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
}

.btn-icon {
    font-size: 1rem;
}

/* Tips Section */
.layout-tips {
    background: #f8fafc;
    border-radius: 16px;
    padding: 2rem;
    margin-top: 3rem;
    border: 1px solid #e2e8f0;
}

.layout-tips h3 {
    margin: 0 0 1rem 0;
    color: #1e293b;
    font-size: 1.25rem;
    font-weight: 700;
}

.layout-tips ul {
    margin: 0;
    padding-left: 1.5rem;
}

.layout-tips li {
    margin-bottom: 0.75rem;
    color: #64748b;
    line-height: 1.6;
}

.layout-tips strong {
    color: #1e293b;
}

/* Responsive Design */
@media (max-width: 768px) {
    .layout-hero h1 {
        font-size: 2rem;
    }

    .layout-stats {
        flex-direction: column;
        gap: 1rem;
    }

    .layout-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }

    .layout-preview {
        height: 180px;
    }

    .layout-card {
        margin: 0 0.5rem;
    }

    .layout-tips {
        margin: 2rem 0.5rem 0 0.5rem;
        padding: 1.5rem;
    }
}

@media (max-width: 480px) {
    .layout-hero {
        margin-bottom: 2rem;
        padding: 1.5rem 1rem;
    }

    .layout-hero h1 {
        font-size: 1.75rem;
    }

    .layout-stats {
        margin-bottom: 2rem;
    }

    .stat-item {
        padding: 1rem;
    }

    .layout-info {
        padding: 1.25rem;
    }

    .layout-features {
        gap: 0.375rem;
    }

    .feature-tag {
        font-size: 0.75rem;
        padding: 0.2rem 0.6rem;
    }
}

/* Loading Animation */
.layout-card.loading {
    opacity: 0.7;
    pointer-events: none;
}

.layout-card.loading .btn-primary {
    position: relative;
    color: transparent;
}

.layout-card.loading .btn-primary::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    .layout-card,
    .stat-item,
    .btn-primary,
    .pulse-dot {
        animation: none;
        transition: none;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .layout-card,
    .stat-item {
        background: #1e293b;
        border-color: #334155;
        color: #f1f5f9;
    }

    .layout-info h3,
    .layout-tips h3 {
        color: #f1f5f9;
    }

    .layout-info p,
    .layout-tips li {
        color: #cbd5e1;
    }

    .feature-tag {
        background: #334155;
        color: #cbd5e1;
        border-color: #475569;
    }
}
</style>