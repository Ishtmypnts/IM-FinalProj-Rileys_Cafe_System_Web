
// Product Data injected from order.php
const products = typeof dbProducts !== 'undefined' ? dbProducts : [];

// State
let cart = [];

// DOM Elements
const orderGrid = document.getElementById('order-grid');
const cartItemsContainer = document.getElementById('cart-items');
const cartTotalPriceEl = document.getElementById('cart-total-price');
const checkoutBtn = document.getElementById('checkout-btn');
const categoryTitle = document.getElementById('category-title');
const categoryBtns = document.querySelectorAll('.category-btn');

// Modal Elements
const modal = document.getElementById('confirmation-modal');
const closeModalX = document.getElementById('close-modal-x');
const modalOrderList = document.getElementById('modal-order-list');
const modalSubtotal = document.getElementById('modal-subtotal');
const modalTax = document.getElementById('modal-tax');
const modalTotal = document.getElementById('modal-total');
const cancelOrderBtn = document.getElementById('cancel-order-btn');
const editOrderBtn = document.getElementById('edit-order-btn');
const confirmOrderBtn = document.getElementById('confirm-order-btn');

// GCash Modal Elements
const gcashModal = document.getElementById('gcash-modal');
const closeGcashModal = document.getElementById('close-gcash-modal');
const paymentMethodSelect = document.getElementById('payment-method');
const dropZone = document.getElementById('drop-zone');
const proofInput = document.getElementById('proof-input');
const proofPreview = document.getElementById('proof-preview');
const uploadContent = document.querySelector('.upload-content');
const uploadStatus = document.getElementById('upload-status');
const gcashCancelBtn = document.getElementById('gcash-cancel-btn');
const gcashConfirmBtn = document.getElementById('gcash-confirm-btn');

let gcashProofData = null; // To store base64 image data


// Initial Render
document.addEventListener('DOMContentLoaded', () => {
  const activeBtn = document.querySelector('.category-btn.active');
  const initialCategory = activeBtn ? activeBtn.getAttribute('data-category') : null;
  if (initialCategory) {
    renderProducts(initialCategory);
  }
  renderCart();

  // Check for deep link product ID
  const urlParams = new URLSearchParams(window.location.search);
  const productId = urlParams.get('id');
  if (productId) {
    const targetProduct = products.find(p => p.id == productId);
    if (targetProduct) {
      // Find category button and click it
      const catBtn = Array.from(categoryBtns).find(btn => btn.getAttribute('data-category') === targetProduct.category);
      if (catBtn) {
        catBtn.click();

        // Wait for rendering and scroll
        setTimeout(() => {
          const element = document.getElementById(`product-${productId}`);
          if (element) {
            element.scrollIntoView({ behavior: 'smooth', block: 'center' });
            element.classList.add('highlight-item');
            setTimeout(() => element.classList.remove('highlight-item'), 3000);
          }
        }, 500);
      }
    }
  }
});

// Category Filtering
categoryBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    // Remove active class
    categoryBtns.forEach(b => b.classList.remove('active'));
    // Add active class
    btn.classList.add('active');

    const category = btn.getAttribute('data-category');
    const title = btn.innerText;

    // Update Title
    categoryTitle.innerText = title;

    // Fade out/in
    orderGrid.style.opacity = '0';
    setTimeout(() => {
      renderProducts(category);
      orderGrid.style.opacity = '1';
    }, 200);
  });
});

// Render Products (Filtered)
function renderProducts(category) {
  const filtered = products.filter(product => product.category === category);
  orderGrid.innerHTML = '';

  if (filtered.length === 0) {
    orderGrid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #777;">No products available in this category yet.</p>';
    return;
  }

  filtered.forEach(product => {
    const card = document.createElement('div');
    card.classList.add('menu-card');

    const isAvailable = product.status === 'AVAILABLE';
    const statusClass = isAvailable ? 'available' : 'unavailable';
    const statusText = isAvailable ? 'Available' : 'Unavailable';

    let sizeButtons = '';
    if (product.sizes && product.sizes.length > 0) {
      product.sizes.forEach(sz => {
        sizeButtons += `
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; border-bottom: 1px dashed #eee; padding-bottom: 4px;">
            <span style="font-size: 0.9rem; color: #555;">${sz.size}</span>
            <div style="display: flex; align-items: center; gap: 10px;">
              <span style="font-weight: 600; color: #333;">₱ ${sz.price.toFixed(2)}</span>
              <button class="add-btn" onclick="addToCart(${product.id}, ${sz.size_id})" ${!isAvailable ? 'disabled' : ''} style="padding: 4px 8px; font-size: 0.8rem; margin: 0;"> + </button>
            </div>
          </div>
        `;
      });
    } else {
      sizeButtons = '<p style="color: #777; font-size: 0.85rem;">Price information unavailable.</p>';
    }

    card.innerHTML = `
      <div class="menu-img" style="background-image: url('${product.image}');">
        <span class="status-badge ${statusClass}">${statusText}</span>
      </div>
      <div class="menu-info">
        <h4>${product.name}</h4>
        <div class="sizes-container" style="margin: 10px 0;">
          ${sizeButtons}
        </div>
        <p class="menu-desc" style="font-size: 0.85rem;">${product.description}</p>
      </div>
    `;
    card.id = `product-${product.id}`;

    orderGrid.appendChild(card);
  });
}

