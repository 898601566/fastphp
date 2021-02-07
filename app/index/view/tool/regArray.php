<div class="layui-card">
  <div class="layui-card-header"><h3>正则表达式处理PHP数组</h3></div>
  <div class="layui-card-body">
    <form action="<?php echo url('regArray') ?>" method="post" class="layui-form " style="max-width: 800px">
      <div class="layui-form-item">
        <label class="layui-form-label">pattern_str</label>
        <div class="layui-input-block">
          <input type="text" name="pattern_str" required placeholder="" autocomplete="off"
                 value="<?php echo htmlspecialchars($pattern_str) ?>" class="layui-input">
        </div>
      </div>
      <div class="layui-form-item">
        <label class="layui-form-label">replace_str</label>
        <div class="layui-input-block">
          <input type="text" name="replace_str" required placeholder="" autocomplete="off"
                 value='<?php echo htmlspecialchars($replace_str) ?>' class="layui-input">
        </div>
      </div>
      <div class="layui-form-item layui-form-text">
        <label class="layui-form-label">source</label>
        <div class="layui-input-block">
          <textarea name="source" class="layui-textarea" rows="10"><?php echo $source ?></textarea>
        </div>
      </div>
      <div class="layui-form-item">
        <div class="layui-input-block">
          <button class="layui-btn" lay-submit type="submit">提交</button>
          <button type="reset" class="layui-btn layui-btn-primary">重置</button>
        </div>
      </div>
    </form>
    <form class="layui-form" style="max-width: 800px">
      <div class="layui-form-item layui-form-text">
        <label class="layui-form-label">result</label>
        <div class="layui-input-block">
          <textarea class="layui-textarea" rows="10"><?php echo $result ?></textarea>
        </div>
      </div>
    </form>
  </div>
</div>
