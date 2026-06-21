<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', Times, serif; background-color: #ffffff; color: #000000; }
        .page-title { font-weight: bold; margin-top: 50px; margin-bottom: 40px; font-size: 2.5rem; }
        .btn-add { background-color: #7ec2f4; color: #000000; border: 1px solid #4a90e2; border-radius: 4px; padding: 6px 15px; font-weight: 500; text-decoration: none; }
        .btn-add:hover { background-color: #5caee6; color: #000; }
        .table th { font-weight: bold; border-bottom: none; }
        .table td { vertical-align: middle; border-bottom: none; }
        .btn-update { background-color: #008000; color: white; border: none; padding: 5px 15px; border-radius: 4px; text-decoration: none; margin-right: 5px; }
        .btn-update:hover { background-color: #006400; color: white; }
        .btn-delete { background-color: #ff0000; color: white; border: none; padding: 5px 15px; border-radius: 4px; text-decoration: none; }
        .btn-delete:hover { background-color: #cc0000; color: white; }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="text-center">
        <h1 class="page-title">Clients list</h1>
    </div>

    <div class="mb-4">
        <a href="create.php" class="btn btn-add">Add New Clients</a>
    </div>

    <div class="table-responsive">
        <table class="table table-borderless align-middle">
            <thead>
                <tr>
                    <th style="width: 5%;">No.</th>
                    <th style="width: 15%;">Name</th>
                    <th style="width: 20%;">Email</th>
                    <th style="width: 15%;">Phone</th>
                    <th style="width: 25%;">Address</th>
                    <th style="width: 20%;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM clients";
                $result = $conn->query($sql);
                $no = 1;

                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                        echo "<td>
                                <a href='update.php?id=" . $row['id'] . "' class='btn btn-update'>Update</a>
                                <a href='delete.php?id=" . $row['id'] . "' class='btn btn-delete' onclick=\"return confirm('Are you sure?')\">Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted py-4'>No records found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>