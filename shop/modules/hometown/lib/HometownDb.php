<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 家乡模块独立 DB 访问（shop_data 库），用法对齐 ServiceDb。
 *
 * 约定：
 *  - 所有外部输入必须经 escape()/intval()/ids() 再拼 SQL；
 *  - 连接字符集固定 utf8mb4（hx_* 表为 utf8mb4，支持 emoji 等 4 字节字符）；
 *  - 关闭 mysqli 异常模式，PHP 5.6 与 PHP 8.1+ 行为一致（PHP 8.1 起默认抛 mysqli_sql_exception）。
 */
class HometownDb
{
    /** @var mysqli */
    private static $conn = null;
    private static $txDepth = 0;

    public static function conn()
    {
        if (self::$conn)
        {
            return self::$conn;
        }

        if (function_exists('mysqli_report'))
        {
            mysqli_report(MYSQLI_REPORT_OFF);
        }

        $db = include ROOT_PATH . '/shop/configs/db.ini.php';
        $cfg = $db['db_cfg']['master']['shop_data'][0];

        $mysqli = @new mysqli(
            $cfg['host'],
            $cfg['user'],
            $cfg['password'],
            $cfg['database'],
            isset($cfg['port']) ? intval($cfg['port']) : 3306
        );
        if ($mysqli->connect_errno)
        {
            throw new Exception('hometown db connect failed', 500);
        }
        if (!$mysqli->set_charset('utf8mb4'))
        {
            $mysqli->set_charset('utf8');
        }
        self::$conn = $mysqli;
        return self::$conn;
    }

    // ---------------- 事务（支持嵌套计数，只有最外层真正提交） ----------------

    public static function begin()
    {
        if (self::$txDepth === 0)
        {
            self::conn()->autocommit(false);
        }
        self::$txDepth++;
    }

    public static function commit()
    {
        if (self::$txDepth <= 0)
        {
            return;
        }
        self::$txDepth--;
        if (self::$txDepth === 0)
        {
            $c = self::conn();
            $c->commit();
            $c->autocommit(true);
        }
    }

    public static function rollback()
    {
        if (self::$conn && self::$txDepth > 0)
        {
            self::$txDepth = 0;
            self::$conn->rollback();
            self::$conn->autocommit(true);
        }
    }

    // ---------------- 转义 ----------------

    public static function escape($s)
    {
        return self::conn()->real_escape_string(strval($s));
    }

    /** 带引号的字符串字面量 */
    public static function str($s)
    {
        return "'" . self::escape($s) . "'";
    }

    /** 整数 ID 列表 → "1,2,3"；空列表返回 "0"（保证 IN() 语法合法且不命中） */
    public static function ids($list)
    {
        $out = array();
        foreach ((array)$list as $v)
        {
            $n = intval($v);
            if ($n > 0)
            {
                $out[$n] = $n;
            }
        }
        return $out ? implode(',', array_values($out)) : '0';
    }

    /** LIKE 关键字转义（%、_ 视为普通字符） */
    public static function likeEscape($kw)
    {
        return self::escape(str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), strval($kw)));
    }

    /** 表名/字段名白名单校验，防止拼接注入 */
    public static function ident($name)
    {
        $name = strval($name);
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $name))
        {
            throw new Exception('invalid identifier', 500);
        }
        return '`' . $name . '`';
    }

    // ---------------- 查询 ----------------

    public static function query($sql)
    {
        $rs = self::conn()->query($sql);
        if ($rs === false)
        {
            $err = self::conn()->error;
            $errno = intval(self::conn()->errno);
            @error_log('[hometown] sql error: ' . $err . ' | ' . substr($sql, 0, 500));
            if ($errno === 1062)
            {
                throw new HometownException('数据重复：已存在相同编码或记录', 'DUPLICATE', 400);
            }
            // 不把 SQL 细节回传前台
            throw new Exception('数据服务异常，请稍后重试', 500);
        }
        return $rs;
    }

    public static function fetchOne($sql)
    {
        $rs = self::query($sql);
        $row = $rs->fetch_assoc();
        $rs->free();
        return $row ? $row : null;
    }

    public static function fetchAll($sql)
    {
        $rs = self::query($sql);
        $rows = array();
        while ($row = $rs->fetch_assoc())
        {
            $rows[] = $row;
        }
        $rs->free();
        return $rows;
    }

    public static function fetchValue($sql, $default = null)
    {
        $rs = self::query($sql);
        $row = $rs->fetch_row();
        $rs->free();
        return ($row && isset($row[0])) ? $row[0] : $default;
    }

    public static function count($sql)
    {
        return intval(self::fetchValue($sql, 0));
    }

    public static function insert($table, $data)
    {
        $cols = array();
        $vals = array();
        foreach ($data as $k => $v)
        {
            $cols[] = self::ident($k);
            $vals[] = ($v === null) ? 'NULL' : self::str($v);
        }
        self::query('INSERT INTO ' . self::ident($table) . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', $vals) . ')');
        return intval(self::conn()->insert_id);
    }

    public static function update($table, $data, $whereSql)
    {
        if (!$data)
        {
            return 0;
        }
        $sets = array();
        foreach ($data as $k => $v)
        {
            $sets[] = self::ident($k) . '=' . (($v === null) ? 'NULL' : self::str($v));
        }
        self::query('UPDATE ' . self::ident($table) . ' SET ' . implode(',', $sets) . ' WHERE ' . $whereSql);
        return intval(self::conn()->affected_rows);
    }

    public static function affectedRows()
    {
        return intval(self::conn()->affected_rows);
    }

    public static function now()
    {
        return date('Y-m-d H:i:s');
    }
}
