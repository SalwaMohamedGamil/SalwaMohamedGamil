<?php
include 'Models/MedicalPartner.php';

$medicalPartner = new MedicalPartner();
$tablename = "medical_partener";

$dataHospital = $medicalPartner->displayMedicalPartnersWithLimit(4, 'H', 1);
$dataPharmacy = $medicalPartner->displayMedicalPartnersWithLimit(4, 'P', 1);
$dataLaps = $medicalPartner->displayMedicalPartnersWithLimit(4, 'L', 1);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title> MEDITRACK </title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Medilab
  * Template URL: https://bootstrapmade.com/medilab-free-medical-bootstrap-theme/
  * Updated: Jun 29 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header sticky-top">
    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.php" class="logo d-flex align-items-center me-auto">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <img class="logo" src="assets/img/logo.png" alt="">
          <!-- <h1 class="sitename">Medilab</h1> -->
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#hero" class="active">Home<br></a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#services">Hospitals</a></li>
            <li><a href="#departments">Labs</a></li>
            <li><a href="#doctors">Pharmacies</a></li>
            <li><a href="#faq">Questions</a></li>
            <li><a href="#">profile</a></li>

            <li class="dropdown"><a href="#"><span>Services</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="Hosbitals.php">Hospitals</a></li>
                <li><a href="labs.php">Labs</a></li>
                <li><a href="pharmacies.php">Pharmacies</a></li>
              </ul>
            </li>
            <li><a href="#contact">Contact</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="cta-btn d-none d-sm-block" href="login.php">login</a>

      </div>

    </div>

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section light-background">

      <img src="assets/img/hero-bg.jpg" alt="" dataHospital-aos="fade-in">

      <div class="container position-relative">
        <div class="welcome position-relative" dataHospital-aos="fade-down" dataHospital-aos-delay="100">
          <h2>WELCOME TO MEDITRACK</h2>
        </div><!-- End Welcome -->




        <!-- End Icon Box -->

      </div>
      </div>
      </div>
      </div><!-- End  Content-->

      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4 gx-5">

          <div class="col-lg-6 position-relative align-self-start" dataHospital-aos="fade-up" dataHospital-aos-delay="200">
            <img src="assets/img/about.jpg" class="img-fluid" alt="" width="">
            <!-- <a href="https://www.youtube.com/watch?v=LXb3EKWsInQ" class="glightbox pulsating-play-btn"></a>-->
          </div>

          <div class="col-lg-6 content" dataHospital-aos="fade-up" dataHospital-aos-delay="100">
            <h3>About Us</h3>
            <p>At MEDITRACK, we are revolutionizing the way healthcare is delivered by creating a seamless, secure, and accessible platform that connects patients' medical histories across all medical institutions anytime, anywhere. Our mission is to empower healthcare providers with comprehensive patient information to enhance their efficiency, reduce administrative burdens, and ultimately improve patient care.
            </p>
            <ul>
              <li>


                <i class="bi bi-chat-left-text"></i>
                <div>
                  <h5>Mission</h5>
                  <p>"To provide a unified, digital medical history platform that ensures the flow of information between healthcare providers, enhancing efficiency, reducing costs, and improving patient outcomes anytime anywhere</p>
                </div>
              </li>
              <li>
                <i class="bi bi-eye"></i>
                <div>
                  <h5>Vision</h5>
                  <p>Establishing an interconnected health care ecosystem by creating a unified secured and accessible medical records across all medical institutions anytime anywhere ensuring informed medical care.</p>
                </div>
              </li>
              <li>
                <i class="bi bi-graph-up-arrow"></i>
                <div>
                  <h5>Values</h5>
                  <p>Accessibility:
                    Make the platform user-friendly and accessible to all users, regardless of their technical proficiency.
                    Scalability:
                    Design the platform to grow and adapt to increasing numbers of users and medical institutions.
                    Efficiency:
                    Streamline processes to reduce administrative burdens and improve care delivery.
                    · Responsiveness:
                    Provide quick and effective support to users and promptly address any issues that arise.</p>
                </div>
              </li>
            </ul>
          </div>

        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">

      <div class="container" dataHospital-aos="fade-up" dataHospital-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-2 col-md-6d-flex flex-column align-items-center">
            <i class="fa-solid fa-user-doctor"></i>
            <div class="stats-item">
              <span dataHospital-purecounter-start="0" dataHospital-purecounter-end="85" dataHospital-purecounter-duration="1" class="purecounter"></span>
              <p>Doctors</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-2 col-md-6 d-flex flex-column align-items-center">
            <i class="fa-regular fa-hospital"></i>
            <div class="stats-item">
              <span dataHospital-purecounter-start="0" dataHospital-purecounter-end="18" dataHospital-purecounter-duration="1" class="purecounter"></span>
              <p>hosbitals</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-2 col-md-6 d-flex flex-column align-items-center">
            <i class="fas fa-flask"></i>
            <div class="stats-item">
              <span dataHospital-purecounter-start="0" dataHospital-purecounter-end="12" dataHospital-purecounter-duration="1" class="purecounter"></span>
              <p>labs</p>
            </div>
          </div><!-- End Stats Item -->
          <div class="col-lg-2 col-md-6d-flex flex-column align-items-center">
            <i class="fas fa-flask"></i>
            <div class="stats-item">
              <span dataHospital-purecounter-start="0" dataHospital-purecounter-end="12" dataHospital-purecounter-duration="1" class="purecounter"></span>
              <p>pharmacies</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-2 col-md-5 d-flex flex-column align-items-center">
            <i class="bi bi-buildings-fill"></i>
            <div class="stats-item">
              <span dataHospital-purecounter-start="0" dataHospital-purecounter-end="150" dataHospital-purecounter-duration="1" class="purecounter"></span>
              <p>company</p>
            </div>
          </div><!-- End Stats Item -->

        </div>

      </div>

    </section><!-- /Stats Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" dataHospital-aos="fade-up">
        <h2>Hospitals</h2>

      </div><!-- End Section Title -->

      <div class="container py-5">

        <div class="row row-cols-1 row-cols-md-3 g-4 py-5">
          <?php if ($dataHospital) { ?>
            <?php
            $result = $dataHospital; //$obeject->getConnection()->query($sqldisplay);


            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) { ?>
                <div class="col">
                  <div class="card">
                    <img src="./IMAGES/Medical_Partner/<?php echo $row['picture'] ?>" class="card-img-top" alt="...">
                    <div class="card-body">
                      <h5 class="card-title"><?php echo $row['Name'] ?></h5>
                      <p class="card-text"><?php echo $row['About'] ?> </p>
                    </div>
                    <div class="mb-5 d-flex justify-content-around">
                      <!-- <h3>190$</h3>-->
                      <button class="btn btn-primary">READ MORE</button>
                    </div>
                  </div>
                </div>
            <?php };
            } else {

              echo  "<script>alert('No dataHospital to display')</script>";
            }
            ?>
          <?php } ?>

        </div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
