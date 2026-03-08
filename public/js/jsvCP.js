/*****************************************************************
 * jsvCP.js  –  Catálogo y carrito de compras
 * Versión con correcciones:  ❱  normalizar id a Number
 *****************************************************************/

// ---------------- Variables globales -----------------
let productosOriginales = [];      // Se cargan desde la BD
let productosFiltrados  = [];
let paginaActual        = 1;
const productosPorPagina = 6;

let carrito = JSON.parse(localStorage.getItem('carritoFarmacia')) || [];

let categoriaActual      = 'todos';
let terminoBusquedaActual = '';

/* ---------------- Inicializar ---------------- */
document.addEventListener('DOMContentLoaded', () => {
    cargarProductos();
    actualizarContadorCarrito();
});

/* ====================================================
 * 1. Cargar productos desde el backend
 * ==================================================== */
async function cargarProductos() {
    try {
        const res = await fetch('../model/mProductos.php');
        if (!res.ok) throw new Error('HTTP ' + res.status);

        /* 🔧 NORMALIZAR TIPOS UNA SOLA VEZ
           - id, precio, stock_actual como Number */
        productosOriginales = (await res.json()).map(p => ({
            ...p,
            id : Number(p.id),
            precio      : Number(p.precio),
            stock_actual: Number(p.stock_actual),
            descuento   :Number(p.descuento)/100
        }));

        if (productosOriginales.length === 0) {
            document.getElementById('listaProductos').innerHTML =
                '<div class="cargando">No hay productos disponibles.</div>';
            document.getElementById('paginacion').style.display = 'none';
            return;
        }

        productosFiltrados = [...productosOriginales];
        paginaActual = 1;
        mostrarProductos();
        actualizarPaginacion();

        // Activar botón "Todos"
        document
            .querySelector('.filtro-categoria[onclick*="filtrarCategoria(event,\'todos\')"]')
            ?.classList.add('activo');

    } catch (e) {
        console.error('Error al cargar productos:', e);
        mostrarNotificacion('Error al cargar productos', 'error');
    }
}

/* ====================================================
 * 2. Mostrar productos paginados
 * ==================================================== */
function mostrarProductos() {
    const inicio = (paginaActual - 1) * productosPorPagina;
    const fin    =  inicio + productosPorPagina;
    const productosAPaginar = productosFiltrados.slice(inicio, fin);

    const lista = document.getElementById('listaProductos');
    lista.innerHTML = '';

    if (productosAPaginar.length === 0) {
        lista.innerHTML = '<div class="cargando">No se encontraron productos.</div>';
        document.getElementById('paginacion').style.display = 'none';
        return;
    }

    lista.innerHTML = productosAPaginar.map(p => {
        const estadoStock = getEstadoStock(p.stock_actual);
        const textoStock  = getTextoStock(p.stock_actual);
        return `
            <div class="tarjeta-producto">
                <div class="producto-imagen ${p.imagen ? '' : 'sin-imagen'}">
                    ${p.imagen ? `<img src="${p.imagen}" alt="${p.nombre}">` : ''}
                </div>
                <div class="producto-info">
                    <div class="producto-categoria">${p.tipo_clasificacion}</div>
                    <h3 class="producto-nombre">${p.nombre}</h3>
                    <div class="producto-precio">$${p.precio.toFixed(2)}</div>
                    <div class="producto-descuento">Descuento: ${(p.descuento*100).toFixed(2)}%</div>
                    <div class="producto-stock">
                        <span class="stock-indicador ${estadoStock}"></span>
                        ${textoStock}
                    </div>
                    <button class="boton-carrito"
                            onclick="agregarAlCarrito(${p.id})"
                            ${p.stock_actual === 0 ? 'disabled' : ''}>
                        <i class="fas fa-shopping-cart"></i>
                        <span>${p.stock_actual === 0 ? 'Agotado' : 'Añadir al Carrito'}</span>
                    </button>
                </div>
            </div>`;
    }).join('');

    document.getElementById('paginacion').style.display = 'flex';
    actualizarPaginacion();
}

/* ====================================================
 * 3. Filtros, búsqueda y paginación
 * ==================================================== */
function filtrarCategoria(event, categoria) {
    document.querySelectorAll('.filtro-categoria').forEach(b => b.classList.remove('activo'));
    event.target.classList.add('activo');
    categoriaActual = categoria;
    aplicarFiltros();
}

function buscarProductos() {
    terminoBusquedaActual = document.getElementById('buscarProducto').value.toLowerCase();
    aplicarFiltros();
}

function aplicarFiltros() {
    productosFiltrados = productosOriginales.filter(p => {
        const okCat = categoriaActual === 'todos' || p.tipo_clasificacion === categoriaActual;
        const okBus = !terminoBusquedaActual || p.nombre.toLowerCase().includes(terminoBusquedaActual);
        return okCat && okBus;
    });
    paginaActual = 1;
    mostrarProductos();
    actualizarPaginacion();
}

/* ---------------- Paginación ---------------- */
function paginaAnterior() {
    if (paginaActual > 1) { paginaActual--; mostrarProductos(); }
}
function paginaSiguiente() {
    const totalPag = Math.ceil(productosFiltrados.length / productosPorPagina);
    if (paginaActual < totalPag) { paginaActual++; mostrarProductos(); }
}
function actualizarPaginacion() {
    const totalPag = Math.ceil(productosFiltrados.length / productosPorPagina) || 1;
    document.getElementById('infoPaginacion').textContent = `Página ${paginaActual} de ${totalPag}`;
    document.querySelector('.paginacion .boton:first-child').disabled = paginaActual === 1;
    document.querySelector('.paginacion .boton:last-child').disabled  = paginaActual === totalPag;
}

