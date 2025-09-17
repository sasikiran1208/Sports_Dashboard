<?php
// Sasi kiran kodali
//PHP assignment
// section 02


// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "football_db";

// Establish connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for successful connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Footballer Search</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        h1 {
            font-weight: bold;
            font-size: 28px;
        }
        form {
            margin-top: 20px;
            margin-bottom: 20px;
        }
        label {
            font-size: 18px;
        }
        #player_name {
            padding: 5px;
            font-size: 16px;
            margin-left: 10px;
        }
        #submit {
            padding: 5px 10px;
            font-size: 16px;
            margin-left: 10px;
            cursor: pointer;
            border:none;
            border-radius:5px;
        }
        #submit:hover{
            background-color:green;
        }
        .result {
            margin-top: 20px;
           background-color:white;
           max-width:300px;
           border-radius:10px;
           border-color:black;
          
        }
        .result h2 {
            margin-top:20px;
            margin-bottom: 10px;
            background-color:#B2BEB5; 
            border-top: 5px solid black; 
            border-bottom: 5px solid black;  
            text-align:center;
            
        }
        .result p {
            font-size: 18px;
            margin-left:5px;
            border-bottom:2px dotted black;
        }
         .sub-head{
            background-color:#7393B3;
            border-bottom: 4px solid black; 
            border-left: 2px solid black; 
            border-right: 2px solid black; 
        }
        .error {
            color: red;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h1>Search for a Football Player</h1>

<form method="POST" action="">
    <label for="player_name">Enter Player Name:</label>
    <input type="text" id="player_name" name="player_name" required>
    <input type="submit" value="Search" id="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($conn->real_escape_string($_POST['player_name']));

    $sql = "SELECT name, country, club, goals FROM footballers WHERE name LIKE '%$name%'";
    $result = $conn->query($sql);
?>
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class='result'>
                <div class='sub-head'>
                    <h2>Player Details</h2>
                    <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
                    <p><strong>Country:</strong> <?= htmlspecialchars($row['country']) ?></p>
                    <p><strong>Club:</strong> <?= htmlspecialchars($row['club']) ?></p>
                    <p><strong>Goals Scored:</strong> <?= htmlspecialchars($row['goals']) ?></p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class='error'>Wrong player name. Please try again.</div>
    <?php endif; ?>
<?php } ?>


</body>
</html>
