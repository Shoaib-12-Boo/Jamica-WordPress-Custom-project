<?php
$current_url = get_permalink(get_the_ID());
$title = is_archive() ? single_term_title('', false) : get_the_title();
?>
<div id="share-modal">
	<div class="share-modal-content">
		<div class="dokan-izimodal-close-btn">
			<button id="close-share" data-izimodal-close="" class="icon-close">
				<i class="fa fa-times" aria-hidden="true"></i>
			</button>
		</div>
		
		<div class="dokan-share-container">
			<p class="modal-heading">Share</p>
			<div class="dokan-share jssocials">
				<div class="jssocials-shares">
					<div class="jssocials-share jssocials-share-whatsapp">
						<a target="_blank" href="https://api.whatsapp.com/send?text=<?php echo $current_url; ?> <?php echo $title; ?>" class="jssocials-share-link"><i class="fab fa-whatsapp jssocials-share-logo"></i></a>
					</div>
					<div class="jssocials-share jssocials-share-facebook"><a target="_blank" href="https://facebook.com/sharer/sharer.php?u=<?php echo $current_url; ?>" class="jssocials-share-link"><i class="fab fa-facebook jssocials-share-logo"></i></a>
					</div>
					<div class="jssocials-share jssocials-share-twitter"><a target="_blank" href="https://twitter.com/share?url=<?php echo $current_url; ?>&text=<?php echo $title; ?>" class="jssocials-share-link"><i class="fab fa-twitter jssocials-share-logo"></i></a>
					</div>
					<div class="jssocials-share jssocials-share-linkedin"><a target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo $current_url; ?>" class="jssocials-share-link"><i class="fab fa-linkedin jssocials-share-logo"></i></a>
					</div>
					<div class="jssocials-share jssocials-share-pinterest"><a target="_blank" href="<?php echo $current_url; ?>&description=<?php echo $title; ?>" class="jssocials-share-link"><i class="fab fa-pinterest jssocials-share-logo"></i></a>
					</div>
					<div class="jssocials-share jssocials-share-email"><a target="_self" href="mailto:?subject=<?php echo $title; ?>&body=<?php echo $current_url; ?>" class="jssocials-share-link"><i class="fas fa-at jssocials-share-logo"></i></a></div>
					<div class="share-copy"><button class="copyButton2"><i class="fa fa-link" aria-hidden="true"></i></button></div>
				</div>
				<div id="copyMessage">
					Link is copied
				</div>
			</div>
		</div>

	</div>
</div>

<script>
	jQuery(document).ready(function($) {
		var modal = $("#share-modal");
		var openModalBtn = $("#share-btn");
		var closeModalBtn = $("#close-share");

		// Open modal
		openModalBtn.click(function() {
			modal.fadeIn();
		});

		// Close modal
		closeModalBtn.click(function() {
			modal.fadeOut();
		});

		// Close modal when clicked outside
		$(window).click(function(event) {
			if (event.target == modal[0]) {
				modal.fadeOut();
			}
		});



		var currentUrl = window.location.href;

		// Click event for the copy button
		$(".copyButton2").click(function() {
			window.navigator.clipboard.writeText("Check this out! " + currentUrl)
				.then(function() {
				$("#copyMessage").fadeIn(300, function() {
					setTimeout(function() {
						$("#copyMessage").fadeOut(300);
					}, 2000);
				});
			})
				.catch(function(err) {
				console.error("Could not copy URL to clipboard: ", err);
			});
		});
	});
</script>