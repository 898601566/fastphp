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
                    <th>黄金分割率</th>
                    <th>黄金分割结果</th>
                    <th>黄金分割结果1(除1.191)</th>
                    <th>黄金分割结果2(除1.236)</th>
                    <th>黄金分割结果3(除1.382)</th>
                    <th>比率指数结果</th>
                    <th>买入(u)</th>
                    <th>卖出u</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($ret as $key => $value) { ?>
                    <tr>
                        <td><?php echo $value['fib_rate'] ?></td>
                        <td><?php echo $value['fib_res'] ?></td>
                        <td><?php echo round($value['fib_res'] / 1.191, 5) ?></td>
                        <td><?php echo round($value['fib_res'] / 1.236, 5) ?></td>
                        <td><?php echo round($value['fib_res'] / 1.382, 5) ?></td>
                        <td><?php echo $value['base'] ?></td>
                        <td><?php echo ($key + 1) * 25 ?></td>
                        <td><?php echo (($key + 1) * 25 < 100) ? 1 : 2 ?></td>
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
