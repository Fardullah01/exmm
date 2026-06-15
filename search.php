<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Panel</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; padding: 2rem; margin: 0; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { color: #111827; margin-top: 0; }
        .search-form { display: flex; gap: 10px; margin-bottom: 2rem; }
        input[type="text"] { flex: 1; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; outline: none; }
        input[type="text"]:focus { border-color: #3b82f6; }
        input[type="submit"] { padding: 0.75rem 1.5rem; background: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; transition: background 0.3s; }
        input[type="submit"]:hover { background: #059669; }
        .result-card { background: #f9fafb; padding: 1rem; border-left: 4px solid #3b82f6; border-radius: 4px; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .result-title { font-weight: bold; color: #374151; margin-bottom: 0.5rem; }
        .result-details { color: #6b7280; font-size: 0.95rem; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student / Class Search</h2>
        <form method="GET" class="search-form">
            <input type="text" name="search_query" placeholder="Enter Student Name or Class Name...">
            <input type="submit" value="Search">
        </form>

        <?php
        if(isset($_GET['search_query'])){
            $search = $_GET['search_query'];

            // Vulnerable Query: SQL Injection-এর জন্য
            $query = "SELECT * FROM records WHERE name='$search' OR class_name='$search'";
            
            echo "<h4 style='color: #4b5563;'>Search Results:</h4>";
            $result = mysqli_query($conn, $query) or die("<div style='color:red;'>SQL Error: " . mysqli_error($conn) . "</div>");

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='result-card'>";
                    echo "<div class='result-title'>Name/Class: " . $row['name'] . " (" . $row['class_name'] . ")</div>";
                    echo "<div class='result-details'>" . $row['details'] . "</div>";
                    echo "</div>";
                }
            } else {
                echo "<div style='color: #6b7280;'>No records found.</div>";
            }
        }
        ?>
    </div>
</body>
</html>