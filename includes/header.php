<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <style>
        /* Body and container */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }

        .container {
            padding: 20px;
        }

        /* Header styling */
        header {
            background: linear-gradient(90deg, #007bff, #00c6ff);
            color: white;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        header h1 {
            margin: 0;
            font-size: 28px;
        }

        /* Navigation styling */
        nav {
            margin-top: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
            transition: 0.3s;
        }

        nav a:hover {
            background: rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>
<header>
    <h1>Student Management System</h1>
    <nav>
        <!-- Pages inside crud/ folder -->
        <a href="./crud/add.php">Add Student</a>
        <a href="students.php">View Students</a>

        <!-- Pages in parent folder -->
        <a href="../dashboard.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>
<div class="container">

