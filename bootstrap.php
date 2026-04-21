<?php
/**
 * Craft 5 application bootstrap.
 * Loads .env, defines paths, and returns the configured Yii application.
 */

use craft\helpers\App;

define('CRAFT_BASE_PATH', __DIR__);
define('CRAFT_VENDOR_PATH', CRAFT_BASE_PATH . '/vendor');

require CRAFT_VENDOR_PATH . '/autoload.php';

if (class_exists(\Dotenv\Dotenv::class) && file_exists(CRAFT_BASE_PATH . '/.env')) {
    Dotenv\Dotenv::createUnsafeImmutable(CRAFT_BASE_PATH)->safeLoad();
}

define('CRAFT_ENVIRONMENT', App::env('CRAFT_ENVIRONMENT') ?: 'production');
