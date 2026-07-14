<?php
include("head.php");
include("nav.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Reset default margins and ensure box-sizing */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
        }

        /* FAQ Header with Background Image */
        .faq-header {
            margin-top: 5rem;
            width: 100%;
            height: 50vh;
            background: url(../customer/images/photo_2025-04-07_00-24-16.jpg); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border: solid 1px #ccc;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .faq-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); /* Black overlay with 50% opacity */
            z-index: 1;
        }

        .f-image {
            position: relative;
            z-index: 2;
            text-align: center;
            color: #fff;
            padding: 20px;
        }

        .f-image h2 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .f-image h4 {
            font-size: 1.25rem;
            font-weight: normal;
        }

        /* FAQ Items Grid */
        .faq-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* 2 columns */
            grid-template-rows: repeat(2, auto); /* 2 rows */
            gap: 30px; /* Increased gap for spacing */
            padding: 40px; /* Increased padding */
            max-width: 1200px;
            margin: 0 auto;
        }

        .faq-item {
            background-color:#dee2e6;
            border-radius: 6px; /* Slightly larger radius */
            
            padding: 30px; /* Increased padding */
            min-height: 300px; /* Minimum height for larger cards */
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .faq-item h2 {
            color: rgb(12, 9, 37);
            display: flex;
            align-items: center;
            font-size: 22px; /* Larger font size */
            margin: 0 0 15px; /* Increased margin */
            font-weight: 700;
        }

        .faq-item h2 i {
            color: rgb(12, 9, 37);
            margin-right: 12px; /* Increased spacing */
            font-size: 24px; /* Larger icon */
        }

        .faq-item .question {
            margin: 8px 0; /* Increased spacing */
            font-size: 16px; /* Larger font size */
            color: #333;
            cursor: pointer;
        }

        .faq-item .answer {
            display: none;
            margin: 8px 0; /* Increased spacing */
            font-size: 16px; /* Larger font size */
            color: #666;
        }

        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .faq-container {
                grid-template-columns: repeat(2, 1fr); /* Still 2 columns */
                gap: 20px;
                padding: 30px;
            }

            .faq-item {
                padding: 25px;
                min-height: 250px;
            }

            .faq-item h2 {
                font-size: 20px;
            }

            .faq-item h2 i {
                font-size: 22px;
            }

            .faq-item .question, .faq-item .answer {
                font-size: 14px;
            }
        }

        @media (max-width: 768px) {
            .faq-header {
                height: 40vh;
            }

            .f-image h2 {
                font-size: 2rem;
            }

            .f-image h4 {
                font-size: 1rem;
            }

            .faq-container {
                grid-template-columns: 1fr; /* Single column */
                grid-template-rows: auto; /* Auto rows */
                gap: 15px;
                padding: 20px;
            }

            .faq-item {
                padding: 20px;
                min-height: 200px;
            }

            .faq-item h2 {
                font-size: 18px;
            }

            .faq-item h2 i {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
           .faq-header{
                height: 30vh;
                margin-top: 4rem;
            }

            .f-image h2 {
                font-size: 1.5rem;
            }

            .f-image h4 {
                font-size: 0.875rem;
            }

            .f-image {
                padding: 15px;
            }

            .faq-container {
                padding: 10px;
            }

            .faq-item {
                background-color:#dee2e6;
                padding: 15px;
                min-height: auto; /* Allow natural height on mobile */
            }

            .faq-item h2 {
                font-size: 16px;
            }

            .faq-item h2 i {
                font-size: 18px;
            }

            .faq-item .question, .faq-item .answer {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- FAQ Header -->
    <div class="faq-header">
        <div class="f-image">
            <h2>Frequently Asked Questions</h2>
            <h4>Check out our FAQ or feel free to contact us.</h4>
        </div>
    </div>

    <!-- FAQ Items -->
    <div class="faq-container">
        <div class="faq-item">
            <h2><i class="fas fa-question-circle"></i> YOUR ORDER</h2>
            <p class="question">Do I need to have an account to place an order?</p>
            <p class="answer">Yes, you have to create an account to place an order.</p>
            <p class="question">How do I edit, ask questions about, or cancel my order?</p>
            <p class="answer">You can edit or cancel your order by contacting our customer service.</p>
            <p class="question">I placed an order but haven’t received a confirmation yet. What should I do?</p>
            <p class="answer">Please check your spam folder or contact our customer service for assistance.</p>
            
        </div>
        <div class="faq-item">
            <h2><i class="fas fa-shipping-fast"></i> SHIPPING</h2>
            <p class="question">How long will it take orders to ship?</p>
            <p class="answer">Orders typically ship within 2-3 business days.</p>
            <p class="question">What are the shipping costs?</p>
            <p class="answer">Shipping costs vary depending on the destination and shipping method selected.</p>
            <p class="question">Is there free shipping?</p>
            <p class="answer">We offer free shipping on orders over a certain amount. Please check our shipping policy for details.</p>
            <p class="question">How will my order be shipped?</p>
            <p class="answer">Orders are shipped via standard shipping carriers such as UPS, FedEx, or USPS.</p>
            <p class="question">Do I need to pay for duty/tax fees?</p>
            <p class="answer">International orders may be subject to duty/tax fees, which are the responsibility of the customer.</p>
        </div>
        <div class="faq-item">
            <h2><i class="fas fa-credit-card"></i> PAYMENT</h2>
            <p class="question">How can I pay for my order?</p>
            <p class="answer">We accept various payment methods including credit cards, PayPal, and more.</p>
            <p class="question">Are there exchange rates or additional fees?</p>
            <p class="answer">Exchange rates and additional fees may apply for international orders.</p>
            <p class="question">My credit card was charged, but I don’t think my order went through. What should I do?</p>
            <p class="answer">Please contact our customer service for assistance with your order.</p>
        </div>
        <div class="faq-item">
            <h2><i class="fas fa-tshirt"></i> PRODUCT</h2>
            <p class="question">Are your products authentic?</p>
            <p class="answer">Yes, all of our products are 100% authentic.</p>
            <p class="question">Do you restock any of your products?</p>
            <p class="answer">Yes, we regularly restock popular items. Please check our website for updates.</p>
            <p class="question">The product I bought is now on promotion. Can I get the difference refunded?</p>
            <p class="answer">Unfortunately, we do not offer price adjustments for promotions.</p>
        </div>
    </div>

    <script>
        document.querySelectorAll('.question').forEach(item => {
            item.addEventListener('click', () => {
                const answer = item.nextElementSibling;
                answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
            });
        });
    </script>

    <?php include("footer.php"); ?>
</body>
</html>