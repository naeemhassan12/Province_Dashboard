<?php
include "../config/db.php";
$sql = "SELECT a.id, p.name AS province, d.name AS district, t.name AS tehsil
        FROM address a
        JOIN province p ON a.province_id = p.id
        JOIN district d ON a.district_id = d.id
        JOIN tehsil t ON a.tehsil_id = t.id";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Addresses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Address List</h2>
    <a href="create.php" class="btn btn-success mb-3">+ Add New</a>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>Province</th>
                        <th>District</th>
                        <th>Tehsil</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "
                            <tr>
                                <td>{$row['id']}</td>
                                <td>{$row['province']}</td>
                                <td>{$row['district']}</td>
                                <td>{$row['tehsil']}</td>
                                <td>
                                    <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No Records Found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
