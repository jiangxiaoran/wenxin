<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 后台通用增删改查（元数据见 HometownAdminSchema）。
 * 所有写操作：字段白名单 + 类型校验 → 区域数据权限 → 事务写入 → hx_admin_log 留痕 → 缓存换代。
 */
class HometownAdminCrudService
{
    // ======================================================================
    // 元数据与选项
    // ======================================================================

    public static function meta($entity, $adminId)
    {
        $def = HometownAdminSchema::get($entity);
        $platform = HometownAuth::isPlatform($adminId);
        $regionOpts = self::regionOptions($adminId);
        $fields = array();
        foreach ($def['fields'] as $f)
        {
            if ($f['type'] === 'region')
            {
                $f['options'] = self::filterRegionOptions($regionOpts, isset($f['levels']) ? $f['levels'] : null);
                if (!$platform)
                {
                    unset($f['empty']); // 非平台不能选「全局默认」
                }
            }
            elseif ($f['type'] === 'column')
            {
                $f['options'] = self::columnOptions();
            }
            elseif ($f['type'] === 'tags')
            {
                $f['options'] = self::tagOptions($f['tag_scope']);
            }
            elseif ($f['type'] === 'items')
            {
                $f['item_types'] = HometownConstants::itemTypes();
            }
            elseif ($f['type'] === 'board')
            {
                $f['type'] = 'select';
                $f['options'] = self::boardOptions($adminId);
            }
            if (!empty($f['options_handler']))
            {
                $f['options'] = call_user_func($f['options_handler'], $adminId);
                unset($f['options_handler']);
            }
            $fields[] = $f;
        }
        $filters = isset($def['filters']) ? $def['filters'] : array();
        foreach ($filters as &$flt)
        {
            if ($flt['type'] === 'column')
            {
                $flt['type'] = 'select';
                $flt['options'] = self::columnOptions();
            }
            elseif ($flt['type'] === 'board')
            {
                $flt['type'] = 'select';
                $flt['options'] = self::boardOptions($adminId);
            }
        }
        unset($flt);
        return array(
            'entity'        => $entity,
            'title'         => $def['title'],
            'scope'         => $def['scope'],
            'delete'        => $def['delete'],
            'tips'          => isset($def['tips']) ? $def['tips'] : array(),
            'columns'       => $def['columns'],
            'filters'       => $filters,
            'fields'        => $fields,
            'dialog'        => isset($def['dialog']) ? $def['dialog'] : array(560, 480),
            'actions'       => isset($def['actions']) ? $def['actions'] : array(),
            'region_filter' => in_array($def['scope'], array('region', 'self', 'board', 'parent'), true) || $entity === 'admin',
            'regions'       => $regionOpts,
            'is_platform'   => $platform,
            'readonly'      => !empty($def['readonly']) || ($def['scope'] === 'platform' && !$platform),
            'no_edit'       => !empty($def['no_edit']),
            'no_add'        => !empty($def['no_add']),
            'edit_label'    => isset($def['edit_label']) ? $def['edit_label'] : '编辑',
            'add_label'     => isset($def['add_label']) ? $def['add_label'] : '新增',
        );
    }

    /** 当前管理员可管理的区域（含镇村层级缩进） */
    public static function regionOptions($adminId)
    {
        $rows = HometownDb::fetchAll(
            'SELECT `id`,`name`,`level`,`parent_id`,`status` FROM `hx_region` WHERE `deleted_at` IS NULL AND '
            . HometownAuth::sqlFilter($adminId, '`id`') . ' ORDER BY `level` ASC, `sort_order` ASC, `id` ASC'
        );
        $towns = array();
        $villages = array();
        foreach ($rows as $r)
        {
            $o = array('id' => intval($r['id']), 'name' => $r['name'], 'level' => intval($r['level']), 'parent_id' => intval($r['parent_id']), 'status' => $r['status']);
            if ($o['level'] === HometownConstants::LEVEL_TOWN)
            {
                $towns[] = $o;
            }
            else
            {
                $villages[] = $o;
            }
        }
        $out = array();
        $placed = array();
        foreach ($towns as $t)
        {
            $t['label'] = $t['name'];
            $out[] = $t;
            foreach ($villages as $v)
            {
                if ($v['parent_id'] === $t['id'])
                {
                    $v['label'] = '　└ ' . $v['name'];
                    $out[] = $v;
                    $placed[$v['id']] = 1;
                }
            }
        }
        foreach ($villages as $v)
        {
            if (!isset($placed[$v['id']]))
            {
                $v['label'] = $v['name'];
                $out[] = $v;
            }
        }
        return $out;
    }

    private static function filterRegionOptions($opts, $levels)
    {
        if (!$levels)
        {
            return $opts;
        }
        $out = array();
        foreach ($opts as $o)
        {
            if (in_array($o['level'], $levels, true))
            {
                $o['label'] = $o['name'];
                $out[] = $o;
            }
        }
        return $out;
    }

    /** 可管理区域内的榜单（键为字符串，保持后台下拉顺序） */
    public static function boardOptions($adminId)
    {
        $out = array();
        foreach (HometownDb::fetchAll(
            'SELECT b.`id`, b.`name`, b.`period_label`, r.`name` AS region_name FROM `hx_board` b LEFT JOIN `hx_region` r ON r.`id`=b.`region_id`'
            . ' WHERE b.`deleted_at` IS NULL AND ' . HometownAuth::sqlFilter($adminId, 'b.`region_id`') . ' ORDER BY b.`region_id` ASC, b.`sort_order` ASC, b.`id` ASC LIMIT 500'
        ) as $b)
        {
            $out[strval($b['id'])] = $b['region_name'] . ' · ' . $b['name'] . ($b['period_label'] !== '' ? '（' . $b['period_label'] . '）' : '');
        }
        return $out;
    }

    public static function columnOptions()
    {
        $out = array();
        foreach (HometownDb::fetchAll("SELECT `id`,`code`,`name`,`template` FROM `hx_column` WHERE `status`='ENABLED' ORDER BY `sort_order` ASC, `id` ASC") as $r)
        {
            $out[strval($r['id'])] = $r['name'] . '（' . $r['code'] . '）';
        }
        return $out;
    }

    public static function tagOptions($scope)
    {
        $out = array();
        foreach (HometownRegionService::tagMap($scope) as $t)
        {
            $out[strval($t['id'])] = $t['name'];
        }
        return $out;
    }

    // ======================================================================
    // 列表 / 详情
    // ======================================================================

    public static function listRows($entity, $adminId, $params, $page, $rows)
    {
        $def = HometownAdminSchema::get($entity);
        if (!empty($def['before_list']))
        {
            call_user_func($def['before_list']);
        }
        $t = HometownDb::ident($def['table']);
        $where = array('1=1');
        if (self::hasSoftDelete($def))
        {
            $where[] = '`deleted_at` IS NULL';
        }
        // 区域数据权限
        if ($def['scope'] === 'self')
        {
            $where[] = HometownAuth::sqlFilter($adminId, '`id`');
        }
        elseif ($def['scope'] === 'region')
        {
            $f = HometownAuth::sqlFilter($adminId, '`region_id`');
            if (!empty($def['allow_global']) && $f !== '1=1')
            {
                $f = '(' . $f . ' OR `region_id`=0)';
            }
            $where[] = $f;
        }
        elseif ($def['scope'] === 'board')
        {
            $where[] = "`biz_type`='BOARD' AND `biz_id` IN (SELECT `id` FROM `hx_board` WHERE " . HometownAuth::sqlFilter($adminId, '`region_id`') . ')';
        }
        elseif ($def['scope'] === 'parent')
        {
            // 子表没有 region_id：按父表所属区域过滤
            $where[] = HometownDb::ident($def['parent']['key']) . ' IN (SELECT `id` FROM ' . HometownDb::ident($def['parent']['table']) . ' WHERE ' . HometownAuth::sqlFilter($adminId, '`region_id`') . ')';
        }
        if ($entity === 'message')
        {
            HometownGuestService::urgeOverdue();
            $where[] = HometownGuestService::adminListFilter($adminId);
        }
        // 区域筛选
        $regionId = isset($params['region_id']) ? intval($params['region_id']) : 0;
        if ($regionId > 0)
        {
            if ($def['scope'] === 'self')
            {
                $where[] = '(`id`=' . $regionId . ' OR `parent_id`=' . $regionId . ')';
            }
            elseif ($def['scope'] === 'board')
            {
                $where[] = '`biz_id` IN (SELECT `id` FROM `hx_board` WHERE `region_id`=' . $regionId . ')';
            }
            elseif ($def['scope'] === 'parent')
            {
                $where[] = HometownDb::ident($def['parent']['key']) . ' IN (SELECT `id` FROM ' . HometownDb::ident($def['parent']['table']) . ' WHERE `region_id`=' . $regionId . ')';
            }
            else
            {
                $where[] = '`region_id`=' . $regionId;
            }
        }
        // 下拉筛选（只接受元数据声明的字段与选项）
        if (!empty($def['filters']))
        {
            foreach ($def['filters'] as $flt)
            {
                $v = isset($params[$flt['name']]) ? trim(strval($params[$flt['name']])) : '';
                if ($v === '')
                {
                    continue;
                }
                $where[] = HometownDb::ident($flt['name']) . '=' . HometownDb::str($v);
            }
        }
        // 关键词
        $kw = isset($params['keyword']) ? trim(strval($params['keyword'])) : '';
        if ($kw !== '' && !empty($def['search']))
        {
            $likes = array();
            foreach ($def['search'] as $col)
            {
                $likes[] = HometownDb::ident($col) . " LIKE '%" . HometownDb::likeEscape($kw) . "%'";
            }
            $where[] = '(' . implode(' OR ', $likes) . ')';
        }
        $w = implode(' AND ', $where);
        $total = HometownDb::count('SELECT COUNT(*) FROM ' . $t . ' WHERE ' . $w);
        $list = HometownDb::fetchAll(
            'SELECT * FROM ' . $t . ' WHERE ' . $w . ' ORDER BY ' . $def['order'] . ' LIMIT ' . (($page - 1) * $rows) . ',' . $rows
        );
        $list = self::enrich($entity, $list);
        $out = array(
            'items'   => $list,
            'page'    => $page,
            'total'   => $total ? intval(ceil($total / $rows)) : 0,
            'records' => $total,
        );
        if (!empty($def['summary_handler']))
        {
            $out['summary'] = call_user_func($def['summary_handler'], $w);
        }
        return $out;
    }

