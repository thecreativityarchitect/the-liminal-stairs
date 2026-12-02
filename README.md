# the-liminal-stairs/
├── style.css                       # Compiled from assets/scss/custom-bootstrap.scss
├── style.css.map                   # Sourcemap for style.css
├── package.json                    # Simple npm scripts (Sass + PostCSS + wp-scripts)
├── postcss.config.js
├── config/
│   └── webpack.config.js           # JS-only bundling into assets/js/dist/
└── assets/
    ├── css/                        # All other compiled CSS + .css.map files
    │   ├── editor.css
    │   └── editor.css.map
    ├── js/
    │   ├── src/                    # Your custom JS files
    │   │   ├── main.js             # Frontend JS (imports Bootstrap JS + navbar-drawer.js)
    │   │   ├── editor.js           # Block editor JS
    │   │   ├── blocks.js           # Custom block registrations
    │   │   └── navbar-drawer.js    # Moved from assets/navbar-drawer.js
    │   └── dist/                   # Compiled minified JS + .js.map
    │       ├── main.bundle.js
    │       └── main.bundle.js.map
    ├── scss/
    │   ├── bootstrap/
    │   │   └── _bootstrap.scss     # Forwards Bootstrap 6 from node_modules
    │   ├── _custom-variables.scss  # Your theme variables & Bootstrap overrides
    │   ├── _custom-mixins.scss     # Your theme mixins
    │   ├── custom-bootstrap.scss   # Main theme entrypoint -> compiles to root style.css
    │   ├── editor.scss             # Editor entrypoint -> compiles to assets/css/editor.css
    │   ├── blocks/                 # Block partials (_hero.scss, _cards.scss, etc.)
    │   └── components/             # Layout partials (_header.scss, _footer.scss, etc.)
    ├── images/
    │   ├── theme/                  # Static theme UI assets (logos, SVG dividers, fallback images)
    │   └── uploads-reference/      # Local copies/mockups of media you upload into WP Media Library
    └── fonts/
        ├── bootstrap-icons/        # Local .woff / .woff2 files copied from node_modules
        ├── _custom-fonts.scss      # @font-face declarations
        └── _custom-icons.scss      # Bootstrap Icons font path & icon helpers
