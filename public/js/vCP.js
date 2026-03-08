// Datos de ejemplo (en producción vendrían de la base de datos)
const productos = [
    {
        id_producto: 1,
        nombre: "Paracetamol 500mg",
        tipo_clasificacion: "OTC",
        precio: 2.50,
        stock_actual: 50,
        imagen: null
    },
    {
        id_producto: 2,
        nombre: "Ibuprofeno 400mg",
        tipo_clasificacion: "OTC",
        precio: 3.25,
        stock_actual: 5,
        imagen: null
    },
    {
        id_producto: 3,
        nombre: "Shampoo Anticaspa",
        tipo_clasificacion: "Higiene",
        precio: 8.75,
        stock_actual: 0,
        imagen: null
    },
    {
        id_producto: 4,
        nombre: "Crema Hidratante Facial",
        tipo_clasificacion: "Cosméticos",
        precio: 15.50,
        stock_actual: 25,
        imagen: null
    },
    {
        id_producto: 5,
        nombre: "Pañales Talla M",
        tipo_clasificacion: "Bebé",
        precio: 12.80,
        stock_actual: 15,
        imagen: null
    },
    {
        id_producto: 6,
        nombre: "Pasta Dental Whitening",
        tipo_clasificacion: "Salud Bucal",
        precio: 4.25,
        stock_actual: 30,
        imagen: null
    },
    {
        id_producto: 7,
        nombre: "Aspirina 100mg",
        tipo_clasificacion: "Con Receta",
        precio: 5.80,
        stock_actual: 20,
        imagen: null
    },
    {
        id_producto: 8,
        nombre: "Protector Solar SPF50",
        tipo_clasificacion: "Cosméticos",
        precio: 18.90,
        stock_actual: 12,
        imagen: null
    }
];

// Variables
let productosFiltrados = [...productos];
let paginaActual = 1;
const productosPorPagina = 6;
let carrito = [];
let categoriaActual = 'todos';

// Inicializar
document.addEventListener('DOMContentLoaded', function () {
    mostrarProductos();
    actualizarPaginacion();
});

// Mostrar productos
function mostrarProductos() {
    const inicio = (paginaActual - 1) * productosPorPagina;
    const fin = inicio + productosPorPagina;
    const productosAPaginar = productosFiltrados.slice(inicio, fin);

    const lista = document.getElementById('listaProductos');

    if (productosAPaginar.length === 0) {
        lista.innerHTML = '<div class="cargando">No se encontraron productos</div>';
        return;
    }

    lista.innerHTML = productosAPaginar.map(producto => `
                <div class="tarjeta-producto">
                    <div class="producto-imagen ${producto.imagen ? '' : 'sin-imagen'}">
                        ${producto.imagen ? `<img src="${producto.imagen}" alt="${producto.nombre}">` : ''}
                    </div>
                    <div class="producto-info">
                        <div class="producto-categoria">${producto.tipo_clasificacion}</div>
                        <h3 class="producto-nombre">${producto.nombre}</h3>
                        <div class="producto-precio">$${producto.precio.toFixed(2)}</div>
                        <div class="producto-stock">
                            <span class="stock-indicador ${getEstadoStock(producto.stock_actual)}"></span>
                            ${getTextoStock(producto.stock_actual)}
                        </div>
                        <button class="boton-carrito" onclick="agregarAlCarrito(${producto.id_producto})" 
                                ${producto.stock_actual === 0 ? 'disabled' : ''}>
                            <i class="fas fa-shopping-cart"></i> 
                            ${producto.stock_actual === 0 ? 'Agotado' : 'Añadir al Carrito'}
                        </button>
                    </div>
                </div>
            `).join('');
}

// Filtrar por categoría
function filtrarCategoria(categoria) {
    // Actualizar botón activo
    document.querySelectorAll('.filtro-categoria').forEach(btn => {
        btn.classList.remove('activo');
    });
    event.target.classList.add('activo');

    categoriaActual = categoria;
    aplicarFiltros();
}

// Buscar productos
function buscarProductos() {
    const termino = document.getElementById('buscarProducto').value.toLowerCase();
    aplicarFiltros(termino);
}

// Aplicar filtros
function aplicarFiltros(termino = '') {
    productosFiltrados = productos.filter(producto => {
        const coincideCategoria = categoriaActual === 'todos' || producto.tipo_clasificacion === categoriaActual;
        const coincideBusqueda = termino === '' || producto.nombre.toLowerCase().includes(termino);
        return coincideCategoria && coincideBusqueda;
    });

    paginaActual = 1;
    mostrarProductos();
    actualizarPaginacion();
}

