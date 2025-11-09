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

            <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST" )
                {
                    trim($name = $_POST["name"]);
                    trim($email = $_POST["email"]);
                    trim($message = $_POST["message"]);
                }
            ?>
    </main>
    <footer>
    </footer>
</body>
</html>