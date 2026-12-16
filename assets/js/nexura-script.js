/* Nexura Logo Showcase - front-end slider initialization. */
jQuery(function ($) {
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function isTrue(value) {
        return value === true || value === 'true';
    }

    /**
     * Initialize sliders inside a scope.
     *
     * @param {jQuery|HTMLElement|Document} scope Where to look for sliders.
     * @param {boolean} force Destroy and rebuild sliders that already exist.
     */
    function initNexuraSliders(scope, force) {
        $(scope || document).find('.nexura-slider-container').each(function () {
            var $this = $(this);
            var swiperContainer = $this.find('.swiper')[0];

            if (!swiperContainer || typeof window.Swiper === 'undefined' || !$this.is(':visible')) {
                return;
            }

            if (swiperContainer.swiper) {
                if (!force) {
                    return;
                }
                swiperContainer.swiper.destroy(true, true);
            }

            var columns = parseInt($this.data('columns'), 10) || 4;
            var tabletColumns = parseInt($this.data('tablet-columns'), 10) || 3;
            var mobileColumns = parseInt($this.data('mobile-columns'), 10) || 2;
            var slideCount = $this.find('.swiper-slide').length;
            var maxView = Math.max(columns, tabletColumns, mobileColumns);
            var canLoop = slideCount > maxView;

            var arrows = isTrue($this.data('arrows'));
            var dots = isTrue($this.data('dots'));
            var autoplay = isTrue($this.data('autoplay')) && !reduceMotion;
            var autoplaySpeed = parseInt($this.data('autoplay-speed'), 10) || 3000;
            var reverse = $this.data('direction') === 'right';

            var isForcedMobile = $this.closest('.nexura-device-mobile').length > 0;
            var isForcedTablet = $this.closest('.nexura-device-tablet').length > 0;

            var swiperOptions = {
                spaceBetween: 20,
                loop: canLoop,
                rewind: !canLoop && slideCount > 1,
                watchOverflow: true,
                observer: true,
                observeParents: true,
                a11y: { enabled: true }
            };

            if (isForcedMobile) {
                swiperOptions.slidesPerView = mobileColumns;
            } else if (isForcedTablet) {
                swiperOptions.slidesPerView = tabletColumns;
            } else {
                swiperOptions.slidesPerView = mobileColumns;
                swiperOptions.breakpoints = {
                    769: { slidesPerView: tabletColumns },
                    1025: { slidesPerView: columns }
                };
            }

            if (autoplay && slideCount > 1) {
                swiperOptions.autoplay = {
                    delay: autoplaySpeed,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                    reverseDirection: reverse
                };
            }

            if (arrows) {
                swiperOptions.navigation = {
                    nextEl: $this.find('.swiper-button-next')[0],
                    prevEl: $this.find('.swiper-button-prev')[0]
                };
            }

            if (dots) {
                swiperOptions.pagination = {
                    el: $this.find('.swiper-pagination')[0],
                    clickable: true
                };
            }

            new window.Swiper(swiperContainer, swiperOptions);
        });
    }

    window.nexuraInitSliders = initNexuraSliders;

    initNexuraSliders(document, false);

    // Admin live preview re-renders the markup, so rebuild everything.
    $(document).on('nexura_preview_updated', function () {
        initNexuraSliders(document, true);
    });

    // Sliders hidden in tabs or accordions start once they become visible.
    var resizeTimer;
    $(window).on('resize orientationchange', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            initNexuraSliders(document, false);
        }, 200);
    });

    $(document).on('click', '[role="tab"], .nav-tabs a, .elementor-tab-title, .e-n-tab-title, .vc_tta-tab, .elementor-accordion-title, details > summary', function () {
        setTimeout(function () {
            initNexuraSliders(document, false);
        }, 250);
    });

    $(window).on('elementor/frontend/init', function () {
        if (window.elementorFrontend && window.elementorFrontend.hooks) {
            window.elementorFrontend.hooks.addAction('frontend/element_ready/nexura_logo_showcase.default', function ($scope) {
                initNexuraSliders($scope, true);
            });
        }
    });
});
