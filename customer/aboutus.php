<?php
include("head.php");
include("nav.php");
?>

<!DOCTYPE html>
< lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - KickCo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            background: #1a1a1a; /* Dark background to match the Astron theme */
            color: #fff;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* Hero Section */
        .hero-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 50px;
            max-width: 1200px;
            margin: 0 auto;
            margin-top: 6rem;
            flex-wrap: wrap;
            gap: 200px;
        }

        .hero-text {
            flex: 1;
            min-width: 300px;
        }

        .hero-text h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .hero-text p {
            font-size: 1rem;
            color: #ccc;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .breadcrumb {
            font-size: 0.9rem;
            color: #888;
        }

        .breadcrumb a {
            color: #fff;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .hero-image {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: 20%;
        }

        /* Who We Are Section */
        .who-we-are {
            display: flex;
            background: #2a2a2a;
            padding: 50px;
            max-width: 1200px;
            margin: 0 auto;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .who-we-are-image {
            flex: 1;
            min-width: 300px;
        }

        .who-we-are-image img {
            max-width: 100%;
            border-radius: 8px;
        }

        .who-we-are-text {
            flex: 1;
            min-width: 300px;
            padding-left: 30px;
        }

        .who-we-are-text h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .who-we-are-text p {
            font-size: 1rem;
            color: #ccc;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .who-we-are-text ul {
            list-style: none;
            padding: 0;
            margin-bottom: 20px;
        }

        .who-we-are-text ul li {
            font-size: 0.9rem;
            color: #ccc;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .who-we-are-text ul li i {
            margin-right: 10px;
            color: #fff;
        }

        .btn {
            background: #fff;
            color: #1a1a1a;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .btn:hover {
            background: #ccc;
        }

        /* Stats Section */
        .stats-section {
            max-width: 1200px;
            margin: 50px auto;
            padding: 50px;
            text-align: center;
        }

        .stats-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .stat-box {
            flex: 1;
            min-width: 200px;
        }

        .stat-box h3 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .stat-box p {
            font-size: 1rem;
            color: #ccc;
        }

        /* Explore Section */
        .explore-section {
            position: relative;
            text-align: center;
            padding: 100px 20px;
            background: url('../customer/images/photo_2025-04-07_11-13-28.jpg') no-repeat center center/cover;
        }

        .explore-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7); /* Dark overlay */
        }

        .explore-section h2 {
            position: relative;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .explore-section p {
            position: relative;
            font-size: 1rem;
            color: #ccc;
            margin-bottom: 20px;
        }

        .explore-section .btn {
            position: relative;
        }

    
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-section, .who-we-are {
                flex-direction: column;
                padding: 20px;
            }

            .who-we-are-text {
                padding-left: 0;
                padding-top: 20px;
            }

            .hero-text h1, .who-we-are-text h2, .stats-section h2, .explore-section h2 {
                font-size: 2rem;
            }

            .stats {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .hero-text h1, .who-we-are-text h2, .stats-section h2, .explore-section h2 {
                font-size: 1.5rem;
            }

            .stat-box h3 {
                font-size: 1.5rem;
            }

           
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-text">
            <h1>About Us</h1>
            <p>At KickCo, we’re passionate about sneakers and the culture that surrounds them. Our mission is to bring you the best selection of sneakers from top brands, ensuring quality, style, and comfort in every step.</p>
            <div class="breadcrumb">
                <a href="index.php">Home</a> > About Us
            </div>
        </div>
        <div class="hero-image">
            <img src="images/photo_2025-04-07_11-01-27.jpg" alt="Sneaker Image" style="width: 400px;height:400px;">
        </div>
    </section>

    <!-- Who We Are Section -->
    <section class="who-we-are">
        <div class="who-we-are-image">
            <img src="images/photo_2025-04-07_10-51-12.jpg" alt="Sneaker Culture">
        </div>
        <div class="who-we-are-text">
            <h2>Who We Are<br>A Community Of Sneaker Enthusiasts</h2>
            <p>We started KickCo with a simple goal: to create a space where sneaker lovers can find their perfect pair. From limited-edition drops to everyday classics, we curate a collection that celebrates sneaker culture and innovation.</p>
            <ul>
                <li><i class="fas fa-check"></i> Curated Selection</li>
                <li><i class="fas fa-check"></i> Authentic Products</li>
                <li><i class="fas fa-check"></i> Fast Shipping</li>
                <li><i class="fas fa-check"></i> Customer Satisfaction</li>
            </ul>
            <a href="productpage.php" class="btn">Get Started</a>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <h2>About Us<br>Sneaker Community For Everyone</h2>
        <div class="stats">
            <div class="stat-box">
                <h3>10,000+</h3>
                <p>Active Members</p>
            </div>
            <div class="stat-box">
                <h3>5</h3>
                <p>Years of Experience</p>
            </div>
            <div class="stat-box">
                <h3>50+</h3>
                <p>Brands</p>
            </div>
            <div class="stat-box">
                <h3>100+</h3>
                <p>Sneaker Drops</p>
            </div>
        </div>
    </section>

    <!-- Explore Section -->
    <section class="explore-section">
        <h2>Let’s Explore With Us</h2>
        <p>Join the KickCo community and discover the latest sneaker trends, exclusive releases, and more. Step into style with us today!</p>
        <a href="contactus.php" class="btn">Join Us Now</a>
    </section>

    
</body>
<?php include("footer.php");?>
</html>