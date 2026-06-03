<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>File Upload</title>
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
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            width: 100%;
            max-width: 480px;
        }

        h2 {
            color: #203a43;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #888;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .alert-error {
            background: #fdecea;
            border-left: 4px solid #e53935;
            border-radius: 8px;
            padding: 10px 16px;
            margin-bottom: 20px;
            color: #c62828;
            font-size: 14px;
        }

        .alert-success {
            background: #e8f5e9;
            border-left: 4px solid #43a047;
            border-radius: 8px;
            padding: 10px 16px;
            margin-bottom: 20px;
            color: #2e7d32;
            font-size: 14px;
        }

        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input[type="file"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px dashed #dce3e8;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            outline: none;
            background: #f9fbfc;
            cursor: pointer;
        }

        input[type="file"]:focus {
            border-color: #2c5364;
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

        .preview {
            margin-top: 20px;
            text-align: center;
        }

        .preview img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="card">
    <h2>File Upload</h2>
    <p class="subtitle">Upload an image or PDF file</p>

    <?php if (session()->has('error')): ?>
        <div class="alert-error">
            <?php foreach ((array) session('error') as $err): ?>
                <p><?= esc($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (session()->has('success')): ?>
        <div class="alert-success"><?= esc(session('success')) ?></div>
    <?php endif; ?>

    <form action="/upload" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <label>Choose a file (jpg, jpeg, png, gif, pdf — max 2MB)</label>
        <input type="file" name="userfile">

        <button type="submit">Upload File</button>
    </form>

    <?php if (session()->has('filename')): ?>
        <div class="preview">
            <p style="color:#2c5364; font-weight:600; margin-bottom:10px;">Uploaded File:</p>
            <img src="/uploads/<?= esc(session('filename')) ?>" alt="Uploaded file">
        </div>
    <?php endif; ?>

    <div class="footer">
        <a href="/dashboard">Back to Dashboard</a>
    </div>
</div>

</body>
</html>