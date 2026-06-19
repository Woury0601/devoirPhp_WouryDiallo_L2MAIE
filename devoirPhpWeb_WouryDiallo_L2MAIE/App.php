<?php 
require_once __DIR__."/views/View.php";
require_once __DIR__."/services/CompteService.php";
final class App{
    public static function main(): void
    {
     do {
            echo "1-Creer une wallet\n";
            echo "2-Faire un depot\n";
            echo "3-Faire un retrait\n";
            echo "4-Listrer les transactions effectuees\n";
            echo "5-Quitter\n";
            $choix=(int)readline("Votre choix: ");

            switch ($choix) {
                case 1:
                   
                    break;
                case 2:

                    break;
                case 3:
                    
                    break;
                case 4:
                    
                    break;
                case 5:
                    echo "Au revoir!\n";
                    break;
                default:
                    echo "Choix invalide. Veuillez réessayer.\n";
            }
     } while ($choix  != 5);
   
    
    }

}

App::main();