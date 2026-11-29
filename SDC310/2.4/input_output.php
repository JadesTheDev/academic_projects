<html>

<head>
    <title>Jade Powell Wk 2 Performance Assessment</title>
</head>

<body>
    <form method="POST">
        <h3>Enter your name: <input type="text" name="name"></h3>
        <h3>Enter your birthdate: <input type="text" name="birthdate"></h3>
        <h3>Enter your favorite color: <input type="text" name="color"></h3>
        <h3>Enter your favorite place to visit: <input type="text" name="place"></h3>
        <h3>Enter your nickname: <input type="text" name="nickname"></h3>
        <input type="submit" value="Submit Values">
    </form>

    <?php
        // Declare and initialize variables
        $name = '';
        $birthdate = '';
        $color = '';
        $place = '';
        $nickname = '';

        // Retrieve submitted form values
        if (isset($_POST['name']))
            $name = $_POST['name'];

        if (isset($_POST['birthdate']))
            $birthdate = $_POST['birthdate'];

        if (isset($_POST['color']))
            $color = $_POST['color'];

        if (isset($_POST['place']))
            $place = $_POST['place'];

        if (isset($_POST['nickname']))
            $nickname = $_POST['nickname'];

        // Display results after form submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // Display name
            if (strlen(trim($name)) > 0)
                echo "<h3>The name you entered is: " . htmlspecialchars($name) . "</h3>";
            else
                echo "<h3>You didn't enter a name!</h3>";

            // Display birthdate
            if (strlen(trim($birthdate)) > 0)
                echo "<h3>The birthdate you gave is: " . htmlspecialchars($birthdate) . "</h3>";
            else
                echo "<h3>You didn't enter a birthdate!</h3>";

            // Display favorite color
            if (strlen(trim($color)) > 0)
                echo "<h3>You said your favorite color is: " . htmlspecialchars($color) . "</h3>";
            else
                echo "<h3>You didn't enter a favorite color!</h3>";

            // Display favorite place
            if (strlen(trim($place)) > 0)
                echo "<h3>You said your favorite place is: " . htmlspecialchars($place) . "</h3>";
            else
                echo "<h3>You didn't enter a favorite place!</h3>";

            // Display nickname
            if (strlen(trim($nickname)) > 0)
                echo "<h3>You said your nickname is: " . htmlspecialchars($nickname) . "</h3>";
            else
                echo "<h3>You didn't enter a nickname!</h3>";
        }

    ?>
</body>

</html>