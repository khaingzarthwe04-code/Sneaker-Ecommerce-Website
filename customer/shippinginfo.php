<?php include("head.php"); ?>
<?php include("nav.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Information - Kickco Sneakers</title>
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
            background-image: url('../customer/images/a1.jpg');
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
        .shipping-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .shipping-container h1 {
            text-align: center;
            font-size: 2rem;
            text-transform: uppercase;
            margin-bottom: 40px;
        }

        /* Two-column layout for larger screens */
        .shipping-content {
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
            .shipping-content {
                flex-direction: column;
            }

            .column {
                min-width: 100%;
            }

            .header-image {
                height: 150px;
                font-size: 2rem;
            }

            .shipping-container h1 {
                font-size: 1.5rem;
            }

            .column h2 {
                font-size: 1rem;
            }

            .column p, .column ul {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .shipping-container {
                padding: 20px 10px;
            }

            .header-image {
                height: 120px;
                font-size: 1.5rem;
            }

            .shipping-container h1 {
                font-size: 1.2rem;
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
        Shipping Information
    </div>

    <!-- Main Shipping Content -->
    <div class="shipping-container">
        <h1>Shipping Information</h1>
        <div class="shipping-content">
            <!-- Left Column -->
            <div class="column">
                <h2>Domestic Shipping</h2>
                <p>We offer fast and reliable shipping options for all domestic orders within the United States. Tracking information will be emailed as soon as your order ships. Please note that delivery times are estimates and may vary based on location.</p>
                <ul>
                    <li>Standard Shipping: 5-7 Business Days</li>
                    <li>Two-Day Shipping: 2 Business Days</li>
                    <li>Next-Day Shipping: 1 Business Day</li>
                </ul>
                <p>Free standard shipping is available on all domestic orders over $100.</p>
            </div>

            <!-- Right Column -->
            <div class="column">
                <h2>International Shipping</h2>
                <p>We ship to select international destinations. Shipping times may vary based on location and customs processing. Tracking will be provided once your order ships.</p>
                <ul>
                    <li>Economy Shipping: 7-10 Days</li>
                    <li>Standard Shipping: 2-6 Days</li>
                    <li>Expedited Shipping: 1-4 Days</li>
                </ul>
                <p><strong>International Buyers:</strong> Taxes and duties are calculated at checkout based on your shipping address. These fees are the responsibility of the buyer and will be included in the final price. Please ensure your address is correct to avoid delays.</p>
            </div>
        </div>
    </div>
    <?php include("footer.php");?>
</body>
</html>