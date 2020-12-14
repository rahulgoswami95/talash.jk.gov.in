$(document).ready(function() {
  var degrees = 0;
  $('.croprotate').click(function rotateMe(e) {
    degrees += 90;
    $('#imageContainer img').css({
      'transform': 'rotate(' + degrees + 'deg)',
      '-ms-transform': 'rotate(' + degrees + 'deg)',
      '-moz-transform': 'rotate(' + degrees + 'deg)',
      '-webkit-transform': 'rotate(' + degrees + 'deg)',
      '-o-transform': 'rotate(' + degrees + 'deg)'
    });
    var rotation = degrees;
    if(degrees>270) {
        // Logic implement for: After 270 degree again to 0 and so on.
        rotation = degrees-(360*(parseInt(degrees/360)));
    } 
    $('#rotation').val(rotation);
  });
  $('#reset').click(function()
  {
    degrees = 0;
    $('#imageContainer img').removeAttr('style');
    degrees = 0;
    $('#rotation').val(degrees);
  });
});