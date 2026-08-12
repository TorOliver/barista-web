$(window).load(function() {
	
	$('#slider').nivoSlider({
		animSpeed: 1000, // Slide transition speed
        pauseTime: 4000, // Pause between transitions
		captionOpacity: 0
	});
	
	$("#partners .carousel").jCarouselLite({
        btnNext: ".next",
        btnPrev: ".prev",
    	visible: 4,
		auto: 2000,
    	speed: 1000
    });
	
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
	
});