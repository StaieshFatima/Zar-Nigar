<?php
// Roll No: S3F23UBSCS081

// Rate per 40 kg (maund) aur quantity (maund mein), index.html ki table se
$wheat_rate  = 2800;
$wheat_qty   = 1;

$rice_rate   = 4200;
$rice_qty    = 1;

$mango_rate  = 5000;
$mango_qty   = 1;

$kinnow_rate = 2200;
$kinnow_qty  = 1;

$potato_rate = 1800;
$potato_qty  = 1;

$onion_rate  = 1600;
$onion_qty   = 1;

// Line totals
$wheat_total  = $wheat_rate * $wheat_qty;
$rice_total   = $rice_rate * $rice_qty;
$mango_total  = $mango_rate * $mango_qty;
$kinnow_total = $kinnow_rate * $kinnow_qty;
$potato_total = $potato_rate * $potato_qty;
$onion_total  = $onion_rate * $onion_qty;

// Subtotal
$subtotal = $wheat_total + $rice_total + $mango_total
          + $kinnow_total + $potato_total + $onion_total;

// Roll-number twist: last two digits (81) x Rs. 25
$roll_last_two   = 81;
$handling_charge = $roll_last_two * 25;

$grand_total = $subtotal + $handling_charge;

// Server ki current date
$today = date('d F Y');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Price Quotation | Zar Nigar</title>
</head>

<body>

    <header>
        <h1>Zar Nigar&trade; Price Quotation</h1>
        <p>Date: <?php echo $today; ?></p>
    </header>

    <main>
        <table border="1">
            <caption>Quotation for Direct Purchase from Farmers</caption>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Rate per 40 kg (Rs)</th>
                    <th>Quantity (maund)</th>
                    <th>Amount (Rs)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Wheat</td>
                    <td><?php echo $wheat_rate; ?></td>
                    <td><?php echo $wheat_qty; ?></td>
                    <td><?php echo $wheat_total; ?></td>
                </tr>
                <tr>
                    <td>Rice</td>
                    <td><?php echo $rice_rate; ?></td>
                    <td><?php echo $rice_qty; ?></td>
                    <td><?php echo $rice_total; ?></td>
                </tr>
                <tr>
                    <td>Mango</td>
                    <td><?php echo $mango_rate; ?></td>
                    <td><?php echo $mango_qty; ?></td>
                    <td><?php echo $mango_total; ?></td>
                </tr>
                <tr>
                    <td>Kinnow</td>
                    <td><?php echo $kinnow_rate; ?></td>
                    <td><?php echo $kinnow_qty; ?></td>
                    <td><?php echo $kinnow_total; ?></td>
                </tr>
                <tr>
                    <td>Potato</td>
                    <td><?php echo $potato_rate; ?></td>
                    <td><?php echo $potato_qty; ?></td>
                    <td><?php echo $potato_total; ?></td>
                </tr>
                <tr>
                    <td>Onion</td>
                    <td><?php echo $onion_rate; ?></td>
                    <td><?php echo $onion_qty; ?></td>
                    <td><?php echo $onion_total; ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">Subtotal</td>
                    <td><?php echo $subtotal; ?></td>
                </tr>
                <tr>
                    <td colspan="3">Handling charge (<?php echo $roll_last_two; ?> x Rs. 25)</td>
                    <td><?php echo $handling_charge; ?></td>
                </tr>
                <tr>
                    <td colspan="3">Grand Total</td>
                    <td><?php echo $grand_total; ?></td>
                </tr>
            </tfoot>
        </table>

        <p><a href="index.html#rates"> Back to Live Rates</a></p>
    </main>

    <footer>
        <p>&copy; 2026 Zar Nigar&trade; Fair prices for every farmer.</p>
    </footer>

</body>

</html>