const track = document.querySelector('.carousel-track');
const images = document.querySelectorAll('.carousel-track img');
const next = document.querySelector('.next');
const prev = document.querySelector('.prev');

let index = 0;

function showSlide(i) {
    index = (i + images.length) % images.length;
    track.style.transform = `translateX(-${index * 100}%)`;
}

next.addEventListener('click', () => showSlide(index + 1));
prev.addEventListener('click', () => showSlide(index - 1));

setInterval(() => showSlide(index + 1), 4000);