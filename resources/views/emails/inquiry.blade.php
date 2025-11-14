<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Inquiry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fc;
            padding: 20px;
            color: #333;
        }
        .container {
            background: #fff;
            border-radius: 6px;
            padding: 25px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .header {
            font-size: 20px;
            font-weight: bold;
            color: #0057d9;
            margin-bottom: 20px;
            border-bottom: 2px solid #eaeaea;
            padding-bottom: 10px;
        }
        .info {
            margin-bottom: 10px;
        }
        .label {
            font-weight: bold;
            color: #444;
        }
        .value {
            margin-left: 5px;
            color: #222;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">📩 New Inquiry Received</div>

        <div class="info"><span class="label">Name:</span><span class="value">{{ $name }}</span></div>
        <div class="info"><span class="label">Email:</span><span class="value">{{ $email }}</span></div>
        <div class="info"><span class="label">Phone:</span><span class="value">{{ $phone }}</span></div>
        <div class="info"><span class="label">Service:</span><span class="value">{{ $service }}</span></div>
    </div>
</body>
</html>
