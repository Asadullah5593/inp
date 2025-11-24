

$(document).ready(function(){
// alert("yes");
    //Display the block after scrolling 600px down
    $(window).scroll(function(){
        if($(window).scrollTop() > 20){
            $('.header_wraper').addClass("sticky_header");
            // $('.logo_col').slideUp('fast');

            if(!(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)))
            {
              $('.bottom_content').slideUp('fast');
            }
         

        } 
    });

    //Hiding the block when scrolling screen is less than 600px
    $(window).scroll(function(){
        if($(window).scrollTop() < 20){
            $('.header_wraper').removeClass("sticky_header");
            // $('.logo_col').slideDown('fast');
            
            if(!(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)))
            {
              $('.bottom_content').slideDown('fast');

            }
        }
    });
});


// On hover Dropdown menu For Desktop

jQuery('.drop_icon').click(function(){
    // var navTabID = $(this).attr('data-tab');
   	if(jQuery(this).parent('.nav_list').hasClass('open_mega_menu'))
	{
	jQuery(this).parent('.nav_list').removeClass('open_mega_menu');
		
	} else{
		
	jQuery(this).parent('.nav_list').addClass('open_mega_menu').siblings().removeClass('open_mega_menu');
	}
   

});

//
jQuery('.foot_tab_link').click(function(){
	var footTabID = $(this).attr('data-tab');
    // var navTabID = $(this).attr('data-tab');
   	//alert($('#foot_lnk_'+footTabID).hasClass('foot_tab_blocks_active'));
	if($('#foot_lnk_'+footTabID).hasClass('foot_tab_blocks_active'))
	{
	jQuery('#foot_lnk_'+footTabID).removeClass('foot_tab_blocks_active')
	$(this).removeClass('foot_active_tab');
	} else{
	// to active tab
	$(this).addClass('foot_active_tab').siblings().removeClass('foot_active_tab');
    // To display tab links
	$('#foot_lnk_'+footTabID).addClass('foot_tab_blocks_active').siblings().removeClass('foot_tab_blocks_active');
	}
   

});




// Search bar

jQuery('#search_icon').click(function(){
  jQuery(this).siblings('.search').fadeIn('slow');
  jQuery(this).hide();
});

// jQuery('.close_search').click(function(){
//   jQuery(this).parent().parent('.search').fadeOut('slow');
// });

$(document).mouseup(function (e)
{
    var container = $(".search"); // Give you class or ID

    if (!container.is(e.target) &&            // If the target of the click is not the desired div or section
      container.has(e.target).length === 0) // ... nor a descendant-child of the container
    {
      container.hide();
      jQuery('#search_icon').show();

    }
});
// Mega Menu carousel

// if (window.innerWidth < 1080) {
//     jQuery('#mega_menu_carousel').removeClass('mega_menu_carousel');
//     jQuery('#mega_menu_carousel').removeClass('owl-carousel');
// }
// else{
//     // jQuery('#mega_menu_carousel').addClass('mega_menu_carousel');
//     // jQuery('#mega_menu_carousel').addClass('owl-carousel');

//     jQuery('.mega_menu_carousel').owlCarousel({
//         items:5,
//         margin:20,
//         loop:false,
//         dots:false,
//         nav:true,
//         navText:['<img src="images/prev.png">','<img src="images/next.png">'],
//         responsive:{
//             1080:{
//                 items:4
//             },
//             1280:{
//                 items:5
//             }
//         }
//     });
// }



// Banner And Latest news slider 

