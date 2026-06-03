<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a3a4a, #2d6a7f, #3a8fa3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h2 {
            color: #1a3a4a;
            font-size: 26px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        p {
            color: #888;
            font-size: 15px;
            margin-bottom: 30px;
        }

        a {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #2d6a7f, #3a8fa3);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: opacity 0.3s;
        }

        a:hover { opacity: 0.85; }
    </style>
</head>
<body>

<div class="card">
    <h2>Welcome, <?= esc($user['name']) ?>!</h2>
    <p>You are now logged in to your dashboard.</p>
    <a href="/logout">Logout</a>
</div>

</body>
</html>