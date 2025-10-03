const API_URL = "http://localhost/api_php_comercial/controller/";

document.addEventListener('DOMContentLoaded', () => {
    loadProveedores();
});

document.getElementById('back-to-proveedores').addEventListener('click', () => {
    document.getElementById('products-list').style.display = 'none';
    document.getElementById('proveedores-list').style.display = 'block';
});

// Cargar proveedores (antes categorías)
async function loadProveedores() {
    const container = document.getElementById('proveedores-container');
    container.innerHTML = "Cargando proveedores...";

    try {
        const response = await fetch(`${API_URL}Proveedores.php?op=GetAll`);
        const proveedores = await response.json();
        container.innerHTML = ""; // limpiar el mensaje de carga

        if (proveedores.length > 0) {
            proveedores.forEach(prov => {
                const li = document.createElement('li');
                li.classList.add('proveedor-item');
                li.textContent = prov.nombres;
                li.onclick =() => loadProducts(prov.id_proveedor, prov.nombres);
                container.appendChild(li);
            });
        } else {
            container.innerHTML = "<p>No se encontraron proveedores.</p>";
        }

    } catch (error) {
        console.error('Error al cargar los proveedores:', error);
        container.innerHTML = "<p>Error al cargar los proveedores. Inténtelo de nuevo más tarde.</p>";
    }
}

// Cargar productos de un proveedor
async function loadProducts(provId, provNom) {
    const productsContainer = document.getElementById('products-container');
    const productsTitle = document.getElementById('products-list').querySelector('h2');

    document.getElementById('proveedores-list').style.display = 'none';
    document.getElementById('products-list').style.display = 'block';
    productsTitle.textContent = `Productos de: ${provNom}`;
    productsContainer.innerHTML = "Cargando productos...";

    try {
        const response = await fetch(`${API_URL}producto.php?op=GetxProveedor`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_proveedor: provId })
        });
        const products = await response.json();
        productsContainer.innerHTML = '';

        if (products.length > 0) {
            products.forEach(prod => {
                const card = document.createElement('div');
                card.classList.add('product-card');
                card.innerHTML = `
                    <h3>${prod.marca}</h3>
                    <p><strong>Modelo:</strong> ${prod.modelo}</p>
                    <p><strong>Talla:</strong> ${prod.talla}</p>
                `;
                productsContainer.appendChild(card);
            });
        } else {
            productsContainer.innerHTML = '<p>No se encontraron productos para este proveedor.</p>';
        }
    } catch (error) {
        console.error('Error al cargar los productos:', error);
        productsContainer.innerHTML = '<p>Error al cargar los productos. Inténtelo de nuevo más tarde.</p>';
    }
}
