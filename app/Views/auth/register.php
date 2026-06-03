<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 420px;
        }

        .logo {
            text-align: center;
            margin-bottom: 6px;
            font-size: 36px;
        }

        h2 {
            text-align: center;
            color: #203a43;
            margin-bottom: 6px;
            font-size: 26px;
            font-weight: 700;
        }

        .subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 28px;
            font-size: 14px;
        }

        ul {
            background: #e8f4f8;
            border-left: 4px solid #2c5364;
            border-radius: 8px;
            padding: 10px 16px;
            margin-bottom: 20px;
            list-style: none;
            color: #203a43;
            font-size: 14px;
        }

        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #dce3e8;
            border-radius: 10px;
            font-size: 15px;
            margin-bottom: 18px;
            outline: none;
            transition: border 0.3s;
            color: #333;
            background: #f9fbfc;
        }

        input:focus {
            border-color: #2c5364;
            background: #fff;
        }

        button {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #203a43, #2c5364);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s;
            letter-spacing: 0.5px;
        }

        button:hover { opacity: 0.85; }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #888;
        }

        .footer a {
            color: #2c5364;
            text-decoration: none;
            font-weight: 600;
        }

        .footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card">
    <div class="logo"></div>
    <h2>Create Account</h2>
    <p class="subtitle">Join us — fill in your details below</p>

    <?php if (session()->has('errors')): ?>
        <ul>
            <?php foreach (session('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="/register" method="post">
        <?= csrf_field() ?>

        <label>Name</label>
        <input type="text" name="name" placeholder="Your full name" value="<?= esc(old('name')) ?>">

        <label>Email</label>
        <input type="email" name="email" placeholder="you@email.com" value="<?= esc(old('email')) ?>">

        <label>Password</label>
        <input type="password" name="password" placeholder="Min. 6 characters">

        <button type="submit">Register</button>
    </form>

    <div class="footer">
        Already have an account? <a href="/login">Login</a>
    </div>
</div>

</body>
</html>