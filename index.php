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
        <nav>
        <ul>
            <li><a href=" ">Home</a></li>
            <li><a href=" "># About</a></li>
            <li><a href=" "># Contact</a></li>
        </ul>
    </nav>
    </header>
    <main>
        <section>
            <h2>Contact Form</h2>
            <span class="">Required input fields are highlighted in red.</span>
             <br /><br />
             
            <form action="#" method="post">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" class="required" required />
                    <br /><br />

                    <label for="email">Email Address:</label>
                    <input type="email" id="email" name="email" class="required" required />
                    <br /><br />

                    <label for="reason">Reason for contact</label>
                    <select id="reason" name="reason" class="required" required>
                        <option value="">The Options</option>
                        <option value="Option 1">Option 1</option>
                        <option value="Option 2">Option 2</option>
                        <option value="Option 3">Option 3</option>
                </select>
                <br />
                <br />
                <input type="button" id="submit-btn" value="Submit">
            </form>
            <p>Missing required fields: <span id="missing-count">3</span></p>
        </section>
        <section class="image-flex">
            <figure>
                <img src="media/Validation.png" alt="image 1" class="image-flex">
                <figcaption>Validation Image.</figcaption>
            </figure>
        </section>
    </main>
    <footer>
    </footer>
</body>
</html>