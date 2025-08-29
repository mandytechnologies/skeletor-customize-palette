<?php
/*
Plugin Name: Quick Build Custom Palette
Plugin URI:  https://quickbuildwebsite.com
Description: Customizer interface for the Skeletor Abstract Palette
Version:     1.0.8
Author:      Quick Build
Author URI:  https://quickbuildwebsite.com
Text Domain: quickbuild
*/
namespace Skeletor;

defined('ABSPATH') || exit;

define('SKELETOR_CUSTOM_PALETTE_VERSION', '1.0.8');

require_once(__DIR__ . '/class--customize-variable-color-control.php');
require_once(__DIR__ . '/class--palette-customizer.php');

if (!class_exists('Skeletor\Plugin_Updater')) {
	require_once(__DIR__ . '/class--plugin-updater.php');
}

$updater = new Plugin_Updater(
	plugin_basename(__FILE__),
	SKELETOR_CUSTOM_PALETTE_VERSION,
	'https://bitbucket.org/madebymandy/skeletor-customize-palette/raw/HEAD/package.json'
);

