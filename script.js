const card = document.getElementById('tiltCard');

card.addEventListener('mousemove', (e) => {
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    const rotateX = ((y - rect.height / 2) / (rect.height / 2)) * -4.5;
    const rotateY = ((x - rect.width / 2) / (rect.width / 2)) * 4.5;
    card.style.transform = `translateY(-6px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
});

card.addEventListener('mouseleave', () => {
    card.style.transform = 'translateY(0) rotateX(0deg) rotateY(0deg)';
});

const category = document.getElementById('category');
const tickets = document.getElementById('tickets');
const liveTotal = document.getElementById('liveTotal');

function updatePrice() {
    const price = parseInt(category.options[category.selectedIndex].dataset.price, 10) || 300;
    const qty = Math.max(1, parseInt(tickets.value, 10) || 1);
    liveTotal.textContent = '₹' + (price * qty);
}

category.addEventListener('change', updatePrice);
tickets.addEventListener('input', updatePrice);
updatePrice();
