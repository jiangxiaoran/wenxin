<?php
class LogicFactory
{
    private static function getHandlerMap()
    {
        return [
            1 => 'InternalOrderHandler',
            2 => 'WyOrderHandler',
            4 => 'BenLaiOrderHandler',
        ];
    }

    public static function createOrder($order_id)
    {
        if (empty($order_id)) return false;

        $orderBase = Order_BaseModel::getInstance()->getOne($order_id);
        if (empty($orderBase) || !isset($orderBase['order_source_flag'])) return false;

        $sourceFlag = $orderBase['order_source_flag'];
        $handlerMap = self::getHandlerMap();
        if (!isset($handlerMap[$sourceFlag])) return false;

        return call_user_func([$handlerMap[$sourceFlag], 'create'], $order_id);
    }

    public static function confirmOrder($order_id, $order_source_flag)
    {
        if (empty($order_id)) return true;

        $handlerMap = self::getHandlerMap();
        if (!isset($handlerMap[$order_source_flag])) return false;

        return call_user_func([$handlerMap[$order_source_flag], 'confirm'], $order_id);
    }
}

class InternalOrderHandler
{
    public static function create($order_id)
    {
        return true;
    }

    public static function confirm($order_id)
    {
        return true;
    }
}

class WyOrderHandler
{
    public static function create($order_id)
    {
        $res = WY_WYOrderModel::getInstance()->orderPreCreate($order_id, 0);
        return $res;
    }

    public static function confirm($order_id)
    {
        return WY_WYOrderModel::getInstance()->confirmWyOrder($order_id);
    }
}

class BenLaiOrderHandler
{
    public static function create($order_id)
    {
        $orderDelivery = Order_DeliveryAddressModel::getInstance()->getOne($order_id);
        $orderData     = Order_DataModel::getInstance()->getOne($order_id);
        $orderItems    = Order_ItemModel::getInstance()->find(['order_id' => $order_id]);

        if (empty($orderDelivery) || empty($orderData) || empty($orderItems)) {
            return false;
        }

        $productIds = array_column($orderItems, 'external_sku_id');
        $blProducts = BenLai_ProductModel::getInstance()->get($productIds);
        $blProducts = empty($blProducts) ? [] : array_column($blProducts, null, 'product_id');

        $skuList = [];
        $totalAmount = '0.00';

        foreach ($orderItems as $item) {
            $productId = $item['external_sku_id'];
            $qty = $item['order_item_quantity'];
            if (!isset($blProducts[$productId])) continue;

            $product = $blProducts[$productId];
            $price = isset($product['price']) ? $product['price'] : 0;

            $skuList[] = [
                'product_id'   => $productId,
                'product_name' => isset($product['product_name']) ? $product['product_name'] : '',
                'quantity'     => $qty,
                'price'        => $price,
            ];
            $totalAmount = bcadd($totalAmount, bcmul($qty, $price, 2), 2);
        }

        if (empty($skuList)) return false;

        $orderParams = [
            'out_trade_no'    => $order_id,
            'receive_contact' => $orderDelivery['da_name'],
            'receive_phone'   => $orderDelivery['da_mobile'],
            'province'        => $orderDelivery['da_province'],
            'city'            => $orderDelivery['da_city'],
            'county'          => $orderDelivery['da_county'],
            'receive_address' => $orderDelivery['da_address'],
            'order_price'     => $totalAmount,
            'ship_price'      => floatval($orderData['order_shipping_fee']),
        ];

        BenLai_OrderModel::getInstance()->createOrder($orderParams, $skuList);
        return true;
    }

    public static function confirm($order_id)
    {
        $blOrder = BenLai_OrderModel::getInstance()->findOne(['out_trade_no' => $order_id]);

        if (empty($blOrder['trade_no'])) return false;
        return BenLai_OrderModel::getInstance()->confirmOrder($blOrder['trade_no']);
    }
}
