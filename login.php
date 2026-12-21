<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "qmzvdqsa_chtecs_db";

try{
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} 
catch(PDOException $e){
    echo "Connection failed: " . $e->getMessage();
}


function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$error = [];


if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $username = test_input($_POST["username"]);
    $password = test_input($_POST["password"]);

    if($username === "" || $password === ""){
        $error[] = "Please fill in all fields.";
    }else{

       //selects the user from the database where the username or email matches the input
    $stmt = $pdo ->prepare("SELECT * FROM app_users Where Username = ? OR Email = ?");
    $stmt -> execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    //echo  implode(", ", $user);
    $username_db = $user['Username'];
    $Email_db = $user['Email'];
    $password_hash_db = $user['password_hash'];

    if($username === $username_db || $username === $Email_db){
        
        if(password_verify($password, $password_hash_db)){
            //login successful
            session_start();
            $_SESSION['username'] = $username_db;
            $_SESSION['ID'] = $user['user_ID'];
            header("Location: admin-dashboard.php");
            exit();
        }else{
            $error[] = "Username or email not found.";
        }
    }
    }

 
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title><?php echo $pageTitle ?> | CH Tecs Visitor Induction</title>
    <link rel="stylesheet" href="css/form-style.css">
    <?php include('includes/metadata.php'); ?>
    <?php include('includes/head.php'); ?>
</head>


<body id="upload-quiz">
    <?php include('includes/header.php'); ?>
    <?php include('includes/navigation.php'); ?>

    <div id="selectable-content">
        <div class="container">
            <div class="row mb-3">
                <div class="col-lg-12">
                    <h1>Sign In</h1>
                    <p>Don't have an account? Click on <a href="register.php">Register</a> to create an account.</p>


                     <div class="feetback">
                    <?php foreach($error as $e): ?>
                            <p class="error"><?php echo htmlspecialchars($e) ?></p>

                     <?php endforeach; ?>
                     </div>
                </div>


                
                <div class="col-lg-12">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <div class="row">
                                <div class="col-lg-12">
                                    <label for="username">Email or Username :</label>
                                    <input type="text" id="username" name="username" placeholder="ClementCH or clement@gmail.com" required value="<?php echo $name ?? '' ?>">
                                </div>                                                                                                                                                                                  
                            </div>
                            <div class="row mb-3">
                                <div class="col-lg-12">
                                    <label for="password">Password:</label>
                                    <input type="password" id="password" name="password" required >
                                </div>
                            </div>

                        <button type="submit" class="submit-btn">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>
</body>

</html>