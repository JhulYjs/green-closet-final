// resources/js/carrito.js
console.log("✅ Carrito.js: Listo para vender");

// 1. Función de Alerta
function showCustomAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    const isSuccess = type === 'success';
    const bgColor = isSuccess ? '#ecfdf5' : '#fef2f2';
    const borderColor = isSuccess ? '#10b981' : '#ef4444';
    const textColor = isSuccess ? '#065f46' : '#991b1b';
    const icon = isSuccess ? '✅' : '⚠️';

    alertDiv.style.cssText = `
        position: fixed; top: 20px; right: 20px; z-index: 2147483647;
        background-color: ${bgColor}; color: ${textColor};
        border-left: 5px solid ${borderColor}; padding: 16px 20px;
        border-radius: 8px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        display: flex; align-items: center; gap: 12px; min-width: 300px;
        transform: translateX(120%); transition: transform 0.4s ease-out;
        font-family: sans-serif;
    `;

    alertDiv.innerHTML = `
        <span style="font-size: 1.2rem;">${icon}</span>
        <div style="flex: 1;">
            <p style="margin: 0; font-weight: bold; font-size: 0.85rem; text-transform: uppercase;">${isSuccess ? 'Éxito' : 'Error'}</p>
            <p style="margin: 4px 0 0 0; font-size: 0.95rem;">${message}</p>
        </div>
    `;

    document.body.appendChild(alertDiv);
    requestAnimationFrame(() => alertDiv.style.transform = 'translateX(0)');
    setTimeout(() => {
        alertDiv.style.transform = 'translateX(120%)';
        setTimeout(() => alertDiv.remove(), 400);
    }, 4000);
}

document.addEventListener("DOMContentLoaded", () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const cartOverlay = document.getElementById('cart-overlay');
    const cartPanel = document.getElementById('cart-panel');
    const cartCountIndicator = document.getElementById('cart-count-indicator');

    // --- Lógica Visual ---
    window.openSideCart = function () {
        if (!cartOverlay || !cartPanel) return;
        cartOverlay.classList.remove('hidden');
        requestAnimationFrame(() => {
            cartOverlay.classList.remove('opacity-0');
            cartPanel.classList.remove('translate-x-full');
        });
        fetchCartItems();
    };

    window.closeSideCart = function () {
        if (!cartOverlay || !cartPanel) return;
        cartOverlay.classList.add('opacity-0');
        cartPanel.classList.add('translate-x-full');
        setTimeout(() => cartOverlay.classList.add('hidden'), 300);
    };

    // --- DELEGACIÓN DE EVENTOS (Aquí estaba el fallo) ---
    document.body.addEventListener('click', (event) => {

        // 1. Abrir carrito
        const openBtn = event.target.closest('.open-cart-trigger') || event.target.closest('#open-cart-button');
        if (openBtn) {
            event.preventDefault();
            window.openSideCart();
            return;
        }

        // 2. Cerrar carrito
        if (event.target === cartOverlay || event.target.closest('#close-cart-button')) {
            window.closeSideCart();
            return;
        }

        // 3. Agregar al carrito
        const addBtn = event.target.closest('.add-to-cart-btn');
        if (addBtn) {
            event.preventDefault();
            addToCart(addBtn);
            return;
        }

        // 4. Eliminar item
        const removeBtn = event.target.closest('.remove-from-cart-btn');
        if (removeBtn) {
            event.preventDefault();
            removeFromCart(removeBtn.dataset.id);
            return;
        }

        // 5. ¡ESTO FALTABA! Botón "Finalizar Compra"
        const checkoutBtn = event.target.closest('#go-to-checkout-from-cart');
        if (checkoutBtn) {
            event.preventDefault();
            // Redirigir a la página de checkout
            window.location.href = '/checkout';
            return;
        }
    });

    // --- Funciones AJAX ---
    async function fetchCartItems() {
        const container = document.getElementById('cart-items-container');
        if (!csrfToken) return;

        try {
            const response = await fetch('/carrito', {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            });

            if (response.ok) {
                const data = await response.json();
                // Manejo flexible de la respuesta (array u objeto)
                let items = [];
                if (Array.isArray(data)) items = data;
                else if (data.carrito) items = data.carrito;

                updateCartUI(items);
            }
        } catch (e) {
            console.error(e);
        }
    }

    async function addToCart(button) {
        if (button.disabled) return;
        const originalHtml = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '⏳';

        let productId = button.dataset.id;
        if (!productId) {
            const card = button.closest('[data-id]');
            if (card) productId = card.dataset.id;
        }

        try {
            const response = await fetch(`/carrito/add/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await response.json();

            if (response.ok) {
                showCustomAlert('¡Agregado al carrito!');
                fetchCartItems();
                button.innerHTML = '✔';
                button.classList.add('bg-green-700');
            } else {
                if (response.status === 401) window.location.href = '/login';
                else showCustomAlert(data.message || 'Error', 'error');
            }
        } catch (e) {
            showCustomAlert('Error de conexión', 'error');
        } finally {
            setTimeout(() => {
                button.disabled = false;
                button.innerHTML = originalHtml;
                button.classList.remove('bg-green-700');
            }, 1500);
        }
    }

    async function removeFromCart(productId) {
        try {
            await fetch(`/carrito/remove/${productId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
            fetchCartItems();
        } catch (e) { console.error(e); }
    }

    function updateCartUI(items) {
        // Contadores
        const count = items.length;
        if (cartCountIndicator) {
            cartCountIndicator.textContent = count;
            cartCountIndicator.classList.toggle('hidden', count === 0);
        }
        document.querySelectorAll('.cart-count-badge').forEach(el => {
            el.textContent = count;
            el.classList.toggle('hidden', count === 0);
        });

        // Lista
        const container = document.getElementById('cart-items-container');
        if (!container) return;

        if (count === 0) {
            container.innerHTML = `<div class="h-full flex flex-col items-center justify-center text-gray-500"><p>Carrito vacío</p></div>`;
            document.getElementById('cart-total-amount').textContent = 'S/0.00';
            return;
        }

        let html = '<div class="space-y-4">';
        let total = 0;

        items.forEach(item => {
            const price = parseFloat(item.precio_final || item.precio);
            const qty = item.pivot ? item.pivot.cantidad : 1;
            total += price * qty;

            let img = item.imagen_url || '';
            if (img && !img.startsWith('http')) {
                img = img.replace('public/', '').replace('storage/', '');
                img = `/storage/${img}`;
            }
            if (!img) img = '/images/placeholder.png';

            html += `
                <div class="flex items-center gap-4 bg-white p-3 rounded-lg border">
                    <img src="${img}" class="w-16 h-16 object-cover rounded bg-gray-100" onerror="this.src='/images/placeholder.png'">
                    <div class="flex-1">
                        <h4 class="text-sm font-bold text-gray-800 line-clamp-1">${item.nombre}</h4>
                        <p class="text-xs text-gray-500">Cant: ${qty}</p>
                        <p class="text-sm font-bold text-green-600">S/${price.toFixed(2)}</p>
                    </div>
                    <button class="remove-from-cart-btn text-red-400 hover:text-red-600" data-id="${item.id}">✕</button>
                </div>
            `;
        });
        html += '</div>';

        container.innerHTML = html;

        const totalEl = document.getElementById('cart-total-amount');
        if (totalEl) totalEl.textContent = `S/${total.toFixed(2)}`;
    }

    fetchCartItems();
});