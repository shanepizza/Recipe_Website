<?php session_start(); 

    // Database configuration (default XAMPP credentials)
    $host = 'localhost:3307';
    $dbname = 'recipe_website'; // <-- Change this to your actual database name
    $username = 'root';
    $password = '';



    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $url = $_GET['url'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM recipe_website.recipes WHERE URL = ?");
    $stmt->bind_param("s", $url);
    $stmt->execute();
    $result = $stmt->get_result();
    $page_content = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
?>














<!DOCTYPE html>
<html lang="en">
    
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo htmlspecialchars($page_content['Title'] ?? 'Recipe'); ?></title>
	<link rel="stylesheet" href="../css%20files/recipe.css">
	<link rel="stylesheet" href="../css%20files/pie-chart.css">
	<script src="../scripts/script.js" defer></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
	<script src="../scripts/pie-chart.js" defer></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_content['Title'] ?? 'Recipe'); ?></title>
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
        <!-- Header content goes here -->
        <?php include dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php'; ?>
    </div>
    <div class="page-container">
        <div class="page-container-inner">
            <div class="sitenotice-container">
            </div>
            <div class="left-column-start">
                <div class="left-menu">
                    <div class="left-sticky-menu">
                        
                        <nav class="left-menu-nav">
                            <div class="left-menu-header">
                            <h3>Contents</h3>
                        </div>
                            <ul class="left-menu-list">
                                <!-- Fill using the config file -->
                            </ul>
                        </nav>
                    </div>
                </div><!-- Close left-menu -->
            </div><!-- Close left-column-start -->
            <div class="content-container">
                <main class="main-content">
                    <header class="description-header">
		                <h1><?php echo htmlspecialchars($page_content['Title'] ?? 'Recipe'); ?></h1>
	                </header>
                    
                    <div class="sub-header-content">
                        <div class="right-sidebar-container">
                            <h3>Under construction</h3>
                        </div><!-- Close right-sidebar-container -->
                        
                        <div class="text-content">  
                            <h2>Recipe Summary</h2>
                            <p><?php echo nl2br(htmlspecialchars($page_content['Recipe_info'] ?? 'No summary available.')); ?></p>
                            <div class="recipe-summary">
                                
                            </div>
                        
                        
                            <div class="recipe-content">
                                <h2>Ingredients</h2>
                                <ul>
                                    <?php
                                    if (!empty($page_content['Ingredients'])) {
                                        $ingredients = explode("\n", $page_content['Ingredients']);
                                        foreach ($ingredients as $ingredient) {
                                            echo '<li>' . htmlspecialchars($ingredient) . '</li>';
                                        }
                                    }
                                    ?>
                                </ul>
                                
                        </div> <!-- Close text-content -->
                        
                        <div class="recipe-instructions">
                            <h2>Instructions</h2>
                            <ol>
                                <?php
                                if (!empty($page_content['Instructions'])) {
                                    $instructions = explode("\n", $page_content['Instructions']);
                                    foreach ($instructions as $instruction) {
                                        echo '<li>' . htmlspecialchars($instruction) . '</li>';
                                    }
                                }
                                ?>
                            </ol>
                            
                            
                           
                        </div> <!-- Close recipe-instructions -->
                        
                        <div class="pie-chart">
                            <h2>Pie Chart</h2>
                            <!-- Pie chart content goes here -->
                            <canvas id="pie-chart-canvas"></canvas>
                        </div> <!-- Close pie-chart -->

                    </div> <!-- Close sub-header-content -->
                </main>
            </div><!-- Close content-container -->
            
        </div><!-- Close page-container-inner -->
        </div><!-- Close page-container -->
    </div><!-- Close outermost container -->
    <div class="footer-container">
        <!-- Footer content goes here -->
        <?php include dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php'; ?>
    </div><!-- Close footer-container -->
</body><!-- Close body tag -->

</html>
