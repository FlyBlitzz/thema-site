jQuery(document).ready(function($){
  $(".thema_projet_titre").on("click", function() {
    $(this).next(".thema_projet_detail").slideToggle(0);
  });
  $(".thema_projet_detail").on("click", function() {
    $(this).slideUp(0);
  });
});

jQuery(document).ready(function($) {  
	$("tr.projet_expand h4").on("click", function() {
		tr = $(this).parents("tr");
		tr.toggleClass("down")
		tr.toggleClass("right");
		ele = tr.next("tr").children("td.projet_desc");
		$(ele).toggle(200);
	}); 
});

