<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
$siteName = getSetting($pdo, 'site_name');
$siteTagline = getSetting($pdo, 'site_tagline');
$sitePhone = getSetting($pdo, 'site_phone');
$siteAddress = getSetting($pdo, 'site_address');
$siteLogo = getSetting($pdo, 'site_logo');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-K8DC5646');</script>
    <!-- End Google Tag Manager -->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17767531829"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'AW-17767531829');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Primary Meta Tags -->
    <title><?= htmlspecialchars($pageTitle ?? ($siteName ?? 'Adonia Beauty Salon') . ' – ' . ($siteTagline ?? 'Premium women\'s parlour')) ?></title>
    <meta name="title" content="<?= htmlspecialchars($pageTitle ?? ($siteName ?? 'Adonia Beauty Salon') . ' – ' . ($siteTagline ?? 'Premium women\'s parlour')) ?>">
    <meta name="description" content="<?= htmlspecialchars($pageDesc ?? 'Adonia Beauty Salon – Premium women\'s parlour in Bashundhara R/A, Dhaka. Hair, Skin, Nails, Makeup & Spa services.') ?>">
    <meta name="keywords" content="best parlour in dhaka, best hair color parlour in dhaka best beauty salon, women's parlour, Bashundhara R/A, Dhaka, hair care, skin care, nails, bridal makeup, spa services, luxury salon, Adonia Beauty Salon">
    <meta name="author" content="Adonia Beauty Salon">

    <!-- Canonical URL -->
    <link rel="canonical" href="<?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . explode('?', $_SERVER['REQUEST_URI'])[0]) ?>">

    <!-- Schema.org Structured Data for Local Business -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BeautySalon",
      "name": "<?= htmlspecialchars($siteName ?? 'Adonia Beauty Salon') ?>",
      "image": "<?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/" . ($siteLogo ?: 'assets/images/logo/logo_1772197185.png')) ?>",
      "@id": "<?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/") ?>",
      "url": "<?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/") ?>",
      "telephone": "<?= htmlspecialchars($sitePhone ?? '') ?>",
      "priceRange": "$$",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?= htmlspecialchars($siteAddress ?? 'Bashundhara R/A') ?>",
        "addressLocality": "Dhaka",
        "addressCountry": "BD"
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday"
        ],
        "opens": "10:00",
        "closes": "22:00"
      }
    }
    </script>

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? ($siteName ?? 'Adonia Beauty Salon') . ' – ' . ($siteTagline ?? 'Premium women\'s parlour')) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDesc ?? 'Adonia Beauty Salon – Premium women\'s parlour in Bashundhara R/A, Dhaka. Hair, Skin, Nails, Makeup & Spa services.') ?>">
    <meta property="og:image" content="<?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/assets/images/adonia_favicon.png") ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>">
    <meta property="twitter:title" content="<?= htmlspecialchars($pageTitle ?? ($siteName ?? 'Adonia Beauty Salon') . ' – ' . ($siteTagline ?? 'Premium women\'s parlour')) ?>">
    <meta property="twitter:description" content="<?= htmlspecialchars($pageDesc ?? 'Adonia Beauty Salon – Premium women\'s parlour in Bashundhara R/A, Dhaka. Hair, Skin, Nails, Makeup & Spa services.') ?>">
    <meta property="twitter:image" content="<?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/assets/images/adonia_favicon.png") ?>">

    <!-- Favicon -->
    <?php $dynFavicon = getSetting($pdo, 'site_icon') ?: 'assets/images/adonia_favicon.png'; ?>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($dynFavicon) ?>">
    <link rel="apple-touch-icon" href="<?= htmlspecialchars($dynFavicon) ?>">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    pink: {
                        50:  '#fdf2f8',
                        100: '#fce7f3',
                        200: '#fbcfe8',
                        300: '#f9a8d4',
                        400: '#f472b6',
                        500: '#ec4899',
                        600: '#db2777',
                        700: '#be185d',
                        800: '#9d174d',
                        900: '#831843',
                    },
                    rose: {
                        primary: '#E91E8C',
                    }
                },
                fontFamily: {
                    playfair: ['"Playfair Display"', 'serif'],
                    poppins: ['Poppins', 'sans-serif'],
                },
                backdropBlur: {
                    xs: '2px',
                }
            }
        }
    }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Swiper.js -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/custom.css">

    <!-- Meta Pixel Code -->
    <?php
    $metaPixelId = getenv('META_PIXEL_ID') ?: '1365954288003879';
    ?>
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '<?= htmlspecialchars($metaPixelId) ?>');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=<?= htmlspecialchars($metaPixelId) ?>&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->

</head>

<body class="font-poppins bg-pink-50 text-gray-800 overflow-x-hidden">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K8DC5646"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
