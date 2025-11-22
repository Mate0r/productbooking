<?php
class Booking extends ObjectModel
{
    public $id_booking;
    public $id_product;
    public $id_order;
    public $booking_date;
    public $quantity;
    public $created_at;

    public static $definition = [
        'table' => 'product_booking',
        'primary' => 'id_booking',
        'fields' => [
            'id_product' => ['type' => self::TYPE_INT, 'required' => true],
            'id_order' => ['type' => self::TYPE_INT, 'required' => false],
            'booking_date' => ['type' => self::TYPE_DATE, 'required' => true],
            'quantity' => ['type' => self::TYPE_INT, 'required' => true, 'default' => 1],
            'created_at' => ['type' => self::TYPE_DATE, 'required' => false],
        ],
    ];

    public static function getByProduct($id_product)
    {
        return Db::getInstance()->executeS(
            'SELECT * FROM `' . _DB_PREFIX_ . 'product_booking` WHERE id_product = ' . (int)$id_product
        );
    }

    public static function getByOrder($id_order)
    {
        return Db::getInstance()->executeS(
            'SELECT * FROM `' . _DB_PREFIX_ . 'product_booking` WHERE id_order = ' . (int)$id_order
        );
    }
}
