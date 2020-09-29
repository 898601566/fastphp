<?php

namespace fastphp\db;

use common\exception\BaseException;
use fastphp\base\Model;
use PDOStatement;

class Query
{

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function __set($name, $value)
    {
        $this->$name = $value;
    }

    public function init()
    {
        $this->where_str = '';
        $this->bind = array();
        $this->field = "*";
    }

    // 数据库表名
    protected $table;
    // 数据库主键
    protected $primary = 'id';
    private $last_sql = '';
    private $source_sql = '';
    // WHERE和ORDER拼装后的条件
    private $where_str = '';
    private $order_str = '';
    private $limit_str = '';
    private $group_str = '';
    private $bind = array();
    private $field = "*";
    private $model;

    /**
     * 设置where条件
     * @param $where
     * @param string $method
     * @param string $value
     * @return $this
     */
    public function where($where, $method = '', $value = '')
    {
        if ($where) {
            if (strpos($this->where_str, 'WHERE') == false) {
                $this->where_str .= ' WHERE ';
            }
            if (is_array($where)) {
                foreach ($where as $condition) {
                    $bind_key = str_replace('.', '__', ":$condition[0]");
                    $bind_key = str_replace('%', '_', $bind_key);
                    $this->whereSplicce("$condition[0] $condition[1] $bind_key", ["$bind_key" => $condition[2]]);
                }
            } else {
                if (!empty($method) && !empty($value)) {
                    $bind_key = str_replace('.', '__', ":$where");
                    $bind_key = str_replace('%', '_', $bind_key);
                    $this->whereSplicce("$where $method $bind_key", ["$bind_key" => $value]);
                } else {
                    $this->where_str .= $where;
                }
            }
        }
        return $this;
    }

    /**拼接where
     * @param $where_str
     * @param array $bind
     * @return $this
     */
    protected function whereSplicce($where_str, $bind = array())
    {
        if ($where_str) {
            if (trim($this->where_str) == 'WHERE') {
                $this->where_str .= "$where_str";
            } else {
                $this->where_str .= " AND $where_str";
            }
            $this->addBind($bind);
        }
        return $this;
    }

    /**
     *
     * @param $wherestr
     * @param array $bind
     * @return $this
     */
    protected function addBind($bind = array(), $prefix = '')
    {
        $prefix = $prefix ? "{$prefix}_" : $prefix;
        foreach ($bind as $key => $value) {
            $this->bind["{$prefix}{$key}"] = $value;
        }
        return $this;
    }

    /**
     * 绑定field
     * @param $field 支持key-value的数组或原生字符串
     * @return $this
     */
    public function field($field = [])
    {
        if (is_array($field)) {
            $this->field = "";
            foreach ($field as $key => $value) {
                $key = is_int($key) ? $value : $key;
                if (!empty($this->field)) {
                    $this->field .= ",$key as $value";
                } else {
                    $this->field .= "$key as $value";
                }
            }
        }
        if (is_string($field)) {
            $this->field = $field;
        }
        return $this;
    }

    /**
     * 拼装排序条件，使用方式：
     * $this->order(['id DESC', 'title ASC', ...])->fetch();
     * @param array $order 排序条件
     * @return $this
     */
    public function order($order = array())
    {
        if ($order) {
            $this->order_str .= ' ORDER BY ';
            $this->order_str .= implode(',', $order);
        }

        return $this;
    }

    /**
     * 分页
     * @param int $page
     * @param int $limit
     * @return $this
     */
    public function limit($page = 0, $limit = 20)
    {
        if (!empty($page)) {
            $page = $page - 1;
            $page = $page * $limit;
            $this->limit_str .= " LIMIT {$page},$limit ";
        } else {

            $this->limit_str .= " LIMIT $limit ";
        }
        return $this;
    }

    public function select()
    {
        return $this->fetchAll();
    }

    /**
     * 组合查询SQl
     * @return string
     */
    public function composeSql()
    {
        $this->where_str .= $this->order_str . $this->limit_str;
        $sql = sprintf('select %s from `%s` %s', $this->field, $this->table, $this->where_str);
        return $sql;
    }

    /**
     *  查询数据列表
     */
    public function fetchAll()
    {
        $sql = $this->composeSql();
        $sttmnt = Db::instance()->prepare($sql);
        $sttmnt = $this->formatBind($sttmnt, $this->bind);
        $sttmnt->execute();
        $res = $sttmnt->fetchAll();
        $this->clear();
        return $res;
    }

    /**
     *  直接查询sql
     */
    public function sql($sql)
    {
        $sttmnt = Db::instance()->prepare($sql);
        $sttmnt->execute();
        $res = $sttmnt->fetchAll();
        return $res;
    }

