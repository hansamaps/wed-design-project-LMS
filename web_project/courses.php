<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Courses - CILET University</title>
  <style>
    :root {
      --primary-color: #f0c330;
      --secondary-color: #2c3e50;
      --accent-color: #3498db;
      --light-color: #ecf0f1;
      --dark-color: #2c3e50;
    }
    
    body {
      margin: 0;
      font-family: 'Arial', sans-serif;
      background-color: #f9f9f9;
      color: #333;
      line-height: 1.6;
    }
    
    .navbar {
      background-color: rgba(0, 0, 0, 0.9);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.7);
    }
    
    .navbar a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
      transition: color 0.3s;
    }
    
    .navbar a:hover {
      color: var(--primary-color);
    }
    
    .logo img {
      height: 60px;
      width: auto;
    }
    
    .hero {
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                  url("course.jpg");
      background-size: cover;
      background-position: center;
      height: 60vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      margin-top: 60px;
    }
    
    .hero-content {
      max-width: 800px;
      padding: 20px;
    }
    
    .hero h1 {
      font-size: 3rem;
      margin-bottom: 20px;
      animation: fadeInDown 1s ease;
    }
    
    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      animation: fadeInUp 1s ease;
    }
    
    .courses-container {
      max-width: 1200px;
      margin: 50px auto;
      padding: 0 20px;
    }
    
    .section-title {
      text-align: center;
      margin-bottom: 50px;
      color: var(--secondary-color);
      position: relative;
    }
    
    .section-title:after {
      content: '';
      display: block;
      width: 80px;
      height: 4px;
      background: var(--primary-color);
      margin: 15px auto;
    }
    
    .faculty-tabs {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      margin-bottom: 30px;
      gap: 10px;
    }
    
    .tab-button {
      padding: 12px 25px;
      background: white;
      border: 2px solid var(--primary-color);
      color: var(--secondary-color);
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      border-radius: 30px;
    }
    
    .tab-button:hover {
      background: rgba(240, 195, 48, 0.1);
    }
    
    .tab-button.active {
      background: var(--primary-color);
      color: white;
    }
    
    .tab-content {
      display: none;
      animation: fadeIn 0.5s ease;
    }
    
    .tab-content.active {
      display: block;
    }
    
    .course-list {
      background: white;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .course-category {
      margin-bottom: 30px;
    }
    
    .course-category h3 {
      color: var(--secondary-color);
      border-bottom: 2px solid var(--primary-color);
      padding-bottom: 10px;
      margin-bottom: 20px;
    }
    
    .course-item {
      margin-bottom: 15px;
      padding-left: 20px;
      position: relative;
      transition: transform 0.3s ease;
    }
    
    .course-item:hover {
      transform: translateX(10px);
    }
    
    .course-item:before {
      content: '•';
      color: var(--primary-color);
      font-size: 1.5rem;
      position: absolute;
      left: 0;
      top: -5px;
    }
    
    .course-item h4 {
      margin: 0 0 5px 0;
      color: var(--secondary-color);
    }
    
    .course-item p {
      margin: 0;
      color: #666;
      font-size: 0.9rem;
    }
    
    .course-highlights {
      margin-top: 50px;
    }
    
    .highlight-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }
    
    .highlight-card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .highlight-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }
    
    .highlight-img {
      height: 200px;
      overflow: hidden;
    }
    
    .highlight-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .highlight-card:hover .highlight-img img {
      transform: scale(1.1);
    }
    
    .highlight-content {
      padding: 20px;
    }
    
    .highlight-content h3 {
      margin-top: 0;
      color: var(--secondary-color);
    }
    
    .highlight-content p {
      color: #666;
      margin-bottom: 15px;
    }
    
    .cta-button {
      display: inline-block;
      padding: 10px 20px;
      background: var(--primary-color);
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s;
    }
    
    .cta-button:hover {
      background: #d6aa2d;
    }
    
    footer {
      background: var(--dark-color);
      color: white;
      padding: 50px 20px;
      text-align: center;
    }
    
    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      text-align: left;
    }
    
    .footer-section h3 {
      color: var(--primary-color);
      margin-bottom: 20px;
    }
    
    .footer-section ul {
      list-style: none;
      padding: 0;
    }
    
    .footer-section ul li {
      margin-bottom: 10px;
    }
    
    .footer-section ul li a {
      color: #ddd;
      text-decoration: none;
      transition: color 0.3s;
    }
    
    .footer-section ul li a:hover {
      color: var(--primary-color);
    }
    
    .social-icons a {
      display: inline-block;
      margin-right: 15px;
      color: white;
      font-size: 1.5rem;
      transition: color 0.3s;
    }
    
    .social-icons a:hover {
      color: var(--primary-color);
    }
    
    .footer-bottom {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes fadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }
    
    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }
      
      .hero p {
        font-size: 1rem;
      }
      
      .navbar {
        flex-direction: column;
        padding: 15px;
      }
      
      .navbar a {
        margin: 5px;
      }
      
      .faculty-tabs {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="logo"><img src="logo01.png" alt="CILET University Logo"></div>
    <nav>
    <a href="home.php">HOME</a>
            <a href="aboutUs.php">ABOUT US</a>
            <a href="News&Event.php">NEWS & EVENT</a>
            <a href="courses.php">COURSES</a>
            <a href="faculty1.php">FACULTIES</a>
            <a href="contact.php">CONTACT US</a>
            <a href="services.php">SERVICES</a>
  

    </nav>
  </div>

  <section class="hero">
    <div class="hero-content">
      <h1>Our Courses</h1>
      <p>Explore our comprehensive range of academic programs designed to equip you with the knowledge and skills for a successful future</p>
    </div>
  </section>

  <div class="courses-container">
    <h2 class="section-title">Academic Programs</h2>
    
    <div class="faculty-tabs">
      <button class="tab-button active" data-tab="science">Faculty of Science</button>
      <button class="tab-button" data-tab="engineering">Faculty of Engineering</button>
      <button class="tab-button" data-tab="commerce">Faculty of Commerce</button>
      <button class="tab-button" data-tab="arts">Faculty of Arts</button>
      <button class="tab-button" data-tab="technology">Faculty of Technology</button>
    </div>
    
    <div id="science" class="tab-content active">
      <div class="course-list">
        <div class="course-category">
          <h3>Undergraduate Programs</h3>
          <div class="course-item">
            <h4>Bachelor of Science in Computer Science</h4>
            <p>Duration: 4 years | Credits: 120</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Science in Mathematics</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Science in Physics</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Science in Chemistry</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Science in Biology</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Postgraduate Programs</h3>
          <div class="course-item">
            <h4>Master of Science in Data Science</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>Master of Science in Biotechnology</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>PhD in Computer Science</h4>
            <p>Duration: 3-5 years | Research-based</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Diploma Programs</h3>
          <div class="course-item">
            <h4>Diploma in Environmental Science</h4>
            <p>Duration: 1 year | Credits: 30</p>
          </div>
          <div class="course-item">
            <h4>Diploma in Statistical Methods</h4>
            <p>Duration: 1 year | Credits: 30</p>
          </div>
        </div>
      </div>
    </div>
    
    <div id="engineering" class="tab-content">
      <div class="course-list">
        <div class="course-category">
          <h3>Undergraduate Programs</h3>
          <div class="course-item">
            <h4>Bachelor of Engineering in Civil Engineering</h4>
            <p>Duration: 4 years | Credits: 160</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Engineering in Mechanical Engineering</h4>
            <p>Duration: 4 years | Credits: 160</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Engineering in Electrical Engineering</h4>
            <p>Duration: 4 years | Credits: 160</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Engineering in Chemical Engineering</h4>
            <p>Duration: 4 years | Credits: 160</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Postgraduate Programs</h3>
          <div class="course-item">
            <h4>Master of Engineering in Structural Engineering</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>Master of Engineering in Renewable Energy</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>PhD in Mechanical Engineering</h4>
            <p>Duration: 3-5 years | Research-based</p>
          </div>
        </div>
      </div>
    </div>
    
    <div id="commerce" class="tab-content">
      <div class="course-list">
        <div class="course-category">
          <h3>Undergraduate Programs</h3>
          <div class="course-item">
            <h4>Bachelor of Business Administration</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Commerce in Accounting</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Commerce in Finance</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Commerce in Marketing</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Postgraduate Programs</h3>
          <div class="course-item">
            <h4>Master of Business Administration (MBA)</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>Master of Commerce in Finance</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>PhD in Business Administration</h4>
            <p>Duration: 3-5 years | Research-based</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Diploma Programs</h3>
          <div class="course-item">
            <h4>Diploma in Digital Marketing</h4>
            <p>Duration: 1 year | Credits: 30</p>
          </div>
          <div class="course-item">
            <h4>Diploma in Financial Management</h4>
            <p>Duration: 1 year | Credits: 30</p>
          </div>
        </div>
      </div>
    </div>
    
    <div id="arts" class="tab-content">
      <div class="course-list">
        <div class="course-category">
          <h3>Undergraduate Programs</h3>
          <div class="course-item">
            <h4>Bachelor of Arts in English Literature</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Arts in History</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Arts in Psychology</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Arts in Sociology</h4>
            <p>Duration: 3 years | Credits: 90</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Postgraduate Programs</h3>
          <div class="course-item">
            <h4>Master of Arts in English Literature</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>Master of Arts in Clinical Psychology</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>PhD in History</h4>
            <p>Duration: 3-5 years | Research-based</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Diploma Programs</h3>
          <div class="course-item">
            <h4>Diploma in Creative Writing</h4>
            <p>Duration: 1 year | Credits: 30</p>
          </div>
          <div class="course-item">
            <h4>Diploma in Counseling Psychology</h4>
            <p>Duration: 1 year | Credits: 30</p>
          </div>
        </div>
      </div>
    </div>
    
    <div id="technology" class="tab-content">
      <div class="course-list">
        <div class="course-category">
          <h3>Undergraduate Programs</h3>
          <div class="course-item">
            <h4>Bachelor of Technology in Information Technology</h4>
            <p>Duration: 4 years | Credits: 160</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Technology in Artificial Intelligence</h4>
            <p>Duration: 4 years | Credits: 160</p>
          </div>
          <div class="course-item">
            <h4>Bachelor of Technology in Robotics</h4>
            <p>Duration: 4 years | Credits: 160</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Postgraduate Programs</h3>
          <div class="course-item">
            <h4>Master of Technology in Cybersecurity</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>Master of Technology in Data Analytics</h4>
            <p>Duration: 2 years | Credits: 60</p>
          </div>
          <div class="course-item">
            <h4>PhD in Information Technology</h4>
            <p>Duration: 3-5 years | Research-based</p>
          </div>
        </div>
        
        <div class="course-category">
          <h3>Diploma Programs</h3>
          <div class="course-item">
            <h4>Diploma in Web Development</h4>
            <p>Duration: 1 year | Credits: 30</p>
          </div>
          <div class="course-item">
            <h4>Diploma in Mobile App Development</h4>
            <p>Duration: 1 year | Credits: 30</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="course-highlights">
      <h2 class="section-title">Featured Programs</h2>
      <div class="highlight-cards">
        <div class="highlight-card">
          <div class="highlight-img">
            <img src="course1.avif">
          </div>
          <div class="highlight-content">
            <h3>Data Science</h3>
            <p>Our cutting-edge Data Science program prepares students for the high-demand field of big data analytics and machine learning.</p>
            <a href="#" class="cta-button">Learn More</a>
          </div>
        </div>
        
        <div class="highlight-card">
          <div class="highlight-img">
            <img src="course2.avif">
          </div>
          <div class="highlight-content">
            <h3>Renewable Energy</h3>
            <p>Be at the forefront of sustainable energy solutions with our comprehensive Renewable Energy engineering program.</p>
            <a href="#" class="cta-button">Learn More</a>
          </div>
        </div>
        
        <div class="highlight-card">
          <div class="highlight-img">
            <img src="course3.avif">
          </div>
          <div class="highlight-content">
            <h3>Digital Marketing</h3>
            <p>Master the art of digital marketing with our industry-aligned program covering SEO, social media, and analytics.</p>
            <a href="#" class="cta-button">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <h3>About CILET</h3>
        <p>CILET University is committed to excellence in teaching, research, and community engagement to create a better future for all.</p>
      </div>
      <div class="footer-section">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="home.html">Home</a></li>
          <li><a href="faculties.html">Faculties</a></li>
          <li><a href="courses.html">Courses</a></li>
          <li><a href="admissions.html">Admissions</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h3>Contact Us</h3>
        <p>123 University Avenue<br>
        City, State 12345<br>
        Phone: (123) 456-7890<br>
        Email: info@cilet.edu</p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2023 CILET University. All rights reserved.</p>
    </div>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const tabButtons = document.querySelectorAll('.tab-button');
      const tabContents = document.querySelectorAll('.tab-content');
      
      tabButtons.forEach(button => {
        button.addEventListener('click', () => {
          // Remove active class from all buttons and contents
          tabButtons.forEach(btn => btn.classList.remove('active'));
          tabContents.forEach(content => content.classList.remove('active'));
          
          // Add active class to clicked button
          button.classList.add('active');
          
          // Show corresponding content
          const tabId = button.getAttribute('data-tab');
          document.getElementById(tabId).classList.add('active');
        });
      });
    });
  </script>
</body>
</html>