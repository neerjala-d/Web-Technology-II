<?php
$person = array(
    "Name"    => "Nirjala",
    "Address" => "Kathmandu, Nepal",
    "Email"   => "nargisala@example.com",
    "Phone"   => "+977-9800000000",
    "Website" => "https://example.com"
);
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        table { width: 50%; border-collapse: collapse; font-family: Arial; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Student Profile</h2>
    <table>
        <tr>
            <th>Field</th>
            <th>Details</th>
        </tr>
        <?php foreach ($person as $field => $details): ?>
            <tr>
                <td><strong><?php echo $field; ?></strong></td>
                <td><?php echo $details; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>