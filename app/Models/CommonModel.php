<?php

namespace App\Models;

use CodeIgniter\Model;

class CommonModel extends Model
{
    protected $table      = 'contract_clients';
    protected $primaryKey = 'id';
    protected $allowedFields = ['client_name', 'pan', 'amount', 'due_date', 'address'];

public function getSingleRow($table, $where = [])
{
    return $this->db
        ->table($table)
        ->where($where)
        ->get()
        ->getRow();
}

	public function insertData($table,$data=array())
	{
      $query = $this->db->table($table);
	  $result = $query->insert($data);
      return  $this->db->insertID();
	}

	public function updateData($table,$data =array(),$condition= array())
	{
			$query = $this->db->table($table);
			return  $query->update($data, $condition);
		 
	}
    public function updateData1($table, $data = [], $condition = [])
    {
        $builder = $this->db->table($table);
        $result = $builder->update($data, $condition);
    
        $lastQuery = $this->db->getLastQuery();
        log_message('debug', "Last Executed Update Query: " . $lastQuery);
    
        return $result;
    }


    public function deleteData($table, $condition = [])
    {
        return $this->db->table($table)->where($condition)->delete();
    }
    

	
	// fetch single record
	public function fs($table,$condition= array())
	{
		$query= $this->db->table($table);
		return $query->getWhere($condition)->getrow();
	}

	public function fs_desc($table,$condition= array(),$column = 'id',$sort_order = 'desc')
	{
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition)->getrow();
	}

	public function allFetch($table,$condition= array(),$column = 'id',$sort_order = 'asc',$limit = NULL,$offset = NULL)
	{		
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition,$limit,$offset)->getResult();
	}
	public function distinctFetch($table, $column,$condition=array())
{
    $builder = $this->db->table($table);
    $builder->select($column)->distinct();
     if (!empty($condition)) {
        $builder->where($condition);
    }
    return $builder->get()->getResult();
}

public function distinctFetch1($table, $columns, $condition = array())
{
    $builder = $this->db->table($table);
    $builder->select($columns)->distinct(); // $columns can be array or comma-separated string
    if (!empty($condition)) {
        $builder->where($condition);
    }
    return $builder->get()->getResult();
}


    public function allFetchd($table,$condition= array(),$column = 'id',$sort_order = 'desc',$limit = NULL,$offset = NULL)
	{		
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition,$limit,$offset)->getResult();
		
	}
    public function all_fetch_array($table,$condition= array(),$column = 'id',$sort_order = 'asc',$limit = NULL,$offset = NULL)
	{		
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition,$limit,$offset)->getResult('array');
		
	}

	public function allCount($table,$condition= array())
	{
		$query= $this->db->table($table);
		return $query->where($condition)->countAllResults();
		
	}
		public function all_fetcharray($table,$condition= array(),$limit = NULL,$offset = NULL)
	{
		$query= $this->db->table($table);

		return $query->getWhere($condition,$limit,$offset)->getResultArray();
		
	}
	
	public function all_fetch_grp($table,$condition= array(),$col = NULL)
	{
		$query = $this->db->table($table);
		$query->select('*');
		$query->groupBy($col);
		return $query->getWhere($condition)->getResult();
		 
	}

		public function fsarray($table,$condition= array())
	{
		$query= $this->db->table($table);
		return $query->getWhere($condition)->getRowArray();
		
	}
// Helper function for base64 URL encoding
public function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode($input) {
    $remainder = strlen($input) % 4;
    if ($remainder) {
        $padlen = 4 - $remainder;
        $input .= str_repeat('=', $padlen);
    }
    return base64_decode(strtr($input, '-_', '+/'));
}

function decodeJWT($jwt) {
    // Split the JWT into its three parts
    list($headerEncoded, $payloadEncoded, $signatureEncoded) = explode('.', $jwt);

    // Decode the header and payload
    $header = $this->base64UrlDecode($headerEncoded);
    $payload = $this->base64UrlDecode($payloadEncoded);

    // Convert the decoded strings to JSON objects
    $header = json_decode($header, true);
    $payload = json_decode($payload, true);

    return array(
        'header' => $header,
        'payload' => $payload,
        'signature' => $signatureEncoded
    );
}

