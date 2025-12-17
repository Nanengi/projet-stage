
// Ensure jQuery is loaded before using $
if (typeof jQuery === "undefined") {

  console.error("jQuery is not loaded. Please include the jQuery library.");
} else {
  $(document).ready(function(){
    /*$(".et_all").click(function(){
      $("tbody.et_all").toggle();
    });
    $(".in_all").click(function(){
      $("tbody.in_all").toggle();
    });*/
    $(".appartenance").click(function(){
      $(this).closest("tbody").next(".mask").toggle();
      $(this).find("i").toggleClass( "fa-rotate-180" );
    });
  });
}