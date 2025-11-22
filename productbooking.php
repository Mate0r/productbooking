<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaShop\PrestaShop\Adapter\Entity\Module;

class ProductBooking extends Module
{
    public function __construct()
    {
        $this->name = 'productbooking';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'Your Name';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Product Booking');
        $this->description = $this->l('Allows customers to book products with date selection.');
        $this->ps_versions_compliancy = [
            'min' => '1.7.8.0',
            'max' => _PS_VERSION_,
        ];
    }

    public function install(): bool
    {
        return parent::install() &&
            $this->installDB() &&
            $this->registerHook('displayAdminProductsExtra') &&
            $this->registerHook('displayProductAdditionalInfo') &&
            $this->registerHook('displayAdminOrder');
    }

    public function uninstall(): bool
    {
        return parent::uninstall() && $this->uninstallDB();
    }

    protected function installDB(): bool
    {
        $sql = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "product_booking` (
            `id_booking` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `id_product` INT UNSIGNED NOT NULL,
            `id_order` INT UNSIGNED DEFAULT NULL,
            `booking_date` DATE NOT NULL,
            `quantity` INT UNSIGNED DEFAULT 1,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        return Db::getInstance()->execute($sql);
    }

    protected function uninstallDB(): bool
    {
        $sql = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "product_booking`;";
        return Db::getInstance()->execute($sql);
    }

    public function hookDisplayAdminProductsExtra($params)
    {
        $id_product = (int)$params['id_product'];
        $this->context->smarty->assign([
            'id_product' => $id_product,
            'booking_enabled' => $this->getBookingStatus($id_product),
            'module' => $this, // this is required for {$module->l()} in Smarty
        ]);

        return $this->display(__FILE__, 'views/templates/hook/productbooking.tpl');
    }

    public function hookDisplayProductAdditionalInfo($params)
    {
        $id_product = (int)$params['product']['id_product'];
        $this->context->smarty->assign([
            'id_product' => $id_product,
        ]);
        return $this->display(__FILE__, 'views/templates/hook/productbooking_front.tpl');
    }

    public function hookDisplayAdminOrder($params)
    {
        $id_order = (int)$params['id_order'];
        $bookings = Db::getInstance()->executeS(
            'SELECT * FROM `' . _DB_PREFIX_ . 'product_booking` WHERE id_order = ' . (int)$id_order
        );

        $this->context->smarty->assign([
            'bookings' => $bookings,
        ]);

        return $this->display(__FILE__, 'views/templates/admin/tooltip.tpl');
    }

    protected function getBookingStatus(int $id_product): bool
    {
        $result = Db::getInstance()->getValue(
            'SELECT 1 FROM `' . _DB_PREFIX_ . 'product_booking` WHERE id_product = ' . (int)$id_product . ' LIMIT 1'
        );
        return (bool)$result;
    }
}
