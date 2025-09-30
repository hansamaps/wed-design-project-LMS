<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Faculty of Management Studies & Commerce</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e9;
            margin: 0;
            padding: 0;
        }

        nav {
            background-color: #000;
            padding: 10px 20px;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav-logo {
            font-size: 20px;
            font-weight: bold;
            color: green;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            justify-content: flex-end;
        }

        .nav-links a {
            margin-left: 20px;
            text-decoration: none;
            color: green;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #4CAF50;
        }

        .hero {
            position: relative;
            text-align: center;
            color: white;
        }

        .hero img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            filter: brightness(70%);
        }

        .hero-text {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 36px;
            font-weight: bold;
            text-align: center;
        }

       

        .hero-btn:hover {
            background-color: #0056b3;
        }

        h1 {
            text-align: center;
            padding: 20px;
            color: #333;
        }

        .section {
            background: white;
            margin: 20px auto;
            padding: 20px;
            border-radius: 10px;
            max-width: 800px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h2 {
            color: #444;
        }

        footer {
            background-color: #000;
            color: #fff;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }

        ul {
            margin-top: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav>
    <div class="nav-container">
        <a href="faculty1.php" class="nav-logo"><img src="logo01.png" width="150px"  height="100px"></a>
        <div class="nav-links">
           <a href="home.php">HOME</a>
            <a href="aboutUs.php">ABOUT US</a>
            <a href="News&Event.php">NEWS & EVENT</a>
            <a href="courses.php">COURSES</a>
            <a href="faculty1.php">FACULTIES</a>
            <a href="contact.php">CONTACT US</a>
            <a href="sevices.php">SERVICES</a>

        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero">
    <img src="bussiness.jpg" alt="Faculty of Management Studies & Commerce Banner" />
    <div class="hero-text">Welcome to Faculty of Management Studies & Commerce</div>
    
</div>

<!-- Page Content -->
<h1>Faculty of Management Studies & Commerce</h1>

<div class="section">
    <h2>About Faculty of Management Studies & Commerce</h2>
    <p>Our faculty equips students with skills to excel in business, finance, marketing, entrepreneurship, and global commerce.</p>
</div>

<div class="section">
    <h2>Programs Offered</h2>
    <ul>
        <li>Business Administration</li>
        <li>Accounting and Finance</li>
        <li>Marketing</li>
        <li>Human Resource Management</li>
        <li>Entrepreneurship and Innovation</li>
        <li>International Business</li>
    </ul>
</div>

<div class="section">
    <h2>Minimum Qualifications</h2>
    <p>Minimum 3 'S' passes at G.C.E. Advanced Level in Commerce or Arts Stream.</p>
</div>

<div class="section">
    <h2>Duration</h2>
    <p>4 Years Degree Program</p>
</div>

<div class="section">
    <h2>Fees</h2>
    <p>Semester Fee: 1.8 Lakhs</p>
</div>

<div class="section">
    <h2>Payment Methods & Loan Facilities</h2>
    <h3>Payment Methods</h3>
    <ul>
        <li>Bank Transfer</li>
        <li>Credit/Debit Card</li>
        <li>Online Payment Portal</li>
        <li>Installment Plans</li>
    </ul>
    <h3>Loan Facilities</h3>
    <ul>
        <li>Up to 100% fee coverage</li>
        <li>Repayment post-graduation</li>
        <li>Low-interest student loans</li>
    </ul>
</div>

<div class="section">
    <h2>Why Join Our Management Degree?</h2>
    <ul>
        <li>Industry partnerships</li>
        <li>Global exchange opportunities</li>
        <li>Internships with top companies</li>
        <li>Entrepreneurship support</li>
        <li>Professional certifications</li>
    </ul>
</div>

<!-- Footer -->
<footer>
    Head of Faculty of Management Studies & Commerce: Prof. Anura Jayasinghe<br>
    Email: ciletmgmt@gmail.com<br>
    Hot Line: 011-1234567
</footer>

</body>
</html>
