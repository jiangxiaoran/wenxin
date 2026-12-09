<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 富文本白名单过滤（防 XSS）。
 * 基于 DOMDocument：只保留白名单标签与属性，链接/图片仅允许 http(s) 与站内相对路径。
 */
class HometownHtml
{
    private static $allowTags = array(
        'p' => 1, 'br' => 1, 'span' => 1, 'div' => 1, 'strong' => 1, 'b' => 1, 'em' => 1, 'i' => 1, 'u' => 1,
        'h1' => 1, 'h2' => 1, 'h3' => 1, 'h4' => 1, 'h5' => 1, 'h6' => 1, 'blockquote' => 1,
        'ul' => 1, 'ol' => 1, 'li' => 1, 'a' => 1, 'img' => 1, 'table' => 1, 'thead' => 1, 'tbody' => 1,
        'tr' => 1, 'th' => 1, 'td' => 1, 'hr' => 1, 'sub' => 1, 'sup' => 1, 'section' => 1, 'figure' => 1,
        'figcaption' => 1,
    );

    private static $allowAttrs = array(
        'href' => 1, 'src' => 1, 'alt' => 1, 'title' => 1, 'width' => 1, 'height' => 1, 'style' => 1,
        'colspan' => 1, 'rowspan' => 1, 'align' => 1,
    );

    public static function sanitize($html)
    {
        $html = trim(strval($html));
        if ($html === '')
        {
            return '';
        }
        if (!class_exists('DOMDocument'))
        {
            // 极端环境兜底：去标签
            return htmlspecialchars(strip_tags($html), ENT_QUOTES, 'UTF-8');
        }
        $doc = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__hx_root">' . $html . '</div>');
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('__hx_root');
        if (!$root)
        {
            return '';
        }
        self::cleanNode($root);

        $out = '';
        foreach ($root->childNodes as $child)
        {
            $out .= $doc->saveHTML($child);
        }
        return $out;
    }

    private static function cleanNode(DOMNode $node)
    {
        // 倒序遍历，删除节点不影响索引
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--)
        {
            $child = $node->childNodes->item($i);
            if ($child->nodeType === XML_COMMENT_NODE)
            {
                $node->removeChild($child);
                continue;
            }
            if ($child->nodeType !== XML_ELEMENT_NODE)
            {
                continue;
            }
            $tag = strtolower($child->nodeName);
            if (in_array($tag, array('script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'textarea', 'button', 'link', 'meta', 'svg', 'math'), true))
            {
                $node->removeChild($child);
                continue;
            }
            if (!isset(self::$allowTags[$tag]))
            {
                // 未知标签：保留其文本内容，去掉标签本身
                self::cleanNode($child);
                while ($child->firstChild)
                {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }
            self::cleanAttrs($child);
            self::cleanNode($child);
        }
    }

    private static function cleanAttrs(DOMElement $el)
    {
        $remove = array();
        foreach ($el->attributes as $attr)
        {
            $name = strtolower($attr->name);
            $val = trim($attr->value);
            if (!isset(self::$allowAttrs[$name]))
            {
                $remove[] = $attr->name;
                continue;
            }
            if ($name === 'href' || $name === 'src')
            {
                if (!self::safeUrl($val))
                {
                    $remove[] = $attr->name;
                }
            }
            elseif ($name === 'style')
            {
                $low = strtolower($val);
                if (strpos($low, 'expression') !== false || strpos($low, 'url(') !== false
                    || strpos($low, 'javascript') !== false || strpos($low, 'behavior') !== false)
                {
                    $remove[] = $attr->name;
                }
            }
        }
        foreach ($remove as $n)
        {
            $el->removeAttribute($n);
        }
        if (strtolower($el->nodeName) === 'a' && $el->hasAttribute('href'))
        {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    public static function safeUrl($url)
    {
        $url = trim(strval($url));
        if ($url === '')
        {
            return true;
        }
        if (preg_match('#^https?://#i', $url))
        {
            return true;
        }
        // 站内相对路径（不允许 // 协议相对地址）
        return ($url[0] === '/' && (strlen($url) < 2 || $url[1] !== '/'));
    }

    /** 纯文本字段：去标签、压空白、按字符截断 */
    public static function plain($s, $maxLen = 0)
    {
        $t = preg_replace('/\s+/u', ' ', strip_tags(strval($s)));
        $s = trim($t === null ? '' : $t); // 非法 UTF-8 时 preg_replace 返回 null
        if ($maxLen > 0 && function_exists('mb_substr') && mb_strlen($s, 'UTF-8') > $maxLen)
        {
            $s = mb_substr($s, 0, $maxLen, 'UTF-8');
        }
        return $s;
    }
}
