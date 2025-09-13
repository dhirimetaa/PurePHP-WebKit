<?php
// Layout configuration and management
namespace App\System;

class LayoutManager {
    private static $layouts = [
        'default' => [
            'name' => 'Default Layout',
            'description' => 'Clean, minimal layout with header navigation',
            'file' => 'layout.php'
        ],
        'sidebar' => [
            'name' => 'Sidebar Layout',
            'description' => 'Layout with sidebar navigation and main content area',
            'file' => 'layout_sidebar.php'
        ],
        'centered' => [
            'name' => 'Centered Layout',
            'description' => 'Centered content layout with minimal styling',
            'file' => 'layout_centered.php'
        ],
        'fullwidth' => [
            'name' => 'Full Width Layout',
            'description' => 'Full width layout with no content restrictions',
            'file' => 'layout_fullwidth.php'
        ]
    ];

    /**
     * Get the current layout configuration
     */
    public static function getCurrentLayout() {
        $config_file = __DIR__ . '/../config/layout.json';
        if (file_exists($config_file)) {
            $config = json_decode(file_get_contents($config_file), true);
            return $config['layout'] ?? 'default';
        }
        return 'default';
    }

    /**
     * Set the current layout
     */
    public static function setLayout($layout) {
        if (!isset(self::$layouts[$layout])) {
            throw new \Exception("Layout '$layout' does not exist");
        }

        $config_file = __DIR__ . '/../config/layout.json';
        $config_dir = dirname($config_file);

        if (!is_dir($config_dir)) {
            mkdir($config_dir, 0755, true);
        }

        $config = [
            'layout' => $layout,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        file_put_contents($config_file, json_encode($config, JSON_PRETTY_PRINT));
        return true;
    }

    /**
     * Get all available layouts
     */
    public static function getAvailableLayouts() {
        return self::$layouts;
    }

    /**
     * Get layout information
     */
    public static function getLayoutInfo($layout) {
        return self::$layouts[$layout] ?? null;
    }

    /**
     * Get layout configuration for template rendering
     */
    public static function getLayoutConfig($layout = null) {
        if ($layout === null) {
            $layout = self::getCurrentLayout();
        }

        $configs = [
            'default' => [
                'body_class' => '',
                'container_class' => 'container',
                'sidebar_content' => ''
            ],
            'sidebar' => [
                'body_class' => 'layout-sidebar',
                'container_class' => 'container-fluid',
                'sidebar_content' => '<nav class="sidebar-nav"><ul><li><a href="/">Home</a></li><li><a href="/profile">Profile</a></li><li><a href="/admin">Admin</a></li></ul></nav>'
            ],
            'centered' => [
                'body_class' => 'layout-centered',
                'container_class' => 'container-centered',
                'sidebar_content' => ''
            ],
            'fullwidth' => [
                'body_class' => 'layout-fullwidth',
                'container_class' => 'container-fluid',
                'sidebar_content' => ''
            ]
        ];

        return $configs[$layout] ?? $configs['default'];
    }
}