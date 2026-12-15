# Magento 2 Most Viewed Product

Free Magento 2 extension that shows a block of your most viewed products on the home page, in a slider, with a limit on how many products to show.

Download and details: https://store.qaisarsatti.com/download/magento-2-most-viewed-product/

## Installation

1. Copy the files of this repository to `app/code/QaisarSatti/MostViewed/` in your Magento 2 root.
2. Run:

```bash
bin/magento module:enable QaisarSatti_MostViewed
bin/magento setup:upgrade
bin/magento cache:flush
```

## Turn on Magento reports

Magento only counts product views when reports are on. Go to **Stores > Configuration > General > Reports > General Options** and set **Enable Reports** to **Yes**. The block stays empty until customers have viewed some products.

## Changelog

**1.0.3**
- License changed to MIT (was OSL-3.0 and AFL-3.0). Added a LICENSE file.

**1.0.2**
- Settings tab is now named "Qaisar Satti Extensions" (current Magento showed raw HTML).

**1.0.1**
- Products are now ranked by views, most viewed first.
- Product names link to the product page.
- Only shows products assigned to the current store.
- Tested on Magento 2.4.9 (Mage-OS 4.1) with PHP 8.3.

**1.0.0**
- First release.
