<?php

namespace app\index\controller;

use app\index\model\Item;
use common\exception\BaseException;
use common\Http;
use Elasticsearch\ClientBuilder;
use fastphp\base\Config;
use fastphp\base\Controller;
use fastphp\base\Request;

class Tool extends Controller
{
    public function index()
    {
        $html = $this->render();
        $this->sendHtml($html);
    }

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

    public function regTable()
    {
        $source = Request::instance()->post('source', '');
        $pattern_str = Request::instance()->post('pattern_str', '.*`(\w+)`.*(\n)');
        $replace_str = Request::instance()->post('replace_str', '"$1"=>"$1",$2');
        $str = preg_replace("/(.*CREATE.*)/", '', $source);
        $str = preg_replace("/(.*ENGINE.*)/", '', $str);
        $str = preg_replace("/(.*KEY.*)/", '', $str);
        $str = preg_replace("/{$pattern_str}/", $replace_str, $str);
        $this->assign('result', $str);
        $this->assign('source', $source);
        $this->assign('replace_str', $replace_str);
        $this->assign('pattern_str', $pattern_str);
        $html = $this->render();
        $this->sendHtml($html);
    }

    public function regArray()
    {
        $source = Request::instance()->post('source', '');
        $pattern_str = Request::instance()->post('pattern_str', '.*([\\\'\"]\w+[\\\'\"]).*([\\\'\"]\w+[\\\'\"])*');
        $replace_str = Request::instance()->post('replace_str', '"$2"=>"$1"');
        $str = preg_replace("/{$pattern_str}/", $replace_str, $source);
        $this->assign('result', $str);
        $this->assign('source', $source);
        $this->assign('replace_str', $replace_str);
        $this->assign('pattern_str', $pattern_str);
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

    public function showColumn()
    {
        $result = Item::instance()->find();
        echo "<pre>";
        var_dump([$result]);
        exit;
        $sql = 'show full COLUMNS from item';
        $result = Item::instance()->sql($sql);
        foreach ($result as $key => $value) {
            $define = sprintf('public $%s;', $value['Field']);
            the_print($define, 0);
        }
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

    public function es2()
    {
        $client = ClientBuilder::create()->setHosts(['elasticsearch:9200'])->build();
//        $params =[
//            'index'=>'test',
//            'type'=>'title',
//        ];
//        $params['body'] = array(
//            'id' => uniqid(),
//            'test_id' => uniqid(),
//            'test_title' => "美国留给伊拉克的是个烂摊子吗",
//        );
//        $client->index($params);
//        $params['body'] = array(
//            'id' => uniqid(),
//            'test_id' => uniqid(),
//            'test_title' => "公安部：各地校车将享最高路权",
//        );
//        $client->index($params);
//        $params['body'] = array(
//            'id' => uniqid(),
//            'test_id' => uniqid(),
//            'test_title' => "中韩渔警冲突调查：韩警平均每天扣1艘中国渔船",
//        );
//        $client->index($params);
//        $params['body'] = array(
//            'id' => uniqid(),
//            'test_id' => uniqid(),
//            'test_title' => "中国驻洛杉矶领事馆遭亚裔男子枪击 嫌犯已自首",
//        );
//        $client->index($params);
        //查询数据的拼装
        $params = [
            'index' => 'test',
            'type' => 'title',
            'body' => [
                'query' => [
                    'match' => [
                        'test_title' => '中国',
                    ]
                ]
            ]
        ];
        $params['from'] = 1;
        $params['size'] = 3;
        //执行查询
        $rtn = $client->search($params);
        the_print($rtn);
        the_print(666);
        exit;
    }

    public function test()
    {
//        try {
//            $BaseException = new BaseException();
        BaseException::instance()->throwException(666);
//            $BaseException->throwException();
//        } catch (\Throwable $e) {
//            ExceptionHandler::instance()->render($e);
//        }
    }

    public function es()
    {
//        $Redis = CacheManager::Redis(new \Phpfastcache\Drivers\Redis\Config([
//            'host' => 'redis', //Default value
//            'port' => 6379, //Default value
//        ]));
//        $ReflectionClass = new\ReflectionClass($Redis );
//        echo "<pre>";
//        var_dump([$ReflectionClass->getFileName()]);
//        exit;
//        $CacheManager = CacheManager::getInstance('redis', new \Phpfastcache\Drivers\Redis\Config([
//            'host' => 'redis', //Default value
//            'port' => 6379, //Default value
//        ]));
//        $CachedString = $CacheManager->getItem("666");
//        $CachedString->set(['123', 456, 789])->expiresAfter(60);
//        $CacheManager->save($CachedString);
//        echo "<pre>";
//        var_dump([$CachedString->get()]);
//        exit;
        $client = ClientBuilder::create()->setHosts(['elasticsearch:9200'])->build();
//删除所有数据
//        $rtn = $client->indices()->delete(['index' => 'wooyun']);
//        the_print($rtn);
//        exit;
        //插入数据
//        $params = array();
//        $params['body'] = array(
//            'id' => 111,
//            'wybug_id' => 222,
//            'wybug_title' => "美国留给伊拉克的是个烂摊子吗",
//        );
//        $params['index'] = 'wooyun';
//        $params['type'] = 'title';
//        $client->index($params);
//        $params = array();
//        $params['body'] = array(
//            'id' => 112,
//            'wybug_id' => 222,
//            'wybug_title' => "公安部：各地校车将享最高路权",
//        );
//        $params['index'] = 'wooyun';
//        $params['type'] = 'title';
//        $client->index($params);
//        $params = array();
//        $params['body'] = array(
//            'id' => 113,
//            'wybug_id' => 222,
//            'wybug_title' => "中韩渔警冲突调查：韩警平均每天扣1艘中国渔船",
//        );
//        $params['index'] = 'wooyun';
//        $params['type'] = 'title';
//        $client->index($params);
//        $params = array();
//        $params['body'] = array(
//            'id' => 114,
//            'wybug_id' => 222,
//            'wybug_title' => "中国驻洛杉矶领事馆遭亚裔男子枪击 嫌犯已自首",
//        );
//        $params['index'] = 'wooyun';
//        $params['type'] = 'title';
//        $client->index($params);

        //查询数据的拼装
        $params = array();
        $params['index'] = 'wooyun';
        $params['type'] = 'title';
        $params['body']['query']['match']['wybug_title'] = '英国';
        $params['from'] = 0;
        $params['size'] = 100;
        //执行查询
        $rtn = $client->search($params);
        the_print($rtn);
        exit;
//        $client->indices()->delete(['index' => 'wooyun']);
//索引一个文档
//        $params = [
//            'index' => 'wooyun',
//            'type' => 'title',
//            'id' => '1',
//            'body' => ['wybug_title' => '美国留给伊拉克的是个烂摊子吗', 'id' => 1,]
//        ];
//        $response = $client->index($params);
//        $params = [
//            'index' => 'wooyun',
//            'type' => 'title',
//            'id' => '2',
//            'body' => ['wybug_title' => '泰国公安部：各地校车将享最高路权', 'id' => 2,]
//        ];
//        $response = $client->index($params);
//        $params = [
//            'index' => 'wooyun',
//            'type' => 'title',
//            'id' => '3',
//            'body' => ['wybug_title' => '中韩渔警冲突调查：韩警平均每天扣1艘中国渔船', 'id' => 3,]
//        ];
//        $response = $client->index($params);
//        $params = [
//            'index' => 'wooyun',
//            'type' => 'title',
//            'id' => '4',
//            'body' => ['wybug_title' => '中国驻洛杉矶领事馆遭亚裔男子枪击 嫌犯已自首', 'id' => 4,]
//        ];
//        $response = $client->index($params);
////获取一个文档
//        $params = [
//            'index' => 'wooyun',
//            'type' => 'title',
//            'id' => '1'
//        ];
//
//        $response = $client->get($params);
//删除一个文档#
//        $deleteParams = [
//            'index' => 'my_index',
//            'type' => 'my_type',
//            'id' => 'my_id'
//        ];
//        $response = $client->indices()->delete($deleteParams);
//        the_print($response);
//删除索引
//        $deleteParams = [
//            'index' => 'body_test_index'
//        ];
//        $response = $client->indices()->delete($deleteParams);
//        the_print($response);
//搜索一个文档#
//        $params = [
//            'index' => 'index',
//            'type' => '_create',
//            'body' => [
//                'query' => [
//                    'match' => [
//                        'content' => '中国'
//                    ]
//                ]
//            ]
//        ];
//        $response = $client->search($params);
//        the_print($response);
//        BaseException::instance()->throwException(11);
    }

}
