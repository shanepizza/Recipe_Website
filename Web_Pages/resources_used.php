<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resources Used</title>
        <link rel="stylesheet" href="../css%20files/resources-used.css">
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
                
                
            
                <div class="content-container">
                
                    <main class="Full-width">
                        <style>
                            .main-content {
                                width: 100%;
                            }
                        </style>
                        <header class="description-header">
                            <h1>Resources Used</h1>
                        </header>
                        
                        <div class="Massive_image">
                            
                            <img src="../images/logo.svg" alt="Massive Image">
                            <!-- inline css -->
                            <style>
                                .Massive_image img {
                                    max-width: 100%;
                                    height: auto;
                                }
                            </style>
                            <!-- Image needs to be resized to fit the container -->

                        </div> <!-- Close Massive_image -->
                        
                        <div class="sub-header-content">
                            
                            <?php
                            $reportPaths = [
                                dirname(__DIR__) . DIRECTORY_SEPARATOR . 'Reports' . DIRECTORY_SEPARATOR . 'Most Recent Report.txt',
                            ];
                            $content = false;
                            foreach ($reportPaths as $filePath) {
                                if (is_file($filePath) && is_readable($filePath)) {
                                    $content = file_get_contents($filePath);
                                    if ($content !== false) {
                                        break;
                                    }
                                }
                            }
                            if ($content === false) {
                                echo 'No readable report found.';
                            } else {
                                foreach (preg_split('/\R/u', $content) as $paragraph) {
                                    $line = trim($paragraph);
                                    if ($line !== '') {
                                        // Short lines are section titles; long lines are body text
                                        $class = (mb_strlen($line) < 80) ? ' class="report-title"' : '';
                                        echo '<p' . $class . '>' . htmlspecialchars($paragraph, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                                    }
                                }
                            }
                            ?>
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