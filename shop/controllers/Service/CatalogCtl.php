<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * ctl=Service_Catalog&met=categories|items|item&typ=json
 */
class Service_CatalogCtl extends PlatformController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        require_once ROOT_PATH . '/shop/modules/service/lib/ServiceBootstrap.php';
        ServiceBootstrap::load();
    }

    public function categories()
    {
        try
        {
            $rows = ServiceCatalogService::listCategories(true);
            $tree = ServiceCatalogService::categoryTree(true);
            return $this->render('default', array(
                'items' => $rows,
                'tree'  => $tree,
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function items()
    {
        try
        {
            $categoryId = i('category_id', 0);
            $keyword = trim(s('keyword', ''));
            $includeChildren = i('include_children', 1);
            $filters = array(
                'on_sale_only'     => 1,
                'limit'            => 200,
                'include_children' => $includeChildren ? 1 : 0,
            );
            if ($categoryId > 0)
            {
                $filters['category_id'] = $categoryId;
            }
            if ($keyword !== '')
            {
                $filters['keyword'] = $keyword;
            }
            $rows = ServiceCatalogService::listItems($filters);
            $items = array();
            foreach ($rows as $r)
            {
                $items[] = ServiceCatalogService::formatItemPublic($r);
            }
            return $this->render('default', array(
                'items'       => $items,
                'category_id' => $categoryId,
                'keyword'     => $keyword,
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function item()
    {
        try
        {
            $id = i('id', i('service_id', 0));
            $row = ServiceCatalogService::getItem($id, true);
            if (!$row)
            {
                return $this->render('default', array(), __('服务不存在或未上架'), 250);
            }
            return $this->render('default', ServiceCatalogService::formatItemPublic($row), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }
}
