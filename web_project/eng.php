<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Faculty of Engineering</title>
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
        <a href="faculty1.php" class="nav-logo"><img src="logo01.png" width="150px" height="100px"></a>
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
    <img src="engineering.JPG" alt="Faculty of Engineering Banner" />
    <div class="hero-text">Welcome to Faculty of Engineering</div>
    
</div>

<!-- Page Content -->
<h1>Faculty of Engineering</h1>

<div class="section">
    <h2>About Faculty of Engineering</h2>
    <p>The Faculty of Engineering at CILET University offers a dynamic learning environment with a strong emphasis on innovation, research, and industry engagement.</p>
</div>

<div class="section">
    <h2>Engineering Types Offered</h2>
    <ul>
        <li>Electronic Engineering</li>
        <li>Electrical Engineering</li>
        <li>Software Engineering</li>
        <li>Mechanical Engineering</li>
        <li>Chemical Engineering</li>
        <li>Civil Engineering</li>
    </ul>
</div>

<div class="section">
    <h2>Minimum Qualifications</h2>
<ul>
    <li>Minimum of 3 'C' passes in G.C.E. Advanced Level Physical Science stream subjects (including Mathematics, Physics, and Chemistry/ICT).<li>
    <li>For students from other streams: Must complete a 3-month Foundation Course in Mathematics, Physics, and Engineering Basics before formal admission.</li>
    <li>Aptitude Test: All applicants must pass the Faculty’s Engineering Aptitude Test with a qualifying score. This test assesses logical reasoning, mathematical ability, spatial thinking, and problem-solving skills.</li>
    <li>Interview: Shortlisted candidates will undergo an interview to assess their motivation, communication skills, and overall suitability for the program.</li>
    </ul>
    <p><strong>Note:</strong> Meeting the minimum qualifications does not guarantee admission; selection is based on merit and seat availability.</p>
</div>

<div class="section">
    <h2>Duration</h2>
    <p>4 Years Degree Program</p>
</div>

<div class="section">
    <h2>Fees</h2>
    <p>Semester Fee: 2 Lakhs</p>
</div>

<div class="section">
    <h2>Payment Methods & Loan Facilities</h2>
    <h3>Payment Methods</h3>
    <ul>
        <li>Bank Transfer</li>
        <li>Credit/Debit Card at Finance Office</li>
        <li>Online Payment Portal</li>
        <li>Installment Plans Available</li>
    </ul>
    <h3>Loan Facilities</h3>
    <ul>
        <li>100% course fee coverage</li>
        <li>Repayment up to 7 years post-graduation</li>
        <li>Low-interest rates for students</li>
    </ul>
</div>

<div class="section">
    <h2>Why Join Engineering Degree at Our University?</h2>
    <ul>
        <li>6-month Industrial Training Program included in the curriculum, in collaboration with leading companies in Sri Lanka and abroad.</li>
        <li>Internship opportunities with partner industries in sectors like Electronics, Software, Construction, and Manufacturing.</li>
        <li>Entrepreneurship and Innovation support through the University's Innovation & Incubation Centre.</li>
        <li>Student Exchange Programs with international partner universities.</li>
        <li>Participation in-national and international engineering competitions and conferences.</li>
        <li>Career guidance, soft-skills workshops, and resume preparation support.</li>
    </ul>
</div>

<!-- Footer -->
<footer>
    Head of Faculty of Engineering: Prof. Nimal Perera<br>
    Email: cileteg-98455@gmail.com<br>
    Hot Line: 011-9999999
</footer>

</body>
</html>
