<?php
include 'header.php';
include 'db.php';

$sql = "SELECT id, name, image, description, price, status FROM products ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!-- Breadcrumb -->
<div class="breadcrumb"> 
    <div class="container"> 
        <a href="index.php">Home</a> 
        <i class="fas fa-chevron-right"></i> 
        <a href="product.php">Products</a> 
        <i class="fas fa-chevron-right"></i> 
        <span>All Products </span> 
    </div> 
</div>

<!-- Products Section -->
<section class="products-section" style="padding: 60px 0; background:#f8f8f8;">
    <div class="container">
        <h2 style="text-align:center; margin-bottom:40px;">Our Products</h2>
        <div class="product-grid">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $shortDesc = mb_substr($row['description'], 0, 60);
                    $cardId = 'desc_' . $row['id'];
            ?>
                    <div class="product-card">
                        <img class="product-image" src="images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" />
                        <div class="product-name"><?php echo htmlspecialchars($row['name']); ?></div>
                        <div class="product-desc" id="<?php echo $cardId; ?>_short">
                            <?php echo htmlspecialchars($shortDesc); ?><?php echo (strlen($row['description']) > 60 ? '...' : ''); ?>
                        </div>
                        <div class="product-desc" id="<?php echo $cardId; ?>_full" style="display:none;">
                            <?php echo htmlspecialchars($row['description']); ?>
                        </div>

                        <div class="card-actions">
                        <?php if ($row['status'] === 'upcoming') { ?>
                            <span class="upcoming-label">Coming</span>
                        <?php } else { ?>
                            <button class="more-btn" onclick="
                                var full = document.getElementById('<?php echo $cardId; ?>_full');
                                var short = document.getElementById('<?php echo $cardId; ?>_short');
                                if(full.style.display === 'none'){full.style.display='block';short.style.display='none';this.textContent='Less';}
                                else{full.style.display='none';short.style.display='block';this.textContent='More';}
                            ">More</button>
                            <div class="product-price">&#8377; <?php echo $row['price']; ?></div>
                        <?php } ?>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<p>No products found.</p>';
            }
            ?>
        </div>
    </div>
</section>

<style>
.product-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
}
.product-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    width: 320px;
    padding: 22px;
    margin-bottom: 25px;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: box-shadow 0.2s, transform 0.2s;
    position: relative;
    min-height: 430px;
    box-sizing: border-box;
}
.product-card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.18);
    transform: scale(1.04);
}
.product-image {
    width: 180px;
    height: 180px;
    border-radius: 14px;
    object-fit: cover;
    margin-bottom: 16px;
    display: block;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}
.product-name {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 8px;
    text-align: center;
    color: #222;
}
.product-desc {
    text-align: center;
    margin-bottom: 8px;
    font-size: 16px;
}
.card-actions {
    margin-top: auto;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}
.more-btn, .upcoming-label {
    min-width: 100px;
    height: 38px;
    text-align: center;
    border: none;
    border-radius: 8px;
    padding: 6px 0;
    font-size: 16px;
    font-weight: 500;
    margin-top: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.more-btn {
    background: #e3e3e3;
    color: #333;
    cursor: pointer;
}
.upcoming-label {
    background: #ffca28;
    color: #111;
    font-weight: bold;
}
.product-price {
    font-weight: bold;
    color: #0a9d5f;
    font-size: 18px;
    min-width: 70px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<?php
$conn->close();
include 'footer.php';
?>
