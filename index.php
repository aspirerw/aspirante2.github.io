<?php
// ESTO DEBE SER LO PRIMERO - sin espacios antes
include 'partials/_dbconnect.php';
require 'partials/_nav.php';
?>
<!doctype html>
<html lang="es">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">
    <title>SoundPro - Soluciones de Sonido Profesional</title>
    <link rel = "icon" href ="img/logo.jpg" type = "image/x-icon">
    <style>
        :root {
            --primary: #0a0e17;
            --secondary: #1a2332;
            --accent: #ff4d00;
            --accent-light: #ff7b33;
            --text: #ffffff;
            --text-secondary: #b0b8c5;
        }
        
        body {
            background-color: var(--primary);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.8rem;
            color: var(--text) !important;
        }
        
        .navbar-brand span {
            color: var(--accent);
        }
        
        .nav-link {
            color: var(--text) !important;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: var(--accent) !important;
        }
        
        .hero-section {
            background: linear-gradient(rgba(10, 14, 23, 0.8), rgba(26, 35, 50, 0.9)), url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 70vh;
            display: flex;
            align-items: center;
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
        }
        
        .hero-content p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            color: var(--text-secondary);
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--accent), var(--accent-light));
            border: none;
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 77, 0, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 77, 0, 0.6);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .section-title h2 {
            display: inline-block;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            color: var(--text);
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            width: 70px;
            height: 4px;
            background: var(--accent);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        /* Banner Style Services */
        .service-banners {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        
        .service-banner {
            display: flex;
            align-items: center;
            background: linear-gradient(to right, var(--secondary), rgba(26, 35, 50, 0.7));
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s;
            min-height: 300px;
            margin-bottom: 2rem;
        }
        
        .service-banner:hover {
            transform: translateY(-5px);
        }
        
        .banner-content {
            flex: 1;
            padding: 3rem;
        }
        
        .banner-image {
            flex: 1;
            height: 300px;
            background-size: cover;
            background-position: center;
        }
        
        .service-banner:nth-child(even) {
            flex-direction: row-reverse;
        }
        
        .service-banner h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--accent);
        }
        
        .service-banner h3 a {
            color: var(--accent);
            text-decoration: none;
        }
        
        .service-banner h3 a:hover {
            color: var(--accent-light);
        }
        
        .service-banner p {
            margin-bottom: 1.5rem;
            color: var(--text-secondary);
        }
        
        footer {
            background: linear-gradient(to right, var(--secondary), var(--primary));
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-secondary);
        }
        
        .footer-content {
            text-align: center;
        }
        
        .social-icons a {
            color: var(--text);
            font-size: 1.5rem;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        
        .social-icons a:hover {
            color: var(--accent);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .hero-content p {
                font-size: 1.1rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .service-banner {
                flex-direction: column !important;
            }
            
            .banner-image {
                width: 100%;
                height: 250px;
            }
            
            .banner-content {
                padding: 2rem;
            }
        }
    </style>
  </head>
<body>
  
  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1>SoundPro - Soluciones de Sonido Profesional</h1>
            <p>Ofrecemos equipos de audio de alta calidad para eventos, estudios de grabación y sistemas de sonido personalizados.</p>
            <a href="#services" class="btn btn-primary">Ver Servicios</a>
            <a href="MANUAL DE USUARIO SOUNDPRO.docx" target="_blank" class="btn btn-primary">
     Manual de Usuario
</a>
        </div>
    </div>
  </section>
  
  <!-- Services Section -->
  <div class="container my-5" id="services">
    <div class="section-title">
      <h2>Nuestros Servicios</h2>
      <p>Descubre nuestra gama completa de soluciones de audio profesional</p>
    </div>
    
    <div class="service-banners">
      <!-- Fetch all the categories and use a loop to iterate through categories -->
      <?php 
        $sql = "SELECT * FROM `categories`"; 
        $result = mysqli_query($conn, $sql);
        $counter = 0;
        while($row = mysqli_fetch_assoc($result)){
          $id = $row['categorieId'];
          $cat = $row['categorieName'];
          $desc = $row['categorieDesc'];
          $counter++;
          
          echo '<div class="service-banner">
                  <div class="banner-content">
                    <h3><a href="viewPizzaList.php?catid=' . $id . '">' . $cat . '</a></h3>
                    <p>' . $desc . '</p>
                    <a href="viewPizzaList.php?catid=' . $id . '" class="btn btn-primary">Ver Detalles</a>
                  </div>
                  <div class="banner-image" style="background-image: url(\'img/card-'.$id. '.jpg\')"></div>
                </div>';
        }
      ?>
    </div>
  </div>

  <?php require 'partials/_footer.php' ?>
  
  <!-- Optional JavaScript -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  
  <script>
    // Smooth scrolling for anchor links
    $(document).ready(function(){
        $("a").on('click', function(event) {
            if (this.hash !== "") {
                event.preventDefault();
                var hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top
                }, 800, function(){
                    window.location.hash = hash;
                });
            }
        });
    });
  </script>
</body>
</html>