<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ControllerAcces;

class CheckControllersEtat extends Command
{
    protected $signature = 'controllers:check-etat';

    protected $description = 'Vérifie le dernier état de chaque contrôleur';

    public function handle()
    {
        ControllerAcces::with('dernierEtat')
            ->chunkById(100, function ($controllers) {

                foreach ($controllers as $controller) {

                    $dernierEtat = $controller->dernierEtat;

                    if (!$dernierEtat) {
                        $controller->relevesEtat()->create([
                                'ouverture' => false,
                                'is_key_inside' => false,
                                'online' => false,
                            ]);
                        continue;
                    }

                    // Vérifier si le dernier update date de plus d'une minute
                    if ($dernierEtat->updated_at->lt(now()->subMinute())) {

                        if ($dernierEtat->online) {

                            // Le contrôleur était en ligne : nouvel état hors ligne
                            $controller->relevesEtat()->create([
                                'ouverture' => false,
                                'is_key_inside' => false,
                                'online' => false,
                            ]);

                        } else {

                            // Déjà hors ligne : actualiser uniquement updated_at
                            $dernierEtat->touch();

                        }
                    }
                }
            });

        return self::SUCCESS;
    }
}
