<?php
include './config/db.php';
session_start();



// Booking filter
$where = "1";
$params = [];

if (isset($_GET['filter']) && $_GET['filter'] === 'today') {
    $where .= " AND DATE(b.start_time) = CURDATE()";
}
if (isset($_GET['filter']) && $_GET['filter'] === 'month') {
    $where .= " AND MONTH(b.start_time) = MONTH(CURDATE()) AND YEAR(b.start_time) = YEAR(CURDATE())";
}
if (!empty($_GET['location'])) {
    $where .= " AND b.location LIKE ?";
    $params[] = "%" . $_GET['location'] . "%";
}

$booking_sql = "
  SELECT b.booking_id, b.name AS customer_name, b.email, b.license, b.location, b.start_time, b.end_time, b.payment_method, b.reference_code, t.amount
  FROM booking b
  LEFT JOIN transactions t ON b.booking_id = t.booking_id
  WHERE $where
  ORDER BY b.booking_id DESC
";

$stmt = $pdo->prepare($booking_sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    table th, table td {
      vertical-align: middle !important;
      font-size: 14px;
    }
  </style>
</head>
<body class="bg-light">
<div class="container-fluid p-3">
  <div class="row">
    <div class="col-md-2">
      <?php include './navbar.php'; ?>
    </div>

    <div class="col-md-10">
      <h1 class="mb-3">Dashboard</h1>

      <!-- Filter + Search + Export -->
      <div class="card shadow-sm mb-4 p-4">
        <form method="GET" class="row g-3 align-items-end">
          <div class="col-md-3">
            <label class="form-label">Filter by Time</label>
            <select name="filter" class="form-select">
              <option value="">-- Select --</option>
              <option value="today" <?= isset($_GET['filter']) && $_GET['filter'] == 'today' ? 'selected' : '' ?>>Today</option>
              <option value="month" <?= isset($_GET['filter']) && $_GET['filter'] == 'month' ? 'selected' : '' ?>>This Month</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Filter by Location</label>
            <input type="text" name="location" class="form-control" placeholder="e.g. Hamra" value="<?= $_GET['location'] ?? '' ?>">
          </div>
          <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Apply</button>
          </div>
          <div class="col-md-2 d-grid">
            <a href="dashboard.php" class="btn btn-secondary">Reset</a>
          </div>
          <div class="col-md-2 d-grid">
            <a href="export_excel.php" class="btn btn-success">Export to Excel</a>
          </div>
        </form>

    
      </div>

      <!-- Bookings Table -->
      <div class="card shadow-sm mb-5 p-3">
        <h5 class="mb-3">All Bookings</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped mb-0">
            <thead class="table-dark">
              <tr>
                <th>ID</th><th>Customer</th><th>Email</th><th>License</th><th>Location</th>
                <th>Entry Time</th><th>Exit Time</th><th>Payment</th><th>Ref Code</th><th>Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($bookings) > 0): ?>
                <?php foreach ($bookings as $b): ?>
                  <tr>
                    <td><?= $b['booking_id'] ?></td>
                    <td><?= htmlspecialchars($b['customer_name']) ?></td>
                    <td><?= htmlspecialchars($b['email']) ?></td>
                    <td><?= htmlspecialchars($b['license']) ?></td>
                    <td><?= htmlspecialchars($b['location']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($b['start_time'])) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($b['end_time'])) ?></td>
                    <td><?= htmlspecialchars($b['payment_method']) ?></td>
                    <td><?= htmlspecialchars($b['reference_code']) ?></td>
                    <td><?= $b['amount'] ?? 'N/A' ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="10" class="text-center">No bookings found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

  

<!-- Chart.js + Table Search -->
<script>
  const inOutCtx = document.getElementById('inOutChart').getContext('2d');
  new Chart(inOutCtx, {
    type: 'pie',
    data: {
      labels: ['Vehicle In-Time', 'Vehicle Out-Time'],
      datasets: [{
        data: [<?= $vehicles_in ?>, <?= $vehicles_out ?>],
        backgroundColor: ['#36A2EB', '#4BC0C0']
      }]
    }
  });

  const categoryCtx = document.getElementById('categoryChart').getContext('2d');
  new Chart(categoryCtx, {
    type: 'pie',
    data: {
      labels: [<?= implode(',', array_map(fn($v) => "'{$v['category']}'", $vehicle_data)) ?>],
      datasets: [{
        data: [<?= implode(',', array_map(fn($v) => $v['count'], $vehicle_data)) ?>],
        backgroundColor: ['#FF6384', '#FFCE56', '#666666']
      }]
    }
  });

  function filterTable() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();
    const rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(filter) ? "" : "none";
    });
  }
  function filterTable() {
  const input = document.getElementById("searchInput");
  const filter = input.value.toLowerCase();
  const rows = document.querySelectorAll("table tbody tr");

  rows.forEach(row => {
    const idCell = row.querySelector("td:first-child"); // ID column
    const idText = idCell ? idCell.textContent.toLowerCase() : "";
    row.style.display = idText.includes(filter) ? "" : "none";
  });
}

</script>
</body>
</html>
