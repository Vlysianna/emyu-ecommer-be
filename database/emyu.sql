-- -----------------------------------------
-- USERS
-- -----------------------------------------
CREATE TABLE users (
    id              VARCHAR(36) PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    email           VARCHAR(100) UNIQUE NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    phone           VARCHAR(20),
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- -----------------------------------------
-- CATEGORIES
-- -----------------------------------------
CREATE TABLE categories (
    id          VARCHAR(36) PRIMARY KEY,
    name        VARCHAR(100) NOT NULL
);

-- -----------------------------------------
-- PRODUCTS
-- -----------------------------------------
CREATE TABLE products (
    id                  VARCHAR(36) PRIMARY KEY,
    name                VARCHAR(150) NOT NULL,
    description         TEXT,
    price               DECIMAL(12,2) NOT NULL,
    category_id         VARCHAR(36),
    is_customizable     BOOLEAN DEFAULT FALSE,
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- -----------------------------------------
-- PRODUCT IMAGES
-- -----------------------------------------
CREATE TABLE product_images (
    id          VARCHAR(36) PRIMARY KEY,
    product_id  VARCHAR(36) NOT NULL,
    image_url   TEXT NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- -----------------------------------------
-- PRODUCT VARIANTS (ukuran/stok)
-- -----------------------------------------
CREATE TABLE product_variants (
    id              VARCHAR(36) PRIMARY KEY,
    product_id      VARCHAR(36) NOT NULL,
    size            VARCHAR(20) NOT NULL,
    stock           INT DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- -----------------------------------------
-- CARTS
-- -----------------------------------------
CREATE TABLE carts (
    id          VARCHAR(36) PRIMARY KEY,
    user_id     VARCHAR(36) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- -----------------------------------------
-- CART ITEMS
-- -----------------------------------------
CREATE TABLE cart_items (
    id                  VARCHAR(36) PRIMARY KEY,
    cart_id             VARCHAR(36) NOT NULL,
    product_variant_id  VARCHAR(36) NOT NULL,
    quantity            INT NOT NULL DEFAULT 1,
    custom_name         VARCHAR(50),
    custom_number       VARCHAR(5),
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (product_variant_id) REFERENCES product_variants(id)
);

-- -----------------------------------------
-- SHIPPING ADDRESSES
-- -----------------------------------------
CREATE TABLE shipping_addresses (
    id              VARCHAR(36) PRIMARY KEY,
    user_id         VARCHAR(36) NOT NULL,
    receiver_name   VARCHAR(100) NOT NULL,
    phone           VARCHAR(20) NOT NULL,
    address         TEXT NOT NULL,
    city            VARCHAR(100) NOT NULL,
    postal_code     VARCHAR(10) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- -----------------------------------------
-- ORDERS
-- -----------------------------------------
CREATE TABLE orders (
    id                  VARCHAR(36) PRIMARY KEY,
    user_id             VARCHAR(36) NOT NULL,
    order_number        VARCHAR(50) UNIQUE NOT NULL,
    total_amount        DECIMAL(12,2) NOT NULL,
    shipping_cost       DECIMAL(12,2) NOT NULL,
    status              ENUM('pending','paid','packed','shipped','delivered','canceled') DEFAULT 'pending',
    payment_method      ENUM('qris','bank_transfer','ewallet') NOT NULL,
    shipping_address_id VARCHAR(36),
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (shipping_address_id) REFERENCES shipping_addresses(id)
);

-- -----------------------------------------
-- ORDER ITEMS
-- -----------------------------------------
CREATE TABLE order_items (
    id                  VARCHAR(36) PRIMARY KEY,
    order_id            VARCHAR(36) NOT NULL,
    product_variant_id  VARCHAR(36) NOT NULL,
    price               DECIMAL(12,2) NOT NULL,
    quantity            INT NOT NULL,
    custom_name         VARCHAR(50),
    custom_number       VARCHAR(5),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_variant_id) REFERENCES product_variants(id)
);

-- -----------------------------------------
-- PAYMENTS
-- -----------------------------------------
CREATE TABLE payments (
    id              VARCHAR(36) PRIMARY KEY,
    order_id        VARCHAR(36) NOT NULL,
    payment_status  ENUM('unpaid','paid','expired') DEFAULT 'unpaid',
    payment_code    VARCHAR(100),
    paid_at         TIMESTAMP NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- -----------------------------------------
-- REVIEWS
-- -----------------------------------------
CREATE TABLE reviews (
    id          VARCHAR(36) PRIMARY KEY,
    user_id     VARCHAR(36) NOT NULL,
    product_id  VARCHAR(36) NOT NULL,
    rating      INT CHECK (rating BETWEEN 1 AND 5),
    comment     TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
