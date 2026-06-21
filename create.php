<?php
include 'db.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (!empty($name) && !empty($email)) {
        // Use prepared statements to securely inject data
        $stmt = $conn->prepare("INSERT INTO clients (name, email, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $address);
        
        if ($stmt->execute()) {
            // Redirect straight back to your main table list
            header("Location: index.php");
            exit();
        } else {
            $error_message = "Error: Could not save the data.";
        }
        $stmt->close();
    } else {
        $error_message = "Please fill in all required fields (Name and Email).";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #ffffff;
            color: #000000;
        }
        .form-container {
            max-width: 600px;
            margin-top: 50px;
        }
        .page-title {
            font-weight: bold;
            margin-bottom: 30px;
        }
        .btn-submit {
            background-color: #7ec2f4;
            color: #000000;
            border: 1px solid #4a90e2;
            border-radius: 4px;
            padding: 6px 20px;
            font-weight: 500;
        }
        .btn-submit:hover {
            background-color: #5caee6;
            color: #000;
        }
        .btn-cancel {
            background-color: #6c757d;
            color: white;
            border-radius: 4px;
            padding: 6px 20px;
            text-decoration: none;
        }
        .btn-cancel:hover {
            background-color: #5a6268;
            color: white;
        }
    </style>
</head>
<body>

<div class="container form-container">
    <h2 class="page-title text-center">Add New Client</h2>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label fw-bold">Name</label>
            <div class="col-sm-10">
                <input type="text" name="name" class="form-control" required>
            </div>
        </div>
        
        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label fw-bold">Email</label>
            <div class="col-sm-10">
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label fw-bold">Phone</label>
            <div class="col-sm-10">
                <input type="text" name="phone" class="form-control">
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label fw-bold">Address</label>
            <div class="col-sm-10">
                <input type="text" name="address" class="form-control">
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" class="btn btn-submit me-2">Submit</button>
                <a href="index.php" class="btn btn-cancel">Cancel</a>
            </div>
        </div>
    </form>
</div>

</body>
</html>