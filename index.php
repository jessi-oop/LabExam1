<?php

$consumer_name = '';
$previous_reading ='';
$current_reading = '';
$consumer_type = '';
$receipt;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $consumer_name = $_POST['consumer-name'] ?? '';
  $previous_reading = (float)($_POST['previous-reading'] ?? 0) ;
  $current_reading = (float)($_POST['current-reading'] ?? 0) ;
  $consumer_type = $_POST['consumer-type'] ?? '';

  if($current_reading < $previous_reading){
    $receipt =['success'=> false, 'message'=> 'Error. Current reading must be greater than previous reading.'];
  }
  else {
    $usage = $current_reading - $previous_reading;

    if($usage <= 200){
      $rate_per_kh = 10.0;
    }
    else {
      $rate_per_kh = 15.0;
    }

    $original_bill = $usage * $rate_per_kh;

    $service_charge = 0;
    if($consumer_type === 'Commercial'){
      $service_charge += 500;
    }

    $total_bill = $original_bill + $service_charge;

    $receipt = [
      'success'=>true,
      'name'=> $consumer_name,
      'usage'=> $usage,
      'rate_per_kwh' => $rate_per_kh,
      'consumer_type'=> $consumer_type,
      'total'=> $total_bill
    ];
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Electric Bill App</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      <style>
    body {
        font-family: Arial, sans-serif;
        margin: 40px;
        background-color: #f0f0f0;
    }

    .container {
        background: white;
        padding: 20px;
        max-width: 500px;
        margin: 0 auto;
        border: 1px solid #ccc;
        border-radius: 10px
    }

    .form-control, .form-select {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        box-sizing: border-box;
        border-radius: 10px
    }

    .btn-primary {
        width: 100%;
        padding: 10px;
        background-color: #007bff;
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 10px
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .receipt {
        background-color: #d4edda;
        padding: 15px;
        margin-top: 20px;
        border: 1px solid #c3e6cb;
        border-radius: 5px
    }

    .text-danger {
        background-color: #f8d7da;
        color: #721c24;
        padding: 10px;
        margin-top: 20px;
        border: 1px solid #f5c6cb;
        border-radius: 10px
    }

    .total-amount {
        font-weight: bold;
        font-size: 1.2em;
        margin-top: 10px;
    }
</style>
  </head>
  <body>
      <div class="container w-50">
          <header class="text-center my-5">
              <h1 class="display-4 fw-bold">Electric Bill App</h1>
          </header>

          <form action="index.php" method="POST">
              <div class="mb-3">
                  <label for="consumer-name" class="form-label">Consumer Name</label>
                  <input type="text" class="form-control" id="consumer-name" name="consumer-name" required />
              </div>
              <div class="mb-3">
                  <label for="previous-reading" class="form-label">Previous Reading</label>
                  <input type="number" class="form-control" id="previous-reading" name="previous-reading" min="0" step="1" required />
              </div>
              <div class="mb-3">
                  <label for="current-reading" class="form-label">Current Reading</label>
                  <input type="number" class="form-control" id="current-reading" name="current-reading" min="0" step="1"  required />
              </div>
              <div class="mb-3">
                  <label for="consumer-type" class="form-label">Customer Type</label>
                  <select name="consumer-type" id="consumer-type" class="form-select" required>
                      <option value="Residential">Residential</option>
                      <option value="Commercial">Commercial</option>
                  </select>
              </div>
              <div class="mb-3">
                  <button type="submit" class="btn btn-primary" id="calculate-bill">Calculate Bill</button>
              </div>
          </form>

          <?php if ($receipt !== null): ?>
              <?php if (!$receipt['success']): ?>
                  <p class="text-danger"><?= htmlspecialchars($receipt['message']) ?></p>
              <?php else: ?>
                  <div class="receipt">
                      <p><strong>Name: </strong><?= htmlspecialchars($receipt['name']) ?></p>
                      <p><strong>Consumer Type: </strong><?= htmlspecialchars($receipt['consumer_type']) ?></p>
                      <p><strong>Usage: </strong><?= number_format($receipt['usage'], 2) ?> kWh</p>
                      <p><strong>Rate per kWh: </strong><?= number_format($receipt['rate_per_kwh'], 2) ?></p>
                      <div class="total-amount">
                          <strong>Total Bill: <?= number_format($receipt['total'], 2) ?></strong>
                      </div>
                  </div>
              <?php endif; ?>
          <?php endif; ?>

      </div>
  </body>
  </html>