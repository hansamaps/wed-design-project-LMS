<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>University Faculties</title>
    <style>
 body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e9;
            margin: 0;
            padding: 0;
        }

        nav {
    background-color: #000; /* Black background */
    padding: 20px 30px;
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
    color: green; /* Logo text green */
    text-decoration: none;
    
}

.nav-links {
    display: flex;
    justify-content: flex-end; /* Align to right */
}

.nav-links a {
    margin-left: 20px;
    text-decoration: none;
    color: green; /* Link text green */
    font-weight: bold;
    transition: color 0.3s ease;
}

.nav-links a:hover {
    color: #4CAF50; /* lighter green on hover */
}


        h1 {
            text-align: center;
            padding: 20px;
            color: #333;
        }

        .faculty-grid {
    display: grid;
    grid-template-columns: 1fr 1fr; /* 2 equal columns */
    gap: 20px; /* spacing between columns and rows */
    max-width: 1200px;
    margin: 0 auto 40px auto;
    padding: 20px;
}

.faculty-card {
    display: block;
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    text-decoration: none;
    color: black;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.faculty-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.faculty-card img {
    width: 50%;
    height: 150px;
    object-fit: cover;
}

.faculty-title {
    padding: 15px;
    font-size: 18px;
    font-weight: bold;
}

/* Responsive: 1 column on small screens */
@media (max-width: 768px) {
    .faculty-grid {
        grid-template-columns: 1fr; /* 1 column for mobile */
    }
}


        footer {
            background-color: #000;
            color: #fff;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-container">
        <a href="Faculty.html" class="nav-logo"> <img src="logo01.png"   width="150px" height="100px"></a>
        <div class="nav-links">
            <a href="home.php">HOME</a>
            <a href="aboutUs.php">ABOUT US</a>
            <a href="News&Event.php">NEWS & EVENT</a>
            <a href="courses.php">COURSES</a>
            <a href="faculty1.php">FACULTIES</a>
            <a href="contact.php">CONTACT US</a>
            <a href="services.php">SERVICES</a>
            
            
        </div>
    </div>
</nav>

<h1 id="faculties"> Faculties</h1>

<a href="eng.php">
    <div class="faculty-card">
        <img src="engineering.jpg" alt="Faculty of Engineering" />
        <div class="faculty-title">Faculty of Engineering</div>
    </div>
</a>
    <a href="commerce.php">
    <div class="faculty-card">
        <img src="bussiness.jpg" alt="Faculty of Management Studies & Commerce" />
        <div class="faculty-title">Faculty of Management Studies & Commerce</div>
    </div>
</a>
    <a href="art.php">
    <div class="faculty-card">
        <img src="art.jpg" alt="Faculty of Social Science & Humanities" />
        <div class="faculty-title">Faculty of Social Science & Humanities</div>
    </div>
</a>
    <a href="science.php">
    <div class="faculty-card">
        <img src="science.jpg" alt="Faculty of Science" />
        <div class="faculty-title">Faculty of Science</div>
    </div>
</a>
</div>
<div class="faculty-links">
    <a href="eng.php" class="hero-btn">Faculty of Engineering</a>
    <a href="commerce.php" class="hero-btn">Faculty of Management Studies & Commerce</a>
    <a href="art.php" class="hero-btn">Faculty of Social Science & Humanities</a>
    <a href="science.php" class="hero-btn">Faculty of Science</a>
</div>


<footer id="contact">
    Contact us: info@eduinstitute.edu| +1 (234) 567-890 | #305,Fracis Lane,Colombo 05,SriLanka
</footer>

</body>
</html>
