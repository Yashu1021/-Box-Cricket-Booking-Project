<?php
  session_start();
?>
<!doctype html>
<html class=no-js lang="">
<meta http-equiv="content-type" content="text/html;charset=utf-8"/>
<head>
    <meta charset=utf-8>
    <meta name=description content="">
    <meta name="viewport"
          content="width=device-width, height=device-height, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0">
    <title>BookNPlay</title>
    <link rel="shortcut icon" href=images/favicon1.png>
    <link rel=stylesheet href=vendor.css>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

    <link rel=stylesheet type=text/css href=css/layerslider.css>
    <script src=js/vendor/modernizr.js></script>
</head>
<body>

<div class=wrapper>
 <header class=header-main>
        <!-- <div class=header-upper>
            <div class=container>
                <div class=row>
                    <ul>
                       <li><a href="logout.php"></a></li>
                        
                      
                    </ul>
                </div>
            </div>
        </div> -->
        <div class="header-lower clearfix">
            <div class=container>
                <div class=row><h1 class=logo><a href=index.php><img src=images/logoo.png alt=image style="height:70px;width:15 0px;margin-left:-30px;margin-top:10px;"></a></h1>

                    <div class=menubar>
                        <nav class=navbar>
                            <div class=nav-wrapper>
                                <div class=navbar-header>
                                    <button type=button class=navbar-toggle><span class=sr-only>Toggle navigation</span>
                                        <span class=icon-bar></span></button>
                                </div>
                                      <ul id="mainNav" class="nav-menu">
                                      <li><a href="index.php">HOME</a></li>
                                      <li><a href="about.php">ABOUT</a></li>
                                      <li><a href="News&Trends.php">NEWS & TRENDS</a></li>
                                            <!-- Dropdown Menu -->
                                      <li class="dropdown">
                                      <a href="book.php">BOOK GROUND ▾</a>
                                      
                                      <ul class="dropdown-menu">
                                        <?php 
                                        include_once("include_files/config.php");
                                        $sql="select * from category";
                                        $res=mysqli_query($conn,$sql);
                                        while ($row=mysqli_fetch_assoc($res)) {
                                          echo' <li><a href="book.php?c_nm='.$row['catname'].'">'.$row['catname'].'</a></li>';
                                        }
                                        ?>
                                      
                                    </ul>
                                    </li>
                                    <li><a href="contact.php">CONTACT</a></li>
                                    <li>
                                        <?php
                                          if(isset($_SESSION['client']['status']))
                                          {
                                         echo '<li style="color:red; text-decoration:none;" onmouseover="this.style.color=\'darkred\'" onmouseout="this.style.color=\'red\'"><a href="logout.php" >Logout</a></li>';

                                          }
                                          else
                                          {
                                            echo '<li><a href="login.php">Signup/login</a></li>';
                                          }
                                        ?>
                        
                                    </li>
                                    </ul>

<style>
/* Base nav */
#mainNav.nav-menu {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
}

#mainNav.nav-menu li {
  position: relative;
}

#mainNav.nav-menu li a {
  display: block;
  padding: 12px 20px;
  text-decoration: none;
  color: #fff !important;   /* Force white text */
  font-weight: 500;
}

#mainNav.nav-menu li a:hover {
  color: #00a2ff !important; /* Blue hover */
}

/* Dropdown container */
#mainNav.nav-menu li.dropdown .dropdown-menu {
  display: none;
  position: absolute;
  top: 100%;
  left: 0;
  background: #000 !important;  /* Force black background */
  min-width: 100px;
  border-radius: 6px;
  z-index: 9999;
  padding: 0;
  margin: 0;
}

/* Dropdown items */
#mainNav.nav-menu li.dropdown .dropdown-menu li a {
  padding: 12px 16px;
  color: #fff !important; /* Force white */
  display: block;
}

#mainNav.nav-menu li.dropdown .dropdown-menu li a:hover {
  background: #00a2ff !important; /* Blue hover background */
  color: #fff !important;
}

/* Show on hover */
#mainNav.nav-menu li.dropdown:hover .dropdown-menu {
  display: block !important;
}


/* Animation */
@keyframes spin {
   from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
 .nav-menu li.active a {
        color: #E63946;
      border-bottom: 2px solid #E63946;
     }
</style>

   <script>
           document.querySelectorAll('#mainNav a').forEach(link=>{
            if(link.href === location.href){
            link.parentElement.classList.add('active');
             }
            });
  </script>                                            
   </ul>
     </li>
     </ul>
     </div>
     </div>
     </nav>
    </div>
    </div>
    </div>
    </div>
</style>
 </header>