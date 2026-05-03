<?php
include 'db.php';
$error = '';
$message = '';

if (isset($_POST['register'])) {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  if ($name === '' || $email === '' || $password === '') {
    $error = 'Please fill in all fields.';
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO users(name, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);

    if (mysqli_stmt_execute($stmt)) {
      $message = 'Registration successful! You can now login.';
    } else {
      $error = 'Unable to register. That email may already be in use.';
    }

    mysqli_stmt_close($stmt);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Animated Register | Task3</title>
  <style>
    :root {
      color-scheme: dark;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      background: radial-gradient(circle at top left, rgba(236, 72, 153, 0.2), transparent 22%),
                  radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.18), transparent 24%),
                  #08101f;
      overflow: hidden;
    }

    .page-glow {
      position: absolute;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(circle at 25% 20%, rgba(236, 72, 153, 0.18), transparent 18%),
                  radial-gradient(circle at 80% 80%, rgba(59, 130, 246, 0.16), transparent 24%);
      animation: glowShift 14s ease-in-out infinite;
    }

    .auth-card {
      position: relative;
      width: min(420px, calc(100vw - 40px));
      padding: 42px 36px 32px;
      border-radius: 28px;
      background: rgba(14, 24, 52, 0.88);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 32px 90px rgba(0, 0, 0, 0.32);
      backdrop-filter: blur(18px);
      animation: float 6s ease-in-out infinite;
      z-index: 1;
    }

    h1 {
      margin: 0 0 22px;
      font-size: 2rem;
      letter-spacing: -0.05em;
      color: #f8fafc;
    }

    .field {
      display: grid;
      gap: 12px;
      margin-bottom: 18px;
    }

    input {
      width: 100%;
      padding: 15px 16px;
      border-radius: 16px;
      border: 1px solid rgba(255, 255, 255, 0.12);
      background: rgba(255, 255, 255, 0.05);
      color: #f8fafc;
      font-size: 0.96rem;
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    input:focus {
      border-color: #fb7185;
      box-shadow: 0 0 0 4px rgba(251, 113, 133, 0.12);
      transform: translateY(-1px);
    }

    button {
      width: 100%;
      padding: 14px 18px;
      border: none;
      border-radius: 16px;
      color: #0f172a;
      font-size: 1rem;
      font-weight: 700;
      background: linear-gradient(135deg, #f472b6 0%, #60a5fa 100%);
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 18px 40px rgba(96, 165, 250, 0.18);
    }

    .helper {
      margin: 20px 0 0;
      text-align: center;
      color: #cbd5e1;
      font-size: 0.95rem;
    }

    .helper a {
      color: #93c5fd;
      text-decoration: none;
      font-weight: 600;
    }

    .message {
      margin: 12px 0 0;
      color: #d1fae5;
      background: rgba(34, 197, 94, 0.12);
      border: 1px solid rgba(34, 197, 94, 0.2);
      padding: 12px 14px;
      border-radius: 14px;
      font-size: 0.95rem;
    }

    .error {
      margin: 12px 0 0;
      color: #fecaca;
      background: rgba(248, 113, 113, 0.1);
      border: 1px solid rgba(248, 113, 113, 0.18);
      padding: 12px 14px;
      border-radius: 14px;
      font-size: 0.95rem;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    @keyframes glowShift {
      0%, 100% { transform: translate(0, 0); }
      50% { transform: translate(16px, -12px); }
    }
  </style>
</head>
<body>
  <div class="page-glow"></div>
  <div class="auth-card">
    <h1>Create account</h1>

    <?php if ($message): ?>
      <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="field">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit" name="register">Register</button>
    </form>

    <p class="helper">Already have an account? <a href="login.php">Sign in</a></p>
  </div>
</body>
</html>