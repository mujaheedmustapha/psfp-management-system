<?php

require_once "config/database.php";
require_once "config/session.php";

$error = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
    $stmt->execute([$username]);

    if($stmt->rowCount()){

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if(password_verify($password,$admin['password'])){

            $_SESSION['admin_id']=$admin['id'];
            $_SESSION['admin_name']=$admin['fullname'];

            header("Location: admin/dashboard.php");
            exit();

        }else{

            $error="Invalid Password";

        }

    }else{

        $error="Invalid Username";

    }

}

?>
<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
name="login">
Login
</button>

</form>
<?php

if($error!=""){

echo $error;

}

?>