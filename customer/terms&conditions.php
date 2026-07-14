<?php include("head.php"); ?>
<?php include("nav.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - Kickco Sneakers</title>
    <style>
        /* Reset default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
        }

        /* Header Image Section */
        .header-image {
            width: 100%;
            height: 300px;
            background-image: url('../customer/images/banner1.jpg'); 
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            margin:3rem 0;
            font-size: 2.5rem;
            font-weight: bold;
            text-transform: uppercase;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        /* Main Content */
        .terms-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .terms-container h1 {
            text-align: center;
            font-size: 2rem;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .terms-container .last-updated {
            text-align: center;
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 40px;
        }

        /* Two-column layout for larger screens */
        .terms-content {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .column {
            flex: 1;
            min-width: 300px;
        }

        .column h2 {
            font-size: 1.2rem;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .column p {
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .column ul {
            list-style-type: disc;
            margin-left: 20px;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .column ul li {
            margin-bottom: 10px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .terms-content {
                flex-direction: column;
            }

            .column {
                min-width: 100%;
            }

            .header-image {
                height: 150px;
                font-size: 2rem;
            }

            .terms-container h1 {
                font-size: 1.5rem;
            }

            .terms-container .last-updated {
                font-size: 0.9rem;
            }

            .column h2 {
                font-size: 1rem;
            }

            .column p, .column ul {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .terms-container {
                padding: 20px 10px;
            }

            .header-image {
                height: 120px;
                font-size: 1.5rem;
            }

            .terms-container h1 {
                font-size: 1.2rem;
            }

            .terms-container .last-updated {
                font-size: 0.85rem;
            }

            .column h2 {
                font-size: 0.95rem;
            }

            .column p, .column ul {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header Image -->
    <div class="header-image">
        Terms and Conditions
    </div>

    <!-- Main Terms Content -->
    <div class="terms-container">
        <h1>Kickco General Terms & Conditions</h1>
        <div class="terms-content">
            <!-- Left Column -->
            <div class="column">
                <h2>Black Friday - Cyber Monday Sale 2024</h2>
                <p>All sales are final. Exclusions apply. Discount cannot be applied to previous purchases. Purchases with discount codes BLACKFRIDAY & CYBER50 are all final sale.</p>

                <h2>Prices & Payment</h2>
                <p>We accept the following forms of payment:</p>
                <p>Visa | KPay | AYAPay | PayPel</p>

                <h2>Shipping & Handling</h2>
                <p><strong>COVID-19 Update:</strong> Our team is taking all necessary precautions to keep our employees and customers safe during this time. Our utmost priority is the health and safety of our employees, customers, and community. Due to the extra measures our team is taking, this may cause a 2-3 day delay in order processing. However unlikely, as most orders are processed within 24-hours, don’t be alarmed if there is a delay. At this time there are no cancellations allowed.</p>
                <p>Customers will be emailed tracking information as soon as their order has been shipped. Shipping times may vary based on location and/or service, and are estimated during the checkout process. We do not guarantee these shipping times as a third party handles delivery.</p>
                <ul>
                    <li>Domestic Ground Shipping: 5-7 Business Days</li>
                    <li>Domestic Two Day Shipping: 2 Business Days</li>
                    <li>Domestic Next Day Shipping: 1 Business Day</li>
                    <li>International Economy Shipping: 7-10 Days</li>
                    <li>International Standard Shipping: 2-6 Days</li>
                    <li>International Expedited Shipping: 1-4 Days</li>
                </ul>
                <p><strong>International Buyers:</strong> Taxes and duty fees will be calculated based on the shipping address you provided at checkout. To ensure the correct amount is being generated, please provide your location to review the additional cost. Our shipping is based on the Delivery Duty Paid process, therefore all relevant taxes and duties will be automatically included in the final sales price.</p>
            </div>

            <!-- Right Column -->
            <div class="column">

                <h2>Security</h2>
                <p>For your protection, all payments are processed using SSL Encryption Technology. SSL utilizes a private key to encrypt your personal and credit card information.</p>

                <h2>Email Orders</h2>
                <p>Due to certain online selling restrictions, some items are listed as available via email order only. You can place the order by sending an email to <a href="#">@kickcosneaker.com</a>. Please include the style, size, and description in your request. We will send an invoice directly to the email provided for the item(s). Tracking will be emailed within 48 hours of order placement.</p>

                <h2>Returns & Exchanges</h2>
                <p>We’re sorry that your item did not work out. Please click the link to the Kickco Return Center to begin the returns process. Please DO NOT use the Return Center to cancel an order.</p>
                <p>All questions regarding an item’s return qualification can be found on the homepage or the link above.</p>
                <p>“On the ‘Returns Page’ please enter the same email you used for your order. You will be emailed the return instructions. Returns will only be accepted for items within 14 days from delivery of the product. ALL SALE/CLEARANCE items and any LIMITED RELEASE products are considered FINAL SALE and will NOT be eligible for return. Any other products that are not eligible for return will note such on the product page. Please note that all tags must be attached; the packaging must be intact, and the product must be unused/unworn. Please DO NOT tape the shipping label directly to any shoe box. This makes the product unsellable and these packages will be refused and return to the sender. Once the return is processed, the customer will be granted an online store credit equal to the amount of the item(s) returned, minus the shipping costs.”</p>
            </div>
        </div>
    </div>
    <?php include("footer.php");?>
</body>
</html>