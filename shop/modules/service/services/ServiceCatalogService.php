<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceCatalogService
{
    public static function listCategories($onlyEnabled = true)
    {
        $sql = 'SELECT * FROM `svc_category` WHERE `deleted_at` IS NULL';
        if ($onlyEnabled)
        {
            $sql .= " AND `status`='ENABLED'";
        }
        $sql .= ' ORDER BY `sort_order` ASC, `id` ASC';
        return ServiceDb::fetchAll($sql);
    }

    /** 一级分类 + children，供小程序顶部分类/左侧二级 */
    public static function categoryTree($onlyEnabled = true)
    {
        $rows = self::listCategories($onlyEnabled);
        $byParent = array();
        foreach ($rows as $r)
        {
            $pid = intval($r['parent_id']);
            if (!isset($byParent[$pid]))
            {
                $byParent[$pid] = array();
            }
            $byParent[$pid][] = $r;
        }
        $tops = isset($byParent[0]) ? $byParent[0] : array();
        $tree = array();
        foreach ($tops as $top)
        {
            $id = intval($top['id']);
            $children = isset($byParent[$id]) ? $byParent[$id] : array();
            $tree[] = array(
                'id'          => $id,
                'name'        => $top['name'],
                'icon'        => $top['icon'],
                'description' => $top['description'],
                'sort_order'  => intval($top['sort_order']),
                'children'    => $children,
            );
        }
        return $tree;
    }

    /** 某分类自身及直接子分类 id 列表 */
    public static function categoryIdScope($categoryId)
    {
        $categoryId = intval($categoryId);
        if ($categoryId <= 0)
        {
            return array();
        }
        $ids = array($categoryId);
        $rows = ServiceDb::fetchAll(
            'SELECT `id` FROM `svc_category` WHERE `parent_id`=' . $categoryId
            . " AND `deleted_at` IS NULL AND `status`='ENABLED'"
        );
        foreach ($rows as $r)
        {
            $ids[] = intval($r['id']);
        }
        return $ids;
    }

    public static function saveCategory($data, $id = 0)
    {
        $now = ServiceDb::now();
        $row = array(
            'parent_id'   => isset($data['parent_id']) ? intval($data['parent_id']) : 0,
            'name'        => trim(isset($data['name']) ? $data['name'] : ''),
            'icon'        => isset($data['icon']) ? strval($data['icon']) : null,
            'description' => isset($data['description']) ? strval($data['description']) : null,
            'sort_order'  => isset($data['sort_order']) ? intval($data['sort_order']) : 0,
            'status'      => isset($data['status']) ? strval($data['status']) : 'ENABLED',
            'updated_at'  => $now,
        );
        if ($row['name'] === '')
        {
            throw new ServiceException('分类名称不能为空', 'INVALID_ARGUMENT');
        }
        if ($id > 0)
        {
            ServiceDb::update('svc_category', $row, '`id`=' . intval($id) . ' AND `deleted_at` IS NULL');
            return self::getCategory($id);
        }
        $row['created_at'] = $now;
        $newId = ServiceDb::insert('svc_category', $row);
        return self::getCategory($newId);
    }

    public static function getCategory($id)
    {
        return ServiceDb::fetchOne('SELECT * FROM `svc_category` WHERE `id`=' . intval($id) . ' AND `deleted_at` IS NULL LIMIT 1');
    }

    public static function listItems($filters = array())
    {
        $where = array('`deleted_at` IS NULL');
        if (!empty($filters['on_sale_only']))
        {
            $where[] = "`status`='" . ServiceConstants::ITEM_ON_SALE . "'";
        }
        if (!empty($filters['status']))
        {
            $where[] = "`status`='" . ServiceDb::escape($filters['status']) . "'";
        }
        if (!empty($filters['category_ids']) && is_array($filters['category_ids']))
        {
            $ids = array();
            foreach ($filters['category_ids'] as $cid)
            {
                $cid = intval($cid);
                if ($cid > 0)
                {
                    $ids[] = $cid;
                }
            }
            if ($ids)
            {
                $where[] = '`category_id` IN (' . implode(',', $ids) . ')';
            }
        }
        elseif (!empty($filters['category_id']))
        {
            if (!empty($filters['include_children']))
            {
                $scope = self::categoryIdScope(intval($filters['category_id']));
                if ($scope)
                {
                    $where[] = '`category_id` IN (' . implode(',', $scope) . ')';
                }
                else
                {
                    $where[] = '`category_id`=' . intval($filters['category_id']);
                }
            }
            else
            {
                $where[] = '`category_id`=' . intval($filters['category_id']);
            }
        }
        if (!empty($filters['keyword']))
        {
            $kw = ServiceDb::escape(trim(strval($filters['keyword'])));
            if ($kw !== '')
            {
                $where[] = "(`service_name` LIKE '%{$kw}%' OR `description` LIKE '%{$kw}%' OR `service_code` LIKE '%{$kw}%')";
            }
        }
        $sql = 'SELECT * FROM `svc_item` WHERE ' . implode(' AND ', $where)
            . ' ORDER BY `sort_order` ASC, `id` DESC';
        if (!empty($filters['limit']))
        {
            $sql .= ' LIMIT ' . intval($filters['limit']);
        }
        return ServiceDb::fetchAll($sql);
    }

    public static function getItem($id, $onSaleOnly = false)
    {
        $sql = 'SELECT * FROM `svc_item` WHERE `id`=' . intval($id) . ' AND `deleted_at` IS NULL';
        if ($onSaleOnly)
        {
            $sql .= " AND `status`='" . ServiceConstants::ITEM_ON_SALE . "'";
        }
        $sql .= ' LIMIT 1';
        return ServiceDb::fetchOne($sql);
    }

    public static function saveItem($data, $id = 0)
    {
        $now = ServiceDb::now();
        $name = trim(isset($data['service_name']) ? $data['service_name'] : '');
        $categoryId = isset($data['category_id']) ? intval($data['category_id']) : 0;
        if ($name === '' || $categoryId <= 0)
        {
            throw new ServiceException('服务名称与分类必填', 'INVALID_ARGUMENT');
        }
        if (!self::getCategory($categoryId))
        {
            throw new ServiceException('分类不存在', 'CATEGORY_NOT_FOUND');
        }

        $code = trim(isset($data['service_code']) ? $data['service_code'] : '');
        if ($code === '')
        {
            $code = 'SVC' . date('ymdHis') . mt_rand(100, 999);
        }

        $basePrice = isset($data['base_price']) ? intval($data['base_price']) : 0;
        if ($basePrice < 0)
        {
            throw new ServiceException('价格不能为负', 'INVALID_ARGUMENT');
        }

        $row = array(
            'service_code'            => $code,
            'category_id'             => $categoryId,
            'service_name'            => $name,
            'cover_image'             => isset($data['cover_image']) ? strval($data['cover_image']) : null,
            'images_json'             => isset($data['images_json']) ? strval($data['images_json']) : null,
            'description'             => isset($data['description']) ? strval($data['description']) : null,
            'service_content'         => isset($data['service_content']) ? strval($data['service_content']) : null,
            'service_standard'        => isset($data['service_standard']) ? strval($data['service_standard']) : null,
            'pricing_type'            => isset($data['pricing_type']) ? strval($data['pricing_type']) : ServiceConstants::PRICING_FIXED,
            'base_price'              => $basePrice,
            'service_unit'            => isset($data['service_unit']) ? strval($data['service_unit']) : null,
            'service_duration'        => isset($data['service_duration']) ? intval($data['service_duration']) : 0,
            'service_mode'            => isset($data['service_mode']) ? strval($data['service_mode']) : 'DOOR',
            'booking_enabled'         => isset($data['booking_enabled']) ? intval($data['booking_enabled']) : 1,
            'onsite_quote_enabled'    => isset($data['onsite_quote_enabled']) ? strval($data['onsite_quote_enabled']) : ServiceConstants::QUOTE_MODE_NONE,
            'addon_enabled'           => isset($data['addon_enabled']) ? intval($data['addon_enabled']) : 0,
            'onsite_payment_enabled'  => isset($data['onsite_payment_enabled']) ? intval($data['onsite_payment_enabled']) : 0,
            'dispatch_mode'           => isset($data['dispatch_mode']) ? strval($data['dispatch_mode']) : ServiceConstants::DISPATCH_MANUAL,
            'commission_type'         => isset($data['commission_type']) ? strval($data['commission_type']) : 'PERCENT',
            'commission_value'        => isset($data['commission_value']) ? strval($data['commission_value']) : '0.7000',
            'status'                  => isset($data['status']) ? strval($data['status']) : ServiceConstants::ITEM_DRAFT,
            'sort_order'              => isset($data['sort_order']) ? intval($data['sort_order']) : 0,
            'updated_at'              => $now,
        );

        if ($id > 0)
        {
            $exist = self::getItem($id);
            if (!$exist)
            {
                throw new ServiceException('服务不存在', 'ITEM_NOT_FOUND');
            }
            // 不改已有 code 冲突风险：若传入同 code 不同 id 会撞唯一键
            ServiceDb::update('svc_item', $row, '`id`=' . intval($id));
            $itemId = $id;
        }
        else
        {
            $row['created_at'] = $now;
            $itemId = ServiceDb::insert('svc_item', $row);
            ServiceDb::insert('svc_price_rule', array(
                'service_id'   => $itemId,
                'rule_name'    => 'default',
                'pricing_type' => $row['pricing_type'],
                'unit_price'   => $basePrice,
                'version'      => 1,
                'status'       => 'ACTIVE',
                'created_at'   => $now,
                'updated_at'   => $now,
            ));
            ServiceDb::insert('svc_quote_rule', array(
                'service_id'            => $itemId,
                'adjustment_mode'       => ServiceConstants::QUOTE_MODE_NONE,
                'allow_addon'           => 0,
                'allow_custom_quote'    => 0,
                'require_user_confirm'  => 1,
                'status'                => 'ACTIVE',
                'created_at'            => $now,
                'updated_at'            => $now,
            ));
        }

        return self::getItem($itemId);
    }

    public static function setItemStatus($id, $status)
    {
        $allow = array(
            ServiceConstants::ITEM_DRAFT,
            ServiceConstants::ITEM_ON_SALE,
            ServiceConstants::ITEM_OFF_SALE,
            ServiceConstants::ITEM_DISABLED,
        );
        if (!in_array($status, $allow, true))
        {
            throw new ServiceException('非法状态', 'INVALID_STATUS');
        }
        $item = self::getItem($id);
        if (!$item)
        {
            throw new ServiceException('服务不存在', 'ITEM_NOT_FOUND');
        }
        ServiceDb::update('svc_item', array(
            'status'     => $status,
            'updated_at' => ServiceDb::now(),
        ), '`id`=' . intval($id));
        return self::getItem($id);
    }

    /** 对外展示：分 → 元字符串 */
    public static function formatItemPublic($row)
    {
        if (!$row)
        {
            return null;
        }
        return array(
            'id'               => intval($row['id']),
            'service_code'     => $row['service_code'],
            'category_id'      => intval($row['category_id']),
            'service_name'     => $row['service_name'],
            'cover_image'      => $row['cover_image'],
            'description'      => $row['description'],
            'service_content'  => $row['service_content'],
            'pricing_type'     => $row['pricing_type'],
            'base_price'       => intval($row['base_price']),
            'base_price_yuan'  => number_format(intval($row['base_price']) / 100, 2, '.', ''),
            'service_duration' => intval($row['service_duration']),
            'booking_enabled'  => intval($row['booking_enabled']),
            'status'           => $row['status'],
        );
    }
}
