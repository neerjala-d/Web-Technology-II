<?php
$student = array(
    "symbol_no" => "1024/22",
    "name"      => "Nirjala",
    "program"   => "BIM 4th Semester",
    "marks"     => array(
        "Web Technology II" => 82,
        "Database Management System" => 75,
        "Operating System" => 68,
        "Software Engineering" => 80,
        "Business Statistics" => 70
    )
);

$totalMarks = 0;
$maxMarksPerSubject = 100;
$subjectCount = count($student['marks']);
$isPassed = true;

foreach ($student['marks'] as $subject => $mark) {
    $totalMarks += $mark;
    if ($mark < 40) {
        $isPassed = false;
    }
}

$grandTotal = $subjectCount * $maxMarksPerSubject;
$percentage = ($totalMarks / $grandTotal) * 100;
$result = $isPassed ? "PASS" : "FAIL";
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        table { width: 60%; border-collapse: collapse; font-family: Arial; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background-color: #e0e0e0; }
    </style>
</head>
<body>
    <h2>Academic Marksheet</h2>
    <p><strong>Symbol No:</strong> <?php echo $student['symbol_no']; ?><br>
       <strong>Name:</strong> <?php echo $student['name']; ?><br>
       <strong>Program:</strong> <?php echo $student['program']; ?></p>
    <table>
        <tr>
            <th>Subject</th>
            <th>Full Marks</th>
            <th>Pass Marks</th>
            <th>Obtained Marks</th>
        </tr>
        <?php foreach ($student['marks'] as $subject => $mark): ?>
            <tr>
                <td style="text-align: left;"><?php echo $subject; ?></td>
                <td>100</td>
                <td>40</td>
                <td><?php echo $mark; ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" style="text-align: right;"><strong>Total Marks</strong></td>
            <td><strong><?php echo $totalMarks . " / " . $grandTotal; ?></strong></td>
        </tr>
        <tr>
            <td colspan="3" style="text-align: right;"><strong>Percentage</strong></td>
            <td><strong><?php echo number_format($percentage, 2); ?>%</strong></td>
        </tr>
        <tr>
            <td colspan="3" style="text-align: right;"><strong>Result Status</strong></td>
            <td><strong><?php echo $result; ?></strong></td>
        </tr>
    </table>
</body>
</html>