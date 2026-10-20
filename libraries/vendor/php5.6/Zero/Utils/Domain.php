<?php
class Zero_Utils_DomainException extends Exception
{
}
define('kFeildMaxSize', 63);
define('kDomainNameMaxSize', 253);
define('kTLDMinSize', 3);
class Zero_Utils_Domain
{
	private $name = '';
	private $feild_hosts = array();
	private $feild_domain_name = '';
	private $feild_top_level_domains = array();
	static private $kTLDs = array();
    function __construct($domain_name)
    {
        $this->name = $domain_name;
    }
	public function getName()
	{
		return $this->name;
	}
	public function getFeildHosts()
	{
		return $this->feild_hosts;
	}
	public function addFeildHost($value)
	{
		$this->feild_hosts[] = $value;
	}
	public function getFeildDomainName()
	{
		return $this->feild_domain_name;
	}
	public function setFeildDomainName($value)
	{
		$this->feild_domain_name = $value;
	}
	public function getFeildTopLevelDomains()
	{
		return $this->feild_top_level_domains;
	}
	public function addFeildTopLevelDomain($value)
	{
		$this->feild_top_level_domains[] = $value;
	}
	static public function load_tlds_db()
	{
        $tlds_file = LIB_PATH . '/data/tlds.dat';
        if (!file_exists($tlds_file))
            throw new Zero_Utils_DomainException('TLDs data file not found：' . $tlds_file);
        $fh = fopen($tlds_file, 'r');
        if (!$fh)
            throw new Zero_Utils_DomainException('Cannot open TLDs data file：' . $tlds_file);
        $array = array();
        while ($line = fgets($fh))
            $array[trim($line, "\r\n")] = 0;
        fclose($fh);
        return $array;
	}
    static function _validate_host($feild)
    {
        $len = strlen($feild);
        if ($len == 0 || $len > kFeildMaxSize)
            return false;
        if ($feild == '-')
            return false;
        if ($len >= 2 && ($feild[0] == '-' || $feild[$len - 1] == '-'))
            return false;
        // 只对标准代码做正则匹配，忽略类似中文编码
        if (mb_check_encoding($feild, 'ASCII'))
            return preg_match('/^[a-z0-9-]+$/i', $feild);
        return true;
    }
    static function _validate_dn($feild)
    {
        $len = strlen($feild);
        if ($len <= 1 || $len > kFeildMaxSize)
            return false;
        if ($feild[0] == '-' || $feild[$len - 1] == '-')
            return false;
        // 只对标准代码做正则匹配，忽略类似中文编码
        if (mb_check_encoding($feild, 'ASCII'))
            return preg_match('/^[a-z0-9-]+$/i', $feild);
        return true;
    }


    static function _validate_tld($feild)
    {
        $key = '.' . $feild;
        $len = strlen($key);
        if ($len < kTLDMinSize || $len > kFeildMaxSize)
            return false;
        $tlds = self::load_tlds_db();
        // 效率无限接近 O(1)
        return isset($tlds[$key]) || array_key_exists($key, $tlds);
    }
    static function detect($domain_name)
    {

        if (!$domain_name || strlen($domain_name) > kDomainNameMaxSize || $domain_name[0] == '.')
            throw new Zero_Utils_DomainException('Invalid domain name1.');
        $dn_obj = new Zero_Utils_Domain($domain_name);
        $feilds = explode('.', $domain_name);
        $len = count($feilds);
        // 至少两个字段

        if ($len < 2)
            throw new Zero_Utils_DomainException('Invalid domain name2.');
        // foobar.com net.cn www.foobar
        if ($len == 2) {
            if (self::_validate_dn($feilds[0]) && self::_validate_tld($feilds[1])) {
                // foobar.com
                $dn_obj->setFeildDomainName($feilds[0]);
                $dn_obj->addFeildTopLevelDomain('.' . $feilds[1]);
                return $dn_obj;
            } else {
                // net.cn www.foobar
                throw new Zero_Utils_DomainException('Invalid domain name3.');
            }
        }

        // www.foobar.com foobar.com.cn
        if (!self::_validate_tld($feilds[$len - 1]))
            throw new Zero_Utils_DomainException('Invalid domain name4.');
        if (self::_validate_tld($feilds[$len - 2])) {
            // foobar.com.cn
            // .com
            $dn_obj->addFeildTopLevelDomain('.' . $feilds[$len - 2]);
            $host_index = 3;
        } else {
            // www.foobar.com
            $host_index = 2;
        }
        // .cn
        $dn_obj->addFeildTopLevelDomain('.' . $feilds[$len - 1]);
        // 检查域名字段
        // foobar
        if (self::_validate_dn($feilds[$len - $host_index])) {
            $dn_obj->setFeildDomainName($feilds[$len - $host_index]);
            $host_len = $len - $host_index;
        } else {
            throw new Zero_Utils_DomainException('Invalid domain name5.');
        }
        // www.foobar.com
        // 检查主机字段
        for ($i = 0; $i < $host_len; ++$i) {
            if (self::_validate_host($feilds[$i]))
                $dn_obj->addFeildHost($feilds[$i]);
            else
                throw new Zero_Utils_DomainException('Invalid domain name6.');
        }
        return $dn_obj;
    }
}
?>