jQuery(document).ready(function() {
    var sync1 = jQuery("#sync1");
    var sync2 = jQuery("#sync2");
    var slidesPerPage = 5; //globaly define number of elements per page
    var syncedSecondary = true;

    sync1
      .owlCarousel({
      items: 1,
      slideSpeed: 3000,
      nav: false,
		navText:['<img src="/images/latest_news_prev.png">','<img src="/images/latest_news_next.png">'],

      //   animateOut: 'fadeOut',
      animateIn: "fadeIn",
      autoplayHoverPause: true,
      autoplaySpeed: 1400, 
      dots: false,
      loop: true,
      responsiveClass: true,
      responsive: {
        0: {
          item: 1,
          autoplay: true,
			nav: true,
			dots:false
        },
        900: {
          items: 1,
          autoplay: true
        }
      },
      responsiveRefreshRate: 200,
      
    })
      .on("changed.owl.carousel", syncPosition);

    sync2
      .on("initialized.owl.carousel", function() {
      sync2
        .find(".owl-item")
        .eq(0)
        .addClass("current");
    })
      .owlCarousel({
      items: 4,
      dots: false,
      nav: true,
      smartSpeed: 1000,
      slideSpeed: 1000,
      margin:15,
      slideBy: slidesPerPage, //alternatively you can slide by 1, this way the active slide will stick to the first item in the second carousel
      responsiveRefreshRate: 100,
      navText:['<img src="/images/latest_news_prev.png">','<img src="/images/latest_news_next.png">'],
      responsive: {
        0: {
          items: 1,
           dots:false,
          nav:true,
			navText:['<img src="/images/latest_news_prev_1.png">','<img src="/images/latest_news_next_1.png">'],
        },
        500: {
          items: 2,
          dots:false,
          nav:true,
			navText:['<img src="/images/latest_news_prev_1.png">','<img src="/images/latest_news_next_1.png">'],
          
        },
        767: {
            items: 3,
            dots:false,
          nav:true
        },
        1080: {
          items: 4,
          
        }
      },
    })
      .on("changed.owl.carousel", syncPosition2);

    function syncPosition(el) {
      //if you set loop to false, you have to restore this next line
      //var current = el.item.index;

      //if you disable loop you have to comment this block
      var count = el.item.count - 1;
      var current = Math.round(el.item.index - el.item.count / 2 - 0.5);

      if (current < 0) {
        current = count;
      }
      if (current > count) {
        current = 0;
      }

      //end block

      sync2
        .find(".owl-item")
        .removeClass("current")
        .eq(current)
        .addClass("current");
      var onscreen = sync2.find(".owl-item.active").length - 1;
      var start = sync2
      .find(".owl-item.active")
      .first()
      .index();
      var end = sync2
      .find(".owl-item.active")
      .last()
      .index();

      if (current > end) {
        sync2.data("owl.carousel").to(current, 100, true);
      }
      if (current < start) {
        sync2.data("owl.carousel").to(current - onscreen, 100, true);
      }
    }

    function syncPosition2(el) {
      if (syncedSecondary) {
        var number = el.item.index;
        sync1.data("owl.carousel").to(number, 100, true);
      }
    }

    sync2.on("click", ".owl-item", function(e) {
      e.preventDefault();
      var number = jQuery(this).index();
      sync1.data("owl.carousel").to(number, 300, true);
    });
  });

// News Videos carousel

jQuery('.news_video_carousel').owlCarousel({
items:5,
margin:6,
loop:false,
dots:false,
nav:true,
navText:['<img src="/images/prev.png">','<img src="/images/next.png">'],
responsive:{
    0:{
       items:1
    },
    400:{
        items:1
    },
    550:{
        items:1
    },
    900:{
        items:4
    },
    1200:{
        items:5
    }
}
});


//footer_accordin

	
//jQuery(document).ready(function(){jQuery
//    ('#footer_resp .footer_title').click(function(){
          
//      jQuery('#footer_resp .footer_list').slideUp();
//        jQuery('#footer_resp .footer_title').removeClass("active_footer");
//     var thisElemUL =  jQuery(this).parent().find('.footer_list');
//         if(jQuery(thisElemUL).is(':hidden')) {jQuery(this).addClass("active_footer"); jQuery(thisElemUL).slideDown()}
          
//     ;});
//});




