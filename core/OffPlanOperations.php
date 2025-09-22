<?php

namespace App;

/**
 * OffPlanOperations
 * 
 */
class OffPlanOperations
{
	public static $config;

	/**
	 * Initialize the class with configuration.
	 * 
	 * @param array $config
	 */
	public static function initialize($config)
	{
		static::$config = $config;
	}

	/**
	 * Load view.
	 * Load view files
	 * @param string $file
	 * @param array $data
	 * @param string $return
	 * @return string
	 */
	public static function loadView(string $file = '404', array $data = array(), string $return = 'view') : string
	{
		$template = '';
		extract($data);

		if ($return == 'view') {
			echo '<div class="' . static::$config['Plugin_Prefix'] . 'wrapper">';
			include_once(static::$config['VIEW_PATH'] . $file . '.php');
			echo '</div>';
		} else {
			ob_start();
			echo '<div class="' . static::$config['Plugin_Prefix'] . 'wrapper offplan_shortcode_output">';
			include(static::$config['VIEW_PATH'] . $file . '.php');
			echo '</div>';
			$template = ob_get_contents();
            ob_end_clean();
		}
		return $template;
	}


	/**
	 * Check request.
	 *
	 * @return bool
	 */
	public static function checkRequest() : bool
	{
		if (PLAN_IDKEY != static::$config['Plugin_IdentityKey']) {
			exit('Reference error, request can not be processed.');
			return false;
		}
		return true;
	}

	/**
	 * Add style.
	 * Add style using wordpress wp_enqueue_style
	 * @param array $cssFiles
	 * @return void
	 */
	public static function addStyle(array $cssFiles) : void
	{
		if (!empty($cssFiles)) {
			foreach ($cssFiles as $name => $file) {
				wp_enqueue_style($name, static::$config['CSS_PATH'] . $file, array(), static::$config['Plugin_Version'], 'all');
			}
		}
	}

	/**
	 * Add script.
	 * Add script using wordpress wp_enqueue_script
	 * @param array $jsFiles
	 * @param array $jsVars
	 * @param bool $uiSupport
	 * @return void
	 */
	public static function addScript(array $jsFiles, array $jsVars, bool $uiSupport = false) : void
	{
		// General loading for all pages.
		if (!empty($jsFiles)) {
			$count = 1;
			foreach ($jsFiles as $name => $file) {
				if ($count == 1) $scriptName = $name;
				wp_enqueue_script($name, static::$config['JS_PATH'] . $file, '', static::$config['Plugin_Version'], true);
				$count++;
			}
			static::localizeScript($scriptName, $jsVars);
		}
	}

	/**
	 * Localize script.
	 * Add Local script varible using wordpress wp_localize_script
	 * @param string $name
	 * @param array $jsVars
	 * @return void
	 */
	protected static function localizeScript(string $name, array $jsVars) : void
	{
		wp_localize_script($name, static::$config['Plugin_Prefix'] . 'vars', $jsVars);
	}

	/**
	 * Add admin-specific assets.
	 * Enqueue CSS and JS files for admin using wordpress wp_enqueue_style and wp_enqueue_script
	 * @param array $cssFiles
	 * @param array $jsFiles
	 * @return void
	 */
	public static function addAdminAssets(array $cssFiles, array $jsFiles): void
	{
		add_action('admin_enqueue_scripts', function() use ($cssFiles, $jsFiles) {
			if (!empty($cssFiles)) {
				foreach ($cssFiles as $name => $file) {
					wp_enqueue_style($name, OffPlanOperations::$config['CSS_PATH'] . $file, array(), null, 'all');
				}
			}

			if (!empty($jsFiles)) {
				foreach ($jsFiles as $name => $file) {
					wp_enqueue_script($name, OffPlanOperations::$config['JS_PATH'] . $file, array(), null, true);
				}
			}
		});
	}

	/**
	 * Add CDN assets.
	 * Load assets from CDN URLs
	 * @param array $cdnAssets
	 * @return void
	 */
	public static function addCdnAssets(array $cdnAssets): void
	{
		add_action('admin_enqueue_scripts', function() use ($cdnAssets) {
			if (!empty($cdnAssets)) {
				foreach ($cdnAssets as $name => $url) {
					if (strpos($url, '.css') !== false) {
						wp_enqueue_style($name, $url, array(), null, 'all');
					} elseif (strpos($url, '.js') !== false) {
						wp_enqueue_script($name, $url, array(), null, true);
					}
				}
			}
		});
	}
}
