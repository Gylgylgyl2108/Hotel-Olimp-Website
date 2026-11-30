<?php
$requestPath = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
$requestPath = preg_replace('/\.php$/', '', $requestPath);

$canonicalPaths = [
    '/ro' => '/ro/',
    '/ro/index' => '/ro/',
    '/ro/about' => '/ro/about',
    '/ro/listing' => '/ro/listing',
    '/ro/reservation' => '/ro/reservation',
    '/ro/contact' => '/ro/contact',
    '/ro/eat-and-drink' => '/ro/eat-and-drink',
    '/ro/room_1_single' => '/ro/room_1_single',
    '/ro/room_2_double_deluxe' => '/ro/room_2_double_deluxe',
    '/ro/room_3_triple' => '/ro/room_3_triple',
    '/ro/room_4_double_simple' => '/ro/room_4_double_simple',
    '/ro/room_5_twin' => '/ro/room_5_twin',
    '/ro/room_6_4_guests' => '/ro/room_6_4_guests',
    '/ro/apartament_zorilor_view' => '/ro/apartament_zorilor_view',
    '/ro/apartament_zorilor_cactus' => '/ro/apartament_zorilor_cactus',
    '/ro/privacy_policy' => '/ro/privacy_policy',
    '/ro/cookies_policy' => '/ro/cookies_policy',
    '/ro/terms_and_conditions' => '/ro/terms_and_conditions',
];
$canonicalPath = $canonicalPaths[$requestPath] ?? null;
$canonicalUrl = $canonicalPath !== null ? 'https://www.hotel-olimp.ro' . $canonicalPath : null;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta
      name="description"
      content="<?= htmlspecialchars($pageDescription ?? 'Cautati un hotel confortabil si convenabil in Cluj-Napoca? Nu este nevoie sa mai cautati! Hotelul nostru este situat pe strada Observatorului, in fermecatoarea parte de sud a orasului. Locatia noastra privilegiata ofera acces usor la numeroasele atractii din Cluj, inclusiv Gradina Botanica si Centrul Vechi. Camerele noastre sunt spatioase si bine dotate, cu toate facilitatile de care aveti nevoie pentru un sejur confortabil. Fie ca sunteti in oras pentru afaceri sau pentru placere, Hotel Olimp este alegerea perfecta pentru urmatoarea dvs. calatorie la Cluj-Napoca. Rezerva-ti sederea la noi astazi!', ENT_QUOTES, 'UTF-8') ?>"
    />
    <meta
      property="og:description"
      content="Descoperiți confortul la Hotelul nostru din Cluj-Napoca, pe strada Observatorului. Camere spațioase, locație ideală pentru atracții precum Gradina Botanica. Rezervați acum pentru o ședere perfectă!"
    />
    <meta property="og:type" content="website" />
<?php if ($canonicalUrl !== null): ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>" />
<?php endif; ?>
    <meta property="og:title" content="Hotel Olimp - Cluj Napoca" />
    <title><?= htmlspecialchars($pageTitle ?? 'Hotel Olimp - Cluj Napoca', ENT_QUOTES, 'UTF-8') ?></title>

    <!-- favicon -->
    <link rel="icon" type="image/png" href="assets/img/favicon.svg" />
    <!-- bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="assets/css/line-awesome.min.css">
    <!-- Animate Css -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <!-- Slick Slider Css -->
    <link rel="stylesheet" href="assets/css/slick.css">
    <!-- Magnific Popup Css -->
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <!-- Flat Picker Css -->
    <link rel="stylesheet" href="assets/css/flatpicker.css">
    <!-- TellInput Css -->
    <link rel="stylesheet" href="assets/css/intlTelInput.css">
    <!-- Nice Select Css -->
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- GOOGLE TRANSLATE WIDGET -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({pageLanguage: 'ro', includedLanguages: 'en,hu,de,it,pl,el,ro', layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false}, 'google_translate_element');
        }
        </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <!-- GOOGLE TRANSLATE WIDGET END -->
     <style>
        .goog-te-banner-frame.skiptranslate, .goog-te-gadget-simple img {
            display: none !important;
        }
        .goog-tooltip {
            display: none !important;
        }
        .goog-tooltip:hover {
            display: none !important;
        }

        .goog-te-gadget-simple {
            border-radius: 10px !important;
            border: 2px solid #000 !important;
            padding: 3px !important;
        }
        .goog-text-highlight {
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .VIpgJd-ZVi9od-xl07Ob-lTBxed span {
            margin-right: 10px !important;
        }

        body {
            top: 0 !important;
        }

        #\:2\.container {
            display: none !important;
            visibility: hidden !important;
        }
     </style>
