<?php
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $wins = $_POST['wins'];
    $draws = $_POST['draws'];
    $losses = $_POST['losses'];

    if ($wins < 0 || $draws < 0 || $losses < 0) {
        $msg = "Error: Input values cannot be negative!";
    } else {
        $totalGames = $wins + $draws + $losses;
        $totalPoints = ($wins * 3) + ($draws * 1) + ($losses * 0);
        $msg = "Total Games Played: $totalGames <br> Total Points: $totalPoints";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
    <form method="POST">
        Wins: <input type="number" name="wins" required><br>
        Draws: <input type="number" name="draws" required><br>
        Losses: <input type="number" name="losses" required><br>
        <input type="submit" value="Calculate Points">
    </form>
    <p><?php echo $msg; ?></p>
</body>
</html>