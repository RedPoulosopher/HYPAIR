<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EntiteReseauxSociauxSeeder extends Seeder
{
    public function run(): void
    {
        $reseaux = DB::table('reseaux_sociaux')
            ->pluck('id', 'nom');

        $associations = [
            'bde' => [
                'Instagram' => 'https://instagram.com/bde_demo',
                'Facebook' => 'https://facebook.com/bde_demo',
                'TikTok' => 'https://tiktok.com/@bde_demo',
                'Discord' => 'https://discord.gg/bde_demo',
            ],

            'bds' => [
                'Instagram' => 'https://instagram.com/bds_demo',
                'Facebook' => 'https://facebook.com/bds_demo',
            ],

            'bda' => [
                'Instagram' => 'https://instagram.com/bda_demo',
                'YouTube' => 'https://youtube.com/@bda_demo',
                'TikTok' => 'https://tiktok.com/@bda_demo',
            ],

            'bdh' => [
                'Instagram' => 'https://instagram.com/bdh_demo',
                'Facebook' => 'https://facebook.com/bdh_demo',
            ],

            'air' => [
                'Instagram' => 'https://instagram.com/air_demo',
                'GitHub' => 'https://github.com/air-demo',
                'Discord' => 'https://discord.gg/air_demo',
            ],

            'robotique' => [
                'Instagram' => 'https://instagram.com/robotique_demo',
                'GitHub' => 'https://github.com/robotique-demo',
            ],

            'musique' => [
                'Instagram' => 'https://instagram.com/musique_demo',
                'YouTube' => 'https://youtube.com/@musique_demo',
            ],

            'photo' => [
                'Instagram' => 'https://instagram.com/photo_demo',
            ],

            'solidarite' => [
                'Instagram' => 'https://instagram.com/solidarite_demo',
                'Facebook' => 'https://facebook.com/solidarite_demo',
            ],

            'esport' => [
                'Instagram' => 'https://instagram.com/esport_demo',
                'Discord' => 'https://discord.gg/esport_demo',
                'TikTok' => 'https://tiktok.com/@esport_demo',
            ],

            'liste_bde' => [
                'Instagram' => 'https://instagram.com/aventuriers_demo',
                'TikTok' => 'https://tiktok.com/@aventuriers_demo',
            ],

            'liste_bda' => [
                'Instagram' => 'https://instagram.com/artfactory_demo',
                'YouTube' => 'https://youtube.com/@artfactory_demo',
            ],
        ];

        foreach ($associations as $entite => $reseauxEntite) {
            foreach ($reseauxEntite as $nomReseau => $url) {
                DB::table('entite_reseaux_sociaux')->insertOrIgnore([
                    'entite_uid' => EntitesSeeder::ENTITES[$entite],
                    'reseau_social_id' => $reseaux[$nomReseau],
                    'url' => $url,
                ]);
            }
        }
    }
}
