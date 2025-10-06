<?php include'navbar.php';?>

<?php
// If the form is submitted, process the contact form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    
    // Here you would typically send the email or store the contact information in a database
    // For this example, we'll just output the form data for demonstration purposes.
    
    // For real-world use, you would use mail() or a service like PHPMailer for sending emails
   
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Car Spare Parts & Repairs</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            color: #333;
        }
        header {
            background: linear-gradient(135deg, #0d2c54, #2a456c);
            color: #fff;
            padding: 50px 20px;
            text-align: center;
            border-bottom: 4px solid #1a3a58;
        }
        header h1 {
            font-size: 3.5em;
            font-weight: 700;
            letter-spacing: 2px;
        }
        h2 {
            color: #333;
            text-align: center;
            font-size: 2.4em;
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 40px;
        }
        .container {
            width: 85%;
            max-width: 1100px;
            margin: 50px auto;
            background-color: #fff;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.15);
            border-radius: 10px;
            padding: 40px;
        }
        form {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
        }
        .input-group {
            flex: 1 1 45%;
            min-width: 250px;
        }
        .input-group label {
            font-size: 1.1em;
            font-weight: 600;
            color: #333;
        }
        .input-group input, .input-group textarea {
            width: 100%;
            padding: 15px;
            font-size: 1em;
            border: 2px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s ease-in-out;
        }
        .input-group input:focus, .input-group textarea:focus {
            border-color:rgb(51, 21, 219);
        }
        .input-group textarea {
            height: 150px;
        }
        .submit-btn {
            flex-basis: 100%;
            text-align: center;
        }
        .submit-btn input {
            background-color:rgb(51, 21, 219);
            color: white;
            padding: 15px 30px;
            font-size: 1.2em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .submit-btn input:hover {
            background-color:rgb(51, 21, 219);
        }
        .contact-info {
            text-align: center;
            margin-top: 50px;
        }
        .contact-info p {
            font-size: 1.2em;
            color: #555;
        }
        .contact-info a {
            color:hslrgb(51, 21, 219);
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }
        .contact-info a:hover {
            color:rgb(51, 21, 219);
        }
        footer {
            background-color: 
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
        }
        footer p {
            font-size: 1.1em;
            margin: 0;
        }
    </style>
</head>
<body>
    <header>
        <h1>Contact Us</h1>
    </header>

    <div class="container">
        <h2>We’d Love to Hear From You!</h2>

        <form action="contactus_tata.php" method="POST">
            <div class="input-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" placeholder="Your Name" required>
            </div>
            <div class="input-group">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="input-group">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" placeholder="Message Subject" required>
            </div>
            <div class="input-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" placeholder="Write your message here" required></textarea>
            </div>
            <div class="submit-btn">
                <input type="submit" value="Send Message">
            </div>
        </form>

        <div class="contact-info">
            <p>If you have urgent inquiries, please contact us directly:</p>
            <p><strong>Phone:</strong> +1 800-123-4567</p>
            <p><strong>Email:</strong> <a href="mailto:support@tatamotors.com">supportatamotors.com</a></p>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Car Parts & Repairs | All Rights Reserved</p>
    </footer>
</body>
</html>
