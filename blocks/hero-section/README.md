# Hero Section Block

A custom Gutenberg block built with ACF (Advanced Custom Fields) that creates a beautiful hero section with background image, heading, sub-heading, description, and call-to-action button.

## Features

- **Background Image**: Upload or select a background image
- **Heading**: Main title text (required)
- **Heading Tag**: Select H1-H6 for semantic structure and SEO
- **Sub Heading**: Optional subtitle text
- **Description**: Detailed description text with HTML support
- **Button**: Call-to-action button with custom text and URL
- **Real-time Preview**: Live preview in Gutenberg editor as you edit fields
- **Organized Interface**: Accordion-style field groups for better organization
- **Responsive Design**: Fully responsive across all devices
- **Modern Styling**: Beautiful gradient effects and animations

## Real-time Preview

This block includes enhanced real-time preview functionality in the Gutenberg editor:

✅ **Live Updates**: See changes immediately as you edit fields  
✅ **Visual Feedback**: Smooth animations when content updates  
✅ **Editor Styling**: Special styling for the editor preview  
✅ **Placeholder Content**: Helpful guidance when no content is added  

## Requirements

- WordPress 5.0+
- Advanced Custom Fields Pro 5.8+
- PHP 7.4+

## Installation

1. Make sure ACF Pro is installed and activated
2. The block will automatically be available in the Gutenberg editor
3. Look for "Hero Section" in the block inserter under the "Formatting" category

## Usage

1. In the Gutenberg editor, click the "+" button to add a new block
2. Search for "Hero Section" or find it in the "Formatting" category
3. Click to add the block to your page/post
4. Fill in the fields in the block settings panel (organized in collapsible sections):
   - **Background Image**: Upload or select an image
   - **Heading Settings**: 
     - Heading Text: Enter your main heading text
     - Heading Tag: Select H1-H6 for proper document structure and SEO
   - **Sub Heading**: Enter optional sub-heading text
   - **Description**: Enter your description (supports HTML)
   - **Call-to-Action Button**:
     - Button Text: Enter the button text
     - Button URL: Enter the button link URL
5. **Watch the live preview update in real-time!**

## How Real-time Preview Works

The block uses ACF's built-in preview mode with these enhancements:

- **Preview Mode**: Set to `preview` in block.json
- **Render Callback**: Custom PHP function handles rendering
- **Editor Styling**: Special CSS classes for editor preview
- **Live Updates**: JavaScript listens for field changes
- **Visual Feedback**: Smooth animations on content updates

## Customization

The block includes comprehensive CSS styling that can be customized by editing the `style.css` file in the block directory. The styles include:

- Responsive breakpoints for mobile, tablet, and desktop
- Hover effects and animations
- Modern gradient backgrounds
- Backdrop blur effects
- Custom typography
- Editor-specific preview styling

## File Structure

```
blocks/hero-section/
├── block.json          # Block metadata and configuration
├── template.php        # PHP template for rendering the block
├── style.css          # CSS styles for the block
├── script.js          # JavaScript for interactions
└── README.md          # This documentation file
```

## Support

This block is part of the shahacfblocks theme. For support or customization requests, please refer to the theme documentation or contact the theme developer.
