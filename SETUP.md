# DexterSoft Theme Setup Guide

## Overview

DexterSoft is a freemium WordPress theme based on Astra. The base theme is free and can be uploaded to WordPress.org, while premium addons are sold through dextersoft.com.

## What Has Been Done

### 1. Theme Renaming
- ✅ Renamed theme from "Astra" to "DexterSoft" in core files
- ✅ Updated `style.css` with new theme information
- ✅ Updated `functions.php` with DexterSoft constants
- ✅ Updated `readme.txt` for WordPress.org submission

### 2. Premium Addon System
- ✅ Created premium addon manager (`class-dextersoft-premium-manager.php`)
- ✅ Created API integration class (`class-dextersoft-api.php`)
- ✅ Created licensing system (`class-dextersoft-licensing.php`)
- ✅ Created admin menu interface (`class-dextersoft-admin-menu.php`)
- ✅ Created admin CSS and JavaScript assets

### 3. Features Implemented
- Browse available premium addons from dextersoft.com
- License key activation/deactivation
- Addon installation from dextersoft.com
- Addon activation/deactivation
- License validation
- Admin interface for managing addons

## What You Need to Do

### 1. Set Up API on dextersoft.com

You need to create a WordPress REST API on your dextersoft.com site with the following endpoints:

**Base URL:** `https://dextersoft.com/wp-json/dextersoft/v1`

**Required Endpoints:**
- `GET /addons` - List available addons
- `POST /license/verify` - Verify license key
- `POST /license/activate` - Activate license
- `POST /license/deactivate` - Deactivate license
- `POST /addons/download` - Get download URL for addon

See `inc/premium/README.md` for detailed API specifications.

### 2. Create Premium Addons

Create premium addons following the structure in `inc/premium/example-addon.php`. Each addon should:
- Be packaged as a ZIP file
- Include a main PHP file with the class structure
- Be downloadable only with valid license keys

### 3. Set Up License Management

You'll need to:
- Create a database table or use WordPress options to store licenses
- Generate unique license keys for each purchase
- Track license activations per site URL
- Implement license expiration if needed

### 4. Test the System

1. Install the theme on a test WordPress site
2. Test the admin interface (Appearance > Premium Addons)
3. Test license activation
4. Test addon installation
5. Test addon activation/deactivation

## File Structure

```
dextersoft-wp-theme/
├── inc/
│   └── premium/
│       ├── class-dextersoft-api.php          # API communication
│       ├── class-dextersoft-licensing.php    # License management
│       ├── class-dextersoft-premium-manager.php  # Addon manager
│       ├── class-dextersoft-admin-menu.php  # Admin interface
│       ├── assets/
│       │   ├── css/admin.css
│       │   └── js/admin.js
│       ├── README.md                         # API documentation
│       └── example-addon.php                 # Addon template
├── inc/addons/premium/                       # Where addons are installed
├── functions.php                             # Theme functions
├── style.css                                 # Theme header
└── readme.txt                                # WordPress.org readme
```

## Constants Defined

- `DEXTERSOFT_THEME_VERSION` - Theme version
- `DEXTERSOFT_THEME_SETTINGS` - Settings option name
- `DEXTERSOFT_THEME_DIR` - Theme directory path
- `DEXTERSOFT_THEME_URI` - Theme URI
- `DEXTERSOFT_API_URL` - API base URL (https://dextersoft.com/wp-json/dextersoft/v1)
- `DEXTERSOFT_STORE_URL` - Store URL (https://dextersoft.com)
- `DEXTERSOFT_ADDONS_DIR` - Premium addons directory
- `DEXTERSOFT_ADDONS_URI` - Premium addons URI

## Admin Interface

Users can access the premium addons interface at:
**WordPress Admin > Appearance > Premium Addons**

The interface has three tabs:
1. **Installed** - Shows installed addons with activation status
2. **Available** - Shows available addons from dextersoft.com
3. **Licenses** - Manage license keys for addons

## Next Steps

1. **Set up dextersoft.com API** - Implement the REST API endpoints
2. **Create your first premium addon** - Use the example template
3. **Set up payment processing** - Integrate with WooCommerce, Easy Digital Downloads, or your preferred payment system
4. **Test thoroughly** - Test all functionality before launch
5. **Submit to WordPress.org** - Submit the free theme to WordPress.org

## Support

For questions or issues, refer to:
- `inc/premium/README.md` - API documentation
- `inc/premium/example-addon.php` - Addon development guide

## Notes

- The theme maintains backward compatibility with Astra code by keeping ASTRA_ prefixed constants
- Premium addons are stored in `inc/addons/premium/` directory
- License keys are stored in WordPress options table
- All API communication uses WordPress HTTP API
- Download URLs should be time-limited for security

