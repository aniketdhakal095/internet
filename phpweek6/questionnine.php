<!DOCTYPE html>
<html>
<head>
	<title>different cities</title>
</head>
<body>
<?php
    $cities = array(
        "Nepal" => "Kathmandu",
        "Japan" => "Tokyo",
        "Mexico" => "Mexico City",
        "USA" => "New York City",
        "India" => "Mumbai",
        "Korea" => "Seoul",
        "China" => "Shanghai",
        "Nigeria" => "Lagos",
        "Argentina" => "Buenos Aires",
        "Egypt" => "Cairo",
        "England" => "London"
    );
    
    if(isset($_POST['submit'])) {
        $selectedCity = $_POST['city'];
        $selectedCountry = array_search($selectedCity, $cities);
        echo $selectedCity . " is in " . $selectedCountry . ".";
    } else {
        echo '<form method="post" action="">';
        echo '<label for="city">Please choose a city:</label>';
        echo '<select name="city" id="city">';
        foreach($cities as $country => $city) {
            echo '<option value="' . $city . '">' . $city . '</option>';
        }
        echo '</select>';
        echo '<input type="submit" name="submit" value="Submit">';
        echo '</form>';
    }
    ?>
</body>
</html>