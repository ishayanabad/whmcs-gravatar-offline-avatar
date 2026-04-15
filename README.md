# WHMCS Gravatar Offline Avatar

A lightweight WHMCS addon that prevents page slowdowns when Gravatar is unreachable or blocked.  
It replaces Gravatar avatar requests with a local fallback image, so client and admin area pages stay fast even during international internet disruptions.

## Features

- Enables or disables Gravatar handling from the WHMCS admin panel
- Supports both Client Area and Admin Area
- Replaces unavailable Gravatar avatars with a local default image
- Uses a local fallback image to avoid delays caused by external requests
- Simple configuration through the WHMCS addon module settings

## How it works

When Gravatar requests are slow or inaccessible, WHMCS pages may wait on external avatar loading.  
This addon intercepts Gravatar avatar images and replaces them with a local fallback avatar, reducing page load delays and improving responsiveness.

## Requirements

- WHMCS 8.x or compatible versions
- PHP version compatible with your WHMCS installation
- Access to WHMCS admin area

## Installation

1. Extract the addon package.
2. Upload the folder to:
   `modules/addons/gravatar/`
3. Make sure the following files exist:
   - `modules/addons/gravatar/gravatar.php`
   - `modules/addons/gravatar/hooks.php`
   - `modules/addons/gravatar/default.png`
4. Log in to the WHMCS Admin Area.
5. Go to:
   `Setup > Addon Modules`
6. Activate **Gravatar**.
7. Configure the addon settings.

## Configuration

The addon provides the following settings:

- **Enable Gravatar**  
  Turn Gravatar replacement on or off.

- **Active Areas**  
  Choose where the addon should run:
  - Client Area
  - Admin Area
  - Both

- **Default Avatar Path**  
  Set the path to the local fallback image relative to the WHMCS root directory.

Example:
`modules/addons/gravatar/default.png`

## Default behavior

If no custom fallback path is provided, the addon uses:

`modules/addons/gravatar/default.png`

## File structure

```text
modules/
└── addons/
    └── gravatar/
        ├── default.png
        ├── gravatar.php
        ├── hooks.php
        └── whmcs.json
