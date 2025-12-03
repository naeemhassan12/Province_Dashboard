<?php
include "../config/db.php";
$id = $_GET['id'];
$record = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM address WHERE id = $id"));

if (isset($_POST['update'])) {
    $province_id = $_POST['province_id'];
    $district_id = $_POST['district_id'];
    $tehsil_id = $_POST['tehsil_id'];

    $sql = "UPDATE address SET 
            province_id='$province_id', 
            district_id='$district_id', 
            tehsil_id='$tehsil_id'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Record Updated!'); window.location='index.php';</script>";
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
    <title>Edit Address</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-white text-center">
            <h3>Edit Address</h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Province</label>
                    <select class="form-select" name="province_id" required>
                        <?php while ($p = mysqli_fetch_assoc($provinces)) {
                            $selected = ($p['id'] == $record['province_id']) ? "selected" : "";
                            echo "<option value='{$p['id']}' $selected>{$p['name']}</option>";
                        } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>District</label>
                    <select class="form-select" name="district_id" required>
                        <?php while ($d = mysqli_fetch_assoc($districts)) {
                            $selected = ($d['id'] == $record['district_id']) ? "selected" : "";
                            echo "<option value='{$d['id']}' $selected>{$d['name']}</option>";
                        } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Tehsil</label>
                    <select class="form-select" name="tehsil_id" required>
                        <?php while ($t = mysqli_fetch_assoc($tehsils)) {
                            $selected = ($t['id'] == $record['tehsil_id']) ? "selected" : "";
                            echo "<option value='{$t['id']}' $selected>{$t['name']}</option>";
                        } ?>
                    </select>
                </div>

                <button type="submit" name="update" class="btn btn-warning w-100">Update Address</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