// JWT END
// CONVERT PRICE
public	function  convertPrice($price){
  $ectualPrice ='';
  
  ///// money format 
  
        $decimal = (string)($price - floor($price));
        $money = floor($price);
        $length = strlen($money);
        $delimiter = '';
        $money = strrev($money);

        for($i=0;$i<$length;$i++){
            if(( $i==3 || ($i>3 && ($i-1)%2==0) )&& $i!=$length){
                $delimiter .=',';
            }
            $delimiter .=$money[$i];
        }

        $result = strrev($delimiter);
        $decimal = preg_replace("/0\./i", ".", $decimal);
        $decimal = substr($decimal, 0, 3);

        if( $decimal != '0'){
            $result = $result.$decimal;
        }
        
        return $result;

}

  // Generate random dark color

function renderUserAvatar($name) {
    $name = trim($name);
    $words = explode(' ', $name);
    $initials = '';

    if (count($words) == 1) {
        $initials = strtoupper(substr($words[0], 0, 1));
    } elseif (count($words) == 2) {
        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    } else {
        $initials = strtoupper(substr($words[0], 0, 1));
    }

     $colors = [
        '#2C3E50', // Midnight Blue
        '#8E44AD', // Dark Purple
        '#2980B9', // Belize Hole (blue)
        '#27AE60', // Green Sea
        '#C0392B', // Dark Red
        '#D35400', // Pumpkin (dark orange)
        '#7D3C98', // Amethyst
        '#16A085', // Teal
        '#E91E63', // Dark Pink
        '#6C3483', // Wisteria
        '#2874A6', // Strong Blue
        '#1B4F72', // Dark Cerulean
        '#117A65', // Deep Green
        '#AF601A', // Dark Gold
        '#922B21', // Burgundy
        '#512E5F', // Dark Violet
        '#1F618D', // Blue Sapphire
        '#154360', // Prussian Blue
        '#3498db', // Blue
        '#2ecc71', // Green
        '#9b59b6', // Purple
        '#e74c3c', // Red
        '#f39c12', // Orange
        '#1abc9c', // Teal
        '#d35400', // Dark Orange
        '#8e44ad', // Dark Purple
        '#16a085', // Dark Teal
        '#27ae60', // Dark Green
        '#2980b9', // Dark Blue
        '#c0392b', // Dark Red
    ];

    // Pick random color from palette
    $bgColor = $colors[array_rand($colors)];

    return '<div style="display: flex; align-items: center; gap: 10px;">
                <span class="useravtar" style="
                    background-color: ' . $bgColor . ';
                    width: 35px; height: 35px; border-radius: 50%;
                    display: flex; align-items: center; justify-content: center;
                    color: white; font-weight: bold; font-size: 14px;
                    text-transform: uppercase;">
                    ' . $initials . '
                </span>
                <span>' . htmlspecialchars($name) . '</span>
            </div>';
}
function renderUserAvatarBig($name) {
    $name = trim($name);
    $words = explode(' ', $name);
    $initials = '';

    if (count($words) == 1) {
        $initials = strtoupper(substr($words[0], 0, 1));
    } elseif (count($words) == 2) {
        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    } else {
        $initials = strtoupper(substr($words[0], 0, 1));
    }

     $colors = [
        '#2C3E50', // Midnight Blue
        '#8E44AD', // Dark Purple
        '#2980B9', // Belize Hole (blue)
        '#27AE60', // Green Sea
        '#C0392B', // Dark Red
        '#D35400', // Pumpkin (dark orange)
        '#7D3C98', // Amethyst
        '#16A085', // Teal
        '#E91E63', // Dark Pink
        '#6C3483', // Wisteria
        '#2874A6', // Strong Blue
        '#1B4F72', // Dark Cerulean
        '#117A65', // Deep Green
        '#AF601A', // Dark Gold
        '#922B21', // Burgundy
        '#512E5F', // Dark Violet
        '#1F618D', // Blue Sapphire
        '#154360', // Prussian Blue
        '#3498db', // Blue
        '#2ecc71', // Green
        '#9b59b6', // Purple
        '#e74c3c', // Red
        '#f39c12', // Orange
        '#1abc9c', // Teal
        '#d35400', // Dark Orange
        '#8e44ad', // Dark Purple
        '#16a085', // Dark Teal
        '#27ae60', // Dark Green
        '#2980b9', // Dark Blue
        '#c0392b', // Dark Red
    ];

    // Pick random color from palette
    $bgColor = $colors[array_rand($colors)];

    return '<div style="display: flex; align-items: center; justify-content:center">
                <span class="useravtar" style="
                    background-color: ' . $bgColor . ';
                    width: 80px; height: 80px; border-radius: 50%;
                    display: flex; align-items: center; justify-content: center;
                    color: white; font-weight: bold; font-size: 24px;
                    text-transform: uppercase;">
                    ' . $initials . '
                </span>
            </div>';
}


//end here
}
