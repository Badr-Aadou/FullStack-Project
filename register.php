    <?php
        if (isset($_SESSION["id"])) {
            if ($_SESSION["role"] === "Admin") {
                header("Location: admin_dashboard.php");
            } elseif ($_SESSION["role"] === "Prof") {
                header("Location: prof_dashboard.php");
            }
        }

        if (isset($POST["name"]) && isset($POST["email"]) && isset($POST["password"]) && isset($POST["role"])) {
           $name = $_POST["name"];
            $email = $_POST["email"]; 
            $password = $_POST["password"];
            $role = $_POST["role"];

            register($name , $email , $password , $role);
            header("Location: login.php");
        }
    ?>
    



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
            margin: 0;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 300px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #218838;
        }

        .link {
            margin-top: 15px;
            text-align: center;
            display: block;
            text-decoration: none;
            color: #007bff;
            font-size: 14px;
        }

        .link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <h2 style="text-align: center;">Sign Up</h2>

    <form action="" method="POST">

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="Admin">Admin</option>
                <option value="Prof">Professor</option>
            </select>
        </div>

        <button type="submit">Sign Up</button>

        <a href="login.php" class="link">
            Already have an account? Login
        </a>

    </form>
</div>

</body>
</html>