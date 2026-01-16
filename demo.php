<?php
include 'conn.php';
$shopName = "REVA Food Corner";

/* Fetch menu with category */
$menuQuery = mysqli_query(
    $conn,
    "SELECT m.name, m.price, c.cname
    FROM menu m
    JOIN catagories c ON m.cid = c.cid"
);

if (!$menuQuery) {
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $shopName; ?> - Menu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f7f7f7; }
        header { background: #d32f2f; color: #fff; padding: 20px; text-align: center; }
        .logo-wrap { display: flex; justify-content: center; margin-bottom: 10px; }
        .logo-wrap img { max-width: 200px; }

        .top-buttons button {
            background: #fff;
            color: #d32f2f;
            border: none;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
        }

        .container { max-width: 1100px; margin: 20px auto; padding: 10px; }

        .category-tabs {
            background: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .category-tabs button {
            background: #d32f2f;
            color: #fff;
            border: none;
            padding: 8px 18px;
            margin: 5px;
            border-radius: 20px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .category-tabs button:hover {
            background: #b71c1c;
        }

        .items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        .item {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .item:hover {
            transform: translateY(-3px);
        }
        .item h3 { margin: 0 0 5px; }
        .price { color: #d32f2f; font-size: 18px; font-weight: bold; }

        .hidden { display: none; }

        footer {
            background: #222;
            color: #ccc;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<header>
    <div class="logo-wrap">
        <img src="WhatsApp Image 2026-01-09 at 4.33.40 PM.jpeg" alt="Logo">
    </div>
    <h1><?php echo $shopName; ?></h1>
    <p>Welcome to our menu</p>

    <div class="top-buttons">
        <button onclick="showSection('menu')">Menu</button>
        <button onclick="showSection('branch')">Branch</button>
    </div>
</header>

<div class="container">

    <!-- CATEGORY BUTTONS -->
    <div class="category-tabs">
        <button onclick="filterByCategory('all')">All</button>

        <?php
        $catQuery = mysqli_query($conn, "SELECT * FROM catagories");
        while ($cat = mysqli_fetch_assoc($catQuery)) {
            echo '<button onclick="filterByCategory(\''.htmlspecialchars($cat['cname']).'\')">'
                . htmlspecialchars($cat['cname']) .
                '</button>';
        }
        ?>
    </div>

    <!-- MENU SECTION -->
    <div id="menu-section">
        <div class="items">
            <?php while ($row = mysqli_fetch_assoc($menuQuery)) { ?>
                <div class="item" data-category="<?php echo htmlspecialchars($row['cname']); ?>">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <div class="price">₹<?php echo htmlspecialchars($row['price']); ?></div>
                </div>
            <?php } ?>
        </div>
    </div>

 <!-- BRANCH SECTION -->
<div id="branch-section" class="hidden">
    <div class="items">

        <?php
        $branchQuery = mysqli_query($conn, "SELECT * FROM branches");
        if (mysqli_num_rows($branchQuery) > 0):
            while ($b = mysqli_fetch_assoc($branchQuery)):
        ?>
            <div class="item">
                <h3><?php echo htmlspecialchars($b['bname']); ?></h3>
                <p><?php echo htmlspecialchars($b['address']); ?></p>

                <?php if (!empty($b['map_link'])): ?>
                    <a href="<?php echo $b['map_link']; ?>" target="_blank"
                       style="color:#d32f2f; font-weight:bold; text-decoration:none;">
                        📍 View on Map
                    </a>
                <?php endif; ?>
            </div>
        <?php
            endwhile;
        else:
        ?>
            <p style="text-align:center;">No branches available</p>
        <?php endif; ?>

    </div>
</div>

</div>

<script>
function filterByCategory(category) {
    const items = document.querySelectorAll('.item');
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function showSection(section) {
    document.getElementById('menu-section').classList.add('hidden');
    document.getElementById('branch-section').classList.add('hidden');

    if (section === 'menu') {
        document.getElementById('menu-section').classList.remove('hidden');
    } else {
        document.getElementById('branch-section').classList.remove('hidden');
    }
}

window.onload = function () {
    showSection('menu');
};
</script>

<footer>
    <p>&copy; <?php echo date('Y'); ?> <?php echo $shopName; ?></p>
</footer>

</body>
</html>
