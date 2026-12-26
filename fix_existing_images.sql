USE discover_egypt;

UPDATE posts
SET image_url = CASE title
  WHEN 'The Great Pyramids of Giza' THEN 'https://upload.wikimedia.org/wikipedia/commons/c/c0/The_Great_Pyramids_of_Giza_in_Egypt.jpg'
  WHEN 'Karnak Temple' THEN 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/aa/Karnak_temple_complex_12.jpg/1280px-Karnak_temple_complex_12.jpg'
  WHEN 'Philae Temple' THEN 'https://upload.wikimedia.org/wikipedia/commons/6/65/Flickr_-_archer10_%28Dennis%29_-_Egypt-6A-025.jpg'
  WHEN 'The Red Sea Coast' THEN 'https://upload.wikimedia.org/wikipedia/commons/6/65/Gesundes_Korallenriff_im_Roten_Meer_1.jpg'
  ELSE image_url
END
WHERE title IN (
  'The Great Pyramids of Giza',
  'Karnak Temple',
  'Philae Temple',
  'The Red Sea Coast'
);
