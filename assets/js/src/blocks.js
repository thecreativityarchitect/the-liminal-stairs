/**
 * WordPress Blocks Registration
 */
import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { createBlockAttributes } from './editor/blocks';

// Block registration configurations
const blocks = [
  {
    name: 'theliminalstairs/hero',
    settings: {
      title: __('Hero Section', 'theliminalstairs'),
      icon: 'align-wide',
      category: 'theliminalstairs-blocks',
      attributes: {
        title: { type: 'string' },
        description: { type: 'string' },
        background: { type: 'object' },
        buttons: { type: 'array' },
        options: {
          type: 'object',
          default: {
            id: '',
            classes: '',
            align: '',
            bg: { color: '' },
            has_animation: false
          }
        }
      }
    }
  },
  {
    name: 'theliminalstairs/cta',
    settings: {
      title: __('Call to Action', 'theliminalstairs'),
      icon: 'megaphone',
      category: 'theliminalstairs-blocks',
      attributes: {
        title: { type: 'string' },
        text: { type: 'string' },
        buttons: { type: 'array' },
        layout: { type: 'string' },
        options: {
          type: 'object',
          default: {
            id: '',
            classes: '',
            align: '',
            bg: { color: '' },
            has_animation: false
          }
        }
      }
    }
  },
  {
    name: 'theliminalstairs/cards',
    settings: {
      title: __('Cards Grid', 'theliminalstairs'),
      icon: 'grid-view',
      category: 'theliminalstairs-blocks',
      attributes: {
        cards: { type: 'array' },
        columns: { type: 'number', default: 3 },
        style: { type: 'string' },
        options: {
          type: 'object',
          default: {
            id: '',
            classes: '',
            align: '',
            bg: { color: '' },
            has_animation: false
          }
        }
      }
    }
  },
  {
    name: 'theliminalstairs/text-block',
    settings: {
      title: __('Text Block', 'theliminalstairs'),
      icon: 'text',
      category: 'theliminalstairs-blocks',
      attributes: {
        text: { type: 'string' },
        width: { type: 'string' },
        options: {
          type: 'object',
          default: {
            id: '',
            classes: '',
            align: '',
            bg: { color: '' },
            has_animation: false
          }
        }
      }
    }
  },
  {
    name: 'theliminalstairs/video',
    settings: {
      title: __('Video', 'theliminalstairs'),
      icon: 'video-alt3',
      category: 'theliminalstairs-blocks',
      attributes: {
        video: { type: 'object' },
        poster_image: { type: 'object' },
        caption: { type: 'string' },
        options: {
          type: 'object',
          default: {
            id: '',
            classes: '',
            align: '',
            bg: { color: '' },
            has_animation: false
          }
        }
      }
    }
  }
];

// Register all blocks
blocks.forEach(({ name, settings }) => {
  registerBlockType(name, {
    ...settings,
    edit: ({ attributes, setAttributes }) => {
      // Block editor UI will be implemented here
      return null;
    },
    save: ({ attributes }) => {
      // Block save method will be implemented here
      return null;
    }
  });
});