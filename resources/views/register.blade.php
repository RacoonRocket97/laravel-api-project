<!DOCTYPE html>
<html>
<head>
    <title>Sting — Register</title>
    <link rel="stylesheet" href="/style.css">
    <style>
        .form-section {
            display: flex;
            justify-content: center;
            padding: 60px 20px;
        }
        .form-box {
            background: #111;
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }
        .form-box h2 {
            color: yellow;
            margin-bottom: 24px;
            font-size: 1.4rem;
        }
        .form-box label {
            display: block;
            color: #aaa;
            margin-bottom: 6px;
        }
        .form-box input {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            background: #1a1a1a;
            border: 1px solid #333;
            color: white;
        }
        .form-box input:focus {
            outline: none;
            border-color: yellow;
        }
        .form-box button {
            width: 100%;
            padding: 11px;
            background: yellow;
            color: black;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        .form-box button:hover {
            background: gold;
        }
        .form-box .link {
            text-align: center;
            margin-top: 16px;
            color: #aaa;
        }
        .form-box .link a {
            color: yellow;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">Sting</div>
    <div class="menu">
        <a href="/">Home</a>
        <a href="#">Gallery</a>
        <a href="#">Projects</a>
        <a href="/stats">Stats</a>
        <a href="#">Contact</a>
    </div>
</header>

<section class="form-section">
    <div class="form-box">
        <h2>Create Account</h2>
        <label>Username</label>
        <input type="text" placeholder="Enter username">
        <label>Email</label>
        <input type="email" placeholder="Enter email">
        <label>Password</label>
        <input type="password" placeholder="Enter password">
        <label>Confirm Password</label>
        <input type="password" placeholder="Repeat password">
        <button type="button">Register</button>
        <div class="link">Already have an account? <a href="/login">Log in</a></div>
    </div>
</section>

</body>
</html>
