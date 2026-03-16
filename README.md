# PHP Token-Based Authentication Demo

A simple, framework-free PHP implementation demonstrating modern token-based authentication using JWT (JSON Web Tokens). Perfect for teaching web development students the transition from traditional sessions to token-based auth.

## 🎯 Purpose

This project demonstrates how token-based authentication works in modern web applications, comparing it with traditional PHP sessions. Students can see both the theory and practical implementation.

## 📋 Prerequisites

- PHP 7.4 or higher
- Composer installed
- XAMPP/WAMP/MAMP or any PHP server
- Basic understanding of PHP sessions

## 🚀 Installation

1. **Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/REPO_NAME.git
cd REPO_NAME
```

2. **Install dependencies**
```bash
composer install
```

3. **Configure**
- Open `config.php` and ensure SECRET_KEY is at least 32 characters
- Default credentials are in `login.php` (student1/password123, teacher/secure456)

4. **Run**
- Place in your web server directory (e.g., XAMPP's htdocs)
- Access via browser: `http://localhost/REPO_NAME`

## 📁 Project Structure

```
├── index.html          # Login form (traditional + AJAX)
├── login.php           # Login handler & token generator
├── dashboard.php       # Protected page with token validation
├── logout.php          # Clear token
├── config.php          # Configuration constants
├── api/               
│   └── protected-resource.php  # API endpoint example
└── vendor/             # Composer dependencies
```

## 🔑 Key Concepts Demonstrated

### 1. **Token Generation**
- User credentials verified
- JWT token created with payload (user_id, role, exp)
- Token returned to client

### 2. **Token Storage Options**
- HTTP-only cookies (traditional web)
- localStorage (AJAX/SPA style)
- Authorization headers (API style)

### 3. **Token Validation**
- Automatic expiration checking
- Payload verification
- Protected route access control

### 4. **Dual Implementation**
- Traditional form-based login
- Modern AJAX login with token storage
- API endpoint with Bearer token auth

## 💡 Teaching Points

| Traditional Sessions | Token-Based Auth |
|---------------------|------------------|
| Server stores session data | Client stores token |
| Stateful | Stateless |
| Session ID in cookie | Token in header/cookie |
| Hard to scale | Easy to scale |
| Web-only | Works for APIs, mobile |

## 🧪 Testing Credentials

- **Student**: `student1` / `password123`
- **Teacher**: `teacher` / `secure456`

## 🔒 Security Notes

- Always use HTTPS in production
- Keep SECRET_KEY secure and complex
- Set appropriate token expiry times
- Use HTTP-only cookies when possible
- This is a DEMO - enhance security for production!

## 🎓 Classroom Activities

1. **Inspect the token** at [jwt.io](https://jwt.io)
2. **Modify token expiry** in config.php
3. **Add new users** to the array in login.php
4. **Create additional protected pages**
5. **Build a simple API** using token auth

## 📝 License

Free for educational use. Modify and share with your students!

## 🤝 Contributing

Feel free to enhance for your classroom needs! Submit pull requests with improvements.

## ⚠️ Disclaimer

This is a teaching tool demonstrating concepts. For production applications, implement additional security measures like rate limiting, proper password hashing, and database storage.
