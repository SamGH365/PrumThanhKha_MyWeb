<?php
declare(strict_types=1);
$year = date('Y');
?>
<footer class="bg-light border-top py-3 mt-auto">
    <div class="container-fluid text-center text-secondary small">
        Footer &ndash; &copy; <?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?> MyShop Admin
    </div>
</footer>