# OnlineShop

A frontend-only demo storefront built with HTML, CSS, and vanilla JavaScript. Product information and the shopping bag are demo data stored in the browser; this project does not process payments or collect customer information.

## Run the project

1. Open this folder in your editor.
2. Open `index.html` in a browser. For local PHP/MySQL work later, you can serve this folder from XAMPP's `htdocs` directory.
3. Try searching, changing a category or sort order, opening product details, adding items to the bag, and refreshing the page to see the saved bag.

The product photos and web fonts are loaded from external services, so an internet connection is needed to see those assets. The core layout and product interactions run locally.

## Project map

```text
OnlineShop/
├── index.html              # Page structure, accessible controls, and storefront sections
├── assets/
│   ├── css/
│   │   └── styles.css      # Colors, layout, responsive rules, and interaction states
│   └── js/
│       ├── products.js     # Demo catalog data
│       └── app.js          # Search, filters, product details, bag, and demo checkout
└── README.md               # Setup and learning guide
```

## How the main pieces work

- **HTML (`index.html`)** describes the page regions: header, product sections, footer, dialogs, and buttons. Labels and dialog roles help assistive technologies understand the controls.
- **CSS (`assets/css/styles.css`)** uses CSS custom properties near the top for shared colors and fonts. Grid and flexbox arrange content, while media queries adapt the layout for narrower screens. The reduced-motion rule respects a visitor's device preference.
- **Catalog (`assets/js/products.js`)** is a regular JavaScript array. Each object is one demo product, including its name, price, category, description, and image.
- **Behavior (`assets/js/app.js`)** renders that catalog into product cards and listens for user actions. The cart is saved under the `onlineshop-cart-v1` key in LocalStorage, so it remains after a page refresh in the same browser.
- **Demo checkout** only displays a confirmation and clears the local demo bag. It does not ask for addresses or payment information, and it does not send an order to a server.

## Learning ideas

1. Change a product's name or price in `assets/js/products.js`, then refresh the page.
2. Find `renderProducts()` in `assets/js/app.js` to see how JavaScript turns data into HTML cards.
3. Find `.product-grid` and its media queries in `assets/css/styles.css` to explore how the cards change from desktop to mobile.
4. Change the `FREE_SHIPPING_THRESHOLD` value in `assets/js/app.js` and test the progress indicator in the bag.

## Later PHP/MySQL backend

This version intentionally has no backend. A future step could replace the hard-coded catalog with a PHP endpoint that reads products from MySQL, then use `fetch()` in `app.js` to load that data. Server-side order creation, input validation, sessions, and a trusted payment provider would need to be designed separately before accepting real orders.
# OnlineShop
# OnlineShop
