<?php
include "../config/db.php";

// join query to fetch address with province, district, tehsil names
$sql = "
SELECT 
    a.id,
    p.name AS province_name,
    d.name AS district_name,
    t.name AS tehsil_name
    FROM address a
    JOIN province p ON a.province_id = p.id
    JOIN district d ON a.district_id = d.id
    JOIN tehsil t ON a.tehsil_id = t.id
    ORDER BY a.id DESC
    ";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Addresses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h3>Saved Addresses</h3>
        </div>
        <div class="card-body">

            <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Province</th>
                        <th>District</th>
                        <th>Tehsil</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['province_name'] ?></td>
                        <td><?= $row['district_name'] ?></td>
                        <td><?= $row['tehsil_name'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <?php else: ?>
                <div class="alert alert-warning text-center">No address records found.</div>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="index.php" class="btn btn-primary">Add New Address</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>

<script src="">
    fetch('file.php').then(function(response)
    {
        return response.data; 
    }). then(function(result)
    {
    console.log(result);        
    }).catch(function(error){
        console.log(error);
    })
</script>
