<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow CORS for frontend access
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Include database connection
require_once 'connect.php';

// Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// API endpoint logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $userInput = sanitizeInput($input['message'] ?? '');

    $response = "I'm sorry, I didn't understand that. How can I assist you with KickCo Sneakers?";
    $userInputLower = strtolower($userInput);

    try {
        // Chatbot responses
        if (strpos($userInputLower, "hello") !== false || strpos($userInputLower, "hi") !== false) {
            $response = "Hey there! Welcome to KickCo Sneakers. I'm your sneaker expert—how can I assist you today?";
        } 
        elseif (strpos($userInputLower, "products") !== false || strpos($userInputLower, "sneakers") !== false) {
            $sql = "SELECT product_name, brand, price, category FROM product_info LIMIT 5";
            $stmt = $pdo->query($sql);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($products) {
                $response = "Check out some of our hottest sneakers:\n";
                foreach ($products as $product) {
                    $response .= "- {$product['product_name']} by {$product['brand']} (\${$product['price']}, {$product['category']})\n";
                }
                $response .= "Want to know more about any of these or something specific like 'best for running'?";
            } else {
                $response = "Looks like our sneaker stock is low right now—check back soon!";
            }
        } 
        elseif (strpos($userInputLower, "order status") !== false) {
            preg_match('/order status (\d+)/', $userInputLower, $matches);
            if (isset($matches[1])) {
                $orderId = (int)$matches[1];
                $sql = "SELECT order_status, total_amount FROM orders WHERE order_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$orderId]);
                $order = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($order) {
                    $response = "Order #$orderId is currently {$order['order_status']}. Total: \${$order['total_amount']}. Need help with anything else sneaker-related?";
                } else {
                    $response = "No order found with ID #$orderId. Double-check the number!";
                }
            } else {
                $response = "Please give me an order ID (e.g., 'order status 37') so I can track your kicks!";
            }
        } 
        elseif (strpos($userInputLower, "colors") !== false) {
            $sql = "SELECT color_name FROM color_table";
            $stmt = $pdo->query($sql);
            $colors = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($colors) {
                $response = "Our sneakers come in these dope colors:\n";
                foreach ($colors as $color) {
                    $response .= "- {$color['color_name']}\n";
                }
                $response .= "Got a favorite color in mind?";
            } else {
                $response = "No colors listed yet—stay tuned for more sneaker drops!";
            }
        } 
        elseif (strpos($userInputLower, "sizes") !== false) {
            $sql = "SELECT size_value FROM sizes";
            $stmt = $pdo->query($sql);
            $sizes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($sizes) {
                $response = "We’ve got these sizes for your kicks:\n";
                foreach ($sizes as $size) {
                    $response .= "- {$size['size_value']}\n";
                }
                $response .= "Need help finding the right fit?";
            } else {
                $response = "No sizes available right now—check back for restocks!";
            }
        } 
        elseif (strpos($userInputLower, "price") !== false && strpos($userInputLower, "of") !== false) {
            preg_match('/price of (.*)/', $userInputLower, $matches);
            if (isset($matches[1])) {
                $productName = trim($matches[1]);
                $sql = "SELECT product_name, price FROM product_info WHERE LOWER(product_name) LIKE ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(["%$productName%"]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($product) {
                    $response = "The {$product['product_name']} retails for \${$product['price']}. A steal for that sneaker heat!";
                } else {
                    $response = "Couldn’t find '$productName' in our lineup. Try something like 'price of Air Jordan 1'!";
                }
            } else {
                $response = "Which sneaker’s price are you after? Say something like 'price of Nike Air Max'.";
            }
        } 
        elseif (strpos($userInputLower, "brands") !== false) {
            $sql = "SELECT DISTINCT brand FROM product_info";
            $stmt = $pdo->query($sql);
            $brands = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($brands) {
                $response = "We carry these iconic sneaker brands:\n";
                foreach ($brands as $brand) {
                    $response .= "- {$brand['brand']}\n";
                }
                $response .= "Which brand’s your vibe?";
            } else {
                $response = "No brands in stock yet—stay tuned for the freshest drops!";
            }
        } 
        elseif (strpos($userInputLower, "best") !== false && (strpos($userInputLower, "running") !== false || strpos($userInputLower, "casual") !== false || strpos($userInputLower, "basketball") !== false)) {
            $category = '';
            if (strpos($userInputLower, "running") !== false) $category = 'Running';
            elseif (strpos($userInputLower, "casual") !== false) $category = 'Casual';
            elseif (strpos($userInputLower, "basketball") !== false) $category = 'Basketball';

            if ($category) {
                $sql = "SELECT product_name, brand, price FROM product_info WHERE category = ? LIMIT 3";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$category]);
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if ($products) {
                    $response = "Here are the best {$category} sneakers we’ve got:\n";
                    foreach ($products as $product) {
                        $response .= "- {$product['product_name']} by {$product['brand']} (\${$product['price']})\n";
                    }
                    $response .= "Ready to lace up?";
                } else {
                    $response = "No {$category} sneakers right now—check back for the next drop!";
                }
            }
        } 
        elseif (strpos($userInputLower, "tell me about") !== false || strpos($userInputLower, "info on") !== false) {
            preg_match('/(tell me about|info on) (.*)/', $userInputLower, $matches);
            if (isset($matches[2])) {
                $productName = trim($matches[2]);
                $sql = "SELECT product_name, brand, category, price FROM product_info WHERE LOWER(product_name) LIKE ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(["%$productName%"]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($product) {
                    $response = "Here’s the scoop on {$product['product_name']}:\n- Brand: {$product['brand']}\n- Category: {$product['category']}\n- Price: \${$product['price']}\nA classic pick for sneakerheads!";
                } else {
                    $response = "I couldn’t find '$productName' in our collection. Try another sneaker name!";
                }
            } else {
                $response = "What sneaker do you want to know about? Say 'tell me about Air Jordan 1'.";
            }
        } 
        elseif (strpos($userInputLower, "sneaker fact") !== false || strpos($userInputLower, "trivia") !== false) {
            $facts = [
                "Did you know? The first Air Jordan sneaker dropped in 1985 and was banned by the NBA!",
                "Sneakerheads call rare kicks 'grails'—what’s your holy grail sneaker?",
                "The most expensive sneaker ever sold was a pair of Nike Air Yeezy 1s for \$1.8 million!",
                "Converse All Stars were originally made for basketball in 1917—talk about a glow-up!"
            ];
            $response = $facts[array_rand($facts)];
        } 
        elseif (strpos($userInputLower, "help") !== false) {
            $response = "I’m your sneaker guru! I can help with:\n- Products (e.g., 'sneakers')\n- Order status (e.g., 'order status 37')\n- Colors/Sizes (e.g., 'colors', 'sizes')\n- Prices (e.g., 'price of Nike Air Max')\n- Brands (e.g., 'brands')\n- Recommendations (e.g., 'best running sneakers')\n- Sneaker info (e.g., 'tell me about Air Jordan 1')\n- Fun facts (e.g., 'sneaker fact')\nWhat’s on your mind?";
        }

        // Send JSON response
        echo json_encode(['response' => $response, 'status' => 'success']);
    } catch (PDOException $e) {
        echo json_encode(['response' => 'Error: ' . $e->getMessage(), 'status' => 'error']);
    }
} else {
    echo json_encode(['response' => 'Invalid request method. Use POST.', 'status' => 'error']);
}
?>