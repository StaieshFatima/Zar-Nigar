<?php
// Roll No: S3F23UBSCS081

$method = $_SERVER['REQUEST_METHOD'];
$data = ($method === 'POST') ? $_POST : $_GET;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Received | Zar Nigar</title>
</head>

<body>

    <header>
        <h1>Registration Received</h1>
        <p>Method used: <strong><?php echo $method; ?></strong></p>
    </header>

    <main>
        <table border="1">
            <caption>Data received from the Farmer Registration form</caption>
            <thead>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $field => $value) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($field); ?></td>
                    <td>
                        <?php
            if (is_array($value)) {
                echo htmlspecialchars(implode(', ', $value));
            } else {
                echo htmlspecialchars($value);
            }
            ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <p><a href="project_form.html"> Back to the form</a></p>
    </main>

    <footer>
        <p>&copy; 2026 Zar Nigar&trade; Fair prices for every farmer.</p>
    </footer>

</body>

</html>