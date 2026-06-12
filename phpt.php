<?php

if (isset($_POST['name']) && isset($_POST['indate']) && isset($_POST['outdate']) && isset($_POST['numberr']) && isset($_POST['email']) && isset($_POST['contact']) && isset($_POST['comment'])) {
     include 'dp_connt.php';

    function validate($data){
        $data = trim($data);
        $data = stripcslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $name = validate ($_POST['name']);
    $indate = validate ($_POST['indate']);
    $outdate = validate ($_POST['outdate']);
    $numberr = validate ($_POST['numberr']);
    $email = validate ($_POST['email']);
    $contact = validate ($_POST['contact']);
    $comment = validate ($_POST['comment']);

    if (empty($name)  || empty($indate)  || empty($outdate)  || empty($numberr)  || empty($email)  ||  empty($contact)  || empty($comment)) {
        header("Location: third.html");
    }else{

        $sql = "INSERT INTO tma1(name, indate, outdate,numberr,email,contact,comment) VALUES('$name','$indate','$outdate','$numberr','$email','$contact','$comment')";

        $res = mysqli_query($conn, $sql);

        if ( $res) {
            echo "your message sent ";
        }else{
            echo "failed";
        }
    }


}else {
    header("Location: index.html");
    

}
?>