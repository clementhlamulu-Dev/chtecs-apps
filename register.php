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

session_start();

$name = $surname = $username = $email = $password = $confirm = "";
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


$error = []; //So this array will hold the error messages if any of the validation fails.

$success = ""; // This variable will hold the success message if the registration is successful.


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // collect all the input from a user
    $name = test_input($_POST["name"] ?? "");
    $surname = test_input($_POST["surname"] ?? "");
    $username = test_input($_POST["username"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";



    //checks if all the filleds are filled in and if the name and surname only contain letters and white space, if the email is valid, if the password is at least 8 characters long and if the password and confirm password match
    if ($name === "" || $surname === "" || $username === "" || $email === "" || $password === "" || $confirm === "") {
        $error[] = "Please fill in all fields.";
    }
    // if all fields are filled. then check the validation of name and surname,
    else if (!preg_match("/^[a-zA-Z-' ]*$/", $name) || !preg_match("/^[a-zA-Z-' ]*$/", $surname)) {
        $error[] = "Only letters and white space allowed in name and surname.";
    }//validate email format 
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Invalid email format.";
    } //validate password length 
    else if (strlen($password) < 8) {
        $error[] = "Password must be at least 8 characters long.";
    } //validate password and confirm password match
    else if ($password !== $confirm) {
        $error[] = "Passwords do not match.";
    } else {
        // Proceed with registration logic (e.g., save to database)
        // For now, just display a success message
     
        $hash = password_hash($password, PASSWORD_DEFAULT);


        if (empty($error)) {
            // get a the username and email from the database to check if they already exist
            $stmt = $pdo->prepare("SELECT Username FROM app_users WHERE username = ?");
            $stmt->execute([$username]);
            // get all the records and store them in avariable.
            if ($stmt->fetch()) {
                $error[] = "Username already exists.";
            } else {

                $stmt = $pdo->prepare("SELECT Email FROM app_users WHERE Email = ?");
                $stmt->execute([$email]);

                if ($stmt->fetch()) {
                    $error[] = "Email already exists.";
                }//if all these 
                else {

                    $success = "Registration successful! You can now login.";

                    $stmt = $pdo->prepare("insert into app_users (U_Name, Surname, Username, Phone, Email, password_hash) values(?,?,?,?,?,?)");
                    $stmt->execute([$name, $surname, $username,'0764603710', $email, $hash]);
                }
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
            <div class="row ">
                <div class="col-lg-12">
                    <h1>Register an account</h1>
                    <p>Already have an account? Click on <a href="login.php">Sign In</a> to login with your credentials.
                    </p>
                </div>
            </div>

            <div class="row">

                <div class="col-lg-12">
                    <div class="feetback">
                        <?php foreach ($error as $e): ?>
                            <p class="error"><?php echo htmlspecialchars($e) ?></p>
                        <?php endforeach; ?>

                        <?php if ($success): ?>
                            <p class="success"><?php echo htmlspecialchars($success) ?></p>
                        <?php endif; ?>


                    </div>
                </div>
                <div class="col-lg-12">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <!-- Form fields would go here -->

                        <div class="row mb-4">
                            <div class="col-lg-6">
                                <label for="">Name <span class="required">*</span> </label>
                                <input type="text" name="name" value="<?php echo $name; ?>" placeholder="Clement">
                            </div>

                            <div class="col-lg-6">
                                <label for="">Surname <span class="required">*</span> </label>
                                <input type="text" name="surname" value="<?php echo $surname; ?>"
                                    placeholder="maluleke">
                            </div>


                            <div class="col-lg-6">
                                <label for="">Username <span class="required">*</span> </label>
                                <input type="text" name="username" value="<?php echo $username; ?>"
                                    placeholder="Clhlamaluleke226">
                            </div>

                            <div class="col-lg-6">
                                <label for="">Email <span class="required">*</span> </label>
                                <input type="text" name="email" value="<?php echo $email; ?>"
                                    placeholder="clement.maluleke@chtecs.com">
                            </div>



                            <div class="col-lg-6">
                                <label for="">Password <span class="required">*</span> </label>
                                <input type="password" name="password" value="<?php echo $password; ?>"
                                    placeholder="Enter your password">
                            </div>

                            <div class="col-lg-6">
                                <label for="">Confirm Password <span class="required">*</span> </label>
                                <input type="password" name="confirm" value="<?php echo $confirm; ?>"
                                    placeholder="Confirm your password">
                            </div>
                        </div>



                        <button type="submit" class="submit-btn">Register User</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>
</body>

</html>