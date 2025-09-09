<?php
session_start();
include 'db.php';

$id = 0;
$student_id = '';
$name = '';
$email = '';
$course = '';
$update = false;

if (isset($_POST['save'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $check_stmt = $conn->prepare("SELECT * FROM students WHERE email=? OR student_id=?");
    $check_stmt->bind_param("ss", $email, $student_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = "A student with this Email or Student ID already exists!";
        $_SESSION['msg_type'] = "warning";
        header("location: index.php");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO students (student_id, name, email, course) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $student_id, $name, $email, $course);
    $stmt->execute();
    $_SESSION['message'] = "Record has been saved!";
    $_SESSION['msg_type'] = "success";
    header("location: records.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['message'] = "Record has been deleted!";
    $_SESSION['msg_type'] = "danger";
    header("location: records.php");
    exit();
}

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update = true;
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $student_id = $row['student_id'];
        $name = $row['name'];
        $email = $row['email'];
        $course = $row['course'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $check_stmt = $conn->prepare("SELECT * FROM students WHERE (email=? OR student_id=?) AND id != ?");
    $check_stmt->bind_param("ssi", $email, $student_id, $id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = "Another student is already using this Email or Student ID!";
        $_SESSION['msg_type'] = "warning";
        header("location: index.php?edit=" . $id);
        exit();
    }

    $stmt = $conn->prepare("UPDATE students SET student_id=?, name=?, email=?, course=? WHERE id=?");
    $stmt->bind_param("ssssi", $student_id, $name, $email, $course, $id);
    $stmt->execute();
    $_SESSION['message'] = "Record has been updated!";
    $_SESSION['msg_type'] = "success";
    header('location: records.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add/Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <h1>CREATE STUDENT RECORD</h1>
        </div>
    </nav>

    <div class="container main-content">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['msg_type']; ?>">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                unset($_SESSION['msg_type']);
                ?>
            </div>
        <?php endif ?>

        <div class="content-wrapper" style="justify-content: center;">
            <div class="form-container">

                <form action="index.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <div class="form-group">
                        <label for="student_id">Student ID</label>
                        <input type="text" name="student_id" id="student_id" value="<?php echo $student_id; ?>"
                            placeholder="Enter student's ID number" required>
                    </div>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" value="<?php echo $name; ?>"
                            placeholder="Enter student's name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" value="<?php echo $email; ?>"
                            placeholder="Enter student's email" required>
                    </div>
                    <div class="form-group">
                        <label for="course">Course</label>
                        <input type="text" name="course" id="course" value="<?php echo $course; ?>"
                            placeholder="Enter student's course" required>
                    </div>
                    <div class="form-group">
                        <?php if ($update == true): ?>
                            <button type="submit" name="update" class="btn btn-update">Update</button>
                        <?php else: ?>
                            <button type="submit" name="save" class="btn btn-save">Add Student</button>
                        <?php endif; ?>
                    </div>
                    <div style="text-align: center; margin-top: 1rem;">
                        <a href="records.php" style="color: #CFD8DC; text-decoration: none;">View All Student
                            Records</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>