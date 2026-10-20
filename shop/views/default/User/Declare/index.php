<script src="<?= $this->js('bootstrap/jquery.min')?> " type="text/javascript"></script>
<script src="<?= $this->js('bootstrap/bootstrap.min')?> " type="text/javascript"></script>
<script src="<?= $this->js('bootstrap/bootstrap-select.min')?> " type="text/javascript"></script>

<link rel="stylesheet" type="text/css" href="<?=$this->css('bootstrap/bootstrap.min', true)?>" />
<link rel="stylesheet" type="text/css" href="<?=$this->css('bootstrap/bootstrap-select.min', true)?>" />

    <div class="form-group">
        <label class="col-sm-1 control-label">生肖:</label>
        <div class="col-sm-8">
            <select id="usertype" name="zodiac[]" class="selectpicker form-control" multiple title="请选择"  >
                <option value="2">牛</option>
                <option value="4">兔</option>
                <option value="6">蛇</option>
                <option value="8">羊</option>
                <option value="10">猴</option>
                <option value="12">猪</option>
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-default">提交按钮</button>



<script src="<?= $this->js('bootstrap/bootstrap.min')?> " type="text/javascript"></script>
<script src="<?= $this->js('bootstrap/bootstrap-select.min')?> " type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function (){

        $(".selectpicker").selectpicker();

    })
</script>

