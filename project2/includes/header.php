<?php
$page_title = [
    'index.php' => 'Explore China - Home',
    'history.php' => 'Explore China - History',
    'geography.php' => 'Explore China - Geography',
    'culture.php' => 'Explore China - Culture',
    'art_music.php' => 'Explore China - Art & Music',
    'sports.php' => 'Explore China - Sports',
    'languages.php' => 'Explore China - Languages',
    'brands_products.php' => 'Explore China - Brands & Products',
    'resources.php' => 'Explore China - Resources',
    'grading.php' => 'Explore China - Grading'
];

$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_title[$current_page] ?? 'Explore China';
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Discover the rich history, diverse culture, and stunning landscapes of China">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@400;500;700&family=Noto+Serif+SC:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <?php if ($current_page === 'geography.php') : ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
        <style>
            #chinaMap {
                height: 500px;
                width: 90%;
                margin: 2rem auto;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
        </style>
    <?php endif; ?>
</head>
<body>
    <header id="header">
        <h1>
            <?php
            if ($current_page === 'index.php') {
                echo 'Explore China';
            } else {
                $page_name = str_replace('_', ' ', basename($current_page, '.php'));
                echo 'Explore Chinese ' . ucwords($page_name);
            }
            ?>
        </h1>
            <div class="container">
            <button class="menu-toggle" onclick="toggleNav()">☰</button>
            <nav>
                <ul>
                    <li><a href="index.php" <?php echo $current_page === 'index.php' ? 'class="active"' : ''; ?>>Home</a></li>
                    <li><a href="history.php" <?php echo $current_page === 'history.php' ? 'class="active"' : ''; ?>>History</a></li>
                    <li><a href="geography.php" <?php echo $current_page === 'geography.php' ? 'class="active"' : ''; ?>>Geography</a></li>
                    <li><a href="culture.php" <?php echo $current_page === 'culture.php' ? 'class="active"' : ''; ?>>Culture</a></li>
                    <li><a href="art_music.php" <?php echo $current_page === 'art_music.php' ? 'class="active"' : ''; ?>>Art & Music</a></li>
                    <li><a href="sports.php" <?php echo $current_page === 'sports.php' ? 'class="active"' : ''; ?>>Sports</a></li>
                    <li><a href="languages.php" <?php echo $current_page === 'languages.php' ? 'class="active"' : ''; ?>>Languages</a></li>
                    <li><a href="brands_products.php" <?php echo $current_page === 'brands_products.php' ? 'class="active"' : ''; ?>>Brands & Products</a></li>
                    <li><a href="resources.php" <?php echo $current_page === 'resources.php' ? 'class="active"' : ''; ?>>Resources</a></li>
                    <li><a href="grading.php" <?php echo $current_page === 'grading.php' ? 'class="active"' : ''; ?>>Grading</a></li>
                </ul>
            </nav>
        </div>
    </header>
