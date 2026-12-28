-- WordPress Starter Options & Pages Seed for TYPHON TERROR XIX Heavy Compact Excavator (web55)
-- Import safely on a fresh staging WordPress database (never overwrite live production without backup).
-- Sets site title, tagline, clean permalinks (/%postname%/), and Ecwid Store ID #80100025.
UPDATE wp_options SET option_value = 'TYPHON TERROR XIX Heavy Compact Excavator' WHERE option_name = 'blogname';
UPDATE wp_options SET option_value = 'Commercial Heavy Equipment Direct — Class 1' WHERE option_name = 'blogdescription';
UPDATE wp_options SET option_value = '/%postname%/' WHERE option_name = 'permalink_structure';
INSERT INTO wp_options (option_name, option_value, autoload) VALUES ('ecwid_store_id', '80100025', 'yes')
  ON DUPLICATE KEY UPDATE option_value = '80100025';