<?php if (isset($hotelStructuredData)): ?>
    <script type="application/ld+json">
<?= $hotelStructuredData ?>
    </script>
<?php endif; ?>
</head>
<body>
<?php require_once "../preturi.php" ?>
<!-- Menu area Starts -->
<!-- Adress Bar -->
<div class="custom--announcement-bar">
    <div class="container">
        <div class="d-inline-flex flex-wrap flex-center text-center">
            <span class="custom--text-top-bar">
                <i class="las la-phone-volume"></i>
                    <span class="text-white">Telefon:</span><a href="tel:+40740116699"> +40 740 116 699</a></span>
            <span class="custom--text-top-bar">
                <i class="las la-map-marked-alt"></i>
                    <span class="text-white">Adresa: </span><a href="https://maps.app.goo.gl/RKEjh4K3zq7bDyhG9" target="_blank"> Strada Observatorului 82-86, Cluj-Napoca</a></span>
        </div>
    </div>
</div>
<!-- <div class="flex flex-center mt-4"><div id="google_translate_element"></div></div> -->
<!-- Adress Bar END -->
<nav class="navbar navbar-area navbar-border navbar-padding navbar-expand-lg">
  <div class="container custom-container-one nav-container">
      <div class="logo-wrapper">
          <a href="/ro/" class="logo">
              <img src="assets/img/logo.svg" alt="">
          </a>
      </div>
      
      <div class="responsive-mobile-menu d-lg-none">
          
            <!-- <a href="#" class="click-nav-right-icon">
                
            </a> -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#hotel_booking_menu">
              <span class="navbar-toggler-icon"></span>
          </button>
      </div>
      <div class="collapse navbar-collapse" id="hotel_booking_menu">
          <ul class="navbar-nav">
              <li><a href="reservation.php" class='custom--reservation_menu_button'> Rezervati Acum </a></li>
              <li><a href="about.php"> Despre noi </a></li>
              <li><a href="listing.php"> Camere </a></li>
              <li><a class="text-normal" href="contact.php"> Contacteaza-ne </a></li>
              <li><a href="eat-and-drink.php"> Restaurant </a></li>
              <li class="menu-item-has-children current-menu-item">
                <a href="#">Apartamente</a>
                <ul class="sub-menu">
                    <li><a href="apartament_zorilor_view.php" class="notranslate">Apartament Zorilor View</a></li>
                    <li><a href="apartament_zorilor_cactus.php" class="notranslate">Apartament Zorilor Cactus</a></li>
                </ul>
            </li>
          </ul>
          <div class="flex flex-center m-4"><div id="google_translate_element"></div></div>
      </div>
      <div class="navbar-right-content show-nav-content">
        
        <!-- <div class="dropdown border rounded">
            <button class="btn btn-lg dropdown-toggle text-black" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="flag-icon me-1" src="assets/flags/ro.svg" alt="">
                <span>Română</span>
            </button>
            <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton1">
                <li>
                    <a class="dropdown-item" href="../z_en/index.html"><img class="flag-icon me-1" src="assets/flags/gb.svg" alt=""> <span cls>Engleză</span> </a>
                </li>
            </ul>
        </div> -->
        <div class="single-right-content">
            <div class="navbar-right-flex">
                <div class="btn-wrapper">
                </div>
            </div>
        </div>
    </div>
  </div>
</nav>
<!-- Menu area end --> 