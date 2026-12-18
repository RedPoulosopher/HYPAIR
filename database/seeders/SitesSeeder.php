<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitesSeeder extends Seeder
{
    public function run(): void
    {
        $sites = [
            'douai' => 'Douai',
            'lille' => "Villeneuve-d'Ascq",
            'dunkerque' => 'Dunkerque',
            'valenciennes' => 'Valenciennes',
            'alençon' => 'Alençon'
        ];

        $siteIds = [];

        foreach ($sites as $key => $label) {
            DB::table('sites')->updateOrInsert(
                ['label' => $label],
                ['label' => $label]
            );

            $siteIds[$key] = DB::table('sites')
                ->where('label', $label)
                ->value('id');
        }

        $associations = [
            'douai' => [
                'bde', 'bds', 'bda', 'bdh',
                'air', 'robotique', 'musique',
                'photo', 'solidarite', 'esport',
                'liste_bde', 'liste_bda',
            ],

            'lille' => [
                'bde_lille','bde_lille_fisa','taverne'
            ],

            'dunkerque' => [
                'bde_dunkerque',
            ],

            'valenciennes' => [
                'bde_valenciennes',
            ],

            'alençon' => [
                'bde_alençon',
            ],
        ];

        foreach ($associations as $site => $entites) {
            foreach ($entites as $entite) {
                DB::table('entite_sites')->insertOrIgnore([
                    'entite_uid' => EntitesSeeder::ENTITES[$entite],
                    'site_id' => $siteIds[$site],
                ]);
            }
        }
    }
}