    /** 列表补充显示字段：区域名、上级名、栏目名、子项数、会员账号 */
    private static function enrich($entity, $list)
    {
        if (!$list)
        {
            return $list;
        }
        $regionIds = array();
        $columnIds = array();
        $ids = array();
        $userIds = array();
        foreach ($list as $r)
        {
            $ids[] = $r['id'];
            if (isset($r['region_id']))
            {
                $regionIds[] = $r['region_id'];
            }
            if (isset($r['parent_id']))
            {
                $regionIds[] = $r['parent_id'];
            }
            if (isset($r['column_id']))
            {
                $columnIds[] = $r['column_id'];
            }
            if (isset($r['user_id']))
            {
                $userIds[] = $r['user_id'];
            }
        }
        $regionNames = array();
        if ($regionIds)
        {
            foreach (HometownDb::fetchAll('SELECT `id`,`name` FROM `hx_region` WHERE `id` IN (' . HometownDb::ids($regionIds) . ')') as $x)
            {
                $regionNames[intval($x['id'])] = $x['name'];
            }
        }
        $columnNames = array();
        if ($columnIds)
        {
            foreach (HometownDb::fetchAll('SELECT `id`,`name` FROM `hx_column` WHERE `id` IN (' . HometownDb::ids($columnIds) . ')') as $x)
            {
                $columnNames[intval($x['id'])] = $x['name'];
            }
        }
        $itemCounts = array();
        if ($entity === 'content')
        {
            foreach (HometownDb::fetchAll('SELECT `content_id`, COUNT(*) AS c FROM `hx_content_item` WHERE `content_id` IN (' . HometownDb::ids($ids) . ') GROUP BY `content_id`') as $x)
            {
                $itemCounts[intval($x['content_id'])] = intval($x['c']);
            }
        }
        $accounts = array();
        if ($entity === 'admin' && $userIds)
        {
            foreach (HometownDb::fetchAll('SELECT `user_id`,`user_account` FROM `account_user_base` WHERE `user_id` IN (' . HometownDb::ids($userIds) . ')') as $x)
            {
                $accounts[intval($x['user_id'])] = $x['user_account'];
            }
        }
        $boardInfo = self::boardEnrichData($entity, $list, $ids);
        if ($entity === 'message' || $entity === 'appointment')
        {
            $list = self::guestEnrich($entity, $list);
        }
        if ($entity === 'topic' || $entity === 'topic_comment')
        {
            $list = self::topicEnrich($entity, $list);
        }
        if ($entity === 'resident')
        {
            $list = self::residentEnrich($list);
        }
        if ($entity === 'civil_log' || $entity === 'civil_account')
        {
            $list = self::civilEnrich($entity, $list);
        }
        if ($entity === 'bulk_apply')
        {
            $list = HometownBulkService::enrich($list);
        }
        if ($entity === 'invest_project' || $entity === 'lead' || $entity === 'lead_follow')
        {
            $list = self::investEnrich($entity, $list);
        }
        if ($entity === 'goods_channel' || $entity === 'product_region')
        {
            $list = self::goodsEnrich($entity, $list);
        }
        if ($entity === 'region_store' || $entity === 'civil_exchange')
        {
            $list = self::exchangeEnrich($entity, $list);
        }
        if ($entity === 'civil_goods')
        {
            $list = HometownCivilGoodsService::enrich($list);
        }
        if ($entity === 'order_source')
        {
            $list = HometownOrderSourceService::enrich($list);
        }
        if ($entity === 'decor_package')
        {
            $list = HometownDecorService::enrichPackages($list);
        }
        foreach ($list as &$r)
        {
            if ($boardInfo)
            {
                $r = self::boardEnrichRow($entity, $r, $boardInfo);
            }
            if (isset($r['region_id']))
            {
                $rid = intval($r['region_id']);
                $r['region_name'] = $rid === 0 ? '全局默认' : (isset($regionNames[$rid]) ? $regionNames[$rid] : ('#' . $rid));
            }
            if (isset($r['parent_id']))
            {
                $pid = intval($r['parent_id']);
                $r['parent_name'] = $pid === 0 ? '-' : (isset($regionNames[$pid]) ? $regionNames[$pid] : ('#' . $pid));
            }
            if (isset($r['column_id']))
            {
                $cid = intval($r['column_id']);
                $r['column_name'] = isset($columnNames[$cid]) ? $columnNames[$cid] : ('#' . $cid);
            }
            if ($entity === 'content')
            {
                $r['item_count'] = isset($itemCounts[intval($r['id'])]) ? $itemCounts[intval($r['id'])] : 0;
                unset($r['body']); // 列表不下发大字段
            }
            if ($entity === 'admin')
            {
                $uid = intval($r['user_id']);
                $r['user_account'] = isset($accounts[$uid]) ? $accounts[$uid] : '';
            }
            if ($entity === 'log')
            {
                $b = json_decode(strval($r['before_json']), true);
                $a = json_decode(strval($r['after_json']), true);
                $keys = array();
                if (is_array($a))
                {
                    foreach ($a as $k => $v)
                    {
                        if ($k === 'updated_at' || $k === 'created_at')
                        {
                            continue;
                        }
                        if (!is_array($b) || !array_key_exists($k, $b) || strval(is_array($b[$k]) ? json_encode($b[$k]) : $b[$k]) !== strval(is_array($v) ? json_encode($v) : $v))
                        {
                            $keys[] = $k;
                        }
                    }
                }
                $r['diff'] = $keys ? implode(', ', array_slice($keys, 0, 12)) : ($a === null && is_array($b) ? '（删除）' : '-');
                unset($r['before_json'], $r['after_json']);
            }
        }
        unset($r);
        return $list;
    }

    public static function getRow($entity, $adminId, $id)
    {
        $def = HometownAdminSchema::get($entity);
        $row = self::loadRow($def, $id);
        self::assertRowAccess($def, $adminId, $row, false);
        if ($entity === 'content')
        {
            $row['items'] = HometownDb::fetchAll(
                'SELECT `item_type`,`era_label`,`year_value`,`title`,`text`,`image`,`ref_content_id`,`sort_order` FROM `hx_content_item`'
                . ' WHERE `content_id`=' . intval($id) . ' ORDER BY `sort_order` ASC, `id` ASC'
            );
            $row['can_audit'] = HometownAuth::canAudit($adminId, $row['region_id']);
        }
        if ($entity === 'admin')
        {
            $row['user_key'] = strval($row['user_id']);
        }
        return $row;
    }

    private static function hasSoftDelete($def)
    {
        return $def['delete'] === 'soft';
    }

    private static function loadRow($def, $id)
    {
        $id = intval($id);
        $sql = 'SELECT * FROM ' . HometownDb::ident($def['table']) . ' WHERE `id`=' . $id;
        if (self::hasSoftDelete($def))
        {
            $sql .= ' AND `deleted_at` IS NULL';
        }
        $row = $id > 0 ? HometownDb::fetchOne($sql) : null;
        if (!$row)
        {
            throw new HometownException('记录不存在或已删除', 'NOT_FOUND', 404);
        }
        return $row;
    }

    /** 读/写权限校验 */
    private static function assertRowAccess($def, $adminId, $row, $write)
    {
        if ($def['scope'] === 'platform')
        {
            if ($write)
            {
                HometownAuth::assertPlatform($adminId);
            }
            return;
        }
        if ($def['scope'] === 'self')
        {
            HometownAuth::assertRegion($adminId, $row['id']);
            return;
        }
        if ($def['scope'] === 'board')
        {
            HometownAuth::assertRegion($adminId, intval(HometownDb::fetchValue('SELECT `region_id` FROM `hx_board` WHERE `id`=' . intval($row['biz_id']), 0)));
            return;
        }
        if ($def['scope'] === 'parent')
        {
            $pk = $def['parent']['key'];
            HometownAuth::assertRegion($adminId, intval(HometownDb::fetchValue(
                'SELECT `region_id` FROM ' . HometownDb::ident($def['parent']['table']) . ' WHERE `id`=' . intval($row[$pk]), 0
            )));
            return;
        }
        $rid = intval($row['region_id']);
        if ($rid === 0)
        {
            // 全局默认数据：都可看，只有平台可改
            if ($write)
            {
                HometownAuth::assertPlatform($adminId);
            }
            return;
        }
        HometownAuth::assertRegion($adminId, $rid);
    }

