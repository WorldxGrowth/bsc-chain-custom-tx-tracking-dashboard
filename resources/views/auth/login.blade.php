<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | VD TRACK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #0b0e11; color: white; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; min-height: 100vh; }
        .auth-card { background: #181a20; border-radius: 24px; padding: 40px; border: 1px solid #2b2f36; width: 100%; max-width: 400px; margin: auto; }
        .form-control { background: #2b3139; border: 1px solid #474d57; color: white; border-radius: 12px; padding: 12px; }
        .form-control:focus { background: #2b3139; color: white; border-color: #2f8af5; box-shadow: none; }
        .btn-primary { background: #2f8af5; border: none; border-radius: 12px; padding: 12px; font-weight: 700; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center mb-4">
            <i class="fa-solid fa-tower-broadcast text-primary fs-1 mb-2"></i>
            <h4>Welcome Back</h4>
            <p class="text-secondary small">Log in to your tracking dashboard</p>
        </div>
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="small mb-1">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>
            <div class="mb-4">
                <label class="small mb-1">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
            <div class="text-center">
                <p class="small text-secondary">Don't have an account? <a href="{{ route('register') }}" class="text-primary text-decoration-none">Register</a></p>
            </div>
        </form>
    </div>
</body>
</html>