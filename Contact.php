<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bihar sanskriti.info</title>
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
</head>

<body>
    <section id = "header">
        <a href="#">
            
            <img src="image/biharmaplogo.png.webp"  class = "logo"  alt="">
        
        </a>
        

        <div>
            <ul id = "navbar">
                <li><a  href="index.html">Home</a></li>
                <li><a href="district.html">District</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="about.html">About</a></li>
                <li><a class="active" href="Contact.php">Contact us</a></li>
                <li><a href="user.html"><i class="fa-solid fa-user"></i></a></li>
                <a href="#" id="close"><i class="fa-solid fa-xmark"></i></a>

            </ul>

        </div>

        <div id="mobile">

            <i id="bar" class="fas fa-outdent"></i>

        </div>


    </section>



  <section id="contact">

    <h2>Contact Us <br> <p>Feel free to get in touch..! </p></h2>

  </section> 
 

     <!--Information to show-->
    <section id="contact-details" class="section-p1">

        <div class="details">
            <span>GET IN TOUCH</span>
            <h2>Visit To Us!</h2>

            <div>
                <li>
                    <i class="fal fa-map"></i>
                    <p>Muzaffarpur,Bihar</p>
                </li>

                <li>
                    <i class="far fa-envelope"></i>
                    <p>biharsanskriti@gmail.com</p>
                </li>

                <li>
                    <i class="far fa-phone-alt"></i>
                    <p>contactus@gmail.com</p>
                </li>

                <li>
                    <i class="far fa-clock"></i>
                    <p>Monday to Saturday: 9.00am  to  6.00pm</p>
                </li>

            </div>


        </div>

        <div class="map">

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d57317.83180030195!2d85.
            35595893859862!3d26.119656221040707!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e
            d10e8a3175529%3A0x7c2d919680f759d!2sMuzaffarpur%2C%20Bihar!5e0!3m2!1sen!2sin!4v1758983623987
            !5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen=""
            loading="lazy"> </iframe>

        </div>

    </section>


    <section id="form-details">
    <form method="POST">
        <span>LEAVE A MESSAGE</span>
        <h2>We love to hear from you.</h2>

        <input type="text" placeholder="Your Name" name="yourname" required>
        <input type="text" placeholder="Email" name="youremail" required>
        <input type="text" placeholder="Subject" name="yoursubject" required>

        <textarea name="yourmessage" cols="30" rows="10" placeholder="Input Your Message" required></textarea>

        <button type="submit" name="yoursubmit" id="button123">Submit</button>
    </form>
    </section>


    <!-- section for leave a msg in contact us XXX -->


    
    <!--footer of home page-->
    <footer class="section-p1">
        <div class="col">
            <h4>Contact</h4>
            <p style="font-size: 15px;"><stront >Address:</strong>Muzaffarpur Bihar India</p>
            <p style="font-size: 15px;"><stront >Phone:</strong>+91 9128853587</p>
                <div class="follow">
                    <h4 id="followus">Follow us</h4>
                    <div class="icon">

                        <a href="https://www.facebook.com/TourismBiharGov/" target="_blank" class="hoverable">
                        <i class="fab fa-facebook-f"></i>
                        </a>
                        
                        <a href="https://www.instagram.com/TourismBiharGov/" target="_blank" class="hoverable">
                        <i class="fab fa-instagram"></i>
                        </a>

                        <a href="https://www.wati.io/blog/whatsapp-for-travel/" target="_blank" class="hoverable">
                        <i class="fab fa-whatsapp"></i>
                        </a>

                        <a href="https://x.com/TourismBiharGov" target="_blank" class="hoverable">
                        <i class="fa-brands fa-square-twitter"></i>
                        </a>

                        <a href="https://youtu.be/lwjgX-zNC-8" target="_blank" class="hoverable">
                        <i class="fa-brands fa-youtube"></i>
                        </a>

                    </div>
                </div>
                </div>

                <div class="col" >
                    <h4>About</h4>
                    <a style="font-size: 15px;" href="#">About us</a>
                    <a style="font-size: 15px;" href="#">Contact us</a>
                </div>

                <div class="col">
                    <h4>My account</h4>
                    <a style="font-size: 15px;" href="#">Sign in</a>
                    <a style="font-size: 15px;" href="#">My Saved Data</a>
                </div>

                <div class="copyright">
                    <p id="copywright">© 2025 Bihar Sanskriti.  All rights reserved.</p>
                </div>
       
    </footer>

    <script src="script.js"></script>


   
<?php
// Connect to MySQL database
$conn = mysqli_connect('localhost', 'root', 'Harshraj6030@', 'contactus', 3306);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if (isset($_POST['yoursubmit'])) {

    // Escape user inputs for security
    $yourname = mysqli_real_escape_string($conn, $_POST['yourname']);
    $youremail = mysqli_real_escape_string($conn, $_POST['youremail']);
    $yoursubject = mysqli_real_escape_string($conn, $_POST['yoursubject']);
    $yourmessage = mysqli_real_escape_string($conn, $_POST['yourmessage']);

    // SQL query to insert form data into table
    $query = "INSERT INTO feedback (Name, Email, Subject, Message)
              VALUES ('$yourname', '$youremail', '$yoursubject', '$yourmessage')";

    // Execute the query
    $execute = mysqli_query($conn, $query);

    // Success or error message
    if ($execute) {
        echo "<script>alert(' Message sent successfully!');</script>";
    } else {
        echo "<script>alert(' Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>



    <div class="cursor"></div>

</body>
</html>