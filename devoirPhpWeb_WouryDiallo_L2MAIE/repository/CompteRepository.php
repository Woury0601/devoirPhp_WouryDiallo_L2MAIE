<?php 
require_once dirname(__DIR__)."/entity/CompteEntity.php";
final class CompteRepository{

    const TABLENAME="comptes";
    private function __construct()
    {
   
    }

    public static function insert(ClientEntity $compte): int
    {
        $nom=$compte->getNom();
        $solde=$compte->getSolde();
        $code=$compte->getCode();
        $tel=$compte->getTel();
        $sql="INSERT INTO " . self::TABLENAME . " (nom, solde,code, tel) VALUES ('$nom', '$solde', '$code','$tel')";
        
        $sgbd="mysql";
        $host = "127.0.0.1";
        $dbname = "devoirPhpWeb_WouryDiallo_L2MAIE";
        $username = "root";
        $password = "root";
        $port = "3306";
 
         try {
            $pdo = new PDO("$sgbd:host=$host;dbname=$dbname;port=$port", $username, $password);
             $nbreLigneAffectes = $pdo->exec($sql);
            return $nbreLigneAffectes;
         } catch (PDOException $e) {
            echo "Erreur de connexion à la base de données: " . $e->getMessage();
            return 0;
         }
        
    }

    public static function selectAll(): array
    {
            $sql="SELECT * FROM " . self::TABLENAME;
            $sgbd="mysql";
            $host = "127.0.0.1";
            $dbname = "devoirPhpWeb_WouryDiallo_L2MAIE";
            $username = "root";
            $password = "root";
            $port = "3306";
         try {
            $pdo = new PDO("$sgbd:host=$host;dbname=$dbname;port=$port", $username, $password);
               $stmt = $pdo->query($sql);
               $clients = [];
               while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $client = new CompteEntity(
                    $row['nom'],
                    $row['solde'],
                    $row['code'],
                    $row['telephone'],
                    $row['id']
                );
                $comptes[] = $compte;
            }
            return $comptes;
         } catch (PDOException $e) {
            echo "Erreur de connexion à la base de données: " . $e->getMessage();
            return [];
         }
   
    }

}