document.addEventListener("DOMContentLoaded", function () {
  const slides = document.querySelectorAll(".carousel-item");
  const indicators = document.querySelectorAll(".indicator");
  let currentIndex = 0;
  const totalSlides = slides.length;

  function showSlide(index) {
    slides.forEach((slide) => {
      slide.classList.remove("active");
    });

    indicators.forEach((indicator) => {
      indicator.classList.remove("active");
    });

    slides[index].classList.add("active");
    indicators[index].classList.add("active");
  }

  showSlide(currentIndex);

  indicators.forEach((indicator, idx) => {
    indicator.addEventListener("click", () => {
      currentIndex = idx;
      showSlide(currentIndex);
    });
  });

  setInterval(() => {
    currentIndex = (currentIndex + 1) % totalSlides;
    showSlide(currentIndex);
  }, 5000);
});

//==================== carousel2-item =======================

let currentSlide = 0;
const slides = document.querySelectorAll(".carousel2-item");
const totalSlides = slides.length;
const carouselWrapper = document.getElementById("vendor-carousel2");

let autoSlideInterval = setInterval(nextSlide, 3000);

function nextSlide() {
  if (currentSlide < totalSlides - 5) {
    currentSlide++;
  } else {
    currentSlide = 0;
  }
  updateCarousel();
}

function prevSlide() {
  if (currentSlide > 0) {
    currentSlide--;
  } else {
    currentSlide = totalSlides - 5;
  }
  updateCarousel();
}

function updateCarousel() {
  const slideWidth = slides[0].clientWidth;
  carouselWrapper.style.transform = `translateX(-${
    currentSlide * slideWidth
  }px)`;
}

const carouselContainer = document.querySelector(".carousel2-container");
carouselContainer.addEventListener("mouseover", () => {
  clearInterval(autoSlideInterval);
});

carouselContainer.addEventListener("mouseout", () => {
  autoSlideInterval = setInterval(nextSlide, 3000);
});

//========= sorting in the product ======================

function toggleDropdown() {
  const dropdown = document.getElementById("dropdownMenuSort");
  dropdown.classList.toggle("show");
}

window.onclick = function (event) {
  if (!event.target.matches(".dropdown-toggle")) {
    const dropdowns = document.getElementsByClassName("dropdown-menu-sort");
    for (let i = 0; i < dropdowns.length; i++) {
      const openDropdown = dropdowns[i];
      if (openDropdown.classList.contains("show")) {
        openDropdown.classList.remove("show");
      }
    }
  }
};
