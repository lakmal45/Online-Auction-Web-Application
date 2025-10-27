document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('registerForm');
    const popupMessage = document.getElementById('popupMessage');
  
    form.addEventListener('submit', function (event) {
      event.preventDefault(); 
  
      
      popupMessage.classList.remove('hidden');
      popupMessage.style.display = 'block';
  
      
      setTimeout(function () {
        popupMessage.style.display = 'none';
      }, 1000);
  
      
      setTimeout(function () {
        form.submit();
      }, 1000);
    });
  });