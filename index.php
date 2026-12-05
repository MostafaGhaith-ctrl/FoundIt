<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoundIt Campus</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 13px;
            margin-bottom: 12px;
            background: #2563eb;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 7px;
            font-size: 16px;
        }

        .btn.secondary {
            background: white;
            color: #2563eb;
            border: 1px solid #2563eb;
            margin-bottom: 0;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>FoundIt Campus</h1>
        <p class="subtitle">A lost and found system for the campus.</p>

        <a class="btn" href="auth/login.php">Login</a>
        <a class="btn secondary" href="auth/register.php">Register</a>
    </div>

</body>
</html>
