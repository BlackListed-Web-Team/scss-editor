<?php


/** scss script file  **/


spl_autoload_register(function ($class) {

    // Only load scssphp classes
    if (strpos($class, 'ScssPhp\\ScssPhp\\') !== 0) {
        return;
    }

    $baseDir = get_template_directory() . '/scssphp/src/';

    $relativeClass = str_replace('ScssPhp\\ScssPhp\\', '', $class);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});



use ScssPhp\ScssPhp\Compiler;
use ScssPhp\ScssPhp\OutputStyle;

function blacklisted_compile_scss()
{
    $scssFile = get_template_directory() . '/assets/scss/style.scss';
    $cssFile  = get_template_directory() . '/assets/css/compiled-scss.css';
    
    if (!file_exists($scssFile)) {
        return;
    }
    
    // Create CSS directory if it doesn't exist
    $cssDir = dirname($cssFile);
    if (!file_exists($cssDir)) {
        wp_mkdir_p($cssDir);
    }
    
    $compiler = new Compiler();
    
    $compiler->setOutputStyle(OutputStyle::EXPANDED);
    
    $compiler->setEncoding('UTF-8');
    
    $compiler->setImportPaths(get_template_directory() . '/assets/scss');
    
    try {
        $scssContent = file_get_contents($scssFile);
        
        $scssContent = preg_replace_callback(
            '/content:\s*"([^"]*)"\s*;/',
            function($matches) {
                return 'content: \'' . $matches[1] . '\';';
            },
            $scssContent
        );
        
        $compiledCss = $compiler->compileString($scssContent)->getCss();
        
        $compiledCss = html_entity_decode($compiledCss, ENT_QUOTES, 'UTF-8');
        
        file_put_contents($cssFile, $compiledCss);
        
        error_log('SCSS compiled successfully: ' . date('Y-m-d H:i:s'));
        
    } catch (Exception $e) {
        error_log('SCSS Compilation Error: ' . $e->getMessage());
        
        if (!file_exists($cssFile)) {
            file_put_contents($cssFile, '/* CSS compilation failed */');
        }
    }
}

add_action('init', 'blacklisted_compile_scss');

function blacklisted_enqueue_styles()
{
    $cssFile = get_template_directory() . '/assets/css/compiled-scss.css';
    
    if (file_exists($cssFile)) {
        wp_enqueue_style(
            'blacklisted-style',
            get_template_directory_uri() . '/assets/css/compiled-scss.css',
            [],
            filemtime($cssFile)
        );
    }
}
add_action('wp_enqueue_scripts', 'blacklisted_enqueue_styles');
