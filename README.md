# 🏠 Home Service Booking System

A web-based platform where customers can book trusted professionals for home services such as cleaning, plumbing, electrical work, painting, repairs and gardening. It includes a customer panel, a full-featured admin panel and an AI chatbot for assistance.


live demo : https://ankittp1.gamer.free/

live demo [admin panel login pages] : https://ankittp1.gamer.free/admin/login.php
---

## ✨ Features

### 👤 Customer Panel
- Register / login / logout
- Browse services and select a service provider
- Book a service, confirm booking and view booking details
- Booking history (all bookings)
- Online payment and invoice
- Feedback and reviews
- Profile and account settings
- Help / support page
- Customer dashboard

### 🛠️ Admin Panel
- Secure admin login and admin creation
- Dashboard with overview of the platform
- User management
- Service provider management
- Service and category management
- Booking management
- Payment tracking
- Reviews management
- Reports
- Notifications
- Login activity tracking
- Platform settings

### 🤖 AI Chatbot
- AI-powered chatbot for customer assistance
- Chatbot API endpoint
- AI logs in the admin panel to monitor chatbot conversations

### Services Offered
| Service | Description |
|---|---|
| 🧹 Cleaning | Regular upkeep, deep cleaning and sanitizing |
| 🚿 Plumbing | Leak fixes, pipe installation, bathroom repairs |
| ⚡ Electrician | Wiring, fixture installation, appliance setup |
| 🎨 Painting & Renovation | Interior and exterior painting |
| 🔧 Handyman | Small repairs, furniture assembly, odd jobs |
| 🌿 Landscaping & Gardening | Lawn care, garden maintenance, landscape design |

---

## 🛠️ Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Server:** Apache (XAMPP)

---

## 📁 Project Structure

```
home-service-booking/
├── index.php                 # Landing page
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   ├── create-admin.php
│   ├── users.php
│   ├── providers.php
│   ├── services.php
│   ├── categories.php
│   ├── bookings.php
│   ├── payments.php
│   ├── reviews.php
│   ├── reports.php
│   ├── notifications.php
│   ├── login-activity.php
│   ├── settings.php
│   ├── chatbot.php
│   ├── chatbot-api.php
│   └── ai-logs.php
├── customer/
│   ├── dashboard.php
│   ├── book-service.php
│   ├── select-provider.php
│   ├── get-services.php
│   ├── get-providers.php
│   ├── booking.php
│   ├── booking-confirm.php
│   ├── booking-details.php
│   ├── bookings.php
│   ├── payment.php
│   ├── invoice.php
│   ├── feedback.php
│   ├── profile.php
│   ├── settings.php
│   ├── help.php
│   └── logout.php
├── includes/
│   ├── db.php                # Database connection
│   ├── admin-auth.php        # Admin session/auth check
│   ├── admin-header.php
│   └── admin-sidebar.php
├── pages/                    # Public pages (services, about, contact, login, etc.)
└── asstes/                   # CSS, images and other static files
```

---

## 🚀 Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (PHP + Apache + MySQL)
- A web browser

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/<your-username>/<your-repo-name>.git
   ```

2. **Move the project into the XAMPP `htdocs` folder**
   ```
   C:\xampp\htdocs\<your-folder-name>
   ```

3. **Create the database**
   - Start **Apache** and **MySQL** from the XAMPP control panel
   - Open `http://localhost/phpmyadmin`
   - Create a new database and import the `.sql` file from the `database/` folder

4. **Configure the database connection**
   - Open `includes/db.php` and update the host, username, password and database name

5. **Run the project**
   - Website: `http://localhost/<your-folder-name>/`
   - Admin panel: `http://localhost/<your-folder-name>/admin/login.php`

### Default Admin
Create the first admin account using `admin/create-admin.php`.

> ⚠️ Remove or protect `create-admin.php` after creating your admin account.

---

## 🔐 Security Notes
- Never commit real database passwords or API keys. Keep them out of version control (e.g. use a `.gitignore`ed config file).
- Change default credentials before deploying.

---

## 🗺️ Roadmap

- [x] Customer panel
- [x] Admin panel (all modules)
- [x] AI chatbot with admin logs
- [ ] Email / SMS notifications
- [ ] Live payment gateway integration
- [ ] Deployment guide

---

## 🤝 Contributing

Contributions, issues and feature requests are welcome.

1. Fork the project
2. Create your feature branch (`git checkout -b feature/new-feature`)
3. Commit your changes (`git commit -m "Add new feature"`)
4. Push to the branch (`git push origin feature/new-feature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).

---

## 👤 Author

**Your Name**
- GitHub: [@your-username](https://github.com/your-username)

---

⭐ If you like this project, give it a star on GitHub!
