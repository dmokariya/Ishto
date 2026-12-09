<?php
error_reporting(0); 
require_once 'database_config.php';
class PCGDb extends PDO{
    
    
    private $strDriver = 'mysql';
    private $strHost;
    private $strDB;
    private $strUser;
    private $strPass;
    public $strWhere            =   '';
    public $strAction           =   '';
    public $strSQL              =   '';
    public $strGroupBy          =   '';
    public $strOrderBy          =   '';
    public $strLimit            =   '';
    public $intLastInsertedId   =   '';
    public $intTotalRows        =   '';
    protected $strTableName     =   '';
    protected $arrFields        =   array();
    protected $objDB            =   null;
    protected $arrFieldValues   =   array();
    public $SITEURL             =   "https://ishtoapp.com/";
    public $root	=   "https://ishtoapp.com/";
    public $INFO_MAIL  =   "hello@ishtoapp.com";
	public $FDBK_MAIL  =   "dinesh@ishtoapp.com";
    //public $FDBK_MAIL  =   "archana@eliteinfoworld.com";
    function __construct($strHost='', $strDB='', $strUser='', $strPass='')
    {
        global $db_strHost;
        global $db_strDB;
        global $db_strUser;
        global $db_strPass;
        $this->strHost = $db_strHost;
        $this->strDB = $db_strDB;
        $this->strUser = $db_strUser;
        $this->strPass = $db_strPass;
        
        try{
            
            if($strHost != ''){$this->strHost = $strHost;}
            if($strDB != ''){$this->strDB = $strDB;}
            if($strUser != ''){$this->strUser = $strUser;}
            if($strPass != ''){$this->strPass = $strPass;}
            
            $this->objDB        =   new PDO("mysql:host=".$this->strHost.";dbname=".$this->strDB.";",$this->strUser,$this->strPass,array(PDO::ATTR_PERSISTENT => true));
            if($this->objDB)
            {
                return $this->objDB;
            }
            else
            {
                echo "Database Connection Failed.";die;
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function getAll($strSQL, $arrFields=array(), $strWhere='', $strGroupBy='', $strOrderBy='', $intStart='', $intNum='')
    {
        try
        {
            $this->strAction    =   'SELECT';
            if(is_array($arrFields) && !empty($arrFields))
            {
                $this->strTableName = $strSQL;
                $this->arrFields    =   $arrFields;
                $this->setWhere($strWhere);
                $this->setGroupBy($strGroupBy);
                $this->setOrderBy($strOrderBy);
                $this->setLimit((string)$intStart, (string)$intNum);
                $this->generateSQL();
            }
            else
            {
                if(preg_match("/^insert/",$strSQL))
                {
                    $this->strAction    =   'INSERT';
                }
                if(preg_match("/^update/",$strSQL))
                {
                    $this->strAction    =   'UPDATE';
                }
				if(preg_match("/^delete/",$strSQL))
                {
                    $this->strAction    =   'DELETE';
                }
                $this->strSQL       =   $strSQL;
		    }
            return $this->executeQuery();
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    
    function executeQuery()
    {
        try{
            if($this->strSQL != '')
            {
                
                    $objStmt = $this->objDB->prepare($this->strSQL);
                
                switch(strtoupper($this->strAction))
                {
                    case 'SELECT':
                        $objStmt->execute();
                        $arrReturn  = $objStmt->fetchAll(PDO::FETCH_ASSOC);
                        $objStmt = $this->objDB->prepare("SELECT FOUND_ROWS() as totalcount");
                        $objStmt->execute();
                        $arrTemp = $objStmt->fetch();
                        $this->intTotalRows = $arrTemp['totalcount'];
                        unset($arrTemp);unset($objStmt);
                        return $arrReturn;
                        break;
                    case 'INSERT':
                        $objStmt->execute();
                        //echo $this->objDB->lastInsertId();die;
                            return $this->objDB->lastInsertId();
                        break;
                    case 'UPDATE':
                        $objStmt->execute();
                           // return $this->objDB->lastInsertId();
							return $objStmt->rowCount();
                        break;
                    case 'DELETE':
                        $objStmt->execute();
                         //   return $this->objDB->lastInsertId();
						 return $objStmt->rowCount();
                        break;
                    default:
                }
             }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function setWhere($strWhere = '')
    {
        try{
            if($strWhere != '')
            {
                $this->strWhere =   ' WHERE '.$strWhere;
            }
            else
            {
                $this->strWhere = '';
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function setGroupBy($strGroupBy = '')
    {
        try{
            if($strGroupBy != '')
            {
                $this->strGroupBy =  ' GROUP BY '. $strGroupBy;
            }
            else
            {
                $this->strGroupBy = '';
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function setOrderBy($strOrderBy = '')
    {
        try{
            if($strOrderBy != '')
            {
                $this->strOrderBy =  ' ORDER BY '. $strOrderBy;
            }
            else
            {
                $this->strOrderBy   =   '';
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function setLimit($intStart='', $intNum='')
    {
        try{
            if($intStart != '' && $intNum != '')
            {
                $this->strLimit =   ' LIMIT '.$intStart.', '.$intNum;
            }
            else
            {
                $this->strLimit = '';
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function getSQL()
    {
        try{
            return $this->strSQL;
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    // Quotes a value for the places where the query is still written by hand.
    function escape($strValue)
    {
        return $this->objDB->quote((string)$strValue);
    }
    function generateSQL()
    {
        try{
            $strSQL     =   '';
            switch (strtoupper($this->strAction))
            {
                case 'SELECT':
                        $strSQL = 'SELECT SQL_CALC_FOUND_ROWS '.@implode(", ", $this->arrFields);
                        if(trim($this->strTableName) != ''):
                            $strSQL .= ' FROM '.$this->strTableName;
                        endif;
                        $strSQL .=  $this->strWhere;
                        $strSQL .=  $this->strGroupBy;
                        $strSQL .=  $this->strOrderBy;
                        $strSQL .=  $this->strLimit;
                        $this->strSQL   =   $strSQL;
                    break;
                case 'UPDATE':
                        $strSQL = 'UPDATE '.$this->strTableName;
                        $arrTemp    =   array();
                        foreach($this->arrFields as $intKey=>$strValue)
                        {
                            $arrTemp[] =  $strValue.' = "'.  addslashes($this->arrFieldValues[$intKey]).'"';
                        }
                        $strSQL .=  ' SET '.@implode(", ", $arrTemp);
                        unset($arrTemp);
                        $strSQL .=  $this->strWhere;
                        $this->strSQL   =   $strSQL;
                    break;
                case 'INSERT':
                    $strSQL =   'INSERT INTO '.$this->strTableName;
                    $arrTemp    =   array();
                    foreach($this->arrFields as $intKey=>$strValue)
                    {
                        $arrTemp['field'][] =   $strValue;
                        $arrTemp['value'][] =   addslashes($this->arrFieldValues[$intKey]);
                    }
                    $strSQL .=   ' ( '.@implode(", ", $arrTemp['field']).' ) VALUES ( "'.@implode('", "', $arrTemp['value']).'" )';
                    $this->strSQL   =   $strSQL;
                    break;
				case 'DELETE':
                    $strSQL =   'DELETE FROM '.$this->strTableName;
                    $strSQL .=  $this->strWhere;
                    $this->strSQL   =   $strSQL;
                    break;
                default;
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
}
class PCGData extends PCGDb{
    private $strPrimaryKey   =   '';
    function __construct()
    {
        //call parent class constuctor...
        parent::__construct();
    }
    function setTableDetails($strTableName, $strPrimaryKey)
    {
        try{
            if($strTableName != '')
            {
                $this->strTableName =   $strTableName;
            }
            else
            {
                echo "Table Name not selected.";exit;
            }
            
            if($strPrimaryKey != '')
            {
                $this->strPrimaryKey    =   $strPrimaryKey;
                $this->arrFields        =   array();
                $this->arrFieldValues   =   array();
            }
            else
            {
                echo "Primary Key not defined.";exit;
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    
    function setFieldValues($strFieldName, $strFieldValue='')
    {
        try{
            if($strFieldName != '')
            {
                $this->arrFields[]      =   $strFieldName;
                $this->arrFieldValues[] =   $strFieldValue;
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    
    function update()
    {
        try{
            $this->strAction    =   'UPDATE';
            $this->generateSQL();
            $this->intLastInsertedId = $this->executeQuery();
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function insert()
    {
        try{
            $this->strAction    =   'INSERT';
            $this->generateSQL();
            $this->intLastInsertedId = $this->executeQuery();
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
	function delete()
    {
        try{
            $this->strAction    =   'DELETE';
            $this->generateSQL();
			$this->executeQuery();
            $this->intDeletedId = $this->executeQuery();
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function register($strTableName,$arrFields = array(),$strFlag = 0,$strVerified='email',$strSubject = "",$strMessage = "")
    {
        try
        {            
            if($strTableName!='' && !empty($arrFields) && $strVerified!='')
            {
                $strWhere       =   " ".$strVerified." = '".$arrFields[$strVerified]."'";  
                $arrData        =   $this->getAll($strTableName, array_keys($arrFields), $strWhere);
                $intCount       =   $this->intTotalRows;
                if($intCount==0)
                {
                      $this->setTableDetails($strTableName,'id'); 
                      foreach($arrFields as $intKey=>$strValue):
                        $this->setFieldValues($intKey,$strValue);
                      endforeach;
                      $this->insert();
                      if($strFlag==1)
                      {
                        $headers = "From: " . strip_tags($this->strFromEmail) . "\r\n";
                        $headers .= "Reply-To: ". strip_tags($this->strFromEmail) . "\r\n";
                        $headers .= "MIME-Version: 1.0\r\n";
                        $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
                       // mail($arrFields['email'],$strSubject,$strMessage,$headers);
                      }
                      return $this->intLastInsertedId;
                }
                else
                {
                    return 0;
                }
            }
            else
            {
                echo "Table Name and register Array is required";exit;
            }
        }
        catch(Exception $objException)
        {
            echo $objException->getMessage();exit;
        }
    }
    function login($strTableName,$arrFields = array(),$strVerified='email',$strEmail="",$strPassword="")
    {
        try
        {
            if($strTableName!='' && !empty($arrFields) && $strEmail!='' && $strPassword!='')
            {
                 // Table and column names cannot be bound, so only plain names are accepted here.
                 if(!preg_match('/^[a-zA-Z0-9_]+$/', $strTableName) || !preg_match('/^[a-zA-Z0-9_]+$/', $strVerified))
                 {
                     return 0;
                 }
                 $strSQL         =   "SELECT ".@implode(", ", $arrFields)." FROM ".$strTableName." WHERE ".$strVerified." = ? AND status = '1' LIMIT 2";
                 $objStmt        =   $this->objDB->prepare($strSQL);
                 $objStmt->execute(array($strEmail));
                 $arrData        =   $objStmt->fetchAll(PDO::FETCH_ASSOC);
                 $this->intTotalRows =   count($arrData);

                 if($this->intTotalRows !== 1 || !is_array($arrData[0]))
                 {
                     return 0;
                 }

                 // The panel still carries md5 rows from 2016. Accept either an
                 // md5 or a password_hash value, and upgrade the md5 on success.
                 $strStored = isset($arrData[0]['password']) ? $arrData[0]['password'] : '';
                 $blnMd5    = (strlen($strStored) === 32 && md5($strPassword) === $strStored);

                 if(!$blnMd5 && !password_verify($strPassword, $strStored))
                 {
                     return 0;
                 }

                 if($blnMd5)
                 {
                     $objUpd = $this->objDB->prepare("UPDATE ".$strTableName." SET password = ? WHERE id = ?");
                     $objUpd->execute(array(password_hash($strPassword, PASSWORD_DEFAULT), $arrData[0]['id']));
                 }

                 return $arrData;
            }
            else 
            {
                echo "Table Name and Credential are required";exit;
            }
        } 
        catch (Exception $objException) 
        {
            echo $objException->getMessage();exit;
        }
    }
	// Procedure Start
	function register_user($arrData = array())
    {
		$sql= 'CALL reg_usr(?,?,?,?,?,?,?,?,?,?,?)' ;		//	Put Placeholders for parameters.
		$statement = $this->objDB->prepare($sql);			//	Sanitize the statement.
        
		$statement->execute($arrData);						//	Execute Call with array of parameters.
        
		if($statement->rowCount() == 1)
        {
			$statement->rowCount();
			$statement->setFetchMode(PDO::FETCH_OBJ) ;
			while($row = $statement->fetch())
            {
                return $row;  
            }
        }
        else
        {
            return  0;   
        }
    }
	function verify_usr($arrData = array())
    {
        $sql= 'CALL vry_usr(?)' ;							//	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;			//	Sanitize the statement.
		$statement->execute($arrData) ;						//	Execute Call with array of parameters.
		if($statement->rowCount() == 1)
        {
			$statement->rowCount();
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
			while( $row = $statement->fetch() )
            {
               return $row;  
            }
        }
        else
        {
            return  0;   
        }
    }
	function login_usr($arrData = array())
    {
    
		$sql= 'CALL lgn_usr(?,?,?,?)' ;		//	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;
        //			//	Sanitize the statement.
		$statement->execute($arrData) ;	
    					//	Execute Call with array of parameters.
		if($statement->rowCount() == 1)
        {
			$statement->rowCount();
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
			while( $row = $statement->fetch())
            {
               return $row;  
            }
        }
        else
        {
       
            return  0;   
        }
    }
	function follwuser($arrData = array())
    {  
        $sql= 'CALL follow(?,?)' ;										//	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;						//	Sanitize the statement.
        $statement->execute($arrData) ;									//	Execute Call with array of parameters.
        if($statement->rowCount() == 1)
        {
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
            while( $row = $statement->fetch() )
            {
              return $row;  
            }
        }
        else
        {
            return  0;   
        }
    }
	function unfollwuser($arrData = array())
    {  
        $sql= 'CALL unfollow(?,?)' ;									//	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;						//	Sanitize the statement.
        $statement->execute($arrData) ;									//	Execute Call with array of parameters.
        if($statement->rowCount() == 1)
        {
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
            while($row = $statement->fetch())
            {
              return $row;  
            }
        }
        else
        {
            return  0;   
        }
    }
	function blk_user($arrData = array())
    {
        $sql= 'CALL blk_usr(?,?)' ;										//	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;						//	Sanitize the statement.
        $statement->execute($arrData) ;									//	Execute Call with array of parameters.
        if($statement->rowCount() == 1)
        {
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
            while( $row = $statement->fetch() )
            {
                return $row;  
            }
        }
        else
        {
           return  0;   
        }
    }
	function AddFeed($arrData = array()){
		$sql= 'CALL addfdbk(?,?,?)' ;									//	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;						//	Sanitize the statement.
        $statement->execute($arrData) ;									//	Execute Call with array of parameters.
        if($statement->rowCount() == 1)
        {
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
            while($row = $statement->fetch())
            {
              return $row;  
            }
        }
        else
        {
            return  0;   
        }
	}
	function country_All($arrData = array()){
		$sql= 'CALL cntryAll(?)' ;									    //	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;						//	Sanitize the statement.
		$statement->execute($arrData) ;									//	Execute Call with array of parameters.
        if($statement->rowCount() == 1)
        {
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
            while($row = $statement->fetch())
            {
              return $row;  
            }
        }
        else
        {
            return  0;   
        }
	}
	function Uprofle_Edit($arrData = array())
    {
        $sql= 'CALL profle_edit(?,?,?,?,?,?,?,?,?,?,?,?)' ;		//	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;			//	Sanitize the statement.
		$statement->execute($arrData) ;						//	Execute Call with array of parameters.
		if($statement->rowCount() == 1)
        {
			$statement->rowCount();
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
			while( $row = $statement->fetch())
            {
               return $row;  
            }
        }
        else
        {
            return  0;   
        }
    }
	function Ucomp_Edit($arrData = array())
    {
		$sql= 'CALL compny_edit(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)' ;		//	Put Placeholders for parameters.
        $statement = $this->objDB->prepare($sql) ;			//	Sanitize the statement.
		$statement->execute($arrData) ;						//	Execute Call with array of parameters.
		if($statement->rowCount() == 1)
        {
			$statement->rowCount();
            $statement->setFetchMode(PDO::FETCH_OBJ) ;
			while($row = $statement->fetch())
            {
               return $row;  
            }
        }
        else
        {
            return  0;   
        }
    }
	// Procedure END
}
if(!isset($objData)){
   $objData = new PCGData();
}
?>