    // ======================================================================
    // 保存
    // ======================================================================

    public static function save($entity, $adminId, $input)
    {
        $def = HometownAdminSchema::get($entity);
        if (!empty($def['readonly']))
        {
            throw new HometownException('该数据只读', 'READONLY');
        }
        $id = isset($input['id']) ? intval($input['id']) : 0;
        if ($id > 0 && !empty($def['no_edit']))
        {
            throw new HometownException('该记录不能修改', 'READONLY');
        }
        $old = $id > 0 ? self::loadRow($def, $id) : null;
        if ($old)
        {
            self::assertRowAccess($def, $adminId, $old, true);
        }
        elseif ($def['scope'] === 'platform')
        {
            HometownAuth::assertPlatform($adminId);
        }

        list($data, $virtual) = self::collect($def, $input, $old === null);
        $now = HometownDb::now();

        // 新区域ID也要在可管理范围（防止把数据挪到别的区域）
        if ($def['scope'] === 'region' && array_key_exists('region_id', $data))
        {
            if (intval($data['region_id']) === 0)
            {
                if (empty($def['allow_global']))
                {
                    throw new HometownException('请选择区域', 'REGION_REQUIRED');
                }
                HometownAuth::assertPlatform($adminId);
            }
            else
            {
                HometownAuth::assertRegion($adminId, $data['region_id']);
                if (!HometownRegionService::getById($data['region_id'], false))
                {
                    throw new HometownException('区域不存在', 'REGION_NOT_FOUND');
                }
            }
        }

        // 只做「新增即执行」的对象（如文明积分发放）：交给业务服务处理，不直接写表
        if ($old === null && !empty($def['create_handler']))
        {
            $msg = call_user_func($def['create_handler'], $adminId, array_merge($data, $virtual));
            HometownCache::bump();
            return array('id' => 0, '_msg' => $msg);
        }

        HometownDb::begin();
        try
        {
            $hook = 'before' . ucfirst($entity);
            if (method_exists(__CLASS__, $hook))
            {
                $data = self::$hook($adminId, $data, $old, $virtual);
            }
            $data['updated_at'] = $now;
            if ($old)
            {
                HometownDb::update($def['table'], $data, '`id`=' . $id);
            }
            else
            {
                $data['created_at'] = $now;
                $id = HometownDb::insert($def['table'], $data);
            }
            $hook = 'after' . ucfirst($entity);
            if (method_exists(__CLASS__, $hook))
            {
                self::$hook($adminId, $id, $data, $old, $virtual);
            }
            $new = HometownDb::fetchOne('SELECT * FROM ' . HometownDb::ident($def['table']) . ' WHERE `id`=' . intval($id));
            HometownAdminLogService::write(
                $adminId, $def['module'], $old ? 'UPDATE' : 'CREATE', $id,
                self::regionOf($def, $new), $old, $new
            );
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            if (strpos($e->getMessage(), 'Duplicate') !== false)
            {
                throw new HometownException('数据重复：已存在相同记录', 'DUPLICATE');
            }
            throw $e;
        }
        HometownCache::bump();
        return $new;
    }

    private static function regionOf($def, $row)
    {
        if (!$row)
        {
            return 0;
        }
        if ($def['scope'] === 'self')
        {
            return intval($row['id']);
        }
        return isset($row['region_id']) ? intval($row['region_id']) : 0;
    }

    private static function strlenU($s)
    {
        return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
    }

    /**
     * 按字段元数据从请求中取值并校验。
     * @return array(array 表字段数据, array 虚拟字段)
     */
    private static function collect($def, $input, $isCreate)
    {
        $data = array();
        $virtual = array();
        foreach ($def['fields'] as $f)
        {
            $name = $f['name'];
            if (!empty($f['create_only']) && !$isCreate)
            {
                continue;
            }
            $has = array_key_exists($name, $input);
            if (!$isCreate && !$has)
            {
                continue; // 编辑时只改提交了的字段（局部更新，不把未提交字段清空）
            }
            $raw = $has ? $input[$name] : (isset($f['default']) ? $f['default'] : null);
            $label = $f['label'];
            $val = null;

            switch ($f['type'])
            {
                case 'number':
                    $val = ($raw === null || $raw === '') ? 0 : intval($raw);
                    break;

                case 'decimal':
                    if ($raw === null || trim(strval($raw)) === '')
                    {
                        $val = !empty($f['nullable']) ? null : 0;
                    }
                    elseif (!is_numeric($raw))
                    {
                        throw new HometownException($label . '必须是数字', 'INVALID_FIELD');
                    }
                    else
                    {
                        $val = strval(floatval($raw));
                    }
                    break;

                case 'switch':
                    $val = (intval($raw) === 1) ? 1 : 0;
                    break;

                case 'select':
                    $val = ($raw === null) ? '' : strval($raw);
                    // options_handler 的选项与当前管理员有关，由业务钩子校验
                    if ($val !== '' && isset($f['options']) && !array_key_exists($val, $f['options']))
                    {
                        throw new HometownException($label . '取值无效', 'INVALID_FIELD');
                    }
                    break;

                case 'region':
                case 'column':
                    $val = intval($raw);
                    if ($f['type'] === 'column' && $val > 0 && !HometownDb::fetchOne('SELECT `id` FROM `hx_column` WHERE `id`=' . $val))
                    {
                        throw new HometownException('栏目不存在', 'INVALID_FIELD');
                    }
                    if (!empty($f['required']) && $val <= 0)
                    {
                        throw new HometownException('请选择' . $label, 'FIELD_REQUIRED');
                    }
                    break;

                case 'image':
                    $val = trim(strval($raw));
                    if (!HometownHtml::safeUrl($val) || strlen($val) > 500)
                    {
                        throw new HometownException($label . '地址无效', 'INVALID_FIELD');
                    }
                    break;

                case 'rich':
                    $val = HometownHtml::sanitize($raw);
                    break;

                case 'files':
                    $val = self::cleanFiles($raw, $label);
                    break;

                case 'json':
                    $s = trim(strval($raw));
                    if ($s === '')
                    {
                        $val = null;
                    }
                    else
                    {
                        $decoded = json_decode($s, true);
                        if (!is_array($decoded))
                        {
                            throw new HometownException($label . '不是有效的 JSON', 'INVALID_JSON');
                        }
                        $val = json_encode($decoded, JSON_UNESCAPED_UNICODE);
                    }
                    break;

                case 'tags':
                    $list = is_array($raw) ? $raw : (($raw === null || $raw === '') ? array() : explode(',', strval($raw)));
                    $valid = $f['tag_scope'] ? HometownRegionService::tagMap($f['tag_scope']) : array();
                    $ids = array();
                    foreach ($list as $v)
                    {
                        $n = intval($v);
                        if ($n > 0 && isset($valid[$n]))
                        {
                            $ids[] = $n;
                        }
                    }
                    $val = json_encode(array_values(array_unique($ids)));
                    break;

                case 'datetime':
                    $s = trim(strval($raw));
                    if ($s === '')
                    {
                        $val = null;
                    }
                    else
                    {
                        $ts = strtotime($s);
                        if ($ts === false)
                        {
                            throw new HometownException($label . '格式不正确', 'INVALID_FIELD');
                        }
                        $val = date('Y-m-d H:i:s', $ts);
                    }
                    break;

                case 'color':
                    $val = trim(strval($raw));
                    if ($val !== '' && !preg_match('/^#[0-9A-Fa-f]{6}([0-9A-Fa-f]{2})?$/', $val))
                    {
                        throw new HometownException($label . '须为 #RRGGBB 色值', 'INVALID_FIELD');
                    }
                    break;

                case 'items':
                    $val = self::parseItems($raw);
                    break;

                case 'textarea':
                case 'text':
                default:
                    $val = HometownHtml::plain($raw === null ? '' : $raw);
                    if (!empty($f['max']) && self::strlenU($val) > intval($f['max']))
                    {
                        throw new HometownException($label . '不能超过 ' . intval($f['max']) . ' 个字', 'FIELD_TOO_LONG');
                    }
                    if ($val !== '' && !empty($f['pattern']) && !preg_match('/' . $f['pattern'] . '/', $val))
                    {
                        throw new HometownException(isset($f['pattern_msg']) ? $f['pattern_msg'] : ($label . '格式不正确'), 'INVALID_FIELD');
                    }
                    break;
            }

            if (!empty($f['required']) && ($val === null || $val === ''))
            {
                throw new HometownException('请填写' . $label, 'FIELD_REQUIRED');
            }
            if (!empty($f['virtual']))
            {
                // 虚拟字段只在请求中出现时才生效（避免未提交子项时被清空）
                if ($has)
                {
                    $virtual[$name] = $val;
                }
            }
            elseif ($has || $isCreate)
            {
                $data[$name] = $val;
            }
        }
        return array($data, $virtual);
    }

