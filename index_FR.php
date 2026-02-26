<?php
inclure "admin/conn.php" ;

//récupérer les paramètres
$settings = mysqli_query($con,"SELECT * FROM settings");
$setting = mysqli_fetch_array($settings);

//récupérer les diapositives
$slides = mysqli_query($con,"SELECT * FROM slides");


// récupérer les témoignages
$testi = mysqli_query($con,"SELECT * FROM témoignages");

//récupérer le blog
$blog = mysqli_query($con,"SELECT * FROM blog");



// récupérer les services
$services = mysqli_query($con,"SELECT * FROM services ORDER BY id DESC LIMIT 3");

//récupérer les produits
$produits = mysqli_query($con,"SELECT * FROM produits ORDER BY id ASC LIMIT 3");

?>


<!DOCTYPE html>
<html lang="fr">

<tête>
<meta charset="utf-8">
<title><?php echo $setting['site_name'] ; ?> - Importations, Exportations & Services Logistiques</title>
<meta name="description" content="Nous offrons une assistance Import & Export aux entreprises étrangères pour le transport et la vente de leurs produits en Chine, en Inde et aux États-Unis. Nous connectons les entreprises nationales aux services d'expédition internationaux les plus adaptés à leur activité.">
<!-- Feuilles de style -->
<link href="assets/css/bootstrap.css" rel="feuille de style">
<link href="assets/css/style.css" rel="feuille de style">
<!-- Fichier réactif -->
<link href="assets/css/responsive.css" rel="feuille de style">
<!-- Fichier couleur -->
<link href="assets/css/color.css" rel="feuille de style">

<link href="https://fonts.googleapis. com/css2?family=Poppins:wght@400;600;700;800&amp;family=Yantramanav:wght@300;400;500;700;900&amp;display=swap " rel="feuille de style">

<link rel="shortcut icon" href="assets/images/favicon-2.ico" type="image/x-icon">
<link rel="icon" href="assets/images/favicon-2.ico" type="image/x-icon">

<!-- Réactif -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif] -->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

<script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=601e75803d01430011c105c8&product=image-share-buttons ' async='async'></script>

</head>

<corps>

<div class="page-wrapper">
<!-- Préchargeur -->
<div class="loader-wrap">
<div class="preloader"><div class="preloader-close">Fermer le préchargeur</div></div>
<div class="layer layer-one"><span class="overlay"></span></div>
<div class="layer layer-two"><span class="overlay"></span></div>
<div class="layer layer-three"><span class="overlay"></span></div>
</div>

<?php include "header.php" ; ?>

<!-- Barre latérale masquée -->
<section class="hidden-sidebar close-sidebar">
<div class="wrapper-box">
<div class="content-wrapper">
<div class="hidden-sidebar-close"><span class="flaticon-remove"></span></div>
<div class="text-widget sidebar-widget">
<div class="logo"><a href="index.php"><img src="assets/images/klogo2.png" alt=""></a></div>
<div class="text">Démoralisés par les charmes du plaisir du moment tellement aveuglés par le désir qu'ils ne peuvent prévoir la douleur.</div>
</div>
<!-- Widget PDF -->
<div class="pdf-widget sidebar-widget">
<div class="ligne">
<div class="colonne col-sm-6">
<div class="content">
<div class="icon"><img src="assets/images/icons/icon-8.png" alt=""></div>
<h4>Instructions <br>de l'expéditeur</h4>
</div>
</div>
<div class="colonne col-sm-6">
<div class="content">
<div class="icon"><img src="assets/images/icons/icon-8.png" alt=""></div>
<h4>Instructions <br>de l'expéditeur</h4>
</div>
</div>
</div>
</div>
<!-- Widget de contact -->
<div class="contact-widget">
<div class="icon-box">
<div class="icon"><span class="flaticon-cursor"></span></div>
<div class="text">MK City, 474002, sirol Road, <br> Gwalior, Madhya Pradesh.</div>
</div>
<div class="icon-box">
<div class="icon"><span class="flaticon-calling"></span></div>
<div class="text"><strong>Téléphone</strong><a href="tel :(+91)6268228570">(+91)6265852981</a></div>
</div>
<div class="icon-box">
<div class="icon"><span class="flaticon-mail"></span></div>
<div class="text"><strong>E-mail</strong><a href="tel :(+91)6265852981<">supportyou@isinterindia.com</a></div>
</div>
</div>
<!-- Lien Btn -->
<div class="link-btn"><a href="#" class="theme-btn btn-style-one style-two"><span><i class="flaticon-up- arrow"></ i>Achetez notre thème </span></a></div>
</div>
</div>
</section>
    
