<?php
/*
Plugin Name: Invest Off Plan
Version:  1.0.6.3-dev
Plugin URI: https://www.skynetsol.com/
Description: Custom plugin to rate websites. 
Author: SkyNet
Author URI: https://www.skynetsol.com/
GitHub Plugin URI: soumyaroyy/invest-off-plan.git
 */

// Load Composer autoload
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';  
}


use App\OffPlanSettings;
use App\OffPlanOperations;
use App\OffPlanController;

// Initialize configuration
$debug_mode = false; // Set debug mode directly
OffPlanSettings::initialize($debug_mode);

// Initialize Operations
OffPlanOperations::initialize(OffPlanSettings::allConfig());

// Initialize controller
OffPlanController::initialize(OffPlanSettings::allConfig());  

