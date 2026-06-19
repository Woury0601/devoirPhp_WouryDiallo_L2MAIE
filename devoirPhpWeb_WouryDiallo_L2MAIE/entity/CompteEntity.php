<?php
require_once dirname(__DIR__)."/entity/TransactionEntity.php";
class CompteEntity{
    private static int $counter=0;
    private int $id;
    private int $solde=0;
    private string $nom;
    private string $code;
    private string $tel;
    private array $transactions;
 }
public function __construct( string $nom,int $solde,string $code, string $tel,int|null $id=null)
    {
            if ($id === null) {
                CompteEntity::$counter++;
                $this->id = CompteEntity::$counter;
            } else {
                $this->id = $id;
            }
        $this->nom = $nom;
        $this->tel = $tel;
        $this->solde=$solde;
        $this->code=$code;
        $this->transactions = [];
    }

    public function enregisterTransaction(TransactionEntity $transactions): void
    {
        $this->transactions[] = $transactions;
    }
    public function mestransactions(): array
    {
        return $this->transactions;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }


    public function getTel(): string
    {
        return $this->tel;
    }
    public function getSolde(): string
    {
        return $this->solde;
    }
    public function getCode(): string
    {
        return $this->code;
    }
    public function __toString()
    {
         return "Id=" . $this->id . ", Nom='" . $this->nom . "', Code='" . $this->code . "', Solde='" . $this->solde . "', Telephone='" . $this->telephone . "'}";
    }
