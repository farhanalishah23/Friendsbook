<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>404 | Page Not Found</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }
        .error-box {
            max-width: 500px;
            text-align: center;
        }
        .error-box img {
            max-width: 300px;
        }
    </style>
</head>
<body>
    <div class="error-box">
        <img src="https://i.imgur.com/qIufhof.png" alt="404 Error" class="img-fluid mb-4">
        <h1 class="display-4">404</h1>
        <p class="lead">Oops! The page you’re looking for doesn’t exist.</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-3">Go Back Home</a>
    </div>
</body>
</html>
