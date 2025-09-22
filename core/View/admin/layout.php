
<?php
if (!defined('PLAN_IDKEY')) exit('No direct script access allowed'); 

ob_start();
?>
<div class="min-h-screen flex flex-col bg-gray-50">
    <!-- Header -->
    <header class="sticky top-0 bg-white shadow-sm border-b z-50">
        <div class="max-w-6xl mx-auto px-6 py-3 flex justify-between items-center">
            <!-- Logo + Title -->
            <div class="flex items-center space-x-3">
                <img src="<?php echo esc_url($data['logoimg']); ?>" alt="logo" class="w-[100px]">
            </div>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex space-x-6 text-sm font-medium text-gray-600">
                <a href="<?php echo  admin_url( 'admin.php?page='. static::$config['Plugin_Prefix'] . 'admin') ?>" class="hover:text-blue-600">Dashboard</a>
            </nav>

            <!-- Mobile Nav Toggle -->
            <button id="mobileMenuBtn" class="md:hidden text-gray-600 hover:text-blue-600 focus:outline-none">
                ☰
            </button>
        </div>

        <!-- Mobile Nav Dropdown -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t px-6 py-3 space-y-2 text-sm font-medium text-gray-600">
            <a href="<?php echo admin_url('admin.php?page=invest-off-plan'); ?>" class="block hover:text-blue-600">Dashboard</a>
            <a href="#" class="block hover:text-blue-600">Settings</a>
            <a href="#" class="block hover:text-blue-600">Reports</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        <div class="max-w-6xl mx-auto px-6 py-8">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <?php if (isset($content)) echo $content; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t py-4">
        <div class="max-w-6xl mx-auto px-6 text-center text-sm text-gray-500">
            © <?php echo date("Y"); ?> Invest Off Plan. All rights reserved.
        </div>
    </footer>
</div>

<script>
document.getElementById('mobileMenuBtn').addEventListener('click', function() {
    document.getElementById('mobileMenu').classList.toggle('hidden');
});
</script>
