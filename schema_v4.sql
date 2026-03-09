-- schema_v4.sql

-- Expand HOROSCOPES table with Deep Planetary Placements

ALTER TABLE horoscopes
    -- RASI Chart Placements (Value: 1-12 representing Houses)
    ADD COLUMN r_lagnam INT DEFAULT 0,
    ADD COLUMN r_sun INT DEFAULT 0,
    ADD COLUMN r_moon INT DEFAULT 0,
    ADD COLUMN r_mars INT DEFAULT 0,
    ADD COLUMN r_mercury INT DEFAULT 0,
    ADD COLUMN r_jupiter INT DEFAULT 0,
    ADD COLUMN r_venus INT DEFAULT 0,
    ADD COLUMN r_saturn INT DEFAULT 0,
    ADD COLUMN r_rahu INT DEFAULT 0,
    ADD COLUMN r_ketu INT DEFAULT 0,
    ADD COLUMN r_mandi INT DEFAULT 0,

    -- RASI Vakkiram (Retrograde) states (Value: 0/1)
    ADD COLUMN rv_mars TINYINT(1) DEFAULT 0,
    ADD COLUMN rv_mercury TINYINT(1) DEFAULT 0,
    ADD COLUMN rv_jupiter TINYINT(1) DEFAULT 0,
    ADD COLUMN rv_venus TINYINT(1) DEFAULT 0,
    ADD COLUMN rv_saturn TINYINT(1) DEFAULT 0,

    -- AMSHA Chart Placements (Value: 1-12 representing Houses)
    ADD COLUMN a_lagnam INT DEFAULT 0,
    ADD COLUMN a_sun INT DEFAULT 0,
    ADD COLUMN a_moon INT DEFAULT 0,
    ADD COLUMN a_mars INT DEFAULT 0,
    ADD COLUMN a_mercury INT DEFAULT 0,
    ADD COLUMN a_jupiter INT DEFAULT 0,
    ADD COLUMN a_venus INT DEFAULT 0,
    ADD COLUMN a_saturn INT DEFAULT 0,
    ADD COLUMN a_rahu INT DEFAULT 0,
    ADD COLUMN a_ketu INT DEFAULT 0,
    ADD COLUMN a_mandi INT DEFAULT 0,

    -- AMSHA Vakkiram (Retrograde) states (Value: 0/1)
    ADD COLUMN av_mars TINYINT(1) DEFAULT 0,
    ADD COLUMN av_mercury TINYINT(1) DEFAULT 0,
    ADD COLUMN av_jupiter TINYINT(1) DEFAULT 0,
    ADD COLUMN av_venus TINYINT(1) DEFAULT 0,
    ADD COLUMN av_saturn TINYINT(1) DEFAULT 0;
