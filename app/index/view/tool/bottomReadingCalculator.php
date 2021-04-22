<div class="layui-card">
    <div class="layui-card-header"><h3>抄底计算器</h3></div>
    <div class="layui-card-body">
        <form action="<?php echo url('bottomReadingCalculator') ?>" method="post" class="layui-form "
              style="max-width: 800px">
            <div class="layui-form-item">
                <label class="layui-form-label">基数</label>
                <div class="layui-input-block">
                    <input type="text" name="base" required lay-verify="required" placeholder="请输入基数"
                           style="width: 200px" autocomplete="off" class="layui-input"
                           value="<?php echo $param['base'] ?>">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">比率</label>
                <div class="layui-input-block">
                    <input type="text" name="rate" required lay-verify="required" placeholder="请输入比率"
                           style="width: 200px" autocomplete="off" class="layui-input" value="<?php echo
                    $param['rate'] ?>">
                </div>
            </div>
            <div class="layui-form-item">
                <div class="layui-input-block">
                    <button class="layui-btn" lay-submit type="submit">提交</button>
                    <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                </div>
            </div>
        </form>
        <div class="layui-card-body">
            <table class="layui-table">
                <colgroup>
                    <col width="200">
                    <col width="200">
                    <col width="200">
                    <col>
                </colgroup>
                <thead>
                <tr>
                    <th>基数</th>
                    <th>比例</th>
                    <th>结果</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($ret as $key => $value) { ?>
                    <tr>
                        <td><?php echo $value['base'] ?></td>
                        <td><?php echo $value['rate'] ?></td>
                        <td><?php echo $value['res'] ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(function () {
        layui.use('form', function () {
            var form = layui.form;

        })
        layui.use('element', function () {
            var element = layui.element;

            //…
        });
    })
</script>
