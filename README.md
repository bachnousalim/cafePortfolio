# Café Portfolio Platform

A multi-tenant café portfolio platform built with Laravel where café owners can create professional websites by inputting their business information and selecting from pre-designed templates.

## Features

### Authentication System
- Separate authentication for admin and client users
- Client registration and login functionality
- Admin dashboard access control

### Client-Side Features
- User onboarding flow for new café owners
- Data input forms for café information:
  - Basic business details (name, description, hours)
  - Menu items with categories, prices, and descriptions
  - Contact information and location
  - Photo galleries
  - Social media links
- Template selection interface with preview functionality
- Real-time template switching with data persistence
- Portfolio preview and publishing options

### Admin-Side Features
- User management (view, edit, suspend client accounts)
- Template management (add, edit, delete templates)
- System analytics and reporting
- Content moderation tools

## Technical Specifications
- Built with Laravel 10+
- Flexible template system that separates data from presentation
- Normalized database schema that supports template switching
- Responsive design for all templates
- File upload functionality for images
- Tailwind CSS for styling (via CDN)

## Installation

1. Clone the repository:
```
git clone https://github.com/yourusername/cafe-portfolio.git
cd cafe-portfolio
```

2. Install dependencies:
```
composer install
```

3. Copy the `.env.example` file to `.env` and configure your environment:
```
cp .env.example .env
```

4. Generate an application key:
```
php artisan key:generate
```

5. Configure your database settings in the `.env` file.

6. Run migrations and seeders:
```
php artisan migrate --seed
```

7. Create a symbolic link for storage:
```
php artisan storage:link
```

8. Start the development server:
```
php artisan serve
```

## Default Users

After running the seeders, the following users will be available:

- Admin User:
  - Email: admin@example.com
  - Password: password

- Client User:
  - Email: client@example.com
  - Password: password

## Database Schema

The platform uses the following database tables:
- `users`: Store user information
- `roles`: Define user roles (admin, client)
- `cafes`: Store café information
- `templates`: Store template designs
- `cafe_template`: Pivot table for café-template relationships
- `menu_categories`: Store menu categories for cafés
- `menu_items`: Store menu items for categories
- `galleries`: Store gallery information
- `gallery_images`: Store images for galleries
- `social_links`: Store social media links for cafés

## File Storage

Uploaded files are stored in the following directories:
- Café logos: `storage/app/public/cafe/logos`
- Café cover images: `storage/app/public/cafe/covers`
- Menu item images: `storage/app/public/menu/items`
- Gallery images: `storage/app/public/gallery/images`
- Template thumbnails: `storage/app/public/templates/thumbnails`

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
