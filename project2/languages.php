<?php 
// @ASSESSME.USERID: yc5185
// @ASSESSME.AUTHOR: Yuyao Cai
// @ASSESSME.DESCRIPTION: FINAL PROJECT
// @ASSESSME.ANALYZE: YES

include 'includes/header.php'; ?>    
<main class="container">
    <section class="language-section">
        <h2>Chinese Languages</h2>
        <p class="lead-text">How does Chinese Mandarin Language sound like?</p>
        
        <div class="language-content">
            <p>China has 56 ethnic groups with numerous different dialects, each with unique phonetic characteristics. The most spoken varieties are Mandarin and Cantonese. Here's how to say <em>"Hi, welcome to China. Let's speak Chinese."</em>:</p>

            <div class="audio-group">
                <div class="audio-card">
                    <h3 class="dialect-name">Mandarin</h3>
                    <audio controls>
                        <source src="media/Mandarine.mp3" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                </div>

                <div class="audio-card">
                    <h3 class="dialect-name">Cantonese</h3>
                    <audio controls>
                        <source src="media/Cantonese.mp3" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                </div>
            </div>

            <article class="language-fact">
                <h4>Mandarin</h4>
                <p>The official language spoken by the majority. Numerous dialects enrich China's linguistic diversity.</p>
            </article>

            <article class="language-fact">
                <h4>Written Script</h4>
                <p>Chinese characters, being logograms, represent words or morphemes, making the writing system uniquely complex.</p>
            </article>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>