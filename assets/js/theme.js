(function () {
  var header = document.querySelector('.site-header');
  if (!header) {
    return;
  }

  var lastScroll = 0;
  window.addEventListener('scroll', function () {
    var currentScroll = window.scrollY;
    if (currentScroll > lastScroll && currentScroll > 120) {
      header.classList.add('site-header--compact');
    } else {
      header.classList.remove('site-header--compact');
    }
    lastScroll = currentScroll;
  });
})();
