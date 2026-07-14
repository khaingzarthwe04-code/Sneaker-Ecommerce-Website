<?php
include("head.php");
include("nav.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - KickCo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            background: hsl(230, 100%, 98%);
            font-family: Arial, sans-serif;
        }

        .contact_container {
            margin-top: 6rem;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            padding: 30px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Left Column (Contact Details) */
        .left-column {
            flex: 1;
            min-width: 300px;
            background: #fff;
            border-radius: 8px;
            padding: 20px;
        }

        .left-column h2 {
            font-size: 1.8rem;
            color: rgb(13, 13, 82);
            margin-bottom: 20px;
        }

        .contact-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            justify-content: center;
        }

        .info-box {
            padding: 10px;
            text-align: center;
            align-items: center;
        }

        .info-box i {
            font-size: 1.5rem;
            color: rgb(13, 13, 82);
            margin-bottom: 10px;
        }

        .info-box h3 {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .info-box p {
            font-size: 0.9rem;
            color: #555;
            margin: 5px 0;
        }

        /* Right Column (Contact Form) */
        .right-column {
            flex: 1;
            min-width: 400px;
            background: #e5e7eb;
            border-radius: 8px;
            padding: 20px;
        }

        .right-column h2 {
            font-size: 1.5rem;
            color: rgb(13, 13, 82);
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .contact-form-group {
            margin-bottom: 15px;
        }

        .contact-form-group label {
            font-size: 0.9rem;
            color: #333;
            margin-bottom: 5px;
            display: block;
        }

        .contact-form-group label span {
            color: red;
        }
        
        .contact-form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .contact-form-control::placeholder {
            color: #aaa;
        }

        .contact-form-control.textarea {
            height: 100px;
            resize: vertical;
        }

        .contact-form-row {
            display: flex;
            gap: 15px;
        }

        .contact-form-row .contact-form-group {
            flex: 1;
        }

        .contact-btn-submit {
            background: rgb(13, 13, 82);
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 4px;
            width: 100%;
            font-size: 1rem;
            cursor: pointer;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .contact-btn-submit:hover {
            background: #24262b;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .contact_container {
                flex-direction: column;
                padding: 20px;
                gap: 20px;
            }

            .left-column, .right-column {
                flex: 100%;
            }

            .contact-info {
                grid-template-columns: 1fr;
            }

            .right-column h2 {
                font-size: 1.3rem;
            }

            .contact-form-row {
                flex-direction: column;
                gap: 0;
            }
        }

        @media (max-width: 480px) {
            .contact_container {
                padding: 10px;
            }

            .left-column, .right-column {
                padding: 15px;
            }

            .left-column h2, .right-column h2 {
                font-size: 1.1rem;
            }

            .contact-form-control {
                padding: 8px;
                font-size: 0.9rem;
            }

            .contact-btn-submit {
                padding: 10px;
                font-size: 0.9rem;
            }

            .info-box h3 {
                font-size: 1rem;
            }

            .info-box p {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="contact_container">
        <!-- Left Column -->
        <div class="left-column">
            <h2>Get In Touch With Us Now!</h2>
            <div class="contact-info">
                <div class="info-box">
                    <i class="fas fa-phone"></i>
                    <h3>Phone Number</h3>
                    <p>+123 343 6789</p>
                </div>
                <div class="info-box">
                    <i class="fas fa-envelope"></i>
                    <h3>Email</h3>
                    <p>kickco@gmail.com</p>
                </div>
                <div class="info-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Location</h3>
                    <p>981 New Loudon Rd</p>
                </div>
                <div class="info-box">
                    <i class="fas fa-clock"></i>
                    <h3>Working Hours</h3>
                    <p>Monday To Saturday<br>09:00 AM to 06:00 PM</p>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="right-column">
            <h2>Contact Us</h2>
            <form action="submit_contact.php" method="post">
                <div class="contact-form-group">
                    <label for="username">Username <span>*</span></label>
                    <input placeholder="Username" type="text" id="username" name="username" class="contact-form-control" required>
                </div>
                <div class="contact-form-group">
                    <label for="email">Email Address <span>*</span></label>
                    <input placeholder="Email" type="email" id="email" name="email" class="contact-form-control" required>
                </div>
                <div class="contact-form-group">
                    <label for="contact_message">Message <span>*</span></label>
                    <textarea placeholder="Enter the Message" id="contact_message" name="contact_message" class="contact-form-control textarea" required></textarea>
                </div>
                <button type="submit" class="contact-btn-submit">SUBMIT <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</body>
<?php
include("footer.php");
?>
</html>