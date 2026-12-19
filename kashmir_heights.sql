-- Kashmir Heights Eco-Tourism Database Schema (Normalized 3NF, 10 Tables)
CREATE DATABASE IF NOT EXISTS kashmir_heights CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kashmir_heights;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('traveler', 'admin') DEFAULT 'traveler',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    specialty VARCHAR(150) NOT NULL,
    experience_years INT NOT NULL,
    languages VARCHAR(150) NOT NULL,
    bio TEXT NOT NULL,
    daily_rate_pkr INT NOT NULL,
    rating DECIMAL(2,1) DEFAULT 4.9,
    image_url VARCHAR(255) NOT NULL
);

CREATE TABLE eco_lodges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    valley_location VARCHAR(120) NOT NULL,
    sustainability_rating VARCHAR(80) NOT NULL,
    price_per_night_pkr INT NOT NULL,
    amenities TEXT NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL
);

CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    region VARCHAR(100) NOT NULL,
    duration_days INT NOT NULL,
    difficulty ENUM('Easy', 'Moderate', 'Challenging') NOT NULL,
    price_pkr INT NOT NULL,
    carbon_offset_kg INT NOT NULL,
    summary TEXT NOT NULL,
    itinerary TEXT NOT NULL,
    guide_id INT,
    lodge_id INT,
    image_url VARCHAR(255) NOT NULL,
    FOREIGN KEY (guide_id) REFERENCES guides(id) ON DELETE SET NULL,
    FOREIGN KEY (lodge_id) REFERENCES eco_lodges(id) ON DELETE SET NULL
);

CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, package_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

CREATE TABLE enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    package_id INT NULL,
    preferred_date DATE NOT NULL,
    guests INT NOT NULL,
    estimated_total_pkr INT NOT NULL,
    notes TEXT,
    status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
);

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(120) NOT NULL,
    sender_email VARCHAR(150) NOT NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gallery_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category ENUM('Valleys', 'Wildlife', 'Eco-Lodges', 'Culture') NOT NULL,
    location VARCHAR(120) NOT NULL,
    caption TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL
);

CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    author VARCHAR(100) NOT NULL,
    published_date DATE NOT NULL,
    excerpt TEXT NOT NULL,
    content TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL
);

