
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vote</title>
    <link rel = "stylesheet" href = "styles.css">
</head>
<body>
    <div class =  "container">
    <?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['voter_id'])) {
    $voter_id = $_SESSION['voter_id'];
    $candidate_id = $_POST['candidate_id']; // Make sure this field exists in your form

    // Validate and sanitize the data (you can use prepared statements for security)

    $checkVote = $conn->query("SELECT * FROM Votes WHERE voter_id = $voter_id");

    if ($checkVote->num_rows == 0) {
        // Properly escape and quote the values in your query
        $sql = "INSERT INTO Votes (voter_id, candidate_id) VALUES ('$voter_id', '$candidate_id')";
        
        if ($conn->query($sql) === TRUE) {
            echo "Vote recorded successfully!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "You have already voted!";
    }
}
?>
    </div>
    
</body>
</html>


