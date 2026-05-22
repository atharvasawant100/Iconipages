<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="index.css">
</head>
<body>

<div class="container">
    <h2>Contact Us</h2>

    <!-- Contact Form -->
    <form action="submit.php" method="POST">
        
        <!-- Name -->
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="Name" placeholder="Enter your name" required>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="Email" placeholder="Enter your email" required>
        </div>

        <!-- Message -->
        <div class="form-group">
            <label>Message</label>
            <textarea name="Message" rows="5" placeholder="Enter your message" required></textarea>
        </div>

        <!-- Button -->
        <button type="submit">Send Message</button>
    </form>
</div>

</body>
</html>