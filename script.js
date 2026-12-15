// Sample catalog is shown with a warning if the local PHP API is unavailable.
window.SHOP_PRODUCTS = [
  {
    id: "linen-cushion",
    name: "Washed Linen Cushion",
    category: "Home",
    price: 42,
    compareAt: 56,
    rating: 4.9,
    reviews: 28,
    badge: "A LITTLE FAVORITE",
    description: "A relaxed, breathable linen cushion cover in a warm, natural tone. Finished with a hidden zip and made to get softer with every season.",
    material: "100% European flax linen",
    image: "https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=900&q=82",
    imageAlt: "Natural linen cushion on a softly textured chair"
  },
  {
    id: "everyday-tote",
    name: "Everyday Canvas Tote",
    category: "Accessories",
    isNew: true,
    price: 38,
    compareAt: null,
    rating: 4.8,
    reviews: 41,
    badge: "MADE TO GO",
    description: "Your all-day, every-day carryall. A sturdy cotton canvas body, an easy shoulder drop, and just enough room for the things you need.",
    material: "Recycled cotton canvas",
    image: "https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=900&q=82",
    imageAlt: "Minimal canvas tote bag in a neutral color"
  },
  {
    id: "ceramic-vase",
    name: "Sunday Ceramic Vase",
    category: "Home",
    price: 54,
    compareAt: null,
    rating: 5.0,
    reviews: 19,
    badge: "SMALL BATCH",
    description: "A hand-finished stoneware vase with a softly sculptural shape. Lovely on its own, even lovelier with a few garden stems.",
    material: "Hand-glazed stoneware",
    image: "https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=900&q=82",
    imageAlt: "Sculptural ceramic vase with a simple branch"
  },
  {
    id: "botanical-candle",
    name: "Quiet Hours Candle",
    category: "Wellness",
    isNew: true,
    price: 32,
    compareAt: null,
    rating: 4.9,
    reviews: 36,
    badge: "SLOW DOWN",
    description: "A gentle blend of cedar, soft citrus, and a little quiet. Poured in small batches for the moments you want to make your own.",
    material: "Soy wax · 45-hour burn",
    image: "https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=900&q=82",
    imageAlt: "A softly glowing candle on a warm neutral surface"
  },
  {
    id: "daily-journal",
    name: "The Daily Pause Journal",
    category: "Wellness",
    price: 24,
    compareAt: null,
    rating: 4.7,
    reviews: 22,
    badge: "A FRESH PAGE",
    description: "A considered little place for lists, thoughts, and ideas. 160 pages of smooth, responsibly sourced paper with a soft-touch cover.",
    material: "Recycled paper · 160 pages",
    image: "https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&w=900&q=82",
    imageAlt: "Open notebook and pen on a simple desk"
  },
  {
    id: "weekend-mug",
    name: "Slow Morning Mug",
    category: "Home",
    price: 28,
    compareAt: null,
    rating: 4.9,
    reviews: 31,
    badge: "MADE BY HAND",
    description: "A comforting, palm-sized mug with a satisfying weight and a softly speckled glaze. Each one has its own tiny character.",
    material: "Hand-thrown ceramic",
    image: "https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=900&q=82",
    imageAlt: "Handmade ceramic mug filled with a warm drink"
  },
  {
    id: "everyday-scarf",
    name: "Soft Loop Scarf",
    category: "Accessories",
    price: 46,
    compareAt: 58,
    rating: 4.8,
    reviews: 17,
    badge: "A SOFTER LAYER",
    description: "A light, beautifully draping scarf for in-between days. Easy to wrap, easy to wear, and made to go with just about everything.",
    material: "Organic cotton blend",
    image: "https://images.unsplash.com/photo-1601924994987-69e26d50dc26?auto=format&fit=crop&w=900&q=82",
    imageAlt: "Soft neutral scarf folded on a light background"
  },
  {
    id: "hand-balm",
    name: "Garden Hands Balm",
    category: "Wellness",
    price: 19,
    compareAt: null,
    rating: 4.9,
    reviews: 25,
    badge: "POCKET-SIZED JOY",
    description: "A small, comforting balm made with plant oils and a fresh, green scent. Keep one by the sink, in your bag, or wherever a little care helps.",
    material: "Plant-based · 50 ml",
    image: "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=900&q=82",
    imageAlt: "Minimal skincare bottle with botanical details"
  }
];
(() => {
  "use strict";

  let products = window.SHOP_PRODUCTS;
  const CART_STORAGE_KEY = "onlineshop-cart-v1";
  const FREE_SHIPPING_THRESHOLD = 75;
  const currency = new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" });

  const elements = {
    productGrid: document.querySelector("#product-grid"),
    resultsMessage: document.querySelector("#results-message"),
    filterChips: document.querySelector("#filter-chips"),
    sortProducts: document.querySelector("#sort-products"),
    searchForm: document.querySelector("#search-form"),
    searchInput: document.querySelector("#site-search"),
    cartTrigger: document.querySelector("#cart-trigger"),
    checkoutTrigger: document.querySelector("#checkout-trigger"),
    cartOverlay: document.querySelector("#cart-overlay"),
    cartDrawer: document.querySelector("#cart-drawer"),
    cartItems: document.querySelector("#cart-items"),
    cartEmpty: document.querySelector("#cart-empty"),
    cartFooter: document.querySelector("#cart-footer"),
    cartCount: document.querySelector("#cart-count"),
    cartTitleCount: document.querySelector("#cart-title-count"),
    cartSubtotal: document.querySelector("#cart-subtotal"),
    shippingMessage: document.querySelector("#shipping-message"),
    shippingRemaining: document.querySelector("#shipping-remaining"),
    shippingProgressFill: document.querySelector("#shipping-progress-fill"),
    productDialog: document.querySelector("#product-dialog"),
    productDetailContent: document.querySelector("#product-detail-content"),
    checkoutDialog: document.querySelector("#checkout-dialog"),
    checkoutTotal: document.querySelector("#checkout-total"),
    toastRegion: document.querySelector("#toast-region")
  };

  let activeCategory = "All";
  let searchTerm = "";
  let toastTimer;
  let lastFocusedElement;
  let cart = readCart();

  function readCart() {
    try {
      const savedCart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || "[]");
      if (!Array.isArray(savedCart)) {
        return [];
      }

      return savedCart
        .filter((item) => item && products.some((product) => product.id === item.id))
        .map((item) => {
          const product = products.find((candidate) => candidate.id === item.id);
          const requestedQuantity = Number.isInteger(item.quantity) ? Math.min(99, Math.max(1, item.quantity)) : 1;
          return {
            id: item.id,
            quantity: Math.min(getAvailableStock(product), requestedQuantity)
          };
        })
        .filter((item) => item.quantity > 0);
    } catch (error) {
      console.warn("The saved cart could not be read. Starting with an empty bag.", error);
      return [];
    }
  }

  function saveCart() {
    try {
      localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
    } catch (error) {
      console.warn("The cart could not be saved in this browser.", error);
      showToast("Your bag is available for this visit, but could not be saved.");
    }
  }

  function getProduct(productId) {
    return products.find((product) => product.id === productId);
  }

  function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, (character) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;"
    })[character]);
  }

  function safeProductImage(value) {
    const source = String(value ?? "").trim();
    if (/^https?:\/\//i.test(source) || /^assets\/uploads\/products\/[a-f0-9]{32}\.(jpg|png|webp)$/i.test(source)) {
      return escapeHTML(source);
    }
    return "";
  }

  function getAvailableStock(product) {
    if (!product) return 0;
    const stock = Number(product.stock);
    return Number.isInteger(stock) && stock >= 0 ? stock : 99;
  }

  function getCartQuantity() {
    return cart.reduce((total, item) => total + item.quantity, 0);
  }

  function getSubtotal() {
    return cart.reduce((total, item) => total + getProduct(item.id).price * item.quantity, 0);
  }

  function renderProducts() {
    const sortMode = elements.sortProducts.value;
    const visibleProducts = products
      .filter((product) => {
        if (activeCategory === "All") return true;
        if (activeCategory === "New") return product.isNew === true;
        return product.category === activeCategory;
      })
      .filter((product) => {
        const searchableText = `${product.name} ${product.category} ${product.description}`.toLowerCase();
        return searchableText.includes(searchTerm);
      });

    if (sortMode === "price-low") visibleProducts.sort((a, b) => a.price - b.price);
    if (sortMode === "price-high") visibleProducts.sort((a, b) => b.price - a.price);
    if (sortMode === "name") visibleProducts.sort((a, b) => a.name.localeCompare(b.name));

    elements.resultsMessage.textContent = visibleProducts.length === 1
      ? "Showing 1 thoughtful find"
      : `Showing ${visibleProducts.length} thoughtful finds`;

    if (visibleProducts.length === 0) {
      elements.productGrid.innerHTML = `
        <div class="no-results">
          <span aria-hidden="true">✳</span>
          <h3>No finds just yet.</h3>
          <p>Try a different search or browse the full collection.</p>
          <button class="button button-dark" type="button" data-reset-filters>See all finds</button>
        </div>`;
      return;
    }

    elements.productGrid.innerHTML = visibleProducts.map((product) => {
      const soldOut = getAvailableStock(product) === 0;
      const productId = escapeHTML(product.id);
      const productName = escapeHTML(product.name);
      const productCategory = escapeHTML(product.category);
      const productImage = safeProductImage(product.image);
      const productImageAlt = escapeHTML(product.imageAlt);
      const productBadge = escapeHTML(product.badge);
      return `
      <article class="product-card">
        <div class="product-image-wrap">
          <button class="product-image-button" type="button" data-product-details="${productId}" aria-label="View details for ${productName}">
            <img src="${productImage}" alt="${productImageAlt}" loading="lazy">
          </button>
          <span class="product-badge">${productBadge}</span>
          <button class="quick-add" type="button" data-add-product="${productId}" aria-label="${soldOut ? `${productName} is sold out` : `Add ${productName} to bag`}" ${soldOut ? "disabled" : ""}>${soldOut ? "−" : "+"}</button>
        </div>
        <div class="product-card-copy">
          <div class="product-meta"><span>${productCategory}</span><span class="product-rating"><span aria-hidden="true">★</span> ${Number(product.rating).toFixed(1)} <span class="review-count">(${Number(product.reviews)})</span></span></div>
          <button class="product-name" type="button" data-product-details="${productId}">${productName}</button>
          <div class="product-price">${product.compareAt ? `<span class="old-price">${currency.format(product.compareAt)}</span>` : ""}<strong>${currency.format(product.price)}</strong><span class="stock-availability ${soldOut ? "is-sold-out" : ""}">${soldOut ? "Sold out" : "In stock"}</span></div>
        </div>
      </article>`;
    }).join("");
  }

  function setCategory(category) {
    activeCategory = category;
    document.querySelectorAll("[data-filter]").forEach((button) => {
      const isActive = button.dataset.filter === category;
      button.classList.toggle("is-active", isActive);
      button.setAttribute("aria-pressed", String(isActive));
    });
    renderProducts();
  }

  function updateCart() {
    const itemCount = getCartQuantity();
    const subtotal = getSubtotal();

    elements.cartCount.textContent = String(itemCount);
    elements.cartTrigger.setAttribute("aria-label", `Open shopping bag, ${itemCount} ${itemCount === 1 ? "item" : "items"}`);
    elements.cartTitleCount.textContent = `(${itemCount})`;
    elements.cartSubtotal.textContent = currency.format(subtotal);
    elements.cartEmpty.hidden = cart.length > 0;
    elements.cartFooter.hidden = cart.length === 0;

    if (cart.length > 0) {
      const remaining = Math.max(0, FREE_SHIPPING_THRESHOLD - subtotal);
      elements.shippingMessage.textContent = remaining === 0
        ? "Lovely — your order ships free!"
        : "You’re close to free shipping!";
      elements.shippingRemaining.textContent = remaining > 0 ? `${currency.format(remaining)} to go` : "Unlocked";
      elements.shippingProgressFill.style.width = `${Math.min(100, (subtotal / FREE_SHIPPING_THRESHOLD) * 100)}%`;
    }

    elements.cartItems.innerHTML = cart.map((item) => {
      const product = getProduct(item.id);
      const atStockLimit = item.quantity >= getAvailableStock(product);
      const productId = escapeHTML(product.id);
      const productName = escapeHTML(product.name);
      return `
        <article class="cart-item">
          <img src="${safeProductImage(product.image)}" alt="${escapeHTML(product.imageAlt)}">
          <div class="cart-item-copy">
            <div class="cart-item-top"><div><span class="cart-item-category">${escapeHTML(product.category)}</span><h3>${productName}</h3></div><button class="remove-item" type="button" data-remove-product="${productId}" aria-label="Remove ${productName} from bag">×</button></div>
            <div class="cart-item-bottom"><div class="quantity-control" aria-label="Quantity for ${productName}"><button type="button" data-quantity-change="-1" data-quantity-id="${productId}" aria-label="Decrease quantity">−</button><span>${item.quantity}</span><button type="button" data-quantity-change="1" data-quantity-id="${productId}" aria-label="Increase quantity" ${atStockLimit ? "disabled" : ""}>+</button></div><strong>${currency.format(product.price * item.quantity)}</strong></div>
          </div>
        </article>`;
    }).join("");
  }

  function addToCart(productId) {
    const product = getProduct(productId);
    if (!product) return;

    const availableStock = getAvailableStock(product);
    if (availableStock === 0) {
      showToast("This product is currently sold out.");
      return;
    }

    const existingItem = cart.find((item) => item.id === productId);
    if (existingItem) {
      if (existingItem.quantity >= availableStock) {
        showToast("You have reached the available stock for this product.");
        return;
      }
      existingItem.quantity = Math.min(availableStock, existingItem.quantity + 1);
    } else {
      cart.push({ id: productId, quantity: 1 });
    }

    saveCart();
    updateCart();
    showToast(`${product.name} added to your bag.`);
  }

  function changeQuantity(productId, amount) {
    const item = cart.find((cartItem) => cartItem.id === productId);
    if (!item) return;

    const product = getProduct(productId);
    const nextQuantity = item.quantity + amount;
    if (amount > 0 && nextQuantity > getAvailableStock(product)) {
      showToast("You have reached the available stock for this product.");
      return;
    }
    item.quantity = Math.min(getAvailableStock(product), nextQuantity);
    if (item.quantity <= 0) {
      cart = cart.filter((cartItem) => cartItem.id !== productId);
    }
    saveCart();
    updateCart();
  }

  function removeFromCart(productId) {
    cart = cart.filter((item) => item.id !== productId);
    saveCart();
    updateCart();
    showToast("Removed from your bag.");
  }

  function openCart() {
    lastFocusedElement = document.activeElement;
    elements.cartOverlay.hidden = false;
    document.body.classList.add("has-overlay");
    elements.cartDrawer.focus();
  }

  function closeCart() {
    elements.cartOverlay.hidden = true;
    document.body.classList.remove("has-overlay");
    if (lastFocusedElement instanceof HTMLElement) lastFocusedElement.focus();
  }

  function showProductDetails(productId) {
    const product = getProduct(productId);
    if (!product) return;
    const availableStock = getAvailableStock(product);
    const soldOut = availableStock === 0;
    const safeId = escapeHTML(product.id);
    const safeName = escapeHTML(product.name);
    const safeCategory = escapeHTML(product.category);
    const safeBadge = escapeHTML(product.badge);

    elements.productDetailContent.innerHTML = `
      <div class="product-detail-image"><img src="${safeProductImage(product.image)}" alt="${escapeHTML(product.imageAlt)}"></div>
      <div class="product-detail-copy">
        <span class="eyebrow">${safeCategory} · ${safeBadge}</span>
        <h2 id="detail-name">${safeName}</h2>
        <p class="detail-rating"><span aria-hidden="true">★★★★★</span> ${Number(product.rating).toFixed(1)} <span>(${Number(product.reviews)} thoughtful reviews)</span></p>
        <div class="product-detail-price">${product.compareAt ? `<span class="old-price">${currency.format(product.compareAt)}</span>` : ""}<strong>${currency.format(product.price)}</strong></div>
        <p class="detail-stock ${soldOut ? "is-sold-out" : ""}">${soldOut ? "Currently unavailable" : `${availableStock} available`}</p>
        <p class="detail-description">${escapeHTML(product.description)}</p>
        <p class="detail-material"><strong>A little about it</strong><span>${escapeHTML(product.material)}</span></p>
        <button class="button button-dark detail-add" type="button" data-add-product="${safeId}" ${soldOut ? "disabled" : ""}>${soldOut ? "Sold out" : "Add to your bag"} <span aria-hidden="true">→</span></button>
        <p class="detail-shipping">Free shipping on orders over $75 · Easy, happy returns</p>
      </div>`;

    lastFocusedElement = document.activeElement;
    elements.productDialog.showModal();
  }

  function closeProductDetails() {
    elements.productDialog.close();
    if (lastFocusedElement instanceof HTMLElement) lastFocusedElement.focus();
  }

  function showCheckout() {
    if (cart.length === 0) return;
    elements.checkoutTotal.textContent = currency.format(getSubtotal());
    elements.checkoutDialog.showModal();
  }

  function showToast(message) {
    window.clearTimeout(toastTimer);
    elements.toastRegion.textContent = message;
    elements.toastRegion.classList.add("is-visible");
    toastTimer = window.setTimeout(() => elements.toastRegion.classList.remove("is-visible"), 2800);
  }

  async function fetchCustomerSession() {
    const response = await fetch("api/customer-session.php", {
      headers: { Accept: "application/json" },
      credentials: "same-origin",
      cache: "no-store"
    });
    const payload = await response.json();
    if (!response.ok || typeof payload.csrfToken !== "string") {
      throw new Error(payload.error || "Could not check the customer session.");
    }
    return payload;
  }

  async function loadCustomerSession() {
    const accountLink = document.querySelector("#customer-account-link");
    if (!accountLink) return;

    try {
      const session = await fetchCustomerSession();
      if (session.authenticated) {
        accountLink.textContent = "My account";
        accountLink.href = "customer/account.php";
      }
    } catch (error) {
      console.warn("Could not load the customer session.", error);
    }
  }

  async function loadProducts() {
    try {
      const response = await fetch("api/products.php", {
        headers: { Accept: "application/json" }
      });
      const payload = await response.json();

      if (!response.ok || !Array.isArray(payload.products)) {
        throw new Error(payload.error || "The product API returned an unexpected response.");
      }

      products = payload.products;
      cart = readCart();
      saveCart();
      renderProducts();
      updateCart();
    } catch (error) {
      console.error("Could not load the MySQL product catalog.", error);
      renderProducts();
      updateCart();
      showToast("Database catalog unavailable. Showing sample products; demo orders need the API.");
    }
  }

  elements.filterChips.addEventListener("click", (event) => {
    const button = event.target.closest("[data-filter]");
    if (button) setCategory(button.dataset.filter);
  });

  document.addEventListener("click", (event) => {
    const categoryButton = event.target.closest("[data-category], [data-nav-category]");
    if (categoryButton) {
      event.preventDefault();
      setCategory(categoryButton.dataset.category || categoryButton.dataset.navCategory);
      document.querySelector("#products").scrollIntoView({ behavior: "smooth" });
    }

    const addButton = event.target.closest("[data-add-product]");
    if (addButton) {
      addToCart(addButton.dataset.addProduct);
      if (elements.productDialog.open) closeProductDetails();
    }

    const detailsButton = event.target.closest("[data-product-details]");
    if (detailsButton) showProductDetails(detailsButton.dataset.productDetails);

    const removeButton = event.target.closest("[data-remove-product]");
    if (removeButton) removeFromCart(removeButton.dataset.removeProduct);

    const quantityButton = event.target.closest("[data-quantity-change]");
    if (quantityButton) {
      changeQuantity(quantityButton.dataset.quantityId, Number(quantityButton.dataset.quantityChange));
    }

    if (event.target.closest("[data-close-cart]")) closeCart();
    if (event.target.closest("[data-close-dialog]")) closeProductDetails();
    if (event.target.closest("[data-close-checkout]")) elements.checkoutDialog.close();

    if (event.target.closest("[data-reset-filters]")) {
      setCategory("All");
      searchTerm = "";
      elements.searchInput.value = "";
      renderProducts();
    }
  });

  elements.searchForm.addEventListener("submit", (event) => {
    event.preventDefault();
    searchTerm = elements.searchInput.value.trim().toLowerCase();
    renderProducts();
    document.querySelector("#products").scrollIntoView({ behavior: "smooth" });
  });

  elements.searchInput.addEventListener("input", () => {
    searchTerm = elements.searchInput.value.trim().toLowerCase();
    renderProducts();
  });

  elements.sortProducts.addEventListener("change", renderProducts);
  elements.cartTrigger.addEventListener("click", openCart);
  elements.checkoutTrigger.addEventListener("click", showCheckout);
  elements.productDialog.addEventListener("click", (event) => {
    if (event.target === elements.productDialog) closeProductDetails();
  });
  elements.checkoutDialog.addEventListener("click", (event) => {
    if (event.target === elements.checkoutDialog) elements.checkoutDialog.close();
  });

  document.querySelector("#finish-checkout").addEventListener("click", async (event) => {
    const button = event.currentTarget;
    if (cart.length === 0 || button.disabled) return;

    button.disabled = true;
    try {
      const customerSession = await fetchCustomerSession();
      const response = await fetch("api/orders.php", {
        method: "POST",
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
          "X-CSRF-Token": customerSession.csrfToken
        },
        body: JSON.stringify({
          items: cart.map((item) => ({ id: item.id, quantity: item.quantity }))
        })
      });
      const payload = await response.json();

      if (!response.ok || !payload.order) {
        throw new Error(payload.error || "The demo order could not be saved.");
      }

      cart = [];
      saveCart();
      updateCart();
      elements.checkoutDialog.close();
      closeCart();
      showToast(`Demo order ${payload.order.number} saved. No payment was processed.`);
    } catch (error) {
      console.error("Could not save the demo order.", error);
      showToast(error.message || "Could not save the demo order. Please try again.");
    } finally {
      button.disabled = false;
    }
  });

  document.querySelector("#clear-filters").addEventListener("click", (event) => {
    event.preventDefault();
    setCategory("All");
    searchTerm = "";
    elements.searchInput.value = "";
    elements.sortProducts.value = "featured";
    renderProducts();
  });

  document.querySelector("#newsletter-form").addEventListener("submit", (event) => {
    event.preventDefault();
    document.querySelector("#newsletter-message").textContent = "Thanks for stopping by — this demo doesn’t save email addresses.";
    event.currentTarget.reset();
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !elements.cartOverlay.hidden) closeCart();
  });

  document.querySelector("#current-year").textContent = String(new Date().getFullYear());
  loadProducts();
  loadCustomerSession();
})();
