# Uni2Work - University to Work Platform

A comprehensive Laravel-based platform that bridges the gap between university students and employers, providing AI-powered job matching, skill assessment, and career development tools.

## 🚀 Features

### Core Functionality
- **Multi-role User System**: Students, Employers, University Admins, and Platform Admins
- **AI-Powered Job Matching**: Advanced algorithms for matching students with suitable jobs
- **Skill Assessment System**: Interactive skill evaluations and proficiency tracking
- **Real-time Chat System**: Communication between students and employers
- **Application Tracking**: Comprehensive application status monitoring
- **Calendar Integration**: Interview scheduling and event management
- **Notification Center**: Real-time notifications and alerts

### Advanced Features
- **Performance Optimization**: Caching, database optimization, and asset minification
- **Security Middleware**: CSRF protection, rate limiting, and input sanitization
- **Audit Logging**: Comprehensive activity tracking and security monitoring
- **API-First Architecture**: RESTful API with comprehensive endpoints
- **Responsive Design**: Modern UI with Tailwind CSS

## 🏗️ Architecture

### Technology Stack
- **Backend**: Laravel 12.x (PHP 8.2+)
- **Database**: MySQL 8.0+
- **Frontend**: Blade templates with Tailwind CSS
- **Authentication**: Laravel Sanctum
- **Caching**: Redis/Memcached
- **Queue**: Laravel Queue with database driver
- **Testing**: Pest PHP

### Project Structure
```
uni2work/
├── app/
│   ├── Http/Controllers/     # API and web controllers
│   ├── Models/              # Eloquent models with relationships
│   ├── Services/            # Business logic services
│   ├── Events/              # Event classes
│   ├── Listeners/           # Event listeners
│   ├── Observers/           # Model observers
│   └── Providers/           # Service providers
├── database/
│   ├── migrations/          # Database schema
│   ├── seeders/            # Data seeders
│   └── factories/          # Model factories
├── routes/
│   ├── api.php             # API routes
│   └── web.php             # Web routes
└── resources/
    └── views/              # Blade templates
```

## 📋 Requirements

- PHP 8.2 or higher
- Composer 2.0 or higher
- MySQL 8.0 or higher
- Node.js 18+ (for asset compilation)
- Redis (optional, for caching)

## 🛠️ Installation

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/uni2work.git
cd uni2work
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uni2work
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Run Migrations and Seeders
```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Assets
```bash
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

## 🔧 Configuration

### Environment Variables
Key environment variables to configure:

```env
# Application
APP_NAME="Uni2Work - University to Work Platform"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uni2work
DB_USERNAME=root
DB_PASSWORD=

# Mail
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS="noreply@uni2work.com"

# Cache
CACHE_DRIVER=file
QUEUE_CONNECTION=sync

# Security
SESSION_SECURE_COOKIE=false
SANCTUM_STATEFUL_DOMAINS=localhost:3000
```

### Database Configuration
The application uses MySQL with the following key tables:
- `users` - User accounts with role-based access
- `students` - Student profiles and information
- `employers` - Employer company information
- `job_listings` - Job postings and requirements
- `applications` - Job applications and status tracking
- `skills` - Skill definitions and market demand
- `student_skills` - Student skill proficiency levels

## 🚀 API Documentation

### Authentication
All API endpoints require authentication using Laravel Sanctum tokens.

```bash
# Login and get token
POST /api/auth/login
{
    "email": "user@example.com",
    "password": "password"
}
```

### Key Endpoints

#### Job Matching
```bash
# Get job recommendations
GET /api/job-matching/recommendations

# Calculate job match score
GET /api/job-matching/match-score?job_listing_id=1

# Get market demand analysis
GET /api/job-matching/market-demand
```

#### Applications
```bash
# Get applications
GET /api/applications

# Submit application
POST /api/applications
{
    "job_listing_id": 1,
    "cover_letter": "I am interested...",
    "resume_url": "https://example.com/resume.pdf"
}

# Get application tracking
GET /api/applications/{id}/tracking
```

