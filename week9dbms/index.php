<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="contactus.css" />
    <title>Document</title>
  </head>
  <body>
    <div class="contactus">
      <h1>Contact Us</h1>
      <form method='POST' action='formsubmit.php'>
        <label for="EmpID">EmpID:</label>
        <input type="text" id="EmpID" maxlength="5" name="empid" />

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required />

        <label for="Address">Address:</label>
        <input type="text" id="Address" name="address" required />

        <label for="Email">Email:</label>
        <input type="email" id="email" name="email" required />
        <input type="submit" value="Submit" />
      </form>
    </div>
  </body>
</html>