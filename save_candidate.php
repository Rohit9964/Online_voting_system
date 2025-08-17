
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote</title>
    <link rel="stylesheet" href="styles.css"><!--  Link to your CSS file -->
</head>
<body>
    <div class = container>
    <?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $candidate_id = $_POST['candidate_id'];
    $name = $_POST['name'];
    $party = $_POST['party'];
    $constituency = $_POST['constituency'];

    // TODO: Validate and sanitize the data as needed

    // Save the candidate information to your database
    // Example: Insert into the 'candidates' table
    // Replace the following lines with your actual database connection and query
    // $conn = new mysqli('localhost', 'username', 'password', 'your_database');
    $sql = "INSERT INTO candidates (candidate_id , name, party, constituency) VALUES ('$candidate_id', '$name', '$party', '$constituency')";
    if ($conn->query($sql) === TRUE) {
        echo "Candidate information saved successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the database connection
    $conn->close(); 
}
?>
</div>
    
</body>
</html>
