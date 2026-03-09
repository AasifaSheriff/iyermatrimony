-- schema_v3.sql

-- 1. Massively expand the PROFILES table
ALTER TABLE profiles
    -- Primary Details
    ADD COLUMN profile_created_by VARCHAR(50) DEFAULT 'Self',
    ADD COLUMN religion VARCHAR(100) DEFAULT 'Hindu - Iyer',
    ADD COLUMN have_children VARCHAR(20) DEFAULT 'No',
    ADD COLUMN num_children VARCHAR(20) DEFAULT 'None',
    ADD COLUMN child_living_with VARCHAR(50) DEFAULT 'N/A',
    
    -- Family Details
    ADD COLUMN native_place VARCHAR(150),
    ADD COLUMN family_name VARCHAR(150),
    ADD COLUMN father_name VARCHAR(150),
    ADD COLUMN mother_name VARCHAR(150),
    ADD COLUMN brothers_count INT DEFAULT 0,
    ADD COLUMN brothers_married INT DEFAULT 0,
    ADD COLUMN sisters_count INT DEFAULT 0,
    ADD COLUMN sisters_married INT DEFAULT 0,
    ADD COLUMN family_about TEXT,
    
    -- Address Details (Communication)
    ADD COLUMN comm_address1 VARCHAR(255),
    ADD COLUMN comm_address2 VARCHAR(255),
    ADD COLUMN comm_country VARCHAR(100) DEFAULT 'India',
    ADD COLUMN comm_state VARCHAR(100),
    ADD COLUMN comm_city VARCHAR(100),
    ADD COLUMN comm_pincode VARCHAR(20),
    
    -- Address Details (Permanent)
    ADD COLUMN perm_address1 VARCHAR(255),
    ADD COLUMN perm_address2 VARCHAR(255),
    ADD COLUMN perm_country VARCHAR(100) DEFAULT 'India',
    ADD COLUMN perm_state VARCHAR(100),
    ADD COLUMN perm_city VARCHAR(100),
    ADD COLUMN perm_pincode VARCHAR(20),
    
    -- Personal Details (excluding 'height' which already exists)
    ADD COLUMN complexion VARCHAR(50),
    ADD COLUMN weight VARCHAR(50),
    ADD COLUMN body_type VARCHAR(50),
    ADD COLUMN special_cases VARCHAR(255) DEFAULT 'None',
    ADD COLUMN wearing_spectacles VARCHAR(10) DEFAULT 'No',
    ADD COLUMN fav_color VARCHAR(100),
    ADD COLUMN fav_food VARCHAR(100),
    
    -- Photos
    ADD COLUMN photo1 VARCHAR(255),
    ADD COLUMN photo2 VARCHAR(255),
    ADD COLUMN photo3 VARCHAR(255);

-- 2. Expand HOROSCOPES table with detailed ASTRO parameters
ALTER TABLE horoscopes
    -- excluding time_of_birth/place_of_birth since birth_time/birth_place already exist
    ADD COLUMN patham VARCHAR(50),
    ADD COLUMN birth_thisai VARCHAR(100),
    ADD COLUMN dasa_balance_years INT DEFAULT 0,
    ADD COLUMN dasa_balance_months INT DEFAULT 0,
    ADD COLUMN dasa_balance_days INT DEFAULT 0;