-

</section><!-- /Services Section -->







</section><!-- /Appointment Section -->

<!-- Departments Section -->
<section id="departments" class="departments section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>labs</h2>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row">
      <div class="col-lg-3">
        <ul class="nav nav-tabs flex-column">
          <?php if ($dataLaps) { ?>
            <?php
            $result = $dataLaps; //$obeject->getConnection()->query($sqldisplay);


            if ($result->num_rows > 0) {
              $index = 0;
              while ($row = $result->fetch_assoc()) { ?>

                <li class="nav-item">
                  <a class=<?php ($index == 0) ? "nav-link active show" : "nav-link" ?> data-bs-toggle=" tab" href="#departments-tab-<?php echo $index + 1 ?>"><?php echo $row['Name'] ?></a>
                </li>
            <?php
                $index += 1;
              };
            } else {

              echo  "<script>alert('No dataHospital to display')</script>";
            }
            ?>
          <?php } ?>
          <!-- <li class="nav-item">
            <a class="nav-link active show" data-bs-toggle="tab" href="#departments-tab-1">Alfa</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#departments-tab-2">Al Mokhtabar</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#departments-tab-3">Royal lab</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#departments-tab-4">Cairo lab</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#departments-tab-5">lab5</a>
          </li> -->
        </ul>
      </div>
      <div class="col-lg-9 mt-4 mt-lg-0">
        <div class="tab-content">
          <?php if ($dataLaps) { ?>
            <?php
            $result = $dataLaps; //$obeject->getConnection()->query($sqldisplay);


            if ($result->num_rows > 0) {
              $index = 0;
              while ($row = $result->fetch_assoc()) { ?>
                <div class=<?php ($index == 0) ? "tab-pane active show" : "tab-pane" ?> id=" departments-tab-<?php echo $index + 1 ?>">
                  <div class="row">
                    <div class="col-lg-8 details order-2 order-lg-1">
                      <h3><?php echo $row['Name'] ?></h3>
                      <p class="fst-italic"><?php echo $row['About'] ?></p>

                    </div>
                    <div class="col-lg-4 text-center order-1 order-lg-2">
                      <img src="IMAGES/Medical_Partner/<?php echo $row['picture'] ?>" alt="" class="img-fluid">
                    </div>
                  </div>
                </div>
            <?php $index += 1;
              };
            } else {

              echo  "<script>alert('No dataHospital to display')</script>";
            }
            ?>
          <?php } ?>
          <!-- <div class="tab-pane active show" id="departments-tab-1">
            <div class="row">
              <div class="col-lg-8 details order-2 order-lg-1">
                <h3>Alfa lab</h3>
                <p class="fst-italic">The objectives of Alpha Laboratories are to provide high-quality medical service to participate in improving the public health of society by providing advanced laboratory medical services using modern technologies to help in early detection of diseases to prevent their occurrence and to deal with chronic diseases, taking into account the speed of providing these services in time. What is required, especially in cases...</p>

              </div>
              <div class="col-lg-4 text-center order-1 order-lg-2">
                <img src="assets/img/alfa.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div>
          <div class="tab-pane" id="departments-tab-2">
            <div class="row">
              <div class="col-lg-8 details order-2 order-lg-1">
                <h3>Al Mokhtabar labs</h3>
                <p class="fst-italic">Samples are collected in more than 214 branches covering the governorates of all regions in Egypt, and analyzes are carried out in the main laboratory in addition to the central laboratories in the main governorates in Egypt.</p>

              </div>
              <div class="col-lg-4 text-center order-1 order-lg-2">
                <img src="assets/img/mokhtaber.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div>
          <div class="tab-pane" id="departments-tab-3">
            <div class="row">
              <div class="col-lg-8 details order-2 order-lg-1">
                <h3>Royal Lab</h3>
                <p class="fst-italic">We take pride in our constant commitment to excellence, and always strive to achieve accurate and reliable results. Equipped with the latest technology and a team of experienced professionals to maintain the highest quality standards, we ensure that our services will meet and exceed your expectations.</p>

              </div>
              <div class="col-lg-4 text-center order-1 order-lg-2">
                <img src="assets/img/royal.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div>
          <div class="tab-pane" id="departments-tab-4">
            <div class="row">
              <div class="col-lg-8 details order-2 order-lg-1">
                <h3>Cairolab</h3>
                <p class="fst-italic">Cairo Lab Cairo Lab was established in 1983 as the first laboratory affiliated with Mega Lab inside Egypt and has become one of the largest specialized private medical laboratories in Egypt. Cairo Lab provides diagnostic laboratory services and pathological and clinical tests to the medical communities inside Egypt, as it offers a comprehensive list of tests covering the entire series of medical tests. Traditional and non-traditional.</p>

              </div>
              <div class="col-lg-4 text-center order-1 order-lg-2">
                <img src="assets/img/cairolab.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div>
          <div class="tab-pane" id="departments-tab-5">
            <div class="row">
              <div class="col-lg-8 details order-2 order-lg-1">
                <h3>Al-Ansari Labs</h3>
                <p class="fst-italic">Al-Ansari Laboratories, Prof. Dr. Mervat Al-Ansari, since 1987. Quality you can trust. Experience exceeding 35 years in the field of medical analysis. The laboratory is supervised by a group of the largest professors in the field of medical analysis. The laboratory holds certificates IOS9001 - RIQAS - CAP - UK NEQAS. To ensure high-quality results, the laboratory is used. Latest devices</p>

              </div>
              <div class="col-lg-4 text-center order-1 order-lg-2">
                <img src="assets/img/departments-5.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div> -->
        </div>
      </div>
    </div>

  </div>

