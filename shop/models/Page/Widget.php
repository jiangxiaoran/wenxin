<?php
/**
 * Created by PhpStorm.
 * User: yidashi
 * Date: 16/5/31
 * Time: 下午4:56
 */
class Page_Widget
{
    public $items = [];

    public $class = 'component';

    /**
     * Page_Widget constructor.
     * @param array $items
     */
    public function __construct($items = [])
    {
        $this->items = $items;
    }

    public function run()
    {
        $html = '';
        foreach ($this->items as $item){
            $html .= $this->renderComponent($item);
        }
        return $html;
    }

    /**
     * 渲染组件
     * @param $component
     * @return string
     */
    public function renderComponent($component,$isChild = false){
        if($component['component'] == 'Title'){
            return $this->renderTitle($component,$isChild);
        } elseif ($component['component'] == 'Text'){
            return $this->renderText($component,$isChild);
        } elseif ($component['component'] == 'Button'){
            return $this->renderButton($component,$isChild);
        } elseif ($component['component'] == 'Link'){
            return $this->renderLink($component,$isChild);
        } elseif ($component['component'] == 'Image'){
            return $this->renderImage($component,$isChild);
        } elseif ($component['component'] == 'Icon'){
            return $this->renderIcon($component,$isChild);
        } elseif ($component['component'] == 'Video'){
            return $this->renderVideo($component,$isChild);
        } elseif ($component['component'] == 'Flex'){
            return $this->renderFlex($component,$isChild);
        } elseif ($component['component'] == 'Row'){
            return $this->renderRow($component,$isChild);
        } elseif ($component['component'] == 'Action'){
            return $this->renderAction($component,$isChild);
        } elseif ($component['component'] == 'Navigation'){
            return $this->renderNavigation($component,$isChild);
        } elseif ($component['component'] == 'LinkNavigation'){
            return $this->renderLinkNavigation($component,$isChild);
        } elseif ( $component['component'] == 'Nav'){
            return $this->renderNav($component,$isChild);
        } elseif ( $component['component'] == 'Screen'){
            return $this->renderScreen($component,$isChild);
        } elseif ( $component['component'] == 'Container'){
            return $this->renderContainer($component,$isChild);
        } elseif ( $component['component'] == 'Footer'){
            return $this->renderFooter($component,$isChild);
        } elseif ( $component['component'] == 'Category'){
            return $this->renderCategory($component,$isChild);
        } elseif ( $component['component'] == 'Banner'){
            return $this->renderBanner($component,$isChild);
        } elseif ( $component['component'] == 'Shortcut'){
            return $this->renderShortcut($component,$isChild);
        } elseif ( $component['name'] == '模块一'){
            return $this->renderModule1($component,$isChild);
        } elseif ( $component['name'] == '模块二'){
            return $this->renderModule2($component,$isChild);
        } elseif ( $component['name'] == '模块三'){
            return $this->renderModule3($component,$isChild);
        } elseif ( $component['name'] == '模块四'){
            return $this->renderModule4($component,$isChild);
        } elseif ( $component['name'] == '模块五'){
            return $this->renderModule5($component,$isChild);
        } elseif ( $component['name'] == '模块六'){
            return $this->renderModule6($component,$isChild);
        } elseif ( $component['name'] == '模块七'){
            return $this->renderModule7($component,$isChild);
        } elseif ( $component['name'] == '模块八'){
            return $this->renderModule8($component,$isChild);
        } elseif ( $component['name'] == '模块九'){
            return $this->renderModule9($component,$isChild);
        } elseif ( $component['name'] == '模块十'){
            return $this->renderModule10($component,$isChild);
        } elseif ( $component['name'] == '模块十一'){
            return $this->renderModule11($component,$isChild);
        } elseif ( $component['name'] == '模块十二'){
            return $this->renderModule12($component,$isChild);
        } elseif ( $component['name'] == '模块十三'){
            return $this->renderModule13($component,$isChild);
        } elseif ( $component['name'] == '模块十四'){
            return $this->renderModule14($component,$isChild);
        } elseif ( $component['name'] == '模块十五'){
            return $this->renderModule15($component,$isChild);
        } elseif ( $component['name'] == '模块十六'){
            return $this->renderModule16($component,$isChild);
        } elseif ( $component['name'] == '模块十七'){
            return $this->renderModule17($component,$isChild);
        }
    }

    /**
     * 标题
     * @param $component
     * @param $isChild
     */
    public function renderTitle($component,$isChild = false){
        $style = $this->setStyle($component['style']);
        if($isChild){
            return <<<EOF
                <h3 {$this->setAttr('id',$component['id'])} {$this->setAttr('class',$component['class'])} {$this->setAttr('style',$style)}>{$component['content']['html']}</h3>
EOF;
        } else {
            return <<<EOF
            <div {$this->setAttr('id',$component['id'])} class="$this->class">
                <h3 {$this->setAttr('class',$component['class'])} {$this->setAttr('style',$style)}>{$component['content']['html']}</h3>
            </div>
EOF;
        }
    }

    /**
     * 文本
     * @param $component
     * @param $isChild
     */
    public function renderText($component,$isChild = false){
        $style = $this->setStyle($component['style']);
        if($isChild){
            return <<<EOF
            <p {$this->setAttr('class',$component['class'])} {$this->setAttr('style',$style)}>{$component['content']['html']}</p>
EOF;
        }else{
            return <<<EOF
            <div {$this->setAttr('id',$component['id'])} class="$this->class">
                <p {$this->setAttr('class',$component['class'])} {$this->setAttr('style',$style)}>{$component['content']['html']}</p>
            </div>
EOF;
        }
    }

