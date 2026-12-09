<?php
// Database configuration (default XAMPP credentials)
$host = 'localhost:3307';
$dbname = 'recipe_website'; // <-- Change this to your actual database name
$username = 'root';
$password = '';

$message = '';

// Helper function to extract text between [SECTION] tags
function extractSection($text, $tag) {
    $pattern = '/\[' . preg_quote($tag, '/') . '\]\s*(.*?)(?=\s*\[[A-Z_]+\]|$)/s';
    if (preg_match($pattern, $text, $matches)) {
        return trim($matches[1]);
    }
    return '';
}

// Process the form when a file is uploaded
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['recipe_file'])) {
    if ($_FILES['recipe_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['recipe_file']['tmp_name'];
        $fileName = $_FILES['recipe_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Verify it is a .txt file
        if ($fileExtension === 'txt') {
            $rawContent = file_get_contents($fileTmpPath);

            // Tokenize the text file into your table columns
            $title          = extractSection($rawContent, 'TITLE');
            $url            = extractSection($rawContent, 'URL');
            $recipeInfo     = extractSection($rawContent, 'RECIPE_INFO');
            $ingredients    = extractSection($rawContent, 'INGREDIENTS');
            $instructions   = extractSection($rawContent, 'INSTRUCTIONS');
            $imageFilepath  = extractSection($rawContent, 'IMAGE_FILEPATH');
            $imageName      = extractSection($rawContent, 'IMAGE_NAME');

            // Ensure required columns aren't empty
            if (!empty($title) && !empty($ingredients) && !empty($instructions)) {
                try {
                    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    $sql = "INSERT INTO recipes (Title, URL, Recipe_info, Ingredients, Instructions, Image_filepath, Image_name) 
                            VALUES (:title, :url, :recipe_info, :ingredients, :instructions, :image_filepath, :image_name)";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':title'          => $title,
                        ':url'            => $url,
                        ':recipe_info'    => $recipeInfo,
                        ':ingredients'    => $ingredients,
                        ':instructions'   => $instructions,
                        ':image_filepath' => $imageFilepath,
                        ':image_name'     => $imageName
                    ]);

                    $message = "<p style='color: green;'>Success! Recipe <strong>" . htmlspecialchars($title) . "</strong> added to the database.</p>";
                } catch (PDOException $e) {
                    $message = "<p style='color: red;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
                }
            } else {
                $message = "<p style='color: red;'>Error: Missing required sections ([TITLE], [INGREDIENTS], or [INSTRUCTIONS]).</p>";
            }
        } else {
            $message = "<p style='color: red;'>Error: Please upload a valid .txt file.</p>";
        }
    } else {
        $message = "<p style='color: red;'>Error uploading file. Please try again.</p>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mac and Cheese Recipe</title>
        <link rel="stylesheet" href="../css%20files/recipe.css">
        <script src="../scripts/script.js" defer></script>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css files/header.css">
        <link rel="stylesheet" href="../css files/layout-debug.css">
        <link rel="stylesheet" href="../includes/Login_page/login_modal.css">
        <link rel="stylesheet" href="../css files/footer.css">

        <script src="../scripts/asset-checker.js"></script>
        <script src="../includes/Login_page/login_modal.js" defer></script>
    </head>
    
    <body>
        <!-- put a header here -->
        <div class="header-container">
            <!-- include the header file here -->
            <?php include dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php'; ?>
        </div>
        <div class="page-container">
            <div class="page-container-inner">
                
                <div class="sitenotice-container">
                    <!-- This is where the error message for a failed file upload will be displayed -->
                    <?php if (!empty($message)) : ?>
                        <p class="error-message"><?php echo $message; ?></p>
                    <?php endif; ?>
                </div>
                
                <!-- This is the left side content-->
                <div class="left-column-start">
                    <div class="left-menu">
                        <div class="left-sticky-menu">
                            
                        
                        </div>
                    </div><!-- Close left-menu -->
                </div><!-- Close left-column-start -->
                <div class="content-container">
                
                    <!-- This is the main content area 
                        It also contains the right sidebar -->
                    <main class="main-content">
                        <header class="description-header">
                            <h1>Upload a Recipe!</h1>
                        </header>

                        <div class="sub-header-content">
                            <div class="text-content">
                                <div class="recipe-content">
                                    <!-- enctype="multipart/form-data" is required for file uploads -->
                                    <form action="upload_recipe.php" method="POST" enctype="multipart/form-data">
                                        <label for="recipe_file">Select a .txt file:</label><br><br>
                                        <input type="file" name="recipe_file" id="recipe_file" accept=".txt" required><br><br>
                                        <button type="submit">Upload & Save Recipe</button>
                                    </form>
                                </div>
                            </div> <!-- Close text-content -->
                            
                            
                            

                        </div> <!-- Close sub-header-content -->
                    </main>
                </div><!-- Close content-container -->
                
            </div><!-- Close page-container-inner -->
            </div><!-- Close page-container -->
        </div><!-- Close outermost container -->
        
        <!-- include the footer file here -->
        <div class="footer-container">
            <?php include dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php'; ?>
        </div><!-- Close footer-container -->
    </body><!-- Close body tag -->

</html>