# Delinquent Payment Splash Screen - Plugin Documentation

**Version:** 1.0.0
**Author:** Elite Results Marketing
**License:** GPL v2 or later

---

## Table of Contents

1. [Overview](#overview)
2. [Installation & Setup](#installation--setup)
3. [User Guide](#user-guide)
4. [Developer Reference](#developer-reference)
5. [LLM Context for Development](#llm-context-for-development)

---

## Overview

### What This Plugin Does

The Delinquent Payment Splash Screen plugin displays a full-screen overlay notification when customer payments are delinquent. It blocks site access and notifies visitors of billing issues while providing contact information for resolution.

### Key Features

- **Full-Screen Blocking Overlay** - Prevents site access when activated
- **Professional Dark Theme** - Red accent colors for urgency
- **Contact Information Display** - Shows email and phone
- **Admin Bypass** - Ctrl+Alt+B keyboard shortcut
- **Simple Toggle** - On/off switch in WordPress admin
- **Chat Widget Hiding** - Hides LightChat when active
- **Responsive Design** - Works on mobile devices

### Use Cases

- Blocking access for delinquent client accounts
- Displaying payment reminders
- Temporarily restricting site access
- Client account management

---

## Installation & Setup

### Requirements

- WordPress 5.0+
- PHP 7.0+
- No external dependencies

### Installation Steps

1. **Upload Plugin**
   - Upload `no-payment-splash` folder to `/wp-content/plugins/`
   - OR upload as ZIP via Plugins → Add New → Upload

2. **Activate**
   - Go to Plugins in WordPress admin
   - Click "Activate" on Delinquent Payment Splash Screen

3. **Configure**
   - Go to Settings → Payment Splash
   - Check "Activate Splash Screen" to enable
   - Save Changes

### Default State

- Plugin activates in **disabled** state
- Must manually enable via admin settings
- Splash screen only appears when checkbox is checked

---

## User Guide

### Enabling the Splash Screen

1. Go to **Settings → Payment Splash** in WordPress admin
2. Check the "Activate Splash Screen" checkbox
3. Click "Save Changes"
4. Splash screen now displays on all frontend pages

### Disabling the Splash Screen

1. Go to **Settings → Payment Splash**
2. Uncheck the "Activate Splash Screen" checkbox
3. Click "Save Changes"
4. Site returns to normal operation

### Admin Bypass

If you're locked out of the frontend:
- Press **Ctrl + Alt + B** on any page
- This removes the overlay temporarily
- Allows testing and admin access
- Refresh page to see overlay again

### What Visitors See

When activated, visitors see:
- Dark overlay covering entire page
- Warning icon
- "Account Status: Payment Required" heading
- Message about service interruption
- Email contact (customer@eliteresultsmarketing.com)
- Phone contact ((479) 888-4415)
- Professional, urgent styling

### Chat Widget Behavior

- Plugin automatically hides LightChat widget when active
- Checks every 200ms for 10 seconds
- Prevents chat access during payment issues

---

## Developer Reference

### File Structure

```
no-payment-splash/
└── nopayment.php    # Single file containing all plugin code
```

### Main Class: DelinquentPaymentSplash

**Methods:**

| Method | Purpose |
|--------|---------|
| `__construct()` | Initialize plugin |
| `init()` | Check activation, attach hooks |
| `add_admin_menu()` | Register settings page |
| `register_settings()` | Register WordPress setting |
| `admin_page()` | Render settings form |
| `add_splash_screen()` | Output overlay HTML/CSS/JS |

**Standalone Functions:**

| Function | Purpose |
|----------|---------|
| `dps_activate()` | Set default option on activation |
| `dps_deactivate()` | Clean up options on deactivation |

### WordPress Options

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `dps_activate_splash` | bool | false | Whether splash is enabled |

### Hooks Used

| Hook | Function | Purpose |
|------|----------|---------|
| `init` | `init()` | Initialize plugin |
| `admin_menu` | `add_admin_menu()` | Add settings page |
| `admin_init` | `register_settings()` | Register option |
| `wp_head` | `add_splash_screen()` | Inject overlay |

### CSS Styling

```css
/* Key styles used */
.dps-splash-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.dps-content {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 60px;
    max-width: 600px;
}
```

### JavaScript Features

```javascript
// Bypass functionality
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.altKey && e.key === 'b') {
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    }
});

// Chat widget hiding
var hideAttempts = 0;
var hideInterval = setInterval(function() {
    var chatWidget = document.querySelector('#lightchat-widget');
    if (chatWidget) chatWidget.style.display = 'none';
    if (++hideAttempts >= 50) clearInterval(hideInterval);
}, 200);
```

### Security

- `ABSPATH` check prevents direct access
- Nonce via `settings_fields()` in form
- `manage_options` capability required for settings
- Sanitization via WordPress settings API

---

## LLM Context for Development

### Quick Reference for AI Assistants

**Architecture:**
- Single-file plugin (nopayment.php)
- Single class: `DelinquentPaymentSplash`
- No external dependencies
- Minimal WordPress integration

**Key Sections in nopayment.php:**

| Section | Content |
|---------|---------|
| Lines 1-30 | Plugin header, ABSPATH check |
| Lines 30-60 | Class definition, constructor |
| Lines 60-80 | init() method - conditional hook |
| Lines 80-100 | Admin menu registration |
| Lines 100-150 | Admin page rendering |
| Lines 150-end | Splash screen HTML/CSS/JS output |

**Data Flow:**
1. Plugin loads, creates class instance
2. `init()` checks `dps_activate_splash` option
3. If true, attaches `add_splash_screen()` to `wp_head`
4. Frontend pages get overlay injected
5. CSS/JS inline in wp_head output

**Common Modifications:**

*Changing contact information:*
```php
// In add_splash_screen() method, find:
<a href="mailto:customer@eliteresultsmarketing.com">
<a href="tel:+14798884415">
```

*Changing styling:*
- All CSS is inline in `add_splash_screen()` method
- Modify colors, fonts, layout in style block
- Key class: `.dps-splash-overlay`

*Adding new bypass method:*
```javascript
// In the script block, add new keydown handler
// or modify existing bypass logic
```

*Adding custom message:*
- Edit HTML in `add_splash_screen()` method
- Could add admin setting for custom text

**Security Patterns:**
- `settings_fields('dps_settings_group')` - nonce
- `register_setting()` with sanitization
- Capability check implicit in add_options_page

**Testing:**
1. Activate plugin
2. Go to Settings → Payment Splash
3. Enable splash screen
4. View any frontend page
5. Verify overlay appears
6. Test Ctrl+Alt+B bypass
7. Disable and verify normal access

### Prompt Template for Development Tasks

```
I need to modify the Delinquent Payment Splash Screen WordPress plugin.

TASK: [describe what you want to change]

CONTEXT:
- Single file: nopayment.php
- Main class: DelinquentPaymentSplash
- Settings page: Settings → Payment Splash

WordPress option: dps_activate_splash (boolean)

Key methods:
- init() - checks option, attaches wp_head hook if active
- add_admin_menu() - registers settings page
- admin_page() - renders checkbox form
- add_splash_screen() - outputs all HTML/CSS/JS inline

The splash screen is injected via wp_head hook when active.
All styling and JavaScript is inline in the add_splash_screen() method.

Hardcoded contact info:
- Email: customer@eliteresultsmarketing.com
- Phone: (479) 888-4415

Bypass: Ctrl+Alt+B removes overlay

Please provide the specific code changes needed.
```

### Extending the Plugin

**Adding admin-configurable contact info:**
1. Register new options in `register_settings()`
2. Add fields in `admin_page()`
3. Use `get_option()` in `add_splash_screen()`

**Adding custom messages:**
1. Add textarea setting for message
2. Sanitize with `sanitize_textarea_field()`
3. Output in overlay HTML

**Adding scheduled activation:**
1. Add date/time fields to settings
2. Compare current time in `init()`
3. Auto-enable/disable based on schedule

---

## Customization Examples

### Change Contact Email

In `add_splash_screen()`, find and replace:
```php
// Change from:
<a href="mailto:customer@eliteresultsmarketing.com">
// To:
<a href="mailto:your@email.com">
```

### Change Overlay Colors

In the CSS block within `add_splash_screen()`:
```css
/* Change background gradient */
.dps-splash-overlay {
    background: linear-gradient(135deg, #YOUR_COLOR 0%, #YOUR_COLOR 100%);
}

/* Change accent color */
.dps-warning-icon { color: #YOUR_ACCENT; }
.dps-status { color: #YOUR_ACCENT; }
```

### Change Bypass Key Combination

In the JavaScript block:
```javascript
// Change from Ctrl+Alt+B to another combination
if (e.ctrlKey && e.shiftKey && e.key === 'x') {
    // your new combination
}
```

---

## Support

**Author:** Elite Results Marketing
**Website:** https://www.eliteresultsmarketing.com
