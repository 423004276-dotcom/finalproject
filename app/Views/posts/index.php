<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Posts</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', sans-serif;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        h2 {
            color: white;
            font-size: 26px;
            margin-bottom: 20px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
        }

        .search-form input {
            flex: 1;
            padding: 10px 16px;
            border-radius: 10px;
            border: none;
            font-size: 15px;
            outline: none;
        }

        .search-form button {
            padding: 10px 20px;
            background: #2c5364;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
        }

        .search-form button:hover { opacity: 0.85; }

        .post-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .post-card h3 {
            color: #203a43;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .post-card p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        .meta {
            color: #999;
            font-size: 12px;
            margin-top: 10px;
        }

        .pagination {
            margin-top: 24px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .pagination a, .pagination span {
            padding: 8px 14px;
            background: white;
            border-radius: 8px;
            color: #203a43;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .pagination .active {
            background: #2c5364;
            color: white;
        }

        .total-info {
            color: #ccc;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .nav-links {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .nav-links a {
            color: #ccc;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover { color: white; }
    </style>
</head>
<body>

<div class="container">
    <h2>Posts</h2>

    <div class="nav-links">
        <a href="/dashboard">Dashboard</a>
        <a href="/upload">File Upload</a>
        <a href="/logout">Logout</a>
    </div>

    <form class="search-form" action="/posts" method="get">
        <input type="text" name="search" placeholder="Search posts..." value="<?= esc($search ?? '') ?>">
        <button type="submit">Search</button>
    </form>

    <p class="total-info">Showing page <?= esc($currentPage) ?> — <?= esc($total) ?> total posts</p>

    <?php if (empty($posts)): ?>
        <div class="post-card">
            <p>No posts found.</p>
        </div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="post-card">
                <h3><?= esc($post['title']) ?></h3>
                <p><?= esc($post['content']) ?></p>
                <p class="meta">Posted on <?= esc($post['created_at']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="pagination">
        <?= $pager->links() ?>
    </div>
</div>

</body>
</html>