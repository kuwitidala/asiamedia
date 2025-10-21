//слайдер
const sliderContent = document.querySelector('.slider-content');
const cards = document.querySelectorAll('.rec-card');
const nextButton = document.querySelector('.next');
const prevButton = document.querySelector('.prev');
let currentIndex = 0;
const itemsToShow = 4; 

function updateSlider() {
    const offset = -currentIndex * (360 / itemsToShow); // Рассчитываем смещение
    sliderContent.style.transform = `translateX(${offset}%)`;
}

nextButton.addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % Math.ceil(cards.length / itemsToShow);
    updateSlider();
});

prevButton.addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + Math.ceil(cards.length / itemsToShow)) % Math.ceil(cards.length / itemsToShow);
    updateSlider();
});
//фильтр
let currentContentId = null;

function toggleContent(contentId) {
    const contents = document.querySelectorAll('.filter-button');
    
    // Скрываем все блоки текста, если другой открыт
    contents.forEach(content => {
        if (content.id !== contentId) {
            content.style.display = 'none';
        }
    });
    
    const selectedContent = document.getElementById(contentId);
    
    // Если текущий блок открыт, закрываем его, иначе открываем
    if (selectedContent.style.display === 'block') {
        selectedContent.style.display = 'none';
        currentContentId = null;
    } else {
        selectedContent.style.display = 'block';
        currentContentId = contentId;
    }
}
