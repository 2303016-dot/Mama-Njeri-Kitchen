# Mama Njeri's Kitchen

This is a responsive one-page restaurant website for Mama Njeri's Kitchen, a Kenyan restaurant in Westlands, Nairobi. It is built with HTML, CSS, JavaScript, PHP and MySQL, and it runs on XAMPP.

**Student:** Milka Wangui Kirema (23/03016), BBIT, KCA University

## Features

- Sticky navigation bar and a homepage banner
- About Us and Services (Dine-In, Food Delivery, Outside Catering)
- Main meals and drinks menus
- Opening hours
- Food gallery: click a photo to see it bigger
- Special offer (Family Weekend Combo)
- Reservation form, checked with JavaScript and saved to MySQL with PHP
- Testimonials and contact information
- Staff page that lists all saved reservations
- Layout that works on phone, tablet and desktop

## Folder Structure

```
Mama-Njeri-Kitchen/
├── index.php                  opens html/index.html
├── html/
│   └── index.html             the website
├── css/
│   └── style.css              styling and responsive layout
├── javascript/
│   └── script.js              form checks, messages, gallery pop-up
├── php/
│   ├── db_connect.php         connects to MySQL
│   ├── reserve.php            checks and saves a reservation
│   └── view_reservations.php  shows saved reservations
├── images/                    website photos
└── database/
    └── mama_njeri_kitchen.sql database and reservations table
```

## How to Run It

1. Install XAMPP, then start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `Mama-Njeri-Kitchen` folder into `C:\xampp\htdocs\`.
3. Open http://localhost/phpmyadmin, click **Import**, choose `database/mama_njeri_kitchen.sql` and click **Import** (or **Go**).
4. Open http://localhost/Mama-Njeri-Kitchen/ in your browser.
5. Fill in the reservation form. After it saves, you get a reservation number such as `MNK-0001`.
6. To see all saved reservations, open http://localhost/Mama-Njeri-Kitchen/php/view_reservations.php.

> The database login in `php/db_connect.php` uses the XAMPP defaults: user `root` with no password.

## Image Credits

The food photos come from free stock image sites (Unsplash, Pexels and Wikimedia Commons).
