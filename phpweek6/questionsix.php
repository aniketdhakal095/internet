<!DOCTYPE html>
<html>
<head>
	<title>Favorite City Form</title>
</head>
<body>
	<?php
		if(isset($_POST['submit'])) {
			$city = $_POST['city'];
			echo "Your favorite city is $city.";
		} else {
			echo '<form method="post" action="">';
			echo '<label for="city">What is your favorite city?</label>';
			echo '<input type="text" name="city" id="city">';
			echo '<input type="submit" name="submit" value="Submit">';
			echo '</form>';
		}
	?>
</body>
</html>