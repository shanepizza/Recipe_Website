<?php
    //Turn each row of a CSV file into an associative array
    echo "beginning...\n";
    
    
    $filename = "HP_Chapters.csv";
    $file = fopen($filename, "r");

    if ($file === false) {
        die("Could not open $filename");
    }

    //set all the server variables for database connection
    $host = 'localhost';
    $port = '3307';
    $dbname = 'SUU_Assignments';
    $username = 'root';
    $password = '';
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname";
    
    
    echo "connecting to database...\n";
    try {
        $pdo = new PDO($dsn, $username, $password);
    } catch (PDOException $e) {
        die("Could not connect to the database $dbname :" . $e->getMessage());
    }



    //ignore the first row (header)
    $header = fgetcsv($file);
    echo "populating database...\n";
    while (($row = fgetcsv($file)) !== false) {
            $sqlquery = $pdo->prepare("INSERT INTO hp_chapters (book, book_number, chapters_overall, chapters_in_book, chapter_key, chapter_title, page_start, page_end) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"); 
            $sqlquery->bindValue(1, $row[0], PDO::PARAM_STR);
            $sqlquery->bindValue(2, $row[1], PDO::PARAM_INT);
            $sqlquery->bindValue(3, $row[2], PDO::PARAM_INT);
            $sqlquery->bindValue(4, $row[3], PDO::PARAM_INT);
            $sqlquery->bindValue(5, $row[4], PDO::PARAM_STR);
            $sqlquery->bindValue(6, $row[5], PDO::PARAM_STR);
            $sqlquery->bindValue(7, $row[6], PDO::PARAM_INT);
            $sqlquery->bindValue(8, $row[7], PDO::PARAM_INT);
            try {
                $sqlquery->execute();
             } catch (PDOException $e) {
                 echo "Error: " . $e->getMessage();
             } 
        }
    echo "database population complete.\n";
    fclose($file);
    echo "file closed.\n";
?>