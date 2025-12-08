const track = document.querySelector('.carousel-track');
const images = document.querySelectorAll('.carousel img');
const next = document.querySelector('.next');
const prev = document.querySelector('.prev');

let index = 0;
const width = 600; // même largeur que le CSS

function showSlide(i) {
    index = (i + images.length) % images.length;
    track.style.transform = `translateX(${-index * width}px)`;
}

next.addEventListener('click', () => showSlide(index + 1));
prev.addEventListener('click', () => showSlide(index - 1));

setInterval(() => showSlide(index + 1), 3000);