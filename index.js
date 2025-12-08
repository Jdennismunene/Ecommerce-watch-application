//Toggle for responsiveness
const menuBtn = document.querySelector(".menu-btn");

const navMenu = document.querySelector(".navbar")

const toggleBtn = document.getElementById("toggleMode");

const body = document.body;


//dark mode toggle
toggleBtn.addEventListener('click', () => {
    body.classList.toggle('dark-mode');
    body.classList.toggle('light-mode');

    if(body.classList.contains('dark-mode')) {
        toggleBtn.classList.remove('bxs-moon-star');
        toggleBtn.classList.add('bxs-sun');
    } else {
        toggleBtn.classList.remove('bxs-sun');
        toggleBtn.classList.add('bxs-moon-star');
    }
})

menuBtn.addEventListener('click', () => {
    menuBtn.classList.toggle("active");
    navMenu.classList.toggle("active");
});

//slider navigation.
const btns = document.querySelectorAll('.nav-btn');
const slides = document.querySelectorAll('.video-slide');

const contents = document.querySelectorAll('.content');

var slideNav = function(manual){
    btns.forEach((btn) => {
        btn.classList.remove("active")
    });
    slides.forEach((slide) => {
        slide.classList.remove("active")
    })
    contents.forEach((content) => {
        content.classList.remove("active")
    })
    btns[manual].classList.add("active");
    slides[manual].classList.add("active");
    contents[manual].classList.add("active");
}

btns.forEach((btn, i) => {
    btn.addEventListener('click', () => {
        slideNav(i);
    })
})

let current = 0;
setInterval(() => {
    current = (current + 1) % slides.length;
    slideNav(current);
}, 5000)

//testimonial-navgation
const testimonialSlides = document.querySelectorAll('.details2-img');
const nextBtn = document.getElementById('next-Btn');
const prevBtn = document.getElementById('prev-Btn');
let currentSlide = 0;

function showTestimonialSlide(index) {
    testimonialSlides.forEach((testimonialSlide) => testimonialSlide.classList.remove('active'));
    testimonialSlides[index].classList.add('active');  
}

nextBtn.addEventListener('click', () => {
    currentSlide = (currentSlide + 1) % testimonialSlides.length;
    showTestimonialSlide(currentSlide);
});

prevBtn.addEventListener('click', () => {
    currentSlide = (currentSlide - 1 + testimonialSlides.length) % testimonialSlides.length;
    showTestimonialSlide(currentSlide);
});

// Initialize the first testimonial slide as active
showTestimonialSlide(currentSlide);

setInterval(() => {
    currentSlide = (currentSlide + 1) % testimonialSlides.length;
    showTestimonialSlide(currentSlide);
}, 10000);

document.querySelectorAll(".add-to-cart").forEach(btn => {
    btn.addEventListener("click", () => {

        fetch("check_login.php")
        .then(res => res.json())
        .then(data => {

            if (!data.logged_in) {
                showToast("Please sign up or log in to add items to cart!");
                return;
            }

            // Redirect to cart add page
            window.location.href = "add_to_cart.php?id=" + btn.dataset.productId;

        });

    });
});


document.querySelectorAll(".add-to-fav").forEach(btn => {
    btn.addEventListener("click", () => {

        fetch("check_login.php")
        .then(res => res.json())
        .then(data => {

            if (!data.logged_in) {
                showToast("Please create an account to save favorites!");
                return;
            }

            window.location.href = "add_to_favorite.php?id=" + btn.dataset.productId;

        });

    });
});


function showToast(msg){
    alert(msg);  // replace with your custom toast UI
}

function showToast(message) {
    const toast = document.getElementById("toast");
    toast.innerText = message;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 2500);
}


