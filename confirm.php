<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm.PHP</title>
    <link rel="stylesheet" type="text/css" href="styles/main.css"/>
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
                $message = '';
                $messageClass = '';

                if ($_SERVER["REQUEST_METHOD"] == "POST" )
                {
                    $name  = trim($_POST["name"] ?? '');
                    $email = trim($_POST["email"] ?? '');
                    $body  = trim($_POST["message"] ?? '');

                    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

                    $errors = [];
                    if ($name === '')  { $errors[] = 'Name is required.'; }
                    if ($email === '') { $errors[] = 'Email is required.'; }
                    if ($body === '')  { $errors[] = 'Message is required.'; }

                    if (!empty($errors)) {
                        $message = implode('<br>', $errors);
                        $messageClass = 'error';
                        echo '<p class="' . $messageClass . '">' . $message . '</p>';
                    }
                    else {
                        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
                        $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
                        $safeBody = htmlspecialchars($body, ENT_QUOTES, 'UTF-8');
                        $message = 'Thank you ' . $safeName . '. or ' . $safeEmail '. We received your message: ' . $safeBody;
                        $messageClass = 'success';
                        echo '<p class="' . $messageClass . '">' . $message . '</p>';
                    }
                }
            ?>
    </main>

    <footer>
    </footer>
</body>
</html>