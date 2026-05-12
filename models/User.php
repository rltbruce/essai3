<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement User
 * @author Bruce
 * @version 1.1.3
 *
 */
class User extends CI_Model{
    /**
     * Recuperation de donnee de la table User
     * @author Bruce
     * @version 1.1.3
     */
    function __construct() {
        $this->userTbl = 'users';
    }
    /**
	 *  get rows from User table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getRows($params = array()){
        $this->db->select('users.id AS id');        
        $this->db->select('users.idEtude AS idEtude');
        $this->db->select('users.name AS name');
        $this->db->select('users.username AS username');
        $this->db->select('users.gender AS gender');
        $this->db->select('users.ville AS ville');
        $this->db->select('users.codepostal AS codepostal');
        $this->db->select('users.adresse AS adresse');
        $this->db->select('users.type_user AS type');
        $this->db->select('users.email AS email');
        $this->db->select('users.created AS created');
        $this->db->select('users.modified AS modified');
        $this->db->select('users.role AS role');
        $this->db->select('users.status AS status');
        $this->db->select('users.type_user AS type_user');
        $this->db->select('users.password AS password');
        $this->db->select('users.dateModifPwd AS dateModifPwd');
        $this->db->select('users.phone AS phone');
        $this->db->select('users.ribPaiementFirst AS ribPaiementFirst');
        $this->db->select('users.bicPaiementFirst AS bicPaiementFirst');
        $this->db->select('users.idcodepaysFirst AS idcodepaysFirst');
        $this->db->select('users.idcodepaysLast AS idcodepaysLast');
        $this->db->select('users.ribUploadFirst AS ribUploadFirst');
        $this->db->select('users.ribPaiementLast AS ribPaiementLast');
        $this->db->select('users.bicPaiementLast AS bicPaiementLast');
        $this->db->select('users.name_bankPaiementFirst AS name_bankPaiementFirst');
        $this->db->select('users.name_bankPaiementLast AS name_bankPaiementLast');
        $this->db->select('users.rue AS rue');
        $this->db->select('users.tel AS tel');
        $this->db->select('users.ribUploadLast AS ribUploadLast');
        $this->db->select('users.login_code AS login_code');
        $this->db->select('users.idEtude AS idEtude');
        $this->db->select('etudes.pays AS pays');
        
        // Ajoutez l'information de symbole_RIB
        $this->db->select('code_pays.symbole_RIB as symbole_RIB');
        $this->db->select('code_pays.nombre_BIC as nombre_BIC');
        $this->db->select('code_pays.nombre_RIB as nombre_RIB');
        $this->db->select('code_pays.nombre_Tel as nombre_Tel');
        
        $this->db->from($this->userTbl);
        $this->db->join('etudes', 'etudes.id = users.idEtude', 'left');
        $this->db->join('code_pays', 'code_pays.id = users.idcodepaysFirst', 'left');
    
        // Récupérer les données en fonction des conditions passées en paramètre
        if(array_key_exists("conditions", $params)){
            foreach ($params['conditions'] as $key => $value) {
                if ($key == 'id') {
                    // Préciser l'origine de l'id pour éviter les ambiguïtés
                    $this->db->where('users.id', $value);
                } else {
                    $this->db->where($key, $value);
                }
            }
    }

    if(array_key_exists("id", $params)){
        $this->db->where('users.id', $params['id']); // Précisez "users.id"
        $query = $this->db->get();
        $result = $query->row_array();
    } else {
        // set start and limit
        if(array_key_exists("start", $params) && array_key_exists("limit", $params)){
            $this->db->limit($params['limit'], $params['start']);
        } elseif(!array_key_exists("start", $params) && array_key_exists("limit", $params)){
            $this->db->limit($params['limit']);
        }
        $query = $this->db->get();
        if(array_key_exists("returnType", $params) && $params['returnType'] == 'count'){
            $result = $query->num_rows();
        } elseif(array_key_exists("returnType", $params) && $params['returnType'] == 'single'){
            $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
        } else {
            $result = ($query->num_rows() > 0)?$query->result_array():FALSE;
        }
    }

    // Return the fetched data
    return $result;
}
    /* fiche 130 */
    function getRowsPseudoImage($params = array()){
        $this->db->select('users.id AS id');        
        $this->db->select('users.idEtude AS idEtude');
        $this->db->select('users.name AS nom');
        $this->db->select('users.username AS prenom');
        $this->db->select('users.gender AS gender');
        $this->db->select('users.type_user AS type');
        $this->db->select('users.email AS email');
        $this->db->select('users.created AS created');
        $this->db->select('users.modified AS modified');
        $this->db->select('users.role AS role');
        $this->db->select('users.status AS status');
        $this->db->select('users.type_user AS type_user');
        $this->db->select('users.password AS password');
        $this->db->select('users.dateModifPwd AS dateModifPwd');
        $this->db->select('users.phone AS phone');
        $this->db->select('users.ribPaiementFirst AS ribPaiementFirst');
        $this->db->select('users.bicPaiementFirst AS bicPaiementFirst');
        $this->db->select('users.ribUploadFirst AS ribUploadFirst');
        $this->db->select('users.ribPaiementLast AS ribPaiementLast');
        $this->db->select('users.bicPaiementLast AS bicPaiementLast');
        $this->db->select('users.name_bankPaiementFirst AS name_bankPaiementFirst');
        $this->db->select('users.name_bankPaiementLast AS name_bankPaiementLast');
        $this->db->select('users.rue AS rue');
        $this->db->select('users.tel AS tel');
        $this->db->select('users.ribUploadLast AS ribUploadLast');
        $this->db->select('users.login_code AS login_code');
        $this->db->select('users.idEtude AS idEtude');
        $this->db->select('etudes.pays AS pays');
        $this->db->select('code_pays.symbole_RIB as symbole_RIB');
        $this->db->from($this->userTbl);
        $this->db->join('etudes','etudes.id=users.idEtude','left');
        $this->db->join('code_pays','code_pays.id=demandes.idcodepays', 'left');
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        if(array_key_exists("id",$params)){
            $this->db->where('users.id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit'],$params['start']);
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit']);
            }
            $query = $this->db->get();
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $query->num_rows();
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
            }else{
                $result = ($query->num_rows() > 0)?$query->result_array():FALSE;
            }
        }
        
        //return fetched data
        return $result;
    }
    /**
	 *  Insert from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function insert($data = array()) {
        //add created and modified data if not included
        if(!array_key_exists("created", $data)){
            $data['created'] = date("Y-m-d H:i:s");
        }
        if(!array_key_exists("modified", $data)){
            $data['modified'] = date("Y-m-d H:i:s");
        }
        
        //insert user data to users table
        $insert = $this->db->insert($this->userTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    /**
	 *  Get User By Name from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserByName($name){
        $this->db->select('*');
        $this->db->from($this->userTbl);
        $this->db->where('name',$name);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get All rows from user table
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getAllRows()
    {
        $this->db->select('users.id AS id');        
        $this->db->select('users.idEtude AS idEtude');
        $this->db->select('users.name AS nom');
        $this->db->select('users.username AS prenom');
        $this->db->select('users.gender AS gender');
        $this->db->select('users.type_user AS type');
        $this->db->select('users.email AS email');
        $this->db->select('users.created AS created');
        $this->db->select('users.modified AS modified');
        $this->db->select('users.role AS role');
        $this->db->select('users.status AS status');
        $this->db->select('users.type_user AS type_user');
        $this->db->select('users.password AS password');
        $this->db->select('users.dateModifPwd AS dateModifPwd');
        /* fiche 130 */
        //$this->db->select('users.phone AS phone');
        $this->db->select('users.tel AS phone');
        $this->db->select('users.ribPaiementFirst AS ribPaiementFirst');
        //$this->db->select('users.bicPaiementFirst AS bicPaiementFirst');
        $this->db->select('users.ribUploadFirst AS ribUploadFirst');
        $this->db->select('users.ribPaiementLast AS ribPaiementLast');
        //$this->db->select('users.bicPaiementLast AS bicPaiementLast');
        $this->db->select('users.ribUploadLast AS ribUploadLast');
        $this->db->select('users.login_code AS login_code');
        $this->db->select('users.idEtude AS idEtude');
        $this->db->select('etudes.code AS code');
        
        $this->db->from($this->userTbl);
        $this->db->join('etudes','etudes.id=users.idEtude','left');
        $query = $this->db->get();
        return $query->result();
    }
    /**
	 *  Get by id from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
	public function getById($id = 0) {
        $this->db->select('users.id AS id');
        $this->db->select('users.idEtude AS idEtude');
        $this->db->select('users.name AS nom');
        $this->db->select('users.login_code AS login_code');
        $this->db->select('users.username AS prenom');
        $this->db->select('users.gender AS gender');
        $this->db->select('users.type_user AS type');
        $this->db->select('users.email AS email');
        $this->db->select('users.created AS created');
        $this->db->select('users.modified AS modified');
        $this->db->select('users.role AS role');
        $this->db->select('users.type_user AS type_user');
        $this->db->select('users.status AS status');
        $this->db->select('users.password AS password');
        $this->db->select('users.dateModifPwd AS dateModifPwd');
        $this->db->from($this->userTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Update from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
	function editData($id,$data){
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('modified', $resultNow);
        $this->db->where('id', $id);
        $this->db->update($this->userTbl, $data);
    }
    /**
	 *  Get User Exist Patient from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserExistPatient($name,$userrname,$pass){
        $this->db->select('*');
        $this->db->from($this->userTbl);
        $this->db->where('name',$name);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Insert from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function insertUser($data = array())
    {
		$date = new DateTime('now');
        $resultNow = $date->format('Y-m-d H:i:s');
        $data = array(
            'username'  => $data['username'],
            'category' => $data['category'],
            'type_user' => $data['type_user'],
            'name'      => $data['name'],
            'email'     => $data['email'],
            'tel'       => $data['tel'],
            'pays'      => $data['pays'],
            'ville'     => $data['ville'],
            'codepostal'   => $data['codepostal'],
            'rue'       => $data['rue'],
            'adresse'   => $data['adresse'],
            'type_user' => $data['type_user'], 
            'password'  => $data['password'],
            'gender'    => $data['gender'],
            'created'   => $resultNow,
			'status'    => $data['status'],
            'role'      => $data['role'],
            'name_bankPaiementFirst'=> $data['name_bankPaiementFirst'],
            /* fiche 145 */ 
            'idcodepaysFirst'=> $data['idcodepaysFirst'],
            'bicPaiementFirst'=> $data['bicPaiementFirst'],
            'ribPaiementFirst'=> $data['ribPaiementFirst'],
            'ribUploadFirst'=> $data['ribUploadFirst'],
            'carteGrise'=> $data['carteGrise'],
            'idEtude'=> $data['idEtude'],
            'dateModifPwd'   => $resultNow,
            "society_name " => $data['society_name']
        );
        $this->db->insert($this->userTbl, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    /**
	 *  Update from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function updateUser($data = array(),$id)
    {
        $date = new DateTime('now');
        $resultNow = $date->format('Y-m-d H:i:s');
        $data = array(
            'username'  => $data['username'],
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => $data['password'],
            'gender'    => $data['gender'],
            //'created'   => $data['created'],
            //'modifed'   => $data['modified'],
            'status'    => $data['status'],
            'role'      => $data['role'],
            'type_user'      => $data['type_user'],
            'dateModifPwd'      => $resultNow
        );
        $this->db->where("id",$id);
        $this->db->update($this->userTbl, $data);
        
        return $id;
    }
    /**
	 *  Update from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updatePatient($data = array(),$id)
    {
        $this->db->where("id",$id);
        $this->db->update($this->userTbl, $data);
        return $id;
    }
    /**
	 *  Update from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateLast($data = array(),$id)
    {
        $this->db->where("id",$id);
        $this->db->update($this->userTbl, $data);
        return $id;
    }
    /**
	 *  Update from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function retraitUser($id=0){
        $this->db->where('id', $id);
        $this->db->delete($this->userTbl);
    }
    /**
	 *  Update from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function updateStatus($id){
        $updateData=array("status"=>'1');
        $this->db->where("id",$id);
        $this->db->update($this->userTbl,$updateData);
    }
   
    /**
     * Auto login utilisateur dans PRS
     *
     * @param array $params
     * @return array
     */
    public function where(array $params = array())
    {
        $key = key($params);
        $this->db->select('*');
        $this->db->from($this->userTbl);
        $result = $this->db->where($key, $params[$key])->get();

        return $result->row_object();
    }
    /**
	 *  Get User By type from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserBytype($typeUser){
        $this->db->select('*');
        $this->db->from($this->userTbl);
        $this->db->where('type_user',$typeUser);
        $query = $this->db->get();
        return $query->result_array();
    }
    /**
	 *  Get User Inscription from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    /* fiche 145 */ 
    public function getUserInscription($id) {
        $this->db->select('
            users.id AS id_user,
            users.username AS username,
            users.idEtude AS idEtude,
            users.name AS name,
            users.email AS email,
            users.tel AS tel,
            users.adresse AS adresse,
            users.pays AS paysuser,
            users.ville AS ville,
            users.rue AS rue,
            users.codepostal AS codepostal,
            users.ribPaiementFirst AS ribPaiementFirst,
            users.ribPaiementLast AS ribPaiementLast,
            users.ribUploadFirst AS ribUploadFirst,
            users.ribUploadLast AS ribUploadLast,
            users.bicPaiementFirst AS bicPaiementFirst,
            users.bicPaiementLast AS bicPaiementLast,
            users.name_bankPaiementFirst AS name_bankPaiementFirst,
            users.name_bankPaiementLast AS name_bankPaiementLast,
            users.idcodepaysFirst AS idcodepaysFirst ,
            users.idcodepaysLast AS idcodepaysLast 
                            
        ');
        $this->db->select('etudes.*');
        $this->db->select('devise.symbole_rib as symbole_rib,devise.symbole as symbole');
        /* fiche 145 */ 
        $this->db->select('cp1.nombre_RIB as nombre_RIB_first, cp2.nombre_RIB as nombre_RIB_last');
       
        $this->db->from('users');
        $this->db->join('etudes','etudes.id=users.idEtude');
        $this->db->join('devise','devise.id=etudes.idDevise');
        /* fiche 145 */ 
        $this->db->join('code_pays as cp1', 'cp1.id = users.idcodepaysFirst','left');
        $this->db->join('code_pays as cp2', 'cp2.id = users.idcodepaysLast','left');
        
        $this->db->where('users.id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get User by id from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserById($id) {
        $sql = "select users.*,etudes.code,etudes.symboleRib,etudes.nombreRib,etudes.nombreBic,etudes.nombrePhone
                    FROM users
                    left join etudes on etudes.id= users.idEtude 
                    where users.id='".$id."'" ;
        $result =$this->db->query($sql)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Check email User from user table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function checkemailUser($email,$id)
    {               
        $sql=" select *
               from users
                        where 
                        email= '".$email."'               
                        and id !='".$id."'";
            return $this->db->query($sql)->result();             
    
    }

    /**
     * r�cup�re le nom complet de l'utilisateur
     * 
     * @param int $user_id
     * @version 2.0.1
     */
    public function getUserFullnameById($user_id) {
        $this->db->select("username, name");
        $this->db->from($this->userTbl);
        $this->db->where("id",$user_id);
        $query = $this->db->get();
        return $query->result_array();
    }

    
    /**
	 *  get rows from User table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getRowspseudo($params = array()){
        $this->db->select('SUBSTRING(name,1,2) as name,SUBSTRING(username,1,1) as username,email as email, id as id,name as nameNonPseudo,username as usernameNonPseudo,type_user as type_user');
        $this->db->from($this->userTbl);
       
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("id",$params)){
            $this->db->where('id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit'],$params['start']);
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit']);
            }
            $query = $this->db->get();
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $query->num_rows();
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
            }else{
                $result = ($query->num_rows() > 0)?$query->result_array():FALSE;
            }
        }
        
        //return fetched data
        return $result;
    }

    public function getColumnsById(array $columns, int $id) {
        foreach($columns as $column){
            $this->db->select($column);
        }
        $this->db->from($this->userTbl);
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row();
    }
    
    public function update_user($userId, $updateData)
    {
        // Récupérer le session_id actuel
        $sessionId = $this->session->userdata('sessionIdApp');

        // Définir les variables MySQL pour le trigger
        $this->db->query("SET @current_session_id = " . $this->db->escape($sessionId));

        // Récupérer db_user et host depuis user_sessions
        $userSession = $this->db->select('db_user, host')
                                ->from('user_sessions')
                                ->where('session_id', $sessionId)
                                ->get()
                                ->row_array();

        if ($userSession) {
            $this->db->query("SET @current_user_name = " . $this->db->escape($userSession['db_user']));
            $this->db->query("SET @current_user_ip = " . $this->db->escape($userSession['host']));
        } else {
            $this->db->query("SET @current_user_name = 'unknown'");
            $this->db->query("SET @current_user_ip = 'unknown'");
        }

        // Récupérer les anciennes données
        $oldData = $this->db->select('*')->from('users')->where('id', $userId)->get()->row_array();
        if (!$oldData) return false;

        // Ne conserver que les colonnes modifiées
        $changedData = [];
        foreach ($updateData as $key => $value) {
            if (!array_key_exists($key, $oldData)) continue;
            if ($oldData[$key] != $value) {
                $changedData[$key] = $value;
            }
        }

        if (empty($changedData)) return true;

        // Mise à jour
        $this->db->where('id', $userId)->update('users', $changedData);

        // Trigger AFTER UPDATE s'occupera de audit_log
        $this->db->query("
        DELIMITER $$

DROP TRIGGER IF EXISTS audit_update_users$$

CREATE TRIGGER audit_update_users
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    DECLARE current_db_user VARCHAR(255);
    DECLARE current_host VARCHAR(100);
    DECLARE changed JSON;

    SET changed = JSON_OBJECT();

    -- Récupérer les infos depuis user_sessions
    SELECT db_user, host
    INTO current_db_user, current_host
    FROM user_sessions
    WHERE session_id = @current_session_id
    LIMIT 1;
    -- Vérifie chaque colonne et n'insère que celles modifiées
    IF OLD.username <> NEW.username THEN SET changed = JSON_INSERT(changed, '$.username', NEW.username); END IF;
    IF OLD.type_user <> NEW.type_user THEN SET changed = JSON_INSERT(changed, '$.type_user', NEW.type_user); END IF;
    IF OLD.name <> NEW.name THEN SET changed = JSON_INSERT(changed, '$.name', NEW.name); END IF;
    IF OLD.email <> NEW.email THEN SET changed = JSON_INSERT(changed, '$.email', NEW.email); END IF;
    IF OLD.password <> NEW.password THEN SET changed = JSON_INSERT(changed, '$.password', NEW.password); END IF;
    IF OLD.gender <> NEW.gender THEN SET changed = JSON_INSERT(changed, '$.gender', NEW.gender); END IF;
    IF OLD.phone <> NEW.phone THEN SET changed = JSON_INSERT(changed, '$.phone', NEW.phone); END IF;
    IF OLD.created <> NEW.created THEN SET changed = JSON_INSERT(changed, '$.created', NEW.created); END IF;
    IF OLD.modified <> NEW.modified THEN SET changed = JSON_INSERT(changed, '$.modified', NEW.modified); END IF;
    IF OLD.status <> NEW.status THEN SET changed = JSON_INSERT(changed, '$.status', NEW.status); END IF;
    IF OLD.role <> NEW.role THEN SET changed = JSON_INSERT(changed, '$.role', NEW.role); END IF;
    IF OLD.login_code <> NEW.login_code THEN SET changed = JSON_INSERT(changed, '$.login_code', NEW.login_code); END IF;
    IF OLD.ribPaiementFirst <> NEW.ribPaiementFirst THEN SET changed = JSON_INSERT(changed, '$.ribPaiementFirst', NEW.ribPaiementFirst); END IF;
    IF OLD.ribPaiementLast <> NEW.ribPaiementLast THEN SET changed = JSON_INSERT(changed, '$.ribPaiementLast', NEW.ribPaiementLast); END IF;
    IF OLD.ribUploadLast <> NEW.ribUploadLast THEN SET changed = JSON_INSERT(changed, '$.ribUploadLast', NEW.ribUploadLast); END IF;
    IF OLD.ribUploadFirst <> NEW.ribUploadFirst THEN SET changed = JSON_INSERT(changed, '$.ribUploadFirst', NEW.ribUploadFirst); END IF;
    IF OLD.adresse <> NEW.adresse THEN SET changed = JSON_INSERT(changed, '$.adresse', NEW.adresse); END IF;
    IF OLD.pays <> NEW.pays THEN SET changed = JSON_INSERT(changed, '$.pays', NEW.pays); END IF;
    IF OLD.ville <> NEW.ville THEN SET changed = JSON_INSERT(changed, '$.ville', NEW.ville); END IF;
    IF OLD.codepostal <> NEW.codepostal THEN SET changed = JSON_INSERT(changed, '$.codepostal', NEW.codepostal); END IF;
    IF OLD.name_bankPaiementFirst <> NEW.name_bankPaiementFirst THEN SET changed = JSON_INSERT(changed, '$.name_bankPaiementFirst', NEW.name_bankPaiementFirst); END IF;
    IF OLD.name_bankPaiementLast <> NEW.name_bankPaiementLast THEN SET changed = JSON_INSERT(changed, '$.name_bankPaiementLast', NEW.name_bankPaiementLast); END IF;
    IF OLD.rue <> NEW.rue THEN SET changed = JSON_INSERT(changed, '$.rue', NEW.rue); END IF;
    IF OLD.bicPaiementFirst <> NEW.bicPaiementFirst THEN SET changed = JSON_INSERT(changed, '$.bicPaiementFirst', NEW.bicPaiementFirst); END IF;
    IF OLD.bicPaiementLast <> NEW.bicPaiementLast THEN SET changed = JSON_INSERT(changed, '$.bicPaiementLast', NEW.bicPaiementLast); END IF;
    IF OLD.tel <> NEW.tel THEN SET changed = JSON_INSERT(changed, '$.tel', NEW.tel); END IF;
    IF OLD.noPatient <> NEW.noPatient THEN SET changed = JSON_INSERT(changed, '$.noPatient', NEW.noPatient); END IF;
    IF OLD.carteGrise <> NEW.carteGrise THEN SET changed = JSON_INSERT(changed, '$.carteGrise', NEW.carteGrise); END IF;
    IF OLD.idEtude <> NEW.idEtude THEN SET changed = JSON_INSERT(changed, '$.idEtude', NEW.idEtude); END IF;
    IF OLD.dateModifPwd <> NEW.dateModifPwd THEN SET changed = JSON_INSERT(changed, '$.dateModifPwd', NEW.dateModifPwd); END IF;

    -- Insérer uniquement si au moins une colonne a changé
IF JSON_LENGTH(changed) > 0 THEN
        INSERT INTO audit_log(
            session_id,
            db_user,
            host,
            action,
            table_name,
            primary_key_value,
            old_value,
            new_value
        )
        VALUES (
            @current_session_id,
            current_db_user,
            current_host,
            'UPDATE',
            'users',
            NEW.id,
            NULL,
            changed
        );
    END IF;
END$$

DELIMITER ;

        ")->result();
        return true;
    }

    /* fiche 134 */
    /**
	 *  get rows from User table avec parametre
     *  @author Bruce
     *  @version 2.2.1
	 */
    function updateStatusLogin($email)
    {
        $updateData=array("status"=>"2");
        $this->db->where("email",$email);
        $this->db->update($this->userTbl,$updateData);
        return $email;
    }
    function updatetentative($email)
    {
        // Incrémenter la tentative de connexion
        $this->db->set('tentative', 'tentative+1', FALSE);
        $this->db->where('email', $email);
        $this->db->update($this->userTbl);
        return $email;
    }
    function updatetentativenull($email)
        {
            $updateData=array("tentative"=>"0");
            $this->db->where("email",$email);
            $this->db->update($this->userTbl,$updateData);
            return $email;
        }
        // Modèle
    function getTentativeByEmail($email) {
        $query = $this->db->get_where('users', array('email' => $email));
        if ($query->num_rows() > 0) {
            return $query->row()->tentative;  // Récupérer la colonne tentative
        }
        return 0;  // Si l'email n'existe pas, on renvoie 0
    }
}