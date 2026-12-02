process.env.WP_SRC_DIRECTORY = 'assets/js/src';

const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );

module.exports = {
  ...defaultConfig,
  entry: {
    main: './assets/js/src/main.js',
    editor: './assets/js/src/editor.js',
    blocks: './assets/js/src/blocks.js',
  },
  output: {
    filename: '[name].bundle.js',
    path: path.resolve( process.cwd(), 'assets/js/dist' ),
    clean: true,
  },
  resolve: {
    ...defaultConfig.resolve,
    alias: {
      ...defaultConfig.resolve?.alias,
      '@js': path.resolve( process.cwd(), 'assets/js/src' ),
    },
  },
};