    /**
     * 按钮
     * @param $component
     * @param $isChild
     */
    public function renderButton($component,$isChild = false){
        $style = $this->setStyle($component['style']);
        if($isChild){
            return <<<EOF
            <a {$this->setAttr('class',$component['class'])} {$this->setAttr('href',$component['content']['href'])} {$this->setAttr('title',$component['content']['title'])} {$this->setAttr('target',$component['content']['target'])} {$this->setAttr('style',$style)}>{$component['content']['html']}</a>
EOF;
        }else{
            return <<<EOF
            <div {$this->setAttr('id',$component['id'])} class="$this->class">
                <a {$this->setAttr('class',$component['class'])} {$this->setAttr('href',$component['content']['href'])} {$this->setAttr('title',$component['content']['title'])} {$this->setAttr('target',$component['content']['target'])} {$this->setAttr('style',$style)}>
                    {$component['content']['html']}
                </a>
            </div>
EOF;
        }
    }

    /**
     * 链接
     * @param $component
     * @param $isChild
     */
    public function renderLink($component,$isChild = false){
        $style = $this->setStyle($component['style']);
        if($isChild){
            return <<<EOF
            <a {$this->setAttr('class',$component['class'])} {$this->setAttr('href',$this->setUrl($component['content']['href']))} {$this->setAttr('title',$component['content']['title'])} {$this->setAttr('target',$component['content']['target'])} {$this->setAttr('style',$style)}>{$component['content']['html']}</a>
EOF;
        }else{
            return <<<EOF
            <div {$this->setAttr('id',$component['id'])} class="$this->class">
                <a {$this->setAttr('class',$component['class'])} {$this->setAttr('href',$component['content']['href'])} {$this->setAttr('title',$component['content']['title'])} {$this->setAttr('target',$component['content']['target'])} {$this->setAttr('style',$style)}>{$component['content']['html']}</a>
            </div>
EOF;
        }
    }

    /**
     * 图片
     * @param $component
     * @param $isChild
     */
    public function renderImage($component,$isChild = false){
        $style = $this->setStyle($component['style']);
        if($component['content']['target'] == "当前窗口"){
            $component['content']['target'] = "_self";
        }
        if($component['content']['target'] == "新窗口"){
            $component['content']['target'] = "_blank";
        }

        if($isChild){
            return <<<EOF
            <a {$this->setAttr('href',$component['content']['href'])} {$this->setAttr('alt',$component['content']['alt'])} {$this->setAttr('title',$component['content']['title'])} {$this->setAttr('target',$component['content']['target'])}>
                <img {$this->setAttr('class',$component['class'])} {$this->setAttr('src',$component['content']['src'])} {$this->setAttr('alt',$component['content']['alt'])} {$this->setAttr('style',$style)}/>
            </a>
EOF;
        }else{
            return <<<EOF
            <div {$this->setAttr('id',$component['id'])} class="$this->class">
                <a  {$this->setAttr('href',$component['content']['href'])} {$this->setAttr('alt',$component['content']['alt'])} {$this->setAttr('title',$component['content']['title'])} {$this->setAttr('target',$component['content']['target'])}>
                    <img {$this->setAttr('class',$component['class'])} {$this->setAttr('src',$component['content']['src'])} {$this->setAttr('alt',$component['content']['alt'])} {$this->setAttr('style',$style)} />
                </a>
            </div>
EOF;
        }
    }

    /**
     * Icon
     * @param $component
     * @param $isChild
     */
    public function renderIcon($component,$isChild = false){
        return <<<EOF
            <img {$this->setAttr('class',$component['class'])} {$this->setAttr('src',$component['content']['src'])} {$this->setAttr('alt',$component['content']['alt'])} {$this->setAttr('style',$style)}/>
EOF;
    }

    /**
     * 视频
     * @param $component
     * @param $isChild
     */
    public function renderVideo($component,$isChild = false){
        $style = $this->setStyle($component['style']);
        if( $isChild ){
            return <<<EOF
            <video controls {$this->setAttr('class',$component['class'])} {$this->setAttr('style',$style)} >
                <source {$this->setAttr('src',$component['content']['src'])} type="video/mp4">
                <source {$this->setAttr('src',$component['content']['src'])} type="video/ogg">
                您的浏览器不支持Video标签。
            </video>
EOF;
        } else {
            return <<<EOF
            <div {$this->setAttr('id',$component['id'])} class="$this->class">
                <video controls {$this->setAttr('class',$component['class'])} {$this->setAttr('style',$style)} >
                    <source {$this->setAttr('src',$component['content']['src'])} type="video/mp4">
                    <source {$this->setAttr('src',$component['content']['src'])} type="video/ogg">
                    您的浏览器不支持Video标签。
                </video>
            </div>
EOF;
        }
    }

    /**
     * 轮播图
     * @param $component
     * @param $isChild
     */
    public function renderSwiper($component,$isChild = false){
        $style = $this->setStyle($component['style']);
        if( $isChild ){
            $html = <<<EOF
            <div id="{$component['id']}" class="swiper-container {$component['class']}" {$this->setAttr('style',$style)}>
                <div class="swiper-wrapper">
EOF;
            foreach ($component['content']['items'] as $item){
                $html.=  '<div class="swiper-slide">'.$this->renderImage($item,true).'</div>';
            }
            $html .=  <<<EOF
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
EOF;
            return $html;
        }else{
            $html = <<<EOF
            <div class="$this->class">
                <div id="{$component['id']}" class="swiper-container {$component['class']}" {$this->setAttr('style',$style)}>
                    <div class="swiper-wrapper">
EOF;
                foreach ($component['content']['items'] as $item){
                    $html.=  '<div class="swiper-slide">'.$this->renderImage($item,true).'</div>';
                }
                $html .=  <<<EOF
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
EOF;
            return $html;
        }
    }

