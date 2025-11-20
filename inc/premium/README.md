# DexterSoft Premium Addon System

This directory contains the premium addon management system for DexterSoft theme.

## Overview

The premium addon system allows users to:
- Browse available premium addons from dextersoft.com
- Purchase addons and receive license keys
- Activate licenses in WordPress admin
- Install and activate premium addons
- Manage addon licenses

## API Endpoints Required on dextersoft.com

Your WordPress site at dextersoft.com needs to implement the following REST API endpoints:

### Base URL
`https://dextersoft.com/wp-json/dextersoft/v1`

### Endpoints

#### 1. GET /addons
Returns list of available premium addons.

**Response:**
```json
{
  "addons": [
    {
      "slug": "advanced-typography",
      "name": "Advanced Typography",
      "description": "Advanced typography controls for your theme",
      "price": "29",
      "purchase_url": "https://dextersoft.com/addons/advanced-typography/"
    }
  ]
}
```

#### 2. POST /license/verify
Verifies a license key.

**Request Body:**
```json
{
  "license_key": "abc123...",
  "site_url": "https://example.com",
  "addon_slug": "advanced-typography"
}
```

**Response:**
```json
{
  "success": true,
  "status": "active",
  "expires": "2025-12-31"
}
```

#### 3. POST /license/activate
Activates a license key.

**Request Body:**
```json
{
  "license_key": "abc123...",
  "site_url": "https://example.com",
  "addon_slug": "advanced-typography"
}
```

**Response:**
```json
{
  "success": true,
  "status": "active",
  "expires": "2025-12-31"
}
```

#### 4. POST /license/deactivate
Deactivates a license key.

**Request Body:**
```json
{
  "license_key": "abc123...",
  "site_url": "https://example.com",
  "addon_slug": "advanced-typography"
}
```

**Response:**
```json
{
  "success": true
}
```

#### 5. POST /addons/download
Returns download URL for an addon package.

**Request Body:**
```json
{
  "addon_slug": "advanced-typography",
  "license_key": "abc123...",
  "site_url": "https://example.com"
}
```

**Response:**
```json
{
  "download_url": "https://dextersoft.com/downloads/advanced-typography.zip?token=xyz..."
}
```

## Addon Structure

Premium addons should be structured as follows:

```
addon-slug/
├── class-dextersoft-addon-addon-slug.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
└── includes/
    └── ...
```

### Main Addon File

The main addon file should follow this structure:

```php
<?php
/**
 * Plugin Name: DexterSoft Addon - Advanced Typography
 * Plugin URI: https://dextersoft.com/addons/advanced-typography/
 * Description: Advanced typography controls for DexterSoft theme
 * Version: 1.0.0
 * Author: DexterSoft
 * Author URI: https://dextersoft.com
 * Requires: DexterSoft Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DexterSoft_Addon_Advanced_Typography {
    
    public function __construct() {
        // Constructor
    }
    
    public function init() {
        // Initialize addon
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        // Add your hooks and filters here
    }
    
    public function enqueue_scripts() {
        // Enqueue scripts and styles
    }
}
```

## Installation

1. Upload the theme to WordPress
2. Activate the theme
3. Go to Appearance > Premium Addons
4. Browse available addons
5. Purchase addons from dextersoft.com
6. Enter license keys in the Licenses tab
7. Install and activate addons

## Security Notes

- All API requests should use HTTPS
- License keys should be validated server-side
- Download URLs should be time-limited tokens
- Site URLs should be validated to prevent license sharing

