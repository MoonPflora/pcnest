<?php 
session_start();
ob_start();
require 'conn.php';


if(isset($_SESSION["cpu"])){
  $sqlcpu=$conn->prepare("SELECT * FROM `cpu` WHERE `cpu_id`='{$_SESSION["cpu"]}'");
  $sqlcpu->execute();
  $fetchcpu = $sqlcpu->fetch();

}
if(isset($_SESSION["gpu"])){
  $sqlgpu=$conn->prepare("SELECT * FROM `gpu` WHERE `gpu_id`='{$_SESSION["gpu"]}'");
  $sqlgpu->execute();
   $fetchgpu = $sqlgpu->fetch();

}
if(isset($_SESSION["case"])){
  $sqlcase=$conn->prepare("SELECT * FROM `case_$` WHERE `case_id`='{$_SESSION["case"]}'");
  $sqlcase->execute();
   $fetchcase = $sqlcase->fetch();

}
if(isset($_SESSION["mb"])){
  $sqlmb=$conn->prepare("SELECT * FROM `mother_board` WHERE `motherboard_id`='{$_SESSION["mb"]}'");
  $sqlmb->execute();
   $fetchmb = $sqlmb->fetch();

}
if(isset($_SESSION["ram"])){
  $sqlram=$conn->prepare("SELECT * FROM `ram` WHERE `ram_id`='{$_SESSION["ram"]}'");
  $sqlram->execute();
   $fetchram = $sqlram->fetch();

}
if(isset($_SESSION["cooler"])){
  $sqlcooler=$conn->prepare("SELECT * FROM `cooler` WHERE `cooler_id`='{$_SESSION["cooler"]}'");
  $sqlcooler->execute();
   $fetchcooler = $sqlcooler->fetch();

}
if(isset($_SESSION["storage"])){
  $sqlstorage=$conn->prepare("SELECT * FROM `storage` WHERE `storage_id`='{$_SESSION["storage"]}'");
  $sqlstorage->execute();
   $fetchstorage = $sqlstorage->fetch();

}
if(isset($_SESSION["psu"])){
  $sqlpsu=$conn->prepare("SELECT * FROM `psu` WHERE `psu_id`='{$_SESSION["psu"]}'");
  $sqlpsu->execute();
   $fetchpsu = $sqlpsu->fetch();

}




?>
<html lang="en-US">

<head>
    <title>Seppo - Corporate One Page WordPress Theme</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="description" content="Template by CocoBasic" />
    <meta name="keywords" content="HTML, CSS, JavaScript, PHP" />
    <meta name="author" content="CocoBasic" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<link href='https://css.gg/check-r.css' rel='stylesheet'>
    <link rel="shortcut icon" href="images/favicon.ico" />
    <link href='https://fonts.googleapis.com/css?family=Rubik:400,700,700i' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href='style.css' />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<style type="text/css"> 
 .gg-check-r {
 box-sizing: border-box;
 position: relative;
 display: block;
 width: 22px;
 height: 22px;
 border: 2px solid;
 transform: scale(var(--ggs,1));
 border-radius: 4px;
 color: green
}

.gg-check-r::after {
 content: "";
 display: block;
 box-sizing: border-box;
 position: absolute;
 left: 3px;
 top: -1px;
 width: 6px;
 height: 10px;
 border-width: 0 2px 2px 0;
 border-style: solid;
 transform-origin: bottom left;
 transform: rotate(45deg)
} 

 .gg-danger {
 box-sizing: border-box;
 position: relative;
 display: block;
 transform: scale(var(--ggs,1));
 width: 20px;
 height: 20px;
 border: 2px solid;
 border-radius: 40px;
 color: yellow
}

.gg-danger::after,
.gg-danger::before {
 content: "";
 display: block;
 box-sizing: border-box;
 position: absolute;
 border-radius: 3px;
 width: 2px;
 background: currentColor;
 left: 7px
}

.gg-danger::after {
 top: 2px;
 height: 8px
}

.gg-danger::before {
 height: 2px;
 bottom: 2px
} 
 .gg-close-o {
 box-sizing: border-box;
 position: relative;
 display: block;
 transform: scale(var(--ggs,1));
 width: 22px;
 height: 22px;
 border: 2px solid;
 border-radius: 40px;
 color: red
}

.gg-close-o::after,
.gg-close-o::before {
 content: "";
 display: block;
 box-sizing: border-box;
 position: absolute;
 width: 12px;
 height: 2px;
 background: currentColor;
 transform: rotate(45deg);
 border-radius: 5px;
 top: 8px;
 left: 3px
}

