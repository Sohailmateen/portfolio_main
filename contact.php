<!-- contact.html with backend integration -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact | Sohail Mateen</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">
  <nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-blue-600">Sohail Mateen</h1>
      <ul class="flex space-x-6">
        <li><a href="index.html" class="hover:text-blue-500">Home</a></li>
        <li><a href="skills.html" class="hover:text-blue-500">Skills</a></li>
        <li><a href="projects.html" class="hover:text-blue-500">Projects</a></li>
        <li><a href="contact.html" class="text-blue-500 font-semibold">Contact</a></li>
      </ul>
    </div>
  </nav>

  <section class="py-16">
    <div class="container mx-auto px-6">
      <h2 class="text-3xl font-bold mb-8 text-center">Get in Touch</h2>
      <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <form action="contact.php" method="POST" class="space-y-6">
          <div>
            <label for="name" class="block font-semibold mb-2">Name</label>
            <input type="text" id="name" name="name" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="email" class="block font-semibold mb-2">Email</label>
            <input type="email" id="email" name="email" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="message" class="block font-semibold mb-2">Message</label>
            <textarea id="message" name="message" rows="5" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
          </div>
          <button type="submit" class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg shadow hover:bg-blue-700 transition">Send Message</button>
        </form>
      </div>
    </div>
  </section>

  <footer class="bg-gray-900 text-gray-300 py-6">
    <div class="container mx-auto px-6 flex justify-between items-center">
      <p>&copy; 2025 Sohail Mateen. All rights reserved.</p>
      <div class="space-x-4">
        <a href="#" class="hover:text-white">LinkedIn</a>
        <a href="#" class="hover:text-white">GitHub</a>
        <a href="#" class="hover:text-white">Twitter</a>
      </div>
    </div>
  </footer>
</body>
</html>

<!-- contact.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "sohailmateen001@gmail.com"; // Replace with your email
    $subject = "New Contact Form Submission";
    $body = "Name: $name\nEmail: $email\nMessage:\n$message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "<p style='text-align:center;'>Message sent successfully!</p>";
    } else {
        echo "<p style='text-align:center;color:red;'>Failed to send message.</p>";
    }
}
?>