<!--Recherche contextuelle-->
<div id="search-popup" class="search-popup">
<div class="close-search theme-btn"><span class="flaticon-remove"></span></div>
<div class="popup-inner">
<div class="overlay-layer"></div>
<div class="formulaire de recherche">
<form method="post" action="http://st.ourhtmldemo.com/new/Transida2/index.php">
<div class="form-group">
<ensemble de champs>
<input type="search" class="form-control" name="search-input" value="" placeholder="Rechercher ici" requis >
<input type="submit" value="Rechercher maintenant !" class="thème-btn">
</fieldset>
</div>
</form>
</div>
</div>
</div>

<!-- Section Bnner -->
<section class="banner-section">
<div class="left-panel">
<div class="side-menu-nav sidemenu-nav-toggler"><span class="flaticon-interface"></span>Plus</div>
<div class="option-box">
<div class="icon"><span class="flaticon-tracking"></span></div>
<h4>Suivre <br> l'envoi</h4>
<div class="zone de formulaire de commande">
<div class="wrapper-box">
<h4>Suivez votre envoi</h4>
<form class="formulaire-de-commande">
<div class="form-group">
<input type="text" placeholder="Entrez le numéro d'expédition *">
</div>
<div class="form-group">
<select class="selectpicker" name="make">
<option value="*">Type de référence *</option>
<option value=".category-1">Package</option>
<option value=".category-3">Fret</option>
<option value=".category-4">Courrier des Innovations</option>
</select>
</div>
<div class="form-group">
<button type="submit" class="theme-btn btn-style-one"><span><i class="flaticon-up-arrow"></i>Suivre maintenant</span></button>
</div>
</form>
</div>
</div>
</div>
<div class="option-box">
<a href="tarif-plan.php">
<div class="icon"><span class="flaticon-logistics"></span></div>
<h4>Plan de <br>tarification</h4>
</a>
</div>
<div class="option-box">
<a href="grequest-quote.php">
<div class="icon"><span class="flaticon-test"></span></div>
<h4>Obtenez un <br>devis</h4>
</a>
</div>
</div>
<!-- diaporama de la bannière -->
<!-- Récupération du curseur de la bannière dans la base de données -->
       
<div class="background-text">
<div data-parallax='{"x": 100}'>
<div class="text-1">IS inter</div>
<div class="text-2">IS inter</div>
</div>
</div>
<div class="swiper-container banner-slider">
<div class="swiper-wrapper">

<?php
tandis que($rs=mysqli_fetch_array($slides)){

$slidetitle=$rs['title'] ;
$slidedescript=$rs['short'] ;
$slideimg=$rs['img'] ;

                        
?>

            



<!-- Élément de diapositive -->
              
<div class="swiper-slide" style="background-image : url(admin/images/slides/<?php echo $slideimg ; ?>);">
<div class="content-outer">
<div class="content-box">
<div class="inner text-center">
<!--h4>Tarifs compétitifs </h4-->
<h1><?php echo $slidetitle ?></h1>
<div class="text"><?php echo $slidedescrip ; ?></div>
<div class="link-box">
<a href="#" class="theme-btn btn-style-one"><span><i class="flaticon-up-arrow"></i>Plus de détails </span></a>
</div>
</div>
</div>
</div>
</div>
               

<?php } ?>

