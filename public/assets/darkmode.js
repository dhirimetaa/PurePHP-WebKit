// Simple dark mode toggle
(function() {
  var dark = localStorage.getItem('darkmode') === '1';
  function setDark(d) {
    document.documentElement.classList.toggle('dark', d);
    localStorage.setItem('darkmode', d ? '1' : '0');
  }
  setDark(dark);
  window.toggleDarkMode = function() {
    setDark(!document.documentElement.classList.contains('dark'));
  };
})();
