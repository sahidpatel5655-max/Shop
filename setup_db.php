<?php
$host = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS sports_shop";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully\n";
} else {
    die("Error creating database: " . $conn->error . "\n");
}

// Select database
$conn->select_db("sports_shop");

// Import SQL file
$sqlFile = 'database.sql';
if (file_exists($sqlFile)) {
    $sqlContent = file_get_contents($sqlFile);

    // Split SQL by semicolon to execute queries one by one
    // Note: This is a simple splitter and might break on semicolons inside strings, 
    // but for our specific schema it should be fine.
    $queries = explode(';', $sqlContent);

    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            if ($conn->query($query) === TRUE) {
                // Success
            } else {
                echo "Error executing query: " . $conn->error . "\n";
            }
        }
    }
    echo "Tables imported successfully\n";
} else {
    echo "Error: database.sql not found\n";
}

$conn->close();
?>