<!-- Élément de diapositive -->
<!--div class="swiper-slide" style="background-image : url(assets/images/main-slider/image-5.jpg);">
<div class="content-outer">
<div class="content-box">
<div class="inner text-center">
<h4>Tarifs compétitifs </h4>
<h1>Achetez partout rapidement.</h1>
<div class="text">Nous sommes des fournisseurs et nous fournissons tous les types de marchandises selon vos besoins.</div>
<div class="link-box">
<a href="#" class="theme-btn btn-style-one"><span><i class="flaticon-up- arrow"></i>Plus de détails </span></a>
</div>
</div>
</div>
</div>
</div-->
<!-- Élément de diapositive -->
<!--div class="swiper-slide" style="background-image : url(assets/images/main-slider/image-2.jpg);">
<div class="content-outer">
<div class="content-box">
<div class="inner text-center">
<h4>Votre partenaire logistique </h4>
<h1>Faciliter les transports</h1>
<div class="text">Nous aidons les clients à obtenir un service de transport en commun fiable.</div>
<div class="link-box">
<a href="#" class="theme-btn btn-style-one"><span><i class="flaticon-up- arrow"></i>Plus de détails </span></a>
</div>
</div>
</div>
</div>
</div-->

<!-- Élément de diapositive -->
<!--div class="swiper-slide" style="background-image : url(assets/images/main-slider/image-3.jpg);">
<div class="content-outer">
<div class="content-box">
<div class="inner text-center">
<h4>C'est possible ici</h4>
<h1>Envois livrés à temps</h1>
<div class="text">Nous fournissons un service de transport qualifié du port à votre entrepôt.</div>
<div class="link-box">
<a href="#" class="theme-btn btn-style-one"><span><i class="flaticon-up-arrow"></i>Plus de détails </span></a>
</div>
</div>
</div>
</div>
</div-->

</div>
</div>
<div class="banner-slider-nav style-two">
<div class="banner-slider-control banner-slider-button-prev"><span><i class="far fa-angle-left"></i>Précédent</span></div>
<div class="banner-slider-control banner-slider-button-next"><span>Suivant<i class="far fa-angle-right"></i></span> </div>
</div>
</section>
<!-- Fin de la section Bnner -->

<!-- Rubrique Services -->
<!-- service d'ici -->
<section class="services-section style-two ">
<div class="auto-container">
<div class="sec-title text-center">
<div class="sub-title">Services principaux</div>
<h2>Déplacement de vos produits à travers <br>toutes les frontières</h2>
</div>
   
</div>
</section>
    
    
    
<!-- boostrap -->
<style>
.Zoom {
    
 
}

.zoom : survolez {
transformer : échelle (1,02) ; /* (zoom 150% - Note : si le zoom est trop grand, il sortira de la fenêtre) */
}
</style>
    
<div class="container pb-5">
<div class="ligne">
<?php
tandis que($row=mysqli_fetch_array($services)){
?>
<div class="col-md-4 zoom">
                   
<div class="jeu de cartes">
<div class="carte">
<img class="card-img-top" style="height:270px;" src="admin/images/services/<?php echo $row['img'] ; ?>" alt="Capuchon de l'image de la carte">
<div class="card-body">
<h5 class="card-title"><b><a href="single-service.php?id=<?php echo $row['id']; ?>"><?php echo $row[' titre']; ?></a></b></h5>
<p class="card-text"><?php echo $row['short'] ; ?></p>
</div>
<div class="card-footer">
                             
<div class="link"><a href="single-service.php?id=<?php echo $row['id']; ?>" class="readmore-link"><i class="flaticon -up-arrow"></i>Plus de détails</a></div>
</div>
</div>
</div>
                    
</div>
<?php } ?>
</div>
</div>
    






<!-- Rubrique produits -->
<!-- produits d'ici -->
<section class="produits-section style-deux ">
<div class="auto-container">
<div class="sec-title text-center">
<div class="sub-title">Produits principaux</div>
<h2>Votre demande <br> Notre obligation</h2>
</div>
   
