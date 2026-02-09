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

    $scss = new Compiler();
    $scss->setOutputStyle(OutputStyle::COMPRESSED);
    $scss->setImportPaths(get_template_directory() . '/assets/scss');

    $compiledCss = $scss->compileString(
        file_get_contents($scssFile)
    )->getCss();

    file_put_contents($cssFile, $compiledCss);
}

add_action('init', 'blacklisted_compile_scss');


function blacklisted_enqueue_styles()
{
    wp_enqueue_style(
        'blacklisted-style',
        get_template_directory_uri() . '/assets/css/compiled-scss.css',
        [],
        filemtime(get_template_directory() . '/assets/css/compiled-scss.css')
    );
}
add_action('wp_enqueue_scripts', 'blacklisted_enqueue_styles');


/** end scss file **/
