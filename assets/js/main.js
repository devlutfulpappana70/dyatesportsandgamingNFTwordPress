/**
 * Theme Main Scripts
 * @since 1.0.0
 */
;(function ($) {
    "use strict";

    jQuery(document).ready(function ($) {


        // Default Navigation Bar
        $(".navbar-toggler").on("click", function () {
            $(".navbar-nav").toggleClass("show", 1000);
        });
        $("#nav-icon3").on("click", function () {
            $(this).toggleClass('open', 1000);
        });

        // navbar-click
        $(".menu-item-has-children a").on("click", function () {
            var element = $(this).parent("li");
            if (element.hasClass("show")) {
                element.removeClass("show");
                element.children("ul").slideUp(500);
            }
            else {
                element.siblings("li").removeClass('show');
                element.addClass("show");
                element.siblings("li").find("ul").slideUp(500);
                element.children('ul').slideDown(500);
            }
        });

        window.addEventListener('resize', function () {
            if (screen.width > 991) {
                $('.sub-menu').show();
            }else{
                $('.sub-menu').hide();
            }
        }, true);
        //sidebar Menu
        $(document).on('click', '.header-toggle-area', function () {
            $('.page-wrapper').toggleClass('show');
        });

        //Cross Menu
        $('.nav-menu-close').on('click', function () {
            $('.page-wrapper').removeClass('show');
        });

        //menu-cart-popup
        $('.toggle-btn').on('click', function(e) {
            e.preventDefault();
            $('.navbar-collapse').toggleClass("collapse");
        });

        /*----------------------
           Search Popup
       -----------------------*/
        var bodyOvrelay = $('#body-overlay');
        var searchPopup = $('#search-popup');
        var searchPopup = $('#td-search-popup');

        bodyOvrelay.on('click', function (e) {
            e.preventDefault();
            bodyOvrelay.removeClass('active');
            searchPopup.removeClass('active');
        });
        $(document).on('click','#body-overlay',function(e){
            e.preventDefault();
            bodyOvrelay.removeClass('active');
            searchPopup.removeClass('active');
            sidebarMenu.removeClass('active');
        });
        $(document).on('click', '#search', function (e) {
            e.preventDefault();
            searchPopup.addClass('active');
            bodyOvrelay.addClass('active');
        });

        var bodyOvrelay = $('#body-overlay');
        var sidebarMenu = $('#sidebar-menu');

        // sidebar menu 
        $(document).on('click', '.sidebar-menu-close', function (e) {
            e.preventDefault();
            bodyOvrelay.removeClass('active');
            sidebarMenu.removeClass('active');
        });
        $(document).on('click', '#navigation-button', function (e) {
            e.preventDefault();
            sidebarMenu.addClass('active');
            bodyOvrelay.addClass('active');
        });

        //search popup
        $(document).on('click','.search-bar-btn',function(e){
            e.preventDefault();
            searchPopup.addClass('active');
            bodyOvrelay.addClass('active');
        });


        if($('.top-seller-slider').length > 0) {
            const topSellerSlider = new Swiper(".top-seller-slider", {
                spaceBetween: 30,
                speed: 2000,
                loop: true,
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
                breakpoints: {
                    1499: {
                        slidesPerView: 3,
                    },
                    1399: {
                        slidesPerView: 3,
                    },
                    1199: {
                        slidesPerView: 3,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 2,
                    },
                    575: {
                        slidesPerView: 1,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        // >> top-auction-slider <<//
        if($('.top-auction-slider').length > 0) {
            const topAuctionSlider = new Swiper(".top-auction-slider", {
                spaceBetween: 30,
                speed: 2000,
                loop: true,
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
                breakpoints: {
                    1499: {
                        slidesPerView: 4,
                    },
                    1399: {
                        slidesPerView: 4,
                    },
                    1199: {
                        slidesPerView: 3,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 2,
                    },
                    575: {
                        slidesPerView: 1,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }
        // >> block-chain-gallery-slider <<//
        if($('.block-chain-gallery-slider').length > 0) {
            const topAuctionSlider = new Swiper(".block-chain-gallery-slider", {
                spaceBetween: 30,
                speed: 2000,
                loop: true,
                centeredSlides: true,
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
                breakpoints: {
                    1499: {
                        slidesPerView: 5,
                    },
                    1399: {
                        slidesPerView: 5,
                    },
                    1199: {
                        slidesPerView: 3,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 2,
                    },
                    575: {
                        slidesPerView: 1,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        // >> testimonial slider script <<//
        var mySwiper = new Swiper(".mySwiper", {
            loop: true,
            spaceBetween: 10,
            slidesPerView: 4,
            centeredSlides: true,
            autoplay: true,
            watchSlidesProgress: true,
            breakpoints: {
                1499: {
                    slidesPerView: 4,
                },
                1399: {
                    slidesPerView: 4,
                },
                1199: {
                    slidesPerView: 4,
                },
                991: {
                    slidesPerView: 3,
                },
                767: {
                    slidesPerView:3,
                },
                575: {
                    slidesPerView: 1,
                },
                0: {
                    slidesPerView: 1,
                },
            },
        });

    // <!-- Style 3 -->
    $('.testimonial-slider-2').slick({
        dots: false,
        autoplay: true,
        arrows:false,
        infinite: true,
        speed: 300, 
        slidesToShow: 2,
        slidesToScroll: 1,
        cssEase: 'linear', 
        prevArrow: "<div class='arrow-prev'><i class='fa fa-angle-left'></i></div>",
        nextArrow: "<div class='arrow-next'><i class='fa fa-angle-right'></i></div>",    
        responsive: [
        {
          breakpoint: 1199,
          settings: {
            slidesToShow: 2
          }
        },
        {
          breakpoint: 922,
          settings: {
            slidesToShow: 1
          }
        },
        {
          breakpoint: 768,
          settings: {
            slidesToShow: 1
          }
        },
        {
          breakpoint: 479,
          settings: {
            slidesToShow: 1
          }
        }
      ]
    }); 


        // <!-- upcoming match two -->
    $('.upcoming-match-slider-1').slick({
        dots: false,
        autoplay: false,
        arrows:false,
        infinite: true,
        speed: 300, 
        slidesToShow: 2,
        slidesToScroll: 1,
        cssEase: 'linear', 
        prevArrow: "<div class='arrow-prev'><i class='fa fa-angle-left'></i></div>",
        nextArrow: "<div class='arrow-next'><i class='fa fa-angle-right'></i></div>",    
        responsive: [
        {
          breakpoint: 1199,
          settings: {
            slidesToShow: 2
          }
        },
        {
          breakpoint: 922,
          settings: {
            slidesToShow: 1
          }
        },
        {
          breakpoint: 768,
          settings: {
            slidesToShow: 1
          }
        },
        {
          breakpoint: 479,
          settings: {
            slidesToShow: 1
          }
        }
      ]
    }); 
    

        var swiper2 = new Swiper(".mySwiper2", {
            loop: true,
            spaceBetween: 10,
            centeredSlides: true,
            autoplay: true,
            navigation: {
                nextEl: ".array1-next",
                prevEl: ".array1-prev",
            },
            thumbs: {
                swiper: mySwiper,
            },
        });

        // >> partner-slider-left <<//
        if($('.partner-slider-left').length > 0) {
            const topAuctionSlider = new Swiper(".partner-slider-left", {
                speed: 5000,
                spaceBetween: 18,
                loop: true,
                autoplay: {
                    delay: 1,
                },
                breakpoints: {
                    1499: {
                        slidesPerView: 7,
                    },
                    1399: {
                        slidesPerView: 5,
                    },
                    1199: {
                        slidesPerView: 4,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 3,
                    },
                    575: {
                        slidesPerView: 2,
                    },
                    0: {
                        slidesPerView: 1.5,
                    },
                },
            });
        }
        // >> partner-slider-right <<//
        if($('.partner-slider-right').length > 0) {
            const topAuctionSlider = new Swiper(".partner-slider-right", {
                spaceBetween: 18,
                speed: 6000,
                autoplay: {
                    disableOnInteraction: true,
                    reverseDirection: true,
                },
                loop: true,
                breakpoints: {
                    1499: {
                        slidesPerView: 7,
                    },
                    1399: {
                        slidesPerView: 5,
                    },
                    1199: {
                        slidesPerView: 4,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 3,
                    },
                    575: {
                        slidesPerView: 2,
                    },
                    0: {
                        slidesPerView: 1.5,
                    },
                },
            });
        }
        // >> advisors-slider <<//
        if($('.advisors-slider').length > 0) {
            const topAuctionSlider = new Swiper(".advisors-slider", {
                speed: 5000,
                spaceBetween: 18,
                loop: true,
                autoplay: {
                    delay: 1,
                },
                navigation: {
                    nextEl: ".array-prev-advisors",
                    prevEl: ".array-next-advisors",
                },
                breakpoints: {
                    1399: {
                        slidesPerView: 4,
                    },
                    1199: {
                        slidesPerView: 3,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 2,
                    },
                    575: {
                        slidesPerView: 1,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }



        // >> advisors-slider <<//
        if($('.instagram-slider').length > 0) {
            const topAuctionSlider = new Swiper(".instagram-slider", {
                speed: 5000,
                loop: true,
                breakpoints: {
                    1399: {
                        slidesPerView: 6,
                    },
                    1199: {
                        slidesPerView: 4,
                    },
                    991: {
                        slidesPerView: 3,
                    },
                    767: {
                        slidesPerView: 3,
                    },
                    575: {
                        slidesPerView: 1.5,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }
        /*----------------------------------
           Magnific popup activation
       ----------------------------------*/
        $('.video-play-btn').magnificPopup({
            type: 'video',
            removalDelay: 400,
            preloader: false,
        });

        /* -----------------------------------------
            fact counter
        ----------------------------------------- */
        if ($('.counter').length){
            $('.counter').counterUp({
                delay: 15,
                time: 2000
            });
        }

        /*===========================================
            =         Search Box Popup         =
        =============================================*/
        function popupSarchBox($searchBox, $searchOpen, $searchCls, $toggleCls) {
            $($searchOpen).on("click", function (e) {
                e.preventDefault();
                $($searchBox).addClass($toggleCls);
            });
            $($searchBox).on("click", function (e) {
                e.stopPropagation();
                $($searchBox).removeClass($toggleCls);
            });
            $($searchBox)
                .find("form")
                .on("click", function (e) {
                    e.stopPropagation();
                    $($searchBox).addClass($toggleCls);
                });
            $($searchCls).on("click", function (e) {
                e.preventDefault();
                e.stopPropagation();
                $($searchBox).removeClass($toggleCls);
            });
        }
        popupSarchBox(
            ".popup-search-box",
            ".searchBoxToggler",
            ".searchClose",
            "show"
        );

        /*===========================================
            =         Popup Sidemenu         =
        =============================================*/
        function popupSideMenu($sideMenu, $sideMunuOpen, $sideMenuCls, $toggleCls) {
            // Sidebar Popup
            $($sideMunuOpen).on('click', function (e) {
            e.preventDefault();
            $($sideMenu).addClass($toggleCls);
            });
            $($sideMenu).on('click', function (e) {
            e.stopPropagation();
            $($sideMenu).removeClass($toggleCls)
            });
            var sideMenuChild = $sideMenu + ' > div';
            $(sideMenuChild).on('click', function (e) {
            e.stopPropagation();
            $($sideMenu).addClass($toggleCls)
            });
            $($sideMenuCls).on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $($sideMenu).removeClass($toggleCls);
            });
        };
        popupSideMenu('.sidemenu-wrapper', '.sideMenuToggler', '.sideMenuCls', 'show');

        /* magnificPopup video view */
        $(".popup-video").magnificPopup({
            type: "iframe",
            mainClass: 'mfp-zoom-in', 
            removalDelay: 260,
        });

        /*===========================================
            =         Mobile Menu Active         =
        =============================================*/
        $.fn.mobilemenu = function (options) {
            var opt = $.extend(
                {
                    menuToggleBtn: ".menu-toggle",
                    bodyToggleClass: "body-visible",
                    subMenuClass: "submenu-class",
                    subMenuParent: "submenu-item-has-children",
                    subMenuParentToggle: "active-class",
                    meanExpandClass: "mean-expand-class",
                    appendElement: '<span class="mean-expand-class"></span>',
                    subMenuToggleClass: "menu-open",
                    toggleSpeed: 400,
                },
                options
            );

            return this.each(function () {
                var menu = $(this); // Select menu

                // Menu Show & Hide
                function menuToggle() {
                    menu.toggleClass(opt.bodyToggleClass);

                    // collapse submenu on menu hide or show
                    var subMenu = "." + opt.subMenuClass;
                    $(subMenu).each(function () {
                        if ($(this).hasClass(opt.subMenuToggleClass)) {
                            $(this).removeClass(opt.subMenuToggleClass);
                            $(this).css("display", "none");
                            $(this).parent().removeClass(opt.subMenuParentToggle);
                        }
                    });
                }

                // Class Set Up for every submenu
                menu.find("li").each(function () {
                    var submenu = $(this).find("ul");
                    submenu.addClass(opt.subMenuClass);
                    submenu.css("display", "none");
                    submenu.parent().addClass(opt.subMenuParent);
                    submenu.prev("a").append(opt.appendElement);
                    submenu.next("a").append(opt.appendElement);
                });

                // Toggle Submenu
                function toggleDropDown($element) {
                    if ($($element).next("ul").length > 0) {
                        $($element).parent().toggleClass(opt.subMenuParentToggle);
                        $($element).next("ul").slideToggle(opt.toggleSpeed);
                        $($element).next("ul").toggleClass(opt.subMenuToggleClass);
                    } else if ($($element).prev("ul").length > 0) {
                        $($element).parent().toggleClass(opt.subMenuParentToggle);
                        $($element).prev("ul").slideToggle(opt.toggleSpeed);
                        $($element).prev("ul").toggleClass(opt.subMenuToggleClass);
                    }
                }

                // Submenu toggle Button
                var expandToggler = "." + opt.meanExpandClass;
                $(expandToggler).each(function () {
                    $(this).on("click", function (e) {
                        e.preventDefault();
                        toggleDropDown($(this).parent());
                    });
                });

                // Menu Show & Hide On Toggle Btn click
                $(opt.menuToggleBtn).each(function () {
                    $(this).on("click", function () {
                        menuToggle();
                    });
                });

                // Hide Menu On out side click
                menu.on("click", function (e) {
                    e.stopPropagation();
                    menuToggle();
                });

                // Stop Hide full menu on menu click
                menu.find("div").on("click", function (e) {
                    e.stopPropagation();
                });
            });
        };
        $(".mobile-menu-wrapper").mobilemenu();

        /*-------------------------------------------------
            wow js init
        --------------------------------------------------*/
        if ($('.counter').length){
            new WOW().init();
        }

        //item-wishlist
        $('.product-item__wishlist').on('click', function() {
            $(this).toggleClass('active')
        }); 

        //color-plate
        $('.color-plate span').on('click', function() {
            $('.color-plate span.active').removeClass('active');
            $(this).toggleClass('active');
        }); 

        

        /*-------------------------------
            back to top
        ------------------------------*/
        $(document).on('click', '.back-to-top', function () {
            $("html,body").animate({
                scrollTop: 0
            }, 2000);
        });
        /*-------------------------------
            Navbar Fix
        ------------------------------*/
        if ($(window).width() < 991) {
            navbarFix()
        }

    });

    $(window).on('resize', function () {
        /*-------------------------------
            Navbar Fix
        ------------------------------*/
        if ($(window).width() < 991) {
            navbarFix()
        }
    });


    //define variable for store last scrolltop
    var lastScrollTop = '';
    $(window).on('scroll', function () {
        /*---------------------------
            back to top show / hide
        ---------------------------*/
        var ScrollTop = $('.back-to-top');
        if ($(window).scrollTop() > 1000) {
            ScrollTop.fadeIn(1000);
        } else {
            ScrollTop.fadeOut(1000);
        }
        
        /*---------------------------------------
            sticky-active
        -----------------------------------------*/
        var scroll = $(window).scrollTop();
        if (scroll < 1) {
            $(".navbar").removeClass("sticky-active");
        } else {
            $(".navbar").addClass("sticky-active");
        }

    });

    $(window).on('load', function () {
        /*-----------------------------
            preloader
        -----------------------------*/
        var preLoder = $("#preloader");
        preLoder.fadeOut(1000);
        /*-----------------------------
            back to top
        -----------------------------*/
        var backtoTop = $('.back-to-top')
        backtoTop.fadeOut(100);
    });

    function navbarFix() {
        $(document).on('click', '.navbar-area .navbar-nav li.menu-item-has-children>a', function (e) {
            e.preventDefault();
        })
    }

})(jQuery);