// Add Item to Cart
window.addToCart = function (productId, sizeId) {
  const product = products.find(p => p.id === productId);
  if (!product) return;

  const sizeDetail = product.sizes.find(s => s.size_id === sizeId);
  if (!sizeDetail) return;

  const existingItem = cart.find(item => item.id === productId && item.size_id === sizeId);

  if (existingItem) {
    existingItem.quantity += 1;
  } else {
    cart.push({
      id: product.id,
      name: product.name,
      size_id: sizeDetail.size_id,
      size: sizeDetail.size,
      price: sizeDetail.price,
      quantity: 1,
      available_sizes: product.sizes // Store for cart selector
    });
  }
  renderCart();
  showToast();
};

// Toast Function
function showToast() {
  const toast = document.getElementById("toast-container");
  toast.className = "toast-container show";
  setTimeout(function () {
    toast.className = toast.className.replace("show", "");
  }, 3000);
}

// Remove Item
window.removeFromCart = function (productId, sizeId) {
  cart = cart.filter(item => !(item.id === productId && item.size_id === sizeId));
  renderCart();
}

// Update Quantity
window.updateQuantity = function (productId, sizeId, change) {
  const item = cart.find(item => item.id === productId && item.size_id === sizeId);
  if (!item) return;
  const newQty = item.quantity + change;
  if (newQty >= 1) {
    item.quantity = newQty;
  }
  renderCart();
}

// Update Size from Cart Dropdown
window.changeSize = function (productId, oldSizeId, newSizeId) {
  const newSizeIdInt = parseInt(newSizeId);
  const itemIndex = cart.findIndex(item => item.id === productId && item.size_id === oldSizeId);
  if (itemIndex === -1) return;

  const item = cart[itemIndex];
  const newSizeDetail = item.available_sizes.find(s => s.size_id === newSizeIdInt);

  if (!newSizeDetail) return;

  // Check if an item with the same product ID and NEW size already exists
  const existingItemIndex = cart.findIndex(i => i.id === productId && i.size_id === newSizeIdInt && i !== item);

  if (existingItemIndex !== -1) {
    // Merge quantities
    cart[existingItemIndex].quantity += item.quantity;
    cart.splice(itemIndex, 1);
  } else {
    // Just update size and price
    item.size_id = newSizeDetail.size_id;
    item.size = newSizeDetail.size;
    item.price = newSizeDetail.price;
  }

  renderCart();
}

// Render Cart Table
function renderCart() {
  cartItemsContainer.innerHTML = '';
  let total = 0;

  if (cart.length === 0) {
    cartItemsContainer.innerHTML = '<tr><td colspan="5" style="text-align:center; padding: 20px; color: #777;">Your cart is empty. Select items above!</td></tr>';
    cartTotalPriceEl.innerText = '₱ 0.00';
    return;
  }

  cart.forEach(item => {
    const itemTotal = item.price * item.quantity;
    total += itemTotal;

    // Build size options
    let sizeOptions = '';
    item.available_sizes.forEach(sz => {
      sizeOptions += `<option value="${sz.size_id}" ${sz.size_id === item.size_id ? 'selected' : ''}>${sz.size}</option>`;
    });

    const row = document.createElement('tr');
    row.innerHTML = `
      <td>
        <div style="font-weight: 500;">${item.name}</div>
        <div style="font-size: 0.8rem; color: #777;">Base Product</div>
      </td>
      <td>
        <select onchange="changeSize(${item.id}, ${item.size_id}, this.value)" style="padding: 2px 4px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.9rem;">
          ${sizeOptions}
        </select>
      </td>
      <td>₱ ${item.price.toFixed(2)}</td>
      <td>
        <div class="qty-controls">
          <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.size_id}, -1)">-</button>
          <span>${item.quantity}</span>
          <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.size_id}, 1)">+</button>
        </div>
      </td>
      <td>₱ ${itemTotal.toFixed(2)}</td>
      <td>
        <button class="remove-btn" onclick="removeFromCart(${item.id}, ${item.size_id})">Remove</button>
      </td>
    `;
    cartItemsContainer.appendChild(row);
  });

  cartTotalPriceEl.innerText = '₱ ' + total.toFixed(2);
}

/* ==========================================================================
   Modal Logic
   ========================================================================== */

// Open Modal (Checkout)
checkoutBtn.addEventListener('click', () => {
  if (cart.length === 0) {
    alert('Your cart is empty!');
    return;
  }
  populateModal();
  modal.classList.add('active');
  document.body.style.overflow = 'hidden'; // Prevent bg scrolling
});

