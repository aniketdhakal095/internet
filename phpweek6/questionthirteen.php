
<!DOCTYPE html>
<html>
<head>
	<title>rectangle</title>
</head>
<body>
<?php
$json = '[
    {"name": "John Garg", "age": 15, "School": "Ahlcon Public School"},
    {"name": "Smith Soy", "age": 16, "School": "St.Marie School"},
    {"name": "Charle Rena", "age": 16, "School": "St.Columba School"}
]';
$data = json_decode($json, true);
echo '<table>';
echo '<tr><th>Name</th><th>Age</th><th>School</th></tr>';
foreach ($data as $person) {
    echo '<tr>';
    echo '<td>' . $person['name'] . '</td>';
    echo '<td>' . $person['age'] . '</td>';
    echo '<td>' . $person['school'] . '</td>';
    echo '</tr>';
}
echo '</table>';
?>
</body>
</html>