<?php
class Plugin_Activity implements Zero_Plugin_Interface
{
	public $storeActivityBaseModel = null;
	public $baseActivityTypeModel = null;
	public $storeActivityItemModel = null;
	function __construct()
	{
		$this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();
		$this->baseActivityTypeModel = Base_ActivityTypeModel::getInstance();
		$this->storeActivityItemModel = Store_ActivityItemModel::getInstance();
		Zero_Plugin_Manager::getInstance()->register("store_activity_item_data", $this, "getStoreActivityItmeData");
		Zero_Plugin_Manager::getInstance()->register("deal_single_activity_item_data", $this, "delSingleActivity");
		Zero_Plugin_Manager::getInstance()->registerFilter("activity_cart_info", $this, "getCartInfo");
		Zero_Plugin_Manager::getInstance()->registerFilter("activity_item_price", $this, "calActivityItemPrice");
	}
	public static function desc()
	{
		return __("活动插件.");
	}
	public static function isBuildIn()
	{
		return false;
	}
	public static function isAllowDisabled()
	{
		return true;
	}
	function test8($data = array())
	{
		$data[] = 8;
		return $data;
	}
	public function delSingleActivity($i1wlt)
	{	
		$activity_row = $this->storeActivityBaseModel->getOne($i1wlt["activity_id"]);
		if (StateCode::ACTIVITY_TYPE_GROUPBOOKING == $activity_row["activity_type_id"]) {
			if ($i1wlt["item_id"] == $activity_row["activity_rule"]["item_id"]) {
				$lu0Ag = Store_ActivityBaseModel::getGroupbookingPrice($activity_row);
				$i1wlt["activity_id"] = $activity_row["activity_id"];
				$i1wlt["activity_type_id"] = $activity_row["activity_type_id"];
				$i1wlt["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_GROUPBOOKING);
				$i1wlt["discount_sale_money"] = $i1wlt["item_sale_price"] - min($lu0Ag, $i1wlt["item_sale_price"]);
				$i1wlt["item_sale_price"] = min($lu0Ag, $i1wlt["item_sale_price"]);
				$i1wlt["item_discount_amount"] = $i1wlt["item_discount_amount"] + $i1wlt["discount_sale_money"] * $i1wlt["cart_quantity"];
				$i1wlt["pulse_groupbooking"] = $activity_row;
			}
		}
		if (StateCode::ACTIVITY_TYPE_CUTPRICE == $activity_row["activity_type_id"]) {

			var_dump(2);die;
			$pmqZk = i("ac_id", 0);
			$DOR8Z = Activity_CutpriceModel::getInstance()->getOne($pmqZk);
			if ($DOR8Z && $DOR8Z["user_id"] == Zero_Perm::getUserId()) {
				$IzZTZ = $DOR8Z["ac_sale_price"];
				$i1wlt["activity_id"] = $activity_row["activity_id"];
				$i1wlt["activity_type_id"] = $activity_row["activity_type_id"];
				$i1wlt["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_CUTPRICE);
				$i1wlt["discount_sale_money"] = $i1wlt["item_sale_price"] - min($IzZTZ, $i1wlt["item_sale_price"]);
				$i1wlt["item_sale_price"] = min($IzZTZ, $i1wlt["item_sale_price"]);
				$i1wlt["item_discount_amount"] = $i1wlt["item_discount_amount"] + $i1wlt["discount_sale_money"] * $i1wlt["cart_quantity"];
				$i1wlt["pulse_cutprice"] = $activity_row;
			}
		}
		return $i1wlt;
	}
	public function getStoreActivityItmeData($md2KR, $SyRi7 = array(), $SsE1t = array())
	{
		if (!$SyRi7) {
			$SyRi7 = array(StateCode::ACTIVITY_TYPE_BARGAIN, StateCode::ACTIVITY_TYPE_GIFT, StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT, StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE, StateCode::ACTIVITY_TYPE_VOUCHER, StateCode::ACTIVITY_TYPE_DIY_PACKAGE, StateCode::ACTIVITY_TYPE_REDUCTION);
		}
		$activity_data = array();
		$activity_data["activity_info"] = array();
		$lzR7U = array();
		$olm9x = array();
		$olm9x["activity_type_id"] = $SyRi7;
		$olm9x["store_id"] = $md2KR;
		$olm9x["activity_state"] = array(StateCode::ACTIVITY_STATE_WAITING, StateCode::ACTIVITY_STATE_NORMAL);
		$activity_rows = $this->storeActivityBaseModel->fixActivityData($this->storeActivityBaseModel->find($olm9x, array("activity_order" => "ASC")));
		if ($activity_rows) {
			$dRFOR = Zero_Utils_Array::map($activity_rows, "activity_id", "activity_name", "activity_state");
			if (isset($dRFOR[StateCode::ACTIVITY_STATE_NORMAL])) {
				foreach ($activity_rows as $activity_id => $activity_row) {
					$lzR7U[$activity_row["store_id"]][$activity_id] = $activity_row;
				}
			}
		}
		$activity_data["activity_info"] = $lzR7U;
		return $activity_data;
	}
	public function getCartInfo($store_rows, $activity_data = array())
	{
		$Product_ItemModel = Product_ItemModel::getInstance();
		$eU8fd = array();
		$B2tPV = array();
		$vqKns = array();
		$Y1_C3 = array();
		foreach ($store_rows as $store_id => $store_row) {
			if (isset($activity_data["activity_info"][$store_id])) {
				$activity_rows = $activity_data["activity_info"][$store_id];
				foreach ($activity_rows as $activity_id => $activity_row) {
					if (StateCode::ACTIVITY_TYPE_VOUCHER == $activity_row["activity_type_id"]) {
						unset($activity_rows[$activity_id]);
					}
				}
				$activity_item_row_id = array_column_unique($store_row["items"], "activity_item_id");
				$item_rows = array();
				foreach ($store_row["items"] as $key => $value) {
					if ($value["cart_select"]) {
						$item_rows[] = $value["item_id"];
					}
				}
				$store_row["bargains"] = array();
				$store_row["bargainDiv"] = array();
				$item_data = array();
				$item_row_id = array();
				foreach ($activity_rows as $activity_id => $activity_row) {
					if (isset($activity_row["activity_rule"]["requirement"]["buy"]["item"])) {
						$item_row_id = array_merge($item_row_id, (array) $activity_row["activity_rule"]["requirement"]["buy"]["item"]);
					}
				}
				if ($item_row_id) {
					$item_data = $Product_ItemModel->get($item_row_id);
				}
				$store_row["bargains"] = array();
				$store_row["bargainDiv"] = array();
				foreach ($activity_rows as $activity_id => $activity_row) {
					$requirement_row = (array) @$activity_row["activity_rule"]["requirement"];
					$rule_row = (array) @$activity_row["activity_rule"]["rule"];
					$discount_row = (array) @$activity_row["activity_rule"]["discount"];
					if (StateCode::ACTIVITY_TYPE_GIFT == $activity_row["activity_type_id"]) {
						if (isset($rule_row[0]["item"]) && !Zero_Utils_Array::isAssoc($rule_row[0]["item"])) {
							foreach ($rule_row as $rule_index => $rule_item) {
								$rule_row[$rule_index]["item"] = array_fill_keys($rule_item["item"], 0.0);
							}
						}
						$activity_row["activity_rule"]["rule"] = $rule_row;
					} else {
						if (StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT == $activity_row["activity_type_id"]) {
							$price_row = array();
							foreach ($discount_row as $discount_item) {
								$price_row[$discount_item["item_id"]] = $discount_item["price"];
							}
							foreach ($store_row["items"] as $key => $value) {
								if (array_key_exists($value["item_id"], $price_row) && $value["cart_select"]) {
									$store_row["items"][$key]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT);

									$store_row["items"][$key]["show_typerule"] = '满'.$requirement_row['buy']['subtotal'].'件，每件享受单价'.$price_row[$value["item_id"]].'元';

									if( $value['cart_quantity'] >= $requirement_row['buy']['subtotal'] ){
										$store_row["items"][$key]["item_sale_price"] = min($price_row[$value["item_id"]], $value["item_sale_price"]);
									} 
									$store_row["items"][$key]["discount_sale_money"] = $value["item_sale_price"] - $store_row["items"][$key]["item_sale_price"];
									
									$store_row["items"][$key]["item_discount_amount"] = $value["item_discount_amount"] + $store_row["items"][$key]["discount_sale_money"] * $value["cart_quantity"];
									$store_row["items"][$key]["pulse_discount"] = $activity_row;
								}
							}
							continue;
						}
					}
					$krCFc = array();
					$feGrd = 0;
					$N_9Fa = 100000;
					$NeHvn = 0;
					$QYXkn = array();
					$VMX1s = array();
					if (isset($requirement_row["buy"]["item"])) {
						foreach ($requirement_row["buy"]["item"] as $ncKUq) {
							$VMX1s[] = $ncKUq;
							if (isset($item_data[$ncKUq]["product_id"]) && !in_array($item_data[$ncKUq]["product_id"], $QYXkn)) {
								$QYXkn[] = $item_data[$ncKUq]["product_id"];
							}
						}
					}
					if (count($QYXkn) == 0 && isset($requirement_row["buy"]["item"]) && count($requirement_row["buy"]["item"]) == 0) {
						$XiilV = 0.0;
						foreach ($store_row["items"] as $key => $value) {
							if ($value["cart_select"] && 1 == $value["cart_type"]) {
								$XiilV = $XiilV + $value["item_sale_price"] * $value["cart_quantity"];
							}
						}
					} else {
						foreach ($store_row["items"] as $value) {
							if ($value["cart_select"] && in_array($value["item_id"], @$requirement_row["buy"]["item"])) {
								$feGrd += $value["item_sale_price"] * $value["cart_quantity"];
							}
						}
					}
					foreach ($rule_row as $rule_item) {
						if (count($QYXkn) == 0 && count($requirement_row["buy"]["item"]) == 0) {
							if ($XiilV >= $rule_item["total"]) {
								$krCFc = $krCFc + (array) $rule_item["item"];
								if (StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]) {
									$NeHvn = $rule_item["max_num"] ? $rule_item["max_num"] : $NeHvn;
								} else {
									$N_9Fa = $rule_item["max_num"] ? $rule_item["max_num"] : $N_9Fa;
								}
							}
						} else {
							if ($feGrd >= $rule_item["total"]) {
								$krCFc = $krCFc + (array) $rule_item["item"];
								if (StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]) {
									$NeHvn = $rule_item["max_num"] ? $rule_item["max_num"] : $NeHvn;
								} else {
									$N_9Fa = $rule_item["max_num"] ? $rule_item["max_num"] : $N_9Fa;
								}
							}
						}
					}
					$nXh9B = array();
					$lnIPw = array();
					$O1NyD = array();
					$B_Kqr = array();
					if ($krCFc) {
						$AMBM9 = Product_BaseModel::getInstance();
						$O1NyD = $AMBM9->getProductItem(array_keys($krCFc));
						foreach ($O1NyD as $i1wlt) {
							$yASIC = array();
							$yASIC["product_image"] = $i1wlt["product_image"];
							$yASIC["product_name"] = $i1wlt["product_name"];
							$yASIC["product_item_name"] = $i1wlt["product_item_name"];
							$yASIC["product_id"] = $i1wlt["item_id"];
							$yASIC["item_id"] = $i1wlt["item_id"];
							$yASIC["item_sale_price"] = $krCFc[$i1wlt["item_id"]];
							$yASIC["product_tips"] = $i1wlt["product_tips"];
							$B_Kqr[$i1wlt["item_id"]] = $yASIC;
							$yASIC["transport_type_id"] = $i1wlt["transport_type_id"];
						}
						$HO8yg = min($krCFc);
						$tzs5N = max($krCFc);
						$nXh9B = array();
						$nXh9B["actId"] = $activity_row["activity_id"];
						$nXh9B["item_sale_priceRange"] = $HO8yg == $tzs5N ? $tzs5N : sprintf("%f ~ %f", $HO8yg, $tzs5N);
						$nXh9B["item_sale_price"] = $HO8yg;
						$lnIPw = array();
						$lnIPw["actId"] = $activity_id;
						$lnIPw["actName"] = $activity_row["activity_title"];
						$lnIPw["bargainId"] = sprintf("8888888_0_bargain_%d_per_1_sale", $activity_id);
						$lnIPw["checked"] = false;
						$lnIPw["maxnum"] = max(1, $N_9Fa);
						$lnIPw["num"] = 0;
						$lnIPw["item_sale_price"] = $HO8yg;
						$lnIPw["product_id"] = $yASIC["product_id"];
						$lnIPw["item_id"] = $yASIC["item_id"];
						$lnIPw["product_name"] = $yASIC["product_name"];
						$lnIPw["product_item_name"] = $yASIC["product_item_name"];
						$lnIPw["product_image"] = @$yASIC["product_image"];
						$lnIPw["product_url"] = url("Product", "detail", null, '', array("item_id" => $lnIPw["item_id"]));
						$lnIPw["price"] = $yASIC["item_sale_price"];
						$lnIPw["subtotal"] = $HO8yg * $lnIPw["num"];
						$lnIPw["cart_select"] = 2;
						$lnIPw["cart_quantity"] = 1;
						$lnIPw["product_brief"] = $yASIC["product_tips"];
						$lnIPw["transport_type_id"] = $yASIC["transport_type_id"];
						if (count($B_Kqr) > 1) {
							$lnIPw["selectable"] = true;
							$lnIPw["selecInfo"] = array_values($B_Kqr);
							$lnIPw["bargain_name"] = $activity_row["activity_name"];
						} else {
							$lnIPw["selectable"] = false;
						}
					}
					$ouAH5 = count($QYXkn) == 1;
					if (StateCode::ACTIVITY_TYPE_BARGAIN == $activity_row["activity_type_id"]) {
						$NNjqs = 0;
						$SROcM = 0;
						$key = 0;
						while ($key < count($store_row["items"])) {
							if (array_key_exists($store_row["items"][$key]["item_id"], $krCFc) && $store_row["items"][$key]["activity_id"] == $activity_id) {
								$SROcM = $SROcM + $store_row["items"][$key]["cart_quantity"];
							}
							$key++;
						}
						$key = 0;
						while ($key < count($store_row["items"])) {
							$value = $store_row["items"][$key];
							if (array_key_exists($value["item_id"], $krCFc) && $value["activity_id"] == $activity_id) {
								$NNjqs = $NNjqs + $value["cart_quantity"];
								if (@$lnIPw["maxnum"] >= $NNjqs) {
									$Dx1pW = min(isset($B_Kqr[$value["item_id"]]["item_sale_price"]) && $B_Kqr[$value["item_id"]]["item_sale_price"] ? $B_Kqr[$value["item_id"]]["item_sale_price"] : 1000000000, $value["item_sale_price"]);
									$store_row["items"][$key]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_BARGAIN);
									$store_row["items"][$key]["item_sale_price"] = $Dx1pW;
									$store_row["items"][$key]["buy_limit"] = $lnIPw["maxnum"] - $SROcM;
									if ($ouAH5) {
										$zUv2e = array();
										if ($value["activity_item_id"] && in_array($value["activity_item_id"], $item_rows)) {
											$store_row["items"][$key]["show_sub"] = true;
											$zUv2e = $store_row["items"][$key];
											array_splice($store_row["items"], $key, 1);
											$key--;
											$B2tPV[$value["activity_item_id"]] = $value["item_id"];
											$eU8fd[$value["activity_item_id"]]["pulse_bargains_cart"][] = $zUv2e;
										}
									}
								}
							}
							$key++;
						}
						$lnIPw["num"] = max(0, @$lnIPw["maxnum"] - $NNjqs);
						$lnIPw["cart_quantity"] = $lnIPw["num"];
						if ($ouAH5) {
							if (@$lnIPw["maxnum"] > $NNjqs) {
								if (count($B_Kqr) > 1) {
									$lnIPw["selecInfo"] = array_values($B_Kqr);
								}
							} else {
								$lnIPw = array();
							}
							foreach ($requirement_row["buy"]["item"] as $Y9B0I) {
								$lnIPw["activity_item_id"] = $Y9B0I;
								$eU8fd[$Y9B0I]["pulse_bargains"][] = $lnIPw;
							}
						} else {
							if (@$lnIPw["maxnum"] > $NNjqs) {
								if ($nXh9B) {
									if (count($B_Kqr) > 1) {
										$nXh9B["selecInfo"] = array_values($B_Kqr);
									}
									$store_row["bargainDiv"][] = $nXh9B;
								}
								if ($lnIPw) {
									$store_row["bargains"][] = $lnIPw;
								}
							}
						}
					} else {
						if (StateCode::ACTIVITY_TYPE_GIFT == $activity_row["activity_type_id"]) {
							$NNjqs = 0;
							$SROcM = 0;
							$key = 0;
							while ($key < count($store_row["items"])) {
								if (array_key_exists($store_row["items"][$key]["item_id"], $krCFc) && $store_row["items"][$key]["activity_id"] == $activity_id) {
									$SROcM = $SROcM + $store_row["items"][$key]["cart_quantity"];
								}
								$key++;
							}
							$key = 0;
							while ($key < count($store_row["items"])) {
								$value = $store_row["items"][$key];
								if (array_key_exists($value["item_id"], $krCFc) && $value["activity_id"] == $activity_id) {
									$NNjqs = $NNjqs + $value["cart_quantity"];
									if (@$lnIPw["maxnum"] >= $NNjqs) {
										$Dx1pW = 0;
										$store_row["items"][$key]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_GIFT);
										$store_row["items"][$key]["item_sale_price"] = $Dx1pW;
										$store_row["items"][$key]["buy_limit"] = $lnIPw["maxnum"] - $SROcM;
										if ($ouAH5) {
											$zUv2e = array();
											if ($value["activity_item_id"] && in_array($value["activity_item_id"], $item_rows)) {
												$store_row["items"][$key]["show_sub"] = true;
												$store_row["items"][$key]["actId"] = $activity_id;
												if (count($B_Kqr) > 1) {
													$store_row["items"][$key]["selectable"] = true;
													$store_row["items"][$key]["selecInfo"] = array_values($B_Kqr);
												}
												$zUv2e = $store_row["items"][$key];
												array_splice($store_row["items"], $key, 1);
												$key--;
												$Y1_C3[$value["activity_item_id"]] = $value["item_id"];
												$vqKns[$value["activity_item_id"]]["pulse_gift_cart"][] = $zUv2e;
											}
										} else {
											$NNjqs = $NNjqs - $value["cart_quantity"];
											array_splice($store_row["items"], $key, 1);
											$key--;
											$lnIPw["num"] = $lnIPw["num"] + $value["cart_quantity"];
											$lnIPw["cart_quantity"] = $lnIPw["num"];
											$lnIPw["product_id"] = $value["product_id"];
											$lnIPw["product_name"] = $value["product_name"];
											$lnIPw["product_item_name"] = $value["product_item_name"];
											$lnIPw["product_image"] = $value["product_image"];
											$lnIPw["price"] = $value["item_sale_price"];
											$lnIPw["subtotal"] = 0;
											$lnIPw["cart_select"] = 2;
											$lnIPw["product_brief"] = @$value["product_tips"];
										}
									}
								}
								$key++;
							}
							if ($ouAH5) {
								$key = 0;
								while ($key < count($store_row["items"])) {
									$value = $store_row["items"][$key];
									if (@$lnIPw["maxnum"] > $NNjqs && in_array($value["item_id"], $VMX1s) && !$value["activity_id"]) {
										if (!isset($Y1_C3[$value["item_id"]])) {
											$zUv2e = array();
											$E4334 = $lnIPw["item_id"];
											$zUv2e = $lnIPw;
											$zUv2e["show_sub"] = true;
											$zUv2e["actId"] = $activity_id;
											$zUv2e["activity_item_id"] = $value["item_id"];
											$zUv2e["item_sale_price"] = 0;
											$zUv2e["cart_quantity"] = 1;
											$zUv2e["num"] = 1;
											if (count($B_Kqr) > 1) {
												$zUv2e["selectable"] = true;
												$zUv2e["selecInfo"] = array_values($B_Kqr);
											}
											$NNjqs = $NNjqs + 1;
											$Y1_C3[$value["item_id"]] = $E4334;
											$vqKns[$value["item_id"]]["pulse_gift_cart"][] = $zUv2e;
										}
									}
									$key++;
								}
							}
							if (!$ouAH5) {
								if (@$lnIPw["maxnum"] > $NNjqs) {
									if ((array) @$nXh9B) {
										if (count($B_Kqr) > 1) {
											$nXh9B["selecInfo"] = array_values($B_Kqr);
										}
										$store_row["giftsDiv"][] = (array) @$nXh9B;
									}
									if ((array) @$lnIPw) {
										$lnIPw["num"] = max(1, $lnIPw["num"]);
										$lnIPw["cart_quantity"] = $lnIPw["num"];
										$lnIPw["item_key"] = @$lnIPw["maxnum"] - $NNjqs;
										$lnIPw["maxDropdownOption"] = (array) (@$lnIPw["maxnum"] - $NNjqs);
										$store_row["activitys"]["gift"][] = $lnIPw;
									}
								}
							}
						} else {
							if (StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE != $activity_row["activity_type_id"]) {
								if (StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]) {
									$cBS8E = array();
									$cBS8E["actId"] = $activity_id;
									$cBS8E["actName"] = $activity_row["activity_title"];
									$cBS8E["reduceMoneySingle"] = $NeHvn;
									$cBS8E["sel_status"] = 2;
									$cBS8E["times"] = 1;
									$cBS8E["reduceMoney"] = $cBS8E["reduceMoneySingle"] * $cBS8E["times"];
									if ($ouAH5) {
										foreach ($requirement_row["buy"]["item"] as $Y9B0I) {
											$cBS8E["activity_item_id"] = $Y9B0I;
											$eWH6Y[$Y9B0I]["pulse_reduction"][] = $cBS8E;
											break;
										}
									} else {
										if ($cBS8E["reduceMoney"] > 0) {
											$store_row["activitys"]["reduction"][] = $cBS8E;
										}
									}
								} else {
									if (StateCode::ACTIVITY_TYPE_DIY_PACKAGE != $activity_row["activity_type_id"]) {
										if (StateCode::ACTIVITY_TYPE_VOUCHER == $activity_row["activity_type_id"]) {
											$store_row["activitys"]["voucher"][] = $activity_row;
										}
									}
								}
							}
						}
					}
				}
				foreach ($store_row["items"] as $key => $i1wlt) {
					$i1wlt["pulse_gift"] = array();
					$i1wlt["pulse_reduction"] = array();
					$i1wlt["pulse_bargains"] = array();
					if (!$i1wlt["activity_id"] && isset($eU8fd[$i1wlt["item_id"]])) {
						if (isset($B2tPV[$i1wlt["item_id"]]) && $B2tPV[$i1wlt["item_id"]]) {
							$i1wlt["pulse_bargains_cart"] = $eU8fd[$i1wlt["item_id"]]["pulse_bargains_cart"];
						}
						$i1wlt["pulse_bargains"] = $eU8fd[$i1wlt["item_id"]]["pulse_bargains"];
					}
					if (!$i1wlt["activity_id"] && isset($vqKns[$i1wlt["item_id"]])) {
						if (isset($Y1_C3[$i1wlt["item_id"]]) && $Y1_C3[$i1wlt["item_id"]]) {
							$i1wlt["pulse_gift_cart"] = $vqKns[$i1wlt["item_id"]]["pulse_gift_cart"];
						} else {
							fb("\$item_row[pulse_gift_cart]");
							fb($vqKns);
							$i1wlt["pulse_gift_cart"] = $vqKns[$i1wlt["item_id"]]["pulse_gift_cart"];
						}
					}
					if (isset($eWH6Y[$i1wlt["item_id"]])) {
						$i1wlt["pulse_reduction"] = $eWH6Y[$i1wlt["item_id"]]["pulse_reduction"];
					}
					if (in_array($i1wlt["item_id"], $activity_item_row_id)) {
						$i1wlt["del_confirm"] = "该商品参与了优惠活动，删除后有可能无法获得优惠商品，确定删除吗？";
					}
					$i1wlt["subtotal"] = $i1wlt["item_sale_price"] * $i1wlt["cart_quantity"];
					$store_row["items"][$key] = $i1wlt;
				}
				$store_rows[$store_id] = $store_row;
			}
		}
		return $store_rows;
	}
	public function calActivityItemPrice($i1wlt, $cpCl7 = array())
	{
		return $i1wlt;
	}
}