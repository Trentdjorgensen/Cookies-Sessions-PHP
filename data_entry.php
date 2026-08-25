<?php
    // Start the session
    session_start();

    // Give the session entry an initial value
    if (!isset($_SESSION["user"])) {
        $_SESSION["user"] = "No Entry";
    }

    // If the user is setting the user name,
    // store it in the session
    if (isset($_POST["user"])) {
        $_SESSION["user"] = $_POST["user"];
    }

    // Give birthday an initial value
    if (!isset($_SESSION["date"])) {
        $_SESSION["date"] = "";
    }

    // If the user is setting the birthday,
    // store it in the session
    if (isset($_POST["date"])) {
        $_SESSION["date"] = $_POST["date"];
    }
?>

<html>
    <head>
        <title>Week5 PA - Trejor6927</title>
    </head>

    <body>
        <h2>Store a Name in a Cookie and Birthday in the Session</h2>

        <form method="POST">
            <h3>
                Name:
                <input type="text" name="user"
                    value="<?php echo $_SESSION['user']; ?>"/>

                <br><br>

                Date of Birth:
                <input type="date" name="date"
                    value="<?php echo $_SESSION['date']; ?>"/>
            </h3>

            <input type="submit" value="Submit"/>
        </form>

        <br>

        <a href="data_display.php">Show Session Value Page</a>
    </body>
</html>