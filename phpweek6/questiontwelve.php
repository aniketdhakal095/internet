<!DOCTYPE html>
<html>
<head>
	<title>rectangle user</title>
</head>
<body>
<?php
function calculate_rectangle_area($length, $width) {
    $area = $length * $width;
    return "A rectangle of length $length and width $width has an area of $area.";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $length = $_POST['length'];
    $width = $_POST['width'];
    $result = calculate_rectangle_area($length, $width);
    echo $result;
} else {
    echo '<form method="post" action="">';
    echo '<p>Please enter the values of the length and width of your rectangle.</p>';
    echo '<label for="length">Length:</label>';
    echo '<input type="text" name="length" id="length">';
    echo '<br>';
    echo '<label for="width">Width:</label>';
    echo '<input type="text" name="width" id="width">';
    echo '<br>';
    echo '<input type="submit" value="Calculate">';
    echo '</form>';
}
?>
</body>
</html>