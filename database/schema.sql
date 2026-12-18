CREATE TABLE IF NOT EXISTS products (
 id BIGSERIAL PRIMARY KEY,
 slug VARCHAR(100) NOT NULL UNIQUE,
 name VARCHAR(150) NOT NULL,
 description TEXT NOT NULL,
 price INTEGER NOT NULL CHECK(price >= 0),
 category VARCHAR(60) NOT NULL,
 image_url TEXT NOT NULL,
 is_featured BOOLEAN NOT NULL DEFAULT FALSE,
 is_active BOOLEAN NOT NULL DEFAULT TRUE,
 created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
INSERT INTO products(slug,name,description,price,category,image_url,is_featured) VALUES
('brown-sugar-boba','Brown Sugar Boba','Milk tea creamy dengan brown sugar dan pearl kenyal.',22000,'Brown Sugar','https://images.unsplash.com/photo-1558857563-b371033873b8?w=900&q=85',TRUE),
('classic-milk-tea','Classic Milk Tea','Teh susu klasik yang lembut dan menyegarkan.',18000,'Milk Tea','https://images.unsplash.com/photo-1558857563-b371033873b8?w=900&q=85',TRUE),
('taro-milk-boba','Taro Milk Boba','Rasa taro lembut dengan susu dan boba.',21000,'Milk Tea','https://images.unsplash.com/photo-1558857563-b371033873b8?w=900&q=85',FALSE),
('mango-fruit-tea','Mango Fruit Tea','Teh buah mangga dengan rasa segar.',19000,'Fruit Tea','https://images.unsplash.com/photo-1544145945-f90425340c7e?w=900&q=85',FALSE),
('strawberry-tea','Strawberry Tea','Perpaduan teh dan strawberry yang fruity.',19000,'Fruit Tea','https://images.unsplash.com/photo-1544145945-f90425340c7e?w=900&q=85',FALSE),
('matcha-cream-boba','Matcha Cream Boba','Matcha pilihan dengan lapisan cream lembut.',24000,'Premium','https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=900&q=85',TRUE),
('choco-hazelnut','Choco Hazelnut','Cokelat dan hazelnut dengan rasa rich.',23000,'Premium','https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=900&q=85',FALSE),
('oreo-milk-boba','Oreo Milk Boba','Susu creamy dengan taburan biskuit cokelat.',23000,'Premium','https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=900&q=85',FALSE)
ON CONFLICT(slug) DO NOTHING;
