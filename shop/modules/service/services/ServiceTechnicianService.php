<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceTechnicianService
{
    public static function getById($id)
    {
        return ServiceDb::fetchOne('SELECT * FROM `svc_technician` WHERE `id`=' . intval($id) . ' AND `deleted_at` IS NULL LIMIT 1');
    }

    public static function getByUserId($userId)
    {
        return ServiceDb::fetchOne('SELECT * FROM `svc_technician` WHERE `user_id`=' . intval($userId) . ' AND `deleted_at` IS NULL LIMIT 1');
    }

    public static function listAll($filters = array())
    {
        $sql = 'SELECT * FROM `svc_technician` WHERE `deleted_at` IS NULL';
        if (!empty($filters['audit_status']))
        {
            $sql .= " AND `audit_status`='" . ServiceDb::escape($filters['audit_status']) . "'";
        }
        $sql .= ' ORDER BY `id` DESC';
        return ServiceDb::fetchAll($sql);
    }

    public static function upsert($data, $id = 0)
    {
        $userId = isset($data['user_id']) ? intval($data['user_id']) : 0;
        if ($userId <= 0)
        {
            throw new ServiceException('必须绑定商城 user_id', 'INVALID_ARGUMENT');
        }
        $now = ServiceDb::now();
        $notifyEmail = '';
        if (isset($data['notify_email']))
        {
            $notifyEmail = ServiceNotifyService::assertTechnicianNotifyEmail($data['notify_email']);
        }
        $audit = isset($data['audit_status']) ? strval($data['audit_status']) : 'APPROVED';
        if ($notifyEmail === '' && $id > 0)
        {
            $prev = self::getById($id);
            if ($prev && !empty($prev['notify_email']))
            {
                $notifyEmail = ServiceNotifyService::assertTechnicianNotifyEmail($prev['notify_email']);
            }
        }
        if ($notifyEmail === '' && $audit !== 'REJECTED' && $audit !== 'DRAFT')
        {
            throw new ServiceException('请填写技师通知邮箱', 'NOTIFY_EMAIL_REQUIRED');
        }

        $row = array(
            'user_id'       => $userId,
            'real_name'     => trim(isset($data['real_name']) ? $data['real_name'] : ''),
            'mobile'        => trim(isset($data['mobile']) ? $data['mobile'] : ''),
            'notify_email'  => $notifyEmail,
            'avatar'        => isset($data['avatar']) ? strval($data['avatar']) : null,
            'intro'         => isset($data['intro']) ? strval($data['intro']) : null,
            'audit_status'  => $audit,
            'work_status'   => isset($data['work_status']) ? strval($data['work_status']) : ServiceConstants::TECH_ONLINE,
            'updated_at'    => $now,
        );
        if ($row['real_name'] === '')
        {
            throw new ServiceException('技师姓名必填', 'INVALID_ARGUMENT');
        }

        if ($id > 0)
        {
            if (!self::getById($id))
            {
                throw new ServiceException('技师不存在', 'TECH_NOT_FOUND');
            }
            ServiceDb::update('svc_technician', $row, '`id`=' . intval($id));
            return self::getById($id);
        }

        $exist = self::getByUserId($userId);
        if ($exist)
        {
            ServiceDb::update('svc_technician', $row, '`id`=' . intval($exist['id']));
            return self::getById(intval($exist['id']));
        }

        $row['created_at'] = $now;
        $newId = ServiceDb::insert('svc_technician', $row);
        return self::getById($newId);
    }

    public static function bindSkill($technicianId, $serviceId, $status = 'APPROVED')
    {
        $tech = self::getById($technicianId);
        if (!$tech || $tech['audit_status'] !== ServiceConstants::TECH_APPROVED)
        {
            throw new ServiceException('技师未审核通过', 'TECH_NOT_APPROVED');
        }
        if (!ServiceCatalogService::getItem($serviceId))
        {
            throw new ServiceException('服务不存在', 'ITEM_NOT_FOUND');
        }
        $now = ServiceDb::now();
        $exist = ServiceDb::fetchOne(
            'SELECT * FROM `svc_technician_skill` WHERE `technician_id`=' . intval($technicianId)
            . ' AND `service_id`=' . intval($serviceId) . ' LIMIT 1'
        );
        if ($exist)
        {
            ServiceDb::update('svc_technician_skill', array(
                'skill_status' => $status,
                'updated_at'   => $now,
            ), '`id`=' . intval($exist['id']));
            return intval($exist['id']);
        }
        return ServiceDb::insert('svc_technician_skill', array(
            'technician_id' => intval($technicianId),
            'service_id'    => intval($serviceId),
            'skill_status'  => $status,
            'created_at'    => $now,
            'updated_at'    => $now,
        ));
    }

    public static function assertCanTakeOrder($technicianId, $serviceId)
    {
        $tech = self::getById($technicianId);
        if (!$tech || $tech['audit_status'] !== ServiceConstants::TECH_APPROVED)
        {
            throw new ServiceException('技师不可接单', 'TECH_NOT_AVAILABLE');
        }
        if ($tech['work_status'] === 'SUSPENDED' || $tech['work_status'] === 'DISABLED')
        {
            throw new ServiceException('技师已暂停', 'TECH_SUSPENDED');
        }
        if (empty($tech['notify_email']))
        {
            throw new ServiceException('技师未配置通知邮箱，无法派单', 'NOTIFY_EMAIL_REQUIRED');
        }
        $skill = ServiceDb::fetchOne(
            'SELECT * FROM `svc_technician_skill` WHERE `technician_id`=' . intval($technicianId)
            . ' AND `service_id`=' . intval($serviceId)
            . " AND `skill_status`='APPROVED' LIMIT 1"
        );
        if (!$skill)
        {
            throw new ServiceException('技师不具备该服务技能', 'TECH_SKILL_MISSING');
        }
        return $tech;
    }
}
