<?php
// check-connection.php
include 'config.php';

echo "<h2>Check Database Connection</h2>";

if ($conn && $conn->connect_error) {
    echo "❌ Database connection failed: " . $conn->connect_error;
} elseif ($conn) {
    echo "✅ Database connected successfully!<br>";
    
    // Test query
    $result = $conn->query("SELECT COUNT(*) as total FROM photos");
    if ($result) {
        $count = $result->fetch_assoc()['total'];
        echo "✅ Total photos in database: " . $count . "<br>";
    } else {
        echo "❌ Query failed: " . $conn->error . "<br>";
    }
    
    // Check table structure
    echo "<h3>Table Structure:</h3>";
    $result = $conn->query("DESCRIBE photos");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            echo "📋 " . $row['Field'] . " - " . $row['Type'] . "<br>";
        }
    } else {
        echo "❌ Table 'photos' might not exist<br>";
    }
    
} else {
    echo "❌ Connection variable is null";
}

if ($conn) {
    $conn->close();
}
?>