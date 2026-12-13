-- Buzz & Bloom database tables (example: no admin account included)
-- AI Contribution: 30%
-- Independent Contribution: 70%
-- AI-assisted sections: Foreign key checks, table dependencies
-- Independently developed: table creation and attribute definition


SET FOREIGN_KEY_CHECKS = 0;

-- Drop old tables first
DROP TABLE IF EXISTS buzz_experience_requests;
DROP TABLE IF EXISTS buzz_payment;
DROP TABLE IF EXISTS buzz_orderdetails;
DROP TABLE IF EXISTS buzz_orders;
DROP TABLE IF EXISTS buzz_cart;
DROP TABLE IF EXISTS buzz_products;
DROP TABLE IF EXISTS buzz_categories;
DROP TABLE IF EXISTS buzz_brands;   -- no longer used
DROP TABLE IF EXISTS buzz_customer;

SET FOREIGN_KEY_CHECKS = 1;

-- Customers
CREATE TABLE buzz_customer (
    customer_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_name     VARCHAR(100) NOT NULL,
    customer_email    VARCHAR(100) NOT NULL,
    customer_pass     VARCHAR(255) NOT NULL,
    customer_contact  VARCHAR(20)  NOT NULL,
    customer_dob      DATE NULL,
    user_role         ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    -- Password reset
    reset_token_hash  CHAR(64) NULL,
    reset_expires     DATETIME NULL,
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (customer_id),
    UNIQUE KEY uq_buzz_customer_email (customer_email),
    KEY idx_buzz_customer_reset (reset_token_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories
CREATE TABLE buzz_categories (
    cat_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    cat_name  VARCHAR(100) NOT NULL,
    PRIMARY KEY (cat_id),
    UNIQUE KEY uq_buzz_cat_name (cat_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products (drinks)
CREATE TABLE buzz_products (
    product_id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_cat       INT UNSIGNED NOT NULL,
    product_title     VARCHAR(200) NOT NULL,
    product_price     DECIMAL(10,2) NOT NULL,
    product_desc      VARCHAR(500) NULL,
    product_image     VARCHAR(255) NULL,
    product_keywords  VARCHAR(100) NULL,
    is_alcoholic      TINYINT(1) NOT NULL DEFAULT 0,      -- 1 if the drink has alcohol
    alcohol_level     ENUM('none','low','high') NOT NULL DEFAULT 'none',
    volume_ml        INT UNSIGNED NULL,
    is_active         TINYINT(1) NOT NULL DEFAULT 1,  -- 1 = shown, 0 = hidden
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (product_id),
    KEY idx_buzz_products_cat (product_cat),
    CONSTRAINT fk_buzz_products_cat
        FOREIGN KEY (product_cat) REFERENCES buzz_categories (cat_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cart of logged-in customers
CREATE TABLE buzz_cart (
    cart_id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_id   INT UNSIGNED NOT NULL,
    customer_id  INT UNSIGNED NULL,
    ip_add       VARCHAR(45) NOT NULL,
    qty          INT UNSIGNED NOT NULL DEFAULT 1,
    added_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (cart_id),
    UNIQUE KEY uq_buzz_cart_customer_product (customer_id, product_id),
    KEY idx_buzz_cart_product (product_id),
    KEY idx_buzz_cart_customer (customer_id),
    CONSTRAINT fk_buzz_cart_product
        FOREIGN KEY (product_id) REFERENCES buzz_products (product_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_buzz_cart_customer
        FOREIGN KEY (customer_id) REFERENCES buzz_customer (customer_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders (from customers or guests)
CREATE TABLE buzz_orders (
    order_id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_id   INT UNSIGNED NULL,
    guest_name    VARCHAR(100) NULL,
    guest_email   VARCHAR(100) NULL,
    guest_key     CHAR(32) NULL,
    invoice_no   VARCHAR(50) NOT NULL,              -- order reference
    order_date    DATE NOT NULL,
    order_total   DECIMAL(10,2) NOT NULL,            -- GHS
    order_status  VARCHAR(30) NOT NULL DEFAULT 'pending',  -- pending or paid
    delivery_area     VARCHAR(60)  NULL,
    delivery_address  VARCHAR(200) NULL,
    delivery_phone    VARCHAR(20)  NULL,
    delivery_fee      DECIMAL(10,2) NOT NULL DEFAULT 0.00,  -- included in order_total
    PRIMARY KEY (order_id),
    UNIQUE KEY uq_buzz_orders_invoice (invoice_no),
    KEY idx_buzz_orders_customer (customer_id),
    CONSTRAINT fk_buzz_orders_customer
        FOREIGN KEY (customer_id) REFERENCES buzz_customer (customer_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order details
CREATE TABLE buzz_orderdetails (
    order_id    INT UNSIGNED NOT NULL,
    product_id  INT UNSIGNED NOT NULL,
    qty         INT UNSIGNED NOT NULL,
    unit_price  DECIMAL(10,2) NOT NULL,  -- price when ordered
    PRIMARY KEY (order_id, product_id),
    KEY idx_buzz_orderdetails_product (product_id),
    CONSTRAINT fk_buzz_orderdetails_order
        FOREIGN KEY (order_id) REFERENCES buzz_orders (order_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_buzz_orderdetails_product
        FOREIGN KEY (product_id) REFERENCES buzz_products (product_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Payments
CREATE TABLE buzz_payment (
    pay_id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    amt           DECIMAL(10,2) NOT NULL,
    customer_id   INT UNSIGNED NULL,
    order_id      INT UNSIGNED NOT NULL,
    currency      VARCHAR(10) NOT NULL DEFAULT 'GHS',
    payment_ref   VARCHAR(100) NULL,
    payment_date  DATE NOT NULL,
    PRIMARY KEY (pay_id),
    UNIQUE KEY uq_buzz_payment_ref (payment_ref),  -- one row per payment
    KEY idx_buzz_payment_customer (customer_id),
    KEY idx_buzz_payment_order (order_id),
    CONSTRAINT fk_buzz_payment_customer
        FOREIGN KEY (customer_id) REFERENCES buzz_customer (customer_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_buzz_payment_order
        FOREIGN KEY (order_id) REFERENCES buzz_orders (order_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Experience requests
CREATE TABLE buzz_experience_requests (
    request_id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_id       INT UNSIGNED NOT NULL,
    event_type        VARCHAR(100) NOT NULL,
    event_date        DATE NOT NULL,
    event_location    VARCHAR(200) NOT NULL,
    guest_count       INT UNSIGNED NOT NULL,
    drink_preferences VARCHAR(500) NULL,
    budget            DECIMAL(10,2) NULL,
    notes             VARCHAR(500) NULL,
    status            ENUM('pending','quoted','confirmed','declined') NOT NULL DEFAULT 'pending',
    quoted_price      DECIMAL(10,2) NULL,
    admin_note        VARCHAR(500) NULL,
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (request_id),
    KEY idx_buzz_requests_customer (customer_id),
    CONSTRAINT fk_buzz_requests_customer
        FOREIGN KEY (customer_id) REFERENCES buzz_customer (customer_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Starter categories
INSERT INTO buzz_categories (cat_name) VALUES
    ('Cocktails'),
    ('Mocktails'),
    ('Party Packs'),
    ('Seasonal');

-- Admin account: register on the site, then run this with your email
-- UPDATE buzz_customer SET user_role = 'admin' WHERE customer_email = 'your.email@example.com';
