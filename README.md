# 🎯 Spin and Win - Laravel Gaming Platform

A complete Laravel-based gaming platform where players can stake money and win real cash prizes through fair and transparent gameplay.

## 🚀 Features

### 🎮 Core Gaming Features
- **5 Stake Categories**: ₦100, ₦200, ₦300, ₦400, ₦500
- **Fair Gaming**: 10 players per game with automatic random winner selection
- **Prize Distribution**: 45% (1st), 25% (2nd), 15% (3rd), 15% (house)
- **Real-time Updates**: Live game status and player counts
- **Instant Payouts**: Winners receive prizes immediately

### 💰 Wallet System
- **Multi-balance**: Main balance + Bonus balance
- **Secure Payments**: Integration ready for Paystack/Flutterwave
- **Transaction History**: Complete audit trail
- **Instant Deposits**: Funds available immediately
- **Quick Withdrawals**: 24-hour processing

### 🎨 Modern UI/UX
- **Responsive Design**: Mobile-first approach
- **Bootstrap 5**: Modern, clean interface
- **Game Themes**: Engaging colors and animations
- **SEO Optimized**: Meta tags, Open Graph, schema markup
- **Accessibility**: WCAG compliant design

### 🔐 Security Features
- **Authentication**: Email/phone verification
- **Authorization**: Role-based access control
- **CSRF Protection**: All forms secured
- **Input Validation**: Server-side validation
- **Secure Transactions**: Encrypted data transmission

### 📊 Admin Features
- **Dashboard**: Comprehensive platform overview
- **User Management**: View and manage users
- **Game Control**: Manual spin triggers
- **Transaction Monitoring**: Full financial audit
- **Export Tools**: Data export capabilities

## 🛠️ Technical Stack

- **Framework**: Laravel 9+
- **Database**: MySQL
- **Frontend**: Blade Templates + Bootstrap 5
- **Icons**: Font Awesome 6
- **Animations**: Animate.css
- **Payment**: Paystack/Flutterwave ready
- **Security**: Laravel Sanctum

## 📦 Installation

### Prerequisites
- PHP 8.0+
- Composer
- MySQL 5.7+
- Node.js & NPM

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd SpinAndWin
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database configuration**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spinandwin
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed --class=TestDataSeeder
   ```

6. **Start the server**
   ```bash
   php artisan serve
   ```

## 🎯 Game Logic

### How It Works
1. **Player Selection**: Users choose stake amount (₦100-₦500)
2. **Game Formation**: 10 players needed per stake category
3. **Automatic Spin**: Game starts when full
4. **Winner Selection**: Cryptographically secure random selection
5. **Prize Distribution**: Instant payout to winners

### Prize Structure
| Stake Amount | 1st Place (45%) | 2nd Place (25%) | 3rd Place (15%) | House (15%) |
|--------------|-----------------|-----------------|-----------------|-------------|
| ₦100         | ₦450           | ₦250           | ₦150           | ₦150        |
| ₦200         | ₦900           | ₦500           | ₦300           | ₦300        |
| ₦300         | ₦1,350         | ₦750           | ₦450           | ₦450        |
| ₦400         | ₦1,800         | ₦1,000         | ₦600           | ₦600        |
| ₦500         | ₦2,250         | ₦1,250         | ₦750           | ₦750        |

## 👥 User Accounts

### Test Accounts
- **Admin**: admin@spinandwin.ng / password
- **User**: user1@example.com / password

### User Features
- **Dashboard**: Wallet balance, active games, recent winnings
- **Game History**: Complete gaming activity log
- **Wallet Management**: Deposits, withdrawals, transactions
- **Winner Announcements**: Public winners page

## 🔧 Configuration

### Payment Integration
```env
PAYSTACK_PUBLIC_KEY=your_paystack_public_key
PAYSTACK_SECRET_KEY=your_paystack_secret_key
PAYSTACK_PAYMENT_URL=https://api.paystack.co
```

### Email Configuration
```env
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

### SMS Configuration
```env
SMS_PROVIDER=termii
TERMII_API_KEY=your_termii_api_key
TERMII_SENDER_ID=SpinWin
```

## 📱 API Endpoints

### Public Endpoints
- `GET /` - Homepage
- `GET /winners` - Public winners page
- `GET /terms` - Terms and conditions
- `GET /privacy` - Privacy policy

### Authenticated Endpoints
- `GET /home` - User dashboard
- `GET /games/stake` - Place stake page
- `POST /games/stake` - Place stake
- `GET /wallet` - Wallet overview
- `POST /wallet/deposit` - Process deposit
- `POST /wallet/withdraw` - Process withdrawal

### Admin Endpoints
- `GET /admin` - Admin dashboard
- `POST /admin/trigger-spin/{game}` - Manual spin trigger
- `GET /admin/export/{type}` - Export data

## 🎨 Customization

### Themes
The application uses CSS custom properties for easy theming:
```css
:root {
    --primary-color: #007bff;
    --success-color: #28a745;
    --warning-color: #ffc107;
    --danger-color: #dc3545;
    --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
```

### Game Settings
Modify game parameters in `config/game.php`:
```php
return [
    'stake_amounts' => [100, 200, 300, 400, 500],
    'max_players_per_game' => 10,
    'prize_distribution' => [
        'first' => 0.45,
        'second' => 0.25,
        'third' => 0.15,
        'house' => 0.15,
    ],
];
```

## 🔒 Security

### Best Practices Implemented
- **Input Validation**: All user inputs validated
- **CSRF Protection**: All forms protected
- **SQL Injection Prevention**: Eloquent ORM used
- **XSS Protection**: Blade template escaping
- **Authentication**: Laravel's built-in auth
- **Authorization**: Middleware and policies
- **Rate Limiting**: API and form submissions
- **Secure Headers**: Security headers configured

### Responsible Gaming
- **Age Verification**: 18+ only
- **Spending Limits**: Configurable limits
- **Self-exclusion**: Account suspension options
- **Support Resources**: Gambling addiction help

## 📊 Monitoring

### Logs
- **Application Logs**: `storage/logs/laravel.log`
- **Game Logs**: Detailed game activity logging
- **Transaction Logs**: All financial activities
- **Security Logs**: Authentication and authorization events

### Performance
- **Database Indexing**: Optimized queries
- **Caching**: Redis/Memcached ready
- **Queue Jobs**: Background processing
- **Asset Optimization**: Minified CSS/JS

## 🚀 Deployment

### Production Checklist
- [ ] Environment variables configured
- [ ] Database migrations run
- [ ] SSL certificate installed
- [ ] Payment gateway configured
- [ ] Email service configured
- [ ] SMS service configured
- [ ] Backup system configured
- [ ] Monitoring tools installed

### Server Requirements
- **PHP**: 8.0+ with required extensions
- **Web Server**: Apache/Nginx
- **Database**: MySQL 5.7+ or PostgreSQL 10+
- **Memory**: 512MB minimum, 1GB recommended
- **Storage**: 10GB minimum

## 📞 Support

### Contact Information
- **Email**: support@spinandwin.ng
- **Phone**: +234 (0) 800 SPIN WIN
- **Address**: Lagos, Nigeria

### Documentation
- **API Docs**: Available at `/docs`
- **User Guide**: Available at `/help`
- **Developer Guide**: This README

## 📄 License

This project is proprietary software. All rights reserved.

## 🤝 Contributing

This is a private project. For feature requests or bug reports, please contact the development team.

---

**Built with ❤️ in Nigeria** 🇳🇬

*Spin and Win - Where Everyone Has a Chance to Win!*