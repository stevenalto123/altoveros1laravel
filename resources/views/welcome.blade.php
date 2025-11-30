<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management System</title>
    <link rel="shortcut icon" href="public/favicon-16x16.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> 
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap');

        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2); 
            animation: backgroundShift 10s ease-in-out infinite; 
        }

        .box {
            background: rgba(255, 255, 255, 0.25); 
            border-radius: 30px;
            padding: 60px 50px;
            text-align: center;
            backdrop-filter: blur(15px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            max-width: 450px;
            width: 90%;
        }

        .icon {
            font-size: 60px;
            color: #ffffff;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        p {
            font-size: 18px;
            font-weight: 300;
            margin-bottom: 40px;
            color: #ffffff;
            line-height: 1.6;
        }

        a {
            display: inline-block;
            background: linear-gradient(135deg, #667eea, #764ba2); 
            color: #fff;
            font-weight: 700;
            font-size: 16px;
            padding: 16px 40px;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        a:hover::before {
            left: 100%;
        }

        a:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
        }
        
    </style>
</head>

<body>
    <div class="box">
        <i class="fas fa-graduation-cap icon"></i> 
        <h1>Students Management</h1>
        <p>Manage all student records easily.</p>
        <a href="/users"><i class="fas fa-eye me-2"></i>View Users</a> 
    </div>
</body>
</html>
