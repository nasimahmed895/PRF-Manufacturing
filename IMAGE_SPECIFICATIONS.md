# Image Specifications & Size Guide - Posh Shop Group

## Overview

This document outlines all image sizes and specifications for different sections of the Posh Shop Group project. Use this guide to prepare images in your design tool to match the project requirements.

---

## 1. HERO SECTIONS

### Home Page Hero Banner

- **Location**: `/resources/views/home.blade.php` (Section 1)
- **Display Size**: Full viewport width × Full screen height
- **Recommended Source Size**: `2000px × 1500px` (minimum)
- **Format**: JPG (compressed)
- **Quality**: High (85-90% compression)
- **Object Fit**: `cover` (fills space, may crop)
- **URL**: `https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=2000&q=80`

### Products Page Hero Banner

- **Location**: `/resources/views/products.blade.php` (Section 1)
- **Display Size**: Full viewport width × 600-800px (responsive)
- **Recommended Source Size**: `2000px × 1200px`
- **Format**: JPG (compressed)
- **Quality**: High (85-90% compression)
- **Object Fit**: `cover`
- **URL**: `https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=2000&q=80`

---

## 2. FACILITY/PRODUCT CARDS

### Manufacturing Facility Cards

- **Location**: `/resources/views/home.blade.php` (Section 3, Manufacturing facilities)
- **Card Layout**: 2-column grid on desktop, 1-column on mobile
- **Image Height**: `288px` (h-72)
- **Image Width**: Responsive (full width of card container)
- **Container Max Width**: ~600px per card
- **Recommended Source Size**: `1200px × 800px`
- **Format**: JPG
- **Quality**: Medium-High (80% compression)
- **Object Fit**: `cover`
- **Aspect Ratio**: 3:2
- **Hover Effect**: Scale up 5% on hover
- **Lazy Loading**: Yes
- **Examples**:
    - Men's Shirt: `https://images.unsplash.com/photo-1617127365659-c47fa864d8bc?auto=format&fit=crop&w=1200&q=80`
    - Polo Shirt: `https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80`
    - Ladies Apparel: `https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80`
    - T-Shirt: `https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=1200&q=80`

### Product Gallery Cards (Product Listing)

- **Location**: `/resources/views/products.blade.php` (Section 2, Product Grid)
- **Card Layout**: 3-column grid on desktop, 2-column on tablet, 1-column on mobile
- **Image Aspect Ratio**: `4:5` (portrait orientation)
- **Image Width**: Responsive (full width of card)
- **Container Max Width**: ~350px per card on desktop
- **Recommended Source Size**: `600px × 750px`
- **Format**: JPG
- **Quality**: Medium (75% compression)
- **Object Fit**: `cover`
- **Hover Effect**: Scale up 5% on hover
- **Lazy Loading**: Yes
- **Count**: Multiple products (dynamic grid)

---

## 3. LOGO & BRANDING

### Logo Component

- **Location**: `/resources/views/components/logo.blade.php`
- **Display Sizes**:
    - Desktop Navigation: ~40px × 40px
    - Mobile Navigation: ~32px × 32px
    - Footer: ~48px × 48px
- **Recommended Source Size**: `256px × 256px` (vector or high-res)
- **Format**: SVG (preferred) or PNG with transparency
- **Quality**: Lossless (SVG or high-quality PNG)
- **Use Cases**: Navigation bar, footer, branding

---

## 4. BACKGROUND ELEMENTS

### Decorative Blur Circles

- **Location**: Multiple sections (animated elements)
- **Size 1**: `288px × 288px` (h-72 w-72) - Top left
- **Size 2**: `384px × 384px` (h-96 w-96) - Bottom right
- **Colors**: Gradient overlays (emerald/20, mint/10)
- **Effect**: Blur filter (blur-3xl), animated floating
- **Format**: SVG or rendered as CSS gradients
- **Purpose**: Decorative background elements (no direct images needed)

---

## 5. RESPONSIVE BREAKPOINTS

### Tailwind Breakpoints Used in Project

- **Mobile**: Default (0px - 640px) - `aspect-[4/5]` images
- **Small (sm)**: 640px and up
- **Medium (md)**: 768px and up
- **Large (lg)**: 1024px and up

### Image Sizing Strategy by Breakpoint

| Breakpoint | Max Container Width | Recommended Image Width |
| ---------- | ------------------- | ----------------------- |
| Mobile     | 100% (with padding) | 400-600px               |
| sm         | 100% (with padding) | 600-800px               |
| md         | 100% (with padding) | 800-1000px              |
| lg         | 1280px (max-w-7xl)  | 1200-2000px             |

