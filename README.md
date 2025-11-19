# 🚀 Infinity Developers - Premium Agency Management System

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

**A modern, feature-rich agency management system with a stunning dark UI**

[Features](#-features) • [Installation](#-installation) • [Demo](#-demo) • [Documentation](#-documentation) • [Contributing](#-contributing)

</div>

---

## 📸 Screenshots

### Public Website
- **Premium Dark Theme** with glassmorphism effects
- **Responsive Design** for all devices
- **Dynamic Branding** from admin settings
- **SEO Optimized** with meta tags

### Admin Dashboard
- **Modern Dark UI** with smooth animations
- **Complete Content Management** for all sections
- **Branding Customization** (logo, colors, favicon)
- **Real-time Statistics** and analytics

---

## ✨ Features

### 🎨 **Public Website**
- ✅ **Modern Dark Theme** - Premium glassmorphism design
- ✅ **Dynamic Branding** - Logo, colors, and content from admin
- ✅ **Portfolio Showcase** - Beautiful project galleries with detail pages
- ✅ **Blog System** - Full-featured blog with categories and tags
- ✅ **Product Catalog** - Showcase your products and services
- ✅ **Contact Form** - Integrated contact management
- ✅ **SEO Optimized** - Meta tags, structured data
- ✅ **Responsive Design** - Mobile-first approach

### 🛠️ **Admin Dashboard**
- ✅ **Content Management**
  - Blog Posts (with categories & tags)
  - Products & Services
  - Portfolio Projects
  - Testimonials
  - Messages/Inquiries

- ✅ **Branding & Settings**
  - Logo & Favicon Upload
  - Color Scheme Customization
  - Agency Information
  - Contact Details
  - Social Media Links
  - SEO Configuration

- ✅ **User Management**
  - Role-based access (Admin/User)
  - Secure authentication
  - Profile management

### 🎯 **Advanced Features**
- 📊 **Dashboard Analytics** - Real-time statistics
- 🔍 **Search & Filter** - Advanced content filtering
- 📱 **Mobile Responsive** - Works on all devices
- ⚡ **Performance Optimized** - Cached settings, lazy loading
- 🎨 **Customizable UI** - Change colors, logo, and branding
- 📧 **Email Notifications** - Contact form submissions
- 🔒 **Secure** - CSRF protection, input validation

---

## 🚀 Installation

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/MariaDB

### Quick Start

```bash
# Clone the repository
git clone https://github.com/yourusername/infinity-agency.git
cd infinity-agency

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agency
DB_USERNAME=root
DB_PASSWORD=

# Run migrations and seed demo data
php artisan migrate:fresh --seed

# Create storage link
php artisan storage:link

# Build assets
npm run build

# Start development server
php artisan serve
```

Visit `http://localhost:8000` to see your site!

### Admin Access
- **URL**: `http://localhost:8000/admin/dashboard`
- **Email**: `admin@infinity.com`
- **Password**: `password`

---

## 📦 What's Included

### Database Schema
- ✅ Users (with roles)
- ✅ Blog Posts (with categories & tags)
- ✅ Products
- ✅ Services
- ✅ Portfolio Projects
- ✅ Testimonials
- ✅ Messages/Contact Forms
- ✅ Site Settings
- ✅ Categories & Tags

### Pre-seeded Demo Data
- 1 Admin User
- 4 Categories
- 7 Tags
- 4 Services
- 3 Products
- 3 Portfolio Projects
- 3 Testimonials
- 2 Blog Posts
- Complete Site Settings

---

## 🎨 Customization

### Branding
1. Login to admin dashboard
2. Navigate to **System → Branding**
3. Upload your logo and favicon
4. Set your agency name and tagline
5. Choose your brand colors
6. Save changes - updates appear instantly!

### Site Settings
1. Go to **System → Settings**
2. Update contact information
3. Add social media links
4. Configure SEO meta tags
5. Customize footer text

### Content Management
- **Blog**: Create posts with categories and tags
- **Portfolio**: Add projects with images and details
- **Products**: Showcase your offerings
- **Services**: List your services
- **Testimonials**: Display client feedback

---

## 🛠️ Tech Stack

### Backend
- **Laravel 12** - PHP Framework
- **MySQL** - Database
- **Laravel Breeze** - Authentication

### Frontend
- **Tailwind CSS** - Utility-first CSS
- **Alpine.js** - Lightweight JavaScript
- **Font Awesome** - Icons
- **Vite** - Build tool

### Design
- **Glassmorphism** - Modern UI effects
- **Dark Theme** - Premium dark mode
- **Responsive** - Mobile-first design
- **Animations** - Smooth transitions

---

## 📚 Documentation

### Helper Functions

```php
// Get any site setting
$siteName = setting('site_name', 'Default Name');

// Get file/image settings with full URL
$logoUrl = asset_setting('logo');
$faviconUrl = asset_setting('favicon');
```

### Routes

#### Public Routes
- `/` - Home page
- `/about` - About page
- `/services` - Services listing
- `/products` - Products catalog
- `/portfolio` - Portfolio gallery
- `/portfolio/{slug}` - Portfolio detail
- `/blog` - Blog listing
- `/blog/{slug}` - Blog post detail
- `/contact` - Contact form

#### Admin Routes
- `/admin/dashboard` - Dashboard
- `/admin/posts` - Blog management
- `/admin/products` - Product management
- `/admin/services` - Service management
- `/admin/portfolios` - Portfolio management
- `/admin/testimonials` - Testimonial management
- `/admin/categories` - Category management
- `/admin/tags` - Tag management
- `/admin/messages` - Contact messages
- `/admin/settings` - Site settings
- `/admin/branding` - Branding customization

---

## 🤝 Contributing

We welcome contributions! Here's how you can help:

### Getting Started
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Contribution Guidelines
- Follow PSR-12 coding standards
- Write clear commit messages
- Add tests for new features
- Update documentation as needed
- Ensure all tests pass before submitting PR

### Areas for Contribution
- 🐛 Bug fixes
- ✨ New features
- 📝 Documentation improvements
- 🎨 UI/UX enhancements
- ⚡ Performance optimizations
- 🌍 Translations/i18n

---

## 🔧 Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
# Fix code style
./vendor/bin/pint
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Optimize Application
```bash
php artisan optimize
```

---

## 📝 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

---

## 🙏 Acknowledgments

- Laravel Framework
- Tailwind CSS
- Font Awesome
- Alpine.js
- All contributors and supporters

---

## 📞 Support

- **Documentation**: [Link to docs]
- **Issues**: [GitHub Issues](https://github.com/yourusername/infinity-agency/issues)
- **Discussions**: [GitHub Discussions](https://github.com/yourusername/infinity-agency/discussions)
- **Email**: support@infinity.com

---

## 🗺️ Roadmap

### Version 2.0 (Planned)
- [ ] Multi-language support
- [ ] Advanced analytics dashboard
- [ ] Email marketing integration
- [ ] Client portal
- [ ] Invoice & payment management
- [ ] Team member management
- [ ] Project management tools
- [ ] REST API
- [ ] Mobile app

---

<div align="center">

**Made with ❤️ by Infinity Developers**

[Website](https://infinity.com) • [Twitter](https://twitter.com/infinity) • [LinkedIn](https://linkedin.com/company/infinity)

⭐ Star us on GitHub — it helps!

</div>
