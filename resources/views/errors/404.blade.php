<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }
        .box {
            padding: 40px;
        }
        h1 {
            font-size: 100px;
            margin: 0;
            color: #ff4d4d;
        }
        p {
            font-size: 20px;
            color: #444;
        }
        a {
            padding: 10px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            display: inline-block;
        }
        a:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>404</h1>
    <p>Oops! The page you’re looking for cannot be found.</p>
    <a href="{{ url()->previous() }}">Back</a>

</div>

</body>
</html>
