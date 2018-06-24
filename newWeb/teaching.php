<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title></title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="apple-touch-icon" href="apple-touch-icon.png">
  <!-- Place favicon.ico in the root directory -->

  <link rel="stylesheet" href="css/normalize.css">
  <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="css/styles.processed.css">
  <link rel="stylesheet" href="css/hamburger.processed.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body id="top">
  <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
  <a href="#top" class="top-button">
    <i class="fas fa-arrow-up"></i>
  </a>

  <nav>
    <ul class="nav">
      <div class="hamburger-menu-wrapper">
        <div class="hamburger-menu open">
          <span></span>
          <span></span>
          <span></span>
        </div>
        <div class="hamburger-menu close">
          <span></span>
          <span></span>
        </div>
      </div>

      <div class="nav-container">
        <div class="profile">
          <!--         <img class="profile__img" src="https://harrell-remodeling.com/wp-content/uploads/2017/09/Person-placeholder-450x450.jpg" alt=""> -->
          <img class="profile__img" src="https://cs.txstate.edu/media/accounts/photos/634d18b7-d054-4eef-a8c1-0a1e67db4a2e.jpg" alt="Professor Apan Qasem">
          <h1 class="title">Apan Qasem</h1>
          <h2 class="sub-title sub-title--profile">Associate Professor @TexasState Department of Computer Science</h2>
        </div>
        <nav-links-component></nav-links-component>
        <img class="university-logo" src="http://www.umarketing.txstate.edu/.resources/cachef739ab99c8be40715549c6bdef65f640/gato-template-txstate2015/images/txst_logo.svg" alt="Texas State logo">

      </div>

    </ul>

  </nav>
  <div class="grid">

    <div class="main-wrap">
      <section>
        <teaching-component></teaching-component>
      </section>

      <aside>
        <div class="side-block-wrapper">
          <div class="side-block">
            <h1 class="title title--side-block">OPEN POSITIONS</h1>
            <div class="side-block__content">
              Looking for graduate and undergradaute research students. Need background in C and architecture. Contact apan if interested
            </div>
          </div>
          <div class="side-block">
            <h1 class="title title--side-block">TEACHING SCHEDULE</h1>
            <div class="side-block__content">
              <list-component componentSrc = "teachingScheduleComponent.md"></list-component>
            </div>
          </div>
          <div class="side-block">
            <h1 class="title title--side-block">CONTACT</h1>
            <div class="side-block__content">
              <p>Apan Qasem Department of Computer Science Texas State University 601 University Dr San Marcos, TX 78666 Office: Comal 307A Phone: (512) 245-0347 Fax: (512) 245-8750 E-mail: apan@txstate·edu</p>
            </div>
          </div>
        </div>

      </aside>
    </div>

    <footer>
      <footer-meta>
        <a href="http://www.cs.txstate.edu/~aq10">Apan Qasem</a> · <a href="http://creativecommons.org/licenses/by-nc/4.0/">Creative Commons
        Non-Commercial</a> ·
        <a href="http://www.txstate.edu/lib/doc/disclaimer.html">Official Texas State University Disclaimer</a>
        <br>
        <a href="http://validator.w3.org/check?uri=referer">XHTML 1.1</a> · <a href="http://jigsaw.w3.org/css-validator/check/referer">CSS</a> · This page created on a Mac with <a href="http://homepage.mac.com/zenitani/emacs-e.html">Emacs</a>
        <h3>copyright © 2007-2018</h3>
      </footer-meta>
      <div class="footer-banner">
        <img src="https://cs.txstate.edu/static/images/Texas_State_Secondary_H_Gold.png" alt="">
      </div>
    </footer>
  </div>

  <script src="https://code.jquery.com/jquery-1.12.0.min.js"></script>
  <script defer src="https://use.fontawesome.com/releases/v5.0.8/js/solid.js" integrity="sha384-+Ga2s7YBbhOD6nie0DzrZpJes+b2K1xkpKxTFFcx59QmVPaSA8c7pycsNaFwUK6l" crossorigin="anonymous"></script>
  <script defer src="https://use.fontawesome.com/releases/v5.0.8/js/fontawesome.js" integrity="sha384-7ox8Q2yzO/uWircfojVuCQOZl+ZZBg2D2J5nkpLqzH1HY0C1dHlTKIbpRz/LG23c" crossorigin="anonymous"></script>
  <script>
    window.jQuery || document.write('<script src="js/vendor/jquery-1.12.0.min.js"><\/script>')
  </script>
  <script src = "https://cdnjs.cloudflare.com/ajax/libs/showdown/1.8.6/showdown.js"></script>
  <script src="js/plugins.js"></script>
  <script src="js/main.js"></script>
  <script type = module src = "js/aboutComponent.js"></script>
  <script type = "module" src="js/homeComponent.js"></script>
  <script type = module src ="js/listComponent.js"></script>
  <script type = module src = "js/researchComponent.js"></script>
  <script type = "module" src="js/routerComponent.js"></script>
  <script type = module src = "js/teachingComponent.js"></script>
  <script type = module src = "js/publicationsComponent.js"></script>
  <script type = module src = 'js/navLinksComponent.js'></script>





  <script src="js/hamburger.js"></script>
  <script src="js/smoothScroll.js"></script>



  <!-- Google Analytics: change UA-XXXXX-X to be your site's ID. -->
  <script>
    (function(b, o, i, l, e, r) {
      b.GoogleAnalyticsObject = l;
      b[l] || (b[l] =
        function() {
          (b[l].q = b[l].q || []).push(arguments)
        });
      b[l].l = +new Date;
      e = o.createElement(i);
      r = o.getElementsByTagName(i)[0];
      e.src = 'https://www.google-analytics.com/analytics.js';
      r.parentNode.insertBefore(e, r)
    }(window, document, 'script', 'ga'));
    ga('create', 'UA-XXXXX-X', 'auto');
    ga('send', 'pageview');
  </script>
</body>

</html>
