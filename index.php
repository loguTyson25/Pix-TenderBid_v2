<?php
// ini_set('memory_limit', '512M');
// Suppress deprecation warnings (for PHP 8+)
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

// Handle undefined array key/index errors
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    if (
        strpos($errstr, 'Undefined array key') !== false ||
        strpos($errstr, 'Undefined index') !== false
    ) {
        return true; // Ignore these specific errors
    }
    return false; // Let others pass through
});



// Minimum PHP version requirement
$minPhpVersion = '7.4';
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    exit(sprintf(
        'Your PHP version must be %s or higher to run CodeIgniter. Current version: %s',
        $minPhpVersion,
        PHP_VERSION
    ));
}

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Change working directory to the front controller's directory
chdir(FCPATH);

// Load the paths config file (adjust path as needed)
// $pathsPath = realpath(FCPATH . '../app/Config/Paths.php');
$pathsPath = realpath(FCPATH . '/app/Config/Paths.php');

if (!$pathsPath) {
    exit('Cannot find Paths.php. Please check the path.');
}
require $pathsPath;

// Create paths instance
$paths = new Config\Paths();

// Override public directory path
$paths->publicDirectory = FCPATH;

// Load the framework bootstrap file
require rtrim($paths->systemDirectory, '\\/') . DIRECTORY_SEPARATOR . 'bootstrap.php';

// Load environment settings from .env file (optional if using .env)
if (is_file(ROOTPATH . '.env')) {
    require_once SYSTEMPATH . 'Config/DotEnv.php';
    (new CodeIgniter\Config\DotEnv(ROOTPATH))->load();
}

// Run the application
$app = Config\Services::codeigniter();
$app->initialize();
$app->setContext(is_cli() ? 'php-cli' : 'web');
$app->run();