    private static function parseItems($raw)
    {
        $list = is_array($raw) ? $raw : json_decode(strval($raw), true);
        if (!is_array($list))
        {
            return array();
        }
        $types = HometownConstants::itemTypes();
        $out = array();
        $i = 0;
        foreach ($list as $it)
        {
            if (!is_array($it))
            {
                continue;
            }
            $type = isset($it['item_type']) ? strval($it['item_type']) : '';
            if (!isset($types[$type]))
            {
                continue;
            }
            $title = HometownHtml::plain(isset($it['title']) ? $it['title'] : '', 100);
            $text = HometownHtml::plain(isset($it['text']) ? $it['text'] : '', 1000);
            $image = trim(isset($it['image']) ? strval($it['image']) : '');
            if ($title === '' && $text === '' && $image === '')
            {
                continue;
            }
            if (!HometownHtml::safeUrl($image))
            {
                $image = '';
            }
            $i++;
            $out[] = array(
                'item_type'      => $type,
                'era_label'      => HometownHtml::plain(isset($it['era_label']) ? $it['era_label'] : '', 30),
                'year_value'     => max(-32768, min(32767, intval(isset($it['year_value']) ? $it['year_value'] : 0))),
                'title'          => $title,
                'text'           => $text,
                'image'          => substr($image, 0, 500),
                'ref_content_id' => max(0, intval(isset($it['ref_content_id']) ? $it['ref_content_id'] : 0)),
                'sort_order'     => $i * 10,
            );
            if ($i >= 200)
            {
                break;
            }
        }
        return $out;
    }

    // ======================================================================
    // 实体钩子
    // ======================================================================

    private static function beforeRegion($adminId, $data, $old, $virtual)
    {
        $m = $old ? array_merge($old, $data) : $data; // 部分字段更新时用旧值补齐校验
        $level = $old ? intval($old['level']) : intval($data['level']);
        if ($level !== HometownConstants::LEVEL_TOWN && $level !== HometownConstants::LEVEL_VILLAGE)
        {
            throw new HometownException('层级只能是镇街或村', 'INVALID_FIELD');
        }
        $districtId = intval($m['district_id']);
        $district = HometownDb::fetchOne('SELECT `district_id`,`district_level` FROM `shop_base_district` WHERE `district_id`=' . $districtId);
        if (!$district || intval($district['district_level']) !== HometownConstants::LEVEL_COUNTY)
        {
            throw new HometownException('所属县级区划ID无效（须为县/区/县级市）', 'INVALID_DISTRICT');
        }
        $code = strval($m['region_code']);
        if (substr($code, 0, 6) !== str_pad(strval($districtId), 6, '0', STR_PAD_LEFT))
        {
            throw new HometownException('区划代码前 6 位须与所属县级区划一致', 'INVALID_CODE');
        }
        if ($level === HometownConstants::LEVEL_TOWN)
        {
            $data['parent_id'] = 0;
            if (substr($code, 9, 3) !== '000')
            {
                throw new HometownException('镇街区划代码后 3 位须为 000', 'INVALID_CODE');
            }
            if (!$old)
            {
                HometownAuth::assertPlatform($adminId); // 新开镇街只能平台操作
            }
        }
        else
        {
            $parent = HometownRegionService::getById(isset($m['parent_id']) ? $m['parent_id'] : 0, false);
            if (!$parent || intval($parent['level']) !== HometownConstants::LEVEL_TOWN)
            {
                throw new HometownException('村必须选择上级镇街', 'PARENT_REQUIRED');
            }
            if (intval($parent['district_id']) !== $districtId)
            {
                throw new HometownException('村与上级镇街须属于同一县级区划', 'INVALID_DISTRICT');
            }
            if (substr($code, 0, 9) !== substr($parent['region_code'], 0, 9) || substr($code, 9, 3) === '000')
            {
                throw new HometownException('村区划代码前 9 位须与上级镇街一致，且后 3 位不能为 000', 'INVALID_CODE');
            }
            HometownAuth::assertRegion($adminId, $parent['id']);
            if (!$old && !HometownAuth::canAudit($adminId, $parent['id']) && !HometownAuth::isPlatform($adminId))
            {
                throw new HometownException('只有镇街管理员或平台可新增村', 'FORBIDDEN');
            }
        }
        if (!$old)
        {
            $data['template_code'] = $level === HometownConstants::LEVEL_TOWN ? 'TOWN_DEFAULT' : 'VILLAGE_DEFAULT';
        }
        return $data;
    }

    private static function afterRegion($adminId, $id, $data, $old, $virtual)
    {
        if (!$old)
        {
            self::createDefaultBlocks($id, intval($data['level']), $data['name']);
            HometownAuth::reset();
        }
    }

    /** 新区域按模板生成默认区块（与效果图区块顺序一致） */
    public static function createDefaultBlocks($regionId, $level, $name)
    {
        $now = HometownDb::now();
        if ($level === HometownConstants::LEVEL_VILLAGE)
        {
            $page = 'VILLAGE';
            $blocks = array(
                array('SEARCH', '', '', '{"placeholder":"搜索本村服务"}'),
                array('BANNER', '', '', null),
                array('ORIGIN', '村庄由来', '', null),
                array('TIMELINE', '历史沿革', '', '{"limit":6}'),
                array('PERSON', '历史名人', '', '{"limit":4}'),
                array('SURNAME', '主要姓氏', '', null),
                array('SCENE', '本村风貌', '', '{"limit":4}'),
                array('ENTRY_GRID', '', '', '{"entry_group":"VILLAGE_MENU"}'),
                array('VILLAGE_BOARD', '村级荣誉榜', '', null),
            );
        }
        else
        {
            $page = 'TOWN';
            $blocks = array(
                array('SEARCH', '', '', '{"placeholder":"搜索镇街/村庄"}'),
                array('BANNER', '', '', null),
                array('INTRO', '街道简介', '', null),
                array('SUB_REGIONS', '下辖村庄', '', null),
                array('CULTURE', '文化' . $name, '', '{"history_limit":5,"person_limit":6,"relic_limit":6,"heritage_limit":3}'),
                array('HONOR', '荣誉资质', '', null),
                array('STATS', '基本数据', '', '{"group":"BASIC"}'),
                array('PILLAR', '支柱产业', '', null),
                array('TRACK', '重点发展赛道', '', null),
                array('ENTRY_GRID', '服务入口', '', '{"entry_group":"TOWN_SERVICE"}'),
                array('BOARD_SLIDER', '镇级排行榜', '', null),
            );
        }
        $sort = 0;
        foreach ($blocks as $b)
        {
            $sort += 10;
            HometownDb::insert('hx_page_block', array(
                'region_id'   => intval($regionId),
                'page_code'   => $page,
                'block_type'  => $b[0],
                'title'       => $b[1],
                'subtitle'    => $b[2],
                'config_json' => $b[3],
                'sort_order'  => $sort,
                'visible'     => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ));
        }
    }

    private static function beforeContent($adminId, $data, $old, $virtual)
    {
        $m = $old ? array_merge($old, $data) : $data;
        $col = HometownDb::fetchOne('SELECT * FROM `hx_column` WHERE `id`=' . intval($m['column_id']));
        if (!$col)
        {
            throw new HometownException('栏目不存在', 'INVALID_FIELD');
        }
        if (empty($m['template']))
        {
            $data['template'] = $col['template'];
        }
        $regionId = intval($m['region_id']);
        $want = isset($m['status']) && $m['status'] !== '' ? $m['status'] : HometownConstants::CONTENT_DRAFT;
        if ($want === HometownConstants::CONTENT_PENDING || $want === HometownConstants::CONTENT_REJECTED)
        {
            $want = HometownConstants::CONTENT_PUBLISHED; // 再次提交 = 重新申请发布
        }
        if ($want === HometownConstants::CONTENT_PUBLISHED && intval($col['need_audit']) === 1 && !HometownAuth::canAudit($adminId, $regionId))
        {
            $want = HometownConstants::CONTENT_PENDING; // 村管理员发布需审核栏目 → 待审核
        }
        $data['status'] = $want;
        if ($want === HometownConstants::CONTENT_PUBLISHED)
        {
            if (empty($data['publish_at']))
            {
                $data['publish_at'] = ($old && $old['publish_at']) ? $old['publish_at'] : HometownDb::now();
            }
            if (HometownAuth::canAudit($adminId, $regionId))
            {
                $data['auditor_id'] = intval($adminId);
                $data['audited_at'] = HometownDb::now();
            }
        }
        if (!$old)
        {
            $data['author_id'] = intval($adminId);
        }
        // 公示类内容：修改已发布版本必须填写原因并保留快照
        if ($old && intval($col['keep_revision']) === 1 && $old['status'] === HometownConstants::CONTENT_PUBLISHED)
        {
            $reason = isset($virtual['revision_reason']) ? trim(strval($virtual['revision_reason'])) : '';
            if ($reason === '')
            {
                throw new HometownException('公示类内容修改须填写修改原因', 'REASON_REQUIRED');
            }
            $snapshot = $old;
            $snapshot['items'] = HometownDb::fetchAll('SELECT * FROM `hx_content_item` WHERE `content_id`=' . intval($old['id']) . ' ORDER BY `sort_order` ASC, `id` ASC');
            $ver = intval(HometownDb::fetchValue('SELECT MAX(`version_no`) FROM `hx_content_revision` WHERE `content_id`=' . intval($old['id']), 0)) + 1;
            HometownDb::insert('hx_content_revision', array(
                'content_id'    => intval($old['id']),
                'version_no'    => $ver,
                'snapshot_json' => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
                'reason'        => $reason,
                'admin_id'      => intval($adminId),
                'created_at'    => HometownDb::now(),
            ));
        }
        return $data;
    }

