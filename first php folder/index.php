<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <h1>Learning PHP</h1>

    <h2>Username form</h2>
    <form action="" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Enter username" > 
        <button type="submit">Submit</button>
    </form>
    <br>

    <?php
        echo "Hello Students<br>";

        //declare a variable
        $name = "John Doe";
        $age= 25;
        $price= 1000;

        echo $name . "<br>";
        echo $age . "<br>";

        //handling form submission
        $username = $_POST["username"];
        echo $username;
        
  //control statements  
$age =17;

if($age >= 18){
    echo "Age is." ,$age .". This is an adult";
} else {
    echo "You is a minor.";
}

    
    ?>


</body>
</html>