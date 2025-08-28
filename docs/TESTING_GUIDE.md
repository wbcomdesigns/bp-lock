# Private Community Testing Guide

## Table of Contents
1. [Testing Environment Setup](#testing-environment-setup)
2. [Pre-Testing Checklist](#pre-testing-checklist)
3. [Functional Testing](#functional-testing)
4. [Security Testing](#security-testing)
5. [Performance Testing](#performance-testing)
6. [Compatibility Testing](#compatibility-testing)
7. [Edge Case Testing](#edge-case-testing)
8. [Regression Testing](#regression-testing)

---

## Testing Environment Setup

### Prerequisites
- WordPress 5.0+ installation
- PHP 7.4+ environment
- BuddyPress/BuddyBoss (optional, for component testing)
- Multiple test user accounts with different roles
- Browser developer tools enabled

### Test User Accounts
Create the following test accounts:
1. **Admin** - Full administrative privileges
2. **Editor** - Content management privileges
3. **Subscriber** - Basic user privileges
4. **Guest** - Not logged in (use incognito/private browsing)

---

## Pre-Testing Checklist

Before testing, ensure:
- [ ] Plugin is activated
- [ ] Debug mode is enabled in `wp-config.php`
  ```php
  define('WP_DEBUG', true);
  define('WP_DEBUG_LOG', true);
  define('WP_DEBUG_DISPLAY', false);
  ```
- [ ] Error log is being monitored
- [ ] Browser console is open for JavaScript errors
- [ ] Test data is backed up

---

## Functional Testing

### 1. Partial Protection Testing

#### Test Case 1.1: URL Protection with Exact Match
**Steps:**
1. Navigate to **Private Community → Partial Protection**
2. Add URLs to protect:
   ```
   /about
   /contact
   /members
   ```
3. Save settings
4. Log out
5. Visit each protected URL

**Expected Result:** 
- Protected pages show login form
- Other pages remain accessible

#### Test Case 1.2: URL Protection with Wildcards
**Steps:**
1. Add wildcard URLs:
   ```
   /blog/*
   /shop/products/*
   */private/*
   ```
2. Save settings
3. Test various matching URLs as guest

**Expected Result:**
- All matching patterns are protected
- Non-matching URLs remain accessible

#### Test Case 1.3: BuddyPress Component Protection
**Steps:**
1. Enable BuddyPress component protection:
   - [x] Members
   - [x] Groups
   - [x] Activity
2. Save settings
3. Visit each component as guest

**Expected Result:**
- Selected components show login form
- Other components remain accessible

### 2. Full Protection Testing

#### Test Case 2.1: Complete Site Lockdown
**Steps:**
1. Navigate to **Private Community → Full Protection**
2. Enable "Complete Site Protection"
3. Save settings
4. Log out
5. Visit various pages

**Expected Result:**
- All pages redirect to login except whitelisted URLs
- Homepage shows login if not whitelisted

#### Test Case 2.2: Whitelist URL Testing
**Steps:**
1. Add whitelist URLs:
   ```
   /
   /public-page
   /blog/public-post
   wp-login.php
   ```
2. Save settings
3. Visit whitelisted pages as guest

**Expected Result:**
- Whitelisted pages remain accessible
- All other pages show login form

#### Test Case 2.3: Whitelist with Wildcards
**Steps:**
1. Add wildcard whitelist:
   ```
   /public/*
   /api/*
   *.xml
   ```
2. Test matching patterns

**Expected Result:**
- Matching patterns remain accessible
- Non-matching URLs are protected

### 3. Protection Rules Testing

#### Test Case 3.1: Plugin Form Method
**Steps:**
1. Set Protection Method to "Plugin Form"
2. Customize locked content message
3. Visit protected page as guest

**Expected Result:**
- Custom message displays
- Login/Register forms appear

#### Test Case 3.2: Custom Form Method
**Steps:**
1. Set Protection Method to "Custom Form"
2. Add custom HTML/shortcode
3. Visit protected page

**Expected Result:**
- Custom form content displays
- No default forms appear

#### Test Case 3.3: Page Redirect Method
**Steps:**
1. Set Protection Method to "Page Redirect"
2. Select redirect page
3. Visit protected page as guest

**Expected Result:**
- Automatic redirect to selected page
- No JavaScript redirect, uses PHP redirect

---

## Security Testing

### 4. Authentication Security

#### Test Case 4.1: Nonce Verification
**Steps:**
1. Open browser developer tools
2. Attempt form submission without nonce
3. Modify nonce value and submit

**Expected Result:**
- Invalid nonce rejected
- Security error displayed

#### Test Case 4.2: SQL Injection Prevention
**Steps:**
1. Enter SQL injection patterns in URL fields:
   ```
   '; DROP TABLE wp_users; --
   ' OR '1'='1
   ```
2. Save and check database

**Expected Result:**
- Input properly escaped
- No database damage

#### Test Case 4.3: XSS Prevention
**Steps:**
1. Enter XSS payloads in text fields:
   ```html
   <script>alert('XSS')</script>
   <img src=x onerror=alert('XSS')>
   ```
2. Save and view output

**Expected Result:**
- Scripts not executed
- HTML properly escaped

### 5. Access Control Testing

#### Test Case 5.1: Direct File Access
**Steps:**
1. Try accessing plugin files directly:
   - `/wp-content/plugins/bp-lock/admin/templates/*.php`
   - `/wp-content/plugins/bp-lock/public/templates/*.php`

**Expected Result:**
- Direct access blocked
- "No direct access" message or blank page

#### Test Case 5.2: REST API Protection
**Steps:**
1. Enable Full Protection
2. Test REST API endpoints:
   ```
   /wp-json/wp/v2/posts
   /wp-json/wp/v2/users
   ```

**Expected Result:**
- Protected endpoints require authentication
- Public endpoints remain accessible

---

## Performance Testing

### 6. Load Testing

#### Test Case 6.1: Page Load Time
**Steps:**
1. Use browser developer tools
2. Measure load time with protection disabled
3. Enable protection and measure again
4. Compare results

**Expected Result:**
- Load time increase < 100ms
- No timeout errors

#### Test Case 6.2: Database Query Count
**Steps:**
1. Install Query Monitor plugin
2. Check query count on protected pages
3. Compare with unprotected pages

**Expected Result:**
- Minimal query increase (< 5 queries)
- No slow queries (> 0.05s)

---

## Compatibility Testing

### 7. Plugin Compatibility

#### Test Case 7.1: BuddyPress Integration
**Steps:**
1. Activate BuddyPress
2. Test all protection features
3. Check for conflicts

**Expected Result:**
- All features work with BuddyPress active
- No PHP errors or warnings

#### Test Case 7.2: Cache Plugin Compatibility
**Steps:**
1. Test with popular cache plugins:
   - WP Super Cache
   - W3 Total Cache
   - WP Rocket
2. Clear cache after settings change

**Expected Result:**
- Protection works with cache enabled
- Settings changes take effect immediately

### 8. Theme Compatibility

#### Test Case 8.1: Default Themes
**Steps:**
1. Test with WordPress default themes:
   - Twenty Twenty-Four
   - Twenty Twenty-Three
2. Check layout and functionality

**Expected Result:**
- Login forms display correctly
- No layout breaks

#### Test Case 8.2: Popular Themes
**Steps:**
1. Test with popular themes:
   - Astra
   - GeneratePress
   - OceanWP
2. Check for conflicts

**Expected Result:**
- Protection works across themes
- Styling remains consistent

---

## Edge Case Testing

### 9. Special Scenarios

#### Test Case 9.1: Mixed Protection Rules
**Steps:**
1. Enable Partial Protection with URLs
2. Also enable Full Protection
3. Test priority

**Expected Result:**
- Full Protection overrides Partial Protection
- Whitelist takes precedence

#### Test Case 9.2: Special Characters in URLs
**Steps:**
1. Add URLs with special characters:
   ```
   /page-with-dash
   /page_with_underscore
   /page%20with%20spaces
   /page?param=value
   ```
2. Test protection

**Expected Result:**
- All URL formats handled correctly
- No encoding issues

#### Test Case 9.3: Multilingual URLs
**Steps:**
1. Add non-English URLs:
   ```
   /página
   /страница
   /ページ
   ```
2. Test protection

**Expected Result:**
- Unicode URLs handled properly
- Protection works for all languages

---

## Regression Testing

### 10. Upgrade Testing

#### Test Case 10.1: Settings Preservation
**Steps:**
1. Configure all settings
2. Deactivate plugin
3. Reactivate plugin
4. Check settings

**Expected Result:**
- All settings preserved
- No data loss

#### Test Case 10.2: Backward Compatibility
**Steps:**
1. Import old settings format
2. Check if old page IDs work
3. Verify migration to URL format

**Expected Result:**
- Old settings still function
- Automatic migration successful

### 11. Error Recovery Testing

#### Test Case 11.1: Invalid Settings
**Steps:**
1. Enter invalid data:
   - Malformed URLs
   - Non-existent page IDs
   - Empty required fields
2. Save and check behavior

**Expected Result:**
- Graceful error handling
- Default values used
- No fatal errors

#### Test Case 11.2: Database Connection Issues
**Steps:**
1. Simulate database timeout
2. Test protection behavior
3. Check error logs

**Expected Result:**
- Fallback to safe mode
- Error logged properly
- Site remains accessible

---

## Testing Checklist Summary

### Critical Tests (Must Pass)
- [ ] Login form displays on protected pages
- [ ] Logged-in users can access protected content
- [ ] Guest users cannot bypass protection
- [ ] No PHP fatal errors
- [ ] No security vulnerabilities

### Important Tests (Should Pass)
- [ ] Wildcard patterns work correctly
- [ ] Whitelist functions properly
- [ ] Settings save and persist
- [ ] Performance impact minimal
- [ ] Compatible with major plugins/themes

### Nice-to-Have Tests
- [ ] UI/UX is intuitive
- [ ] Help text is clear
- [ ] Icons display correctly
- [ ] Mobile responsive
- [ ] Accessibility standards met

---

## Bug Reporting Template

When reporting issues, include:

```markdown
**Environment:**
- WordPress Version: 
- PHP Version: 
- Plugin Version: 
- Theme: 
- Other Plugins: 

**Steps to Reproduce:**
1. 
2. 
3. 

**Expected Behavior:**

**Actual Behavior:**

**Error Messages:**

**Screenshots:**

**Additional Context:**
```

---

## Automated Testing

### PHPUnit Tests
```bash
# Run all tests
vendor/bin/phpunit

# Run specific test suite
vendor/bin/phpunit --testsuite protection

# Run with coverage
vendor/bin/phpunit --coverage-html coverage
```

### JavaScript Tests
```bash
# Run Jest tests
npm test

# Run with coverage
npm run test:coverage

# Watch mode
npm run test:watch
```

### End-to-End Tests
```bash
# Run Cypress tests
npm run cypress:open

# Headless mode
npm run cypress:run
```

---

## Testing Tools Recommendations

1. **Query Monitor** - Database query analysis
2. **Debug Bar** - General debugging
3. **User Switching** - Quick user role testing
4. **WP Crontrol** - Scheduled task testing
5. **Log Deprecated Notices** - Compatibility checking

---

*Last Updated: 2025-08-28*
*Version: 1.0.0*