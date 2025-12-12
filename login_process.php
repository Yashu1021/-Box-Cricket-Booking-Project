<?php session_start();
    if(!empty($_POST))
    {
        extract($_POST);
        $_SESSION['error']=array();
        if(empty($email))
        {
            $_SESSION['error'][]="please enter email";
        }
        if(empty($pwd))
        {
            $_SESSION['error'][]="please enter password";
        }
        if(! empty($_SESSION['error']))
        {
            header("location:login.php");
        }
        else
        {
            include("include_files/config.php");
            $q="select * from signup where s_email='".mysqli_real_escape_string($conn,$email)."' and s_pwd='".mysqli_real_escape_string($conn,md5($pwd))."'";
            $res=mysqli_query($conn,$q);
            $row=mysqli_fetch_assoc($res);
            if(empty($row))
            {
                header("location:login.php");
            }
            else
            {
                $_SESSION['client']['status']=true;
                $_SESSION['client']['unm']=$row['s_fnm'];
                $_SESSION['client']['id']=$row['s_id'];

                $_SESSION['client']['email'] = $row['s_email'];

                header("location:index.php");
            }
        }
    }
    else
    {
        header("location:login.php");
    }
?>