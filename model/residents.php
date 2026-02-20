<?php
include '../config.php';

if(isset($_POST['register-resident'])){

    // ========================
    // CHECK PASSWORD MATCH
    // ========================
    if($_POST['password'] != $_POST['password_confirm']){
        echo "<script>alert('Password not match'); window.history.back();</script>";
        exit();
    }

    // ========================
    // BASIC INFO
    // ========================
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $alias = $_POST['alias'];
    $birthplace = $_POST['birthplace'];
    $birthdate = $_POST['birthdate'];
    $age = $_POST['age'];
    $civil_status = $_POST['civil_status'];
    $gender = $_POST['gender'];

    $national_id = $_POST['national_id'];
    $citizenship = $_POST['citizenship'];
    $address = $_POST['address'];
    $purok_id = $_POST['purok_id'];
    $voter_status = $_POST['voter_status'];
    $identified_as = $_POST['identified_as'];

    $email = $_POST['email'];
    $number = $_POST['number'];
    $occupation = $_POST['occupation'];
    $is_4ps = $_POST['is_4ps'];
    $is_pwd = $_POST['is_pwd'];

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ========================
    // CHECK USERNAME
    // ========================
    $check = $conn->prepare("SELECT id FROM residents WHERE username=?");
    $check->bind_param("s",$username);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        echo "<script>alert('Username already exists'); window.history.back();</script>";
        exit();
    }

    // ========================
    // IMAGE UPLOAD
    // ========================
    $imgname = "";
    if(!empty($_FILES['img']['name'])){
        $imgname = time()."_".$_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "../uploads/".$imgname);
    }

    // ========================
    // INSERT DATABASE
    // ========================
    $stmt = $conn->prepare("
        INSERT INTO residents(
            fname,mname,lname,alias,birthplace,birthdate,age,civil_status,gender,
            national_id,citizenship,address,purok_id,voter_status,identified_as,
            email,number,occupation,is_4ps,is_pwd,
            username,password,img
        )
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param("ssssssisssssssssssiisss",
        $fname,$mname,$lname,$alias,$birthplace,$birthdate,$age,$civil_status,$gender,
        $national_id,$citizenship,$address,$purok_id,$voter_status,$identified_as,
        $email,$number,$occupation,$is_4ps,$is_pwd,
        $username,$password,$imgname
    );

    if($stmt->execute()){
        echo "<script>
            alert('Resident Registered Successfully!');
            window.location='../login.php';
        </script>";
    }else{
        echo "Error: ".$stmt->error;
    }
}
?>