<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Website of Mobarak Hossain insan</title>
    <link rel="stylesheet" href="stylee.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<body>
        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#resume">Resume</a>
            <a href="#contact">Contact</a>
            <a href="#gallery">Gallery</a>
        </nav>
    
    <section id="home">
        <div class="home-content">
            <h1>Hi, I am Mobarak</h1>
            <h3>I'm a Developer</h3>
            <div class="btn-box">
                <a href="" class="btn">Hire Me</a>
                <a href="" class="btn">Download CV</a>
            </div>
        </div>
         <div class="home-sci">
            <a href="https://www.facebook.com/profile.php?viewas=100000686899395&id=100006845718123" target="_blank">
                <i class='bx bxl-facebook'></i></a>
            <a href="#"><i class='bx bxl-instagram'></i></a>
            <a href="#"><i class='bx bxl-twitter'></i></a>
        </div> 
    </section>


    <section id="about">
        <h1 class="heading">About me</h1>
        <div class="about">
            <img src="my22.jpg" alt="My Pic">
            <div class="name">
                <h2>I'm Mobarak Hossain Insan</h2>
                <p>I'm a student. Currently I'm studing at University of Information Technology & Sciences.
                    I am able to work well both in a team environment as well as using own initiative and 
                    very willing to learn and develop new skills. 
                  Since I'm a student of Information Technology, I want to become a professional and enthusiastic
                   developer. </p>
            </div>
        </div>
    </section>

    <section id="resume">
        <h1 class="heading">Resume</h1>
        <div class="resume-content">
          <div class="resume-item">
            <h3>Education</h3>
            <ul>
              <li>Bachelor's Degree in IT(Running)</li>
              <li>HSC in 2019</li>
              <li>SSC in 2017</li>
            </ul>
          </div>
          <div class="resume-item">
            <h3>Experience</h3>
            <ul>
              <li>Web Development </li>
            </ul>
          </div>
          <div class="resume-item">
            <h3>Skills</h3>
            <ul>
              <li>HTML5</li>
              <li>CSS3</li>
              <li>Responsive Web Design</li>
            </ul>
          </div>
        </div>
      </section>
    

    <section id="contact">
        <h1 class="heading">Contact</h1>
        <form action="data.php" method="post" class="form">
            <input type="text" name="name" class="input" placeholder="Enter Your Name">
            <input type="email" name="email" class="input" placeholder="Enter Your Email">
            <textarea name="message" id="message" cols="74" rows="5" placeholder="Enter Your Message"></textarea>
            <input type="submit" name="submit" value="Submit" id="submit">
        </form>
         <div class="ok">
        <a href="#home" id="back-to-top">Back to Top</a>
        </div>
    </section>



    <section id="gallery">
        <h1 class="heading">Share Your Creation</h1>
        <form action="upload.php"
           method="post"
           enctype="multipart/form-data" class="form2">

           <input type="file" 
                  name="my_image" class="gal">

           <input type="submit" 
                  name="submit"
                  value="Upload" class="gall">
     </form>
     
    </section>
</body>
</html>