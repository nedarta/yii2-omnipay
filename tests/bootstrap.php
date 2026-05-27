<?php

// Ensure debug and environment constants are set for tests
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

// Load Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Load the main Yii class file (requires manual inclusion in standalone extension test suites)
require_once __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';
