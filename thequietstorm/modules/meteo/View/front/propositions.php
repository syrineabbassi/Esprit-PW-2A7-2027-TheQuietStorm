<?php
require_once __DIR__.'/../../helpers/app.php';
require_once __DIR__.'/../../Controller/PropositionC.php';
require_once __DIR__.'/../../Controller/MeteoC.php';
requireModuleAccess('meteo');
$uid=(int)currentUser()['id'];$controleur=new PropositionC();$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkCsrf();
    try {
        $action=postText('action');
        if ($action==='proposer') {
            if (postText('accord')!=='1') throw new DomainException('Confirmez que cette image et sa situation peuvent être publiées pour tous les utilisateurs.');
            $controleur->proposer(postId('id_scenario'),$uid);
            flash('success','Proposition envoyée. L’administrateur pourra la publier ou expliquer son refus.');
        } elseif ($action==='annuler') {
            $controleur->annuler(postId(),$uid);flash('success','Votre proposition a été annulée.');
        } else { http_response_code(400);exit; }
        moduleRedirect(url('View/front/propositions.php'));
    } catch (DomainException $e) { $errors[]=$e->getMessage(); }
}
$cartes=array_values(array_filter((new MeteoC())->listerPourUtilisateur($uid,true),fn($c)=>$c['owner_id']!==null));
renderApp('front/meteo/propositions.php',['title'=>'Mes propositions au catalogue commun','rows'=>$controleur->lister($uid),'cartes'=>$cartes,'errors'=>$errors]);
