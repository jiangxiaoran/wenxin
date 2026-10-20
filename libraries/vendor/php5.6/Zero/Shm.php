<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Shm
{
    public $shmId;
    public $shmMod;
    public function Shm()
    {
        if (get_sys() == SYSTEM_WIN)
        {
            if (function_exists ('shmop_open'))
            {
                $this->shmMod = 'shmop';
            }
            else
            {
                $this->shmMod = 'none';
                $this->shmId = false;
            }
        }
        else{
            if (function_exists ('shm_attach'))
            {
                $this->shmMod = 'sysv';
            }
            elseif (function_exists ('shmop_open'))
            {
                $this->shmMod = 'shmop';
            }
            else
            {
                $this->shmMod = 'none';
                $this->shmId = false;
            }
        }

        if ('sysv' == $this->shmMod)
        {
            $this->shmId = shm_attach(ftok(__FILE__, 't'), SHM_SIZE, 420);
        }
        elseif ('shmop' == $this->shmMod)
        {
            // if no "sysv" module installed, function "ftok())" is unavailiable.
            if (function_exists('ftok'))
            {
                $this->shmId = shmop_open(ftok(__FILE__, 't'), 'c', 420, SHM_SIZE);
            }
            else
            {
                $this->shmId = shmop_open(SHM_KEY, 'c', 420, SHM_SIZE);
            }
        }

        return NULL;
    }
    public function set($key, $value)
    {
        if ('sysv' == $this->shmMod)
        {
            return shm_put_var($this->shmId, $key, $value);
        }
        elseif ('shmop' == $this->shmMod)
        {
            $curr = shmop_read($this->shmId, 0, shmop_size($this->shmId));
            $i  = strpos($value, "\0");

            if (false === $i )
            {
            }
            else
            {
                $curr = substr($curr, 0, $i );
            }

            $curr = $curr ? unserialize($curr) : array();

            $curr[$key] = $value;
            $curr = serialize($curr) . "\0";

            return shmop_write($this->shmId, $curr, 0);
        }
        else
        {
            return false;
        }
    }
    public function get($key)
    {

        if ('sysv' == $this->shmMod)
        {
            return shm_get_var($this->shmId, $key);
        }
        elseif ('shmop' == $this->shmMod)
        {
            $curr = shmop_read($this->shmId, 0, shmop_size($this->shmId));

            $i  = strpos($value, "\0");

            if (false === $i )
            {
            }
            else
            {
                $curr = substr($curr, 0, $i );
            }

            $curr = $curr ? unserialize($curr) : array ();

            return $curr[$key];
        }
        else
        {
            return false;
        }
    }
    public function remove($key)
    {
        if ('sysv' == $this->shmMod)
        {
            return @(shm_remove_var($this->shmId, $key));
        }
        elseif ('shmop' == $this->shmMod)
        {
            $curr = shmop_read($this->shmId, 0, shmop_size($this->shmId));

            $i  = strpos($value, "\0");

            if (false === $i )
            {
            }
            else
            {
                $curr = substr($curr, 0, $i );
            }

            $curr = $curr ? unserialize ($curr) : array ();

            unset($curr[$key]);

            $curr = serialize($curr) . "\0";

            return shmop_write($this->shmId, $curr, 0);
        }
        else
            return false;
    }
    public function detach()
    {
        if ('sysv' == $this->shmMod)
            return shm_detach($this->shmId);
        elseif ('shmop' == $this->shmMod)
            return shmop_close($this->shmId);
        else
            return false;
    }
    public function destroy()
    {
        if ('sysv' == $this->shmMod)
            return shm_remove($this->shmId);
        elseif ('shmop' == $this->shmMod)
            return shmop_delete ($this->shmId);
        else
            return false;
    }
}
?>