#### Skill Assessment
```bash
# Get available assessments
GET /api/skill-assessment/available

# Start assessment
POST /api/skill-assessment/start
{
    "skill_id": 1
}

# Submit answers
POST /api/skill-assessment/submit-answer
{
    "session_id": "assessment_123",
    "question_id": 1,
    "answer": "A"
}
```

#### Chat System
```bash
# Get conversations
GET /api/chat/conversations

# Send message
POST /api/chat/send
{
    "recipient_id": 2,
    "content": "Hello!"
}
```

## 🔒 Security Features

### Implemented Security Measures
- **CSRF Protection**: Automatic CSRF token validation
- **Rate Limiting**: Configurable rate limits for different endpoints
- **Input Sanitization**: Automatic input cleaning and validation
- **SQL Injection Prevention**: Eloquent ORM with parameterized queries
- **XSS Protection**: Output escaping and content security policies
- **Authentication**: Multi-factor authentication support
- **Authorization**: Role-based access control (RBAC)

### Security Headers
- Content Security Policy (CSP)
- X-Frame-Options
- X-Content-Type-Options
- X-XSS-Protection
- Strict-Transport-Security

## 📊 Performance Optimization

### Caching Strategy
- **Query Caching**: Frequently accessed data cached in Redis
- **Page Caching**: Static content caching
- **API Response Caching**: API responses cached with appropriate TTL
- **Asset Caching**: CSS/JS files cached and minified

### Database Optimization
- **Indexing**: Strategic database indexes for common queries
- **Query Optimization**: Eager loading and query optimization
- **Connection Pooling**: Database connection management
- **Slow Query Monitoring**: Performance monitoring and alerting

### Asset Optimization
- **Minification**: CSS and JavaScript minification
- **Image Optimization**: Automatic image compression
- **CDN Integration**: Content delivery network support
- **Lazy Loading**: On-demand resource loading

## 🧪 Testing

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --filter=JobMatchingTest

# Run with coverage
php artisan test --coverage
```

### Test Structure
- **Feature Tests**: API endpoint testing
- **Unit Tests**: Individual component testing
- **Integration Tests**: End-to-end workflow testing

## 📈 Monitoring and Analytics

### Built-in Monitoring
- **Performance Metrics**: Response times and throughput
- **Error Tracking**: Exception monitoring and alerting
- **User Analytics**: User behavior and engagement metrics
- **System Health**: Database, cache, and queue monitoring

### Logging
- **Application Logs**: Laravel log files
- **Audit Logs**: User activity tracking
- **Security Logs**: Security event monitoring
- **Performance Logs**: Slow query and performance tracking

## 🚀 Deployment

### Production Checklist
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure production database
- [ ] Set up SSL certificates
- [ ] Configure email services
- [ ] Set up monitoring and logging
- [ ] Configure backup strategies
- [ ] Set up CI/CD pipeline

### Deployment Commands
```bash
# Production deployment
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
php artisan migrate --force
```

## 🤝 Contributing

### Development Workflow
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

### Coding Standards
- Follow PSR-12 coding standards
- Use Laravel conventions
- Write comprehensive tests
- Document new features
- Update API documentation

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

### Getting Help
- **Documentation**: Check the inline code documentation
- **Issues**: Report bugs and feature requests on GitHub
- **Discussions**: Use GitHub Discussions for questions
- **Email**: Contact support@uni2work.com

### Common Issues
- **Database Connection**: Ensure MySQL is running and credentials are correct
- **Permission Issues**: Check file permissions for storage and bootstrap/cache
- **Composer Issues**: Clear composer cache with `composer clear-cache`
- **Asset Issues**: Rebuild assets with `npm run build`

## 🔮 Roadmap

### Planned Features
- **Mobile App**: React Native mobile application
- **Advanced AI**: Machine learning for better job matching
- **Video Interviews**: Integrated video calling
- **Analytics Dashboard**: Advanced reporting and analytics
- **Multi-language Support**: Internationalization
- **Payment Integration**: Premium features and subscriptions

### Performance Goals
- **Response Time**: < 200ms for API endpoints
- **Uptime**: 99.9% availability
- **Scalability**: Support 10,000+ concurrent users
- **Database**: Optimize for 1M+ records

---

**Uni2Work** - Bridging the gap between education and employment through technology.
"# uni2work2" 
