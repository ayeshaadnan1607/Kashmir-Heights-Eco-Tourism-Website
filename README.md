# Kashmir Heights Eco-Tourism Web Application (HTML-First + PHP/MySQL + PKR + Heart Wishlist)

## Structure
- **10 HTML5 Pages:** `index.html`, `packages.html`, `guides.html`, `lodges.html`, `enquiry.html`, `gallery.html`, `blog.html`, `contact.html`, `login.html`, `404.html`
- **7 PHP Backend & Portal Files:** `api/toggle_favorite.php`, `api/submit_enquiry.php`, `api/submit_contact.php`, `api/auth_handler.php`, `includes/db.php`, `includes/auth.php`, `dashboard.php`
- **Heart Wishlist Feature:** Authenticated users can click the heart button (`♡` / `♥`) on any package card in `index.html` or `packages.html` to save/unsave expeditions in MySQL (`favorites` table) and manage them in `dashboard.php`. Unauthenticated clicks prompt sign-up/sign-in.
