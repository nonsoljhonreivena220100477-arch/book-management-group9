// Confirmation prompt for any form with a data-confirm attribute (used by Delete).
document.addEventListener('submit', function (event) {
 var message = event.target.getAttribute('data-confirm');
 if (message && !window.confirm(message)) {
 event.preventDefault();
 }
});
