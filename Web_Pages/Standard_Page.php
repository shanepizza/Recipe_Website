<?php session_start(); ?>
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
            
                </div><!-- Close sitenotice-container -->
                
                <div class="left-column-start">
                    <div class="left-menu">
                        <div class="left-sticky-menu">
                        
                            <nav class="left-menu-nav">
                                
                                <div class="left-menu-header">
                                <h3>Contents</h3>
                                </div>
                                
                                <ul class="left-menu-list">
                                    <li><a href="#">Table of Contents</a></li>
                                    <li><a href="#">TODO</a></li>
                                    <li><a href="#">Substitutions</a></li>
                                    <li><a href="#">Variations</a></li>
                                </ul>

                            </nav>
                        </div><!-- Close left-sticky-menu -->
                    </div><!-- Close left-menu -->
                </div><!-- Close left-column-start -->
            
                <div class="content-container">
                
                    <main class="main-content">
                        <header class="description-header">
                            <h1>Index</h1>
                        </header>
                        
                        <div class="sub-header-content">
                            <div class="right-sidebar-container">
                                <h3>Under construction</h3>
                                <!-- Image placeholder -->
                            </div><!-- Close right-sidebar-container -->
                            
                            <div class="text-content">
                                <div class="index-intro">
                                
                            
                                </div><!-- Close index-intro -->
                                
                                <div class="index-content">
                                
                            
                                </div><!-- Close index-content -->
                            </div> <!-- Close text-content -->
                            
                            
                            <div class="recipe-instructions">
                                <ul id="instructions">
                                    <!-- Instructions will go here -->
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                </ul>
                            </div><!-- Close recipe-instructions -->
                        </div> <!-- Close sub-header-content -->
                    </main>
                </div><!-- Close content-container -->
            </div><!-- Close page-container-inner -->
        </div><!-- Close page-container -->
    

        <!-- put a footer here -->
        <div class="footer-container">
            <!-- include the footer file here -->
            <?php include dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php'; ?>
        </div>
    </body>
</html>