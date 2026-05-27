
// Product Data
const products = [
  // HOT DRINKS
  {
    id: 1,
    name: "Americano",
    price: 49.00,
    category: "hot-drinks",
    description: "Smooth and bold espresso with pure and robust flavor.",
    image: "image/americano.jpg",
    status: "Available"
  },
  {
    id: 2,
    name: "Latte",
    price: 49.00,
    category: "hot-drinks",
    description: "Rich espresso and velvety steamed milk, creating a smooth, creamy cup.",
    image: "image/latte.jpg",
    status: "Available"
  },
  {
    id: 3,
    name: "Cappuccino",
    price: 49.00,
    category: "hot-drinks",
    description: "Espresso topped with equal parts steamed milk and thick milk foam.",
    image: "image/cappuccino.jpg",
    status: "Available"
  },
  {
    id: 4,
    name: "Mocha",
    price: 59.00,
    category: "hot-drinks",
    description: "A decadent blend of espresso, steamed milk, and rich chocolate.",
    image: "image/mocha.jpg",
    status: "Available"
  },

  // AFFOGATO SERIES
  {
    id: 5,
    name: "Coffee Affogato",
    price: 59.00,
    category: "affogato",
    description: "Hot espresso poured over a scoop of vanilla ice cream.",
    image: "image/affogato-classic.jpg",
    status: "Available"
  },
  {
    id: 6,
    name: "Strawberry Affogato",
    price: 59.00,
    category: "affogato",
    description: "Espresso and chocolate sauce over vanilla ice cream.",
    image: "image/affogato-choco.jpg",
    status: "Not Available"
  },
  {
    id: 7,
    name: "Matcha Affogato",
    price: 59.00,
    category: "affogato",
    description: "Espresso and chocolate sauce over vanilla ice cream.",
    image: "image/affogato-choco.jpg",
    status: "Not Available"
  },
  {
    id: 8,
    name: "Matcha Affogato",
    price: 59.00,
    category: "affogato",
    description: "Espresso and chocolate sauce over vanilla ice cream.",
    image: "image/affogato-choco.jpg",
    status: "Available"
  },
  // ICED COFFEE
  {
    id: 9,
    name: "Iced Americano",
    price: 59.00,
    category: "iced-coffee",
    description: "Chilled espresso served over ice for a refreshing kick.",
    image: "image/iced-americano.jpg",
    status: "Available"
  },
  {
    id: 10,
    name: "Iced Latte",
    price: 69.00,
    category: "iced-coffee",
    description: "Cold milk and rich espresso served over ice.",
    image: "image/iced-latte.jpg",
    status: "Available"
  },
  {
    id: 11,
    name: "Iced Caramel Macchiato",
    price: 79.00,
    category: "iced-coffee",
    description: "Iced espresso with milk, vanilla syrup, and caramel drizzle.",
    image: "image/iced-caramel.jpg",
    status: "Available"
  },
  {
    id: 12,
    name: "Iced Mocha",
    price: 79.00,
    category: "iced-coffee",
    description: "Iced coffee with rich chocolate syrup and milk.",
    image: "image/iced-mocha.jpg",
    status: "Available"
  },

  // MILKY SERIES (Non-Coffee)
  {
    id: 13,
    name: "Strawberry Milk",
    price: 79.00,
    category: "milky-series",
    description: "Sweet strawberry puree blended with fresh creamy milk.",
    image: "image/strawberry-milk.jpg",
    status: "Available"
  },
  {
    id: 14,
    name: "Matcha Latte",
    price: 89.00,
    category: "milky-series",
    description: "Premium green tea matcha whisked with sweetened milk.",
    image: "image/matcha.jpg",
    status: "Available"
  },
  {
    id: 15,
    name: "Chocolate Milk",
    price: 69.00,
    category: "milky-series",
    description: "Classic comfort drink made with rich cocoa.",
    image: "image/choco-milk.jpg",
    status: "Available"
  },

  // FRAPPE
  {
    id: 16,
    name: "Java Chip Frappe",
    price: 109.00,
    category: "frappe",
    description: "Ice blended coffee with chocolate chips and whipped cream.",
    image: "image/frappe-java.jpg",
    status: "Available"
  },
  {
    id: 17,
    name: "Caramel Frappe",
    price: 99.00,
    category: "frappe",
    description: "Sweet caramel blended with ice, coffee, and milk.",
    image: "image/frappe-caramel.jpg",
    status: "Available"
  },
  {
    id: 18,
    name: "Cookies & Cream Frappe",
    price: 109.00,
    category: "frappe",
    description: "Creamy blend of vanilla, milk, and crushed chocolate cookies.",
    image: "image/frappe-cookies.jpg",
    status: "Not Available"
  }
];

// DOM Elements
const menuGrid = document.getElementById('menu-grid');
const categoryTitle = document.getElementById('category-title');
const categoryBtns = document.querySelectorAll('.category-btn');

// Initial Render
document.addEventListener('DOMContentLoaded', () => {
  if (menuGrid) {
    renderProducts('hot-drinks'); // Default category
  }
});

// Category Click Event
categoryBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    // Remove active class from all
    categoryBtns.forEach(b => b.classList.remove('active'));
    // Add active class to clicked
    btn.classList.add('active');

    const category = btn.getAttribute('data-category');
    const title = btn.innerText;

    // Update Title
    categoryTitle.innerText = title;

    // Fade out effect (optional simple transition)
    menuGrid.style.opacity = '0';

    setTimeout(() => {
      renderProducts(category);
      menuGrid.style.opacity = '1';
    }, 200);
  });
});

// Render Function
function renderProducts(category) {
  // Filter products
  const filtered = products.filter(product => product.category === category);

  // Clear grid
  menuGrid.innerHTML = '';

  if (filtered.length === 0) {
    menuGrid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #777;">No products available in this category yet.</p>';
    return;
  }

  // Generate HTML
  filtered.forEach(product => {
    const card = document.createElement('div');
    card.classList.add('menu-card');

    const statusClass = product.status === 'Available' ? 'available' : 'unavailable';

    // Use a placeholder image if specific ones aren't found, 
    // but here we assume the images folder structure exists or they will just break gracefully with alt text.
    // For the purpose of this task, I'll use the path provided in data.

    card.innerHTML = `
      <div class="menu-img" style="background-image: url('${product.image}');">
        <span class="status-badge ${statusClass}">${product.status}</span>
      </div>
      <div class="menu-info">
        <h4>${product.name}</h4>
        <p class="menu-price">₱ ${product.price.toFixed(2)}</p>
        <p class="menu-desc">${product.description}</p>
      </div>
    `;

    menuGrid.appendChild(card);
  });
}
