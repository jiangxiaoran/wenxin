<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container">
	<div class="main-content">

		<div class="wrapper page">
			<p>&nbsp;</p>
			<div class="cf">
				<div class="grid-wrap">
					<table id="grid">
					</table>
					<div id="page"></div>
				</div>

			</div>
		</div>

	</div>
</div>


<?php
if (isset($data['plugin_rows']))
{
	foreach ($data['plugin_rows'] as $key => $plugin_row)
	{
		$data['plugin_rows'][$key]['id'] = $data['plugin_rows'][$key]['plugin_id'];

		if (isset($data[$plugin_row['plugin_id']]))
		{
			$data['plugin_rows'][$key]['plugin_state'] = intval($data[$plugin_row['plugin_id']]['config_value']);
		}
		else
		{
			$data['plugin_rows'][$key]['plugin_state'] = 0;
		}
	}
}
?>
<script type="text/javascript">
    var plugin_data = <?= encode_json(isset($data['plugin_rows']) ? $data['plugin_rows'] : array()) ?>;
</script>
<script type="text/javascript" src="<?=$this->js('controllers/plugin_list')?>" charset="utf-8"></script>