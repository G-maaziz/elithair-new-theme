# Elithair Master Theme

A modern, block-based WordPress theme built for the Elithair brand. This theme utilizes Advanced Custom Fields (ACF) blocks and a modern development workflow with Vite for fast development and optimized production builds.

## Features

- **ACF Block Integration**: Custom blocks built with Advanced Custom Fields
- **Modern Development Workflow**: Vite-powered development with hot reloading
- **SCSS Support**: Write styles with Sass for better maintainability
- **Block Generator**: Automated block creation from schema definitions
- **Modular Architecture**: Organized sections and shared components

## Requirements

- WordPress 5.0+
- PHP 7.4+
- Node.js 16+
- Advanced Custom Fields Pro (recommended)

## Installation

1. Download or clone this theme into your `wp-content/themes/` directory
2. Activate the theme in WordPress admin under **Appearance > Themes**
3. Install and activate the required plugins:
   - Advanced Custom Fields Pro

## Development Setup

### Prerequisites

Make sure you have Node.js installed on your system.

### Installation

1. Navigate to the theme directory:
   ```bash
   cd wp-content/themes/elithair-master
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Start the development server:
   ```bash
   npm run dev
   ```

   This will start Vite's development server with hot reloading.

## Available Scripts

- `npm run dev` - Start development server with Vite
- `npm start` - Start WordPress scripts development mode
- `npm run build` - Build for production
- `npm run generate:block <block-name>` - Generate a new ACF block

## Block Development

### Creating a New Block

1. Create a new directory in `src/sections/` with your block name
2. Add a `schema.json` file defining your block structure
3. Run the block generator:
   ```bash
   npm run generate:block your-block-name
   ```

### Block Schema Structure

The `schema.json` file defines your block's ACF fields and metadata:

```json
{
  "name": "hero",
  "title": "Hero Block",
  "fields": [
    {
      "type": "text",
      "name": "title",
      "label": "Title"
    },
    {
      "type": "textarea",
      "name": "content",
      "label": "Content"
    }
  ]
}
```

### Block Files

After generation, your block will have:

- `blocks/your-block/block.json` - WordPress block registration
- `blocks/your-block/your-block.html` - Block template
- `blocks/your-block/your-block.scss` - Block styles
- `blocks/your-block/your-block.js` - Block JavaScript

## File Structure

```
elithair-master/
├── src/                    # Source files
│   ├── sections/          # Block sections
│   │   └── hero/          # Hero block
│   │       └── schema.json
│   ├── pages/             # Page templates
│   └── shared/            # Shared components
├── blocks/                # Generated ACF blocks
├── dist/                  # Built assets
├── inc/                   # PHP includes
│   ├── acf-fields.php     # ACF field definitions
│   └── register-blocks.php # Block registration
├── scripts/               # Build scripts
├── function.php           # Theme functions
├── style.css              # Theme stylesheet
├── package.json           # Node dependencies
└── vite.config.js         # Vite configuration
```

## ACF Integration

The theme includes ACF field definitions in `inc/acf-fields.php`. Blocks are automatically registered through `inc/register-blocks.php`.

ACF JSON files are saved to the `acf-json` directory for version control.

## Building for Production

To build optimized assets for production:

```bash
npm run build
```

This will compile and minify your SCSS and JavaScript files into the `dist/` directory.

## Customization

### Styling

- Global styles go in `src/shared/`
- Block-specific styles are in each block's `.scss` file
- Use SCSS variables and mixins for consistency

### JavaScript

- Block JavaScript is automatically enqueued
- Use modern ES6+ syntax
- jQuery is available if needed

## Contributing

1. Follow WordPress coding standards
2. Use the provided development workflow
3. Test blocks in multiple contexts
4. Document any new ACF fields

## Support

For support or questions about this theme, please contact the development team.

## License

This theme is licensed under the ISC License.