---

## 6. IMAGE OPTIMIZATION BEST PRACTICES

### Format Selection

- **Hero/Large Images**: JPG (80-90% quality)
- **Product Photos**: JPG (75-85% quality)
- **Icons/Logos**: SVG or PNG
- **Transparent Elements**: PNG or WebP

### File Size Targets

| Image Type    | Recommended Max Size |
| ------------- | -------------------- |
| Hero Banner   | 200-300KB            |
| Facility Card | 80-120KB             |
| Product Card  | 60-100KB             |
| Logo          | 10-30KB              |

### Loading Strategy

- **Hero Images**: `loading="eager"` (loads immediately)
- **Other Images**: `loading="lazy"` (loads on scroll)
- **Decoding**: `decoding="async"` (non-blocking decode)

---

## 7. DESIGN TOOL EXPORT SETTINGS

### For Figma/Adobe XD/Sketch:

#### Hero Banner

- Export at 2x resolution: `4000px × 3000px`
- Export format: JPG at 85% quality
- Color space: sRGB

#### Facility Cards

- Export at 2x resolution: `2400px × 1600px`
- Export format: JPG at 80% quality
- Color space: sRGB

#### Product Cards

- Export at 2x resolution: `1200px × 1500px`
- Export format: JPG at 75% quality
- Color space: sRGB
- Aspect ratio: Maintain 4:5

#### Logo

- Export at 1x and 2x resolution: `256px` and `512px`
- Export formats: SVG (vector) + PNG (raster)
- Color space: sRGB
- Background: Transparent

---

## 8. CURRENT IMAGE SOURCES

### External CDN (Unsplash)

All current images are sourced from Unsplash with the following URL pattern:

```
https://images.unsplash.com/photo-{ID}?auto=format&fit=crop&w={WIDTH}&q={QUALITY}
```

**URL Parameters Explained:**

- `auto=format` - Automatically select best format (WebP, JPG, etc.)
- `fit=crop` - Crop to fill container
- `w={WIDTH}` - Resize to specified width
- `q={QUALITY}` - JPEG quality (0-100)

### Current Image URLs by Section

| Section                 | Current URL                                          |
| ----------------------- | ---------------------------------------------------- |
| Home Hero               | `...photo-1582719478250-c89cae4dc85b?...w=2000&q=80` |
| Products Hero           | `...photo-1581092160562-40aa08e78837?...w=2000&q=80` |
| Men's Shirt Facility    | `...photo-1617127365659-c47fa864d8bc?...w=1200&q=80` |
| Polo Shirt Facility     | `...photo-1518611012118-696072aa579a?...w=1200&q=80` |
| Ladies Apparel Facility | `...photo-1504328345606-18bbc8c9d7d1?...w=1200&q=80` |
| T-Shirt Facility        | `...photo-1460353581641-37baddab0fa2?...w=1200&q=80` |

---

## 9. QUICK REFERENCE CHECKLIST

When preparing images for this project, ensure:

- [ ] **Hero Banners**: 2000px wide minimum
- [ ] **Facility/Product Cards**: 1200px wide minimum
- [ ] **Aspect Ratios**: Hero (any), Facility (3:2), Products (4:5)
- [ ] **Format**: JPG for photos, SVG/PNG for graphics
- [ ] **Compression**: Optimized to <200KB per hero, <120KB per card
- [ ] **Color Profile**: sRGB
- [ ] **Metadata**: Stripped/minimal EXIF data
- [ ] **Alt Text**: Provided for accessibility
- [ ] **Responsive**: Images scale properly on mobile/tablet/desktop

---

## 10. IMPLEMENTATION NOTES

### Current Implementation

- All images use external CDN (Unsplash) with responsive parameters
- Images are lazy-loaded except hero banners
- CSS handles scaling, fit, and animations
- Tailwind utilities manage responsive behavior

### Replacing Images

To replace images with custom ones:

1. Store in `/public/images/` directory
2. Update src URL in blade template
3. Maintain same aspect ratios and sizes
4. Add appropriate alt text for SEO/accessibility

### Example Replacement

```blade
<!-- Old (CDN) -->
<img src="https://images.unsplash.com/..." alt="">

<!-- New (Local) -->
<img src="{{ asset('images/hero-banner.jpg') }}" alt="PRF Fashion Manufacturing">
```

---

**Last Updated**: 2026-05-17
**Project**: Posh Shop Group (posh-shop-group)
**Framework**: Laravel + Tailwind CSS
