<?php

namespace fastphp\db;

use PDOStatement;

class Sql
{

    // 数据库表名
    protected $table;
    // 数据库主键
    protected $primary = 'id';
    // WHERE和ORDER拼装后的条件
    private $filter = '';
    // Pdo bindParam()绑定的参数集合
    private $param = array ();
    private $field = "*";

    /**
     * 查询条件拼接，使用方式：
     * $this->where(['id = 1','and title="Web"', ...])->fetch();
     * 为防止注入，建议通过$param方式传入参数：
     * $this->where(['id = :id'], [':id' => $id])->fetch();
     * @param array $where 条件
     * @return $this 当前对象
     */
    public function where($where = array (), $param = array ())
    {
        if ($where)
        {
            if (strpos($this->filter, 'WHERE') == false)
            {
                $this->filter .= ' WHERE ';
            }

            $this->filter .= implode(' AND ', $where);

            $this->param = $param;
        }
        return $this;
    }
    
    public function field($field=[])
    {
        if (is_array($field))
        {
            $this->field = "";
            foreach ($field as $key => $value)
            {
                $this->field .= is_numeric($key) ? $value : "$key $value,";
            }
        }
        if (is_string($field))
        {
            $this->field = $field;
        }
        return $this;
    }

    /**
     * 拼装排序条件，使用方式：
     *
     * $this->order(['id DESC', 'title ASC', ...])->fetch();
     *
     * @param array $order 排序条件
     * @return $this
     */
    public function order($order = array ())
    {
        if ($order)
        {
            $this->filter .= ' ORDER BY ';
            $this->filter .= implode(',', $order);
        }

        return $this;
    }

    /**
     *  查询数据列表
     */
    public function fetchAll()
    {
        $sql = sprintf('select %s from `%s` %s', $this->field, $this->table, $this->filter);
        $sttmnt = Db::instance()->prepare($sql);
        $sttmnt = $this->formatParam($sttmnt, $this->param);
        $sttmnt->execute();
        $res = $sttmnt->fetchAll();
        return $res;
    }

    /**
     *  查询数据列表
     */
    public function fetch()
    {
        $sql = sprintf('select %s from `%s` %s', $this->field, $this->table, $this->filter);
        $sttmnt = Db::instance()->prepare($sql);
        $sttmnt = $this->formatParam($sttmnt, $this->param);
        $sttmnt->execute();
        $res = $sttmnt->fetch();
        return $res;
    }

    /**
     * 占位符绑定具体的变量值
     * @param PDOStatement $sttmnt 要绑定的PDOStatement对象
     * @param array $params 参数，有三种类型：
     * 1）如果SQL语句用问号?占位符，那么$params应该为
     *    [$a, $b, $c]
     * 2）如果SQL语句用冒号:占位符，那么$params应该为
     *    ['a' => $a, 'b' => $b, 'c' => $c]
     *    或者
     *    [':a' => $a, ':b' => $b, ':c' => $c]
     * @return PDOStatement
     */
    public function formatParam(PDOStatement $sttmnt, $params = array ())
    {
        foreach ($params as $param => $value)
        {
            $param = is_int($param) ? $param + 1 : ':' . trim($param, ':');
            $sttmnt->bindParam($param, $value);
        }
        return $sttmnt;
    }

    /**
     * 新增数据
     * @param type $data 
     */
    public function add($data)
    {
        $sql = sprintf('insert into `%s` %s', $this->table, $this->formatInsert($data));
        $sttmnt = db::instance()->prepare($sql);
        $sttmnt = $this->formatParam($sttmnt, $this->param);
        $sttmnt = $this->formatParam($sttmnt, $data);
        $sttmnt->execute();
//        halt_plus($sql,$sttmnt->errorInfo());
        return $sttmnt->rowCount();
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
        $sql = sprintf('update `%s` set %s %s', $this->table, $this->formatUpdate($data), $this->filter);
        $sttmnt = db::instance()->prepare($sql);
        $sttmnt = $this->formatParam($sttmnt, $data);
        $sttmnt = $this->formatParam($sttmnt, $this->param);
//        halt_plus($sql,$data);
        $sttmnt->execute();
        return $sttmnt->rowCount();
    }

    /**
     * 将数组转换成插入格式的sql语句
     * @param Array $data 
     */
    private function formatInsert(Array $data)
    {
        $field_arr = [];
        $param_name_arr = [];
        foreach ($data as $key => $value)
        {
            $field_arr[] = sprintf('`%s`', $key);
            $param_name_arr[] = sprintf(':%s', $key);
        }
        $field = implode(',', $field_arr);
        $param_name = implode(',', $param_name_arr);
        $ret = sprintf('( %s ) values ( %s )', $field, $param_name);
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
        foreach ($data as $key => $value)
        {
            $field_arr[] = sprintf(' `%s` = :%s ', $key, $key);
        }
        $field = implode(',', $field_arr);
        return $field;
    }

    /**
     * 根据条件 (id) 删除
     * @param type $id
     * @return type 
     */
    public function delete($id)
    {
        $sql = sprintf("delete from `%s` where `%s` = :%s", $this->table, $this->primary, $this->primary);
        $sttmnt = Db::instance()->prepare($sql);
        $sttmnt = $this->formatParam($sttmnt, [ $this->primary => $id ]);
        $sttmnt->execute();
        return $sttmnt->rowCount();
    }

}
