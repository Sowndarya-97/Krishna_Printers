//hero
// ==========================
// HERO SLIDER
// ==========================

const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.dot');

const prevBtn = document.querySelector('.hero-prev');
const nextBtn = document.querySelector('.hero-next');

let current = 0;
let autoSlide;

// show slide
function showSlide(index){

    slides.forEach(slide =>
        slide.classList.remove('active'));

    dots.forEach(dot =>
        dot.classList.remove('active'));

    slides[index].classList.add('active');
    dots[index].classList.add('active');
}

// next
function nextSlide(){

    current++;

    if(current >= slides.length){
        current = 0;
    }

    showSlide(current);
}

// prev
function prevSlide(){

    current--;

    if(current < 0){
        current = slides.length - 1;
    }

    showSlide(current);
}

// buttons
nextBtn.addEventListener('click', () => {
    nextSlide();
    resetAuto();
});

prevBtn.addEventListener('click', () => {
    prevSlide();
    resetAuto();
});

// dots
dots.forEach((dot,index)=>{

    dot.addEventListener('click',()=>{

        current = index;

        showSlide(current);

        resetAuto();
    });

});

// auto slider
function startAuto(){

    autoSlide = setInterval(() => {

        nextSlide();

    }, 5000);
}

function resetAuto(){

    clearInterval(autoSlide);

    startAuto();
}

showSlide(current);
startAuto();



//section 4
// FAQ TOGGLE

const faqItems = document.querySelectorAll(".faq-item");

faqItems.forEach((item) => {

    const question = item.querySelector(".faq-question");
    const answer = item.querySelector(".faq-answer");
    const icon = item.querySelector(".faq-icon");

    question.addEventListener("click", () => {

        // Toggle answer

        if (answer.style.display === "block") {

            answer.style.display = "none";
            icon.innerHTML = "+";

        } else {

            answer.style.display = "block";
            icon.innerHTML = "−";

        }

    });

});