</section><!-- /Departments Section -->

<!-- Doctors Section -->
<section id="doctors" class="doctors section">

  <!-- Section Title -->
  <div class="container section-title" dataHospital-aos="fade-up">
    <h2>Pharmacies</h2>

  </div><!-- End Section Title -->

  <div class="container">

    <div class="row gy-4">
      <?php if ($dataPharmacy) { ?>
        <?php
        $result = $dataPharmacy;


        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) { ?>
            <div class="col-lg-6" dataHospital-aos="fade-up" dataHospital-aos-delay="100">
              <div class="team-member d-flex align-items-start">
                <div class="pic"><img src="IMAGES/Medical_Partner/<?php echo $row['picture'] ?>" alt="" width="150px" height="auto"></div>
                <div class="member-info">
                  <h4><?php echo $row['Name'] ?></h4>
                  <p><?php echo $row['About'] ?></p>

                  <button class="btn btn-primary">READ MORE</a></button>

                </div>
              </div>
            </div>
        <?php };
        } else {

          echo  "<script>alert('No dataHospital to display')</script>";
        }
        ?>
      <?php } ?>

    </div>

  </div>

</section><!-- /Doctors Section -->

<!-- Faq Section -->
<section id="faq" class="faq section light-background">

  <!-- Section Title -->
  <div class="container section-title" dataHospital-aos="fade-up">
    <h2>Frequently Asked Questions</h2>
  </div><!-- End Section Title -->

  <div class="container">

    <div class="row justify-content-center">

      <div class="col-lg-10" dataHospital-aos="fade-up" dataHospital-aos-delay="100">

        <div class="faq-container">

          <div class="faq-item faq-active">
            <h3>What are the effects of nervous tension and stress on the body?</h3>
            <div class="faq-content">
              <p>Nervous stress and tension negatively affect the body in multiple ways. They can increase the secretion of stress hormones such as cortisol, which affects the nervous system and causes anxiety and insomnia. They also increase blood pressure and heart rate, which increases the risk of heart disease. Stress can cause digestive problems, weaken the immune system, and lead to muscle pain and cramps. Finally, it can affect mental health, causing depression and anxiety disorders.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Things that are harmful to diabetes, heart disease and high blood pressure<h3>
                <div class="faq-content">
                  <p>Things that are harmful to people with diabetes, heart disease, and high blood pressure include: eating foods rich in saturated fats and salt, lack of physical activity, smoking, chronic stress, obesity, and non-adherence to medications. These factors can further aggravate the health condition and expose the patient to serious complications. Things that are harmful to diabetes, heart disease, and high blood pressure.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Harmful effects of cracking fingers? Answer in no more than six lines</h3>
            <div class="faq-content">
              <p>Repeatedly cracking the fingers may cause some negative effects, such as irritation of the tissues surrounding the joints and weakening of the ligaments. While there is no conclusive evidence that they lead to arthritis, they may cause temporary joint pain or swelling in some people. It can also become an annoying habit and cause stress for others</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>What are the preferred foods to eat for people with high blood pressure?</h3>
            <div class="faq-content">
              <p>For patients with high blood pressure.
                Foods: Leafy vegetables, potassium-rich fruits (such as bananas), whole grains, fatty fish, unsalted nuts. Drinks: Water, beet juice, low-fat milk, hibiscus tea. For patients with low blood pressure: Foods: salty foods (such as olives, salted cheese), meat, foods rich in vitamin B12 and iron. Drinks: water, coffee, tea, lemon juice, salty drinks (such as chicken soup).
              </p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>How to take an insulin needle?</h3>
            <div class="faq-content">
              <p>ulbatan mukhasasatan lidhalika.
                1. *Wash your hands well.*
                2. *Choose the injection area* (abdomen, thigh, arm).
                3. *Clean the skin with alcohol* in the injection area.
                4. *Hold the skin with a slight bend* between your fingers.
                5. *Insert the needle at a 90 degree angle* (or 45 degrees if you are thin).
                6. *Press the syringe to empty the insulin*.
                7. *Wait a few seconds* before withdrawing the needle.
                8. *Dispose of the needle safely* and use a designated container</p>

              <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

          </div>

        </div><!-- End Faq Column-->

      </div>

    </div>

