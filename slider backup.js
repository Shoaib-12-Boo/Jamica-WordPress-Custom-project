document.addEventListener("DOMContentLoaded", function () {

  document.querySelectorAll('.custom-slider').forEach(function (slider) {

    const slides = Array.from(slider.querySelectorAll('.slide'));
    const slideCount = slides.length;

    let currentIndex = 0;
    let autoSlideInterval = null;
    let isPaused = false;
    let firstLoad = true;

    const isSlideEffect = slider.classList.contains('slide-effect');

    // --------------------------------
    // GO TO SLIDE (DOM order only)
    // --------------------------------
    function goToSlide(index, direction = 'next') {
      slides.forEach(sl => sl.classList.remove('active', 'next', 'prev'));

      const current = slides[currentIndex];
      const target = slides[index];

      const next = slides[(index + 1) % slideCount];
      const prev = slides[(index - 1 + slideCount) % slideCount];

      if (isSlideEffect && !firstLoad) {
        if (direction === 'next') {
          current.classList.add('prev');
          target.classList.add('active');
          next.classList.add('next');
        } else {
          target.offsetWidth; 
          current.classList.add('next');
          target.classList.add('active');
          prev.classList.add('prev');
        }
      } else {
        target.classList.add('active');
        next.classList.add('next');
        prev.classList.add('prev');
      }

      currentIndex = index;
      firstLoad = false;
    }

    // --------------------------------
    // NEXT SLIDE
    // --------------------------------
    function nextSlide() {
      const nextIndex = (currentIndex + 1) % slideCount;
      goToSlide(nextIndex, 'next');
    }

    // --------------------------------
    // PREV SLIDE
    // --------------------------------
    function prevSlide() {
      const prevIndex = (currentIndex - 1 + slideCount) % slideCount;
      goToSlide(prevIndex, 'prev');
    }

    // --------------------------------
    // AUTO SLIDE
    // --------------------------------
    function startAutoSlide() {
      if (!autoSlideInterval) {
        autoSlideInterval = setInterval(() => {
          if (!isPaused) nextSlide();
        }, 5000);
      }
    }

    function stopAutoSlide() {
      clearInterval(autoSlideInterval);
      autoSlideInterval = null;
    }

    // --------------------------------
    // BUTTONS
    // --------------------------------
    const nextBtn = slider.querySelector('.slider-arrow.next');
    const prevBtn = slider.querySelector('.slider-arrow.prev');

    if (nextBtn) nextBtn.addEventListener('click', () => { stopAutoSlide(); nextSlide(); if (!isPaused) startAutoSlide(); });
    if (prevBtn) prevBtn.addEventListener('click', () => { stopAutoSlide(); prevSlide(); if (!isPaused) startAutoSlide(); });

    // --------------------------------
    // HOVER PAUSE
    // --------------------------------
    slider.addEventListener('mouseenter', () => { isPaused = true; stopAutoSlide(); });
    slider.addEventListener('mouseleave', () => { isPaused = false; startAutoSlide(); });

    // --------------------------------
    // INITIAL SLIDE (based on DOM order)
    // --------------------------------
    slides.forEach(sl => sl.classList.remove('prev', 'active', 'next'));

    slides[0].classList.add('active');
    slides[1 % slideCount].classList.add('next');
    slides[(slideCount - 1) % slideCount].classList.add('prev');

    firstLoad = false;

	if(isSlideEffect){
	 	// START AUTO-SLIDE
    	setTimeout(startAutoSlide, 7000);
	} else {
		setTimeout(startAutoSlide, 1000);
	}

    // --------------------------------
    // SWIPE SUPPORT
    // --------------------------------
    let startX = 0;
    let endX = 0;
    const swipeThreshold = 50;

    slider.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; });
    slider.addEventListener('touchmove', (e) => { endX = e.touches[0].clientX; });
    slider.addEventListener('touchend', () => {
      const diff = endX - startX;
      if (Math.abs(diff) > swipeThreshold) {
        stopAutoSlide();
        if (diff < 0) nextSlide();
        else prevSlide();
        if (!isPaused) startAutoSlide();
      }
    });

  }); // END slider loop

});

// jQuery(document).ready(function ($) {
//   $('.custom-slider').each(function () {
//     const $slider = $(this);
//     const $slides = $slider.find('.slide');
//     const slideCount = $slides.length;
//     let currentIndex = 0;
//     let autoSlideInterval = null;
//     let isPaused = false;
//     const isSlideEffect = $slider.hasClass('slide-effect');

//     // Random order setup
//     let slideOrder = [];
//     let orderIndex = 0;

// 	function shuffleSlides(inputArr = null) {
// 		// If no array is passed, use the default: [0, 1, 2, ..., slideCount-1]
// 		const arr = inputArr ? [...inputArr] : [...Array(slideCount).keys()];

// 		// Fisher–Yates shuffle
// 		for (let i = arr.length - 1; i > 0; i--) {
// 			const j = Math.floor(Math.random() * (i + 1));
// 			[arr[i], arr[j]] = [arr[j], arr[i]];
// 		}

// 		return arr;
// 	}

// 	let firstLoad = true;
	  
