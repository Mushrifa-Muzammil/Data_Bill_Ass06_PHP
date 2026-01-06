<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = htmlspecialchars(trim($_POST['name']));
    $account = htmlspecialchars(trim($_POST['account']));
    $type = htmlspecialchars($_POST['type']);
    $package = htmlspecialchars($_POST['package']);
    $extra_gb = (int)$_POST['extra_gb'];
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($account) || !is_numeric($account)) {
        $errors[] = "Valid account number is required";
    }
    
    if ($extra_gb < 0 || $extra_gb > 1000) {
        $errors[] = "Extra GB must be between 0 and 1000";
    }
    
    // If there are errors, display them
    if (!empty($errors)) {
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error - Internet Usage Calculator</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <link rel="stylesheet" href="style.css">
        </head>
        <body>
            <div class="container">
                <header>
                    <h1><i class="fas fa-exclamation-triangle"></i> Form Error</h1>
                </header>
                <div class="calculator-form" style="text-align: center;">
                    <h2><i class="fas fa-times-circle"></i> Validation Errors</h2>
                    <div style="color: #d32f2f; background-color: #ffebee; padding: 20px; border-radius: 8px; margin-bottom: 20px;">';
        
        foreach ($errors as $error) {
            echo "<p><i class='fas fa-exclamation-circle'></i> $error</p>";
        }
        
        echo '</div>
                    <a href="index.html" class="submit-btn" style="display: inline-block; width: auto; padding: 12px 30px;">
                        <i class="fas fa-arrow-left"></i> Go Back to Form
                    </a>
                </div>
            </div>
        </body>
        </html>';
        exit;
    }
    
    /* Monthly rental */
    $monthly_rental = 0;
    switch ($package) {
        case "Basic": $monthly_rental = 760; break;
        case "Web Lite": $monthly_rental = 1520; break;
        case "Any Blast": $monthly_rental = 2340; break;
        case "Family Plan": $monthly_rental = 3790; break;
    }

    /* Fiber rental */
    $fiber_rental = ($type == "Fiber") ? 760 : 0;

    /* Extra GB calculation */
    $remaining = $extra_gb;
    $extra_cost = 0;

    if ($remaining > 0) {
        $gb = min(4, $remaining);
        $extra_cost += $gb * 100;
        $remaining -= $gb;
    }
    if ($remaining > 0) {
        $gb = min(15, $remaining);
        $extra_cost += $gb * 85;
        $remaining -= $gb;
    }
    if ($remaining > 0) {
        $gb = min(30, $remaining);
        $extra_cost += $gb * 75;
        $remaining -= $gb;
    }
    if ($remaining > 0) {
        $extra_cost += $remaining * 60;
    }

    $total = $fiber_rental + $monthly_rental + $extra_cost;
    
    // Package details for display
    $packageDetails = [
        "Basic" => "2 Mbps speed with 50GB monthly data",
        "Web Lite" => "10 Mbps speed with 100GB monthly data",
        "Any Blast" => "30 Mbps speed with 300GB monthly data",
        "Family Plan" => "100 Mbps speed with Unlimited monthly data"
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet Usage Bill</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-file-invoice-dollar"></i> Internet Usage Bill</h1>
            <p>Account Number: <?php echo $account; ?></p>
        </header>

        <div class="content-wrapper">
            <section class="result-section">
                <h2><i class="fas fa-receipt"></i> Bill Summary</h2>
                
                <div class="customer-info">
                    <div class="info-item">
                        <div class="info-label">Account Number</div>
                        <div class="info-value"><?php echo $account; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Customer Name</div>
                        <div class="info-value"><?php echo $name; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Connection Type</div>
                        <div class="info-value"><?php echo $type; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Internet Package</div>
                        <div class="info-value"><?php echo $package; ?></div>
                    </div>
                </div>

                <div class="package-highlight">
                    <p><strong>Package Summary:</strong> <?php echo $packageDetails[$package]; ?></p>
                </div>

                <table class="bill-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Units</th>
                            <th>Amount (Rs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Rental (<?php echo $type; ?>)</td>
                            <td>-</td>
                            <td><?php echo number_format($fiber_rental); ?></td>
                        </tr>
                        <tr>
                            <td>Monthly Package Rental</td>
                            <td>-</td>
                            <td><?php echo number_format($monthly_rental); ?></td>
                        </tr>
                        <tr>
                            <td>Extra GB Used</td>
                            <td><?php echo $extra_gb; ?> GB</td>
                            <td><?php echo number_format($extra_cost); ?></td>
                        </tr>
                        <tr class="total-row">
                            <td><strong>TOTAL AMOUNT</strong></td>
                            <td>-</td>
                            <td><?php echo number_format($total); ?></td>
                        </tr>
                    </tbody>
                </table>

                <div class="total-amount">
                    Total Payable: Rs. <?php echo number_format($total); ?>
                </div>

                <div class="action-buttons">
                    <button type="button" class="print-btn" onclick="window.print()">
                        <i class="fas fa-print"></i> Print Bill
                    </button>
                    <a href="index.html" class="new-calculation-btn">
                        <i class="fas fa-redo"></i> New Calculation
                    </a>
                </div>
            </section>
            
            <section class="calculator-form">
                <h2><i class="fas fa-calculator"></i> Quick Recalculate</h2>
                <form action="calculate.php" method="post">
                    <input type="hidden" name="name" value="<?php echo $name; ?>">
                    <input type="hidden" name="account" value="<?php echo $account; ?>">
                    
                    <div class="form-group">
                        <label><i class="fas fa-network-wired"></i> Connection Type</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="type4g" name="type" value="4G" <?php echo ($type == "4G") ? "checked" : ""; ?>>
                                <label for="type4g">4G</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="typeFiber" name="type" value="Fiber" <?php echo ($type == "Fiber") ? "checked" : ""; ?>>
                                <label for="typeFiber">Fiber</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="package"><i class="fas fa-box-open"></i> Internet Package</label>
                        <select id="package" name="package">
                            <option value="Basic" <?php echo ($package == "Basic") ? "selected" : ""; ?>>Basic (2 Mbps, 50GB)</option>
                            <option value="Web Lite" <?php echo ($package == "Web Lite") ? "selected" : ""; ?>>Web Lite (10 Mbps, 100GB)</option>
                            <option value="Any Blast" <?php echo ($package == "Any Blast") ? "selected" : ""; ?>>Any Blast (30 Mbps, 300GB)</option>
                            <option value="Family Plan" <?php echo ($package == "Family Plan") ? "selected" : ""; ?>>Family Plan (100 Mbps, Unlimited)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="extra_gb"><i class="fas fa-database"></i> Extra GB Used</label>
                        <input type="number" id="extra_gb" name="extra_gb" min="0" max="1000" value="<?php echo $extra_gb; ?>" placeholder="Enter extra GB used">
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-calculator"></i> Recalculate Bill
                    </button>
                </form>
            </section>
        </div>

        <footer>
            <p>Internet Usage Calculator &copy; 2023 | This bill was generated on <?php echo date("F j, Y, g:i a"); ?></p>
        </footer>
    </div>
    
    <script>
        // Simple print functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Any additional JavaScript for the result page can go here
        });
    </script>
</body>
</html>
<?php
} else {
    // If someone tries to access this page directly without submitting the form
    header("Location: index.html");
    exit();
}
?>