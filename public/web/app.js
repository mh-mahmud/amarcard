var GPTHEME = GPTHEME || {};

(function($) {

  /*!----------------------------------------------
  	# This beautiful code written with heart
  	# by Mominul Islam <me@mominul.me>
  	# In Dhaka, BD at the Gp Theme workstation.
  	---------------------------------------------*/

  // USE STRICT
  "use strict";

  GPTHEME.initialize = {

    init: function() {
      // GPTHEME.initialize.general();
      // GPTHEME.initialize.mobileMenu();
      // GPTHEME.initialize.sectionBackground();
      // GPTHEME.initialize.sectionSwitch();
      // GPTHEME.initialize.countUp();
      //GPTHEME.initialize.countDown();
      GPTHEME.initialize.imageUpload();
    },

    /*========================================================*/
    /*=           Collection of snippet and tweaks           =*/
    /*========================================================*/

    general: function() {

      lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true
      });

      /*  Active Menu */
      $('.site-main-menu li > a').each(function() {
        if ($(this).attr('href') == location.href.split("/").slice(-1)) {
          $(this).addClass('current_page');
        }
      });


      // If a link has a dropdown, add sub menu toggle.
      $('nav ul li a:not(:only-child)').click(function(e) {
        $(this).siblings('.nav-dropdown').toggle();

        // Close one dropdown when selecting another
        $('.nav-dropdown').not($(this).siblings()).hide();
        e.stopPropagation();
      });

      // Clicking away from dropdown will remove the dropdown class
      $('html').click(function() {
        $('.nav-dropdown').hide();
      });

      // Toggle open and close nav styles on click
      $('#nav-toggle').click(function() {
        $('nav ul').slideToggle();
      });

      // Hamburger to X toggle
      $('#nav-toggle').on('click', function() {
        this.classList.toggle('active');
      });


      $('.swiper-container').each(function() {
        new SwiperRunner($(this));
      });

      /* Thumb Slider */
      var obj = new SwiperRunner('.gallery-top');
      // The setNav method will make link to main carousel.
      obj.setNav('.gallery-thumbs');


      /* Wow Js Init */

      var wow = new WOW({
        boxClass: 'wow',
        animateClass: 'animated',
        offset: 0,
        mobile: false,
        live: true,
        scrollContainer: null,
      });
      wow.init();


      /* Bootstrap Accordion  */
      $('.faq .card').each(function() {
        var $this = $(this);
        $this.on('click', function(e) {
          var has = $this.hasClass('active');
          $('.faq .card').removeClass('active');
          if (has) {
            $this.removeClass('active');
          } else {
            $this.addClass('active');
          }
        });
      });

    },

    /*==================================*/
    /*=           Mobile Menu          =*/
    /*==================================*/

    mobileMenu: function() {

      var $items = $('.menu-item-has-children');

      $items.each(function() {
        var $this = $(this),
          $anchor = $('> a', $this);

        $anchor.on('click', function(e) {
          var $this = $(this),
            style = $this.next().attr('style');
          e.preventDefault();
          $this.parent().parent().find('.menu-item-has-children, .menu-item-has-children.mega-menu').removeClass('sub-menu-open');
          $this.parent().parent().find('.menu-item-has-children > .sub-menu, .menu-item-has-children.mega-menu > .sub-menu').slideUp();
          if (!style || style === 'display: none;') {
            $this.closest('.menu-item-has-children').toggleClass('sub-menu-open');
            $this.next().slideToggle();
          }

        });
      });

      var Accordion = function(el, multiple) {
        this.el = el || {};

        this.multiple = multiple || false;

        var dropdownlink = this.el.find('.dropdownlink');
        dropdownlink.on('click', {
            el: this.el,
            multiple: this.multiple
          },
          this.dropdown);
      };

      Accordion.prototype.dropdown = function(e) {
        e.preventDefault();
        var $el = e.data.el,
          $this = $(this),

          $next = $this.next();

        $next.slideToggle();
        $this.parent().toggleClass('open');

        if (!e.data.multiple) {
          //show only one menu at the same time
          $el.find('.submenuItems').not($next).slideUp().parent().removeClass('open');
        }
      }

      var accordion = new Accordion($('.accordion-menu'), false);

      $('.toggle-inner').on('click', function(e) {
        e.preventDefault();
        var mask = '<div class="mask-overlay">';

        $('body').toggleClass('active');
        $(mask).hide().appendTo('body').fadeIn('fast');
        $('.mask-overlay, .close-menu').on('click', function() {
          $('body').removeClass('active');
          $('.mask-overlay').remove();
        });
      });

      // Sticky Menu
      if ($('.site-header').length && $('.site-header').hasClass('gp-header-sticky')) {
        var header_position = $('.site-header').offset(),
          lastScroll = 50;
        var window_height = $(window).height();
        $(window).on('scroll load', function(event) {
          var st = $(this).scrollTop();
          if (st > header_position.top) {
            if ($(".gp-header-table").length)
              $('header .gp-header-table').addClass("gp-header-fixed");
            else
              $('.site-header').addClass("gp-header-fixed");
          } else {
            if ($(".gp-header-table").length)
              $('header .gp-header-table').removeClass("gp-header-fixed");
            else
              $('.site-header').removeClass("gp-header-fixed");
          }

          if (st > lastScroll && st > header_position.top) {
            if ($(".gp-header-table").length)
              $('header .gp-header-table').addClass("gp-hidden-menu");
            else
              $('.site-header').addClass("gp-hidden-menu");
          } else if (st <= lastScroll) {
            if ($(".gp-header-table").length)
              $('header .gp-header-table').removeClass("gp-hidden-menu");
            else
              $('.site-header').removeClass("gp-hidden-menu");
          }

          lastScroll = st;

          if (st == 0) {
            if ($(".gp-header-table").length)
              $('header .gp-header-table').removeClass("gp-header-fixed");
            else
              $('.site-header').removeClass("gp-header-fixed");
          }
        });
      }
    },

    /*==========================================*/
    /*=           Section Background           =*/
    /*==========================================*/

    sectionBackground: function() {

      // Section Background Image
      $('[data-bg-image]').each(function() {
        var img = $(this).data('bg-image');
        $(this).css({
          backgroundImage: 'url(' + img + ')',
        });
      });

      //Parallax Background
      $('[data-parallax="image"]').each(function() {

        var actualHeight = $(this).position().top;
        var speed = $(this).data('parallax-speed');
        var reSize = actualHeight - $(window).scrollTop();
        var makeParallax = -(reSize / 2);
        var posValue = makeParallax + "px";

        $(this).css({
          backgroundPosition: '50% ' + posValue,
        });
      });
    },

    /*=========================================*/
    /*=           Section Background          =*/
    /*=========================================*/

    sectionSwitch: function() {
      $('[data-type="section-switch"], #menu-home li a, #banner-particales a, #banner-creative a, #banner-ripple a').on('click', function() {
        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
          var target = $(this.hash);
          if (target.length > 0) {

            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
            $('html,body').animate({
              scrollTop: target.offset().top
            }, 1000);
            return false;
          }
        }
      });
    },

    /*==============================*/
    /*=           Countup          =*/
    /*==============================*/
    countUp: function() {
      var options = {
        useEasing: true,
        useGrouping: true,
        separator: ',',
        decimal: '.',
        prefix: '',
        suffix: ''
      };

      var counteEl = $('[data-counter]');

      if (counteEl) {
        counteEl.each(function() {
          var val = $(this).data('counter');

          var countup = new CountUp(this, 0, val, 0, 2.5, options);
          $(this).appear(function() {
            countup.start();
          }, {
            accX: 0,
            accY: 0
          })
        });
      }
    },

    /*=================================*/
    /*=           Count Down          =*/
    /*=================================*/

    countDown: function() {
      $('.countdown').each(function(index, value) {
        var count_year = $(this).attr("data-count-year");
        var count_month = $(this).attr("data-count-month");
        var count_day = $(this).attr("data-count-day");
        var count_date = count_year + '/' + count_month + '/' + count_day;
        $(this).countdown(count_date, function(event) {
          $(this).html(
            event.strftime('<span class="CountdownContent">%D<span class="CountdownLabel"></span></span><span class="CountdownSeparator"></span><span class="CountdownContent">%H <span class="CountdownLabel"></span></span><span class="CountdownSeparator"></span><span class="CountdownContent">%M <span class="CountdownLabel"></span></span><span class="CountdownSeparator"></span><span class="CountdownContent">%S <span class="CountdownLabel"></span></span>')
          );
        });
      });
    },


    /*=================================*/
    /*=           Google Map          =*/
    /*=================================*/
    imageUpload: function() {
      function initImageUpload(box) {
        let uploadField = box.querySelector('.image-upload');

        uploadField.addEventListener('change', getFile);

        function getFile(e) {
          let file = e.currentTarget.files[0];
          checkType(file);
        }

        function previewImage(file) {
          let thumb = box.querySelector('.js--image-preview'),
            reader = new FileReader();

          reader.onload = function() {
            thumb.style.backgroundImage = 'url(' + reader.result + ')';
          }
          reader.readAsDataURL(file);
          thumb.className += ' js--no-default';
        }

        function checkType(file) {
          let imageType = /image.*/;
          if (!file.type.match(imageType)) {
            throw 'Datei ist kein Bild';
          } else if (!file) {
            throw 'Kein Bild gewählt';
          } else {
            previewImage(file);
          }
        }

      }

      // initialize box-scope
      var boxes = document.querySelectorAll('.box');

      for (let i = 0; i < boxes.length; i++) {
        let box = boxes[i];
        initDropEffect(box);
        initImageUpload(box);
      }



      /// drop-effect
      function initDropEffect(box) {
        let area, drop, areaWidth, areaHeight, maxDistance, dropWidth, dropHeight, x, y;

        // get clickable area for drop effect
        area = box.querySelector('.js--image-preview');
        area.addEventListener('click', fireRipple);

        function fireRipple(e) {
          area = e.currentTarget
          // create drop
          if (!drop) {
            drop = document.createElement('span');
            drop.className = 'drop';
            this.appendChild(drop);
          }
          // reset animate class
          drop.className = 'drop';

          // calculate dimensions of area (longest side)
          areaWidth = getComputedStyle(this, null).getPropertyValue("width");
          areaHeight = getComputedStyle(this, null).getPropertyValue("height");
          maxDistance = Math.max(parseInt(areaWidth, 10), parseInt(areaHeight, 10));

          // set drop dimensions to fill area
          drop.style.width = maxDistance + 'px';
          drop.style.height = maxDistance + 'px';

          // calculate dimensions of drop
          dropWidth = getComputedStyle(this, null).getPropertyValue("width");
          dropHeight = getComputedStyle(this, null).getPropertyValue("height");

          // calculate relative coordinates of click
          // logic: click coordinates relative to page - parent's position relative to page - half of self height/width to make it controllable from the center
          x = e.pageX - this.offsetLeft - (parseInt(dropWidth, 10) / 2);
          y = e.pageY - this.offsetTop - (parseInt(dropHeight, 10) / 2) - 30;

          // position drop and animate
          drop.style.top = y + 'px';
          drop.style.left = x + 'px';
          drop.className += ' animate';
          e.stopPropagation();

        }
      }

    }

  };

  GPTHEME.documentOnReady = {
    init: function() {
      GPTHEME.initialize.init();

    },
  };

  GPTHEME.documentOnLoad = {
    init: function() {
      $(".page-loader").fadeOut("slow");
    },
  };

  GPTHEME.documentOnResize = {
    init: function() {

    },
  };

  GPTHEME.documentOnScroll = {
    init: function() {
      GPTHEME.initialize.sectionBackground();

      if ($(window).scrollTop() > 300) {
        $('.return-to-top').addClass('back-top');
      } else {
        $('.return-to-top').removeClass('back-top');
      }

      /* Header Sticky */
      /* Sticky Menu */
      if ($(this).scrollTop() > 150) {
        $('#header').addClass("fixed")
      } else {
        $('#header').removeClass("fixed")
      }

      /* Mobile Nav */
      if ($(window).scrollTop() > 54) {
        $('#mobile-nav-wrap,.mobile-menu-inner').addClass('mnav-fixed');
      } else {
        $('#mobile-nav-wrap, mobile-menu-inner').removeClass('mnav-fixed');
      }
    },
  };

  // Initialize Functions
  $(document).ready(GPTHEME.documentOnReady.init);
  $(window).on('load', GPTHEME.documentOnLoad.init);
  $(window).on('resize', GPTHEME.documentOnResize.init);
  $(window).on('scroll', GPTHEME.documentOnScroll.init);

})(jQuery);