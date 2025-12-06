CREATE TABLE IF NOT EXISTS User (
	email VARCHAR(256) PRIMARY KEY,
	username VARCHAR(64) NOT NULL,
	password VARCHAR(256) NOT NULL,
	pp_path VARCHAR(256) DEFAULT '/asset/image/default_pp.jpg',
	is_admin BOOLEAN DEFAULT FALSE,
	is_company BOOLEAN
);

CREATE TABLE IF NOT EXISTS Ad (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	seller_email VARCHAR(256) NOT NULL,
	content TEXT,
	is_used BOOLEAN NOT NULL,
	mileage INT UNSIGNED,
	make VARCHAR(32),
	model VARCHAR(64),
	color VARCHAR(32),
	body_type VARCHAR(64),
	transmission VARCHAR(64),
	engine_type VARCHAR(64),
	engine_power SMALLINT UNSIGNED, # en kW
	drive_type VARCHAR(64),
	door_number TINYINT UNSIGNED,
	seat_number TINYINT UNSIGNED,
	direct_CO2_emission DECIMAL, # en g/km
	curb_weight DECIMAL, # en kg
	fuel_type VARCHAR(32),
	fuel_consumption DECIMAL, # en L/km
	battery_type VARCHAR(64),
	battery_capacity DECIMAL, # en kWh
	electric_range SMALLINT UNSIGNED, # en km
	ac_chargin_time SMALLINT UNSIGNED, # en min
	FOREIGN KEY (seller_email) REFERENCES User(email) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Picture (
	ad_id INT UNSIGNED AUTO_INCREMENT,
	picture_path VARCHAR(256),
	FOREIGN KEY (ad_id) REFERENCES Ad(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Favorite (
	user_email VARCHAR(256),
	ad_id INT UNSIGNED,
	FOREIGN KEY(user_email) REFERENCES User(email) ON DELETE CASCADE,
	FOREIGN KEY(ad_id) REFERENCES Ad(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Chat (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	ad_id INT UNSIGNED NOT NULL,
	seller_email VARCHAR(256),
	buyer_email VARCHAR(256),
	is_active BOOLEAN DEFAULT TRUE,
	FOREIGN KEY (ad_id) REFERENCES Ad(id),
	FOREIGN KEY (seller_email) REFERENCES User(email),
	FOREIGN KEY (buyer_email) REFERENCES User(email)
);

CREATE TABLE IF NOT EXISTS MMS (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	sender_email VARCHAR(256),
	chat_id INT UNSIGNED,
	msg_text TEXT DEFAULT '',
	send_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	is_read BOOLEAN DEFAULT FALSE,
	FOREIGN KEY (sender_email) REFERENCES User(email) ON DELETE CASCADE,
	FOREIGN KEY (chat_id) REFERENCES Chat(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Attachment (
	mms_id INT UNSIGNED,
	attachment_type VARCHAR(32),
	attachment_name VARCHAR(256),
	FOREIGN KEY (mms_id) REFERENCES MMS(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS FAQ (
	question VARCHAR(512) PRIMARY KEY,
	answer TEXT
);

CREATE TABLE IF NOT EXISTS ToS (
	number INT UNSIGNED PRIMARY KEY,
	header VARCHAR(512),
	content TEXT,
	last_modified DATE DEFAULT CURRENT_DATE
);

CREATE TABLE IF NOT EXISTS LegalNotice (
	number INT UNSIGNED PRIMARY KEY,
	header VARCHAR(512),
	content TEXT,
	last_modified DATE DEFAULT CURRENT_DATE
);
