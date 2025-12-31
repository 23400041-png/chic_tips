<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Book Appointment - Chic Tips</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Nunito&display=swap" rel="stylesheet">
</head>
<body>
  <!-- Navigation -->
  <nav>
    <h1 class="logo">💅 Chic Tips</h1>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="book.php">Book Appointment</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>

  <!-- Booking Form -->
  <section class="banner">
    <h2>✨ Book Your Nail Appointment ✨</h2>

    <?php

    if (isset($_POST['submit'])) {
        $name    = $_POST['name'];
        $email   = $_POST['email'];
        $phone   = $_POST['phone'];
        $service = $_POST['service'];
        $date    = $_POST['date'];
        $time    = $_POST['time'];

        $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, service, date, time) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $phone, $service, $date, $time);

        if ($stmt->execute()) {
            echo "<p style='color:green;font-weight:bold;'>✨ Appointment booked successfully! ✨</p>";
        } else {
            echo "<p style='color:red;'>❌ Something went wrong. Please try again.</p>";
        }
        $stmt->close();
    }

    // Auto-select service if passed in URL
    $selectedService = isset($_GET['service']) ? $_GET['service'] : '';
    ?>

    <form method="POST" class="contact-form" style="
    margin-left: 500px;
    margin-right: 250px;
    ">
      <input type="text" name="name" placeholder="Your Name" required style=
      "padding-right: 0px"><br>
      <input type="email" name="email" placeholder="Your Email" required style=
      "padding-right: 0px"><br>
      <input type="text" name="phone" placeholder="Phone Number" required style=
      "padding-right: 0px"><br>

      <select name="service" required>
        <option value="">-- Select Service --</option>
        <option value="Manicure" <?php if($selectedService=="Manicure") echo "selected"; ?>>Manicure</option>
        <option value="Pedicure" <?php if($selectedService=="Pedicure") echo "selected"; ?>>Pedicure</option>
        <option value="Gel Polish" <?php if($selectedService=="Gel Polish") echo "selected"; ?>>Gel Polish</option>
        <option value="Nail Art" <?php if($selectedService=="Nail Art") echo "selected"; ?>>Nail Art</option>
      </select><br>

      <input type="date" name="date" required style=
       "padding-right: 0px"><br>
      <input type="time" name="time" required style=
       "padding-right: 0px"><br>
      <button type="submit" name="submit">Book Now</button>
    </form>
  </section>
</body>
</html>
