<?php session_start(); ?>
<html>
    <head>
        <title>Week5 PA - Trejor56927</title>
    </head>

    <body>
        <h2>
            The Name in the Session is:
            <?php echo $_SESSION["user"] ?? "No user name set"; ?>
        </h2>

         <h2>
            The Birthday in the Session is:
            <?php echo $_SESSION["date"] ?? "No birthday set"; ?>
        </h2>

        <br>

        <a href="data_entry.php">Back to Session Example Page</a>
    </body>
</html>