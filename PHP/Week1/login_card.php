<?php
session_start();

$products = [
    1 => ["id"=>1,"name"=>"LeBron Max Air","category"=>"KIDS BACKPACK","price"=>65,"image"=>"https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400"],
    2 => ["id"=>2,"name"=>"Red Travel Bag","category"=>"SCHOOL BACKPACK","price"=>55,"image"=>"https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=400"],
    3 => ["id"=>3,"name"=>"Sport Running Shoes","category"=>"RUN SHOES","price"=>72,"image"=>"https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400"],
    4 => ["id"=>4,"name"=>"Classic Hand Bag","category"=>"FASHION BAG","price"=>48,"image"=>"https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400"]
];

$message = "";

if(isset($_POST['add'])){
    $id = $_POST['id'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}
if(isset($_POST['remove'])){
    unset($_SESSION['cart'][$_POST['id']]);
}
if(isset($_POST['clear'])){
    $_SESSION['cart'] = [];
}
if(isset($_POST['buy'])){
    if(!empty($_SESSION['cart'])){
        $total = 0;
        foreach($_SESSION['cart'] as $id=>$qty){
            $total += $products[$id]['price'] * $qty;
        }
        $message = "Purchase Success! Total: $$total";
        $_SESSION['cart'] = [];
    } else {
        $message = "Cart is empty!";
    }
}

$cart = $_SESSION['cart'] ?? [];
$totalProducts = count($cart); // distinct product types in cart
$totalItems = 0;
$totalPrice = 0;
foreach($cart as $id=>$qty){
    $totalItems += $qty;
    $totalPrice += $products[$id]['price'] * $qty;
}

// First cart item for display
$firstCartItem = null;
foreach($cart as $id=>$qty){
    $firstCartItem = ['product'=>$products[$id],'qty'=>$qty];
    break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>PHP Logic Card Shop</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

body{
  font-family:'Barlow',sans-serif;
  background:#ebebeb;
  min-height:100vh;
}

/* MESSAGE */
.message{
  background:#dff0d8;
  color:#3c763d;
  padding:10px 20px;
  text-align:center;
  font-weight:600;
  font-size:.9rem;
}

/* LAYOUT */
.layout{
  max-width:1050px;
  margin:28px auto;
  display:grid;
  grid-template-columns:1fr 270px;
  gap:20px;
  padding:0 14px;
}

/* PRODUCT GRID */
.products{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:14px;
}

/* CARD */
.card{
  background:#fff;
  display:flex;
  align-items:stretch;
  overflow:hidden;
  box-shadow:0 1px 6px rgba(0,0,0,.09);
}

.card-img{
  width:120px;
  min-height:145px;
  object-fit:cover;
  flex-shrink:0;
}

.card-body{
  padding:14px 12px 12px;
  display:flex;
  flex-direction:column;
  flex:1;
}

.card-category{
  font-family:'Barlow Condensed',sans-serif;
  font-size:.65rem;
  font-weight:700;
  letter-spacing:2px;
  color:#cc0000;
  text-transform:uppercase;
  margin-bottom:1px;
}

.card-name{
  font-family:'Barlow Condensed',sans-serif;
  font-size:1.05rem;
  font-weight:800;
  text-transform:uppercase;
  line-height:1.1;
  margin-bottom:5px;
}

.card-price{
  font-family:'Barlow Condensed',sans-serif;
  font-size:1.35rem;
  font-weight:700;
  margin-bottom:5px;
}

.card-desc{
  font-size:.72rem;
  color:#666;
  line-height:1.45;
  flex:1;
  margin-bottom:8px;
}

.colors{
  display:flex;
  gap:4px;
  margin-bottom:9px;
}

.color-dot{
  width:12px;height:12px;
  border-radius:50%;
  border:1.5px solid #ccc;
  display:inline-block;
}

.btn-add{
  background:#fff;
  color:#111;
  border:1.5px solid #111;
  font-family:'Barlow Condensed',sans-serif;
  font-size:.7rem;
  font-weight:700;
  letter-spacing:1.5px;
  text-transform:uppercase;
  padding:6px 0;
  cursor:pointer;
  width:100%;
  transition:background .15s,color .15s;
}

.btn-add:hover{background:#111;color:#fff}

/* LOGIC CARD */
.logic-card{
  background:#fff;
  box-shadow:0 1px 6px rgba(0,0,0,.09);
  padding:18px 16px;
  height:fit-content;
  position:sticky;
  top:24px;
}

.logic-title{
  display:flex;
  align-items:center;
  gap:7px;
  font-family:'Barlow Condensed',sans-serif;
  font-size:.85rem;
  font-weight:800;
  color:#cc0000;
  text-transform:uppercase;
  letter-spacing:2px;
  margin-bottom:16px;
}

/* STAT ROWS */
.stat{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:11px 0;
  border-top:1px solid #eee;
}

.stat-left{
  display:flex;
  align-items:center;
  gap:8px;
}

.stat-icon{
  width:30px;height:30px;
  background:#fff0f0;
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;
}

.stat-label{
  font-size:.72rem;
  color:#888;
  line-height:1.3;
}

.stat-label strong{
  display:block;
  font-family:'Barlow Condensed',sans-serif;
  font-size:.78rem;
  color:#555;
  font-weight:600;
  letter-spacing:.5px;
  text-transform:uppercase;
}

.stat-value{
  font-family:'Barlow Condensed',sans-serif;
  font-size:1.15rem;
  font-weight:700;
  color:#111;
}

.stat-value.red{
  color:#cc0000;
  font-size:1.3rem;
}

/* CART ITEM PREVIEW */
.cart-preview{
  padding:10px 0;
  border-top:1px solid #eee;
}

.preview-name{
  font-family:'Barlow Condensed',sans-serif;
  font-size:.82rem;
  font-weight:700;
  text-transform:uppercase;
}

.preview-price{
  font-size:.72rem;
  color:#888;
  margin-bottom:5px;
}

.preview-controls{
  display:flex;
  gap:5px;
  align-items:center;
}

.qty-box{
  background:#111;
  color:#fff;
  font-family:'Barlow Condensed',sans-serif;
  font-size:.8rem;
  font-weight:700;
  width:26px;height:26px;
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;
}

.rm-btn{
  background:none;
  border:1px solid #ddd;
  color:#999;
  font-size:.65rem;
  cursor:pointer;
  padding:3px 7px;
  font-family:'Barlow Condensed',sans-serif;
  font-weight:700;
  text-transform:uppercase;
  transition:border-color .15s,color .15s;
}

.rm-btn:hover{border-color:#cc0000;color:#cc0000}

/* MOTIVATIONAL */
.motive{
  display:flex;
  gap:9px;
  align-items:flex-start;
  padding:11px 0;
  border-top:1px solid #eee;
}

.motive-icon{
  width:30px;height:30px;
  background:#fff0f0;
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;
  margin-top:1px;
}

.motive-text{
  font-size:.72rem;
  color:#777;
  line-height:1.55;
}

.motive-text a{
  color:#cc0000;
  font-weight:600;
  text-decoration:none;
}

/* BUTTONS */
.btn-pay{
  width:100%;
  background:#cc0000;
  color:#fff;
  border:none;
  font-family:'Barlow Condensed',sans-serif;
  font-size:.95rem;
  font-weight:700;
  letter-spacing:2px;
  text-transform:uppercase;
  padding:13px;
  cursor:pointer;
  margin-top:14px;
  transition:background .15s;
}

.btn-pay:hover{background:#aa0000}

.btn-clear{
  width:100%;
  background:#fff;
  color:#888;
  border:1px solid #ddd;
  font-family:'Barlow Condensed',sans-serif;
  font-size:.78rem;
  font-weight:600;
  letter-spacing:1px;
  padding:8px;
  cursor:pointer;
  margin-top:7px;
  text-transform:uppercase;
  transition:border-color .15s,color .15s;
}

.btn-clear:hover{border-color:#cc0000;color:#cc0000}

.empty-note{
  font-size:.75rem;
  color:#bbb;
  text-align:center;
  padding:8px 0;
}

@media(max-width:720px){
  .layout{grid-template-columns:1fr}
  .products{grid-template-columns:1fr}
}
</style>
</head>
<body>

<?php if($message): ?>
<div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="layout">

  <!-- PRODUCTS -->
  <div class="products">
    <?php
    $colors = [
      1=>['#1a1a1a','#cc0000'],
      2=>['#cc0000','#1a1a1a'],
      3=>['#cc0000','#1a1a1a','#2255cc'],
      4=>['#c87533','#1a1a1a'],
    ];
    foreach($products as $p):
    ?>
    <div class="card">
      <img class="card-img" src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
      <div class="card-body">
        <div class="card-category"><?= htmlspecialchars($p['category']) ?></div>
        <div class="card-name"><?= htmlspecialchars($p['name']) ?></div>
        <div class="card-price">$<?= number_format($p['price'],2) ?></div>
        <div class="card-desc">This product is designed for daily use with a clean design, comfortable style, and modern look.</div>
        <div class="colors">
          <?php foreach($colors[$p['id']] as $c): ?>
          <span class="color-dot" style="background:<?= $c ?>"></span>
          <?php endforeach; ?>
        </div>
        <form method="post">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="btn-add" name="add">+ ADD TO CART</button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- LOGIC CARD -->
  <aside>
    <div class="logic-card">

      <div class="logic-title">
        <!-- chart icon -->
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24">
          <path d="M18 20V10M12 20V4M6 20v-6" stroke="#cc0000" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
        PHP Logic Card
      </div>

      <!-- Total Products -->
      <div class="stat">
        <div class="stat-left">
          <div class="stat-icon">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
              <path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z" stroke="#cc0000" stroke-width="2"/>
              <path d="M16 3H8v4h8V3z" stroke="#cc0000" stroke-width="2"/>
            </svg>
          </div>
          <div class="stat-label"><strong>Total Products</strong></div>
        </div>
        <div class="stat-value"><?= $totalProducts ?></div>
      </div>

      <!-- Total Items Cart -->
      <div class="stat">
        <div class="stat-left">
          <div class="stat-icon">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
              <circle cx="9" cy="21" r="1" stroke="#cc0000" stroke-width="2"/>
              <circle cx="20" cy="21" r="1" stroke="#cc0000" stroke-width="2"/>
              <path d="M1 1h4l2.68 13.39a2 2 0 001.98 1.61h9.72a2 2 0 001.97-1.67L23 6H6" stroke="#cc0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="stat-label"><strong>Total Items Cart</strong></div>
        </div>
        <div class="stat-value"><?= $totalItems ?></div>
      </div>

      <!-- Total Price -->
      <div class="stat">
        <div class="stat-left">
          <div class="stat-icon">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" stroke="#cc0000" stroke-width="2"/>
              <path d="M12 6v6l4 2" stroke="#cc0000" stroke-width="2" stroke-linecap="round"/>
            </svg>
          </div>
          <div class="stat-label"><strong>Total Price</strong></div>
        </div>
        <div class="stat-value red">$<?= number_format($totalPrice,2) ?></div>
      </div>

      <!-- Cart item preview -->
      <?php if($firstCartItem): $ci=$firstCartItem['product']; $cq=$firstCartItem['qty']; ?>
      <div class="cart-preview">
        <div class="preview-name"><?= htmlspecialchars($ci['name']) ?></div>
        <div class="preview-price">$<?= number_format($ci['price'],2) ?> usd</div>
        <div class="preview-controls">
          <span class="qty-box"><?= $cq ?></span>
          <form method="post" style="margin:0">
            <input type="hidden" name="id" value="<?= $ci['id'] ?>">
            <button class="rm-btn" name="remove">Remove</button>
          </form>
        </div>
      </div>
      <?php elseif(empty($cart)): ?>
      <div class="empty-note" style="border-top:1px solid #eee;padding-top:12px">No items in cart</div>
      <?php endif; ?>

      <!-- Motivational -->
      <div class="motive">
        <div class="motive-icon">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" stroke="#cc0000" stroke-width="2" stroke-linejoin="round"/>
          </svg>
        </div>
        <div class="motive-text">
          Practice every day. Small steps can make you a <a href="#">better programmer!</a>
        </div>
      </div>

      <!-- PAY NOW -->
      <form method="post">
        <button class="btn-pay" name="buy">&#128179; PAY NOW</button>
      </form>

      <!-- CLEAR CART -->
      <form method="post">
        <button class="btn-clear" name="clear">Clear Cart</button>
      </form>

    </div>
  </aside>

</div>
</body>
</html>