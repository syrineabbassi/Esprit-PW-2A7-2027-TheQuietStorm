<?php
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../controller/RendezVousController.php';
requireModuleAccess('rendezvous');
$rc = new RendezVousController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') $rc->handleFront($_POST);

$user = currentUser(); $role = $user['role']; $m = modules()['rendezvous'];
if ($role === 'medecin') {
    $rdvs = $rc->doctorAppointments((int)$user['id']);
    $stats = $rc->doctorStats((int)$user['id']);
    $calendarEvents = [];
    foreach ($rdvs as $rdv) {
        if (in_array($rdv['statut'], ['en_attente', 'confirme', 'reporte'], true)) {
            $calendarEvents[] = [
                'date' => date('Y-m-d', strtotime($rdv['date_heure'])),
                'heure' => date('H:i', strtotime($rdv['date_heure'])),
                'patient' => $rdv['patient_prenom'] . ' ' . $rdv['patient_nom'],
                'statut' => $rdv['statut']
            ];
        }
    }
} else {
    $rdvs = $rc->patientAppointments((int)$user['id']);
    $specialites = ['Psychiatre', 'Psychologue', 'Addictologue'];
    $medecinsDisponibles = $rc->medecins();
    $datesReservees = $rc->bookedDatesByDoctors();
}
function rdvDate(string $v): string { return date('d/m/Y à H:i', strtotime($v)); }
function rdvStatus(string $s): string {
    return ['en_attente' => 'En attente', 'confirme' => 'Confirmé', 'refuse' => 'Refusé', 'reporte' => 'Reporté', 'annule' => 'Annulé'][$s] ?? $s;
}
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - The Quiet Storm</title><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=6"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="<?= e(bodyClass('rendezvous')) ?>">
<?php include __DIR__ . '/../_header.php'; ?>
<div class="container qs-wide"><div class="card">
<h2><?= $role === 'medecin' ? 'Mon espace médecin' : 'Mes rendez-vous' ?></h2><?php showFlash(); ?>
<?php if ($role === 'utilisateur'): ?>
<h3>Demander un rendez-vous</h3>
<form method="post" data-validate class="rdv-form">
<?= csrfField() ?><input type="hidden" name="action" value="demander">
<div class="row"><div><label for="rdv-nom">Nom</label><input id="rdv-nom" name="nom" value="<?= e($user['nom']) ?>" data-required data-rule="name"></div><div><label for="rdv-prenom">Prénom</label><input id="rdv-prenom" name="prenom" value="<?= e($user['prenom']) ?>" data-required data-rule="name"></div></div>
<div class="row"><div><label for="rdv-email">E-mail</label><input id="rdv-email" name="email" value="<?= e($user['email']) ?>" data-required data-rule="email"></div><div><label for="rdv-telephone">Téléphone</label><input id="rdv-telephone" name="telephone" value="<?= e($user['telephone'] ?? '') ?>" data-rule="phone" placeholder="Votre numéro de téléphone"></div></div>
<div class="row">
<div><label for="rdv-specialite">Spécialité</label><select name="specialite" id="rdv-specialite" data-required><option value="">Choisir...</option><?php foreach ($specialites as $s): ?><option value="<?= e($s) ?>"><?= e($s) ?></option><?php endforeach; ?></select></div>
<div><label for="rdv-medecin">Médecin</label><select name="id_medecin" id="rdv-medecin" data-required disabled><option value="">Choisissez d'abord une spécialité...</option></select><small id="rdv-medecin-info" class="muted">Seuls les médecins validés par l'administrateur sont proposés.</small></div>
</div>
<script type="application/json" id="rdv-medecins-data"><?= json_encode($medecinsDisponibles, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/json" id="rdv-booked-dates-data"><?= json_encode($datesReservees, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<label>Motif de consultation</label><textarea name="motif" rows="3" data-required data-rule="filled" placeholder="Décrivez brièvement le motif de votre demande"></textarea>
<div class="row"><div><label>Date et heure souhaitées</label>
<div class="rdv-calendar" id="patient-calendar">
    <div class="rdv-calendar-head"><button type="button" id="patient-prev-month" class="btn-grey">‹</button><strong id="patient-calendar-title"></strong><button type="button" id="patient-next-month" class="btn-grey">›</button></div>
    <div class="rdv-calendar-weekdays"><span>Lun</span><span>Mar</span><span>Mer</span><span>Jeu</span><span>Ven</span><span>Sam</span><span>Dim</span></div>
    <div class="rdv-calendar-days" id="patient-calendar-days"></div>
    <div class="rdv-calendar-legend"><span><i class="available-dot"></i> Disponible</span><span><i class="booked-dot"></i> Déjà réservé</span></div>
    <small id="patient-calendar-message" class="muted">Choisissez d'abord une spécialité et un médecin.</small>
</div>
<input type="datetime-local" id="rdv-date" name="date_heure" data-required>
</div><div><label>Niveau de stress actuel (1 à 10)</label><select name="niveau_stress"><option value="">Choisir...</option><?php for ($i = 1; $i <= 10; $i++): ?><option value="<?= $i ?>"><?= $i ?></option><?php endfor; ?></select></div></div>
<h4>Questionnaire pré-consultation (facultatif)</h4>
<div class="row"><div><label>Avez-vous déjà consulté pour ce motif ?</label><select name="deja_consulte"><option value="">Choisir...</option><option value="oui">Oui</option><option value="non">Non</option></select></div><div><label>Prenez-vous actuellement des médicaments ?</label><select name="prend_medicaments"><option value="">Choisir...</option><option value="oui">Oui</option><option value="non">Non</option></select></div></div>
<button type="submit">Envoyer ma demande</button>
</form>
<section class="smart-rdv" aria-labelledby="smart-rdv-title">
<style>
.smart-rdv{margin:28px 0;padding:22px;border:1px solid #b89a70;border-radius:16px;background:linear-gradient(135deg,#241b22,#30252c);color:#f4e9dc;box-shadow:0 12px 30px #160f1533}
.smart-rdv h3{margin-top:0;color:#ead7bd}.smart-rdv p{color:#d8c9c0}.smart-rdv-messages{height:260px;overflow:auto;padding:12px;background:#171318;border-radius:12px;margin:14px 0}.smart-rdv-message{max-width:88%;padding:10px 13px;margin:8px 0;border-radius:12px;white-space:pre-wrap;overflow-wrap:anywhere}.smart-rdv-message.bot{background:#40313a;color:#f5e9dc}.smart-rdv-message.user{background:#74533f;color:white;margin-left:auto}.smart-rdv-compose{display:flex;gap:8px}.smart-rdv-compose input{flex:1;min-width:0}.smart-rdv button{cursor:pointer}.smart-rdv-confirm{margin-top:10px;padding:10px 15px;background:#b88b5a;color:#1d1518;border:0;border-radius:8px;font-weight:700}.smart-rdv small{color:#cbb9ac}.smart-rdv-proposal{padding:12px;border:1px solid #b88b5a;border-radius:10px;margin-top:10px}
</style>
<h3 id="smart-rdv-title">Assistant rendez-vous</h3>
<p>Décrivez simplement le rendez-vous que vous recherchez. Cet assistant fonctionne localement, sans clé API ni abonnement. Il vérifie les disponibilités enregistrées sur le site et vous demande votre accord avant toute réservation.</p>
<div id="smart-rdv-messages" class="smart-rdv-messages" aria-live="polite"><div class="smart-rdv-message bot">Bonjour ! Je peux vous aider à trouver un rendez-vous. Indiquez une spécialité, une date et le motif. Exemple : « Je voudrais voir un psychologue demain pour parler de mon anxiété. »</div></div>
<form id="smart-rdv-form" class="smart-rdv-compose" data-endpoint="<?= e(BASE_URL . '/controller/AppointmentAssistantController.php') ?>" data-csrf="<?= e(csrfToken()) ?>">
<input type="text" id="smart-rdv-input" maxlength="1200" placeholder="Écrivez votre demande..." autocomplete="off" required>
<button type="submit">Envoyer</button>
</form>
<small>L’assistant ne fournit pas de diagnostic médical. La réservation n’est créée qu’après votre confirmation.</small>
</section>
<hr><h3>Mes demandes et leur statut</h3>
<?php if (!$rdvs): ?><p class="muted">Vous n'avez pas encore de rendez-vous.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Date</th><th>Médecin</th><th>Spécialité</th><th>Motif</th><th>Statut</th></tr></thead><tbody><?php foreach ($rdvs as $r): ?><tr><td><?= e(rdvDate($r['date_heure'])) ?></td><td><?= !empty($r['medecin_nom']) ? 'Dr ' . e($r['medecin_prenom'] . ' ' . $r['medecin_nom']) : 'En attente d\'affectation' ?></td><td><?= e($r['specialite']) ?></td><td><?= e($r['motif']) ?></td><td><span class="rdv-status s-<?= e($r['statut']) ?>"><?= e(rdvStatus($r['statut'])) ?></span></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php elseif ($role === 'medecin'): ?>
<div class="grid rdv-stats"><div class="stat"><?= (int)$stats['total'] ?><small>Consultations réalisées</small></div><div class="stat"><?= (int)$stats['ce_mois'] ?><small>Ce mois-ci</small></div><div class="stat"><?= (int)$stats['confirmes'] ?><small>Confirmés</small></div><div class="stat"><?= (int)$stats['en_attente'] ?><small>En attente</small></div></div>
<h3>Mon calendrier — mes rendez-vous</h3>
<div class="rdv-calendar doctor-calendar" id="doctor-calendar">
    <div class="rdv-calendar-head"><button type="button" id="doctor-prev-month" class="btn-grey">‹</button><strong id="doctor-calendar-title"></strong><button type="button" id="doctor-next-month" class="btn-grey">›</button></div>
    <div class="rdv-calendar-weekdays"><span>Lun</span><span>Mar</span><span>Mer</span><span>Jeu</span><span>Ven</span><span>Sam</span><span>Dim</span></div>
    <div class="rdv-calendar-days" id="doctor-calendar-days"></div>
    <div class="rdv-calendar-legend"><span><i class="booked-dot"></i> Rendez-vous</span></div>
    <div id="doctor-calendar-details" class="rdv-calendar-details">Sélectionnez une date pour voir vos rendez-vous.</div>
</div>
<script type="application/json" id="doctor-calendar-events"><?= json_encode($calendarEvents, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<h3>Mon agenda détaillé — mes patients uniquement</h3>
<?php if (!$rdvs): ?><p class="muted">Aucun rendez-vous ne vous est attribué pour le moment.</p><?php else: ?>
<?php foreach ($rdvs as $r): ?><section class="rdv-card"><div class="rdv-card-head"><div><h3><?= e($r['patient_prenom'] . ' ' . $r['patient_nom']) ?></h3><p class="muted"><?= e(rdvDate($r['date_heure'])) ?> · <span class="rdv-status s-<?= e($r['statut']) ?>"><?= e(rdvStatus($r['statut'])) ?></span></p></div><div class="actions">
<?php if ($r['statut'] === 'en_attente'): ?><form method="post" class="inline"><?= csrfField() ?><input type="hidden" name="id_rdv" value="<?= (int)$r['id_rdv'] ?>"><button name="action" value="confirmer">Accepter</button></form><form method="post" class="inline" data-confirm="Refuser cette demande ?"><?= csrfField() ?><input type="hidden" name="id_rdv" value="<?= (int)$r['id_rdv'] ?>"><button class="btn-red" name="action" value="refuser">Refuser</button></form><?php endif; ?></div></div>
<div class="row"><div><strong>Contact patient</strong><p><?= e($r['patient_email']) ?><br><?= e($r['patient_telephone'] ?? 'Téléphone non renseigné') ?><br>Né(e) le : <?= !empty($r['date_naissance']) ? e(date('d/m/Y', strtotime($r['date_naissance']))) : 'Non renseigné' ?></p></div><div><strong>Pré-consultation</strong><p>Déjà consulté : <?= e($r['deja_consulte']) ?><br>Médicaments : <?= e($r['prend_medicaments']) ?><br>Stress : <?= (int)$r['niveau_stress'] ?>/10</p></div></div>
<p><strong>Motif :</strong> <?= nl2br(e($r['motif'])) ?></p>
<?php if (in_array($r['statut'], ['en_attente', 'confirme'], true)): ?><details class="rdv-details"><summary>Reporter ce rendez-vous</summary><form method="post" data-validate><?= csrfField() ?><input type="hidden" name="id_rdv" value="<?= (int)$r['id_rdv'] ?>"><input type="hidden" name="action" value="reporter"><label>Nouvelle date et heure</label><input type="datetime-local" name="nouvelle_date" data-required><button>Enregistrer le report</button></form></details><?php endif; ?>
<?php if (in_array($r['statut'], ['confirme', 'reporte'], true)): ?><details class="rdv-details" <?= $r['id_consultation'] ? '' : 'open' ?>><summary><?= $r['id_consultation'] ? 'Modifier le compte-rendu' : 'Remplir le compte-rendu après consultation' ?></summary><form method="post" data-validate><?= csrfField() ?><input type="hidden" name="id_rdv" value="<?= (int)$r['id_rdv'] ?>"><input type="hidden" name="action" value="compte_rendu">
<div class="row"><div><label>Statut du rendez-vous</label><select name="presence" data-required><option value="present" <?= ($r['presence'] ?? '') === 'present' ? 'selected' : '' ?>>Présent</option><option value="absent" <?= ($r['presence'] ?? '') === 'absent' ? 'selected' : '' ?>>Absent</option><option value="annule" <?= ($r['presence'] ?? '') === 'annule' ? 'selected' : '' ?>>Annulé</option></select></div><div><label>État / urgence du patient</label><select name="urgence" data-required><option value="stable" <?= ($r['urgence'] ?? '') === 'stable' ? 'selected' : '' ?>>Stable</option><option value="surveiller" <?= ($r['urgence'] ?? '') === 'surveiller' ? 'selected' : '' ?>>À surveiller</option><option value="urgent" <?= ($r['urgence'] ?? '') === 'urgent' ? 'selected' : '' ?>>Urgent</option></select></div></div>
<label>Diagnostic / Observations</label><textarea name="diagnostic" rows="4" data-required><?= e($r['diagnostic'] ?? '') ?></textarea><label>Traitement prescrit / recommandations</label><textarea name="traitement" rows="4"><?= e($r['traitement'] ?? '') ?></textarea><label>Prochain rendez-vous recommandé</label><input type="datetime-local" name="prochain_rdv" value="<?= !empty($r['prochain_rdv']) ? e(date('Y-m-d\TH:i', strtotime($r['prochain_rdv']))) : '' ?>"><button>Enregistrer le compte-rendu</button></form></details><?php endif; ?>
<?php if ($r['id_consultation']): ?><p class="muted">Compte-rendu enregistré · Urgence : <?= e($r['urgence']) ?> · Présence : <?= e($r['presence']) ?></p><?php endif; ?></section><?php endforeach; ?><?php endif; ?>
<?php endif; ?>
</div></div><script src="<?= BASE_URL ?>/assets/app.js" defer></script><script src="<?= BASE_URL ?>/assets/rendezvous.js" defer></script><script src="<?= BASE_URL ?>/assets/appointment-assistant.js" defer></script></body></html>
