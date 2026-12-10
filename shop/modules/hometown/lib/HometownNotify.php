<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 家乡消息通知（设计 §5.4）：站内信写商城 shop_user_message（系统消息），失败不影响业务。
 * 小程序订阅消息（push）也从这里发出：有用户授权余量才发，失败不影响业务。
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

    // ======================================================================
    // 小程序订阅消息（一次性订阅：用户每授权一次可发一条）
    // 模板在 hometown.local.json 的 wx_subscribe 里配置：
    //   "wx_subscribe": {
    //     "GUEST": {"id": "模板ID", "page": "pages/hometown/message-detail", "fields": {"thing1": "title", "phrase2": "status", "thing3": "remark", "time4": "time"}},
    //     ...
    //   }
    // fields 的值取 push() 传入的 title/status/remark/time/name 之一；按微信字段类型自动截断。
    // 未配置模板的场景不发；wx_subscribe_dry_run=true 时只记日志不调用微信（本机测试用）。
    // ======================================================================

    public static function scenes()
    {
        return array('GUEST' => '留言办理进度', 'APPOINTMENT' => '预约面谈结果', 'TOPIC' => '议题进展', 'RESIDENT' => '村民认证结果', 'CIVIL' => '文明积分变动');
    }

    /** 前端需要的模板：场景 => 模板ID（只返回已配置的） */
    public static function templates()
    {
        $out = array();
        foreach (self::config() as $scene => $t)
        {
            if (isset($t['id']) && $t['id'] !== '')
            {
                $out[$scene] = $t['id'];
            }
        }
        return $out;
    }

    /**
     * 用户授权后登记：$accepted 为用户点了「允许」的模板ID列表；openid 用 wx.login 的 code 换取。
     */
    public static function register($uid, $code, $accepted)
    {
        $uid = intval($uid);
        $byId = array();
        foreach (self::config() as $scene => $t)
        {
            if (!empty($t['id']))
            {
                $byId[$t['id']] = $scene;
            }
        }
        $ids = array();
        foreach ((array) $accepted as $id)
        {
            $id = strval($id);
            if (isset($byId[$id]))
            {
                $ids[$id] = $byId[$id];
            }
        }
        if (!$ids)
        {
            return 0;
        }
        $openid = self::openidByCode($code);
        if ($openid === '')
        {
            throw new HometownException('微信授权失败，请稍后重试', 'WX_LOGIN_FAILED');
        }
        $now = HometownDb::now();
        foreach ($ids as $tid => $scene)
        {
            HometownDb::query(
                'INSERT INTO `hx_subscribe` (`user_id`,`openid`,`scene`,`template_id`,`remain`,`created_at`,`updated_at`) VALUES ('
                . $uid . ',' . HometownDb::str($openid) . ',' . HometownDb::str($scene) . ',' . HometownDb::str($tid) . ',1,'
                . HometownDb::str($now) . ',' . HometownDb::str($now) . ') ON DUPLICATE KEY UPDATE `remain`=LEAST(`remain`+1,20), `openid`=VALUES(`openid`), `updated_at`=VALUES(`updated_at`)'
            );
        }
        return count($ids);
    }

    /**
     * 发送订阅消息（有授权余量才发；失败只记录，不影响业务）
     * @param array $info title/status/remark/time/name，以及 page_query（如 id=12）
     */
    public static function push($userId, $scene, $info)
    {
        $userId = intval($userId);
        $cfg = self::config();
        if ($userId <= 0 || empty($cfg[$scene]['id']))
        {
            return false;
        }
        $t = $cfg[$scene];
        try
        {
            $row = HometownDb::fetchOne(
                'SELECT * FROM `hx_subscribe` WHERE `user_id`=' . $userId . ' AND `template_id`=' . HometownDb::str($t['id']) . ' AND `remain`>0'
            );
            if (!$row)
            {
                return false;
            }
            // 先扣次数（条件更新防并发多发）
            HometownDb::query('UPDATE `hx_subscribe` SET `remain`=`remain`-1, `last_sent_at`=' . HometownDb::str(HometownDb::now()) . ' WHERE `id`=' . intval($row['id']) . ' AND `remain`>0');
            if (HometownDb::affectedRows() < 1)
            {
                return false;
            }
            $info['time'] = isset($info['time']) && $info['time'] !== '' ? $info['time'] : date('Y-m-d H:i');
            $data = array();
            foreach ((isset($t['fields']) && is_array($t['fields']) ? $t['fields'] : array()) as $key => $src)
            {
                $data[$key] = array('value' => self::fit($key, isset($info[$src]) ? $info[$src] : ''));
            }
            $page = isset($t['page']) ? strval($t['page']) : '';
            if ($page !== '' && !empty($info['page_query']))
            {
                $page .= '?' . $info['page_query'];
            }
            $body = array('touser' => $row['openid'], 'template_id' => $t['id'], 'page' => $page, 'data' => $data, 'miniprogram_state' => self::cfgState());
            $err = self::send($body);
            if ($err !== '')
            {
                $sql = 'UPDATE `hx_subscribe` SET `last_error`=' . HometownDb::str(mb_substr($err, 0, 100, 'UTF-8'));
                if (strpos($err, '43101') !== false)
                {
                    $sql .= ', `remain`=0'; // 用户已拒收
                }
                HometownDb::query($sql . ' WHERE `id`=' . intval($row['id']));
                return false;
            }
            return true;
        }
        catch (Exception $e)
        {
            @error_log('[hometown] subscribe push failed: ' . $e->getMessage());
            return false;
        }
    }

    /** 按微信字段类型截断：thing ≤20 字、phrase ≤5 字、name ≤10 字、character_string ≤32 */
    public static function fit($key, $val)
    {
        $val = trim(preg_replace('/\s+/u', ' ', strval($val)));
        $limits = array('thing' => 20, 'phrase' => 5, 'name' => 10, 'character_string' => 32, 'number' => 32, 'letter' => 32, 'symbol' => 5, 'car_number' => 8);
        foreach ($limits as $prefix => $n)
        {
            if (strpos($key, $prefix) === 0)
            {
                if ($val === '')
                {
                    return $prefix === 'thing' ? '无' : '-';
                }
                return mb_strlen($val, 'UTF-8') > $n ? mb_substr($val, 0, $n - 1, 'UTF-8') . '…' : $val;
            }
        }
        if (strpos($key, 'time') === 0 || strpos($key, 'date') === 0)
        {
            return $val !== '' ? $val : date('Y-m-d H:i');
        }
        return $val;
    }

    private static function config()
    {
        $cfg = HometownBootstrap::config();
        return isset($cfg['wx_subscribe']) && is_array($cfg['wx_subscribe']) ? $cfg['wx_subscribe'] : array();
    }

    private static function cfgState()
    {
        $cfg = HometownBootstrap::config();
        return isset($cfg['wx_subscribe_state']) ? strval($cfg['wx_subscribe_state']) : 'formal';
    }

    private static function dryRun()
    {
        $cfg = HometownBootstrap::config();
        return !empty($cfg['wx_subscribe_dry_run']);
    }

    /** 返回空串表示成功，否则为错误说明 */
    private static function send($body)
    {
        if (self::dryRun())
        {
            @error_log('[hometown] subscribe dry-run: ' . json_encode($body, JSON_UNESCAPED_UNICODE));
            HometownCache::kvSet('wx_sub_last', $body, 3600);
            return '';
        }
        $token = self::accessToken();
        if ($token === '')
        {
            return 'no access_token';
        }
        $res = self::http('https://api.weixin.qq.com/cgi-bin/message/subscribe/send?access_token=' . rawurlencode($token), json_encode($body, JSON_UNESCAPED_UNICODE));
        $j = json_decode($res, true);
        if (is_array($j) && isset($j['errcode']) && intval($j['errcode']) === 0)
        {
            return '';
        }
        if (is_array($j) && in_array(intval(isset($j['errcode']) ? $j['errcode'] : 0), array(40001, 42001), true))
        {
            HometownCache::kvSet('wx_xcx_token', null, 1); // token 失效，下次重取
        }
        return is_array($j) ? ('errcode ' . (isset($j['errcode']) ? $j['errcode'] : '?') . ' ' . (isset($j['errmsg']) ? $j['errmsg'] : '')) : 'http error';
    }

    private static function xcxConfig()
    {
        $rows = HometownDb::fetchAll("SELECT `config_key`,`config_value` FROM `shop_base_config` WHERE `config_key` IN ('wechat_xcx_app_id','wechat_xcx_app_secret')");
        $c = array('wechat_xcx_app_id' => '', 'wechat_xcx_app_secret' => '');
        foreach ($rows as $r)
        {
            $c[$r['config_key']] = trim(strval($r['config_value']));
        }
        return $c;
    }

    private static function accessToken()
    {
        $cached = HometownCache::kvGet('wx_xcx_token');
        if (is_array($cached) && !empty($cached['t']) && $cached['e'] > time())
        {
            return $cached['t'];
        }
        $c = self::xcxConfig();
        if ($c['wechat_xcx_app_id'] === '' || $c['wechat_xcx_app_secret'] === '')
        {
            return '';
        }
        $res = self::http('https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=' . rawurlencode($c['wechat_xcx_app_id'])
            . '&secret=' . rawurlencode($c['wechat_xcx_app_secret']), null);
        $j = json_decode($res, true);
        if (!is_array($j) || empty($j['access_token']))
        {
            @error_log('[hometown] wx token failed: ' . (is_array($j) && isset($j['errcode']) ? $j['errcode'] : 'http'));
            return '';
        }
        $ttl = max(60, intval(isset($j['expires_in']) ? $j['expires_in'] : 7200) - 300);
        HometownCache::kvSet('wx_xcx_token', array('t' => $j['access_token'], 'e' => time() + $ttl), $ttl);
        return $j['access_token'];
    }

    private static function openidByCode($code)
    {
        $code = trim(strval($code));
        if ($code === '' || strlen($code) > 128)
        {
            return '';
        }
        if (self::dryRun())
        {
            return 'dry_' . substr(md5($code), 0, 20);
        }
        $c = self::xcxConfig();
        if ($c['wechat_xcx_app_id'] === '' || $c['wechat_xcx_app_secret'] === '')
        {
            return '';
        }
        $res = self::http('https://api.weixin.qq.com/sns/jscode2session?appid=' . rawurlencode($c['wechat_xcx_app_id'])
            . '&secret=' . rawurlencode($c['wechat_xcx_app_secret']) . '&js_code=' . rawurlencode($code) . '&grant_type=authorization_code', null);
        $j = json_decode($res, true);
        return is_array($j) && !empty($j['openid']) ? strval($j['openid']) : '';
    }

    private static function http($url, $post)
    {
        if (!function_exists('curl_init'))
        {
            return '';
        }
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        if ($post !== null)
        {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        }
        $res = curl_exec($ch);
        curl_close($ch);
        return $res === false ? '' : strval($res);
    }
}
