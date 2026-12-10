<?php
date_default_timezone_set('Europe/Paris');
final class config {
    private static ?PDO $pdo=null;
    public static function getConnexion():PDO {
        return self::$pdo??=new PDO(
            getenv('DB_DSN')?:'mysql:host=127.0.0.1;dbname=thequietstorm_sponsor;charset=utf8mb4',
            getenv('DB_USER')?:'root',getenv('DB_PASSWORD')?:'',
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]
        );
    }
}
function db():PDO{return config::getConnexion();}
// URL détectée depuis la requête : fonctionne dans htdocs, via un lien de dossier, ou avec php -S.
$script=str_replace('\\','/',$_SERVER['SCRIPT_NAME']??'/index.php');
$base=preg_replace('~/(Controller|View)/.*$~','',$script);
if($base===$script)$base=dirname($script);
define('BASE_URL',rtrim(getenv('QUIET_STORM_BASE_URL')?:($base==='.'?'':$base),'/'));
function url(string $path):string{return BASE_URL.'/'.ltrim($path,'/');}
