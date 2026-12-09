<?php session_start(); ?>
<?php include dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'db_connection.php'; ?>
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
            </div>
            <div class="left-column-start">
                <div class="left-menu">
                    <div class="left-sticky-menu">
                        
                        <nav class="left-menu-nav">
                            <div class="left-menu-header">
                            <h3>Contents</h3>
                        </div>
                            <ul class="left-menu-list">
                                <?php
                                // Fetch all recipes from the database and display them as links in the left menu
                                $result = $conn->query('SELECT URL, Title FROM recipe_website.recipes');
                                if ($result) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<li><a href="template.php?url=' . htmlspecialchars($row['URL']) . '">' . htmlspecialchars($row['Title']) . '</a></li>';
                                    }
                                }
                                ?>
                                <li><a href="template.php?url=classic-fluffy-pancakes">classic-fluffy-pancakes</a></li>
                            </ul>
                        </nav>
                    </div>
                </div><!-- Close left-menu -->
            </div><!-- Close left-column-start -->
            <div class="content-container">
                <main class="main-content">
                    <header class="description-header">
		                <h1>Index</h1>
	                </header>
                    <div class="sub-header-content">
                        <div class="right-sidebar-container">
                            <!-- Image placeholder -->
                            <h3>Under construction</h3>
                        </div><!-- Close right-sidebar-container -->
                        <div class="text-content">
                            <div class="index-intro">
                                <p>
                                    Welcome to the index page. Here 
                                    you can find links to all the pages 
                                    created so far.
                                </p>
                            </div>
                            <div class="index-content">
                                <h2>Pages created so far</h2>
                                <ul id="ingredients">
                                    <li><a href="stove-top-heat-levels.php">Stove Top Heat Levels</a></li>
                                    <li><a href="index.php">Index</a></li>
                                    <li><a href="template.php?url=classic-fluffy-pancakes">Template</a></li>
                                    <li><a href="roux.php">Roux</a></li>
                                    <li><a href="mac_n_cheese_recipe.php">Mac and Cheese Recipe</a></li>
                                </ul>
                            </div><!-- Close index-content -->
                        </div> <!-- Close text-content -->
                        <div class="recipe-instructions">
                            <h2>TODO:</h2>
                            <ul id="instructions">
                                <li>Add a search bar to the header</li>
                                <li>Add a footer to the page</li>
                                <li>Add images to all pages</li>
                                <li>Add search bar to index page</li>
                                <li>Add logo to all pages</li>
                                <li>Improve mobile responsiveness</li>
                                <li>Define Scope</li>
                                <li>Prevent feature creep</li>
                                <li>Create a "sorry, this page is not ready" template</li>
                            </ul>
                        </div>
                    </div> <!-- Close sub-header-content -->
                </main>
            </div><!-- Close content-container -->
            
            
            
            
            
        </div><!-- Close page-container-inner -->
        </div><!-- Close page-container -->
    </div><!-- Close page-container-outer -->



    <div class="footer-container">
                <?php include dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php'; ?>
    </div><!-- Close footer-container -->
</body>
</html>