//     // Go to slide
// 	// put this in place of your existing goToSlide/nextSlide/prevSlide logic
// 	function goToSlide(orderindex, index, direction = 'next') {
// 	  if (isSlideEffect && !firstLoad) {
// 		const $current = $slides.eq(currentIndex);
// 		const $target = $slides.eq(index);
// 		const $next = $slides.eq(slideOrder[orderindex]);
// 		const $prev = $slides.eq(slideOrder[(orderindex + slideCount - 2) % slideCount]);
// 		console.log(slideOrder + "next is" + slideOrder[orderindex] + "and prev is" + slideOrder[(orderindex + slideCount - 2) % slideCount]);
// 		if (direction === 'next') {
// 		  // forward: current -> left, target comes from right
// 		   $slides.each(function(index, slide){
// 			  $(slide).removeClass('prev next active');
// 		  });
// 		  $current.addClass('prev');
// 		  $target.addClass('active');
// 		  $next.addClass('next');
// 		} else {
// 		  // backward: prepare target on the left, then animate it to center
// 		  // force reflow so the browser registers the 'prev' position before switching to active
// 		  void $target[0].offsetWidth;
// 		  // 2) move current to the right, and activate the target (left -> center)
// 		   $slides.each(function(index, slide){
// 			  $(slide).removeClass('prev next active');
// 		  });
// 		  $current.addClass('next');
// 		  $target.addClass('active');
// 		  $prev.addClass('prev');
// 		}
// 	  } else {
// 		// initial or no animation: just show the target
// 		$slides.removeClass('active prev next').eq(index).addClass('active');
// 	  }
// 	  currentIndex = index;

// // 	  if(orderindex == 0) {
// // 		  slideOrder = shuffleSlides(slideOrder);
// // 		  $slides.each(function(index, slide){
// // 			  $(slide).removeClass('prev');
// // 		  });
// // 	  }
// 	  firstLoad = false;
// 	}

// 	function nextSlide() {
// 	  if (orderIndex >= slideOrder.length) {
// 		slideOrder = shuffleSlides();
// 		orderIndex = 0;
// 	  }
// 	  const nextIndex = slideOrder[orderIndex];
// 	  orderIndex = (orderIndex + 1) % slideOrder.length;
// 	  goToSlide(orderIndex, nextIndex, 'next');
// 	}

// 	function prevSlide() {
// 	  if (slideOrder.length === 0) return;
// 	  // step back one in circular manner
// 	  orderIndex = (orderIndex - 2 + slideOrder.length) % slideOrder.length;
// 	  const prevIndex = slideOrder[orderIndex];
// 	  // after selecting prevIndex, move forward pointer to the next element
// 	  orderIndex = (orderIndex + 1) % slideOrder.length;
// 	  goToSlide(orderIndex, prevIndex, 'prev');
// 	}

//     // Buttons
//     $slider.find('.slider-arrow.next').on('click', function () {
//       stopAutoSlide();
//       nextSlide();
//       if (!isPaused) startAutoSlide();
//     });

//     $slider.find('.slider-arrow.prev').on('click', function () {
//       stopAutoSlide();
//       prevSlide();
//       if (!isPaused) startAutoSlide();
//     });

//     // Auto slide
//     function startAutoSlide() {
//       if (!autoSlideInterval) {
//         autoSlideInterval = setInterval(() => {
//           if (!isPaused) nextSlide();
//         }, 5000);
//       }
//     }

//     function stopAutoSlide() {
//       clearInterval(autoSlideInterval);
//       autoSlideInterval = null;
//     }

//     // Pause on hover
//     $slider.on('mouseenter', function () {
//       isPaused = true;
//       stopAutoSlide();
//     });
//     $slider.on('mouseleave', function () {
//       isPaused = false;
//       startAutoSlide();
//     });

// 	// Check if there is a slide with class 'first'
// 	// Initialize
// 	const $firstSlide = $slides.filter('.first');
// 	if ($firstSlide.length) {
// 		currentIndex = $slides.index($firstSlide);
// 	} else {
// 		currentIndex = 0;
// 	}
// 	orderIndex = 1;

// 	// Remove init class to activate animations
// 	setTimeout(() => {
// 	  $slider.removeClass('slider-init');
// 			}, 1000);
	 
// 	setTimeout(() => {
// 		$slider.addClass('slider-loaded');
// 	}, 1000);

// 	// Delay auto slide
// 	setTimeout(() => {
// 		startAutoSlide();
// 	}, 1000);

// 	setTimeout( () => {
// 		$('.slider-wrapper .spacer').css('visibility', 'hidden');
// 	}, 8500);
//     // TOUCH SWIPE SUPPORT
//     let startX = 0;
//     let endX = 0;
//     const swipeThreshold = 50; // minimum px to trigger swipe

//     $slider.on('touchstart', function (e) {
//       startX = e.originalEvent.touches[0].clientX;
//     });

//     $slider.on('touchmove', function (e) {
//       endX = e.originalEvent.touches[0].clientX;
//     });

//     $slider.on('touchend', function () {
//       const diff = endX - startX;
//       if (Math.abs(diff) > swipeThreshold) {
//         stopAutoSlide();
//         if (diff < 0) {
//           // swipe left → next
//           nextSlide();
//         } else {
//           // swipe right → prev
//           prevSlide();
//         }
//         if (!isPaused) startAutoSlide();
//       }
//     });
//   });
// });