    private static function afterContent($adminId, $id, $data, $old, $virtual)
    {
        if (!array_key_exists('items', $virtual))
        {
            return;
        }
        $now = HometownDb::now();
        HometownDb::query('DELETE FROM `hx_content_item` WHERE `content_id`=' . intval($id));
        foreach ($virtual['items'] as $it)
        {
            $it['content_id'] = intval($id);
            $it['created_at'] = $now;
            $it['updated_at'] = $now;
            HometownDb::insert('hx_content_item', $it);
        }
    }

    private static function beforeAdmin($adminId, $data, $old, $virtual)
    {
        HometownAuth::assertPlatform($adminId);
        if (!$old)
        {
            $data['user_id'] = self::resolveUser(isset($virtual['user_key']) ? $virtual['user_key'] : '');
            $data['bound_by'] = intval($adminId);
        }
        $m = $old ? array_merge($old, $data) : $data;
        $region = HometownRegionService::getById($m['region_id'], false);
        if (!$region)
        {
            throw new HometownException('区域不存在', 'REGION_NOT_FOUND');
        }
        $data['role_code'] = $m['role_code'];
        if ($data['role_code'] === HometownConstants::ROLE_TOWN_ADMIN && intval($region['level']) !== HometownConstants::LEVEL_TOWN)
        {
            throw new HometownException('镇街管理员只能绑定到镇街', 'INVALID_ROLE');
        }
        if ($data['role_code'] === HometownConstants::ROLE_VILLAGE_ADMIN && intval($region['level']) !== HometownConstants::LEVEL_VILLAGE)
        {
            throw new HometownException('村管理员只能绑定到村', 'INVALID_ROLE');
        }
        return $data;
    }

    private static function afterAdmin($adminId, $id, $data, $old, $virtual)
    {
        HometownAuth::reset();
    }

    /** 会员ID / 手机号 / 账号 → user_id（通行证账号表 account_user_base 为准；商城会员行可能尚未生成） */
    public static function resolveUser($key)
    {
        $key = trim(strval($key));
        if ($key === '')
        {
            throw new HometownException('请填写会员ID、手机号或账号', 'FIELD_REQUIRED');
        }
        $uid = 0;
        if (preg_match('/^1[3-9]\d{9}$/', $key))
        {
            $uid = intval(HometownDb::fetchValue('SELECT `user_id` FROM `account_user_info` WHERE `user_mobile`=' . HometownDb::str($key) . ' LIMIT 1', 0));
        }
        if ($uid <= 0 && ctype_digit($key))
        {
            $uid = intval(HometownDb::fetchValue('SELECT `user_id` FROM `account_user_base` WHERE `user_id`=' . intval($key), 0));
        }
        if ($uid <= 0)
        {
            $uid = intval(HometownDb::fetchValue('SELECT `user_id` FROM `account_user_base` WHERE `user_account`=' . HometownDb::str($key) . ' LIMIT 1', 0));
        }
        if ($uid <= 0 || !HometownDb::fetchOne('SELECT `user_id` FROM `account_user_base` WHERE `user_id`=' . $uid))
        {
            throw new HometownException('未找到该商城会员，请确认对方已注册', 'USER_NOT_FOUND');
        }
        return $uid;
    }

    // ======================================================================
    // 删除 / 审核
    // ======================================================================

