<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 物业模块独立 DB 访问（shop_data），便于事务与幂等控制。
 * 不改动 Zero_Model / 存量积分模型的连接逻辑。
 */
class PropertyDb
{
    /** @var mysqli */
    private static $conn = null;

    public static function conn()
    {
        if (self::$conn)
        {
            return self::$conn;
        }

        $dbFile = ROOT_PATH . '/shop/configs/db.ini.php';
        $db = include $dbFile;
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
            throw new Exception('property db connect failed', 500);
        }

        $mysqli->set_charset(isset($cfg['charset']) ? $cfg['charset'] : 'utf8');
        self::$conn = $mysqli;
        return self::$conn;
    }

    public static function begin()
    {
        $c = self::conn();
        if (method_exists($c, 'begin_transaction'))
        {
            $c->begin_transaction();
        }
        else
        {
            $c->autocommit(false);
        }
    }

    public static function commit()
    {
        $c = self::conn();
        $c->commit();
        $c->autocommit(true);
    }

    public static function rollback()
    {
        if (self::$conn)
        {
            self::$conn->rollback();
            self::$conn->autocommit(true);
        }
    }

    public static function escape($s)
    {
        return self::conn()->real_escape_string(strval($s));
    }

    public static function query($sql)
    {
        $rs = self::conn()->query($sql);
        if ($rs === false)
        {
            throw new Exception('property sql error: ' . self::conn()->error, 500);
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

    public static function insert($table, $data)
    {
        $cols = array();
        $vals = array();
        foreach ($data as $k => $v)
        {
            $cols[] = '`' . $k . '`';
            if ($v === null)
            {
                $vals[] = 'NULL';
            }
            else
            {
                $vals[] = "'" . self::escape($v) . "'";
            }
        }
        $sql = 'INSERT INTO `' . $table . '` (' . implode(',', $cols) . ') VALUES (' . implode(',', $vals) . ')';
        self::query($sql);
        return self::conn()->insert_id;
    }

    public static function update($table, $data, $whereSql)
    {
        $sets = array();
        foreach ($data as $k => $v)
        {
            if ($v === null)
            {
                $sets[] = '`' . $k . '`=NULL';
            }
            else
            {
                $sets[] = '`' . $k . "`='" . self::escape($v) . "'";
            }
        }
        $sql = 'UPDATE `' . $table . '` SET ' . implode(',', $sets) . ' WHERE ' . $whereSql;
        self::query($sql);
        return self::conn()->affected_rows;
    }

    public static function now()
    {
        return date('Y-m-d H:i:s');
    }
}
