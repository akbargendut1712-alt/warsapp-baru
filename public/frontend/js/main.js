(function($) {
  "use strict"

  // NAVIGATION
  var responsiveNav = $('#responsive-nav'),
    catToggle = $('#responsive-nav .category-nav .category-header'),
    catList = $('#responsive-nav .category-nav .category-list'),
    menuToggle = $('#responsive-nav .menu-nav .menu-header'),
    menuList = $('#responsive-nav .menu-nav .menu-list');

  // Enhanced category toggle handler using checkbox change event
  $(document).on('change', '.category-toggle-checkbox', function(e) {
    var catNav = $(this).closest('.category-nav');
    var list = catNav.find('.category-list');
    var isChecked = $(this).prop('checked');
    
    // Toggle the open class based on checkbox state
    if (isChecked) {
      list.addClass('open');
      catNav.addClass('open');
    } else {
      list.removeClass('open');
      catNav.removeClass('open');
    }
  });

  // Also handle direct label click by preventing default and toggling manually
  $(document).on('click', '.category-nav .category-header', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    var catNav = $(this).closest('.category-nav');
    var checkbox = catNav.find('.category-toggle-checkbox');
    var list = catNav.find('.category-list');
    var isOpen = list.hasClass('open');

    if (isOpen) {
      checkbox.prop('checked', false);
      list.removeClass('open');
      catNav.removeClass('open');
    } else {
      $('#responsive-nav .category-nav').removeClass('open').find('.category-list').removeClass('open');
      $('#responsive-nav .category-toggle-checkbox').prop('checked', false);
      checkbox.prop('checked', true);
      list.addClass('open');
      catNav.addClass('open');
    }
  });

  // Desktop category toggle - direct (legacy for compatibility)
  catToggle.on('click', function(e) {
    e.stopPropagation();
  });

  menuToggle.on('click', function() {
    catList.removeClass('open');
    menuList.toggleClass('open');
  });

  // Click outside to close menus
  $(document).click(function(event) {
    if (!$(event.target).closest(responsiveNav).length) {
      if (responsiveNav.hasClass('open')) {
        responsiveNav.removeClass('open');
        $('#navigation').removeClass('shadow');
      } else {
        if ($(event.target).closest('.nav-toggle > button').length) {
          if (!menuList.hasClass('open') && !catList.hasClass('open')) {
            menuList.addClass('open');
          }
          $('#navigation').addClass('shadow');
          responsiveNav.addClass('open');
        }
      }
    }
  });

  // HOME SLICK
  $('#home-slick').slick({
    autoplay: true,
    infinite: true,
    speed: 300,
    arrows: true,
  });

  // PRODUCTS SLICK
  $('#product-slick-1').slick({
    slidesToShow: 3,
    slidesToScroll: 2,
    autoplay: true,
    infinite: true,
    speed: 300,
    dots: true,
    arrows: false,
    appendDots: '.product-slick-dots-1',
    responsive: [{
        breakpoint: 991,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
        }
      },
      {
        breakpoint: 480,
        settings: {
          dots: false,
          arrows: true,
          slidesToShow: 1,
          slidesToScroll: 1,
        }
      },
    ]
  });

  $('#product-slick-2').slick({
    slidesToShow: 3,
    slidesToScroll: 2,
    autoplay: true,
    infinite: true,
    speed: 300,
    dots: true,
    arrows: false,
    appendDots: '.product-slick-dots-2',
    responsive: [{
        breakpoint: 991,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
        }
      },
      {
        breakpoint: 480,
        settings: {
          dots: false,
          arrows: true,
          slidesToShow: 1,
          slidesToScroll: 1,
        }
      },
    ]
  });

  // PRODUCT DETAILS SLICK
  $('#product-main-view').slick({
    infinite: true,
    speed: 300,
    dots: false,
    arrows: true,
    fade: true,
    asNavFor: '#product-view',
  });

  $('#product-view').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    arrows: true,
    centerMode: true,
    focusOnSelect: true,
    asNavFor: '#product-main-view',
  });

  // PRODUCT ZOOM
  $('#product-main-view .product-view').zoom();

  // PRICE SLIDER
  var slider = document.getElementById('price-slider');
  if (slider) {
    noUiSlider.create(slider, {
      start: [1, 999],
      connect: true,
      tooltips: [true, true],
      format: {
        to: function(value) {
          return value.toFixed(2) + '$';
        },
        from: function(value) {
          return value
        }
      },
      range: {
        'min': 1,
        'max': 999
      }
    });
  }

})(jQuery);

 
