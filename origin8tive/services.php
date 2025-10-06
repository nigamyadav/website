<?php 
include 'header.php';
include 'db.php';

// Fetch all services from DB
$sql = "SELECT * FROM services ORDER BY id ASC"; 
$result = $conn->query($sql);

$services = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
}
?>

<div class="breadcrumb">
  <div class="container">
    <a href="index.php">Home</a> <i class="fas fa-chevron-right"></i>
    <a href="services.php">Services</a> <i class="fas fa-chevron-right"></i>
    <span>All Services</span>
  </div>
</div>

<section class="services">
  <div class="container">
    <h2 class="section-title">Our Services</h2>
    <div class="services-grid">
      <?php if (!empty($services)) { 
        foreach ($services as $service) {
          $descId = 'service_desc_' . $service['id'];
      ?>
        <div class="service-card">
          <div class="service-icon">
          <img src="images/<?php echo htmlspecialchars($service['image']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>">
          </div>
          <h3><?php echo htmlspecialchars($service['title']); ?></h3>

          <!-- Service Description -->
          <div class="service-desc" id="<?php echo $descId; ?>">
            <?php echo nl2br(htmlspecialchars($service['description'])); ?>
          </div>
          
          <!-- Toggle Button -->
          <button class="toggle-btn" onclick="toggleDesc('<?php echo $descId; ?>', this)">More</button>
        </div>
      <?php } 
      } else { ?>
        <p>No services available at the moment.</p>
      <?php } ?>
    </div> <!-- end services-grid -->
  </div> <!-- end container -->
</section> <!-- end services -->

<style>
/* Clamp to 2 lines initially */
.service-desc {
  display: -webkit-box;
  -webkit-line-clamp: 2;   /* only show 2 lines */
  -webkit-box-orient: vertical;
  overflow: hidden;
  transition: all 0.3s ease;
  margin-bottom: 10px;
}

.service-desc.expanded {
  -webkit-line-clamp: unset; /* show full text */
}

.toggle-btn {
  background: var(--accent-yellow, #ffca28);
  border: none;
  padding: 6px 12px;
  cursor: pointer;
  border-radius: 6px;
  font-weight: 600;
  transition: background 0.3s;
}
.toggle-btn:hover {
  background: var(--cta-hover, #0077cc);
  color: #fff;
}
</style>

<script>
function toggleDesc(id, btn) {
  const desc = document.getElementById(id);
  desc.classList.toggle("expanded");
  btn.textContent = desc.classList.contains("expanded") ? "Less" : "More";
}
</script>

<?php include 'footer.php'; ?>
