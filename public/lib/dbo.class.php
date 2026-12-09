<?php

error_reporting(E_ALL ^ E_DEPRECATED);

require_once('database_config.php');

class dbo {

    private $host;
    private $user;
    private $password;
    private $db;
    private $prefix;
    private $link = "";

    function __construct() {
        
        global $db_strHost;
        global $db_strDB;
        global $db_strUser;
        global $db_strPass;
        $this->prefix = "";
        $this->host = $db_strHost;
        $this->user = $db_strUser;
        $this->password = $db_strPass;
        $this->db = $db_strDB;
    }

    // Never print the driver's message to the browser; keep it in the log.
    function fail() {
        if ($this->link) {
            error_log('dbo: ' . mysqli_error($this->link));
        } else {
            error_log('dbo: ' . mysqli_connect_error());
        }
        die('A database error occurred.');
    }

    // -------------GENERAL FUNCTIONS------------------------------
    function dml($q) {
        if (!$this->link)
            $this->link = mysqli_connect($this->host, $this->user, $this->password, $this->db) or $this->fail();

        mysqli_query($this->link, $q) or $this->fail();

        return mysqli_insert_id($this->link);
    }

    function get($q) {
        if (!$this->link)
            $this->link = mysqli_connect($this->host, $this->user, $this->password, $this->db) or $this->fail();

        $res = mysqli_query($this->link, $q) or $this->fail();
        return $res;
    }

    function result_array($q) {
        if (!$this->link)
            $this->link = mysqli_connect($this->host, $this->user, $this->password, $this->db) or $this->fail();

        $res = mysqli_query($this->link, $q) or $this->fail();
        $result = array();
        while ($row = mysqli_fetch_assoc($res)) {
            $result[] = $row;
        }
        return $result;
    }

    function row_array($q) {
        if (!$this->link)
            $this->link = mysqli_connect($this->host, $this->user, $this->password, $this->db) or $this->fail();

        $res = mysqli_query($this->link, $q) or $this->fail();
        $result = mysqli_fetch_assoc($res);
        return $result ? $result : array();
    }

    function row_array_list($q, $column_name) {
        $result = $this->result_array($q);
        $result_array = array();
        foreach ($result as $r) {
            $result_array[] = $r[$column_name];
        }
        return $result_array;
    }

    function get_scalar($q) {
        $res = $this->get($q);
        $row = mysqli_fetch_assoc($res);
        return $row[0];
    }

    function first($q) {
        $res = $this->get($q);
        $row = mysqli_fetch_assoc($res);
        return $row;
    }

    function found($q) {
        $res = $this->get($q);
        return ( mysqli_num_rows($res) == 0 ) ? false : true;
    }

    function get_options($table, $pk_col, $display_col, $selected = -1) {
        $res = $this->get("select " . $pk_col . "," . $display_col . " from " . $table);

        $st = "";

        while ($row = mysqli_fetch_assoc($res)) {
            if ($row[$pk_col] == $selected)
                $st .= "<option value='" . $row[$pk_col] . "' selected='selected'>" . $row[$display_col] . "</option>";
            else
                $st .= "<option value='" . $row[$pk_col] . "'>" . $row[$display_col] . "</option>";
        }

        return $st;
    }

    function get_radios($group_name, $table, $pk_col, $display_col, $selected = -1, $prefix, $postfix) {
        $res = $this->get("select " . $pk_col . "," . $display_col . " from " . $table);

        $st = "";

        while ($row = mysqli_fetch_assoc($res)) {
            if ($row[$pk_col] == $selected)
                $st .= $prefix . "<input id='" . $table . "_" . $row[$pk_col] . "' name='" . $group_name . "' type='radio' value='" . $row[$pk_col] . "' checked='checked'> ";
            else
                $st .= $prefix . "<input id='" . $table . "_" . $row[$pk_col] . "' name='" . $group_name . "' type='radio' value='" . $row[$pk_col] . "'> ";

            $st .= "<label for='" . $table . "_" . $row[$pk_col] . "'>" . $row[$display_col] . "</label>" . $postfix;
        }

        return $st;
    }