    /**
     * Row
     * @param $component
     */
    public function renderRow($component){
        $style = $this->setStyle($component['style']);
        $html = "<div class='$this->class {$component["class"]}' style='$style'>";
            foreach ($component['content']['items'] as $col){
                $html .= "<div {$this->setAttr('class',$col['class'])} {$this->setAttr('style',$this->setStyle($col['style']))} >";
                foreach ($col['content']['items'] as $item){
                    $html .= $this->renderComponent($item,true);
                }
                $html .= "</div>";
            }
        $html .= "</div>";
        return $html;
    }

    /**
     * Flex
     * @param $component
     */
    public function renderFlex($component){
        $style = $this->setStyle($component['style']);
        $html = "<div class='flex flex-between $this->class' {$this->setAttr('style',$style)}>";
        foreach ($component['content']['items'] as $item){
            $html .= $this->renderComponent($item,true);
        }
        $html .= "</div>";
        return $html;
    }

    /**
     * Action
     * @param $component
     */
    public function renderAction($component){
        $style = $this->setStyle($component['style']);
        $html = "<div {$this->setAttr('style',$style)}>";
        $html .= $this->renderComponent($component['content']['icon'],true);
        $html .= $this->renderComponent($component['content']['text'],true);
        $html .= "</div>";
        return $html;
    }

    /**
     * @param $component
     * @return mixed
     */
    public function renderNavigation($component){
        $style = $this->setStyle($component['style']);
        $html = "<ul class='nav-content $this->class {$component["class"]}' style='$style'>";
        foreach ($component['content']['items'] as $index => $item){
            $active = $index == 0 ? 'active' : '';
            $html .= "<li class='nav-item {$active}'>";
            $html .= $this->renderComponent($item,true);
            $html .= "</li>";
        }
        $html .= "</ul>";
        return $html;
    }

    /**
     * @param $component
     * @return mixed
     */
    public function renderLinkNavigation($component){
        $style = $this->setStyle($component['style']);
        $html = "<ul class='link-content $this->class {$component["class"]}' style='$style'>";
        foreach ($component['content']['items'] as $index => $item){
            $active = $index == 0 ? 'active' : '';
            $html .= "<li class='link-item {$active}'>";
            $html .= $this->renderComponent($item,true);
            $html .= "</li>";
        }
        $html .= "</ul>";
        return $html;
    }

    /**
     * Screen
     * @param $component
     * @return string
     */
    public function renderScreen($component){
        $style = $this->setStyle($component['style']);
        $html = "<div class='screen $this->class' {$this->setAttr('style',$style)}>";
        foreach ($component['content']['items'] as $item){
            $html .= $this->renderComponent($item,true);
        }
        $html .= "</div>";
        return $html;
    }

    /**
     * Container
     * @param $component
     * @return string
     */
    public function renderContainer($component){
        $style = $this->setStyle($component['style']);
        $html = "<div class='container $this->class' {$this->setAttr('style',$style)}>";
        foreach ($component['content']['items'] as $item){
            $html .= $this->renderComponent($item,true);
        }
        $html .= "</div>";
        return $html;
    }

    /**
     * Footer
     * @param $component
     * @return string
     */
    public function renderFooter($component){
        $style = $this->setStyle($component['style']);
        $html = "<div class='$this->class footer' {$this->setAttr('style',$style)}>";
        foreach ($component['content']['items'] as $item){
            $html .= $this->renderComponent($item,true);
        }
        $html .= "</div>";
        return $html;
    }

    /**
     * 网站导航
     * @param $component
     */
    public function renderNav($component){
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
            <div class="nav" {$this->setAttr('style',$style)}>
                <div class="nav-inner">
                    <div class="nav-cate">
                        <img class="icon" src="/static/local/frontend/img/goods/bars.png">
                        <span>全部商品分类</span>
                    </div>
                    <ul class="nav-list">
EOF;
                    foreach (NavService::getItems('header') as $menu ){
                        $url = Url::toRoute($menu['url'][0]);
                        $html .= <<<EOF
                        <li class="nav-item">
                            <a href="{$url}">{$menu['label']}</a>
                        </li>
EOF;
                    }
        $html .= <<<EOF
                    </ul>
                </div>
            </div>
EOF;
        return $html;
    }

