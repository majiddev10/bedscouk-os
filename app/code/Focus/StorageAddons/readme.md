# StorageAddons Module

## Overview

The StorageAddons module allows configurable products to have storage add-on options as customizable options.

### Storage Addons Sync Command

`php bin/magento focus:storage-addons-options:sync`

This command assigns storage add-on products as customizable options for configurable products with selected attributes.

### Features

- Automated synchronization of storage add-ons with configurable products
- Customizable options for storage configurations
- Cron job support for automated syncing
- CLI command for manual syncing

## Required Attributes

| Attribute Code | Label |
|:--------------|:------|
| `is_storage_addon` | Is Storage Addon |

### Requirements

The following requirements must be met for the module to function properly:

1. Storage Add-on Product SKUs:
    - Must follow format: "S_A_" where underscores are replaced with numbers
    - Numbers are based on admin values of 'divan_storage' and 'divan_size' attributes
    - Example: "S3A5"

2. Product Configuration:
    - All storage add-on products must have 'is_storage_addon' attribute enabled
    - Storage add-on products must be associated with a parent configurable product
    - Parent configurable product must also have 'is_storage_addon' attribute enabled

3. Attribute Setup:
    - 'divan_storage' and 'divan_size' attributes must be configured in admin
    - Proper attribute set assignment for products
