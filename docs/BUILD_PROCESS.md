# Build Process Documentation

This document outlines the streamlined build process for Private Community plugin, focusing on the 4 essential tasks: minification, RTL generation, POT file creation, and PO/MO synchronization.

## Prerequisites

### Required Tools
- **Node.js** (v14+ recommended)
- **npm** (comes with Node.js)
- **grunt-cli** (installed globally)
- **gettext tools** (for MO file generation)

### Quick Setup
```bash
# Install grunt-cli globally
npm install -g grunt-cli

# Install project dependencies
npm install

# Install gettext tools (optional, for MO files)
# macOS
brew install gettext

# Ubuntu/Debian
sudo apt-get install gettext

# Run complete build
grunt build
```

## Build Tasks

### 1. Complete Build
Runs all build tasks in sequence:
```bash
# Complete build process
grunt build

# Default task (same as build)
grunt
```

### 2. Individual Tasks

#### CSS/JS Minification
```bash
# Minify both CSS and JS
grunt minify

# CSS only
grunt css

# JavaScript only  
grunt js
```

#### RTL Generation
```bash
# Generate RTL stylesheets
grunt rtl
```

#### Translation Files
```bash
# Generate POT file
grunt pot

# Convert PO to MO files
grunt mo

# Both translation tasks
grunt translate
```

### 3. Development Workflow
```bash
# Watch for changes and auto-rebuild
grunt watch

# Development mode (build + watch)
grunt dev
```

## File Structure

### Source Files
```
bp-lock/
├── admin/
│   ├── css/
│   │   └── bp-lock-admin.css     # Source admin CSS
│   └── js/
│       └── bp-lock-admin.js      # Source admin JS
├── public/
│   ├── css/
│   │   └── bp-lock-public.css    # Source public CSS
│   └── js/
│       └── bp-lock-public.js     # Source public JS
└── languages/
    ├── bp-lock.pot               # Translation template
    ├── bp-lock-es_ES.po          # Spanish translation
    └── bp-lock-es_ES.mo          # Compiled Spanish
```

### Generated Files
```
bp-lock/
├── admin/
│   ├── css/
│   │   ├── min/
│   │   │   └── bp-lock-admin.min.css    # Minified
│   │   └── rtl/
│   │       └── bp-lock-admin.rtl.css    # RTL version
│   └── js/
│       └── min/
│           └── bp-lock-admin.min.js     # Minified
└── public/
    ├── css/
    │   ├── min/
    │   │   └── bp-lock-public.min.css   # Minified
    │   └── rtl/
    │       └── bp-lock-public.rtl.css   # RTL version
    └── js/
        └── min/
            └── bp-lock-public.min.js    # Minified
```

## Task Configuration

### 1. Minification Settings

#### CSS Minification
- **Source**: `*.css` files (excluding `.min.css`)
- **Output**: `min/*.min.css`
- **Features**: Compression, whitespace removal

#### JavaScript Minification
- **Source**: `*.js` files (excluding `.min.js`)
- **Output**: `min/*.min.js`
- **Features**: 
  - Variable mangling
  - Dead code elimination
  - Compression
  - Preserves console statements (for debugging)

### 2. RTL Generation
- **Source**: `*.css` files (excluding `.min.css` and `.rtl.css`)
- **Output**: `rtl/*.rtl.css`
- **Features**:
  - Automatic direction flipping
  - Property value adjustments
  - Logical property handling

### 3. Translation Configuration

#### POT File Generation
- **Domain Path**: `/languages`
- **Text Domain**: `bp-lock`
- **Main File**: `bp-lock.php`
- **Exclusions**: `node_modules`, `vendor`
- **Headers**: Complete plugin information

#### PO/MO Processing
- **Input**: `languages/*.po`
- **Output**: `languages/*.mo`
- **Tool**: `msgfmt` (from gettext)

## NPM Scripts

### Available Commands
```bash
# Full build
npm run build

# Start watch mode
npm run watch

# RTL generation only
npm run rtl

# POT file generation
npm run pot

# Complete translation workflow
npm run translate
```

### Package.json Scripts
```json
{
  "scripts": {
    "build": "grunt build",
    "watch": "grunt watch", 
    "rtl": "grunt rtl",
    "pot": "grunt makepot",
    "translate": "grunt translate"
  }
}
```

## Grunt Tasks Reference