    function get_checkboxes($group_name, $table, $pk_col, $display_col, $selected = -1, $prefix, $postfix) {
        $res = $this->get("select " . $pk_col . "," . $display_col . " from " . $table);

        $st = "";

        while ($row = mysqli_fetch_assoc($res)) {

            if (is_array($selected) && in_array($row[$pk_col], $selected))
                $st .= $prefix . "<input id='" . $table . "_" . $row[$pk_col] . "' name='" . $group_name . "[]' type='checkbox' value='" . $row[$pk_col] . "' checked='checked'> ";
            else if (!is_array($selected) && $row[$pk_col] == $selected)
                $st .= $prefix . "<input id='" . $table . "_" . $row[$pk_col] . "' name='" . $group_name . "[]' type='checkbox' value='" . $row[$pk_col] . "' checked='checked'> ";
            else
                $st .= $prefix . "<input id='" . $table . "_" . $row[$pk_col] . "' name='" . $group_name . "[]' type='checkbox' value='" . $row[$pk_col] . "'> ";

            $st .= "<label for='" . $table . "_" . $row[$pk_col] . "'>" . $row[$display_col] . "</label>" . $postfix;
        }

        return $st;
    }

    function count($q) {
        if (!$this->link)
            $this->link = mysqli_connect($this->host, $this->user, $this->password, $this->db) or $this->fail();
        $res = mysqli_query($this->link, $q) or $this->fail();
        return mysqli_num_rows($res);
    }

    function insert($table_name, $data) {
        // prepare table name with prefix
        $table_name = $this->prefix . $table_name;

        // prepare a query
        $columns = '';
        $values = '';

        foreach($data as $k => $v){
            $columns .= $k.", ";
            if($v === NULL || $v === null){
                $values .= 'NULL, ';
            } else {
                $values .= '"' . $v . '", ';
            }
        }
        $columns = rtrim($columns, ', ');
        $values = rtrim($values, ', ');
        $sql = 'insert into ' . $table_name . '(' . $columns . ') values(' . $values . ')';
        return $this->dml($sql);
    }
    
    //this function is simillar to the insert function but here here query is written between double quote(")
    function insert_v2($table_name, $data) {
        // prepare table name with prefix
        $table_name = $this->prefix . $table_name;

        // prepare a query
        $columns = "";
        $values = "";

        foreach($data as $k => $v){
            $columns .= $k.', ';
            if($v === NULL || $v === null){
                $values .= "NULL, ";
            }else{
                $values .= "'".$v."', ";
            }

        }
        $columns = rtrim($columns, ", ");
        $values = rtrim($values, ", ");
        $sql = "insert into " . $table_name . "(" . $columns . ") values(" . $values . ")";
        return $this->dml($sql);
    }

    function update($table_name, $data, $where) {
        
        if (!$this->link)
            $this->link = mysqli_connect($this->host, $this->user, $this->password, $this->db) or $this->fail();

        // prepare table name with prefix
        $table_name = $this->prefix . $table_name;

        // prepare a query
        $set = '';
        $where_str = '';

        foreach($data as $k => $v){
            if($v === NULL || $v === null){
                $set .= $k.' = NULL, ';
            }else{
                $set .= $k.' = "'.mysqli_real_escape_string($this->link, $v).'", ';
            }
        }
        $set = rtrim($set, ', ');

        foreach ($where as $k => $v) {
            $where_str .= $k . ' = "' . mysqli_real_escape_string($this->link, $v) . '"and ';
        }
        $where_str = rtrim($where_str, 'and ');

        $sql = 'update ' . $table_name . ' set ' . $set . ' where ' . $where_str;

        mysqli_query($this->link, $sql) or $this->fail();
        return mysqli_insert_id($this->link);
    }

