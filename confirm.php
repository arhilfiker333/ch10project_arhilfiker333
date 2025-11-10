<!DOCTYPE html>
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
            //sets up default parameters for later
                $message = '';
                $messageClass = '';
            //checks for request
                if ($_SERVER["REQUEST_METHOD"] == "POST" )
                {
            //defines categories while trimming them to remove white space
                    $name  = trim($_POST["name"] ?? '');
                    $email = trim($_POST["email"] ?? '');
                    $body  = trim($_POST["message"] ?? '');
            //sanitizes email to remove unneeded characters
                    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
            //creates errors incase something is not filled out correctly
                    $errors = [];
                    if ($name === '')  { $errors[] = 'Name is required.'; }
                    if ($email === '') { $errors[] = 'Email is required.'; }
                    if ($body === '')  { $errors[] = 'Message is required.'; }
            //checks if paramater is empty and if it is, it prevents it, gives it the class error, and echos a message of it
                    if (!empty($errors)) {
                        $message = implode('<br>', $errors);
                        $messageClass = 'error';
                        echo '<div class="' . $messageClass . '">' . $message . '</div>';
                    }
            //if it is filled propery, converts it to utf-8 for security reasons, says thank you name and email, we recieved your message
                    else {
                        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
                        $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
                        $safeBody = htmlspecialchars($body, ENT_QUOTES, 'UTF-8');
                        $message = 'Thank you ' . $safeName . ' (' . $safeEmail . '). We received your message.';
                        $messageClass = 'success';
            //what displays last note
                        echo '<div class="' . $messageClass . '">' . $message . '</div>';
            //displays name, email, and message one last time
                        echo '<div class="' . $messageClass . '"><strong>Name:</strong> ' . $safeName . '</div>';
                        echo '<div class="' . $messageClass . '"><strong>Email:</strong> ' . $safeEmail . '</div>';
                        echo '<div class="' . $messageClass . '"><strong>Message:</strong> ' . $safeBody . '</div>';
                    }
                }
            ?>
    </main>

    <footer>
    </footer>
</body>
</html>