<?php
// Basic layout template with SEO/meta support
// Check if LayoutManager is available for dynamic layout selection
$use_layout_manager = class_exists('App\System\LayoutManager');
$current_layout = $use_layout_manager ? App\System\LayoutManager::getCurrentLayout() : 'default';

$meta = $meta ?? [];
if (!function_exists('meta_tag')) {
    function meta_tag($name, $content) {
        return '<meta name="' . htmlspecialchars($name) . '" content="' . htmlspecialchars($content) . '">';
    }
}

// Get layout-specific classes and configuration
$layout_classes = '';
$container_classes = 'container';
$sidebar_content = '';

if ($use_layout_manager) {
    $layout_config = App\System\LayoutManager::getLayoutConfig($current_layout);
    $layout_classes = $layout_config['body_class'] ?? '';
    $container_classes = $layout_config['container_class'] ?? 'container';
    $sidebar_content = $layout_config['sidebar_content'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'My App' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    // Output meta tags
    if (!empty($meta) && is_array($meta)) {
        foreach ($meta as $name => $content) {
            echo meta_tag($name, $content) . "\n";
        }
    }
    // Use minified assets with versioning for cache busting
    $cssFile = '/assets/all.min.css';
    $cssVersion = file_exists(__DIR__ . '/../../public/assets/all.min.css') ? md5_file(__DIR__ . '/../../public/assets/all.min.css') : time();
    $jsFile = '/assets/all.min.js';
    $jsVersion = file_exists(__DIR__ . '/../../public/assets/all.min.js') ? md5_file(__DIR__ . '/../../public/assets/all.min.js') : time();
    ?>
    <link rel="stylesheet" href="<?= $cssFile ?>?v=<?= $cssVersion ?>">
    <script src="<?= $jsFile ?>?v=<?= $jsVersion ?>" defer></script>
</head>

<body class="<?= htmlspecialchars($layout_classes) ?>">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <div class="<?= htmlspecialchars($container_classes) ?>">
        <?php if (!empty($sidebar_content)): ?>
            <aside class="sidebar">
                <?= $sidebar_content ?>
            </aside>
        <?php endif; ?>

        <main id="main-content" tabindex="-1" class="main-content">
            <?php include __DIR__ . '/partials/flash.php'; ?>
            <?= $content ?? '' ?>
        </main>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>