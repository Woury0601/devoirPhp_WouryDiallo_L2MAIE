<?php

class CompteService
{
    private CompteRepository $compteRepository;
    private TransactionRepository $transactionRepository;

    public function __construct(
        compteRepository $compteRepository,
        TransactionRepository $transactionRepository
    ) {
        $this->compteRepository = $compteRepository;
        $this->transactionRepository = $transactionRepository;
    }

    public function creerCompte(string $nom,string $prenom,string $telephone,string $code,int $solde = 0): void {

        if (empty(trim($nom))) {
            throw new Exception("Le nom est obligatoire.");
        }

        if (empty(trim($prenom))) {
            throw new Exception("Le prénom est obligatoire.");
        }

        if (empty(trim($telephone))) {
            throw new Exception("Le téléphone est obligatoire.");
        }

        if (empty(trim($code))) {
            throw new Exception("Le code est obligatoire.");
        }

        if ($solde < 0) {
            throw new Exception("Le solde doit être positif ou nul.");
        }

        if ($this->compteRepository->RechercheParTel($telephone)) {
            throw new Exception("Ce numéro de téléphone existe déjà.");
        }

        if ($this->walletRepository->RechercheParCode($code)) {
            throw new Exception("Ce code existe déjà.");
        }

        $compte = new Compte(null,$nom,$prenom,$telephone,$code,$solde);
       
    }


    public function faireDepot(string $tel, float $montant): void
    {
        if ($montant <= 0) {
            throw new Exception("Le montant doit être supérieur à zéro.");
        }

        $compte = $this->walletRepository->RechercheParTel($telephone);

        if (!$compte) {
            throw new Exception("Wallet introuvable.");
        }

        $nouveauSolde = $compte->getSolde() + $montant;

        $compte->setSolde($nouveauSolde);

        $this->compteRepository->updateSolde(
            $compte->getId(),
            $nouveauSolde
        );

        $transaction = new Transaction(
            null,
            uniqid("DEP"),
            $montant,
            date('Y-m-d H:i:s'),
            "DEPOT",
            0,
            $wallet->getId()
        );

        $this->transactionRepository->save($transaction);
    }


    public function faireRetrait(string $telephone, float $montant): void
    {
        if ($montant <= 0) {
            throw new Exception("Le montant doit être supérieur à zéro.");
        }

        $compte = $this->walletRepository->RechercheParTel($telephone);

        if (!$compte) {
            throw new Exception("Wallet introuvable.");
        }

      

 
    }

   

}