<?php

    interface Authentifiable{
        public function seConnecter();
    }
    interface Affichable {
        public function afficher();
    }

    class Personne {
        private $id;
        private $nom;
        private $email;

    public function __construct($id,$nom,$email){
        $this ->id = $id;
        $this ->nom = $nom;
        $this ->email = $email;
    }
    public function getId(){
        return $this->id;
    }
    public function setId($id){
        $this->id =$id ;
    }
     public function getNom(){
        return $this->nom;
    }
    public function setNom($nom){
        $this->nom =$nom ;
    }
     public function getEmail(){
        return $this->email;
    }
    public function setEmail($email){
        $this->email= $email;
    }
    public function afficherInfos(){
        echo " Le numero d'identification est :" .$this->id . "<br>";
        echo " Le nom est :" .$this->nom . "<br>";
        echo " L'adresse email est :" .$this->email . "<br>";

    }
    }
    abstract class Utilisateur extends Personne implements Authentifiable,Affichable{
        public static $nombresUtilisateurs = 0;
        protected $login;
        protected $motDePasse;

    public function __construct($id,$nom,$email,$login,$motDePasse){
        parent::__construct($id,$nom,$email);
        $this->login =$login;
        $this->motDePasse=$motDePasse;
        self::$nombresUtilisateurs++; 
    }

    public function seConnecter(){
        echo "L'utilisateur".$this->login. "est connecte.<br>";
    }
    abstract public function afficherRole();
    public function afficher(){
        $this->afficherInfos();
    }
    public static function afficherNombre() {
        echo "Nombre total d'utilisateurs créés : " . self::$nombresUtilisateurs . "<br>";
    }
    }
    class Client extends Utilisateur {
        const TAUX_SIMPLE = 0.05;
        const TAUX_PREMIUM = 0.15;
        private $typeClient;

    public function __construct($id, $nom, $email, $login, $motDePasse, $typeClient) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->typeClient = $typeClient;
    }
    public function calculerReduction($montant) {
        $taux = ($this->typeClient == "premium") ? self::TAUX_PREMIUM : self::TAUX_SIMPLE; 
        return $montant * $taux;
    }
    public function afficherInfos() {
        parent::afficherInfos(); 
        echo " Le type de client : " . $this->typeClient ."<br>";
    }
    public function afficherRole(){
        echo "Le role du client est : Client<br>";
    }
    }
    class Employe extends Utilisateur {
        private $salaire; 

    public function __construct($id, $nom, $email, $login, $motDePasse, $salaire) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->salaire = $salaire;
    }

    public function calculerSalaireAnnuel() { 
        return $this->salaire * 12;
    }
     public function afficherRole(){
        echo "Le role de l'employe est : Employe<br>";
    }
    }
    class Administrateur extends Utilisateur {

    public function supprimerUtilisateur() { 
        echo "Utilisateur supprimé par l'administrateur.<br>";
    }
     public function afficherRole(){
        echo "Le role de l'administrateur  est : Administrateur<br>";
    }
    }
    

    
    echo "
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { width: 80%; margin: auto; border: 1px solid #ddd; padding: 20px; background: #f9f9f9; }
        .user-card { border-bottom: 1px solid #ccc; margin-bottom: 10px; padding-bottom: 10px; }
        .title { color: #2c3e50; border-bottom: 2px solid #2c3e50; }
        .valeur { font-weight: bold; color: #e67e22; }
    </style>
    ";

    echo "<div class='container'>";
    echo "<h2 class='title'>Résultats du TP : Gestion des Utilisateurs</h2>";

    
    function afficherUtilisateur(Affichable $u) {
        echo "<div class='user-card'>";
        $u->afficher();
        if ($u instanceof Utilisateur) { $u->afficherRole(); }
        echo "</div>";
    }


    $c = new Client(1, "Sara", "sara@example.com", "sara_dev", "pass1", "premium");
    $e = new Employe(2, "Marc", "marc@work.com", "marc_staff", "pass2", 2500);
    $a = new Administrateur(3, "Admin", "admin@syst.com", "root", "pass3");

    
    afficherUtilisateur($c);
    afficherUtilisateur($e);
    afficherUtilisateur($a);

  
    echo "<h3 class='title'>Tests des calculs</h3>";
    echo "Réduction pour Sara : <span class='valeur'>" . $c->calculerReduction(100) . " €</span><br>";
    echo "Salaire annuel pour Marc : <span class='valeur'>" . $e->calculerSalaireAnnuel() . " €</span><br>";

   
    echo "<h3 class='title'>Statistiques</h3>";
    Utilisateur::afficherNombre(); 

    echo "</div>";