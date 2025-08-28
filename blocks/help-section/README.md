# Help Section Block

A modern, responsive ACF Gutenberg block that displays a "How You Can Help" section with a heading, call-to-action button, and interactive cards for different ways to help.

## Features

- **Main Heading**: Large, prominent heading text
- **Call-to-Action Button**: Customizable button with text and URL
- **Interactive Cards**: Repeater field for multiple help cards
- **Card Features**:
  - Title and description
  - Optional image upload
  - Custom link URL
  - Hover effects and animations
- **Real-time Preview**: Live preview in Gutenberg editor
- **Responsive Design**: Fully responsive across all devices
- **Modern Styling**: Clean, minimalist design with smooth animations

## Requirements

- WordPress 5.0+
- Advanced Custom Fields Pro 5.8+
- PHP 7.4+

## Installation

1. Ensure the block files are in your theme's `blocks/help-section/` directory
2. The block is automatically registered when the theme loads
3. Add the block to any page/post using the Gutenberg editor

## Usage

1. In the Gutenberg editor, click the "+" button to add a new block
2. Search for "Help Section" and select it
3. Configure the block using the settings panel on the right:
   
   **Main Content Section:**
   - **Heading**: Enter the main heading text (required)
   - **Button Text**: Enter the call-to-action button text
   - **Button URL**: Enter the button link URL
   
   **Help Cards Section:**
   - **Help Cards**: Click "Add Help Card" to add new cards
   - For each card, configure:
     - **Card Title**: The title for the card (required)
     - **Card Description**: Brief description text
     - **Card Image**: Upload an optional image (circular display)
     - **Card Link**: URL for the card link

4. **Watch the live preview update in real-time!**

## Customization

### Styling
The block uses CSS custom properties and can be easily customized by overriding the styles in `style.css`.

### JavaScript Functionality
The block includes interactive features:
- Hover effects on cards
- Click functionality (opens card links)
- Smooth scrolling for anchor links
- Responsive behavior

### ACF Fields
The block uses ACF repeater fields for the cards, allowing unlimited card creation with consistent structure.

## File Structure

```
blocks/help-section/
├── block.json          # Block metadata and configuration
├── template.php        # PHP template for rendering
├── style.css          # CSS styles for frontend and editor
├── script.js          # JavaScript for interactivity
└── README.md          # This documentation
```

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Accessibility

- Semantic HTML structure
- Proper heading hierarchy
- Keyboard navigation support
- Screen reader friendly
- High contrast ratios

## Performance

- Optimized CSS and JavaScript
- Minimal DOM manipulation
- Efficient event handling
- Responsive images with proper sizing

## Support

For issues or questions about this block, please refer to the theme documentation or contact the development team.
