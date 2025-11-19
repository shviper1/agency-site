# Contributing to Infinity Developers Agency

First off, thank you for considering contributing to Infinity Developers Agency! It's people like you that make this project such a great tool.

## 🌟 How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the existing issues to avoid duplicates. When you create a bug report, include as many details as possible:

- **Use a clear and descriptive title**
- **Describe the exact steps to reproduce the problem**
- **Provide specific examples**
- **Describe the behavior you observed and what you expected**
- **Include screenshots if possible**
- **Include your environment details** (OS, PHP version, Laravel version)

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion:

- **Use a clear and descriptive title**
- **Provide a detailed description of the suggested enhancement**
- **Explain why this enhancement would be useful**
- **List some examples of how it would be used**

### Pull Requests

1. Fork the repo and create your branch from `main`
2. If you've added code that should be tested, add tests
3. Ensure the test suite passes
4. Make sure your code follows the existing code style
5. Write a clear commit message

## 🔧 Development Setup

```bash
# Clone your fork
git clone https://github.com/YOUR_USERNAME/infinity-agency.git

# Add upstream remote
git remote add upstream https://github.com/ORIGINAL_OWNER/infinity-agency.git

# Create a branch
git checkout -b feature/my-new-feature

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate:fresh --seed

# Start development
php artisan serve
npm run dev
```

## 📝 Coding Standards

### PHP
- Follow PSR-12 coding standards
- Use type hints where possible
- Write descriptive variable and function names
- Add PHPDoc blocks for classes and methods

### JavaScript
- Use ES6+ syntax
- Follow Airbnb JavaScript Style Guide
- Use meaningful variable names

### Blade Templates
- Keep logic minimal in templates
- Use components for reusable elements
- Follow consistent indentation

### CSS/Tailwind
- Use Tailwind utility classes
- Avoid custom CSS unless necessary
- Keep styles consistent with the design system

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=TestName

# Run with coverage
php artisan test --coverage
```

## 📦 Commit Messages

Follow the [Conventional Commits](https://www.conventionalcommits.org/) specification:

```
feat: add new portfolio detail page
fix: resolve sidebar scrolling issue
docs: update installation instructions
style: format code with pint
refactor: simplify settings controller
test: add tests for branding feature
chore: update dependencies
```

## 🔄 Pull Request Process

1. Update the README.md with details of changes if needed
2. Update the CHANGELOG.md with your changes
3. The PR will be merged once you have the sign-off of at least one maintainer

## 🎯 Areas We Need Help With

- **Bug Fixes**: Check the issues labeled `bug`
- **Features**: Look for issues labeled `enhancement`
- **Documentation**: Help improve our docs
- **Testing**: Add more test coverage
- **Translations**: Help translate the app
- **UI/UX**: Design improvements

## 💬 Communication

- **GitHub Issues**: For bug reports and feature requests
- **GitHub Discussions**: For questions and general discussion
- **Email**: dev@infinity.com for private matters

## 📜 Code of Conduct

### Our Pledge

We pledge to make participation in our project a harassment-free experience for everyone.

### Our Standards

**Positive behavior includes:**
- Using welcoming and inclusive language
- Being respectful of differing viewpoints
- Gracefully accepting constructive criticism
- Focusing on what is best for the community

**Unacceptable behavior includes:**
- Trolling, insulting/derogatory comments
- Public or private harassment
- Publishing others' private information
- Other conduct which could reasonably be considered inappropriate

## 🏆 Recognition

Contributors will be recognized in:
- README.md contributors section
- Release notes
- Project website (if applicable)

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [PHP The Right Way](https://phptherightway.com/)
- [Git Workflow](https://www.atlassian.com/git/tutorials/comparing-workflows)

## ❓ Questions?

Don't hesitate to ask questions! Open an issue or start a discussion.

---

**Thank you for contributing! 🎉**
