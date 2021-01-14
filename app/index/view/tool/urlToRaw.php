<h1>urlToRaw,适用doclever参数导入</h1>
<h2>source</h2>
<form action="<?php echo url('UrlToRaw') ?>" method="post">
    <div class="form-group">
    <textarea name="encode" cols="180" rows="15" class="form-control">
<?php echo $encode ?></textarea>
    </div>
    <button class="pull-right btn btn-default" type="submit" style=" width:60px;">执行</button>
</form>
<h2>result</h2>
<textarea cols="180" rows="15" class="form-control">
 <?php echo $raw_str ?>
</textarea>
<table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>参数</th>
          <th>实例</th>
<!--          <th>注释</th>-->
        </tr>
      </thead>
      <tbody>
      <?php foreach ($print_arr as $key => $value) { ?>
        <tr>
          <th scope="row"><?php echo $key; ?></th>
          <td><?php echo !empty($value[0])?htmlentities($value[0]):''; ?></td>
          <td><?php echo !empty($value[1])?htmlentities($value[1]):''; ?></td>
<!--          <td>--><?php //echo $raw_str; ?><!--</td>-->
        </tr>
      <?php } ?>
      </tbody>
    </table>
