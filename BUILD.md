# Build Process - Private Community

## Quick Setup

```bash
# Install grunt globally (if not already installed)
npm install -g grunt-cli

# Install dependencies
npm install

# Run complete build (REQUIRED after fresh clone)
npm run build
```

**IMPORTANT:** After cloning the repository, you MUST run `npm run build` to generate minified CSS/JS and RTL files. These files are not tracked in git and are generated during the build process.

## Available Tasks

### Primary Tasks
```bash
grunt build     # Complete build (minify + RTL)
grunt package   # Build + create production ZIP file
grunt minify    # CSS + JS minification
grunt rtl       # RTL stylesheet generation
grunt translate # POT + PO/MO processing
```

### Individual Tasks
```bash
grunt css       # CSS minification only
grunt js        # JS minification only
grunt pot       # POT file generation
grunt mo        # PO to MO conversion
```

### Development
```bash
grunt watch     # Watch for changes
grunt dev       # Build + watch mode
```

## File Structure

### Development Repository
- Source files (unminified CSS/JS)
- Build configuration (gruntfile.js, package.json)
- Development dependencies (node_modules/)

### Generated Files
- `admin/css/min/*.min.css` - Minified admin styles
- `admin/js/min/*.min.js` - Minified admin scripts
- `public/css/min/*.min.css` - Minified public styles
- `public/js/min/*.min.js` - Minified public scripts
- `admin/css/rtl/*.rtl.css` - RTL admin styles
- `public/css/rtl/*.rtl.css` - RTL public styles
- `languages/bp-lock.pot` - Translation template

### Distribution Files
- `dist/bp-lock/` - Clean plugin files (no dev files)
- `dist/bp-lock-{version}.zip` - Production-ready ZIP for WordPress.org

## WordPress Integration

The plugin automatically loads appropriate files:
- **Development** (`SCRIPT_DEBUG = true`): Source files
- **Production** (`SCRIPT_DEBUG = false`): Minified files
- **RTL Languages**: RTL versions automatically

## NPM Scripts

```bash
npm run build     # grunt build
npm run package   # grunt package (creates ZIP)
npm run watch     # grunt watch
npm run rtl       # grunt rtl
npm run pot       # grunt makepot
npm run translate # grunt translate
```

## Requirements

- Node.js 14+
- grunt-cli
- gettext tools (optional, for MO files)

For detailed documentation, see [BUILD_PROCESS.md](docs/BUILD_PROCESS.md)