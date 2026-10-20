<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 推广收益-用户赚取汇总模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-04, Javi
 * @version    1.0
 * @todo
 */
class Distribution_UserCommissionModel extends Zero_Model
{
    public function getProductAllData( $product_id ){
        $data = array();
        if( $product_id <= 0)
        {
            return null;
        }

        //product_base
        $product_base = $this->getOne( $product_id );
        if( !$product_base || $product_base['product_state_id'] != StateCode::PRODUCT_STATE_NORMAL ){
            return null;
        }

        //product_info
        $product_info = Product_InfoModel::getInstance()->getOne( $product_id );
        if( !$product_info ){
            return null;
        }

        //product_data
        $product_data = Product_DataModel::getInstance()->getOne( $product_id );
        if( !$product_data ){
            //return null;
        }

        //product_index
        $product_index = Product_IndexModel::getInstance()->getOne( $product_id );
        if( !$product_index ){
            //return null;
        }

        //product_detail
        $product_detail = Product_DetailModel::getInstance()->getOne( $product_id );
        if( !$product_detail ){
            //return null;
        }

        //product_image
        $product_image = Product_ImageModel::getInstance()->find( array('product_id'=>$product_id) );
        if( !$product_image ){
            //return null;
        }

        
        //店铺信息
        $store_base    = Store_BaseModel::getInstance()->getOne($product_base['store_id']);

        if (!$store_base || $store_base['store_state_id'] != StateCode::STORE_STATE_YES)
        {
            return null;
        }


        $data['base']  = $product_base;
        $data['info']  = $product_info;
        $data['data']  = $product_data;
        $data['index'] = $product_index;
        $data['detail']= $product_detail;
        $data['image'] = $product_image;
        $data['base']    = $store_base;

        return $data;
     }
    

}

