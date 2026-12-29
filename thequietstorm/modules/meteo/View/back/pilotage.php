<?php
require_once __DIR__.'/../../helpers/app.php';
require_once __DIR__.'/../../Controller/RepereC.php';
require_once __DIR__.'/../../Controller/PropositionC.php';
requireAdmin();
$reperes=new RepereC();$propositions=new PropositionC();$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkCsrf();
    try {
        $action=postText('action');
        if ($action==='regle') {
            $reperes->enregistrer(postId('id_sentiment'),postId('seuil'),postText('message'),isset($_POST['actif']));
            flash('success','Repère enregistré. Son effet est immédiat dans l’espace membre.');
        } elseif ($action==='decision') {
            $propositions->traiter(postId(),postText('decision'),postId('id_sentiment'),postText('motif'),(int)currentUser()['id']);
            flash('success','Décision enregistrée et visible par l’auteur de la proposition.');
        } else {http_response_code(400);exit;}
        moduleRedirect(url('View/back/pilotage.php'));
    } catch (DomainException $e) {$errors[]=$e->getMessage();}
    catch (PDOException $e) {$errors[]='L’opération n’a pas pu être enregistrée. Rechargez la page et réessayez.';}
}
$communs=array_values(array_filter((new SentimentC())->lister(true),fn($s)=>$s['owner_id']===null));
renderApp('back/meteo/pilotage.php',['title'=>'Propositions et repères émotionnels','regles'=>$reperes->regles(),'propositions'=>$propositions->lister(),'communs'=>$communs,'errors'=>$errors]);