/* ====================================================
 * 4. Utilidades de stock
 * ==================================================== */
const getEstadoStock = s => (s === 0 ? 'stock-agotado' : s <= 10 ? 'stock-bajo' : 'stock-disponible');
const getTextoStock  = s => (s === 0 ? 'Agotado'      : s <= 10 ? `Stock bajo (${s})` : `Disponible (${s})`);

/* ====================================================
 * 5. Carrito de compras
 * ==================================================== */
function agregarAlCarrito(idProducto) {
    const producto = productosOriginales.find(p => p.id === idProducto);
    if (!producto) { mostrarNotificacion('Producto no encontrado','error'); return; }
    if (producto.stock_actual === 0) { mostrarNotificacion('Producto agotado','advertencia'); return; }

    const item = carrito.find(i => i.id === idProducto);
    if (item) {
        if (item.cantidad < producto.stock_actual) {
            item.cantidad++;
            mostrarNotificacion('Cantidad actualizada','info');
        } else {
            mostrarNotificacion('Sin stock suficiente','advertencia');
        }
    } else {
        carrito.push({
            id : idProducto,
            nombre      : producto.nombre,
            precio      : producto.precio,
            cantidad    : 1,
            imagen      : producto.imagen,
            descuento   :producto.descuento || 0
        });
        mostrarNotificacion('Producto añadido');
    }
    guardarCarrito();
    actualizarContadorCarrito();
}

function cambiarCantidad(idProducto, delta) {
    const item      = carrito.find(i => i.id === idProducto);
    const original  = productosOriginales.find(p => p.id === idProducto);
    if (!item || !original) return;

    const nuevaCant = item.cantidad + delta;
    if (nuevaCant <= 0) return eliminarDelCarrito(idProducto);
    if (nuevaCant > original.stock_actual) return mostrarNotificacion('Sin stock suficiente','advertencia');

    item.cantidad = nuevaCant;
    guardarCarrito();
    actualizarContadorCarrito();
    mostrarCarrito();
}

function eliminarDelCarrito(idProducto) {
    carrito = carrito.filter(i => i.id !== idProducto);
    guardarCarrito();
    mostrarCarrito();
    actualizarContadorCarrito();
}

function guardarCarrito() {
    localStorage.setItem('carritoFarmacia', JSON.stringify(carrito));
}

function actualizarContadorCarrito() {
    const total = carrito.reduce((t, i) => t + i.cantidad, 0);
    document.getElementById('contadorCarrito').textContent = total;
}

/* ---------------- Modal carrito ---------------- */
function mostrarCarrito() {
    const div = document.getElementById('productosCarrito');
    div.innerHTML = carrito.length === 0
        ? '<p class="carrito-vacio-mensaje">Tu carrito está vacío.</p>'
        : carrito.map(i => `
            <div class="item-carrito">
                <img src="${i.imagen || '../public/img/sin-imagen.webp'}" alt="${i.nombre}" class="item-carrito-imagen">
                <div class="item-info">
                    <div class="item-nombre">${i.nombre}</div>
                    <div class="item-precio">$${i.precio.toFixed(2)}</div>
                </div>
                <div class="item-controles">
                    <div class="control-cantidad">
                        <button onclick="cambiarCantidad(${i.id}, -1)">-</button>
                        <span>${i.cantidad}</span>
                        <button onclick="cambiarCantidad(${i.id}, 1)">+</button>
                    </div>
                    <button class="boton boton-peligro boton-pequeño"
                            onclick="eliminarDelCarrito(${i.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>`).join('');

    calcularTotales();
    document.getElementById('modalCarrito').classList.add('activo');
}
function cerrarCarrito() {
    document.getElementById('modalCarrito').classList.remove('activo');
}
document.getElementById('modalCarrito').addEventListener('click', e => {
    if (e.target === e.currentTarget) cerrarCarrito();
});

/* ---------------- Totales ---------------- */
function calcularTotales() {
    const subtotal = carrito.reduce((t,i) => t + i.precio * i.cantidad, 0);
    const descuentoTotal = carrito.reduce((t,i) => t+i.precio*i.cantidad*(i.descuento/100),0);
    const iva      = subtotal * 0.12;
    const total    = subtotal + iva;
    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    //document.getElementById('descuento').textContent = `- $${totalDescuento.toFixed(2)}`;
    document.getElementById('iva').textContent      = `$${iva.toFixed(2)}`;
    document.getElementById('total').textContent    = `$${total.toFixed(2)}`;
}

/* … resto de jsvCP.js … */

function procederPago() {
    if (carrito.length === 0) {
        mostrarNotificacion('El carrito está vacío','advertencia');
        return;
    }

    /* ① Guarda el carrito ya actualizado (por si el usuario recargara)
       ② Redirige a la página de checkout */
    localStorage.setItem('carritoFarmacia', JSON.stringify(carrito));
    window.location.href = "../view/checkout.html";        // ajusta la ruta si es distinta
}


/* ====================================================
 * 6. Notificaciones simples
 * ==================================================== */
function mostrarNotificacion(msg, tipo='exito') {
    const div  = document.createElement('div');
    div.className = `alerta alerta-${tipo}`;
    div.innerHTML = msg;
    Object.assign(div.style, {
        position:'fixed', top:'20px', right:'20px', zIndex:3000,
        padding:'10px 20px', borderRadius:'5px', boxShadow:'0 2px 10px rgba(0,0,0,.1)',
        opacity:'0', transition:'opacity .3s'
    });
    document.body.appendChild(div);
    requestAnimationFrame(()=> div.style.opacity = '1');
    setTimeout(()=> { div.style.opacity='0'; div.addEventListener('transitionend', () => div.remove()); }, 3000);
}