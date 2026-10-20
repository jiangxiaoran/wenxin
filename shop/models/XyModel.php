<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 积分礼品兑换购物车-直接购买不使用此模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @version    1.0
 * @todo
 */
class XyModel extends Zero_Model
{
    
    public $language_code = 'zh-CN';
    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id=null, &$user=null)
    {   
        if( isset( $this->_languageCond ) && $this->_languageCond ){
            $this->_multiCond[$this->_tableName . '_cond']['language_code'] = null;
        }
        
        //可定义一个全局变量保存当前的语言类型 避免重复调用LANG CLASS
        $this->language_code = Lang::range();
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表 -- 重写
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function lists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {   

        //不同的语言对应不同的记录
        if( isset($this->_languageCond) && $this->_languageCond ){
            $column_row['language_code'] = $this->language_code;
        }
    
        //修改值 $column_row
        $data = parent::lists($column_row, $sort, $page, $rows);

        //同一字段有多语言版本
        if( $this->language_code != 'zh-CN' && isset($this->_languageField) && ($languageField = $this->_languageField) && $languageField[$this->language_code]){
            foreach ($data['items'] as $key => $rows ) {
                 foreach ($languageField[$this->language_code] as $field ) {
                    $data['items'][$key][$field] = $rows[$field.'_'.$this->language_code];
                }
            }
        }


        return $data;
    }
    
     /**
     * 读取分页列表 -- 重写
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function listKey($column_row=array(), $sort=array(), $page=1, $rows=500)
    {   
        
        if( isset($this->_languageCond) && $this->_languageCond ){
            $column_row['language_code'] = $this->language_code;
        }

        //修改值 $column_row
        $data = parent::listKey($column_row, $sort, $page, $rows);

        return $data;
    }

    /**
     * 读取列表 -- 重写
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @return array $data 返回的查询内容
     * @access public
     */
    public function find($column_row=array(), $sort=array())
    {   

        if( isset($this->_languageCond) && $this->_languageCond ){ 
            $column_row['language_code'] = $this->language_code;
        }
        
        //修改值 $column_row
        $data = parent::find($column_row, $sort);
        if( $this->language_code != 'zh-CN' && isset($this->_languageField) && ($languageField = $this->_languageField) && $languageField[$this->language_code]){
            foreach ($data as $key => $rows ) {
                foreach ($languageField[$this->language_code] as $field ) {
                    $data[$key][$field] = $rows[$field.'_'.$this->language_code];
                }
            }
        }
        
        return $data;
    }


    /**
     * 读取单条数据 -- 重写
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @return array $data 返回的查询内容
     * @access public
     */
    public function findOne($column_row=array())
    {   
        if( isset($this->_languageCond) && $this->_languageCond ){
            $column_row['language_code'] = $this->language_code;
        }
        //修改值 $column_row
        $data = parent::findOne($column_row);
        if( $this->language_code != 'zh-CN' && isset($this->_languageField) && ($languageField = $this->_languageField) && $languageField[$this->language_code]){
            foreach ($languageField[$this->language_code] as $field ) {
                $data[$field] = $data[$field.'_'.$this->language_code];
            }

        }

        return $data;
    }


    /**
     * 读取单条数据 -- 重写
     *
     * @param  array $key where查询条件
     * @return array $data 返回的查询内容
     * @access public
     */
    public function get( $key )
    {   
       
        //修改值 $column_row
        $data = parent::get( $key );
        if( $this->language_code != 'zh-CN' && isset($this->_languageField) && ($languageField = $this->_languageField) && $languageField[$this->language_code]){
            foreach ($data as $key => $rows ) {
                foreach ($languageField[$this->language_code] as $field ) {
                    $data[$key][$field] = $rows[$field.'_'.$this->language_code];
                }
            }
        }

        return $data;
    }

    /**
     * 读取单条数据 -- 重写
     *
     * @param  array $key where查询条件
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getOne( $key )
    {   
       
        //修改值 $column_row
        $data = parent::getOne( $key );
        if( $this->language_code != 'zh-CN' && isset($this->_languageField) && ($languageField = $this->_languageField) && $languageField[$this->language_code]){
            foreach ($languageField[$this->language_code] as $field ) {
                $data[$field] = $data[$field.'_'.$this->language_code];
            }
        }

        return $data;
    }


    /**
     * 插入 -- 重写
     * @param array $field_row 插入数据信息
     * @param bool $return_insert_id 是否返回inset id
     * @param array $field_row 信息
     * @return bool  是否成功
     * @access public
     */
    public function add($field_row, $return_insert_id = false)
    {   

        if( isset($this->_languageCond) && $this->_languageCond ){
            $field_row['language_code'] = $this->language_code;
        }
        
        $add_flag = parent::add($field_row, $return_insert_id ); // TODO: Change the autogenerated stub;
        //$this->removeKey($cron_id);
        return $add_flag;
    }


    /**
     * 关闭语言查询功能
     * @access public
     */

    public function close(){
        $this->_languageCond = false && $this->_languageField = [];
    }


    /**
     * 开启语言查询功能
     * @access public
     */
    public function open(){
        $this->_languageCond = true;
    }


    public function __set( $name ,$value ){

    }

    public function __isset( $name ){
        
    }

}