</section><!-- /Faq Section -->





<div class="container-fluid" dataHospital-aos="fade-up" dataHospital-aos-delay="100">


</div><!-- End Gallery Item -->

</div>

</div>

</section><!-- /Gallery Section -->

<!-- Contact Section -->
<section id="contact" class="contact section">

  <!-- Section Title -->
  <div class="container section-title" dataHospital-aos="fade-up">
    <h2>Contact</h2>
    <!--<p></p>-->
  </div><!-- End Section Title -->

  <div class="mb-5" dataHospital-aos="fade-up" dataHospital-aos-delay="200">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3454.0143488647122!2d31.2135089!3d30.036446200000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145846d4565b475b%3A0xec2eb74c032201f1!2s14%20Rashdan%2C%20Ad%20Doqi%20A%2C%20Dokki%2C%20Giza%20Governorate%203750306!5e0!3m2!1sen!2seg!4v1722631009864!5m2!1sen!2seg" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div><!-- End Google Maps -->

  <div class="container" dataHospital-aos="fade-up" dataHospital-aos-delay="100">

    <div class="row gy-4">

      <div class="col">
        <div class="info-item d-flex" dataHospital-aos="fade-up" dataHospital-aos-delay="300">
          <i class="bi bi-geo-alt flex-shrink-0"></i>
          <div>
            <h3>Location</h3>
            <p>14 Rashdan street, dooki,Giza</p>
          </div>
        </div><!-- End Info Item -->

        <div class="info-item d-flex" dataHospital-aos="fade-up" dataHospital-aos-delay="400">
          <i class="bi bi-telephone flex-shrink-0"></i>
          <div>
            <h3>Call Us</h3>
            <p>122548</p>
          </div>
        </div><!-- End Info Item -->

        <div class="info-item d-flex" dataHospital-aos="fade-up" dataHospital-aos-delay="500">
          <i class="bi bi-envelope flex-shrink-0"></i>
          <div>
            <h3>Email Us</h3>
            <p>midetrack@gmail.com</p>
          </div>
        </div><!-- End Info Item -->

      </div>

    </div>
    </form>
  </div><!-- End Contact Form -->

  </div>

  </div>