    function delete($table_name, $where) {
        // prepare table name with prefix
        $table_name = $this->prefix . $table_name;

        // prepare a query
        $where_str = '';
        foreach ($where as $k => $v) {
            $where_str .= $k . ' = "' . $v . '"and ';
        }
        $where_str = rtrim($where_str, 'and ');

        $sql = 'delete from ' . $table_name . ' where ' . $where_str;

        return $this->dml($sql);
    }

    // -------------GENERAL FUNCTIONS------------------------------
    // -------------SPECIAL FUNCTIONS------------------------------
    //query functions
    function get_all_cities() {
        $citiesq = "select * from " . $this->prefix . "cities where status='1'";
        return $this->result_array($citiesq);
    }

    function get_default_city() {
        $city_def_q = "select * from " . $this->prefix . "cities where city_default='1' and status='1'";
        return $this->row_array($city_def_q);
    }

    function get_all_categories() {
        mysql_connect($this->host, $this->user, $this->password) or $this->fail();
        mysql_set_charset('utf8');
        mysql_select_db($this->db);
        $mptt = new Zebra_Mptt();
        return $mptt->get_tree();
    }

    function get_children($cat_id) {
        mysql_connect($this->host, $this->user, $this->password) or $this->fail();
        mysql_set_charset('utf8');
        mysql_select_db($this->db);
        $mptt = new Zebra_Mptt();
        return $mptt->get_children($cat_id);
    }

    function get_all_parent_categories() {
        $catq = "select * from " . $this->prefix . "categories where status='1' and parent='0'";
        return $this->result_array($catq);
    }

    function is_client_email_exists($email, $id = "") {
        if ($id) {
            return $this->found('select email from ' . $this->prefix . 'clients where email = "' . $email . '" and id != "' . $id . '"');
        } else {
            return $this->found('select email from ' . $this->prefix . 'clients where email = "' . $email . '"');
        }
    }

    function get_user_from_db($user_id) {

        $q = '
                select c.*,  bcities.city_name as billing_city_name, scities.city_name as shipping_city_name
                from ' . $this->prefix . 'clients c 
                left join ' . $this->prefix . 'cities bcities on bcities.id = c.billing_city_id
                left join ' . $this->prefix . 'cities scities on scities.id = c.shipping_city_id
                where c.id = "' . $user_id . '"
            ';

        return $this->row_array($q);
    }

    function password_exists_for_user_id($user_id, $password) {
        $q = 'select email from ' . $this->prefix . 'clients where id = "' . $user_id . '" and password = "' . $password . '"';
        return $this->found($q);
    }

    function get_products_from_cat_id($cat_id, $min_price = '', $max_price = '', $sort = 'default', $page = 1, $per_page = 18) {
        global $cookie;
        mysql_connect($this->host, $this->user, $this->password) or $this->fail();
        mysql_set_charset('utf8');
        mysql_select_db($this->db);

        $start = ($page - 1) * $per_page;
        $end = $per_page;

        $child_cat = array();
        $products = array();

        $mptt = new Zebra_Mptt();
        $child_cat = array_keys($mptt->get_children($cat_id));
        $child_cat[] = $cat_id;

        $proq = 'select ( select count(sr.product_id) from ' . $this->prefix . 'reviews sr where sr.product_id = p.id ) as review_count,'
                . '( select ROUND(((sum(sr.price_rating) + sum(sr.value_rating) + sum(sr.quality_rating)) / ( 3 * count(sr.product_id) ))) from ' . $this->prefix . 'reviews sr where sr.product_id = p.id ) as rating,'
                . 'p.id,p.name as product_name,p.images,CASE WHEN pp.offer_price IS NOT NULL THEN ROUND((pp.offer_price + (pp.offer_price * pp.tax/100)),2) ELSE ROUND((pp.price + (pp.price * pp.tax/100)),2) END as main_price,p.description,cat.name as cat_name,cat.id as cat_id from ' . $this->prefix . 'products as p'
                . ' join ' . $this->prefix . 'categories as cat on p.categories = cat.id'
                . ' join ' . $this->prefix . 'product_price as pp on p.id = pp.product_id and pp.city_id =' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '')
                . ' left join ' . $this->prefix . 'reviews as r on r.product_id = p.id'
                . ' where p.categories in (' . implode(',', $child_cat) . ')'
                . ' and p.active = 1 GROUP BY p.id';
        if ($sort == 'newness') {
            $proq .= ' order by p.id desc';
        }
        if ($sort == 'price_high_to_low') {
            $proq .= ' order by main_price desc';
        }
        if ($sort == 'price_low_to_high') {
            $proq .= ' order by main_price asc';
        }
        $proq .= ' LIMIT ' . $start . ',' . $end;

