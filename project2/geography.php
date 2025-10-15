<?php 
// @ASSESSME.USERID: yc5185
// @ASSESSME.AUTHOR: Yuyao Cai
// @ASSESSME.DESCRIPTION: FINAL PROJECT
// @ASSESSME.ANALYZE: YES

include 'includes/header.php'; ?>   
<main class="container">
    <section class="geo-intro">
        <h2>China's Diverse Landscape</h2>
        <p class="lead-text">Covering 9.6 million square kilometers, China's geography shapes its climate, agriculture, and culture.</p>
        <img class="chinaMap" src="images/map.jpg" alt="Map of China">
    </section>

    <section class="geo-features">
        <div class="geo-card">
            <h3>🏜️ Gobi Desert</h3>
            <p>One of the largest deserts in the world, stretching across northern China and Mongolia</p>
        </div>

        <div class="geo-card">
            <h3>🌊 Yangtze River</h3>
            <p>Asia's longest river, vital for transportation and irrigation</p>
        </div>

        <div class="geo-card">
            <h3>⛰️ Tibetan Plateau</h3>
            <p>"Roof of the World" - highest and largest plateau globally</p>
        </div>

        <div class="geo-card">
            <h3>🏙️ Southern Coastline</h3>
            <p>Bustling region with major cities like Shanghai and Guangzhou</p>
        </div>
    </section>

    <section class="geo-impact">
        <h2>Ecological Diversity</h2>
        <div class="impact-content">
            <p>China's varied terrain creates distinct climate zones:</p>
            <ul class="climate-list">
                <li>Arid deserts in the northwest</li>
                <li>Temperate plains in the northeast</li>
                <li>Subtropical regions in the south</li>
                <li>Alpine conditions in Tibetan highlands</li>
            </ul>
        </div>
    </section>

    <section class="interactive-map">
        <h2>Interactive China Map</h2>
        <div id="chinaMap"></div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>   
