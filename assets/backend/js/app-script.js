
$(function() {
    "use strict";
     
	 
//sidebar menu js
$.sidebarMenu($('.sidebar-menu'));

// === toggle-menu js

$(".toggle-menu").on("click", function(e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });	   
	
	   
// === sidebar menu activation js

$(function() {
        for (var i = window.location, o = $(".sidebar-menu a").filter(function() {
            return this.href == i;
        }).addClass("active").parent().addClass("active"); ;) {
            if (!o.is("li")) break;
            o = o.parent().addClass("in").parent().addClass("active");
        }
    }), 	   
	   
/* Back To Top */

$(document).ready(function(){ 
    $(window).on("scroll", function(){ 
        if ($(this).scrollTop() > 300) { 
            $('.back-to-top').fadeIn(); 
        } else { 
            $('.back-to-top').fadeOut(); 
        } 
    }); 
    $('.back-to-top').on("click", function(){ 
        $("html, body").animate({ scrollTop: 0 }, 600); 
        return false; 
    }); 
});	   
	   
$(function () {
  $('[data-toggle="popover"]').popover()
})


$(function () {
  $('[data-toggle="tooltip"]').tooltip()
})



});




$(document).on('click','.pagination li a', function(e){ 
  $url = $(this).attr("href");
     
  if($url != "#")
  {
    fetch_records($url);  
  } 
  return false;
});

 
function fetch_records($url) 
{ 
    
  $counter = 0;
  $("#total_selected_number").html($counter);

  $filter_data = $("#filter_form").serializeArray(); 
  $url_strings = $url.split("/");
  $page =  $url_strings[$url_strings.length-1];
   
  $per_page = $("#Per_Page").val(); 
  add_loader();
  $.post($url,{filter_data:$filter_data,page:$page,per_page:$per_page},function(response)
  { 
    if(response)
    {   
      $result = $.parseJSON(response); 
      $links = $result.links;
      console.log($result);
      $(".pagination").html($links);
      $(".table_records").html($result.records);
      $("#total_records").html($result.total_records);
      
    }
    else
    {
      swal(
            'Error!',
             "Sorry! No record found.",
            'error'
        ); 
    }
  })
  .done(function() { remove_loader(); 
  })
  .fail(function(jqxhr, settings, ex) { console.log('failed, ' + ex); remove_loader(); 
  }); 
}


function add_loader() { 
   document.getElementById("myNav").style.display = "block";
}

function remove_loader() { 
  document.getElementById("myNav").style.display = "none";
}

function home_show($this,$id){

  add_loader();
  $val = $($this).val();
  if($val != ""){
    $.post("ringtone_show_at_home_page",{section:$val,id:$id},function(response)
    { 
      if(!response)
      {    
        swal(
              'Error!',
               "Sorry! No record found.",
              'error'
          );
      }
      else
      {
        $("#sec_name_"+$id).html(response);
      }
       
    })
    .done(function() { remove_loader(); 
    })
    .fail(function(jqxhr, settings, ex) { console.log('failed, ' + ex); remove_loader(); 
    });
      
  }
}