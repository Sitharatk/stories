jQuery(document).ready(function($) {
  var $stories = $('.story-item');
  var currentIndex = -1;

  // When story is clicked
  $stories.on('click', function() {
    var imgSrc = $(this).find('img').attr('src');
    var description = $(this).data('content'); // move this INSIDE here
    currentIndex = $stories.index(this);

    $('#story-modal-image').attr('src', imgSrc);
    $('#story-modal-text').text(description);
    $('#story-modal').fadeIn();
  });

  // Close modal
  $('.story-modal-close').on('click', function() {
    $('#story-modal').fadeOut();
  });

  // Click on modal content to go to next story
  $('.story-modal-content').on('click', function(e) {
    e.stopPropagation();

    currentIndex++;
    if (currentIndex >= $stories.length) {
      currentIndex = 0;
    }

    var $nextStory = $stories.eq(currentIndex);
    var nextImgSrc = $nextStory.find('img').attr('src');
    var nextDescription = $nextStory.data('content'); // Get description of next story

    $('#story-modal-image').attr('src', nextImgSrc);
    $('#story-modal-text').text(nextDescription);
  });

  
});