// Close Modal (Helpers)
function closeModal() {
  modal.classList.remove('active');
  document.body.style.overflow = 'auto';
}

closeModalX.addEventListener('click', closeModal);
editOrderBtn.addEventListener('click', closeModal);
cancelOrderBtn.addEventListener('click', () => {
  if (confirm("Are you sure you want to cancel?.")) {
    closeModal();
  }
});

// Populate Modal Data
function populateModal() {
  modalOrderList.innerHTML = '';
  let subtotal = 0;

  cart.forEach(item => {
    const itemTotal = item.price * item.quantity;
    subtotal += itemTotal;

    const div = document.createElement('div');
    div.classList.add('modal-order-item');
    div.innerHTML = `
      <span>${item.quantity}x ${item.name} (${item.size})</span>
      <span>₱ ${itemTotal.toFixed(2)}</span>
    `;
    modalOrderList.appendChild(div);
  });

  const tax = subtotal * 0.12; // 12% VAT example
  const total = subtotal + tax;

  modalSubtotal.innerText = '₱ ' + subtotal.toFixed(2);
  modalTax.innerText = '₱ ' + tax.toFixed(2);
  modalTotal.innerText = '₱ ' + total.toFixed(2);
}

/* ==========================================================================
   GCash Logic
   ========================================================================== */

// Open GCash Modal when GCash is selected
paymentMethodSelect.addEventListener('change', () => {
  if (paymentMethodSelect.value === 'GCash') {
    gcashModal.classList.add('active');
    modal.classList.remove('active'); // Hide main modal temporarily
  }
});

// Close GCash Modal
closeGcashModal.addEventListener('click', () => {
  gcashModal.classList.remove('active');
  modal.classList.add('active');
  paymentMethodSelect.value = 'Cash on Delivery'; // Reset if closed
});

gcashCancelBtn.addEventListener('click', () => {
  gcashModal.classList.remove('active');
  modal.classList.add('active');
});

// Drag and Drop
dropZone.addEventListener('click', () => proofInput.click());

dropZone.addEventListener('dragover', (e) => {
  e.preventDefault();
  dropZone.classList.add('dragover');
});

['dragleave', 'drop'].forEach(eventName => {
  dropZone.addEventListener(eventName, () => dropZone.classList.remove('dragover'));
});

dropZone.addEventListener('drop', (e) => {
  e.preventDefault();
  const file = e.dataTransfer.files[0];
  handleFile(file);
});

proofInput.addEventListener('change', (e) => {
  const file = e.target.files[0];
  handleFile(file);
});

function handleFile(file) {
  if (file && file.type.startsWith('image/')) {
    const reader = new FileReader();
    reader.onload = (e) => {
      gcashProofData = e.target.result;
      proofPreview.src = gcashProofData;
      proofPreview.style.display = 'block';
      uploadContent.style.display = 'none';
      uploadStatus.innerText = "Image selected: " + file.name;
      uploadStatus.className = "status-label confirmed";
    };
    reader.readAsDataURL(file);
  } else {
    uploadStatus.innerText = "Please select a valid image file.";
    uploadStatus.className = "status-label error";
  }
}

// Confirm GCash Proof
gcashConfirmBtn.addEventListener('click', () => {
  if (!gcashProofData) {
    alert("Please upload a proof of payment first.");
    return;
  }
  gcashModal.classList.remove('active');
  modal.classList.add('active');
});

// Confirm Order
confirmOrderBtn.addEventListener('click', () => {
  // Get Modal Input Values
  const name = document.getElementById('customer-name').value;
  const phone = document.getElementById('customer-phone').value;
  const address = document.getElementById('customer-address').value;
  const notes = document.getElementById('order-notes').value;
  const payment = document.getElementById('payment-method').value;

  if (!name || !phone || !address) {
    alert("Please fill in all customer details.");
    return;
  }

  // Show loading state
  confirmOrderBtn.disabled = true;
  confirmOrderBtn.innerText = "Placing Order...";

  // Prepare payload
  const orderData = {
    customer_name: name,
    phone_number: phone,
    delivery_address: address,
    order_notes: notes,
    payment_method: payment,
    cart: cart.map(item => ({
      product_id: item.id,
      size_id: item.size_id,
      quantity: item.quantity,
      price: item.price
    })),
    payment_proof: gcashProofData // Send base64 data
  };

  // Send to backend
  fetch('php/place_order.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(orderData)
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(`Order Placed Successfully!\n\nOrder #: ${data.order_no}\nTotal: ₱ ${data.total.toFixed(2)}\n\nThank you for choosing Riley's Cafe!`);

        // Reset
        cart = [];
        renderCart();
        closeModal();

        // Optional: Redirect to a thank you page or refresh
        // window.location.href = 'thank_you.php?order_no=' + data.order_no;
      } else {
        alert("Error: " + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert("An error occurred while placing the order. Please try again.");
    })
    .finally(() => {
      confirmOrderBtn.disabled = false;
      confirmOrderBtn.innerText = "Confirm Order";
    });
});
