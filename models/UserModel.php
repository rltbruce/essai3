<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement UserModel
 * @author Bruce
 * @version 1.1.3
 *
 */
class UserModel extends CI_Model{
    /**
     * Recuperation de donnee de la table UserModel
     * @author Bruce
     * @version 1.1.3
     */
    public function __construct() {
        $this->userTbl = 'users';
    }
    /**
	 *  get rows from the users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getRows($params = array()){
        $this->db->select('*');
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
    /**
	 *  Insert user information
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function insert($data = array()) {
        //add created and modified data if not included
        $date_now= date("Y-m-d H:i:s");
        if(!array_key_exists("created", $data)){
            $data['created'] = $date_now;
        }
        if(!array_key_exists("modified", $data)){
            $data['modified'] = $date_now;
        }
        
        //insert user data to users table
        $insert = $this->db->insert($this->userTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();
        }else{
            return false;
        }
    }
    /**
	 *  Get User By Name user information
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
	 *  get all rows from the users table
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getAllRows()
    {
        $this->db->select('users.id AS id');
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
        $this->db->select('users.dateSingoff AS dateSingoff');
        $this->db->select('users.phone AS phone');
        $this->db->select('users.ribPaiementFirst AS ribPaiementFirst');
        $this->db->select('users.bicPaiementFirst AS bicPaiementFirst');
        $this->db->select('users.ribUploadFirst AS ribUploadFirst');
        $this->db->select('users.ribPaiementLast AS ribPaiementLast');
        $this->db->select('users.bicPaiementLast AS bicPaiementLast');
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
	 *  get by id from the users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
	public function getById($id = 0) {
        $this->db->select('users.id AS id');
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
        $this->db->select('users.dateSingoff AS dateSingoff');
        $this->db->from($this->userTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Update from the users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
	public function editData($id,$data){
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('modified', $resultNow);
        $this->db->where('id', $id);
        $this->db->update($this->userTbl, $data);
    }
    /**
	 *  Get User Exist Patient from the users table avec parametre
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
	 *  Insert from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function insertUser($data = array())
    {
		$date = new DateTime('now');
        $resultNow = $date->format('Y-m-d H:i:s');
        $data = array(
            'username'  => $data['username'],
            'type_user' => $data['type_user'],
            'name'      => $data['name'],
            'email'     => $data['email'],
            'tel'       => $data['tel'],
            'adresse'   => $data['adresse'],
            'pays'   => $data['pays'],
            'ville'   => $data['ville'],
            'codepostal'   => $data['codepostal'],
            'rue'   => $data['rue'],
            'name_bankPaiementFirst'   => $data['name_bankPaiementFirst'],
            'bicPaiementFirst'   => $data['bicPaiementFirst'],
            'type_user' => $data['type_user'], 
            'password'  => $data['password'],
            'gender'    => $data['gender'],
            'created'   => $resultNow,
			'status'    => $data['status'],
            'role'      => $data['role'],
            'ribPaiementFirst'=> $data['ribPaiementFirst'],
            'ribUploadFirst'=> $data['ribUploadFirst'],
            'carteGrise'=> $data['carteGrise'],
            'idEtude'=> $data['idEtude'],
            'dateModifPwd'   => $resultNow
        );
        $this->db->insert($this->userTbl, $data);
        return $this->db->insert_id();
    }
    /**
	 *  Update from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateUser($data = array(),$id)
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
	 *  Update from users table avec parametre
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
	 *  delete from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function retraitUser($id=0){
        $this->db->where('id', $id);
        $this->db->delete($this->userTbl);
    }
    /**
	 *  Update status from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateStatus($id){
        $updateData=array("status"=>"1");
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
	 *  Get User By type from users table avec parametre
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
	 *  Insert from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function insertByMail($data = array())
    {
		$date = new DateTime('now');
        $resultNow = $date->format('Y-m-d H:i:s');
        $data = array(
            'username'  => $data['username'],
            'type_user' => $data['type_user'],
            'name'      => $data['name'],
            'email'     => $data['email'],
            'tel'       => $data['tel'],
            'adresse'   => $data['adresse'],
            'type_user' => $data['type_user'], 
            'password'  => $data['password'],
            'gender'    => $data['gender'],
            'created'   => $resultNow,
            'status'    => $data['status'],
            'role'      => $data['role'],
            'ribPaiementFirst'=> $data['ribPaiementFirst'],
            'ribUploadFirst'=> $data['ribUploadFirst'],
            //'carteGrise'=> $data['carteGrise'],
            'idEtude'=> $data['idEtude'],
            //'dateModifPwd'   => $resultNow,
            'id_user_createur'=>$data['id_user_createur'],
            'id_demande'=>$data['id_demande'],
            'ribPaiementLast'=>$data['ribPaiementLast'],
            'noPatient'=>$data['noPatient'],
            'pays'   => $data['pays'],
            'ville'   => $data['ville'],
            'codepostal'   => $data['codepostal'],
            'rue'   => $data['rue'],
            'bicPaiementFirst'   => $data['bicPaiementFirst'],
            'bicPaiementLast'   => $data['bicPaiementLast'],
            'name_bankPaiementFirst'   => $data['name_bankPaiementFirst'],
            'name_bankPaiementLast'   => $data['name_bankPaiementLast']
        );
        $this->db->insert($this->userTbl, $data);
       
        return $this->db->insert_id();
    }
    /**
	 *  Update from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateUserById($data = array(),$id)
    {
        $this->db->where("id",$id);
        $this->db->update($this->userTbl, $data);
    }
    /**
	 *  Get User from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserByIdObjet($id)  {
        $this->db->where("id", $id);
        $q = $this->db->get($this->userTbl);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
     //GET user Ajouter by Bruce 18052022 
    /**
	 *  Get User Inscription from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
     public function getUserInscription($id) {
        $this->db->select('users.id AS id_user,
                            users.username AS username,
                            users.name AS name,
                            users.email AS email,
                            users.tel AS tel,
                            users.adresse AS adresse,
                            users.pays AS pais,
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
                            users.name_bankPaiementLast AS name_bankPaiementLast');
        $this->db->select('etudes.*');
        $this->db->select('devise.symbole_rib as symbole_rib,devise.symbole as symbole');
       
        $this->db->from('users');
        $this->db->join('etudes','etudes.id=users.idEtude');
        $this->db->join('devise','devise.id=etudes.idDevise');
        $this->db->where('users.id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Set from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function _setRib($rib) {
        return array(
            'ribUploadFirst'      =>      $rib['ribUploadFirst'],
            'bicPaiementFirst'    =>      $rib['bicPaiementFirst'],
            'name_bankPaiementFirst'  =>  $rib['name_bankPaiementFirst'],
            'idEtude'             =>      $rib['idEtude'],
            'ribPaiementFirst'    =>      $rib['ribPaiementFirst']
        );
    }
    /**
	 *  Update from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function UpdateRib($id, $rib) {
        $this->db->set($this->_setRib($rib))
                            ->where('id', (int) $id)
                            ->update("users");
        if($this->db->affected_rows() === 1) {
            return true;
        }else{
            return null;
        }
    }
    /**
	 *  Check User Status from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function checkUserStatus($email,$status) {
        $sql = "select * FROM users where email = ? and status = ?" ;
        $result =$this->db->query($sql,array($email,$status))->result();
        if($result)
        {   
            return $result;
        }
        else
        {
            return array();
        }
    }
    /**
	 *  Check User Existe from users table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function checkUserExiste($email) {
        $sql = "select * FROM users where email = ?" ;
        $result =$this->db->query($sql,array($email))->result();
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }
    /**
	 *  Récuperation user par email, password, status.
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserByEmailMdpStat($data){
        $email= $data['email'];
        $password= $data['password'];
        $status= $data['status'];
        $sql = "select * FROM users where email = ? and password = ? and status = ?" ;
        $result =$this->db->query($sql, array($email,$password,$status))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Mise à jour login_code,tentative pour user.(Mobile)
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateUserLoginTentativeBymail($data){
        $updateData=array("login_code"=>$data['login_code'],"tentative"=>$data['tentative']);
        $this->db->where("email",$data['email']);
        $this->db->update($this->userTbl,$updateData);
    }
    /**
	 *  Récuperation user par email,status.(Mobile)
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserByEmailStat($data){

        $email= $data['email'];
        $status= $data['status'];
        $sql = "select * FROM users where email = ? and status = ? " ;
        $result =$this->db->query($sql, array($email,$status))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Update Status Mobile avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateStatusMobile($id){
        $updateData=array("status"=>"1","login_code"=>null);
        $this->db->where("id",$id);
        $this->db->update($this->userTbl,$updateData);
    }
    /**
	 *  Update User Status tentative By mail avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateUserStatustentativeBymail($data){
        $updateData=array("status"=>$data['status'],"tentative"=>$data['tentative']);
        $this->db->where("email",$data['email']);
        $this->db->update($this->userTbl,$updateData);
    }
    /**
	 *  Update User tentative By mail avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateUserTentativeBymail($data){
        $updateData=array("tentative"=>$data['tentative']);
        $this->db->where("email",$data['email']);
        $this->db->update($this->userTbl,$updateData);
    }
    /**
	 *  Get User By Email avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserByEmail($email) {
        $sql = "select * FROM users where email = ?" ;
        $result =$this->db->query($sql, array($email))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Get User By Email Password Mobile avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserByEmailPasswordMobile($email,$password) {
        $sql = "select * FROM users where email = ? and password = ?" ;
        $result =$this->db->query($sql,array($email,$password))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Set User Password Mobile avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function setUserPasswordMobile($password,$id){
        $updateData=array("password"=>$password);
        $this->db->where("id",$id);
        $this->db->update($this->userTbl,$updateData);
    }
    /**
	 *  Set User Password Expired Mobile avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function setUserPasswordExpiredMobile($password,$id){
        $date = new DateTime('now');
        $now = $date->format('Y-m-d H:i:s');
        $updateData=array("password"=>$password,"dateModifPwd"=>$now);
        $this->db->where("id",$id);
        $this->db->update($this->userTbl,$updateData);
    }
    /**
	 *  Get User By Email Secondlogin avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserByEmailSecondlogin($email,$login_code) {

        $sql = "select * FROM users where email = ? and login_code = ?" ;
        $result =$this->db->query($sql, array($email, $login_code))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Update Login code Mobile avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateLogincodeMobile($email,$secondlogin){
        $updateData=array("login_code"=>$secondlogin);
        $this->db->where("email",$email);
        $this->db->update($this->userTbl,$updateData);
    }
    /**
	 *  Get User By Id avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserById($id) {
        $sql = "select users.*,etudes.code,etudes.symboleRib,etudes.nombreRib,etudes.nombreBic,etudes.nombrePhone
                    FROM users
                    left join etudes on etudes.id= users.idEtude where users.id = ?" ;
        $result =$this->db->query($sql,array($id))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Update User Mobile avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateUserMobile($data = array(),$id)
    {
        $this->db->where("id",$id);
        $this->db->update($this->userTbl, $data);
        return $id;
    }
    /**
	 *  Check Appareil Mobile avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function checkAppareilMobile($email,$uniqueid) {
        $sql = "select * FROM appareil inner join users on users.id=appareil.id_user where users.email = ? and appareil.unique_id = ?" ;
        $result =$this->db->query($sql,array($email,$uniqueid))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Update Status Login avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateStatusLogin($email)
    {
        $updateData=array("status"=>"3");
        $this->db->where("email",$email);
        $this->db->update($this->userTbl,$updateData);
        return $email;
    }
    /**
	 *  Update tentative avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updatetentative($email){
        $updateData = array("tentative"=>"0");
        $this->db->where("email",$email);
        $this->db->update($this->userTbl,$updateData);
    }
    /**
	 *  Tentative avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function tententives($email) {
        // Récupérer la valeur actuelle de "tentative" pour l'utilisateur
        $query = $this->db->get_where('users', array('email' => $email));
        $user = $query->row();

        $tentative = $user->tentative + 1;

        // Mettre à jour la valeur de "tentative" dans la base de données
        $this->db->where('email', $email);
        $this->db->update('users', array('tentative' => $tentative));

        return $tentative;
    }
    /**
	 *  Update tentative USER avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updatetentativeUSER($id){
        $updateData = array("tentative"=>"0");
        $this->db->where("id",$id);
        $this->db->update($this->userTbl,$updateData);
    }

    /**
	 *  insert account activation
     *  @author Bruce
     *  @version 1.1.4
	 */
    public function insertActivationToken($data){
        $data = array(
            'id_user' => $data['id_user'],
            'token' => $data['token'],
            'created_date' =>$data['created_date']);
        $this->db->insert("account_activate", $data);
        
        return $this->db->insert_id();
    }
    /**
	 *  Check Token
     *  @author Bruce
     *  @version 1.1.4
	 */
    public function checkActivationToken($token) {
        $sql = "select * FROM account_activate where token = ?" ;
        $result =$this->db->query($sql,array($token))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Check Token user
     *  @author Bruce
     *  @version 1.1.4
	 */
    public function checkUserToken($data) {
        $token = $data['token'];
        $sql = "select id as id,token as token, id_user as id_user,created_date as created_date, DATEDIFF(CURDATE(), created_date) AS difference_date
                    FROM account_activate
                    where token = ?" ;
        $result =$this->db->query($sql,array($token))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  delete Token user
     *  @author Bruce
     *  @version 1.1.4
	 */
    public function supprimerToken($id) {
        $result = false;
        $this->db->where_in('id', $id);
        $this->db->delete('account_activate');
        
        if ($this->db->affected_rows() > 0) {
            $result =  true;
        }
        return $result;
    }
    /**
	 *  Get User By Email et Id
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserByEmailId($email,$id) {

        $sql = "select * FROM users where email = ? and id != ?" ;
        $result =$this->db->query($sql,array($email,$id))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }

    /**
	 *  Get User By Id
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function findById($id)  {
        $this->db->select('*')
        ->where("users.id", $id);
        $q = $this->db->get("users");
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
    
}