</div>
</section>
    
    
    
<!-- boostrap -->
<style>
.Zoom {
    
 
}

.zoom : survolez {
transformer : échelle (1,02) ; /* (zoom 150% - Note : si le zoom est trop grand, il sortira de la fenêtre) */
}
</style>
    
<div class="container pb-5">
<div class="ligne">
<?php
tandis que($rw=mysqli_fetch_array($products)){
?>
<div class="col-md-4 zoom">
                   
<div class="jeu de cartes">
<div class="carte">
<img class="card-img-top" style="height:270px;" src="admin/images/products/<?php echo $rw['img'] ; ?>" alt="Capuchon de l'image de la carte">
<div class="card-body">
<h5 class="card-title"><b><a href="single-service.php?id=<?php echo $rw['id']; ?>"><?php echo $rw[' titre']; ?></a></b></h5>
<p class="card-text"><?php echo $rw['short'] ; ?></p>
</div>
<div class="card-footer">
                             
<div class="link"> <a href="single- service.php?id=<?php echo $rw['id']; ?> " class="readmore-link"><i class="flaticon -up-arrow"></i>Plus de détails</a></div>
</div>
</div>
</div>
                    
</div>
<?php } ?>
</div>
</div>
    




    


<!-- À propos de la section -->
<section class="about-section" style="background-image : url(assets/images/background/bg-1.jpg);">
<div class="auto-container">
<div class="ligne">
<div class="col-lg-6">
<div class="sec-title">
<div class="sub-title">Entreprise</div>
<h2>Fournir<br> des services fiables <br> depuis 2019</h2>
<div class="text">Nous offrons une assistance Import & Export aux entreprises étrangères pour le transport et la vente de leurs produits en Chine, en Inde et aux États-Unis. Nous connectons les entreprises nationales aux services d'expédition internationaux les plus adaptés à leur activité. </div>
<a href="about.php" class="readmore-link"><i class="flaticon-up-arrow"></i>Plus de détails</a>
</div>
<div class="ligne">
<div class="col-md-6">
<div class="icon-box wow fadeInUp" data-wow-duration="1500ms">
<div class="icon"><span class="flaticon-package"></span></div>
<div class="content">
<span><h4>Importation et exportation</h4></span>
</div>
</div>
</div>
<div class="col-md-6">
<div class="icon-box wow fadeInUp" data-wow-duration="1500ms">
<div class="icon"><span class="flaticon-goal"></span></div>
<div class="content">
<span><h4>Développer l'activité</h4></span>
                                    
</div>
</div>
</div>
<div class="col-md-6">
<div class="icon-box wow fadeInUp" data-wow-duration="1700ms">
<div class="icon"><span class="flaticon-binoculars"></span></div>
<div class="content">
<span><h4>Assistance d'experts</h4></span>
</div>
</div>
</div>
<div class="col-md-6">
<div class="icon-box wow fadeInUp" data-wow-duration="1900ms">
<div class="icon"><span class="flaticon-gold"></span></div>
<div class="content">
<span><h4>Livraison à domicile</h4></span>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-6">
<div class="image wow fadeInRight" data-wow-duration="1500ms"><img src="assets/images/resource/image-1.jpg" alt=""></div>
</div>
</div>
</div>
</section>

<!-- Pourquoi choisir la section -->
<section class="Whychooseus-section">
<div class="auto-container">
<div class="sec-title text-center">
<div class="sub-title text-center">Pourquoi nous choisir</div>
<h2>Nous visons à bien contribuer à <br> votre entreprise</h2>
</div>
<div class="ligne">
<div class="col-lg-6 col-md-6 pourquoi-choisir-bloquer">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="icon"><span class="count">01</span><i class="flaticon-shield"></i></div>
<div class="content">
<h4>Prix transparents</h4>
                            
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 pourquoi-choisir-bloquer">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="icon"><span class="count">02</span><i class="flaticon-delivery"></i></div>
<div class="content">
<h4>Sur - Livraison à temps</h4>
                            
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 pourquoi-choisir-bloquer">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="icon"><span class="count">03</span><i class="flaticon-24-hours"></i></div>
<div class="content">
<h4>Suivi en temps réel</h4>
                            
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 pourquoi-choisir-bloquer">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="icon"><span class="count">04</span><i class="flaticon-24-hours"></i></div>
<div class="content">
<h4>Assistance en ligne 24h/24 et 7j/7</h4>
                           
