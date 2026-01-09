<!DOCTYPE html>
<html lang="$getBrowserLang" id="$CurrentPageType">
    <head>
        <% base_tag %>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><% if $MetaTitle %>$MetaTitle<% else %>$Title<% end_if %> | $SiteConfig.Title</title>

        <% if $MetaDescription %>
            <meta name="description" content="$MetaDescription">
        <% end_if %>

        <% if $MetaKeywords %>
            <meta name="keywords" content="$MetaKeywords">
        <% end_if %>

        <% if $MetaRobots %>
            <meta name="robots" content="$MetaRobots">
        <% end_if %>

        <% if $CanonicalURL %>
            <link rel="canonical" href="$CanonicalURL">
        <% else %>
            <link rel="canonical" href="$AbsoluteLink">
        <% end_if %>

        <% if $OpenGraphTitle %>
            <!--<meta property="og:title" content="$OpenGraphTitle">-->
        <% end_if %>
        <% if $OpenGraphDescription %>
            <!--<meta property="og:description" content="$OpenGraphDescription">-->
        <% end_if %>
        <% if $OpenGraphImage %>
            <!--<meta property="og:image" content="$OpenGraphImage.Link">-->
        <% end_if %>

        <% if $TwitterCardType %>
            <!--<meta name="twitter:card" content="$TwitterCardType">-->
        <% end_if %>
        $Requirements

        <link rel="apple-touch-icon" sizes="57x57" href="$themedResourceURL('favicon/apple-icon-57x57.png')">
        <link rel="apple-touch-icon" sizes="60x60" href="$themedResourceURL('favicon/apple-icon-60x60.png')">
        <link rel="apple-touch-icon" sizes="72x72" href="$themedResourceURL('favicon/apple-icon-72x72.png')">
        <link rel="apple-touch-icon" sizes="76x76" href="$themedResourceURL('favicon/apple-icon-76x76.png')">
        <link rel="apple-touch-icon" sizes="114x114" href="$themedResourceURL('favicon/apple-icon-114x114.png')">
        <link rel="apple-touch-icon" sizes="120x120" href="$themedResourceURL('favicon/apple-icon-120x120.png')">
        <link rel="apple-touch-icon" sizes="144x144" href="$themedResourceURL('favicon/apple-icon-144x144.png')">
        <link rel="apple-touch-icon" sizes="152x152" href="$themedResourceURL('favicon/apple-icon-152x152.png')">
        <link rel="apple-touch-icon" sizes="180x180" href="$themedResourceURL('favicon/apple-icon-180x180.png')">
        <link rel="icon" type="image/png" sizes="192x192" href="$themedResourceURL('favicon/android-icon-192x192.png')">
        <link rel="icon" type="image/png" sizes="32x32" href="$themedResourceURL('favicon/favicon-32x32.png')">
        <link rel="icon" type="image/png" sizes="96x96" href="$themedResourceURL('favicon/favicon-96x96.png')">
        <link rel="icon" type="image/png" sizes="16x16" href="$themedResourceURL('favicon/favicon-16x16.png')">
        <link rel="manifest" href="$themedResourceURL('favicon/manifest.json')">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="$themedResourceURL('favicon/ms-icon-144x144.png')">
        <meta name="theme-color" content="#ffffff">

        <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "<% if $SchemaTyp %>$SchemaTyp<% else_if $Parent.SchemaTyp %>$Parent.SchemaTyp<% else %>WebPage<% end_if %>",
              "name": "$Title",
              "description": "$MetaDescription",
              "url": "<% if $CanonicalURL %>$CanonicalURL <% else %>$AbsoluteLink<% end_if %>"
              <% if $SchemaTyp == "Service" || $Parent.SchemaTyp == "Service" %>
                  ,"provider": {
                    "@type": "Organization",
                    "name": "$SiteConfig.Title",
                    "logo": "<% if $SiteConfig.LogoImage %>$SiteConfig.LogoImage.Link<% end_if %>"
                  }
              <% end_if %>
            }
        </script>
    </head>
    <body>
        <div id="canvas-container">
            <% include Header %>
            <% if $className != "App\ContactPage" %>
                <% if $SubTitle || $Content %>
                    <div class="container welcome-wrapper">
                        <div class="row margin-bottom">
                            <div class="col-12 text-align-center break-words">
                                <% if $SubTitle %>
                                    <h2 class="welcome-title">$SubTitle</h2>
                                <% end_if %>
                                <% if $Content %>
                                    $Content
                                <% end_if %>
                            </div>
                        </div>
                    </div>
                <% end_if %>
            <% end_if %>
            $Layout

            <% if $ShowContactCTA %>
                <div class="row margin-bottom">
                    <div class="col-12">
                        <div id="cta" class="container">
                            <div class="row">
                                <div class="col-6 break-words">
                                    <p class="cta-title">$SiteConfig.CtaWelcomeText</p>
                                </div>
                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-5">
                                            <p class="text-align-center">
                                                <img src="$SiteConfig.CtaImage.FocusFill(500,500).Link" alt="$SiteConfig.CtaImageSeoTitle" />
                                            </p>
                                        </div>
                                        <div class="col-7">
                                            <p class="no-margin">Ihr Ansprechpartner:</p>
                                            <p class="cta-title">$SiteConfig.CtaContactFullName</p>
                                            <p>
                                                <a class="cta-title" href="tel:+$getPhoneNumberTel($SiteConfig.CtaContactPhone)">
                                                    <i class="fa-solid fa-phone"></i>
                                                    <span>$SiteConfig.CtaContactPhone</span>
                                                </a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <% end_if %>
            <% if $ShowSlider %>
                <% if $SiteConfig.Partners %>
                    <div class=" margin-bottom">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 no-padding">
                                    <div class="carousel" id="parents">
                                        <% loop $SiteConfig.Partners %>
                                            <div class="slider">
                                                <div class="image-container">
                                                    <img src="$Image.ScaleWidth(125).Link" alt="$ImageSeoTitle" />
                                                </div>
                                            </div>
                                        <% end_loop %>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <% end_if %>
            <% end_if %>
            <% include Cookie %>
            <% include Footer %>
        </div>

    </body>
    <% if $ShowSlider %>
        <% if $SiteConfig.Partners %>
                <script type="text/javascript">
                    $(document).ready(function(){
                        $('#parents').slick({
                            dots: true,
                            autoplay: true,
                            autoplaySpeed: 2000,
                            arrows: false,
                            slidesToShow: 4,
                            slidesToScroll: 1,
                            responsive: [
                                {
                                    breakpoint: 1024,
                                    settings: {
                                        slidesToShow: 3,
                                        slidesToScroll: 3,
                                        infinite: true,
                                        dots: true
                                    }
                                },
                                {
                                    breakpoint: 600,
                                    settings: {
                                        slidesToShow: 2,
                                        slidesToScroll: 2
                                    }
                                },
                                {
                                    breakpoint: 480,
                                    settings: {
                                        slidesToShow: 1,
                                        slidesToScroll: 1
                                    }
                                }
                            ]
                        });
                    });
                </script>
        <% end_if %>
    <% end_if %>

    <!--
    <script>
        if (document.cookie.includes('cookie_consent=accepted')) {
            (function(w,d,s,l,i){
                w[l]=w[l]||[];
                w[l].push({'gtm.start': new Date().getTime(),event:'gtm.js'});
                var f=d.getElementsByTagName(s)[0],
                    j=d.createElement(s),
                    dl=l!='dataLayer'?'&l='+l:'';
                j.async=true;
                j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
                f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-XXXX');
        }
    </script>
    -->

    <script type="module">
        import PhotoSwipeLightbox from '/mycustomresourcesdir/themes/glasaktiv/js/photoswipe-lightbox.esm.js';
        import PhotoSwipe from '/mycustomresourcesdir/themes/glasaktiv/js/photoswipe.esm.js';
        import PhotoSwipeDynamicCaption from '/mycustomresourcesdir/themes/glasaktiv/js/photoswipe-dynamic-caption-plugin.esm.min.js';


        document.querySelectorAll('.gallery').forEach(gallery => {
            const lightbox = new PhotoSwipeLightbox({
                gallery: '#' + gallery.id,
                children: 'a',
                pswpModule: PhotoSwipe,
                padding: { top: 60, bottom: 60, left: 40, right: 40 }
            });

            // Caption Plugin
            new PhotoSwipeDynamicCaption(lightbox, {type: 'auto',})

            lightbox.init();
        });

        // Alle Galerien auf der Seite
        document.querySelectorAll('#gallery-$ID').forEach((gallery) => {
            const lightbox = new PhotoSwipeLightbox({
                gallery: gallery,   // die Galerie selbst als Container
                children: 'a',      // nur <a> innerhalb dieser Galerie
                pswpModule: PhotoSwipe,
                padding: { top: 60, bottom: 60, left: 40, right: 40 }
            });

            new PhotoSwipeDynamicCaption(lightbox, { type: 'auto' });
            lightbox.init();
        });
    </script>
 </html>
