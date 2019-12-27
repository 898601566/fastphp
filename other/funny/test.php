
<?php

header("Content-type:text/html;charset=utf-8");
$source_arr = [
    'th.html' => file_get_contents("new/th.html"),
    'td.html' => file_get_contents("new/td.html"),
//    'form.html'=>file_get_contents("form.html"),
];
$replace_arr = [
    'IBU+服务顾问' => 'IBU+服务顾问',
    '产值达成率' => '产值达成率',
    '产值得分' => '产值得分',
    '自有A类客户接待达成率' => '自有A类客户接待达成率',
    '自有A类客户接待占比得分' => '自有A类客户接待占比得分',
    '自有A类客户接待占比' => '自有A类客户接待占比',
    '自有A类客户贡献占比' => '自有A类客户贡献占比',
    '自有A类客户贡献占比达成率' => '自有A类客户贡献占比达成率',
    '自有A类客户贡献占比得分' => '自有A类客户贡献占比得分',
    'A类客户占比变化（仅参考）' => 'A类客户占比变化（仅参考）',
    'A类占比得分（满分）' => 'A类占比得分（满分）',
    '点赞得分（满分）' => '点赞得分（满分）',
    '接待自有A类客户' => '接待自有A类客户',
    '到店自有A类客户数' => '到店自有A类客户数',
    '接待自有A类客户产值' => '接待自有A类客户产值',
    '客户经理个人结算产值' => '客户经理个人结算产值',
    '总得分' => '总得分',
];
foreach ($source_arr as $new_file => $source)
{
    $content = "";
    foreach ($replace_arr as $key => $value)
    {
        $content .= str_replace([
                    '$name',
                    '$key'], [
                    $value,
                    $key], $source) . "\n";
    }
//    $result = file_put_contents("new/" . $new_file, $content);
    $result = file_put_contents('new/new_' . $new_file, $content);
}
echo htmlentities($content);
echo <<<EOF
<script src="https://cdn.bootcss.com/jquery/3.3.1/jquery.js"></script>
<script src="https://cdn.bootcss.com/layer/3.1.0/layer.js"></script>
6666
<script>
layer.msg(666);
</script>
EOF
?>