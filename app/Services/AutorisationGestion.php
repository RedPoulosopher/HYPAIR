<?php

namespace App\Services;

use App\Enums\Permission;
use App\Models\Entite;
use App\Models\FilesRegistre;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Type\Integer;

class AutorisationGestion
{
    /**
     * Vérifie une permission dans une entité
     */
    public static function can(?Permission $perm,?Entite $entite): bool
    {
        $user = Auth::user();
        if (!$user || !$entite) return false;
        if(self::can(Permission::ENTITY_MANAGE,$entite->getParent)) return true;

        $entite_uid=$entite->uid;
        $user_uid = $user->uid;

        /*
        -------------------------------------------------
        1. Perm Super User
        -------------------------------------------------
        */

        $override = DB::table('user_perms')
            ->where('entite_uid', null)
            ->where('user_uid', $user_uid)
            ->where('perm','=', Permission::SUPER_ADMIN)
            ->first();

        if ($override) {
            if($override->add_or_remove === 'add'){
                return true;
            }
        }

        /*
        -------------------------------------------------
        1. USER OVERRIDE (priorité absolue)
        -------------------------------------------------
        */

        $override = DB::table('user_perms')
            ->where('entite_uid', $entite_uid)
            ->where('user_uid', $user_uid);
        if($perm!=null) $override = $override->where('perm','=', $perm->value);
        $override = $override->first();

        if ($override) {
            return $override->add_or_remove === 'add';
        }

        /*
        -------------------------------------------------
        2. ROLES DU USER
        -------------------------------------------------
        */

        $roles_user = DB::table('roles')
            ->join('perm_role_list', 'roles.role_uid', '=', 'perm_role_list.role_uid')
            ->where('roles.entite_uid', $entite_uid)
            ->where('roles.user_uid', $user_uid);


        if($perm!=null) $roles_user = $roles_user->where('perm_role_list.perm', $perm->value);
        return $roles_user->exists();
    }



    /**
     * Protection de page (abort 403)
     */
    public static function require(?Permission $perm,?string $entite_uid, bool $SU=false)
    {
        $entite = Entite::find($entite_uid);
        if($entite){
            if (self::can($perm, $entite)) {
                return $entite;
            }else{
                abort(403);
            }
        }else{
            if(self::isSU() && $SU){
                return null;
            }else{
                abort(403);
            }
        }
    }

    /**
     * Vérifie si l'utilisateur a AU MOINS une permission
     */
    /*public static function any(array $perms, string $entite_uid): bool
    {
        foreach ($perms as $perm) {
            if (self::can($perm, $entite_uid)) {
                return true;
            }
        }

        return false;
    }*/
    /*public static function requireRole( string $entite_uid): void{
        $entite = Entite::find($entite_uid)->exists();
        if(!$entite) abort(403);

        $user = Auth::user();

        if (!$user) abort(403);

        $user_uid = $user->uid;

        /*
        -------------------------------------------------
        1. Perm Super User
        -------------------------------------------------

        $override = DB::table('user_perms')
            ->where('user_uid', $user_uid)
            ->where('perm','=', Permission::SUPER_ADMIN)
            ->first();

        if ($override) {
            if($override->add_or_remove === 'add'){
                return;
            }
        }else{
            if(DB::table('roles')
                ->join('perm_role_list', 'roles.role_uid', '=', 'perm_role_list.role_uid')
                ->where('roles.user_uid', $user_uid)
                ->where('perm_role_list.perm', Permission::SUPER_ADMIN)
                ->exists()){
                return;
            }
        }

        /*
        -------------------------------------------------
        1. USER OVERRIDE (priorité absolue)
        -------------------------------------------------

        $override = DB::table('user_perms')
            ->where('entite_uid', $entite_uid)
            ->where('user_uid', $user_uid)
            ->first();

        if ($override && $override->add_or_remove === 'add') {
            return;
        }

        /*
        -------------------------------------------------
        2. ROLES DU USER
        -------------------------------------------------

        if(DB::table('roles')
            ->join('perm_role_list', 'roles.role_uid', '=', 'perm_role_list.role_uid')
            ->where('roles.entite_uid', $entite_uid)
            ->where('roles.user_uid', $user_uid)
            ->exists())return;

        abort(403);
    }

    public static function require_for_file($perm,string $path,string $disk = 'public'): void{
        self::can_for_file($perm,$path,$disk);
    }

    public static function can_for_file($perm,string $path,string $disk = 'public'): void{
        if(FileService::exists($path,$disk)){
            $file = FilesRegistre::where("path","=",$path)->firstOrFail();
            $json = $file->json_data;
            switch($json['acces']){
                case 'public':
                    return;
                case 'certifier':
                    break;
                case 'imtne':
                    break;
                case 'private':
                    break;

            }
        }
        abort(404);
    }*/

    public static function requireSU(): bool
    {
        if(self::isSU()){
            return true;
        }else{
            abort(403);
        }
    }

    public static function isSU(): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        $user_uid = $user->uid;

        $override = DB::table('user_perms')
            ->where('user_uid', $user_uid)
            ->where('perm','=', Permission::SUPER_ADMIN)
            ->first();

        if ($override) {
            if($override->add_or_remove === 'add'){
                return true;
            }
        }

        return false;
    }
}
