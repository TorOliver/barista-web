Cufon.replace('h1,h2, #people h3, #products h3, #submenu > ul > li > a', {
	hover: true
});

Cufon.replace('nav', {
	color: '-linear-gradient(#fff, #a29b95)',
	textShadow: '1px 1px rgba(0,0,0,0.75)'
});

$(window).load(function() {
	
	$(".reviews .carousel").jCarouselLite({
    	visible: 1,
		auto: 5000,
    	speed: 1000
    });
	
	$("nav ul li").hover(function() {
        $(this).find("ul").stop(true, true).hide().slideDown(200);
    }, function() {
        $(this).find("ul").stop(true, true).show().slideUp(400);
    });
	
	$("a[rel^='prettyPhoto']").prettyPhoto();
	
});