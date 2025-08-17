<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Election Results</h1>
        <?php
        include 'db.php';

        $sql = "SELECT Candidates.name, Candidates.party, COUNT(Votes.vote_id) as total_votes
                FROM Votes
                JOIN Candidates ON Votes.candidate_id = Candidates.candidate_id
                GROUP BY Candidates.candidate_id
                ORDER BY total_votes DESC";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo '<table>';
            echo '<tr><th>Candidate</th><th>Party</th><th>Votes</th></tr>';
            while ($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . $row["name"] . '</td>';
                echo '<td>' . $row["party"] . '</td>';
                echo '<td>' . $row["total_votes"] . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<p>No votes recorded.</p>';
        }
        ?>
    </div>
</body>
</html>
