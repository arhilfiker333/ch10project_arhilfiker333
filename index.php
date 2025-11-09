<!--Aiden Hilfiker - 11/09/25*/-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Building a Dynamic Form with PHP</title>
    <link rel="stylesheet" type="text/css" href="styles/main.css"/>
    <link rel="stylesheet" type="text/css" href="styles/print.css" media="print"/>
    <script src="scripts/form-validation.js" defer></script>
</head>
<body>
    <header>
        <h1>Building a Dynamic Form with PHP</h1>
    </header>
    <main>
            <p>
                Aiden Hilfiker
            </p>
            <p>
                11/09/25
            </p>
    <form action="confirm.php" method="post">
        <label for="fname">First Name:</label>
        <input type="text" id="fname" name="fname" /><br>
        <input type="text" id="lname" name="lname" /><br>
        <input type="text" id="lname" name="lname" /><br>
        <input type="submit" value="Submit" />
    </form>
    </main>
    <footer>
    </footer>
</body>
</html>