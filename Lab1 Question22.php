<?php
$si = "";
$total = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p = $_POST['principal'];
    $t = $_POST['time'];
    $r = $_POST['rate'];

    $si = ($p * $t * $r) / 100;
    $total = $p + $si;
}
?>
<!DOCTYPE html>
<html>
<body>
    <form method="POST">
        Principal Amount: <input type="number" step="any" name="principal" required><br>
        Time (Years): <input type="number" step="any" name="time" required><br>
        Rate (%): <input type="number" step="any" name="rate" required><br>
        <input type="submit" value="Calculate Interest">
    </form>
    <?php if ($si !== ""): ?>
        <p>Simple Interest: <?php echo $si; ?></p>
        <p>Total Amount: <?php echo $total; ?></p>
    <?php endif; ?>
</body>
</html>