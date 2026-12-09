<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/** 技师钱包：独立于 user_points / 普通余额 */
class ServiceWalletService
{
    public static function genLedgerNo()
    {
        return 'SL' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
    }

    public static function ensureWallet($technicianId)
    {
        $w = ServiceDb::fetchOne(
            'SELECT * FROM `svc_technician_wallet` WHERE `technician_id`=' . intval($technicianId) . ' LIMIT 1'
        );
        if ($w)
        {
            return $w;
        }
        $now = ServiceDb::now();
        ServiceDb::insert('svc_technician_wallet', array(
            'technician_id'    => intval($technicianId),
            'available_amount' => 0,
            'frozen_amount'    => 0,
            'total_earned'     => 0,
            'total_withdrawn'  => 0,
            'updated_at'       => $now,
        ));
        return ServiceDb::fetchOne(
            'SELECT * FROM `svc_technician_wallet` WHERE `technician_id`=' . intval($technicianId) . ' LIMIT 1'
        );
    }

    public static function credit($technicianId, $amount, $changeType, $bizType, $bizId, $remark = '')
    {
        $amount = intval($amount);
        if ($amount === 0)
        {
            return self::ensureWallet($technicianId);
        }
        $w = self::ensureWallet($technicianId);
        $avail = intval($w['available_amount']) + $amount;
        if ($avail < 0)
        {
            throw new ServiceException('钱包余额不足', 'WALLET_INSUFFICIENT');
        }
        $earned = intval($w['total_earned']);
        if ($amount > 0 && $changeType === ServiceConstants::LEDGER_SETTLE_IN)
        {
            $earned += $amount;
        }
        $now = ServiceDb::now();
        ServiceDb::update('svc_technician_wallet', array(
            'available_amount' => $avail,
            'total_earned'     => $earned,
            'updated_at'       => $now,
        ), '`technician_id`=' . intval($technicianId));
        ServiceDb::insert('svc_wallet_ledger', array(
            'ledger_no'     => self::genLedgerNo(),
            'technician_id' => intval($technicianId),
            'change_type'   => $changeType,
            'amount'        => $amount,
            'balance_after' => $avail,
            'biz_type'      => strval($bizType),
            'biz_id'        => $bizId ? intval($bizId) : null,
            'remark'        => strval($remark),
            'created_at'    => $now,
        ));
        return self::ensureWallet($technicianId);
    }

    public static function freeze($technicianId, $amount, $bizType, $bizId, $remark = '')
    {
        $amount = intval($amount);
        if ($amount <= 0)
        {
            throw new ServiceException('冻结金额无效', 'INVALID_AMOUNT');
        }
        $w = self::ensureWallet($technicianId);
        if (intval($w['available_amount']) < $amount)
        {
            throw new ServiceException('可提现余额不足', 'WALLET_INSUFFICIENT');
        }
        $avail = intval($w['available_amount']) - $amount;
        $frozen = intval($w['frozen_amount']) + $amount;
        $now = ServiceDb::now();
        ServiceDb::update('svc_technician_wallet', array(
            'available_amount' => $avail,
            'frozen_amount'    => $frozen,
            'updated_at'       => $now,
        ), '`technician_id`=' . intval($technicianId));
        ServiceDb::insert('svc_wallet_ledger', array(
            'ledger_no'     => self::genLedgerNo(),
            'technician_id' => intval($technicianId),
            'change_type'   => ServiceConstants::LEDGER_WITHDRAW_FREEZE,
            'amount'        => -$amount,
            'balance_after' => $avail,
            'biz_type'      => strval($bizType),
            'biz_id'        => intval($bizId),
            'remark'        => strval($remark),
            'created_at'    => $now,
        ));
        return self::ensureWallet($technicianId);
    }

    public static function unfreeze($technicianId, $amount, $bizType, $bizId, $remark = '')
    {
        $amount = intval($amount);
        $w = self::ensureWallet($technicianId);
        $frozen = intval($w['frozen_amount']) - $amount;
        if ($frozen < 0)
        {
            $frozen = 0;
        }
        $avail = intval($w['available_amount']) + $amount;
        $now = ServiceDb::now();
        ServiceDb::update('svc_technician_wallet', array(
            'available_amount' => $avail,
            'frozen_amount'    => $frozen,
            'updated_at'       => $now,
        ), '`technician_id`=' . intval($technicianId));
        ServiceDb::insert('svc_wallet_ledger', array(
            'ledger_no'     => self::genLedgerNo(),
            'technician_id' => intval($technicianId),
            'change_type'   => ServiceConstants::LEDGER_WITHDRAW_UNFREEZE,
            'amount'        => $amount,
            'balance_after' => $avail,
            'biz_type'      => strval($bizType),
            'biz_id'        => intval($bizId),
            'remark'        => strval($remark),
            'created_at'    => $now,
        ));
        return self::ensureWallet($technicianId);
    }

    public static function payoutFrozen($technicianId, $amount, $bizId, $remark = '')
    {
        $amount = intval($amount);
        $w = self::ensureWallet($technicianId);
        $frozen = intval($w['frozen_amount']) - $amount;
        if ($frozen < 0)
        {
            throw new ServiceException('冻结余额不足', 'WALLET_INSUFFICIENT');
        }
        $withdrawn = intval($w['total_withdrawn']) + $amount;
        $now = ServiceDb::now();
        ServiceDb::update('svc_technician_wallet', array(
            'frozen_amount'   => $frozen,
            'total_withdrawn' => $withdrawn,
            'updated_at'      => $now,
        ), '`technician_id`=' . intval($technicianId));
        ServiceDb::insert('svc_wallet_ledger', array(
            'ledger_no'     => self::genLedgerNo(),
            'technician_id' => intval($technicianId),
            'change_type'   => ServiceConstants::LEDGER_WITHDRAW_OUT,
            'amount'        => -$amount,
            'balance_after' => intval($w['available_amount']),
            'biz_type'      => 'withdraw',
            'biz_id'        => intval($bizId),
            'remark'        => strval($remark),
            'created_at'    => $now,
        ));
        return self::ensureWallet($technicianId);
    }
}