        $products = $this->result_array($proq);

        if ($products && !empty($products)) {
            foreach ($products as $key => $p) {
                $pro_price_q = 'select pp.*,p.name,p.images,ROUND((pp.price + (pp.price * pp.tax/100)),2) as pprice_with_tax,ROUND((pp.offer_price + (pp.offer_price * pp.tax/100)),2) as offer_price_with_tax from ' . $this->prefix . 'product_price as pp'
                        . ' join ' . $this->prefix . 'products as p on p.id = pp.product_id'
                        . ' where pp.product_id =' . $p['id']
                        . ' and p.active = 1'
                        . ' and pp.in_stock = 1';
                if ($min_price || $max_price) {
                    $pro_price_q .= ' and (ROUND((pp.offer_price + (pp.offer_price * pp.tax/100)),2) BETWEEN ' . $min_price . ' AND ' . $max_price . ' or  ROUND((pp.price + (pp.price * pp.tax/100)),2) BETWEEN ' . $min_price . ' AND ' . $max_price . ')';
                }
                $pro_price_q .= ' and pp.city_id =' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '');
                $products[$key]['product_price'] = $this->result_array($pro_price_q);
            }
        }

        return array('products' => $products);
    }

    function get_products_from_cat_id_and_keyword($keyword, $cat_id = '', $sort = 'default', $page = 1, $per_page = 18) {
        global $cookie;
        mysql_connect($this->host, $this->user, $this->password) or $this->fail();
        mysql_set_charset('utf8');
        mysql_select_db($this->db);

        $start = ($page - 1) * $per_page;
        $end = $per_page;

        $products = array();

        if ($cat_id) {
            $child_cat = array();
            $mptt = new Zebra_Mptt();
            $child_cat = array_keys($mptt->get_children($cat_id));
            $child_cat[] = $cat_id;
        }

        $proq = 'select ( select count(sr.product_id) from ' . $this->prefix . 'reviews sr where sr.product_id = p.id ) as review_count,'
                . '( select ROUND(((sum(sr.price_rating) + sum(sr.value_rating) + sum(sr.quality_rating)) / ( 3 * count(sr.product_id) ))) from ' . $this->prefix . 'reviews sr where sr.product_id = p.id ) as rating,'
                . 'p.id,p.name as product_name,p.images,CASE WHEN pp.offer_price IS NOT NULL THEN ROUND((pp.offer_price + (pp.offer_price * pp.tax/100)),2) ELSE ROUND((pp.price + (pp.price * pp.tax/100)),2) END as main_price,p.description,cat.name as cat_name,cat.id as cat_id from ' . $this->prefix . 'products as p'
                . ' join ' . $this->prefix . 'categories as cat on p.categories = cat.id'
                . ' join ' . $this->prefix . 'product_price as pp on p.id = pp.product_id and pp.city_id =' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '')
                . ' left join ' . $this->prefix . 'reviews as r on r.product_id = p.id'
                . ' where p.active = 1';

        if ($cat_id) {
            $proq .= ' and  p.categories in (' . implode(',', $child_cat) . ')';
        }

        if ($keyword) {
            $keyword_array = explode(' ', $keyword);
            if (count($keyword_array) > 1) {
                $proq .= ' and  (';
                foreach ($keyword_array as $k) {
                    $proq .= 'p.name like "%' . $k . '%" or ';
                }
                $proq = rtrim($proq, 'or ');
                $proq .= ')';
            } else {
                $proq .= ' and  p.name like "%' . $keyword . '%"';
            }
        }

        $proq .= ' GROUP BY p.id';
        if ($sort == 'newness') {
            $proq .= ' order by p.id desc';
        }
        if ($sort == 'price_high_to_low') {
            $proq .= ' order by main_price desc';
        }
        if ($sort == 'price_low_to_high') {
            $proq .= ' order by main_price asc';
        }
        $proq .= ' LIMIT ' . $start . ',' . $end;

        $products = $this->result_array($proq);

        if ($products && !empty($products)) {
            foreach ($products as $key => $p) {
                $pro_price_q = 'select pp.*,p.name,p.images,ROUND((pp.price + (pp.price * pp.tax/100)),2) as pprice_with_tax,ROUND((pp.offer_price + (pp.offer_price * pp.tax/100)),2) as offer_price_with_tax from ' . $this->prefix . 'product_price as pp'
                        . ' join ' . $this->prefix . 'products as p on p.id = pp.product_id'
                        . ' where pp.product_id =' . $p['id']
                        . ' and p.active = 1'
                        . ' and pp.in_stock = 1';
                $pro_price_q .= ' and pp.city_id =' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '');
                $products[$key]['product_price'] = $this->result_array($pro_price_q);
            }
        }

        return array('products' => $products);
    }

    function get_product_detail($product_id) {
        global $cookie;

        $product = array();

        $proq = 'select ROUND(((sum(r.price_rating) + sum(r.value_rating) + sum(r.quality_rating)) / ( 3 * count(r.product_id) ))) as rating,'
                . 'p.id,p.name as product_name,p.images,p.description,cat.name as cat_name,cat.id as cat_id, cat.tree_path from ' . $this->prefix . 'products as p'
                . ' join ' . $this->prefix . 'categories as cat on p.categories = cat.id'
                . ' left join ' . $this->prefix . 'reviews as r on r.product_id = p.id'
                . ' where p.id=' . $product_id
                . ' and p.active = 1';

        $product = $this->row_array($proq);

        if ($product && !empty($product)) {
            $pro_price_q = 'select pp.*,p.name,ROUND((pp.price + (pp.price * pp.tax/100)),2) as pprice_with_tax,ROUND((pp.offer_price + (pp.offer_price * pp.tax/100)),2) as offer_price_with_tax from ' . $this->prefix . 'product_price as pp'
                    . ' join ' . $this->prefix . 'products as p on p.id = pp.product_id'
                    . ' where pp.product_id =' . $product_id
                    . ' and p.active = 1'
                    . ' and pp.in_stock = 1'
                    . ' and pp.city_id =' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '');
            $product['product_price'] = $this->result_array($pro_price_q);
        }

        return $product;
    }

    function get_product_from_ids($product_id_array) {
        global $cookie;

        $products = array();

        $proq = 'select ROUND(((sum(r.price_rating) + sum(r.value_rating) + sum(r.quality_rating)) / ( 3 * count(r.product_id) ))) as rating,'
                . 'p.id,p.name as product_name,p.images,cat.name as cat_name,cat.id as cat_id from ' . $this->prefix . 'products as p'
                . ' join ' . $this->prefix . 'categories as cat on p.categories = cat.id'
                . ' left join ' . $this->prefix . 'reviews as r on r.product_id = p.id'
                . ' where p.id in (' . implode(',', $product_id_array) . ')'
                . ' and p.active = 1'
                . ' group by p.id';

        $products = $this->result_array($proq);

        if ($products && !empty($products)) {
            foreach ($products as $key => $p) {
                $pro_price_q = 'select pp.*,p.name,ROUND((pp.price + (pp.price * pp.tax/100)),2) as pprice_with_tax,ROUND((pp.offer_price + (pp.offer_price * pp.tax/100)),2) as offer_price_with_tax from ' . $this->prefix . 'product_price as pp'
                        . ' join ' . $this->prefix . 'products as p on p.id = pp.product_id'
                        . ' where pp.product_id =' . $p['id']
                        . ' and p.active = 1'
                        . ' and pp.in_stock = 1'
                        . ' and pp.city_id =' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '');
                $products[$key]['product_price'] = $this->first($pro_price_q);
            }
        }

        return $products;
    }

    function get_cat_name($cat_id) {
        $cat_q = 'select cat.name as cat_name from ' . $this->prefix . 'categories as cat where cat.id =' . $cat_id;
        return $this->row_array($cat_q);
    }

    function get_price_range_for_cat_id($cat_id) {
        global $cookie;
        $min_price = 0.00;
        $max_price = 0.00;

        // get all catgories of this category
        mysql_connect($this->host, $this->user, $this->password) or $this->fail();
        mysql_set_charset('utf8');
        mysql_select_db($this->db);
        $mptt = new Zebra_Mptt();
        $child_cat = array_keys($mptt->get_children($cat_id));
        $child_cat[] = $cat_id; // inbclude parent category itself
        $min_price_q = 'select ROUND(MIN(pp.price + (pp.price * pp.tax/100)),2) as min_price,ROUND(MIN(pp.offer_price + (pp.offer_price * pp.tax/100)),2) as min_offer_price from ' . $this->prefix . 'product_price as pp join ' . $this->prefix . 'products as p on p.id = pp.product_id and pp.city_id = ' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '') . ' where p.active = 1 and p.categories in (' . implode(',', $child_cat) . ')';
        $max_price_q = 'select ROUND(MAX(pp.price + (pp.price * pp.tax/100)),2) as max_price from ' . $this->prefix . 'product_price as pp join ' . $this->prefix . 'products as p on p.id = pp.product_id and pp.city_id = ' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '') . ' where p.active = 1 and p.categories in (' . implode(',', $child_cat) . ')';


        $min_price_array = $this->row_array($min_price_q);
        $max_price_array = $this->row_array($max_price_q);

        $min_price = min($min_price_array);
        $max_price = $max_price_array['max_price'];

        return array('min_price' => $min_price, 'max_price' => $max_price);
    }

    function id_exist($table, $id) {
        if (!$this->link)
            $this->link = mysqli_connect($this->host, $this->user, $this->password, $this->db) or $this->fail();

        $q = 'select id from ' . $this->prefix . $table . ' where id =' . $id;

        $res = mysqli_query($this->link, $q) or $this->fail();

        return $res->num_rows > 0 ? true : FALSE;
    }

    /*
     * ------------------------------ 
     * get_level1_categories
     * ------------------------------  
     * 
     * 
     */

    function get_level1_categories() {
        $q = 'select * from  ' . $this->prefix . 'categories where level = "1"';
        return $this->result_array($q);
    }

    /*
     * -------------------------------
     * get_related_products
     * -------------------------------
     * 
     * 
     */

    function get_related_products($product_id, $cat_id, $tree_path) {

        $related_product_limit = 10;
        $q = 'select id from ' . $this->prefix . 'products where id != "' . $product_id . '" and categories = "' . $cat_id . '" order by RAND() limit 0,' . $related_product_limit;
        $product_ids = $this->row_array_list($q, 'id');
        //print_r($product_ids);
        $product_count = count($product_ids);
        if ($product_count < $related_product_limit) { // get more products from other categories of the same tree
            //get top parent from $tree_path
            $parents = explode('|', $tree_path);
            $top_parent = $parents[0];
            //echo $top_parent;
            // get all catgories of this top parent
            mysql_connect($this->host, $this->user, $this->password) or $this->fail();
            mysql_set_charset('utf8');
            mysql_select_db($this->db);
            $mptt = new Zebra_Mptt();
            $child_cat = array_keys($mptt->get_children($top_parent));
            $child_cat[] = $top_parent; // inbclude parent category itself

            unset($child_cat[array_search($cat_id, $child_cat)]); // remove product category
            //print_r($child_cat);
            if ($child_cat) {
                //get remaining product ids
                $new_limit = $related_product_limit - $product_count;
                $q = 'select id from ' . $this->prefix . 'products where categories in (' . implode(',', $child_cat) . ') order by RAND() limit 0,' . $new_limit;
                $other_product_ids = $this->row_array_list($q, 'id');
                $product_ids = array_merge($product_ids, $other_product_ids);
            }
        }
        //print_r($product_ids);
        if ($product_ids) {
            return $this->get_product_from_ids($product_ids);
        }

        return false;
    }

    function get_reviews_from_product_id($product_id) {
        $q = '
                select *, r.id as review_id  from ' . $this->prefix . 'reviews r
                join ' . $this->prefix . 'clients c on r.client_id = c.id
                where r.product_id = "' . $product_id . '"
            ';
        return $this->result_array($q);
    }

    function get_review_from_id($id) {
        $q = 'select * from ' . $this->prefix . 'reviews where id="' . $id . '"';
        return $this->row_array($q);
    }


    function get_cart_array_of_logged_in_user($user_id){
        $q = 'select product_price_id, quantity from '.$this->prefix.'cart where client_id = "'.$user_id.'"';
        $result_array  = $this->result_array($q);
        $cart_array = array();
        if($result_array){
            foreach($result_array as $r){
                $cart_array[$r['product_price_id']] = $r['quantity'];
            }
            return $cart_array;
        }else{
            return $cart_array;
        }
    }
    
    function get_products_from_product_price_ids($cart_array){
        
        if(!$cart_array){ return array(); }
        
        $product_price_id_array = array_keys($cart_array);
        
        global $cookie;
        
        $products = array();

        $proq = 'select pp.id as product_price_id, pp.weight, p.id,p.name as product_name,p.images,cat.name as cat_name,cat.id as cat_id, ROUND((pp.price + (pp.price * pp.tax/100)),2) as pprice_with_tax, ROUND((pp.offer_price + (pp.offer_price * pp.tax/100)),2) as offer_price_with_tax' 
                . ' from ' . $this->prefix . 'products as p'
                . ' join ' . $this->prefix . 'categories as cat on p.categories = cat.id'
                . ' join ' . $this->prefix . 'product_price as pp on pp.product_id = p.id'
                . ' where pp.id in (' . implode(',', $product_price_id_array) . ')'
                . ' and p.active = 1'
                . ' and pp.in_stock = 1'
                . ' and pp.city_id =' . ($cookie->isset_key('city') ? $cookie->get_array('city', 'id') : '');
        
       $products = $this->result_array($proq);
        
        return $products;
    }

    /*
     * -------------------------------
     * get_orders
     * -------------------------------
     * get login users placed orders
     * 
     */

    function get_orders($user_id) {
        $q = 'select * from ' . $this->prefix . 'orders where id_client="' . $user_id . '" and guest = "0"';
        return $this->result_array($q);
    }

    /*
     * -------------------------------
     * get_order_product
     * -------------------------------
     * get order detail
     * 
     */

    function get_order_product($order_id, $order_code) {
        $order = array();        
        $q = 'select o.* from ' . $this->prefix . 'orders o'
                . ' where o.id = ' . $order_id . ' and o.code_order ="' . $order_code.'"';
        $order = $this->row_array($q);        
        
        if(!empty($order)){            
            $op_q = 'select op.* from ' . $this->prefix . 'order_products op'
                    . ' join ' . $this->prefix . 'orders o on o.id=op.order_id'
                    . ' where o.id=' . $order_id;
            $order['products'] = $this->result_array($op_q);
        }
        
        return $order;
    }

    // -------------SPECIAL FUNCTIONS------------------------------
}

$db = new dbo();
?>