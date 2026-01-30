# Suggested Features for Dockspace Theme

Based on the current implementation of `app/acf-fields.php` and `app/setup.php`, here is a list of recommended features to enhance the theme's flexibility, design options, and user experience.

## 1. Header & Navigation Enhancements
*   **Sticky Header:** Option to keep the header fixed at the top while scrolling.
*   **Transparent Header:** Logic to make the header transparent when overlaid on the Hero module.
*   **Header Layouts:** Choice between different layouts (e.g., "Logo Left / Nav Right", "Centered Logo", "Logo Left / Nav Center / CTA Right").
*   **Header CTA Button:** A dedicated field to add a primary call-to-action button (e.g., "Get a Quote") directly in the navigation bar.
*   **Search Toggle:** Enable/Disable a search icon/modal in the header.

## 2. Global Design & Styling (Theme Settings)
*   **Accent Color:** Add a third "Accent" color for highlights, links, or buttons (currently only Primary/Secondary).
*   **Button Styles:** Global settings for buttons:
    *   Border Radius (Square, Rounded, Pill).
    *   Style (Flat, Gradient, Outline).
    *   Shadows (None, Soft, Hard).
*   **Page Transitions:** simple fade-in/out effects between page loads.
*   **Container Widths:** detailed control over "Narrow", "Wide", and "Full" container max-widths.

## 3. Typography
*   **Base Size Scale:** Option to scale the root font size (e.g., 14px, 16px, 18px) which affects the entire rem-based scaling.
*   **Line Height Quality:** Global toggle for "Tight", "Normal", or "Loose" text density.

## 4. New Page Modules/Blocks
*   **Features / Services Grid:** A classic grid module for services (Icon + Title + Description), arguably the most common missing module.
*   **Latest News / Blog Feed:** A dynamic module to display recent blog posts (Grid or Carousel) with category filtering.
*   **Partner / Client Logos:** A scrolling marquee or grid of client logos (with an option to force grayscale until hover).
*   **Pricing Tables:** A module for structured pricing plans (highlighting one "Best Value" column).
*   **Team Members:** Grid of team profiles (Image, Name, Position, Social Links).
*   **Video Popup/Modal:** A module with a large thumbnail and play button that opens a video in a lightbox (overlay).
*   **Call to Action (CTA) Strip:** A slim, high-impact bar usually placed above the footer (Headline + Button).

## 5. Footer Improvements
*   **Column Layouts:** Option to choose the footer structure (e.g., 4 columns, 3 columns, or 2 large columns).
*   **Newsletter Integration:** A designated area/style for a newsletter signup form (integration with Mailchimp/Gravity Forms).
*   **Legal Menu:** Separate location for bottom-bar legal links (Imprint, Privacy) distinct from the main footer navigation.

## 6. Technical / SEO / Utilities
*   **Cookie Consent:** a built-in, lightweight cookie banner that matches the theme colors.
*   **Social Sharing:** Floating or fixed social share buttons for blog posts.
*   **Maintenance Mode:** A simple "Coming Soon" splash page toggle in theme settings.
*   **Code Injection:** Fields for "Head Scripts" (Analytics) and "Body Scripts" so users don't need a separate plugin for GTM/Pixel.
