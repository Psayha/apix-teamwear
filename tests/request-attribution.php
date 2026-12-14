<?php
// Run with php tests/request-attribution.php. No CMS, database, network or mail.
namespace Bitrix\Main {
    class Loader { static function includeModule($name) { return $name==='iblock'; } }
}
namespace Bitrix\Main\Config {
    class Option { static function get($module,$key) { return $key==='apix_catalog_id'?2:1; } }
}
namespace {
    if (PHP_SAPI!=='cli') exit;
    define('B_PROLOG_INCLUDED', true);
    define('SITE_ID', 's1');
    function check_bitrix_sessid() { return true; }
    function check_email($value) { return true; }
    class COption { static function GetOptionString(...$args) { return 'team@example.invalid'; } }
    class CEvent {
        static function Send($event,$site,$data) { $GLOBALS['messages'][]=$data; }
    }
    class CIBlockElement {
        static function GetList($order,$filter,...$args) {
            return new class($filter) {
                function __construct(private array $filter) {}
                function Fetch() {
                    return ($this->filter['=CODE']??'')==='hockey' && $this->filter['IBLOCK_ID']===2 &&
                        $this->filter['PERMISSIONS_BY']===0 && $this->filter['ACTIVE']==='Y' ? ['CODE'=>'hockey'] : false;
                }
            };
        }
        function Add($record) { $GLOBALS['saved'][]=$record['PROPERTY_VALUES']; return 123; }
    }
    $base=['token'=>str_repeat('a',32),'tel'=>'+12025550143','consent'=>'1','source'=>'Подвал','page'=>'/product/hockey/'];
    $cases=[
        'no-opt-in'=>[[],['SOURCE'=>'Подвал','PAGE'=>'/product/hockey/']],
        'opt-in'=>[['landing'=>'/catalog/','channel'=>'organic'],['SOURCE'=>'Подвал','PAGE'=>'/product/hockey/','LANDING'=>'/catalog/','CHANNEL'=>'Поиск']],
        'unpublished'=>[['page'=>'/product/nonexistent/','landing'=>'/product/private/','channel'=>'paid'],['SOURCE'=>'Подвал','PAGE'=>'']],
        'unexpected-text'=>[['page'=>'/catalog/?x=secret','source'=>'secret','landing'=>'/','channel'=>'secret'],['SOURCE'=>'','PAGE'=>'']],
        'invalid'=>[['quantity'=>'1.5'],null],
        'retry'=>[[],null],
    ];
    if ($argc===1) {
        foreach ($cases as $key=>$test) {
            passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg(__FILE__).' '.escapeshellarg($key),$status);
            if ($status!==0) exit($status);
        }
        exit;
    }
    $key=$argv[1];
    if (!isset($cases[$key])) exit(2);
    [$post,$expected]=$cases[$key];
    $_POST=$post+$base;
    $_SESSION=$key==='retry'?['APIX_SUBMITTED'=>[$base['token']=>true]]:[];
    $saved=$messages=[];
    $root=sys_get_temp_dir().'/apix-attribution-'.bin2hex(random_bytes(6));
    $dir=$root.'/bitrix/modules/main/include';
    mkdir($dir,0700,true);
    touch($dir.'/prolog_before.php');
    $_SERVER['DOCUMENT_ROOT']=$root;
    $_SERVER['REQUEST_METHOD']='POST';
    $_SERVER['HTTP_ACCEPT']='application/json';
    ob_start();
    register_shutdown_function(function() use ($key,$expected,$dir,$root) {
        global $saved,$messages;
        unlink($dir.'/prolog_before.php');
        while ($dir!==$root) { rmdir($dir); $dir=dirname($dir); }
        rmdir($root);
        $response=json_decode(ob_get_clean(),true);
        $count=$expected===null?0:1;
        $actual=array_intersect_key($saved[0]??[],array_flip(['SOURCE','PAGE','LANDING','CHANNEL']));
        if (($response['ok']??null)!==($key!=='invalid') || count($saved)!==$count || count($messages)!==$count ||
            ($expected!==null && $expected!=$actual) || str_contains(json_encode($messages),'2025550143')) {
            fwrite(STDERR,"Failed $key\n"); exit(1);
        }
        echo "OK $key\n";
    });
    require dirname(__DIR__).'/bitrix-site/local/apix/request.php';
}
