/**
 * What the "Hide e-commerce pages" switch (Warehouses page) hides.
 * Stored in crm_settings.hide_ecommerce_pages; reaches the SPA as
 * auth.user.hide_ecommerce_pages on get_user_auth.
 *
 * Edit these lists to choose what disappears when the switch is ON:
 *
 *  MENU_KEYS     — `key` of a menu entry in config/menu.js (any level).
 *                  The whole entry and its children are removed.
 *  MENU_LINKS    — `to` / `href` of a single menu item in config/menu.js,
 *                  for hiding one submenu item only.
 *  PATH_PREFIXES — SPA URL prefixes (after /next/) that become unreachable
 *                  by direct URL (they show "Not found"). One or more path
 *                  segments, e.g. 'store' blocks /next/store/...
 */
export const HIDE_ECOMMERCE = {
    MENU_KEYS: [
        'Store',               // Store menu (online store, orders, banners, real estate…)
        'ecommerce_platforms', // WooCommerce, Shopify, Salla, PrestaShop, Jumia
    ],
    MENU_LINKS: [
        // e.g. '/app/People/Customers_ecommerce',
    ],
    PATH_PREFIXES: [
        'store',
        'realestate',
        'woocommerce',
        'shopify',
        'integrations/salla',
        'integrations/prestashop',
        'integrations/jumia',
    ],
};

const KEYS = new Set(HIDE_ECOMMERCE.MENU_KEYS);
const LINKS = new Set(HIDE_ECOMMERCE.MENU_LINKS);

/** True when the switch is on and this menu entry is on the hide list. */
export function isMenuEntryHidden(hideOn, entry) {
    if (!hideOn || !entry) return false;
    return (entry.key && KEYS.has(entry.key))
        || (entry.to && LINKS.has(entry.to))
        || (entry.href && LINKS.has(entry.href));
}

/** True when the switch is on and this SPA path is on the hide list. */
export function isPathHidden(hideOn, path) {
    if (!hideOn) return false;
    const clean = '/' + String(path || '').replace(/^\/+/, '').replace(/\/+$/, '');
    return HIDE_ECOMMERCE.PATH_PREFIXES.some(p => {
        const prefix = '/' + p.replace(/^\/+|\/+$/g, '');
        return clean === prefix || clean.startsWith(prefix + '/');
    });
}