</section><!-- /Contact Section -->

</main>

<footer id="footer" class="footer light-background">

  <div class="container footer-top">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-6 footer-about">
        <a href="index.php" class="logo d-flex align-items-center">
          <span class="sitename">MedieTrack</span>
        </a>
        <div class="footer-contact pt-3">
          <p>14 Rashdan street</p>
          <p>, dooki,Giza</p>
          <p class="mt-3"><strong>Phone:</strong> <span>122548</span></p>
          <p><strong>Email:</strong> <span>midetrack@gmail.com</span></p>
        </div>
        <div class="social-links d-flex mt-4">
          <a href=""><i class="bi bi-twitter-x"></i></a>
          <a href="https://www.facebook.com/profile.php?id=61563484595997&sfnsn=scwspwa&mibextid=RUbZ1f"><i class="bi bi-facebook"></i></a>
          <a href=""><i class="bi bi-instagram"></i></a>
          <a href=""><i class="bi bi-linkedin"></i></a>
        </div>
      </div>

      <div class="col-lg-2 col-md-3 footer-links">
        <!-- <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul> -->
      </div>

      <div class="col-lg-2 col-md-3 footer-links">
        <!-- <h4>Our Services</h4>
          <ul>
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul> -->
      </div>

      <div class="col-lg-2 col-md-3 footer-links">
        <h4>Useful Links</h4>
        <ul>
          <li><a href="#hero">Home</a></li>
          <li><a href="#about">About us</a></li>
          <li><a href="#faq">Questions</a></li>
          <li><a href="#">Profile</a></li>
          <li><a href="#contact">contact</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-md-3 footer-links">
        <h4>Our Services</h4>
        <ul>
          <li><a href="Hosbitals.php">Hosbitals</a></li>
          <li><a href="labs.php">Labs</a></li>
          <li><a href="pharmacies.php">Pharmacies</a></li>
        </ul>
      </div>

    </div>
  </div>

  <div class="container copyright text-center mt-4">
    <p>© <span>Copyright</span> <strong class="px-1 sitename">MediTrack</strong> <span>All Rights Reserved</span></p>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you've purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script src="assets/js/main.js"></script>

</body>

</html>