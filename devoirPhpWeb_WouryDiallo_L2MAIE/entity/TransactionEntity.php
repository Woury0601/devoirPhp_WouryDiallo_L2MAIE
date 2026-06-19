<?php
require_once dirname(__DIR__)."/entity/CompteEntity.php";
require_once dirname(__DIR__)."/entity/typeTransactionEnum.php";
class TransactionEntity {
    private static int $counter=0;
    private int $id;
    private DateTime $date;
    private CompteEntity $compte;
    private typeTransactionEnum $type;
    }