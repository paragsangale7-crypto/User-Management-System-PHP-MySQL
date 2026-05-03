<?php
session_start();
include 'db.php';
$error = '';

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = mysqli_prepare($conn, "SELECT name, password FROM users WHERE email = ?");
  mysqli_stmt_bind_param($stmt, 's', $email);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_bind_result($stmt, $name, $hash);
  mysqli_stmt_fetch($stmt);
  mysqli_stmt_close($stmt);

  if ($name && password_verify($password, $hash)) {
    $_SESSION['user'] = $name;
    header('Location: dashboard.php');
    exit;
  } else {
    $error = 'Invalid email or password.';
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Animated Login | Task3</title>
  <style>
    :root {
      color-scheme: dark;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #050b1a;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      background: radial-gradient(circle at top left, rgba(96, 165, 250, 0.3), transparent 28%),
                  radial-gradient(circle at bottom right, rgba(168, 85, 247, 0.22), transparent 30%),
                  #050b1a;
      overflow: hidden;
    }

    .page-glow {
      position: absolute;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(circle at 10% 10%, rgba(96, 165, 250, 0.16), transparent 18%),
                  radial-gradient(circle at 90% 80%, rgba(168, 85, 247, 0.14), transparent 22%);
      animation: glowShift 12s ease-in-out infinite;
    }

    .auth-card {
      position: relative;
      width: min(420px, calc(100vw - 40px));
      padding: 42px 34px 32px;
      border-radius: 28px;
      background: rgba(13, 23, 52, 0.86);
      border: 1px solid rgba(255, 255, 255, 0.09);
      box-shadow: 0 32px 90px rgba(0, 0, 0, 0.35);
      backdrop-filter: blur(20px);
      animation: float 6s ease-in-out infinite;
      z-index: 1;
    }

    h1 {
      margin: 0 0 22px;
      font-size: 2rem;
      letter-spacing: -0.06em;
      color: #eef2ff;
    }

    .field {
      display: grid;
      gap: 10px;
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
      border-color: #7dd3fc;
      box-shadow: 0 0 0 4px rgba(125, 211, 252, 0.12);
      transform: translateY(-1px);
    }

    button {
      width: 100%;
      padding: 14px 18px;
      border: none;
      border-radius: 16px;
      color: #050f20;
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: 0.02em;
      background: linear-gradient(135deg, #7dd3fc 0%, #8b5cf6 100%);
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 18px 40px rgba(125, 211, 252, 0.2);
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
      color: #f8d7da;
      background: rgba(248, 113, 113, 0.08);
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
      50% { transform: translate(-18px, 12px); }
    }
  </style>
</head>
<body>
  <div class="page-glow"></div>
  <div class="auth-card">
    <h1>Login</h1>

    <?php if ($error): ?>
      <div class="message"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="field">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit" name="login">Sign In</button>
    </form>

    <p class="helper">New here? <a href="register.php">Create account</a></p>
  </div>
</body>
</html>