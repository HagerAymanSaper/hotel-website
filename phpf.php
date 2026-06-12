<?php

if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])) {
    IncLude 'dp_connf.php';

    function validate($data){
        $data = trim($data);
        $data = stripcslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $name = validate ($_POST['name']);
    $email = validate ($_POST['email']);
    $message = validate ($_POST['message']);

    if (empty($message)  || empty($name)  || empty($email)) {
        header("Location: fourth interior.html");
    }else{

        $sql = "INSERT INTO tma(name, email, message) VALUES('$name','$email','$message')";

        $res = mysqli_query($conn, $sql);

        if ( $res) {
            echo "your message sent ";
        }else{
            echo "failed";
        }
    }


}else {
    header("Location: fourth interior.html");
    

}
?>