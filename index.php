<!DOCTYPE html>
<!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
    <title>Web-Based Study Planner</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(-45deg, #d95550, #b74743, #93312e, #d95550);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: rgba(0,0,0,0.2);
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
        }

        .nav-links a {
            margin-left: 25px;
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.7;
        }

        /* HERO SECTION */
        .hero {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            background: rgba(255,255,255,0.15);
            padding: 60px 50px;
            border-radius: 20px;
            text-align: center;
            max-width: 700px;
            backdrop-filter: blur(12px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .card h1 {
            font-size: 38px;
            margin-bottom: 20px;
        }

        .card p {
            font-size: 18px;
            margin-bottom: 35px;
            line-height: 1.6;
            font-weight: 300;
        }

        .buttons {
            margin-top: 10px;
        }

        .btn {
            display: inline-block;
            padding: 14px 35px;
            margin: 10px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .btn-primary {
            background: white;
            color: #d95550;
        }

        .btn-primary:hover {
            background: #f1f1f1;
        }

        .btn-secondary {
            background: rgba(0,0,0,0.3);
            color: white;
        }

        .btn-secondary:hover {
            background: rgba(0,0,0,0.5);
        }

        /* FEATURES SECTION */
        .features {
            background: white;
            color: #333;
            padding: 70px 10%;
            text-align: center;
        }

        .features h2 {
            margin-bottom: 40px;
            font-size: 30px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
            gap: 30px;
        }

        .feature {
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .feature h3 {
            margin-bottom: 15px;
            color: #d95550;
        }

        footer {
            background: #222;
            padding: 25px;
            text-align: center;
            font-size: 14px;
        }

        footer a {
            color: #d95550;
            text-decoration: none;
            margin: 0 8px;
        }

        @media(max-width: 768px) {
            .card h1 {
                font-size: 28px;
            }

            .card {
                padding: 40px 25px;
            }
        }

    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <div class="navbar">
        <div class="logo">🍅 StudyPlanner</div>
        <div class="nav-links">
           
        </div>
    </div>

    <!-- HERO SECTION -->
    <div class="hero">
        <div class="card">
            <h1>Focus Better. Study Smarter.</h1>
            <p>
                A web-based study planner integrated with the Pomodoro technique
                to help university students manage tasks, track sessions,
                and improve academic productivity.
            </p>

            <div class="buttons">
                <a href="register.php" class="btn btn-primary">Get Started</a>
                <a href="login.php" class="btn btn-secondary">Login</a>
            </div>
        </div>
    </div>

    <!-- FEATURES -->
    <section class="features">
        <h2>Core Features</h2>

        <div class="feature-grid">
            <div class="feature">
                <h3>Pomodoro Timer</h3>
                <p>Structured focus sessions with automatic break management.</p>
            </div>

            <div class="feature">
                <h3>Task Management</h3>
                <p>Create, track, and complete academic tasks efficiently.</p>
            </div>

            <div class="feature">
                <h3>Session Tracking</h3>
                <p>Monitor study progress and analyze productivity trends.</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p><strong>Developed by BigHommie Tech</strong></p>
        <p>
            Email: bighommiestech@gmail.com |
            Tel/WhatsApp: +233 553 066 851
        </p>
        <p>
            <a href="https://facebook.com/bighommiestech" target="_blank">Facebook</a> |
            <a href="https://x.com/bighommiestech" target="_blank">X</a> |
            <a href="https://www.tiktok.com/@bighommiestech" target="_blank">TikTok</a>
        </p>
    </footer>

</body>
</html>