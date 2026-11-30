<?php
// view_reservations.php - shows all saved reservations (for the restaurant staff).
require "db_connect.php";

$result = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC");

// Make text safe to show in the page
function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservations | Mama Njeri's Kitchen</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="../html/index.html">
        <strong>MAMA NJERI'S</strong><span>TRADITIONAL KITCHEN</span>
      </a>
      <nav aria-label="Main navigation">
        <ul><li><a href="../html/index.html">Back to Website</a></li></ul>
      </nav>
    </div>
  </header>

  <main>
    <section>
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">Staff Page</p>
          <h2>Saved Reservations</h2>
          <p>Total reservations: <?php echo $result ? $result->num_rows : 0; ?></p>
        </div>

        <div class="admin-table">
          <table>
            <thead>
              <tr>
                <th>Ref No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Guests</th>
                <th>Meal</th>
                <th>Special Requests</th>
                <th>Booked On</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                  <tr>
                    <td><?php echo "MNK-" . str_pad($row["id"], 4, "0", STR_PAD_LEFT); ?></td>
                    <td><?php echo e($row["full_name"]); ?></td>
                    <td><?php echo e($row["email"]); ?></td>
                    <td><?php echo e($row["phone"]); ?></td>
                    <td><?php echo e($row["reservation_date"]); ?></td>
                    <td><?php echo e($row["guests"]); ?></td>
                    <td><?php echo e($row["meal"] ?? "-"); ?></td>
                    <td><?php echo e($row["special_requests"]); ?></td>
                    <td><?php echo e($row["created_at"]); ?></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="9">No reservations yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
<?php $conn->close(); ?>
