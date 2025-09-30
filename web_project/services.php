<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Services - CILET</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Base Styles */
    body {
      margin: 0;
      font-family: 'Arial', sans-serif;
      background-color: #f5f5f5;
      color: #333;
    }
    
    /* Navigation - Consistent with other pages */
    .navbar-main {
      background-color: #000;
      padding: 15px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    
    .nav-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    .logo img {
      height: 80px;
      transition: transform 0.3s ease;
    }
    
    .logo img:hover {
      transform: scale(1.05);
    }
    
    #main-nav ul {
      display: flex;
      list-style: none;
      margin: 0;
      padding: 0;
    }
    
    #main-nav li {
      margin-left: 25px;
    }
    
    #main-nav a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      font-size: 16px;
      transition: color 0.3s ease;
      position: relative;
    }
    
    #main-nav a:hover {
      color: #4CAF50;
    }
    
    #main-nav a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -5px;
      left: 0;
      background-color: #4CAF50;
      transition: width 0.3s ease;
    }
    
    #main-nav a:hover::after {
      width: 100%;
    }
    
    /* Hero Section */
    .services-hero {
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url("service.jpg");
      background-size: cover;
      background-position: center;
      height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      position: relative;
      overflow: hidden;
    }
    
    .hero-content {
      max-width: 800px;
      padding: 20px;
      z-index: 2;
      animation: fadeIn 1.5s ease;
    }
    
    .services-hero h1 {
      font-size: 3rem;
      margin-bottom: 20px;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
    }
    
    .services-hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }
    
    /* Services Section */
    .services-section {
      padding: 60px 20px;
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .section-title {
      text-align: center;
      margin-bottom: 50px;
      position: relative;
    }
    
    .section-title h2 {
      font-size: 2.5rem;
      color: #2c3e50;
      display: inline-block;
      padding-bottom: 10px;
    }
    
    .section-title h2::after {
      content: '';
      position: absolute;
      width: 80px;
      height: 3px;
      background-color: #4CAF50;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
    }
    
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }
    
    .service-card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
    }
    
    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .service-img {
      height: 200px;
      overflow: hidden;
    }
    
    .service-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .service-card:hover .service-img img {
      transform: scale(1.1);
    }
    
    .service-content {
      padding: 25px;
    }
    
    .service-content h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: #2c3e50;
    }
    
    .service-content p {
      color: #666;
      margin-bottom: 20px;
      line-height: 1.6;
    }
    
    .read-more {
      display: inline-block;
      padding: 8px 20px;
      background-color: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 30px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }
    
    .read-more:hover {
      background-color: #3e8e41;
    }
    
    /* Facilities Section */
    .facilities-section {
      background-color: #2c3e50;
      padding: 60px 20px;
      color: white;
    }
    
    .facilities-container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .facilities-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }
    
    .facility-item {
      text-align: center;
      padding: 30px 20px;
      background: rgba(255,255,255,0.1);
      border-radius: 10px;
      transition: transform 0.3s ease;
    }
    
    .facility-item:hover {
      transform: translateY(-5px);
      background: rgba(255,255,255,0.2);
    }
    
    .facility-icon {
      font-size: 3rem;
      margin-bottom: 20px;
      color: #4CAF50;
    }
    
    .facility-item h3 {
      font-size: 1.3rem;
      margin-bottom: 15px;
    }
    
    /* Online Services Section */
    .online-services {
      padding: 60px 20px;
      background-color: #f9f9f9;
    }
    
    .online-container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .services-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }
    
    .service-item {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
    }
    
    .service-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .service-icon {
      margin-right: 15px;
      font-size: 1.5rem;
      color: #4CAF50;
    }
    
    .service-text h3 {
      margin: 0 0 5px 0;
      color: #2c3e50;
    }
    
    .service-text p {
      margin: 0;
      color: #666;
      font-size: 0.9rem;
    }
    
    /* Testimonials */
    .testimonials {
      padding: 60px 20px;
      background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('service1.avif');
      background-size: cover;
      background-attachment: fixed;
      color: white;
      text-align: center;
    }
    
    .testimonials-container {
      max-width: 1000px;
      margin: 0 auto;
    }
    
    .testimonial-slider {
      margin-top: 40px;
      position: relative;
    }
    
    .testimonial {
      background: rgba(255,255,255,0.1);
      padding: 30px;
      border-radius: 10px;
      margin: 20px;
      backdrop-filter: blur(5px);
      animation: fadeIn 1s ease;
    }
    
    .testimonial-content {
      font-style: italic;
      margin-bottom: 20px;
      line-height: 1.6;
    }
    
    .testimonial-author {
      font-weight: bold;
      color: #4CAF50;
    }
    
    .testimonial-role {
      font-size: 0.9rem;
      color: #ccc;
    }
    
    /* Call to Action */
    .cta-section {
      padding: 60px 20px;
      text-align: center;
      background-color: #4CAF50;
      color: white;
    }
    
    .cta-container {
      max-width: 800px;
      margin: 0 auto;
    }
    
    .cta-section h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }
    
    .cta-buttons {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-top: 30px;
      flex-wrap: wrap;
    }
    
    .cta-button {
      display: inline-block;
      padding: 12px 30px;
      background: white;
      color: #4CAF50;
      text-decoration: none;
      border-radius: 30px;
      font-weight: bold;
      transition: all 0.3s ease;
    }
    
    .cta-button.outline {
      background: transparent;
      border: 2px solid white;
      color: white;
    }
    
    .cta-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .cta-button.outline:hover {
      background: white;
      color: #4CAF50;
    }
    
    /* Footer - Consistent with other pages */
    footer {
      background-color: #000;
      color: #fff;
      padding: 40px 20px 20px;
    }
    
    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }
    
    .footer-section h3 {
      color: #4CAF50;
      margin-bottom: 20px;
      font-size: 1.2rem;
    }
    
    .footer-section ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .footer-section li {
      margin-bottom: 10px;
    }
    
    .footer-section a {
      color: #ddd;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    
    .footer-section a:hover {
      color: #4CAF50;
    }
    
    .social-icons {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }
    
    .social-icons a {
      display: inline-block;
      width: 40px;
      height: 40px;
      background: #333;
      border-radius: 50%;
      color: white;
      text-align: center;
      line-height: 40px;
      transition: all 0.3s ease;
    }
    
    .social-icons a:hover {
      background: #4CAF50;
      transform: translateY(-3px);
    }
    
    .footer-bottom {
      text-align: center;
      padding-top: 20px;
      margin-top: 20px;
      border-top: 1px solid #333;
      font-size: 0.9rem;
      color: #aaa;
    }
    
    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    @keyframes slideUp {
      from { 
        opacity: 0;
        transform: translateY(20px);
      }
      to { 
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .animate-slide {
      animation: slideUp 0.8s ease forwards;
    }
    
    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
      .nav-inner {
        flex-direction: column;
      }
      
      #main-nav ul {
        margin-top: 20px;
        flex-wrap: wrap;
        justify-content: center;
      }
      
      #main-nav li {
        margin: 5px 10px;
      }
      
      .services-hero h1 {
        font-size: 2rem;
      }
      
      .services-hero p {
        font-size: 1rem;
      }
      
      .section-title h2 {
        font-size: 2rem;
      }
      
      .cta-buttons {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>
  <!-- Main Navigation Bar -->
  <header class="navbar-main">
    <div class="nav-inner">
      <div class="logo"><img src="logo01.png" alt="CILET Logo"></div>
      <nav id="main-nav">
        <ul>
 <a href="home.php">HOME</a>
            <a href="aboutUs.php">ABOUT US</a>
            <a href="News&Event.php">NEWS & EVENT</a>
            <a href="courses.php">COURSE</a>
            <a href="faculty1.php">FACULTIES</a>
            <a href="contact.php">CONTACT US</a>
            <a href="services.php">SERVICES</a>
         


        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="services-hero">
    <div class="hero-content">
      <h1>Our Comprehensive Services</h1>
      <p>Discover the wide range of academic and support services designed to enhance your educational experience at CILET</p>
    </div>
  </section>

  <!-- Main Services Section -->
  <section class="services-section">
    <div class="section-title">
      <h2>Academic & Student Services</h2>
    </div>
    
    <div class="services-grid">
      <!-- Service Card 1 -->
      <div class="service-card animate-slide">
        <div class="service-img">
          <img src="service2.avif">
        </div>
        <div class="service-content">
          <h3>Academic Advising</h3>
          <p>Personalized guidance from experienced advisors to help you navigate your academic journey, choose courses, and plan your career path.</p>
          <a href="#" class="read-more">Learn More</a>
        </div>
      </div>
      
      <!-- Service Card 2 -->
      <div class="service-card animate-slide delay-1">
        <div class="service-img">
          <img src="service3.avif">
        </div>
        <div class="service-content">
          <h3>Career Services</h3>
          <p>Comprehensive career support including resume building, interview preparation, job fairs, and industry connections to launch your career.</p>
          <a href="#" class="read-more">Learn More</a>
        </div>
      </div>
      
      <!-- Service Card 3 -->
      <div class="service-card animate-slide delay-2">
        <div class="service-img">
          <img src="service4.avif">
        </div>
        <div class="service-content">
          <h3>Research Support</h3>
          <p>Access to cutting-edge research facilities, funding opportunities, and mentorship programs for undergraduate and graduate researchers.</p>
          <a href="#" class="read-more">Learn More</a>
        </div>
      </div>
      
      <!-- Service Card 4 -->
      <div class="service-card animate-slide delay-3">
        <div class="service-img">
          <img src="service5.avif">
        </div>
        <div class="service-content">
          <h3>Student Counseling</h3>
          <p>Confidential mental health and wellness services to support students' emotional well-being and personal development.</p>
          <a href="#" class="read-more">Learn More</a>
        </div>
      </div>
      
      <!-- Service Card 5 -->
      <div class="service-card animate-slide">
        <div class="service-img">
          <img src="service6.jpg">
        </div>
        <div class="service-content">
          <h3>International Programs</h3>
          <p>Study abroad opportunities, exchange programs, and support services for international students studying at CILET.</p>
          <a href="#" class="read-more">Learn More</a>
        </div>
      </div>
      
      <!-- Service Card 6 -->
      <div class="service-card animate-slide delay-1">
        <div class="service-img">
          <img src="service7.jpg">
        </div>
        <div class="service-content">
          <h3>Disability Services</h3>
          <p>Comprehensive support and accommodations for students with disabilities to ensure equal access to education.</p>
          <a href="#" class="read-more">Learn More</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Facilities Section -->
  <section class="facilities-section">
    <div class="facilities-container">
      <div class="section-title">
        <h2 style="color: white;">Our World-Class Facilities</h2>
      </div>
      
      <div class="facilities-grid">
        <div class="facility-item animate-slide">
          <div class="facility-icon">
            <i class="fas fa-book"></i>
          </div>
          <h3>Modern Library</h3>
          <p>State-of-the-art library with extensive digital and physical resources, study spaces, and research support.</p>
        </div>
        
        <div class="facility-item animate-slide delay-1">
          <div class="facility-icon">
            <i class="fas fa-flask"></i>
          </div>
          <h3>Research Labs</h3>
          <p>Cutting-edge laboratories equipped with the latest technology for scientific research and innovation.</p>
        </div>
        
        <div class="facility-item animate-slide delay-2">
          <div class="facility-icon">
            <i class="fas fa-laptop"></i>
          </div>
          <h3>Computer Centers</h3>
          <p>High-tech computer labs with specialized software for all academic disciplines.</p>
        </div>
        
        <div class="facility-item animate-slide delay-3">
          <div class="facility-icon">
            <i class="fas fa-dumbbell"></i>
          </div>
          <h3>Sports Complex</h3>
          <p>Comprehensive sports facilities including gymnasium, swimming pool, and outdoor fields.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Online Services Section -->
  <section class="online-services">
    <div class="online-container">
      <div class="section-title">
        <h2>Online Services</h2>
      </div>
      
      <div class="services-list">
        <div class="service-item animate-slide">
          <div class="service-icon">
            <i class="fas fa-graduation-cap"></i>
          </div>
          <div class="service-text">
            <h3>e-CILET Portal</h3>
            <p>Access course materials, grades, and academic records online</p>
          </div>
        </div>
        
        <div class="service-item animate-slide delay-1">
          <div class="service-icon">
            <i class="fas fa-book-open"></i>
          </div>
          <div class="service-text">
            <h3>Digital Library</h3>
            <p>Thousands of e-books, journals, and research papers</p>
          </div>
        </div>
        
        <div class="service-item animate-slide delay-2">
          <div class="service-icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <div class="service-text">
            <h3>Online Payments</h3>
            <p>Convenient fee payment system for students</p>
          </div>
        </div>
        
        <div class="service-item animate-slide delay-3">
          <div class="service-icon">
            <i class="fas fa-calendar-alt"></i>
          </div>
          <div class="service-text">
            <h3>Event Registration</h3>
            <p>Register for workshops, seminars, and university events</p>
          </div>
        </div>
        
        <div class="service-item animate-slide">
          <div class="service-icon">
            <i class="fas fa-question-circle"></i>
          </div>
          <div class="service-text">
            <h3>IT Helpdesk</h3>
            <p>24/7 technical support for all university systems</p>
          </div>
        </div>
        
        <div class="service-item animate-slide delay-1">
          <div class="service-icon">
            <i class="fas fa-video"></i>
          </div>
          <div class="service-text