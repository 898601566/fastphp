<?php

namespace app\index\controller;

use common\Http;
use fastphp\base\Config;
use fastphp\base\Controller;
use fastphp\base\Request;
use Helper\StringHelper;

class Tool extends Controller
{
    /**
     * 转化url,让doclever可以使用
     * @param string $source
     */
    public function urlToRaw()
    {
        $key_map_value = [];
        $source = Request::instance()->post('source', '');
        $result = urldecode($source);
        $print_arr = [];
        $raw_arr = [];
        $url = '';
        if ($result) {
            $raw_arr = explode('&', $result);
            //参数是数组的
            $arr_name_map_value = [];
            foreach ($raw_arr as $key => $value) {
                //找到问号,除去url
                if (!empty($value) && strpos($value, '?') !== FALSE) {
                    list($url, $value) = explode('?', $value);
                    $raw_arr[$key] = $value;
                }
                //祛除空数值的参数名
                if (!empty($value) && $value[strlen($value) - 1] === "=") {
                    unset($raw_arr[$key]);
                    continue;
                }
                //祛除回车
                $raw_arr[$key] = trim($raw_arr[$key], '\n');
                //提取参数是数组的
                $pos = strpos($value, '[]');
                if ($pos) {
                    unset($raw_arr[$key]);
                    $temp = substr($value, 0, $pos);
                    $temp = [$temp, explode("=", $value)[1]];
                    $arr_name_map_value[] = $temp;
                } else {
                    $print_arr[] = explode("=", urldecode($value));
                }
            }
            //参数是数组的,顺序key
            $arr_name_count = [];
            //导入参数数组
            foreach ($arr_name_map_value as $key => $value) {
                if (empty($arr_name_count[$value[0]])) {
                    $arr_name_count[$value[0]] = 0;
                }
                $raw_arr[] = sprintf('%s[%s]=%s', $value[0], $arr_name_count[$value[0]], $value[1]);
                $print_arr[] = [sprintf('%s[%s]', $value[0], $arr_name_count[$value[0]]), urldecode($value[1])];
                $arr_name_count[$value[0]]++;
            }
        }
        $result = implode('&', $raw_arr);
        $this->assign('source', $source);
        $this->assign('result', !empty($url) ? sprintf("%s?%s", $url, $result) : $result);
        $this->assign('print_arr', $print_arr);
        $html = $this->render();
        $this->sendHtml($html);
    }

    /**
     * 解构表创建语句
     */
    public function deconstructCreateTable()
    {
        $source = Request::instance()->post('source', '');
        $pattern_str = '.*`(\w+)`\s(.*?)[\s\(].*(\n)';
        $replace_str = '$1,$2$3';
        $str = preg_replace("/(.*CREATE.*)/", '', $source);
        $str = preg_replace("/(.*ENGINE.*)/", '', $str);
        $str = preg_replace("/(.*KEY.*)/", '', $str);
        $ret = [];
        $comment_arr = array_filter(explode("\n", $str));
        $str = preg_replace("/{$pattern_str}/", '$1,$2$3', $str);
        $field_type_arr = array_filter(explode("\n", $str));
        $field_key_str = $field_map_str = $hyperf_request_str = $hyperf_responce_str = $query_str = '';
        foreach ($comment_arr as $key => $value) {
            $field_type_arr[$key] = explode(",", $field_type_arr[$key]);
            $field = $field_type_arr[$key][0];
            $type = $field_type_arr[$key][1];
            $php_type = StringHelper::sqlTypeToPhpType($type);

            $value = strstr($value, 'COMMENT');
            $comment = preg_replace("/.*'(.*)'.*/", '$1', $value);
            $comment = !empty($comment) ? $comment : $field;

            //example
            switch ($php_type) {
                case 'string':
                    if (in_array($field, ['created_at', 'updated_at'])) {
                        $example = date("Y-m-d H:i:s");
                    } else {
                        $example = $comment;
                    }
                    break;
                case 'float':
                    $example = 1.0;
                    break;
                case 'int':
                    $example = 1;
                    break;
            }

            $ret[$key] = [
                'field' => $field,
                'type' => $type,
                'php_type' => $php_type,
                'comment' => $comment,
            ];
            $field_key_str .= "'$field'=>'$field'\n";
            $field_map_str .= "'$field'=>'$comment'\n";
            if (FALSE == in_array($field, ['created_at', 'updated_at'])) {
                $hyperf_request_str .= " * @RequestParam(n=\"{$field}\",t=\"{$php_type}\",d=\"{$comment}\",e=\"{$example}\",r=true)\n";
            }
            $hyperf_responce_str .= " * @ResponseParam(n=\"list.0.{$field}\",t=\"{$php_type}\",d=\"{$comment}\",e=\"{$example}\",)\n";
            $query_str .= "&$field=$comment";
        }
        $query_str = substr($query_str, 1);
        $ret = compact('field_key_str', 'field_map_str', 'hyperf_request_str', 'hyperf_responce_str', 'query_str');
        $this->assign('source', $source);
        $this->assign('ret', $ret);
        $html = $this->render();
        $this->sendHtml($html);
    }

