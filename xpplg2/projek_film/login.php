<!DOCTYPE html>
<html>
<head>
    <title>Login - Bioskop Lokal</title>
    <style>
        body { 
            background-color: #c790e0; 
            font-family: sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }

        .login-box { 
            background: #1a1a1a; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.3); 
            width: 300px; 
            color: white; 
        }

        h2 { 
            text-align: center; 
            color: #f1c40f; 
        }
        input { 
            width: 100%; 
            padding: 10px; 
            margin: 10px 0; 
            border-radius: 5px; 
            border: none; 
            box-sizing: border-box; 
        }

        button { 
            width: 100%; 
            padding: 10px; 
            background: #bf9fd2; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-weight: bold; 
        }

        button:hover {
             background: #a582b9; 
        }

    </style>
</head>
<body>
    <div class="login-box">
        <h2>LOGIN</h2>
        <form action="proses_login.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Masuk</button>
        </form>
    </div>
</body>
</html>