    /**
     * 网站分类
     * @param $component
     */
    public function renderCategory($component){
        $category = CategoryNav::getCategoryNav(true);
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
        <div class="category" {$this->setAttr('style',$style)}>
            <div class="category-inner">
                <div class="category-nav">
                    <ul class="category-nav-list">
EOF;
                    foreach ($category as $cateKey => $cateValue){
                        $html .= <<<EOF
                        <li class="category-nav-item">
                            <span class="category-icon" style="display:none">
                                <img src="{$cateValue['icon']}">
                             </span>
EOF;
                            foreach ($cateValue['items'] as $childKey => $child){
                                $url = Url::toRoute(['/mall/product/index','cate_id' => $child['category_value']]);
                                $html .= <<<EOF
                                <a href="{$url}">
                                    <p class="category-name">{$child['category_name']}</p>
                                </a>
                                <span class="separator">/</span>
EOF;
                            }
                        $html .= <<<EOF
                        </li>
EOF;
                    }
        $html .= <<<EOF
                    </ul>
                </div>
                <div class="category-tab">
EOF;
        foreach ($category as $cateValue){
        $html .= <<<EOF
                    <div class="category-tab-panel">
                        <div class="category-sub">
                            <div class="category-sub-inner">
EOF;
                        foreach ($cateValue['items'] as $items){
                            foreach ($items['children'] as $children){
                                $url = Url::toRoute(['/mall/product/index','cate_id' => $children['category_value']]);
                                $html .= <<<EOF
                                <div class="category-sub-item">
                                    <div class="category-title">
                                        <a href="{$url}">{$children['category_name']}</a>
                                        <span>></span>
                                    </div>
                                    <ul class="category-list">
EOF;
                                    foreach ($children['children'] as $child){
                                        $url = Url::toRoute(['/mall/product/index','cate_id' => $child['category_value']]);
                                        $html .= <<<EOF
                                        <li class="category-item">
                                            <a href="{$url}">{$child['category_name']}</a>
                                        </li>
EOF;
                                    }
                                $html .= <<<EOF
                                    </ul>
                                </div>
EOF;
                            }
                        }
        $html .= <<<EOF
                            </div>
                        </div>
                    </div>
EOF;
        }
        $html .= <<<EOF
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 广告图
     * @param $component
     */
    public function renderBanner($component){
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
        <div class="banner">
            <div class="swiper-container {$component['class']}" {$this->setAttr('style',$style)}>
                <div class="swiper-wrapper">
EOF;
        foreach ($component['content']['items'] as $item){
            $html.=  '<div class="swiper-slide">'.$this->renderImage($item,true).'</div>';
        }
        $html .=  <<<EOF
                </div>
                <div class="swiper-pagination"></div>
            </div>            
        </div>
EOF;
        return $html;
    }

    /**
     * Shortcut
     * @param $component
     */
    public function renderShortcut($component){
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
        <div class="shortcut">
        <div class="member">
            <h1>HI 你好</h1>
            <div class="welcome">
                {$component['content']['member']['content']['text']['content']['html']}
            </div>
EOF;
            if( Zero_Perm::getUserId() ){
                $html .= <<<EOF
                <div class="action">
                    {$this->renderComponent($component['content']['member']['content']['register'],true)}
                    {$this->renderComponent($component['content']['member']['content']['login'],true)}
                </div>
EOF;
            } else {
                $userRow = Zero_Perm::getUserRow();
                $userName = $userRow['user_name'];
                $userAvatar = $userRow['user_avatar'];
                $html .= <<<EOF
                <div class="user">
                    <div class="user-avatar"><img src="{$userAvatar}"></div>
                    <p class="user-name">{$userName}</p>
                </div>
EOF;
            }

        $html .= <<<EOF
        </div>
        <div class="menu">
EOF;
        foreach ($component['content']['menu']['content']['items'] as $menu){
            $html .= <<<EOF
            <div class="menu-item">
                <a {$this->setAttr('href',$this->setUrl($menu['content']['href']))} {$this->setAttr('title',$menu['content']['title'])} {$this->setAttr('target',$menu['content']['target'])}>
                <div class="menu-icon">
                    {$this->renderComponent($menu['content']['icon'],true)}
                </div>
                {$this->renderComponent($menu['content']['text'],true)}
                </a>
            </div>
EOF;
        }
        $html .= <<<EOF
        </div>
        <div class="ad">
            {$this->renderComponent($component['content']['image'],true)}
        </div>
        </div>
EOF;
        return $html;
    }

    /**
     * Elevator
     * @param $component
     */
    public function renderElevator($data){
        if($data){

        }else{
            return  "";
        }
        $html = <<<EOF
        <div class="elevator">
            <div class="elevator-wrapper">
                <div class="elevator-content">
EOF;
            if( $data ){
                foreach ($data as $item){
                    $html .= $this->renderElevatorItem($item);
                }
            }

        $html .= <<<EOF
                    <div id="scrollTop" class="elevator-item scroll-top"><span>顶部</span></div>
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * ElevatorItem
     * @param $component
     */
    public function renderElevatorItem($item){
        $html = '';
        if($item['component'] == 'Title'){
            $text = strip_tags($item['content']['html']);
            $html = <<<EOF
            <div class="elevator-item" data-id="{$item['id']}">
                <span>{$text}</span>
            </div>
EOF;
        } elseif ($item['component'] == 'Flex' && $item['content']['items']) {
            $html = $this->renderElevatorItem($item['content']['items'][0]);
        } elseif ( $item['component'] == 'Row' && $item['content']['items'] && $item['content']['items'][0]['content']['items'] ){
            $html = $this->renderElevatorItem($item['content']['items'][0]['content']['items'][0]);
        } elseif (isset($item['content']['title']) && $item['content']['title'] && $item['content']['title']['content'] && $item['content']['title']['content']['html'] ){
            $text = strip_tags($item['content']['title']['content']['html']);
            $html = <<<EOF
            <div class="elevator-item" data-id="{$item['id']}">
                <span>{$text}</span>
            </div>
EOF;
        }
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule1($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $component['content']['more']['class'] = 'module-more';
        
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-1 bg-white {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>
                <div class="module-right">
                    {$this->renderComponent($component['content']['more'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="prod-content" {$this->setAttr('style',$this->setStyle($component['content']['products']['style']))}>
EOF;
            if($component['content']['products']['dataType'] && $component['content']['products']['dataType'] == 'request'){
                $component['content']['products']['content']['items'] = $this->getProduct($component['content']['products']['request']);
            }
            foreach ($component['content']['products']['content']['items'] as $product){
                $html .= <<<EOF
                    <div class="prod-item">
                        <a href="{$this->setProdUrl($product['product_id'])}">
                            <div class="prod-img">
                                <img src="{$product['product_image']}">
                            </div>
                            <p class="prod-name">{$product['product_name']}</p>
                            <p class="prod-price">
                                <span class="strong">
                                    <i class="money-unit">¥</i>{$this->setProdPrice($product['product_unit_price'])}
                                </span>
                            </p>
                        </a>
                    </div>
EOF;
            }

        $html .= <<<EOF
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */

    /**
     * 模块
     * @param $component
     */
    public function renderModule2($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $component['content']['more']['class'] = 'module-more';
        
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-2 bg-white {$component['class']} {$this->class}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>   
                <div class="module-right">
                    {$this->renderComponent($component['content']['nav'],true)}
                    {$this->renderComponent($component['content']['more'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="tab-content">
EOF;
        foreach ($component['content']['tab']['content']['items'] as $index => $products){
            $active = $index == 0 ? 'active' : '';
            $html .= <<<EOF
                    <div class="tab-item {$active}">
                        <div class="prod-content">
EOF;
                    if($products['dataType'] && $products['dataType'] == 'request'){
                        $products['content']['items'] = $this->getProduct($products['request']);
                    }
                    foreach ($products['content']['items'] as $product){
                        $html .= <<<EOF
                            <div class="prod-item">
                                <a href="{$this->setProdUrl($product['product_id'])}">
                                    <div class="prod-img">
                                        <img src="{$product['product_image']}">
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-name">{$product['product_name']}</div>
                                        <p class="prod-price">
                                            <span class="strong">
                                                <i class="money-unit">¥</i>{$this->setProdPrice($product['product_unit_price'])}
                                            </span>
                                        </p>
                                    </div>
                                </a>
                            </div>
EOF;
            }
            $html .= <<<EOF
                        </div>
                    </div>
EOF;
        }
        $html .= <<<EOF
                </div>
            </div>
        </div>
       
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule3($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $component['content']['more']['class'] = 'module-more';
        
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-3 bg-white {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>
                <div class="module-right">
                    {$this->renderComponent($component['content']['more'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="pic-content">
EOF;
        foreach ($component['content']['items'] as $pic){
            $html .= <<<EOF
                    <div class="pic-item">
                       {$this->renderComponent($pic,true)}
                    </div>
EOF;
        }

        $html .= <<<EOF
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    /**
     * 模块
     * @param $component
     */
    public function renderModule4($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $component['content']['more']['class'] = 'module-more';
        
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-4 bg-white {$component['class']} {$this->class}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>   
                <div class="module-right">
                    {$this->renderComponent($component['content']['nav'],true)}
                    {$this->renderComponent($component['content']['more'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="tab-content">
EOF;
        foreach ($component['content']['tab']['content']['items'] as $index => $stores){
            $active = $index == 0 ? 'active' : '';
            $html .= <<<EOF
                    <div class="tab-item {$active}">
                        <div class="store-content">
EOF;
                        if($stores['dataType'] && $stores['dataType'] == 'request'){
                            $stores['content']['items'] = $this->getStore($stores['request']);
                        }
                        foreach ($stores['content']['items'] as $store){
                            $html .= <<<EOF
                            <div class="store-item">
                                <a href="{$this->setStoreUrl($store['store_id'])}">                                 
                                    <div class="store-info">
                                        <div class="prod-name">{$store['store_name']}</div>
                                        <div class="store-tag">
EOF;
                if($store['isself']){
                    $html .= '<span class="bd-color-3">自营</span>';
                }
                $html .= <<<EOF
                                        </div>
                                    </div>
                                    <div class="store-logo">
                                        <img src="{$store['store_logo']}">
                                    </div>
                                </a>
                            </div>
EOF;
            }
            $html .= <<<EOF
                        </div>
                    </div>
EOF;
        }
        $html .= <<<EOF
                </div>
            </div>
        </div>
       
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule5($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $component['content']['more']['class'] = 'module-more';
        
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-5 bg-white {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>
                <div class="module-right">
                    {$this->renderComponent($component['content']['more'],true)}
                </div>
            </div>
            <div class="module-body">
                <div {$this->setAttr('id',$component['content']['group']['id'])} class="swiper-container">
                    <div class="swiper-wrapper">
EOF;
                    foreach ($component['content']['group']['content']['items'] as $products){
                        if($products['dataType'] && $products['dataType'] == 'request'){
                            $products['content']['items'] = $this->getProduct($products['request']);
                        }
                        $html .= <<<EOF
                        <div class="swiper-slide">
                            <div class="prod-content">
EOF;
                            foreach ($products['content']['items'] as $index => $product){
                                if( $index == 0 || $index == 3 ){
                                    $html .= <<<EOF
                                    <div class="prod-item big-item">
                                        <a href="{$this->setProdUrl($product['product_id'])}" target="_blank">
                                        <div class="prod-store">
                                            {$product['store_name']}
                                        </div>
                                        <div class="prod-box">
                                            <div class="prod-img">
                                                <img src="{$product['product_image']}">
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-name">{$product['product_name']}</div>
                                                    <p class="prod-price">
                                                        <span class="strong">
                                                            <i class="money-unit">¥</i>{$this->setProdPrice($product['product_unit_price'])}
                                                        </span>
                                                    </p>
                                            </div>
                                        </div>
                                        </a>
                                    </div>
EOF;
                                }else{
                                    $html .= <<<EOF
                                    <div class="prod-item small-item">
                                        <a href="{$this->setProdUrl($product['product_id'])}" target="_blank">
                                        <div class="prod-box">
                                            <div class="prod-img">
                                                <img src="{$product['product_image']}">
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-store">
                                                    {$product['store_name']}
                                                </div>
                                                <div class="prod-name">{$product['product_name']}</div>
                                                    <p class="prod-price">
                                                        <span class="strong">
                                                            <i class="money-unit">¥</i>{$this->setProdPrice($product['product_unit_price'])}
                                                        </span>
                                                    </p>
                                            </div>
                                        </div>
                                        </a>
                                    </div>
EOF;
                                }
                            }
                        $html .= <<<EOF
                            </div>
                        </div>
EOF;
                    }
        $html .= <<<EOF
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>
EOF;
        return $html;
    }
    /**
     * 模块
     * @param $component
     */
    public function renderModule6($component){
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-6 {$this->class}" {$this->setAttr('style',$style)}>
            <div class="module-body">
                <div class="flex flex-between">
                    <div class="image-wrapper">
                        {$this->renderComponent($component['content']['image'],true)}
                    </div>
                    <div class="prod-content" {$this->setAttr('style',$this->setStyle($component['content']['products']['style']))}>
                        <div {$this->setAttr('id',$component['content']['products']['id'])} class="swiper-container">
                            <div class="swiper-wrapper">
EOF;
                        if($component['content']['products']['dataType'] && $component['content']['products']['dataType'] == 'request'){
                            $component['content']['products']['content']['items'] = $this->getProduct($component['content']['products']['request']);
                        }
                        foreach ($component['content']['products']['content']['items'] as $product){
                            $html .= <<<EOF
                                <div class="swiper-slide">
                                    <div class="prod-item">
                                        <a href="{$this->setProdUrl($product['product_id'])}">
                                            <div class="prod-img">
                                                <img src="{$product['product_image']}">
                                            </div>
                                            <p class="prod-name">{$product['product_name']}</p>
                                            <p class="prod-price">
                                                <span class="strong">
                                                    <i class="money-unit">¥</i>{$this->setProdPrice($product['product_unit_price'])}
                                                </span>
                                             
                                            </p>
                                        </a>
                                    </div>
                                </div>
EOF;
                        }
        $html .= <<<EOF
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule7($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $component['content']['more']['class'] = 'module-more';
        
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-7 {$component['class']} {$this->class}" {$this->setAttr('style',$style)}>
            <div class="module-header bg-white">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>   
                <div class="module-right">
                    {$this->renderComponent($component['content']['nav'],true)}
                    {$this->renderComponent($component['content']['more'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="tab-content">
EOF;
        foreach ($component['content']['tab']['content']['items'] as $index => $products){
            $active = $index == 0 ? 'active' : '';
            $html .= <<<EOF
                    <div class="tab-item {$active}">
                        <div class="prod-content">
                            <div {$this->setAttr('id',$products['id'])} class="swiper-container">
                                <div class="swiper-wrapper">
EOF;
                                if($products['dataType'] && $products['dataType'] == 'request'){
                                    $products['content']['items'] = $this->getProduct($products['request']);
                                }
                                foreach ($products['content']['items'] as $product){
                                    $html .= <<<EOF
                                    <div class="swiper-slide">
                                        <div class="prod-item">
                                            <a href="{$this->setProdUrl($product['product_id'])}">
                                                <div class="prod-img">
                                                    <img src="{$product['product_image']}">
                                                </div>
                                                <div class="prod-info">
                                                    <div class="prod-name">{$product['product_name']}</div>
                                                    <p class="prod-price">
                                                        <span class="strong">
                                                            <i class="money-unit">¥</i>{$this->setProdPrice($product['product_unit_price'])}
                                                        </span>
                                                    </p>
                                                    <div class="prod-buy">立即抢购</div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
EOF;
            }
            $html .= <<<EOF
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            </div>
                        </div>
                    </div>
EOF;
        }
        $html .= <<<EOF
                </div>
            </div>
        </div>
       
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule8($component){
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-8 {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-body">
                <div class="prod-content" {$this->setAttr('style',$this->setStyle($component['content']['products']['style']))}>
EOF;
        if($component['content']['products']['dataType'] && $component['content']['products']['dataType'] == 'request'){
            $component['content']['products']['content']['items'] = $this->getProduct($component['content']['products']['request']);
        }
        foreach ($component['content']['products']['content']['items'] as $product){
            $html .= <<<EOF
                    <div class="prod-item">
                        <a href="{$this->setProdUrl($product['product_id'])}">
                            <div class="prod-img">
                                <img src="{$product['product_image']}">
                            </div>
                            <p class="prod-name">{$product['product_name']}</p>
                            <p class="prod-price">
                                <span class="strong">
                                    <i class="money-unit">¥</i>{$this->setProdPrice($product['product_unit_price'])}
                                </span>
                            </p>
                        </a>
                    </div>
EOF;
        }

        $html .= <<<EOF
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule9($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $component['content']['more']['class'] = 'module-more';
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-9 {$component['class']} {$this->class}" {$this->setAttr('style',$style)}>
            <div class="module-header module-header bg-white flex flex-between">
                <ul class="nav-content" {$this->setAttr('style',$this->setStyle($component['content']['nav']['style']))}>
EOF;
                foreach ($component['content']['nav']['content']['items'] as $index => $nav){
                    $active = $index == 0 ? 'active' : '';
                $html .= <<<EOF
                    <li class="nav-item {$active}">
                        {$this->renderComponent($nav['content']['title'],true)}
                        {$this->renderComponent($nav['content']['text'],true)}
                    </li>
EOF;
                }
                $html .= <<<EOF
                </ul>
            </div>
            <div class="module-body">
                <div class="tab-content">
EOF;
                foreach ($component['content']['tab']['content']['items'] as $index => $products){
                    $active = $index == 0 ? 'active' : '';
                    $html .= <<<EOF
                    <div class="tab-item {$active}">
                        <div class="prod-content">
EOF;
                        if($products['dataType'] && $products['dataType'] == 'request'){
                            $products['content']['items'] = $this->getProduct($products['request']);
                        }
                        foreach ($products['content']['items'] as $product){
                            $html .= <<<EOF
                            <div class="prod-item">
                                <a href="{$this->setProdUrl($product['product_id'])}">
                                    <div class="prod-img">
                                        <img src="{$product['product_image']}">
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-name">{$product['product_name']}</div>
                                        <p class="prod-price">
                                            <span class="strong">
                                                <i class="money-unit">¥</i>{$this->setProdPrice($product['product_unit_price'])}
                                            </span>
                                        </p>
                                    </div>
                                </a>
                            </div>
EOF;
                            }
                        $html .= <<<EOF
                        </div>
                    </div>
EOF;
                }
                $html .= <<<EOF
                </div>
            </div>
        </div>
       
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule10($component){
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-10 {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-body">
               <div class="brand">
                    <div class="brand-content">
EOF;
                    foreach ($component['content']['brand']['content']['items'] as $brand){
                        $html .= <<<EOF
                        <div class="brand-item">
                            <a href="{$this->setBrandUrl($brand['brand_id'])}">
                                <div class="brand-front">
                                    <img src="{$brand['brand_image']}">
                                </div>
                                <div class="brand-back">
                                    <div class="brand-name">{$brand['brand_name']}</div>
                                    <div class="brand-btn">点击进入</div>
                                </div>
                            </a>
                        </div>
EOF;
                    }
                    $html .= <<<EOF
                    </div>
                </div>
            </div>
        </div>
       
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule11($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $component['content']['more']['class'] = 'module-more';
        
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-11 bg-white {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>
                <div class="module-right">
                    {$this->renderComponent($component['content']['more'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="store-content" {$this->setAttr('style',$this->setStyle($component['content']['stores']['style']))}>
EOF;
        if($component['content']['stores']['dataType'] && $component['content']['stores']['dataType'] == 'request'){
            $component['content']['stores']['content']['items'] = $this->getStore($component['content']['stores']['request']);
        }
        foreach ($component['content']['stores']['content']['items'] as $store){
            $html .= <<<EOF
                    <div class="store-item">
                        <a href="{$this->setStoreUrl($store['store_id'])}">
                            <div class="store-logo">
                                <img src="{$store['store_logo']}">
                            </div>
                            <div class="store-info">
                                <p class="store-name">{$store['store_name']}</p>
                            </div>
                        </a>
                    </div>
EOF;
        }

        $html .= <<<EOF
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule12($component){
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-12 {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-body">
                <div class="image-content">
EOF;
        foreach ($component['content'] as $image){
            $html .= <<<EOF
                    <div class="image-item zoom">
                        {$this->renderComponent($image,true)}
                    </div>
EOF;
        }
        $html .= <<<EOF
                </div>               
            </div>
        </div>
       
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule13($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-13 {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                       
                    {$this->renderComponent($component['content']['title'],true)}
                </div>
                <div class="module-right">
                    {$this->renderComponent($component['content']['nav'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="left">
                    {$this->renderComponent($component['content']['left'],true)}
                </div>
                <div class="center">
                    {$this->renderComponent($component['content']['center'],true)}
                </div>
                <div class="right">
                    {$this->renderComponent($component['content']['right'],true)}
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule14($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-14 {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>
                <div class="module-right">
                    {$this->renderComponent($component['content']['nav'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="left">
                    {$this->renderComponent($component['content']['left'],true)}
                </div>
                <div class="right">
                    {$this->renderComponent($component['content']['right'],true)}
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule15($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-15 {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>
                <div class="module-right">
                    {$this->renderComponent($component['content']['nav'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="left">
                    {$this->renderComponent($component['content']['left'],true)}
                </div>
                <div class="right">
                    {$this->renderComponent($component['content']['right'],true)}
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule16($component){
        $style = $this->setStyle($component['style']);
        $component['content']['title']['class'] = 'module-title-main';
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-16 {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-header">
                <div class="module-title">
                    {$this->renderComponent($component['content']['title'],true)}
                </div>
                <div class="module-right">
                    {$this->renderComponent($component['content']['nav'],true)}
                </div>
            </div>
            <div class="module-body">
                <div class="left">
                    {$this->renderComponent($component['content']['left'],true)}
                </div>
                <div class="center">
                    {$this->renderComponent($component['content']['center'],true)}
                </div>
                <div class="right">
                    {$this->renderComponent($component['content']['right'],true)}
                </div>
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 模块
     * @param $component
     */
    public function renderModule17($component){
        $style = $this->setStyle($component['style']);
        $html = <<<EOF
        <div {$this->setAttr('id',$component['id'])} class="module module-style-17 bg-white {$this->class} {$component['class']}" {$this->setAttr('style',$style)}>
            <div class="module-body">
                {$this->renderComponent($component['content']['banner'],true)}
            </div>
        </div>
EOF;
        return $html;
    }

    /**
     * 设置属性
     * @param $attr
     * @param $value
     * @return string
     */
    public function setAttr($attr,$value){
        return $value ? $attr . '="' . $value . '"' : '';
    }

    /**
     * 设置地址
     * @param $attr
     * @param $value
     * @return string
     */
    public function setUrl($url){
        if(filter_var($url, FILTER_VALIDATE_URL)) {// 合法URL
            return $url;
        }else {// 非法URL
            return '#';
        }
    }

    /**
     * 设置商品地址
     * @param $attr
     * @param $value
     * @return string
     */
    public function setProdUrl( $id ){
        return url("Product","detail","","product_id=".$id);
    }

    /**
     * 设置商品价格
     * @param $price
     * @return string
     */
    public function setProdPrice( $price ){
        return $price;
    }

    /**
     * 设置店铺地址
     * @param $attr
     * @param $value
     * @return string
     */
    public function setStoreUrl($id){
        return url("Store","get","","store_id=".$id);
    }

    /**
     * 设置品牌地址
     * @param $attr
     * @param $value
     * @return string
     */
    public function setBrandUrl($id){
        return url("banner","get","","banner_id=".$id);
    }

    /**
     * 设置样式
     * @param $styles
     * @return string
     */
    public function setStyle($styles){
        $style = '';
        if( is_array($styles) ){
            foreach ($styles as $i => $value) {
                if($value != ''){
                    $style .= strtolower(preg_replace('/(?<=[a-z])([A-Z])/', '-$1', $i)) . ':' . $value . ';';
                }
            }
        }
        return $style;
    }

    /**
     * 获取商品
     * @param $params
     * @return array
     */
    public function getProduct($params){
        $page = $params['page'];
        $rows = $params['rows'];
        $where = [];
        $order = [];
        if($params['product_name']){
            $where['product_name:LIKE'] = '%'.$params['product_name'].'%';
        }
        if($params['category_id']){
            $category_id_row = Base_ProductCategoryModel::getInstance()->getCategoryIdByParentId($params['category_id']);
            array_push($category_id_row,$params['category_id']);
            $where['category_id'] = $category_id_row;
        }
        if($params['store_id']){
            $where['store_id'] = $params['store_id'];
        }
        if($params['brand_id']){
            $where['brand_id'] = $params['brand_id'];
        }
        $where['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的
        $where['store_is_open'] = 1;
        if($params['product_is_new']){
            $order = ['product_add_time' => 'DESC'];
        }
        $lists = Product_IndexModel::getInstance()->getLists($where, $order, $page, $rows);
        if ($lists['items']) {
            $productBaseModel = Product_BaseModel::getInstance();
            $items = $productBaseModel ->getProductInfo(array_column_unique($lists['items'], 'product_id')) ;
            if($items){
                $lists['items'] = array_values($items);
            }else{
                $lists['items'] = [] ;
            }
        }
        $data = [];
        foreach ($lists['items'] as $key => $item){
            $data[$key] = [
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'product_image' => $item['product_image'],
                'product_unit_price' => $item['product_unit_price'],
                'product_market_price' => $item['product_market_price'],
                'store_id' => $item['store_id'],
                'store_name' => $item['store_name']
            ];
        }
        return $data;
    }

    /**
     * 获取店铺
     * @param $params
     * @return array
     */
    public function getStore($params){
        $page = $params['page'];
        $rows = $params['rows'];
        $where = [];
        $order = [''];
        if($params['store_name']){
            $where['store_name:LIKE'] = '%'.$params['store_name'].'%';
        }
        if($params['store_is_selfsupport']){
            $where['store_is_selfsupport'] = $params['store_is_selfsupport'];
        }
        if($params['store_grade_id']){
            $where['store_grade_id'] = $params['store_grade_id'];
        }
        $where['store_is_open'] = 1;
        if($params['store_is_new']){
            $order = ['store_time' => 'DESC'];
        }
        $lists = Store_BaseModel::getInstance()->getLists($where, $order, $page, $rows);
        $data = [];
        foreach ($lists['items'] as $key => $item){
            $data[$key] = [
                'store_id' => $item['store_id'],
                'store_name' => $item['store_name'],
                'store_logo' => $item['store_logo']
            ];
        }
        return $data;
    }

    /**
     * 获取品牌
     * @param $params
     * @return array
     */
    public function getBanner($params){
        $data = [];
        return $data;
    }

    //设置脚本
    public function setScript($component){
        if( $component['name'] == '模块三' || $component['name'] == '模块四' ) {
            return <<<EOF
            <script>
//                $(function() {
//                    new Swiper('#' + '{$component['content']['products']['id']}', {
//                        slidesPerView: 4,
//                        navigation: {
//                            nextEl: '.swiper-button-next',
//                            prevEl: '.swiper-button-prev',
//                        },
//                    });
//                })
//                
            </script>
EOF;
        }
    }
}