    /**
     * 解构数组
     */
    public function deconstructArray()
    {
        $source = Request::instance()->post('source', '');

        $replace_str = Request::instance()->post('replace_str', "'$1'=>'$2'");
        $pattern_str = <<<EOF
.*?['"](.+)['"].*?['"](.+)['"].*?
EOF;
        $key_to_key = preg_replace("/{$pattern_str}/", "'$1'=>'$1'", $source);
        $key_to_value = preg_replace("/{$pattern_str}/", "'$1'=>'$2'", $source);
        $value_to_value = preg_replace("/{$pattern_str}/", "'$2'=>'$2'", $source);
        $value_to_key = preg_replace("/{$pattern_str}/", "'$2'=>'$1'", $source);
        $query_str = preg_replace("/{$pattern_str}/", "&$1=$2", $source);
        //输出
        $ret = compact('key_to_key', 'key_to_value', 'value_to_value', 'value_to_key', 'query_str');
        $this->assign('source', $source);
        $this->assign('ret', $ret);
        $html = $this->render();
        $this->sendHtml($html);
    }

    public function flex()
    {
        $html = $this->render();
        $this->sendHtml($html);
    }

    public function box()
    {
        $html = $this->render();
        $this->sendHtml($html);
    }

    public function sqlLog()
    {
        $file = '/www/logs/mysql/mysql.general.log';
        $clear = Request::instance()->get('clear', '');
        if (!empty($clear)) {
            file_put_contents($file, '');
            $log[] = '已清空';
        } else {
            $log = $this->beautifySqlLog($file);
        }
        $this->assign('log', implode('', $log));
        $html = $this->render();
        $this->sendHtml($html);
    }

    protected function beautifySqlLog($filename)
    {
        $fp = @fopen($filename, "r") or exit("log文件打不开!");; //打开文件指针，创建文件

        $upstr = ''; //上一次匹配的值
        $ret = [];
        while (!feof($fp)) {
            $str = fgets($fp);
            if (strpos($str, 'SHOW')
                || strpos($str, 'Init')
                || strpos($str, 'PROFILING')) {
                continue;
            }
            $ret[] = $str = preg_replace("/(\d{4}\-\d{2}\-\d{2}).*Query/", "<br>$1", $str);
        }
        $ret = str_replace("\n", " ", $ret);
        @fclose($fp);  //关闭指针
        return $ret;
    }


    /**
     * 正则表达式示例
     */
    public function regularExpression()
    {

        $content = Config::instance()->load('regular_expression');
        $html = $this->render(__FUNCTION__, compact('content'));
        $this->sendHtml($html);
    }

    /**
     *正则表达式基础
     */
    public function regularExpressionSource()
    {
        $content = Config::instance()->load('regular_expression_source');
        $html = $this->render('regularExpression', compact('content'));
        $this->sendHtml($html);
    }


}
