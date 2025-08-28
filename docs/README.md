# Private Community Documentation

Welcome to the Private Community plugin documentation! This comprehensive guide covers everything from basic usage to advanced development.

## 📚 Documentation Index

### For Site Administrators

#### [📖 User Guide](USER_GUIDE.md)
Complete guide for setting up and managing Private Community on your website.
- Getting started with the plugin
- Understanding protection types
- Configuring Partial and Full Protection
- Setting up protection rules
- Common use cases and best practices
- Troubleshooting common issues

### For Developers

#### [💻 Developer Guide](DEVELOPER_GUIDE.md)
Technical documentation for extending and customizing Private Community.
- Plugin architecture overview
- Available hooks and filters
- API reference
- Code examples
- Integration guides
- Security best practices

#### [🧪 Testing Guide](TESTING_GUIDE.md)
Comprehensive testing procedures to ensure quality.
- Testing environment setup
- Functional testing procedures
- Security testing
- Performance testing
- Compatibility testing
- Bug reporting guidelines

#### [🔨 Build Process](BUILD_PROCESS.md)
Streamlined build system documentation.
- Grunt-based workflow
- CSS/JS minification
- RTL stylesheet generation
- Translation file management

### Quick References

#### [🔄 Upgrade Guide](UPGRADE_GUIDE.md)
Step-by-step instructions for upgrading from older versions.

#### [🎨 Tab Icons Implementation](TAB_ICONS_IMPLEMENTATION.md)
Details about the admin interface icon system.

#### [📝 Changelog](../CHANGELOG.md)
Complete history of changes and updates.

---

## 🚀 Quick Start

### Installation
1. Upload plugin to `/wp-content/plugins/`
2. Activate through WordPress admin
3. Navigate to **WB Plugins → Private Community**

### Basic Setup
1. Choose protection type (Partial or Full)
2. Configure protected URLs or components
3. Set protection rules
4. Save changes

### Protection Priority
```
Logged-in Users → Full Access
Full Protection Whitelist → Public Access
Full Protection → Protected
Partial Protection URLs → Protected
Everything Else → Public
```

---

## 🔌 Key Features

### Partial Protection
- Protect specific URLs with wildcards
- Lock BuddyPress/BuddyBoss components
- Keep most content public

### Full Protection
- Complete site lockdown
- Customizable whitelist
- Force login for all content

### Protection Methods
- **Plugin Form** - Built-in login/register
- **Custom Form** - Your own HTML/shortcodes
- **Page Redirect** - Redirect to specific page

---

## 🛠️ Developer Resources

### Available Hooks

#### Actions
```php
do_action('bplock_before_apply_protection', $method, $settings);
do_action('bplock_protecting_page', $url, $settings);
```

#### Filters
```php
apply_filters('bplock_protection_method', $method, $settings);
apply_filters('bplock_is_page_protected', $protected, $url, $settings);
apply_filters('bplock_locked_urls', $urls, $current_url);
apply_filters('bplock_whitelist_urls', $urls, $current_url);
apply_filters('bplock_redirect_url', $url, $page_id);
apply_filters('bplock_protected_template', $template, $method, $settings);
```

### Custom Integration Example
```php
// Add custom protection logic
add_filter('bplock_is_page_protected', function($protected, $url) {
    if (strpos($url, '/special-section') !== false) {
        return true; // Protect this section
    }
    return $protected;
}, 10, 2);
```

---

## 📋 Testing Checklist

### Critical Tests
- ✅ Login form displays on protected pages
- ✅ Logged-in users can access protected content
- ✅ Guest users cannot bypass protection
- ✅ No PHP fatal errors
- ✅ No security vulnerabilities

### Performance Metrics
- Page load time increase < 100ms
- Database query increase < 5 queries
- No slow queries > 0.05s

---

## 🤝 Contributing

We welcome contributions! Please see our [Contributing Guide](CONTRIBUTING.md) for details.

### How to Contribute
1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

### Code Standards
- Follow WordPress Coding Standards
- Write unit tests for new features
- Update documentation
- Ensure backward compatibility

---

## 📞 Support

### Getting Help
- 📧 **Email:** support@wbcomdesigns.com
- 🌐 **Website:** [wbcomdesigns.com](https://wbcomdesigns.com)
- 💬 **Forums:** [WordPress.org Support](https://wordpress.org/support/plugin/lock-my-bp/)
- 🐛 **Issues:** [GitHub Issues](https://github.com/wbcomdesigns/bp-lock/issues)

### Before Contacting Support
1. Check the User Guide
2. Review the FAQ section
3. Search existing support tickets
4. Test with default theme
5. Disable other plugins

---

## 📄 License

Private Community is licensed under the GPL v2 or later.

```
This program is free software; you can redistribute it and/or
modify it under the terms of the GNU General Public License
as published by the Free Software Foundation; either version 2
of the License, or (at your option) any later version.
```

---

## 🙏 Credits

### Development Team
- **Wbcom Designs** - Lead Development
- **Contributors** - [View all contributors](https://github.com/wbcomdesigns/bp-lock/graphs/contributors)

### Third-Party Libraries
- WordPress Core Functions
- BuddyPress/BuddyBoss Integration
- Dashicons for UI

---

## 📈 Version History

### Current Version: 1.9.3
- Simplified admin interface to 3 functional tabs
- Added URL-based protection with wildcards
- Improved backward compatibility
- Added comprehensive documentation
- Enhanced developer hooks and filters

### Previous Versions
See [Changelog](../CHANGELOG.md) for complete version history.

---

## 🌟 Key Improvements in Latest Version

### User Experience
- ✨ Simplified from 6+ tabs to 3 primary tabs
- ✨ Checkboxes instead of multi-select for BP components
- ✨ URL patterns instead of page IDs for flexibility
- ✨ Visual icons for better navigation

### Technical Enhancements
- ⚡ Removed 98KB of unused JavaScript/CSS
- ⚡ PHP redirects instead of JavaScript
- ⚡ Improved security with proper sanitization
- ⚡ Added extensive hooks for developers

### Documentation
- 📚 Complete User Guide
- 📚 Developer API Reference
- 📚 Comprehensive Testing Guide
- 📚 Code examples and integrations

---

*Last Updated: 2025-08-28*
*Plugin Version: 1.9.3*
*Documentation Version: 1.0.0*

---

**Made with ❤️ by [Wbcom Designs](https://wbcomdesigns.com)**