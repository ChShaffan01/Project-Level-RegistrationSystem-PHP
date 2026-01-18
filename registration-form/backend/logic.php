<?php
    if(isset($_POST['submit'])){
    $con = mysqli_connect("localhost","root","","mini_task");
    $first_name = $last_name = $email = $password = $gender = "";
    $file_name = $_FILES["myfile"]["name"];
    $temp_name = $_FILES["myfile"]["tmp_name"];
    $file_size = $_FILES["myfile"]["size"];
    $unique_name = time()."_".$file_name ;
    $folder = "asset/uploads/". $unique_name;
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allow = ['jpg', 'png', 'gif', 'pdf', 'docx'];
    $error = [];

    function clean_input($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if(empty(clean_input($_POST['first_name'])) || strlen(clean_input($_POST['first_name'])) < 3){
    $error = ["First Name is required and should be greater than 3 characters"];
    }
    elseif(empty(clean_input($_POST['last_name'])) || strlen(clean_input($_POST['last_name'])) < 3){
         $error = ["Last Name is required and should be greater than 3 characters"];
    }
    elseif(empty(clean_input($_POST['email'])) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){
        $error = [ "Valid Email is required"];
    }
    elseif(empty(clean_input($_POST['pwd'])) || strlen(clean_input($_POST['pwd'])) < 6){
        $error = ["Password is required and should be greater than 6 characters"];
    }
    elseif(empty(clean_input($_POST['phone'])) || !preg_match('/^[0-9]{11}+$/',clean_input($_POST['phone']))){
    $error[] = "Valid phone number is required";
    $error[] = "phone number is required";
    }
    elseif(empty($_POST["gender"])){
        $error = ["Gender must be require"];
    }
    elseif(!in_array($file_ext , $allow)){
        $error = ["File type not allowed."];
    }
    elseif($file_size > 2 * 1024 * 1024){
        $error = ["File Size must be check file size less then 2mb"];
    } 
    if(count($error) > 0 ){
        foreach ($error as  $value) {
            echo "<h5 style='color:red;'>".$value."</h5>";
        }
    }
    else{
    echo "<h5 style='color:green;'>Form uploaded successfully <br></h5>";
    $first_name = clean_input($_POST['first_name']);
    $last_name = clean_input($_POST['last_name']);
    $email = clean_input($_POST['email']);
    $password = md5(clean_input($_POST['pwd']));
    $phone = clean_input($_POST['phone']);
    $gender = $_POST['gender'];

    move_uploaded_file($temp_name, $folder);

    $sql = "INSERT INTO `registration_data`(`Id`, `First_name`, `Last_name`, `Email`, `Pasword`, `Phone`, `File_name`, `Gender`) VALUES (NULL, '$first_name', '$last_name', '$email', '$password', '$phone', '$folder', '$gender')";
    $result = mysqli_query($con, $sql);
    if($result){echo "<h5 style='color:green;'>Data inserted successfully</h5>";}
    else{echo "<h5 style='color:red;'>Data not inserted ". mysqli_error($con)."</h5>";}
    }
    }

?>