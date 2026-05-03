<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electricity Bill Calculator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <style>
        body {
            background: linear-gradient(to right, #664ffe, #00f2fe);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .result-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h3 class="text-center mb-3">Electricity Bill Calculator</h3>

                <form method="post" id="billForm">
                    <div class="mb-3">
                        <label class="form-label">Enter Units Consumed</label>
                        <input type="number" name="units" id="units" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Calculate</button>
                </form>

                <div class="mt-3 result-box text-center" id="resultBox">
                    <?php
                    if (isset($_POST['units'])) {
                        $units = $_POST['units'];

                        $slab1_units = min($units, 50);
                        $slab2_units = ($units > 50) ? min($units - 50, 100) : 0;
                        $slab3_units = ($units > 150) ? min($units - 150, 100) : 0;
                        $slab4_units = ($units > 250) ? ($units - 250) : 0;

                        $slab1_cost = $slab1_units * 3.5;
                        $slab2_cost = $slab2_units * 4.0;
                        $slab3_cost = $slab3_units * 5.2;
                        $slab4_cost = $slab4_units * 6.5;

                        $total = $slab1_cost + $slab2_cost + $slab3_cost + $slab4_cost;

                        echo "<strong>Total Bill: ₹ " . number_format($total, 2) . "</strong>";
                    } else {
                        echo "Enter units to calculate bill";
                    }
                    ?>
                </div>

                <?php if (isset($_POST['units'])) { ?>
                <div class="mt-4">
                    <table class="table table-bordered table-striped text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Slab</th>
                                <th>Units</th>
                                <th>Rate (₹)</th>
                                <th>Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>0 - 50</td>
                                <td><?php echo $slab1_units; ?></td>
                                <td>3.50</td>
                                <td><?php echo number_format($slab1_cost, 2); ?></td>
                            </tr>
                            <tr>
                                <td>51 - 150</td>
                                <td><?php echo $slab2_units; ?></td>
                                <td>4.00</td>
                                <td><?php echo number_format($slab2_cost, 2); ?></td>
                            </tr>
                            <tr>
                                <td>151 - 250</td>
                                <td><?php echo $slab3_units; ?></td>
                                <td>5.20</td>
                                <td><?php echo number_format($slab3_cost, 2); ?></td>
                            </tr>
                            <tr>
                                <td>Above 250</td>
                                <td><?php echo $slab4_units; ?></td>
                                <td>6.50</td>
                                <td><?php echo number_format($slab4_cost, 2); ?></td>
                            </tr>
                        </tbody>
                        <tfoot class="table-success">
                            <tr>
                                <th colspan="3">Total Bill</th>
                                <th>₹ <?php echo number_format($total, 2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php } ?>

            </div>
        </div>
    </div>
</div>


</body>
</html>