</div>
</div>
</div>
</div>
</div>
</section>

<!-- Section processus de travail -->
<section class="work-process-section">
<div class="bg" style="background-image : url(assets/images/background/bg-2.jpg);"></div>
<div class="auto-container">
<div class="sec-title text-center light">
<div class="sub-title text-center">Comment nous travaillons</div>
<h2>Nous visons à bien contribuer à <br> votre entreprise</h2>
</div>
<div class="ligne">
<div class="col-lg-3 col-md-6 work-process-block">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="count">01</div>
<div class="icon"><span class="flaticon-shipping"></span></div>
<h4>Réapprovisionnement <br> & Cueillette</h4>
                        
</div>
</div>
<div class="col-lg-3 col-md-6 work-process-block">
<div class="inner-box wow fadeInDwon" data-wow-duration="1500ms">
<div class="count">02</div>
<div class="icon"><span class="flaticon-warehouse"></span></div>
<h4>Opération d'entreposage <br></h4>
                        
</div>
</div>
<div class="col-lg-3 col-md-6 work-process-block">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="count">03</div>
<div class="icon"><span class="flaticon-packing-list"></span></div>
<h4>Emballage <br> & Distribution</h4>
                       
</div>
</div>
<div class="col-lg-3 col-md-6 work-process-block">
<div class="inner-box wow fadeInDown" data-wow-duration="1500ms">
<div class="count">04</div>
<div class="icon"><span class="flaticon-delivery-1"></span></div>
<h4>Processus <br> de transport</h4>
                        
</div>
</div>
</div>
<div class="bottom-text">Simplifier vos besoins de fret et de logistique avec une approche personnelle. <a href="contact.php"> Entrer en contact</a></div>
</div>
</section>

<!-- Industries couvertes -->
<!--<section class="industries-couvertes" style="background-image : url(assets/images/background/bg-3.jpg);">
<div class="background-text" data-parallax='{"x": 100}'>secteurs</div>
<div class="outer-box side-container">
<div class="outer-container">
<div class="theme_carousel owl-theme owl-carousel" data-options='{"loop": true, "center": true, "margin": 0, "autoheight":true, "lazyload":true, " nav": vrai, "dots": vrai, "autoplay": vrai, "autoplayTimeout": 6000, "smartSpeed": 1000, "responsive":{ "0" :{ "items": "1" }, "600 " :{ "articles" : "1" }, "768" :{ "articles" : "1" } , "992":{ "articles" : "1" }, "1200":{ "articles" : " 1" }}}'>
<div class="text-block">
<div class="inner-box">
<div class="image" style="background-image : url(assets/images/resource/image-2.jpg);">
</div>
<div class="content">
<div class="icon"><span class="flaticon-spaceship"></span></div>
<h4>Industrie et <br>aérospatiale</h4>
<div class="text">Le sage tient donc toujours en <br> ces matières à ce principe. </div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Plus de détails</a>
</div>
</div>
</div>
</div>
<div class="text-block">
<div class="inner-box">
<div class="image" style="background-image : url(assets/images/resource/image-4.jpg);">
</div>
<div class="content">
<div class="icon"><span class="flaticon-spaceship"></span></div>
<h4>Entreprises <br>de construction</h4>
<div class="text">Le sage tient donc toujours en <br> ces matières à ce principe. </div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Plus de détails</a>
</div>
</div>
</div>
</div>
<div class="text-block">
<div class="inner-box">
<div class="image" style="background-image : url(assets/images/resource/image-5.jpg);">
</div>
<div class="content">
<div class="icon"><span class="flaticon-box-1"></span></div>
<h4>Fabrication de <br>véhicules</h4>
<div class="text">Le sage tient donc toujours en <br> ces matières à ce principe. </div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Plus de détails</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section> -->

