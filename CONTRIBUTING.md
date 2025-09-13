# Contributing to PurePHP WebKit

Thank you for your interest in contributing to the PurePHP WebKit! This document provides guidelines and information for contributors.

## Code of Conduct

This project follows a code of conduct to ensure a welcoming environment for all contributors.

## How to Contribute

### 1. Fork the Repository
```bash
git clone https://github.com/dhirimetaa/purephp-webkit.git
cd purephp-webkit
git checkout -b feature/your-feature-name
```

### 2. Set Up Development Environment
```bash
composer install
cp .env.example .env
# Edit .env with your development settings
php system/migrate.php
```

### 3. Make Your Changes
- Follow PSR-4 autoloading standards
- Add tests for new functionality
- Update documentation as needed
- Ensure code follows existing patterns

### 4. Test Your Changes
```bash
php run_tests.php
# Add new tests in tests/ directory
```

### 5. Commit Your Changes
```bash
git add .
git commit -m "feat: add your feature description"
git push origin feature/your-feature-name
```

### 6. Create a Pull Request
- Provide a clear description of your changes
- Reference any related issues
- Ensure all tests pass
- Update documentation if needed

## Development Guidelines

### Code Style
- Follow PSR-4 autoloading standards
- Use meaningful variable and function names
- Add comments for complex logic
- Keep functions focused on single responsibilities

### Security
- Never commit sensitive data (.env files, passwords, etc.)
- Use prepared statements for database queries
- Validate and sanitize all user inputs
- Implement proper authentication and authorization

### Testing
- Add unit tests for new features
- Test edge cases and error conditions
- Ensure existing tests still pass
- Test both SQLite and MySQL configurations

### Documentation
- Update README.md for new features
- Add code comments for complex logic
- Update GUIDE.md for technical changes
- Provide examples for new functionality

## Project Structure

```
├── public/           # Web root
│   ├── pages/        # Public pages (auto-routed)
│   └── api/          # API endpoints
├── app/              # Application logic
│   ├── templates/    # Views and layouts
│   └── Controllers/  # Business logic
├── system/           # Core framework
├── tests/            # Test suite
└── docs/             # Documentation
```

## Adding New Features

### Pages
Add PHP files to `public/pages/` - routes are created automatically.

### API Endpoints
Add PHP files to `api/endpoints/` or `public/api/`.

### Database Changes
- Use `db_changes/` folder for schema changes
- Run scripts in order
- Document changes clearly

### Admin Features
- Use `require_admin()` for admin-only access
- Add to admin navigation
- Log admin actions

## Reporting Issues

### Bug Reports
- Use the issue template
- Include PHP version, database type, and steps to reproduce
- Provide error messages and logs

### Feature Requests
- Clearly describe the proposed feature
- Explain the use case and benefits
- Consider backward compatibility

### Security Issues
- **DO NOT** create public issues for security vulnerabilities
- Email security concerns to the maintainers
- Allow time for fixes before public disclosure

## Commit Message Guidelines

```
feat: add new feature
fix: bug fix
docs: documentation changes
style: code style changes
refactor: code refactoring
test: add tests
chore: maintenance tasks
```

## License

By contributing to this project, you agree that your contributions will be licensed under the same license as the project (MIT).

## Getting Help

- Check the [GUIDE.md](GUIDE.md) for technical documentation
- Review existing issues and pull requests
- Ask questions in GitHub Discussions

Thank you for contributing to the PurePHP WebKit! 🎉