let products = [];
let cart = JSON.parse(localStorage.getItem('bakery-cart')) || [];
const WHATSAPP_NUMBER = "639000000000"; // USER: Change this to your real number

// Initialize
async function init() {
    try {
        const response = await fetch('products.json');
        products = await response.json();
        renderCategories();
        renderProducts();
        updateUI();
    } catch (e) {
        console.error("Failed to load products", e);
    }
}

function renderCategories() {
    const categories = ['All Items', ...new Set(products.map(p => p.category))];
    const container = document.getElementById('categoryList');
    container.innerHTML = categories.map(cat => `
        <button onclick="filterCategory('${cat}')" class="flex-shrink-0 px-6 py-2.5 rounded-2xl text-sm font-bold transition-all shadow-sm ${cat === 'All Items' ? 'bg-bakery-600 text-white' : 'bg-white dark:bg-zinc-900'}">
            ${cat}
        </button>
    `).join('');
}

function renderProducts(filter = 'All Items') {
    const grid = document.getElementById('productGrid');
    const filtered = filter === 'All Items' ? products : products.filter(p => p.category === filter);
    
    grid.innerHTML = filtered.map(p => `
        <div class="card-premium overflow-hidden flex flex-col group transition-all hover:scale-[1.02]">
            <div class="relative h-32 md:h-40">
                <img src="${p.image}" class="w-full h-full object-cover" alt="${p.name}">
            </div>
            <div class="p-4 flex-1 flex flex-col justify-between">
                <div>
                    <span class="text-[8px] font-bold text-stone-400 uppercase tracking-widest">${p.category}</span>
                    <h3 class="text-stone-800 dark:text-stone-100 font-extrabold text-xs leading-tight mt-1 line-clamp-2">${p.name}</h3>
                    <p class="text-bakery-600 font-black text-sm mt-1 italic italic">₱${p.price.toFixed(2)}</p>
                </div>
                <button onclick="addToCart(${p.id})" class="mt-3 w-full py-2 bg-bakery-600 text-white text-[10px] font-black rounded-xl shadow-lg active:scale-90 transition-transform">
                    Add
                </button>
            </div>
        </div>
    `).join('');
}

function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    const item = cart.find(i => i.id === productId);
    
    if (item) {
        item.quantity++;
    } else {
        cart.push({ ...product, quantity: 1 });
    }
    
    saveCart();
    updateUI();
}

function saveCart() {
    localStorage.setItem('bakery-cart', JSON.stringify(cart));
}

function updateUI() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.getElementById('cartCount').textContent = count;
    
    // Render Items in Modal
    const container = document.getElementById('cartItems');
    if (cart.length === 0) {
        container.innerHTML = `<p class="text-center py-10 text-stone-400 italic">Your basket is empty...</p>`;
    } else {
        container.innerHTML = cart.map(item => `
            <div class="flex justify-between items-center bg-stone-50 dark:bg-zinc-800/50 p-4 rounded-2xl border border-stone-100 dark:border-zinc-800">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg bg-white overflow-hidden">
                        <img src="${item.image}" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h4 class="text-sm font-black italic">${item.name}</h4>
                        <p class="text-[10px] font-bold text-stone-400 italic">₱${item.price} each</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="changeQty(${item.id}, -1)" class="w-8 h-8 rounded-full bg-white dark:bg-zinc-800 border flex items-center justify-center font-bold text-stone-400">-</button>
                    <span class="font-black text-sm">${item.quantity}</span>
                    <button onclick="changeQty(${item.id}, 1)" class="w-8 h-8 rounded-full bg-bakery-600 text-white flex items-center justify-center font-bold">+</button>
                </div>
            </div>
        `).join('');
    }

    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    document.getElementById('cartTotal').textContent = `₱${total.toFixed(2)}`;
}

function changeQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (item) {
        item.quantity += delta;
        if (item.quantity <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
    }
    saveCart();
    updateUI();
}

function toggleCart() {
    const modal = document.getElementById('cartModal');
    modal.classList.toggle('hidden');
}

document.getElementById('cartBtn').addEventListener('click', toggleCart);

function checkout() {
    const name = document.getElementById('custName').value;
    const addr = document.getElementById('custAddress').value;
    
    if (!name || !addr) {
        alert("Please provide your name and address for delivery!");
        return;
    }
    
    if (cart.length === 0) {
        alert("Your basket is empty!");
        return;
    }

    let message = `*NEW ORDER - LOWER BALA BAKERY*\n\n`;
    message += `*Customer:* ${name}\n`;
    message += `*Address:* ${addr}\n\n`;
    message += `*Items:*\n`;
    
    cart.forEach(item => {
        message += `• ${item.quantity}x ${item.name} (₱${item.price * item.quantity})\n`;
    });
    
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    message += `\n*TOTAL: ₱${total.toFixed(2)}*`;
    
    const encoded = encodeURIComponent(message);
    window.open(`https://wa.me/${WHATSAPP_NUMBER}?text=${encoded}`);
}

init();
