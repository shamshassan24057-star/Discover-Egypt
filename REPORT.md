# Discover Egypt — Project Report

## Project idea
Discover Egypt is a dynamic tourism website that presents Egyptian destinations and travel information. Visitors can browse published destinations, search for places, filter by category, and open a page containing the full description of a selected destination.

## Main features
- Responsive public homepage built with Bootstrap.
- Destination cards loaded dynamically from MySQL.
- Search and category filtering.
- Destination details page.
- Admin sign-in and dashboard.
- Add and view categories.
- Add, list, publish/draft, and delete posts with confirmation.

## Technologies
PHP, MySQL, PDO, Bootstrap 5, HTML, CSS, and JavaScript. The project is designed to run locally using XAMPP.

## Database design
The database contains `categories`, `posts`, and `admins`. Each post belongs to one category through `posts.category_id`, creating a one-to-many relationship between categories and posts. The foreign key protects referential integrity.

## Testing checklist
- [ ] Apache and MySQL start in XAMPP.
- [ ] `database.sql` imports successfully.
- [ ] Homepage displays the four sample destinations.
- [ ] Search and category filter return relevant results.
- [ ] Destination details page opens for a selected post.
- [ ] Admin login accepts the provided local credentials.
- [ ] A new category can be added and appears in the list.
- [ ] A new post can be added and appears on the homepage when published.
- [ ] Draft posts do not appear on the public homepage.
- [ ] Delete asks for confirmation and removes the selected post.

## Local access
Open `http://localhost/Discover_Egypt/`. Admin: `http://localhost/Discover_Egypt/admin/login.php`.

## Note
This report describes the supplied project and a test checklist. Mark each test only after running it on the student's own XAMPP installation. The project is intended for local classroom use; change the default admin password and add further security controls before any public deployment.
