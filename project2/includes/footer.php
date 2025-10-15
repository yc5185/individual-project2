<?php
// Start of file — PHP logic first if needed
$current_page = basename($_SERVER['PHP_SELF']);
?>
<footer>
    <p>&copy; 2025. Yuyao Cai. RIT.</p>
</footer>
<script src="js/scripts.js"></script>
<?php if ($current_page === 'geography.php') : ?>    
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<?php endif; ?>
</body>
</html>
