<?php
include 'db_conn.php'; // Ikinokonekta ang dashboard sa database

// 1. Kunin ang Total Sales at Bilang ng Orders
$order_stats = mysqli_query($conn, "SELECT SUM(total_amount) as total_revenue, COUNT(id) as total_orders FROM orders");
$stats = mysqli_fetch_assoc($order_stats);

// 2. Kunin ang bilang ng Products
$product_count_query = mysqli_query($conn, "SELECT COUNT(id) as total FROM products");
$prod_stats = mysqli_fetch_assoc($product_count_query);

// 3. Kunin ang lahat ng Orders para sa Table
$orders_query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

// 4. Kunin ang lahat ng Products para sa Top Products section
$products_query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard - Trendify Apparel</title>
  <style>
    :root{--bg:#f5f7fb;--card:#fff;--muted:#6b7280;--accent:#111827}
    body{font-family:Inter,system-ui,Segoe UI,Arial,Helvetica,sans-serif;background:var(--bg);margin:0}
    .layout{display:flex;min-height:100vh}
    .sidebar{width:240px;background:#0f1724;color:#fff;padding:20px;box-sizing:border-box}
    .brand{font-weight:700;font-size:18px;margin-bottom:18px}
    .nav a{display:block;color:#cbd5e1;text-decoration:none;padding:10px;border-radius:6px;margin-bottom:6px}
    .nav a:hover{background:rgba(255,255,255,0.06);color:#fff}
    main{flex:1;padding:24px}
    .header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
    .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:20px}
    .card{background:var(--card);padding:14px;border-radius:10px;box-shadow:0 1px 2px rgba(0,0,0,0.04)}
    .card .value{font-size:20px;font-weight:700}
    .table{background:var(--card);padding:12px;border-radius:10px}
    table{width:100%;border-collapse:collapse}
    th,td{text-align:left;padding:8px;border-bottom:1px solid #eef2f7;color:#111827}
    th{font-size:13px;color:var(--muted)}
    .products{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-top:12px}
    .prod{background:var(--card);padding:10px;border-radius:8px;display:flex;gap:10px;align-items:center}
    .prod img{width:56px;height:56px;object-fit:cover;border-radius:6px}
    @media (max-width:720px){.sidebar{display:none}.layout{flex-direction:column}main{padding:12px}}
  </style>
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <div class="brand">Trendify Admin</div>
      <nav class="nav">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="#">Orders</a>
        <a href="#">Products</a>
        <a href="#">Customers</a>
      </nav>
    </aside>
    <main>
      <div class="header">
        <h1 style="margin:0;font-size:20px">Overview</h1>
        <div style="color:var(--muted)">Welcome back, Admin</div>
      </div>

      <section class="cards">
        <div class="card">
          <div style="color:var(--muted);font-size:12px">Total Sales</div>
          <div class="value">₱<?php echo number_format($stats['total_revenue'], 2); ?></div>
        </div>
        <div class="card">
          <div style="color:var(--muted);font-size:12px">Orders</div>
          <div class="value"><?php echo $stats['total_orders']; ?></div>
        </div>
        <div class="card">
          <div style="color:var(--muted);font-size:12px">Products</div>
          <div class="value"><?php echo $prod_stats['total']; ?></div>
        </div>
      </section>

      <section class="table">
        <h2 style="margin:0 0 12px 0;font-size:16px">Recent Orders</h2>
        <table>
          <thead>
            <tr><th>Order ID</th><th>Customer</th><th>Status</th><th>Total</th></tr>
          </thead>
          <tbody>
            <?php while($order = mysqli_fetch_assoc($orders_query)) { ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo $order['customer_name']; ?></td>
                <td><?php echo $order['status']; ?></td>
                <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </section>

      <section style="margin-top:18px">
        <h2 style="margin:0 0 12px 0;font-size:16px">Product Inventory</h2>
        <div class="products">
          <?php while($prod = mysqli_fetch_assoc($products_query)) { ?>
          <div class="prod">
            <img src="<?php echo $prod['image'] ? $prod['image'] : 'img/logo.png'; ?>" alt="p">
            <div>
                <div style="font-weight:600"><?php echo $prod['name']; ?></div>
                <div style="color:var(--muted);font-size:13px">₱<?php echo number_format($prod['price'], 2); ?> • <?php echo $prod['sold_count']; ?> sold</div>
            </div>
          </div>
          <?php } ?>
        </div>
      </section>
    </main>
  </div>
</body>
</html>