<!-- Rubrique Tarification -->
<!--<section class="section-prix">
<div class="auto-container">
<div class="sec-title text-center">
<div class="sub-title text-center">Prix et forfaits</div>
<h2>Nos forfaits <br> efficaces et abordables</h2>
</div>
<div class="ligne m-0">
<div class="col-lg-4 col-md-6 pricing-block">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="category-wrapper"><div class="category">Plan de base</div></div>
<div class="price">89,99 $</div>
<div class="time">Par mois</div>
<ul class="content">
<li>1 entrepôt </li>
<li>Règles commerciales personnalisées</li>
<li>Shopping en temps réel</li>
<li>Assurance à 100 %</li>
<li>50 envois de fret</li>
</ul>
<div class="link-box">
<a href="#" class="theme-btn btn-style-one"><span><i class="flaticon- up-arrow"></i>Acheter maintenant </span></a>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 pricing-block style-two">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms" style="background-image : url(assets/images/resource/image-3.jpg);">
<div class="category-wrapper"><div class="category">Plan standard</div></div>
<div class="price">129,99 $</div>
<div class="time">Par mois</div>
<ul class="content">
<li>1 entrepôt </li>
<li>Règles commerciales personnalisées</li>
<li>Shopping en temps réel</li>
<li>Assurance à 100 %</li>
<li>50 envois de fret</li>
</ul>
<div class="link-box">
<a href="#" class="theme-btn btn-style-one"><span><i class="flaticon-up-arrow"></i>Acheter maintenant </span></a>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 pricing-block">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="category-wrapper"><div class="category">Plan avancé</div></div>
<div class="price">149,99 $</div>
<div class="time">Par mois</div>
<ul class="content">
<li>1 entrepôt </li>
<li>Règles commerciales personnalisées</li>
<li>Shopping en temps réel</li>
<li>Assurance à 100 %</li>
<li>50 envois de fret</li>
</ul>
<div class="link-box">
<a href="#" class="theme-btn btn-style-one"><span><i class="flaticon-up-arrow"></i>Acheter maintenant </span></a>
</div>
</div>
</div>
</div>
</div>
</section> -->

<!-- Section Faits -->
<section class="facts-section">
<div class="auto-container">
<div class="wrapper-box" style="background-image : url(assets/images/background/bg-4.jpg);">
<div class="forme">
<div class="shape-one"><img src="assets/images/resource/image-4.png" alt=""></div>
<div class="shape-two"><img src="assets/images/resource/image-5.png" alt=""></div>
<div class="shape-three"><img src="assets/images/resource/image-6.png" alt=""></div>
<div class="shape-four"><img src="assets/images/resource/image-7.png" alt=""></div>
<div class="shape-five"><img src="assets/images/resource/image-8.png" alt=""></div>
</div>
<div class="sec-title text-center light">
<div class="sub-title text-center">Faits intéressants</div>
<h2>Les chiffres parlent d'eux-mêmes</h2>
</div>
<div class="outer-box">
<div class="ligne">
<!--Colonne-->
<div class="column counter-column col-md-6">
<div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
<div class="content">
<div class="icon"><img src="assets/images/icons/icon-3.png" alt=""></div>
<div class="count-outer count-box">
<span class="count-text" data-speed="3000" data-stop="122">0</span>
</div>
<div class="text">Livré avec succès</div>
</div>
</div>
</div>
<!--Colonne-->
<!--div class="column counter-column col-md-6">
<div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
<div class="content">
<div class="icon"><img src="assets/images/icons/icon-4.png" alt=""></div>
<div class="count-outer count-box">
<span class="count-text" data-speed="3000" data-stop="54">0</span>
</div>
<div class="text">Employé expert</div>
</div>
</div>
</div-->
<!--Colonne-->
<div class="column counter-column col-md-6">
<div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
<div class="content">
<div class="icon"><img src="assets/images/icons/icon-5.png" alt=""></div>
<div class="count-outer count-box">
<span class="count-text" data-speed="3000" data-stop="23">0</span>
</div>
<div class="text">Clients satisfaits</div>
</div>
</div>
</div>
<!--Colonne-->
<div class="column counter-column col-md-6">
<div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
<div class="content">
<div class="icon"><img src="assets/images/icons/icon-3.png" alt=""></div>
<div class="count-outer count-box">
<span class="count-text" data-speed="3000" data-stop="4">0</span>
</div>
<div class="text">Branches à travers</div>
</div>
</div>
</div>
<!--Colonne-->
<div class="column counter-column col-md-6">
<div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
<div class="content">
<div class="icon"><img src="assets/images/icons/icon-3.png" alt=""></div>
<div class="count-outer count-box">
<span class="count-text" data-speed="3000" data-stop="18725">0</span>
</div>
<div class="text">Tonnes de marchandises</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

