<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 家乡消息通知（设计 §5.4）：站内信写商城 shop_user_message（系统消息），失败不影响业务。
 * 小程序订阅消息在「订阅消息」一期接入，统一从这里发出。
 */
class HometownNotify
{
    public static function site($userId, $content)
    {
        $userId = intval($userId);
        if ($userId <= 0)
        {
            return false;
        }
        try
        {
            $text = strval($content);
            if (function_exists('mb_substr') && mb_strlen($text, 'UTF-8') > 250)
            {
                $text = mb_substr($text, 0, 249, 'UTF-8') . '…';
            }
            HometownDb::insert('shop_user_message', array(
                'message_parent_id'  => 0,
                'user_id'            => $userId,
                'user_from_id'       => 0,
                'user_from_nickname' => '家乡',
                'message_content'    => $text,
                'message_time'       => HometownDb::now(),
                'message_is_read'    => 0,
                'message_is_delete'  => 0,
                'message_type'       => 1,
            ));
            return true;
        }
        catch (Exception $e)
        {
            @error_log('[hometown] notify failed: ' . $e->getMessage());
            return false;
        }
    }
}
