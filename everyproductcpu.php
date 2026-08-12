<?php 
session_start();
ob_start();
require_once 'conn.php';
?>



<html lang="en-US">

<head>
    <title>Seppo - Corporate One Page WordPress Theme</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="description" content="Template by CocoBasic" />
    <meta name="keywords" content="HTML, CSS, JavaScript, PHP" />
    <meta name="author" content="CocoBasic" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="shortcut icon" href="images/favicon.ico" />
    <link href='https://fonts.googleapis.com/css?family=Rubik:400,700,700i' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href='style.css' />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <!--[if lt IE 9]>
                <script src="js/html5shiv.js"></script>            
                <script src="js/respond.min.js"></script>                   
        <![endif]-->
</head>

<body class="page-template-onepage">

    <div class="site-wrapper">

        <div class="doc-loader">
            <img src="images/preloader.gif" alt="Seppo">
        </div>

        <header class="header-holder">
            <div class="menu-wrapper center-relative relative">
                <div class="header-logo">
                    <a href="index.php">
                        <img src="images/PCnestLogoW1.png" alt="Seppo">
                    </a>
                </div>

                <div class="toggle-holder">
                    <div id="toggle">
                        <div class="first-menu-line"></div>
                        <div class="second-menu-line"></div>
                        <div class="third-menu-line"></div>
                    </div>
                </div>

                <div class="menu-holder">
                    <nav id="header-main-menu">
                        <ul class="main-menu sm sm-clean">
                            <li>
                                <a href="index.php">Home</a>
                            </li>
                            <li>
                                <a href="sysBuild.php">Sys build</a>
                            </li>
                            <li>
                                <a href="products.php">Products</a>
                            </li>
                            <li>
                                <a href="uptodate.php">UpToDate</a>
                            </li>
                            <li>
                                <a href="knowbetter.php">KnowBetter</a>
                            </li>
                            <li>
                                <a href="index.php#about">About</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="clear"></div>
            </div>
        </header>


        <div class="container">
            <div class="header-disc">
                <h1 class="header-disc-text"><img class="big-icon-img" src="icon/icons8-cpu-96.png" alt="">CPU</h1>
                <p class="header-disc-text-body align-middle"></p>
            </div>
            
            <table class="table tb-content">
                <tbody>
                  <tr>
                    <th>Brand</th>
                    <th>Name</th>
                    <th>Frequency</th>
                    <th>Cores</th>
                    <th>Gen/Series</th>
                    <th>GPU</th>
                    <th>Action</th>
                  </tr>
                  <?php
                  require 'conn.php';
                  $query=$conn->prepare("SELECT * FROM `cpu`");
                  $query->execute();

                   while($fetch = $query->fetch()){
					
					?>
                 <tr> 
                    <td><?php echo $fetch['brand']  ?></td>
                    <td><?php echo $fetch['name'] ?></td>
                    <td><?php echo $fetch['frequency'] ?></td>
                    <td><?php echo $fetch['core'] ?></td>
                    <td><?php echo $fetch['generation'] ?></td>
                    <td><?php if($fetch['integrated_gpu']==1)
                    echo "Yes";
                   else{echo "No";}  ?></td>
                   <td><a href="everyproductcpu.php?cpuset=<?php echo $fetch['cpu_id'];?>">Add</a></td>
                       <?php if(isset($_GET['cpuset'])){
                    $_SESSION["cpu"]=$_GET['cpuset'];
                  header('Location:sysbuild.php');// class="clickable-row row-hover"
                }
                   ?>
                  </tr>
              
                 <?php } ?>
                </tbody>
              </table>

            
                <!-- Footer -->
                <footer class="footer">
                    <div class="footer-content center-relative">
                        <div class="footer-logo">
                            <img src="images/PCnestLogoW1.png" alt="Seppo" />
                        </div>
                        <div class="footer-mail">
                            <a href="index.php">uni@gmail.com</a>
                        </div>
                        <div class="social-holder">
                            <a href="#home">Home</a>
                            <a href="sysbuild.php">Sys build</a>
                            <a href="products.php">Products</a>
                            <a href="uptodate.php">UpToDate</a>
                            <a href="knowbetter.php">KnowBetter</a>
                            <a href="#about">About</a>
                        </div>

                        <div class="copyright-holder">
                           our site <a href="index.php">home</a>
                        </div>
                    </div>
                </footer>
        </div>

        <!--Load JavaScript-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
        <script src="js/jquery.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/tipper.js"></script>
        <script src="js/jarallax.js"></script>
        <script src="js/jarallax-element.min.js"></script>
        <script src='js/imagesloaded.pkgd.js'></script>
        <script src='js/jquery.fitvids.js'></script>
        <script src='js/jquery.smartmenus.min.js'></script>
        <script src='js/isotope.pkgd.js'></script>
        <script src='js/owl.carousel.min.js'></script>
        <script src='js/jquery.sticky-kit.min.js'></script>
        <script src='js/main.js'></script>
        
    </body>

</html>