<?php
require "db.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- bootstrap links -->
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>



    <div class="container col-lg-4 col-md-10 g-lg-4 g-md-0 align-items-center mt-5 border border-grey p-4 rounded">
        <p class="text text-center  text-black">login Here</p>
        <form class="form-floating justify-content-center text-center" method="post">
            <!-- user email -->
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                <label for="floatingInput">Email address</label>
            </div>

            <!-- user password -->
            <div class="form-floating">
                <input type="password" name="password" class="form-control" id="floatingPassword"
                    placeholder="Password">
                <label for="floatingPassword">Password</label>
            </div>
            <button class="btn btn-success mt-4 " type="submit">login</button>
        </form>
        <div class="text">
            <p class="text mt-4 text-center">Don't have account? <a href="register.php">Register Now</a> </p>
        </div>
    </div>
</body>

</html>


<?php
require "db.php";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $query = "select * from user where email= ? and status =1";
    $stmt = $conn->prepare($query);
    $stmt->execute([$email]);

    $result = $stmt->fetch();

    if ($result && password_verify($password, $result['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']= $result['id'];
        $_SESSION['name']= $result['name'];
        header(("Location:dashboard.php"));
        exit;
    }else{
        echo  "invalide crendential";
    }
}


?>