<!-- Rubrique Témoignages -->
<section class="testimonials-section">
<div class="auto-container">
<div class="sec-title text-center">
<div class="sub-title text-center">Témoignages</div>
<h2>Plus de 1 000 clients satisfaits</h2>
</div>
<div class="theme_carousel chouette-thème chouette-carrousel">
<?php
tandis que($row=mysqli_fetch_array($testi)){
?>
<div class="bloc-testimonial">
<div class="inner-box">
<div class="text"><?php echo $row['description'] ; ?>
</div>
<div class="author-thumb">
<img src="admin/images/testimonial /<?php echo $row['img']; ?>" height="100" width="100" alt="">
<div class="quote"><span class="flaticon-right-quote"></span>
</div>
</div>
<h4><?php echo $row['title'] ; ?></h4>
<div class="designation"><?php echo $row['designation'] ; ?></div>
<div class="rating">
<span class="flaticon-star-1"></span>
<span class="flaticon-star-1"></span>
<span class="flaticon-star-1"></span>
<span class="flaticon-star-1"></span>
<span class="flaticon-star-1"></span>
</div>
</div>
</div>
<?php } ?>
<!-- Fin -->
</div>
</div>
</section>

<!-- Rubrique Actualités -->
<!--<section class="news-section">
<div class="auto-container">
<div class="sec-top row m-0 justifier-content-md-between align-items-center">
<div class="sec-title">
<div class="sub-title">Nouvelles et mises à jour</div>
<h2>Dernières nouvelles de notre article de blog</h2>
</div>
<div class="lien">
<a href="blog.php" class="readmore-link"><i class="flaticon-up-arrow"></i>Lire toutes les actualités</a>
</div>
</div>
<div class="ligne">
<?php
tandis que($row=mysqli_fetch_array($blog)){

?>
<div class="news-block-one col-lg-4">
<div class="inner-box wow fadeInUp" data-wow-duration="1500ms">
<div class="image">
<a href="blog-details.php?id=<?php echo $row['id']; ?>"><img src="admin/images/blog/<?php echo $row['img' ]; ?>" alt=""></a>
<div class="date"><?php echo $row['date'] ; ?></div>
</div>
<div class="lower-content">
<div class="category"><i class="fas fa-folder"></i><?php echo $row['category'] ; ?></div>
<h3><a href="blog-details.php?id=<?php echo $row['id']; ?>"><?php echo $row['title']; ?></a></h3>
<div class="text"><?php
$ddesc = $row['description'] ;
echo $dec = substr($ddesc,0,180);
?>...</div>
<div class="lien">
<a href="blog-details.php?id=<?php echo $row['id']; ?>" class="readmore-link"><i class="flaticon-up-arrow"></ i>Plus de détails</a>
</div>
</div>
                     
</div>
</div>
<?php } ?>
</div>
</div>
</section> -->

