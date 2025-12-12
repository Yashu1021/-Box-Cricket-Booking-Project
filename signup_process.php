<?php
    if(!empty($_POST))
    {
        extract($_POST);
        $error=array();
        
        if(empty($fnm))
        {
            $error[]="Enter your Name";
        }
        if(empty($email))
        {
            $error[]="Enter your email address";
        }
        if(empty($pwd))
        {
            $error[]="Enter your password";
        }
        
        if (!empty($error)) 
        {
            foreach ($error as $er) 
            {
                echo "<p style='color:red;'>$er</p>";
            }
        } 
        else
        {
            include("include_files/config.php");
            $t=time();
            $q="insert into signup(s_fnm,s_email,s_pwd,s_time) values('".$fnm."','".$email."','".md5($pwd)."','".$t."')";
            mysqli_query($conn,$q);
            header("location:login.php");
        }
    }
    else
    {
        header("location:signup.php");
    }

?>