### Core Tasks
```bash
grunt build      # Complete build process
grunt minify     # CSS + JS minification
grunt rtl        # RTL stylesheet generation
grunt translate  # POT + PO/MO processing
```

### Individual Components
```bash
grunt cssmin     # CSS minification only
grunt uglify     # JS minification only
grunt rtlcss     # RTL generation only
grunt makepot    # POT file generation only
grunt po2mo      # PO to MO conversion only
```

### Utility Tasks
```bash
grunt clean      # Clean build directories
grunt watch      # Watch for file changes
grunt dev        # Build + watch mode
```

## CI/CD Integration

### GitHub Actions Example
```yaml
name: Build Assets

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  build:
    runs-on: ubuntu-latest
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup Node.js
      uses: actions/setup-node@v3
      with:
        node-version: '16'
        cache: 'npm'
    
    - name: Install dependencies
      run: npm ci
    
    - name: Install gettext
      run: sudo apt-get install gettext
    
    - name: Build assets
      run: npm run build
    
    - name: Commit built assets
      run: |
        git config --local user.email "action@github.com"
        git config --local user.name "GitHub Action"
        git add -A
        git diff --staged --quiet || git commit -m "Build assets"
        git push
```

## WordPress Integration

### File Loading Logic
The plugin automatically loads the appropriate files based on environment:

```php
// In admin/class-bp-lock-admin.php
public function bplock_enqueue_styles() {
    if (defined('SCRIPT_DEBUG') && SCRIPT_DEBUG) {
        $extension = is_rtl() ? '.rtl.css' : '.css';
        $path = is_rtl() ? '/rtl' : '';
    } else {
        $extension = is_rtl() ? '.rtl.css' : '.min.css';
        $path = is_rtl() ? '/rtl' : '/min';
    }
    
    wp_enqueue_style(
        $this->plugin_name,
        plugin_dir_url(__FILE__) . 'css' . $path . '/bp-lock-admin' . $extension,
        array(),
        $this->version,
        'all'
    );
}
```

### Environment Detection
- **Development** (`SCRIPT_DEBUG = true`): Loads source files
- **Production** (`SCRIPT_DEBUG = false`): Loads minified files
- **RTL Languages**: Automatically loads RTL versions

## Troubleshooting

### Common Issues

#### Build Fails
```bash
# Clear npm cache
npm cache clean --force

# Reinstall dependencies
rm -rf node_modules package-lock.json
npm install

# Check Node.js version
node --version  # Should be 14+
```

#### MO Files Not Generated
```bash
# Install gettext tools
# macOS
brew install gettext

# Ubuntu/Debian  
sudo apt-get install gettext

# Verify msgfmt is available
msgfmt --version
```

#### ZIP Package Not Created
```bash
# Check if all dependencies are installed
npm install

# Ensure grunt-zip is available
npm ls grunt-zip

# Run package task specifically
grunt package
```

#### RTL Files Missing
```bash
# Check source CSS files exist
ls -la admin/css/*.css public/css/*.css

# Run RTL task specifically
grunt rtl
```

#### Watch Mode Not Working
```bash
# Check file permissions
chmod -R 755 admin/ public/

# Use polling (slower but more reliable)
grunt watch --force
```

### Debug Mode
```bash
# Verbose grunt output
grunt build --verbose

# Debug npm scripts
npm run build --loglevel=verbose
```

## Best Practices

### Development Workflow
1. **Make changes** to source files only
2. **Never edit** minified or generated files
3. **Run build** before committing
4. **Test both** source and built files
5. **Use watch mode** during development

### File Organization
- Keep source files clean and well-commented
- Use consistent naming conventions
- Separate development and production builds
- Version control only source files (not built assets)

### Performance Optimization
- Minify all production assets
- Generate RTL only when needed
- Update translations regularly
- Use appropriate caching headers

## Grunt Task Features

### Automatic Processing
- ✅ Source file detection
- ✅ Directory creation
- ✅ File existence validation
- ✅ Extension handling

### Progress Reporting
- 🗜️ Minification progress
- 🔄 RTL generation status
- 🌍 Translation file updates
- ✅ Task completion status

### Error Handling
- Clear error messages
- Graceful fallbacks
- Dependency checking
- File permission handling

---

*Last Updated: 2025-08-28*
*Build Process Version: 1.0.0*