<!-- Section Carte -->
<!-- <section class="map-section">
<div class="contact-map">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d55945.16225505631!2d-73.90847969206546!3d40.66490264739892!2m3!1f0!2f0!3f0!3m2 ! 1i1024!2i768!4f13.1!3m3!1m2!1 s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNouveau%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1601263396! hauteur="490" style="border:0 ; largeur : 100 %" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
</div>
</section> -->

<!-- Rubrique Succursales -->
<!-- <section class="branches-section">
<div class="auto-container">
<div class="theme_carousel owl-theme owl-carousel" data-options='{"loop": true, "margin": 0, "autoheight":true, "lazyload":true, "nav": true, " dots": vrai, "autoplay": vrai, "autoplayTimeout": 6000, "smartSpeed": 1000, "responsive":{ "0" :{ "items": "1" }, "600" :{ "items" : "1" }, "768" :{ "articles" : "2" } , "992":{ "articles" : "2" }, "1200":{ "articles" : "4" }}}' >
<div class="single-info">
<h4><span class="flaticon-cursor"></span>Hoxton - HO</h4>
<div class="text"> Boat House, 152/21 City Road,
Hoxton, N1 6NG, Royaume-Uni.</div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Voir sur la carte</a>
</div>
</div>
<div class="single-info">
<h4><span class="flaticon-cursor"></span>Melbourne</h4>
<div class="text"> 46, boulevard Yarra, 2e croix,
Victoria 3010, Australie.</div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Voir sur la carte</a>
</div>
</div>
<div class="single-info">
<h4><span class="flaticon-cursor"></span>Houston</h4>
<div class="text"> 3333 Raleigh Street, Houston,
TX 77021, États-Unis.</div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Voir sur la carte</a>
</div>
</div>
<div class="single-info">
<h4><span class="flaticon-cursor"></span>New Delhi</h4>
<div class="text">11/8, Shantipath, Chanakyapuri,
New Delhi 110049, IND.</div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Voir sur la carte</a>
</div>
</div>
<div class="single-info">
<h4><span class="flaticon-cursor"></span>Hoxton - HO</h4>
<div class="text"> Boat House, 152/21 City Road,
Hoxton, N1 6NG, Royaume-Uni.</div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Voir sur la carte</a>
</div>
</div>
<div class="single-info">
<h4><span class="flaticon-cursor"></span>Melbourne</h4>
<div class="text"> 46, boulevard Yarra, 2e croix,
Victoria 3010, Australie.</div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Voir sur la carte</a>
</div>
</div>
<div class="single-info">
<h4><span class="flaticon-cursor"></span>Houston</h4>
<div class="text"> 3333 Raleigh Street, Houston,
TX 77021, États-Unis.</div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Voir sur la carte</a>
</div>
</div>
<div class="single-info">
<h4><span class="flaticon-cursor"></span>New Delhi</h4>
<div class="text">11/8, Shantipath, Chanakyapuri,
New Delhi 110049, IND.</div>
<div class="lien">
<a href="#" class="readmore-link"><i class="flaticon-up-arrow"></i>Voir sur la carte</a>
</div>
</div>
</div>
</div>
</section> -->



<?php include "footer.php" ; ?>

<!--Faites défiler vers le haut-->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="flaticon-right-arrow-6"></span></div>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/bootstrap-select.min.js"></script>
<script src="assets/js/jquery.fancybox.js"></script>
<script src="assets/js/isotope.js"></script>
<script src="assets/js/owl.js"></script>
<script src="assets/js/appear.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/lazyload.js"></script>
<script src="assets/js/scrollbar.js"></script>
<script src="assets/js/TweenMax.min.js"></script>
<script src="assets/js/swiper.min.js"></script>
<script src="assets/js/jquery.polyglot.language.switcher.js"></script>
<script src="assets/js/jquery.ajaxchimp.min.js"></script>
<script src="assets/js/parallax-scroll.js"></script>

<script src="assets/js/script.js"></script>


</body>

</html>

