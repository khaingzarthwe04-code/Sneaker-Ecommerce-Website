<?php
include("head.php");
include("nav.php");
include("connect.php");

// Start session


// Check if the form is submitted
$show_alert = false;
if (isset($_POST['submit'])) {
    if (!isset($_SESSION['user']['uid'])) {
        // Guest user tried to submit, set flag to show alert
        $show_alert = true;
    } else {
        // Logged-in user, process the review
        $comment = $_POST['comment'];
        $rating = $_POST['rating'];
        $user_id = $_SESSION['user']['uid'];

        try {
            $sql = "INSERT INTO review (user_id, comment, rating) VALUES (:user_id, :comment, :rating)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'user_id' => $user_id,
                'comment' => $comment,
                'rating' => $rating
            ]);
            echo '<div class="thank-you-message">Thank you for your review!</div>';
            echo '<script>setTimeout(function(){ window.location.href = "reviewpage.php"; }, 2000);</script>';
        } catch (PDOException $e) {
            echo '<p style="text-align: center; color: #ff6b6b;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews - KickCo</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background:hsl(230, 100%, 98%);
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .container {
            margin-top: 5rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding: 40px 20px;
        }

        h1 {
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 40px;
            color: #2A2A4A;
            font-weight: bold;
        }

        /* Review Container with Horizontal Scroll */
        .review-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 0;
            position: relative;
        }

        .review-scroller {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            gap: 20px;
            padding: 20px 0;
            cursor: grab;
            user-select: none;
            -webkit-overflow-scrolling: touch; /* For smooth scrolling on iOS */
        }

        .review-scroller:active {
            cursor: grabbing;
        }

        .review-scroller::-webkit-scrollbar {
            height: 8px;
        }

        .review-scroller::-webkit-scrollbar-track {
            background: #e6f0fa;
            border-radius: 4px;
        }

        .review-scroller::-webkit-scrollbar-thumb {
            background: #5e72e4;
            border-radius: 4px;
        }

        .review-scroller::-webkit-scrollbar-thumb:hover {
            background: #a1c4fd;
        }

        /* Review Cards */
        .review-card {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            width: 300px;
            flex: 0 0 auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            text-align: left;
        }

        .review-card::before {
            content: '“';
            font-size: 3em;
            color: #5e72e4;
            position: absolute;
            top: 10px;
            left: 20px;
        }

        .comment {
            font-size: 1em;
            color: #666;
            line-height: 1.6;
            margin: 20px 0 10px;
            word-wrap: break-word;
        }

        .username {
            font-size: 1.1em;
            font-weight: bold;
            color: #2A2A4A;
            margin-bottom: 5px;
        }

        .role {
            font-size: 0.9em;
            color: #999;
        }

        .stars {
            color: #ffd700;
            font-size: 1em;
            margin-top: 5px;
        }

        /* Navigation Arrows */
        .scroll-nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .scroll-btn {
            background: #5e72e4;
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2em;
            transition: background 0.3s;
        }

        .scroll-btn:hover {
            background: #a1c4fd;
        }

        /* Thank You Message */
        .thank-you-message {
            text-align: center;
            padding: 10px;
            margin: 20px 0;
            color: #5e72e4;
            font-size: 1.1em;
            font-weight: bold;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        /* Review Form */
        .review-form {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin: 40px auto;
            max-width: 600px;
        }

        .review-form h2 {
            color: #2A2A4A;
            margin-top: 0;
            font-size: 1.5em;
            text-align: center;
        }

        .review-form textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            height: 100px;
            resize: vertical;
        }

        .star-rating {
            display: flex;
            justify-content: center;
            margin: 10px 0;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            font-size: 2em;
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s;
        }

        .star-rating input[type="radio"]:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ffd700;
        }

        .star-rating input[type="radio"]:checked + label {
            color: #ffd700;
        }

        .review-form input[type="submit"] {
            background: #5e72e4;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            display: block;
            margin: 0 auto;
        }

        .review-form input[type="submit"]:hover {
            background: #a1c4fd;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 20px 15px;
            }

            h1 {
                font-size: 2em;
            }

            .review-card {
                width: 250px;
                padding: 15px;
            }

            .review-card::before {
                font-size: 2.5em;
                top: 5px;
                left: 15px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.5em;
            }

            .review-card {
                width: 200px;
                padding: 10px;
            }

            .review-card::before {
                font-size: 2em;
                top: 5px;
                left: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Read What Our Customers Say</h1>

        <!-- Review Cards with Horizontal Scroll -->
        <div class="review-container">
            <div class="review-scroller" id="reviewScroller">
                <?php
                try {
                    $sql = "SELECT r.review_id, r.comment, r.rating, u.username 
                            FROM review r 
                            JOIN userinfo u ON r.user_id = u.uid";
                    $stmt = $pdo->query($sql);
                    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($reviews) {
                        foreach ($reviews as $review) {
                            $stars = str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']);
                            echo '
                            <div class="review-card">
                                <p class="comment">' . htmlspecialchars($review['comment']) . '</p>
                                <div class="username">' . htmlspecialchars($review['username']) . '</div>
                                <div class="role">Customer</div>
                                <div class="stars">' . $stars . '</div>
                            </div>';
                        }
                    } else {
                        echo '<p style="text-align: center; color: #666; width: 100%;">No reviews yet. Be the first to share your thoughts!</p>';
                    }
                } catch (PDOException $e) {
                    echo '<p style="text-align: center; color: #ff6b6b; width: 100%;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
                }
                ?>
            </div>
            <div class="scroll-nav">
                <button class="scroll-btn" id="scrollLeft">←</button>
                <button class="scroll-btn" id="scrollRight">→</button>
            </div>
        </div>

        <!-- Review Submission Form -->
        <div class="review-form">
            <h2>Submit Your Review</h2>
            <form action="" method="post">
                <textarea name="comment" placeholder="Write your review here..." required></textarea>
                <div class="star-rating">
                    <input type="radio" id="star5" name="rating" value="5" required><label for="star5">★</label>
                    <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                    <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                    <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                    <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                </div>
                <input type="submit" name="submit" value="Submit Review">
            </form>
        </div>
    </div>

    <?php include("footer.php"); ?>

    <script>
        // Your existing JavaScript for scrolling remains unchanged

        // Add alert for guest users
        <?php if ($show_alert): ?>
            alert("Please login to submit a review!");
        <?php endif; ?>

        // Horizontal scrolling with mouse drag
        const scroller = document.getElementById('reviewScroller');
        let isDown = false;
        let startX;
        let scrollLeft;

        scroller.addEventListener('mousedown', (e) => {
            isDown = true;
            scroller.style.cursor = 'grabbing';
            startX = e.pageX - scroller.offsetLeft;
            scrollLeft = scroller.scrollLeft;
        });

        scroller.addEventListener('mouseleave', () => {
            isDown = false;
            scroller.style.cursor = 'grab';
        });

        scroller.addEventListener('mouseup', () => {
            isDown = false;
            scroller.style.cursor = 'grab';
        });

        scroller.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - scroller.offsetLeft;
            const walk = (x - startX) * 2;
            scroller.scrollLeft = scrollLeft - walk;
        });

        document.getElementById('scrollLeft').addEventListener('click', () => {
            scroller.scrollBy({ left: -300, behavior: 'smooth' });
        });

        document.getElementById('scrollRight').addEventListener('click', () => {
            scroller.scrollBy({ left: 300, behavior: 'smooth' });
        });

        scroller.addEventListener('touchstart', (e) => {
            isDown = true;
            startX = e.touches[0].pageX - scroller.offsetLeft;
            scrollLeft = scroller.scrollLeft;
        });

        scroller.addEventListener('touchend', () => {
            isDown = false;
        });

        scroller.addEventListener('touchmove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.touches[0].pageX - scroller.offsetLeft;
            const walk = (x - startX) * 2;
            scroller.scrollLeft = scrollLeft - walk;
        });
    </script>
</body>
</html>