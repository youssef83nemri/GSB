<?php
class PdoGsb {
	protected $connexion;
    private static $instance = null;

    private function __construct()
    {
        $this->connexion = new PDO('mysql:host=localhost;dbname=gsb_frais','root','');
        $this->connexion->query('SET CHARACTER SET utf8');
    }

    public function __destruct()
    {
        $this->connexion = null;
    }

    public static function getPdoGsb(): PdoGsb
    {
        if (self::$instance == null) {
            self::$instance = new PdoGsb();
        }
        return self::$instance;
    }
	
	public function HashMdp() {
		$requetePrepareGetAll = $this->connexion->prepare (
		'SELECT id,mdp FROM gsb_frais.comptable'
	);
		$requetePrepareGetAll->execute();
		$allVisiteurs = $requetePrepareGetAll->fetchAll(); 
		
		foreach($allVisiteurs as $visiteur) {
		$hashMdp = password_hash($visiteur['mdp'], PASSWORD_DEFAULT);
			$req = $this->connexion->prepare('UPDATE gsb_frais.comptable SET mdp= :hashMdp  WHERE id= :unId ');
			$req->bindParam(':unId', $visiteur['id']);
			$req->bindParam(':hashMdp', $hashMdp);
			$req -> execute();
		}
	
	}
}

		$pdo = PdoGsb::getPdoGsb();
		$pdo->HashMdp();
	