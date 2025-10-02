/* Lista de productos */
    const products = [
        {
            id: 1,
            name: "Ventilador Inteligente",
            description: "Controla la frescura de tu espacio desde cualquier lugar de tu hogar con solo un clic.",
            price: 140000,
            image: "img/Captura de pantalla 2025-09-11 155434.png"
        },
        {
            id: 2,
            name: "Programa Inteligente",
            description: "Un programa diseñado para brindarte control total y comodidad, gestionando tu sistema de ventilación desde una sola web",
            price: 70000,
            image: "img/arduino.webp"
        }
    ];

    let cart = []; // Carrito vacío

    /* Cargar productos en la grid */
    function loadProducts() {
        const grid = document.getElementById('productsGrid');
        grid.innerHTML = products.map(product => `
            <div class="product-card">
                <div class="product-image">
                    <img src="${product.image}" alt="${product.name}" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div class="product-info">
                    <h3 class="product-name">${product.name}</h3>
                    <p class="product-description">${product.description}</p>
                    <div class="product-price">$${product.price}</div>
                    <button class="add-to-cart" onclick="addToCart(${product.id}, this)">
                        Añadir al Carrito
                    </button>
                </div>
            </div>
        `).join('');
    }

    /* Añadir producto al carrito */
    function addToCart(productId, buttonElement) {
        const product = products.find(p => p.id === productId);
        const existingItem = cart.find(item => item.id === productId);

        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({...product, quantity: 1});
        }

        updateCartUI();

        // Feedback visual en el botón
        const originalText = buttonElement.textContent;
        buttonElement.textContent = '✓ Añadido';
        buttonElement.style.background = 'linear-gradient(135deg, #2ed573, #1dd1a1)';
        setTimeout(() => {
            buttonElement.textContent = originalText;
            buttonElement.style.background = '';
        }, 1000);
    }

    /* Actualizar contador carrito */
    function updateCartUI() {
        const cartCount = document.getElementById('cartCount');
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
        updateCartModal();
    }

    /* Mostrar productos en el modal */
    function updateCartModal() {
        const cartItems = document.getElementById('cartItems');
        const cartTotal = document.getElementById('cartTotal');

        if (cart.length === 0) {
            cartItems.innerHTML = '<p style="text-align: center; color: #666;">Tu carrito está vacío</p>';
            cartTotal.textContent = '0';
            return;
        }

        cartItems.innerHTML = cart.map(item => `
            <div class="cart-item">
                <div>
                    <strong>${item.name}</strong><br>
                    <small>Cantidad: ${item.quantity}</small>
                </div>
                <div>
                    <strong>$${item.price * item.quantity}</strong>
                    <button onclick="removeFromCart(${item.id})" style="margin-left: 10px; background: #ff4757; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer;">✕</button>
                </div>
            </div>
        `).join('');

        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        cartTotal.textContent = total;
    }

    /* Quitar producto */
    function removeFromCart(productId) {
        cart = cart.filter(item => item.id !== productId);
        updateCartUI();
    }

    /* Mostrar/ocultar carrito */
    function toggleCart() {
        const modal = document.getElementById('cartModal');
        modal.style.display = modal.style.display === 'block' ? 'none' : 'block';
    }

    /* Simular pago */
    function checkout() {
        if (cart.length === 0) {
            alert('Tu carrito está vacío');
            return;
        }

        fetch("carrrito.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(cart)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("✅ Compra realizada con éxito. Total: $" + data.total);
                cart = [];
                updateCartUI();
                toggleCart();
            } else {
                alert("❌ Error al procesar la compra: " + data.message);
            }
        })
        .catch(err => {
            console.error("Error:", err);
            alert("⚠️ Error de conexión con el servidor");
        });
    }

    /* Scroll hacia productos */
    function scrollToProducts() {
        document.getElementById('productos').scrollIntoView({ behavior: 'smooth' });
    }

    /* Cambia navbar con scroll */
    window.addEventListener('scroll', () => {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    /* Cierra modal si se hace click fuera */
    window.addEventListener('click', (e) => {
        const modal = document.getElementById('cartModal');
        if (e.target === modal) {
            toggleCart();
        }
    });

    /* Redirigir a otra página (ventilador.php) */
    function goToVentilador() {
        window.location.href = "ventilador.php";
    }

    /* Inicializar productos al cargar */
    document.addEventListener('DOMContentLoaded', () => {
        loadProducts();
    });