.gg-close-o::after {
 transform: rotate(-45deg)
} 
</style>
    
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
                                <a href="index.php">Home



                                </a>
                            </li>
                            <li>
                                <a href="#sysbuild">Sys build</a>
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
                <h1 class="header-disc-text" style="color: black;">System Building</h1>
                <p class="header-disc-text-body align-middle">build your personal compatible component computer for the purpose of your needs with the PCnest principle </p>
            </div>
            
            <table class="table table-hover tb-content">
                <tbody>
                  <tr class="clickable-row" data-href='everyproductcpu.php'>
                    <th scope="row"><img class="icon-img" src="icon/icons8-cpu-96.png" alt=""></th>
                    <td>CPU</td>
                    <td><?php if(isset($_SESSION["cpu"])){echo $fetchcpu['brand']; }
                    else{ echo "Brand";} ?></td>
                    <td><?php if(isset($_SESSION["cpu"])){echo $fetchcpu['name']; }
                    else{ echo "Name";} ?></td>
                  </tr>
                  <tr class="clickable-row" data-href='everyproductmb.php'>
                    <th scope="row"><img class="icon-img" src="icon/icons8-motherboard-100.png" alt=""></th>
                    <td>MotherBoard</td>
                    <td><?php if(isset($_SESSION["mb"])){echo $fetchmb['brand']; }
                    else{ echo "Brand";} ?></td>
                    <td><?php if(isset($_SESSION["mb"])){echo $fetchmb['name']; }
                    else{ echo "Name";} ?></td>
                  </tr>
                  <tr class="clickable-row" data-href='everyproductgpu.php'>
                    <th scope="row"><img class="icon-img" src="icon/icons8-graphics-card-60.png" alt=""></th>
                    <td>GPU</td>
                    <td><?php if(isset($_SESSION["gpu"])){echo $fetchgpu['brand']; }
                    else{ echo "Brand";} ?></td>
                    <td><?php if(isset($_SESSION["gpu"])){echo $fetchgpu['name']; }
                    else{ echo "Name";} ?></td>
                  </tr>
                  <tr class="clickable-row" data-href='everyproductram.php'>
                    <th scope="row"><img class="icon-img" src="icon/icons8-ram-60.png" alt=""></th>
                    <td>Ram</td>
                    <td><?php if(isset($_SESSION["ram"])){echo $fetchram['brand']; }
                    else{ echo "Brand";} ?></td>
                    <td><?php if(isset($_SESSION["ram"])){echo $fetchram['name']; }
                    else{ echo "Name";} ?></td>
                  </tr>
                  <tr class="clickable-row" data-href='everyproductstorage.php'>
                    <th scope="row"><img class="icon-img" src="icon/icons8-ssd-64.png" alt=""></th>
                    <td>Storage</td>
                    <td><?php if(isset($_SESSION["storage"])){echo $fetchstorage['brand']; }
                    else{ echo "Brand";} ?></td>
                    <td><?php if(isset($_SESSION["storage"])){echo $fetchstorage['name']; }
                    else{ echo "Name";} ?></td>
                  </tr>
                  <tr class="clickable-row" data-href='everyproductpsu.php'>
                    <th scope="row"><img class="icon-img" src="icon/icons8-power-bank-60.png" alt=""></th>
                    <td>Power Supply</td>
                    <td><?php if(isset($_SESSION["psu"])){echo $fetchpsu['brand']; }
                    else{ echo "Brand";} ?></td>
                    <td><?php if(isset($_SESSION["psu"])){echo $fetchpsu['name']; }
                    else{ echo "Name";} ?></td>
                  </tr>
                  <tr class="clickable-row" data-href='everyproductcooler.php'>
                    <th scope="row"><img class="icon-img" src="icon/icons8-fan-64.png" alt=""></th>
                    <td>Cooler</td>
                    <td><?php if(isset($_SESSION["cooler"])){echo $fetchcooler['brand']; }
                    else{ echo "Brand";} ?></td>
                    <td><?php if(isset($_SESSION["cooler"])){echo $fetchcooler['name']; }
                    else{ echo "Name";} ?></td>
                  </tr>
                  <tr class="clickable-row" data-href='everyproductcase.php'>
                    <th scope="row"><img class="icon-img" src="icon/icons8-case-64.png" alt=""></th>
                    <td>Case</td>
                    <td><?php if(isset($_SESSION["case"])){echo $fetchcase['brand']; }
                    else{ echo "Brand";} ?></td>
                    <td><?php if(isset($_SESSION["case"])){echo $fetchcase['name']; }
                    else{ echo "Name";} ?></td>

                </tbody>
              </table>
              <table class="table table-hover tb-content">
                <tbody>
                  <tr>
                    
                       <form method="post">
                          <input class="check-btn" type="submit" name="submit" value="CHECKOUT"> 
                          
                       </form> 
    
                  </tr>
                  <p><?php





                  if(isset($_POST["submit"])){
                    $err="";
            if (!isset($_SESSION["case"],$_SESSION["cpu"],$_SESSION["gpu"],$_SESSION["mb"],$_SESSION["cooler"],$_SESSION["psu"],$_SESSION["ram"],$_SESSION["storage"])) {
                    
                    echo '<br> <i class="gg-danger"></i> A pc part is missing :|';
                }
                else{

             if(strtolower($fetchcase['size'])=="mid tower" && strtolower($fetchmb['f_f'])=="e-atx"){

                $err .="Case and Motherboard are not compatable , Choose a bigger case o a smaller motherboard ";
                }
            if(strtolower($fetchcase['size'])=="mini tower" && strtolower($fetchmb['f_f'])!="mini-atx"){
                $err .="Case and Motherboard are not compatable , Choose a bigger case o a smaller motherboard ";
                }
            if(strtolower($fetchmb['ram_type'])!=strtolower($fetchram['type'])){
                $err .="Motherboard does not support your ram type ,they should be same . ";
                }
            if(strtolower($fetchmb['socket_type'])!=strtolower($fetchcpu['socket_type'])){
                $err .="Motherboard does not support your cpu socket type. ";
                }
            if($fetchmb['watt']+$fetchcpu['watt']+$fetchram['watt']+$fetchcooler['watt']+$fetchstorage['watt']+$fetchgpu['watt']>$fetchpsu['max_watt']){
                $err .="Not enough power, use a higher wattage psu. We recommend a power supply with around 1.5* all your component's wattage.";
                }

            if (empty($err)) {
                       echo '<br> <i class="gg-check-r"></i> your pc parts are compatable :)';
                    }

           if (!empty($err)){
                   
                     echo '<br> <i class="gg-close-o"></i>'.$err;
                     }
                 }



 
                  } ?></p>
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    </body>

</html>