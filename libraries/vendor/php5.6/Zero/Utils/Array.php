<?php
class Zero_Utils_Array
{
    public static function getValue($array, $key, $default = null)
    {
        if ($key instanceof \Closure) {
            return $key($array, $default);
        }

        if (is_array($key)) {
            $lastKey = array_pop($key);
            foreach ($key as $keyPart) {
                $array = static::getValue($array, $keyPart);
            }
            $key = $lastKey;
        }

        if (is_array($array) && (isset($array[$key]) || array_key_exists($key, $array)) ) {
            return $array[$key];
        }

        if (($pos = strrpos($key, '.')) !== false) {
            $array = static::getValue($array, substr($key, 0, $pos), $default);
            $key = substr($key, $pos + 1);
        }

        if (is_object($array)) {
            return $array->$key;
        } elseif (is_array($array)) {
            return (isset($array[$key]) || array_key_exists($key, $array)) ? $array[$key] : $default;
        } else {
            return $default;
        }
    }

    static public function getColumn($array, $name, $keepKeys = true)
    {
        $result = array();
        if ($keepKeys) {
            foreach ($array as $k => $element) {
                $result[$k] = static::getValue($element, $name);
            }
        } else {
            foreach ($array as $element) {
                $result[] = static::getValue($element, $name);
            }
        }

        return $result;
    }
    static public function map($array, $from, $to, $group = null)
    {
        $result = array();
        foreach ($array as $element) {
            $key = static::getValue($element, $from);
            $value = static::getValue($element, $to);
            if ($group !== null) {
                $result[static::getValue($element, $group)][$key] = $value;
            } else {
                $result[$key] = $value;
            }
        }

        return $result;
    }
    static public function isAssociative($array, $allStrings = true)
    {
        if (!is_array($array) || empty($array)) {
            return false;
        }

        if ($allStrings) {
            foreach ($array as $key => $value) {
                if (!is_string($key)) {
                    return false;
                }
            }
            return true;
        } else {
            foreach ($array as $key => $value) {
                if (is_string($key)) {
                    return true;
                }
            }
            return false;
        }
    }
    static public function isIndexed($array, $consecutive = false)
    {
        if (!is_array($array)) {
            return false;
        }

        if (empty($array)) {
            return true;
        }

        if ($consecutive) {
            return array_keys($array) === range(0, count($array) - 1);
        } else {
            foreach ($array as $key => $value) {
                if (!is_int($key)) {
                    return false;
                }
            }
            return true;
        }
    }
    static public function isAssoc(array $array)
    {
        $keys = array_keys($array);
        return array_keys($keys) !== $keys;
    }
    static public function isMultiple(array $array)
    {
        if(count($array) == count($array,1))
            return false;
        else
            return true;
    }
    public static function sortRecursive($array)
    {
        foreach ($array as &$value) {
            if (is_array($value)) {
                $value = static::sortRecursive($value);
            }
        }
        if (static::isAssoc($array)) {
            ksort($array);
        } else {
            sort($array);
        }
        return $array;
    }
    static public function where($array,  $callback)
    {
        return array_filter($array, $callback, ARRAY_FILTER_USE_BOTH);
    }


    static public function leftjoin($rows, $join, $field = NULL)
    {	
    	
        $data = array();
        foreach ($rows as $key => $row ) {
            if($field == null)$field='id';
            $id = $row[$field];
            if (isset($join[$id]))
            {
                $data[$key] = $rows[$key] + $join[$id];
            }
            else
                $data[$key] = $rows[$key];
        }

        return $data;
    }


    static public function data2arr($tree, $rootId = 0, $level = 0)
    {	
    
        foreach($tree as $leaf) {

            if($leaf['id'] == $rootId) {
                echo str_repeat('    ', $level) . $leaf['id'] . ' ' . $leaf['name'] . '<br/>';
                foreach($tree as $l) {
                    if($l['id'] == $leaf['id']) {
                        Zero_Utils_Array::data2arr($tree, $leaf['id'], $level + 1);
                        break;
                    }
                }
            }
        }

    }



    static public function arr2tree($tree, $rootId = 0, $children = 'sub', $prefix = '')
    {
        $data = array();
        foreach($tree as $leaf) {

            if($leaf[$prefix . 'parent_id'] == $rootId) {
                foreach($tree as $subleaf) {
                    if($subleaf[$prefix . 'parent_id'] == $leaf[$prefix . 'id']) {

                        $leaf[$children] = Zero_Utils_Array::arr2tree($tree, $leaf[$prefix . 'id'],$children,$prefix);
                        break;
                    }
                }
                $data[] = $leaf;
            }
        }

        return $data;
    }

    

    static public function tree2html($tree, $prefix = 'menu_', $root=false)
    {

        echo $root ? '<ul id="main-menu" class="main-menu">' : '<ul>';

        foreach ($tree as $k=>$leaf)
        {
            echo '<li class="' . $leaf['menu_class'] . '">';
            // echo '<li class="opened">';

            echo sprintf('<a tabid="%s" tabtxt="%s" %s href="%s" >', $leaf[$prefix . 'id'], $leaf[$prefix . 'name'], $leaf[$prefix . 'rel'] ?  'rel="' . $leaf[$prefix . 'rel'] . '"' : '',  sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=e&menu_id=%s&%s', Zero_Registry::get('url'), $leaf['menu_url_mdu'], $leaf['menu_url_ctl'], $leaf['menu_url_met'], $leaf['menu_id'], $leaf['menu_url_parem']));

            echo $leaf[$prefix . 'icon'] ? '<svg class="icon" aria-hidden="true"><use xlink:href="#' . $leaf[$prefix . 'icon'] . '"></use></svg>' : '';
            echo '<span class="title">' . $leaf[$prefix . 'name'] . '</span>';


            echo $leaf[$prefix . 'bubble'] ? '<span class="label label-pink pull-right hidden-collapsed">' . $leaf[$prefix . 'bubble'] . '</span>' : '';


            echo '</a>';

            if (!empty($leaf['children']))
            {
                tree2html($leaf['children'], $prefix, false);
            }

            echo '</li>';
        }

        echo '</ul>';
    }
}
?>