// Paginación
function paginaAnterior() {
    if (paginaActual > 1) {
        paginaActual--;
        mostrarProductos();
        actualizarPaginacion();
    }
}

function paginaSiguiente() {
    const totalPaginas = Math.ceil(productosFiltrados.length / productosPorPagina);
    if (paginaActual < totalPaginas) {
        paginaActual++;
        mostrarProductos();
        actualizarPaginacion();
    }
}

function actualizarPaginacion() {
    const totalPaginas = Math.ceil(productosFiltrados.length / productosPorPagina);
    document.getElementById('infoPaginacion').textContent = `Página ${paginaActual} de ${totalPaginas}`;
}

// Funciones auxiliares para stock
function getEstadoStock(stock) {
    if (stock === 0) return 'stock-agotado';
    if (stock <= 10) return 'stock-bajo';
    return 'stock-disponible';
}

function getTextoStock(stock) {
    if (stock === 0) return 'Agotado';
    if (stock <= 10) return `Stock bajo (${stock})`;
    return `Disponible (${stock})`;
}

// Carrito
function agregarAlCarrito(idProducto) {
    const producto = productos.find(p => p.id_producto === idProducto);
    if (!producto || producto.stock_actual === 0) return;

    const itemExistente = carrito.find(item => item.id_producto === idProducto);

    if (itemExistente) {
        itemExistente.cantidad++;
    } else {
        carrito.push({
            id_producto: idProducto,
            nombre: producto.nombre,
            precio: producto.precio,
            cantidad: 1
        });
    }

    actualizarContadorCarrito();
    mostrarNotificacion('Producto añadido al carrito');
}

function actualizarContadorCarrito() {
    const contador = carrito.reduce((total, item) => total + item.cantidad, 0);
    document.getElementById('contadorCarrito').textContent = contador;
}

function mostrarCarrito() {
    const modal = document.getElementById('modalCarrito');
    const productosCarrito = document.getElementById('productosCarrito');

    if (carrito.length === 0) {
        productosCarrito.innerHTML = '<p>El carrito está vacío</p>';
    } else {
        productosCarrito.innerHTML = carrito.map(item => `
                    <div class="item-carrito">
                        <div class="item-info">
                            <div class="item-nombre">${item.nombre}</div>
                            <div class="item-precio">$${item.precio.toFixed(2)}</div>
                        </div>
                        <div class="item-controles">
                            <div class="control-cantidad">
                                <button onclick="cambiarCantidad(${item.id_producto}, -1)">-</button>
                                <span>${item.cantidad}</span>
                                <button onclick="cambiarCantidad(${item.id_producto}, 1)">+</button>
                            </div>
                            <button class="boton boton-peligro boton-pequeño" onclick="eliminarDelCarrito(${item.id_producto})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `).join('');
    }

    calcularTotales();
    modal.classList.add('activo');
}

function cerrarCarrito() {
    document.getElementById('modalCarrito').classList.remove('activo');
}

function cambiarCantidad(idProducto, cambio) {
    const item = carrito.find(item => item.id_producto === idProducto);
    if (item) {
        item.cantidad += cambio;
        if (item.cantidad <= 0) {
            eliminarDelCarrito(idProducto);
        } else {
            mostrarCarrito();
            actualizarContadorCarrito();
        }
    }
}

function eliminarDelCarrito(idProducto) {
    carrito = carrito.filter(item => item.id_producto !== idProducto);
    mostrarCarrito();
    actualizarContadorCarrito();
}

function calcularTotales() {
    const subtotal = carrito.reduce((total, item) => total + (item.precio * item.cantidad), 0);
    const iva = subtotal * 0.12;
    const total = subtotal + iva;

    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('iva').textContent = `$${iva.toFixed(2)}`;
    document.getElementById('total').textContent = `$${total.toFixed(2)}`;
}

function procederPago() {
    if (carrito.length === 0) {
        alert('El carrito está vacío');
        return;
    }
    alert('Redirigiendo al proceso de pago...');
    // Aquí iría la lógica para proceder al pago
}

function mostrarNotificacion(mensaje) {
    // Notificación simple
    const notificacion = document.createElement('div');
    notificacion.className = 'alerta alerta-exito';
    notificacion.innerHTML = `<i class="fas fa-check"></i> ${mensaje}`;
    notificacion.style.position = 'fixed';
    notificacion.style.top = '20px';
    notificacion.style.right = '20px';
    notificacion.style.zIndex = '3000';

    document.body.appendChild(notificacion);

    setTimeout(() => {
        notificacion.remove();
    }, 3000);
}

// Cerrar modal al hacer clic fuera
document.getElementById('modalCarrito').addEventListener('click', function (e) {
    if (e.target === this) {
        cerrarCarrito();
    }
});