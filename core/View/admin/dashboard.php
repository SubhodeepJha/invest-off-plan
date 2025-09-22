<?php
if (!defined('PLAN_IDKEY')) exit('No direct script access allowed'); 

ob_start();
?>
    <h2 class="text-xl font-semibold mb-4">API Settings</h2>
    <form method="post" action="options.php" class="space-y-6">
        <?php
        settings_fields('off_plan_settings_group');
        do_settings_sections('off_plan_settings_page');
        ?>
        <div>
            <?php submit_button('Save API Key', 'primary', '', false, ['class' => 'px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700']); ?>
        </div>
    </form>
<?php
$content = ob_get_clean();

include 'layout.php';