INSERT INTO guides (name, specialty, experience_years, languages, bio, daily_rate_pkr, rating, image_url) VALUES
('Tariq Mahmood', 'High-Altitude Alpine Trekking & Leave-No-Trace', 12, 'Urdu, English, Kashmiri, Hindko', 'Certified mountain leader specializing in Ratti Gali and Saral Lake zero-waste expeditions.', 8500, 4.9, 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80'),
('Zainab Bibi', 'Botanical Ecology & Community Heritage Walks', 8, 'Urdu, English, Pahari', 'Ecologist leading medicinal flora walks in Leepa Valley and connecting travelers with women-led artisan cooperatives.', 7500, 5.0, 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80'),
('Kamran Siddiqui', 'Wildlife Conservation & Birdwatching', 10, 'Urdu, English, Gojri', 'Former Machiara National Park field researcher guiding ethical snow leopard and western tragopan tracking.', 9000, 4.8, 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80');

INSERT INTO eco_lodges (name, valley_location, sustainability_rating, price_per_night_pkr, amenities, description, image_url) VALUES
('Neelum Cedar Solar Retreat', 'Kel, Neelum Valley', 'Gold Certified - 100% Solar', 18500, 'Solar Heating, Rainwater Harvesting, Organic Farm-to-Table, Zero Single-Use Plastic', 'Constructed from reclaimed deodar timber overlooking the Neelum River with micro-hydro backup power.', 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=800&q=80'),
('Leepa Terraced Eco-Homestay', 'Leepa Valley', 'Community-Owned Heritage Stay', 14000, 'Traditional Walnut Wood Architecture, Composting Toilets, Local Kashmiri Wazwan', 'Authentic mud-and-timber mountain lodge run by local families preserving terraced red-rice farming.', 'https://images.unsplash.com/photo-1542718610-a1d656d1884c?auto=format&fit=crop&w=800&q=80'),
('Toli Pir Cloud Cabin', 'Rawalakot, Poonch', 'Zero-Carbon Timber Pod', 22000, 'Panoramic Pine Views, Greywater Filtration, Guided Sunrise Meditation', 'Minimal-footprint A-frame eco-cabins nestled amidst ancient blue pine forests at 8,800 ft.', 'https://images.unsplash.com/photo-1449158743715-0a90ebb6d2d8?auto=format&fit=crop&w=800&q=80');

INSERT INTO packages (title, region, duration_days, difficulty, price_pkr, carbon_offset_kg, summary, itinerary, guide_id, lodge_id, image_url) VALUES
('Ratti Gali Glacial Lake Zero-Waste Trek', 'Neelum Valley', 5, 'Moderate', 68000, 145, 'Five-day guided alpine trek to the glacial waters of Ratti Gali Lake with solar eco-lodge stays and reforestation offsets.', 'Day 1: Arrival in Keran & Eco-Briefing | Day 2: Dowarian to Base Camp | Day 3: Ratti Gali Glacial Lake Exploration | Day 4: Medicinal Flora Trail | Day 5: Departure.', 1, 1, 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=800&q=80'),
('Leepa Valley Cultural & Terraced Farm Immersion', 'Leepa Valley', 4, 'Easy', 52000, 110, 'Slow-travel cultural immersion staying in heritage walnut-wood homes, harvesting organic apples, and supporting local weavers.', 'Day 1: Muzaffarabad to Reshian | Day 2: Chananian Pine Forest Walk | Day 3: Red Rice Terraces & Looms | Day 4: Return Journey.', 2, 2, 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80'),
('Machiara Wildlife & Toli Pir Ridge Expedition', 'Machiara & Poonch', 6, 'Challenging', 84000, 180, 'Biodiversity expedition tracking rare Himalayan pheasants in Machiara National Park followed by ridge hikes at Toli Pir.', 'Day 1: Machiara Park Entry | Day 2-3: Dawn Birdwatching & Camera Trap Survey | Day 4: Transfer to Rawalakot | Day 5: Toli Pir Summit | Day 6: Departure.', 3, 3, 'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=800&q=80');

INSERT INTO gallery_items (title, category, location, caption, image_url) VALUES
('Dawn Mist over Neelum River', 'Valleys', 'Keran, Neelum Valley', 'Morning fog lifting across deodar-lined riverbanks.', 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80'),
('Alpine Meadow at Ratti Gali', 'Valleys', 'Dowarian Highlands', 'Wildflowers blooming beside snowmelt streams at 12,130 ft.', 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=800&q=80'),
('Solar Timber Eco-Lodge', 'Eco-Lodges', 'Kel Valley', 'Off-grid cedar cabin powered by rooftop photovoltaic arrays.', 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=800&q=80'),
('Himalayan Monal Habitat', 'Wildlife', 'Machiara National Park', 'Protected coniferous habitat supporting endangered Himalayan fauna.', 'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=800&q=80');

INSERT INTO blog_posts (title, slug, author, published_date, excerpt, content, image_url) VALUES
('How Community Eco-Lodges Are Protecting Azad Kashmir’s Deodar Forests', 'protecting-deodar-forests', 'Zainab Bibi', '2026-10-12', 'Discover how solar-heated homestays reduce firewood harvesting by 78% across Neelum and Leepa valleys.', 'Deforestation for winter heating has long threatened old-growth cedar forests in Azad Kashmir. Through our Bahawalpur Eco-Desk conservation fund, 15% of every PKR booking directly finances solar water heaters and insulated timber retrofits for partner village homestays.', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=800&q=80'),
('Packing Light & Leaving Zero Trace on High-Altitude Kashmir Treks', 'zero-trace-kashmir-treks', 'Tariq Mahmood', '2026-11-02', 'Essential sustainable gear checklist for glacial lake treks without single-use plastics.', 'Alpine ecosystems above 11,000 feet take decades to recover from soil compaction and litter. We equip every trekking group with UV water purifiers, biodegradable soaps, and pack-out waste pouches.', 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=800&q=80');
