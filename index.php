<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Dorados Pizza Payroll Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #151c44;
        }
        .home-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .home-box {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 8px 32px rgba(21,28,68,0.18);
            padding: 40px 32px 32px 32px;
            max-width: 420px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 4px solid #e63946;
        }
        .home-box .logo {
            margin-bottom: 18px;
        }
        .home-box .logo img {
            width: 120px;
            display: block;
            margin: 0 auto 8px auto;
            background: #fff;
            border-radius: 50%;
            border: 4px solid #FFD700;
            box-shadow: 0 2px 8px rgba(21,28,68,0.10);
        }
        .home-box h1 {
            color: #e63946;
            font-size: 2.1rem;
            font-family: 'Montserrat', Arial, sans-serif;
            margin-bottom: 10px;
            letter-spacing: 2px;
            font-weight: 700;
            text-align: center;
        }
        .home-box h2 {
            color: #151c44;
            font-size: 1.2rem;
            margin-bottom: 20px;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .home-box p {
            color: #151c44;
            font-size: 1rem;
            margin-bottom: 30px;
            text-align: center;
        }
        .role-links {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
        }
        .role-link {
            display: block;
            padding: 16px;
            border-radius: 8px;
            background: #151c44;
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            box-shadow: 0 2px 8px rgba(21,28,68,0.08);
            border: none;
            transition: background 0.2s, color 0.2s, transform 0.2s;
        }
        .role-link:hover {
            background: #fff;
            color: #151c44;
            border: 2px solid #151c44;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="home-container">
        <div class="home-box">
            <div class="logo">
                <img src="img/eldo.jpg">
            </div>
            <h1>EL' DORADOS PIZZA</h1>
            <h2>Payroll Management System</h2>
            <p>Welcome to the payroll management system for El Dorado's Pizza.<br> Please select your role to login:</p>
            <div class="role-links">
                <a href="employee/login.php" class="role-link">Employee Login</a>
                <a href="admin/login.php" class="role-link">Admin Login</a>
                <a href="owner/login.php" class="role-link">Super Admin Login</a>
            </div>
        </div>
    </div>
</body>
</html>
                    </div>
                </div>
            </body>
            </html>
