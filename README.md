# 💻 TechByte - Tech News & Tutorials Blog

A PHP + MySQL blog CMS for tech articles, news, and tutorials.  
Built as a sister project to SpiceDiary — same structure, new topic.

---

## 🗂️ Project Structure

```
techbyte/
├── index.php               ← Homepage with filter
├── single_post.php         ← Article detail + comments
├── filter.php              ← Filtered articles
├── search.php              ← Search results
├── about.php               ← About page
├── contact.php             ← Contact form
├── create_admin.php        ← Run ONCE to create admin user
├── techbyte_database.sql   ← Database schema + sample data
│
├── includes/
│   ├── db.php              ← Database connection
│   ├── navbar.php          ← Public navbar
│   ├── footer.php          ← Public footer
│   ├── admin_header.php    ← Admin panel header
│   ├── admin_footer.php    ← Admin panel footer
│   └── admin_sidebar.php   ← Admin sidebar nav
│
├── admin/
│   ├── login.php           ← Admin login
│   ├── logout.php          ← Admin logout
│   ├── dashboard.php       ← Admin overview
│   ├── add_post.php        ← Add new article
│   ├── edit_post.php       ← Edit article
│   ├── delete_post.php     ← Delete article
│   ├── manage_posts.php    ← Articles table
│   ├── manage_categories.php ← Categories CRUD
│   ├── manage_comments.php   ← Approve/delete comments
│   ├── manage_contacts.php   ← View contact messages
│   └── reply_contact.php     ← Reply to contact message
│
└── uploads/                ← Article thumbnail images
```

---

## ⚙️ Setup Instructions

### 1. Import Database
- Open **phpMyAdmin** (or MySQL CLI)
- Create a database called: `techbyte_database`
- Import: `techbyte_database.sql`

### 2. Configure DB Connection
Edit `includes/db.php`:
```php
$conn = mysqli_connect("localhost", "root", "", "techbyte_database");
```
Change `root` / password as needed for your environment.

### 3. Create Admin User
- Visit: `http://localhost/techbyte/create_admin.php`
- This creates: `admin@techbyte.com` / `123456`
- **Delete `create_admin.php` after use!**

### 4. Admin Login
- Visit: `http://localhost/techbyte/admin/login.php`
- Email: `admin@techbyte.com`
- Password: `123456`

---

## 🔑 Key Differences from SpiceDiary

| SpiceDiary        | TechByte              |
|-------------------|-----------------------|
| `difficulty`      | `level` (Beginner / Intermediate / Advanced) |
| `cooking_time`    | `content_type` (Tutorial / News / Review / Opinion) |
| Recipes           | Tech Articles         |
| Green theme       | Dark Navy + Cyan theme |

---

## 🎨 Theme Colors
- Primary background: `#0d1b2a` (dark navy)
- Accent: `#00d4ff` (cyan)
- Page background: `#f5f7fa`
