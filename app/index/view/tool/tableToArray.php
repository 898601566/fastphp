
<h1>创建表语句转换为数组</h1>
<form action="<?php echo url('tableToArray') ?>" method="post" class="layui-form">
  <div class="layui-form-item layui-form-text">
    <label class="layui-form-label">source</label>
    <div class="layui-input-block">
    <textarea name="source" cols="180" rows="15" class="form-control">
<?php echo $source ?></textarea>
    </div>
  </div>
  <button class="pull-right btn btn-default" type="submit" style=" width:60px;">执行</button>
</form>
<form class="layui-form">
  <div class="layui-form-item layui-form-text">
    <label class="layui-form-label">result</label>
    <div class="layui-input-block">
<textarea cols="180" rows="15" cols="120" class="form-control">
 <?php echo $result ?>
</textarea>
    </div>
  </div>
</form>

