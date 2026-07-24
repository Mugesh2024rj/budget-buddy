<?php header('Location: login.php'); exit(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <style>
        * { padding: 0; margin: 0; box-sizing: border-box; }

        body {
            background-color: #0D1117;
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
            letter-spacing: 0.3px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .background {
            width: 430px;
            height: 520px;
            position: absolute;
            transform: translate(-50%, -50%);
            left: 50%;
            top: 50%;
        }

        .background .shape {
            height: 220px;
            width: 220px;
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
        }

        .shape:first-child {
            background: #1565C0;
            left: -80px;
            top: -80px;
        }

        .shape:last-child {
            background: #1B5E20;
            right: -30px;
            bottom: -80px;
        }

        .login-form {
            width: 400px;
            background-color: rgba(255,255,255,0.05);
            position: absolute;
            transform: translate(-50%, -50%);
            top: 50%;
            left: 50%;
            border-radius: 16px;
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 8px 40px rgba(0,0,0,0.5);
            padding: 48px 36px;
        }

        .login-form h2 {
            font-size: 26px;
            font-weight: 700;
            text-align: center;
            color: #FFFFFF;
            letter-spacing: 0.3px;
            margin-bottom: 8px;
        }

        .login-form .subtitle {
            text-align: center;
            font-size: 13px;
            color: #90A4AE;
            margin-bottom: 28px;
        }

        .login-form label {
            display: block;
            margin-top: 20px;
            font-size: 12px;
            font-weight: 700;
            color: #90A4AE;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .login-form input {
            display: block;
            height: 46px;
            width: 100%;
            background-color: rgba(255,255,255,0.08);
            border-radius: 8px;
            padding: 0 12px;
            margin-top: 6px;
            font-size: 14px;
            font-weight: 400;
            color: #FFFFFF;
            border: 1px solid rgba(255,255,255,0.15);
            outline: none;
            transition: border 0.2s;
        }

        .login-form input:focus {
            border-color: #42A5F5;
            background-color: rgba(255,255,255,0.11);
        }

        .login-form input::placeholder { color: #546E7A; }

        .login-form button {
            margin-top: 36px;
            width: 100%;
            background: linear-gradient(to right, #1565C0, #1976D2);
            color: #FFFFFF;
            padding: 14px 0;
            font-size: 14px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            border: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: opacity 0.2s;
        }

        .login-form button:hover { opacity: 0.88; }

        .register-btn {
            width: 100%;
            display: block;
            margin-top: 12px;
            background-color: rgba(255,255,255,0.07);
            color: #90A4AE;
            padding: 14px 0;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.12);
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: background 0.2s, color 0.2s;
        }

        .register-btn:hover {
            background-color: rgba(255,255,255,0.12);
            color: #FFFFFF;
        }

        .error-message {
            margin-top: 16px;
            color: #EF9A9A;
            text-align: center;
            font-weight: 600;
            font-size: 13px;
            background: rgba(198,40,40,0.15);
            padding: 10px;
            border-radius: 6px;
            border-left: 3px solid #C62828;
        }
    </style>
</head>
<body>
    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <div class="login-form">
        <h2>Budget Buddy</h2>
        <p class="subtitle">Sign in to manage your finances</p>
        <form action="" method="POST" autocomplete="off">
            <label for="username">Username</label>
            <input type="text" placeholder="Username" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" placeholder="Password" id="password" name="password" required>

            <button type="submit">Log In</button>
            <a href="register.php" class="register-btn">Register</a>

            <?php if (!empty($errormsg)) { ?>
                <div class="error-message"><?php echo $errormsg; ?></div>
            <?php } ?>
        </form>
    </div>
</body>
</html>
