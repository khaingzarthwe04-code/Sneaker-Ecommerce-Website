<?php include("head.php"); ?>
<?php include("nav.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Returns - Kickco Sneakers</title>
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
            background-image: url(../customer/images/download.jpeg);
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
        .returns-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .returns-container h1 {
            text-align: center;
            font-size: 2rem;
            text-transform: uppercase;
            margin-bottom: 40px;
        }

        /* Two-column layout for larger screens */
        .returns-content {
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

        /* International Customers Section */
        .international-customers {
            background-color: #f5f5f5;
            padding: 20px;
            text-align: center;
            margin-top: 40px;
        }

        .international-customers p {
            font-size: 1rem;
            margin-bottom: 15px;
        }

        .contact-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #333;
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .contact-btn:hover {
            background-color: #555;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .returns-content {
                flex-direction: column;
            }

            .column {
                min-width: 100%;
            }

            .header-image {
                height: 150px;
                font-size: 2rem;
            }

            .returns-container h1 {
                font-size: 1.5rem;
            }

            .column h2 {
                font-size: 1rem;
            }

            .column p {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .returns-container {
                padding: 20px 10px;
            }

            .header-image {
                height: 120px;
                font-size: 1.5rem;
            }

            .returns-container h1 {
                font-size: 1.2rem;
            }

            .international-customers p {
                font-size: 0.9rem;
            }

            .contact-btn {
                font-size: 0.8rem;
                padding: 8px 16px;
            }
        }
    </style>
</head>
<>
    <!-- Header Image -->
    <div class="header-image">
        Returns
    </div>

    <!-- Main Returns Content -->
    <div class="returns-container">
        <h1>Common Return Questions</h1>
        <div class="returns-content">
            <!-- Left Column -->
            <div class="column">
                <h2>What is your return policy?</h2>
                <p>We want you to be happy with your purchase. If you are unsatisfied with your order, all eligible items can be returned for store credit within 14 days of the original purchase date. Once a return is started, please note that all tags must be attached, the packaging must be intact, and the product must be unused/unworn.</p>
                <p><strong>PLEASE NOTE:</strong> Any return request on orders made with bot type services and backlinks will be canceled at our discretion. Do NOT tape the shipping label directly to any shoe box. This makes the product ineligible, and these packages will no longer be eligible for return and will be returned to the sender.</p>

                <h2>How do I return an item?</h2>
                <p>Please click the link to the Feature Return Center to begin the returns process. Please DO NOT use the Return Center to cancel an order.</p>

                <h2>What are your return label and shipping fees?</h2>
                <p>All shipping fees are the responsibility of the customer. Once your return is authorized, you will receive a prepaid shipping label that’s cost will be deducted from your store credit balance.</p>

                <h2>What items are non-refundable?</h2>
                <p>All items marked as final sale.</p>
            </div>

            <!-- Right Column -->
            <div class="column">
                <h2>Which products are eligible for a return?</h2>
                <p>Eligible products can be returned within 14 days when purchased at any of our retail locations and online. This excludes special release items, sale items, and items indicated as final sale (all items will be noted in the product description).</p>

                <h2>Do you pay for return shipping costs?</h2>
                <p>We do not currently cover return shipping costs. All return shipping fees are the responsibility of the buyer.</p>

                <h2>Is it easy to return items?</h2>
                <p>Once your return is authorized, you’ll receive step-by-step instructions and a prepaid shipping label via email.</p>

                <h2>Do you offer cashback for refunds?</h2>
                <p>All items being returned are only eligible for store credit.</p>
            </div>
        </div>
    </div>

    <!-- International Customers Section -->
    <div class="international-customers">
        <p><strong>International Customers</strong></p>
        <p>If you wish to return an item, please contact customer support at kickcosneaker.com</a> for assistance.</p>
        <a href="contactus.php" class="contact-btn">Contact Us</a>
    </div>
    
</body>
<?php include("footer.php");?>
</html>