<?php 
// @ASSESSME.USERID: yc5185
// @ASSESSME.AUTHOR: Yuyao Cai
// @ASSESSME.DESCRIPTION: FINAL PROJECT
// @ASSESSME.ANALYZE: YES

ob_start();
include 'includes/header.php'; 

// Database connection settings
$servername = "localhost";
$username = "yc5185"; // replace with your database username
$password = "Shaman8#pediment"; // replace with your database password
$dbname = "yc5185";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert comment
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if 'name' is set, otherwise stop execution
    if (!isset($_POST['name'])) {
        die("Name is required.");
    }
    $name = $conn->real_escape_string($_POST['name']);

    // Check if 'comment_body' is set, otherwise stop execution
    if (!isset($_POST['comment_body'])) {
        die("Comment is required.");
    }
    $comment_body = $conn->real_escape_string($_POST['comment_body']);

    // Insert data if both are set
    $sql = "INSERT INTO comments (name, comment_body, date) VALUES ('$name', '$comment_body', NOW())";

    if ($conn->query($sql) === FALSE) {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Retrieve comments
$sql = "SELECT id, name, comment_body, date FROM comments";
$result = $conn->query($sql);

?>   
<main class="container">
    <section class="grading-section">
        <h2>Grading - Reflection</h2>
        <p>Throughout the development of the "Explore China" website, I applied key design principles and technical standards to ensure a high-quality user experience. My approach focused on usability, accessibility, and adherence to modern web standards.</p>

        <h3>CRAP Principles</h3>
        <p>I applied the CRAP principles (Contrast, Repetition, Alignment, Proximity) throughout the website to create a consistent and well-structured design. The contrast between the text and background was carefully chosen to ensure high readability. I used a soft background color to complement the text and improve overall visual comfort. Repetition of design elements such as headers, footers, and buttons helped maintain consistency across the pages, while alignment was utilized to provide a clean and professional layout. Information was grouped logically using proximity, making it easy for users to navigate the content without feeling overwhelmed.</p>
        
        <h3>Content Organization and Layout</h3>
        <p>The content was organized in a way that promotes ease of navigation. Sections are clearly divided and aligned, providing intuitive access to all important information. Each section is complemented by relevant images, offering a better understanding of the topics covered. The layout ensures that users can quickly find what they need while maintaining a streamlined browsing experience.</p>

        <h3>Responsiveness and Accessibility</h3>
        <p>I prioritized making the website responsive to different screen sizes, ensuring the design adapts smoothly to mobile, tablet, and desktop devices. Navigation elements are always visible and easy to use. On smaller screens, the navigation menu is collapsible, making it accessible without overwhelming the user. The design is also accessible, with semantic HTML5 elements ensuring compatibility with screen readers and other assistive technologies.</p>

        <h3>Modern Web Standards</h3>
        <p>The website follows current web development practices by utilizing HTML5 for semantic structuring and CSS3 for styling. These technologies not only enhance the visual appearance of the website but also contribute to its accessibility and SEO optimization. I ensured that the code was clean, well-organized, and free of errors to provide a seamless user experience.</p>

        <h3>Professional Content and Grammar</h3>
        <p>The content presented on the website is factual, accurate, and informative. I took care to ensure that all text is clear, concise, and free of spelling or grammatical errors. This attention to detail enhances the professionalism of the website and contributes to its overall credibility.</p>

        <h3>References</h3>
        <p>A separate references page was included, listing all sources used in the creation of the content. The references are clearly organized and easy to navigate, providing users with the ability to verify the information presented on the site.</p>
    </section>
    <section class="grading-comments">
    <h3>Leave a Comment</h3>
    <form method="post">
        <label for="name">Name:</label><br>
        <input type="text" name="name" id="name" required>

        <label for="comment">Comment:</label><br>
        <textarea name="comment_body" id="comment" rows="4" required></textarea>

        <button type="submit" class="btn">Post Comment</button>
    </form>

    <h4>Previous Comments</h4>
    <?php if ($result->num_rows > 0): ?>
        <ul>
            <?php while($row = $result->fetch_assoc()) { ?>
                <li>
                    <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                    (<?php echo htmlspecialchars($row['date']); ?>):<br>
                    <?php echo htmlspecialchars($row['comment_body']); ?>
                </li>
            <?php } ?>
        </ul>
    <?php else: ?>
        <p>No comments yet.</p>
    <?php endif; ?>
</main>
<?php 
$current_page = basename($_SERVER['PHP_SELF']);
include 'includes/footer.php';
ob_end_flush();
?>   