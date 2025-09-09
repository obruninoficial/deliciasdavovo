// Estado da aplicação
let currentPage = 'home';
let cart = [];

// Itens do menu
const menuItems = [
    {
        id: '1',
        name: 'Bolo',
        price: 25.00,
        image: 'https://images.unsplash.com/photo-1664681339903-38c50a930116?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxiaXJ0aGRheSUyMGNha2UlMjBkZXNzZXJ0fGVufDF8fHx8MTc1NjY5MTY4MXww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'
    },
    {
        id: '2',
        name: 'Torta',
        price: 90.00,
        image: 'https://images.unsplash.com/photo-1588412726439-c4b579e96000?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaG9jb2xhdGUlMjBwaWUlMjBwYXN0cnl8ZW58MXx8fHwxNzU2NjkxNjg0fDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'
    },
    {
        id: '3',
        name: 'Brigadeiro',
        price: 4.00,
        image: 'https://images.unsplash.com/photo-1729875749042-695a49842f6e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaG9jb2xhdGUlMjBicmlnYWRlaXJvJTIwdHJ1ZmZsZXxlbnwxfHx8fDE3NTY2OTE2ODZ8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'
    },
    {
        id: '4',
        name: 'Cookie',
        price: 3.50,
        image: 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaG9jb2xhdGUlMjBjaGlwJTIwY29va2llc3xlbnwxfHx8fDE3NTY2NTEwNDl8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral'
    }
];

// Funções de navegação
function showPage(page) {
    // Esconder todas as páginas
    const pages = document.querySelectorAll('.page');
    pages.forEach(p => p.classList.remove('active'));
    
    // Mostrar página selecionada
    const targetPage = document.getElementById(page + '-page');
    if (targetPage) {
        targetPage.classList.add('active');
        currentPage = page;
        
        // Atualizar conteúdo específico da página
        if (page === 'cardapio') {
            renderMenu();
        } else if (page === 'carrinho') {
            renderCart();
        }
    }
}

// Funções do carrinho
function getTotalPrice() {
    return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
}

function addToCart(menuItem) {
    const existingItem = cart.find(item => item.id === menuItem.id);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ ...menuItem, quantity: 1 });
    }
    updateCartDisplay();
    renderMenu(); // Re-renderizar menu para atualizar quantidades
}

function removeFromCart(menuItemId) {
    const existingItem = cart.find(item => item.id === menuItemId);
    if (existingItem) {
        if (existingItem.quantity > 1) {
            existingItem.quantity -= 1;
        } else {
            cart = cart.filter(item => item.id !== menuItemId);
        }
    }
    updateCartDisplay();
    renderMenu(); // Re-renderizar menu para atualizar quantidades
}

function getItemQuantity(menuItemId) {
    const item = cart.find(item => item.id === menuItemId);
    return item ? item.quantity : 0;
}

function updateCartDisplay() {
    const cartButton = document.getElementById('cart-button');
    const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
    
    if (totalItems > 0) {
        cartButton.style.display = 'block';
        cartButton.textContent = `Ver Carrinho (${totalItems})`;
    } else {
        cartButton.style.display = 'none';
    }
}

function finalizarPedido() {
    // Enviar pedido via AJAX para processar-pedido.php
    const pedidoData = {
        items: cart,
        total: getTotalPrice(),
        timestamp: new Date().toISOString()
    };

    // Simular envio do pedido
    fetch('processar-pedido.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(pedidoData)
    })
    .then(response => response.json())
    .then(data => {
        console.log('Pedido enviado:', data);
    })
    .catch(error => {
        console.log('Erro simulado - pedido processado localmente:', error);
    });

    // Limpar carrinho e ir para página de agradecimento
    cart = [];
    showPage('agradecimento');
}