    public function find()
    {
        return $this->fetch();
    }


    public function count($field = '*')
    {
        $one = $this->field([count($field) => 'count'])->fetch();
        return !empty($one) ? $one['count'] : 0;
    }

    /**
     *  查询数据列表
     */
    public function fetch()
    {
        $sql = $this->composeSql();
        $sttmnt = Db::instance()->prepare($sql);
        $sttmnt = $this->formatBind($sttmnt, $this->bind);
        $sttmnt->execute();
        $res = $sttmnt->fetch();
        $this->clear();
        return $res;
    }

    /**
     * 清除搜索信息
     */
    public function clear()
    {
//        unset($this->where_str, $this->bind, $this->field);
        $this->where_str = '';
        $this->bind = array();
        $this->field = "*";
    }

    /**
     * 占位符绑定具体的变量值
     * @param \PDOStatement $sttmnt 要绑定的PDOStatement对象
     * @param array $binds 参数，有三种类型：
     * 1）如果SQL语句用问号?占位符，那么$binds应该为
     *    [$a, $b, $c]
     * 2）如果SQL语句用冒号:占位符，那么$binds应该为
     *    ['a' => $a, 'b' => $b, 'c' => $c]
     *    或者
     *    [':a' => $a, ':b' => $b, ':c' => $c]
     * @return \PDOStatement
     */
    public function formatBind(\PDOStatement $sttmnt, $binds = array())
    {
        if (empty($binds)) {
            $binds = $this->bind;
        }

        foreach ($binds as $bind => $value) {
            $bind = is_int($bind) ? $bind + 1 : ':' . trim($bind, ':');
            $sttmnt->bindValue($bind, $value);
            $binds[$bind] = "'$value'";
        }
        $this->last_sql = strtr($sttmnt->queryString, $binds);
        $this->source_sql = [
            $sttmnt->queryString,
            $this->bind
        ];
        return $sttmnt;
    }

    public function getLastSql()
    {

        return $this->last_sql;
    }

    public function getSourceSql()
    {

        return $this->source_sql;
    }

    /**
     * 新增数据
     * @param type $data
     */
    public function add($data)
    {
        $sql = sprintf('insert into `%s` %s', $this->table, $this->formatInsert($data));
        $sttmnt = db::instance()->prepare($sql);
        $this->addBind($data, 'add');
        $sttmnt = $this->formatBind($sttmnt);
        $this->clear();
        if ($sttmnt->execute()) {
            return db::instance()->lastInsertId();
        } else {
            BaseException::instance()->throwException('query', json_encode($sttmnt->errorInfo(), JSON_UNESCAPED_UNICODE));
        }
    }

    public function create($data)
    {
        return $this->add($data);
    }

    public function insert($data)
    {
        return $this->add($data);
    }

    /**
     * 更新数据
     * @param type $data
     */
    public function update($data, $where = [])
    {
        if (!empty($where)) {
            $this->where($where);
        }
        $sql = sprintf('update `%s` set %s %s', $this->table, $this->formatUpdate($data), $this->where_str);
        $sttmnt = db::instance()->prepare($sql);
        $this->addBind($data, 'update');
        $sttmnt = $this->formatBind($sttmnt);
        $sttmnt->execute();
        $this->clear();
        return $sttmnt->rowCount();
    }

    /**
     * 将数组转换成插入格式的sql语句
     * @param Array $data
     */
    private function formatInsert(array $data)
    {
        $field_arr = [];
        $bind_name_arr = [];
        foreach ($data as $key => $value) {
            $field_arr[] = sprintf('`%s`', $key);
            $bind_name_arr[] = sprintf(':add_%s', $key);
        }
        $field = implode(',', $field_arr);
        $bind_name = implode(',', $bind_name_arr);
        $ret = sprintf('( %s ) values ( %s )', $field, $bind_name);
        return $ret;
    }

    /**
     * 将数组转换成更新格式的sql语句
     * @param type $data
     * @return type
     */
    private function formatUpdate($data)
    {
        $field_arr = [];
        foreach ($data as $key => $value) {
            $field_arr[] = sprintf(' `%s` = :update_%s ', $key, $key);
        }
        $field = implode(',', $field_arr);
        return $field;
    }

    /**
     * 根据条件主键删除
     * @param type $id
     * @return type
     */
    public function delete($id)
    {
        $sql = sprintf("delete from `%s` where `%s` = :%s", $this->table, $this->primary, $this->primary);
        $sttmnt = Db::instance()->prepare($sql);
        $this->addBind([$this->primary => $id]);
        $sttmnt = $this->formatBind($sttmnt);
        $sttmnt->execute();
        $this->clear();
        return $sttmnt->rowCount();
    }

}
