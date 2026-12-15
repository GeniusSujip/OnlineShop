(() => {
  "use strict";

  const products = window.SHOP_PRODUCTS;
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
        .map((item) => ({
          id: item.id,
          quantity: Number.isInteger(item.quantity) ? Math.min(99, Math.max(1, item.quantity)) : 1
        }));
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

    elements.productGrid.innerHTML = visibleProducts.map((product) => `
      <article class="product-card">
        <div class="product-image-wrap">
          <button class="product-image-button" type="button" data-product-details="${product.id}" aria-label="View details for ${product.name}">
            <img src="${product.image}" alt="${product.imageAlt}" loading="lazy">
          </button>
          <span class="product-badge">${product.badge}</span>
          <button class="quick-add" type="button" data-add-product="${product.id}" aria-label="Add ${product.name} to bag">+</button>
        </div>
        <div class="product-card-copy">
          <div class="product-meta"><span>${product.category}</span><span class="product-rating"><span aria-hidden="true">★</span> ${product.rating.toFixed(1)} <span class="review-count">(${product.reviews})</span></span></div>
          <button class="product-name" type="button" data-product-details="${product.id}">${product.name}</button>
          <div class="product-price">${product.compareAt ? `<span class="old-price">${currency.format(product.compareAt)}</span>` : ""}<strong>${currency.format(product.price)}</strong></div>
        </div>
      </article>`).join("");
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
      return `
        <article class="cart-item">
          <img src="${product.image}" alt="${product.imageAlt}">
          <div class="cart-item-copy">
            <div class="cart-item-top"><div><span class="cart-item-category">${product.category}</span><h3>${product.name}</h3></div><button class="remove-item" type="button" data-remove-product="${product.id}" aria-label="Remove ${product.name} from bag">×</button></div>
            <div class="cart-item-bottom"><div class="quantity-control" aria-label="Quantity for ${product.name}"><button type="button" data-quantity-change="-1" data-quantity-id="${product.id}" aria-label="Decrease quantity">−</button><span>${item.quantity}</span><button type="button" data-quantity-change="1" data-quantity-id="${product.id}" aria-label="Increase quantity">+</button></div><strong>${currency.format(product.price * item.quantity)}</strong></div>
          </div>
        </article>`;
    }).join("");
  }

  function addToCart(productId) {
    const existingItem = cart.find((item) => item.id === productId);
    if (existingItem) {
      existingItem.quantity = Math.min(99, existingItem.quantity + 1);
    } else {
      cart.push({ id: productId, quantity: 1 });
    }

    saveCart();
    updateCart();
    showToast(`${getProduct(productId).name} added to your bag.`);
  }

  function changeQuantity(productId, amount) {
    const item = cart.find((cartItem) => cartItem.id === productId);
    if (!item) return;

    item.quantity += amount;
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

    elements.productDetailContent.innerHTML = `
      <div class="product-detail-image"><img src="${product.image}" alt="${product.imageAlt}"></div>
      <div class="product-detail-copy">
        <span class="eyebrow">${product.category} · ${product.badge}</span>
        <h2 id="detail-name">${product.name}</h2>
        <p class="detail-rating"><span aria-hidden="true">★★★★★</span> ${product.rating.toFixed(1)} <span>(${product.reviews} thoughtful reviews)</span></p>
        <div class="product-detail-price">${product.compareAt ? `<span class="old-price">${currency.format(product.compareAt)}</span>` : ""}<strong>${currency.format(product.price)}</strong></div>
        <p class="detail-description">${product.description}</p>
        <p class="detail-material"><strong>A little about it</strong><span>${product.material}</span></p>
        <button class="button button-dark detail-add" type="button" data-add-product="${product.id}">Add to your bag <span aria-hidden="true">→</span></button>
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

  document.querySelector("#finish-checkout").addEventListener("click", () => {
    cart = [];
    saveCart();
    updateCart();
    elements.checkoutDialog.close();
    closeCart();
    showToast("Demo order complete — thanks for exploring!");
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
  renderProducts();
  updateCart();
})();
