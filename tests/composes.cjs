const assert=require('node:assert/strict'),{execFileSync}=require('node:child_process');
const database=process.env.METEO_TEST_DB,base=process.env.METEO_TEST_URL||'http://127.0.0.1:8099';
assert(/^meteo_autonome_test_[a-z0-9_]+$/.test(database||''),'Une base de test METEO_TEST_DB dédiée est requise.');
const sql=q=>execFileSync('C:/xampp/mysql/bin/mysql.exe',['-h','127.0.0.1','-u','root','--default-character-set=utf8mb4','--batch','--skip-column-names',database],{encoding:'utf8',input:q}).trim();
class Client{cookie='';async req(p,body){const multi=body instanceof FormData;const r=await fetch(new URL(p,base),{method:body?'POST':'GET',redirect:'manual',headers:{Cookie:this.cookie,...(body&&!multi?{'Content-Type':'application/x-www-form-urlencoded'}:{})},body:body?(multi?body:new URLSearchParams(body)):undefined});const c=r.headers.get('set-cookie');if(c)this.cookie=c.split(';')[0];const html=await r.text();assert(!/Fatal error|Warning:|SQLSTATE/.test(html),p+' '+html.slice(0,2000));return{status:r.status,html,location:r.headers.get('location')};}async token(p){const r=await this.req(p);assert.equal(r.status,200,p);const m=r.html.match(/name="csrf_token" value="([a-f0-9]+)"/);assert(m,p+' sans CSRF');return m[1];}async login(who){const csrf_token=await this.token('/View/front/login.php');const r=await this.req('/View/front/login.php',{csrf_token,email:who+'@meteo.test',mot_de_passe:'MeteoTest12345!'});assert.equal(r.status,302);}}
const ok=s=>console.log('OK : '+s);
(async()=>{
const admin=new Client(),alice=new Client(),bob=new Client();await admin.login('admin');await alice.login('alice');await bob.login('bob');
const at=await admin.token('/View/back/sentiments.php?action=add');
async function sentiment(nom,actif='1'){const r=await admin.req('/View/back/sentiments.php?action=add',{csrf_token:at,nom,description:'Un sentiment de test pour le catalogue.',...(actif?{actif}:{})});assert.equal(r.status,302);return sql("SELECT id_sentiment FROM sentiment WHERE nom='"+nom+"'");}
const old=await sentiment('Repere initial'),next=await sentiment('Repere nouveau'),inactive=await sentiment('Repere retire','');
const card={csrf_token:at,titre:'Carte pour remplacement',code_meteo:'ensoleille',situation:'Une situation de démonstration pour le remplacement.',id_sentiment:old,actif:'1'};
assert.equal((await admin.req('/View/back/meteo.php?action=addScenario',card)).status,302);
const cid=sql("SELECT id_scenario FROM meteo_scenario WHERE titre='Carte pour remplacement'");
const uid=sql("SELECT id_user FROM user WHERE email='alice@meteo.test'");
for(const day of [1,2])sql('INSERT INTO meteo(id_user,jour,humeur,intensite,note,id_scenario,id_sentiment) VALUES('+uid+',DATE_SUB(CURDATE(),INTERVAL '+day+" DAY),'ensoleille',3,'Note ancienne protégée',"+cid+','+old+')');
const token=await alice.token('/View/front/meteo.php?action=choose&scenario='+cid);
const data={csrf_token:token,id_scenario:cid,note:'Ma note personnelle du jour'};
assert.equal((await alice.req('/View/front/meteo.php?action=save',data)).status,302);
const mid=sql('SELECT id_meteo FROM meteo WHERE id_user='+uid+' AND jour=CURDATE()');
let r=await alice.req('/View/front/meteo.php?action=result&id='+mid);assert(r.html.includes('Un sentiment qui se répète'));assert(r.html.includes('3 jours consécutifs'));
r=await alice.req('/View/front/meteo.php');assert(r.html.includes('Modifier mon point du jour'));assert(r.html.includes('data-sentiment="Repere initial" data-count="3"'));
r=await alice.req('/View/front/meteo.php?edit='+mid);assert(r.html.includes('Ma note personnelle du jour'));assert(r.html.includes('data-meteo-form'));
r=await alice.req('/View/front/meteo.php?edit='+mid+'&reset=1');assert(!r.html.includes('data-meteo-form'));
r=await admin.req('/View/back/sentiments.php?action=edit&id='+old,{csrf_token:at,nom:'Nom modifie',description:'Description différente pour le test.',actif:'1'});assert.equal(r.status,200);assert(r.html.includes('Ce nom figure déjà'));assert.equal(sql('SELECT nom FROM sentiment WHERE id_sentiment='+old),'Repere initial');
assert.equal((await alice.req('/View/back/sentiments.php?action=replace&id='+old)).status,403);
r=await admin.req('/View/back/sentiments.php?action=replace&id='+old,{csrf_token:at,target:next});assert.equal(r.status,200);assert.equal(sql('SELECT id_sentiment FROM meteo_scenario WHERE id_scenario='+cid),old);
for(const target of [old,inactive,'999999']){r=await admin.req('/View/back/sentiments.php?action=replace&id='+old,{csrf_token:at,target,confirm_replace:'1'});assert.equal(r.status,200);assert.equal(sql('SELECT id_sentiment FROM meteo_scenario WHERE id_scenario='+cid),old);assert.equal(sql('SELECT actif FROM sentiment WHERE id_sentiment='+old),'1');}
r=await admin.req('/View/back/sentiments.php?action=replace&id='+old,{csrf_token:at,target:next,confirm_replace:'1'});assert.equal(r.status,302);assert.equal(sql('SELECT id_sentiment FROM meteo_scenario WHERE id_scenario='+cid),next);assert.equal(sql('SELECT actif FROM sentiment WHERE id_sentiment='+old),'0');assert.equal(sql('SELECT COUNT(*) FROM meteo WHERE id_user='+uid+' AND id_sentiment='+old),'3');
assert.equal((await alice.req('/View/front/meteo.php?action=save',{...data,id:mid,note:'Note modifiée après remplacement'})).status,302);assert.equal(sql('SELECT id_sentiment FROM meteo WHERE id_meteo='+mid),old);
r=await alice.req('/View/front/meteo.php');assert(r.html.includes('data-sentiment="Repere initial" data-count="3"'));
const bt=await bob.token('/View/front/meteo.php?action=choose&scenario='+cid);r=await bob.req('/View/front/meteo.php?action=save',{csrf_token:bt,id_scenario:cid,note:'Nouveau point après remplacement'});assert.equal(r.status,302);r=await bob.req('/View/front/meteo.php');assert(r.html.includes('data-sentiment="Repere nouveau" data-count="1"'));assert(!r.html.includes('data-sentiment="Repere initial"'));
const second={...card,titre:'Nouvelle carte active',id_sentiment:next};await admin.req('/View/back/meteo.php?action=addScenario',second);const secondId=sql("SELECT id_scenario FROM meteo_scenario WHERE titre='Nouvelle carte active'");
r=await alice.req('/View/front/meteo.php?action=save',{...data,id:mid,id_scenario:secondId});assert.equal(r.status,302);r=await alice.req('/View/front/meteo.php');assert(r.html.includes('data-sentiment="Repere initial" data-count="2"'));assert(r.html.includes('data-sentiment="Repere nouveau" data-count="1"'));assert(r.html.includes('66.7 %'));
await alice.req('/View/front/meteo.php?action=delete',{csrf_token:token,id:mid});r=await alice.req('/View/front/meteo.php');assert(r.html.includes('data-sentiment="Repere nouveau" data-count="0"'));assert(r.html.includes('2 fois · 100 %'));
console.log('OK : remplacement atomique, noms protégés, anciens sentiments conservés, notes modifiables, statistiques recalculées et isolation');
})().catch(e=>{console.error(e);process.exitCode=1;});