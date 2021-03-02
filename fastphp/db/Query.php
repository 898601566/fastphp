<?php

namespace fastphp\db;

use common\exception\BaseException;
use fastphp\base\Collection;
use fastphp\base\Model;

class Query
{

    public function __construct(Model $model)
    {
        $this->model = $model;
        $this->pdo_object = PDOOBJ::instance();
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
    /**
     * @var \PDO|null
     */
    protected $pdo_object;
    // 数据库主键
    protected $primary = 'id';
    private $last_sql = [];
    private $source_sql = [];
    // WHERE和ORDER拼装后的条件
    private $where_str = '';
    private $join_str = '';
    private $alias_str = '';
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
            if (strpos($this->where_str, 'WHERE') == FALSE) {
                $this->where_str .= ' WHERE ';
            }
            if (is_array($where)) {
                foreach ($where as $condition) {
                    $this->where($condition[0], $condition[1], $condition[2]);
                }
            } else {
                if (!empty($method) && isset($value)) {
                    $bind_key = $this->getBindKey($where, __FUNCTION__);
                    switch ($method) {
                        case 'in':
                            //处理非数组的值
                            $value = is_array($value) ? $value : [$value];
                            foreach ($value as $value2) {
                                $uniqid = uniqid();
                                $bind_keys[] = $bind_key . $uniqid;
                                $binds[$bind_key . $uniqid] = $value2;
                            }
                            $bind_keys = implode(',', $bind_keys);
                            $this->whereSplicce("$where $method ($bind_keys)", $binds);
                            break;
                        default:
                            $this->whereSplicce("$where $method $bind_key", ["$bind_key" => $value]);
                            break;
                    }
                } else {
                    $this->where_str .= $where;
                }
            }
        }
        return $this;
    }

    /**
     * 设置join条件
     * @param $where
     * @param string $join
     * @param string $value
     * @param string $type
     * @return $this
     */
    public function join($join, $condition = NULL, $type = 'INNER')
    {
        $this->join_str = sprintf("%s %s %s %s %s ", $type, 'join', $join, 'on', $condition);
        return $this;
    }

    /**
     * 别名
     * @param $alias
     * @return $this
     */
    public function alias($alias)
    {
        $this->alias_str = $alias;
        return $this;
    }

    /**
     * bind差异化
     * @param $key
     * @param string $prefix
     * @return string
     */
    public function getBindKey($key, $prefix = '')
    {
        $bind_key = str_replace('.', '__', "$key");
        $bind_key = str_replace('%', '_', $bind_key);
        return ":{$prefix}_{$bind_key}";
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
            $this->limit_str .= " LIMIT $page,$limit ";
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
     * 查询数据列表
     * @return Collection
     */
    public function fetchAll()
    {
        $sql = $this->composeSql();
        $sttmnt = $this->pdo_object->prepare($sql);
        $sttmnt = $this->formatBind($sttmnt, $this->bind);
        $sttmnt->execute();
        $res = $sttmnt->fetchAll();
        $this->clear();
        $rf = new \ReflectionObject($this->model);
        $class_name = $rf->name;
        $ret = new Collection();
        foreach ($res as $key => $value) {
            $model = new $class_name();
            $ret->push($model->resultSet($value));
        }
        return $ret;
    }

    /**
     *  直接查询sql
     */
    public function sql($sql)
    {
        $sttmnt = $this->pdo_object->prepare($sql);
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
        $sttmnt = $this->pdo_object->prepare($sql);
        $sttmnt = $this->formatBind($sttmnt, $this->bind);
        $sttmnt->execute();
        $res = $sttmnt->fetch();
        $this->clear();
        $res = $this->model->resultSet($res);
        return $res;
    }

    /**
     * 清除搜索信息
     */
    public function clear()
    {
        $this->where_str = '';
        $this->bind = array();
        $this->field = "*";
    }

    /**
     * 占位符绑定具体的变量值
     * @param \PDOStatement $sttmnt 要绑定的PDOStatement对象
     * @param array $binds 参数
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
        $this->last_sql[] = strtr($sttmnt->queryString, $binds);
        $this->source_sql[] = [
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
        $sttmnt = $this->pdo_object->prepare($sql);
        $sttmnt = $this->formatBind($sttmnt);
        $this->clear();
        if ($sttmnt->execute()) {
            return $this->pdo_object->lastInsertId();
        } else {
            BaseException::instance()
                         ->throwException('query', json_encode($sttmnt->errorInfo(), JSON_UNESCAPED_UNICODE));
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
        $sttmnt = $this->pdo_object->prepare($sql);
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
        $bind_data = [];
        foreach ($data as $key => $value) {
            $field_arr[] = sprintf('`%s`', $key);
            $bind_key = $this->getBindKey($key, __FUNCTION__);
            $bind_name_arr[] = $bind_key;
            $bind_data[$bind_key] = $value;
        }
        $this->addBind($bind_data);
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
        $bind_data = [];
        foreach ($data as $key => $value) {
            $bind_key = $this->getBindKey($key, __FUNCTION__);
            $field_arr[] = sprintf(' `%s` = %s ', $key, $bind_key);
            $bind_data[$bind_key] = $value;
        }
        $this->addBind($bind_data);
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
        $sttmnt = $this->pdo_object->prepare($sql);
        $this->addBind([$this->primary => $id]);
        $sttmnt = $this->formatBind($sttmnt);
        $sttmnt->execute();
        $this->clear();
        return $sttmnt->rowCount();
    }

    /**
     * 开始事务
     */
    public function beginTransaction()
    {
        $this->pdo_object->beginTransaction();
    }

    /**
     * 提交事务
     */
    public function commit()
    {
        $this->pdo_object->commit();
    }

    /**
     * 回滚
     */
    public function roolback()
    {
        $this->pdo_object->rollBack();
    }

}
