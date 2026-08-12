<?php
session_set_cookie_params(0);
session_start();
ob_start();
require_once('conn.php');

require 'conn.php';

                                       $query=$conn->prepare("SELECT * FROM `cpu`");
                                       $query->execute();

  ?>


<!DOCTYPE HTML>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    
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
                                <a href="#home">Home</a>
                            </li>
                            <li>
                                <a href="sysbuild.php">Sys build</a>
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

        <div id="content" class="site-content center-relative">



            <!-- Home Section -->
            <div id="home" class="section no-page-title">
                <div class="section-wrapper block content-1170 center-relative">
                    <div class="content-wrapper">
                        <h1 class="big-text">
                            Dream Computer  <br>
                            Come to <br>
                            Live here
                        </h1>
                        <div class="button-holder text-left">
                            <a href="#portfolio" class="button">BUILD NOW</a>
                        </div>
                    </div>
                </div>
            </div>

            


            <!-- ready to go build Section -->
            <div id="services" class="section">
                <div id="page-title-header" class="page-title-holder">
                    <h1 class="big-text">
                        Ready To Go
                    </h1>
                </div>
                <div class="section-wrapper block content-1170 center-relative">
                    <div class="content-wrapper">

                        <div class="one_third ">
                            <div class="service-holder">
                                <p class="service-num"></p>
                                <div class="service-txt">
                                    <h4>Graphic Build</h4>
                                    <p>
                                        the build specifications in here
                                    </p>
                                    <br>
                                    <div class="button-holder text-left">
                                        <a href="#portfolio" class="button-dot">
                                            <span>MORE</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="one_third ">
                            <div class="service-holder">
                                <p class="service-num"></p>
                                <div class="service-txt">
                                    <h4>Foundation Build</h4>
                                    <p>
                                        Est sem integer suscipit enim quis dictum feugiat etiam pellentesque curabitur
                                        donec porttitor.
                                    </p>
                                    <br>
                                    <div class="button-holder text-left">
                                        <a href="#news" class="button-dot">
                                            <span>MORE</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="one_third last">
                            <div class="service-holder">
                                <p class="service-num"></p>
                                <div class="service-txt">
                                    <h4>Gaming Build</h4>
                                    <p>
                                        Donec vel est sem integer suscipit enim quis lorem posuere vestibulum metus
                                        tempor vitae.
                                    </p>
                                    <br>
                                    <div class="button-holder text-left">
                                        <a href="#contact" class="button-dot">
                                            <span>MORE</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="clear"></div>
                    </div>
                </div>
            </div>


            <!-- UpToDate Section -->
            <div id="to-update" class="section">
                <div class="section-wrapper block content-1170 center-relative">
                    <div class="content-wrapper">

                        <div class="one_half">
                            <p class="title-description-up">
                                UpToDate
                            </p>
                            <h2 class="entry-title medium-text">
                                what is new! <br>
                                Read the latest <br>
                                Tech NEWS
                            </h2>
                            <p>
                                Learn about the latest tech news around the world live from the best agencies and brands that lead in the industry.
                            </p>
                            <br>
                            <div class="button-holder text-left">
                                <a href="uptodate.php" class="button">
                                    LEARN MORE
                                </a>
                            </div>
                        </div>

                        <div class="one_half last" data-threshold="0 0" data-jarallax-element="80 0">
                            <img src="images/thepackv2.png" alt="" />
                        </div>
                        <div class="clear"></div>
                    </div>
                </div>
            </div>


            <!-- compare product Section -->


            <hr class="dividing">

            <div class="container">
                <div class="header-disc">
                    <h1 class="header-disc-text" style="color:black">Compare Products</h1>
                </div>

                <div class="container my-container">
                    <div class="my-container-com">
                        <p>
                            Between
                        </p>
                    </div>
                    <div class="my-container-com">
    
                        <select class="form-select" aria-label="Default select example" onchange="change()" id="part">
                            <option value="cpu" selected>CPU</option>
                            <option value="cooler">Cooler</option>
                            <option value="gpu">GPU</option>
                            <option value="psu">Power supply</option>
                              <option value="ram">RAM</option>
                                <option value="mb">Motherboard</option>
                                 <option value="storage">Storage</option>
                                   <option value="case">Case</option>
                        </select>
                        <script type="text/javascript">
                            function change(){
             
                        var selectedoption=document.getElementById('part').value;
                        if(selectedoption=="case"){
                        <?php $query=$conn->prepare("SELECT * FROM `case_$`");
                        ?>
                        }
                        else if (selectedoption=="gpu"){
                        <?php $query=$conn->prepare("SELECT * FROM `gpu`");
                           ?>
                           console.log("hi");
                        }
                        else if (selectedoption=="cpu"){
                            <?php $query=$conn->prepare("SELECT * FROM `cpu`");
                            $query->execute();
                         ?>

                         
                        }
                        else if (selectedoption=="psu"){
                            <?php $query=$conn->prepare("SELECT * FROM `psu`");
                         ?>
                        }
                        else if (selectedoption=="storage"){
                            <?php $query=$conn->prepare("SELECT * FROM `storage`");
                          ?>
                        }
                        else if (selectedoption=="mb"){
                            <?php $query=$conn->prepare("SELECT * FROM `mother_board`");
                           ?>
                        }
                        else if (selectedoption=="ram"){
                            <?php $query=$conn->prepare("SELECT * FROM `ram`");
                           ?>
                        }
                        else if (selectedoption=="cooler"){
                            <?php $query=$conn->prepare("SELECT * FROM `cooler`");
                          ?>
                        }

}

                        </script>

                    </div>
                </div>

                <div id="news" class="section">
                    <div id="compare-section" class="section-wrapper block content-1170 center-relative">
                        <div class="content-wrapper">
                            <div class="blog-holder-scode latest-posts-scode block center-relative">

                                <article class="relative blog-item-holder-scode">
                                    <div class="post-thumbnail">
                                        <form>


                                        <select class="form-select" aria-label="Default select example">
                                       <?php  
                                       


                                         while($fetch=$query->fetch()){
                    
                 ?>
                                         <option value=""><?php echo $fetch['name'] ?></option> 
                                     <?php  } ?>
                                     


                                      </select>
                                    </form>

                                    </div>
                                    <div>
                                        <ul class="compare-list">
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                        </ul>
                                    </div>
                                </article>

                                <article class="relative blog-item-holder-scode">
                                    <div class="post-thumbnail">
                                        <select class="form-select" aria-label="Default select example">
                                            <option selected>Select CPU</option>
                                            <option value="1">One</option>
                                            <option value="2">Two</option>
                                            <option value="3">Three</option>
                                        </select>
                                    </div>
                                    <div>
                                        <ul class="compare-list">
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                        </ul>
                                    </div>
                                </article>

                                <article class="relative blog-item-holder-scode">
                                    <div class="post-thumbnail">
                                        <select class="form-select" aria-label="Default select example">
                                            <option selected>CPU</option>
                                            <option value="1">One</option>
                                            <option value="2">Two</option>
                                            <option value="3">Three</option>
                                        </select>
                                    </div>
                                    <div>
                                        <ul class="compare-list">
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                            <li class="compare-list-item">
                                                <h5>5555555</h5>
                                            </li>
                                        </ul>
                                    </div>
                                </article>
                            </div>
                            <br>
                        </div>
                        <div class="clear"></div>
                    </div>
                </div>


                <!-- About Section -->
                <div id="about" class="section">
                    <div class="section-wrapper block content-1170 center-relative">
                        <div class="content-wrapper">
    
                            <div class="one_half">
                                <p class="title-description-up">
                                    About
                                </p>
                                <h2 class="entry-title medium-text">
                                    PCnest <br>
                                    PC building experts
                                </h2>
                                <p>
                                    for everyone looking for the greatest system construction in a trusted manner that may lead everyone to online enlightenment.
                                    PCnest is an online resource that provides all individuals and groups in the region with a clear view of how to build a system, education about
                                    build a system and tech, and the latest news about the brands working in this industry.
                                </p>
                            </div>
    
                            <div class="one_half last" data-threshold="0 0" data-jarallax-element="120 0">
                                <img src="images/thecard.png" alt="" />
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                </div>
    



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
                           our site <a href="index.php#home">home</a>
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
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
                crossorigin="anonymous"></script>
</body>

</html>