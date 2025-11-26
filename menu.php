<?php
// menu.php
session_start();

// Ensure session and user structure
if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$user = $_SESSION['user'];

// MENU DATA with reliable food images (Unsplash)
$menu = [
  // PIZZA
  ['id'=>1, 'name'=>'Classic Margherita', 'price'=>850, 'category'=>'pizza', 'image'=>'https://uk.ooni.com/cdn/shop/articles/20220211142645-margherita-9920_e41233d5-dcec-461c-b07e-03245f031dfe.jpg?v=1737105431&width=1080'],
  ['id'=>2, 'name'=>'Pepperoni Feast', 'price'=>1100, 'category'=>'pizza', 'image'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9RONEgTQfYhF6qSPkKTByXK3LzSovQUGbFQ&s'],
  ['id'=>3, 'name'=>'BBQ Chicken Pizza', 'price'=>1200, 'category'=>'pizza', 'image'=>'https://www.pamperedchef.com/iceberg/com/recipe/11508-lg.jpg'],
  ['id'=>4, 'name'=>'Veggie Supreme Pizza', 'price'=>950, 'category'=>'pizza', 'image'=>'https://api.pizzahut.io/v1/content/en-in/in-1/images/pizza/veggie-supreme.4bbddf98eccea9929192db1494ba3678.1.jpg'],

  // BURGER
  ['id'=>7, 'name'=>'Classic Beef Burger', 'price'=>650, 'category'=>'burger', 'image'=>'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=900&q=80'],
  ['id'=>8, 'name'=>'Crispy Zinger', 'price'=>550, 'category'=>'burger', 'image'=>'https://images.unsplash.com/photo-1553979459-d2229ba7433b?auto=format&fit=crop&w=900&q=80'],
  ['id'=>9, 'name'=>'Cheese Burger', 'price'=>700, 'category'=>'burger', 'image'=>'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=80'],

  // PASTA
  ['id'=>12,'name'=>'Creamy Alfredo','price'=>750,'category'=>'pasta','image'=>'https://www.twistandmake.com/hs-fs/hubfs/twist-and-make-images/New-Twist-and-Make-Recipes/640-Images/147-creamy-chicken-alfredo-eden.jpg?width=640&height=640&name=147-creamy-chicken-alfredo-eden.jpg'],
  ['id'=>13,'name'=>'Spicy Arrabbiata','price'=>700,'category'=>'pasta','image'=>'https://www.recipetineats.com/tachyon/2023/10/Penne-Arrabbiata-4.jpg'],
  ['id'=>14,'name'=>'Pesto Pasta','price'=>800,'category'=>'pasta','image'=>'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=900&q=80'],

  // LOADED FRIES
  ['id'=>16,'name'=>'Cheese & Bacon Fries','price'=>500,'category'=>'fries','image'=>'https://www.dinneratthezoo.com/wp-content/uploads/2019/12/cheese-fries-5.jpg'],
  ['id'=>17,'name'=>'Chili Cheese Fries','price'=>450,'category'=>'fries','image'=>'https://images.ctfassets.net/hhv516v5f7sj/7oicZUIjczoHLVEApp2ukR/1e2bef456731195c3c721f809b05c2ea/chilicheesefries_1000x1000.jpg'],
  ['id'=>18,'name'=>'Loaded Nacho Fries','price'=>550,'category'=>'fries','image'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThHdznCrdfH-FJFmT8fUGK-zVzdt5dCIpXqg&s'],
];


?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Khan's Kitchen — Menu</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background:linear-gradient(90deg,var(--primary-color),var(--accent-color));">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="#">Khan's Kitchen</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link category-link active" href="#" data-category="all">All</a></li>
        <li class="nav-item"><a class="nav-link category-link" href="#" data-category="pizza">Pizza</a></li>
        <li class="nav-item"><a class="nav-link category-link" href="#" data-category="burger">Burger</a></li>
        <li class="nav-item"><a class="nav-link category-link" href="#" data-category="pasta">Pasta</a></li>
        <li class="nav-item"><a class="nav-link category-link" href="#" data-category="fries">Loaded Fries</a></li>
      </ul>
      <div class="d-flex align-items-center text-white">
        <small class="me-3">Welcome, <b><?php echo htmlspecialchars($user['name']); ?></b></small>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<main class="container my-5">
  <div class="row g-4" id="food-items-container"></div>
</main>

<!-- floating cart -->
<button id="floating-cart-btn" class="btn btn-danger rounded-circle position-fixed shadow cart-button">
  <i class="bi bi-cart3" style="font-size:18px;color:#fff;"></i>
  <span id="cart-badge" class="badge bg-white text-danger cart-count">0</span>
</button>

<!-- cart sidebar -->
<div id="cart-sidebar" class="cart-sidebar">
  <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
    <h5 class="mb-0">Your Cart</h5>
    <button id="close-cart-btn" class="btn btn-sm btn-outline-secondary">Close</button>
  </div>

  <div id="cart-items" class="p-2" style="overflow-y:auto; max-height:60vh;"></div>

  <div class="p-3 border-top">
    <div class="d-flex justify-content-between mb-2"><span>Subtotal:</span><strong id="cart-subtotal">Rs. 0</strong></div>
    <div class="d-flex justify-content-between mb-2"><span>Delivery:</span><strong id="delivery-charges">Rs. 100</strong></div>
    <div class="d-flex justify-content-between mb-3 fw-bold"><span>Total:</span><strong id="cart-total">Rs. 0</strong></div>
    <button id="checkout-btn" class="btn btn-danger w-100">Checkout</button>
  </div>
</div>

<!-- checkout modal (summary) -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Order Summary</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="checkout-summary"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button id="place-order-btn" type="button" class="btn btn-success">Place Order</button>
      </div>
    </div>
  </div>
</div>

<script>
  const MENU_DATA = <?php echo json_encode($menu, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>