    public static function remove($entity, $adminId, $id)
    {
        $def = HometownAdminSchema::get($entity);
        if ($def['delete'] === 'none')
        {
            throw new HometownException('该数据不允许删除，请改为停用', 'DELETE_FORBIDDEN');
        }
        $row = self::loadRow($def, $id);
        self::assertRowAccess($def, $adminId, $row, true);
        if ($entity === 'board' && in_array(HometownBoardService::effectiveStage($row), array('VOTING', 'COUNTING'), true))
        {
            throw new HometownException('投票进行中或待确认的榜单不能删除', 'BAD_STAGE');
        }
        if ($entity === 'topic' && !HometownTopicService::canDelete($row))
        {
            throw new HometownException('已开始投票的议题不能删除，可「归档」', 'BAD_STAGE');
        }
        if ($entity === 'candidate' && HometownDb::count("SELECT COUNT(*) FROM `hx_vote_log` WHERE `biz_type`='BOARD' AND `target_id`=" . intval($id)) > 0)
        {
            throw new HometownException('该候选人已有投票记录，不能删除；如需取消请「冻结」或「驳回」', 'HAS_VOTES');
        }
        if ($entity === 'region')
        {
            $kids = HometownDb::count('SELECT COUNT(*) FROM `hx_region` WHERE `parent_id`=' . intval($id) . ' AND `deleted_at` IS NULL');
            if ($kids > 0)
            {
                throw new HometownException('请先删除或迁移下辖村庄', 'HAS_CHILDREN');
            }
            if ($row['status'] === HometownConstants::REGION_ONLINE)
            {
                throw new HometownException('已上线区域请先下线再删除', 'REGION_ONLINE');
            }
        }
        HometownDb::begin();
        try
        {
            if ($def['delete'] === 'soft')
            {
                HometownDb::update($def['table'], array('deleted_at' => HometownDb::now(), 'updated_at' => HometownDb::now()), '`id`=' . intval($id));
            }
            else
            {
                HometownDb::query('DELETE FROM ' . HometownDb::ident($def['table']) . ' WHERE `id`=' . intval($id));
            }
            HometownAdminLogService::write($adminId, $def['module'], 'DELETE', $id, self::regionOf($def, $row), $row, null);
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
        HometownCache::bump();
        return true;
    }

    // ---------------------------------------------------------------- 排行榜（逻辑在 HometownBoardService）

    private static function beforeBoard($adminId, $data, $old, $virtual)
    {
        if (isset($data['code']))
        {
            $data['code'] = strtoupper($data['code']);
            if (!preg_match('/^[A-Z][A-Z0-9_]{1,31}$/', $data['code']))
            {
                throw new HometownException('编码只能用大写字母、数字和下划线，且以字母开头', 'BAD_CODE');
            }
        }
        $rid = isset($data['region_id']) ? intval($data['region_id']) : ($old ? intval($old['region_id']) : 0);
        $code = isset($data['code']) ? $data['code'] : ($old ? $old['code'] : '');
        if (HometownDb::count(
            'SELECT COUNT(*) FROM `hx_board` WHERE `region_id`=' . $rid . ' AND `code`=' . HometownDb::str($code)
            . ' AND `deleted_at` IS NULL' . ($old ? ' AND `id`<>' . intval($old['id']) : '')
        ) > 0)
        {
            throw new HometownException('该区域已有相同编码的榜单', 'DUPLICATE_CODE');
        }
        return HometownBoardService::beforeSaveBoard($adminId, $data, $old);
    }

    private static function beforeCandidate($adminId, $data, $old, $virtual)
    {
        return HometownBoardService::beforeSaveCandidate($adminId, $data, $old);
    }

    private static function boardEnrichData($entity, $list, $ids)
    {
        if ($entity === 'board')
        {
            $stat = array();
            foreach (HometownDb::fetchAll(
                "SELECT `board_id`, COUNT(*) AS c, SUM(IF(`status`='APPROVED' OR `status`='FROZEN', `vote_count`, 0)) AS v FROM `hx_candidate` WHERE `board_id` IN (" . HometownDb::ids($ids) . ') GROUP BY `board_id`'
            ) as $x)
            {
                $stat[intval($x['board_id'])] = $x;
            }
            return array('stat' => $stat);
        }
        if ($entity === 'candidate' || $entity === 'vote')
        {
            $bids = array();
            $cids = array();
            foreach ($list as $r)
            {
                $bids[] = $entity === 'vote' ? $r['biz_id'] : $r['board_id'];
                if ($entity === 'vote')
                {
                    $cids[] = $r['target_id'];
                }
            }
            $boards = array();
            foreach (HometownDb::fetchAll('SELECT `id`,`name`,`period_label` FROM `hx_board` WHERE `id` IN (' . HometownDb::ids($bids) . ')') as $x)
            {
                $boards[intval($x['id'])] = $x['name'] . ($x['period_label'] !== '' ? '（' . $x['period_label'] . '）' : '');
            }
            $cands = array();
            if ($cids)
            {
                foreach (HometownDb::fetchAll('SELECT `id`,`name` FROM `hx_candidate` WHERE `id` IN (' . HometownDb::ids($cids) . ')') as $x)
                {
                    $cands[intval($x['id'])] = $x['name'];
                }
            }
            return array('boards' => $boards, 'cands' => $cands);
        }
        return null;
    }

    private static function boardEnrichRow($entity, $r, $info)
    {
        if ($entity === 'board')
        {
            $st = isset($info['stat'][intval($r['id'])]) ? $info['stat'][intval($r['id'])] : null;
            $r['candidate_count'] = $st ? intval($st['c']) : 0;
            $r['vote_total'] = $r['board_type'] === 'VOTE' ? ($st ? intval($st['v']) : 0) : '-';
            $r['stage_show'] = HometownBoardService::effectiveStage($r);
            unset($r['rule_content']);
        }
        elseif ($entity === 'candidate')
        {
            $bid = intval($r['board_id']);
            $r['board_name'] = isset($info['boards'][$bid]) ? $info['boards'][$bid] : ('#' . $bid);
            unset($r['intro']);
        }
        elseif ($entity === 'vote')
        {
            $bid = intval($r['biz_id']);
            $cid = intval($r['target_id']);
            $r['board_name'] = isset($info['boards'][$bid]) ? $info['boards'][$bid] : ('#' . $bid);
            $r['candidate_name'] = isset($info['cands'][$cid]) ? $info['cands'][$cid] : ('#' . $cid);
            $r['is_void'] = strval(intval($r['is_void']));
        }
        return $r;
    }

    /** 附件：[{name,url,size,ext}]，只允许文档和图片，最多 10 个 */
    private static function cleanFiles($raw, $label)
    {
        $list = is_array($raw) ? $raw : json_decode(trim(strval($raw)), true);
        if ($raw === null || trim(is_array($raw) ? 'x' : strval($raw)) === '' || $list === array())
        {
            return null;
        }
        if (!is_array($list))
        {
            throw new HometownException($label . '格式错误', 'INVALID_FIELD');
        }
        $allow = array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif');
        $out = array();
        foreach ($list as $a)
        {
            $url = trim(strval(is_array($a) && isset($a['url']) ? $a['url'] : ''));
            if ($url === '')
            {
                continue;
            }
            if (!preg_match('#^https?://[^\s"\'<>]+$#i', $url) || strlen($url) > 500)
            {
                throw new HometownException($label . '地址无效', 'INVALID_FIELD');
            }
            $path = parse_url($url, PHP_URL_PATH);
            $ext = strtolower(pathinfo(strval($path), PATHINFO_EXTENSION));
            if (!in_array($ext, $allow, true))
            {
                throw new HometownException($label . '只支持 PDF、Word、Excel、PPT 和图片', 'INVALID_FIELD');
            }
            if (!in_array($ext, array('jpg', 'jpeg', 'png', 'gif'), true))
            {
                // 商城上传返回的地址走 image.php（只处理图片，文档会返回空内容），文档改为直链
                $url = str_replace('/image.php/', '/', $url);
            }
            $name = HometownHtml::plain(isset($a['name']) ? $a['name'] : '', 100);
            $out[] = array(
                'name' => $name !== '' ? $name : ('附件' . (count($out) + 1) . '.' . $ext),
                'url'  => $url,
                'size' => max(0, intval(isset($a['size']) ? $a['size'] : 0)),
                'ext'  => $ext,
            );
            if (count($out) > 10)
            {
                throw new HometownException($label . '最多 10 个', 'INVALID_FIELD');
            }
        }
        return $out ? json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
    }

    // ---------------------------------------------------------------- 文明积分（逻辑在 HometownCivilService）

    public static function civilGrant($adminId, $in)
    {
        return HometownCivilService::grant(
            $adminId,
            isset($in['region_id']) ? $in['region_id'] : 0,
            isset($in['targets']) ? $in['targets'] : '',
            isset($in['points']) ? $in['points'] : 0,
            isset($in['title']) ? $in['title'] : '',
            isset($in['remark']) ? $in['remark'] : ''
        );
    }

    /** 兑换记录列表上方的合计（按当前筛选条件，只算成功的） */
    public static function civilExchangeSummary($where)
    {
        $rows = HometownDb::fetchAll(
            'SELECT e.`store_id`, s.`store_name`, COUNT(*) AS n, SUM(e.`civil_points`) AS civil, SUM(e.`mall_points`) AS mall, SUM(e.`cost_fen`) AS cost'
            . ' FROM `hx_civil_exchange` e LEFT JOIN `shop_store_base` s ON s.`store_id`=e.`store_id`'
            . ' WHERE ' . preg_replace('/`([a-z_]+)`/', 'e.`$1`', $where) . " AND e.`status`='SUCCESS' GROUP BY e.`store_id` ORDER BY cost DESC"
        );
        if (!$rows)
        {
            return '当前条件下没有成功的兑换。';
        }
        $parts = array();
        foreach ($rows as $r)
        {
            $parts[] = ($r['store_name'] ? $r['store_name'] : ('店铺#' . $r['store_id'])) . '：' . intval($r['n']) . ' 笔，文明积分 ' . intval($r['civil'])
                . '，商城积分 ' . intval($r['mall']) . '，成本 ' . number_format(intval($r['cost']) / 100, 2) . ' 元';
        }
        return '成功兑换合计（应由店铺承担的成本）— ' . implode('；', $parts);
    }

    private static function exchangeEnrich($entity, $list)
    {
        $storeIds = array();
        $userIds = array();
        foreach ($list as $r)
        {
            $storeIds[] = intval($r['store_id']);
            if (isset($r['user_id']))
            {
                $userIds[] = intval($r['user_id']);
            }
        }
        $stores = array();
        foreach (HometownDb::fetchAll('SELECT `store_id`,`store_name` FROM `shop_store_base` WHERE `store_id` IN (' . HometownDb::ids($storeIds) . ')') as $s)
        {
            $stores[intval($s['store_id'])] = $s['store_name'];
        }
        $acc = array();
        if ($userIds)
        {
            foreach (HometownDb::fetchAll('SELECT `user_id`,`user_account` FROM `account_user_base` WHERE `user_id` IN (' . HometownDb::ids($userIds) . ')') as $x)
            {
                $acc[intval($x['user_id'])] = $x['user_account'];
            }
        }
        $fen = function ($v) {
            return number_format(intval($v) / 100, 2) . ' 元';
        };
        foreach ($list as &$r)
        {
            $sid = intval($r['store_id']);
            $r['store_text'] = isset($stores[$sid]) ? ($stores[$sid] . ' #' . $sid) : ('#' . $sid . '（店铺不存在）');
            if ($entity === 'region_store')
            {
                $ratio = floatval($r['civil_to_mall_points_ratio']);
                $r['ratio_text'] = $ratio > 0 ? ('1 文明积分 = ' . rtrim(rtrim(number_format($ratio, 4, '.', ''), '0'), '.') . ' 商城积分') : '未开放';
                $r['cost_text'] = $fen($r['civil_points_to_fen']);
                $r['cap_text'] = intval($r['civil_exchange_monthly_cap']) > 0 ? $fen($r['civil_exchange_monthly_cap']) : '不限';
                $r['month_text'] = $fen(HometownDb::fetchValue(
                    'SELECT COALESCE(SUM(`cost_fen`),0) FROM `hx_civil_exchange` WHERE `region_id`=' . intval($r['region_id']) . ' AND `store_id`=' . $sid
                    . ' AND `settle_month`=' . HometownDb::str(date('Y-m')) . " AND `status` IN ('PENDING','SUCCESS')", 0
                ));
                $r['civil_to_mall_points_ratio'] = rtrim(rtrim(strval($r['civil_to_mall_points_ratio']), '0'), '.');
                $r['share_ratio'] = rtrim(rtrim(strval($r['share_ratio']), '0'), '.');
                unset($r['payee_account_json']);
            }
            else
            {
                $uid = intval($r['user_id']);
                $r['user_text'] = (isset($acc[$uid]) ? $acc[$uid] : '#' . $uid) . ' ' . HometownMember::maskMobile(HometownMember::mobile($uid));
                $r['got_text'] = $r['exchange_type'] === 'MALL_POINTS' ? (intval($r['mall_points']) . ' 商城积分') : ($r['order_id'] !== '' ? '订单 ' . $r['order_id'] : '未下单');
                $r['cost_text'] = $fen($r['cost_fen']);
            }
        }
        unset($r);
        return $list;
    }

    private static function investEnrich($entity, $list)
    {
        if ($entity === 'lead')
        {
            return HometownInvestService::enrichLeads($list);
        }
        if ($entity === 'invest_project')
        {
            $tags = HometownRegionService::tagMap('INDUSTRY');
            $ids = array();
            foreach ($list as $r)
            {
                $ids[] = intval($r['id']);
            }
            $cnt = array();
            foreach (HometownDb::fetchAll("SELECT `ref_id`, COUNT(*) AS n FROM `hx_lead` WHERE `lead_type`='PROJECT_MSG' AND `ref_id` IN (" . HometownDb::ids($ids) . ') GROUP BY `ref_id`') as $x)
            {
                $cnt[intval($x['ref_id'])] = intval($x['n']);
            }
            foreach ($list as &$r)
            {
                $tid = intval($r['industry_tag_id']);
                $r['industry_text'] = isset($tags[$tid]) ? $tags[$tid]['name'] : '';
                $r['lead_count'] = isset($cnt[intval($r['id'])]) ? $cnt[intval($r['id'])] : 0;
                foreach (array('area_mu', 'building_sqm', 'invest_amount_wan') as $k)
                {
                    $r[$k] = floatval($r[$k]) > 0 ? rtrim(rtrim(strval($r[$k]), '0'), '.') : '';
                }
            }
            unset($r);
            return $list;
        }
        // lead_follow
        $leadIds = array();
        $adminIds = array();
        foreach ($list as $r)
        {
            $leadIds[] = intval($r['lead_id']);
            $adminIds[] = intval($r['admin_id']);
        }
        $leads = array();
        foreach (HometownDb::fetchAll('SELECT `id`,`company`,`contact_name` FROM `hx_lead` WHERE `id` IN (' . HometownDb::ids($leadIds) . ')') as $l)
        {
            $leads[intval($l['id'])] = $l['company'] !== '' ? $l['company'] . ' ' . $l['contact_name'] : $l['contact_name'];
        }
        $names = array();
        foreach (HometownDb::fetchAll('SELECT `user_id`,`user_account` FROM `account_user_base` WHERE `user_id` IN (' . HometownDb::ids($adminIds) . ')') as $a)
        {
            $names[intval($a['user_id'])] = $a['user_account'];
        }
        $st = HometownInvestService::leadStatuses();
        foreach ($list as &$r)
        {
            $r['lead_text'] = isset($leads[intval($r['lead_id'])]) ? $leads[intval($r['lead_id'])] : '';
            $r['admin_text'] = isset($names[intval($r['admin_id'])]) ? $names[intval($r['admin_id'])] : ('#' . intval($r['admin_id']));
            $from = isset($st[$r['from_status']]) ? $st[$r['from_status']] : $r['from_status'];
            $to = isset($st[$r['to_status']]) ? $st[$r['to_status']] : $r['to_status'];
            $r['status_text'] = $from === $to ? $to : ($from . ' → ' . $to);
        }
        unset($r);
        return $list;
    }

    private static function beforeInvest_project($adminId, $data, $old, $virtual)
    {
        return HometownInvestService::beforeSaveProject($adminId, $data, $old, $virtual);
    }

    private static function beforeCivil_goods($adminId, $data, $old, $virtual)
    {
        HometownCivilGoodsService::beforeSave($adminId, $data, $old);
        return $data;
    }

    private static function beforeBulk_apply($adminId, $data, $old, $virtual)
    {
        return HometownBulkService::beforeSaveApply($adminId, $data, $old, $virtual);
    }

    private static function beforeLead($adminId, $data, $old, $virtual)
    {
        return HometownInvestService::beforeSaveLead($adminId, $data, $old, $virtual);
    }

    private static function afterLead($adminId, $id, $data, $old, $virtual)
    {
        HometownInvestService::afterSaveLead($adminId, $id, $data, $old, $virtual);
    }

    private static function goodsEnrich($entity, $list)
    {
        if ($entity === 'goods_channel')
        {
            foreach ($list as &$r)
            {
                $r['bind_text'] = HometownGoodsService::bindText($r['bind_type'], $r['bind_ids']);
                try
                {
                    $res = HometownGoodsService::lists($r['status'] === 'ENABLED' ? $r['id'] : 0, 0, '', 1);
                    $r['goods_count'] = $r['status'] === 'ENABLED' ? intval($res['records']) : '-';
                }
                catch (Exception $e)
                {
                    $r['goods_count'] = 0;
                }
            }
            unset($r);
            return $list;
        }
        $ids = array();
        foreach ($list as $r)
        {
            $ids[] = intval($r['product_id']);
        }
        $brief = HometownGoodsService::productBrief($ids);
        foreach ($list as &$r)
        {
            $p = isset($brief[intval($r['product_id'])]) ? $brief[intval($r['product_id'])] : null;
            $r['product_text'] = $p ? ($p['product_name'] . '（' . $p['store_name'] . '）') : '商品不存在';
            $r['price_text'] = $p ? ('¥' . number_format(floatval($p['product_unit_price']), 2)) : '-';
            $r['sale_text'] = $p ? ($p['on_sale'] ? '在售' : '未上架') : '-';
        }
        unset($r);
        return $list;
    }

    private static function beforeGoods_channel($adminId, $data, $old, $virtual)
    {
        HometownAuth::assertPlatform($adminId);
        $m = $old ? array_merge($old, $data) : $data;
        $data['bind_type'] = $m['bind_type'];
        $data['bind_ids'] = HometownGoodsService::normalizeBind($m['bind_type'], isset($m['bind_ids']) ? $m['bind_ids'] : '');
        $data['region_first'] = intval($m['region_first']) ? 1 : 0;
        return $data;
    }

    private static function beforeProduct_region($adminId, $data, $old, $virtual)
    {
        $m = $old ? array_merge($old, $data) : $data;
        $brief = HometownGoodsService::productBrief(array($m['product_id']));
        if (!isset($brief[intval($m['product_id'])]))
        {
            throw new HometownException('商城商品ID不存在', 'PRODUCT_NOT_FOUND');
        }
        if (!$old)
        {
            $data['uploaded_by'] = 0;
        }
        return $data;
    }

    private static function beforeRegion_store($adminId, $data, $old, $virtual)
    {
        HometownAuth::assertPlatform($adminId);
        $m = $old ? array_merge($old, $data) : $data;
        $region = HometownRegionService::getById($m['region_id'], false);
        if (!$region || intval($region['level']) < 5)
        {
            throw new HometownException('请选择村', 'BAD_REGION');
        }
        if (!HometownDb::fetchValue('SELECT `store_id` FROM `shop_store_base` WHERE `store_id`=' . intval($m['store_id']), 0))
        {
            throw new HometownException('商城店铺ID不存在', 'STORE_NOT_FOUND');
        }
        $ratio = floatval($m['civil_to_mall_points_ratio']);
        if ($ratio < 0 || $ratio > 1000)
        {
            throw new HometownException('兑换比例须在 0~1000 之间', 'BAD_RATIO');
        }
        if (intval($m['civil_points_to_fen']) < 0 || intval($m['civil_points_to_fen']) > 100000)
        {
            throw new HometownException('每分折算成本须在 0~100000 分之间', 'BAD_COST');
        }
        if ($ratio > 0 && intval($m['civil_points_to_fen']) <= 0)
        {
            throw new HometownException('开放兑换时须填写每分折算成本，否则店铺成本无法对账', 'BAD_COST');
        }
        if (intval($m['civil_exchange_monthly_cap']) < 0)
        {
            throw new HometownException('每月成本上限不能为负数', 'BAD_CAP');
        }
        $share = floatval($m['share_ratio']);
        if ($share < 0 || $share > 1)
        {
            throw new HometownException('村方分成比例须在 0~1 之间', 'BAD_SHARE');
        }
        if (!isset($data['operate_mode']) && !$old)
        {
            $data['operate_mode'] = 'PLATFORM';
        }
        return $data;
    }

    private static function civilEnrich($entity, $list)
    {
        $uids = array();
        foreach ($list as $r)
        {
            $uids[] = $r['user_id'];
        }
        $acc = array();
        foreach (HometownDb::fetchAll('SELECT `user_id`,`user_account` FROM `account_user_base` WHERE `user_id` IN (' . HometownDb::ids($uids) . ')') as $x)
        {
            $acc[intval($x['user_id'])] = $x['user_account'];
        }
        $res = array();
        foreach (HometownDb::fetchAll("SELECT `user_id`,`region_id`,`real_name` FROM `hx_resident` WHERE `status`='APPROVED' AND `user_id` IN (" . HometownDb::ids($uids) . ')') as $x)
        {
            $res[$x['user_id'] . '_' . $x['region_id']] = $x['real_name'];
        }
        foreach ($list as &$r)
        {
            $k = $r['user_id'] . '_' . $r['region_id'];
            $r['user_text'] = (isset($acc[intval($r['user_id'])]) ? $acc[intval($r['user_id'])] : ('#' . $r['user_id']))
                . (isset($res[$k]) ? '（' . $res[$k] . '）' : '');
            if ($entity === 'civil_log')
            {
                $r['change_text'] = (intval($r['points_change']) > 0 ? '+' : '') . intval($r['points_change']);
            }
        }
        unset($r);
        return $list;
    }

    // ---------------------------------------------------------------- 村民认证（逻辑在 HometownResidentService）

    private static function residentEnrich($list)
    {
        $uids = array();
        foreach ($list as $r)
        {
            $uids[] = $r['user_id'];
        }
        $acc = array();
        foreach (HometownDb::fetchAll('SELECT `user_id`,`user_account` FROM `account_user_base` WHERE `user_id` IN (' . HometownDb::ids($uids) . ')') as $x)
        {
            $acc[intval($x['user_id'])] = $x['user_account'];
        }
        foreach ($list as &$r)
        {
            unset($r['id_card_hmac']);
            $r['id_card_text'] = strval($r['id_card_tail']) !== '' ? '****' . HometownResidentService::tail($r['id_card_tail']) : '';
            $r['mobile_text'] = HometownMember::maskMobile($r['mobile']);
            $r['head_text'] = intval($r['is_household_head']) === 1 ? '是' : '';
            $r['user_text'] = isset($acc[intval($r['user_id'])]) ? $acc[intval($r['user_id'])] : ('#' . $r['user_id']);
        }
        unset($r);
        return $list;
    }

    // ---------------------------------------------------------------- 议事协商（逻辑在 HometownTopicService）

    private static function beforeTopic($adminId, $data, $old, $virtual)
    {
        return HometownTopicService::beforeSaveTopic($adminId, $data, $old, $virtual);
    }

    private static function afterTopic($adminId, $id, $data, $old, $virtual)
    {
        HometownTopicService::afterSaveTopic($adminId, $id, $data, $old, $virtual);
    }

    private static function topicEnrich($entity, $list)
    {
        if ($entity === 'topic')
        {
            $ids = array();
            foreach ($list as $r)
            {
                $ids[] = $r['id'];
            }
            $cnt = array();
            foreach (HometownDb::fetchAll("SELECT `topic_id`, COUNT(*) AS n FROM `hx_topic_comment` WHERE `status`='PUBLISHED' AND `topic_id` IN (" . HometownDb::ids($ids) . ') GROUP BY `topic_id`') as $x)
            {
                $cnt[intval($x['topic_id'])] = intval($x['n']);
            }
            foreach ($list as &$r)
            {
                $r['stage_view'] = HometownTopicService::effectiveStage($r);
                $r['vote_text'] = intval($r['yes_count']) . ' / ' . intval($r['no_count']) . ' / ' . intval($r['abstain_count']);
                $r['comment_count'] = isset($cnt[intval($r['id'])]) ? $cnt[intval($r['id'])] : 0;
            }
            unset($r);
            return $list;
        }
        $tids = array();
        $uids = array();
        foreach ($list as $r)
        {
            $tids[] = $r['topic_id'];
            $uids[] = $r['user_id'];
        }
        $titles = array();
        foreach (HometownDb::fetchAll('SELECT `id`,`title` FROM `hx_topic` WHERE `id` IN (' . HometownDb::ids($tids) . ')') as $x)
        {
            $titles[intval($x['id'])] = $x['title'];
        }
        $acc = array();
        foreach (HometownDb::fetchAll('SELECT `user_id`,`user_account` FROM `account_user_base` WHERE `user_id` IN (' . HometownDb::ids($uids) . ')') as $x)
        {
            $acc[intval($x['user_id'])] = $x['user_account'];
        }
        foreach ($list as &$r)
        {
            $r['topic_title'] = isset($titles[intval($r['topic_id'])]) ? $titles[intval($r['topic_id'])] : ('#' . $r['topic_id']);
            $r['user_text'] = isset($acc[intval($r['user_id'])]) ? $acc[intval($r['user_id'])] : ('#' . $r['user_id']);
        }
        unset($r);
        return $list;
    }

    // ---------------------------------------------------------------- 书记会客厅（逻辑在 HometownGuestService）

    private static function beforeSlot($adminId, $data, $old, $virtual)
    {
        return HometownGuestService::beforeSaveSlot($adminId, $data, $old);
    }

    private static function afterSlot($adminId, $id, $data, $old, $virtual)
    {
        HometownGuestService::afterSaveSlot($adminId, $id, $data, $old, $virtual);
    }

    private static function beforeCadre($adminId, $data, $old, $virtual)
    {
        return HometownGuestService::beforeSaveCadre($adminId, $data, $old);
    }

    private static function guestEnrich($entity, $list)
    {
        if ($entity === 'message')
        {
            $uids = array();
            foreach ($list as $r)
            {
                $uids[] = $r['user_id'];
            }
            $acc = array();
            foreach (HometownDb::fetchAll('SELECT `user_id`,`user_account` FROM `account_user_base` WHERE `user_id` IN (' . HometownDb::ids($uids) . ')') as $x)
            {
                $acc[intval($x['user_id'])] = $x['user_account'];
            }
            $limit = time() - HometownGuestService::OVERDUE_DAYS * 86400;
            foreach ($list as &$r)
            {
                $c = strval($r['content']);
                $r['content_short'] = (function_exists('mb_strlen') && mb_strlen($c, 'UTF-8') > 60) ? mb_substr($c, 0, 60, 'UTF-8') . '…' : $c;
                $imgs = json_decode(strval($r['images_json']), true);
                if (is_array($imgs) && $imgs)
                {
                    $r['content_short'] .= ' [图' . count($imgs) . ']';
                }
                $uid = intval($r['user_id']);
                // 匿名只对前台匿名，后台仍可见留言人（防滥用）
                $r['submitter'] = (isset($acc[$uid]) ? $acc[$uid] : ('#' . $uid)) . ' ' . $r['contact_mobile'] . (intval($r['is_anonymous']) === 1 ? '（匿名）' : '');
                $overdue = $r['status'] === 'SUBMITTED' && strtotime($r['created_at']) < $limit;
                $r['overdue_text'] = $overdue ? '超期' : ($r['urged_at'] ? '已督办' : '-');
                $r['publishable'] = strval(intval($r['publishable']));
                $r['is_public'] = strval(intval($r['is_public']));
                unset($r['content'], $r['images_json']);
            }
            unset($r);
        }
        else
        {
            $sids = array();
            foreach ($list as $r)
            {
                $sids[] = $r['slot_id'];
            }
            $slots = array();
            foreach (HometownDb::fetchAll('SELECT `id`,`slot_date`,`time_range` FROM `hx_appointment_slot` WHERE `id` IN (' . HometownDb::ids($sids) . ')') as $x)
            {
                $slots[intval($x['id'])] = $x['slot_date'] . ' ' . $x['time_range'];
            }
            foreach ($list as &$r)
            {
                $r['slot_text'] = isset($slots[intval($r['slot_id'])]) ? $slots[intval($r['slot_id'])] : '-';
            }
            unset($r);
        }
        return $list;
    }

    /** 列表行按钮（schema actions）统一入口 */
    public static function action($entity, $adminId, $id, $key, $remark)
    {
        $def = HometownAdminSchema::get($entity);
        $allowed = false;
        foreach (isset($def['actions']) ? $def['actions'] : array() as $a)
        {
            if ($a['key'] === $key)
            {
                $allowed = true;
                if (!empty($a['prompt']) && trim($remark) === '')
                {
                    throw new HometownException('请填写原因', 'REMARK_REQUIRED');
                }
            }
        }
        if (!$allowed)
        {
            throw new HometownException('未知操作', 'BAD_ACTION');
        }
        switch ($entity)
        {
            case 'board':
                return HometownBoardService::boardAction($adminId, $id, $key);
            case 'candidate':
                return HometownBoardService::candidateAction($adminId, $id, $key, $remark);
            case 'vote':
                return HometownBoardService::voidVote($adminId, $id, $remark);
            case 'message':
                return HometownGuestService::messageAction($adminId, $id, $key, $remark);
            case 'appointment':
                return HometownGuestService::appointmentAction($adminId, $id, $key, $remark);
            case 'topic':
                return HometownTopicService::topicAction($adminId, $id, $key, $remark);
            case 'topic_comment':
                return HometownTopicService::commentAction($adminId, $id, $key, $remark);
            case 'resident':
                return HometownResidentService::adminAction($adminId, $id, $key, $remark);
            case 'lead':
                return HometownDecorService::quote($adminId, $id, $remark);
            case 'bulk_apply':
                return $key === 'publish' ? HometownBulkService::publish($adminId, $id) : HometownBulkService::reject($adminId, $id, $remark);
        }
        throw new HometownException('未知操作', 'BAD_ACTION');
    }

    public static function auditContent($adminId, $id, $pass, $remark)
    {
        $def = HometownAdminSchema::get('content');
        $row = self::loadRow($def, $id);
        if (!HometownAuth::canAudit($adminId, $row['region_id']))
        {
            throw new HometownException('只有镇街管理员或平台可审核', 'FORBIDDEN');
        }
        if ($row['status'] !== HometownConstants::CONTENT_PENDING)
        {
            throw new HometownException('该内容不是待审核状态', 'BAD_STATUS');
        }
        $remark = HometownHtml::plain($remark, 200);
        if (!$pass && $remark === '')
        {
            throw new HometownException('驳回须填写审核意见', 'REASON_REQUIRED');
        }
        $now = HometownDb::now();
        $data = array(
            'status'       => $pass ? HometownConstants::CONTENT_PUBLISHED : HometownConstants::CONTENT_REJECTED,
            'auditor_id'   => intval($adminId),
            'audit_remark' => $remark,
            'audited_at'   => $now,
            'updated_at'   => $now,
        );
        if ($pass && !$row['publish_at'])
        {
            $data['publish_at'] = $now;
        }
        HometownDb::update('hx_content', $data, '`id`=' . intval($id));
        HometownAdminLogService::write($adminId, 'CONTENT', 'AUDIT', $id, $row['region_id'], array('status' => $row['status']), $data);
        HometownCache::bump();
        return true;
    }
}