$('.sg-language select').each(function(){
  var $this = $(this), numberOfOptions = $(this).children('option').length;
  $this.addClass('select-hidden');
  $this.wrap('<div class="select"></div>');
  $this.after('<div class="select-styled"></div>');

  var $styledSelect = $this.next('div.select-styled');
  $styledSelect.text($("#languges-changer").find(":selected").text());

  var $list = $('<ul />', {
      'class': 'select-options'
  }).insertAfter($styledSelect);

  for (var i = 0; i < numberOfOptions; i++) {
      $('<li />', {
          text: $this.children('option').eq(i).text(),
          rel: $this.children('option').eq(i).val()
      }).appendTo($list);
  }

  var $listItems = $list.children('li');

  $styledSelect.on('click', function(e) {
      e.stopPropagation();
      $('div.select-styled.active').not(this).each(function(){
          $(this).removeClass('active').next('ul.select-options').hide();
      });
      $(this).toggleClass('active').next('ul.select-options').toggle();
  });

  $listItems.on('click', function(e) {
      e.stopPropagation();
      $styledSelect.text($(this).text()).removeClass('active');
      $this.val($(this).attr('rel'));
      $list.hide();
  });

  $(document).on('click', function(e) {
      $styledSelect.removeClass('active');
      $list.hide();
  });

});


// Faqs Accordion

jQuery(document).ready(function(){jQuery
    ('.faq_accordion .accordion').click(function(){
          
      jQuery('.faq_accordion .panel').slideUp();
        jQuery('.faq_accordion .accordion').removeClass("active_faq");
     var thisElemUL =  jQuery(this).parent().find('.panel');
         if(jQuery(thisElemUL).is(':hidden')) {jQuery(this).addClass("active_faq"); jQuery(thisElemUL).slideDown()};
    });
});


// Privacy policy, terms and condition and FAQs sider bar

$(document).ready(function(){

  $("#side_bar").css({'height':($(".side_bar_height").height()+'px')});

  $("#side_bar").height($(".side_bar_height").height());

  var highestCol = Math.max($('#side_bar').height(),$('.side_bar_height').height());
  $('#side_bar').height(highestCol);
});


// Side bar scroll function

function goToByScroll(id){
  $('.terms_'+id).addClass('cms_tab_active');
  jQuery('html,body').animate({scrollTop:jQuery("#"+id).offset().top-130},1000);
}

// FTerms and Policy Active Side bar
jQuery('.cms_side_bar li a').click(function(){
  jQuery(this).addClass('cms_tab_active').parent('li').siblings().children().removeClass('cms_tab_active');
});

// FAQ's Active Side bar
jQuery('.faq_tabs').click(function(){
  jQuery(this).addClass('active').parent('li').siblings().children().removeClass('active');
});


// ******************************
// Search Onclick function

jQuery('.search_inner input').click(function(){
  jQuery(this).siblings('.search_suggestion').toggle();
})

  $(document).ready(function(){

      $(".pp-ticker").click(function() {
          $(".pp-ticker").toggle(".hide");
      })


      $(".pause-bn").click(function () {
          $(".marquee__item").removeClass("running-anim");
          $(".marquee__item").addClass("pause-anim");
      });

      $(".play-bn").click(function () {
          $(".marquee__item").addClass("running-anim");
          $(".marquee__item").removeClass("pause-anim");
      });
  });
      
// function openGallery(evt, cityName) {
//   var i, tabcontent, tablinks;
//   tabcontent = document.getElementsByClassName("tabcontent");
//   for (i = 0; i < tabcontent.length; i++) {
//     tabcontent[i].style.display = "none";
//   }
//   tablinks = document.getElementsByClassName("tablinks");
//   for (i = 0; i < tablinks.length; i++) {
//     tablinks[i].className = tablinks[i].className.replace(" active", "");
//   }
//   document.getElementById(cityName).style.display = "block";
//   evt.currentTarget.className += " active";
// }