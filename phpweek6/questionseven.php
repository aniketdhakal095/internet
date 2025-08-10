<!DOCTYPE html>
<html>
<head>
	<title>Poem by Day</title>
</head>
<body>
<?php
	if(isset($_POST['submit'])) {
		$day = $_POST['day'];
		if($day == 'Monday') {
			echo 'Laugh on Monday, laugh for danger.';
		} elseif($day == 'Tuesday') {
			echo 'Laugh on Tuesday, smile at a stranger.';
		} elseif($day == 'Wednesday') {
			echo 'Laugh on Wednesday, laugh for a letter.';
		} elseif($day == 'Thursday') {
			echo 'Laugh on Thursday, something better.';
		} elseif($day == 'Friday') {
			echo 'Laugh on Friday, laugh for sorrow.';
		} elseif($day == 'Saturday') {
			echo 'Laugh on Saturday, joy tomorrow.';
		} else {
			echo 'Please enter a valid day of the week.';
		}
	} else {
		echo '<form method="post" action="">';
		echo '<label for="day">Enter a day of the week:</label>';
		echo '<input type="text" name="day" id="day">';
		echo '<input type="submit" name="submit" value="Submit">';
		echo '</form>';
	}
?>
</body>
</html>