// Renderização do menu
function renderMenu() {
    const menuGrid = document.getElementById('menu-grid');
    menuGrid.innerHTML = '';
    
    menuItems.forEach(item => {
        const quantity = getItemQuantity(item.id);
        
        const menuItemDiv = document.createElement('div');
        menuItemDiv.className = 'menu-item';
        
        const quantityControls = quantity === 0 
            ? `<button class="btn btn-sm btn-primary" onclick="addToCart(${JSON.stringify(item).replace(/"/g, '&quot;')})">Adicionar</button>`
            : `
                <div class="quantity-controls">
                    <button class="quantity-btn" onclick="removeFromCart('${item.id}')">-</button>
                    <span class="quantity-display">${quantity}</span>
                    <button class="quantity-btn add" onclick="addToCart(${JSON.stringify(item).replace(/"/g, '&quot;')})">+</button>
                </div>
            `;
        
        menuItemDiv.innerHTML = `
            <img src="${item.image}" alt="${item.name}">
            <div class="menu-item-name">${item.name}</div>
            <div class="menu-item-price">R$ ${item.price.toFixed(2).replace('.', ',')}</div>
            ${quantityControls}
        `;
        
        menuGrid.appendChild(menuItemDiv);
    });
}

// Renderização do carrinho
function renderCart() {
    const cartEmpty = document.getElementById('cart-empty');
    const cartItems = document.getElementById('cart-items');
    const cartList = document.getElementById('cart-list');
    const totalPrice = document.getElementById('total-price');
    
    if (cart.length === 0) {
        cartEmpty.style.display = 'block';
        cartItems.style.display = 'none';
    } else {
        cartEmpty.style.display = 'none';
        cartItems.style.display = 'block';
        
        // Renderizar itens do carrinho
        cartList.innerHTML = '';
        cart.forEach(item => {
            const cartItemDiv = document.createElement('div');
            cartItemDiv.className = 'cart-item';
            cartItemDiv.innerHTML = `
                <span>${item.name} (${item.quantity}x)</span>
                <span>R$ ${(item.price * item.quantity).toFixed(2).replace('.', ',')}</span>
            `;
            cartList.appendChild(cartItemDiv);
        });
        
        // Atualizar total
        totalPrice.textContent = `R$ ${getTotalPrice().toFixed(2).replace('.', ',')}`;
    }
}

// Funções de contato
function openWhatsApp() {
    const message = encodeURIComponent("Olá! Gostaria de fazer um pedido na Delícias da Vovó!");
    window.open(`https://wa.me/5511999999999?text=${message}`, '_blank');
}

function openInstagram() {
    window.open('https://instagram.com/deliciasdavovo', '_blank');
}

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    // Mostrar página inicial
    showPage('home');
    
    // Atualizar display do carrinho
    updateCartDisplay();
    
    // Adicionar classe de fade-in às páginas
    const pages = document.querySelectorAll('.page');
    pages.forEach(page => {
        page.classList.add('fade-in');
    });
});

// Adicionar suporte para navegação pelo histórico do navegador
window.addEventListener('popstate', function(event) {
    if (event.state && event.state.page) {
        showPage(event.state.page);
    }
});

// Atualizar URL quando navegar
function showPage(page) {
    // Esconder todas as páginas
    const pages = document.querySelectorAll('.page');
    pages.forEach(p => p.classList.remove('active'));
    
    // Mostrar página selecionada
    const targetPage = document.getElementById(page + '-page');
    if (targetPage) {
        targetPage.classList.add('active');
        currentPage = page;
        
        // Atualizar URL sem recarregar
        history.pushState({page: page}, '', `#${page}`);
        
        // Atualizar conteúdo específico da página
        if (page === 'cardapio') {
            renderMenu();
        } else if (page === 'carrinho') {
            renderCart();
        }
    }
}

// Verificar URL inicial
window.addEventListener('DOMContentLoaded', function() {
    const hash = window.location.hash.substring(1);
    if (hash && document.getElementById(hash + '-page')) {
        showPage(hash);
    } else {
        showPage('home');
    }
});