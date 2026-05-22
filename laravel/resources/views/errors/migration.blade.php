<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Migration Required</title>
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
        .command {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 15px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            margin-bottom: 20px;
        }
        .steps {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 4px;
        }
        .steps h3 {
            margin-top: 0;
        }
        .steps ol {
            margin-bottom: 0;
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
        <div class="error-icon">⚠️</div>
        <h1>Database Migration Required</h1>
        
        @if(isset($message))
            <div class="message">
                <strong>Error:</strong> {{ $message }}
            </div>
        @endif
        
        <div class="command">
            <strong>Run this command to fix:</strong><br>
            <code>{{ $migration ?? 'php artisan migrate' }}</code>
        </div>
        
        <div class="steps">
            <h3>Steps to fix this issue:</h3>
            <ol>
                <li>Open your terminal/command prompt</li>
                <li>Navigate to your Laravel project directory</li>
                <li>Run the migration command shown above</li>
                <li>Refresh this page</li>
            </ol>
        </div>
        
        @if(isset($migration))
            <p><strong>Note:</strong> If you're getting a database connection error, please check your <code>.env</code> file database settings first.</p>
        @endif
        
        <a href="{{ url('/admin-dashboard') }}" class="back-link">← Back to Admin Dashboard</a>
    </div>
</body>
</html>
