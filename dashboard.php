<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$usuario = $_SESSION['usuario'];

// Array de platillos 
$platillos = [
    [
        'nombre' => 'Hamburguesa Clásica',
        'descripcion' => 'Carne de res, lechuga, tomate, queso y nuestra salsa especial.',
        'precio' => '12.50',
        'imagen' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=1998&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'categoria' => 'plato-fuerte'
    ],
    [
        'nombre' => 'Pizza Pepperoni',
        'descripcion' => 'La clásica pizza de pepperoni con extra queso mozzarella.',
        'precio' => '15.75',
        'imagen' => 'https://images.unsplash.com/photo-1534308983496-4fabb1a015ee?q=80&w=2076&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'categoria' => 'plato-fuerte'
    ],
    [
        'nombre' => 'Ensalada César',
        'descripcion' => 'Lechuga romana, crutones, queso parmesano y aderezo César.',
        'precio' => '9.50',
        'imagen' => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'categoria' => 'entradas'
    ],
    [
        'nombre' => 'Tacos al Pastor',
        'descripcion' => 'Deliciosos tacos al pastor con piña, cilantro y cebolla.',
        'precio' => '10.00',
        'imagen' => 'https://images.unsplash.com/photo-1552332386-f8dd00dc2f85?q=80&w=2071&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'categoria' => 'plato-fuerte'
    ],
    [
        'nombre' => 'Pasta Alfredo',
        'descripcion' => 'Cremosa pasta con salsa Alfredo, pollo a la parrilla y perejil fresco.',
        'precio' => '14.00',
        'imagen' => 'https://images.unsplash.com/photo-1608897013039-887f21d8c804?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'categoria' => 'plato-fuerte'
    ],
    [
        'nombre' => 'Sushi Variado',
        'descripcion' => 'Una selección de nuestros mejores rollos de sushi y nigiris.',
        'precio' => '22.50',
        'imagen' => 'https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'categoria' => 'plato-fuerte'
    ],
    [
        'nombre' => 'Sopa de Tomate',
        'descripcion' => 'Sopa de tomate casera, servida con crutones de ajo y albahaca.',
        'precio' => '7.80',
        'imagen' => 'https://images.unsplash.com/photo-1572441713132-c542fc4fe282?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'categoria' => 'entradas'
    ],
    [
        'nombre' => 'Pastel de Chocolate',
        'descripcion' => 'Una rebanada de nuestro decadente pastel de chocolate con fudge.',
        'precio' => '8.50',
        'imagen' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'categoria' => 'postres'
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú de Comida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="estilos.css?v=2">
</head>
<body class="dashboard-page">

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-utensils"></i>
                FoodApp
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="navbar-text me-3 text-white">
                    Bienvenido, <?= htmlspecialchars($usuario) ?>
                </span>
                <a href="#" class="text-white me-3" data-bs-toggle="modal" data-bs-target="#cartModal">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge bg-danger" id="cart-count">0</span>
                </a>
                <a href="logout.php" class="btn btn-outline-light">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="text-center mb-4 text-white page-title">Nuestro Menú</h1>

        
        <div class="text-center category-filters">
            <button class="btn category-btn active" data-filter="all">Todos</button>
            <button class="btn category-btn" data-filter="plato-fuerte">Platos Fuertes</button>
            <button class="btn category-btn" data-filter="entradas">Entradas</button>
            <button class="btn category-btn" data-filter="postres">Postres</button>
        </div>
        

        <div class="row">
            <?php foreach ($platillos as $platillo): ?>
                
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4 food-item" data-category="<?= $platillo['categoria'] ?>">
                    <div class="card food-card">
                        <img src="<?= $platillo['imagen'] ?>" class="card-img-top" alt="<?= $platillo['nombre'] ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= $platillo['nombre'] ?></h5>
                            <p class="card-text"><?= $platillo['descripcion'] ?></p>
                            <p class="card-text price">$<?= $platillo['precio'] ?></p>
                            <button class="btn btn-primary w-100 add-to-cart-btn" data-name="<?= $platillo['nombre'] ?>" data-price="<?= $platillo['precio'] ?>">Agregar al Carrito</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal del Carrito -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="cartModalLabel">Carrito de Compras</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <ul id="cart-items" class="list-group">
              <!-- Items del carrito se agregarán aquí -->
            </ul>
            <p class="text-end mt-3"><strong>Total: $<span id="cart-total">0.00</span></strong></p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="button" class="btn btn-primary">Pagar</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
            const cartItemsList = document.getElementById('cart-items');
            const cartCount = document.getElementById('cart-count');
            const cartTotal = document.getElementById('cart-total');
            let cart = [];

            addToCartButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const name = button.dataset.name;
                    const price = parseFloat(button.dataset.price);
                    
                    const existingItem = cart.find(item => item.name === name);
                    if (existingItem) {
                        existingItem.quantity++;
                    } else {
                        cart.push({ name, price, quantity: 1 });
                    }
                    
                    updateCart();
                });
            });

            function updateCart() {
                cartItemsList.innerHTML = '';
                let total = 0;
                let totalItems = 0;

                cart.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex justify-content-between align-items-center';
                    li.innerHTML = `
                        ${item.name} (x${item.quantity})
                        <span>$${(item.price * item.quantity).toFixed(2)}</span>
                    `;
                    cartItemsList.appendChild(li);
                    total += item.price * item.quantity;
                    totalItems += item.quantity;
                });

                cartCount.textContent = totalItems;
                cartTotal.textContent = total.toFixed(2);
            }

        
            const filterButtons = document.querySelectorAll('.category-btn');
            const foodItems = document.querySelectorAll('.food-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
    
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    const filter = button.getAttribute('data-filter');

                    // Mostrar u ocultar platillos según la categoría
                    foodItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>