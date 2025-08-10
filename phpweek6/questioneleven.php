<!DOCTYPE html>
<html>
<head>
	<title>rectangle</title>
</head>
<body>
<?php
function calculateRectangleArea($width, $height) {
    $area = $width * $height;
    return "A rectangle of length $height and width $width has an area of $area.";
  }
  echo calculateRectangleArea(5, 10);
  ?>
</body>
</html>