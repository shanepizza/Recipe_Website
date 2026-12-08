<?php
    //Set database connection variables
    $host = 'localhost';
    $port = '3307';
    $dbname = 'SUU_Assignments';
    $username = 'root';
    $password = '';
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname";
    
    
    //start connection
    try {
        $pdo = new PDO($dsn, $username, $password);
    } catch (PDOException $e) {
        die("Could not connect to the database $dbname :" . $e->getMessage());
    }


    //Query to use
    $sqlQuery = "SELECT * FROM hp_chapters";

    //Execute query
    $stmt = $pdo->query($sqlQuery);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //Display results as table
    echo "<table border='1'>";
    foreach ($results as $row) {
        echo "<tr><td>" . implode("</td><td>", $row) . "</td></tr>";
    }
    echo "</table>";
    //Close connection
    $pdo = null;
    








?>