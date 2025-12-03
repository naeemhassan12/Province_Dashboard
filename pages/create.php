<?php
include "../config/db.php";

if (isset($_POST['submit'])) {
    $province_id = $_POST['province_id'];
    $district_id = $_POST['district_id'];
    $tehsil_id = $_POST['tehsil_id'];

    $sql = "INSERT INTO address (province_id, district_id, tehsil_id)
            VALUES ('$province_id', '$district_id', '$tehsil_id')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Address Added Successfully!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$provinces = mysqli_query($conn, "SELECT * FROM province");
$districts = mysqli_query($conn, "SELECT * FROM district");
$tehsils = mysqli_query($conn, "SELECT * FROM tehsil");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Address</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h3>Add New Address</h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Province</label>
                    <select class="form-select" name="province_id" required>
                        <option value="">Select Province</option>
                        <?php while ($p = mysqli_fetch_assoc($provinces)) {
                            echo "<option value='{$p['id']}'>{$p['name']}</option>";
                        } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">District</label>
                    <select class="form-select" name="district_id" required>
                        <option value="">Select District</option>
                        <?php while ($d = mysqli_fetch_assoc($districts)) {
                            echo "<option value='{$d['id']}'>{$d['name']}</option>";
                        } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tehsil</label>
                    <select class="form-select" name="tehsil_id" required>
                        <option value="">Select Tehsil</option>
                        <?php while ($t = mysqli_fetch_assoc($tehsils)) {
                            echo "<option value='{$t['id']}'>{$t['name']}</option>";
                        } ?>
                    </select>
                </div>

                <button type="submit" name="submit" class="btn btn-primary w-100">Save Address</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
