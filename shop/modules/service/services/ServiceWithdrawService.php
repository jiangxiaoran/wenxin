<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceWithdrawService
{
    public static function genNo()
    {
        return 'SW' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
    }

    public static function getById($id)
    {
        return ServiceDb::fetchOne('SELECT * FROM `svc_withdraw` WHERE `id`=' . intval($id) . ' LIMIT 1');
    }

    public static function apply($technicianId, $amount, $account)
    {
        $amount = intval($amount);
        if ($amount <= 0)
        {
            throw new ServiceException('提现金额无效', 'INVALID_AMOUNT');
        }
        $cfg = ServiceBootstrap::config();
        $min = isset($cfg['withdraw_min_fen']) ? intval($cfg['withdraw_min_fen']) : 100;
        if ($amount < $min)
        {
            throw new ServiceException('低于最低提现额', 'WITHDRAW_MIN');
        }
        $name = trim(strval(isset($account['account_name']) ? $account['account_name'] : ''));
        $no = trim(strval(isset($account['account_no']) ? $account['account_no'] : ''));
        if ($name === '' || $no === '')
        {
            throw new ServiceException('请填写收款账户', 'ACCOUNT_REQUIRED');
        }

        ServiceDb::begin();
        try
        {
            $now = ServiceDb::now();
            $id = ServiceDb::insert('svc_withdraw', array(
                'withdraw_no'   => self::genNo(),
                'technician_id' => intval($technicianId),
                'amount'        => $amount,
                'status'        => ServiceConstants::WITHDRAW_PENDING,
                'account_name'  => $name,
                'account_no'    => $no,
                'account_bank'  => strval(isset($account['account_bank']) ? $account['account_bank'] : ''),
                'apply_remark'  => strval(isset($account['remark']) ? $account['remark'] : ''),
                'created_at'    => $now,
                'updated_at'    => $now,
            ));
            ServiceWalletService::freeze($technicianId, $amount, 'withdraw', $id, '提现冻结');
            ServiceLogService::op('withdraw', $id, 'APPLY', 'TECH', $technicianId, array('amount' => $amount));
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
        return self::getById($id);
    }

    public static function approve($withdrawId, $adminId, $markPaid = true)
    {
        $w = self::getById($withdrawId);
        if (!$w || $w['status'] !== ServiceConstants::WITHDRAW_PENDING)
        {
            throw new ServiceException('提现单不可审核', 'INVALID_STATUS');
        }
        $now = ServiceDb::now();
        ServiceDb::begin();
        try
        {
            ServiceDb::update('svc_withdraw', array(
                'status'       => $markPaid ? ServiceConstants::WITHDRAW_PAID : ServiceConstants::WITHDRAW_APPROVED,
                'audited_by'   => intval($adminId),
                'audited_at'   => $now,
                'paid_at'      => $markPaid ? $now : null,
                'updated_at'   => $now,
            ), '`id`=' . intval($withdrawId));
            if ($markPaid)
            {
                ServiceWalletService::payoutFrozen(
                    intval($w['technician_id']),
                    intval($w['amount']),
                    $withdrawId,
                    '提现打款记账'
                );
            }
            ServiceLogService::op('withdraw', $withdrawId, $markPaid ? 'PAID' : 'APPROVE', 'ADMIN', $adminId, null);
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
        return self::getById($withdrawId);
    }

    public static function reject($withdrawId, $adminId, $remark = '')
    {
        $w = self::getById($withdrawId);
        if (!$w || $w['status'] !== ServiceConstants::WITHDRAW_PENDING)
        {
            throw new ServiceException('提现单不可拒绝', 'INVALID_STATUS');
        }
        ServiceDb::begin();
        try
        {
            ServiceWalletService::unfreeze(
                intval($w['technician_id']),
                intval($w['amount']),
                'withdraw',
                $withdrawId,
                '提现拒绝解冻'
            );
            ServiceDb::update('svc_withdraw', array(
                'status'       => ServiceConstants::WITHDRAW_REJECTED,
                'audit_remark' => strval($remark),
                'audited_by'   => intval($adminId),
                'audited_at'   => ServiceDb::now(),
                'updated_at'   => ServiceDb::now(),
            ), '`id`=' . intval($withdrawId));
            ServiceLogService::op('withdraw', $withdrawId, 'REJECT', 'ADMIN', $adminId, array('remark' => $remark));
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
        return self::getById($withdrawId);
    }
}
