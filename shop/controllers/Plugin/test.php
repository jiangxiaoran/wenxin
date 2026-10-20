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
	public function getStoreActivityItmeData($store_id, $activity_type_id = array(), $SsE1t = array())
	{
		if (!$activity_type_id) {
			$activity_type_id = array(StateCode::ACTIVITY_TYPE_BARGAIN, StateCode::ACTIVITY_TYPE_GIFT, StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT, StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE, StateCode::ACTIVITY_TYPE_VOUCHER, StateCode::ACTIVITY_TYPE_DIY_PACKAGE, StateCode::ACTIVITY_TYPE_REDUCTION);
		}
		$activity_data = array();
		$activity_data["activity_info"] = array();
		$activity_info = array();
		$column_row = array();
		$column_row["activity_type_id"] = $activity_type_id;
		$column_row["store_id"] = $store_id;
		$column_row["activity_state"] = array(StateCode::ACTIVITY_STATE_WAITING, StateCode::ACTIVITY_STATE_NORMAL);
		$store_activity_row = $this->storeActivityBaseModel->fixActivityData($this->storeActivityBaseModel->find($column_row, array("activity_order" => "ASC")));
		if ($store_activity_row) {
			$dRFOR = Zero_Utils_Array::map($store_activity_row, "activity_id", "activity_name", "activity_state");
			if (isset($dRFOR[StateCode::ACTIVITY_STATE_NORMAL])) {
				foreach ($store_activity_row as $key => $activity_row) {
					$activity_info[$activity_row["store_id"]][$key] = $activity_row;
				}
			}
		}
		$activity_data["activity_info"] = $activity_info;
		return $activity_data;
	}
	public function getCartInfo($store_rows, $activity_data = array())
	{
		$productItemModel = Product_ItemModel::getInstance();
		$eU8fd = array();
		$B2tPV = array();
		$vqKns = array();
		$Y1_C3 = array();
		foreach ($store_rows as $store_id => $store_row) {
			if (isset($activity_data["activity_info"][$store_id])) {
				$store_activity_row = $activity_data["activity_info"][$store_id];
				foreach ($store_activity_row as $key => $activity_row) {
					if (StateCode::ACTIVITY_TYPE_VOUCHER == $activity_row["activity_type_id"]) {
						unset($store_activity_row[$key]);
					}
				}
				$activity_item_rows = array_column_unique($store_row["items"], "activity_item_id");
				$item_rows = array();
				foreach ($store_row["items"] as $item_index => $item_row) {
					if ($item_row["cart_select"]) {
						$item_rows[] = $item_row["item_id"];
					}
				}
				$store_row["bargains"] = array();
				$store_row["bargainDiv"] = array();
				$item_data = array();
				$item_ids = array();
				foreach ($store_activity_row as $key => $activity_row) {
					if (isset($activity_row["activity_rule"]["requirement"]["buy"]["item"])) {
						$item_ids = array_merge($item_ids, (array) $activity_row["activity_rule"]["requirement"]["buy"]["item"]);
					}
				}
				if ($item_ids) {
					$item_data = $productItemModel->get($item_ids);
				}
				$store_row["bargains"] = array();
				$store_row["bargainDiv"] = array();
				foreach ($store_activity_row as $key => $activity_row) {
					$requirement_row = (array) @$activity_row["activity_rule"]["requirement"];
					$rule_row = (array) @$activity_row["activity_rule"]["rule"];
					$discount_row = (array) @$activity_row["activity_rule"]["discount"];
					if (StateCode::ACTIVITY_TYPE_GIFT == $activity_row["activity_type_id"]) {
						if (isset($item_rows[0]["item"]) && !Zero_Utils_Array::isAssoc($item_rows[0]["item"])) {
							foreach ($item_rows as $eBV6g => $l7JuJ) {
								$item_rows[$eBV6g]["item"] = array_fill_keys($l7JuJ["item"], 0.0);
							}
						}
						$activity_row["activity_rule"]["rule"] = $item_rows;
					} else {
						if (StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT == $activity_row["activity_type_id"]) {
							$Rcli7 = array();
							foreach ($discount_row as $discount) {
								$Rcli7[$discount["item_id"]] = $discount["price"];
							}
							foreach ($store_row["items"] as $l2JSi => $item_row) {
								if (array_key_exists($item_row["item_id"], $Rcli7) && $item_row["cart_select"]) {
									$store_row["items"][$l2JSi]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT);
									$store_row["items"][$l2JSi]["discount_sale_money"] = $item_row["item_sale_price"] - min($Rcli7[$item_row["item_id"]], $item_row["item_sale_price"]);
									$store_row["items"][$l2JSi]["item_sale_price"] = min($Rcli7[$item_row["item_id"]], $item_row["item_sale_price"]);
									$store_row["items"][$l2JSi]["item_discount_amount"] = $item_row["item_discount_amount"] + $store_row["items"][$l2JSi]["discount_sale_money"] * $item_row["cart_quantity"];
									$store_row["items"][$l2JSi]["pulse_discount"] = $activity_row;
								}
							}
							continue;
						}
					}
					$krCFc = array();
					$feGrd = 0;
					$N_9Fa = 100000;
					$NeHvn = 0;
					$product_row_id = array();
					$item_row_id = array();
					if (isset($dHbdt["buy"]["item"])) {
						foreach ($dHbdt["buy"]["item"] as $item_id) {
							$item_row_id[] = $item_id;
							if (isset($item_data[$item_id]["product_id"]) && !in_array($item_data[$item_id]["product_id"], $product_row_id)) {
								$product_row_id[] = $item_data[$item_id]["product_id"];
							}
						}
					}
					if (count($product_row_id) == 0 && isset($dHbdt["buy"]["item"]) && count($dHbdt["buy"]["item"]) == 0) {
						$XiilV = 0.0;
						foreach ($store_row["items"] as $item_index => $item_row) {
							if ($item_row["cart_select"] && 1 == $item_row["cart_type"]) {
								$XiilV = $XiilV + $item_row["item_sale_price"] * $item_row["cart_quantity"];
							}
						}
					} else {
						foreach ($store_row["items"] as $item_row) {
							if ($item_row["cart_select"] && in_array($item_row["item_id"], @$dHbdt["buy"]["item"])) {
								$feGrd += $item_row["item_sale_price"] * $item_row["cart_quantity"];
							}
						}
					}
					foreach ($item_rows as $l7JuJ) {
						if (count($product_row_id) == 0 && count($dHbdt["buy"]["item"]) == 0) {
							if ($XiilV >= $l7JuJ["total"]) {
								$krCFc = $krCFc + (array) $l7JuJ["item"];
								if (StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]) {
									$NeHvn = $l7JuJ["max_num"] ? $l7JuJ["max_num"] : $NeHvn;
								} else {
									$N_9Fa = $l7JuJ["max_num"] ? $l7JuJ["max_num"] : $N_9Fa;
								}
							}
						} else {
							if ($feGrd >= $l7JuJ["total"]) {
								$krCFc = $krCFc + (array) $l7JuJ["item"];
								if (StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]) {
									$NeHvn = $l7JuJ["max_num"] ? $l7JuJ["max_num"] : $NeHvn;
								} else {
									$N_9Fa = $l7JuJ["max_num"] ? $l7JuJ["max_num"] : $N_9Fa;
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
						$lnIPw["actId"] = $key;
						$lnIPw["actName"] = $activity_row["activity_title"];
						$lnIPw["bargainId"] = sprintf("8888888_0_bargain_%d_per_1_sale", $key);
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
					$ouAH5 = count($product_row_id) == 1;
					if (StateCode::ACTIVITY_TYPE_BARGAIN == $activity_row["activity_type_id"]) {
						$NNjqs = 0;
						$SROcM = 0;
						$l2JSi = 0;
						while ($l2JSi < count($store_row["items"])) {
							if (array_key_exists($store_row["items"][$l2JSi]["item_id"], $krCFc) && $store_row["items"][$l2JSi]["activity_id"] == $key) {
								$SROcM = $SROcM + $store_row["items"][$l2JSi]["cart_quantity"];
							}
							$l2JSi++;
						}
						$l2JSi = 0;
						while ($l2JSi < count($store_row["items"])) {
							$item_row = $store_row["items"][$l2JSi];
							if (array_key_exists($item_row["item_id"], $krCFc) && $item_row["activity_id"] == $key) {
								$NNjqs = $NNjqs + $item_row["cart_quantity"];
								if (@$lnIPw["maxnum"] >= $NNjqs) {
									$Dx1pW = min(isset($B_Kqr[$item_row["item_id"]]["item_sale_price"]) && $B_Kqr[$item_row["item_id"]]["item_sale_price"] ? $B_Kqr[$item_row["item_id"]]["item_sale_price"] : 1000000000, $item_row["item_sale_price"]);
									$store_row["items"][$l2JSi]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_BARGAIN);
									$store_row["items"][$l2JSi]["item_sale_price"] = $Dx1pW;
									$store_row["items"][$l2JSi]["buy_limit"] = $lnIPw["maxnum"] - $SROcM;
									if ($ouAH5) {
										$zUv2e = array();
										if ($item_row["activity_item_id"] && in_array($item_row["activity_item_id"], $item_rows)) {
											$store_row["items"][$l2JSi]["show_sub"] = true;
											$zUv2e = $store_row["items"][$l2JSi];
											array_splice($store_row["items"], $l2JSi, 1);
											$l2JSi--;
											$B2tPV[$item_row["activity_item_id"]] = $item_row["item_id"];
											$eU8fd[$item_row["activity_item_id"]]["pulse_bargains_cart"][] = $zUv2e;
										}
									}
								}
							}
							$l2JSi++;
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
							foreach ($dHbdt["buy"]["item"] as $Y9B0I) {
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
							$l2JSi = 0;
							while ($l2JSi < count($store_row["items"])) {
								if (array_key_exists($store_row["items"][$l2JSi]["item_id"], $krCFc) && $store_row["items"][$l2JSi]["activity_id"] == $key) {
									$SROcM = $SROcM + $store_row["items"][$l2JSi]["cart_quantity"];
								}
								$l2JSi++;
							}
							$l2JSi = 0;
							while ($l2JSi < count($store_row["items"])) {
								$item_row = $store_row["items"][$l2JSi];
								if (array_key_exists($item_row["item_id"], $krCFc) && $item_row["activity_id"] == $key) {
									$NNjqs = $NNjqs + $item_row["cart_quantity"];
									if (@$lnIPw["maxnum"] >= $NNjqs) {
										$Dx1pW = 0;
										$store_row["items"][$l2JSi]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_GIFT);
										$store_row["items"][$l2JSi]["item_sale_price"] = $Dx1pW;
										$store_row["items"][$l2JSi]["buy_limit"] = $lnIPw["maxnum"] - $SROcM;
										if ($ouAH5) {
											$zUv2e = array();
											if ($item_row["activity_item_id"] && in_array($item_row["activity_item_id"], $item_rows)) {
												$store_row["items"][$l2JSi]["show_sub"] = true;
												$store_row["items"][$l2JSi]["actId"] = $key;
												if (count($B_Kqr) > 1) {
													$store_row["items"][$l2JSi]["selectable"] = true;
													$store_row["items"][$l2JSi]["selecInfo"] = array_values($B_Kqr);
												}
												$zUv2e = $store_row["items"][$l2JSi];
												array_splice($store_row["items"], $l2JSi, 1);
												$l2JSi--;
												$Y1_C3[$item_row["activity_item_id"]] = $item_row["item_id"];
												$vqKns[$item_row["activity_item_id"]]["pulse_gift_cart"][] = $zUv2e;
											}
										} else {
											$NNjqs = $NNjqs - $item_row["cart_quantity"];
											array_splice($store_row["items"], $l2JSi, 1);
											$l2JSi--;
											$lnIPw["num"] = $lnIPw["num"] + $item_row["cart_quantity"];
											$lnIPw["cart_quantity"] = $lnIPw["num"];
											$lnIPw["product_id"] = $item_row["product_id"];
											$lnIPw["product_name"] = $item_row["product_name"];
											$lnIPw["product_item_name"] = $item_row["product_item_name"];
											$lnIPw["product_image"] = $item_row["product_image"];
											$lnIPw["price"] = $item_row["item_sale_price"];
											$lnIPw["subtotal"] = 0;
											$lnIPw["cart_select"] = 2;
											$lnIPw["product_brief"] = @$item_row["product_tips"];
										}
									}
								}
								$l2JSi++;
							}
							if ($ouAH5) {
								$l2JSi = 0;
								while ($l2JSi < count($store_row["items"])) {
									$item_row = $store_row["items"][$l2JSi];
									if (@$lnIPw["maxnum"] > $NNjqs && in_array($item_row["item_id"], $item_row_id) && !$item_row["activity_id"]) {
										if (!isset($Y1_C3[$item_row["item_id"]])) {
											$zUv2e = array();
											$E4334 = $lnIPw["item_id"];
											$zUv2e = $lnIPw;
											$zUv2e["show_sub"] = true;
											$zUv2e["actId"] = $key;
											$zUv2e["activity_item_id"] = $item_row["item_id"];
											$zUv2e["item_sale_price"] = 0;
											$zUv2e["cart_quantity"] = 1;
											$zUv2e["num"] = 1;
											if (count($B_Kqr) > 1) {
												$zUv2e["selectable"] = true;
												$zUv2e["selecInfo"] = array_values($B_Kqr);
											}
											$NNjqs = $NNjqs + 1;
											$Y1_C3[$item_row["item_id"]] = $E4334;
											$vqKns[$item_row["item_id"]]["pulse_gift_cart"][] = $zUv2e;
										}
									}
									$l2JSi++;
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
									$cBS8E["actId"] = $key;
									$cBS8E["actName"] = $activity_row["activity_title"];
									$cBS8E["reduceMoneySingle"] = $NeHvn;
									$cBS8E["sel_status"] = 2;
									$cBS8E["times"] = 1;
									$cBS8E["reduceMoney"] = $cBS8E["reduceMoneySingle"] * $cBS8E["times"];
									if ($ouAH5) {
										foreach ($dHbdt["buy"]["item"] as $Y9B0I) {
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
				foreach ($store_row["items"] as $l2JSi => $i1wlt) {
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
					if (in_array($i1wlt["item_id"], $activity_item_rows)) {
						$i1wlt["del_confirm"] = "该商品参与了优惠活动，删除后有可能无法获得优惠商品，确定删除吗？";
					}
					$i1wlt["subtotal"] = $i1wlt["item_sale_price"] * $i1wlt["cart_quantity"];
					$store_row["items"][$l2JSi] = $i1wlt;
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