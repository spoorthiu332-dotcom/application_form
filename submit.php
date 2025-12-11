<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>✅ Application Received!</h1>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($_POST['fullname']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($_POST['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($_POST['phone']); ?></p>
    <p><strong>Course:</strong> <?php echo htmlspecialchars($_POST['course']); ?></p>
    <p><strong>About You:</strong> <?php echo nl2br(htmlspecialchars($_POST['about'])); ?></p>
    <a href="index.html" class="btn">🔙 Back to Form</a>
  </div>
</body>
</html>