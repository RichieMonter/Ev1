<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HALCON - Access Denied (403)</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 20px;
            color: #1e293b;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 500px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }
        .header {
            background: #111827;
            color: #ffffff;
            padding: 22px 28px;
            border-bottom: 4px solid #f59e0b;
        }
        .header span {
            font-size: 0.72rem;
            letter-spacing: 2px;
            color: #f59e0b;
            font-weight: 700;
            display: block;
        }
        .header h1 {
            margin: 6px 0 0;
            font-size: 1.7rem;
            letter-spacing: 2px;
        }
        .body {
            padding: 28px;
        }
        .code-badge {
            display: inline-block;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        h2 {
            margin: 0 0 10px;
            font-size: 1.25rem;
            color: #0f172a;
        }
        p {
            margin: 0 0 22px;
            color: #64748b;
            font-size: 0.92rem;
            line-height: 1.5;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: #f59e0b;
            color: #111827;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .btn-secondary {
            background: #0f172a;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <span>LOGISTICS & SUPPLY</span>
            <h1>HALCON</h1>
        </div>
        <div class="body">
            <span class="code-badge">Error 403 • Unauthorized</span>
            <h2>Access Restricted for Your Role</h2>
            <p>
                {{ $exception->getMessage() ?: 'You do not have permission to access this module or perform this action with your current role.' }}
            </p>
            <div class="actions">
                <a href="{{ url('/dashboard') }}" class="btn-primary">Back to Dashboard</a>
                <a href="{{ url('/track-order') }}" class="btn-secondary">Customer Tracking</a>
            </div>
        </div>
    </div>
</body>
</html>