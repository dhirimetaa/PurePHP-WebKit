<?php
// Enhanced asset minifier with versioning
function minify_css($content) {
    // Remove comments, extra spaces, etc.
    $content = preg_replace('/\/\*.*?\*\//s', '', $content); // Remove CSS comments
    $content = preg_replace('/\s+/', ' ', $content); // Collapse whitespace
    $content = preg_replace('/\s*([{}:;,])\s*/', '$1', $content); // Remove spaces around punctuation
    return trim($content);
}

function minify_js($content) {
    // Basic JS minification
    $content = preg_replace('/\/\*.*?\*\//s', '', $content); // Remove JS comments
    $content = preg_replace('/\/\/.*$/m', '', $content); // Remove single-line comments
    $content = preg_replace('/\s+/', ' ', $content); // Collapse whitespace
    return trim($content);
}

// Minify CSS
$css = '';
foreach (glob(__DIR__ . '/*.css') as $file) {
    $css .= file_get_contents($file) . "\n";
}
$minifiedCss = minify_css($css);
$cssVersion = md5($minifiedCss);
file_put_contents(__DIR__ . '/all.min.css', $minifiedCss);

// Minify JS
$js = '';
foreach (glob(__DIR__ . '/*.js') as $file) {
    $js .= file_get_contents($file) . "\n";
}
$minifiedJs = minify_js($js);
$jsVersion = md5($minifiedJs);
file_put_contents(__DIR__ . '/all.min.js', $minifiedJs);

echo "Assets minified successfully!\n";
echo "CSS version: $cssVersion\n";
echo "JS version: $jsVersion\n";
