<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Error</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .error-icon {
            font-size: 48px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        h1 {
            color: #dc3545;
            margin-bottom: 20px;
        }
        .message {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .config {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .config code {
            background: #f8f9fa;
            padding: 2px 4px;
            border-radius: 3px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-icon">🔌</div>
        <h1>Database Connection Error</h1>
        
        <div class="message">
            <strong>Error:</strong> Cannot connect to the database server. Please check your database configuration.
        </div>
        
        <div class="config">
            <h3>Check your <code>.env</code> file:</h3>
            <ul>
                <li><code>DB_HOST</code> - Should be your database server address (usually 127.0.0.1 or localhost)</li>
                <li><code>DB_PORT</code> - Usually 3306 for MySQL</li>
                <li><code>DB_DATABASE</code> - Database name</li>
                <li><code>DB_USERNAME</code> - Database username</li>
                <li><code>DB_PASSWORD</code> - Database password</li>
            </ul>
        </div>
        
        <div class="config">
            <h3>Common solutions:</h3>
            <ol>
                <li>Make sure your database server (MySQL/MariaDB) is running</li>
                <li>Verify the database credentials are correct</li>
                <li>Check if the database exists</li>
                <li>Ensure the user has proper permissions</li>
                <li>Try running <code>php artisan config:clear</code></li>
            </ol>
        </div>
        
        <a href="{{ url('/admin-dashboard') }}" class="back-link">← Back to Admin Dashboard</a>
    </div>
</body>
</html>
