let slider = document.querySelector('.slider .list');
let items = document.querySelectorAll('.slider .list .item');
let next = document.getElementById('next');
let prev = document.getElementById('prev');
let dots = document.querySelectorAll('.slider .dots li');

let lengthItems = items.length - 1;
let active = 0;

// Next button click
next.onclick = function() {
    active = active + 1 <= lengthItems ? active + 1 : 0;
    reloadSlider();
};

// Previous button click
prev.onclick = function() {
    active = active - 1 >= 0 ? active - 1 : lengthItems;
    reloadSlider();
};

// Auto-slide every 3 seconds
let refreshInterval = setInterval(() => { next.click(); }, 3000);

function reloadSlider() {
    // Move slider to the active item
    slider.style.left = -items[active].offsetLeft + 'px';

    // Update active dot
    let lastActiveDot = document.querySelector('.slider .dots li.active');
    if (lastActiveDot) lastActiveDot.classList.remove('active');
    dots[active].classList.add('active');

    // Reset auto-slide interval
    clearInterval(refreshInterval);
    refreshInterval = setInterval(() => { next.click(); }, 3000);
}

// Dot click functionality
dots.forEach((li, key) => {
    li.addEventListener('click', () => {
        active = key;
        reloadSlider();
    });
});

// Handle window resize
window.onresize = function(event) {
    reloadSlider();
};

// Ensure all items are positioned correctly on load
window.onload = function() {
    reloadSlider();
};