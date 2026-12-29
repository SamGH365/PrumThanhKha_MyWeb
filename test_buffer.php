<?php
// Trường hợp 1: Không dùng Output Buffering (in thẳng)
echo "<h2>Trang tổng quan</h2>";
echo "<p>Nội dung trang</p>";

// Trường hợp 2: Có ob_start() + ob_get_clean() nhưng không echo -> trắng
ob_start();
echo "<h2>Trang tổng quan</h2>";
echo "<p>Nội dung trang</p>";
$content = ob_get_clean();

// Trường hợp 3: Xuất theo đúng thứ tự layout
ob_start();
echo "<h2>Trang tổng quan</h2>";
echo "<p>Nội dung trang</p>";
$content = ob_get_clean();

echo "<h1>MyShop Admin</h1>";
echo $content;
echo "<footer>Copyright MyShop</footer>";